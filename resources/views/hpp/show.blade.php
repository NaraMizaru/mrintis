@extends('layouts.app')
@section('title', 'Hasil HPP — Mrintis')
@section('content')
@php
    $modeJasa = ($perhitunganHpp->jenis_perhitungan ?? 'barang') === 'jasa';

    $rupiah = fn ($nilai) => 'Rp' . number_format((float) $nilai, 0, ',', '.');

    $angka = function ($nilai) {
        $hasil = number_format((float) $nilai, 3, ',', '.');
        $hasil = rtrim(rtrim($hasil, '0'), ',');

        return $hasil === '' ? '0' : $hasil;
    };
@endphp

<section class="mx-auto w-full max-w-[1180px] px-4 pb-14 pt-6 sm:px-6">
    <a href="{{ route('hpp.create') }}" class="inline-flex min-h-10 items-center text-sm font-bold text-[#0068d8] hover:text-[#0787f5]">
        ← Kembali ke Kalkulator HPP
    </a>

    @if (session('success'))
        <div class="mt-4 rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 text-sm font-bold text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="mt-4 overflow-hidden rounded-[28px] bg-gradient-to-br from-[#073b73] via-[#0068d8] to-[#0787f5] px-6 py-8 text-white shadow-[0_18px_42px_rgba(0,104,216,0.18)] sm:px-10">
        <p class="text-xs font-extrabold uppercase tracking-[0.22em] text-blue-100">
            Hasil Perhitungan HPP {{ $modeJasa ? 'Jasa' : 'Barang' }}
        </p>

        <h1 class="mt-3 text-4xl font-extrabold leading-tight tracking-tight sm:text-5xl">
            {{ $perhitunganHpp->nama_produk }}
        </h1>

        <p class="mt-4 max-w-2xl text-base leading-7 text-blue-50">
            @if ($modeJasa)
                Satu pekerjaan membutuhkan
                <strong>{{ $angka($perhitunganHpp->durasi_jam) }} jam</strong>
                dengan tarif
                <strong>{{ $rupiah($perhitunganHpp->tarif_per_jam) }}/jam</strong>.
                Total biaya dasarnya
                <strong>{{ $rupiah($perhitunganHpp->total_biaya) }}</strong>.
            @else
                Satu kali produksi menghasilkan
                <strong>{{ $angka($perhitunganHpp->jumlah_produksi) }} produk</strong>
                dengan total biaya
                <strong>{{ $rupiah($perhitunganHpp->total_biaya) }}</strong>.
            @endif
        </p>
    </div>

    <div class="mt-6 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-[24px] border border-blue-100 bg-white p-6 shadow-[0_10px_28px_rgba(18,49,78,0.05)]">
            <p class="text-sm font-bold text-slate-500">
                {{ $modeJasa ? 'Biaya dasar per pekerjaan' : 'HPP per produk' }}
            </p>
            <p class="mt-3 text-3xl font-extrabold text-slate-900">
                {{ $rupiah($perhitunganHpp->hpp_per_unit) }}
            </p>
            <p class="mt-2 text-sm leading-6 text-slate-500">
                {{ $modeJasa ? 'Harga minimum sebelum keuntungan.' : 'Biaya untuk membuat satu produk.' }}
            </p>
        </div>

        <div class="rounded-[24px] border border-blue-100 bg-[#064e7a] p-6 text-white shadow-[0_10px_28px_rgba(18,49,78,0.08)]">
            <p class="text-sm font-bold text-blue-100">
                {{ $modeJasa ? 'Harga jasa disarankan' : 'Harga jual disarankan' }}
            </p>
            <p id="harga-jual-utama" class="mt-3 text-3xl font-extrabold">
                {{ $rupiah($perhitunganHpp->harga_jual) }}
            </p>
            <p class="mt-2 text-sm leading-6 text-blue-100">
                Sudah termasuk target keuntungan {{ $angka($perhitunganHpp->persen_keuntungan) }}%.
            </p>
        </div>

        <div class="rounded-[24px] border border-blue-100 bg-white p-6 shadow-[0_10px_28px_rgba(18,49,78,0.05)]">
            <p class="text-sm font-bold text-slate-500">
                {{ $modeJasa ? 'Keuntungan per pekerjaan' : 'Keuntungan per produk' }}
            </p>
            <p id="keuntungan-utama" class="mt-3 text-3xl font-extrabold text-emerald-600">
                {{ $rupiah($perhitunganHpp->keuntungan_per_unit) }}
            </p>
            <p class="mt-2 text-sm leading-6 text-slate-500">
                Selisih harga jual dan biaya dasar.
            </p>
        </div>

        <div class="rounded-[24px] border border-blue-100 bg-white p-6 shadow-[0_10px_28px_rgba(18,49,78,0.05)]">
            <p class="text-sm font-bold text-slate-500">Titik impas / BEP</p>

            @if ($perhitunganHpp->bep_unit)
                <p class="mt-3 text-3xl font-extrabold text-slate-900">
                    {{ number_format($perhitunganHpp->bep_unit, 0, ',', '.') }}
                    <span class="text-base">{{ $modeJasa ? 'pekerjaan' : 'produk' }}</span>
                </p>
                <p class="mt-2 text-sm leading-6 text-slate-500">
                    atau {{ $rupiah($perhitunganHpp->bep_rupiah) }} per bulan.
                </p>
            @else
                <p class="mt-3 text-2xl font-extrabold text-slate-900">Belum dihitung</p>
                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Isi biaya tetap bulanan untuk melihat BEP.
                </p>
            @endif
        </div>
    </div>

    <div class="mt-6 grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_380px]">
        <div class="space-y-6">
            <div class="rounded-[24px] border border-blue-100 bg-white p-6 shadow-[0_10px_28px_rgba(18,49,78,0.05)] sm:p-8">
                <h2 class="text-xl font-extrabold text-slate-900">Rincian biaya</h2>

                <div class="mt-5 divide-y divide-slate-100">
                    @if ($modeJasa)
                        <div class="flex items-center justify-between gap-4 py-4">
                            <div>
                                <p class="text-sm font-semibold text-slate-600">Tenaga jasa</p>
                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $angka($perhitunganHpp->durasi_jam) }} jam × {{ $rupiah($perhitunganHpp->tarif_per_jam) }}
                                </p>
                            </div>
                            <strong class="text-slate-900">{{ $rupiah($perhitunganHpp->biaya_tenaga) }}</strong>
                        </div>

                        <div class="flex items-center justify-between gap-4 py-4">
                            <span class="text-sm font-semibold text-slate-600">Transport</span>
                            <strong class="text-slate-900">{{ $rupiah($perhitunganHpp->biaya_transport) }}</strong>
                        </div>

                        <div class="flex items-center justify-between gap-4 py-4">
                            <span class="text-sm font-semibold text-slate-600">Alat</span>
                            <strong class="text-slate-900">{{ $rupiah($perhitunganHpp->biaya_alat) }}</strong>
                        </div>
                    @else
                        <div class="flex items-center justify-between gap-4 py-4">
                            <span class="text-sm font-semibold text-slate-600">Bahan baku</span>
                            <strong class="text-slate-900">{{ $rupiah($perhitunganHpp->biaya_bahan) }}</strong>
                        </div>

                        <div class="flex items-center justify-between gap-4 py-4">
                            <span class="text-sm font-semibold text-slate-600">Tenaga kerja</span>
                            <strong class="text-slate-900">{{ $rupiah($perhitunganHpp->biaya_tenaga) }}</strong>
                        </div>

                        <div class="flex items-center justify-between gap-4 py-4">
                            <span class="text-sm font-semibold text-slate-600">Kemasan</span>
                            <strong class="text-slate-900">{{ $rupiah($perhitunganHpp->biaya_kemasan) }}</strong>
                        </div>
                    @endif

                    <div class="flex items-center justify-between gap-4 py-4">
                        <span class="text-sm font-semibold text-slate-600">Operasional</span>
                        <strong class="text-slate-900">{{ $rupiah($perhitunganHpp->biaya_operasional) }}</strong>
                    </div>

                    <div class="flex items-center justify-between gap-4 py-4">
                        <span class="text-sm font-semibold text-slate-600">Lain-lain</span>
                        <strong class="text-slate-900">{{ $rupiah($perhitunganHpp->biaya_lain) }}</strong>
                    </div>

                    <div class="flex items-center justify-between gap-4 py-5">
                        <span class="font-extrabold text-slate-900">Total biaya</span>
                        <strong class="text-xl font-extrabold text-[#0068d8]">
                            {{ $rupiah($perhitunganHpp->total_biaya) }}
                        </strong>
                    </div>
                </div>
            </div>

            @if (! $modeJasa && $perhitunganHpp->rincianBahan->isNotEmpty())
                <div class="rounded-[24px] border border-blue-100 bg-white p-6 shadow-[0_10px_28px_rgba(18,49,78,0.05)] sm:p-8">
                    <h2 class="text-xl font-extrabold text-slate-900">Bahan yang dibeli</h2>

                    <div class="mt-5 divide-y divide-slate-100">
                        @foreach ($perhitunganHpp->rincianBahan as $bahan)
                            <div class="flex items-center justify-between gap-4 py-4">
                                <div>
                                    <p class="font-bold text-slate-900">{{ $bahan->nama_bahan }}</p>
                                    <p class="mt-1 text-sm text-slate-500">
                                        {{ $angka($bahan->jumlah) }} {{ $bahan->satuan }}
                                        × {{ $rupiah($bahan->harga_satuan) }}
                                    </p>
                                </div>
                                <strong class="text-slate-900">{{ $rupiah($bahan->subtotal) }}</strong>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <form method="POST" action="{{ route('hpp.update-keuntungan', $perhitunganHpp) }}"
              class="rounded-[24px] border border-blue-100 bg-white p-6 shadow-[0_10px_28px_rgba(18,49,78,0.05)] sm:p-8">
            @csrf
            @method('PATCH')

            <h2 class="text-xl font-extrabold text-slate-900">Rekomendasi Harga Jual</h2>
            <p class="mt-2 text-sm leading-6 text-slate-500">
                Geser target keuntungan untuk melihat rekomendasi harga.
            </p>

            <div class="mt-6 flex items-center justify-between gap-4">
                <label for="persen_keuntungan" class="text-sm font-bold text-slate-700">
                    Target keuntungan
                </label>
                <strong id="label-persen" class="rounded-full bg-blue-50 px-3 py-1 text-sm font-extrabold text-[#0068d8]">
                    {{ $angka($perhitunganHpp->persen_keuntungan) }}%
                </strong>
            </div>

            <input id="persen_keuntungan" name="persen_keuntungan" type="range"
                   min="0" max="100" step="1"
                   value="{{ (float) $perhitunganHpp->persen_keuntungan }}"
                   class="mt-4 w-full accent-[#0787f5]">

            <div class="mt-2 flex justify-between text-xs font-bold text-slate-400">
                <span>0%</span>
                <span>100%</span>
            </div>

            <div class="mt-6 space-y-3 rounded-2xl bg-slate-50 p-5">
                <div class="flex items-center justify-between gap-4">
                    <span class="text-sm font-semibold text-slate-500">Harga minimum</span>
                    <strong class="text-slate-900">{{ $rupiah($perhitunganHpp->hpp_per_unit) }}</strong>
                </div>

                <div class="flex items-center justify-between gap-4">
                    <span class="text-sm font-semibold text-slate-500">Harga disarankan</span>
                    <strong id="harga-disarankan" class="text-lg font-extrabold text-[#0068d8]">
                        {{ $rupiah($perhitunganHpp->harga_jual) }}
                    </strong>
                </div>

                <div class="flex items-center justify-between gap-4">
                    <span class="text-sm font-semibold text-slate-500">
                        {{ $modeJasa ? 'Keuntungan per pekerjaan' : 'Keuntungan per produk' }}
                    </span>
                    <strong id="keuntungan-slider" class="font-extrabold text-emerald-600">
                        {{ $rupiah($perhitunganHpp->keuntungan_per_unit) }}
                    </strong>
                </div>
            </div>

            <button type="submit"
                    class="mt-6 inline-flex min-h-12 w-full items-center justify-center rounded-xl bg-[#0787f5] px-6 text-sm font-extrabold text-white transition hover:bg-[#0068d8]">
                Simpan Harga
            </button>
        </form>
    </div>
