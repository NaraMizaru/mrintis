{{--
    Layout utama Mrintis.

    Semua halaman memakai kerangka ini agar header, footer,
    navigasi bawah HP, Tailwind, dan JavaScript konsisten.
    Isi setiap halaman masuk melalui @yield('content').
--}}
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="description" content="Mrintis — Belanja sekarang atau bangun bisnis Anda sendiri. Mulai, kelola, jualan.">
    <meta name="theme-color" content="#008cff">
    <title>@yield('title', 'Mrintis — Mulai, Kelola, Jualan')</title>

    {{-- Tailwind dan JavaScript diproses Vite; hasil build ada di public/build. --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="icon" href="{{ asset('images/ornament-m.webp') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-mrintis.png') }}">
</head>
<body class="min-h-screen">
    <a class="skip-link" href="#isi">Lewati ke isi halaman</a>
@unless (request()->routeIs(
    'marketplace',
    'marketplace.show',
    'marketplace.toko',
    'keranjang.index',
    'favorit.index',
    'profile',
    'checkout*',
    'pesanan*'
))
    @include('layouts.partials.header')
@endunless
    {{-- Pesan sukses dari controller, contoh setelah daftar atau cek ide. --}}
    @if (session('success'))
        <div class="page-container flash-wrap" role="status">
            <p class="flash flash-success">{{ session('success') }}</p>
        </div>
    @endif

    <main id="isi">
        @yield('content')
    </main>

    @include('layouts.partials.footer')
    @include('layouts.partials.bottom-nav')

</body>
</html>
