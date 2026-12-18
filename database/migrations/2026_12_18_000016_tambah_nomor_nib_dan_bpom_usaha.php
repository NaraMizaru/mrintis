<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('usaha', function (Blueprint $table) {
            if (! Schema::hasColumn('usaha', 'nomor_nib')) {
                $table->string('nomor_nib', 100)->nullable()->after('email_usaha');
            }

            if (! Schema::hasColumn('usaha', 'nomor_bpom')) {
                $table->string('nomor_bpom', 100)->nullable()->after('nomor_nib');
            }
        });
    }

    public function down(): void
    {
        // Kolom tidak dihapus otomatis agar nomor legalitas tidak hilang saat rollback.
    }
};