<?php

namespace App\Services;

/**
 * Layanan penilaian ide usaha.
 *
 * Penting: ini penilaian awal berbasis aturan sederhana, bukan AI
 * dan bukan jaminan usaha pasti berhasil. Tujuannya membantu pemula
 * melihat kesiapan modal, keahlian, lokasi, dan kejelasan ide
 * sebelum mengeluarkan uang.
 *
 * Skor akhir berada pada rentang 0–100:
 * - Kejelasan ide      : maksimal 30 poin
 * - Kesesuaian modal   : maksimal 25 poin
 * - Keahlian/pengalaman: maksimal 25 poin
 * - Kejelasan lokasi   : maksimal 20 poin
 */
class IdeaAssessmentService
{
    /**
     * Menilai satu ide usaha dari data form.
     *
     * @param  array{idea: string, capital_range: string, location: string, skills: string}  $data
     * @return array{score: int, verdict: string, risk_notes: array<int, string>, first_steps: array<int, string>}
     */
    public function assess(array $data): array
    {
        $score = 0;
        $riskNotes = [];

        // 1) Kejelasan ide: ide yang spesifik lebih mudah diuji ke pembeli.
        $ideaLength = mb_strlen(trim($data['idea']));
        $score += match (true) {
            $ideaLength >= 60 => 30,
            $ideaLength >= 30 => 24,
            $ideaLength >= 15 => 16,
            default => 8,
        };

        if ($ideaLength < 30) {
            $riskNotes[] = 'Ide masih terlalu umum. Sebutkan produk/jasa dan siapa calon pembelinya.';
        }

        // 2) Modal: modal sangat kecil bukan berarti jelek, tetapi ruang ujinya sempit.
        $score += match ($data['capital_range']) {
            'di_bawah_1_juta' => 14,
            '1_5_juta' => 22,
            '5_20_juta' => 25,
            'di_atas_20_juta' => 20,
            default => 10,
        };

        if ($data['capital_range'] === 'di_bawah_1_juta') {
            $riskNotes[] = 'Modal di bawah Rp1 juta cocok untuk uji kecil, tetapi hindari stok banyak di awal.';
        }

        if ($data['capital_range'] === 'di_atas_20_juta') {
            $riskNotes[] = 'Modal besar tetap perlu diuji bertahap agar tidak habis untuk stok/peralatan yang belum terbukti laku.';
        }

        // 3) Keahlian: pengalaman yang relevan mengurangi biaya belajar dan kesalahan awal.
        $skillLength = mb_strlen(trim($data['skills']));
        $score += match (true) {
            $skillLength >= 50 => 25,
            $skillLength >= 25 => 20,
            $skillLength >= 10 => 13,
            default => 6,
        };

        if ($skillLength < 25) {
            $riskNotes[] = 'Keahlian/pengalaman belum dijelaskan cukup rinci. Tulis kemampuan yang langsung berhubungan dengan ide ini.';
        }

        // 4) Lokasi: lokasi yang jelas membantu menentukan pembeli dan biaya kirim/bahan.
        $locationLength = mb_strlen(trim($data['location']));
        $score += match (true) {
            $locationLength >= 12 => 20,
            $locationLength >= 5 => 15,
            default => 8,
        };

        if ($locationLength < 5) {
            $riskNotes[] = 'Lokasi belum spesifik. Tulis kota/kecamatan dan tempat jualan yang direncanakan.';
        }

        // Skor dibatasi 0–100 agar tampilan hasil selalu konsisten.
        $score = max(0, min(100, $score));

        return [
            'score' => $score,
            'verdict' => $this->verdict($score),
            'risk_notes' => $riskNotes ?: ['Tidak ada risiko besar dari data awal, tetapi tetap uji permintaan sebelum stok besar.'],
            'first_steps' => $this->firstSteps($data, $score),
        ];
    }

    /**
     * Mengubah skor angka menjadi kesimpulan yang mudah dipahami.
     */
    private function verdict(int $score): string
    {
        return match (true) {
            $score >= 80 => 'Layak diuji sekarang',
            $score >= 65 => 'Cukup realistis, uji kecil dulu',
            $score >= 50 => 'Perlu diperjelas sebelum keluar modal',
            default => 'Belum siap, perbaiki dasar idenya dulu',
        };
    }

    /**
     * Membuat langkah awal praktis berdasarkan data pengguna.
     *
     * @param  array{idea: string, capital_range: string, location: string, skills: string}  $data
     * @return array<int, string>
     */
    private function firstSteps(array $data, int $score): array
    {
        $steps = [
            'Tanya 10 calon pembeli di '.$data['location'].' apakah mereka mau membeli dan di harga berapa.',
            'Buat contoh produk/jasa versi paling sederhana, jangan langsung produksi banyak.',
            'Catat semua biaya bahan, kemasan, transport, dan waktu untuk menghitung HPP.',
        ];

        if ($score >= 65) {
            $steps[] = 'Buka pre-order kecil untuk membuktikan ada pembeli nyata sebelum menambah stok.';
        } else {
            $steps[] = 'Perjelas target pembeli dan keunggulan ide, lalu cek ulang di Mrintis.';
        }

        return $steps;
    }
}
