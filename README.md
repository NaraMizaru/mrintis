# Mrintis — Laravel

**Mulai, Kelola, Jualan.**

Mrintis adalah platform web untuk belanja dari usaha lokal atau membangun bisnis sendiri. Tahap pertama ini dibuat dengan **Laravel** dan **Tailwind CSS v4**, dan hanya mengerjakan halaman/fitur yang sudah ada desainnya di Figma.

Figma hanya dipakai sebagai referensi desain dan tidak diubah dari proyek ini.

## Yang sudah dibuat

- Landing page “Belanja Sekarang atau Bangun Bisnis Anda Sendiri”
- Halaman Tentang dan footer Mrintis
- Daftar akun, masuk, dan keluar
- Dashboard setelah login
- Cek Ide Usaha: form, penilaian awal, hasil, dan riwayat tersimpan di database
- Marketplace: pencarian dan filter kategori pada data produk contoh
- Tampilan responsif untuk HP dan laptop, termasuk navigasi bawah di HP
- Tampilan memakai Tailwind CSS v4 yang diproses Vite
- Kode diberi komentar Bahasa Indonesia agar mudah dipelajari tim

## Yang belum dibuat

Kartu berikut tampil di dashboard sebagai **Segera hadir** karena halaman desainnya belum ada:

- Rencana Usaha / Business Model
- Legalitas Usaha NIB dan HKI
- Kalkulator HPP dan pajak
- Kasir, stok, keuangan, dan analitik
- Asisten promo AI
- Ads
- Keranjang dan checkout

Produk, toko, dan harga Marketplace masih data contoh untuk demo.

## Kebutuhan

- Laragon di Windows
- PHP 8.3 atau lebih baru dari Laragon
- Composer 2
- MySQL dari Laragon
- Ekstensi PHP bawaan Laravel, termasuk `pdo_mysql`, `mbstring`, `xml`, `curl`, dan `zip`
- Node.js/npm hanya diperlukan bila ingin mengubah tampilan Tailwind; hasil build di `public/build` sudah disiapkan agar website dapat dibuka di Laragon tanpa menjalankan npm

## Cara pasang dengan Laragon

### 1. Siapkan Laragon

1. Buka Laragon, lalu klik **Start All**.
2. Pastikan **Apache** dan **MySQL** berjalan.
3. Pilih PHP 8.3 atau lebih baru melalui **Menu → PHP → Version**.
4. Pastikan ekstensi `pdo_mysql` aktif melalui **Menu → PHP → Extensions**.

### 2. Letakkan proyek

Ekstrak ZIP sampai folder proyeknya menjadi:

```text
C:\laragon\www\mrintis
```

Pastikan file `artisan` langsung berada di folder `mrintis`, bukan di folder ganda seperti `mrintis\mrintis-laravel\artisan`.

### 3. Buat database MySQL

1. Di Laragon, klik **Database** untuk membuka HeidiSQL.
2. Masuk dengan user `root` dan password kosong, kecuali password MySQL Laragon kamu sudah diganti.
3. Klik kanan koneksi, pilih **Create new → Database**.
4. Nama database: `mrintis`.
5. Collation: `utf8mb4_unicode_ci`.

### 4. Install dependency Laravel

Buka **Terminal** dari Laragon, lalu jalankan:

```powershell
cd C:\laragon\www\mrintis
php -v
composer --version
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate --seed
```

Konfigurasi database bawaan di `.env` sudah disiapkan untuk Laragon:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mrintis
DB_USERNAME=root
DB_PASSWORD=
```

Jika password MySQL kamu bukan kosong, isi `DB_PASSWORD` di file `.env`.

### 5. Buka website

Klik **Reload** di Laragon agar virtual host dibuat, lalu buka:

```text
http://mrintis.test
```

Pastikan document root virtual host mengarah ke folder `public`:

```text
C:/laragon/www/mrintis/public
```

Kalau `mrintis.test` belum terbuka, jalankan cara cadangan dari Terminal Laragon:

```powershell
php artisan serve
```

Lalu buka `http://127.0.0.1:8000`. Untuk berhenti, tekan `Ctrl + C`.

### Mengubah tampilan Tailwind

Sumber tampilan ada di `resources/css/app.css` dan JavaScript ada di
`resources/js/app.js`. Keduanya dimuat layout Blade melalui `@vite`.

Bila hanya membuka website di Laragon, npm tidak perlu dijalankan selama
folder `public/build` ikut tersedia. Bila mengubah tampilan, pasang
Node.js lalu jalankan dari folder proyek:

```powershell
npm install
npm run dev
```

Setelah selesai mengubah tampilan, buat aset final dengan:

```powershell
npm run build
```

Perintah build memperbarui `public/build/manifest.json` dan aset CSS/JS
hasil Tailwind/Vite.

## Akun demo

Setelah `php artisan migrate --seed`, gunakan:

```text
Email    : demo@mrintis.test
Password : password
```

Jangan memakai akun dan password demo ini di server publik.

## Diagram database

Tahap pertama: [docs/database.md](docs/database.md).

Rancangan keseluruhan aplikasi akhir (95 tabel, tidak ada tabel/data
bisnis di luar rancangan): [docs/rancangan-database-final.md](docs/rancangan-database-final.md),
`docs/diagram-database-final.pdf`, `docs/rancangan-database-final.sql`,
dan `docs/rancangan-database-final.dbml`.

## Struktur penting

```text
app/Http/Controllers/   Mengatur alur halaman dan form
app/Models/             Model database User dan IdeaCheck
app/Services/           Logika penilaian Cek Ide Usaha
app/Support/            Data katalog contoh Marketplace
database/migrations/    Resep membuat tabel database
database/seeders/       Data awal/akun demo
public/build/           Hasil build Tailwind/Vite siap pakai
public/images/          Ornamen M kuning dari desain Figma
resources/css/app.css   Sumber tampilan Tailwind CSS v4
resources/js/app.js     JavaScript kecil, misalnya lihat password
resources/views/        Tampilan Blade
routes/web.php          Peta alamat website
tests/Feature/          Pengujian otomatis fitur utama
```

## Alamat halaman

| Alamat | Fungsi |
| --- | --- |
| `/` | Landing page |
| `/tentang` | Tentang Mrintis |
| `/marketplace` | Marketplace |
| `/daftar` | Daftar akun |
| `/masuk` | Masuk |
| `/dashboard` | Dashboard setelah login |
| `/cek-ide-usaha` | Form Cek Ide Usaha |
| `/cek-ide-usaha/{id}` | Hasil Cek Ide Usaha |

## Menjalankan test

```bash
php artisan test
```

## Catatan keamanan

- File `.env` berisi konfigurasi lokal dan tidak boleh dibagikan.
- Folder `vendor` hasil `composer install` tidak perlu ikut di-zip untuk dibagikan ke tim.
- Database MySQL lokal tidak ikut dibagikan; buat database kosong lalu jalankan migration.
- Penilaian Cek Ide Usaha adalah panduan awal berbasis aturan sederhana, bukan AI dan bukan jaminan usaha berhasil.
