<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Seeder data awal.
 *
 * Membuat satu akun demo agar tim bisa langsung mencoba dashboard
 * tanpa daftar dulu. Jalankan dengan: php artisan db:seed
 *
 * Akun demo:
 * Email    : demo@mrintis.test
 * Password : password
 *
 * Jangan memakai akun/password demo ini di server publik.
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Mengisi data awal database.
     */
    public function run(): void
    {
        // updateOrCreate membuat akun jika belum ada, memperbarui jika sudah ada.
        // Dengan begitu seeder aman dijalankan lebih dari sekali.
        User::updateOrCreate(
    ['email' => 'demo@mrintis.test'],
    [
        'nama' => 'Amanda',
        'jenis_akun' => 'pemula',
        'kata_sandi' => 'password',
    ],
);
    }
}
