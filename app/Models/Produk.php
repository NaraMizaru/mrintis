<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk';

    public const CREATED_AT = 'dibuat_pada';
    public const UPDATED_AT = 'diubah_pada';

    protected $fillable = [
        'id_toko',
        'id_kategori',
        'nama',
        'deskripsi',
        'foto',
        'harga_dasar',
        'harga_modal',
        'satuan',
        'stok',
        'stok_minimum',
        'jenis',
        'status',
        'id_kategori',
    ];

    protected function casts(): array
    {
        return [
            'harga_dasar' => 'decimal:2',
            'harga_modal' => 'decimal:2',
            'stok' => 'decimal:3',
            'stok_minimum' => 'decimal:3',
        ];
    }

    public function toko(): BelongsTo
    {
        return $this->belongsTo(Toko::class, 'id_toko');
    }

    public function pergerakanStok(): HasMany
    {
        return $this->hasMany(PergerakanStok::class, 'id_produk');
    }

    public function stokMenipis(): bool
    {
        return $this->jenis === 'barang'
            && (float) $this->stok <= (float) $this->stok_minimum;
    }

    public function kategori(): \Illuminate\Database\Eloquent\Relations\BelongsTo
{
    return $this->belongsTo(Kategori::class, 'id_kategori');
}
}