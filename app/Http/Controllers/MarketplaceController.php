<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Toko;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MarketplaceController extends Controller
{
    public function index(Request $request): View
    {
        $kataKunci = trim((string) $request->query('q', ''));
        $kategoriAktif = trim((string) $request->query('kategori', 'Semua'));

        $daftarProduk = Produk::query()
            ->with(['toko.usaha', 'kategori'])
            ->where('status', 'terbit')
            ->whereHas('toko', function ($query): void {
                $query->where('sedang_buka', true)
                    ->whereHas('usaha', function ($usaha): void {
                        $usaha->where('status', 'aktif');
                    });
            })
            ->when($kategoriAktif !== 'Semua', function ($query) use ($kategoriAktif): void {
                $query->where(function ($query) use ($kategoriAktif): void {
                    $query->whereHas('kategori', function ($kategori) use ($kategoriAktif): void {
                        $kategori->where('nama', $kategoriAktif);
                    })->orWhereHas('toko.usaha', function ($usaha) use ($kategoriAktif): void {
                        $usaha->where('kategori_usaha', $kategoriAktif);
                    })->orWhere('jenis', $kategoriAktif === 'Jasa' ? 'jasa' : 'barang');
                });
            })
            ->when($kataKunci !== '', function ($query) use ($kataKunci): void {
                $query->where(function ($query) use ($kataKunci): void {
                    $query->where('nama', 'like', '%' . $kataKunci . '%')
                        ->orWhere('deskripsi', 'like', '%' . $kataKunci . '%')
                        ->orWhereHas('toko', function ($toko) use ($kataKunci): void {
                            $toko->where('nama', 'like', '%' . $kataKunci . '%');
                        })
                        ->orWhereHas('kategori', function ($kategori) use ($kataKunci): void {
                            $kategori->where('nama', 'like', '%' . $kataKunci . '%');
                        })
                        ->orWhereHas('toko.usaha', function ($usaha) use ($kataKunci): void {
                            $usaha->where('kategori_usaha', 'like', '%' . $kataKunci . '%')
                                ->orWhere('kota', 'like', '%' . $kataKunci . '%');
                        });
                });
            })
            ->latest('diubah_pada')
            ->get();

        $daftarToko = Toko::query()
            ->with('usaha')
            ->where('sedang_buka', true)
            ->whereHas('usaha', function ($query): void {
                $query->where('status', 'aktif');
            })
            ->whereHas('produk', function ($query): void {
                $query->where('status', 'terbit');
            })
            ->latest('diubah_pada')
            ->take(6)
            ->get();

        $kategoriDariUsaha = Produk::query()
            ->where('status', 'terbit')
            ->whereHas('toko.usaha', function ($query): void {
                $query->where('status', 'aktif')
                    ->whereNotNull('kategori_usaha')
                    ->where('kategori_usaha', '!=', '');
            })
            ->with('toko.usaha')
            ->get()
            ->pluck('toko.usaha.kategori_usaha')
            ->filter()
            ->unique()
            ->values();

        $kategori = collect(['Semua', 'Barang', 'Jasa'])
            ->merge($kategoriDariUsaha)
            ->unique()
            ->values();
        
        $idProdukFavorit = $request->user()
    ? $request->user()->favorit()->pluck('id_produk')->all()
    : [];

    $kategoriUtama = collect([
    ['nama' => 'Makanan', 'ikon' => '🍰', 'warna' => 'bg-amber-50'],
    ['nama' => 'Minuman', 'ikon' => '🥤', 'warna' => 'bg-sky-50'],
    ['nama' => 'Fashion', 'ikon' => '👕', 'warna' => 'bg-pink-50'],
    ['nama' => 'Kerajinan', 'ikon' => '🧺', 'warna' => 'bg-orange-50'],
    ['nama' => 'Pertanian', 'ikon' => '🌱', 'warna' => 'bg-emerald-50'],
    ['nama' => 'Kecantikan', 'ikon' => '🧴', 'warna' => 'bg-fuchsia-50'],
    ['nama' => 'Rumah Tangga', 'ikon' => '🏠', 'warna' => 'bg-indigo-50'],
    ['nama' => 'Jasa', 'ikon' => '🛠️', 'warna' => 'bg-blue-50'],
])->map(function (array $item) use ($daftarProduk): array {
    $item['jumlah'] = $daftarProduk->filter(function ($produk) use ($item): bool {
        if ($item['nama'] === 'Jasa') {
            return $produk->jenis === 'jasa';
        }

        return strcasecmp(
            $produk->kategori?->nama
                ?? $produk->toko->usaha?->kategori_usaha
                ?? '',
            $item['nama']
        ) === 0;
    })->count();

    return $item;
});

        return view('pages.marketplace', [
            'daftarProduk' => $daftarProduk,
            'daftarToko' => $daftarToko,
            'kategori' => $kategori,
            'kataKunci' => $kataKunci,
            'kategoriAktif' => $kategoriAktif,
            'idProdukFavorit' => $idProdukFavorit,
            'kategoriUtama' => $kategoriUtama,
        ]);
    }

    public function show(Produk $produk): View
{
    abort_unless($produk->status === 'terbit', 404);

    $produk->load(['toko.usaha', 'kategori']);

    abort_unless($produk->toko?->sedang_buka, 404);
    abort_unless($produk->toko?->usaha?->status === 'aktif', 404);

    $produkLain = Produk::query()
        ->with(['toko.usaha', 'kategori'])
        ->where('status', 'terbit')
        ->where('id_toko', $produk->id_toko)
        ->whereKeyNot($produk->id)
        ->latest('diubah_pada')
        ->take(5)
        ->get();

    return view('pages.marketplace-detail', [
        'produk' => $produk,
        'produkLain' => $produkLain,
    ]);
}

public function toko(Request $request, \App\Models\Toko $toko): View
{
    abort_unless($toko->sedang_buka, 404);

    $toko->load('usaha');
    abort_unless($toko->usaha && $toko->usaha->status === 'aktif', 404);

    $daftarProduk = $toko->produk()
        ->with('kategori', 'toko.usaha')
        ->where('status', 'terbit')
        ->latest('id')
        ->get();

    $idProdukFavorit = $request->user()
        ? $request->user()->favorit()->pluck('id_produk')->all()
        : [];

    return view('pages.marketplace-toko', compact(
        'toko',
        'daftarProduk',
        'idProdukFavorit'
    ));
}
}