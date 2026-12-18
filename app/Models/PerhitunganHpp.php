<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerhitunganHpp extends Model
{
    use HasFactory;

    protected $table = 'perhitungan_hpp';

    public const CREATED_AT = 'dibuat_pada';
    public const UPDATED_AT = 'diubah_pada';

    protected $fillable = [
        'id_pengguna',
        'nama_produk',
        'jumlah_produksi',
        'biaya_bahan',
        'biaya_tenaga',
        'biaya_kemasan',
        'biaya_operasional',
        'biaya_lain',
        'total_biaya',
        'hpp_per_unit',
        'persen_keuntungan',
        'harga_jual',
        'keuntungan_per_unit',
        'biaya_tetap_bulanan',
        'bep_unit',
        'bep_rupiah',
        'jenis_perhitungan',
        'durasi_jam',
        'tarif_per_jam',
        'biaya_transport',
        'biaya_alat',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_produksi' => 'decimal:3',
            'biaya_bahan' => 'decimal:2',
            'biaya_tenaga' => 'decimal:2',
            'biaya_kemasan' => 'decimal:2',
            'biaya_operasional' => 'decimal:2',
            'biaya_lain' => 'decimal:2',
            'total_biaya' => 'decimal:2',
            'hpp_per_unit' => 'decimal:2',
            'persen_keuntungan' => 'decimal:2',
            'harga_jual' => 'decimal:2',
            'keuntungan_per_unit' => 'decimal:2',
            'biaya_tetap_bulanan' => 'decimal:2',
            'bep_unit' => 'decimal:3',
            'bep_rupiah' => 'decimal:2',
            'durasi_jam' => 'decimal:2',
            'tarif_per_jam' => 'decimal:2',
            'biaya_transport' => 'decimal:2',
            'biaya_alat' => 'decimal:2',
        ];
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pengguna');
    }

    public function rincianBahan(): \Illuminate\Database\Eloquent\Relations\HasMany
{
    return $this->hasMany(RincianBahanHpp::class, 'id_perhitungan_hpp');
}
}