-- Rancangan database final Mrintis (MySQL 8 / MariaDB, Laragon)
-- File rancangan: jangan jalankan seluruhnya sekaligus sebelum migration Laravel dibuat per tahap.
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS=0;

-- [Akun & Sistem] Akun login semua pengguna.
CREATE TABLE `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `email_verified_at` DATETIME NULL,
  `password` VARCHAR(255) NOT NULL,
  `account_type` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(255) NULL,
  `status` VARCHAR(255) NOT NULL,
  `last_login_at` DATETIME NULL,
  `remember_token` VARCHAR(255) NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Akun & Sistem] Profil tambahan pengguna.
CREATE TABLE `user_profiles` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `avatar_media_id` BIGINT UNSIGNED NULL,
  `birth_date` DATE NULL,
  `gender` VARCHAR(255) NULL,
  `bio` TEXT NULL,
  `region_id` BIGINT UNSIGNED NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_user_profiles_user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Akun & Sistem] Peran akses, misalnya admin dan moderator.
CREATE TABLE `roles` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `label` VARCHAR(255) NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_roles_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Akun & Sistem] Izin akses rinci.
CREATE TABLE `permissions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `label` VARCHAR(255) NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_permissions_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Akun & Sistem] Hubungan pengguna dengan peran.
CREATE TABLE `role_user` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `role_id` BIGINT UNSIGNED NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_role_user_user_id_role_id` (`user_id`, `role_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Akun & Sistem] Hubungan peran dengan izin.
CREATE TABLE `permission_role` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `role_id` BIGINT UNSIGNED NOT NULL,
  `permission_id` BIGINT UNSIGNED NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_permission_role_role_id_permission_id` (`role_id`, `permission_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Akun & Sistem] Wilayah bertingkat: provinsi, kabupaten/kota, kecamatan, desa.
CREATE TABLE `regions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `parent_id` BIGINT UNSIGNED NULL,
  `level` VARCHAR(255) NOT NULL,
  `code` VARCHAR(255) NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_regions_code` (`code`),
  KEY `idx_regions_parent_id_level` (`parent_id`, `level`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Akun & Sistem] Alamat pengguna untuk pengiriman dan profil.
CREATE TABLE `user_addresses` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `label` VARCHAR(255) NOT NULL,
  `recipient_name` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(255) NOT NULL,
  `region_id` BIGINT UNSIGNED NULL,
  `address` TEXT NOT NULL,
  `postal_code` VARCHAR(255) NULL,
  `latitude` DECIMAL(12,3) NULL,
  `longitude` DECIMAL(12,3) NULL,
  `is_default` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_user_addresses_user_id_is_default` (`user_id`, `is_default`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Akun & Sistem] Metadata semua file; file fisik hanya disimpan di storage.
CREATE TABLE `media_files` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `uploaded_by` BIGINT UNSIGNED NULL,
  `disk` VARCHAR(255) NOT NULL,
  `path` VARCHAR(255) NOT NULL,
  `original_name` VARCHAR(255) NOT NULL,
  `mime_type` VARCHAR(255) NOT NULL,
  `size_bytes` BIGINT NOT NULL,
  `width` BIGINT NULL,
  `height` BIGINT NULL,
  `alt_text` VARCHAR(255) NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_media_files_disk_path` (`disk`, `path`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Akun & Sistem] Kategori produk, jasa, bahan baku, keuangan, dan belajar.
CREATE TABLE `categories` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `parent_id` BIGINT UNSIGNED NULL,
  `type` VARCHAR(255) NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `icon_media_id` BIGINT UNSIGNED NULL,
  `sort_order` BIGINT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_categories_type_slug` (`type`, `slug`),
  KEY `idx_categories_type_parent_id` (`type`, `parent_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Akun & Sistem] Notifikasi di dalam aplikasi.
CREATE TABLE `notifications` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `type` VARCHAR(255) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `body` TEXT NOT NULL,
  `action_url` VARCHAR(255) NULL,
  `read_at` DATETIME NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_notifications_user_id_read_at` (`user_id`, `read_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Akun & Sistem] Jejak perubahan penting untuk keamanan dan pemeriksaan.
CREATE TABLE `audit_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `user_id` BIGINT UNSIGNED NULL,
  `action` VARCHAR(255) NOT NULL,
  `entity_type` VARCHAR(255) NOT NULL,
  `entity_id` BIGINT NULL,
  `old_values` JSON NULL,
  `new_values` JSON NULL,
  `ip_address` VARCHAR(255) NULL,
  `user_agent` TEXT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_audit_logs_entity_type_entity_id` (`entity_type`, `entity_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Akun & Sistem] Pengaturan aplikasi yang dapat diubah admin.
CREATE TABLE `system_settings` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `key` VARCHAR(255) NOT NULL,
  `value` JSON NULL,
  `description` TEXT NULL,
  `is_public` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_system_settings_key` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Bisnis & Pemula] Data usaha pemula, usaha lama, dan distributor.
CREATE TABLE `businesses` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `owner_user_id` BIGINT UNSIGNED NOT NULL,
  `origin_type` VARCHAR(255) NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `category_id` BIGINT UNSIGNED NULL,
  `description` TEXT NULL,
  `logo_media_id` BIGINT UNSIGNED NULL,
  `phone` VARCHAR(255) NULL,
  `email` VARCHAR(255) NULL,
  `website` VARCHAR(255) NULL,
  `status` VARCHAR(255) NOT NULL,
  `opened_at` DATETIME NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_businesses_slug` (`slug`),
  KEY `idx_businesses_owner_user_id_origin_type` (`owner_user_id`, `origin_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Bisnis & Pemula] Anggota tim dan haknya di dalam usaha.
CREATE TABLE `business_members` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `business_id` BIGINT UNSIGNED NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `role` VARCHAR(255) NOT NULL,
  `status` VARCHAR(255) NOT NULL,
  `joined_at` DATETIME NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_business_members_business_id_user_id` (`business_id`, `user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Bisnis & Pemula] Alamat usaha, gudang, atau titik layanan.
CREATE TABLE `business_addresses` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `business_id` BIGINT UNSIGNED NOT NULL,
  `label` VARCHAR(255) NOT NULL,
  `region_id` BIGINT UNSIGNED NULL,
  `address` TEXT NOT NULL,
  `postal_code` VARCHAR(255) NULL,
  `latitude` DECIMAL(12,3) NULL,
  `longitude` DECIMAL(12,3) NULL,
  `is_primary` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Bisnis & Pemula] Hasil Cek Ide Usaha pengguna.
CREATE TABLE `idea_checks` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `business_id` BIGINT UNSIGNED NULL,
  `idea` TEXT NOT NULL,
  `capital_range` VARCHAR(255) NOT NULL,
  `location` VARCHAR(255) NOT NULL,
  `skills` TEXT NOT NULL,
  `score` BIGINT NOT NULL DEFAULT 0,
  `verdict` VARCHAR(255) NOT NULL,
  `risk_notes` JSON NOT NULL,
  `first_steps` JSON NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Bisnis & Pemula] Template Rencana Usaha/Business Model Canvas.
CREATE TABLE `business_plan_templates` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `description` TEXT NULL,
  `category_id` BIGINT UNSIGNED NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Bisnis & Pemula] Isi awal sembilan blok pada template BMC.
CREATE TABLE `business_plan_template_blocks` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `template_id` BIGINT UNSIGNED NOT NULL,
  `block_key` VARCHAR(255) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `prompt` TEXT NOT NULL,
  `example` TEXT NULL,
  `sort_order` BIGINT NOT NULL DEFAULT 0,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_business_plan_template_blocks_template_id_block_key` (`template_id`, `block_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Bisnis & Pemula] Rencana Usaha milik pengguna/usaha.
