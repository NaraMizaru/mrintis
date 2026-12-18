@extends('layouts.app')
@section('title', 'Hasil Cek Ide Usaha — Mrintis')
@section('content')
<section class="mx-auto w-full max-w-[1180px] px-4 pb-14 pt-6 sm:px-6">
    @if (session('status'))
        <p class="mb-5 rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 text-sm font-bold text-emerald-700">
            {{ session('status') }}
        </p>
    @endif

    <a href="{{ route('dashboard') }}" class="inline-flex min-h-10 items-center text-sm font-bold text-[#0068d8] hover:text-[#0787f5]">
        ← Kembali ke dashboard
    </a>

    <div class="mt-4 overflow-hidden rounded-[28px] bg-gradient-to-br from-[#073b73] via-[#0068d8] to-[#0787f5] px-6 py-8 text-white shadow-[0_18px_42px_rgba(0,104,216,0.18)] sm:px-10 sm:py-10">
        <div class="flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">
            <div class="max-w-3xl">
                <p class="text-xs font-extrabold uppercase tracking-[0.22em] text-blue-100">Hasil Cek Ide Usaha</p>
                <h1 class="mt-4 text-4xl font-extrabold leading-[1.05] tracking-tight sm:text-5xl">
                    {{ $ideaCheck->kesimpulan }}
                </h1>
                <p class="mt-4 max-w-2xl text-base leading-7 text-blue-50">
                    {{ $ideaCheck->ide_usaha }}
                </p>
            </div>

            <div class="flex h-36 w-36 shrink-0 flex-col items-center justify-center rounded-full bg-[#ffe600] text-slate-950 shadow-[0_16px_34px_rgba(0,0,0,0.18)] sm:h-40 sm:w-40">
                <span class="text-5xl font-extrabold leading-none">{{ $ideaCheck->skor }}</span>
                <span class="mt-1 text-sm font-extrabold">/100</span>
            </div>
        </div>
    </div>

    <div class="mt-6 grid gap-5 lg:grid-cols-3">
        <article class="rounded-[24px] border border-blue-100 bg-white p-6 shadow-[0_10px_28px_rgba(18,49,78,0.05)]">
            <h2 class="text-base font-extrabold text-slate-900">Data yang dinilai</h2>

            <dl class="mt-5 divide-y divide-slate-100">
                <div class="pb-4">
                    <dt class="text-sm font-semibold text-slate-500">Modal awal</dt>
                    <dd class="mt-1 font-extrabold text-slate-900">{{ $ideaCheck->capitalLabel() }}</dd>
                </div>
                <div class="py-4">
                    <dt class="text-sm font-semibold text-slate-500">Lokasi</dt>
                    <dd class="mt-1 font-extrabold text-slate-900">{{ $ideaCheck->lokasi }}</dd>
                </div>
                <div class="pt-4">
                    <dt class="text-sm font-semibold text-slate-500">Keahlian</dt>
                    <dd class="mt-1 font-extrabold text-slate-900">{{ $ideaCheck->keahlian }}</dd>
                </div>
            </dl>
        </article>

        <article class="rounded-[24px] border border-blue-100 bg-white p-6 shadow-[0_10px_28px_rgba(18,49,78,0.05)]">
            <h2 class="text-base font-extrabold text-slate-900">Modal dan risiko</h2>

            <ul class="mt-5 space-y-4">
                @foreach ($ideaCheck->catatan_risiko as $note)
                    <li class="flex gap-3 text-sm leading-6 text-slate-600">
                        <span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-[#0787f5]"></span>
                        <span>{{ $note }}</span>
                    </li>
                @endforeach
            </ul>
        </article>

        <article class="rounded-[24px] border border-blue-100 bg-white p-6 shadow-[0_10px_28px_rgba(18,49,78,0.05)]">
            <h2 class="text-base font-extrabold text-slate-900">Langkah awal</h2>

            <ol class="mt-5 space-y-4">
                @foreach ($ideaCheck->langkah_awal as $step)
                    <li class="flex gap-3 text-sm leading-6 text-slate-600">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-blue-50 text-xs font-extrabold text-[#0068d8]">
                            {{ $loop->iteration }}
                        </span>
                        <span>{{ $step }}</span>
                    </li>
                @endforeach
            </ol>
        </article>
    </div>

    <div class="mt-6 flex flex-col gap-4 rounded-[24px] border border-blue-100 bg-white p-6 shadow-[0_10px_28px_rgba(18,49,78,0.05)] sm:flex-row sm:items-center sm:justify-between">
        <p class="max-w-2xl text-sm leading-6 text-slate-500">
            Penilaian ini adalah panduan awal berdasarkan data yang kamu isi, bukan jaminan usaha pasti berhasil.
        </p>

        <div class="flex shrink-0 flex-wrap gap-3">
            <a href="{{ route('idea.create') }}" class="inline-flex min-h-11 items-center rounded-xl bg-[#0787f5] px-5 text-sm font-bold text-white transition hover:bg-[#0068d8]">
                Cek Ide Lain
            </a>
            <a href="{{ route('marketplace') }}" class="inline-flex min-h-11 items-center rounded-xl bg-[#ffe600] px-5 text-sm font-extrabold text-slate-950 transition hover:bg-[#f5dc00]">
                Lihat Marketplace
            </a>
        </div>
    </div>
</section>
@endsection