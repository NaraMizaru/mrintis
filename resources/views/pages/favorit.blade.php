@extends('layouts.app')
@section('title', 'Favorit — Mrintis')
@section('content')
<section class="mx-auto w-full max-w-[1180px] px-4 pb-14 pt-6 sm:px-6">
    @include('layouts.partials.header-marketplace')
    <a href="{{ route('marketplace') }}" class="inline-flex min-h-10 items-center text-sm font-bold text-[#0068d8] hover:text-[#0787f5]">
        ← Kembali ke Marketplace
    </a>

    <div class="mt-2">
        <p class="text-[11px] font-extrabold uppercase tracking-[0.16em] text-[#0068d8]">Marketplace Mrintis</p>
        <h1 class="mt-1.5 text-[32px] font-extrabold tracking-[-0.02em] text-slate-900">Produk Favorit</h1>
        <p class="mt-1 text-sm text-slate-600">Produk yang kamu tandai dengan ikon love.</p>
    </div>

    @if (session('status'))
        <p class="mt-6 rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 text-sm font-bold text-emerald-700">
            {{ session('status') }}
        </p>
    @endif

    @if ($daftarFavorit->isEmpty())
        <div class="mt-6 rounded-[24px] border border-dashed border-blue-200 bg-white px-6 py-14 text-center">
            <h2 class="text-xl font-extrabold text-slate-900">Belum ada produk favorit</h2>
            <p class="mx-auto mt-3 max-w-xl text-sm leading-6 text-slate-500">
                Klik ikon love di kanan atas kartu produk untuk menyimpannya di sini.
            </p>
            <a href="{{ route('marketplace') }}"
               class="mt-6 inline-flex min-h-11 items-center rounded-xl bg-[#0787f5] px-5 text-sm font-bold text-white transition hover:bg-[#0068d8]">
                Jelajahi Marketplace
            </a>
        </div>
    @else
        <div class="mt-6 grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-5">
            @foreach ($daftarFavorit as $favorit)
                @php $produk = $favorit->produk; @endphp

                <div class="relative">
                    <a href="{{ route('marketplace.show', $produk) }}"
                       class="flex h-full flex-col overflow-hidden rounded-[20px] border border-blue-100 bg-white shadow-[0_8px_22px_rgba(18,49,78,0.05)] transition hover:-translate-y-0.5 hover:shadow-[0_14px_30px_rgba(18,49,78,0.10)]">
                        @if ($produk->foto)
                            <img src="{{ asset('storage/' . $produk->foto) }}" alt="{{ $produk->nama }}" class="h-36 w-full object-cover sm:h-44">
                        @else
                            <div class="flex h-36 w-full items-center justify-center bg-blue-50 text-5xl font-extrabold text-[#0068d8] sm:h-44" aria-hidden="true">
                                {{ mb_strtoupper(mb_substr($produk->nama, 0, 1)) }}
                            </div>
                        @endif

                        <div class="flex flex-1 flex-col p-4">
                            <p class="text-xs font-bold text-[#0068d8]">
                                {{ $produk->kategori?->nama ?? $produk->toko->usaha?->kategori_usaha ?? ucfirst($produk->jenis) }}
                            </p>
                            <h2 class="mt-2 line-clamp-2 font-extrabold leading-snug text-slate-900">{{ $produk->nama }}</h2>
                            <p class="mt-1 truncate text-sm text-slate-500">{{ $produk->toko->nama }}</p>

                            <div class="mt-auto pt-4">
                                <p class="text-lg font-extrabold text-[#0068d8]">
                                    Rp{{ number_format($produk->harga_dasar, 0, ',', '.') }}
                                    <span class="text-xs font-semibold text-slate-400">/ {{ $produk->satuan }}</span>
                                </p>
                            </div>
                        </div>
                    </a>

                    <form method="POST" action="{{ route('favorit.toggle', $produk) }}"
                          class="absolute right-3 top-3 z-10">
                        @csrf
                        <button type="submit"
                                class="flex h-10 w-10 items-center justify-center rounded-full bg-white/95 text-red-500 shadow-[0_8px_20px_rgba(18,49,78,0.18)] transition hover:scale-105"
                                aria-label="Hapus dari favorit"
                                title="Hapus dari favorit">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-5 w-5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                            </svg>
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif
</section>
@endsection