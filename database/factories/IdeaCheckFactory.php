<?php

namespace Database\Factories;

use App\Models\IdeaCheck;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory membuat data contoh IdeaCheck untuk pengujian otomatis.
 *
 * @extends Factory<IdeaCheck>
 */
class IdeaCheckFactory extends Factory
{
    /**
     * Nilai contoh yang dipakai saat test membuat hasil cek ide.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
    'id_pengguna' => User::factory(),
    'ide_usaha' => 'Jual camilan rumahan lewat pesanan online untuk mahasiswa Sukabumi',
    'kisaran_modal' => '1_5_juta',
    'lokasi' => 'Sukabumi',
    'keahlian' => 'Membuat kue dan menjual lewat WhatsApp',
    'skor' => 78,
    'kesimpulan' => 'Cukup realistis, uji kecil dulu',
    'catatan_risiko' => ['Uji permintaan sebelum stok besar.'],
    'langkah_awal' => ['Tanya 10 calon pembeli.'],
];
    }
}