CREATE TABLE `business_plans` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `business_id` BIGINT UNSIGNED NULL,
  `template_id` BIGINT UNSIGNED NULL,
  `title` VARCHAR(255) NOT NULL,
  `status` VARCHAR(255) NOT NULL,
  `exported_media_id` BIGINT UNSIGNED NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Bisnis & Pemula] Jawaban setiap blok BMC.
CREATE TABLE `business_plan_blocks` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `business_plan_id` BIGINT UNSIGNED NOT NULL,
  `block_key` VARCHAR(255) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `content` TEXT NULL,
  `sort_order` BIGINT NOT NULL DEFAULT 0,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_business_plan_blocks_business_plan_id_block_key` (`business_plan_id`, `block_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Bisnis & Pemula] Referensi legalitas: NIB, HKI, PIRT, halal, dan lainnya.
CREATE TABLE `legal_requirements` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `code` VARCHAR(255) NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `description` TEXT NOT NULL,
  `official_url` VARCHAR(255) NULL,
  `authority` VARCHAR(255) NOT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_legal_requirements_code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Bisnis & Pemula] Status pengajuan legalitas usaha.
CREATE TABLE `legal_applications` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `business_id` BIGINT UNSIGNED NOT NULL,
  `legal_requirement_id` BIGINT UNSIGNED NOT NULL,
  `status` VARCHAR(255) NOT NULL,
  `application_number` VARCHAR(255) NULL,
  `submitted_at` DATETIME NULL,
  `issued_at` DATETIME NULL,
  `expires_at` DATETIME NULL,
  `notes` TEXT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_legal_applications_business_id_status` (`business_id`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Bisnis & Pemula] Checklist langkah legalitas dan progresnya.
CREATE TABLE `legal_application_steps` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `legal_application_id` BIGINT UNSIGNED NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT NULL,
  `status` VARCHAR(255) NOT NULL,
  `completed_at` DATETIME NULL,
  `sort_order` BIGINT NOT NULL DEFAULT 0,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Bisnis & Pemula] Dokumen/bukti legalitas yang diunggah.
CREATE TABLE `legal_documents` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `legal_application_id` BIGINT UNSIGNED NOT NULL,
  `media_file_id` BIGINT UNSIGNED NOT NULL,
  `document_type` VARCHAR(255) NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Bisnis & Pemula] Perhitungan HPP, harga jual, laba, dan BEP.
CREATE TABLE `cost_calculations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `business_id` BIGINT UNSIGNED NULL,
  `product_id` BIGINT UNSIGNED NULL,
  `name` VARCHAR(255) NOT NULL,
  `production_quantity` DECIMAL(12,3) NOT NULL,
  `unit_name` VARCHAR(255) NOT NULL,
  `total_cost` DECIMAL(15,2) NOT NULL,
  `cost_per_unit` DECIMAL(15,2) NOT NULL,
  `margin_percent` DECIMAL(12,3) NOT NULL,
  `suggested_price` DECIMAL(15,2) NOT NULL,
  `fixed_cost` DECIMAL(15,2) NOT NULL,
  `break_even_units` DECIMAL(12,3) NULL,
  `break_even_revenue` DECIMAL(15,2) NULL,
  `simulation` JSON NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Bisnis & Pemula] Rincian bahan, tenaga, kemasan, dan biaya lain.
CREATE TABLE `cost_calculation_items` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `cost_calculation_id` BIGINT UNSIGNED NOT NULL,
  `raw_material_id` BIGINT UNSIGNED NULL,
  `cost_type` VARCHAR(255) NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `quantity` DECIMAL(12,3) NOT NULL,
  `unit_name` VARCHAR(255) NOT NULL,
  `unit_price` DECIMAL(15,2) NOT NULL,
  `subtotal` DECIMAL(15,2) NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Bisnis & Pemula] Aturan pajak berversi agar perhitungan lama tidak berubah.
CREATE TABLE `tax_rules` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `code` VARCHAR(255) NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `taxpayer_type` VARCHAR(255) NOT NULL,
  `rate_percent` DECIMAL(12,3) NOT NULL,
  `tax_free_turnover` DECIMAL(15,2) NOT NULL,
  `max_turnover` DECIMAL(15,2) NOT NULL,
  `effective_from` DATE NOT NULL,
  `effective_until` DATE NULL,
  `source_url` VARCHAR(255) NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_tax_rules_code_effective_from` (`code`, `effective_from`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Bisnis & Pemula] Simulasi pajak usaha.
CREATE TABLE `tax_calculations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `business_id` BIGINT UNSIGNED NULL,
  `tax_rule_id` BIGINT UNSIGNED NOT NULL,
  `tax_year` BIGINT NOT NULL,
  `annual_turnover` DECIMAL(15,2) NOT NULL,
  `taxable_turnover` DECIMAL(15,2) NOT NULL,
  `estimated_tax` DECIMAL(15,2) NOT NULL,
  `status` VARCHAR(255) NOT NULL,
  `notes` TEXT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Bisnis & Pemula] Daftar tugas Sistem Naik Kelas.
CREATE TABLE `graduation_tasks` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `code` VARCHAR(255) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT NOT NULL,
  `sort_order` BIGINT NOT NULL DEFAULT 0,
  `is_required` TINYINT(1) NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_graduation_tasks_code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Bisnis & Pemula] Progres Naik Kelas setiap usaha.
CREATE TABLE `business_graduation_progress` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `business_id` BIGINT UNSIGNED NOT NULL,
  `graduation_task_id` BIGINT UNSIGNED NOT NULL,
  `status` VARCHAR(255) NOT NULL,
  `completed_at` DATETIME NULL,
  `evidence_media_id` BIGINT UNSIGNED NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_business_graduation_progress_business_id_graduation_task_id` (`business_id`, `graduation_task_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Bahan Baku & Belajar] Profil distributor/supplier dari data usaha.
CREATE TABLE `supplier_profiles` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `business_id` BIGINT UNSIGNED NOT NULL,
  `service_area` TEXT NULL,
  `minimum_order` DECIMAL(15,2) NULL,
  `delivery_info` TEXT NULL,
  `is_verified` TINYINT(1) NOT NULL DEFAULT 0,
  `rating_average` DECIMAL(12,3) NOT NULL DEFAULT 0,
  `rating_count` BIGINT NOT NULL DEFAULT 0,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_supplier_profiles_business_id` (`business_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Bahan Baku & Belajar] Katalog jenis bahan baku.
CREATE TABLE `raw_materials` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `category_id` BIGINT UNSIGNED NULL,
  `name` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `unit_name` VARCHAR(255) NOT NULL,
  `description` TEXT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_raw_materials_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Bahan Baku & Belajar] Harga dan ketersediaan bahan dari supplier.
