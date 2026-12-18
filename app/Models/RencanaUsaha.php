<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RencanaUsaha extends Model
{
    use HasFactory;

    protected $table = 'rencana_usaha';

    public const CREATED_AT = 'dibuat_pada';
    public const UPDATED_AT = 'diubah_pada';

    protected $fillable = [
        'id_pengguna',
        'nama_usaha',
        'jenis_usaha',
        'segmen_pelanggan',
        'nilai_ditawarkan',
        'saluran_penjualan',
        'hubungan_pelanggan',
        'sumber_pendapatan',
        'sumber_daya_utama',
        'aktivitas_utama',
        'mitra_utama',
        'struktur_biaya',
    ];

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pengguna');
    }

    public function persenTerisi(): int
    {
        $kolom = [
            'segmen_pelanggan',
            'nilai_ditawarkan',
            'saluran_penjualan',
            'hubungan_pelanggan',
            'sumber_pendapatan',
            'sumber_daya_utama',
            'aktivitas_utama',
            'mitra_utama',
            'struktur_biaya',
        ];

        $terisi = collect($kolom)
            ->filter(fn (string $nama) => filled($this->{$nama}))
            ->count();

        return (int) round(($terisi / count($kolom)) * 100);
    }
}