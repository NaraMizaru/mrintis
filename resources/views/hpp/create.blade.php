@extends('layouts.app')
@section('title', 'Kalkulator HPP — Mrintis')
@section('content')
<section class="mx-auto w-full max-w-[1180px] px-4 pb-14 pt-6 sm:px-6">
    <a href="{{ route('dashboard') }}" class="inline-flex min-h-10 items-center text-sm font-bold text-[#0068d8] hover:text-[#0787f5]">
        ← Kembali ke dashboard
    </a>

    <div class="mt-4 overflow-hidden rounded-[28px] bg-gradient-to-br from-[#073b73] via-[#0068d8] to-[#0787f5] px-6 py-8 text-white shadow-[0_18px_42px_rgba(0,104,216,0.18)] sm:px-10">
        <p class="text-xs font-extrabold uppercase tracking-[0.22em] text-blue-100">Kalkulator Usaha</p>
        <h1 class="mt-3 max-w-3xl text-4xl font-extrabold leading-tight tracking-tight sm:text-5xl">
            Hitung HPP dan Harga Jual
        </h1>
        <p class="mt-4 max-w-2xl text-base leading-7 text-blue-50">
            Pilih Barang atau Jasa, lalu masukkan biayanya. Mrintis akan menghitung biaya dasar,
            harga jual yang disarankan, keuntungan, dan titik impas.
        </p>
    </div>

    <div class="mt-6 grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_340px]">
        <form method="POST" action="{{ route('hpp.store') }}"
              class="rounded-[24px] border border-blue-100 bg-white p-6 shadow-[0_10px_28px_rgba(18,49,78,0.05)] sm:p-8">
            @csrf

            <h2 class="text-xl font-extrabold text-slate-900">Data perhitungan</h2>
            <p class="mt-2 text-sm leading-6 text-slate-500">
                Pilih jenis usaha yang ingin dihitung.
            </p>

            {{-- Pilihan jenis perhitungan --}}
            <div class="mt-6 grid grid-cols-2 gap-3 rounded-2xl bg-slate-50 p-2">
                <label class="cursor-pointer">
                    <input type="radio" name="jenis_perhitungan" value="barang"
                           class="peer sr-only"
                           @checked(old('jenis_perhitungan', 'barang') === 'barang')>
                    <span class="flex min-h-12 items-center justify-center rounded-xl px-4 text-sm font-extrabold text-slate-500 transition peer-checked:bg-[#0787f5] peer-checked:text-white">
                        Barang
                    </span>
                </label>

                <label class="cursor-pointer">
                    <input type="radio" name="jenis_perhitungan" value="jasa"
                           class="peer sr-only"
                           @checked(old('jenis_perhitungan') === 'jasa')>
                    <span class="flex min-h-12 items-center justify-center rounded-xl px-4 text-sm font-extrabold text-slate-500 transition peer-checked:bg-[#0787f5] peer-checked:text-white">
                        Jasa
                    </span>
                </label>
            </div>

            <div class="mt-6 grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="nama_produk" id="label-nama" class="text-sm font-semibold text-slate-900">Nama produk</label>
                    <input id="nama_produk" name="nama_produk" type="text"
                           value="{{ old('nama_produk') }}"
                           placeholder="Contoh: Keripik singkong balado"
                           required
                           class="mt-2 h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
                    @error('nama_produk')
                        <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div id="bagian-jumlah-produksi">
                    <label for="jumlah_produksi" class="text-sm font-semibold text-slate-900">Jumlah hasil produksi</label>
                    <input id="jumlah_produksi" name="jumlah_produksi" type="number"
                           min="0.001" step="0.001"
                           value="{{ old('jumlah_produksi') }}"
                           placeholder="Contoh: 50"
                           required
                           class="mt-2 h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
                    <p class="mt-2 text-xs leading-5 text-slate-400">Jumlah produk yang dihasilkan dari biaya di bawah.</p>
                    @error('jumlah_produksi')
                        <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Data khusus jasa --}}
                <div id="bagian-jasa" class="hidden sm:col-span-2">
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="durasi_jam" class="text-sm font-semibold text-slate-900">Lama pengerjaan (jam)</label>
                            <input id="durasi_jam" name="durasi_jam" type="number" min="0.01" step="0.01"
                                   value="{{ old('durasi_jam') }}" placeholder="Contoh: 3"
                                   class="mt-2 h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
                            <p class="mt-2 text-xs leading-5 text-slate-400">Perkiraan waktu menyelesaikan satu pekerjaan.</p>
                            @error('durasi_jam') <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="tarif_per_jam" class="text-sm font-semibold text-slate-900">Tarif tenaga per jam (Rp)</label>
                            <input id="tarif_per_jam" name="tarif_per_jam" type="number" min="0" step="0.01"
                                   value="{{ old('tarif_per_jam') }}" placeholder="Contoh: 50000"
                                   class="mt-2 h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
                            <p class="mt-2 text-xs leading-5 text-slate-400">Nilai waktu dan keahlianmu setiap jam.</p>
                            @error('tarif_per_jam') <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="biaya_transport" class="text-sm font-semibold text-slate-900">Biaya transport (Rp)</label>
                            <input id="biaya_transport" name="biaya_transport" type="number" min="0" step="0.01"
                                   value="{{ old('biaya_transport') }}" placeholder="Bensin, ongkos, parkir"
                                   class="mt-2 h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
                            @error('biaya_transport') <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="biaya_alat" class="text-sm font-semibold text-slate-900">Biaya alat (Rp)</label>
                            <input id="biaya_alat" name="biaya_alat" type="number" min="0" step="0.01"
                                   value="{{ old('biaya_alat') }}" placeholder="Sewa atau penyusutan alat"
                                   class="mt-2 h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
                            @error('biaya_alat') <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <p class="mt-4 rounded-2xl bg-blue-50 px-4 py-3 text-sm font-semibold text-[#0068d8]">
                        Biaya tenaga jasa dihitung otomatis: lama pengerjaan × tarif per jam.
                    </p>
                </div>
            </div>

            <div class="mt-8 border-t border-slate-100 pt-7">
                <h2 id="judul-biaya" class="text-xl font-extrabold text-slate-900">Biaya satu kali produksi</h2>

                {{-- Rincian bahan baku / bahan pendukung jasa --}}
                <div id="bagian-bahan" class="mt-6 rounded-2xl border border-blue-100 bg-blue-50/50 p-4 sm:p-5">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h3 id="judul-bahan" class="font-extrabold text-slate-900">Rincian bahan baku</h3>
                            <p id="keterangan-bahan" class="mt-1 text-sm leading-6 text-slate-500">
                                Tulis bahan apa saja yang dibeli untuk satu kali produksi.
                            </p>
                        </div>

                        <button type="button" id="tambah-bahan"
                                class="inline-flex min-h-10 items-center rounded-xl bg-white px-4 text-sm font-extrabold text-[#0068d8] ring-1 ring-blue-100 transition hover:bg-blue-50">
                            + Tambah Bahan
                        </button>
                    </div>

                    @error('bahan')
                        <p class="mt-3 text-sm font-medium text-red-600">{{ $message }}</p>
                    @enderror

                    <div id="daftar-bahan" class="mt-4 space-y-3">
                        @foreach (old('bahan', [['nama_bahan' => '', 'jumlah' => '', 'satuan' => 'pcs', 'harga_satuan' => '']]) as $index => $bahan)
                            <div class="baris-bahan rounded-2xl border border-blue-100 bg-white p-4">
                                <div class="flex items-end gap-3">
                                    <div class="min-w-0 flex-1">
                                        <label class="text-xs font-bold text-slate-500">Nama bahan</label>
                                        <input name="bahan[{{ $index }}][nama_bahan]" type="text"
                                               value="{{ $bahan['nama_bahan'] ?? '' }}"
                                               placeholder="Contoh: Pisang"
                                               class="mt-1.5 h-11 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
                                    </div>

                                    <button type="button"
                                            class="hapus-bahan flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-red-50 text-red-600 transition hover:bg-red-100"
                                            aria-label="Hapus bahan ini"
                                            title="Hapus bahan">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-5 w-5" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                        </svg>
                                    </button>
                                </div>

                                <div class="mt-3 grid grid-cols-2 items-end gap-3 lg:grid-cols-4">
                                    <div>
                                        <label class="text-xs font-bold text-slate-500">Jumlah</label>
                                        <input name="bahan[{{ $index }}][jumlah]" type="number" min="0" step="0.001"
                                               value="{{ $bahan['jumlah'] ?? '' }}"
                                               placeholder="10"
                                               class="jumlah-bahan mt-1.5 h-11 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
                                    </div>

                                    <div>
                                        <label class="text-xs font-bold text-slate-500">Satuan</label>
                                        <input name="bahan[{{ $index }}][satuan]" type="text"
                                               value="{{ $bahan['satuan'] ?? 'pcs' }}"
                                               placeholder="kg"
                                               class="mt-1.5 h-11 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
                                    </div>

                                    <div>
                                        <label class="text-xs font-bold text-slate-500">Harga satuan (Rp)</label>
                                        <input name="bahan[{{ $index }}][harga_satuan]" type="number" min="0" step="0.01"
                                               value="{{ $bahan['harga_satuan'] ?? '' }}"
                                               placeholder="15000"
                                               class="harga-bahan mt-1.5 h-11 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
                                    </div>

                                    <div>
                                        <span class="block text-xs font-bold leading-4 text-slate-500">Subtotal</span>
                                        <p class="subtotal-bahan mt-1.5 flex h-11 items-center rounded-xl bg-blue-50 px-3 text-sm font-extrabold text-[#0068d8]">
                                            Rp0
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-[#064e7a] px-5 py-4 text-white">
                        <span id="label-total-bahan" class="text-sm font-bold text-blue-100">Total biaya bahan baku</span>
                        <strong id="total-bahan" class="text-xl font-extrabold">Rp0</strong>
                    </div>

                    <p class="mt-3 text-xs leading-5 text-slate-400">
                        Contoh: Pisang 10 kg × Rp15.000 = Rp150.000. Baris yang kosong tidak akan disimpan.
                    </p>
                </div>

                <div class="mt-6 grid gap-5 sm:grid-cols-2">
                    <div id="bagian-biaya-tenaga">
                        <label for="biaya_tenaga" class="text-sm font-semibold text-slate-900">Biaya tenaga kerja (Rp)</label>
                        <input id="biaya_tenaga" name="biaya_tenaga" type="number" min="0" step="0.01"
                               value="{{ old('biaya_tenaga') }}" placeholder="Contoh: 50000"
                               class="mt-2 h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
                        @error('biaya_tenaga') <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div id="bagian-biaya-kemasan">
                        <label for="biaya_kemasan" class="text-sm font-semibold text-slate-900">Biaya kemasan (Rp)</label>
                        <input id="biaya_kemasan" name="biaya_kemasan" type="number" min="0" step="0.01"
                               value="{{ old('biaya_kemasan') }}" placeholder="Contoh: 25000"
                               class="mt-2 h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
                        @error('biaya_kemasan') <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="biaya_operasional" class="text-sm font-semibold text-slate-900">Biaya operasional (Rp)</label>
                        <input id="biaya_operasional" name="biaya_operasional" type="number" min="0" step="0.01"
                               value="{{ old('biaya_operasional') }}" placeholder="Gas, listrik, internet"
                               class="mt-2 h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
                        @error('biaya_operasional') <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="biaya_lain" class="text-sm font-semibold text-slate-900">Biaya lain-lain (Rp)</label>
                        <input id="biaya_lain" name="biaya_lain" type="number" min="0" step="0.01"
                               value="{{ old('biaya_lain') }}" placeholder="Boleh dikosongkan"
                               class="mt-2 h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
                        @error('biaya_lain') <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div class="mt-8 border-t border-slate-100 pt-7">
                <h2 class="text-xl font-extrabold text-slate-900">Titik impas / BEP</h2>
                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Isi biaya tetap setiap bulan, misalnya sewa tempat, internet, atau gaji tetap.
                    Boleh dikosongkan kalau belum tahu.
                </p>

                <div class="mt-5">
                    <label for="biaya_tetap_bulanan" class="text-sm font-semibold text-slate-900">Biaya tetap bulanan (Rp)</label>
                    <input id="biaya_tetap_bulanan" name="biaya_tetap_bulanan" type="number" min="0" step="0.01"
                           value="{{ old('biaya_tetap_bulanan') }}" placeholder="Contoh: 1000000"
                           class="mt-2 h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
                    @error('biaya_tetap_bulanan') <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <button type="submit"
                    class="mt-8 inline-flex min-h-12 w-full items-center justify-center rounded-xl bg-[#0787f5] px-6 text-sm font-extrabold text-white transition hover:bg-[#0068d8] sm:w-auto">
                Hitung dan Simpan
            </button>
        </form>

        <aside class="rounded-[24px] border border-blue-100 bg-white p-6 shadow-[0_10px_28px_rgba(18,49,78,0.05)]">
            <h2 class="text-lg font-extrabold text-slate-900">Riwayat perhitungan</h2>

            @if ($riwayat->isEmpty())
                <p class="mt-4 text-sm leading-6 text-slate-500">
                    Belum ada perhitungan. Hasil pertamamu akan muncul di sini.
                </p>
            @else
                <div class="mt-5 space-y-3">
                    @foreach ($riwayat as $item)
                        <a href="{{ route('hpp.show', $item) }}"
                           class="block rounded-2xl border border-slate-100 bg-slate-50 px-4 py-4 transition hover:border-blue-200 hover:bg-blue-50">
                            <span class="block truncate text-sm font-extrabold text-slate-900">{{ $item->nama_produk }}</span>
                            <span class="mt-1 block text-xs text-slate-500">
                                {{ ($item->jenis_perhitungan ?? 'barang') === 'jasa' ? 'Jasa' : 'Barang' }}
                                · HPP Rp{{ number_format($item->hpp_per_unit, 0, ',', '.') }}
                                · Jual Rp{{ number_format($item->harga_jual, 0, ',', '.') }}
                            </span>
                        </a>
                    @endforeach
                </div>
            @endif

            <div class="mt-6 rounded-2xl bg-blue-50 p-4">
                <p class="text-sm font-extrabold text-[#0068d8]">Cara membaca hasil</p>
                <p class="mt-2 text-sm leading-6 text-slate-600">
                    HPP adalah biaya dasar untuk membuat satu produk atau menyelesaikan satu pekerjaan jasa.
                    Harga jual harus lebih tinggi dari HPP supaya usaha mendapat keuntungan.
                </p>
            </div>
        </aside>
    </div>
</section>

<script>
    const daftarBahan = document.getElementById('daftar-bahan');
    const tombolTambahBahan = document.getElementById('tambah-bahan');
    const totalBahan = document.getElementById('total-bahan');

    const formatRupiah = (nilai) => 'Rp' + Math.round(nilai).toLocaleString('id-ID');

    function susunUlangNamaBahan() {
        daftarBahan.querySelectorAll('.baris-bahan').forEach((baris, index) => {
            baris.querySelectorAll('input[name^="bahan["]').forEach((input) => {
                input.name = input.name.replace(/bahan\[\d+\]/, `bahan[${index}]`);
            });
        });
    }

    function hitungBahan() {
        let total = 0;

        daftarBahan.querySelectorAll('.baris-bahan').forEach((baris) => {
            const jumlah = parseFloat(baris.querySelector('.jumlah-bahan')?.value || 0);
            const harga = parseFloat(baris.querySelector('.harga-bahan')?.value || 0);
            const subtotal = jumlah * harga;

            total += subtotal;
            baris.querySelector('.subtotal-bahan').textContent = formatRupiah(subtotal);
        });

        totalBahan.textContent = formatRupiah(total);
    }

    function pasangEventBahan(baris) {
        baris.querySelectorAll('.jumlah-bahan, .harga-bahan').forEach((input) => {
            input.addEventListener('input', hitungBahan);
        });

        baris.querySelector('.hapus-bahan').addEventListener('click', () => {
            if (daftarBahan.querySelectorAll('.baris-bahan').length === 1) {
                baris.querySelectorAll('input').forEach((input) => {
                    input.value = input.name.includes('[satuan]') ? 'pcs' : '';
                });
            } else {
                baris.remove();
            }

            susunUlangNamaBahan();
            hitungBahan();
        });
    }

    daftarBahan.querySelectorAll('.baris-bahan').forEach(pasangEventBahan);

    tombolTambahBahan.addEventListener('click', () => {
        const contoh = daftarBahan.querySelector('.baris-bahan');
        const barisBaru = contoh.cloneNode(true);

        barisBaru.querySelectorAll('input').forEach((input) => {
            input.value = input.name.includes('[satuan]') ? 'pcs' : '';
        });

        daftarBahan.appendChild(barisBaru);
        susunUlangNamaBahan();
        pasangEventBahan(barisBaru);
        hitungBahan();
        barisBaru.querySelector('input').focus();
    });

    const radioJenisPerhitungan = document.querySelectorAll('input[name="jenis_perhitungan"]');
    const bagianJumlahProduksi = document.getElementById('bagian-jumlah-produksi');
    const bagianJasa = document.getElementById('bagian-jasa');
    const bagianBiayaTenaga = document.getElementById('bagian-biaya-tenaga');
    const bagianBiayaKemasan = document.getElementById('bagian-biaya-kemasan');
    const labelNama = document.getElementById('label-nama');
    const inputNama = document.getElementById('nama_produk');
    const inputJumlahProduksi = document.getElementById('jumlah_produksi');
    const judulBiaya = document.getElementById('judul-biaya');
    const judulBahan = document.getElementById('judul-bahan');
    const keteranganBahan = document.getElementById('keterangan-bahan');
    const labelTotalBahan = document.getElementById('label-total-bahan');
    const bagianBahan = document.getElementById('bagian-bahan');

    function perbaruiModePerhitungan() {
        const jenis = document.querySelector('input[name="jenis_perhitungan"]:checked')?.value || 'barang';
        const modeJasa = jenis === 'jasa';

        bagianJumlahProduksi.classList.toggle('hidden', modeJasa);
        bagianJasa.classList.toggle('hidden', !modeJasa);
        bagianBiayaTenaga.classList.toggle('hidden', modeJasa);
        bagianBiayaKemasan.classList.toggle('hidden', modeJasa);
        bagianBahan.classList.toggle('hidden', modeJasa);

bagianBahan.querySelectorAll('input, button').forEach((elemen) => {
    elemen.disabled = modeJasa;
});

        inputJumlahProduksi.disabled = modeJasa;
        inputJumlahProduksi.required = !modeJasa;

        document.getElementById('biaya_tenaga').disabled = modeJasa;
        document.getElementById('biaya_kemasan').disabled = modeJasa;

        bagianJasa.querySelectorAll('input').forEach((input) => {
            input.disabled = !modeJasa;
        });

        document.getElementById('durasi_jam').required = modeJasa;
        document.getElementById('tarif_per_jam').required = modeJasa;

        labelNama.textContent = modeJasa ? 'Nama jasa' : 'Nama produk';
        inputNama.placeholder = modeJasa
            ? 'Contoh: Jasa desain logo'
            : 'Contoh: Keripik singkong balado';

        judulBiaya.textContent = modeJasa
            ? 'Biaya satu pekerjaan jasa'
            : 'Biaya satu kali produksi';

        judulBahan.textContent = modeJasa
            ? 'Bahan pendukung'
            : 'Rincian bahan baku';

        keteranganBahan.textContent = modeJasa
            ? 'Bahan yang dipakai untuk pekerjaan ini. Boleh dikosongkan kalau tidak ada.'
            : 'Tulis bahan apa saja yang dibeli untuk satu kali produksi.';

        labelTotalBahan.textContent = modeJasa
            ? 'Total bahan pendukung'
            : 'Total biaya bahan baku';
    }

    radioJenisPerhitungan.forEach((radio) => {
        radio.addEventListener('change', perbaruiModePerhitungan);
    });

    perbaruiModePerhitungan();
    hitungBahan();
</script>
@endsection