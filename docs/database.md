# Diagram Database Mrintis

Database lokal memakai **MySQL dari Laragon** dengan nama database `mrintis`. Tabel bisnis utamanya adalah
`users` dan `idea_checks`, dengan relasi satu pengguna memiliki banyak
hasil Cek Ide Usaha.

![Diagram database Mrintis](diagram-database-mrintis.png)

```mermaid
erDiagram
    users ||--o{ idea_checks : "memiliki"
    users {
        integer id PK
        varchar name
        varchar email UK
        datetime email_verified_at
        varchar password
        varchar remember_token
        datetime created_at
        datetime updated_at
    }
    idea_checks {
        integer id PK
        integer user_id FK
        text idea
        varchar capital_range
        varchar location
        text skills
        integer score
        varchar verdict
        json risk_notes
        json first_steps
        datetime created_at
        datetime updated_at
    }
```

`idea_checks.user_id` terhubung ke `users.id` dengan
`ON DELETE CASCADE`: jika pengguna dihapus, hasil cek idenya ikut terhapus.

Tabel `sessions`, `password_reset_tokens`, `cache`, `cache_locks`,
`jobs`, `job_batches`, `failed_jobs`, dan `migrations` adalah tabel
pendukung bawaan Laravel.

Produk Marketplace belum masuk database dan masih berupa data contoh di
`app/Support/MarketplaceCatalog.php`.

Rancangan keseluruhan aplikasi akhir ada di [rancangan-database-final.md](rancangan-database-final.md). Semua tabel berikutnya harus mengikuti rancangan tersebut.