CREATE TABLE `supplier_raw_materials` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `supplier_profile_id` BIGINT UNSIGNED NOT NULL,
  `raw_material_id` BIGINT UNSIGNED NOT NULL,
  `price` DECIMAL(15,2) NOT NULL,
  `minimum_quantity` DECIMAL(12,3) NOT NULL,
  `stock_quantity` DECIMAL(12,3) NULL,
  `unit_name` VARCHAR(255) NOT NULL,
  `is_available` TINYINT(1) NOT NULL DEFAULT 0,
  `price_updated_at` DATETIME NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_supplier_raw_materials_supplier_profile_id_raw_material_id` (`supplier_profile_id`, `raw_material_id`),
  KEY `idx_supplier_raw_materials_raw_material_id_price` (`raw_material_id`, `price`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Bahan Baku & Belajar] Supplier yang disimpan usaha untuk dibandingkan.
CREATE TABLE `business_supplier_favorites` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `business_id` BIGINT UNSIGNED NOT NULL,
  `supplier_profile_id` BIGINT UNSIGNED NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_business_supplier_favorites_business_id_supplier_profile_id` (`business_id`, `supplier_profile_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Bahan Baku & Belajar] Modul belajar singkat.
CREATE TABLE `learning_modules` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `category_id` BIGINT UNSIGNED NULL,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `description` TEXT NULL,
  `cover_media_id` BIGINT UNSIGNED NULL,
  `level` VARCHAR(255) NOT NULL,
  `sort_order` BIGINT NOT NULL DEFAULT 0,
  `is_published` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_learning_modules_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Bahan Baku & Belajar] Pelajaran di dalam modul.
CREATE TABLE `learning_lessons` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `learning_module_id` BIGINT UNSIGNED NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `content_type` VARCHAR(255) NOT NULL,
  `content` TEXT NULL,
  `media_file_id` BIGINT UNSIGNED NULL,
  `duration_minutes` BIGINT NULL,
  `sort_order` BIGINT NOT NULL DEFAULT 0,
  `is_published` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Bahan Baku & Belajar] Progres belajar pengguna.
CREATE TABLE `user_lesson_progress` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `learning_lesson_id` BIGINT UNSIGNED NOT NULL,
  `status` VARCHAR(255) NOT NULL,
  `progress_percent` BIGINT NOT NULL DEFAULT 0,
  `completed_at` DATETIME NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_user_lesson_progress_user_id_learning_lesson_id` (`user_id`, `learning_lesson_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Bahan Baku & Belajar] Pertanyaan kuis modul.
CREATE TABLE `quiz_questions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `learning_module_id` BIGINT UNSIGNED NOT NULL,
  `question` TEXT NOT NULL,
  `explanation` TEXT NULL,
  `sort_order` BIGINT NOT NULL DEFAULT 0,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Bahan Baku & Belajar] Pilihan jawaban kuis.
CREATE TABLE `quiz_options` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `quiz_question_id` BIGINT UNSIGNED NOT NULL,
  `option_text` TEXT NOT NULL,
  `is_correct` TINYINT(1) NOT NULL DEFAULT 0,
  `sort_order` BIGINT NOT NULL DEFAULT 0,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Bahan Baku & Belajar] Percobaan kuis dan skor pengguna.
CREATE TABLE `quiz_attempts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `learning_module_id` BIGINT UNSIGNED NOT NULL,
  `score` BIGINT NOT NULL DEFAULT 0,
  `started_at` DATETIME NOT NULL,
  `finished_at` DATETIME NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Bahan Baku & Belajar] Jawaban pengguna pada setiap pertanyaan.
CREATE TABLE `quiz_answers` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `quiz_attempt_id` BIGINT UNSIGNED NOT NULL,
  `quiz_question_id` BIGINT UNSIGNED NOT NULL,
  `quiz_option_id` BIGINT UNSIGNED NULL,
  `is_correct` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_quiz_answers_quiz_attempt_id_quiz_question_id` (`quiz_attempt_id`, `quiz_question_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Marketplace & Pesanan] Etalase toko milik usaha.
CREATE TABLE `stores` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `business_id` BIGINT UNSIGNED NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `description` TEXT NULL,
  `logo_media_id` BIGINT UNSIGNED NULL,
  `banner_media_id` BIGINT UNSIGNED NULL,
  `status` VARCHAR(255) NOT NULL,
  `is_open` TINYINT(1) NOT NULL DEFAULT 0,
  `rating_average` DECIMAL(12,3) NOT NULL DEFAULT 0,
  `rating_count` BIGINT NOT NULL DEFAULT 0,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_stores_business_id` (`business_id`),
  UNIQUE KEY `uq_stores_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Marketplace & Pesanan] Produk barang atau jasa yang dijual.
CREATE TABLE `products` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `store_id` BIGINT UNSIGNED NOT NULL,
  `category_id` BIGINT UNSIGNED NULL,
  `type` VARCHAR(255) NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `description` TEXT NULL,
  `base_price` DECIMAL(15,2) NOT NULL,
  `cost_price` DECIMAL(15,2) NULL,
  `unit_name` VARCHAR(255) NOT NULL,
  `is_preorder` TINYINT(1) NOT NULL DEFAULT 0,
  `preorder_days` BIGINT NULL,
  `status` VARCHAR(255) NOT NULL,
  `published_at` DATETIME NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_products_store_id_slug` (`store_id`, `slug`),
  KEY `idx_products_status_type` (`status`, `type`),
  KEY `idx_products_category_id_status` (`category_id`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Marketplace & Pesanan] Foto produk berurutan.
CREATE TABLE `product_images` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `product_id` BIGINT UNSIGNED NOT NULL,
  `media_file_id` BIGINT UNSIGNED NOT NULL,
  `sort_order` BIGINT NOT NULL DEFAULT 0,
  `is_primary` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Marketplace & Pesanan] Varian produk/jasa, misalnya ukuran atau paket.
CREATE TABLE `product_variants` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `product_id` BIGINT UNSIGNED NOT NULL,
  `sku` VARCHAR(255) NULL,
  `name` VARCHAR(255) NOT NULL,
  `attributes` JSON NULL,
  `price` DECIMAL(15,2) NOT NULL,
  `cost_price` DECIMAL(15,2) NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_product_variants_sku` (`sku`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Marketplace & Pesanan] Stok saat ini per produk/varian.
CREATE TABLE `inventory_items` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `store_id` BIGINT UNSIGNED NOT NULL,
  `product_id` BIGINT UNSIGNED NOT NULL,
  `product_variant_id` BIGINT UNSIGNED NULL,
  `quantity` DECIMAL(12,3) NOT NULL,
  `minimum_quantity` DECIMAL(12,3) NOT NULL,
  `unit_name` VARCHAR(255) NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_inventory_items_store_id_quantity` (`store_id`, `quantity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Marketplace & Pesanan] Riwayat stok masuk, keluar, rusak, dan penyesuaian.
CREATE TABLE `stock_movements` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `inventory_item_id` BIGINT UNSIGNED NOT NULL,
  `movement_type` VARCHAR(255) NOT NULL,
  `quantity_change` DECIMAL(12,3) NOT NULL,
  `quantity_after` DECIMAL(12,3) NOT NULL,
  `reference_type` VARCHAR(255) NULL,
  `reference_id` BIGINT NULL,
  `notes` TEXT NULL,
  `created_by` BIGINT UNSIGNED NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Marketplace & Pesanan] Ulasan pembeli.
CREATE TABLE `product_reviews` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `product_id` BIGINT UNSIGNED NOT NULL,
  `order_item_id` BIGINT UNSIGNED NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `rating` BIGINT NOT NULL,
  `comment` TEXT NULL,
  `status` VARCHAR(255) NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_product_reviews_order_item_id` (`order_item_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Marketplace & Pesanan] Produk yang disimpan pengguna.
CREATE TABLE `wishlists` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `product_id` BIGINT UNSIGNED NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_wishlists_user_id_product_id` (`user_id`, `product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Marketplace & Pesanan] Keranjang aktif pengguna.
CREATE TABLE `carts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `status` VARCHAR(255) NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_carts_user_id_status` (`user_id`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Marketplace & Pesanan] Isi keranjang.
CREATE TABLE `cart_items` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `cart_id` BIGINT UNSIGNED NOT NULL,
  `product_id` BIGINT UNSIGNED NOT NULL,
  `product_variant_id` BIGINT UNSIGNED NULL,
  `quantity` DECIMAL(12,3) NOT NULL,
  `unit_price_snapshot` DECIMAL(15,2) NOT NULL,
  `notes` TEXT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Marketplace & Pesanan] Kupon/promo diskon toko atau platform.
CREATE TABLE `coupons` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `store_id` BIGINT UNSIGNED NULL,
  `code` VARCHAR(255) NOT NULL,
  `discount_type` VARCHAR(255) NOT NULL,
  `discount_value` DECIMAL(12,3) NOT NULL,
  `minimum_spend` DECIMAL(15,2) NOT NULL,
  `maximum_discount` DECIMAL(15,2) NULL,
  `usage_limit` BIGINT NULL,
  `used_count` BIGINT NOT NULL DEFAULT 0,
  `starts_at` DATETIME NULL,
  `ends_at` DATETIME NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_coupons_code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Marketplace & Pesanan] Pesanan pembeli ke satu toko.
CREATE TABLE `orders` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `order_number` VARCHAR(255) NOT NULL,
  `buyer_user_id` BIGINT UNSIGNED NOT NULL,
  `store_id` BIGINT UNSIGNED NOT NULL,
  `coupon_id` BIGINT UNSIGNED NULL,
  `status` VARCHAR(255) NOT NULL,
  `subtotal` DECIMAL(15,2) NOT NULL,
  `discount_total` DECIMAL(15,2) NOT NULL,
  `shipping_total` DECIMAL(15,2) NOT NULL,
  `grand_total` DECIMAL(15,2) NOT NULL,
  `shipping_address_snapshot` JSON NULL,
  `buyer_notes` TEXT NULL,
  `placed_at` DATETIME NULL,
  `completed_at` DATETIME NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_orders_order_number` (`order_number`),
  KEY `idx_orders_buyer_user_id_status` (`buyer_user_id`, `status`),
  KEY `idx_orders_store_id_status` (`store_id`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Marketplace & Pesanan] Rincian produk/jasa pada pesanan dengan harga snapshot.
CREATE TABLE `order_items` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `order_id` BIGINT UNSIGNED NOT NULL,
  `product_id` BIGINT UNSIGNED NULL,
  `product_variant_id` BIGINT UNSIGNED NULL,
  `product_name_snapshot` VARCHAR(255) NOT NULL,
  `variant_name_snapshot` VARCHAR(255) NULL,
  `quantity` DECIMAL(12,3) NOT NULL,
  `unit_price` DECIMAL(15,2) NOT NULL,
  `cost_price` DECIMAL(15,2) NULL,
  `discount_total` DECIMAL(15,2) NOT NULL,
  `line_total` DECIMAL(15,2) NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Marketplace & Pesanan] Pemakaian kupon pada pesanan.
CREATE TABLE `coupon_usages` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `coupon_id` BIGINT UNSIGNED NOT NULL,
  `order_id` BIGINT UNSIGNED NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `discount_amount` DECIMAL(15,2) NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_coupon_usages_order_id` (`order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Marketplace & Pesanan] Riwayat perubahan status pesanan.
CREATE TABLE `order_status_histories` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `order_id` BIGINT UNSIGNED NOT NULL,
  `changed_by` BIGINT UNSIGNED NULL,
  `from_status` VARCHAR(255) NULL,
  `to_status` VARCHAR(255) NOT NULL,
  `notes` TEXT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Marketplace & Pesanan] Pembayaran pesanan, termasuk QRIS/payment gateway.
