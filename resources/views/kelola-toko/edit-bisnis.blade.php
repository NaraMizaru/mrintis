@extends('layouts.app')
@section('title', 'Edit Bisnis & Toko — Mrintis')
@section('content')
<section class="mx-auto w-full max-w-[980px] px-4 pb-14 pt-6 sm:px-6">
    <a href="{{ route('kelola-produk.index') }}" class="inline-flex min-h-10 items-center text-sm font-bold text-[#0068d8] hover:text-[#0787f5]">
        ← Kembali ke Kelola Produk
    </a>

    <div class="mt-4 overflow-hidden rounded-[28px] bg-gradient-to-br from-[#073b73] via-[#0068d8] to-[#0787f5] px-6 py-8 text-white shadow-[0_18px_42px_rgba(0,104,216,0.18)] sm:px-10">
        <p class="text-xs font-extrabold uppercase tracking-[0.22em] text-blue-100">{{ $usaha->toko->nama }}</p>
        <h1 class="mt-3 text-4xl font-extrabold leading-tight tracking-tight sm:text-5xl">Edit Bisnis & Toko</h1>
        <p class="mt-4 max-w-2xl text-base leading-7 text-blue-50">
            Perbarui data usaha dan tampilan toko yang dilihat pembeli di Marketplace.
        </p>
    </div>

    <form method="POST" action="{{ route('bisnis.update') }}" enctype="multipart/form-data"
          class="mt-6 rounded-[24px] border border-blue-100 bg-white p-6 shadow-[0_10px_28px_rgba(18,49,78,0.05)] sm:p-8">
        @csrf
        @method('PATCH')
        @include('kelola-toko.partials.form-bisnis')

        <button type="submit"
                class="mt-8 inline-flex min-h-12 w-full items-center justify-center rounded-xl bg-[#0787f5] px-6 text-sm font-extrabold text-white transition hover:bg-[#0068d8] sm:w-auto">
            Simpan Perubahan
        </button>
    </form>
</section>
@endsection