<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('perhitungan_hpp', function (Blueprint $table): void {
            if (! Schema::hasColumn('perhitungan_hpp', 'jenis_perhitungan')) {
                $table->string('jenis_perhitungan', 20)
                    ->default('barang')
                    ->after('nama_produk');
            }

            if (! Schema::hasColumn('perhitungan_hpp', 'durasi_jam')) {
                $table->decimal('durasi_jam', 8, 2)
                    ->nullable()
                    ->after('jumlah_produksi');
            }

            if (! Schema::hasColumn('perhitungan_hpp', 'tarif_per_jam')) {
                $table->decimal('tarif_per_jam', 15, 2)
                    ->nullable()
                    ->after('durasi_jam');
            }

            if (! Schema::hasColumn('perhitungan_hpp', 'biaya_transport')) {
                $table->decimal('biaya_transport', 15, 2)
                    ->default(0)
                    ->after('biaya_operasional');
            }

            if (! Schema::hasColumn('perhitungan_hpp', 'biaya_alat')) {
                $table->decimal('biaya_alat', 15, 2)
                    ->default(0)
                    ->after('biaya_transport');
            }
        });
    }

    public function down(): void
    {
        // Kolom tidak dihapus saat rollback agar data perhitungan jasa tidak hilang.
    }
};