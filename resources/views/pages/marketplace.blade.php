@extends('layouts.app')
@section('title', 'Marketplace — Mrintis')
@section('content')
<section class="relative mx-auto w-full max-w-[1180px] px-4 pb-14 pt-6 sm:px-6">
 @include('layouts.partials.header-marketplace')

    {{-- Chip kategori --}}
    <nav class="mt-5 flex gap-3 overflow-x-auto pb-1" aria-label="Kategori Marketplace">
        @foreach ($kategori as $namaKategori)
            <a href="{{ route('marketplace', array_filter(['q' => $kataKunci, 'kategori' => $namaKategori === 'Semua' ? null : $namaKategori])) }}"
               class="inline-flex min-h-10 shrink-0 items-center gap-1 whitespace-nowrap rounded-full px-4 text-sm font-bold transition {{ $kategoriAktif === $namaKategori ? 'bg-[#ffe600] text-slate-950' : 'bg-white text-slate-700 ring-1 ring-blue-100 hover:bg-blue-50' }}">
                {{ $namaKategori }}
                <span aria-hidden="true">⌄</span>
            </a>
        @endforeach
    </nav>


       {{-- Banner promo Marketplace --}}
<a href="#produk"
   class="mt-6 block overflow-hidden rounded-[28px] shadow-[0_18px_45px_rgba(0,80,150,0.16)]"
   aria-label="Lihat produk promo Marketplace Mrintis">
    <img src="{{ asset('images/banner-promo.png') }}"
         alt="Promo akhir tahun, belanja lebih hemat di Marketplace Mrintis"
         class="block h-auto w-full object-cover">
</a>

    {{-- Produk dari database --}}
    <div id="produk-marketplace" class="mt-10 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h2 class="text-[24px] font-extrabold tracking-[-0.02em] text-slate-900">
                Penawaran terbaik <span class="text-[#0068d8]">Usaha Lokal</span>
            </h2>
            <p class="mt-1.5 text-sm text-slate-600">
                {{ $daftarProduk->count() }} produk/jasa terbit
                @if ($kataKunci !== '')
                    untuk pencarian “{{ $kataKunci }}”
                @endif
                @if ($kategoriAktif !== 'Semua')
                    dalam kategori {{ $kategoriAktif }}
                @endif
            </p>
        </div>

        <a href="{{ route('marketplace') }}" class="text-sm font-bold text-[#0068d8] hover:underline">
            Lihat Semua ›
        </a>
    </div>

    @if ($daftarProduk->isEmpty())
        <div class="mt-6 rounded-[24px] border border-dashed border-blue-200 bg-white px-6 py-12 text-center">
            <h3 class="text-xl font-extrabold text-slate-900">Belum ada produk yang cocok</h3>
            <p class="mx-auto mt-3 max-w-xl text-sm leading-6 text-slate-500">
                Coba kata pencarian atau kategori lain. Produk baru akan tampil
                setelah pemilik toko menerbitkannya dari Kelola Produk & Toko.
            </p>
            <a href="{{ route('marketplace') }}"
               class="mt-6 inline-flex min-h-11 items-center rounded-xl bg-[#0787f5] px-5 text-sm font-bold text-white transition hover:bg-[#0068d8]">
                Tampilkan Semua
            </a>
        </div>
    @else
    <div class="mt-6 grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-5">
        @foreach ($daftarProduk as $produk)
            <div class="relative">
                <div class="flex h-full flex-col overflow-hidden rounded-[20px] border border-blue-100 bg-white shadow-[0_8px_22px_rgba(18,49,78,0.05)] transition hover:-translate-y-0.5 hover:shadow-[0_14px_30px_rgba(18,49,78,0.10)]">
                <a href="{{ route('marketplace.show', $produk) }}"
                   class="absolute inset-0 z-[1] rounded-[20px]"
                    aria-label="Lihat {{ $produk->nama }}"></a>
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
                            {{ $produk->kategori?->nama ?? $produk->toko->usaha?->kategori_usaha ?? ucfirst($produk->jenis) }}
                        </p>

                        <h3 class="mt-2 line-clamp-2 font-extrabold leading-snug text-slate-900">
                            {{ $produk->nama }}
                        </h3>

                       <p class="relative z-[2] mt-1 w-fit max-w-full truncate text-sm text-slate-500">
    <a href="{{ route('marketplace.toko', $produk->toko) }}"
       class="font-semibold hover:text-[#0068d8] hover:underline">{{ $produk->toko->nama }}</a>
    @if ($produk->toko->usaha?->kota)
        · {{ $produk->toko->usaha->kota }}
    @endif
