<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RincianBahanHpp extends Model
{
    protected $table = 'rincian_bahan_hpp';

    public const CREATED_AT = 'dibuat_pada';
    public const UPDATED_AT = 'diubah_pada';

    protected $fillable = [
        'id_perhitungan_hpp',
        'nama_bahan',
        'jumlah',
        'satuan',
        'harga_satuan',
        'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'decimal:3',
            'harga_satuan' => 'decimal:2',
            'subtotal' => 'decimal:2',
        ];
    }

    public function perhitunganHpp(): BelongsTo
    {
        return $this->belongsTo(PerhitunganHpp::class, 'id_perhitungan_hpp');
    }
}