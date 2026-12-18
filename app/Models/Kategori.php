<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    protected $table = 'kategori';

    public const CREATED_AT = 'dibuat_pada';
    public const UPDATED_AT = 'diubah_pada';

    protected $fillable = [
        'id_induk',
        'jenis',
        'nama',
        'tautan_kategori',
    ];

    public function induk(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'id_induk');
    }

    public function anak(): HasMany
    {
        return $this->hasMany(Kategori::class, 'id_induk');
    }

    public function produk(): HasMany
    {
        return $this->hasMany(Produk::class, 'id_kategori');
    }
}