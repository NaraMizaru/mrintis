@extends('layouts.app')
@section('title', 'Legalitas Usaha — Mrintis')
@section('content')
<section class="mx-auto w-full max-w-[1180px] px-4 pb-14 pt-6 sm:px-6">
    <a href="{{ route('dashboard') }}" class="inline-flex min-h-10 items-center text-sm font-bold text-[#0068d8] hover:text-[#0787f5]">
        ← Kembali ke dashboard
    </a>

    <div class="mt-4 overflow-hidden rounded-[28px] bg-gradient-to-br from-[#073b73] via-[#0068d8] to-[#0787f5] px-6 py-8 text-white shadow-[0_18px_42px_rgba(0,104,216,0.18)] sm:px-10">
        <p class="text-xs font-extrabold uppercase tracking-[0.22em] text-blue-100">Legalitas Usaha</p>
        <h1 class="mt-3 max-w-3xl text-4xl font-extrabold leading-tight tracking-tight sm:text-5xl">
            Siapkan NIB, HKI, dan Halal dari Sini
        </h1>
        <p class="mt-4 max-w-3xl text-base leading-7 text-blue-50">
    Mrintis membantumu menyiapkan data, checklist, dan menyimpan status legalitas.
    Pengajuan final tetap dilakukan di situs resmi OSS untuk NIB, DJKI untuk HKI/Merek,
    dan SIHALAL BPJPH untuk Sertifikat Halal.
