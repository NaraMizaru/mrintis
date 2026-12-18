@php
    $kotakBmc = [
        ['segmen_pelanggan', '1. Segmen Pelanggan', 'Siapa yang akan membeli?', 'Contoh: Mahasiswa dan pekerja muda di Sukabumi yang suka camilan pedas harga terjangkau.'],
        ['nilai_ditawarkan', '2. Nilai yang Ditawarkan', 'Kenapa pelanggan memilih usahamu?', 'Contoh: Keripik singkong renyah, bumbu medok, kemasan rapi, dan harga mulai Rp6.500.'],
        ['saluran_penjualan', '3. Saluran Penjualan', 'Di mana pelanggan bisa membeli?', 'Contoh: Marketplace Mrintis, WhatsApp, Instagram, dan titip jual di warung dekat kampus.'],
        ['hubungan_pelanggan', '4. Hubungan Pelanggan', 'Bagaimana menjaga pelanggan tetap kembali?', 'Contoh: Promo beli 5 gratis 1, respon chat cepat, dan minta masukan rasa setiap bulan.'],
        ['sumber_pendapatan', '5. Sumber Pendapatan', 'Uang masuk dari mana saja?', 'Contoh: Penjualan eceran, paket reseller, dan pesanan untuk acara.'],
        ['sumber_daya_utama', '6. Sumber Daya Utama', 'Apa yang wajib dimiliki agar usaha jalan?', 'Contoh: Kompor, wajan besar, sealer, timbangan, HP, dan modal bahan baku.'],
        ['aktivitas_utama', '7. Aktivitas Utama', 'Kegiatan terpenting setiap hari/minggu?', 'Contoh: Produksi, pengemasan, promosi, mencatat stok, dan mengirim pesanan.'],
        ['mitra_utama', '8. Mitra Utama', 'Siapa yang membantu usahamu?', 'Contoh: Petani singkong lokal, toko kemasan, jasa pengiriman, dan warung mitra.'],
        ['struktur_biaya', '9. Struktur Biaya', 'Biaya terbesar usaha apa saja?', 'Contoh: Singkong, minyak, bumbu, kemasan, gas, transport, dan biaya promosi.'],
    ];
@endphp

<div class="rounded-[24px] border border-blue-100 bg-white p-6 shadow-[0_10px_28px_rgba(18,49,78,0.05)] sm:p-8">
    <h2 class="text-xl font-extrabold text-slate-900">Identitas usaha</h2>

    <div class="mt-6 grid gap-5 sm:grid-cols-2">
        <div>
            <label for="nama_usaha" class="text-sm font-semibold text-slate-900">Nama usaha</label>
            <input id="nama_usaha" name="nama_usaha" type="text"
                   value="{{ old('nama_usaha', $rencanaUsaha->nama_usaha ?? '') }}"
                   placeholder="Contoh: Keripik Singkong Amanda"
                   required
                   class="mt-2 h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
            @error('nama_usaha')
                <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="jenis_usaha" class="text-sm font-semibold text-slate-900">Jenis usaha</label>
            <input id="jenis_usaha" name="jenis_usaha" type="text"
                   value="{{ old('jenis_usaha', $rencanaUsaha->jenis_usaha ?? '') }}"
                   placeholder="Contoh: Makanan ringan"
                   class="mt-2 h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
            @error('jenis_usaha')
                <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>

<div class="mt-6 grid gap-5 lg:grid-cols-3">
    @foreach ($kotakBmc as [$nama, $judul, $pertanyaan, $contoh])
        <div class="rounded-[24px] border border-blue-100 bg-white p-6 shadow-[0_10px_28px_rgba(18,49,78,0.05)]">
            <label for="{{ $nama }}" class="text-base font-extrabold text-slate-900">{{ $judul }}</label>
            <p class="mt-2 text-sm font-semibold text-[#0068d8]">{{ $pertanyaan }}</p>
            <textarea id="{{ $nama }}" name="{{ $nama }}" rows="6"
                      placeholder="{{ $contoh }}"
                      class="mt-4 w-full resize-y rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm leading-6 outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">{{ old($nama, $rencanaUsaha->{$nama} ?? '') }}</textarea>
            @error($nama)
                <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
            @enderror
        </div>
    @endforeach
</div>