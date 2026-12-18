<?php

namespace Database\Seeders;

use App\Models\IdeaCheck;
use App\Models\Kategori;
use App\Models\LegalitasUsaha;
use App\Models\PergerakanStok;
use App\Models\PerhitunganHpp;
use App\Models\Produk;
use App\Models\RencanaUsaha;
use App\Models\RincianBahanHpp;
use App\Models\Toko;
use App\Models\Usaha;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Seeder data awal.
 *
 * Akun demo (password: "password"):
 * - demo@mrintis.test    (pemula, untuk mencoba dashboard & belanja)
 * - penjual@mrintis.test (pebisnis_lama, pemilik toko Kopi Lereng)
 * - dapur@mrintis.test   (pebisnis_lama, pemilik toko Dapur Sari)
 *
 * Jangan memakai akun/password demo ini di server publik.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $amanda = User::updateOrCreate(
            ['email' => 'demo@mrintis.test'],
            [
                'nama' => 'Amanda',
                'jenis_akun' => 'pemula',
                'telepon' => '081234567890',
                'alamat' => 'Jl. Ahmad Yani No. 12, Sukabumi',
                'kata_sandi' => 'password',
            ],
        );

        $budi = User::updateOrCreate(
            ['email' => 'penjual@mrintis.test'],
            [
                'nama' => 'Budi Santoso',
                'jenis_akun' => 'pebisnis_lama',
                'telepon' => '081298765432',
                'alamat' => 'Jl. Siliwangi No. 45, Sukabumi',
                'kata_sandi' => 'password',
            ],
        );

        $sari = User::updateOrCreate(
            ['email' => 'dapur@mrintis.test'],
            [
                'nama' => 'Sari Rahmawati',
                'jenis_akun' => 'pebisnis_lama',
                'telepon' => '081355667788',
                'alamat' => 'Jl. Bhayangkara No. 8, Sukabumi',
                'kata_sandi' => 'password',
            ],
        );

        $kategoriMakanan = Kategori::firstOrCreate(
            ['jenis' => 'produk', 'tautan_kategori' => 'makanan'],
            ['id_induk' => null, 'nama' => 'Makanan'],
        );
        $kategoriMinuman = Kategori::firstOrCreate(
            ['jenis' => 'produk', 'tautan_kategori' => 'minuman'],
            ['id_induk' => null, 'nama' => 'Minuman'],
        );
        $kategoriKerajinan = Kategori::firstOrCreate(
            ['jenis' => 'produk', 'tautan_kategori' => 'kerajinan'],
            ['id_induk' => null, 'nama' => 'Kerajinan'],
        );
        $kategoriJasaDesain = Kategori::firstOrCreate(
            ['jenis' => 'jasa', 'tautan_kategori' => 'jasa-desain'],
            ['id_induk' => null, 'nama' => 'Jasa Desain'],
        );

        $usahaKopi = Usaha::updateOrCreate(
            ['id_pemilik' => $budi->id, 'nama' => 'Kopi Lereng Sukabumi'],
            [
                'deskripsi' => 'Usaha kopi sangrai lokal dan jasa desain kemasan untuk UMKM.',
                'kategori_usaha' => 'Minuman',
                'alamat' => 'Jl. Siliwangi No. 45, Sukabumi',
                'kota' => 'Sukabumi',
                'telepon' => '081298765432',
                'email_usaha' => 'halo@kopilereng.test',
                'nomor_nib' => '1234000192837',
                'jenis_asal' => 'pebisnis_lama',
                'status' => 'aktif',
            ],
        );

        $tokoKopi = Toko::updateOrCreate(
            ['id_usaha' => $usahaKopi->id],
            [
                'nama' => 'Kopi Lereng',
                'tautan_toko' => 'kopi-lereng',
                'deskripsi' => 'Kopi arabika dan teh pilihan langsung dari petani lokal Sukabumi.',
                'alamat' => 'Jl. Siliwangi No. 45, Sukabumi',
                'telepon' => '081298765432',
                'sedang_buka' => true,
            ],
        );

        $usahaDapur = Usaha::updateOrCreate(
            ['id_pemilik' => $sari->id, 'nama' => 'Dapur Sari Rumahan'],
            [
                'deskripsi' => 'Camilan rumahan, sambal botol, dan kerajinan lokal siap kirim.',
                'kategori_usaha' => 'Makanan',
                'alamat' => 'Jl. Bhayangkara No. 8, Sukabumi',
                'kota' => 'Sukabumi',
                'telepon' => '081355667788',
                'email_usaha' => 'order@dapursari.test',
                'nomor_nib' => '1234000991122',
                'jenis_asal' => 'pebisnis_lama',
                'status' => 'aktif',
            ],
        );

        $tokoDapur = Toko::updateOrCreate(
            ['id_usaha' => $usahaDapur->id],
            [
                'nama' => 'Dapur Sari',
                'tautan_toko' => 'dapur-sari',
                'deskripsi' => 'Aneka kue panggang segar dan olahan rumahan tanpa pengawet.',
                'alamat' => 'Jl. Bhayangkara No. 8, Sukabumi',
                'telepon' => '081355667788',
                'sedang_buka' => true,
            ],
        );

        $daftarProduk = [
            [
                'toko' => $tokoKopi,
                'pemilik' => $budi,
                'id_kategori' => $kategoriMinuman->id,
                'nama' => 'Kopi Arabika Sukabumi 200g',
                'deskripsi' => 'Biji kopi arabika sangrai medium dengan aroma cokelat dan karamel.',
                'harga_dasar' => 68000,
                'harga_modal' => 42000,
                'satuan' => 'bungkus',
                'stok' => 35,
                'stok_minimum' => 5,
                'jenis' => 'barang',
            ],
            [
                'toko' => $tokoKopi,
                'pemilik' => $budi,
                'id_kategori' => $kategoriMinuman->id,
                'nama' => 'Teh Melati Kemasan 100g',
                'deskripsi' => 'Teh daun pilihan dengan wangi melati alami.',
                'harga_dasar' => 32000,
                'harga_modal' => 18000,
                'satuan' => 'bungkus',
                'stok' => 24,
                'stok_minimum' => 5,
                'jenis' => 'barang',
            ],
            [
                'toko' => $tokoKopi,
                'pemilik' => $budi,
                'id_kategori' => $kategoriJasaDesain->id,
                'nama' => 'Jasa Desain Logo UMKM',
                'deskripsi' => 'Paket desain logo sederhana, 2 pilihan konsep, dan file siap cetak.',
                'harga_dasar' => 150000,
                'harga_modal' => 50000,
                'satuan' => 'paket',
                'stok' => 0,
                'stok_minimum' => 0,
                'jenis' => 'jasa',
            ],
            [
                'toko' => $tokoDapur,
                'pemilik' => $sari,
                'id_kategori' => $kategoriMakanan->id,
                'nama' => 'Brownies Panggang Cokelat',
                'deskripsi' => 'Brownies fudgy panggang harian dengan topping kacang almond.',
                'harga_dasar' => 45000,
                'harga_modal' => 26000,
                'satuan' => 'kotak',
                'stok' => 20,
                'stok_minimum' => 5,
                'jenis' => 'barang',
            ],
            [
                'toko' => $tokoDapur,
                'pemilik' => $sari,
                'id_kategori' => $kategoriMakanan->id,
                'nama' => 'Sambal Rumahan Botol 150g',
                'deskripsi' => 'Sambal bawang rumahan pedas gurih dalam kemasan botol tersegel.',
                'harga_dasar' => 28000,
                'harga_modal' => 15000,
                'satuan' => 'botol',
                'stok' => 40,
                'stok_minimum' => 8,
                'jenis' => 'barang',
            ],
            [
                'toko' => $tokoDapur,
                'pemilik' => $sari,
                'id_kategori' => $kategoriKerajinan->id,
                'nama' => 'Tas Anyaman Pandan',
                'deskripsi' => 'Tas belanja anyaman pandan buatan pengrajin lokal.',
                'harga_dasar' => 95000,
                'harga_modal' => 60000,
                'satuan' => 'pcs',
                'stok' => 12,
                'stok_minimum' => 3,
                'jenis' => 'barang',
            ],
        ];

        foreach ($daftarProduk as $item) {
            $produk = Produk::updateOrCreate(
                ['id_toko' => $item['toko']->id, 'nama' => $item['nama']],
                [
                    'id_kategori' => $item['id_kategori'],
                    'deskripsi' => $item['deskripsi'],
                    'harga_dasar' => $item['harga_dasar'],
                    'harga_modal' => $item['harga_modal'],
                    'satuan' => $item['satuan'],
                    'stok' => $item['stok'],
                    'stok_minimum' => $item['stok_minimum'],
                    'jenis' => $item['jenis'],
                    'status' => 'terbit',
                ],
            );

            if ($produk->jenis === 'barang' && (float) $produk->stok > 0) {
                PergerakanStok::firstOrCreate(
                    ['id_produk' => $produk->id, 'jenis' => 'stok_awal'],
                    [
                        'id_pengguna' => $item['pemilik']->id,
                        'jumlah' => $produk->stok,
                        'stok_sebelum' => 0,
                        'stok_sesudah' => $produk->stok,
                        'keterangan' => 'Stok awal dari data contoh',
                    ],
                );
            }
        }

        IdeaCheck::updateOrCreate(
            [
                'id_pengguna' => $amanda->id,
                'ide_usaha' => 'Jual brownies panggang rumahan sistem pre-order untuk mahasiswa dan pekerja Sukabumi',
            ],
            [
                'kisaran_modal' => '1_5_juta',
                'lokasi' => 'Sukabumi',
                'keahlian' => 'Membuat kue rumahan dan promosi lewat WhatsApp serta Instagram',
                'skor' => 82,
                'kesimpulan' => 'Realistis untuk dimulai dalam skala uji coba',
                'catatan_risiko' => [
                    'Bahan baku kue mudah berubah harga, catat HPP secara rutin.',
                    'Pastikan jadwal pre-order jelas agar produk selalu segar.',
                ],
                'langkah_awal' => [
                    'Buat paket tester untuk 10 calon pembeli pertama.',
                    'Hitung HPP dan harga jual menggunakan Kalkulator HPP.',
                ],
            ],
        );

        $hpp = PerhitunganHpp::updateOrCreate(
            [
                'id_pengguna' => $amanda->id,
                'nama_produk' => 'Brownies Panggang Cokelat',
            ],
            [
                'jenis_perhitungan' => 'barang',
                'jumlah_produksi' => 20,
                'durasi_jam' => null,
                'tarif_per_jam' => null,
                'biaya_bahan' => 200000,
                'biaya_tenaga' => 60000,
                'biaya_kemasan' => 40000,
                'biaya_operasional' => 30000,
                'biaya_transport' => 0,
                'biaya_alat' => 0,
                'biaya_lain' => 10000,
                'total_biaya' => 340000,
                'hpp_per_unit' => 17000,
                'persen_keuntungan' => 30,
                'harga_jual' => 22500,
                'keuntungan_per_unit' => 5500,
                'biaya_tetap_bulanan' => 550000,
                'bep_unit' => 100,
                'bep_rupiah' => 2250000,
            ],
        );

        $bahanHpp = [
            ['nama_bahan' => 'Cokelat batang', 'jumlah' => 1, 'satuan' => 'kg', 'harga_satuan' => 80000, 'subtotal' => 80000],
            ['nama_bahan' => 'Tepung terigu', 'jumlah' => 2, 'satuan' => 'kg', 'harga_satuan' => 15000, 'subtotal' => 30000],
            ['nama_bahan' => 'Telur dan mentega', 'jumlah' => 1, 'satuan' => 'paket', 'harga_satuan' => 90000, 'subtotal' => 90000],
        ];

        foreach ($bahanHpp as $bahan) {
            RincianBahanHpp::updateOrCreate(
                [
                    'id_perhitungan_hpp' => $hpp->id,
                    'nama_bahan' => $bahan['nama_bahan'],
                ],
                [
                    'jumlah' => $bahan['jumlah'],
                    'satuan' => $bahan['satuan'],
                    'harga_satuan' => $bahan['harga_satuan'],
                    'subtotal' => $bahan['subtotal'],
                ],
            );
        }

        RencanaUsaha::updateOrCreate(
            [
                'id_pengguna' => $amanda->id,
                'nama_usaha' => 'Dapur Amanda',
            ],
            [
                'jenis_usaha' => 'Kuliner Rumahan',
                'segmen_pelanggan' => 'Mahasiswa, pekerja kantoran, dan keluarga muda di Sukabumi.',
                'nilai_ditawarkan' => 'Brownies panggang segar dibuat sesuai pesanan tanpa pengawet.',
                'saluran_penjualan' => 'Marketplace Mrintis, WhatsApp Business, dan Instagram.',
                'hubungan_pelanggan' => 'Layanan pre-order cepat dan diskon pembelian ulang.',
                'sumber_pendapatan' => 'Penjualan eceran kotak brownies dan paket hampers.',
                'sumber_daya_utama' => 'Oven rumahan, resep teruji, dan bahan cokelat berkualitas.',
                'aktivitas_utama' => 'Belanja bahan, produksi sesuai PO, pengemasan, dan pengiriman.',
                'mitra_utama' => 'Toko bahan kue lokal dan kurir dalam kota.',
                'struktur_biaya' => 'Bahan baku, kemasan kotak, listrik/gas, dan promosi.',
            ],
        );

        LegalitasUsaha::updateOrCreate(
            [
                'id_pengguna' => $amanda->id,
                'nama_usaha' => 'Dapur Amanda',
                'jenis' => 'nib',
            ],
            [
                'status' => 'disiapkan',
                'nomor_dokumen' => null,
                'daftar_periksa' => ['ktp', 'npwp', 'alamat_usaha'],
                'catatan' => 'Menyiapkan data KBLI kuliner rumahan untuk pendaftaran OSS.',
            ],
        );

        LegalitasUsaha::updateOrCreate(
            [
                'id_pengguna' => $amanda->id,
                'nama_usaha' => 'Dapur Amanda',
                'jenis' => 'halal',
            ],
            [
                'status' => 'belum_diajukan',
                'nomor_dokumen' => null,
                'daftar_periksa' => ['daftar_bahan'],
                'catatan' => 'Akan diajukan melalui jalur self-declare setelah NIB terbit.',
            ],
        );
    }
}
