@extends('layouts.app')
@section('title', 'Buat Rencana Usaha — Mrintis')
@section('content')
<section class="mx-auto w-full max-w-[1180px] px-4 pb-14 pt-6 sm:px-6">
    <a href="{{ route('rencana-usaha.index') }}" class="inline-flex min-h-10 items-center text-sm font-bold text-[#0068d8] hover:text-[#0787f5]">
        ← Kembali ke Rencana Usaha
    </a>

    <div class="mt-4 overflow-hidden rounded-[28px] bg-gradient-to-br from-[#073b73] via-[#0068d8] to-[#0787f5] px-6 py-8 text-white shadow-[0_18px_42px_rgba(0,104,216,0.18)] sm:px-10">
        <p class="text-xs font-extrabold uppercase tracking-[0.22em] text-blue-100">Business Model Canvas</p>
        <h1 class="mt-3 text-4xl font-extrabold leading-tight tracking-tight sm:text-5xl">Buat Rencana Usaha</h1>
        <p class="mt-4 max-w-2xl text-base leading-7 text-blue-50">
            Jawab sembilan kotak ini dengan bahasa sederhana. Boleh belum lengkap,
            nanti bisa diedit lagi.
        </p>
    </div>

    <form method="POST" action="{{ route('rencana-usaha.store') }}" class="mt-6">
        @csrf
        @include('rencana-usaha.partials.form')

        <button type="submit"
                class="mt-6 inline-flex min-h-12 w-full items-center justify-center rounded-xl bg-[#0787f5] px-6 text-sm font-extrabold text-white transition hover:bg-[#0068d8] sm:w-auto">
            Simpan Rencana Usaha
        </button>
    </form>
</section>
@endsection