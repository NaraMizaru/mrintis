<div class="rounded-[24px] border border-blue-100 bg-white p-6 shadow-[0_10px_28px_rgba(18,49,78,0.05)] sm:p-8">
    <div class="grid gap-5 sm:grid-cols-2">
        <div class="sm:col-span-2">
            <label for="nama" class="text-sm font-semibold text-slate-900">Nama produk/jasa</label>
            <input id="nama" name="nama" type="text"
                   value="{{ old('nama', $produk->nama ?? '') }}"
                   placeholder="Contoh: Keripik singkong balado"
                   required
                   class="mt-2 h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
            @error('nama') <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="sm:col-span-2">
            <label for="deskripsi" class="text-sm font-semibold text-slate-900">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="3"
                      placeholder="Jelaskan produk secara singkat"
                      class="mt-2 w-full resize-y rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm leading-6 outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">{{ old('deskripsi', $produk->deskripsi ?? '') }}</textarea>
            @error('deskripsi') <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="jenis" class="text-sm font-semibold text-slate-900">Jenis</label>
            <select id="jenis" name="jenis" required
                    class="mt-2 h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
                <option value="barang" @selected(old('jenis', $produk->jenis ?? 'barang') === 'barang')>Barang</option>
                <option value="jasa" @selected(old('jenis', $produk->jenis ?? '') === 'jasa')>Jasa</option>
            </select>
            @error('jenis') <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
    <label for="id_kategori" class="text-sm font-semibold text-slate-900">
        Kategori produk
    </label>

    <select id="id_kategori" name="id_kategori"
            class="mt-2 h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
        <option value="">Pilih kategori</option>

        <optgroup label="Kategori Barang">
            @foreach ($daftarKategori->where('jenis', 'produk') as $kategori)
                <option value="{{ $kategori->id }}"
                    @selected((string) old('id_kategori', $produk->id_kategori ?? '') === (string) $kategori->id)>
                    {{ $kategori->nama }}
                </option>
            @endforeach
        </optgroup>

        <optgroup label="Kategori Jasa">
            @foreach ($daftarKategori->where('jenis', 'jasa') as $kategori)
                <option value="{{ $kategori->id }}"
                    @selected((string) old('id_kategori', $produk->id_kategori ?? '') === (string) $kategori->id)>
                    {{ $kategori->nama }}
                </option>
            @endforeach
        </optgroup>
    </select>

    <p class="mt-2 text-xs leading-5 text-slate-400">
        Contoh: bolu pisang jenisnya Barang, kategorinya Makanan.
    </p>

    @error('id_kategori')
        <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
    @enderror
</div>

        <div>
            <label for="status" class="text-sm font-semibold text-slate-900">Status</label>
            <select id="status" name="status" required
                    class="mt-2 h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
                <option value="terbit" @selected(old('status', $produk->status ?? 'terbit') === 'terbit')>Terbit / bisa dijual</option>
                <option value="draf" @selected(old('status', $produk->status ?? '') === 'draf')>Draf</option>
                <option value="disembunyikan" @selected(old('status', $produk->status ?? '') === 'disembunyikan')>Disembunyikan</option>
                <option value="arsip" @selected(old('status', $produk->status ?? '') === 'arsip')>Arsip</option>
            </select>
            @error('status') <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="satuan" class="text-sm font-semibold text-slate-900">Satuan</label>
            <input id="satuan" name="satuan" type="text"
                   value="{{ old('satuan', $produk->satuan ?? 'pcs') }}"
                   placeholder="pcs, kg, liter, paket"
                   required
                   class="mt-2 h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
            @error('satuan') <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="foto" class="text-sm font-semibold text-slate-900">Foto produk</label>
            <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp"
                   class="mt-2 block w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-[#0787f5] file:px-4 file:py-2 file:text-sm file:font-bold file:text-white hover:file:bg-[#0068d8]">
            <p class="mt-2 text-xs text-slate-400">JPG, PNG, atau WebP. Maksimal 2 MB.</p>
            @error('foto') <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="harga_modal" class="text-sm font-semibold text-slate-900">Harga modal per satuan (Rp)</label>
            <input id="harga_modal" name="harga_modal" type="number" min="0" step="0.01"
                   value="{{ old('harga_modal', $produk->harga_modal ?? '') }}"
                   placeholder="Contoh: 5000"
                   class="mt-2 h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
            @error('harga_modal') <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="harga_dasar" class="text-sm font-semibold text-slate-900">Harga jual per satuan (Rp)</label>
            <input id="harga_dasar" name="harga_dasar" type="number" min="0" step="0.01"
                   value="{{ old('harga_dasar', $produk->harga_dasar ?? '') }}"
                   placeholder="Contoh: 6500"
                   required
                   class="mt-2 h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
            @error('harga_dasar') <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="stok" class="text-sm font-semibold text-slate-900">Stok saat ini</label>
            <input id="stok" name="stok" type="number" min="0" step="0.001"
                   value="{{ old('stok', $produk->stok ?? 0) }}"
                   class="mt-2 h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
            <p class="mt-2 text-xs leading-5 text-slate-400">Untuk jasa boleh tetap 0.</p>
            @error('stok') <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="stok_minimum" class="text-sm font-semibold text-slate-900">Peringatan stok minimum</label>
            <input id="stok_minimum" name="stok_minimum" type="number" min="0" step="0.001"
                   value="{{ old('stok_minimum', $produk->stok_minimum ?? 5) }}"
                   class="mt-2 h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-[#0787f5] focus:bg-white focus:ring-4 focus:ring-blue-100">
            @error('stok_minimum') <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>
</div>