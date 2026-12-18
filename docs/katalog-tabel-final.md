
### Akun & Sistem

| Tabel | Fungsi | Kolom utama |
| --- | --- | --- |
| `users` | Akun login semua pengguna. | id, name, email, email_verified_at, password, account_type, phone, status, last_login_at, remember_token |
| `user_profiles` | Profil tambahan pengguna. | id, user_id, avatar_media_id, birth_date, gender, bio, region_id |
| `roles` | Peran akses, misalnya admin dan moderator. | id, name, label |
| `permissions` | Izin akses rinci. | id, name, label |
| `role_user` | Hubungan pengguna dengan peran. | id, user_id, role_id |
| `permission_role` | Hubungan peran dengan izin. | id, role_id, permission_id |
| `regions` | Wilayah bertingkat: provinsi, kabupaten/kota, kecamatan, desa. | id, parent_id, level, code, name |
| `user_addresses` | Alamat pengguna untuk pengiriman dan profil. | id, user_id, label, recipient_name, phone, region_id, address, postal_code, latitude, longitude, is_default |
| `media_files` | Metadata semua file; file fisik hanya disimpan di storage. | id, uploaded_by, disk, path, original_name, mime_type, size_bytes, width, height, alt_text |
| `categories` | Kategori produk, jasa, bahan baku, keuangan, dan belajar. | id, parent_id, type, name, slug, icon_media_id, sort_order, is_active |
| `notifications` | Notifikasi di dalam aplikasi. | id, user_id, type, title, body, action_url, read_at |
| `audit_logs` | Jejak perubahan penting untuk keamanan dan pemeriksaan. | id, user_id, action, entity_type, entity_id, old_values, new_values, ip_address, user_agent |
| `system_settings` | Pengaturan aplikasi yang dapat diubah admin. | id, key, value, description, is_public |

### Bisnis & Pemula

| Tabel | Fungsi | Kolom utama |
| --- | --- | --- |
| `businesses` | Data usaha pemula, usaha lama, dan distributor. | id, owner_user_id, origin_type, name, slug, category_id, description, logo_media_id, phone, email, website, status, opened_at |
| `business_members` | Anggota tim dan haknya di dalam usaha. | id, business_id, user_id, role, status, joined_at |
| `business_addresses` | Alamat usaha, gudang, atau titik layanan. | id, business_id, label, region_id, address, postal_code, latitude, longitude, is_primary |
| `idea_checks` | Hasil Cek Ide Usaha pengguna. | id, user_id, business_id, idea, capital_range, location, skills, score, verdict, risk_notes, first_steps |
| `business_plan_templates` | Template Rencana Usaha/Business Model Canvas. | id, name, description, category_id, is_active |
| `business_plan_template_blocks` | Isi awal sembilan blok pada template BMC. | id, template_id, block_key, title, prompt, example, sort_order |
| `business_plans` | Rencana Usaha milik pengguna/usaha. | id, user_id, business_id, template_id, title, status, exported_media_id |
| `business_plan_blocks` | Jawaban setiap blok BMC. | id, business_plan_id, block_key, title, content, sort_order |
| `legal_requirements` | Referensi legalitas: NIB, HKI, PIRT, halal, dan lainnya. | id, code, name, description, official_url, authority, is_active |
| `legal_applications` | Status pengajuan legalitas usaha. | id, business_id, legal_requirement_id, status, application_number, submitted_at, issued_at, expires_at, notes |
| `legal_application_steps` | Checklist langkah legalitas dan progresnya. | id, legal_application_id, title, description, status, completed_at, sort_order |
| `legal_documents` | Dokumen/bukti legalitas yang diunggah. | id, legal_application_id, media_file_id, document_type |
| `cost_calculations` | Perhitungan HPP, harga jual, laba, dan BEP. | id, user_id, business_id, product_id, name, production_quantity, unit_name, total_cost, cost_per_unit, margin_percent, suggested_price, fixed_cost, break_even_units, break_even_revenue, simulation |
| `cost_calculation_items` | Rincian bahan, tenaga, kemasan, dan biaya lain. | id, cost_calculation_id, raw_material_id, cost_type, name, quantity, unit_name, unit_price, subtotal |
| `tax_rules` | Aturan pajak berversi agar perhitungan lama tidak berubah. | id, code, name, taxpayer_type, rate_percent, tax_free_turnover, max_turnover, effective_from, effective_until, source_url, is_active |
| `tax_calculations` | Simulasi pajak usaha. | id, user_id, business_id, tax_rule_id, tax_year, annual_turnover, taxable_turnover, estimated_tax, status, notes |
| `graduation_tasks` | Daftar tugas Sistem Naik Kelas. | id, code, title, description, sort_order, is_required, is_active |
| `business_graduation_progress` | Progres Naik Kelas setiap usaha. | id, business_id, graduation_task_id, status, completed_at, evidence_media_id |

### Bahan Baku & Belajar

