@extends('layouts.app')

@section('title', 'Pesanan Saya — Mrintis')

@section('content')
    <section class="mx-auto w-full max-w-5xl px-4 py-6 sm:px-6 lg:px-8">
        @include('layouts.partials.header-marketplace')

        <div class="mt-6 flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-[#0068d8]">
                    Marketplace Mrintis
                </p>
                <h1 class="mt-2 text-4xl font-extrabold tracking-tight text-slate-900">
                    Pesanan Saya
                </h1>
                <p class="mt-2 text-sm text-slate-600">
                    Lihat status pembayaran, pengiriman, dan rincian pesananmu.
                </p>
            </div>

            <a href="{{ route('marketplace') }}"
               class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#0787f5] px-5 text-sm font-extrabold text-white transition hover:bg-[#0068d8]">
                Belanja Lagi
            </a>
        </div>

        @if ($daftarPesanan->isEmpty())
            <div class="mt-6 rounded-[24px] border border-dashed border-blue-200 bg-white px-6 py-14 text-center">
                <h2 class="text-xl font-extrabold text-slate-900">Belum ada pesanan</h2>
                <p class="mx-auto mt-2 max-w-xl text-sm leading-6 text-slate-500">
                    Pesanan yang kamu buat dari Marketplace akan muncul di halaman ini.
                </p>
                <a href="{{ route('marketplace') }}"
                   class="mt-6 inline-flex min-h-11 items-center justify-center rounded-xl bg-[#0787f5] px-5 text-sm font-extrabold text-white transition hover:bg-[#0068d8]">
                    Jelajahi Marketplace
                </a>
            </div>
        @else
            <div class="mt-6 space-y-5">
                @foreach ($daftarPesanan as $pesanan)
                    <article class="rounded-[24px] border border-blue-100 bg-white p-6 shadow-[0_10px_28px_rgba(18,49,78,0.05)]">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <p class="text-xs font-extrabold uppercase tracking-[0.14em] text-[#0068d8]">
                                    {{ $pesanan->nomor_pesanan }}
                                </p>
                                <h2 class="mt-2 text-xl font-extrabold text-slate-900">
                                    {{ $pesanan->toko->nama }}
                                </h2>
                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $pesanan->dibuat_pada?->translatedFormat('d F Y, H:i') }} WIB
                                </p>
                            </div>

                            <span class="rounded-full bg-yellow-50 px-3 py-1.5 text-xs font-extrabold text-amber-700">
                                {{ ucfirst(str_replace('_', ' ', $pesanan->status)) }}
                            </span>
                        </div>

                        <div class="mt-5 divide-y divide-slate-100">
                            @foreach ($pesanan->detail as $detail)
                                <div class="flex items-center justify-between gap-4 py-3 text-sm">
                                    <span class="text-slate-700">
                                        {{ $detail->nama_produk }}
                                        <span class="text-slate-400">× {{ (int) $detail->jumlah }}</span>
                                    </span>
                                    <span class="font-bold text-slate-900">
                                        Rp{{ number_format($detail->subtotal, 0, ',', '.') }}
                                    </span>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-4 flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 pt-4">
                            <div class="text-sm">
                                <p class="text-slate-500">
                                    Pembayaran:
                                    <span class="font-bold uppercase text-slate-900">
                                        {{ $pesanan->pembayaran?->metode }}
                                    </span>
                                    · {{ $pesanan->pembayaran?->status }}
                                </p>
                                <p class="mt-1 text-slate-500">
                                    Pengiriman:
                                    <span class="font-bold text-slate-900">
                                        {{ $pesanan->metode_pengiriman === 'diantar' ? 'Diantar' : 'Ambil sendiri' }}
                                    </span>
                                    @if ($pesanan->pengiriman)
                                        · {{ str_replace('_', ' ', $pesanan->pengiriman->status) }}
                                    @endif
                                </p>
                            </div>

                            <div class="text-right">
                                <p class="text-xs font-semibold text-slate-500">Total bayar</p>
                                <p class="text-xl font-extrabold text-[#0068d8]">
                                    Rp{{ number_format($pesanan->total_bayar, 0, ',', '.') }}
                                </p>
                                <a href="{{ route('pesanan.show', $pesanan) }}"
                                   class="mt-2 inline-flex text-sm font-extrabold text-[#0068d8] hover:underline">
                                    Lihat detail →
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $daftarPesanan->links() }}
            </div>
        @endif
    </section>
@endsection