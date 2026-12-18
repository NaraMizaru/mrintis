{{--
    Header khusus area Marketplace.
    Dipakai bersama oleh Marketplace, halaman toko, detail produk,
    keranjang, dan favorit agar kodenya tidak diulang di setiap halaman.
--}}
<div class="relative z-50 flex items-center gap-3">
    <form method="GET" action="{{ route('marketplace') }}" role="search" class="min-w-0 flex-1">
        <label class="sr-only" for="header-marketplace-q">Cari produk, jasa, atau toko</label>
        <div class="relative">
            <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-slate-400" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-5 w-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
            </span>
            <input id="header-marketplace-q" name="q" type="search"
                   value="{{ $kataKunci ?? '' }}"
                   placeholder="Cari produk, jasa, atau toko"
                   class="h-11 w-full rounded-full border border-blue-100 bg-white py-2 pl-12 pr-4 text-sm text-slate-900 shadow-[0_8px_22px_rgba(18,49,78,0.05)] outline-none placeholder:text-slate-400 focus:border-[#0787f5] focus:ring-4 focus:ring-blue-100">
            @if (($kategoriAktif ?? 'Semua') !== 'Semua')
                <input type="hidden" name="kategori" value="{{ $kategoriAktif }}">
            @endif
        </div>
    </form>

    <div class="flex shrink-0 items-center gap-2 sm:gap-3">
        <a href="{{ route('favorit.index') }}"
           class="flex h-11 w-11 items-center justify-center rounded-full {{ request()->routeIs('favorit.index') ? 'bg-red-50 text-red-500' : 'bg-white text-slate-700' }} ring-1 ring-blue-100 transition hover:bg-blue-50"
           aria-label="Favorit">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-5 w-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
            </svg>
        </a>

        @auth
           @php
    $keranjangAktif = auth()->user()->keranjang()
        ->where('status', 'aktif')
        ->with('detail')
        ->first();

    $jumlahKeranjang = $keranjangAktif
        ? (int) $keranjangAktif->detail->sum('jumlah')
        : 0;
@endphp

<a href="{{ route('keranjang.index') }}"
   class="relative flex h-11 w-11 items-center justify-center rounded-full {{ request()->routeIs('keranjang.index') ? 'bg-blue-50 text-[#0068d8]' : 'bg-white text-slate-700' }} ring-1 ring-blue-100 transition hover:bg-blue-50"
   aria-label="Keranjang belanja{{ $jumlahKeranjang > 0 ? ', ' . $jumlahKeranjang . ' produk' : '' }}">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-5 w-5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
    </svg>

    @if ($jumlahKeranjang > 0)
        <span class="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-red-500 px-1 text-[11px] font-extrabold leading-none text-white ring-2 ring-white">
            {{ $jumlahKeranjang > 99 ? '99+' : $jumlahKeranjang }}
        </span>
    @endif
</a>

@php
    $jumlahPesananAktif = auth()->check()
        ? \App\Models\Pesanan::query()
            ->where('id_pembeli', auth()->id())
            ->whereIn('status', ['menunggu_pembayaran', 'diproses', 'dikirim'])
            ->count()
        : 0;
@endphp

<a href="{{ route('pesanan.index') }}"
   class="relative flex h-12 w-12 shrink-0 items-center justify-center rounded-full border border-blue-100 bg-white text-slate-700 transition hover:border-blue-200 hover:text-[#0068d8]"
   aria-label="Pesanan Saya"
   title="Pesanan Saya">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
         stroke-width="1.8" stroke="currentColor"
         class="h-6 w-6 shrink-0" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round"
              d="M9 12h3.75M9 8.25h6.75M5.25 3h13.5v18l-2.25-1.5L14.25 21l-2.25-1.5L9.75 21l-2.25-1.5L5.25 21V3Z" />
    </svg>

    @if ($jumlahPesananAktif > 0)
        <span class="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-red-500 px-1 text-[11px] font-extrabold leading-none text-white ring-2 ring-white">
            {{ $jumlahPesananAktif > 99 ? '99+' : $jumlahPesananAktif }}
        </span>
    @endif
</a>
        @else
            <a href="{{ route('login') }}"
               class="relative flex h-11 w-11 items-center justify-center rounded-full bg-white text-slate-700 ring-1 ring-blue-100 transition hover:bg-blue-50"
               aria-label="Masuk untuk melihat keranjang">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-5 w-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                </svg>
            </a>
        @endauth

        @auth
            <div class="relative" data-dropdown-akun>
                <button type="button" data-tombol-dropdown-akun
                        class="flex h-11 w-11 items-center justify-center overflow-hidden rounded-full bg-[#0787f5] text-sm font-extrabold text-white ring-2 ring-white"
                        aria-haspopup="true" aria-expanded="false" aria-label="Menu akun {{ auth()->user()->nama }}">
                    @if (auth()->user()->foto)
                        <img src="{{ asset('storage/' . auth()->user()->foto) }}" alt="{{ auth()->user()->nama }}" class="h-full w-full object-cover">
                    @else
                        {{ mb_strtoupper(mb_substr(auth()->user()->nama, 0, 1)) }}
                    @endif
                </button>

                <div data-menu-dropdown-akun
                     class="absolute right-0 top-full z-[100] mt-3 hidden w-64 overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-[0_18px_42px_rgba(18,49,78,0.16)]">
                    <div class="border-b border-slate-100 px-5 py-4">
                        <p class="truncate font-extrabold text-slate-900">{{ auth()->user()->nama }}</p>
                        <p class="mt-0.5 truncate text-sm text-slate-500">{{ auth()->user()->email }}</p>
                    </div>

                    <a href="{{ route('profile') }}" class="block px-5 py-3 text-sm font-bold text-slate-700 transition hover:bg-blue-50 hover:text-[#0068d8]">
                        Profil
                    </a>
                    
                    <a href="{{ route('dashboard') }}" class="block px-5 py-3 text-sm font-bold text-slate-700 transition hover:bg-blue-50 hover:text-[#0068d8]">
                        Kembali ke Dashboard
                    </a>
                    

                    <form method="POST" action="{{ route('logout') }}" class="border-t border-slate-100">
                        @csrf
                        <button type="submit" class="block w-full px-5 py-3 text-left text-sm font-bold text-red-600 transition hover:bg-red-50">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        @else
            <a href="{{ route('login') }}"
               class="inline-flex min-h-11 shrink-0 items-center rounded-full bg-[#0787f5] px-5 text-sm font-bold text-white transition hover:bg-[#0068d8]">
                Masuk
            </a>
        @endauth
    </div>
</div>