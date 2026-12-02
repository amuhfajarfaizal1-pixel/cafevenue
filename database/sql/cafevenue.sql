-- ============================================================
-- CafeVenue — Database SQL untuk InfinityFree (MySQL/MariaDB)
-- Pilih database kosong yang dibuat dari Client Area sebelum mengimpor file ini.
-- File ini tidak membuat atau menghapus database/tabel yang sudah ada.
-- ============================================================

SET FOREIGN_KEY_CHECKS = 0;


CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` varchar(30) NOT NULL DEFAULT 'organizer',
  `organization_name` varchar(255) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_index` (`role`),
  KEY `users_is_active_index` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `payload` longtext NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `master_categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `master_categories_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `master_area_types` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `master_area_types_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `master_facilities` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `master_facilities_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cafes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `owner_id` bigint unsigned NOT NULL,
  `category_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `branch_name` varchar(255) DEFAULT NULL,
  `district` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `distance_km` decimal(5,2) NOT NULL DEFAULT '1.00',
  `phone` varchar(30) NOT NULL,
  `bank_name` varchar(255) DEFAULT NULL,
  `bank_account_number` varchar(255) DEFAULT NULL,
  `bank_account_holder` varchar(255) DEFAULT NULL,
  `operating_hours` varchar(255) NOT NULL DEFAULT '09.00–22.00',
  `venue_rules` text,
  `refund_policy` text,
  `description` text,
  `cover_theme` tinyint unsigned NOT NULL DEFAULT '0',
  `photo_path` varchar(255) DEFAULT NULL,
  `verification_status` varchar(30) NOT NULL DEFAULT 'pending',
  `verification_note` text,
  `verified_at` timestamp NULL DEFAULT NULL,
  `verified_by` bigint unsigned DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cafes_verification_status_index` (`verification_status`),
  KEY `cafes_is_active_index` (`is_active`),
  CONSTRAINT `cafes_owner_id_foreign` FOREIGN KEY (`owner_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `cafes_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `master_categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `cafes_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `venue_areas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cafe_id` bigint unsigned NOT NULL,
  `area_type_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `capacity` int unsigned NOT NULL,
  `base_price` bigint unsigned NOT NULL,
  `cooperation_scheme` varchar(40) NOT NULL DEFAULT 'sewa',
  `cooperation_label` varchar(255) NOT NULL DEFAULT 'Sewa',
  `minimum_spend` bigint unsigned NOT NULL DEFAULT '0',
  `dp_percentage` tinyint unsigned NOT NULL DEFAULT '30',
  `dp_deadline_hours` int unsigned NOT NULL DEFAULT '48',
  `operating_hours` varchar(255) DEFAULT NULL,
  `facilities` json DEFAULT NULL,
  `illustration_kind` tinyint unsigned NOT NULL DEFAULT '0',
  `photo_path` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `venue_areas_is_active_index` (`is_active`),
  CONSTRAINT `venue_areas_cafe_id_foreign` FOREIGN KEY (`cafe_id`) REFERENCES `cafes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `venue_areas_area_type_id_foreign` FOREIGN KEY (`area_type_id`) REFERENCES `master_area_types` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cafe_menus` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cafe_id` bigint unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` varchar(50) NOT NULL DEFAULT 'Makanan & Minuman',
  `price` bigint unsigned NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `is_available` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `cafe_menus_cafe_id_foreign` FOREIGN KEY (`cafe_id`) REFERENCES `cafes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `area_blocks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `venue_area_id` bigint unsigned NOT NULL,
  `blocked_date` date NOT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `area_blocks_blocked_date_index` (`blocked_date`),
  CONSTRAINT `area_blocks_venue_area_id_foreign` FOREIGN KEY (`venue_area_id`) REFERENCES `venue_areas` (`id`) ON DELETE CASCADE,
  CONSTRAINT `area_blocks_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `bookings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `booking_code` varchar(40) NOT NULL,
  `venue_area_id` bigint unsigned NOT NULL,
  `organizer_id` bigint unsigned NOT NULL,
  `organizer_name` varchar(255) NOT NULL,
  `event_name` varchar(255) NOT NULL,
  `event_type` varchar(40) NOT NULL,
  `event_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `estimated_participants` int unsigned NOT NULL,
  `needed_facilities` text,
  `notes` text,
  `total_amount` bigint unsigned NOT NULL,
  `dp_amount` bigint unsigned NOT NULL,
  `dp_deadline` datetime DEFAULT NULL,
  `status` varchar(40) NOT NULL DEFAULT 'menunggu_persetujuan',
  `payment_status` varchar(40) NOT NULL DEFAULT 'belum_bayar',
  `rejection_reason` text,
  `cancellation_reason` text,
  `cancelled_at` datetime DEFAULT NULL,
  `refund_status` varchar(30) DEFAULT NULL,
  `refund_amount` bigint unsigned NOT NULL DEFAULT '0',
  `refund_note` text,
  `refund_proof_path` varchar(255) DEFAULT NULL,
  `refunded_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `bookings_booking_code_unique` (`booking_code`),
  KEY `bookings_event_date_index` (`event_date`),
  KEY `bookings_status_index` (`status`),
  KEY `bookings_payment_status_index` (`payment_status`),
  CONSTRAINT `bookings_venue_area_id_foreign` FOREIGN KEY (`venue_area_id`) REFERENCES `venue_areas` (`id`) ON DELETE CASCADE,
  CONSTRAINT `bookings_organizer_id_foreign` FOREIGN KEY (`organizer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `booking_payments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` bigint unsigned NOT NULL,
  `amount` bigint unsigned NOT NULL,
  `sender_bank` varchar(255) DEFAULT NULL,
  `sender_name` varchar(255) DEFAULT NULL,
  `proof_path` varchar(255) NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'menunggu_verifikasi',
  `verification_note` text,
  `verified_by` bigint unsigned DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `booking_payments_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
  CONSTRAINT `booking_payments_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `reviews` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` bigint unsigned DEFAULT NULL,
  `venue_area_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `reviewer_name` varchar(255) NOT NULL,
  `rating` tinyint unsigned NOT NULL,
  `comment` text NOT NULL,
  `is_visible` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `reviews_is_visible_index` (`is_visible`),
  CONSTRAINT `reviews_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE SET NULL,
  CONSTRAINT `reviews_venue_area_id_foreign` FOREIGN KEY (`venue_area_id`) REFERENCES `venue_areas` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `venue_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `venue_area_id` bigint unsigned NOT NULL,
  `sender_id` bigint unsigned NOT NULL,
  `sender_name` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `reply` text,
  `replied_by` bigint unsigned DEFAULT NULL,
  `replied_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `venue_messages_venue_area_id_foreign` FOREIGN KEY (`venue_area_id`) REFERENCES `venue_areas` (`id`) ON DELETE CASCADE,
  CONSTRAINT `venue_messages_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `venue_messages_replied_by_foreign` FOREIGN KEY (`replied_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `proposal_templates` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `category` varchar(60) NOT NULL DEFAULT 'Umum',
  `description` varchar(255) DEFAULT NULL,
  `content` longtext NOT NULL,
  `file_name` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `proposal_templates_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `platform_reports` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `reporter_id` bigint unsigned NOT NULL,
  `booking_id` bigint unsigned DEFAULT NULL,
  `cafe_id` bigint unsigned DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'baru',
  `admin_note` text,
  `handled_by` bigint unsigned DEFAULT NULL,
  `handled_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `platform_reports_status_index` (`status`),
  CONSTRAINT `platform_reports_reporter_id_foreign` FOREIGN KEY (`reporter_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `platform_reports_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE SET NULL,
  CONSTRAINT `platform_reports_cafe_id_foreign` FOREIGN KEY (`cafe_id`) REFERENCES `cafes` (`id`) ON DELETE SET NULL,
  CONSTRAINT `platform_reports_handled_by_foreign` FOREIGN KEY (`handled_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `app_notifications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` varchar(30) NOT NULL DEFAULT 'info',
  `action_url` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `app_notifications_is_read_index` (`is_read`),
  CONSTRAINT `app_notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `audit_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `actor_id` bigint unsigned DEFAULT NULL,
  `actor_name` varchar(255) NOT NULL,
  `actor_role` varchar(30) NOT NULL,
  `action` varchar(80) NOT NULL,
  `target_type` varchar(80) NOT NULL,
  `target_id` bigint unsigned DEFAULT NULL,
  `description` text NOT NULL,
  `metadata` json DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `audit_logs_action_index` (`action`),
  CONSTRAINT `audit_logs_actor_id_foreign` FOREIGN KEY (`actor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_index` (`connection`,`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`migration`, `batch`) VALUES
('0001_01_01_000000_create_users_table', 1),
('0001_01_01_000001_create_cache_table', 1),
('0001_01_01_000002_create_jobs_table', 1),
('2026_01_01_000001_create_cafe_venue_tables', 1);

-- ============================================================
-- DATA AWAL (SEED DATA)
-- Password Admin: admin123 | Password User & Mitra Cafe: password
-- ============================================================

INSERT INTO `users` (`id`, `name`, `email`, `role`, `organization_name`, `phone`, `is_active`, `password`, `created_at`, `updated_at`) VALUES
(1, 'Administrator CafeVenue', 'admin@cafevenue.id', 'admin', 'CafeVenue Platform', '0811-0000-0001', 1, '$2y$10$Leg/HQtmXH3A1s6CTDUc5emtifTGOyLtd.9wEoKO7eK72TOfALIUi', NOW(), NOW()),
(2, 'Andi Fajri', 'himatik@pnup.ac.id', 'organizer', 'Himatik PNUP', '0812-1111-2222', 1, '$2y$10$PvMQMGLrzF6HXQqLg3B98uDS1qUTzz7ibbNHxCwbUfkmK6jl.d1aG', NOW(), NOW()),
(3, 'Ade Azila', 'ukmbahasa@pnup.ac.id', 'organizer', 'UKM Bahasa PNUP', '0812-3333-4444', 1, '$2y$10$PvMQMGLrzF6HXQqLg3B98uDS1qUTzz7ibbNHxCwbUfkmK6jl.d1aG', NOW(), NOW()),
(4, 'Pak Rahman', 'rahman@kopipelataran.id', 'cafe_owner', 'Kopi Pelataran Group', '0812-0000-1001', 1, '$2y$10$PvMQMGLrzF6HXQqLg3B98uDS1qUTzz7ibbNHxCwbUfkmK6jl.d1aG', NOW(), NOW()),
(5, 'Ibu Sari', 'sari@senjarooftop.id', 'cafe_owner', 'Senja Rooftop', '0812-0000-1003', 1, '$2y$10$PvMQMGLrzF6HXQqLg3B98uDS1qUTzz7ibbNHxCwbUfkmK6jl.d1aG', NOW(), NOW()),
(6, 'Fahrul Setiaji', 'fahrul@teraskopi.id', 'cafe_owner', 'Teras Kopi Baru', '0812-0000-1004', 1, '$2y$10$PvMQMGLrzF6HXQqLg3B98uDS1qUTzz7ibbNHxCwbUfkmK6jl.d1aG', NOW(), NOW());

INSERT INTO `master_categories` (`id`, `name`, `slug`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Coffee Shop', 'coffee-shop', 'Kedai kopi kasual untuk bazar dan diskusi', 1, NOW(), NOW()),
(2, 'Cafe Komunitas', 'cafe-komunitas', 'Cafe dengan ruang komunitas dan acara', 1, NOW(), NOW()),
(3, 'Cafe Rooftop', 'cafe-rooftop', 'Cafe bernuansa terbuka di lantai atas', 1, NOW(), NOW());

INSERT INTO `master_area_types` (`id`, `name`, `slug`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Indoor', 'indoor', 'Ruangan ber-AC di dalam cafe', 1, NOW(), NOW()),
(2, 'Outdoor / Halaman', 'outdoor', 'Area terbuka cocok untuk tenant bazar', 1, NOW(), NOW()),
(3, 'Rooftop', 'rooftop', 'Area lantai atas dengan pemandangan kota', 1, NOW(), NOW()),
(4, 'Private / Meeting Room', 'private-room', 'Ruang tertutup untuk seminar/workshop', 1, NOW(), NOW());

INSERT INTO `master_facilities` (`id`, `name`, `slug`, `icon`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Listrik', 'fac-1', 'check', 1, NOW(), NOW()),
(2, 'Wi-Fi', 'fac-2', 'check', 1, NOW(), NOW()),
(3, 'AC', 'fac-3', 'check', 1, NOW(), NOW()),
(4, 'Meja 15 unit', 'fac-4', 'check', 1, NOW(), NOW()),
(5, 'Proyektor', 'fac-5', 'check', 1, NOW(), NOW()),
(6, 'Sound System', 'fac-6', 'check', 1, NOW(), NOW()),
(7, 'Tenda', 'fac-7', 'check', 1, NOW(), NOW()),
(8, 'Parkir Luas', 'fac-8', 'check', 1, NOW(), NOW()),
(9, 'Toilet VIP', 'fac-9', 'check', 1, NOW(), NOW());

INSERT INTO `cafes` (`id`, `owner_id`, `category_id`, `name`, `branch_name`, `district`, `address`, `distance_km`, `phone`, `bank_name`, `bank_account_number`, `bank_account_holder`, `operating_hours`, `venue_rules`, `refund_policy`, `description`, `cover_theme`, `verification_status`, `verified_at`, `verified_by`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 4, 1, 'Kopi Pelataran', 'Tamalanrea', 'Tamalanrea', 'Jl. Perintis Kemerdekaan KM 10, Tamalanrea', 1.20, '0812-0000-1001', 'BCA', '1234567890', 'Rahman Kopi Pelataran', '09.00–22.00', 'Dilarang membawa makanan/minuman komersial dari luar tanpa izin.', 'Pembatalan H-7 atau lebih mendapat refund 50% DP.', 'Cafe strategis dekat kampus PNUP dengan area indoor nyaman dan halaman depan luas.', 0, 'verified', NOW(), 1, 1, NOW(), NOW()),
(2, 4, 2, 'Ruang Seduh', 'Panakkukang', 'Panakkukang', 'Jl. Boulevard No. 28, Panakkukang', 4.80, '0812-0000-1002', 'BRI', '0987654321001', 'Rahman Ruang Seduh', '08.00–23.00', 'Kapasitas sound maksimal 80 dB setelah pukul 21.00.', 'Reschedule gratis 1x maksimal H-5. Refund 50% DP jika batal H-7.', 'Cabang kedua Pak Rahman yang dilengkapi ruang komunitas berproyektor.', 1, 'verified', NOW(), 1, 1, NOW(), NOW()),
(3, 5, 3, 'Senja Rooftop', NULL, 'Rappocini', 'Jl. Hertasning Raya No. 88, Rappocini', 7.50, '0812-0000-1003', 'Mandiri', '1520009988776', 'Sari Senja Rooftop', '15.00–24.00', 'Wajib memenuhi minimum spend F&B untuk event > 80 orang.', 'DP hangus jika batal kurang dari H-7 kecuali force majeure.', 'Venue rooftop bernuansa senja untuk acara musik akustik dan pameran.', 2, 'verified', NOW(), 1, 1, NOW(), NOW()),
(4, 6, 1, 'Teras Kopi Baru', NULL, 'Tamalanrea', 'Jl. Tamalanrea Raya Blok B No. 4', 0.90, '0812-0000-1004', 'BSI', '7711223344', 'Fahrul Teras Kopi', '10.00–22.00', NULL, NULL, 'Cafe baru dekat gerbang kampus yang siap menerima bazar UMKM.', 3, 'pending', NULL, NULL, 1, NOW(), NOW());

INSERT INTO `venue_areas` (`id`, `cafe_id`, `area_type_id`, `name`, `capacity`, `base_price`, `cooperation_scheme`, `cooperation_label`, `minimum_spend`, `dp_percentage`, `dp_deadline_hours`, `operating_hours`, `facilities`, `illustration_kind`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Indoor Lantai 1', 60, 450000, 'sewa', 'Sewa tempat', 0, 30, 48, '09.00–22.00', '["Listrik", "Meja 15 unit", "Wi-Fi", "AC"]', 0, 1, NOW(), NOW()),
(2, 1, 2, 'Halaman Depan', 120, 200000, 'sewa_bagi_hasil', 'Sewa dasar + bagi hasil 10%', 0, 30, 48, '10.00–21.00', '["Listrik", "Tenda", "Parkir Luas"]', 1, 1, NOW(), NOW()),
(3, 2, 4, 'Ruang Komunitas', 80, 900000, 'sewa', 'Sewa', 0, 30, 48, '08.00–23.00', '["Listrik", "Proyektor", "Wi-Fi", "AC"]', 0, 1, NOW(), NOW()),
(4, 2, 2, 'Teras Santai', 40, 300000, 'sewa', 'Sewa', 0, 30, 48, '08.00–23.00', '["Listrik", "Wi-Fi"]', 3, 1, NOW(), NOW()),
(5, 3, 3, 'Rooftop Utama', 150, 1200000, 'sewa_minimum_spend', 'Sewa + minimum spend', 2000000, 30, 48, '15.00–24.00', '["Listrik", "Sound System", "Toilet VIP"]', 2, 1, NOW(), NOW()),
(6, 4, 2, 'Teras Utama', 50, 250000, 'bagi_hasil', 'Bagi hasil 10%', 0, 30, 48, '10.00–22.00', '["Listrik", "Meja 15 unit"]', 3, 1, NOW(), NOW());

INSERT INTO `cafe_menus` (`id`, `cafe_id`, `name`, `category`, `price`, `description`, `is_available`, `created_at`, `updated_at`) VALUES
(1, 1, 'Paket Bazar 30 Cup Kopi Susu', 'Paket Event', 450000, '30 cup kopi susu gula aren siap saji untuk panitia/tamu', 1, NOW(), NOW()),
(2, 1, 'Snack Box Rapat & Seminar', 'Snack Box', 18000, '2 kue tradisional + air mineral per kotak', 1, NOW(), NOW()),
(3, 2, 'Paket Coffee Break Komunitas', 'Paket Event', 750000, 'Teh, kopi tubruk, dan gorengan untuk 40 peserta', 1, NOW(), NOW()),
(4, 3, 'Paket Gathering Rooftop', 'Paket Event', 2000000, 'Paket F&B minimum spend untuk 50 orang', 1, NOW(), NOW());

INSERT INTO `bookings` (`id`, `booking_code`, `venue_area_id`, `organizer_id`, `organizer_name`, `event_name`, `event_type`, `event_date`, `start_time`, `end_time`, `estimated_participants`, `needed_facilities`, `total_amount`, `dp_amount`, `dp_deadline`, `status`, `payment_status`, `created_at`, `updated_at`) VALUES
(1, 'CV-DEMO-0001', 2, 2, 'Himatik PNUP', 'Campus Creative Market', 'Bazar', DATE_ADD(CURDATE(), INTERVAL 10 DAY), '10:00:00', '18:00:00', 100, 'Tenda bazar dan 4 terminal listrik', 200000, 60000, DATE_ADD(NOW(), INTERVAL 2 DAY), 'terkonfirmasi', 'dp_terverifikasi', NOW(), NOW()),
(2, 'CV-DEMO-0002', 1, 3, 'UKM Bahasa PNUP', 'English Market Day', 'Bazar', DATE_ADD(CURDATE(), INTERVAL 21 DAY), '09:00:00', '15:00:00', 50, '10 meja tenant dan proyektor', 450000, 135000, NULL, 'menunggu_persetujuan', 'belum_bayar', NOW(), NOW());

INSERT INTO `reviews` (`id`, `venue_area_id`, `user_id`, `reviewer_name`, `rating`, `comment`, `is_visible`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'PKK PNUP', 5, 'Listrik cukup dan pengelola cepat membalas.', 1, NOW(), NOW()),
(2, 1, 2, 'Himatik PNUP', 4, 'Nyaman untuk talkshow, agak sempit kalau tenant lebih dari 15.', 1, NOW(), NOW()),
(3, 2, 2, 'Himpunan Elektro', 5, 'Halaman luas, skema bagi hasilnya sangat masuk akal.', 1, NOW(), NOW()),
(4, 5, 3, 'UKM E-sport', 4, 'Suasana rooftop keren untuk malam puncak acara.', 1, NOW(), NOW());

INSERT INTO `venue_messages` (`id`, `venue_area_id`, `sender_id`, `sender_name`, `message`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 'UKM Bahasa PNUP', 'Apakah diperbolehkan membawa stand banner tambahan di area pintu masuk?', NOW(), NOW());

INSERT INTO `proposal_templates` (`id`, `title`, `category`, `description`, `content`, `is_active`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'Templat Proposal Kerja Sama Bazar Cafe', 'Proposal Bazar', 'Kerangka lengkap proposal kerja sama penyewaan atau bagi hasil bazar organisasi mahasiswa.', 'PROPOSAL KERJA SAMA KEGIATAN BAZAR\n\n1. LATAR BELAKANG\n[Isi nama organisasi dan tujuan kegiatan]\n\n2. NAMA & TEMA KEGIATAN\nNama Acara: ...\nTanggal & Jam: ...\nEstimasi Peserta: ...\n\n3. PENAWARAN KERJA SAMA VENUE\nSkema: Sewa / Bagi Hasil / Minimum Spend', 1, 1, NOW(), NOW()),
(2, 'Templat Surat Permohonan Peminjaman / Sewa Tempat', 'Surat Resmi', 'Surat pengantar resmi panitia acara ke pengelola cafe.', 'Nomor: .../PAN-BAZAR/...\nPerihal: Permohonan Kerja Sama Venue Acara\n\nKepada Yth. Pengelola Cafe [Nama Cafe]\nDengan hormat, kami bermaksud mengajukan booking area...', 1, 1, NOW(), NOW());

SET FOREIGN_KEY_CHECKS = 1;
