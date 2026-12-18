<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PesananController extends Controller
{
    public function index(Request $request): View
    {
        $daftarPesanan = Pesanan::query()
            ->with(['toko', 'detail', 'pembayaran', 'pengiriman'])
            ->where('id_pembeli', $request->user()->id)
            ->latest('id')
            ->paginate(10);

        return view('pages.pesanan', [
            'daftarPesanan' => $daftarPesanan,
        ]);
    }

    public function show(Request $request, Pesanan $pesanan): View
    {
        abort_unless($pesanan->id_pembeli === $request->user()->id, 403);

        $pesanan->load(['toko.usaha', 'detail.produk', 'pembayaran', 'pengiriman']);

        return view('pages.pesanan-detail', [
            'pesanan' => $pesanan,
        ]);
    }
}