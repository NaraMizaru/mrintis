@extends('layouts.app')
@section('title', 'Detail Legalitas — Mrintis')
@section('content')
@php
    $labelPeriksa = [
        'ktp_npwp' => 'KTP dan NPWP pemilik sudah siap',
        'nama_alamat' => 'Nama dan alamat usaha sudah ditentukan',
        'kbli' => 'Bidang usaha/KBLI sudah ditentukan',
        'modal_tenaga' => 'Modal dan jumlah tenaga kerja sudah dihitung',
        'akun_oss' => 'Akun OSS sudah dibuat',
        'draf_diperiksa' => 'Draf perizinan di OSS sudah diperiksa',
        'nib_diunduh' => 'NIB sudah terbit dan diunduh',
        'nama_unik' => 'Nama merek unik dan punya daya pembeda',
        'cek_pdki' => 'Merek sudah dicek di PDKI',
        'kelas' => 'Kelas barang/jasa sudah ditentukan',
        'logo' => 'Logo/label merek sudah siap',
        'data_pemilik' => 'Data dan tanda tangan pemilik sudah siap',
        'dokumen_umkm' => 'Dokumen pendukung UMKM sudah siap bila diperlukan',
        'bayar_simpaki' => 'Biaya resmi sudah dibayar melalui SIMPAKI',
        'nomor_permohonan' => 'Nomor permohonan merek sudah diterima',
        'dokumen_siap' => 'Dokumen pendukung sudah siap',
        'sudah_diajukan' => 'Pengajuan sudah dikirim ke instansi resmi',
        'dokumen_terbit' => 'Dokumen legalitas sudah terbit',
    ];
@endphp

