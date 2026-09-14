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
-- 5. TABEL: pricing_packages (Paket Harga Undangan Dinamis)
-- --------------------------------------------------------
DROP TABLE IF EXISTS "pricing_packages" CASCADE;
CREATE TABLE "pricing_packages" (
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
INSERT INTO "pricing_packages" ("id", "code", "name", "category_badge", "description", "original_price", "promo_price", "active_period_months", "is_popular", "order_position", "is_active", "features", "whatsapp_message_template", "created_at", "updated_at") VALUES
(1, 'silver', 'Silver Edition', 'Paket Hemat', 'Pilihan praktis & terjangkau untuk syukuran akad atau intimate wedding sederhana.', 199000.00, 99000.00, 1, FALSE, 1, TRUE, '[{"text":"Masa Aktif 1 Bulan","included":true},{"text":"Pilihan 7 Tema Edisi Silver & Minimalist","included":true},{"text":"Profil Mempelai & Waktu Acara","included":true},{"text":"Galeri Foto (Maks. 5 Foto)","included":true},{"text":"1 Rekening Amplop Digital","included":true},{"text":"RSVP & Kolom Ucapan Doa","included":true},{"text":"Navigasi Google Maps & Countdown","included":true},{"text":"Generator Link Tamu WhatsApp","included":true},{"text":"Musik Latar YouTube","included":false},{"text":"Multi-Rekening & Kirim Kado Fisik","included":false}]'::jsonb, 'Halo Admin, saya tertarik untuk pesan *Paket Silver (Rp 99.000)*. Bisa dibantu prosesnya?', NOW(), NOW()),
(2, 'gold', 'Gold Royal Edition', 'Paling Populer ⭐ Best Seller', 'Pilihan terfavorit dengan seluruh fitur eksklusif untuk resepsi pernikahan berkesan.', 299000.00, 149000.00, 3, TRUE, 2, TRUE, '[{"text":"Masa Aktif 3 Bulan Penuh","included":true},{"text":"Bebas Pilih 18 Katalog Tema Gold & Silver","included":true},{"text":"Alunan Musik Latar dari YouTube & MP3","included":true},{"text":"Amplop Digital Multi-Rekening (BCA, Mandiri, QRIS, dll)","included":true},{"text":"Card Kirim Kado Fisik (Alamat & No. HP Mempelai)","included":true},{"text":"Generator Link Tamu WhatsApp Single & Batch CSV","included":true},{"text":"Galeri Prewedding Lightbox (Hingga 15 Foto)","included":true},{"text":"8 Efek Animasi Melayang (Kelopak Sakura, Stardust, dll)","included":true},{"text":"Love Story Timeline & Kutipan Ayat Suci","included":true},{"text":"Revisi Bebas Hingga 3x","included":true}]'::jsonb, 'Halo Admin, saya mau pesan *Paket Gold Royal (Rp 149.000)* yang paling populer. Mohon info langkah selanjutnya ya!', NOW(), NOW()),
(3, 'platinum', 'Platinum Sultan VIP', 'Paket Sultan VIP', 'Layanan VIP Terima Beres 100% tanpa ribet, masa aktif 1 tahun penuh, dan unlimited foto.', 499000.00, 249000.00, 12, FALSE, 3, TRUE, '[{"text":"Masa Aktif 12 Bulan (1 Tahun Penuh)","included":true},{"text":"Akses Penuh Semua 22 Tema (Termasuk Flagship Platinum Diamond & Obsidian 24K)","included":true},{"text":"Input Data 100% Dibantu Admin (Terima Beres)","included":true},{"text":"Unlimited Foto Prewedding & Video Embed","included":true},{"text":"Bebas Custom Wallpaper Background Gambar Sendiri","included":true},{"text":"Custom Nama Slug URL Eksklusif","included":true},{"text":"Revisi Bebas Tanpa Batas Sampai Hari H","included":true},{"text":"Prioritas Fast Response WhatsApp 24/7","included":true}]'::jsonb, 'Halo Admin, saya mau ambil *Paket Platinum Sultan VIP (Rp 249.000)* terima beres. Mohon dibantu ya!', NOW(), NOW());


-- --------------------------------------------------------
-- 6. TABEL: promo_settings (Pengaturan Halaman Promosi)
-- --------------------------------------------------------
DROP TABLE IF EXISTS "promo_settings" CASCADE;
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

-- Insert Default Promo Settings
INSERT INTO "promo_settings" ("id", "whatsapp_number", "promo_banner_text", "hero_headline", "hero_subtitle", "features_showcase", "testimonials", "faqs", "created_at", "updated_at") VALUES
(1, '6281234567890', 'PROMO SPESIAL BULAN INI — DISKON HINGGA 50%', 'Undangan Pernikahan Digital Mewah, Elegan & Bebas Kirim', 'Bagikan momen sakral pernikahan Anda dengan website undangan modern. Dilengkapi musik YouTube, 22 pilihan tema eksklusif (Platinum VIP, Gold Royal & Silver Edition), amplop digital multi-rekening, kirim kado fisik, dan generator link WhatsApp otomatis tanpa batas tamu.',
'[{"icon":"fa-brands fa-youtube","icon_color":"text-red-400","bg_color":"bg-red-500/10 border-red-500/30","title":"Musik YouTube & MP3","desc":"Bebas pilih lagu favorit langsung dari link YouTube atau upload MP3. Musik otomatis berputar saat amplop dibuka tanpa kehalang proteksi browser."},{"icon":"fa-solid fa-palette","icon_color":"text-amber-400","bg_color":"bg-amber-500/10 border-amber-500/30","title":"22 Tema Eksklusif 3 Edisi","desc":"Tersedia 22 tema sultan berkelas: Edisi Platinum Diamond & Obsidian 24K, Gold Royal, Midnight Starlight, Emerald, Ruby Velvet, hingga Silver & Pastel."},{"icon":"fa-solid fa-wallet","icon_color":"text-emerald-400","bg_color":"bg-emerald-500/10 border-emerald-500/30","title":"Multi-Rekening & Kado Fisik","desc":"Tampilkan rekening BCA, Mandiri, BRI, QRIS, e-wallet dengan tombol salin 1-klik, serta alamat lengkap untuk pengiriman kado fisik mempelai."},{"icon":"fa-brands fa-whatsapp","icon_color":"text-green-400","bg_color":"bg-green-500/10 border-green-500/30","title":"Generator Link WhatsApp","desc":"Generator otomatis untuk membuat link khusus per nama tamu secara satuan maupun batch (impor CSV). Kirim pesan WhatsApp personal 1-klik!"},{"icon":"fa-solid fa-envelope-open-text","icon_color":"text-purple-400","bg_color":"bg-purple-500/10 border-purple-500/30","title":"RSVP & Ucapan Real-Time","desc":"Konfirmasi kehadiran tamu (Hadir / Tidak Hadir) beserta jumlah pax dan ucapan doa yang langsung tampil secara live di guestbook."},{"icon":"fa-solid fa-images","icon_color":"text-sky-400","bg_color":"bg-sky-500/10 border-sky-500/30","title":"Galeri Foto Lightbox","desc":"Pamerkan foto prewedding terbaik dengan slider lightbox interaktif yang mendukung gesture geser (swipe) di layar HP dan love story timeline."},{"icon":"fa-solid fa-location-dot","icon_color":"text-orange-400","bg_color":"bg-orange-500/10 border-orange-500/30","title":"Petunjuk Maps & Kalender","desc":"Integrasi rute Google Maps akurat ke gedung/lokasi acara, hitung mundur hari H, dan tombol simpan ke Google/Apple Calendar (.ics)."},{"icon":"fa-solid fa-wand-magic-sparkles","icon_color":"text-pink-400","bg_color":"bg-pink-500/10 border-pink-500/30","title":"8 Efek Partikel Animasi","desc":"Sentuhan estetis dengan animasi kelopak bunga mawar berjatuhan, debu emas (stardust), kunang-kunang malam, salju, dan confetti."}]'::jsonb,
'[{"initials":"RD","names":"Rizky & Dinda","location":"Bandung • Paket Gold","message":"Bagus banget undangannya! Teman-teman pada muji tema Royal Gold-nya mewah banget. Musik YouTube-nya juga langsung jalan lancar waktu dibuka. Worth it banget!","rating":5},{"initials":"FA","names":"Fajar & Anisa","location":"Jakarta • Paket Gold","message":"Fitur generator link WhatsApp batch bener-bener penyelamat! Kirim ke 300+ tamu kantor cuma hitungan menit langsung ada nama masing-masing di undangan. Sangat recommended!","rating":5},{"initials":"DM","names":"Dimas & Maya","location":"Surabaya • Paket Platinum","message":"Ambil Paket Platinum terima beres, adminnya ramah dan fast response banget. Revisi cepat selesai dan ada kartu buat kirim kado fisik juga. Sukses terus!","rating":5}]'::jsonb,
'[{"question":"Berapa lama proses pembuatan undangan digital?","answer":"Proses pengerjaan kilat hanya <strong>1x24 jam</strong> setelah data lengkap (nama mempelai, tanggal/lokasi acara, foto, dan lagu) kami terima."},{"question":"Apakah bisa memakai lagu pilihan sendiri dari YouTube?","answer":"<strong>Bisa banget!</strong> Anda cukup memberikan link video YouTube apapun yang diinginkan, dan sistem kami akan memutarnya secara otomatis saat tamu membuka surat undangan. Anda juga bisa mengunggah file MP3 sendiri."},{"question":"Apakah ada batasan jumlah tamu yang bisa dikirimkan link?","answer":"<strong>Tidak ada batasan (Unlimited)!</strong> Anda bebas menyebarkan link undangan ke ratusan hingga ribuan tamu sekaligus tanpa dikenakan biaya tambahan per tamu."},{"question":"Apakah bisa revisi jika ada perubahan jadwal atau lokasi?","answer":"Bisa! Kami memberikan fasilitas revisi (bebas revisi pada Paket Platinum dan hingga 3x pada Paket Gold) untuk memastikan seluruh detail pernikahan Anda sempurna."},{"question":"Apa yang terjadi jika masa aktif undangan (3 bulan) telah habis?","answer":"Setelah masa aktif habis, link undangan akan dialihkan ke halaman penutupan elegan yang menyampaikan terima kasih atas doa restu tamu. Data tamu dan ucapan Anda tetap tersimpan rapi. Anda juga bisa memperpanjang masa aktif kapan saja."}]'::jsonb,
NOW(), NOW());

-- --------------------------------------------------------
-- 7. TABEL: testimonials (Ulasan & Testimoni Klien)
-- --------------------------------------------------------
DROP TABLE IF EXISTS "testimonials" CASCADE;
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
-- 9. TABEL: password_reset_tokens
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
SELECT setval(pg_get_serial_sequence('pricing_packages', 'id'), coalesce(max(id), 1)) FROM "pricing_packages";
SELECT setval(pg_get_serial_sequence('promo_settings', 'id'), coalesce(max(id), 1)) FROM "promo_settings";
SELECT setval(pg_get_serial_sequence('testimonials', 'id'), coalesce(max(id), 1)) FROM "testimonials";
