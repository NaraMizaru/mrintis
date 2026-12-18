@extends('layouts.app')

@section('title', 'Detail Pesanan — Mrintis')

@section('content')
    <section class="mx-auto w-full max-w-4xl px-4 py-6 sm:px-6 lg:px-8">
        @include('layouts.partials.header-marketplace')

        <a href="{{ route('pesanan.index') }}"
           class="mt-6 inline-flex text-sm font-bold text-[#0068d8] hover:underline">
            ← Kembali ke Pesanan Saya
        </a>

        <article class="mt-4 rounded-[24px] border border-blue-100 bg-white p-6 shadow-[0_10px_28px_rgba(18,49,78,0.05)] sm:p-8">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-extrabold uppercase tracking-[0.14em] text-[#0068d8]">
                        {{ $pesanan->nomor_pesanan }}
                    </p>
                    <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">
                        {{ $pesanan->toko->nama }}
                    </h1>
                    <p class="mt-1 text-sm text-slate-500">
                        {{ $pesanan->toko->usaha?->kota }}
                        · {{ $pesanan->dibuat_pada?->translatedFormat('d F Y, H:i') }} WIB
                    </p>
                </div>

                <span class="rounded-full bg-yellow-50 px-3 py-1.5 text-xs font-extrabold text-amber-700">
                    {{ ucfirst(str_replace('_', ' ', $pesanan->status)) }}
                </span>
            </div>

            <h2 class="mt-8 text-lg font-extrabold text-slate-900">Produk</h2>
            <div class="mt-3 divide-y divide-slate-100">
                @foreach ($pesanan->detail as $detail)
                    <div class="flex items-center justify-between gap-4 py-3 text-sm">
                        <span class="text-slate-700">
                            {{ $detail->nama_produk }}
                            <span class="text-slate-400">
                                × {{ (int) $detail->jumlah }}
                                · Rp{{ number_format($detail->harga_satuan, 0, ',', '.') }}
                            </span>
                        </span>
                        <span class="font-bold text-slate-900">
                            Rp{{ number_format($detail->subtotal, 0, ',', '.') }}
                        </span>
                    </div>
                @endforeach
            </div>

            <h2 class="mt-8 text-lg font-extrabold text-slate-900">Penerima</h2>
            <dl class="mt-3 space-y-2 text-sm">
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">Nama</dt>
                    <dd class="font-bold text-slate-900">{{ $pesanan->nama_penerima }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">Telepon</dt>
                    <dd class="font-bold text-slate-900">{{ $pesanan->telepon_penerima }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="shrink-0 text-slate-500">Alamat</dt>
                    <dd class="text-right font-bold text-slate-900">
                        {{ $pesanan->alamat_pengiriman ?: 'Ambil sendiri di toko' }}
                    </dd>
                </div>
                @if ($pesanan->catatan)
                    <div class="flex justify-between gap-4">
                        <dt class="shrink-0 text-slate-500">Catatan</dt>
                        <dd class="text-right font-bold text-slate-900">{{ $pesanan->catatan }}</dd>
                    </div>
                @endif
            </dl>

            <h2 class="mt-8 text-lg font-extrabold text-slate-900">Pembayaran & Pengiriman</h2>
            <dl class="mt-3 space-y-2 text-sm">
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">Subtotal</dt>
                    <dd class="font-bold text-slate-900">
                        Rp{{ number_format($pesanan->subtotal, 0, ',', '.') }}
                    </dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">Ongkos kirim</dt>
                    <dd class="font-bold text-slate-900">
                        Rp{{ number_format($pesanan->ongkos_kirim, 0, ',', '.') }}
                    </dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="font-extrabold text-slate-900">Total bayar</dt>
                    <dd class="font-extrabold text-[#0068d8]">
                        Rp{{ number_format($pesanan->total_bayar, 0, ',', '.') }}
                    </dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">Metode pembayaran</dt>
                    <dd class="font-bold uppercase text-slate-900">
                        {{ $pesanan->pembayaran?->metode }} · {{ $pesanan->pembayaran?->status }}
                    </dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">Metode pengiriman</dt>
                    <dd class="font-bold text-slate-900">
                        {{ $pesanan->metode_pengiriman === 'diantar' ? 'Diantar' : 'Ambil sendiri' }}
                        @if ($pesanan->pengiriman)
                            · {{ str_replace('_', ' ', $pesanan->pengiriman->status) }}
                        @endif
                    </dd>
                </div>
                @if ($pesanan->pengiriman?->nomor_resi)
                    <div class="flex justify-between gap-4">
                        <dt class="text-slate-500">Nomor resi</dt>
                        <dd class="font-bold text-slate-900">{{ $pesanan->pengiriman->nomor_resi }}</dd>
                    </div>
                @endif
            </dl>
        </article>
    </section>
@endsection