</p>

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
                </div>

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

    {{-- Kategori utama seperti referensi --}}
    <div class="mt-12 flex flex-wrap items-end justify-between gap-3">
        <h2 class="text-[24px] font-extrabold tracking-[-0.02em] text-slate-900">
            Belanja dari <span class="text-[#0068d8]">Kategori Utama</span>
        </h2>
        <a href="{{ route('marketplace') }}" class="text-sm font-bold text-[#0068d8] hover:underline">
            Lihat Semua ›
        </a>
    </div>

    <div class="mt-6 grid grid-cols-4 gap-3 sm:gap-4 lg:grid-cols-8">
    @foreach ($kategoriUtama as $item)
        <a href="{{ route('marketplace', ['kategori' => $item['nama']]) }}"
           class="group rounded-[20px] border border-blue-100 bg-white px-2 py-4 text-center shadow-[0_8px_22px_rgba(18,49,78,0.05)] transition hover:-translate-y-0.5 hover:border-blue-200 hover:shadow-[0_14px_30px_rgba(18,49,78,0.10)] {{ $kategoriAktif === $item['nama'] ? 'ring-2 ring-[#0787f5]' : '' }}">
            <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full {{ $item['warna'] }} text-[28px] transition group-hover:scale-105 sm:h-16 sm:w-16 sm:text-[32px]" aria-hidden="true">
                {{ $item['ikon'] }}
            </span>

            <span class="mt-3 block text-sm font-extrabold leading-tight text-slate-800">
                {{ $item['nama'] }}
            </span>

            <span class="mt-1 block text-xs font-semibold {{ $item['jumlah'] > 0 ? 'text-[#0068d8]' : 'text-slate-400' }}">
                {{ $item['jumlah'] > 0 ? $item['jumlah'] . ' produk' : 'Segera hadir' }}
            </span>
        </a>
    @endforeach
