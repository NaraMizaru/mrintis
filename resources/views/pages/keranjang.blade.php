@extends('layouts.app')

@section('title', 'Keranjang — Mrintis')

@section('content')
    <section class="relative mx-auto w-full max-w-[1180px] px-4 pb-36 pt-6 sm:px-6">
        @include('layouts.partials.header-marketplace')

        <a href="{{ route('marketplace') }}"
           class="mt-4 inline-flex min-h-10 items-center text-sm font-bold text-[#0068d8] hover:text-[#0787f5]">
            ← Kembali ke Marketplace
        </a>

        <div class="mt-2 flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="text-[11px] font-extrabold uppercase tracking-[0.16em] text-[#0068d8]">
                    Marketplace Mrintis
                </p>
                <h1 class="mt-1.5 text-[32px] font-extrabold tracking-[-0.02em] text-slate-900">
                    Keranjang Belanja
                </h1>
                <p class="mt-1 text-sm text-slate-600">
                    Pilih produk yang mau dibeli, lalu lanjut ke checkout.
                </p>
            </div>

            @if ($keranjang && $keranjang->detail->isNotEmpty())
                <p class="rounded-full bg-blue-50 px-4 py-2 text-sm font-extrabold text-[#0068d8]">
                    {{ $keranjang->detail->count() }} produk di keranjang
                </p>
            @endif
        </div>

        @if (session('status'))
            <p class="mt-6 rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 text-sm font-bold text-emerald-700">
                {{ session('status') }}
            </p>
        @endif

        @if (session('error'))
            <p class="mt-6 rounded-2xl border border-red-100 bg-red-50 px-5 py-4 text-sm font-bold text-red-700">
                {{ session('error') }}
            </p>
        @endif

        @if (! $keranjang || $keranjang->detail->isEmpty())
            <div class="mt-6 rounded-[24px] border border-dashed border-blue-200 bg-white px-6 py-14 text-center">
                <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-blue-50 text-[#0068d8]" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                         stroke-width="1.6" stroke="currentColor" class="h-10 w-10">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                    </svg>
                </div>

                <h2 class="mt-5 text-xl font-extrabold text-slate-900">Keranjang masih kosong</h2>
                <p class="mx-auto mt-3 max-w-xl text-sm leading-6 text-slate-500">
                    Tambahkan produk dari Marketplace untuk mulai berbelanja.
                </p>
                <a href="{{ route('marketplace') }}"
                   class="mt-6 inline-flex min-h-11 items-center rounded-xl bg-[#0787f5] px-5 text-sm font-bold text-white transition hover:bg-[#0068d8]">
                    Jelajahi Marketplace
                </a>
            </div>
        @else
            @php
                $detailPerToko = $keranjang->detail->groupBy(fn ($detail) => $detail->produk->id_toko);
            @endphp

            {{-- Form checkout: checkbox produk dan tombol Checkout terhubung ke form ini. --}}
            <form id="form-checkout" method="GET" action="{{ route('checkout.index') }}"></form>

            <div class="mt-6 space-y-5">
                @foreach ($detailPerToko as $detailToko)
                    @php
                        $toko = $detailToko->first()->produk->toko;
                    @endphp

                    <article class="overflow-hidden rounded-[24px] border border-blue-100 bg-white shadow-[0_8px_22px_rgba(18,49,78,0.05)]">
                        {{-- Kepala toko seperti Shopee --}}
                        <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
                            <input type="checkbox"
                                   class="pilih-toko h-5 w-5 shrink-0 rounded border-slate-300 text-[#0787f5] focus:ring-[#0787f5]"
                                   data-toko="{{ $toko->id }}"
                                   checked
                                   aria-label="Pilih semua produk dari {{ $toko->nama }}">

                            @if ($toko->logo)
                                <img src="{{ asset('storage/'.$toko->logo) }}"
                                     alt="Logo {{ $toko->nama }}"
                                     class="h-9 w-9 shrink-0 rounded-full object-cover">
                            @else
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-50 text-sm font-extrabold text-[#0068d8]" aria-hidden="true">
                                    {{ mb_strtoupper(mb_substr($toko->nama, 0, 1)) }}
                                </span>
                            @endif

                            <div class="min-w-0 flex-1">
                                <h2 class="truncate font-extrabold text-slate-900">{{ $toko->nama }}</h2>
                                <p class="truncate text-xs font-semibold text-slate-500">
                                    {{ $toko->usaha?->kota ?? 'Usaha lokal' }}
                                    · {{ $toko->sedang_buka ? 'Sedang buka' : 'Sedang tutup' }}
                                </p>
                            </div>

                            <a href="{{ route('marketplace.toko', $toko) }}"
                               class="shrink-0 text-sm font-bold text-[#0068d8] hover:underline">
                                Kunjungi Toko
                            </a>
                        </div>

                        {{-- Produk dalam toko --}}
                        <div class="divide-y divide-slate-100">
                            @foreach ($detailToko as $detail)
                                <div class="px-5 py-5 sm:px-6">
                                    <div class="flex gap-4">
                                        <input type="checkbox"
                                               name="detail[]"
                                               value="{{ $detail->id }}"
                                               form="form-checkout"
                                               class="pilih-produk mt-2 h-5 w-5 shrink-0 rounded border-slate-300 text-[#0787f5] focus:ring-[#0787f5]"
                                               data-toko="{{ $toko->id }}"
                                               data-subtotal="{{ $detail->subtotal() }}"
                                               data-jumlah="{{ (int) $detail->jumlah }}"
                                               checked
                                               aria-label="Pilih {{ $detail->produk->nama }}">

                                        <a href="{{ route('marketplace.show', $detail->produk) }}" class="shrink-0">
                                            @if ($detail->produk->foto)
                                                <img src="{{ asset('storage/'.$detail->produk->foto) }}"
                                                     alt="{{ $detail->produk->nama }}"
                                                     class="h-24 w-24 rounded-2xl object-cover sm:h-28 sm:w-28">
                                            @else
                                                <span class="flex h-24 w-24 items-center justify-center rounded-2xl bg-blue-50 text-4xl font-extrabold text-[#0068d8] sm:h-28 sm:w-28" aria-hidden="true">
                                                    {{ mb_strtoupper(mb_substr($detail->produk->nama, 0, 1)) }}
                                                </span>
                                            @endif
                                        </a>

                                        <div class="min-w-0 flex-1">
                                            <a href="{{ route('marketplace.show', $detail->produk) }}"
                                               class="line-clamp-2 font-extrabold leading-snug text-slate-900 hover:text-[#0068d8]">
                                                {{ $detail->produk->nama }}
                                            </a>

                                            <p class="mt-1 text-sm text-slate-500">
                                                {{ $detail->produk->kategori?->nama ?? $detail->produk->toko->usaha?->kategori_usaha ?? ucfirst($detail->produk->jenis) }}
                                                · {{ $detail->produk->satuan }}
                                            </p>

                                            @if ($detail->produk->jenis === 'barang')
                                                <p class="mt-1 text-xs font-semibold {{ (float) $detail->produk->stok > 0 ? 'text-emerald-600' : 'text-red-600' }}">
                                                    Stok {{ rtrim(rtrim(number_format($detail->produk->stok, 3, ',', '.'), '0'), ',') }} {{ $detail->produk->satuan }}
                                                </p>
                                            @endif

                                            <div class="mt-4 flex flex-wrap items-center justify-between gap-4">
                                                <div>
                                                    <p class="text-xs font-semibold text-slate-400">
                                                        Rp{{ number_format($detail->harga_satuan, 0, ',', '.') }} / {{ $detail->produk->satuan }}
                                                    </p>
                                                    <p class="mt-0.5 text-xl font-extrabold text-[#0068d8]">
                                                        Rp{{ number_format($detail->subtotal(), 0, ',', '.') }}
                                                    </p>
                                                </div>

                                                {{-- Tombol minus, jumlah, plus, hapus --}}
                                                <div class="flex items-center gap-3">
                                                    <form method="POST" action="{{ route('keranjang.update', $detail) }}">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="jumlah" value="{{ max(1, (int) $detail->jumlah - 1) }}">
                                                        <button type="submit"
                                                                @disabled((int) $detail->jumlah <= 1)
                                                                class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-100 text-lg font-extrabold text-slate-700 transition hover:bg-blue-50 hover:text-[#0068d8] disabled:cursor-not-allowed disabled:opacity-40"
                                                                aria-label="Kurangi jumlah {{ $detail->produk->nama }}">
                                                            −
                                                        </button>
                                                    </form>

                                                    <span class="min-w-10 text-center text-base font-extrabold text-slate-900">
                                                        {{ (int) $detail->jumlah }}
                                                    </span>

                                                    <form method="POST" action="{{ route('keranjang.update', $detail) }}">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="jumlah" value="{{ (int) $detail->jumlah + 1 }}">
                                                        <button type="submit"
                                                                @disabled($detail->produk->jenis === 'barang' && (int) $detail->jumlah >= (int) floor((float) $detail->produk->stok))
                                                                class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-50 text-lg font-extrabold text-[#0068d8] transition hover:bg-blue-100 disabled:cursor-not-allowed disabled:opacity-40"
                                                                aria-label="Tambah jumlah {{ $detail->produk->nama }}">
                                                            +
                                                        </button>
                                                    </form>

                                                    <form method="POST" action="{{ route('keranjang.destroy', $detail) }}"
                                                          onsubmit="return confirm('Hapus produk ini dari keranjang?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                                class="flex h-10 w-10 items-center justify-center rounded-full bg-red-50 text-red-600 transition hover:bg-red-100"
                                                                aria-label="Hapus {{ $detail->produk->nama }} dari keranjang"
                                                                title="Hapus dari keranjang">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                                 stroke-width="1.8" stroke="currentColor" class="h-5 w-5" aria-hidden="true">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                      d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                                            </svg>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 bg-blue-50/60 px-5 py-4 text-sm sm:px-6">
                            <span class="font-semibold text-slate-600">Subtotal toko</span>
                            <strong class="text-[#0068d8]">
                                Rp{{ number_format($detailToko->sum(fn ($detail) => $detail->subtotal()), 0, ',', '.') }}
                            </strong>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Bar checkout nempel di bawah seperti Shopee --}}
            <div class="fixed inset-x-0 bottom-0 z-40 border-t border-blue-100 bg-white/95 shadow-[0_-12px_32px_rgba(18,49,78,0.12)] backdrop-blur">
                <div class="mx-auto flex w-full max-w-[1180px] flex-wrap items-center gap-3 px-4 py-3 sm:px-6">
                    <label class="flex cursor-pointer items-center gap-2 text-sm font-bold text-slate-700">
                        <input type="checkbox" id="pilih-semua"
                               class="h-5 w-5 rounded border-slate-300 text-[#0787f5] focus:ring-[#0787f5]"
                               checked>
                        Pilih Semua
                    </label>

                    <div class="ml-auto text-right">
                        <p class="text-xs font-semibold text-slate-500">
                            Total <span id="jumlah-terpilih">0</span> produk terpilih
                        </p>
                        <p id="total-terpilih" class="text-xl font-extrabold text-[#0068d8]">Rp0</p>
                    </div>

                    <button type="submit"
                            form="form-checkout"
                            id="tombol-checkout"
                            disabled
                            class="inline-flex min-h-12 items-center justify-center rounded-xl bg-[#0787f5] px-7 text-sm font-extrabold text-white transition hover:bg-[#0068d8] disabled:cursor-not-allowed disabled:opacity-50">
                        Checkout
                    </button>
                </div>

                <p class="mx-auto w-full max-w-[1180px] px-4 pb-3 text-right text-xs text-slate-400 sm:px-6">
                    Ongkir dan pembayaran dihitung di checkout.
                </p>
            </div>
        @endif
    </section>

    @if ($keranjang && $keranjang->detail->isNotEmpty())
        <script>
            const formatRupiah = (nilai) => 'Rp' + Math.round(nilai).toLocaleString('id-ID');
            const pilihSemua = document.getElementById('pilih-semua');
            const tombolCheckout = document.getElementById('tombol-checkout');
            const totalTerpilih = document.getElementById('total-terpilih');
            const jumlahTerpilih = document.getElementById('jumlah-terpilih');

            function perbaruiTotal() {
                let total = 0;
                let jumlah = 0;

                document.querySelectorAll('.pilih-produk:checked').forEach((checkbox) => {
                    total += parseFloat(checkbox.dataset.subtotal || 0);
                    jumlah += parseInt(checkbox.dataset.jumlah || 0, 10);
                });

                totalTerpilih.textContent = formatRupiah(total);
                jumlahTerpilih.textContent = jumlah;
                tombolCheckout.disabled = jumlah === 0;
                tombolCheckout.textContent = jumlah > 0 ? `Checkout (${jumlah})` : 'Checkout';

                const semuaProduk = document.querySelectorAll('.pilih-produk');
                const produkTerpilih = document.querySelectorAll('.pilih-produk:checked');
                pilihSemua.checked = semuaProduk.length > 0 && semuaProduk.length === produkTerpilih.length;
                pilihSemua.indeterminate = produkTerpilih.length > 0 && produkTerpilih.length < semuaProduk.length;

                document.querySelectorAll('.pilih-toko').forEach((checkboxToko) => {
                    const produkToko = document.querySelectorAll(`.pilih-produk[data-toko="${checkboxToko.dataset.toko}"]`);
                    const terpilihToko = document.querySelectorAll(`.pilih-produk[data-toko="${checkboxToko.dataset.toko}"]:checked`);
                    checkboxToko.checked = produkToko.length > 0 && produkToko.length === terpilihToko.length;
                    checkboxToko.indeterminate = terpilihToko.length > 0 && terpilihToko.length < produkToko.length;
                });
            }

            document.querySelectorAll('.pilih-produk').forEach((checkbox) => {
                checkbox.addEventListener('change', perbaruiTotal);
            });

            document.querySelectorAll('.pilih-toko').forEach((checkboxToko) => {
                checkboxToko.addEventListener('change', () => {
                    document.querySelectorAll(`.pilih-produk[data-toko="${checkboxToko.dataset.toko}"]`)
                        .forEach((checkbox) => checkbox.checked = checkboxToko.checked);
                    perbaruiTotal();
                });
            });

            pilihSemua.addEventListener('change', () => {
                document.querySelectorAll('.pilih-produk')
                    .forEach((checkbox) => checkbox.checked = pilihSemua.checked);
                perbaruiTotal();
            });

            perbaruiTotal();
        </script>
    @endif
@endsection