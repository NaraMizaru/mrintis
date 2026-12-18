<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pengguna')) {
            Schema::create('pengguna', function (Blueprint $table): void {
                $table->id();
                $table->string('nama');
                $table->string('email')->unique();
                $table->enum('jenis_akun', [
                    'pemula',
                    'pebisnis_lama',
                    'distributor',
                    'pembeli',
                    'pengelola',
                ])->default('pemula');
                $table->string('telepon', 30)->nullable();
                $table->string('kata_sandi');
                $table->timestamp('dibuat_pada')->nullable();
                $table->timestamp('diubah_pada')->nullable();
            });
        }

        if (! Schema::hasTable('usaha')) {
            Schema::create('usaha', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('id_pemilik')
                    ->constrained('pengguna')
                    ->restrictOnDelete()
                    ->cascadeOnUpdate();
                $table->string('nama');
                $table->enum('jenis_asal', ['pemula', 'pebisnis_lama', 'distributor']);
                $table->enum('status', ['draf', 'aktif', 'ditangguhkan', 'tutup'])
                    ->default('draf');
                $table->timestamp('dibuat_pada')->nullable();
                $table->timestamp('diubah_pada')->nullable();
            });
        }

        if (! Schema::hasTable('toko')) {
            Schema::create('toko', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('id_usaha')
                    ->unique()
                    ->constrained('usaha')
                    ->cascadeOnDelete()
                    ->cascadeOnUpdate();
                $table->string('nama');
                $table->string('tautan_toko')->unique();
                $table->boolean('sedang_buka')->default(true);
                $table->timestamp('dibuat_pada')->nullable();
                $table->timestamp('diubah_pada')->nullable();
            });
        }

        if (! Schema::hasTable('kategori')) {
            Schema::create('kategori', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('id_induk')
                    ->nullable()
                    ->constrained('kategori')
                    ->nullOnDelete()
                    ->cascadeOnUpdate();
                $table->enum('jenis', ['produk', 'jasa', 'bahan_baku', 'keuangan', 'belajar']);
                $table->string('nama');
                $table->string('tautan_kategori');
                $table->timestamp('dibuat_pada')->nullable();
                $table->timestamp('diubah_pada')->nullable();

                $table->unique(['jenis', 'tautan_kategori']);
            });
        }

        if (! Schema::hasTable('cek_ide')) {
            Schema::create('cek_ide', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('id_pengguna')
                    ->constrained('pengguna')
                    ->cascadeOnDelete()
                    ->cascadeOnUpdate();
                $table->text('ide_usaha');
                $table->string('kisaran_modal', 50);
                $table->string('lokasi');
                $table->text('keahlian');
                $table->integer('skor');
                $table->string('kesimpulan');
                $table->json('catatan_risiko');
                $table->json('langkah_awal');
                $table->timestamp('dibuat_pada')->nullable();
                $table->timestamp('diubah_pada')->nullable();
            });
        }

        if (! Schema::hasTable('produk')) {
            Schema::create('produk', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('id_toko')
                    ->constrained('toko')
                    ->cascadeOnDelete()
                    ->cascadeOnUpdate();
                $table->foreignId('id_kategori')
                    ->nullable()
                    ->constrained('kategori')
                    ->nullOnDelete()
                    ->cascadeOnUpdate();
                $table->string('nama');
                $table->decimal('harga_dasar', 15, 2);
                $table->enum('jenis', ['barang', 'jasa']);
                $table->enum('status', ['draf', 'terbit', 'disembunyikan', 'arsip'])
                    ->default('draf');
                $table->timestamp('dibuat_pada')->nullable();
                $table->timestamp('diubah_pada')->nullable();
            });
        }

        if (! Schema::hasTable('pesanan')) {
            Schema::create('pesanan', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('id_pembeli')
                    ->constrained('pengguna')
                    ->restrictOnDelete()
                    ->cascadeOnUpdate();
                $table->foreignId('id_toko')
                    ->constrained('toko')
                    ->restrictOnDelete()
                    ->cascadeOnUpdate();
                $table->string('nomor_pesanan', 50)->unique();
                $table->decimal('total_bayar', 15, 2);
                $table->enum('status', [
                    'menunggu_pembayaran',
                    'dibayar',
                    'diproses',
                    'dikirim',
                    'sedang_dikerjakan',
                    'selesai',
                    'dibatalkan',
                    'dikembalikan',
                ])->default('menunggu_pembayaran');
                $table->timestamp('dibuat_pada')->nullable();
                $table->timestamp('diubah_pada')->nullable();
            });
        }

        if (! Schema::hasTable('detail_pesanan')) {
            Schema::create('detail_pesanan', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('id_pesanan')
                    ->constrained('pesanan')
                    ->cascadeOnDelete()
                    ->cascadeOnUpdate();
                $table->foreignId('id_produk')
                    ->nullable()
                    ->constrained('produk')
                    ->nullOnDelete()
                    ->cascadeOnUpdate();
                $table->string('nama_produk');
                $table->decimal('jumlah', 12, 3);
                $table->decimal('harga_satuan', 15, 2);
                $table->decimal('subtotal', 15, 2);
                $table->timestamp('dibuat_pada')->nullable();
                $table->timestamp('diubah_pada')->nullable();
            });
        }

        if (! Schema::hasTable('pemasok')) {
            Schema::create('pemasok', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('id_usaha')
                    ->unique()
                    ->constrained('usaha')
                    ->cascadeOnDelete()
                    ->cascadeOnUpdate();
                $table->text('wilayah_layanan')->nullable();
                $table->decimal('pesanan_minimum', 15, 2)->nullable();
                $table->boolean('terverifikasi')->default(false);
                $table->timestamp('dibuat_pada')->nullable();
                $table->timestamp('diubah_pada')->nullable();
            });
        }

        if (! Schema::hasTable('bahan_baku')) {
            Schema::create('bahan_baku', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('id_kategori')
                    ->nullable()
                    ->constrained('kategori')
                    ->nullOnDelete()
                    ->cascadeOnUpdate();
                $table->string('nama');
                $table->string('satuan', 50);
                $table->boolean('aktif')->default(true);
                $table->timestamp('dibuat_pada')->nullable();
                $table->timestamp('diubah_pada')->nullable();
            });
        }

        if (! Schema::hasTable('pembayaran')) {
            Schema::create('pembayaran', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('id_pesanan')
                    ->constrained('pesanan')
                    ->cascadeOnDelete()
                    ->cascadeOnUpdate();
                $table->string('metode', 50);
                $table->decimal('jumlah_bayar', 15, 2);
                $table->enum('status', [
                    'menunggu',
                    'dibayar',
                    'gagal',
                    'kedaluwarsa',
                    'dikembalikan',
                ])->default('menunggu');
                $table->dateTime('waktu_bayar')->nullable();
                $table->timestamp('dibuat_pada')->nullable();
                $table->timestamp('diubah_pada')->nullable();
            });
        }

        if (! Schema::hasTable('pengiriman')) {
            Schema::create('pengiriman', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('id_pesanan')
                    ->constrained('pesanan')
                    ->cascadeOnDelete()
                    ->cascadeOnUpdate();
                $table->string('nama_kurir', 100)->nullable();
                $table->string('nomor_resi', 100)->nullable()->index();
                $table->enum('status', [
                    'disiapkan',
                    'dikirim',
                    'dalam_perjalanan',
                    'diterima',
                    'dikembalikan',
                ])->default('disiapkan');
                $table->timestamp('dibuat_pada')->nullable();
                $table->timestamp('diubah_pada')->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pengiriman');
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('bahan_baku');
        Schema::dropIfExists('pemasok');
        Schema::dropIfExists('detail_pesanan');
        Schema::dropIfExists('pesanan');
        Schema::dropIfExists('produk');
        Schema::dropIfExists('cek_ide');
        Schema::dropIfExists('kategori');
        Schema::dropIfExists('toko');
        Schema::dropIfExists('usaha');
        Schema::dropIfExists('pengguna');
    }
};
