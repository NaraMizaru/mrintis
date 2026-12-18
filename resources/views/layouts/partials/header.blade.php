{{--
    Header sederhana seperti referensi.
    Logo belum ditampilkan; nanti dapat ditambah di sisi kiri.
--}}
<header class="bg-white">
    <div class="mx-auto flex min-h-[72px] w-full max-w-[1180px] items-center justify-between px-4 sm:px-6 lg:px-0">
        <nav class="hidden items-center gap-9 text-[15px] font-medium text-slate-800 md:flex" aria-label="Navigasi utama">
            <a class="transition hover:text-[#0068d8]" href="{{ route('home') }}">Beranda</a>
            <a class="transition hover:text-[#0068d8]" href="{{ route('about') }}">Tentang</a>
            <a class="transition hover:text-[#0068d8]"
   href="{{ route('home') }}#fitur">Fitur</a>
            <a class="transition hover:text-[#0068d8]" href="{{ route('marketplace') }}">Marketplace</a>
        </nav>

        {{-- Di HP menu utama tetap memakai navigasi bawah. --}}
        <span class="text-lg font-extrabold tracking-tight text-slate-900 md:hidden">MRINTIS</span>

        <div class="flex items-center gap-3">
            @auth
                <a class="text-sm font-bold text-slate-900 hover:text-[#0068d8]" href="{{ route('dashboard') }}">
                    {{ auth()->user()->name }}
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="rounded-xl bg-[#ffe600] px-4 py-2 text-sm font-bold text-slate-900" type="submit">
                        Keluar
                    </button>
                </form>
        
            @endauth
        </div>
    </div>
</header>