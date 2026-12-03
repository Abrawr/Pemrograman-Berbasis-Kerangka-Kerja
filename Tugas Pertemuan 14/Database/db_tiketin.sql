-- Basis Data MySQL / MariaDB untuk Aplikasi TIKETIN
-- Pemrograman Berbasis Kerangka Kerja (PBKK C) - Tugas Pertemuan 14
-- Abrar Maulana (5025241125)

CREATE DATABASE IF NOT EXISTS `db_tiketin`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `db_tiketin`;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `tickets`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `ticket_types`;
DROP TABLE IF EXISTS `events`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` VARCHAR(20) NOT NULL DEFAULT 'customer',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `events` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organizer_id` INT UNSIGNED NOT NULL,
  `title` VARCHAR(160) NOT NULL,
  `slug` VARCHAR(180) NOT NULL,
  `category` VARCHAR(60) NOT NULL,
  `city` VARCHAR(80) NOT NULL,
  `venue` VARCHAR(160) NOT NULL,
  `event_date` DATETIME NOT NULL,
  `banner_path` VARCHAR(255) NOT NULL,
  `description` TEXT NOT NULL,
  `status` VARCHAR(20) NOT NULL DEFAULT 'published',
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_events_slug` (`slug`),
  KEY `idx_events_status_date` (`status`, `event_date`),
  CONSTRAINT `fk_events_organizer` FOREIGN KEY (`organizer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `ticket_types` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `event_id` INT UNSIGNED NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `price` INT UNSIGNED NOT NULL,
  `quota` INT UNSIGNED NOT NULL,
  `sold_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_ticket_types_event` (`event_id`),
  CONSTRAINT `fk_ticket_types_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `orders` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_code` VARCHAR(40) NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `event_id` INT UNSIGNED NOT NULL,
  `ticket_type_id` INT UNSIGNED NOT NULL,
  `quantity` INT UNSIGNED NOT NULL,
  `total_amount` INT UNSIGNED NOT NULL,
  `payment_method` VARCHAR(50) NOT NULL DEFAULT 'QRIS',
  `status` VARCHAR(20) NOT NULL DEFAULT 'pending',
  `paid_at` DATETIME NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_orders_code` (`order_code`),
  KEY `idx_orders_user` (`user_id`),
  CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT,
  CONSTRAINT `fk_orders_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT,
  CONSTRAINT `fk_orders_ticket_type` FOREIGN KEY (`ticket_type_id`) REFERENCES `ticket_types` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tickets` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` INT UNSIGNED NOT NULL,
  `event_id` INT UNSIGNED NOT NULL,
  `ticket_code` VARCHAR(50) NOT NULL,
  `holder_name` VARCHAR(120) NOT NULL,
  `status` VARCHAR(20) NOT NULL DEFAULT 'valid',
  `checked_in_at` DATETIME NULL,
  `checked_in_by` INT UNSIGNED NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_tickets_code` (`ticket_code`),
  KEY `idx_tickets_order` (`order_id`),
  CONSTRAINT `fk_tickets_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_tickets_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT,
  CONSTRAINT `fk_tickets_officer` FOREIGN KEY (`checked_in_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Abrar Admin', 'admin@tiketin.test', '$2y$12$Vlk/Yqk81HL.2aa.vKlLbO3ZmnasvH377MZo96t.uDK6QA8/LPSdS', 'admin', 1, '2026-12-03 15:00:00', '2026-12-03 15:00:00'),
(2, 'Nadia Organizer', 'organizer@tiketin.test', '$2y$12$J58TfngLLUVdXO4XQNYRQ.DA/Er.5OVIVmQzDVoI7WmJkqbOOMfwS', 'organizer', 1, '2026-12-03 15:00:00', '2026-12-03 15:00:00'),
(3, 'Bagas Petugas Gate', 'officer@tiketin.test', '$2y$12$EtuA7Pi2ICFI2/KlVPSITOZheEG.2xa6vix3s.dz61QS98aJxiFWO', 'officer', 1, '2026-12-03 15:00:00', '2026-12-03 15:00:00'),
(4, 'Raka Customer', 'customer@tiketin.test', '$2y$12$9Sh47nWxr6u1h9JNIlX2X.dTRniJ8lYduw3LUZnHkSDmMsv9Ff4UC', 'customer', 1, '2026-12-03 15:00:00', '2026-12-03 15:00:00');

INSERT INTO `events` (`id`, `organizer_id`, `title`, `slug`, `category`, `city`, `venue`, `event_date`, `banner_path`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 'ITS DevSummit 2027: Full-Stack & AI Frameworks', 'its-devsummit-2027', 'Konferensi', 'Surabaya', 'Graha Sepuluh Nopember ITS', '2027-02-14 09:00:00', 'assets/images/events/devsummit.svg', 'Konferensi rekayasa perangkat lunak tahunan dengan sesi arsitektur PHP modern, Laravel, CodeIgniter 4, sistem terdistribusi, dan uji beban aplikasi web.', 'published', '2026-12-03 15:00:00', '2026-12-03 15:00:00'),
(2, 2, 'Senandung Pesisir Music Fest', 'senandung-pesisir-fest', 'Konser', 'Surabaya', 'Kenjeran Amphitheater Park', '2027-03-06 18:30:00', 'assets/images/events/music-fest.svg', 'Festival musik tepi pantai menampilkan dua panggung utama dengan tata suara spasial, instalasi cahaya, dan zona kuliner lokal.', 'published', '2026-12-03 15:00:00', '2026-12-03 15:00:00'),
(3, 2, 'Surabaya Cloud & Security Workshop', 'surabaya-cloud-security-workshop', 'Seminar', 'Surabaya', 'Tower 2 Lt. 6 Kampus Sukolilo', '2027-01-25 13:00:00', 'assets/images/events/cloud-security.svg', 'Lokakarya intensif pengamanan aplikasi web, perlindungan CSRF/XSS, manajemen sesi berbasis peran, dan audit kuota transaksi.', 'published', '2026-12-03 15:00:00', '2026-12-03 15:00:00'),
(4, 2, 'Nusantara Night Run 10K', 'nusantara-night-run-10k', 'Olahraga', 'Malang', 'Simpang Balapan Boulevard', '2027-04-10 19:00:00', 'assets/images/events/night-run.svg', 'Lari malam 10 kilometer dengan penanda reflektif di sepanjang lintasan kota, lengkap dengan medali penamat dan paket hidrasi.', 'published', '2026-12-03 15:00:00', '2026-12-03 15:00:00'),
(5, 2, 'Java Design & Product Expo', 'java-design-product-expo', 'Festival', 'Bandung', 'Sabuga Convention Hall', '2027-05-02 10:00:00', 'assets/images/events/design-expo.svg', 'Pameran desain antarmuka, sistem desain digital, dan diskusi panel bersama desainer produk dari berbagai perusahaan teknologi.', 'published', '2026-12-03 15:00:00', '2026-12-03 15:00:00'),
(6, 2, 'Jakarta Indie Game Showcase', 'jakarta-indie-game-showcase', 'Festival', 'Jakarta', 'M Bloc Creative Space', '2027-05-18 11:00:00', 'assets/images/events/game-showcase.svg', 'Etalase gim independen Nusantara dengan stan uji coba langsung, sesi bedah arsitektur server multipemain, dan lokakarya grafis.', 'published', '2026-12-03 15:00:00', '2026-12-03 15:00:00');

INSERT INTO `ticket_types` (`id`, `event_id`, `name`, `price`, `quota`, `sold_count`, `created_at`, `updated_at`) VALUES
(1, 1, 'Mahasiswa / Reguler', 125000, 200, 2, '2026-12-03 15:00:00', '2026-12-03 15:00:00'),
(2, 1, 'Pro Pass + Workshop', 350000, 60, 0, '2026-12-03 15:00:00', '2026-12-03 15:00:00'),
(3, 2, 'Festival Standing', 275000, 500, 1, '2026-12-03 15:00:00', '2026-12-03 15:00:00'),
(4, 2, 'VIP Tribun', 650000, 120, 0, '2026-12-03 15:00:00', '2026-12-03 15:00:00'),
(5, 3, 'Peserta Umum', 95000, 100, 0, '2026-12-03 15:00:00', '2026-12-03 15:00:00'),
(6, 3, 'Tim Engineering (3)', 240000, 30, 0, '2026-12-03 15:00:00', '2026-12-03 15:00:00'),
(7, 4, 'Starter Pack 10K', 185000, 350, 0, '2026-12-03 15:00:00', '2026-12-03 15:00:00'),
(8, 4, 'VIP Runner Lounge', 320000, 80, 0, '2026-12-03 15:00:00', '2026-12-03 15:00:00'),
(9, 5, 'Day Pass', 150000, 250, 0, '2026-12-03 15:00:00', '2026-12-03 15:00:00'),
(10, 5, 'Design Studio Pass', 420000, 75, 0, '2026-12-03 15:00:00', '2026-12-03 15:00:00'),
(11, 6, 'Playtester Pass', 85000, 300, 0, '2026-12-03 15:00:00', '2026-12-03 15:00:00'),
(12, 6, 'Creator Circle', 210000, 90, 0, '2026-12-03 15:00:00', '2026-12-03 15:00:00');

INSERT INTO `orders` (`id`, `order_code`, `user_id`, `event_id`, `ticket_type_id`, `quantity`, `total_amount`, `payment_method`, `status`, `paid_at`, `created_at`, `updated_at`) VALUES
(1, 'ORD-20261203-1001', 4, 1, 1, 2, 250000, 'QRIS', 'paid', '2026-12-03 15:00:00', '2026-12-03 15:00:00', '2026-12-03 15:00:00'),
(2, 'ORD-20261203-1002', 4, 2, 3, 1, 275000, 'VA BCA', 'paid', '2026-12-03 15:00:00', '2026-12-03 15:00:00', '2026-12-03 15:00:00');

INSERT INTO `tickets` (`id`, `order_id`, `event_id`, `ticket_code`, `holder_name`, `status`, `checked_in_at`, `checked_in_by`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'TKT-20261203-0001', 'Raka Customer #1', 'valid', NULL, NULL, '2026-12-03 15:00:00', '2026-12-03 15:00:00'),
(2, 1, 1, 'TKT-20261203-0002', 'Raka Customer #2', 'valid', NULL, NULL, '2026-12-03 15:00:00', '2026-12-03 15:00:00'),
(3, 2, 2, 'TKT-20261203-0003', 'Raka Customer #1', 'used', '2026-12-03 15:00:00', 3, '2026-12-03 15:00:00', '2026-12-03 15:00:00');