</p>
    </div>

    @if (session('status'))
        <p class="mt-6 rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 text-sm font-bold text-emerald-700">
            {{ session('status') }}
        </p>
    @endif

    <div class="mt-6 grid items-stretch gap-5 lg:grid-cols-3">
    {{-- NIB --}}
    <article class="flex h-full flex-col rounded-[24px] border border-blue-100 bg-white p-6 shadow-[0_10px_28px_rgba(18,49,78,0.05)]">
        <div class="flex items-center justify-between gap-3">
            <span class="inline-flex rounded-full bg-blue-50 px-3 py-1 text-xs font-extrabold text-[#0068d8]">OSS</span>
            <span class="text-sm font-extrabold text-slate-300">01</span>
        </div>

        <h2 class="mt-4 text-2xl font-extrabold text-slate-900">NIB</h2>
        <p class="mt-2 min-h-[66px] text-sm leading-6 text-slate-600">
            Identitas resmi pelaku usaha yang diajukan melalui sistem OSS.
        </p>

        <div class="mt-4 flex flex-wrap gap-2">
            <span class="rounded-full bg-slate-50 px-3 py-1.5 text-xs font-bold text-slate-600">KTP & NPWP</span>
            <span class="rounded-full bg-slate-50 px-3 py-1.5 text-xs font-bold text-slate-600">KBLI</span>
            <span class="rounded-full bg-slate-50 px-3 py-1.5 text-xs font-bold text-slate-600">Modal usaha</span>
        </div>

        <div class="mt-auto grid gap-2.5 pt-6">
            <a href="{{ asset('panduan/panduan-nib.pdf') }}" target="_blank" rel="noopener noreferrer"
               class="inline-flex min-h-11 w-full items-center justify-center rounded-xl border border-blue-200 bg-white px-4 text-sm font-bold text-[#0068d8] transition hover:bg-blue-50">
                Petunjuk NIB (PDF)
            </a>

            <div class="grid grid-cols-2 gap-2.5">
                <a href="https://oss.go.id" target="_blank" rel="noopener noreferrer"
                   class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#0787f5] px-3 text-sm font-bold text-white transition hover:bg-[#0068d8]">
                    Situs OSS ↗
                </a>
                <a href="{{ route('legalitas.create', ['jenis' => 'nib']) }}"
                   class="inline-flex min-h-11 items-center justify-center rounded-xl bg-blue-50 px-3 text-sm font-bold text-[#0068d8] transition hover:bg-blue-100">
                    Simpan Data
                </a>
            </div>
        </div>
    </article>

    {{-- HKI / Merek --}}
    <article class="flex h-full flex-col rounded-[24px] border border-yellow-100 bg-white p-6 shadow-[0_10px_28px_rgba(18,49,78,0.05)]">
        <div class="flex items-center justify-between gap-3">
            <span class="inline-flex rounded-full bg-yellow-50 px-3 py-1 text-xs font-extrabold text-amber-600">DJKI</span>
            <span class="text-sm font-extrabold text-slate-300">02</span>
        </div>

        <h2 class="mt-4 text-2xl font-extrabold text-slate-900">HKI / Merek</h2>
        <p class="mt-2 min-h-[66px] text-sm leading-6 text-slate-600">
            Melindungi nama dan logo usaha agar tidak dipakai pihak lain untuk barang/jasa sejenis.
        </p>

        <div class="mt-4 flex flex-wrap gap-2">
            <span class="rounded-full bg-slate-50 px-3 py-1.5 text-xs font-bold text-slate-600">Nama unik</span>
            <span class="rounded-full bg-slate-50 px-3 py-1.5 text-xs font-bold text-slate-600">Cek PDKI</span>
            <span class="rounded-full bg-slate-50 px-3 py-1.5 text-xs font-bold text-slate-600">Kelas merek</span>
        </div>

        <div class="mt-4 flex flex-wrap gap-x-4 gap-y-1 text-xs font-bold text-[#0068d8]">
            <a href="https://pdki-indonesia.dgip.go.id" target="_blank" rel="noopener noreferrer" class="hover:underline">PDKI ↗</a>
            <a href="https://skm.dgip.go.id" target="_blank" rel="noopener noreferrer" class="hover:underline">Kelas merek ↗</a>
            <a href="https://simpaki.dgip.go.id" target="_blank" rel="noopener noreferrer" class="hover:underline">SIMPAKI ↗</a>
        </div>

        <div class="mt-auto grid gap-2.5 pt-6">
            <a href="{{ asset('panduan/panduan-hki-merek.pdf') }}" target="_blank" rel="noopener noreferrer"
               class="inline-flex min-h-11 w-full items-center justify-center rounded-xl border border-slate-200 bg-white px-4 text-sm font-bold text-slate-800 transition hover:bg-slate-50">
                Petunjuk HKI / Merek (PDF)
            </a>

            <div class="grid grid-cols-2 gap-2.5">
                <a href="https://merek.dgip.go.id" target="_blank" rel="noopener noreferrer"
                   class="inline-flex min-h-11 items-center justify-center rounded-xl bg-slate-900 px-3 text-sm font-bold text-white transition hover:bg-slate-800">
                    Situs DJKI ↗
                </a>
                <a href="{{ route('legalitas.create', ['jenis' => 'hki_merek']) }}"
                   class="inline-flex min-h-11 items-center justify-center rounded-xl bg-yellow-50 px-3 text-sm font-bold text-amber-700 transition hover:bg-yellow-100">
                    Simpan Data
                </a>
            </div>
        </div>
    </article>

    {{-- Sertifikat Halal --}}
    <article class="flex h-full flex-col rounded-[24px] border border-emerald-100 bg-white p-6 shadow-[0_10px_28px_rgba(18,49,78,0.05)]">
        <div class="flex items-center justify-between gap-3">
            <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-xs font-extrabold text-emerald-700">BPJPH / SIHALAL</span>
            <span class="text-sm font-extrabold text-slate-300">03</span>
        </div>

        <h2 class="mt-4 text-2xl font-extrabold text-slate-900">Sertifikat Halal</h2>
        <p class="mt-2 min-h-[66px] text-sm leading-6 text-slate-600">
            Bukti produk dan proses produksinya memenuhi ketentuan kehalalan BPJPH.
        </p>

        <div class="mt-4 flex flex-wrap gap-2">
            <span class="rounded-full bg-slate-50 px-3 py-1.5 text-xs font-bold text-slate-600">NIB UMK</span>
            <span class="rounded-full bg-slate-50 px-3 py-1.5 text-xs font-bold text-slate-600">Daftar bahan</span>
            <span class="rounded-full bg-slate-50 px-3 py-1.5 text-xs font-bold text-slate-600">Manual SJPH</span>
        </div>

        <p class="mt-4 text-xs leading-5 text-slate-500">
            UMK yang memenuhi kriteria dapat memakai skema self declare.
        </p>

        <div class="mt-auto grid gap-2.5 pt-6">
            <a href="{{ asset('panduan/panduan-sertifikat-halal.pdf') }}" target="_blank" rel="noopener noreferrer"
               class="inline-flex min-h-11 w-full items-center justify-center rounded-xl border border-emerald-200 bg-white px-4 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50">
                Petunjuk Sertifikat Halal (PDF)
            </a>

            <div class="grid grid-cols-2 gap-2.5">
                <a href="https://ptsp.halal.go.id" target="_blank" rel="noopener noreferrer"
                   class="inline-flex min-h-11 items-center justify-center rounded-xl bg-emerald-600 px-3 text-sm font-bold text-white transition hover:bg-emerald-700">
                    SIHALAL ↗
                </a>
                <a href="{{ route('legalitas.create', ['jenis' => 'halal']) }}"
                   class="inline-flex min-h-11 items-center justify-center rounded-xl bg-emerald-50 px-3 text-sm font-bold text-emerald-700 transition hover:bg-emerald-100">
                    Simpan Data
                </a>
            </div>
        </div>
    </article>
