<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LegalitasUsaha extends Model
{
    use HasFactory;

    protected $table = 'legalitas_usaha';

    public const CREATED_AT = 'dibuat_pada';
    public const UPDATED_AT = 'diubah_pada';

    protected $fillable = [
        'id_pengguna',
        'nama_usaha',
        'jenis',
        'status',
        'nomor_dokumen',
        'tanggal_pengajuan',
        'tanggal_terbit',
        'tanggal_kedaluwarsa',
        'berkas',
        'daftar_periksa',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pengajuan' => 'date',
            'tanggal_terbit' => 'date',
            'tanggal_kedaluwarsa' => 'date',
            'daftar_periksa' => 'array',
        ];
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pengguna');
    }

    public function labelJenis(): string
{
    return match ($this->jenis) {
        'nib' => 'NIB',
        'hki_merek' => 'HKI / Merek',
        'halal' => 'Sertifikat Halal',
        default => 'Legalitas Lainnya',
    };
}

    public function labelStatus(): string
    {
        return match ($this->status) {
            'belum_diajukan' => 'Belum diajukan',
            'disiapkan' => 'Sedang disiapkan',
            'diajukan' => 'Sudah diajukan',
            'diproses' => 'Sedang diproses',
            'terbit' => 'Sudah terbit',
            'ditolak' => 'Ditolak / perlu perbaikan',
            default => $this->status,
        };
    }
}