<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'id_pengguna',
    'ide_usaha',
    'kisaran_modal',
    'lokasi',
    'keahlian',
    'skor',
    'kesimpulan',
    'catatan_risiko',
    'langkah_awal',
])]
class IdeaCheck extends Model
{
    use HasFactory;

    protected $table = 'cek_ide';
    public const CREATED_AT = 'dibuat_pada';
    public const UPDATED_AT = 'diubah_pada';

    protected function casts(): array
    {
        return [
            'catatan_risiko' => 'array',
            'langkah_awal' => 'array',
            'skor' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pengguna');
    }

    // Jembatan nama lama agar controller dan tampilan tetap jalan.
    protected function userId(): Attribute
    {
        return Attribute::make(get: fn () => $this->id_pengguna);
    }

    protected function idea(): Attribute
    {
        return Attribute::make(get: fn () => $this->ide_usaha, set: fn ($v) => ['ide_usaha' => $v]);
    }

    protected function capitalRange(): Attribute
    {
        return Attribute::make(get: fn () => $this->kisaran_modal, set: fn ($v) => ['kisaran_modal' => $v]);
    }

    protected function location(): Attribute
    {
        return Attribute::make(get: fn () => $this->lokasi, set: fn ($v) => ['lokasi' => $v]);
    }

    protected function skills(): Attribute
    {
        return Attribute::make(get: fn () => $this->keahlian, set: fn ($v) => ['keahlian' => $v]);
    }

    protected function score(): Attribute
    {
        return Attribute::make(get: fn () => $this->skor, set: fn ($v) => ['skor' => $v]);
    }

    protected function verdict(): Attribute
    {
        return Attribute::make(get: fn () => $this->kesimpulan, set: fn ($v) => ['kesimpulan' => $v]);
    }

    protected function riskNotes(): Attribute
    {
        return Attribute::make(get: fn () => $this->catatan_risiko, set: fn ($v) => ['catatan_risiko' => $v]);
    }

    protected function firstSteps(): Attribute
    {
        return Attribute::make(get: fn () => $this->langkah_awal, set: fn ($v) => ['langkah_awal' => $v]);
    }

    public function capitalLabel(): string
    {
        return match ($this->kisaran_modal) {
            'di_bawah_1_juta' => 'Di bawah Rp1 juta',
            '1_5_juta' => 'Rp1–5 juta',
            '5_20_juta' => 'Rp5–20 juta',
            'di_atas_20_juta' => 'Di atas Rp20 juta',
            default => $this->kisaran_modal,
        };
    }
}