</section>

<script>
    const sliderKeuntungan = document.getElementById('persen_keuntungan');
    const labelPersen = document.getElementById('label-persen');
    const hargaDisarankan = document.getElementById('harga-disarankan');
    const keuntunganSlider = document.getElementById('keuntungan-slider');
    const hargaJualUtama = document.getElementById('harga-jual-utama');
    const keuntunganUtama = document.getElementById('keuntungan-utama');
    const hppPerUnit = {{ (float) $perhitunganHpp->hpp_per_unit }};

    const formatRupiah = (nilai) => 'Rp' + Math.round(nilai).toLocaleString('id-ID');

    function perbaruiHarga() {
        const persen = parseFloat(sliderKeuntungan.value || 0);
        const hargaSebelumDibulatkan = hppPerUnit * (1 + (persen / 100));
        const hargaJual = hargaSebelumDibulatkan > 0
            ? Math.ceil(hargaSebelumDibulatkan / 500) * 500
            : 0;
        const keuntungan = Math.max(0, hargaJual - hppPerUnit);

        labelPersen.textContent = persen + '%';
        hargaDisarankan.textContent = formatRupiah(hargaJual);
        keuntunganSlider.textContent = formatRupiah(keuntungan);
        hargaJualUtama.textContent = formatRupiah(hargaJual);
        keuntunganUtama.textContent = formatRupiah(keuntungan);
    }

    sliderKeuntungan.addEventListener('input', perbaruiHarga);
    perbaruiHarga();
</script>
@endsection