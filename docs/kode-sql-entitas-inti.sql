-- ============================================================
-- Kode SQL Entitas Inti Mrintis
-- Database: MySQL pada Laragon
-- Bahasa nama tabel dan kolom: Bahasa Indonesia
-- ============================================================

CREATE DATABASE IF NOT EXISTS mrintis
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE mrintis;

-- ------------------------------------------------------------
-- 1. PENGGUNA
-- Satu rekaman adalah satu akun pengguna.
-- ------------------------------------------------------------
CREATE TABLE pengguna (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    nama VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    jenis_akun ENUM('pemula', 'pebisnis_lama', 'distributor', 'pembeli', 'pengelola') NOT NULL,
    telepon VARCHAR(30) NULL,
    kata_sandi VARCHAR(255) NOT NULL,
    dibuat_pada TIMESTAMP NULL,
    diubah_pada TIMESTAMP NULL,
    PRIMARY KEY (id),
    UNIQUE KEY unik_pengguna_email (email)
) ENGINE = InnoDB;

-- ------------------------------------------------------------
-- 2. USAHA
-- Satu pengguna dapat memiliki banyak usaha.
-- ------------------------------------------------------------
CREATE TABLE usaha (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_pemilik BIGINT UNSIGNED NOT NULL,
    nama VARCHAR(255) NOT NULL,
    jenis_asal ENUM('pemula', 'pebisnis_lama', 'distributor') NOT NULL,
    status ENUM('draf', 'aktif', 'ditangguhkan', 'tutup') NOT NULL DEFAULT 'draf',
    dibuat_pada TIMESTAMP NULL,
    diubah_pada TIMESTAMP NULL,
    PRIMARY KEY (id),
    KEY indeks_usaha_pemilik (id_pemilik),
    CONSTRAINT fk_usaha_pemilik
        FOREIGN KEY (id_pemilik) REFERENCES pengguna (id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE = InnoDB;

-- ------------------------------------------------------------
-- 3. TOKO
-- Satu usaha memiliki satu etalase toko.
-- ------------------------------------------------------------
CREATE TABLE toko (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_usaha BIGINT UNSIGNED NOT NULL,
    nama VARCHAR(255) NOT NULL,
    tautan_toko VARCHAR(255) NOT NULL,
    sedang_buka TINYINT(1) NOT NULL DEFAULT 1,
    dibuat_pada TIMESTAMP NULL,
    diubah_pada TIMESTAMP NULL,
    PRIMARY KEY (id),
    UNIQUE KEY unik_toko_usaha (id_usaha),
    UNIQUE KEY unik_toko_tautan (tautan_toko),
    CONSTRAINT fk_toko_usaha
        FOREIGN KEY (id_usaha) REFERENCES usaha (id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE = InnoDB;

-- ------------------------------------------------------------
-- 4. KATEGORI
-- Kategori dapat memiliki kategori induk.
-- ------------------------------------------------------------
CREATE TABLE kategori (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_induk BIGINT UNSIGNED NULL,
    jenis ENUM('produk', 'jasa', 'bahan_baku', 'keuangan', 'belajar') NOT NULL,
    nama VARCHAR(255) NOT NULL,
    tautan_kategori VARCHAR(255) NOT NULL,
    dibuat_pada TIMESTAMP NULL,
    diubah_pada TIMESTAMP NULL,
    PRIMARY KEY (id),
    UNIQUE KEY unik_kategori_jenis_tautan (jenis, tautan_kategori),
    KEY indeks_kategori_induk (id_induk),
    CONSTRAINT fk_kategori_induk
        FOREIGN KEY (id_induk) REFERENCES kategori (id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE = InnoDB;

-- ------------------------------------------------------------
-- 5. CEK IDE
-- Satu pengguna dapat menyimpan banyak hasil cek ide.
-- ------------------------------------------------------------
CREATE TABLE cek_ide (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_pengguna BIGINT UNSIGNED NOT NULL,
    ide_usaha TEXT NOT NULL,
    kisaran_modal VARCHAR(50) NOT NULL,
    lokasi VARCHAR(255) NOT NULL,
    keahlian TEXT NOT NULL,
    skor INT NOT NULL,
    kesimpulan VARCHAR(255) NOT NULL,
    catatan_risiko JSON NOT NULL,
    langkah_awal JSON NOT NULL,
    dibuat_pada TIMESTAMP NULL,
    diubah_pada TIMESTAMP NULL,
    PRIMARY KEY (id),
    KEY indeks_cek_ide_pengguna (id_pengguna),
    CONSTRAINT fk_cek_ide_pengguna
        FOREIGN KEY (id_pengguna) REFERENCES pengguna (id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT cek_skor_cek_ide CHECK (skor BETWEEN 0 AND 100)
) ENGINE = InnoDB;

-- ------------------------------------------------------------
-- 6. PRODUK/JASA
-- Satu toko dapat menjual banyak produk atau jasa.
-- ------------------------------------------------------------
CREATE TABLE produk (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_toko BIGINT UNSIGNED NOT NULL,
    id_kategori BIGINT UNSIGNED NULL,
    nama VARCHAR(255) NOT NULL,
    harga_dasar DECIMAL(15, 2) NOT NULL,
    jenis ENUM('barang', 'jasa') NOT NULL,
    status ENUM('draf', 'terbit', 'disembunyikan', 'arsip') NOT NULL DEFAULT 'draf',
    dibuat_pada TIMESTAMP NULL,
    diubah_pada TIMESTAMP NULL,
    PRIMARY KEY (id),
    KEY indeks_produk_toko (id_toko),
    KEY indeks_produk_kategori (id_kategori),
    CONSTRAINT fk_produk_toko
        FOREIGN KEY (id_toko) REFERENCES toko (id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_produk_kategori
        FOREIGN KEY (id_kategori) REFERENCES kategori (id)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT cek_harga_produk CHECK (harga_dasar >= 0)
) ENGINE = InnoDB;

-- ------------------------------------------------------------
-- 7. PESANAN
-- Satu pesanan dibuat oleh satu pembeli ke satu toko.
-- ------------------------------------------------------------
CREATE TABLE pesanan (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_pembeli BIGINT UNSIGNED NOT NULL,
    id_toko BIGINT UNSIGNED NOT NULL,
    nomor_pesanan VARCHAR(50) NOT NULL,
    total_bayar DECIMAL(15, 2) NOT NULL,
    status ENUM(
        'menunggu_pembayaran',
        'dibayar',
        'diproses',
        'dikirim',
        'sedang_dikerjakan',
        'selesai',
        'dibatalkan',
        'dikembalikan'
    ) NOT NULL DEFAULT 'menunggu_pembayaran',
    dibuat_pada TIMESTAMP NULL,
    diubah_pada TIMESTAMP NULL,
    PRIMARY KEY (id),
    UNIQUE KEY unik_pesanan_nomor (nomor_pesanan),
    KEY indeks_pesanan_pembeli (id_pembeli),
    KEY indeks_pesanan_toko (id_toko),
    CONSTRAINT fk_pesanan_pembeli
        FOREIGN KEY (id_pembeli) REFERENCES pengguna (id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_pesanan_toko
        FOREIGN KEY (id_toko) REFERENCES toko (id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT cek_total_pesanan CHECK (total_bayar >= 0)
) ENGINE = InnoDB;

-- ------------------------------------------------------------
-- 8. DETAIL PESANAN
-- Satu pesanan dapat berisi banyak produk/jasa.
-- ------------------------------------------------------------
CREATE TABLE detail_pesanan (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_pesanan BIGINT UNSIGNED NOT NULL,
    id_produk BIGINT UNSIGNED NULL,
    nama_produk VARCHAR(255) NOT NULL,
    jumlah DECIMAL(12, 3) NOT NULL,
    harga_satuan DECIMAL(15, 2) NOT NULL,
    subtotal DECIMAL(15, 2) NOT NULL,
    dibuat_pada TIMESTAMP NULL,
    diubah_pada TIMESTAMP NULL,
    PRIMARY KEY (id),
    KEY indeks_detail_pesanan_pesanan (id_pesanan),
    KEY indeks_detail_pesanan_produk (id_produk),
    CONSTRAINT fk_detail_pesanan_pesanan
        FOREIGN KEY (id_pesanan) REFERENCES pesanan (id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_detail_pesanan_produk
        FOREIGN KEY (id_produk) REFERENCES produk (id)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT cek_jumlah_detail_pesanan CHECK (jumlah > 0),
    CONSTRAINT cek_harga_detail_pesanan CHECK (harga_satuan >= 0 AND subtotal >= 0)
) ENGINE = InnoDB;

-- ------------------------------------------------------------
-- 9. PEMASOK
-- Profil pemasok melekat pada satu usaha distributor.
-- ------------------------------------------------------------
CREATE TABLE pemasok (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_usaha BIGINT UNSIGNED NOT NULL,
    wilayah_layanan TEXT NULL,
    pesanan_minimum DECIMAL(15, 2) NULL,
    terverifikasi TINYINT(1) NOT NULL DEFAULT 0,
    dibuat_pada TIMESTAMP NULL,
    diubah_pada TIMESTAMP NULL,
    PRIMARY KEY (id),
    UNIQUE KEY unik_pemasok_usaha (id_usaha),
    CONSTRAINT fk_pemasok_usaha
        FOREIGN KEY (id_usaha) REFERENCES usaha (id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE = InnoDB;

-- ------------------------------------------------------------
-- 10. BAHAN BAKU
-- Jenis bahan baku yang dapat ditawarkan pemasok.
-- ------------------------------------------------------------
CREATE TABLE bahan_baku (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_kategori BIGINT UNSIGNED NULL,
    nama VARCHAR(255) NOT NULL,
    satuan VARCHAR(50) NOT NULL,
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    dibuat_pada TIMESTAMP NULL,
    diubah_pada TIMESTAMP NULL,
    PRIMARY KEY (id),
    KEY indeks_bahan_baku_kategori (id_kategori),
    CONSTRAINT fk_bahan_baku_kategori
        FOREIGN KEY (id_kategori) REFERENCES kategori (id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE = InnoDB;

-- ------------------------------------------------------------
-- 11. PEMBAYARAN
-- Satu pesanan dapat memiliki riwayat pembayaran.
-- ------------------------------------------------------------
CREATE TABLE pembayaran (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_pesanan BIGINT UNSIGNED NOT NULL,
    metode VARCHAR(50) NOT NULL,
    jumlah_bayar DECIMAL(15, 2) NOT NULL,
    status ENUM('menunggu', 'dibayar', 'gagal', 'kedaluwarsa', 'dikembalikan') NOT NULL DEFAULT 'menunggu',
    waktu_bayar DATETIME NULL,
    dibuat_pada TIMESTAMP NULL,
    diubah_pada TIMESTAMP NULL,
    PRIMARY KEY (id),
    KEY indeks_pembayaran_pesanan (id_pesanan),
    CONSTRAINT fk_pembayaran_pesanan
        FOREIGN KEY (id_pesanan) REFERENCES pesanan (id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT cek_jumlah_pembayaran CHECK (jumlah_bayar >= 0)
) ENGINE = InnoDB;

-- ------------------------------------------------------------
-- 12. PENGIRIMAN
-- Pengiriman barang dan nomor resi untuk pesanan.
-- ------------------------------------------------------------
CREATE TABLE pengiriman (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_pesanan BIGINT UNSIGNED NOT NULL,
    nama_kurir VARCHAR(100) NULL,
    nomor_resi VARCHAR(100) NULL,
    status ENUM('disiapkan', 'dikirim', 'dalam_perjalanan', 'diterima', 'dikembalikan') NOT NULL DEFAULT 'disiapkan',
    dibuat_pada TIMESTAMP NULL,
    diubah_pada TIMESTAMP NULL,
    PRIMARY KEY (id),
    KEY indeks_pengiriman_pesanan (id_pesanan),
    KEY indeks_pengiriman_resi (nomor_resi),
    CONSTRAINT fk_pengiriman_pesanan
        FOREIGN KEY (id_pesanan) REFERENCES pesanan (id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE = InnoDB;

-- ------------------------------------------------------------
-- Contoh satu rekaman pengguna.
-- Kata sandi contoh ini hanya penanda; pada Laravel kata sandi
-- harus disimpan sebagai hasil hash, bukan teks biasa.
-- ------------------------------------------------------------
INSERT INTO pengguna (nama, email, jenis_akun, telepon, kata_sandi)
VALUES ('Amanda', 'demo@mrintis.test', 'pemula', '08xxxxxxxxxx', 'HASIL_HASH_KATA_SANDI');
