
@extends('layouts.app')
@section('title', 'Dashboard — Mrintis')
@section('content')
<div class="bg-[linear-gradient(180deg,#ffffff_0px,#eef6ff_180px,#bfe1ff_360px,#0787f5_470px,#eaf5ff_620px,#ffffff_820px)]">
    <section class="mx-auto w-full max-w-[1180px] px-4 pt-4 sm:px-6 lg:px-0">
        <div class="relative overflow-hidden rounded-[28px] bg-[#0787f5] px-6 py-9 text-white sm:px-10 sm:py-11 lg:min-h-[340px] lg:px-14 lg:py-12">
            <img src="{{ asset('images/logo-mrintis.png') }}"
     alt="Logo Mrintis"
     class="pointer-events-none absolute -right-10 top-1/2 z-0 w-[190px] -translate-y-1/2 select-none drop-shadow-[0_22px_26px_rgba(0,60,120,0.28)] sm:right-0 sm:w-[240px] lg:right-12 lg:w-[300px]">
        <div class="relative z-10">
                <form method="GET" action="{{ route('marketplace') }}" role="search" class="max-w-[285px]">
                    <label class="sr-only" for="dashboard-q">Cari produk dan jasa</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-3.5 w-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                        </span>
                        <input id="dashboard-q" name="q" type="search" placeholder="Cari Produk & Jasa disini" class="h-8 w-full rounded-full border-0 bg-white py-1.5 pl-9 pr-3 text-[11px] text-slate-900 outline-none placeholder:text-slate-400 focus:ring-4 focus:ring-white/40">
                    </div>
                </form>
                <h1 class="mt-6 text-[38px] font-extrabold leading-[1.02] tracking-[-0.03em] sm:text-[46px]">Halo<br>{{ $firstName }}</h1>
                <p class="mt-3 whitespace-nowrap text-[12px] font-medium text-white/90 sm:text-[13px]">Belanja Sekarang atau Bangun Bisnis Anda Sendiri</p>
            </div>
            <div class="pointer-events-none absolute inset-y-0 right-0 hidden w-[42%] lg:block" aria-hidden="true"></div>
        </div>
    </section>

    <section class="relative z-10 mt-14 w-full rounded-t-[40px] bg-gradient-to-b from-[#f7fbff] via-[#eef6ff] to-white px-4 pb-7 pt-8 shadow-[0_-14px_40px_rgba(18,49,78,0.10)] sm:px-6">
        <div class="mx-auto w-full max-w-[1180px]">
            <p class="text-[11px] font-extrabold uppercase tracking-[0.16em] text-[#0068d8]">Ruang Kerja</p>
            <h2 class="mt-1.5 text-[27px] font-extrabold tracking-[-0.02em] text-slate-900">Ringkasan bisnis</h2>
            <p class="mt-1.5 text-sm text-slate-600">Mulai usaha baru atau kelola bisnis yang sudah kamu jalankan.</p>

            <div class="mt-5 grid gap-4 lg:grid-cols-[1.7fr_1fr]">
                <article class="rounded-[20px] border border-blue-100 bg-white p-5 shadow-[0_8px_22px_rgba(18,49,78,0.05)]">
                    <span class="flex h-9 w-9 items-center justify-center rounded-[10px] bg-blue-50 text-base text-[#0068d8]" aria-hidden="true">▣</span>
                    <h3 class="mt-4 font-bold text-slate-900">Belum ada bisnis</h3>
                    <p class="mt-1.5 text-sm leading-6 text-slate-600">Buat bisnis baru dari nol atau daftarkan bisnis yang sudah berjalan.</p>
                    <div class="mt-5 flex flex-wrap gap-2.5">
                        <a href="{{ route('idea.create') }}" class="inline-flex min-h-9 items-center justify-center rounded-lg bg-[#0787f5] px-3.5 text-[13px] font-bold text-white transition hover:bg-[#0068d8]">+ Buat Bisnis</a>
                        <a href="{{ route('bisnis.create') }}" class="inline-flex min-h-9 items-center justify-center rounded-lg bg-blue-50 px-3.5 text-[13px] font-bold text-[#0068d8] transition hover:bg-blue-100">Daftarkan Bisnis</a>
                    </div>
                </article>
                <article class="rounded-[20px] border border-yellow-100 bg-[#fff7cc] p-5 shadow-[0_8px_22px_rgba(18,49,78,0.05)]">
                    <span class="flex h-9 w-9 items-center justify-center rounded-[10px] bg-white/70 text-base text-amber-500" aria-hidden="true">✦</span>
                    <h3 class="mt-4 font-bold text-slate-900">Baru mau mulai?</h3>
                    <p class="mt-1.5 text-sm leading-6 text-slate-600">Uji ide usaha dan cari tahu langkah pertama yang paling realistis.</p>
                    <a class="mt-4 inline-block text-[13px] font-bold text-[#0068d8] hover:underline" href="{{ route('idea.create') }}">Cek ide usaha →</a>
                </article>
            </div>

            @if ($latestIdeaChecks->isNotEmpty())
                <div class="mt-4 rounded-[20px] border border-blue-100 bg-white p-5">
                    <h3 class="font-bold text-slate-900">Hasil cek ide terakhir</h3>
                    <div class="mt-3 divide-y divide-slate-100">
                        @foreach ($latestIdeaChecks as $check)
    <div class="flex items-center gap-4 py-2.5">
        <a href="{{ route('idea.show', $check) }}" class="min-w-0 flex-1">
            <strong class="block truncate text-sm text-slate-900">{{ $check->idea }}</strong>
            <small class="text-slate-500">{{ $check->verdict }}</small>
        </a>

        <b class="shrink-0 text-[#0068d8]">{{ $check->score }}/100</b>

        <form method="POST" action="{{ route('idea.destroy', $check) }}"
              data-konfirmasi="Hapus hasil cek ide '{{ $check->idea }}'?"
              onsubmit="return confirm(this.dataset.konfirmasi)"
              class="shrink-0">
            @csrf
            @method('DELETE')

            <button type="submit"
                    class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-50 text-red-600 transition hover:bg-red-100"
                    aria-label="Hapus hasil cek ide {{ $check->idea }}"
                    title="Hapus">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                     stroke-width="1.8" stroke="currentColor" class="h-5 w-5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                </svg>
            </button>
        </form>
    </div>
