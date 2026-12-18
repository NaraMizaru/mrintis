<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rencana_usaha', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('id_pengguna')
                ->constrained('pengguna')
                ->cascadeOnDelete();

            $table->string('nama_usaha', 150);
            $table->string('jenis_usaha', 100)->nullable();

            $table->text('segmen_pelanggan')->nullable();
            $table->text('nilai_ditawarkan')->nullable();
            $table->text('saluran_penjualan')->nullable();
            $table->text('hubungan_pelanggan')->nullable();
            $table->text('sumber_pendapatan')->nullable();
            $table->text('sumber_daya_utama')->nullable();
            $table->text('aktivitas_utama')->nullable();
            $table->text('mitra_utama')->nullable();
            $table->text('struktur_biaya')->nullable();

            $table->timestamp('dibuat_pada')->nullable();
            $table->timestamp('diubah_pada')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rencana_usaha');
    }
};