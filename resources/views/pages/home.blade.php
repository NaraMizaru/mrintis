{{--
    Beranda Mrintis.
    Logo/ornamen M kuning sengaja belum ditampilkan.
    Nanti tempatnya ada di sisi kanan hero, tinggal isi dari assets.
--}}
@extends('layouts.app')

@section('title', 'Mrintis — Belanja Sekarang atau Bangun Bisnis Anda Sendiri')

@section('content')
    {{-- Bagian utama biru --}}
    <section class="mx-auto w-full max-w-[1180px] px-4 pt-5 sm:px-6 lg:px-0">
       <div class="relative overflow-hidden rounded-[28px] bg-[#0787f5] px-6 py-10 text-white shadow-[0_18px_45px_rgba(0,104,216,0.18)] sm:px-10 sm:py-12 lg:min-h-[360px] lg:px-14 lg:py-14">
    <img src="{{ asset('images/logo-mrintis.png') }}"
         alt="Logo Mrintis"
         class="pointer-events-none absolute -right-16 top-1/2 z-0 w-[280px] -translate-y-1/2 select-none drop-shadow-[0_24px_28px_rgba(0,60,120,0.28)] sm:-right-8 sm:w-[400px] lg:right-6 lg:w-[500px]">

    <div class="relative z-10 max-w-[560px]">
        <h1 class="text-[38px] font-extrabold leading-[1.08] tracking-[-0.03em] sm:text-[52px] lg:text-[58px]">
            Belanja Sekarang<br>
            atau Bangun Bisnis<br>
            Anda Sendiri
        </h1>

                <p class="mt-5 max-w-[500px] text-[15px] leading-6 text-white/90 sm:text-base">
                    Punya ide tapi bingung langkah pertamanya? Di Mrintis, kamu bisa cek ide usahamu,
                    hitung modal dan harga jual, urus legalitas, cari bahan baku lokal, sampai membuka
                    toko di Marketplace.
                </p>

                <div class="mt-7 flex flex-wrap gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="inline-flex min-h-11 items-center justify-center rounded-xl bg-white px-6 text-sm font-bold text-slate-900 transition hover:bg-blue-50">
                            Buka Dashboard
                        </a>
                        <a href="{{ route('idea.create') }}"
                           class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#ffe600] px-6 text-sm font-bold text-slate-900 transition hover:bg-yellow-300">
                            Cek Ide Usaha
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="inline-flex min-h-11 items-center justify-center rounded-xl bg-white px-6 text-sm font-bold text-slate-900 transition hover:bg-blue-50">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                           class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#ffe600] px-6 text-sm font-bold text-slate-900 transition hover:bg-yellow-300">
                            Daftar
                        </a>
                    @endauth
                </div>
            </div>

            {{-- Ruang kosong untuk logo nanti. Jangan isi ornamen M dulu. --}}
            <div class="pointer-events-none absolute inset-y-0 right-0 hidden w-[42%] lg:block" aria-hidden="true"></div>
        </div>
    </section>

    {{-- Lima kartu masalah --}}
    <section id="fitur" class="mt-10 scroll-mt-24 bg-gradient-to-b from-[#eaf5ff] via-[#9fd2ff] to-[#0787f5] px-4 pb-16 pt-12 sm:px-6">
        <div class="mx-auto w-full max-w-[1180px]">
            <h2 class="text-center text-[30px] font-extrabold leading-tight tracking-[-0.02em] text-slate-900 sm:text-[40px]">
                Usaha Mau Jalan Tapi Bingung Mulai Dari Mana?
            </h2>

            <div class="mt-9 grid gap-5 md:grid-cols-6">
                <article class="rounded-[26px] bg-white p-7 shadow-[0_12px_30px_rgba(18,49,78,0.08)] md:col-span-2">
                    <p class="text-sm font-extrabold text-[#0068d8]">01</p>
                    <h3 class="mt-5 text-lg font-bold leading-snug text-slate-900">Punya ide, tapi takut modal habis sia-sia?</h3>
                    <p class="mt-3 text-[15px] leading-6 text-slate-600">
                        Ceritakan modal, keahlian, dan daerahmu. Rintis bantu menilai ide mana yang paling
                        realistis dijalankan, lengkap dengan perkiraan modal dan risikonya sebelum kamu keluar uang.
                    </p>
                    <a class="mt-5 inline-block text-sm font-bold text-[#0068d8] hover:underline"
                       href="{{ auth()->check() ? route('idea.create') : route('register') }}">Cek ide usaha →</a>
                </article>

                <article class="rounded-[26px] bg-white p-7 shadow-[0_12px_30px_rgba(18,49,78,0.08)] md:col-span-2">
                    <p class="text-sm font-extrabold text-[#0068d8]">02</p>
                    <h3 class="mt-5 text-lg font-bold leading-snug text-slate-900">Ide sudah ada, tapi rencananya masih di kepala?</h3>
                    <p class="mt-3 text-[15px] leading-6 text-slate-600">
                        Susun rencana usahamu selangkah demi selangkah dengan panduan yang gampang diikuti.
                        Siapa pembelinya, jualnya di mana, untungnya dari mana, semua lebih jelas dalam satu halaman.
                    </p>
                    <a href="{{ route('rencana-usaha.index') }}"
   class="mt-5 inline-flex text-sm font-extrabold text-[#0068d8] hover:underline">
    Susun rencana usaha →
