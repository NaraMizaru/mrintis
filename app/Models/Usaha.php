<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Usaha extends Model
{
    use HasFactory;

    protected $table = 'usaha';

    public const CREATED_AT = 'dibuat_pada';
    public const UPDATED_AT = 'diubah_pada';

    protected $fillable = [
    'id_pemilik',
    'nama',
    'deskripsi',
    'kategori_usaha',
    'alamat',
    'kota',
    'telepon',
    'email_usaha',
    'nomor_nib',
'nomor_bpom',
    'jenis_asal',
    'status',
    
];

    public function pemilik(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pemilik');
    }

    public function toko(): HasOne
    {
        return $this->hasOne(Toko::class, 'id_usaha');
    }
}