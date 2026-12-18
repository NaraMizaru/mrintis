<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Toko extends Model
{
    use HasFactory;

    protected $table = 'toko';

    public const CREATED_AT = 'dibuat_pada';
    public const UPDATED_AT = 'diubah_pada';

    protected $fillable = [
    'id_usaha',
    'nama',
    'tautan_toko',
    'deskripsi',
    'logo',
    'banner',
    'alamat',
    'telepon',
    'sedang_buka',
];

    protected function casts(): array
    {
        return [
            'sedang_buka' => 'boolean',
        ];
    }

    public function usaha(): BelongsTo
    {
        return $this->belongsTo(Usaha::class, 'id_usaha');
    }

    public function produk(): HasMany
    {
        return $this->hasMany(Produk::class, 'id_toko');
    }

    public function transaksiKasir(): HasMany
    {
        return $this->hasMany(TransaksiKasir::class, 'id_toko');
    }
}