</a>
                </article>

                <article class="rounded-[26px] bg-white p-7 shadow-[0_12px_30px_rgba(18,49,78,0.08)] md:col-span-2">
                    <p class="text-sm font-extrabold text-[#0068d8]">03</p>
                    <h3 class="mt-5 text-lg font-bold leading-snug text-slate-900">Mau usaha resmi, tapi urus legalitas terasa ribet?</h3>
                    <p class="mt-3 text-[15px] leading-6 text-slate-600">
                        Ikuti panduan langkah demi langkah, centang dokumen yang sudah siap, dan lanjutkan kapan saja.
                        Usaha resmi bukan lagi urusan yang bikin pusing sendirian.
                    </p>
                   <a href="{{ route('legalitas.index') }}"
   class="mt-5 inline-flex text-sm font-extrabold text-[#0068d8] hover:underline">
    Urus legalitas usaha →
</a>
                </article>

                <article class="rounded-[26px] bg-white p-7 shadow-[0_12px_30px_rgba(18,49,78,0.08)] md:col-span-3">
                    <p class="text-sm font-extrabold text-[#0068d8]">04</p>
                    <h3 class="mt-5 text-lg font-bold leading-snug text-slate-900">Sudah jualan, tapi untungnya nggak pernah jelas?</h3>
                    <p class="mt-3 text-[15px] leading-6 text-slate-600">
                        Hitung HPP dan harga jual yang masuk akal dalam hitungan menit. Kamu jadi tahu berapa laba
                        per produk dan berapa yang harus terjual supaya balik modal, tanpa nebak-nebak harga.
                    </p>
                    <a href="{{ route('hpp.create') }}"
   class="mt-5 inline-flex text-sm font-extrabold text-[#0068d8] hover:underline">
    Hitung HPP dan harga jual →
</a>
                </article>

                <article class="rounded-[26px] bg-white p-7 shadow-[0_12px_30px_rgba(18,49,78,0.08)] md:col-span-3">
                    <p class="text-sm font-extrabold text-[#0068d8]">05</p>
                    <h3 class="mt-5 text-lg font-bold leading-snug text-slate-900">Sudah punya produk, tapi bingung jual dan kelolanya?</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-600">
    Buka etalase tokomu di Marketplace, kelola produk dan stok yang menipis,
    lalu tampilkan produkmu supaya lebih mudah ditemukan pembeli.
</p>
                    <a href="{{ route('kelola-produk.index') }}"
   class="mt-5 inline-flex text-sm font-extrabold text-[#0068d8] hover:underline">
    Kelola produk & toko →
</a>
                </article>
            </div>
        </div>
    </section>
@endsection