-- ============================================================================
-- EDUCTIVE: Database Schema (MySQL 8.0+ / MariaDB 10.6+ / SQLyog Compatible)
-- Aplikasi Web Edukasi & Permainan Anak Perhotelan Kota Pontianak
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `eductive_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `eductive_db`;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- 1. Profil ringan tamu anak (tanpa data sensitif PMS)
CREATE TABLE IF NOT EXISTS `child_profiles` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `profile_token` VARCHAR(64) NOT NULL,
  `nickname` VARCHAR(60) NOT NULL,
  `age_group` ENUM('6-8', '9-12') NOT NULL DEFAULT '6-8',
  `total_points` INT UNSIGNED NOT NULL DEFAULT 0,
  `last_active_at` DATETIME NULL DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_child_profiles_token` (`profile_token`),
  KEY `idx_child_profiles_points` (`total_points`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 2. Katalog item pixel art untuk kustomisasi karakter chibi
CREATE TABLE IF NOT EXISTS `avatar_items` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category` ENUM('hat', 'shirt', 'pants', 'shoes') NOT NULL,
  `item_code` VARCHAR(50) NOT NULL,
  `name` VARCHAR(80) NOT NULL,
  `sprite_path` VARCHAR(255) NOT NULL,
  `preview_path` VARCHAR(255) NULL DEFAULT NULL,
  `color_hex` VARCHAR(16) NULL DEFAULT NULL,
  `is_default` TINYINT(1) NOT NULL DEFAULT 0,
  `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_avatar_items_code` (`item_code`),
  KEY `idx_avatar_items_category` (`category`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 3. Konfigurasi karakter chibi yang tersimpan untuk setiap anak
CREATE TABLE IF NOT EXISTS `child_avatar_configs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `child_id` BIGINT UNSIGNED NOT NULL,
  `hat_item_id` INT UNSIGNED NULL DEFAULT NULL,
  `shirt_item_id` INT UNSIGNED NULL DEFAULT NULL,
  `pants_item_id` INT UNSIGNED NULL DEFAULT NULL,
  `shoes_item_id` INT UNSIGNED NULL DEFAULT NULL,
  `skin_tone` VARCHAR(16) NOT NULL DEFAULT '#FFD4B2',
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_child_avatar_child` (`child_id`),
  CONSTRAINT `fk_avatar_child` FOREIGN KEY (`child_id`) REFERENCES `child_profiles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_avatar_hat` FOREIGN KEY (`hat_item_id`) REFERENCES `avatar_items` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_avatar_shirt` FOREIGN KEY (`shirt_item_id`) REFERENCES `avatar_items` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_avatar_pants` FOREIGN KEY (`pants_item_id`) REFERENCES `avatar_items` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_avatar_shoes` FOREIGN KEY (`shoes_item_id`) REFERENCES `avatar_items` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 4. Informasi & jadwal kegiatan anak (Kids Club Hotel Pontianak)
CREATE TABLE IF NOT EXISTS `hotel_activities` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(120) NOT NULL,
  `summary` TEXT NOT NULL,
  `rules_text` TEXT NULL,
  `schedule_day` VARCHAR(60) NOT NULL DEFAULT 'Setiap Hari',
  `schedule_time` VARCHAR(50) NOT NULL,
  `location` VARCHAR(100) NOT NULL,
  `age_range` VARCHAR(30) NOT NULL DEFAULT '6-12 Tahun',
  `image_path` VARCHAR(255) NULL DEFAULT NULL,
  `audio_path` VARCHAR(255) NULL DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_hotel_activities_active` (`is_active`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 5. Template gambar untuk mini-game mewarnai & puzzle
CREATE TABLE IF NOT EXISTS `creative_templates` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `game_mode` ENUM('coloring', 'puzzle') NOT NULL,
  `title` VARCHAR(100) NOT NULL,
  `theme` VARCHAR(80) NOT NULL DEFAULT 'Perhotelan Pontianak',
  `asset_path` VARCHAR(255) NOT NULL,
  `grid_size` TINYINT UNSIGNED NULL DEFAULT 3,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_creative_templates_mode` (`game_mode`, `is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 6. Bank soal kuis edukasi (3 tingkat kesulitan)
CREATE TABLE IF NOT EXISTS `quiz_questions` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `difficulty` ENUM('easy', 'medium', 'hard') NOT NULL DEFAULT 'easy',
  `question_text` TEXT NOT NULL,
  `audio_path` VARCHAR(255) NULL DEFAULT NULL,
  `option_a` VARCHAR(200) NOT NULL,
  `option_b` VARCHAR(200) NOT NULL,
  `option_c` VARCHAR(200) NOT NULL,
  `option_d` VARCHAR(200) NOT NULL,
  `correct_option` ENUM('A', 'B', 'C', 'D') NOT NULL,
  `feedback_text` VARCHAR(255) NULL DEFAULT NULL,
  `points_reward` INT UNSIGNED NOT NULL DEFAULT 10,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_quiz_difficulty_active` (`difficulty`, `is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 7. Daftar item untuk mini-game memilah sampah (drag-and-drop)
CREATE TABLE IF NOT EXISTS `waste_items` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(80) NOT NULL,
  `category` ENUM('organic', 'inorganic', 'hazardous') NOT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `hint_text` VARCHAR(200) NULL DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_waste_category_active` (`category`, `is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 8. Riwayat sesi & skor permainan anak
CREATE TABLE IF NOT EXISTS `game_sessions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `child_id` BIGINT UNSIGNED NOT NULL,
  `game_type` ENUM('coloring', 'puzzle', 'quiz', 'waste_sorting') NOT NULL,
  `difficulty` VARCHAR(20) NULL DEFAULT NULL,
  `score` INT UNSIGNED NOT NULL DEFAULT 0,
  `max_score` INT UNSIGNED NOT NULL DEFAULT 100,
  `duration_seconds` INT UNSIGNED NOT NULL DEFAULT 0,
  `played_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_game_sessions_child` (`child_id`, `game_type`),
  CONSTRAINT `fk_sessions_child` FOREIGN KEY (`child_id`) REFERENCES `child_profiles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 9. Daftar lencana gamifikasi (badges)
CREATE TABLE IF NOT EXISTS `badges` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(50) NOT NULL,
  `name` VARCHAR(80) NOT NULL,
  `description` VARCHAR(200) NOT NULL,
  `icon_path` VARCHAR(255) NOT NULL,
  `rule_type` VARCHAR(40) NOT NULL,
  `rule_threshold` INT UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_badges_code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 10. Lencana yang telah diperoleh anak
CREATE TABLE IF NOT EXISTS `child_badges` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `child_id` BIGINT UNSIGNED NOT NULL,
  `badge_id` INT UNSIGNED NOT NULL,
  `earned_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_child_badge_pair` (`child_id`, `badge_id`),
  CONSTRAINT `fk_cb_child` FOREIGN KEY (`child_id`) REFERENCES `child_profiles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_cb_badge` FOREIGN KEY (`badge_id`) REFERENCES `badges` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 11. Akun staf/admin pengelola konten Kids Club hotel
CREATE TABLE IF NOT EXISTS `admin_users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(60) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `full_name` VARCHAR(100) NOT NULL,
  `role` ENUM('admin', 'staff') NOT NULL DEFAULT 'staff',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_admin_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

SET FOREIGN_KEY_CHECKS = 1;
