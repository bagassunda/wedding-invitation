-- ====================================================================
-- DATABASE SQL SCHEMA & DUMP: WEDDING INVITATION SYSTEM
-- Kompatibel dengan PostgreSQL 12 / 13 / 14 / 15 / 16 / 17 / 18+ (pgAdmin / DBeaver / psql)
-- ====================================================================

-- --------------------------------------------------------
-- 1. TABEL: users (Akun Administrator)
-- --------------------------------------------------------
DROP TABLE IF EXISTS "users" CASCADE;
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

-- Insert Akun Administrator Default
-- Email: admin@wedding.com
-- Password: password
INSERT INTO "users" ("id", "name", "email", "email_verified_at", "password", "remember_token", "created_at", "updated_at") VALUES
(1, 'Administrator', 'admin@wedding.com', NOW(), '$2y$10$gAnPkfCK9m73uC484geJcOsoTPrdO1r/dMj7OvQLCqHSGxqekpOw.', NULL, NOW(), NOW());


-- --------------------------------------------------------
-- 2. TABEL: event_settings (Pengaturan Acara & Desain Studio)
-- --------------------------------------------------------
-- 2. TABEL: event_settings (Pengaturan Acara & Desain Studio Multi-Client)
-- --------------------------------------------------------
DROP TABLE IF EXISTS "event_settings" CASCADE;
CREATE TABLE "event_settings" (
  "id" BIGSERIAL PRIMARY KEY,
  "client_code" VARCHAR(50) UNIQUE DEFAULT 'CL-001',
  "client_name" VARCHAR(255) DEFAULT 'Pernikahan Rizky & Dinda',
  "slug" VARCHAR(100) UNIQUE NOT NULL DEFAULT 'rizky-dinda',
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
  
  -- Amplop Digital
  "bank_name" VARCHAR(100) NOT NULL DEFAULT 'BCA',
  "bank_account" VARCHAR(100) NOT NULL DEFAULT '8420194829',
  "bank_holder" VARCHAR(255) NOT NULL DEFAULT 'Adinda Larasati',
  "secondary_bank_name" VARCHAR(100) DEFAULT NULL,
  "secondary_bank_account" VARCHAR(100) DEFAULT NULL,
  "secondary_bank_holder" VARCHAR(255) DEFAULT NULL,
  
  -- Tema, Efek & Media
  "theme" VARCHAR(50) NOT NULL DEFAULT 'gold',
  "animation_effect" VARCHAR(50) NOT NULL DEFAULT 'petals',
  "particle_density" INTEGER NOT NULL DEFAULT 35,
  "cover_photo_url" TEXT DEFAULT 'https://images.unsplash.com/photo-1583939003579-730e3918a45a?w=600&auto=format&fit=crop&q=80',
  "cover_overlay" INTEGER NOT NULL DEFAULT 50,
  "music_url" TEXT DEFAULT NULL,
  "gallery_photos" JSONB DEFAULT NULL,
  
  "created_at" TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP,
  "updated_at" TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP
);

-- Insert Pengaturan Default Klien 1 & Klien 2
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
DROP TABLE IF EXISTS "guests" CASCADE;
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
DROP TABLE IF EXISTS "wishes" CASCADE;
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
-- 5. TABEL: sessions (Sesi Login Pengguna)
-- --------------------------------------------------------
DROP TABLE IF EXISTS "sessions" CASCADE;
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
-- 6. TABEL: password_reset_tokens
-- --------------------------------------------------------
DROP TABLE IF EXISTS "password_reset_tokens" CASCADE;
CREATE TABLE "password_reset_tokens" (
  "email" VARCHAR(255) PRIMARY KEY,
  "token" VARCHAR(255) NOT NULL,
  "created_at" TIMESTAMP(0) WITHOUT TIME ZONE NULL
);

-- Reset Sequences (PostgreSQL Auto Increment Sync)
SELECT setval(pg_get_serial_sequence('users', 'id'), coalesce(max(id), 1)) FROM "users";
SELECT setval(pg_get_serial_sequence('event_settings', 'id'), coalesce(max(id), 1)) FROM "event_settings";
SELECT setval(pg_get_serial_sequence('guests', 'id'), coalesce(max(id), 1)) FROM "guests";
SELECT setval(pg_get_serial_sequence('wishes', 'id'), coalesce(max(id), 1)) FROM "wishes";