<section class="mx-auto w-full max-w-[980px] px-4 pb-14 pt-6 sm:px-6">
    @if (session('status'))
        <p class="mb-5 rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 text-sm font-bold text-emerald-700">
            {{ session('status') }}
        </p>
    @endif

    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('legalitas.index') }}" class="inline-flex min-h-10 items-center text-sm font-bold text-[#0068d8] hover:text-[#0787f5]">
            ← Kembali ke Legalitas Usaha
        </a>

        <a href="{{ route('legalitas.edit', $legalitas) }}"
           class="inline-flex min-h-10 items-center rounded-lg bg-[#0787f5] px-4 text-sm font-bold text-white transition hover:bg-[#0068d8]">
            Edit Data
        </a>
    </div>

    <div class="mt-4 overflow-hidden rounded-[28px] bg-gradient-to-br from-[#073b73] via-[#0068d8] to-[#0787f5] px-6 py-8 text-white shadow-[0_18px_42px_rgba(0,104,216,0.18)] sm:px-10">
        <p class="text-xs font-extrabold uppercase tracking-[0.22em] text-blue-100">
            {{ $legalitas->labelJenis() }} · {{ $legalitas->labelStatus() }}
        </p>
        <h1 class="mt-3 text-4xl font-extrabold leading-tight tracking-tight sm:text-5xl">
            {{ $legalitas->nama_usaha }}
        </h1>
        <p class="mt-4 text-base leading-7 text-blue-50">
            Nomor dokumen:
            <strong>{{ $legalitas->nomor_dokumen ?: 'Belum ada' }}</strong>
        </p>
    </div>

    <div class="mt-6 grid items-start gap-6 lg:grid-cols-2">
        <article class="rounded-[24px] border border-blue-100 bg-white p-6 shadow-[0_10px_28px_rgba(18,49,78,0.05)] sm:p-8">
            <h2 class="text-xl font-extrabold text-slate-900">Rincian legalitas</h2>

            <dl class="mt-6 divide-y divide-slate-100">
                <div class="flex items-center justify-between gap-4 py-4">
                    <dt class="text-sm font-semibold text-slate-500">Jenis</dt>
                    <dd class="font-extrabold text-slate-900">{{ $legalitas->labelJenis() }}</dd>
                </div>
                <div class="flex items-center justify-between gap-4 py-4">
                    <dt class="text-sm font-semibold text-slate-500">Status</dt>
                    <dd class="font-extrabold text-slate-900">{{ $legalitas->labelStatus() }}</dd>
                </div>
                <div class="flex items-center justify-between gap-4 py-4">
                    <dt class="text-sm font-semibold text-slate-500">Tanggal pengajuan</dt>
                    <dd class="font-extrabold text-slate-900">
                        {{ $legalitas->tanggal_pengajuan?->translatedFormat('d F Y') ?? 'Belum diisi' }}
                    </dd>
                </div>
                <div class="flex items-center justify-between gap-4 py-4">
                    <dt class="text-sm font-semibold text-slate-500">Tanggal terbit</dt>
                    <dd class="font-extrabold text-slate-900">
                        {{ $legalitas->tanggal_terbit?->translatedFormat('d F Y') ?? 'Belum terbit' }}
                    </dd>
                </div>
                <div class="flex items-center justify-between gap-4 py-4">
                    <dt class="text-sm font-semibold text-slate-500">Tanggal kedaluwarsa</dt>
                    <dd class="font-extrabold text-slate-900">
                        {{ $legalitas->tanggal_kedaluwarsa?->translatedFormat('d F Y') ?? 'Tidak diisi' }}
                    </dd>
                </div>
            </dl>

            @if ($legalitas->berkas)
                <a href="{{ asset('storage/' . $legalitas->berkas) }}" target="_blank" rel="noopener noreferrer"
                   class="mt-6 inline-flex min-h-11 items-center rounded-xl bg-blue-50 px-5 text-sm font-bold text-[#0068d8] transition hover:bg-blue-100">
                    Lihat Berkas Legalitas ↗
                </a>
            @else
                <p class="mt-6 rounded-2xl bg-slate-50 px-4 py-3 text-sm text-slate-500">
                    Berkas legalitas belum diunggah.
                </p>
            @endif

            @if ($legalitas->catatan)
                <div class="mt-6 border-t border-slate-100 pt-6">
                    <h3 class="font-extrabold text-slate-900">Catatan</h3>
                    <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-600">{{ $legalitas->catatan }}</p>
                </div>
            @endif
        </article>

        <article class="rounded-[24px] border border-blue-100 bg-white p-6 shadow-[0_10px_28px_rgba(18,49,78,0.05)] sm:p-8">
            <h2 class="text-xl font-extrabold text-slate-900">Checklist yang sudah selesai</h2>

            @if (empty($legalitas->daftar_periksa))
                <p class="mt-4 text-sm leading-6 text-slate-500">
                    Belum ada checklist yang ditandai selesai.
                </p>
            @else
                <ul class="mt-5 space-y-3">
                    @foreach ($legalitas->daftar_periksa as $nilai)
                        <li class="flex items-start gap-3 rounded-2xl bg-emerald-50 px-4 py-3 text-sm font-semibold leading-6 text-emerald-800">
                            <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-xs font-extrabold text-white">✓</span>
                            <span>{{ $labelPeriksa[$nilai] ?? $nilai }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif

            <div class="mt-7 border-t border-slate-100 pt-6">
                <h3 class="font-extrabold text-slate-900">Lanjut ke situs resmi</h3>
                <div class="mt-4 flex flex-wrap gap-3">
                    @if ($legalitas->jenis === 'nib')
                        <a href="https://oss.go.id" target="_blank" rel="noopener noreferrer"
                           class="inline-flex min-h-11 items-center rounded-xl bg-[#0787f5] px-5 text-sm font-bold text-white transition hover:bg-[#0068d8]">
                            Buka OSS ↗
                        </a>
                    @elseif ($legalitas->jenis === 'hki_merek')
                        <a href="https://merek.dgip.go.id" target="_blank" rel="noopener noreferrer"
                           class="inline-flex min-h-11 items-center rounded-xl bg-slate-900 px-5 text-sm font-bold text-white transition hover:bg-slate-800">
                            Buka DJKI Merek ↗
                        </a>
                        <a href="https://pdki-indonesia.dgip.go.id" target="_blank" rel="noopener noreferrer"
                           class="inline-flex min-h-11 items-center rounded-xl bg-blue-50 px-5 text-sm font-bold text-[#0068d8] transition hover:bg-blue-100">
                            Cek PDKI ↗
                        </a>
                    @endif
                </div>
            </div>
        </article>
    </div>

    <div class="mt-6 flex flex-col gap-4 rounded-[24px] border border-blue-100 bg-white p-6 shadow-[0_10px_28px_rgba(18,49,78,0.05)] sm:flex-row sm:items-center sm:justify-between">
        <p class="max-w-2xl text-sm leading-6 text-slate-500">
            Menghapus data di Mrintis tidak membatalkan pengajuan atau dokumen resmi di OSS/DJKI.
        </p>

        <form method="POST" action="{{ route('legalitas.destroy', $legalitas) }}"
              onsubmit="return confirm('Hapus data legalitas ini dari Mrintis?')">
            @csrf
            @method('DELETE')
            <button type="submit"
                    class="inline-flex min-h-11 items-center rounded-xl bg-red-50 px-5 text-sm font-bold text-red-600 transition hover:bg-red-100">
                Hapus Data
            </button>
        </form>
    </div>
</section>
@endsection