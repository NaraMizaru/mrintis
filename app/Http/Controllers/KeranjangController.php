<?php

namespace App\Http\Controllers;

use App\Models\DetailKeranjang;
use App\Models\Keranjang;
use App\Models\Produk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KeranjangController extends Controller
{
    public function index(Request $request): View
    {
        $keranjang = $this->ambilKeranjangAktif($request, false);

        $keranjang?->load('detail.produk.toko.usaha');

        return view('pages.keranjang', compact('keranjang'));
    }

    public function store(Request $request, Produk $produk): RedirectResponse
    {
       $validated = $request->validate([
    'jumlah' => ['nullable', 'integer', 'min:1'],
], [
    'jumlah.integer' => 'Jumlah beli harus bilangan bulat.',
    'jumlah.min' => 'Jumlah beli minimal 1.',
]);

        $produk->load('toko.usaha');

        abort_unless($produk->status === 'terbit', 404);
        abort_unless($produk->toko?->sedang_buka, 404);
        abort_unless($produk->toko?->usaha?->status === 'aktif', 404);

        if ($produk->toko->usaha->id_pemilik === $request->user()->id) {
            return back()->with('status', 'Kamu tidak bisa membeli produk dari tokomu sendiri.');
        }

        $jumlah = (float) ($validated['jumlah'] ?? 1);

        if ($produk->jenis === 'barang' && $jumlah > (float) $produk->stok) {
            return back()->with('status', 'Jumlah melebihi stok yang tersedia.');
        }

        $keranjang = $this->ambilKeranjangAktif($request, true);

        $detail = $keranjang->detail()
            ->where('id_produk', $produk->id)
            ->first();

        if ($detail) {
            $jumlahBaru = (float) $detail->jumlah + $jumlah;

            if ($produk->jenis === 'barang' && $jumlahBaru > (float) $produk->stok) {
                return back()->with('status', 'Jumlah di keranjang sudah mencapai stok yang tersedia.');
            }

            $detail->update([
                'jumlah' => $jumlahBaru,
                'harga_satuan' => $produk->harga_dasar,
            ]);
        } else {
            $keranjang->detail()->create([
                'id_produk' => $produk->id,
                'jumlah' => $jumlah,
                'harga_satuan' => $produk->harga_dasar,
            ]);
        }

        if ($request->boolean('beli_sekarang')) {
            return redirect()
                ->route('keranjang.index')
                ->with('status', 'Produk masuk keranjang. Periksa pesananmu sebelum checkout.');
        }

        return back()->with('status', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, DetailKeranjang $detail): RedirectResponse
    {
        $this->pastikanPemilik($request, $detail);

       $validated = $request->validate([
    'jumlah' => ['required', 'integer', 'min:1'],
], [
    'jumlah.integer' => 'Jumlah beli harus bilangan bulat.',
    'jumlah.min' => 'Jumlah beli minimal 1.',
]);

        $produk = $detail->produk;
        $jumlah = (float) $validated['jumlah'];

        if ($produk->jenis === 'barang' && $jumlah > (float) $produk->stok) {
            return back()->with('status', 'Jumlah melebihi stok yang tersedia.');
        }

        $detail->update([
            'jumlah' => $jumlah,
            'harga_satuan' => $produk->harga_dasar,
        ]);

        return back()->with('status', 'Jumlah produk di keranjang diperbarui.');
    }

    public function destroy(Request $request, DetailKeranjang $detail): RedirectResponse
    {
        $this->pastikanPemilik($request, $detail);

        $detail->delete();

        return back()->with('status', 'Produk dihapus dari keranjang.');
    }

    private function ambilKeranjangAktif(Request $request, bool $buatJikaBelumAda): ?Keranjang
    {
        $keranjang = $request->user()
            ->keranjang()
            ->where('status', 'aktif')
            ->latest('id')
            ->first();

        if (! $keranjang && $buatJikaBelumAda) {
            $keranjang = $request->user()->keranjang()->create([
                'status' => 'aktif',
            ]);
        }

        return $keranjang;
    }

    private function pastikanPemilik(Request $request, DetailKeranjang $detail): void
    {
        $detail->load('keranjang');

        abort_unless(
            $detail->keranjang?->id_pengguna === $request->user()->id,
            403
        );
    }
}