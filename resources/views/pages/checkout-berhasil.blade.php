@extends('layouts.app')

@section('title', 'Pesanan Berhasil — Mrintis')

@section('content')
    <section class="mx-auto w-full max-w-4xl px-4 py-6 sm:px-6 lg:px-8">
        @include('layouts.partials.header-marketplace')

        <div class="mt-8 rounded-[28px] border border-emerald-100 bg-white p-6 text-center shadow-[0_12px_34px_rgba(18,49,78,0.06)] sm:p-10">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-emerald-50 text-3xl font-extrabold text-emerald-600">
                ✓
            </div>

            <h1 class="mt-5 text-3xl font-extrabold tracking-tight text-slate-900">
                Pesanan Berhasil Dibuat
            </h1>
            <p class="mx-auto mt-2 max-w-xl text-sm leading-6 text-slate-600">
                Pesananmu sudah tercatat dan sedang menunggu pembayaran.
                Simpan nomor pesanan berikut untuk pengecekan.
            </p>
        </div>

        <div class="mt-6 space-y-5">
            @foreach ($daftarPesanan as $pesanan)
                <article class="rounded-[24px] border border-blue-100 bg-white p-6 shadow-[0_10px_28px_rgba(18,49,78,0.05)]">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-extrabold uppercase tracking-[0.14em] text-[#0068d8]">
                                {{ $pesanan->nomor_pesanan }}
                            </p>
                            <h2 class="mt-2 text-xl font-extrabold text-slate-900">
                                {{ $pesanan->toko->nama }}
                            </h2>
                            <p class="mt-1 text-xs text-slate-500">
                                Status: {{ str_replace('_', ' ', $pesanan->status) }}
                            </p>
                        </div>

                        <span class="rounded-full bg-yellow-50 px-3 py-1.5 text-xs font-extrabold text-amber-700">
                            Menunggu pembayaran
                        </span>
                    </div>

                    <div class="mt-5 divide-y divide-slate-100">
                        @foreach ($pesanan->detail as $detail)
                            <div class="flex items-center justify-between gap-4 py-3 text-sm">
                                <span class="text-slate-700">
                                    {{ $detail->nama_produk }}
                                    <span class="text-slate-400">× {{ (int) $detail->jumlah }}</span>
                                </span>
                                <span class="font-bold text-slate-900">
                                    Rp{{ number_format($detail->subtotal, 0, ',', '.') }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    <dl class="mt-4 space-y-2 border-t border-slate-100 pt-4 text-sm">
                        <div class="flex justify-between gap-4">
                            <dt class="text-slate-600">Subtotal</dt>
                            <dd class="font-bold text-slate-900">
                                Rp{{ number_format($pesanan->subtotal, 0, ',', '.') }}
                            </dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-slate-600">Ongkos kirim</dt>
                            <dd class="font-bold text-slate-900">
                                Rp{{ number_format($pesanan->ongkos_kirim, 0, ',', '.') }}
                            </dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="font-extrabold text-slate-900">Total bayar</dt>
                            <dd class="font-extrabold text-[#0068d8]">
                                Rp{{ number_format($pesanan->total_bayar, 0, ',', '.') }}
                            </dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-slate-600">Pembayaran</dt>
                            <dd class="font-bold uppercase text-slate-900">
                                {{ $pesanan->pembayaran?->metode }}
                            </dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-slate-600">Pengiriman</dt>
                            <dd class="font-bold text-slate-900">
                                {{ $pesanan->metode_pengiriman === 'diantar' ? 'Diantar' : 'Ambil sendiri' }}
                            </dd>
                        </div>
                    </dl>
                </article>
            @endforeach
        </div>

        <div class="mt-6 flex flex-wrap justify-center gap-3">
            <a href="{{ route('marketplace') }}"
               class="inline-flex min-h-12 items-center justify-center rounded-xl bg-[#0787f5] px-6 text-sm font-extrabold text-white transition hover:bg-[#0068d8]">
                Belanja Lagi
            </a>
            <a href="{{ route('pesanan.index') }}"
   class="inline-flex min-h-12 items-center justify-center rounded-xl bg-blue-50 px-6 text-sm font-extrabold text-[#0068d8] transition hover:bg-blue-100">
    Lihat Pesanan Saya
</a>
        </div>
    </section>
@endsection