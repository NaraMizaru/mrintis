<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            if (! Schema::hasColumn('pesanan', 'nama_penerima')) {
                $table->string('nama_penerima')->nullable()->after('nomor_pesanan');
            }

            if (! Schema::hasColumn('pesanan', 'telepon_penerima')) {
                $table->string('telepon_penerima', 30)->nullable()->after('nama_penerima');
            }

            if (! Schema::hasColumn('pesanan', 'alamat_pengiriman')) {
                $table->text('alamat_pengiriman')->nullable()->after('telepon_penerima');
            }

            if (! Schema::hasColumn('pesanan', 'catatan')) {
                $table->text('catatan')->nullable()->after('alamat_pengiriman');
            }

            if (! Schema::hasColumn('pesanan', 'subtotal')) {
                $table->decimal('subtotal', 15, 2)->default(0)->after('catatan');
            }

            if (! Schema::hasColumn('pesanan', 'ongkos_kirim')) {
                $table->decimal('ongkos_kirim', 15, 2)->default(0)->after('subtotal');
            }

            if (! Schema::hasColumn('pesanan', 'metode_pengiriman')) {
                $table->enum('metode_pengiriman', ['diantar', 'ambil_sendiri'])
                    ->default('diantar')
                    ->after('ongkos_kirim');
            }
        });
    }

    public function down(): void
    {
        // Kolom checkout tidak dihapus otomatis agar data pesanan tidak hilang.
    }
};