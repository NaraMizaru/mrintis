<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('rincian_bahan_hpp')) {
            Schema::create('rincian_bahan_hpp', function (Blueprint $table): void {
                $table->id();

                $table->foreignId('id_perhitungan_hpp')
                    ->constrained('perhitungan_hpp')
                    ->cascadeOnDelete();

                $table->string('nama_bahan', 150);
                $table->decimal('jumlah', 12, 3)->default(0);
                $table->string('satuan', 30)->default('pcs');
                $table->decimal('harga_satuan', 15, 2)->default(0);
                $table->decimal('subtotal', 15, 2)->default(0);

                $table->timestamp('dibuat_pada')->nullable();
                $table->timestamp('diubah_pada')->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('rincian_bahan_hpp');
    }
};