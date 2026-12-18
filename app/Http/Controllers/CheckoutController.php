<?php

namespace App\Http\Controllers;

use App\Models\DetailKeranjang;
use App\Models\Pembayaran;
use App\Models\Pengiriman;
use App\Models\PergerakanStok;
use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    private const ONGKIR_PER_TOKO = 10000;

    public function index(Request $request): View|RedirectResponse
    {
        $validated = $request->validate([
            'detail' => ['required', 'array', 'min:1'],
            'detail.*' => ['integer'],
        ]);

        $detailTerpilih = $this->ambilDetailTerpilih(
            $request,
            $validated['detail']
        );

        if ($detailTerpilih->isEmpty()) {
            return redirect()
                ->route('keranjang.index')
                ->with('error', 'Pilih minimal satu produk untuk checkout.');
        }

        $detailPerToko = $detailTerpilih->groupBy(
            fn (DetailKeranjang $detail) => $detail->produk->id_toko
        );

        $subtotal = $detailTerpilih->sum(
            fn (DetailKeranjang $detail) => (int) $detail->jumlah * (float) $detail->produk->harga_dasar
        );

        return view('pages.checkout', [
            'detailTerpilih' => $detailTerpilih,
            'detailPerToko' => $detailPerToko,
            'subtotal' => $subtotal,
            'ongkirPerToko' => self::ONGKIR_PER_TOKO,
            'jumlahToko' => $detailPerToko->count(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'detail' => ['required', 'array', 'min:1'],
            'detail.*' => ['integer'],
            'nama_penerima' => ['required', 'string', 'max:100'],
            'telepon_penerima' => ['required', 'string', 'max:30'],
            'alamat_pengiriman' => ['nullable', 'string', 'max:1000'],
            'catatan' => ['nullable', 'string', 'max:1000'],
            'metode_pengiriman' => ['required', 'in:diantar,ambil_sendiri'],
            'metode_pembayaran' => ['required', 'in:qris,transfer,tunai'],
        ]);

        if (
            $validated['metode_pengiriman'] === 'diantar'
            && empty($validated['alamat_pengiriman'])
        ) {
            throw ValidationException::withMessages([
                'alamat_pengiriman' => 'Alamat wajib diisi jika pesanan diantar.',
            ]);
        }

        $daftarPesanan = DB::transaction(function () use ($request, $validated) {
            $detailTerpilih = DetailKeranjang::query()
                ->whereIn('id', $validated['detail'])
                ->whereHas('keranjang', function ($query) use ($request) {
                    $query
                        ->where('id_pengguna', $request->user()->id)
                        ->where('status', 'aktif');
                })
                ->lockForUpdate()
                ->get();

            if ($detailTerpilih->count() !== count(array_unique($validated['detail']))) {
                throw ValidationException::withMessages([
                    'detail' => 'Ada produk keranjang yang tidak valid. Muat ulang keranjangmu.',
                ]);
            }

            $produkTerkunci = Produk::query()
                ->with('toko.usaha')
                ->whereIn('id', $detailTerpilih->pluck('id_produk'))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($detailTerpilih as $detail) {
                $produk = $produkTerkunci->get($detail->id_produk);
                $jumlah = (int) $detail->jumlah;

                if (! $produk || $produk->status !== 'terbit') {
                    throw ValidationException::withMessages([
                        'detail' => 'Ada produk yang sudah tidak tersedia.',
                    ]);
                }

                if (! $produk->toko?->sedang_buka || $produk->toko->usaha?->status !== 'aktif') {
                    throw ValidationException::withMessages([
                        'detail' => 'Ada toko yang sedang tutup atau tidak aktif.',
                    ]);
                }

                if ($produk->toko->usaha->id_pemilik === $request->user()->id) {
                    throw ValidationException::withMessages([
                        'detail' => 'Kamu tidak bisa membeli produk dari tokomu sendiri.',
                    ]);
                }

                if ($jumlah < 1 || (float) $detail->jumlah !== (float) $jumlah) {
                    throw ValidationException::withMessages([
                        'detail' => 'Jumlah produk harus bilangan bulat minimal 1.',
                    ]);
                }

                if ($produk->jenis === 'barang' && $jumlah > floor((float) $produk->stok)) {
                    throw ValidationException::withMessages([
                        'detail' => "Stok {$produk->nama} tidak mencukupi.",
                    ]);
                }

                $detail->setRelation('produk', $produk);
            }

            $detailPerToko = $detailTerpilih->groupBy(
                fn (DetailKeranjang $detail) => $detail->produk->id_toko
            );

            $pesananDibuat = collect();

            foreach ($detailPerToko as $idToko => $detailToko) {
                $subtotal = $detailToko->sum(
                    fn (DetailKeranjang $detail) => (int) $detail->jumlah * (float) $detail->produk->harga_dasar
                );

                $ongkir = $validated['metode_pengiriman'] === 'diantar'
                    ? self::ONGKIR_PER_TOKO
                    : 0;

                $totalBayar = $subtotal + $ongkir;

                $pesanan = Pesanan::create([
                    'id_pembeli' => $request->user()->id,
                    'id_toko' => $idToko,
                    'nomor_pesanan' => 'MRT-'.now()->format('ymdHis').'-'.Str::upper(Str::random(4)),
                    'nama_penerima' => $validated['nama_penerima'],
                    'telepon_penerima' => $validated['telepon_penerima'],
                    'alamat_pengiriman' => $validated['alamat_pengiriman'] ?? null,
                    'catatan' => $validated['catatan'] ?? null,
                    'subtotal' => $subtotal,
                    'ongkos_kirim' => $ongkir,
                    'metode_pengiriman' => $validated['metode_pengiriman'],
                    'total_bayar' => $totalBayar,
                    'status' => 'menunggu_pembayaran',
                ]);

                foreach ($detailToko as $detail) {
                    $produk = $detail->produk;
                    $jumlah = (int) $detail->jumlah;
                    $hargaSatuan = (float) $produk->harga_dasar;

                    $pesanan->detail()->create([
                        'id_produk' => $produk->id,
                        'nama_produk' => $produk->nama,
                        'jumlah' => $jumlah,
                        'harga_satuan' => $hargaSatuan,
                        'subtotal' => $jumlah * $hargaSatuan,
                    ]);

                    if ($produk->jenis === 'barang') {
                        $stokSebelum = (float) $produk->stok;
                        $stokSesudah = $stokSebelum - $jumlah;

                        $produk->update([
                            'stok' => $stokSesudah,
                        ]);

                        PergerakanStok::create([
                            'id_produk' => $produk->id,
                            'id_pengguna' => $request->user()->id,
                            'jenis' => 'penjualan',
                            'jumlah' => -$jumlah,
                            'stok_sebelum' => $stokSebelum,
                            'stok_sesudah' => $stokSesudah,
                            'keterangan' => 'Pesanan '.$pesanan->nomor_pesanan,
                        ]);
                    }
                }

                Pembayaran::create([
                    'id_pesanan' => $pesanan->id,
                    'metode' => $validated['metode_pembayaran'],
                    'jumlah_bayar' => $totalBayar,
                    'status' => 'menunggu',
                    'waktu_bayar' => null,
                ]);

                if ($validated['metode_pengiriman'] === 'diantar') {
                    Pengiriman::create([
                        'id_pesanan' => $pesanan->id,
                        'nama_kurir' => null,
                        'nomor_resi' => null,
                        'status' => 'disiapkan',
                    ]);
                }

                $pesananDibuat->push($pesanan);
            }

            DetailKeranjang::query()
                ->whereIn('id', $detailTerpilih->pluck('id'))
                ->delete();

            return $pesananDibuat;
        });

        return redirect()
            ->route('checkout.berhasil')
            ->with('daftar_pesanan', $daftarPesanan->pluck('id')->all())
            ->with('success', 'Pesanan berhasil dibuat.');
    }

    public function berhasil(Request $request): View|RedirectResponse
    {
        $idPesanan = session('daftar_pesanan', []);

        if (empty($idPesanan)) {
            return redirect()->route('marketplace');
        }

        $daftarPesanan = Pesanan::query()
            ->with(['toko', 'detail', 'pembayaran', 'pengiriman'])
            ->where('id_pembeli', $request->user()->id)
            ->whereIn('id', $idPesanan)
            ->latest('id')
            ->get();

        return view('pages.checkout-berhasil', [
            'daftarPesanan' => $daftarPesanan,
        ]);
    }

    private function ambilDetailTerpilih(Request $request, array $idDetail)
    {
        return DetailKeranjang::query()
            ->with('produk.toko.usaha')
            ->whereIn('id', $idDetail)
            ->whereHas('keranjang', function ($query) use ($request) {
                $query
                    ->where('id_pengguna', $request->user()->id)
                    ->where('status', 'aktif');
            })
            ->get();
    }
}