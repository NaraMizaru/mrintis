{{-- Halaman Tentang dengan tema yang sama seperti Beranda. --}}
@extends('layouts.app')

@section('title', 'Tentang Mrintis — Mulai, Kelola, Jualan')

@section('content')
    {{-- Bagian utama biru, sama seperti Beranda --}}
    <section class="mx-auto w-full max-w-[1180px] px-4 pt-5 sm:px-6 lg:px-0">
        <div class="relative overflow-hidden rounded-[28px] bg-[#0787f5] px-6 py-10 text-white shadow-[0_18px_45px_rgba(0,104,216,0.18)] sm:px-10 sm:py-12 lg:min-h-[420px] lg:px-14 lg:py-14">
            <img src="{{ asset('images/logo-mrintis.png') }}"
     alt="Logo Mrintis"
     class="pointer-events-none absolute -right-16 top-1/2 z-0 w-[270px] -translate-y-1/2 select-none drop-shadow-[0_24px_28px_rgba(0,60,120,0.28)] sm:-right-8 sm:w-[380px] lg:right-8 lg:w-[470px]">
        <div class="relative z-10 max-w-[760px]">
                <p class="text-sm font-extrabold uppercase tracking-[0.18em] text-white/80">
                    Tentang Rintis
                </p>

                <h1 class="mt-4 text-[52px] font-black leading-none tracking-[-0.04em] sm:text-[72px] lg:text-[84px]">
                    MRINTIS.
                </h1>

                <p class="mt-4 text-xl font-extrabold text-[#ffe600]">
                    Mulai, Kelola, Jualan.
                </p>

                <p class="mt-6 max-w-[680px] text-[15px] leading-7 text-white/90 sm:text-base">
                    Mrintis membantu pemula memulai usaha dari nol, UMKM mengelola dan menjual produknya,
                    dan distributor menjangkau pelaku usaha lokal, semua dalam satu platform.
                </p>

                <p class="mt-3 max-w-[680px] text-[15px] leading-7 text-white/90 sm:text-base">
                    Berawal dari Sukabumi, untuk usaha kecil Indonesia yang mau naik kelas.
                </p>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('marketplace') }}"
                       class="inline-flex min-h-11 items-center justify-center rounded-xl bg-white px-6 text-sm font-bold text-slate-900 transition hover:bg-blue-50">
                        Belanja Sekarang
                    </a>
                    <a href="{{ auth()->check() ? route('idea.create') : route('register') }}"
                       class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#ffe600] px-6 text-sm font-bold text-slate-900 transition hover:bg-yellow-300">
                        Bangun Bisnis
                    </a>
                </div>
            </div>

            {{-- Ruang kosong untuk logo nanti. --}}
            <div class="pointer-events-none absolute inset-y-0 right-0 hidden w-[34%] lg:block" aria-hidden="true"></div>
        </div>
    </section>

    {{-- Tiga kelompok pengguna --}}
    <section class="mt-10 bg-gradient-to-b from-[#eaf5ff] via-[#9fd2ff] to-[#0787f5] px-4 pb-16 pt-12 sm:px-6">
        <div class="mx-auto w-full max-w-[1180px]">
            <h2 class="text-center text-[30px] font-extrabold leading-tight tracking-[-0.02em] text-slate-900 sm:text-[40px]">
                Mrintis Dibuat untuk Siapa?
            </h2>

            <div class="mt-9 grid gap-5 md:grid-cols-3">
                <article class="flex min-h-[280px] flex-col rounded-[26px] bg-white p-7 shadow-[0_12px_30px_rgba(18,49,78,0.08)]">
                    <p class="text-sm font-extrabold text-[#0068d8]">01</p>
                    <h3 class="mt-5 text-lg font-bold leading-snug text-slate-900">
                        Saya Baru Mau Mulai Usaha
                    </h3>
                    <p class="mt-3 text-[15px] leading-6 text-slate-600">
                        Mulai dari mengecek apakah ide usahamu realistis sebelum mengeluarkan modal.
                    </p>
                    <a class="mt-auto inline-block pt-6 text-sm font-bold text-[#0068d8] hover:underline"
                       href="{{ auth()->check() ? route('idea.create') : route('register') }}">
                        Mulai dari cek ide →
                    </a>
                </article>

                <article class="flex min-h-[280px] flex-col rounded-[26px] bg-white p-7 shadow-[0_12px_30px_rgba(18,49,78,0.08)]">
                    <p class="text-sm font-extrabold text-[#0068d8]">02</p>
                    <h3 class="mt-5 text-lg font-bold leading-snug text-slate-900">
                        Saya Sudah Punya Usaha
                    </h3>
                    <p class="mt-3 text-[15px] leading-6 text-slate-600">
                        Lihat etalase pelaku usaha lokal di Marketplace dan siapkan langkah naik kelas berikutnya.
                    </p>
                    <a class="mt-auto inline-block pt-6 text-sm font-bold text-[#0068d8] hover:underline"
                       href="{{ route('marketplace') }}">
                        Lihat Marketplace →
                    </a>
                </article>

                <article class="flex min-h-[280px] flex-col rounded-[26px] bg-white p-7 shadow-[0_12px_30px_rgba(18,49,78,0.08)]">
                    <p class="text-sm font-extrabold text-[#0068d8]">03</p>
                    <h3 class="mt-5 text-lg font-bold leading-snug text-slate-900">
                        Saya Distributor
                    </h3>
                    <p class="mt-3 text-[15px] leading-6 text-slate-600">
                        Jangkau pelaku usaha lokal Sukabumi dalam satu platform yang sedang dibangun bertahap.
                    </p>
                    <a class="mt-auto inline-block pt-6 text-sm font-bold text-[#0068d8] hover:underline"
                       href="{{ route('register') }}">
                        Daftar Sekarang →
                    </a>
                </article>
            </div>
        </div>
    </section>
@endsection