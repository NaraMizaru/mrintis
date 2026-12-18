<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('usaha', function (Blueprint $table): void {
            if (! Schema::hasColumn('usaha', 'deskripsi')) {
                $table->text('deskripsi')->nullable();
            }

            if (! Schema::hasColumn('usaha', 'kategori_usaha')) {
                $table->string('kategori_usaha', 100)->nullable();
            }

            if (! Schema::hasColumn('usaha', 'alamat')) {
                $table->text('alamat')->nullable();
            }

            if (! Schema::hasColumn('usaha', 'kota')) {
                $table->string('kota', 100)->nullable();
            }

            if (! Schema::hasColumn('usaha', 'telepon')) {
                $table->string('telepon', 30)->nullable();
            }

            if (! Schema::hasColumn('usaha', 'email_usaha')) {
                $table->string('email_usaha', 255)->nullable();
            }
        });

        Schema::table('toko', function (Blueprint $table): void {
            if (! Schema::hasColumn('toko', 'deskripsi')) {
                $table->text('deskripsi')->nullable();
            }

            if (! Schema::hasColumn('toko', 'logo')) {
                $table->string('logo')->nullable();
            }

            if (! Schema::hasColumn('toko', 'banner')) {
                $table->string('banner')->nullable();
            }

            if (! Schema::hasColumn('toko', 'alamat')) {
                $table->text('alamat')->nullable();
            }

            if (! Schema::hasColumn('toko', 'telepon')) {
                $table->string('telepon', 30)->nullable();
            }
        });
    }

    public function down(): void
    {
        // Kolom tidak dihapus otomatis supaya data bisnis tidak hilang saat rollback.
    }
};