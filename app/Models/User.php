<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['nama', 'email', 'jenis_akun', 'telepon', 'alamat', 'foto', 'kata_sandi'])]
#[Hidden(['kata_sandi', 'token_ingat'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $table = 'pengguna';
    public const CREATED_AT = 'dibuat_pada';
    public const UPDATED_AT = 'diubah_pada';

    protected function casts(): array
    {
        return [
            'email_terverifikasi_pada' => 'datetime',
            'kata_sandi' => 'hashed',
        ];
    }

    public function getAuthPasswordName(): string
    {
        return 'kata_sandi';
    }

    public function getRememberTokenName(): string
    {
        return 'token_ingat';
    }

    // Jembatan nama lama agar tampilan yang memakai $user->name tetap jalan.
    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->nama,
            set: fn ($value) => ['nama' => $value],
        );
    }

    protected function phone(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->telepon,
            set: fn ($value) => ['telepon' => $value],
        );
    }

    protected function address(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->alamat,
            set: fn ($value) => ['alamat' => $value],
        );
    }

    public function ideaChecks(): HasMany
    {
        return $this->hasMany(IdeaCheck::class, 'id_pengguna');
    }

    public function perhitunganHpp()
    {
    return $this->hasMany(PerhitunganHpp::class, 'id_pengguna');
    }

    public function rencanaUsaha()
{
    return $this->hasMany(RencanaUsaha::class, 'id_pengguna');
}

public function legalitasUsaha()
{
    return $this->hasMany(LegalitasUsaha::class, 'id_pengguna');
}

public function usaha()
{
    return $this->hasMany(Usaha::class, 'id_pemilik');
}

public function keranjang(): \Illuminate\Database\Eloquent\Relations\HasMany
{
    return $this->hasMany(Keranjang::class, 'id_pengguna');
}
public function favorit(): \Illuminate\Database\Eloquent\Relations\HasMany
{
    return $this->hasMany(Favorit::class, 'id_pengguna');
}
}