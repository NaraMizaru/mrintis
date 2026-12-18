<?php

namespace App\Services;

use App\Models\Toko;
use App\Models\User;

class TokoPenggunaService
{
    public function ambilTokoTerdaftar(User $pengguna): ?Toko
    {
        return $pengguna->usaha()
            ->with('toko')
            ->first()
            ?->toko;
    }
}