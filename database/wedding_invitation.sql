-- ====================================================================
-- DATABASE SQL SCHEMA & DUMP: WEDDING INVITATION SYSTEM
-- Kompatibel dengan MySQL 5.7+ / MySQL 8.0+ / MariaDB / Laragon HeidiSQL
-- ====================================================================

SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

-- --------------------------------------------------------
-- 1. TABEL: users (Pengguna / Administrator Admin Panel)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert Akun Administrator Default
-- Email: admin@wedding.com
-- Password: password (Bcrypt Hash: $2y$12$e/aX95d1hKkQZ/Z5V0d8pOP3o30.yQ1H6pQ8vM2X6qP4bS2lH8J6W)
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin@wedding.com', NOW(), '$2y$10$gAnPkfCK9m73uC484geJcOsoTPrdO1r/dMj7OvQLCqHSGxqekpOw.', NULL, NOW(), NOW());


-- --------------------------------------------------------
-- 2. TABEL: event_settings (Pengaturan Informasi Acara & Desain Studio)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `event_settings`;
CREATE TABLE `event_settings` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  
  -- Mempelai Pria (Groom)
  `groom_name` varchar(255) NOT NULL DEFAULT 'Rizky Pratama, M.Kom',
  `groom_nickname` varchar(100) NOT NULL DEFAULT 'Rizky',
  `groom_child_order` varchar(100) DEFAULT 'Putra kedua dari',
  `groom_parents` varchar(255) NOT NULL DEFAULT 'Bpk. Bambang Sudrajat & Ibu Ratna Sari',
  
  -- Mempelai Wanita (Bride)
  `bride_name` varchar(255) NOT NULL DEFAULT 'Adinda Larasati, S.Ds',
  `bride_nickname` varchar(100) NOT NULL DEFAULT 'Dinda',
  `bride_child_order` varchar(100) DEFAULT 'Putri pertama dari',
  `bride_parents` varchar(255) NOT NULL DEFAULT 'Bpk. Hendra Wijaya & Ibu Siti Fatimah',
  
  -- Tanggal & Kutipan
  `wedding_date` date NOT NULL DEFAULT '2026-11-20',
  `quote` text DEFAULT 'Dan di antara tanda-tanda kekuasaan-Nya ialah Dia menciptakan untukmu pasangan-pasangan dari jenismu sendiri, supaya kamu merasa tenteram kepadanya, dan dijadikan-Nya di antaramu rasa kasih dan sayang.',
  `quote_source` varchar(255) DEFAULT 'QS. Ar-Rum: 21',
  
  -- Sesi Akad
  `akad_title` varchar(255) NOT NULL DEFAULT 'Akad Nikah',
  `akad_date` date NOT NULL DEFAULT '2026-11-20',
  `akad_time` varchar(100) NOT NULL DEFAULT '08:00 - 10:00 WIB',
  `akad_location` varchar(255) NOT NULL DEFAULT 'The Grand Ballroom Pavilion',
  `akad_address` text NOT NULL DEFAULT 'Jl. Ir. H. Juanda No. 128, Dago, Kota Bandung, Jawa Barat',
  
  -- Sesi Resepsi
  `reception_title` varchar(255) NOT NULL DEFAULT 'Resepsi Pernikahan',
  `reception_date` date NOT NULL DEFAULT '2026-11-20',
  `reception_time` varchar(100) NOT NULL DEFAULT '11:00 - 14:00 WIB',
  `reception_location` varchar(255) NOT NULL DEFAULT 'The Grand Ballroom Pavilion',
  `reception_address` text NOT NULL DEFAULT 'Jl. Ir. H. Juanda No. 128, Dago, Kota Bandung, Jawa Barat',
  `maps_url` varchar(500) DEFAULT 'https://maps.google.com',
  
  -- Amplop Digital
  `bank_name` varchar(100) NOT NULL DEFAULT 'BCA',
  `bank_account` varchar(100) NOT NULL DEFAULT '8420194829',
  `bank_holder` varchar(255) NOT NULL DEFAULT 'Adinda Larasati',
  `secondary_bank_name` varchar(100) DEFAULT NULL,
  `secondary_bank_account` varchar(100) DEFAULT NULL,
  `secondary_bank_holder` varchar(255) DEFAULT NULL,
  
  -- Tema, Efek & Media
  `theme` varchar(50) NOT NULL DEFAULT 'gold',
  `animation_effect` varchar(50) NOT NULL DEFAULT 'petals',
  `particle_density` int(11) NOT NULL DEFAULT 35,
  `cover_photo_url` text DEFAULT 'https://images.unsplash.com/photo-1583939003579-730e3918a45a?w=600&auto=format&fit=crop&q=80',
  `cover_overlay` int(11) NOT NULL DEFAULT 50,
  `music_url` text DEFAULT NULL,
  `gallery_photos` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
  
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert Pengaturan Default
INSERT INTO `event_settings` (
  `id`, `groom_name`, `groom_nickname`, `groom_child_order`, `groom_parents`,
  `bride_name`, `bride_nickname`, `bride_child_order`, `bride_parents`,
  `wedding_date`, `quote`, `quote_source`,
  `akad_title`, `akad_date`, `akad_time`, `akad_location`, `akad_address`,
  `reception_title`, `reception_date`, `reception_time`, `reception_location`, `reception_address`, `maps_url`,
  `bank_name`, `bank_account`, `bank_holder`,
  `theme`, `animation_effect`, `particle_density`, `cover_photo_url`, `cover_overlay`, `music_url`, `gallery_photos`,
  `created_at`, `updated_at`
) VALUES (
  1,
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
  '[{\"url\":\"https://images.unsplash.com/photo-1519741497674-611481863552?w=600&auto=format&fit=crop&q=80\",\"caption\":\"Upacara Janji Suci\"},{\"url\":\"https://images.unsplash.com/photo-1511285560929-80b456fea0bc?w=600&auto=format&fit=crop&q=80\",\"caption\":\"Cincin & Doa Bersama\"},{\"url\":\"https://images.unsplash.com/photo-1583939003579-730e3918a45a?w=600&auto=format&fit=crop&q=80\",\"caption\":\"Senyuman Bahagia\"},{\"url\":\"https://images.unsplash.com/photo-1520854221256-17451cc331bf?w=600&auto=format&fit=crop&q=80\",\"caption\":\"Kisah Menuju Selamanya\"}]',
  NOW(), NOW()
);


