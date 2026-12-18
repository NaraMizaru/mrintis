@extends('layouts.app')
@section('title', 'Rencana Usaha — Mrintis')
@section('content')
<section class="mx-auto w-full max-w-[1180px] px-4 pb-14 pt-6 sm:px-6">
    <a href="{{ route('dashboard') }}" class="inline-flex min-h-10 items-center text-sm font-bold text-[#0068d8] hover:text-[#0787f5]">
        ← Kembali ke dashboard
    </a>

    <div class="mt-4 flex flex-col gap-5 overflow-hidden rounded-[28px] bg-gradient-to-br from-[#073b73] via-[#0068d8] to-[#0787f5] px-6 py-8 text-white shadow-[0_18px_42px_rgba(0,104,216,0.18)] sm:px-10 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="text-xs font-extrabold uppercase tracking-[0.22em] text-blue-100">Business Model Canvas</p>
            <h1 class="mt-3 text-4xl font-extrabold leading-tight tracking-tight sm:text-5xl">Rencana Usaha</h1>
            <p class="mt-4 max-w-2xl text-base leading-7 text-blue-50">
                Susun siapa pelangganmu, apa yang kamu jual, bagaimana cara menjualnya,
                dan dari mana usaha mendapat uang.
            </p>
        </div>

        <a href="{{ route('rencana-usaha.create') }}"
           class="inline-flex min-h-12 shrink-0 items-center justify-center rounded-xl bg-[#ffe600] px-6 text-sm font-extrabold text-slate-950 transition hover:bg-yellow-300">
            + Buat Rencana Baru
        </a>
    </div>

    @if (session('status'))
        <p class="mt-6 rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 text-sm font-bold text-emerald-700">
            {{ session('status') }}
        </p>
    @endif

    @if ($daftarRencana->isEmpty())
        <div class="mt-6 rounded-[24px] border border-dashed border-blue-200 bg-white px-6 py-12 text-center">
            <h2 class="text-xl font-extrabold text-slate-900">Belum ada rencana usaha</h2>
            <p class="mx-auto mt-3 max-w-xl text-sm leading-6 text-slate-500">
                Mulai dari nama usaha dan isi sembilan kotak Business Model Canvas.
                Tidak harus langsung lengkap, bisa disimpan dan dilanjutkan nanti.
            </p>
            <a href="{{ route('rencana-usaha.create') }}"
               class="mt-6 inline-flex min-h-11 items-center rounded-xl bg-[#0787f5] px-5 text-sm font-bold text-white transition hover:bg-[#0068d8]">
                Buat Rencana Pertama
            </a>
        </div>
    @else
        <div class="mt-6 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($daftarRencana as $rencana)
                <article class="flex flex-col rounded-[24px] border border-blue-100 bg-white p-6 shadow-[0_10px_28px_rgba(18,49,78,0.05)]">
                    <p class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#0068d8]">
                        {{ $rencana->jenis_usaha ?: 'Usaha' }}
                    </p>
                    <h2 class="mt-3 text-xl font-extrabold leading-snug text-slate-900">
                        {{ $rencana->nama_usaha }}
                    </h2>

                    <div class="mt-5">
                        <div class="flex items-center justify-between text-xs font-bold text-slate-500">
                            <span>Kelengkapan BMC</span>
                            <span>{{ $rencana->persenTerisi() }}%</span>
                        </div>
                        <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full bg-[#0787f5]" style="width: {{ $rencana->persenTerisi() }}%"></div>
                        </div>
                    </div>

                    <p class="mt-5 line-clamp-3 text-sm leading-6 text-slate-500">
                        {{ $rencana->nilai_ditawarkan ?: 'Nilai yang ditawarkan belum diisi.' }}
                    </p>

                    <div class="mt-6 flex gap-3 pt-1">
                        <a href="{{ route('rencana-usaha.show', $rencana) }}"
                           class="inline-flex min-h-10 flex-1 items-center justify-center rounded-lg bg-[#0787f5] px-4 text-sm font-bold text-white transition hover:bg-[#0068d8]">
                            Lihat
                        </a>
                        <a href="{{ route('rencana-usaha.edit', $rencana) }}"
                           class="inline-flex min-h-10 flex-1 items-center justify-center rounded-lg bg-blue-50 px-4 text-sm font-bold text-[#0068d8] transition hover:bg-blue-100">
                            Edit
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>
@endsection