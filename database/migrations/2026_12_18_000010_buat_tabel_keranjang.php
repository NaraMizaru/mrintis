<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('keranjang')) {
            Schema::create('keranjang', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('id_pengguna')
                    ->constrained('pengguna')
                    ->cascadeOnDelete();
                $table->enum('status', ['aktif', 'checkout', 'dibatalkan'])
                    ->default('aktif');
                $table->timestamp('dibuat_pada')->nullable();
                $table->timestamp('diubah_pada')->nullable();

                $table->index(['id_pengguna', 'status']);
            });
        }

        if (! Schema::hasTable('detail_keranjang')) {
            Schema::create('detail_keranjang', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('id_keranjang')
                    ->constrained('keranjang')
                    ->cascadeOnDelete();
                $table->foreignId('id_produk')
                    ->constrained('produk')
                    ->cascadeOnDelete();
                $table->decimal('jumlah', 12, 3)->default(1);
                $table->decimal('harga_satuan', 15, 2)->default(0);
                $table->timestamp('dibuat_pada')->nullable();
                $table->timestamp('diubah_pada')->nullable();

                $table->unique(['id_keranjang', 'id_produk']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_keranjang');
        Schema::dropIfExists('keranjang');
    }
};