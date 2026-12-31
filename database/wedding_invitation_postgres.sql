-- Janjiarsa | PostgreSQL | Import hanya ke database kosong.
-- Buat akun admin dengan php artisan admin:create setelah impor.
BEGIN;

CREATE TABLE "users" (
  "id" BIGSERIAL PRIMARY KEY,
  "name" VARCHAR(255) NOT NULL,
  "email" VARCHAR(255) UNIQUE NOT NULL,
  "email_verified_at" TIMESTAMP(0) WITHOUT TIME ZONE NULL,
  "password" VARCHAR(255) NOT NULL,
  "remember_token" VARCHAR(100) NULL,
  "created_at" TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP,
  "updated_at" TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE "event_settings" (
  akad_maps_url TEXT NULL,
  reception_maps_url TEXT NULL,
  order_details JSONB NULL,
  order_total BIGINT NULL,
  activation_override BOOLEAN NULL,
  "id" BIGSERIAL PRIMARY KEY,
  "client_code" VARCHAR(50) UNIQUE DEFAULT 'CL-001',
  "client_name" VARCHAR(255) DEFAULT 'Pernikahan Rizky & Dinda',
  "slug" VARCHAR(100) NOT NULL DEFAULT 'rizky-dinda',
  "is_active" BOOLEAN NOT NULL DEFAULT TRUE,
  
  -- Mempelai Pria (Groom)
  "groom_name" VARCHAR(255) NOT NULL DEFAULT 'Rizky Pratama, M.Kom',
  "groom_nickname" VARCHAR(100) NOT NULL DEFAULT 'Rizky',
  "groom_child_order" VARCHAR(100) DEFAULT 'Putra kedua dari',
  "groom_parents" VARCHAR(255) NOT NULL DEFAULT 'Bpk. Bambang Sudrajat & Ibu Ratna Sari',
  
  -- Mempelai Wanita (Bride)
  "bride_name" VARCHAR(255) NOT NULL DEFAULT 'Adinda Larasati, S.Ds',
  "bride_nickname" VARCHAR(100) NOT NULL DEFAULT 'Dinda',
  "bride_child_order" VARCHAR(100) DEFAULT 'Putri pertama dari',
  "bride_parents" VARCHAR(255) NOT NULL DEFAULT 'Bpk. Hendra Wijaya & Ibu Siti Fatimah',
  
  -- Tanggal & Kutipan
  "wedding_date" DATE NOT NULL DEFAULT '2026-11-20',
  "quote" TEXT DEFAULT 'Dan di antara tanda-tanda kekuasaan-Nya ialah Dia menciptakan untukmu pasangan-pasangan dari jenismu sendiri, supaya kamu merasa tenteram kepadanya, dan dijadikan-Nya di antaramu rasa kasih dan sayang.',
  "quote_source" VARCHAR(255) DEFAULT 'QS. Ar-Rum: 21',
  
  -- Sesi Akad
  "akad_title" VARCHAR(255) NOT NULL DEFAULT 'Akad Nikah',
  "akad_date" DATE NOT NULL DEFAULT '2026-11-20',
  "akad_time" VARCHAR(100) NOT NULL DEFAULT '08:00 - 10:00 WIB',
  "akad_location" VARCHAR(255) NOT NULL DEFAULT 'The Grand Ballroom Pavilion',
  "akad_address" TEXT NOT NULL DEFAULT 'Jl. Ir. H. Juanda No. 128, Dago, Kota Bandung, Jawa Barat',
  
  -- Sesi Resepsi
  "reception_title" VARCHAR(255) NOT NULL DEFAULT 'Resepsi Pernikahan',
  "reception_date" DATE NOT NULL DEFAULT '2026-11-20',
  "reception_time" VARCHAR(100) NOT NULL DEFAULT '11:00 - 14:00 WIB',
  "reception_location" VARCHAR(255) NOT NULL DEFAULT 'The Grand Ballroom Pavilion',
  "reception_address" TEXT NOT NULL DEFAULT 'Jl. Ir. H. Juanda No. 128, Dago, Kota Bandung, Jawa Barat',
  "maps_url" VARCHAR(500) DEFAULT 'https://maps.google.com',
  
  -- Amplop Digital & Multi-Rekening
  "bank_name" VARCHAR(100) NOT NULL DEFAULT 'BCA',
  "bank_account" VARCHAR(100) NOT NULL DEFAULT '8420194829',
  "bank_holder" VARCHAR(255) NOT NULL DEFAULT 'Adinda Larasati',
  "secondary_bank_name" VARCHAR(100) DEFAULT NULL,
  "secondary_bank_account" VARCHAR(100) DEFAULT NULL,
  "secondary_bank_holder" VARCHAR(255) DEFAULT NULL,
  "bank_accounts" JSONB DEFAULT NULL,
  
  -- Kirim Kado Fisik
  "gift_recipient_name" VARCHAR(255) DEFAULT NULL,
  "gift_recipient_phone" VARCHAR(50) DEFAULT NULL,
  "gift_recipient_address" TEXT DEFAULT NULL,
  "gift_notes" VARCHAR(500) DEFAULT NULL,
  
  -- Masa Aktif & Auto-Delete
  "auto_delete_mode" VARCHAR(20) DEFAULT 'deactivate',
  "active_period_months" INTEGER DEFAULT 3,
  "expires_at" DATE DEFAULT NULL,
  
  -- Tema, Efek & Media
  "theme" VARCHAR(50) NOT NULL DEFAULT 'gold',
  "background_type" VARCHAR(20) NOT NULL DEFAULT 'preset',
  "custom_bg_url" TEXT DEFAULT NULL,
  "custom_bg_style" VARCHAR(20) NOT NULL DEFAULT 'repeat',
  "custom_bg_opacity" INTEGER NOT NULL DEFAULT 15,
  "animation_effect" VARCHAR(50) NOT NULL DEFAULT 'petals',
  "particle_density" INTEGER NOT NULL DEFAULT 35,
  "cover_photo_url" TEXT DEFAULT 'https://images.unsplash.com/photo-1583939003579-730e3918a45a?w=600&auto=format&fit=crop&q=80',
  "cover_overlay" INTEGER NOT NULL DEFAULT 50,
  "music_url" TEXT DEFAULT NULL,
  "gallery_photos" JSONB DEFAULT NULL,
  
  "created_at" TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP,
  "updated_at" TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP
);

-- Insert Pengaturan Default
INSERT INTO "event_settings" (
  "id", "client_code", "client_name", "slug", "is_active",
  "groom_name", "groom_nickname", "groom_child_order", "groom_parents",
  "bride_name", "bride_nickname", "bride_child_order", "bride_parents",
  "wedding_date", "quote", "quote_source",
  "akad_title", "akad_date", "akad_time", "akad_location", "akad_address",
  "reception_title", "reception_date", "reception_time", "reception_location", "reception_address", "maps_url",
  "bank_name", "bank_account", "bank_holder",
  "theme", "animation_effect", "particle_density", "cover_photo_url", "cover_overlay", "music_url", "gallery_photos",
  "created_at", "updated_at"
) VALUES 
(
  1, 'CL-001', 'Pernikahan Rizky & Dinda', 'rizky-dinda', TRUE,
  'Rizky Pratama, M.Kom', 'Rizky', 'Putra kedua dari', 'Bpk. Bambang Sudrajat & Ibu Ratna Sari',
  'Adinda Larasati, S.Ds', 'Dinda', 'Putri pertama dari', 'Bpk. Hendra Wijaya & Ibu Siti Fatimah',
  '2026-11-20',
  'Dan di antara tanda-tanda kekuasaan-Nya ialah Dia menciptakan untukmu pasangan-pasangan dari jenismu sendiri, supaya kamu merasa tenteram kepadanya, dan dijadikan-Nya di antaramu rasa kasih dan sayang.',
  'QS. Ar-Rum: 21',
  'Akad Nikah', '2026-11-20', '08:00 - 10:00 WIB', 'The Grand Ballroom Pavilion', 'Jl. Ir. H. Juanda No. 128, Dago, Kota Bandung, Jawa Barat',
  'Resepsi Pernikahan', '2026-11-20', '11:00 - 14:00 WIB', 'The Grand Ballroom Pavilion', 'Jl. Ir. H. Juanda No. 128, Dago, Kota Bandung, Jawa Barat', 'https://maps.google.com',
  'BCA', '8420194829', 'Adinda Larasati',
  'gold', 'petals', 35,
  'https://images.unsplash.com/photo-1583939003579-730e3918a45a?w=600&auto=format&fit=crop&q=80',
  50,
  NULL,
  '[{"url":"https://images.unsplash.com/photo-1519741497674-611481863552?w=600&auto=format&fit=crop&q=80","caption":"Upacara Janji Suci"},{"url":"https://images.unsplash.com/photo-1511285560929-80b456fea0bc?w=600&auto=format&fit=crop&q=80","caption":"Cincin & Doa Bersama"},{"url":"https://images.unsplash.com/photo-1583939003579-730e3918a45a?w=600&auto=format&fit=crop&q=80","caption":"Senyuman Bahagia"},{"url":"https://images.unsplash.com/photo-1520854221256-17451cc331bf?w=600&auto=format&fit=crop&q=80","caption":"Kisah Menuju Selamanya"}]'::jsonb,
  NOW(), NOW()
);


-- --------------------------------------------------------
-- 3. TABEL: guests (Tamu Undangan & Konfirmasi RSVP Terisolasi per Event)
-- --------------------------------------------------------

CREATE TABLE "guests" (
  "id" BIGSERIAL PRIMARY KEY,
  "event_id" BIGINT NOT NULL DEFAULT 1 REFERENCES "event_settings"("id") ON DELETE CASCADE,
  "name" VARCHAR(255) NOT NULL,
  "slug" VARCHAR(255) NOT NULL,
  "phone" VARCHAR(30) NULL,
  "group" VARCHAR(50) NOT NULL DEFAULT 'Umum',
  "pax" INTEGER NOT NULL DEFAULT 1,
  "status" VARCHAR(30) NOT NULL DEFAULT 'pending',
  "actual_pax" INTEGER NULL,
  "notes" TEXT NULL,
  "is_invited" BOOLEAN NOT NULL DEFAULT TRUE,
  "created_at" TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP,
  "updated_at" TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT "guests_event_slug_unique" UNIQUE ("event_id", "slug")
);

-- Insert Tamu Contoh
INSERT INTO "guests" ("id", "event_id", "name", "slug", "phone", "group", "pax", "status", "actual_pax", "notes", "is_invited", "created_at", "updated_at") VALUES
(1, 1, 'Bpk. Ahmad Dahlan & Keluarga', 'bpk-ahmad-dahlan-keluarga', '081234567890', 'VIP', 2, 'attending', 2, 'Tamu kehormatan keluarga besar', TRUE, NOW(), NOW()),
(2, 1, 'Siti Nurhaliza & Partner', 'siti-nurhaliza-partner', '081987654321', 'Sahabat', 2, 'attending', 2, 'Teman kuliah S1', TRUE, NOW(), NOW()),
(3, 1, 'Budi Santoso', 'budi-santoso', '085712345678', 'Teman Kantor', 1, 'pending', NULL, 'Rekan satu tim divisi IT', TRUE, NOW(), NOW());


-- --------------------------------------------------------
-- 4. TABEL: wishes (Ucapan & Doa Restu Tamu Terisolasi per Event)
-- --------------------------------------------------------

CREATE TABLE "wishes" (
  "id" BIGSERIAL PRIMARY KEY,
  "event_id" BIGINT NOT NULL DEFAULT 1 REFERENCES "event_settings"("id") ON DELETE CASCADE,
  "guest_name" VARCHAR(255) NOT NULL,
  "relationship" VARCHAR(100) NULL,
  "message" TEXT NOT NULL,
  "is_approved" BOOLEAN NOT NULL DEFAULT TRUE,
  "created_at" TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP,
  "updated_at" TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP
);

-- Insert Ucapan Contoh
INSERT INTO "wishes" ("id", "event_id", "guest_name", "relationship", "message", "is_approved", "created_at", "updated_at") VALUES
(1, 1, 'Siti Nurhaliza', 'Sahabat', 'Selamat menempuh hidup baru Dinda & Rizky! Semoga menjadi keluarga yang sakinah mawaddah warahmah, langgeng sampai surga. Aamiin!', TRUE, NOW(), NOW()),
(2, 1, 'Bpk. Ahmad Dahlan', 'Keluarga', 'Barakallahu lakuma wa baraka alaikuma wa jama''a bainakuma fii khair. Selamat berbahagia kedua mempelai.', TRUE, NOW(), NOW());


-- --------------------------------------------------------
-- 5. TABEL: pricing_packages (Paket Harga Undangan Dinamis)
-- --------------------------------------------------------

CREATE TABLE "pricing_packages" (
  theme_tiers JSONB NULL,
  "id" BIGSERIAL PRIMARY KEY,
  "code" VARCHAR(50) UNIQUE NOT NULL,
  "name" VARCHAR(255) NOT NULL,
  "category_badge" VARCHAR(100) NULL,
  "description" TEXT NULL,
  "original_price" NUMERIC(12,2) NOT NULL DEFAULT 0.00,
  "promo_price" NUMERIC(12,2) NOT NULL DEFAULT 0.00,
  "active_period_months" INTEGER NOT NULL DEFAULT 3,
  "is_popular" BOOLEAN NOT NULL DEFAULT FALSE,
  "order_position" INTEGER NOT NULL DEFAULT 1,
  "is_active" BOOLEAN NOT NULL DEFAULT TRUE,
  "features" JSONB NULL,
  "whatsapp_message_template" TEXT NULL,
  "created_at" TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP,
  "updated_at" TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP
);

-- Insert Default Pricing Packages
INSERT INTO pricing_packages (id, code, name, theme_tiers, original_price, promo_price, active_period_months, is_popular, order_position, is_active, whatsapp_message_template) VALUES
(1, 'bronze', 'Paket Bronze', '["bronze"]', 199000, 99000, 3, FALSE, 1, TRUE, 'Halo Admin, saya ingin memesan *{nama} ({harga})*. Mohon info langkah selanjutnya.'),
(2, 'silver', 'Paket Silver', '["silver"]', 299000, 149000, 3, TRUE, 2, TRUE, 'Halo Admin, saya ingin memesan *{nama} ({harga})*. Mohon info langkah selanjutnya.'),
(3, 'gold', 'Paket Gold', '["gold"]', 499000, 249000, 3, FALSE, 3, TRUE, 'Halo Admin, saya ingin memesan *{nama} ({harga})*. Mohon info langkah selanjutnya.');


-- --------------------------------------------------------
-- 6. TABEL: promo_settings (Pengaturan Halaman Promosi)
-- --------------------------------------------------------

CREATE TABLE "promo_settings" (
  "id" BIGSERIAL PRIMARY KEY,
  "whatsapp_number" VARCHAR(50) NOT NULL DEFAULT '6281234567890',
  "promo_banner_text" VARCHAR(255) NOT NULL DEFAULT 'PROMO SPESIAL BULAN INI — DISKON HINGGA 50%',
  "hero_headline" VARCHAR(255) NOT NULL DEFAULT 'Undangan Pernikahan Digital Mewah, Elegan & Bebas Kirim',
  "hero_subtitle" TEXT NULL,
  "whatsapp_order_template" TEXT NULL,
  "features_showcase" JSONB NULL,
  "testimonials" JSONB NULL,
  "faqs" JSONB NULL,
  "created_at" TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP,
  "updated_at" TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP
);

-- PromoSetting creates the current defaults on first use.

-- --------------------------------------------------------
-- 7. TABEL: testimonials (Ulasan & Testimoni Klien)
-- --------------------------------------------------------

CREATE TABLE "testimonials" (
  "id" BIGSERIAL PRIMARY KEY,
  "names" VARCHAR(255) NOT NULL,
  "wedding_city" VARCHAR(255) NULL,
  "package_used" VARCHAR(100) NULL,
  "rating" SMALLINT NOT NULL DEFAULT 5,
  "message" TEXT NOT NULL,
  "avatar_initials" VARCHAR(10) NULL,
  "is_approved" BOOLEAN NOT NULL DEFAULT TRUE,
  "is_featured" BOOLEAN NOT NULL DEFAULT FALSE,
  "created_at" TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP,
  "updated_at" TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO "testimonials" ("id", "names", "wedding_city", "package_used", "rating", "message", "avatar_initials", "is_approved", "is_featured", "created_at", "updated_at") VALUES
(1, 'Rian & Amanda', 'Jakarta Selatan', 'Gold Royal Edition', 5, 'Undangannya bagus banget, mewah dan banyak tamu kami yang memuji lagunya enak dan animasi buka amplopnya keren sekali! Sangat membantu menghemat budget undangan fisik.', 'RA', TRUE, TRUE, NOW(), NOW()),
(2, 'Dimas & Clarissa', 'Surabaya', 'Platinum Sultan VIP', 5, 'Fitur generator link WhatsApp-nya luar biasa membantu! Tinggal copy nama tamu langsung terkirim otomatis dengan link personal masing-masing. Pelayanan admin juga sangat ramah dan kilat.', 'DC', TRUE, TRUE, NOW(), NOW()),
(3, 'Fajar & Nadia', 'Bandung', 'Gold Royal Edition', 5, 'Desain temanya sangat aesthetic dan elegan, fitur amplop digitalnya memudahkan kerabat yang berhalangan hadir untuk tetap bisa kirim kado dan doa restu. Recommended banget!', 'FN', TRUE, FALSE, NOW(), NOW()),
(4, 'Bagas & Putri', 'Yogyakarta', 'Silver Edition', 5, 'Paket Silver-nya worth it banget! Murah tapi kualitasnya tetap berkelas dan tidak murahan. Proses pembuatannya juga kurang dari sehari langsung beres.', 'BP', TRUE, FALSE, NOW(), NOW());

-- --------------------------------------------------------
-- 8. TABEL: sessions (Sesi Login Pengguna)
-- --------------------------------------------------------

CREATE TABLE "sessions" (
  "id" VARCHAR(255) PRIMARY KEY,
  "user_id" BIGINT NULL,
  "ip_address" VARCHAR(45) NULL,
  "user_agent" TEXT NULL,
  "payload" TEXT NOT NULL,
  "last_activity" INTEGER NOT NULL
);
CREATE INDEX "sessions_user_id_index" ON "sessions" ("user_id");
CREATE INDEX "sessions_last_activity_index" ON "sessions" ("last_activity");

-- --------------------------------------------------------
-- 9. TABEL: password_reset_tokens
-- --------------------------------------------------------

CREATE TABLE "password_reset_tokens" (
  "email" VARCHAR(255) PRIMARY KEY,
  "token" VARCHAR(255) NOT NULL,
  "created_at" TIMESTAMP(0) WITHOUT TIME ZONE NULL
);

-- Reset Sequences (PostgreSQL Auto Increment Sync)

SELECT setval(pg_get_serial_sequence('event_settings', 'id'), coalesce(max(id), 1)) FROM "event_settings";
SELECT setval(pg_get_serial_sequence('guests', 'id'), coalesce(max(id), 1)) FROM "guests";
SELECT setval(pg_get_serial_sequence('wishes', 'id'), coalesce(max(id), 1)) FROM "wishes";
SELECT setval(pg_get_serial_sequence('pricing_packages', 'id'), coalesce(max(id), 1)) FROM "pricing_packages";

SELECT setval(pg_get_serial_sequence('testimonials', 'id'), coalesce(max(id), 1)) FROM "testimonials";

CREATE UNIQUE INDEX event_settings_slug_unique ON event_settings (slug);
CREATE INDEX guests_event_id_name_index ON guests (event_id, name);
CREATE INDEX wishes_event_id_is_approved_created_at_index ON wishes (event_id, is_approved, created_at);

CREATE TABLE payments (
  id BIGSERIAL PRIMARY KEY,
  submission_id UUID NOT NULL UNIQUE,
  event_id BIGINT NOT NULL,
  client_name VARCHAR(255) NOT NULL,
  package_name VARCHAR(255) NOT NULL,
  theme_name VARCHAR(255) NOT NULL,
  paid_on DATE NOT NULL,
  amount BIGINT NOT NULL,
  note VARCHAR(255) NULL,
  deleted_at TIMESTAMP(0) NULL,
  created_at TIMESTAMP(0) NULL,
  updated_at TIMESTAMP(0) NULL
);
CREATE INDEX payments_paid_on_index ON payments (paid_on);
CREATE INDEX payments_event_id_paid_on_index ON payments (event_id, paid_on);

CREATE TABLE cache (
  "key" VARCHAR(255) PRIMARY KEY,
  "value" TEXT NOT NULL,
  expiration BIGINT NOT NULL
);
CREATE INDEX cache_expiration_index ON cache (expiration);
CREATE TABLE cache_locks (
  "key" VARCHAR(255) PRIMARY KEY,
  owner VARCHAR(255) NOT NULL,
  expiration BIGINT NOT NULL
);
CREATE INDEX cache_locks_expiration_index ON cache_locks (expiration);

CREATE TABLE jobs (
  id BIGSERIAL PRIMARY KEY,
  queue VARCHAR(255) NOT NULL,
  payload TEXT NOT NULL,
  attempts SMALLINT NOT NULL,
  reserved_at INT NULL,
  available_at INT NOT NULL,
  created_at INT NOT NULL
);
CREATE INDEX jobs_queue_index ON jobs (queue);
CREATE TABLE job_batches (
  id VARCHAR(255) PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  total_jobs INT NOT NULL,
  pending_jobs INT NOT NULL,
  failed_jobs INT NOT NULL,
  failed_job_ids TEXT NOT NULL,
  options TEXT NULL,
  cancelled_at INT NULL,
  created_at INT NOT NULL,
  finished_at INT NULL
);
CREATE TABLE failed_jobs (
  id BIGSERIAL PRIMARY KEY,
  uuid VARCHAR(255) NOT NULL UNIQUE,
  connection VARCHAR(255) NOT NULL,
  queue VARCHAR(255) NOT NULL,
  payload TEXT NOT NULL,
  exception TEXT NOT NULL,
  failed_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX failed_jobs_connection_queue_failed_at_index ON failed_jobs (connection, queue, failed_at);

CREATE TABLE migrations (
  id SERIAL PRIMARY KEY,
  migration VARCHAR(255) NOT NULL,
  batch INT NOT NULL
);
INSERT INTO migrations (migration, batch) VALUES
  ('0001_01_01_000000_create_users_table', 1),
  ('0001_01_01_000001_create_cache_table', 1),
  ('0001_01_01_000002_create_jobs_table', 1),
  ('2026_09_07_000001_create_guests_table', 1),
  ('2026_09_07_000002_create_wishes_table', 1),
  ('2026_09_07_000003_create_event_settings_table', 1),
  ('2026_09_07_000004_add_multi_client_isolation', 1),
  ('2026_09_07_000005_create_pricing_and_promo_tables', 1),
  ('2026_09_14_140000_create_testimonials_table', 1),
  ('2026_11_02_092712_add_missing_columns_to_event_and_promo_settings_tables', 1),
  ('2026_12_31_110702_add_theme_tiers_to_pricing_packages_table', 1),
  ('2026_12_31_111814_assign_exclusive_design_collections_to_pricing_packages', 1),
  ('2026_12_31_140553_create_payments_table', 1),
  ('2026_12_31_141745_add_order_details_to_event_settings_table', 1),
  ('2026_12_31_153932_add_billing_to_event_settings_table', 1),
  ('2026_12_31_162545_add_invitation_lookup_indexes', 2),
  ('2026_12_31_163020_rename_brand_in_order_templates', 3),
  ('2026_12_31_164708_update_revision_policy_for_all_packages', 4);
COMMIT;
