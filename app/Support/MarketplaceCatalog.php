<?php

namespace App\Support;

/**
 * Katalog contoh Marketplace.
 *
 * Pada tahap desain Figma ini produk masih data contoh di kode,
 * belum tabel database dan belum transaksi sungguhan.
 * Nanti, saat fitur etalase dibuat, data ini diganti query dari
 * tabel products tanpa perlu mengubah tampilan kartunya.
 */
class MarketplaceCatalog
{
    /**
     * Daftar kategori yang tampil sebagai chip dan lingkaran kategori.
     *
     * @return array<int, string>
     */
    public static function categories(): array
    {
        return [
            'Semua',
            'Makanan',
            'Minuman',
            'Kerajinan',
            'Jasa',
            'Bahan Baku',
            'Kebutuhan Harian',
        ];
    }

    /**
     * Daftar produk/jasa contoh dari pelaku usaha lokal Sukabumi.
     * Harga dalam Rupiah dan hanya contoh untuk demo.
     *
     * @return array<int, array{name: string, store: string, category: string, price: int, old_price: int|null, badge: string, initial: string, color: string}>
     */
    public static function products(): array
    {
        return [
            ['name' => 'Brownies Panggang Cokelat', 'store' => 'Dapur Amanda', 'category' => 'Makanan', 'price' => 45000, 'old_price' => 60000, 'badge' => 'Pre-order', 'initial' => 'B', 'color' => 'brown'],
            ['name' => 'Kopi Arabika Sukabumi 200g', 'store' => 'Kopi Lereng', 'category' => 'Minuman', 'price' => 68000, 'old_price' => 85000, 'badge' => 'Lokal', 'initial' => 'K', 'color' => 'green'],
            ['name' => 'Tas Anyaman Pandan', 'store' => 'Anyam Rasa', 'category' => 'Kerajinan', 'price' => 95000, 'old_price' => null, 'badge' => 'Handmade', 'initial' => 'T', 'color' => 'sand'],
            ['name' => 'Jasa Desain Logo UMKM', 'store' => 'Studio Rintis', 'category' => 'Jasa', 'price' => 150000, 'old_price' => 250000, 'badge' => 'Jasa', 'initial' => 'L', 'color' => 'purple'],
            ['name' => 'Tepung Terigu Premium 1kg', 'store' => 'Bahan DapurKu', 'category' => 'Bahan Baku', 'price' => 14500, 'old_price' => 17000, 'badge' => 'Bahan', 'initial' => 'T', 'color' => 'blue'],
            ['name' => 'Sambal Rumahan Botol', 'store' => 'Dapur Amanda', 'category' => 'Makanan', 'price' => 28000, 'old_price' => 35000, 'badge' => 'Baru', 'initial' => 'S', 'color' => 'red'],
            ['name' => 'Teh Melati Kemasan', 'store' => 'Kopi Lereng', 'category' => 'Minuman', 'price' => 32000, 'old_price' => null, 'badge' => 'Lokal', 'initial' => 'T', 'color' => 'teal'],
            ['name' => 'Jasa Foto Produk HP', 'store' => 'Studio Rintis', 'category' => 'Jasa', 'price' => 100000, 'old_price' => 175000, 'badge' => 'Jasa', 'initial' => 'F', 'color' => 'orange'],
            ['name' => 'Gula Aren Organik 500g', 'store' => 'Bahan DapurKu', 'category' => 'Bahan Baku', 'price' => 30000, 'old_price' => 38000, 'badge' => 'Bahan', 'initial' => 'G', 'color' => 'amber'],
            ['name' => 'Sabun Cuci Piring 800ml', 'store' => 'Warung Naik Kelas', 'category' => 'Kebutuhan Harian', 'price' => 18000, 'old_price' => 22000, 'badge' => 'Hemat', 'initial' => 'S', 'color' => 'cyan'],
        ];
    }
}