@endforeach
                    </div>
                </div>
            @endif

            <p class="mt-10 text-[11px] font-extrabold uppercase tracking-[0.16em] text-[#0068d8]">Fitur Mrintis</p>
            <h2 class="mt-1.5 text-[27px] font-extrabold tracking-[-0.02em] text-slate-900">Alat untuk mengembangkan usahamu</h2>
            <p class="mt-1.5 text-sm text-slate-600">Dari mengecek ide sampai mengelola toko, pilih sesuai tahap usahamu.</p>
@php
    $sudahDaftarBisnis = auth()->user()
        ->usaha()
        ->whereHas('toko')
        ->exists();
@endphp
            <div class="mt-5 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
    @foreach ([
        ['✦', 'bg-yellow-50', 'text-amber-500', 'Cek Ide Usaha', 'Nilai ide berdasarkan modal, keahlian, dan daerahmu.', 'Cek ide →', route('idea.create')],
        ['▤', 'bg-blue-50', 'text-[#0068d8]', 'Rencana Usaha', 'Susun target pasar, cara jualan, dan sumber pendapatan.', 'Buka Rencana →', route('rencana-usaha.index')],
        ['✓', 'bg-emerald-50', 'text-emerald-600', 'Legalitas Usaha', 'Ketahui dokumen yang perlu disiapkan dan pantau prosesnya.', 'Buka Legalitas →', route('legalitas.index')],
        ['▦', 'bg-violet-50', 'text-violet-600', 'Kalkulator HPP', 'Hitung biaya produksi, harga jual, dan target balik modal.', 'Buka Kalkulator →', route('hpp.create')],
        ['↗', 'bg-teal-50', 'text-teal-600', 'Kelola Produk & Toko', $sudahDaftarBisnis ? 'Atur produk, stok, dan tampilan toko untuk Marketplace.' : 'Daftarkan bisnis dulu untuk membuka pengelolaan produk dan toko.', $sudahDaftarBisnis ? 'Kelola Toko →' : 'Daftarkan Bisnis →', $sudahDaftarBisnis ? route('kelola-produk.index') : route('bisnis.create')],
    ] as [$icon, $bg, $color, $title, $desc, $label, $url])
        <article class="rounded-[20px] border border-blue-100 bg-white p-5 shadow-[0_8px_22px_rgba(18,49,78,0.05)]">
            <span class="flex h-9 w-9 items-center justify-center rounded-[10px] {{ $bg }} text-base {{ $color }}" aria-hidden="true">{{ $icon }}</span>
            <h3 class="mt-4 font-bold text-slate-900">{{ $title }}</h3>
            <p class="mt-1.5 text-sm leading-6 text-slate-600">{{ $desc }}</p>
            @if ($url)
                <a class="mt-3.5 inline-block text-[13px] font-bold text-[#0068d8] hover:underline" href="{{ $url }}">{{ $label }}</a>
            @else
                <span class="mt-3.5 inline-block rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-bold text-slate-500">{{ $label }}</span>
            @endif
        </article>
    @endforeach
</div>

            <p class="mt-10 text-[11px] font-extrabold uppercase tracking-[0.16em] text-[#0068d8]">Marketplace</p>
            <h2 class="mt-1.5 text-[27px] font-extrabold tracking-[-0.02em] text-slate-900">Temukan kebutuhan bisnismu</h2>
            <p class="mt-1.5 text-sm text-slate-600">Cari produk, bahan baku, dan jasa dari pelaku usaha lokal.</p>

            <div class="mt-5 flex flex-col gap-4 rounded-[20px] bg-[#0787f5] p-5 text-white shadow-[0_12px_28px_rgba(0,104,216,0.16)] sm:flex-row sm:items-center">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#ffe600] text-xl text-slate-900" aria-hidden="true">▣</span>
                <div class="flex-1">
                    <h3 class="font-bold">Belanja dari usaha lokal</h3>
                    <p class="mt-0.5 text-[13px] text-white/85">Temukan kebutuhan usahamu sekaligus dukung UMKM.</p>
                </div>
                <a href="{{ route('marketplace') }}" class="inline-flex min-h-9 shrink-0 items-center justify-center rounded-lg bg-[#ffe600] px-4 text-[13px] font-bold text-slate-900 transition hover:bg-yellow-300">Jelajahi Marketplace →</a>
            </div>

        </div>
    </section>
</div>
@endsection