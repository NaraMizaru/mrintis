@php
    $jenisTerpilih = old('jenis', $legalitas->jenis ?? $jenis ?? 'nib');
    $statusTerpilih = old('status', $legalitas->status ?? 'belum_diajukan');
    $periksaTerpilih = old('daftar_periksa', $legalitas->daftar_periksa ?? []);

    $daftarPeriksa = [
        'nib' => [
            'ktp_npwp' => 'KTP dan NPWP pemilik sudah siap',
            'nama_alamat' => 'Nama dan alamat usaha sudah ditentukan',
            'kbli' => 'Bidang usaha/KBLI sudah ditentukan',
            'modal_tenaga' => 'Modal dan jumlah tenaga kerja sudah dihitung',
            'akun_oss' => 'Akun OSS sudah dibuat',
            'draf_diperiksa' => 'Draf perizinan di OSS sudah diperiksa',
            'nib_diunduh' => 'NIB sudah terbit dan diunduh',
        ],
        'hki_merek' => [
            'nama_unik' => 'Nama merek unik dan punya daya pembeda',
            'cek_pdki' => 'Merek sudah dicek di PDKI',
            'kelas' => 'Kelas barang/jasa sudah ditentukan',
            'logo' => 'Logo/label merek sudah siap',
            'data_pemilik' => 'Data dan tanda tangan pemilik sudah siap',
            'dokumen_umkm' => 'Dokumen pendukung UMKM sudah siap bila diperlukan',
            'bayar_simpaki' => 'Biaya resmi sudah dibayar melalui SIMPAKI',
            'nomor_permohonan' => 'Nomor permohonan merek sudah diterima',
        ],
        'lainnya' => [
            'dokumen_siap' => 'Dokumen pendukung sudah siap',
            'sudah_diajukan' => 'Pengajuan sudah dikirim ke instansi resmi',
            'dokumen_terbit' => 'Dokumen legalitas sudah terbit',
        ],
        'halal' => [
    'nib_umk' => 'NIB usaha mikro/kecil sudah dimiliki',
    'daftar_bahan' => 'Daftar bahan dan pemasok sudah disiapkan',
    'bahan_halal' => 'Semua bahan sudah dipastikan kehalalannya',
    'proses_produksi' => 'Proses produksi sederhana dan terjamin kehalalannya',
    'foto_produk' => 'Nama dan foto produk sudah siap',
    'penyelia_halal' => 'Penyelia Halal sudah ditentukan',
    'manual_sjph' => 'Manual SJPH sudah disiapkan',
    'akun_sihalal' => 'Akun SIHALAL sudah dibuat',
    'pendamping_pph' => 'Pendamping PPH sudah dipilih bila memakai self declare',
    'sertifikat_diunduh' => 'Sertifikat Halal sudah terbit dan diunduh',
],
    ];
@endphp