</div>

    {{-- Toko lokal pilihan dari database --}}
    <div class="mt-12 flex flex-wrap items-end justify-between gap-3">
        <h2 class="text-[24px] font-extrabold tracking-[-0.02em] text-slate-900">
            Toko <span class="text-[#0068d8]">Lokal Pilihan</span>
        </h2>
        <a href="{{ route('marketplace') }}" class="text-sm font-bold text-[#0068d8] hover:underline">
            Lihat Semua ›
        </a>
    </div>

    @if ($daftarToko->isEmpty())
        <div class="mt-6 rounded-[24px] border border-dashed border-blue-200 bg-white px-6 py-10 text-center">
            <p class="text-sm leading-6 text-slate-500">
                Belum ada toko dengan produk terbit.
            </p>
        </div>
    @else
        <div class="mt-6 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($daftarToko as $toko)
                <article class="rounded-[24px] border border-blue-100 bg-white p-6 shadow-[0_8px_22px_rgba(18,49,78,0.05)]">
                    <div class="flex items-start gap-4">
                        @if ($toko->logo)
                            <img src="{{ asset('storage/' . $toko->logo) }}"
                                 alt="Logo {{ $toko->nama }}"
                                 class="h-14 w-14 shrink-0 rounded-2xl object-cover">
                        @else
                            <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-blue-50 text-xl font-extrabold text-[#0068d8]" aria-hidden="true">
                                {{ mb_strtoupper(mb_substr($toko->nama, 0, 1)) }}
                            </span>
                        @endif

                        <div class="min-w-0">
                            <h3 class="truncate font-extrabold text-slate-900">
    <a href="{{ route('marketplace.toko', $toko) }}" class="hover:text-[#0068d8] hover:underline">
        {{ $toko->nama }}
    </a>
</h3>
                            <p class="mt-1 text-sm text-slate-500">
                                {{ $toko->usaha?->kategori_usaha ?? 'Usaha lokal' }}
                                @if ($toko->usaha?->kota)
                                    · {{ $toko->usaha->kota }}
                                @endif
                            </p>
                            <p class="mt-2 text-xs font-bold {{ $toko->sedang_buka ? 'text-emerald-600' : 'text-red-600' }}">
                                {{ $toko->sedang_buka ? 'Sedang buka' : 'Sedang tutup' }}
                            </p>
                        </div>
                    </div>

                    @if ($toko->deskripsi)
                        <p class="mt-4 line-clamp-3 text-sm leading-6 text-slate-500">
                            {{ $toko->deskripsi }}
                        </p>
                    @endif

                    <a href="{{ route('marketplace.toko', $toko) }}"
   class="mt-5 inline-flex min-h-10 items-center rounded-lg bg-blue-50 px-4 text-sm font-bold text-[#0068d8] transition hover:bg-blue-100">
    Kunjungi Toko
</a>
                </article>
            @endforeach
        </div>
    @endif

    {{-- Kebutuhan harian seperti referensi --}}
    <div class="mt-12 flex flex-wrap items-end justify-between gap-3">
        <h2 class="text-[24px] font-extrabold tracking-[-0.02em] text-slate-900">
            Kebutuhan <span class="text-[#0068d8]">Harian</span>
        </h2>
        <a href="{{ route('marketplace', ['q' => 'kebutuhan']) }}" class="text-sm font-bold text-[#0068d8] hover:underline">
            Lihat Semua ›
        </a>
    </div>

   @php
    $kebutuhanHarian = [
        ['nama' => 'Bahan Dapur', 'ikon' => '🧂', 'warna' => 'bg-amber-50', 'keterangan' => 'Bumbu & bahan masak', 'cari' => 'bahan dapur'],
        ['nama' => 'Sayur & Buah', 'ikon' => '🥬', 'warna' => 'bg-emerald-50', 'keterangan' => 'Segar dari petani lokal', 'cari' => 'sayur'],
        ['nama' => 'Makanan', 'ikon' => '🍰', 'warna' => 'bg-orange-50', 'keterangan' => 'Kue & camilan rumahan', 'cari' => 'makanan'],
        ['nama' => 'Minuman', 'ikon' => '🥤', 'warna' => 'bg-sky-50', 'keterangan' => 'Kopi, teh & minuman segar', 'cari' => 'minuman'],
        ['nama' => 'Kebersihan', 'ikon' => '🧼', 'warna' => 'bg-cyan-50', 'keterangan' => 'Sabun & kebutuhan rumah', 'cari' => 'kebersihan'],
        ['nama' => 'Kerajinan', 'ikon' => '🧺', 'warna' => 'bg-pink-50', 'keterangan' => 'Produk buatan pengrajin', 'cari' => 'kerajinan'],
    ];
@endphp

<div class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
    @foreach ($kebutuhanHarian as $item)
        <a href="{{ route('marketplace', ['q' => $item['cari']]) }}"
           class="group rounded-[20px] border border-blue-100 bg-white p-4 text-center shadow-[0_8px_22px_rgba(18,49,78,0.05)] transition hover:-translate-y-0.5 hover:border-blue-200 hover:shadow-[0_14px_30px_rgba(18,49,78,0.10)]">
            <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full {{ $item['warna'] }} text-[32px] transition group-hover:scale-105" aria-hidden="true">
                {{ $item['ikon'] }}
            </span>

            <strong class="mt-4 block text-sm font-extrabold text-slate-900">
                {{ $item['nama'] }}
            </strong>

            <small class="mt-1 block text-xs font-semibold leading-5 text-slate-500">
                {{ $item['keterangan'] }}
            </small>
        </a>
    @endforeach
</div>
</section>

@endsection