<?php

namespace App\Http\Controllers;

use App\Models\PerhitunganHpp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PerhitunganHppController extends Controller
{
    /**
     * Menampilkan form Kalkulator HPP dan riwayat perhitungan pengguna.
     */
    public function create(Request $request): View
    {
        $riwayat = $request->user()
            ->perhitunganHpp()
            ->latest('dibuat_pada')
            ->limit(10)
            ->get();

        return view('hpp.create', compact('riwayat'));
    }

    /**
     * Menyimpan perhitungan HPP Barang atau Jasa.
     */
    public function store(Request $request): RedirectResponse
    {
        $jenis = $request->input('jenis_perhitungan', 'barang');
        $modeJasa = $jenis === 'jasa';

        $data = $request->validate([
            'jenis_perhitungan' => ['required', Rule::in(['barang', 'jasa'])],
            'nama_produk' => ['required', 'string', 'max:255'],

            // Khusus Barang
            'jumlah_produksi' => [
                Rule::requiredIf(! $modeJasa),
                'nullable',
                'numeric',
                'gt:0',
            ],
            'bahan' => ['nullable', 'array'],
            'bahan.*.nama_bahan' => ['nullable', 'string', 'max:255'],
            'bahan.*.jumlah' => ['nullable', 'numeric', 'min:0'],
            'bahan.*.satuan' => ['nullable', 'string', 'max:50'],
            'bahan.*.harga_satuan' => ['nullable', 'numeric', 'min:0'],
            'biaya_tenaga' => ['nullable', 'numeric', 'min:0'],
            'biaya_kemasan' => ['nullable', 'numeric', 'min:0'],

            // Khusus Jasa
            'durasi_jam' => [
                Rule::requiredIf($modeJasa),
                'nullable',
                'numeric',
                'gt:0',
            ],
            'tarif_per_jam' => [
                Rule::requiredIf($modeJasa),
                'nullable',
                'numeric',
                'min:0',
            ],
            'biaya_transport' => ['nullable', 'numeric', 'min:0'],
            'biaya_alat' => ['nullable', 'numeric', 'min:0'],

            // Biaya umum
            'biaya_operasional' => ['nullable', 'numeric', 'min:0'],
            'biaya_lain' => ['nullable', 'numeric', 'min:0'],
            'biaya_tetap_bulanan' => ['nullable', 'numeric', 'min:0'],
        ], [
            'jenis_perhitungan.required' => 'Pilih jenis perhitungan Barang atau Jasa.',
            'nama_produk.required' => 'Nama produk atau jasa wajib diisi.',
            'jumlah_produksi.required' => 'Jumlah hasil produksi wajib diisi.',
            'jumlah_produksi.gt' => 'Jumlah hasil produksi harus lebih dari 0.',
            'durasi_jam.required' => 'Lama pengerjaan wajib diisi.',
            'durasi_jam.gt' => 'Lama pengerjaan harus lebih dari 0.',
            'tarif_per_jam.required' => 'Tarif tenaga per jam wajib diisi.',
        ]);

        // Rincian bahan hanya dipakai untuk Barang.
        $rincianBahan = collect($modeJasa ? [] : ($data['bahan'] ?? []))
            ->map(function (array $bahan): array {
                $jumlah = (float) ($bahan['jumlah'] ?? 0);
                $hargaSatuan = (float) ($bahan['harga_satuan'] ?? 0);

                return [
                    'nama_bahan' => trim((string) ($bahan['nama_bahan'] ?? '')),
                    'jumlah' => $jumlah,
                    'satuan' => trim((string) ($bahan['satuan'] ?? 'pcs')) ?: 'pcs',
                    'harga_satuan' => $hargaSatuan,
                    'subtotal' => $jumlah * $hargaSatuan,
                ];
            })
            ->filter(function (array $bahan): bool {
                // Baris yang benar-benar kosong tidak disimpan.
                return $bahan['nama_bahan'] !== ''
                    || $bahan['jumlah'] > 0
                    || $bahan['harga_satuan'] > 0;
            })
            ->values();

        // Kalau bahan diisi sebagian, nama dan jumlahnya wajib lengkap.
        foreach ($rincianBahan as $bahan) {
            if ($bahan['nama_bahan'] === '' || $bahan['jumlah'] <= 0) {
                return back()
                    ->withErrors([
                        'bahan' => 'Setiap bahan yang diisi harus memiliki nama dan jumlah lebih dari 0.',
                    ])
                    ->withInput();
            }
        }

        $biayaBahan = $modeJasa ? 0 : (float) $rincianBahan->sum('subtotal');

        $durasiJam = $modeJasa ? (float) $data['durasi_jam'] : null;
        $tarifPerJam = $modeJasa ? (float) $data['tarif_per_jam'] : null;
        $biayaTransport = $modeJasa ? (float) ($data['biaya_transport'] ?? 0) : 0;
        $biayaAlat = $modeJasa ? (float) ($data['biaya_alat'] ?? 0) : 0;

        $biayaTenaga = $modeJasa
            ? $durasiJam * $tarifPerJam
            : (float) ($data['biaya_tenaga'] ?? 0);

        $biayaKemasan = $modeJasa
            ? 0
            : (float) ($data['biaya_kemasan'] ?? 0);

        $biayaOperasional = (float) ($data['biaya_operasional'] ?? 0);
        $biayaLain = (float) ($data['biaya_lain'] ?? 0);
        $biayaTetapBulanan = (float) ($data['biaya_tetap_bulanan'] ?? 0);

        // Untuk Jasa, satu perhitungan mewakili satu pekerjaan.
        $jumlahProduksi = $modeJasa
            ? 1
            : (float) $data['jumlah_produksi'];

        $totalBiaya = $biayaBahan
            + $biayaTenaga
            + $biayaKemasan
            + $biayaTransport
            + $biayaAlat
            + $biayaOperasional
            + $biayaLain;

        $hppPerUnit = $jumlahProduksi > 0
            ? $totalBiaya / $jumlahProduksi
            : 0;

        // Keuntungan awal 30%, nanti bisa diubah memakai slider di halaman hasil.
        $persenKeuntungan = 30;
        $hargaSebelumDibulatkan = $hppPerUnit * (1 + ($persenKeuntungan / 100));

        // Harga jual dibulatkan ke atas ke kelipatan Rp500.
        $hargaJual = $hargaSebelumDibulatkan > 0
            ? ceil($hargaSebelumDibulatkan / 500) * 500
            : 0;

        $keuntunganPerUnit = max(0, $hargaJual - $hppPerUnit);

        $bepUnit = null;
        $bepRupiah = null;

        if ($biayaTetapBulanan > 0 && $keuntunganPerUnit > 0) {
            $bepUnit = (int) ceil($biayaTetapBulanan / $keuntunganPerUnit);
            $bepRupiah = $bepUnit * $hargaJual;
        }

        $perhitungan = DB::transaction(function () use (
            $request,
            $data,
            $modeJasa,
            $jumlahProduksi,
            $durasiJam,
            $tarifPerJam,
            $biayaTransport,
            $biayaAlat,
            $biayaBahan,
            $biayaTenaga,
            $biayaKemasan,
            $biayaOperasional,
            $biayaLain,
            $persenKeuntungan,
            $biayaTetapBulanan,
            $totalBiaya,
            $hppPerUnit,
            $hargaJual,
            $keuntunganPerUnit,
            $bepUnit,
            $bepRupiah,
            $rincianBahan
        ): PerhitunganHpp {
            $perhitungan = $request->user()->perhitunganHpp()->create([
                'jenis_perhitungan' => $data['jenis_perhitungan'],
                'nama_produk' => $data['nama_produk'],
                'jumlah_produksi' => $jumlahProduksi,
                'durasi_jam' => $durasiJam,
                'tarif_per_jam' => $tarifPerJam,
                'biaya_transport' => $biayaTransport,
                'biaya_alat' => $biayaAlat,
                'biaya_bahan' => $biayaBahan,
                'biaya_tenaga' => $biayaTenaga,
                'biaya_kemasan' => $biayaKemasan,
                'biaya_operasional' => $biayaOperasional,
                'biaya_lain' => $biayaLain,
                'persen_keuntungan' => $persenKeuntungan,
                'biaya_tetap_bulanan' => $biayaTetapBulanan,
                'total_biaya' => $totalBiaya,
                'hpp_per_unit' => $hppPerUnit,
                'harga_jual' => $hargaJual,
                'keuntungan_per_unit' => $keuntunganPerUnit,
                'bep_unit' => $bepUnit,
                'bep_rupiah' => $bepRupiah,
            ]);

            if (! $modeJasa && $rincianBahan->isNotEmpty()) {
                $perhitungan->rincianBahan()->createMany(
                    $rincianBahan->all()
                );
            }

            return $perhitungan;
        });

        return redirect()
            ->route('hpp.show', $perhitungan)
            ->with('success', 'Perhitungan HPP berhasil disimpan.');
    }

    /**
     * Menampilkan hasil perhitungan HPP.
     */
    public function show(Request $request, PerhitunganHpp $perhitunganHpp): View
    {
        abort_unless(
            $perhitunganHpp->id_pengguna === $request->user()->id,
            403
        );

        $perhitunganHpp->load('rincianBahan');

        return view('hpp.show', compact('perhitunganHpp'));
    }

    /**
     * Menyimpan perubahan persentase keuntungan dari slider halaman hasil.
     */
    public function updateKeuntungan(
        Request $request,
        PerhitunganHpp $perhitunganHpp
    ): RedirectResponse {
        abort_unless(
            $perhitunganHpp->id_pengguna === $request->user()->id,
            403
        );

        $data = $request->validate([
            'persen_keuntungan' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        $persenKeuntungan = (float) $data['persen_keuntungan'];
        $hppPerUnit = (float) $perhitunganHpp->hpp_per_unit;

        $hargaSebelumDibulatkan = $hppPerUnit * (1 + ($persenKeuntungan / 100));

        $hargaJual = $hargaSebelumDibulatkan > 0
            ? ceil($hargaSebelumDibulatkan / 500) * 500
            : 0;

        $keuntunganPerUnit = max(0, $hargaJual - $hppPerUnit);
        $biayaTetapBulanan = (float) $perhitunganHpp->biaya_tetap_bulanan;

        $bepUnit = null;
        $bepRupiah = null;

        if ($biayaTetapBulanan > 0 && $keuntunganPerUnit > 0) {
            $bepUnit = (int) ceil($biayaTetapBulanan / $keuntunganPerUnit);
            $bepRupiah = $bepUnit * $hargaJual;
        }

        $perhitunganHpp->update([
            'persen_keuntungan' => $persenKeuntungan,
            'harga_jual' => $hargaJual,
            'keuntungan_per_unit' => $keuntunganPerUnit,
            'bep_unit' => $bepUnit,
            'bep_rupiah' => $bepRupiah,
        ]);

        return back()->with('success', 'Harga jual berhasil diperbarui.');
    }
}