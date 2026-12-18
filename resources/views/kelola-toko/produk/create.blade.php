@extends('layouts.app')
@section('title', 'Tambah Produk — Mrintis')
@section('content')
<section class="mx-auto w-full max-w-[980px] px-4 pb-14 pt-6 sm:px-6">
    <a href="{{ route('kelola-produk.index') }}" class="inline-flex min-h-10 items-center text-sm font-bold text-[#0068d8] hover:text-[#0787f5]">
        ← Kembali ke Produk & Stok
    </a>

    <div class="mt-4 overflow-hidden rounded-[28px] bg-gradient-to-br from-[#073b73] via-[#0068d8] to-[#0787f5] px-6 py-8 text-white shadow-[0_18px_42px_rgba(0,104,216,0.18)] sm:px-10">
        <p class="text-xs font-extrabold uppercase tracking-[0.22em] text-blue-100">{{ $toko->nama }}</p>
        <h1 class="mt-3 text-4xl font-extrabold leading-tight tracking-tight sm:text-5xl">Tambah Produk</h1>
        <p class="mt-4 max-w-2xl text-base leading-7 text-blue-50">
            Isi harga modal, harga jual, dan stok awal. Produk berstatus terbit langsung tampil di Marketplace.
        </p>
    </div>

    <form method="POST" action="{{ route('kelola-produk.store') }}" enctype="multipart/form-data" class="mt-6">
        @csrf
        @include('kelola-toko.produk.partials.form')

        <button type="submit"
                class="mt-6 inline-flex min-h-12 w-full items-center justify-center rounded-xl bg-[#0787f5] px-6 text-sm font-extrabold text-white transition hover:bg-[#0068d8] sm:w-auto">
            Simpan Produk
        </button>
    </form>
</section>
@endsection