CREATE TABLE `payments` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `order_id` BIGINT UNSIGNED NOT NULL,
  `provider` VARCHAR(255) NOT NULL,
  `method` VARCHAR(255) NOT NULL,
  `status` VARCHAR(255) NOT NULL,
  `amount` DECIMAL(15,2) NOT NULL,
  `provider_reference` VARCHAR(255) NULL,
  `paid_at` DATETIME NULL,
  `expired_at` DATETIME NULL,
  `provider_payload` JSON NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_payments_provider_provider_reference` (`provider`, `provider_reference`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Marketplace & Pesanan] Pengiriman barang dan nomor resi.
CREATE TABLE `shipments` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `order_id` BIGINT UNSIGNED NOT NULL,
  `courier_name` VARCHAR(255) NULL,
  `service_name` VARCHAR(255) NULL,
  `tracking_number` VARCHAR(255) NULL,
  `status` VARCHAR(255) NOT NULL,
  `shipping_cost` DECIMAL(15,2) NOT NULL,
  `shipped_at` DATETIME NULL,
  `delivered_at` DATETIME NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Marketplace & Pesanan] Jadwal dan hitung mundur pengerjaan jasa.
CREATE TABLE `service_bookings` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `order_item_id` BIGINT UNSIGNED NOT NULL,
  `scheduled_start_at` DATETIME NULL,
  `scheduled_end_at` DATETIME NULL,
  `started_at` DATETIME NULL,
  `finished_at` DATETIME NULL,
  `status` VARCHAR(255) NOT NULL,
  `notes` TEXT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_service_bookings_order_item_id` (`order_item_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Marketplace & Pesanan] Retur/refund pesanan.
CREATE TABLE `returns` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `order_id` BIGINT UNSIGNED NOT NULL,
  `requested_by` BIGINT UNSIGNED NOT NULL,
  `reason` TEXT NOT NULL,
  `status` VARCHAR(255) NOT NULL,
  `refund_amount` DECIMAL(15,2) NULL,
  `resolved_at` DATETIME NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Kasir & Keuangan] Pelanggan usaha untuk kasir dan CRM sederhana.
CREATE TABLE `customers` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `business_id` BIGINT UNSIGNED NOT NULL,
  `user_id` BIGINT UNSIGNED NULL,
  `name` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(255) NULL,
  `email` VARCHAR(255) NULL,
  `address` TEXT NULL,
  `notes` TEXT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_customers_business_id_phone` (`business_id`, `phone`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Kasir & Keuangan] Sesi/shift kasir dan modal awal-akhir.
CREATE TABLE `cashier_shifts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `business_id` BIGINT UNSIGNED NOT NULL,
  `cashier_user_id` BIGINT UNSIGNED NOT NULL,
  `opened_at` DATETIME NOT NULL,
  `closed_at` DATETIME NULL,
  `opening_cash` DECIMAL(15,2) NOT NULL,
  `expected_cash` DECIMAL(15,2) NULL,
  `closing_cash` DECIMAL(15,2) NULL,
  `status` VARCHAR(255) NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Kasir & Keuangan] Transaksi kasir offline/online.
CREATE TABLE `pos_transactions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `business_id` BIGINT UNSIGNED NOT NULL,
  `store_id` BIGINT UNSIGNED NULL,
  `cashier_shift_id` BIGINT UNSIGNED NULL,
  `customer_id` BIGINT UNSIGNED NULL,
  `order_id` BIGINT UNSIGNED NULL,
  `transaction_number` VARCHAR(255) NOT NULL,
  `status` VARCHAR(255) NOT NULL,
  `subtotal` DECIMAL(15,2) NOT NULL,
  `discount_total` DECIMAL(15,2) NOT NULL,
  `grand_total` DECIMAL(15,2) NOT NULL,
  `paid_amount` DECIMAL(15,2) NOT NULL,
  `change_amount` DECIMAL(15,2) NOT NULL,
  `payment_method` VARCHAR(255) NOT NULL,
  `transacted_at` DATETIME NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_pos_transactions_transaction_number` (`transaction_number`),
  KEY `idx_pos_transactions_business_id_transacted_at` (`business_id`, `transacted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Kasir & Keuangan] Rincian barang/jasa pada transaksi kasir.
CREATE TABLE `pos_transaction_items` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `pos_transaction_id` BIGINT UNSIGNED NOT NULL,
  `product_id` BIGINT UNSIGNED NULL,
  `product_variant_id` BIGINT UNSIGNED NULL,
  `product_name_snapshot` VARCHAR(255) NOT NULL,
  `quantity` DECIMAL(12,3) NOT NULL,
  `unit_price` DECIMAL(15,2) NOT NULL,
  `cost_price` DECIMAL(15,2) NULL,
  `discount_total` DECIMAL(15,2) NOT NULL,
  `line_total` DECIMAL(15,2) NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Kasir & Keuangan] Kategori pemasukan dan pengeluaran usaha.
