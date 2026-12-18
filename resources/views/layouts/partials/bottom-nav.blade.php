{{--
    Navigasi bawah khusus HP.
    Target pengguna banyak memakai HP, jadi menu terpenting
    dibuat besar dan selalu mudah dijangkau jempol.
--}}
<nav class="bottom-nav" aria-label="Navigasi bawah">
    <a href="{{ route('home') }}" @class(['active' => request()->routeIs('home', 'about')])>
        <span aria-hidden="true">⌂</span>Beranda
    </a>
    <a href="{{ route('marketplace') }}" @class(['active' => request()->routeIs('marketplace')])>
        <span aria-hidden="true">▦</span>Belanja
    </a>
    <a href="{{ auth()->check() ? route('dashboard') : route('login') }}"
       @class(['active' => request()->routeIs('dashboard', 'idea.*')])>
        <span aria-hidden="true">✦</span>Usaha
    </a>
    <a href="{{ auth()->check() ? route('dashboard') : route('login') }}"
       @class(['active' => request()->routeIs('login', 'register')])>
        <span aria-hidden="true">●</span>{{ auth()->check() ? 'Akun' : 'Masuk' }}
    </a>
</nav>
