@extends('layouts.app')

@section('title', 'Checkout — Mrintis')

@section('content')
    <section class="mx-auto w-full max-w-6xl px-4 py-6 sm:px-6 lg:px-8">
        @include('layouts.partials.header-marketplace')

        <a href="{{ route('keranjang.index') }}"
           class="mt-6 inline-flex text-sm font-bold text-[#0068d8] hover:underline">
            ← Kembali ke Keranjang
        </a>

        <div class="mt-4">
            <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-[#0068d8]">
                Marketplace Mrintis
            </p>
            <h1 class="mt-2 text-4xl font-extrabold tracking-tight text-slate-900">
                Checkout
            </h1>
            <p class="mt-2 text-sm leading-6 text-slate-600">
                Periksa alamat, pengiriman, dan pembayaran sebelum membuat pesanan.
            </p>
        </div>

        @if ($errors->any())
            <div class="mt-6 rounded-2xl border border-red-100 bg-red-50 px-5 py-4 text-sm font-bold text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('checkout.store') }}"
              class="mt-6 grid items-start gap-6 lg:grid-cols-[1fr_380px]">
            @csrf

            @foreach ($detailTerpilih as $detail)
                <input type="hidden" name="detail[]" value="{{ $detail->id }}">
            @endforeach

            <div class="space-y-6">
                {{-- Alamat penerima --}}
                <section class="rounded-[24px] border border-blue-100 bg-white p-6 shadow-[0_10px_28px_rgba(18,49,78,0.05)]">
                    <h2 class="text-xl font-extrabold text-slate-900">Alamat Penerima</h2>

                    <div class="mt-5 grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="nama_penerima" class="text-sm font-bold text-slate-700">
                                Nama penerima
                            </label>
                            <input id="nama_penerima" name="nama_penerima" type="text"
                                   value="{{ old('nama_penerima', auth()->user()->nama) }}"
                                   class="mt-2 min-h-12 w-full rounded-xl border border-slate-200 px-4 text-sm outline-none transition focus:border-[#0787f5] focus:ring-4 focus:ring-blue-100"
                                   required>
                        </div>

                        <div>
                            <label for="telepon_penerima" class="text-sm font-bold text-slate-700">
                                Nomor telepon / WhatsApp
                            </label>
                            <input id="telepon_penerima" name="telepon_penerima" type="tel"
                                   value="{{ old('telepon_penerima', auth()->user()->telepon) }}"
                                   placeholder="08xxxxxxxxxx"
                                   class="mt-2 min-h-12 w-full rounded-xl border border-slate-200 px-4 text-sm outline-none transition focus:border-[#0787f5] focus:ring-4 focus:ring-blue-100"
                                   required>
                        </div>
                    </div>

                    <div class="mt-5">
                        <label for="alamat_pengiriman" class="text-sm font-bold text-slate-700">
                            Alamat lengkap
                        </label>
                        <textarea id="alamat_pengiriman" name="alamat_pengiriman" rows="3"
                                  placeholder="Jalan, nomor rumah, RT/RW, kelurahan, kecamatan, kota"
                                  class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-[#0787f5] focus:ring-4 focus:ring-blue-100">{{ old('alamat_pengiriman', auth()->user()->alamat) }}</textarea>
                        <p class="mt-1.5 text-xs text-slate-500">
                            Wajib diisi kalau pesanan diantar.
                        </p>
                    </div>

                    <div class="mt-5">
                        <label for="catatan" class="text-sm font-bold text-slate-700">
                            Catatan untuk penjual <span class="font-semibold text-slate-400">(opsional)</span>
                        </label>
                        <textarea id="catatan" name="catatan" rows="2"
                                  placeholder="Contoh: seblak level pedas sedang"
                                  class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-[#0787f5] focus:ring-4 focus:ring-blue-100">{{ old('catatan') }}</textarea>
                    </div>
                </section>

                {{-- Metode pengiriman --}}
                <section class="rounded-[24px] border border-blue-100 bg-white p-6 shadow-[0_10px_28px_rgba(18,49,78,0.05)]">
                    <h2 class="text-xl font-extrabold text-slate-900">Metode Pengiriman</h2>

                    <div class="mt-5 grid gap-3 sm:grid-cols-2">
                        <label class="cursor-pointer rounded-2xl border border-blue-100 bg-blue-50/50 p-4">
                            <span class="flex items-start gap-3">
                                <input type="radio" name="metode_pengiriman" value="diantar"
                                       class="mt-1 h-4 w-4 accent-[#0787f5]"
                                       @checked(old('metode_pengiriman', 'diantar') === 'diantar')>
                                <span>
                                    <span class="block text-sm font-extrabold text-slate-900">Diantar</span>
                                    <span class="mt-1 block text-xs leading-5 text-slate-600">
                                        Ongkir Rp{{ number_format($ongkirPerToko, 0, ',', '.') }} per toko.
                                    </span>
                                </span>
                            </span>
                        </label>

                        <label class="cursor-pointer rounded-2xl border border-slate-200 p-4">
                            <span class="flex items-start gap-3">
                                <input type="radio" name="metode_pengiriman" value="ambil_sendiri"
                                       class="mt-1 h-4 w-4 accent-[#0787f5]"
                                       @checked(old('metode_pengiriman') === 'ambil_sendiri')>
                                <span>
                                    <span class="block text-sm font-extrabold text-slate-900">Ambil Sendiri</span>
                                    <span class="mt-1 block text-xs leading-5 text-slate-600">
                                        Ambil pesanan langsung di toko, tanpa ongkir.
                                    </span>
                                </span>
                            </span>
                        </label>
                    </div>
                </section>

                {{-- Metode pembayaran --}}
                <section class="rounded-[24px] border border-blue-100 bg-white p-6 shadow-[0_10px_28px_rgba(18,49,78,0.05)]">
                    <h2 class="text-xl font-extrabold text-slate-900">Metode Pembayaran</h2>
                    <p class="mt-1 text-xs leading-5 text-slate-500">
                        Untuk tahap ini pembayaran dicatat sebagai menunggu pembayaran.
                    </p>

                    <div class="mt-5 grid gap-3 sm:grid-cols-3">
                        @foreach ([
                            'qris' => 'QRIS',
                            'transfer' => 'Transfer Bank',
                            'tunai' => 'Tunai',
                        ] as $nilai => $label)
                            <label class="cursor-pointer rounded-2xl border border-slate-200 p-4">
                                <span class="flex items-center gap-3">
                                    <input type="radio" name="metode_pembayaran" value="{{ $nilai }}"
                                           class="h-4 w-4 accent-[#0787f5]"
                                           @checked(old('metode_pembayaran', 'qris') === $nilai)>
                                    <span class="text-sm font-extrabold text-slate-900">{{ $label }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                </section>

                {{-- Produk yang dibeli --}}
                <section class="rounded-[24px] border border-blue-100 bg-white p-6 shadow-[0_10px_28px_rgba(18,49,78,0.05)]">
                    <h2 class="text-xl font-extrabold text-slate-900">Produk yang Dibeli</h2>

                    <div class="mt-5 space-y-6">
                        @foreach ($detailPerToko as $detailToko)
                            @php
                                $toko = $detailToko->first()->produk->toko;
                            @endphp

                            <div>
                                <p class="text-sm font-extrabold text-slate-900">
                                    {{ $toko->nama }}
                                </p>
                                <p class="mt-0.5 text-xs text-slate-500">
                                    {{ $toko->usaha?->kota }}
                                </p>

                                <div class="mt-3 divide-y divide-slate-100">
                                    @foreach ($detailToko as $detail)
                                        <div class="flex items-center gap-4 py-3">
                                            @if ($detail->produk->foto)
                                                <img src="{{ asset('storage/'.$detail->produk->foto) }}"
                                                     alt="{{ $detail->produk->nama }}"
                                                     class="h-16 w-16 shrink-0 rounded-xl object-cover">
                                            @else
                                                <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-xl font-extrabold text-[#0068d8]">
                                                    {{ strtoupper(substr($detail->produk->nama, 0, 1)) }}
                                                </div>
                                            @endif

                                            <div class="min-w-0 flex-1">
                                                <p class="truncate text-sm font-extrabold text-slate-900">
                                                    {{ $detail->produk->nama }}
                                                </p>
                                                <p class="mt-1 text-xs text-slate-500">
                                                    {{ (int) $detail->jumlah }} ×
                                                    Rp{{ number_format($detail->produk->harga_dasar, 0, ',', '.') }}
                                                </p>
                                            </div>

                                            <p class="text-sm font-extrabold text-[#0068d8]">
                                                Rp{{ number_format((int) $detail->jumlah * $detail->produk->harga_dasar, 0, ',', '.') }}
                                            </p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            </div>

            {{-- Ringkasan pembayaran --}}
            <aside class="rounded-[24px] border border-blue-100 bg-white p-6 shadow-[0_10px_28px_rgba(18,49,78,0.05)] lg:sticky lg:top-6">
                <h2 class="text-xl font-extrabold text-slate-900">Ringkasan Pembayaran</h2>

                <dl class="mt-5 space-y-3 text-sm">
                    <div class="flex items-center justify-between gap-4">
                        <dt class="text-slate-600">Subtotal produk</dt>
                        <dd class="font-bold text-slate-900">
                            Rp{{ number_format($subtotal, 0, ',', '.') }}
                        </dd>
                    </div>

                    <div class="flex items-center justify-between gap-4">
                        <dt class="text-slate-600">
                            Ongkos kirim
                            <span class="block text-xs text-slate-400">{{ $jumlahToko }} toko</span>
                        </dt>
                        <dd id="ongkir-checkout" class="font-bold text-slate-900">
                            Rp{{ number_format($ongkirPerToko * $jumlahToko, 0, ',', '.') }}
                        </dd>
                    </div>

                    <div class="border-t border-slate-100 pt-4">
                        <div class="flex items-center justify-between gap-4">
                            <dt class="font-extrabold text-slate-900">Total bayar</dt>
                            <dd id="total-checkout" class="text-xl font-extrabold text-[#0068d8]">
                                Rp{{ number_format($subtotal + ($ongkirPerToko * $jumlahToko), 0, ',', '.') }}
                            </dd>
                        </div>
                    </div>
                </dl>

                <button type="submit"
                        class="mt-6 inline-flex min-h-12 w-full items-center justify-center rounded-xl bg-[#0787f5] px-5 text-sm font-extrabold text-white transition hover:bg-[#0068d8]">
                    Buat Pesanan
                </button>

                <p class="mt-3 text-center text-xs leading-5 text-slate-500">
                    Dengan membuat pesanan, stok produk barang akan langsung berkurang.
                </p>
            </aside>
        </form>
    </section>

    <script>
        (() => {
            const subtotal = {{ (int) $subtotal }};
            const ongkirPerToko = {{ (int) $ongkirPerToko }};
            const jumlahToko = {{ (int) $jumlahToko }};
            const ongkirEl = document.getElementById('ongkir-checkout');
            const totalEl = document.getElementById('total-checkout');
            const pilihanPengiriman = document.querySelectorAll('input[name="metode_pengiriman"]');

            const formatRupiah = (nilai) => 'Rp' + nilai.toLocaleString('id-ID');

            const perbaruiTotal = () => {
                const metode = document.querySelector('input[name="metode_pengiriman"]:checked')?.value;
                const ongkir = metode === 'diantar' ? ongkirPerToko * jumlahToko : 0;

                ongkirEl.textContent = formatRupiah(ongkir);
                totalEl.textContent = formatRupiah(subtotal + ongkir);
            };

            pilihanPengiriman.forEach((pilihan) => {
                pilihan.addEventListener('change', perbaruiTotal);
            });

            perbaruiTotal();
        })();
    </script>
@endsection