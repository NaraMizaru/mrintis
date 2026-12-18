<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tambahkan kolom profil dan kebutuhan login Laravel ke pengguna.
        Schema::table('pengguna', function (Blueprint $table): void {
            if (!Schema::hasColumn('pengguna', 'alamat')) {
                $table->text('alamat')->nullable()->after('telepon');
            }
            if (!Schema::hasColumn('pengguna', 'foto')) {
                $table->string('foto')->nullable()->after('alamat');
            }
            if (!Schema::hasColumn('pengguna', 'email_terverifikasi_pada')) {
                $table->timestamp('email_terverifikasi_pada')->nullable()->after('email');
            }
            if (!Schema::hasColumn('pengguna', 'token_ingat')) {
                $table->string('token_ingat', 100)->nullable();
            }
        });

        // Pindahkan akun dari users ke pengguna.
        $petaPengguna = [];

        if (Schema::hasTable('users')) {
            foreach (DB::table('users')->get() as $lama) {
                $data = [
                    'nama' => $lama->name,
                    'email' => $lama->email,
                    'email_terverifikasi_pada' => $lama->email_verified_at,
                    'jenis_akun' => 'pemula',
                    'telepon' => $lama->phone ?? null,
                    'alamat' => $lama->address ?? null,
                    'foto' => $lama->foto ?? ($lama->profile_photo_path ?? null),
                    'kata_sandi' => $lama->password,
                    'token_ingat' => $lama->remember_token,
                    'dibuat_pada' => $lama->created_at,
                    'diubah_pada' => $lama->updated_at,
                ];

                $sudahAda = DB::table('pengguna')->where('email', $lama->email)->first();

                if ($sudahAda) {
                    DB::table('pengguna')->where('id', $sudahAda->id)->update($data);
                    $petaPengguna[$lama->id] = $sudahAda->id;
                } else {
                    $petaPengguna[$lama->id] = DB::table('pengguna')->insertGetId($data);
                }
            }
        }

        // Pindahkan hasil Cek Ide dari idea_checks ke cek_ide.
        if (Schema::hasTable('idea_checks')) {
            foreach (DB::table('idea_checks')->get() as $lama) {
                $idPengguna = $petaPengguna[$lama->user_id] ?? null;
                if (!$idPengguna) {
                    continue;
                }

                $sudahAda = DB::table('cek_ide')
                    ->where('id_pengguna', $idPengguna)
                    ->where('ide_usaha', $lama->idea)
                    ->where('dibuat_pada', $lama->created_at)
                    ->exists();

                if (!$sudahAda) {
                    DB::table('cek_ide')->insert([
                        'id_pengguna' => $idPengguna,
                        'ide_usaha' => $lama->idea,
                        'kisaran_modal' => $lama->capital_range,
                        'lokasi' => $lama->location,
                        'keahlian' => $lama->skills,
                        'skor' => $lama->score,
                        'kesimpulan' => $lama->verdict,
                        'catatan_risiko' => $lama->risk_notes,
                        'langkah_awal' => $lama->first_steps,
                        'dibuat_pada' => $lama->created_at,
                        'diubah_pada' => $lama->updated_at,
                    ]);
                }
            }
        }

        // Setelah data pindah, tabel Inggris yang dobel dihapus.
        Schema::dropIfExists('idea_checks');
        Schema::dropIfExists('users');
    }

    public function down(): void
    {
        // Pemindahan ini tidak di-rollback otomatis agar data tidak hilang.
    }
};