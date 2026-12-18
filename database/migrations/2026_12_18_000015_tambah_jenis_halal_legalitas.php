<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE legalitas_usaha
            MODIFY jenis ENUM('nib', 'hki_merek', 'halal', 'lainnya') NOT NULL
        ");
    }

    public function down(): void
    {
        DB::table('legalitas_usaha')
            ->where('jenis', 'halal')
            ->update(['jenis' => 'lainnya']);

        DB::statement("
            ALTER TABLE legalitas_usaha
            MODIFY jenis ENUM('nib', 'hki_merek', 'lainnya') NOT NULL
        ");
    }
};