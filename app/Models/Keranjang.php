<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Keranjang extends Model
{
    protected $table = 'keranjang';

    public const CREATED_AT = 'dibuat_pada';
    public const UPDATED_AT = 'diubah_pada';

    protected $fillable = [
        'id_pengguna',
        'status',
    ];

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pengguna');
    }

    public function detail(): HasMany
    {
        return $this->hasMany(DetailKeranjang::class, 'id_keranjang');
    }

    public function total(): float
    {
        return (float) $this->detail->sum(
            fn (DetailKeranjang $detail): float =>
                (float) $detail->jumlah * (float) $detail->harga_satuan
        );
    }
}