| Tabel | Fungsi | Kolom utama |
| --- | --- | --- |
| `supplier_profiles` | Profil distributor/supplier dari data usaha. | id, business_id, service_area, minimum_order, delivery_info, is_verified, rating_average, rating_count |
| `raw_materials` | Katalog jenis bahan baku. | id, category_id, name, slug, unit_name, description, is_active |
| `supplier_raw_materials` | Harga dan ketersediaan bahan dari supplier. | id, supplier_profile_id, raw_material_id, price, minimum_quantity, stock_quantity, unit_name, is_available, price_updated_at |
| `business_supplier_favorites` | Supplier yang disimpan usaha untuk dibandingkan. | id, business_id, supplier_profile_id |
| `learning_modules` | Modul belajar singkat. | id, category_id, title, slug, description, cover_media_id, level, sort_order, is_published |
| `learning_lessons` | Pelajaran di dalam modul. | id, learning_module_id, title, content_type, content, media_file_id, duration_minutes, sort_order, is_published |
| `user_lesson_progress` | Progres belajar pengguna. | id, user_id, learning_lesson_id, status, progress_percent, completed_at |
| `quiz_questions` | Pertanyaan kuis modul. | id, learning_module_id, question, explanation, sort_order |
| `quiz_options` | Pilihan jawaban kuis. | id, quiz_question_id, option_text, is_correct, sort_order |
| `quiz_attempts` | Percobaan kuis dan skor pengguna. | id, user_id, learning_module_id, score, started_at, finished_at |
| `quiz_answers` | Jawaban pengguna pada setiap pertanyaan. | id, quiz_attempt_id, quiz_question_id, quiz_option_id, is_correct |

### Marketplace & Pesanan

| Tabel | Fungsi | Kolom utama |
| --- | --- | --- |
| `stores` | Etalase toko milik usaha. | id, business_id, name, slug, description, logo_media_id, banner_media_id, status, is_open, rating_average, rating_count |
| `products` | Produk barang atau jasa yang dijual. | id, store_id, category_id, type, name, slug, description, base_price, cost_price, unit_name, is_preorder, preorder_days, status, published_at |
| `product_images` | Foto produk berurutan. | id, product_id, media_file_id, sort_order, is_primary |
| `product_variants` | Varian produk/jasa, misalnya ukuran atau paket. | id, product_id, sku, name, attributes, price, cost_price, is_active |
| `inventory_items` | Stok saat ini per produk/varian. | id, store_id, product_id, product_variant_id, quantity, minimum_quantity, unit_name |
| `stock_movements` | Riwayat stok masuk, keluar, rusak, dan penyesuaian. | id, inventory_item_id, movement_type, quantity_change, quantity_after, reference_type, reference_id, notes, created_by |
| `product_reviews` | Ulasan pembeli. | id, product_id, order_item_id, user_id, rating, comment, status |
| `wishlists` | Produk yang disimpan pengguna. | id, user_id, product_id |
| `carts` | Keranjang aktif pengguna. | id, user_id, status |
| `cart_items` | Isi keranjang. | id, cart_id, product_id, product_variant_id, quantity, unit_price_snapshot, notes |
| `coupons` | Kupon/promo diskon toko atau platform. | id, store_id, code, discount_type, discount_value, minimum_spend, maximum_discount, usage_limit, used_count, starts_at, ends_at, is_active |
| `orders` | Pesanan pembeli ke satu toko. | id, order_number, buyer_user_id, store_id, coupon_id, status, subtotal, discount_total, shipping_total, grand_total, shipping_address_snapshot, buyer_notes, placed_at, completed_at |
| `order_items` | Rincian produk/jasa pada pesanan dengan harga snapshot. | id, order_id, product_id, product_variant_id, product_name_snapshot, variant_name_snapshot, quantity, unit_price, cost_price, discount_total, line_total |
| `coupon_usages` | Pemakaian kupon pada pesanan. | id, coupon_id, order_id, user_id, discount_amount |
| `order_status_histories` | Riwayat perubahan status pesanan. | id, order_id, changed_by, from_status, to_status, notes |
| `payments` | Pembayaran pesanan, termasuk QRIS/payment gateway. | id, order_id, provider, method, status, amount, provider_reference, paid_at, expired_at, provider_payload |
| `shipments` | Pengiriman barang dan nomor resi. | id, order_id, courier_name, service_name, tracking_number, status, shipping_cost, shipped_at, delivered_at |
| `service_bookings` | Jadwal dan hitung mundur pengerjaan jasa. | id, order_item_id, scheduled_start_at, scheduled_end_at, started_at, finished_at, status, notes |
| `returns` | Retur/refund pesanan. | id, order_id, requested_by, reason, status, refund_amount, resolved_at |

### Kasir & Keuangan