<div class="rounded-[24px] border border-blue-100 bg-white p-6 shadow-[0_10px_28px_rgba(18,49,78,0.05)] sm:p-8">
    <h2 class="text-xl font-extrabold text-slate-900">Data legalitas</h2>
    <p class="mt-2 text-sm leading-6 text-slate-500">
        Data ini disimpan di Mrintis untuk memantau proses. Pengajuan final tetap di situs resmi.
    </p>

    <div class="mt-6 grid gap-5 sm:grid-cols-2">
        <div>
            <label for="nama_usaha" class="text-sm font-semibold text-slate-900">Nama usaha / merek</label>
            <input id="nama_usaha" name="nama_usaha" type="text"
                   value="{{ old('nama_usaha', $legalitas->nama_usaha ?? '') }}"
                   placeholder="Contoh: Keripik Singkong Amanda"
                   required
                   class="mt-2 h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
            @error('nama_usaha') <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="jenis" class="text-sm font-semibold text-slate-900">Jenis legalitas</label>
            <select id="jenis" name="jenis" required
                    class="mt-2 h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
                <option value="nib" @selected($jenisTerpilih === 'nib')>NIB</option>
                <option value="hki_merek" @selected($jenisTerpilih === 'hki_merek')>HKI / Merek</option>
                <option value="halal" @selected($jenisTerpilih === 'halal')>Sertifikat Halal</option>
                <option value="lainnya" @selected($jenisTerpilih === 'lainnya')>Legalitas lainnya</option>
            </select>
            @error('jenis') <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="status" class="text-sm font-semibold text-slate-900">Status</label>
            <select id="status" name="status" required
                    class="mt-2 h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
                <option value="belum_diajukan" @selected($statusTerpilih === 'belum_diajukan')>Belum diajukan</option>
                <option value="disiapkan" @selected($statusTerpilih === 'disiapkan')>Sedang disiapkan</option>
                <option value="diajukan" @selected($statusTerpilih === 'diajukan')>Sudah diajukan</option>
                <option value="diproses" @selected($statusTerpilih === 'diproses')>Sedang diproses</option>
                <option value="terbit" @selected($statusTerpilih === 'terbit')>Sudah terbit</option>
                <option value="ditolak" @selected($statusTerpilih === 'ditolak')>Ditolak / perlu perbaikan</option>
            </select>
            @error('status') <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="nomor_dokumen" class="text-sm font-semibold text-slate-900">Nomor dokumen / nomor permohonan</label>
            <input id="nomor_dokumen" name="nomor_dokumen" type="text"
                   value="{{ old('nomor_dokumen', $legalitas->nomor_dokumen ?? '') }}"
                   placeholder="Isi setelah mendapat nomor resmi"
                   class="mt-2 h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
            @error('nomor_dokumen') <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="tanggal_pengajuan" class="text-sm font-semibold text-slate-900">Tanggal pengajuan</label>
            <input id="tanggal_pengajuan" name="tanggal_pengajuan" type="date"
                   value="{{ old('tanggal_pengajuan', isset($legalitas) && $legalitas->tanggal_pengajuan ? $legalitas->tanggal_pengajuan->format('Y-m-d') : '') }}"
                   class="mt-2 h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
            @error('tanggal_pengajuan') <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="tanggal_terbit" class="text-sm font-semibold text-slate-900">Tanggal terbit</label>
            <input id="tanggal_terbit" name="tanggal_terbit" type="date"
                   value="{{ old('tanggal_terbit', isset($legalitas) && $legalitas->tanggal_terbit ? $legalitas->tanggal_terbit->format('Y-m-d') : '') }}"
                   class="mt-2 h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
            @error('tanggal_terbit') <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="tanggal_kedaluwarsa" class="text-sm font-semibold text-slate-900">Tanggal kedaluwarsa</label>
            <input id="tanggal_kedaluwarsa" name="tanggal_kedaluwarsa" type="date"
                   value="{{ old('tanggal_kedaluwarsa', isset($legalitas) && $legalitas->tanggal_kedaluwarsa ? $legalitas->tanggal_kedaluwarsa->format('Y-m-d') : '') }}"
                   class="mt-2 h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
            <p class="mt-2 text-xs leading-5 text-slate-400">Terutama untuk merek yang masa perlindungannya perlu diperpanjang.</p>
            @error('tanggal_kedaluwarsa') <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="berkas" class="text-sm font-semibold text-slate-900">Berkas legalitas</label>
            <input id="berkas" name="berkas" type="file" accept=".pdf,image/jpeg,image/png,image/webp"
                   class="mt-2 block w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-[#0787f5] file:px-4 file:py-2 file:text-sm file:font-bold file:text-white hover:file:bg-[#0068d8]">
            <p class="mt-2 text-xs leading-5 text-slate-400">PDF, JPG, PNG, atau WebP. Maksimal 5 MB.</p>
            @if (!empty($legalitas->berkas))
                <a href="{{ asset('storage/' . $legalitas->berkas) }}" target="_blank" rel="noopener noreferrer"
                   class="mt-2 inline-block text-sm font-bold text-[#0068d8] hover:underline">
                    Lihat berkas yang sudah tersimpan ↗
                </a>
            @endif
            @error('berkas') <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="mt-8 border-t border-slate-100 pt-7">
        <h3 class="text-lg font-extrabold text-slate-900">Checklist persiapan</h3>
        <p class="mt-2 text-sm leading-6 text-slate-500">
            Checklist mengikuti jenis legalitas yang dipilih saat halaman dibuka.
            Kalau jenisnya diganti, simpan dulu lalu edit lagi untuk melihat checklist barunya.
        </p>

        <div class="mt-5 grid gap-3 sm:grid-cols-2">
            @foreach ($daftarPeriksa[$jenisTerpilih] as $nilai => $label)
                <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-slate-100 bg-slate-50 px-4 py-4 text-sm font-semibold leading-6 text-slate-700 transition hover:border-blue-200 hover:bg-blue-50">
                    <input type="checkbox" name="daftar_periksa[]" value="{{ $nilai }}"
                           @checked(in_array($nilai, $periksaTerpilih, true))
                           class="mt-1 h-4 w-4 shrink-0 rounded border-slate-300 text-[#0787f5] focus:ring-[#0787f5]">
                    <span>{{ $label }}</span>
                </label>
            @endforeach
        </div>
    </div>

    <div class="mt-8">
        <label for="catatan" class="text-sm font-semibold text-slate-900">Catatan</label>
        <textarea id="catatan" name="catatan" rows="4"
                  placeholder="Contoh: KBLI yang dipilih, kelas merek, atau hal yang perlu diperbaiki."
                  class="mt-2 w-full resize-y rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm leading-6 outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">{{ old('catatan', $legalitas->catatan ?? '') }}</textarea>
        @error('catatan') <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
    </div>
</div>