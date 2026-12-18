<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('favorit')) {
            Schema::create('favorit', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('id_pengguna')
                    ->constrained('pengguna')
                    ->cascadeOnDelete();
                $table->foreignId('id_produk')
                    ->constrained('produk')
                    ->cascadeOnDelete();
                $table->timestamp('dibuat_pada')->nullable();
                $table->timestamp('diubah_pada')->nullable();

                $table->unique(['id_pengguna', 'id_produk']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('favorit');
    }
};