<?php

namespace App\Http\Controllers;

use App\Models\Favorit;
use App\Models\Produk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FavoritController extends Controller
{
    public function index(Request $request): View
    {
        $daftarFavorit = $request->user()
            ->favorit()
            ->with('produk.toko.usaha', 'produk.kategori')
            ->whereHas('produk', function ($query): void {
                $query->where('status', 'terbit');
            })
            ->latest('id')
            ->get();

        return view('pages.favorit', compact('daftarFavorit'));
    }

    public function toggle(Request $request, Produk $produk): RedirectResponse
    {
        abort_unless($produk->status === 'terbit', 404);

        $favorit = Favorit::where('id_pengguna', $request->user()->id)
            ->where('id_produk', $produk->id)
            ->first();

        if ($favorit) {
            $favorit->delete();

            return back()->with('status', 'Produk dihapus dari favorit.');
        }

        Favorit::create([
            'id_pengguna' => $request->user()->id,
            'id_produk' => $produk->id,
        ]);

        return back()->with('status', 'Produk ditambahkan ke favorit.');
    }
}