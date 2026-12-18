<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('legalitas_usaha', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('id_pengguna')
                ->constrained('pengguna')
                ->cascadeOnDelete();

            $table->string('nama_usaha', 150);
            $table->enum('jenis', ['nib', 'hki_merek', 'halal', 'lainnya']);
            $table->enum('status', [
                'belum_diajukan',
                'disiapkan',
                'diajukan',
                'diproses',
                'terbit',
                'ditolak',
            ])->default('belum_diajukan');

            $table->string('nomor_dokumen', 100)->nullable();
            $table->date('tanggal_pengajuan')->nullable();
            $table->date('tanggal_terbit')->nullable();
            $table->date('tanggal_kedaluwarsa')->nullable();
            $table->string('berkas')->nullable();
            $table->json('daftar_periksa')->nullable();
            $table->text('catatan')->nullable();

            $table->timestamp('dibuat_pada')->nullable();
            $table->timestamp('diubah_pada')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('legalitas_usaha');
    }
};