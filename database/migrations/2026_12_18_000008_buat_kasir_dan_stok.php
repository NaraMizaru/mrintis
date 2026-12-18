<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produk', function (Blueprint $table): void {
            if (! Schema::hasColumn('produk', 'deskripsi')) {
                $table->text('deskripsi')->nullable();
            }

            if (! Schema::hasColumn('produk', 'foto')) {
                $table->string('foto')->nullable();
            }

            if (! Schema::hasColumn('produk', 'satuan')) {
                $table->string('satuan', 50)->default('pcs');
            }

            if (! Schema::hasColumn('produk', 'harga_modal')) {
                $table->decimal('harga_modal', 15, 2)->default(0);
            }

            if (! Schema::hasColumn('produk', 'stok')) {
                $table->decimal('stok', 12, 3)->default(0);
            }

            if (! Schema::hasColumn('produk', 'stok_minimum')) {
                $table->decimal('stok_minimum', 12, 3)->default(5);
            }
        });

        if (! Schema::hasTable('transaksi_kasir')) {
            Schema::create('transaksi_kasir', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('id_toko')
                    ->constrained('toko')
                    ->cascadeOnDelete();
                $table->foreignId('id_kasir')
                    ->constrained('pengguna')
                    ->restrictOnDelete();

                $table->string('nomor_transaksi', 50)->unique();
                $table->decimal('subtotal', 15, 2)->default(0);
                $table->decimal('diskon', 15, 2)->default(0);
                $table->decimal('total_bayar', 15, 2)->default(0);
                $table->enum('metode_bayar', ['tunai', 'qris', 'transfer', 'lainnya'])
                    ->default('tunai');
                $table->decimal('uang_diterima', 15, 2)->default(0);
                $table->decimal('kembalian', 15, 2)->default(0);
                $table->enum('status', ['selesai', 'dibatalkan'])->default('selesai');
                $table->text('catatan')->nullable();

                $table->timestamp('dibuat_pada')->nullable();
                $table->timestamp('diubah_pada')->nullable();
            });
        }

        if (! Schema::hasTable('detail_transaksi_kasir')) {
            Schema::create('detail_transaksi_kasir', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('id_transaksi_kasir')
                    ->constrained('transaksi_kasir')
                    ->cascadeOnDelete();
                $table->foreignId('id_produk')
                    ->nullable()
                    ->constrained('produk')
                    ->nullOnDelete();

                $table->string('nama_produk', 255);
                $table->decimal('jumlah', 12, 3);
                $table->decimal('harga_satuan', 15, 2);
                $table->decimal('harga_modal_satuan', 15, 2)->default(0);
                $table->decimal('subtotal', 15, 2);

                $table->timestamp('dibuat_pada')->nullable();
                $table->timestamp('diubah_pada')->nullable();
            });
        }

        if (! Schema::hasTable('pergerakan_stok')) {
            Schema::create('pergerakan_stok', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('id_produk')
                    ->constrained('produk')
                    ->cascadeOnDelete();
                $table->foreignId('id_pengguna')
                    ->nullable()
                    ->constrained('pengguna')
                    ->nullOnDelete();

                $table->enum('jenis', [
                    'stok_awal',
                    'penjualan',
                    'penambahan',
                    'pengurangan',
                    'pembatalan',
                    'penyesuaian',
                ]);
                $table->decimal('jumlah', 12, 3);
                $table->decimal('stok_sebelum', 12, 3);
                $table->decimal('stok_sesudah', 12, 3);
                $table->string('keterangan', 255)->nullable();

                $table->timestamp('dibuat_pada')->nullable();
                $table->timestamp('diubah_pada')->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pergerakan_stok');
        Schema::dropIfExists('detail_transaksi_kasir');
        Schema::dropIfExists('transaksi_kasir');
    }
};