CREATE TABLE `finance_categories` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `business_id` BIGINT UNSIGNED NULL,
  `type` VARCHAR(255) NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `is_system` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_finance_categories_business_id_type` (`business_id`, `type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Kasir & Keuangan] Buku kas pemasukan, pengeluaran, dan laba usaha.
CREATE TABLE `finance_transactions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `business_id` BIGINT UNSIGNED NOT NULL,
  `finance_category_id` BIGINT UNSIGNED NULL,
  `pos_transaction_id` BIGINT UNSIGNED NULL,
  `order_id` BIGINT UNSIGNED NULL,
  `type` VARCHAR(255) NOT NULL,
  `amount` DECIMAL(15,2) NOT NULL,
  `description` TEXT NULL,
  `transaction_date` DATE NOT NULL,
  `proof_media_id` BIGINT UNSIGNED NULL,
  `created_by` BIGINT UNSIGNED NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_finance_transactions_business_id_transaction_date` (`business_id`, `transaction_date`),
  KEY `idx_finance_transactions_business_id_type` (`business_id`, `type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Kasir & Keuangan] Utang, piutang, dan kasbon.
CREATE TABLE `debt_records` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `business_id` BIGINT UNSIGNED NOT NULL,
  `customer_id` BIGINT UNSIGNED NULL,
  `type` VARCHAR(255) NOT NULL,
  `counterparty_name` VARCHAR(255) NOT NULL,
  `principal_amount` DECIMAL(15,2) NOT NULL,
  `paid_amount` DECIMAL(15,2) NOT NULL,
  `due_date` DATE NULL,
  `status` VARCHAR(255) NOT NULL,
  `notes` TEXT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Kasir & Keuangan] Catatan CRM dan pengingat pelanggan.
CREATE TABLE `customer_interactions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `business_id` BIGINT UNSIGNED NOT NULL,
  `customer_id` BIGINT UNSIGNED NOT NULL,
  `channel` VARCHAR(255) NOT NULL,
  `message` TEXT NOT NULL,
  `scheduled_at` DATETIME NULL,
  `sent_at` DATETIME NULL,
  `status` VARCHAR(255) NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Kasir & Keuangan] Hasil prediksi permintaan produk.
CREATE TABLE `demand_forecasts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `store_id` BIGINT UNSIGNED NOT NULL,
  `product_id` BIGINT UNSIGNED NOT NULL,
  `forecast_date` DATE NOT NULL,
  `predicted_quantity` DECIMAL(12,3) NOT NULL,
  `confidence_percent` DECIMAL(12,3) NULL,
  `model_version` VARCHAR(255) NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_demand_forecasts_product_id_forecast_date_model_version` (`product_id`, `forecast_date`, `model_version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Kasir & Keuangan] Skor kesiapan pembiayaan/KUR.
CREATE TABLE `financing_assessments` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `business_id` BIGINT UNSIGNED NOT NULL,
  `score` BIGINT NOT NULL DEFAULT 0,
  `grade` VARCHAR(255) NOT NULL,
  `input_snapshot` JSON NOT NULL,
  `recommendations` JSON NULL,
  `assessed_at` DATETIME NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Promo, AI & Analitik] Kampanye promosi usaha.
CREATE TABLE `promo_campaigns` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `business_id` BIGINT UNSIGNED NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `objective` TEXT NULL,
  `status` VARCHAR(255) NOT NULL,
  `starts_at` DATETIME NULL,
  `ends_at` DATETIME NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Promo, AI & Analitik] Caption, deskripsi, dan materi promo hasil edit/AI.
CREATE TABLE `promo_contents` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `promo_campaign_id` BIGINT UNSIGNED NULL,
  `business_id` BIGINT UNSIGNED NOT NULL,
  `product_id` BIGINT UNSIGNED NULL,
  `content_type` VARCHAR(255) NOT NULL,
  `title` VARCHAR(255) NULL,
  `body` TEXT NOT NULL,
  `media_file_id` BIGINT UNSIGNED NULL,
  `generated_by_ai` TINYINT(1) NOT NULL DEFAULT 0,
  `status` VARCHAR(255) NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Promo, AI & Analitik] Sesi chat asisten AI.
CREATE TABLE `ai_conversations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `business_id` BIGINT UNSIGNED NULL,
  `purpose` VARCHAR(255) NOT NULL,
  `title` VARCHAR(255) NULL,
  `status` VARCHAR(255) NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Promo, AI & Analitik] Pesan pengguna dan jawaban AI.
CREATE TABLE `ai_messages` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `ai_conversation_id` BIGINT UNSIGNED NOT NULL,
  `role` VARCHAR(255) NOT NULL,
  `content` TEXT NOT NULL,
  `model_name` VARCHAR(255) NULL,
  `input_tokens` BIGINT NULL,
  `output_tokens` BIGINT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Promo, AI & Analitik] Iklan produk di dalam Mrintis.
CREATE TABLE `ad_campaigns` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `business_id` BIGINT UNSIGNED NOT NULL,
  `product_id` BIGINT UNSIGNED NULL,
  `name` VARCHAR(255) NOT NULL,
  `budget_total` DECIMAL(15,2) NOT NULL,
  `budget_spent` DECIMAL(15,2) NOT NULL,
  `starts_at` DATETIME NOT NULL,
  `ends_at` DATETIME NOT NULL,
  `status` VARCHAR(255) NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Promo, AI & Analitik] Materi iklan.
CREATE TABLE `ad_creatives` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `ad_campaign_id` BIGINT UNSIGNED NOT NULL,
  `headline` VARCHAR(255) NOT NULL,
  `body` TEXT NULL,
  `media_file_id` BIGINT UNSIGNED NULL,
  `target_url` VARCHAR(255) NULL,
  `status` VARCHAR(255) NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Promo, AI & Analitik] Statistik iklan harian.
CREATE TABLE `ad_daily_stats` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `ad_campaign_id` BIGINT UNSIGNED NOT NULL,
  `stat_date` DATE NOT NULL,
  `impressions` BIGINT NOT NULL,
  `clicks` BIGINT NOT NULL,
  `orders_count` BIGINT NOT NULL,
  `spend` DECIMAL(15,2) NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_ad_daily_stats_ad_campaign_id_stat_date` (`ad_campaign_id`, `stat_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Promo, AI & Analitik] Kejadian untuk analitik produk dan toko.
CREATE TABLE `analytics_events` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `user_id` BIGINT UNSIGNED NULL,
  `store_id` BIGINT UNSIGNED NULL,
  `product_id` BIGINT UNSIGNED NULL,
  `event_name` VARCHAR(255) NOT NULL,
  `metadata` JSON NULL,
  `occurred_at` DATETIME NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_analytics_events_event_name_occurred_at` (`event_name`, `occurred_at`),
  KEY `idx_analytics_events_store_id_occurred_at` (`store_id`, `occurred_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Promo, AI & Analitik] Ringkasan performa toko harian.
CREATE TABLE `store_daily_stats` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `store_id` BIGINT UNSIGNED NOT NULL,
  `stat_date` DATE NOT NULL,
  `views` BIGINT NOT NULL,
  `orders_count` BIGINT NOT NULL,
  `revenue` DECIMAL(15,2) NOT NULL,
  `profit` DECIMAL(15,2) NOT NULL,
  `repeat_customers` BIGINT NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_store_daily_stats_store_id_stat_date` (`store_id`, `stat_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Promo, AI & Analitik] Ringkasan performa produk harian.
CREATE TABLE `product_daily_stats` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `product_id` BIGINT UNSIGNED NOT NULL,
  `stat_date` DATE NOT NULL,
  `views` BIGINT NOT NULL,
  `cart_adds` BIGINT NOT NULL,
  `units_sold` DECIMAL(12,3) NOT NULL,
  `revenue` DECIMAL(15,2) NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_product_daily_stats_product_id_stat_date` (`product_id`, `stat_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Komunikasi & Dukungan] Percakapan pembeli, toko, supplier, atau dukungan.
