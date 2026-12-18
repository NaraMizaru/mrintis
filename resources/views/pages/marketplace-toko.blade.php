@extends('layouts.app')
@section('title', $toko->nama . ' — Marketplace Mrintis')
@section('content')
<section class="mx-auto w-full max-w-[1180px] px-4 pb-14 pt-6 sm:px-6">
    @include('layouts.partials.header-marketplace')
    <a href="{{ route('marketplace') }}" class="mt-4 inline-flex min-h-10 items-center text-sm font-bold text-[#0068d8] hover:text-[#0787f5]">
    ← Kembali ke Marketplace
</a>
    {{-- Kepala toko --}}
    <div class="relative mt-3 overflow-hidden rounded-[28px] bg-[#064e7a] px-6 py-8 text-white shadow-[0_18px_42px_rgba(6,78,122,0.20)] sm:px-10">
        <div class="pointer-events-none absolute -right-16 -top-20 h-64 w-64 rounded-full bg-emerald-400/25" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-24 right-32 h-56 w-56 rounded-full bg-[#ffe600]/20" aria-hidden="true"></div>

        <div class="relative flex flex-wrap items-center gap-5">
            @if ($toko->logo)
                <img src="{{ asset('storage/' . $toko->logo) }}"
                     alt="Logo {{ $toko->nama }}"
                     class="h-24 w-24 rounded-[24px] bg-white object-cover ring-4 ring-white/30">
            @else
                <span class="flex h-24 w-24 items-center justify-center rounded-[24px] bg-white text-4xl font-extrabold text-[#0068d8] ring-4 ring-white/30" aria-hidden="true">
                    {{ mb_strtoupper(mb_substr($toko->nama, 0, 1)) }}
                </span>
            @endif

            <div class="min-w-0 flex-1">
                <p class="inline-flex rounded-full bg-white/15 px-3 py-1 text-xs font-extrabold uppercase tracking-[0.16em] text-blue-50">
                    {{ $toko->usaha?->kategori_usaha ?? 'Usaha lokal' }}
                    @if ($toko->usaha?->kota)
                        · {{ $toko->usaha->kota }}
                    @endif
                </p>

                <h1 class="mt-3 text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl">
                    {{ $toko->nama }}
                </h1>

                @if ($toko->deskripsi)
                    <p class="mt-3 max-w-2xl text-sm leading-6 text-blue-50">
                        {{ $toko->deskripsi }}
                    </p>
                @endif

                <div class="mt-4 flex flex-wrap gap-2 text-xs font-bold">
                    <span class="rounded-full bg-emerald-400/20 px-3 py-1.5 text-emerald-100">
                        {{ $toko->sedang_buka ? 'Sedang buka' : 'Sedang tutup' }}
                    </span>
                    <span class="rounded-full bg-white/15 px-3 py-1.5 text-blue-50">
                        {{ $daftarProduk->count() }} produk/jasa terbit
                    </span>
                    @if ($toko->telepon)
                        <span class="rounded-full bg-white/15 px-3 py-1.5 text-blue-50">
                            {{ $toko->telepon }}
                        </span>
                    @endif
                    @if ($toko->usaha?->nomor_nib)
    <span class="rounded-full bg-white/15 px-3 py-1.5 text-xs font-bold text-white">
        NIB: {{ $toko->usaha->nomor_nib }}
    </span>
@endif

@if ($toko->usaha?->nomor_bpom)
    <span class="rounded-full bg-white/15 px-3 py-1.5 text-xs font-bold text-white">
        BPOM: {{ $toko->usaha->nomor_bpom }}
    </span>
@endif
                </div>
            </div>
        </div>
    </div>

    <div class="mt-10 flex flex-wrap items-end justify-between gap-3">
        <h2 class="text-[24px] font-extrabold tracking-[-0.02em] text-slate-900">
            Produk <span class="text-[#0068d8]">{{ $toko->nama }}</span>
        </h2>
        <a href="{{ route('marketplace') }}" class="text-sm font-bold text-[#0068d8] hover:underline">
            Lihat Marketplace ›
        </a>
    </div>

    @if ($daftarProduk->isEmpty())
        <div class="mt-6 rounded-[24px] border border-dashed border-blue-200 bg-white px-6 py-12 text-center">
            <h3 class="text-xl font-extrabold text-slate-900">Belum ada produk terbit</h3>
            <p class="mx-auto mt-3 max-w-xl text-sm leading-6 text-slate-500">
                Toko ini belum menerbitkan produk atau jasa di Marketplace.
            </p>
        </div>
    @else
        <div class="mt-6 grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-5">
            @foreach ($daftarProduk as $produk)
                <div class="relative">
                    <a href="{{ route('marketplace.show', $produk) }}"
                       class="flex h-full flex-col overflow-hidden rounded-[20px] border border-blue-100 bg-white shadow-[0_8px_22px_rgba(18,49,78,0.05)] transition hover:-translate-y-0.5 hover:shadow-[0_14px_30px_rgba(18,49,78,0.10)]">
                        @if ($produk->foto)
                            <img src="{{ asset('storage/' . $produk->foto) }}"
                                 alt="{{ $produk->nama }}"
                                 class="h-36 w-full object-cover sm:h-44">
                        @else
                            <div class="flex h-36 w-full items-center justify-center bg-blue-50 text-5xl font-extrabold text-[#0068d8] sm:h-44" aria-hidden="true">
                                {{ mb_strtoupper(mb_substr($produk->nama, 0, 1)) }}
                            </div>
                        @endif

                        <div class="flex flex-1 flex-col p-4">
                            <p class="text-xs font-bold text-[#0068d8]">
                                {{ $produk->kategori?->nama ?? $toko->usaha?->kategori_usaha ?? ucfirst($produk->jenis) }}
                            </p>

                            <h3 class="mt-2 line-clamp-2 font-extrabold leading-snug text-slate-900">
                                {{ $produk->nama }}
                            </h3>

                            @if ($produk->deskripsi)
                                <p class="mt-2 line-clamp-2 text-sm leading-6 text-slate-500">
                                    {{ $produk->deskripsi }}
                                </p>
                            @endif

                            <div class="mt-auto pt-4">
                                <p class="text-lg font-extrabold text-[#0068d8]">
                                    Rp{{ number_format($produk->harga_dasar, 0, ',', '.') }}
                                    <span class="text-xs font-semibold text-slate-400">/ {{ $produk->satuan }}</span>
                                </p>

                                @if ($produk->jenis === 'barang')
                                    <p class="mt-1 text-xs font-semibold {{ (float) $produk->stok > 0 ? 'text-emerald-600' : 'text-red-600' }}">
                                        {{ (float) $produk->stok > 0
                                            ? 'Stok ' . rtrim(rtrim(number_format($produk->stok, 3, ',', '.'), '0'), ',') . ' ' . $produk->satuan
                                            : 'Stok habis' }}
                                    </p>
                                @else
                                    <p class="mt-1 text-xs font-semibold text-emerald-600">Jasa tersedia</p>
                                @endif
                            </div>
                        </div>
                    </a>

                    @auth
                        <form method="POST" action="{{ route('favorit.toggle', $produk) }}"
                              class="absolute right-3 top-3 z-10">
                            @csrf
                            <button type="submit"
                                    class="flex h-10 w-10 items-center justify-center rounded-full bg-white/95 shadow-[0_8px_20px_rgba(18,49,78,0.18)] transition hover:scale-105 {{ in_array($produk->id, $idProdukFavorit, true) ? 'text-red-500' : 'text-slate-500 hover:text-red-500' }}"
                                    aria-label="{{ in_array($produk->id, $idProdukFavorit, true) ? 'Hapus dari favorit' : 'Tambahkan ke favorit' }}"
                                    title="{{ in_array($produk->id, $idProdukFavorit, true) ? 'Hapus dari favorit' : 'Tambahkan ke favorit' }}">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     fill="{{ in_array($produk->id, $idProdukFavorit, true) ? 'currentColor' : 'none' }}"
                                     viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-5 w-5" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                                </svg>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                           class="absolute right-3 top-3 z-10 flex h-10 w-10 items-center justify-center rounded-full bg-white/95 text-slate-500 shadow-[0_8px_20px_rgba(18,49,78,0.18)] transition hover:scale-105 hover:text-red-500"
                           aria-label="Masuk untuk menambahkan ke favorit"
                           title="Masuk untuk menambahkan ke favorit">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-5 w-5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                            </svg>
                        </a>
                    @endauth
                </div>
            @endforeach
        </div>
    @endif
</section>
@endsection