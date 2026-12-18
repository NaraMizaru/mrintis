{{-- Layout khusus masuk/daftar: tanpa header, footer, dan navigasi bawah. --}}
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#0787f5">
    <title>@yield('title', 'Masuk — Mrintis')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white font-sans text-slate-900 antialiased">
    <main class="min-h-screen">
        @yield('content')
    </main>
</body>
</html>