CREATE TABLE `conversations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `type` VARCHAR(255) NOT NULL,
  `store_id` BIGINT UNSIGNED NULL,
  `order_id` BIGINT UNSIGNED NULL,
  `subject` VARCHAR(255) NULL,
  `status` VARCHAR(255) NOT NULL,
  `last_message_at` DATETIME NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Komunikasi & Dukungan] Peserta percakapan.
CREATE TABLE `conversation_participants` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `conversation_id` BIGINT UNSIGNED NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `last_read_at` DATETIME NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_conversation_participants_conversation_id_user_id` (`conversation_id`, `user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Komunikasi & Dukungan] Isi pesan percakapan.
CREATE TABLE `messages` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `conversation_id` BIGINT UNSIGNED NOT NULL,
  `sender_user_id` BIGINT UNSIGNED NOT NULL,
  `body` TEXT NULL,
  `media_file_id` BIGINT UNSIGNED NULL,
  `sent_at` DATETIME NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Komunikasi & Dukungan] Tiket bantuan pengguna.
CREATE TABLE `support_tickets` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `assigned_admin_id` BIGINT UNSIGNED NULL,
  `category` VARCHAR(255) NOT NULL,
  `subject` VARCHAR(255) NOT NULL,
  `status` VARCHAR(255) NOT NULL,
  `priority` VARCHAR(255) NOT NULL,
  `resolved_at` DATETIME NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Komunikasi & Dukungan] Balasan pada tiket bantuan.
CREATE TABLE `support_messages` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `support_ticket_id` BIGINT UNSIGNED NOT NULL,
  `sender_user_id` BIGINT UNSIGNED NOT NULL,
  `body` TEXT NOT NULL,
  `media_file_id` BIGINT UNSIGNED NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Komunikasi & Dukungan] Laporan produk, toko, ulasan, atau pesan bermasalah.
CREATE TABLE `content_reports` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `reporter_user_id` BIGINT UNSIGNED NOT NULL,
  `entity_type` VARCHAR(255) NOT NULL,
  `entity_id` BIGINT NOT NULL,
  `reason` VARCHAR(255) NOT NULL,
  `description` TEXT NULL,
  `status` VARCHAR(255) NOT NULL,
  `handled_by` BIGINT UNSIGNED NULL,
  `handled_at` DATETIME NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Internal Laravel] Catatan migration yang sudah dijalankan.
CREATE TABLE `migrations` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `migration` VARCHAR(255) NOT NULL,
  `batch` BIGINT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Internal Laravel] Token reset kata sandi.
CREATE TABLE `password_reset_tokens` (
  `email` VARCHAR(255) NOT NULL,
  `token` VARCHAR(255) NOT NULL,
  `created_at` DATETIME NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Internal Laravel] Sesi login pengguna.
CREATE TABLE `sessions` (
  `id` VARCHAR(255) NOT NULL,
  `user_id` BIGINT NULL,
  `ip_address` VARCHAR(255) NULL,
  `user_agent` TEXT NULL,
  `payload` TEXT NOT NULL,
  `last_activity` BIGINT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Internal Laravel] Cache aplikasi.
CREATE TABLE `cache` (
  `key` VARCHAR(255) NOT NULL,
  `value` TEXT NOT NULL,
  `expiration` BIGINT NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Internal Laravel] Kunci cache.
CREATE TABLE `cache_locks` (
  `key` VARCHAR(255) NOT NULL,
  `owner` VARCHAR(255) NOT NULL,
  `expiration` BIGINT NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Internal Laravel] Antrean pekerjaan latar belakang.
CREATE TABLE `jobs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `queue` VARCHAR(255) NOT NULL,
  `payload` TEXT NOT NULL,
  `attempts` BIGINT NOT NULL,
  `reserved_at` BIGINT NULL,
  `available_at` BIGINT NOT NULL,
  `created_at` BIGINT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Internal Laravel] Kelompok pekerjaan latar belakang.
