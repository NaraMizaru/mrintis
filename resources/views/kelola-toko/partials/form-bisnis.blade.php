@php
    $usaha = $usaha ?? null;
    $toko = $usaha?->toko;
@endphp

<div class="grid gap-6 lg:grid-cols-2">
    <div>
        <label for="nama_usaha" class="text-sm font-semibold text-slate-900">Nama usaha</label>
        <input id="nama_usaha" name="nama_usaha" type="text" required
               value="{{ old('nama_usaha', $usaha?->nama) }}"
               placeholder="Contoh: Dapur Keripik Sukabumi"
               class="mt-2 h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
        @error('nama_usaha')
            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="nama_toko" class="text-sm font-semibold text-slate-900">Nama toko di Marketplace</label>
        <input id="nama_toko" name="nama_toko" type="text" required
               value="{{ old('nama_toko', $toko?->nama) }}"
               placeholder="Nama yang dilihat pembeli"
               class="mt-2 h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
        @error('nama_toko')
            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="kategori_usaha" class="text-sm font-semibold text-slate-900">Kategori usaha</label>
        <input id="kategori_usaha" name="kategori_usaha" type="text"
               value="{{ old('kategori_usaha', $usaha?->kategori_usaha) }}"
               placeholder="Contoh: Makanan ringan"
               class="mt-2 h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
    </div>

    <div>
        <label for="kota" class="text-sm font-semibold text-slate-900">Kota / kabupaten</label>
        <input id="kota" name="kota" type="text" required
               value="{{ old('kota', $usaha?->kota) }}"
               placeholder="Contoh: Sukabumi"
               class="mt-2 h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
        @error('kota')
            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="lg:col-span-2">
        <label for="deskripsi" class="text-sm font-semibold text-slate-900">Deskripsi usaha dan toko</label>
        <textarea id="deskripsi" name="deskripsi" rows="4"
                  placeholder="Ceritakan produk/jasa yang kamu jual dan keunggulan usahamu."
                  class="mt-2 w-full resize-y rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm leading-6 outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">{{ old('deskripsi', $usaha?->deskripsi) }}</textarea>
    </div>

    <div class="lg:col-span-2">
        <label for="alamat" class="text-sm font-semibold text-slate-900">Alamat usaha</label>
        <textarea id="alamat" name="alamat" rows="3" required
                  placeholder="Jalan, RT/RW, desa/kelurahan, kecamatan"
                  class="mt-2 w-full resize-y rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm leading-6 outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">{{ old('alamat', $usaha?->alamat) }}</textarea>
        @error('alamat')
            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="telepon" class="text-sm font-semibold text-slate-900">Telepon / WhatsApp usaha</label>
        <input id="telepon" name="telepon" type="tel" required
               value="{{ old('telepon', $usaha?->telepon) }}"
               placeholder="08xxxxxxxxxx"
               class="mt-2 h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
        @error('telepon')
            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="email_usaha" class="text-sm font-semibold text-slate-900">Email usaha</label>
        <input id="email_usaha" name="email_usaha" type="email"
               value="{{ old('email_usaha', $usaha?->email_usaha) }}"
               placeholder="Boleh dikosongkan"
               class="mt-2 h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
        @error('email_usaha')
            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
        @enderror
    </div>
<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <label for="nomor_nib" class="text-sm font-bold text-slate-700">
            Nomor NIB
        </label>
        <input id="nomor_nib" name="nomor_nib" type="text"
               value="{{ old('nomor_nib', $usaha->nomor_nib ?? '') }}"
               placeholder="Contoh: 1234567890123"
               class="mt-2 min-h-12 w-full rounded-xl border border-slate-200 bg-white px-4 text-sm text-slate-800 outline-none transition focus:border-[#0787f5] focus:ring-4 focus:ring-blue-100">
        <p class="mt-1.5 text-xs leading-5 text-slate-500">
            Kosongkan jika NIB belum terbit.
        </p>
        @error('nomor_nib')
            <p class="mt-1.5 text-xs font-bold text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="nomor_bpom" class="text-sm font-bold text-slate-700">
            Nomor Izin BPOM
        </label>
        <input id="nomor_bpom" name="nomor_bpom" type="text"
               value="{{ old('nomor_bpom', $usaha->nomor_bpom ?? '') }}"
               placeholder="Contoh: MD 123456789012"
               class="mt-2 min-h-12 w-full rounded-xl border border-slate-200 bg-white px-4 text-sm text-slate-800 outline-none transition focus:border-[#0787f5] focus:ring-4 focus:ring-blue-100">
        <p class="mt-1.5 text-xs leading-5 text-slate-500">
            Kosongkan jika produk belum memiliki izin BPOM.
        </p>
        @error('nomor_bpom')
            <p class="mt-1.5 text-xs font-bold text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>
    <div class="lg:col-span-2">
        <label for="logo" class="text-sm font-semibold text-slate-900">Logo toko</label>

        @if ($toko?->logo)
            <img src="{{ asset('storage/' . $toko->logo) }}"
                 alt="Logo {{ $toko->nama }}"
                 class="mt-3 h-20 w-20 rounded-2xl object-cover">
        @endif

        <input id="logo" name="logo" type="file" accept=".jpg,.jpeg,.png,.webp"
               class="mt-2 block w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
        <p class="mt-2 text-xs leading-5 text-slate-400">JPG, PNG, atau WebP. Maksimal 2 MB.</p>
        @error('logo')
            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
        @enderror
    </div>

    @if ($usaha)
        <label class="flex cursor-pointer items-center gap-3 rounded-2xl bg-slate-50 px-4 py-4 lg:col-span-2">
            <input type="checkbox" name="sedang_buka" value="1"
                   @checked(old('sedang_buka', $toko?->sedang_buka))
                   class="h-5 w-5 rounded border-slate-300 text-[#0787f5] focus:ring-[#0787f5]">
            <span>
                <strong class="block text-sm text-slate-900">Toko sedang buka</strong>
                <small class="text-slate-500">Kalau dimatikan, toko ditandai tutup di Marketplace.</small>
            </span>
        </label>
    @endif
</div>