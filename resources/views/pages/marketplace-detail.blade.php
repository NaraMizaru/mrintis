@extends('layouts.app')
@section('title', $produk->nama . ' — Marketplace Mrintis')
@section('content')
<section class="mx-auto w-full max-w-[1180px] px-4 pb-14 pt-6 sm:px-6">
    @include('layouts.partials.header-marketplace')
    <a href="{{ route('marketplace') }}" class="inline-flex min-h-10 items-center text-sm font-bold text-[#0068d8] hover:text-[#0787f5]">
        ← Kembali ke Marketplace
    </a>

    <div class="mt-4 grid gap-6 lg:grid-cols-[minmax(0,1.05fr)_minmax(0,0.95fr)]">
        {{-- Foto produk --}}
        <div class="overflow-hidden rounded-[28px] border border-blue-100 bg-white shadow-[0_10px_28px_rgba(18,49,78,0.05)]">
            @if ($produk->foto)
                <img src="{{ asset('storage/' . $produk->foto) }}"
                     alt="{{ $produk->nama }}"
                     class="h-full min-h-[320px] w-full object-cover sm:min-h-[460px]">
            @else
                <div class="flex min-h-[320px] w-full items-center justify-center bg-blue-50 text-8xl font-extrabold text-[#0068d8] sm:min-h-[460px]" aria-hidden="true">
                    {{ mb_strtoupper(mb_substr($produk->nama, 0, 1)) }}
                </div>
            @endif
        </div>

        {{-- Informasi produk --}}
        <article class="rounded-[28px] border border-blue-100 bg-white p-6 shadow-[0_10px_28px_rgba(18,49,78,0.05)] sm:p-8">
            <p class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#0068d8]">
                {{ $produk->kategori?->nama ?? $produk->toko->usaha?->kategori_usaha ?? ucfirst($produk->jenis) }}
            </p>

            <h1 class="mt-3 text-4xl font-extrabold leading-tight tracking-tight text-slate-950">
                {{ $produk->nama }}
            </h1>

            <p class="mt-3 text-sm font-semibold text-slate-500">
                {{ $produk->toko->nama }}
                @if ($produk->toko->usaha?->kota)
                    · {{ $produk->toko->usaha->kota }}
                @endif
            </p>

            <p class="mt-6 text-3xl font-extrabold text-[#0068d8]">
                Rp{{ number_format($produk->harga_dasar, 0, ',', '.') }}
                <span class="text-sm font-semibold text-slate-400">/ {{ $produk->satuan }}</span>
            </p>

            @if ($produk->jenis === 'barang')
                <p class="mt-3 inline-flex rounded-full {{ (float) $produk->stok > 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }} px-3 py-1 text-sm font-bold">
                    {{ (float) $produk->stok > 0
                        ? 'Stok tersedia: ' . rtrim(rtrim(number_format($produk->stok, 3, ',', '.'), '0'), ',') . ' ' . $produk->satuan
                        : 'Stok habis' }}
                </p>
            @else
                <p class="mt-3 inline-flex rounded-full bg-emerald-50 px-3 py-1 text-sm font-bold text-emerald-700">
                    Jasa tersedia
                </p>
            @endif

            @if ($produk->deskripsi)
                <div class="mt-7 border-t border-slate-100 pt-6">
                    <h2 class="font-extrabold text-slate-900">Deskripsi</h2>
                    <p class="mt-3 whitespace-pre-line text-sm leading-7 text-slate-600">
                        {{ $produk->deskripsi }}
                    </p>
                </div>
            @endif

            <div class="mt-7 rounded-2xl bg-slate-50 p-5">
                <div class="flex items-start gap-4">
                    @if ($produk->toko->logo)
                        <img src="{{ asset('storage/' . $produk->toko->logo) }}"
                             alt="Logo {{ $produk->toko->nama }}"
                             class="h-14 w-14 shrink-0 rounded-2xl object-cover">
                    @else
                        <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-blue-50 text-xl font-extrabold text-[#0068d8]" aria-hidden="true">
                            {{ mb_strtoupper(mb_substr($produk->toko->nama, 0, 1)) }}
                        </span>
                    @endif

                    <div class="min-w-0">
                        <h2 class="truncate font-extrabold text-slate-900">{{ $produk->toko->nama }}</h2>
                        <p class="mt-1 text-sm text-slate-500">
                            {{ $produk->toko->usaha?->kategori_usaha ?? 'Usaha lokal' }}
                            @if ($produk->toko->usaha?->kota)
                                · {{ $produk->toko->usaha->kota }}
                            @endif
                        </p>
                        <p class="mt-2 text-xs font-bold {{ $produk->toko->sedang_buka ? 'text-emerald-600' : 'text-red-600' }}">
                            {{ $produk->toko->sedang_buka ? 'Toko sedang buka' : 'Toko sedang tutup' }}
                        </p>
                    </div>
                </div>

                @if ($produk->toko->deskripsi)
                    <p class="mt-4 text-sm leading-6 text-slate-500">
                        {{ $produk->toko->deskripsi }}
                    </p>
                @endif
            </div>

            @if (session('status'))
    <p class="mt-7 rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 text-sm font-bold text-emerald-700">
        {{ session('status') }}
    </p>
@endif

@auth
    <form method="POST" action="{{ route('keranjang.store', $produk) }}" class="mt-7">
        @csrf

        <label for="jumlah-beli" class="text-sm font-semibold text-slate-900">
            Jumlah
        </label>
        <div class="mt-2 flex items-center gap-3">
            <input id="jumlah-beli" name="jumlah" type="number"
       min="1" step="1" value="1" inputmode="numeric"
       @if ($produk->jenis === 'barang') max="{{ (int) floor((float) $produk->stok) }}" @endif
       class="h-12 w-32 rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
            <span class="text-sm font-semibold text-slate-500">{{ $produk->satuan }}</span>
        </div>

        <div class="mt-5 grid gap-3 sm:grid-cols-2">
            <button type="submit"
                    class="inline-flex min-h-12 items-center justify-center rounded-xl bg-blue-50 px-5 text-sm font-extrabold text-[#0068d8] transition hover:bg-blue-100">
                + Keranjang
            </button>

            <button type="submit" name="beli_sekarang" value="1"
                    class="inline-flex min-h-12 items-center justify-center rounded-xl bg-[#0787f5] px-5 text-sm font-extrabold text-white transition hover:bg-[#0068d8]">
                Beli Sekarang
            </button>
        </div>
    </form>
@else
    <a href="{{ route('login') }}"
       class="mt-7 inline-flex min-h-12 w-full items-center justify-center rounded-xl bg-[#0787f5] px-5 text-sm font-extrabold text-white transition hover:bg-[#0068d8]">
        Masuk untuk Membeli
    </a>
@endauth
        </article>
    </div>

    @if ($produkLain->isNotEmpty())
        <div class="mt-12">
            <p class="text-[11px] font-extrabold uppercase tracking-[0.16em] text-[#0068d8]">Dari Toko yang Sama</p>
            <h2 class="mt-1.5 text-[27px] font-extrabold tracking-[-0.02em] text-slate-900">
                Produk Lainnya
            </h2>
        </div>

        <div class="mt-6 grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-5">
            @foreach ($produkLain as $item)
                <a href="{{ route('marketplace.show', $item) }}"
                   class="overflow-hidden rounded-[20px] border border-blue-100 bg-white shadow-[0_8px_22px_rgba(18,49,78,0.05)] transition hover:-translate-y-0.5 hover:shadow-[0_14px_30px_rgba(18,49,78,0.10)]">
                    @if ($item->foto)
                        <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama }}" class="h-36 w-full object-cover sm:h-44">
                    @else
                        <div class="flex h-36 w-full items-center justify-center bg-blue-50 text-5xl font-extrabold text-[#0068d8] sm:h-44" aria-hidden="true">
                            {{ mb_strtoupper(mb_substr($item->nama, 0, 1)) }}
                        </div>
                    @endif

                    <div class="p-4">
                        <h3 class="line-clamp-2 font-extrabold leading-snug text-slate-900">{{ $item->nama }}</h3>
                        <p class="mt-2 font-extrabold text-[#0068d8]">
                            Rp{{ number_format($item->harga_dasar, 0, ',', '.') }}
                            <span class="text-xs font-semibold text-slate-400">/ {{ $item->satuan }}</span>
                        </p>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</section>
@endsection