CREATE TABLE `job_batches` (
  `id` VARCHAR(255) NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `total_jobs` BIGINT NOT NULL,
  `pending_jobs` BIGINT NOT NULL,
  `failed_jobs` BIGINT NOT NULL,
  `failed_job_ids` TEXT NOT NULL,
  `options` TEXT NULL,
  `cancelled_at` BIGINT NULL,
  `created_at` BIGINT NOT NULL,
  `finished_at` BIGINT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [Internal Laravel] Pekerjaan latar belakang yang gagal.
CREATE TABLE `failed_jobs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT NOT NULL,
  `uuid` VARCHAR(255) NOT NULL,
  `connection` VARCHAR(255) NOT NULL,
  `queue` VARCHAR(255) NOT NULL,
  `payload` TEXT NOT NULL,
  `exception` TEXT NOT NULL,
  `failed_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Foreign key ditambahkan setelah semua tabel dibuat.
ALTER TABLE `user_profiles` ADD CONSTRAINT `fk_user_profiles_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `user_profiles` ADD CONSTRAINT `fk_user_profiles_avatar_media_id` FOREIGN KEY (`avatar_media_id`) REFERENCES `media_files` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `user_profiles` ADD CONSTRAINT `fk_user_profiles_region_id` FOREIGN KEY (`region_id`) REFERENCES `regions` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `role_user` ADD CONSTRAINT `fk_role_user_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `role_user` ADD CONSTRAINT `fk_role_user_role_id` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `permission_role` ADD CONSTRAINT `fk_permission_role_role_id` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `permission_role` ADD CONSTRAINT `fk_permission_role_permission_id` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `regions` ADD CONSTRAINT `fk_regions_parent_id` FOREIGN KEY (`parent_id`) REFERENCES `regions` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `user_addresses` ADD CONSTRAINT `fk_user_addresses_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `user_addresses` ADD CONSTRAINT `fk_user_addresses_region_id` FOREIGN KEY (`region_id`) REFERENCES `regions` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `media_files` ADD CONSTRAINT `fk_media_files_uploaded_by` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `categories` ADD CONSTRAINT `fk_categories_parent_id` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `categories` ADD CONSTRAINT `fk_categories_icon_media_id` FOREIGN KEY (`icon_media_id`) REFERENCES `media_files` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `notifications` ADD CONSTRAINT `fk_notifications_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `audit_logs` ADD CONSTRAINT `fk_audit_logs_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `businesses` ADD CONSTRAINT `fk_businesses_owner_user_id` FOREIGN KEY (`owner_user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `businesses` ADD CONSTRAINT `fk_businesses_category_id` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `businesses` ADD CONSTRAINT `fk_businesses_logo_media_id` FOREIGN KEY (`logo_media_id`) REFERENCES `media_files` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `business_members` ADD CONSTRAINT `fk_business_members_business_id` FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `business_members` ADD CONSTRAINT `fk_business_members_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `business_addresses` ADD CONSTRAINT `fk_business_addresses_business_id` FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `business_addresses` ADD CONSTRAINT `fk_business_addresses_region_id` FOREIGN KEY (`region_id`) REFERENCES `regions` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `idea_checks` ADD CONSTRAINT `fk_idea_checks_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `idea_checks` ADD CONSTRAINT `fk_idea_checks_business_id` FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `business_plan_templates` ADD CONSTRAINT `fk_business_plan_templates_category_id` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `business_plan_template_blocks` ADD CONSTRAINT `fk_business_plan_template_blocks_template_id` FOREIGN KEY (`template_id`) REFERENCES `business_plan_templates` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `business_plans` ADD CONSTRAINT `fk_business_plans_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `business_plans` ADD CONSTRAINT `fk_business_plans_business_id` FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `business_plans` ADD CONSTRAINT `fk_business_plans_template_id` FOREIGN KEY (`template_id`) REFERENCES `business_plan_templates` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `business_plans` ADD CONSTRAINT `fk_business_plans_exported_media_id` FOREIGN KEY (`exported_media_id`) REFERENCES `media_files` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `business_plan_blocks` ADD CONSTRAINT `fk_business_plan_blocks_business_plan_id` FOREIGN KEY (`business_plan_id`) REFERENCES `business_plans` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `legal_applications` ADD CONSTRAINT `fk_legal_applications_business_id` FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `legal_applications` ADD CONSTRAINT `fk_legal_applications_legal_requirement_id` FOREIGN KEY (`legal_requirement_id`) REFERENCES `legal_requirements` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `legal_application_steps` ADD CONSTRAINT `fk_legal_application_steps_legal_application_id` FOREIGN KEY (`legal_application_id`) REFERENCES `legal_applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `legal_documents` ADD CONSTRAINT `fk_legal_documents_legal_application_id` FOREIGN KEY (`legal_application_id`) REFERENCES `legal_applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `legal_documents` ADD CONSTRAINT `fk_legal_documents_media_file_id` FOREIGN KEY (`media_file_id`) REFERENCES `media_files` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `cost_calculations` ADD CONSTRAINT `fk_cost_calculations_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `cost_calculations` ADD CONSTRAINT `fk_cost_calculations_business_id` FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `cost_calculations` ADD CONSTRAINT `fk_cost_calculations_product_id` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `cost_calculation_items` ADD CONSTRAINT `fk_cost_calculation_items_cost_calculation_id` FOREIGN KEY (`cost_calculation_id`) REFERENCES `cost_calculations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `cost_calculation_items` ADD CONSTRAINT `fk_cost_calculation_items_raw_material_id` FOREIGN KEY (`raw_material_id`) REFERENCES `raw_materials` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `tax_calculations` ADD CONSTRAINT `fk_tax_calculations_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `tax_calculations` ADD CONSTRAINT `fk_tax_calculations_business_id` FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `tax_calculations` ADD CONSTRAINT `fk_tax_calculations_tax_rule_id` FOREIGN KEY (`tax_rule_id`) REFERENCES `tax_rules` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `business_graduation_progress` ADD CONSTRAINT `fk_business_graduation_progress_business_id` FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `business_graduation_progress` ADD CONSTRAINT `fk_business_graduation_progress_graduation_task_id` FOREIGN KEY (`graduation_task_id`) REFERENCES `graduation_tasks` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `business_graduation_progress` ADD CONSTRAINT `fk_business_graduation_progress_evidence_media_id` FOREIGN KEY (`evidence_media_id`) REFERENCES `media_files` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `supplier_profiles` ADD CONSTRAINT `fk_supplier_profiles_business_id` FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `raw_materials` ADD CONSTRAINT `fk_raw_materials_category_id` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `supplier_raw_materials` ADD CONSTRAINT `fk_supplier_raw_materials_supplier_profile_id` FOREIGN KEY (`supplier_profile_id`) REFERENCES `supplier_profiles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `supplier_raw_materials` ADD CONSTRAINT `fk_supplier_raw_materials_raw_material_id` FOREIGN KEY (`raw_material_id`) REFERENCES `raw_materials` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `business_supplier_favorites` ADD CONSTRAINT `fk_business_supplier_favorites_business_id` FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `business_supplier_favorites` ADD CONSTRAINT `fk_business_supplier_favorites_supplier_profile_id` FOREIGN KEY (`supplier_profile_id`) REFERENCES `supplier_profiles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `learning_modules` ADD CONSTRAINT `fk_learning_modules_category_id` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `learning_modules` ADD CONSTRAINT `fk_learning_modules_cover_media_id` FOREIGN KEY (`cover_media_id`) REFERENCES `media_files` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `learning_lessons` ADD CONSTRAINT `fk_learning_lessons_learning_module_id` FOREIGN KEY (`learning_module_id`) REFERENCES `learning_modules` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `learning_lessons` ADD CONSTRAINT `fk_learning_lessons_media_file_id` FOREIGN KEY (`media_file_id`) REFERENCES `media_files` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `user_lesson_progress` ADD CONSTRAINT `fk_user_lesson_progress_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `user_lesson_progress` ADD CONSTRAINT `fk_user_lesson_progress_learning_lesson_id` FOREIGN KEY (`learning_lesson_id`) REFERENCES `learning_lessons` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `quiz_questions` ADD CONSTRAINT `fk_quiz_questions_learning_module_id` FOREIGN KEY (`learning_module_id`) REFERENCES `learning_modules` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `quiz_options` ADD CONSTRAINT `fk_quiz_options_quiz_question_id` FOREIGN KEY (`quiz_question_id`) REFERENCES `quiz_questions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `quiz_attempts` ADD CONSTRAINT `fk_quiz_attempts_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `quiz_attempts` ADD CONSTRAINT `fk_quiz_attempts_learning_module_id` FOREIGN KEY (`learning_module_id`) REFERENCES `learning_modules` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `quiz_answers` ADD CONSTRAINT `fk_quiz_answers_quiz_attempt_id` FOREIGN KEY (`quiz_attempt_id`) REFERENCES `quiz_attempts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `quiz_answers` ADD CONSTRAINT `fk_quiz_answers_quiz_question_id` FOREIGN KEY (`quiz_question_id`) REFERENCES `quiz_questions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `quiz_answers` ADD CONSTRAINT `fk_quiz_answers_quiz_option_id` FOREIGN KEY (`quiz_option_id`) REFERENCES `quiz_options` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `stores` ADD CONSTRAINT `fk_stores_business_id` FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `stores` ADD CONSTRAINT `fk_stores_logo_media_id` FOREIGN KEY (`logo_media_id`) REFERENCES `media_files` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `stores` ADD CONSTRAINT `fk_stores_banner_media_id` FOREIGN KEY (`banner_media_id`) REFERENCES `media_files` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `products` ADD CONSTRAINT `fk_products_store_id` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `products` ADD CONSTRAINT `fk_products_category_id` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `product_images` ADD CONSTRAINT `fk_product_images_product_id` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `product_images` ADD CONSTRAINT `fk_product_images_media_file_id` FOREIGN KEY (`media_file_id`) REFERENCES `media_files` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `product_variants` ADD CONSTRAINT `fk_product_variants_product_id` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `inventory_items` ADD CONSTRAINT `fk_inventory_items_store_id` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `inventory_items` ADD CONSTRAINT `fk_inventory_items_product_id` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `inventory_items` ADD CONSTRAINT `fk_inventory_items_product_variant_id` FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `stock_movements` ADD CONSTRAINT `fk_stock_movements_inventory_item_id` FOREIGN KEY (`inventory_item_id`) REFERENCES `inventory_items` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `stock_movements` ADD CONSTRAINT `fk_stock_movements_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `product_reviews` ADD CONSTRAINT `fk_product_reviews_product_id` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `product_reviews` ADD CONSTRAINT `fk_product_reviews_order_item_id` FOREIGN KEY (`order_item_id`) REFERENCES `order_items` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `product_reviews` ADD CONSTRAINT `fk_product_reviews_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `wishlists` ADD CONSTRAINT `fk_wishlists_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `wishlists` ADD CONSTRAINT `fk_wishlists_product_id` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `carts` ADD CONSTRAINT `fk_carts_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `cart_items` ADD CONSTRAINT `fk_cart_items_cart_id` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `cart_items` ADD CONSTRAINT `fk_cart_items_product_id` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `cart_items` ADD CONSTRAINT `fk_cart_items_product_variant_id` FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `coupons` ADD CONSTRAINT `fk_coupons_store_id` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `orders` ADD CONSTRAINT `fk_orders_buyer_user_id` FOREIGN KEY (`buyer_user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `orders` ADD CONSTRAINT `fk_orders_store_id` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `orders` ADD CONSTRAINT `fk_orders_coupon_id` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `order_items` ADD CONSTRAINT `fk_order_items_order_id` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `order_items` ADD CONSTRAINT `fk_order_items_product_id` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `order_items` ADD CONSTRAINT `fk_order_items_product_variant_id` FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `coupon_usages` ADD CONSTRAINT `fk_coupon_usages_coupon_id` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `coupon_usages` ADD CONSTRAINT `fk_coupon_usages_order_id` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `coupon_usages` ADD CONSTRAINT `fk_coupon_usages_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `order_status_histories` ADD CONSTRAINT `fk_order_status_histories_order_id` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `order_status_histories` ADD CONSTRAINT `fk_order_status_histories_changed_by` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `payments` ADD CONSTRAINT `fk_payments_order_id` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `shipments` ADD CONSTRAINT `fk_shipments_order_id` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `service_bookings` ADD CONSTRAINT `fk_service_bookings_order_item_id` FOREIGN KEY (`order_item_id`) REFERENCES `order_items` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `returns` ADD CONSTRAINT `fk_returns_order_id` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `returns` ADD CONSTRAINT `fk_returns_requested_by` FOREIGN KEY (`requested_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `customers` ADD CONSTRAINT `fk_customers_business_id` FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `customers` ADD CONSTRAINT `fk_customers_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `cashier_shifts` ADD CONSTRAINT `fk_cashier_shifts_business_id` FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `cashier_shifts` ADD CONSTRAINT `fk_cashier_shifts_cashier_user_id` FOREIGN KEY (`cashier_user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `pos_transactions` ADD CONSTRAINT `fk_pos_transactions_business_id` FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `pos_transactions` ADD CONSTRAINT `fk_pos_transactions_store_id` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `pos_transactions` ADD CONSTRAINT `fk_pos_transactions_cashier_shift_id` FOREIGN KEY (`cashier_shift_id`) REFERENCES `cashier_shifts` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `pos_transactions` ADD CONSTRAINT `fk_pos_transactions_customer_id` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `pos_transactions` ADD CONSTRAINT `fk_pos_transactions_order_id` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `pos_transaction_items` ADD CONSTRAINT `fk_pos_transaction_items_pos_transaction_id` FOREIGN KEY (`pos_transaction_id`) REFERENCES `pos_transactions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `pos_transaction_items` ADD CONSTRAINT `fk_pos_transaction_items_product_id` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `pos_transaction_items` ADD CONSTRAINT `fk_pos_transaction_items_product_variant_id` FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `finance_categories` ADD CONSTRAINT `fk_finance_categories_business_id` FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `finance_transactions` ADD CONSTRAINT `fk_finance_transactions_business_id` FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `finance_transactions` ADD CONSTRAINT `fk_finance_transactions_finance_category_id` FOREIGN KEY (`finance_category_id`) REFERENCES `finance_categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `finance_transactions` ADD CONSTRAINT `fk_finance_transactions_pos_transaction_id` FOREIGN KEY (`pos_transaction_id`) REFERENCES `pos_transactions` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `finance_transactions` ADD CONSTRAINT `fk_finance_transactions_order_id` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `finance_transactions` ADD CONSTRAINT `fk_finance_transactions_proof_media_id` FOREIGN KEY (`proof_media_id`) REFERENCES `media_files` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `finance_transactions` ADD CONSTRAINT `fk_finance_transactions_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `debt_records` ADD CONSTRAINT `fk_debt_records_business_id` FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `debt_records` ADD CONSTRAINT `fk_debt_records_customer_id` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `customer_interactions` ADD CONSTRAINT `fk_customer_interactions_business_id` FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `customer_interactions` ADD CONSTRAINT `fk_customer_interactions_customer_id` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `demand_forecasts` ADD CONSTRAINT `fk_demand_forecasts_store_id` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `demand_forecasts` ADD CONSTRAINT `fk_demand_forecasts_product_id` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `financing_assessments` ADD CONSTRAINT `fk_financing_assessments_business_id` FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `promo_campaigns` ADD CONSTRAINT `fk_promo_campaigns_business_id` FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `promo_contents` ADD CONSTRAINT `fk_promo_contents_promo_campaign_id` FOREIGN KEY (`promo_campaign_id`) REFERENCES `promo_campaigns` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `promo_contents` ADD CONSTRAINT `fk_promo_contents_business_id` FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `promo_contents` ADD CONSTRAINT `fk_promo_contents_product_id` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `promo_contents` ADD CONSTRAINT `fk_promo_contents_media_file_id` FOREIGN KEY (`media_file_id`) REFERENCES `media_files` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `ai_conversations` ADD CONSTRAINT `fk_ai_conversations_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `ai_conversations` ADD CONSTRAINT `fk_ai_conversations_business_id` FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `ai_messages` ADD CONSTRAINT `fk_ai_messages_ai_conversation_id` FOREIGN KEY (`ai_conversation_id`) REFERENCES `ai_conversations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `ad_campaigns` ADD CONSTRAINT `fk_ad_campaigns_business_id` FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `ad_campaigns` ADD CONSTRAINT `fk_ad_campaigns_product_id` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `ad_creatives` ADD CONSTRAINT `fk_ad_creatives_ad_campaign_id` FOREIGN KEY (`ad_campaign_id`) REFERENCES `ad_campaigns` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `ad_creatives` ADD CONSTRAINT `fk_ad_creatives_media_file_id` FOREIGN KEY (`media_file_id`) REFERENCES `media_files` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `ad_daily_stats` ADD CONSTRAINT `fk_ad_daily_stats_ad_campaign_id` FOREIGN KEY (`ad_campaign_id`) REFERENCES `ad_campaigns` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `analytics_events` ADD CONSTRAINT `fk_analytics_events_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `analytics_events` ADD CONSTRAINT `fk_analytics_events_store_id` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `analytics_events` ADD CONSTRAINT `fk_analytics_events_product_id` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `store_daily_stats` ADD CONSTRAINT `fk_store_daily_stats_store_id` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `product_daily_stats` ADD CONSTRAINT `fk_product_daily_stats_product_id` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `conversations` ADD CONSTRAINT `fk_conversations_store_id` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `conversations` ADD CONSTRAINT `fk_conversations_order_id` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `conversation_participants` ADD CONSTRAINT `fk_conversation_participants_conversation_id` FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `conversation_participants` ADD CONSTRAINT `fk_conversation_participants_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `messages` ADD CONSTRAINT `fk_messages_conversation_id` FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `messages` ADD CONSTRAINT `fk_messages_sender_user_id` FOREIGN KEY (`sender_user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `messages` ADD CONSTRAINT `fk_messages_media_file_id` FOREIGN KEY (`media_file_id`) REFERENCES `media_files` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `support_tickets` ADD CONSTRAINT `fk_support_tickets_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `support_tickets` ADD CONSTRAINT `fk_support_tickets_assigned_admin_id` FOREIGN KEY (`assigned_admin_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `support_messages` ADD CONSTRAINT `fk_support_messages_support_ticket_id` FOREIGN KEY (`support_ticket_id`) REFERENCES `support_tickets` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `support_messages` ADD CONSTRAINT `fk_support_messages_sender_user_id` FOREIGN KEY (`sender_user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `support_messages` ADD CONSTRAINT `fk_support_messages_media_file_id` FOREIGN KEY (`media_file_id`) REFERENCES `media_files` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `content_reports` ADD CONSTRAINT `fk_content_reports_reporter_user_id` FOREIGN KEY (`reporter_user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `content_reports` ADD CONSTRAINT `fk_content_reports_handled_by` FOREIGN KEY (`handled_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

SET FOREIGN_KEY_CHECKS=1;
