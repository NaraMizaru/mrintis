<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration tabel idea_checks.
 *
 * Migration adalah resep membuat tabel database.
 * Jalankan dengan: php artisan migrate
 */
return new class extends Migration
{
    /**
     * Membuat tabel penyimpanan hasil Cek Ide Usaha.
     */
    public function up(): void
    {
        Schema::create('idea_checks', function (Blueprint $table): void {
            $table->id();

            // Pemilik hasil cek ide. Jika user dihapus, hasil ceknya ikut terhapus.
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Isian form dari pengguna.
            $table->text('idea');
            $table->string('capital_range', 40);
            $table->string('location', 120);
            $table->text('skills');

            // Hasil penilaian dari IdeaAssessmentService.
            $table->unsignedTinyInteger('score');
            $table->string('verdict', 120);
            $table->json('risk_notes');
            $table->json('first_steps');

            // created_at dan updated_at otomatis dikelola Laravel.
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel saat migration di-rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('idea_checks');
    }
};
