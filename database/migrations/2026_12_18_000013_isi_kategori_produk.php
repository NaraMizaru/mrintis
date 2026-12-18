<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        $kategori = [
            'Makanan',
            'Minuman',
            'Fashion',
            'Kerajinan',
            'Pertanian',
            'Kecantikan',
            'Rumah Tangga',
            'Elektronik',
            'Kesehatan',
            'Pendidikan',
            'Lainnya',
        ];

        foreach ($kategori as $nama) {
            DB::table('kategori')->updateOrInsert(
                [
                    'jenis' => 'produk',
                    'tautan_kategori' => Str::slug($nama),
                ],
                [
                    'id_induk' => null,
                    'nama' => $nama,
                    'dibuat_pada' => now(),
                    'diubah_pada' => now(),
                ]
            );
        }

        $kategoriJasa = [
            'Jasa Desain',
            'Jasa Reparasi',
            'Jasa Kebersihan',
            'Jasa Pengiriman',
            'Jasa Pendidikan',
            'Jasa Lainnya',
        ];

        foreach ($kategoriJasa as $nama) {
            DB::table('kategori')->updateOrInsert(
                [
                    'jenis' => 'jasa',
                    'tautan_kategori' => Str::slug($nama),
                ],
                [
                    'id_induk' => null,
                    'nama' => $nama,
                    'dibuat_pada' => now(),
                    'diubah_pada' => now(),
                ]
            );
        }
    }

    public function down(): void
    {
        // Kategori tidak dihapus saat rollback agar produk yang sudah
        // memakai kategori tidak kehilangan datanya.
    }
};