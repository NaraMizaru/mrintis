@extends('layouts.app')

@section('title', 'Rencana Usaha - Mrintis')

@section('content')
    @php
        $kotak = [
            [
                'nomor' => 8,
                'judul' => 'Mitra Utama',
                'pertanyaan' => 'Siapa yang membantu usaha ini?',
                'isi' => $rencanaUsaha->mitra_utama,
                'kelas' => 'bmc-mitra',
            ],
            [
                'nomor' => 7,
                'judul' => 'Aktivitas Utama',
                'pertanyaan' => 'Kegiatan terpenting apa yang dilakukan?',
                'isi' => $rencanaUsaha->aktivitas_utama,
                'kelas' => 'bmc-aktivitas',
            ],
            [
                'nomor' => 2,
                'judul' => 'Nilai yang Ditawarkan',
                'pertanyaan' => 'Kenapa pelanggan memilih usaha ini?',
                'isi' => $rencanaUsaha->nilai_ditawarkan,
                'kelas' => 'bmc-nilai',
            ],
            [
                'nomor' => 4,
                'judul' => 'Hubungan Pelanggan',
                'pertanyaan' => 'Bagaimana pelanggan dilayani?',
                'isi' => $rencanaUsaha->hubungan_pelanggan,
                'kelas' => 'bmc-hubungan',
            ],
            [
                'nomor' => 1,
                'judul' => 'Segmen Pelanggan',
                'pertanyaan' => 'Siapa yang akan membeli?',
                'isi' => $rencanaUsaha->segmen_pelanggan,
                'kelas' => 'bmc-segmen',
            ],
            [
                'nomor' => 6,
                'judul' => 'Sumber Daya Utama',
                'pertanyaan' => 'Apa saja yang dibutuhkan untuk berjalan?',
                'isi' => $rencanaUsaha->sumber_daya_utama,
                'kelas' => 'bmc-sumber',
            ],
            [
                'nomor' => 3,
                'judul' => 'Saluran Penjualan',
                'pertanyaan' => 'Di mana pelanggan bisa membeli?',
                'isi' => $rencanaUsaha->saluran_penjualan,
                'kelas' => 'bmc-saluran',
            ],
            [
                'nomor' => 9,
                'judul' => 'Struktur Biaya',
                'pertanyaan' => 'Biaya apa saja yang harus dikeluarkan?',
                'isi' => $rencanaUsaha->struktur_biaya,
                'kelas' => 'bmc-biaya',
            ],
            [
                'nomor' => 5,
                'judul' => 'Sumber Pendapatan',
                'pertanyaan' => 'Uang masuk berasal dari mana?',
                'isi' => $rencanaUsaha->sumber_pendapatan,
                'kelas' => 'bmc-pendapatan',
            ],
        ];
    @endphp

    <style>
        .bmc-card {
            break-inside: avoid;
        }

        @media print {
            @page {
                size: A4 landscape;
                margin: 10mm;
            }

            html,
            body {
                background: #ffffff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            header,
            footer,
            nav,
            .no-print {
                display: none !important;
            }

            main {
                margin: 0 !important;
                padding: 0 !important;
            }

            .bmc-page {
                width: 100% !important;
                max-width: none !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .bmc-hero {
                margin: 0 0 10px !important;
                padding: 0 0 8px !important;
                border: 0 !important;
                border-bottom: 2px solid #0787f5 !important;
                border-radius: 0 !important;
                background: #ffffff !important;
                box-shadow: none !important;
            }

            .bmc-eyebrow {
                margin: 0 !important;
                color: #0068d8 !important;
                font-size: 9pt !important;
                letter-spacing: 0.12em !important;
            }

            .bmc-title {
                margin-top: 2px !important;
                color: #0f172a !important;
                font-size: 24pt !important;
                line-height: 1.1 !important;
            }

            .bmc-progress {
                display: none !important;
            }

            .bmc-canvas {
                display: grid !important;
                grid-template-columns: repeat(10, 1fr) !important;
                grid-template-rows: 150px 150px 105px !important;
                gap: 6px !important;
            }

            .bmc-mitra {
                grid-column: 1 / 3;
                grid-row: 1 / 3;
            }

            .bmc-aktivitas {
                grid-column: 3 / 5;
                grid-row: 1 / 2;
            }

            .bmc-nilai {
                grid-column: 5 / 7;
                grid-row: 1 / 3;
            }

            .bmc-hubungan {
                grid-column: 7 / 9;
                grid-row: 1 / 2;
            }

            .bmc-segmen {
                grid-column: 9 / 11;
                grid-row: 1 / 3;
            }

            .bmc-sumber {
                grid-column: 3 / 5;
                grid-row: 2 / 3;
            }

            .bmc-saluran {
                grid-column: 7 / 9;
                grid-row: 2 / 3;
            }

            .bmc-biaya {
                grid-column: 1 / 6;
                grid-row: 3 / 4;
            }

            .bmc-pendapatan {
                grid-column: 6 / 11;
                grid-row: 3 / 4;
            }

            .bmc-card {
                min-height: 0 !important;
                overflow: hidden !important;
                padding: 10px !important;
                border: 1px solid #bfdbfe !important;
                border-radius: 10px !important;
                background: #ffffff !important;
                box-shadow: none !important;
            }

            .bmc-card-number {
                color: #0068d8 !important;
                font-size: 7.5pt !important;
                letter-spacing: 0.1em !important;
            }

            .bmc-card-title {
                margin-top: 3px !important;
                color: #0f172a !important;
                font-size: 11pt !important;
                line-height: 1.2 !important;
            }

            .bmc-card-question {
                margin-top: 2px !important;
                color: #64748b !important;
                font-size: 8pt !important;
                line-height: 1.3 !important;
            }

            .bmc-card-content {
                margin-top: 7px !important;
                color: #334155 !important;
                font-size: 8.7pt !important;
                line-height: 1.4 !important;
            }
        }
    </style>

    <section class="bmc-page mx-auto w-full max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="no-print mb-5 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('rencana-usaha.index') }}"
               class="text-sm font-bold text-[#0068d8] hover:underline">
                ← Kembali ke Rencana Usaha
            </a>

            <div class="flex flex-wrap gap-2.5">
                <button type="button" onclick="window.print()"
                        class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#0787f5] px-5 text-sm font-bold text-white transition hover:bg-[#0068d8]">
                    Cetak / Simpan PDF
                </button>

                <a href="{{ route('rencana-usaha.edit', $rencanaUsaha) }}"
                   class="inline-flex min-h-11 items-center justify-center rounded-xl bg-blue-50 px-5 text-sm font-bold text-[#0068d8] transition hover:bg-blue-100">
                    Edit Rencana
                </a>

                <form method="POST" action="{{ route('rencana-usaha.destroy', $rencanaUsaha) }}"
                      onsubmit="return confirm('Hapus rencana usaha ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="inline-flex min-h-11 items-center justify-center rounded-xl bg-red-50 px-5 text-sm font-bold text-red-600 transition hover:bg-red-100">
                        Hapus
                    </button>
                </form>
            </div>
        </div>

        @if (session('success'))
            <div class="no-print mb-5 rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 text-sm font-bold text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        <div class="bmc-hero rounded-[28px] border border-blue-100 bg-white p-6 shadow-[0_12px_34px_rgba(18,49,78,0.06)] sm:p-8">
            <p class="bmc-eyebrow text-xs font-extrabold uppercase tracking-[0.18em] text-[#0068d8]">
                Business Model Canvas
                @if ($rencanaUsaha->jenis_usaha)
                    · {{ $rencanaUsaha->jenis_usaha }}
                @endif
            </p>

            <h1 class="bmc-title mt-3 text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl">
                {{ $rencanaUsaha->nama_usaha }}
            </h1>

            <div class="bmc-progress mt-6">
                <div class="flex items-center justify-between gap-4 text-sm font-bold text-slate-600">
                    <span>Kelengkapan rencana</span>
                    <span>{{ $rencanaUsaha->persenTerisi() }}%</span>
                </div>
                <div class="mt-2 h-3 overflow-hidden rounded-full bg-blue-50">
                    <div class="h-full rounded-full bg-[#0787f5]"
                         style="width: {{ $rencanaUsaha->persenTerisi() }}%"></div>
                </div>
            </div>
        </div>

        <div class="bmc-canvas mt-6 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($kotak as $item)
                <article class="bmc-card {{ $item['kelas'] }} rounded-[24px] border border-blue-100 bg-white p-6 shadow-[0_10px_28px_rgba(18,49,78,0.05)]">
                    <p class="bmc-card-number text-xs font-extrabold uppercase tracking-[0.16em] text-[#0068d8]">
                        Kotak {{ $item['nomor'] }}
                    </p>

                    <h2 class="bmc-card-title mt-3 text-xl font-extrabold text-slate-900">
                        {{ $item['judul'] }}
                    </h2>

                    <p class="bmc-card-question mt-1 text-sm font-semibold text-slate-500">
                        {{ $item['pertanyaan'] }}
                    </p>

                    <p class="bmc-card-content mt-4 whitespace-pre-line text-sm leading-7 text-slate-600">
                        {{ $item['isi'] ?: 'Belum diisi.' }}
                    </p>
                </article>
            @endforeach
        </div>
    </section>
@endsection