-- Jalankan SEKALI di phpMyAdmin (tab SQL) jika database sudah terlanjur diimpor sebelumnya.
-- Menambah kolom foto untuk setiap area venue.
ALTER TABLE `venue_areas` ADD COLUMN `photo_path` varchar(255) NULL DEFAULT NULL AFTER `illustration_kind`;