</div>

    <p class="mt-5 text-sm leading-6 text-slate-500">
        UMK yang memenuhi kriteria dapat memakai skema self declare dan
        berkesempatan mengikuti fasilitasi sertifikasi halal gratis sesuai kuota BPJPH.
    </p>
</article>
    </div>

    <div class="mt-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-[11px] font-extrabold uppercase tracking-[0.16em] text-[#0068d8]">Tersimpan di akunmu</p>
                <h2 class="mt-1.5 text-[27px] font-extrabold tracking-[-0.02em] text-slate-900">Data Legalitas Saya</h2>
            </div>
            <a href="{{ route('legalitas.create') }}"
               class="inline-flex min-h-11 items-center rounded-xl bg-[#0787f5] px-5 text-sm font-bold text-white transition hover:bg-[#0068d8]">
                + Tambah Legalitas
            </a>
        </div>

        @if ($daftarLegalitas->isEmpty())
            <div class="mt-5 rounded-[24px] border border-dashed border-blue-200 bg-white px-6 py-10 text-center">
                <h3 class="text-lg font-extrabold text-slate-900">Belum ada data legalitas</h3>
                <p class="mx-auto mt-2 max-w-xl text-sm leading-6 text-slate-500">
                    Setelah menyiapkan atau mengajukan NIB/HKI, simpan status, nomor dokumen,
                    dan berkasnya di sini supaya mudah dipantau.
                </p>
            </div>
        @else
            <div class="mt-5 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($daftarLegalitas as $legalitas)
                    <article class="flex flex-col rounded-[24px] border border-blue-100 bg-white p-6 shadow-[0_10px_28px_rgba(18,49,78,0.05)]">
                        <div class="flex items-center justify-between gap-3">
                            <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-extrabold text-[#0068d8]">
                                {{ $legalitas->labelJenis() }}
                            </span>
                            <span class="text-xs font-bold text-slate-500">{{ $legalitas->labelStatus() }}</span>
                        </div>

                        <h3 class="mt-4 text-xl font-extrabold leading-snug text-slate-900">{{ $legalitas->nama_usaha }}</h3>

                        <p class="mt-3 text-sm leading-6 text-slate-500">
                            Nomor dokumen:
                            <strong class="text-slate-800">{{ $legalitas->nomor_dokumen ?: 'Belum ada' }}</strong>
                        </p>

                        <div class="mt-6 flex gap-3 pt-1">
                            <a href="{{ route('legalitas.show', $legalitas) }}"
                               class="inline-flex min-h-10 flex-1 items-center justify-center rounded-lg bg-[#0787f5] px-4 text-sm font-bold text-white transition hover:bg-[#0068d8]">
                                Lihat
                            </a>
                            <a href="{{ route('legalitas.edit', $legalitas) }}"
                               class="inline-flex min-h-10 flex-1 items-center justify-center rounded-lg bg-blue-50 px-4 text-sm font-bold text-[#0068d8] transition hover:bg-blue-100">
                                Edit
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>

    <p class="mt-8 rounded-2xl bg-amber-50 px-5 py-4 text-sm leading-6 text-amber-800">
    Jangan masukkan password akun OSS, DJKI, atau SIHALAL ke Mrintis. Login dan pengajuan
    selalu dilakukan sendiri di situs resmi pemerintah.
</p>
</section>
@endsection