-- --------------------------------------------------------
-- 3. TABEL: guests (Tamu Undangan & Konfirmasi RSVP)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `guests`;
CREATE TABLE `guests` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `group` varchar(50) NOT NULL DEFAULT 'Umum',
  `pax` int(11) NOT NULL DEFAULT 1,
  `status` enum('pending','attending','declined') NOT NULL DEFAULT 'pending',
  `actual_pax` int(11) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `is_invited` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `guests_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert Tamu Contoh
INSERT INTO `guests` (`id`, `name`, `slug`, `phone`, `group`, `pax`, `status`, `actual_pax`, `notes`, `is_invited`, `created_at`, `updated_at`) VALUES
(1, 'Bpk. Ahmad Dahlan & Keluarga', 'bpk-ahmad-dahlan-keluarga', '081234567890', 'VIP', 2, 'attending', 2, 'Tamu kehormatan keluarga besar', 1, NOW(), NOW()),
(2, 'Siti Nurhaliza & Partner', 'siti-nurhaliza-partner', '081987654321', 'Sahabat', 2, 'attending', 2, 'Teman kuliah S1', 1, NOW(), NOW()),
(3, 'Budi Santoso', 'budi-santoso', '085712345678', 'Teman Kantor', 1, 'pending', NULL, 'Rekan satu tim divisi IT', 1, NOW(), NOW()),
(4, 'dr. Hendra Wijaya, Sp.A', 'dr-hendra-wijaya-spa', '081345678901', 'VIP', 2, 'attending', 2, 'Kolega orang tua', 1, NOW(), NOW()),
(5, 'Rian Pratama', 'rian-pratama', '087812345678', 'Teman Dekat', 1, 'declined', 0, 'Sedang dinas luar kota', 1, NOW(), NOW());


-- --------------------------------------------------------
-- 4. TABEL: wishes (Ucapan & Doa Restu Tamu)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `wishes`;
CREATE TABLE `wishes` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `guest_name` varchar(255) NOT NULL,
  `relationship` varchar(100) DEFAULT NULL,
  `message` text NOT NULL,
  `is_approved` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert Ucapan Contoh
INSERT INTO `wishes` (`id`, `guest_name`, `relationship`, `message`, `is_approved`, `created_at`, `updated_at`) VALUES
(1, 'Siti Nurhaliza', 'Sahabat', 'Selamat menempuh hidup baru Dinda & Rizky! Semoga menjadi keluarga yang sakinah mawaddah warahmah, langgeng sampai surga. Aamiin!', 1, NOW(), NOW()),
(2, 'Bpk. Ahmad Dahlan', 'Keluarga', 'Barakallahu lakuma wa baraka alaikuma wa jama\'a bainakuma fii khair. Selamat berbahagia kedua mempelai.', 1, NOW(), NOW()),
(3, 'Budi Santoso', 'Teman Kantor', 'Happy wedding Rizky & Dinda! Akhirnya berlabuh ke pelaminan. Lancar sampai hari H dan bahagia selalu bersama.', 1, NOW(), NOW());


-- --------------------------------------------------------
-- 5. TABEL: sessions (Sesi Login Pengguna)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- --------------------------------------------------------
-- 6. TABEL: password_reset_tokens
-- --------------------------------------------------------
DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