| Tabel | Fungsi | Kolom utama |
| --- | --- | --- |
| `customers` | Pelanggan usaha untuk kasir dan CRM sederhana. | id, business_id, user_id, name, phone, email, address, notes |
| `cashier_shifts` | Sesi/shift kasir dan modal awal-akhir. | id, business_id, cashier_user_id, opened_at, closed_at, opening_cash, expected_cash, closing_cash, status |
| `pos_transactions` | Transaksi kasir offline/online. | id, business_id, store_id, cashier_shift_id, customer_id, order_id, transaction_number, status, subtotal, discount_total, grand_total, paid_amount, change_amount, payment_method, transacted_at |
| `pos_transaction_items` | Rincian barang/jasa pada transaksi kasir. | id, pos_transaction_id, product_id, product_variant_id, product_name_snapshot, quantity, unit_price, cost_price, discount_total, line_total |
| `finance_categories` | Kategori pemasukan dan pengeluaran usaha. | id, business_id, type, name, is_system |
| `finance_transactions` | Buku kas pemasukan, pengeluaran, dan laba usaha. | id, business_id, finance_category_id, pos_transaction_id, order_id, type, amount, description, transaction_date, proof_media_id, created_by |
| `debt_records` | Utang, piutang, dan kasbon. | id, business_id, customer_id, type, counterparty_name, principal_amount, paid_amount, due_date, status, notes |
| `customer_interactions` | Catatan CRM dan pengingat pelanggan. | id, business_id, customer_id, channel, message, scheduled_at, sent_at, status |
| `demand_forecasts` | Hasil prediksi permintaan produk. | id, store_id, product_id, forecast_date, predicted_quantity, confidence_percent, model_version |
| `financing_assessments` | Skor kesiapan pembiayaan/KUR. | id, business_id, score, grade, input_snapshot, recommendations, assessed_at |

### Promo, AI & Analitik

| Tabel | Fungsi | Kolom utama |
| --- | --- | --- |
| `promo_campaigns` | Kampanye promosi usaha. | id, business_id, name, objective, status, starts_at, ends_at |
| `promo_contents` | Caption, deskripsi, dan materi promo hasil edit/AI. | id, promo_campaign_id, business_id, product_id, content_type, title, body, media_file_id, generated_by_ai, status |
| `ai_conversations` | Sesi chat asisten AI. | id, user_id, business_id, purpose, title, status |
| `ai_messages` | Pesan pengguna dan jawaban AI. | id, ai_conversation_id, role, content, model_name, input_tokens, output_tokens |
| `ad_campaigns` | Iklan produk di dalam Mrintis. | id, business_id, product_id, name, budget_total, budget_spent, starts_at, ends_at, status |
| `ad_creatives` | Materi iklan. | id, ad_campaign_id, headline, body, media_file_id, target_url, status |
| `ad_daily_stats` | Statistik iklan harian. | id, ad_campaign_id, stat_date, impressions, clicks, orders_count, spend |
| `analytics_events` | Kejadian untuk analitik produk dan toko. | id, user_id, store_id, product_id, event_name, metadata, occurred_at |
| `store_daily_stats` | Ringkasan performa toko harian. | id, store_id, stat_date, views, orders_count, revenue, profit, repeat_customers |
| `product_daily_stats` | Ringkasan performa produk harian. | id, product_id, stat_date, views, cart_adds, units_sold, revenue |

### Komunikasi & Dukungan

| Tabel | Fungsi | Kolom utama |
| --- | --- | --- |
| `conversations` | Percakapan pembeli, toko, supplier, atau dukungan. | id, type, store_id, order_id, subject, status, last_message_at |
| `conversation_participants` | Peserta percakapan. | id, conversation_id, user_id, last_read_at |
| `messages` | Isi pesan percakapan. | id, conversation_id, sender_user_id, body, media_file_id, sent_at |
| `support_tickets` | Tiket bantuan pengguna. | id, user_id, assigned_admin_id, category, subject, status, priority, resolved_at |
| `support_messages` | Balasan pada tiket bantuan. | id, support_ticket_id, sender_user_id, body, media_file_id |
| `content_reports` | Laporan produk, toko, ulasan, atau pesan bermasalah. | id, reporter_user_id, entity_type, entity_id, reason, description, status, handled_by, handled_at |

### Internal Laravel

| Tabel | Fungsi | Kolom utama |
| --- | --- | --- |
| `migrations` | Catatan migration yang sudah dijalankan. | id, migration, batch |
| `password_reset_tokens` | Token reset kata sandi. | email, token |
| `sessions` | Sesi login pengguna. | id, user_id, ip_address, user_agent, payload, last_activity |
| `cache` | Cache aplikasi. | key, value, expiration |
| `cache_locks` | Kunci cache. | key, owner, expiration |
| `jobs` | Antrean pekerjaan latar belakang. | id, queue, payload, attempts, reserved_at, available_at |
| `job_batches` | Kelompok pekerjaan latar belakang. | id, name, total_jobs, pending_jobs, failed_jobs, failed_job_ids, options, cancelled_at, finished_at |
| `failed_jobs` | Pekerjaan latar belakang yang gagal. | id, uuid, connection, queue, payload, exception, failed_at |
