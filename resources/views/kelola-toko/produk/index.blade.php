@extends('layouts.app')
@section('title', 'Kelola Produk & Toko — Mrintis')
@section('content')
<section class="mx-auto w-full max-w-[1180px] px-4 pb-14 pt-6 sm:px-6">
    <a href="{{ route('dashboard') }}" class="inline-flex min-h-10 items-center text-sm font-bold text-[#0068d8] hover:text-[#0787f5]">
        ← Kembali ke Dashboard
    </a>

    <div class="mt-4 flex flex-col gap-5 overflow-hidden rounded-[28px] bg-gradient-to-br from-[#073b73] via-[#0068d8] to-[#0787f5] px-6 py-8 text-white shadow-[0_18px_42px_rgba(0,104,216,0.18)] sm:px-10 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="text-xs font-extrabold uppercase tracking-[0.22em] text-blue-100">{{ $toko->nama }}</p>
            <h1 class="mt-3 text-4xl font-extrabold leading-tight tracking-tight sm:text-5xl">Kelola Produk & Toko</h1>
            <p class="mt-4 max-w-2xl text-base leading-7 text-blue-50">
                Tambahkan produk untuk ditampilkan di Marketplace, atur harga dan stok,
                lalu kelola tampilan tokomu.
            </p>
        </div>

        <div class="flex shrink-0 flex-wrap gap-3">
            <a href="{{ route('bisnis.edit') }}"
               class="inline-flex min-h-12 items-center justify-center rounded-xl bg-white/15 px-6 text-sm font-extrabold text-white ring-1 ring-white/30 transition hover:bg-white/25">
                Edit Bisnis & Toko
            </a>

            <a href="{{ route('kelola-produk.create') }}"
               class="inline-flex min-h-12 items-center justify-center rounded-xl bg-[#ffe600] px-6 text-sm font-extrabold text-slate-950 transition hover:bg-yellow-300">
                + Tambah Produk
            </a>
        </div>
    </div>

    @if (session('status'))
        <p class="mt-6 rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 text-sm font-bold text-emerald-700">
            {{ session('status') }}
        </p>
    @endif

    @if ($daftarProduk->isEmpty())
        <div class="mt-6 rounded-[24px] border border-dashed border-blue-200 bg-white px-6 py-12 text-center">
            <h2 class="text-xl font-extrabold text-slate-900">Belum ada produk</h2>
            <p class="mx-auto mt-3 max-w-xl text-sm leading-6 text-slate-500">
                Tambahkan produk pertama supaya tampil di Marketplace dan stoknya terpantau.
            </p>
            <a href="{{ route('kelola-produk.create') }}"
               class="mt-6 inline-flex min-h-11 items-center rounded-xl bg-[#0787f5] px-5 text-sm font-bold text-white transition hover:bg-[#0068d8]">
                Tambah Produk Pertama
            </a>
        </div>
    @else
        <div class="mt-6 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($daftarProduk as $produk)
                <article class="flex flex-col rounded-[24px] border {{ $produk->stokMenipis() ? 'border-red-200' : 'border-blue-100' }} bg-white p-6 shadow-[0_10px_28px_rgba(18,49,78,0.05)]">
                    <div class="flex items-start justify-between gap-3">
                        <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-extrabold text-[#0068d8]">
                            {{ $produk->jenis === 'barang' ? 'Barang' : 'Jasa' }}
                        </span>
                        <span class="text-xs font-bold text-slate-500">
                            {{ ucfirst($produk->status) }}
                        </span>
                    </div>

                    @if ($produk->foto)
                        <img src="{{ asset('storage/' . $produk->foto) }}" alt="{{ $produk->nama }}"
                             class="mt-5 h-40 w-full rounded-2xl object-cover">
                    @endif

                    <h2 class="mt-4 text-xl font-extrabold leading-snug text-slate-900">{{ $produk->nama }}</h2>

                    @if ($produk->deskripsi)
                        <p class="mt-2 line-clamp-2 text-sm leading-6 text-slate-500">{{ $produk->deskripsi }}</p>
                    @endif

                    <dl class="mt-5 space-y-3 text-sm">
                        <div class="flex items-center justify-between gap-4">
                            <dt class="font-semibold text-slate-500">Harga modal</dt>
                            <dd class="font-extrabold text-slate-900">Rp{{ number_format($produk->harga_modal, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <dt class="font-semibold text-slate-500">Harga jual</dt>
                            <dd class="font-extrabold text-[#0068d8]">Rp{{ number_format($produk->harga_dasar, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <dt class="font-semibold text-slate-500">Stok</dt>
                            <dd class="font-extrabold {{ $produk->stokMenipis() ? 'text-red-600' : 'text-slate-900' }}">
                                @if ($produk->jenis === 'barang')
                                    {{ rtrim(rtrim(number_format($produk->stok, 3, ',', '.'), '0'), ',') }} {{ $produk->satuan }}
                                @else
                                    Tidak memakai stok
                                @endif
                            </dd>
                        </div>
                    </dl>

                    @if ($produk->stokMenipis())
                        <p class="mt-4 rounded-xl bg-red-50 px-4 py-3 text-sm font-bold text-red-600">
                            Stok menipis. Batas minimum {{ rtrim(rtrim(number_format($produk->stok_minimum, 3, ',', '.'), '0'), ',') }} {{ $produk->satuan }}.
                        </p>
                    @endif

                    @if ($produk->jenis === 'barang')
                        <form method="POST" action="{{ route('kelola-produk.tambah-stok', $produk) }}" class="mt-5 flex gap-2">
                            @csrf
                            <input type="number" name="jumlah" min="0.001" step="0.001" required
                                   placeholder="Tambah stok"
                                   class="h-10 min-w-0 flex-1 rounded-lg border border-slate-200 bg-slate-50 px-3 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
                            <button type="submit"
                                    class="inline-flex min-h-10 shrink-0 items-center rounded-lg bg-emerald-50 px-4 text-sm font-bold text-emerald-700 transition hover:bg-emerald-100">
                                Tambah
                            </button>
                        </form>
                    @endif

                    <div class="mt-5 flex gap-3">
                        <a href="{{ route('kelola-produk.edit', $produk) }}"
                           class="inline-flex min-h-10 flex-1 items-center justify-center rounded-lg bg-blue-50 px-4 text-sm font-bold text-[#0068d8] transition hover:bg-blue-100">
                            Edit
                        </a>
                        <form method="POST" action="{{ route('kelola-produk.destroy', $produk) }}"
                              onsubmit="return confirm('Hapus produk ini dari toko dan Marketplace?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="inline-flex min-h-10 items-center justify-center rounded-lg bg-red-50 px-4 text-sm font-bold text-red-600 transition hover:bg-red-100">
                                Hapus
                            </button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>
@endsection