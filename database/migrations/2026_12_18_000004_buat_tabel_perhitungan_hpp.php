<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perhitungan_hpp', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('id_pengguna')
                ->constrained('pengguna')
                ->cascadeOnDelete();

            $table->string('nama_produk', 150);
            $table->decimal('jumlah_produksi', 12, 3);
            $table->decimal('biaya_bahan', 15, 2)->default(0);
            $table->decimal('biaya_tenaga', 15, 2)->default(0);
            $table->decimal('biaya_kemasan', 15, 2)->default(0);
            $table->decimal('biaya_operasional', 15, 2)->default(0);
            $table->decimal('biaya_lain', 15, 2)->default(0);

            $table->decimal('total_biaya', 15, 2);
            $table->decimal('hpp_per_unit', 15, 2);
            $table->decimal('persen_keuntungan', 8, 2);
            $table->decimal('harga_jual', 15, 2);
            $table->decimal('keuntungan_per_unit', 15, 2);

            $table->decimal('biaya_tetap_bulanan', 15, 2)->default(0);
            $table->decimal('bep_unit', 12, 3)->nullable();
            $table->decimal('bep_rupiah', 15, 2)->nullable();

            $table->timestamp('dibuat_pada')->nullable();
            $table->timestamp('diubah_pada')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perhitungan_hpp');
    }
};