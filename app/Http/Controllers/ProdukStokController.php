<?php

namespace App\Http\Controllers;

use App\Models\PergerakanStok;
use App\Models\Produk;
use App\Models\Toko;
use App\Services\TokoPenggunaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use App\Models\Kategori;

class ProdukStokController extends Controller
{
    public function __construct(
        private TokoPenggunaService $tokoPengguna
    ) {
    }

    public function index(Request $request): View|RedirectResponse
    {
        $toko = $this->tokoPengguna->ambilTokoTerdaftar($request->user());

        if (! $toko) {
            return redirect()
                ->route('bisnis.create')
                ->with('status', 'Daftarkan bisnismu dulu untuk mengelola produk dan toko.');
        }

        $daftarProduk = $toko->produk()
            ->latest('diubah_pada')
            ->get();

        return view('kelola-toko.produk.index', compact('toko', 'daftarProduk'));
    }

    public function create(Request $request): View|RedirectResponse
    {
        $toko = $this->tokoPengguna->ambilTokoTerdaftar($request->user());

        if (! $toko) {
            return redirect()
                ->route('bisnis.create')
                ->with('status', 'Daftarkan bisnismu dulu untuk menambahkan produk.');
        }
        $daftarKategori = Kategori::whereIn('jenis', ['produk', 'jasa'])
            ->orderBy('jenis')
            ->orderBy('nama')
            ->get();
        return view('kelola-toko.produk.create', compact('toko','daftarKategori'));
    }

    public function store(Request $request): RedirectResponse
    {
        $toko = $this->tokoPengguna->ambilTokoTerdaftar($request->user());

        if (! $toko) {
            return redirect()
                ->route('bisnis.create')
                ->with('status', 'Daftarkan bisnismu dulu untuk menambahkan produk.');
        }

        $validated = $this->validasi($request);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')
                ->store('produk', 'public');
        }

        DB::transaction(function () use ($request, $toko, $validated): void {
            $produk = $toko->produk()->create($validated);

            if ($produk->jenis === 'barang' && (float) $produk->stok > 0) {
                PergerakanStok::create([
                    'id_produk' => $produk->id,
                    'id_pengguna' => $request->user()->id,
                    'jenis' => 'stok_awal',
                    'jumlah' => $produk->stok,
                    'stok_sebelum' => 0,
                    'stok_sesudah' => $produk->stok,
                    'keterangan' => 'Stok awal saat produk dibuat',
                ]);
            }
        });

        return redirect()
            ->route('kelola-produk.index')
            ->with('status', $validated['status'] === 'terbit'
                ? 'Produk berhasil ditambahkan dan tampil di Marketplace.'
                : 'Produk berhasil disimpan sebagai draf.');
    }

    public function edit(Request $request, Produk $produk): View|RedirectResponse
    {
        $toko = $this->pastikanPemilik($request, $produk);

        if (! $toko) {
            return redirect()->route('bisnis.create');
        }
        $daftarKategori = Kategori::whereIn('jenis', ['produk', 'jasa'])
            ->orderBy('jenis')
            ->orderBy('nama')
            ->get();

        return view('kelola-toko.produk.edit', compact('toko', 'produk', 'daftarKategori'));
    }

    public function update(Request $request, Produk $produk): RedirectResponse
    {
        $toko = $this->pastikanPemilik($request, $produk);

        if (! $toko) {
            return redirect()->route('bisnis.create');
        }

        $validated = $this->validasi($request);

        if ($request->hasFile('foto')) {
            if ($produk->foto) {
                Storage::disk('public')->delete($produk->foto);
            }

            $validated['foto'] = $request->file('foto')
                ->store('produk', 'public');
        } else {
            unset($validated['foto']);
        }

        DB::transaction(function () use ($request, $produk, $validated): void {
            $stokSebelum = (float) $produk->stok;
            $produk->update($validated);
            $stokSesudah = (float) $produk->stok;

            if ($produk->jenis === 'barang' && $stokSebelum !== $stokSesudah) {
                PergerakanStok::create([
                    'id_produk' => $produk->id,
                    'id_pengguna' => $request->user()->id,
                    'jenis' => 'penyesuaian',
                    'jumlah' => $stokSesudah - $stokSebelum,
                    'stok_sebelum' => $stokSebelum,
                    'stok_sesudah' => $stokSesudah,
                    'keterangan' => 'Stok diubah dari halaman edit produk',
                ]);
            }
        });

        return redirect()
            ->route('kelola-produk.index')
            ->with('status', 'Produk berhasil diperbarui.');
    }

    public function tambahStok(Request $request, Produk $produk): RedirectResponse
    {
        $toko = $this->pastikanPemilik($request, $produk);

        if (! $toko) {
            return redirect()->route('bisnis.create');
        }

        $validated = $request->validate([
            'jumlah' => ['required', 'numeric', 'min:0.001'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($request, $produk, $validated): void {
            $produk = Produk::whereKey($produk->id)
                ->lockForUpdate()
                ->firstOrFail();

            $stokSebelum = (float) $produk->stok;
            $stokSesudah = $stokSebelum + (float) $validated['jumlah'];

            $produk->update(['stok' => $stokSesudah]);

            PergerakanStok::create([
                'id_produk' => $produk->id,
                'id_pengguna' => $request->user()->id,
                'jenis' => 'penambahan',
                'jumlah' => $validated['jumlah'],
                'stok_sebelum' => $stokSebelum,
                'stok_sesudah' => $stokSesudah,
                'keterangan' => $validated['keterangan'] ?? 'Penambahan stok',
            ]);
        });

        return back()->with('status', 'Stok berhasil ditambahkan.');
    }

    public function destroy(Request $request, Produk $produk): RedirectResponse
    {
        $toko = $this->pastikanPemilik($request, $produk);

        if (! $toko) {
            return redirect()->route('bisnis.create');
        }

        if ($produk->foto) {
            Storage::disk('public')->delete($produk->foto);
        }

        $produk->delete();

        return redirect()
            ->route('kelola-produk.index')
            ->with('status', 'Produk berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'jenis' => ['required', Rule::in(['barang', 'jasa'])],
            'satuan' => ['required', 'string', 'max:50'],
            'harga_modal' => ['nullable', 'numeric', 'min:0'],
            'harga_dasar' => ['required', 'numeric', 'min:0'],
            'stok' => ['nullable', 'numeric', 'min:0'],
            'stok_minimum' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(['draf', 'terbit', 'disembunyikan', 'arsip'])],
            'id_kategori' => ['nullable', 'integer', 'exists:kategori,id'],
        ], [
            'nama.required' => 'Nama produk wajib diisi.',
            'harga_dasar.required' => 'Harga jual wajib diisi.',
            'id_kategori' => $validated['id_kategori'] ?? null,
        ]);
    }

    private function pastikanPemilik(Request $request, Produk $produk): ?Toko
    {
        $toko = $this->tokoPengguna->ambilTokoTerdaftar($request->user());

        if (! $toko) {
            return null;
        }

        abort_unless($produk->id_toko === $toko->id, 403);

        return $toko;
    }
}