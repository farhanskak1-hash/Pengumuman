-- Skema Database Resmi Hasil Seleksi DIKLATSAR Ke-XXVII UKM MAPAKTI
-- Dapat diimpor langsung melalui phpMyAdmin oleh operator yang berwenang.

CREATE DATABASE IF NOT EXISTS `mapakti_diklatsar`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `mapakti_diklatsar`;

CREATE TABLE IF NOT EXISTS `peserta` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `npm` VARCHAR(30) NOT NULL,
  `nama` VARCHAR(150) NOT NULL,
  `program_studi` VARCHAR(150) NOT NULL,
  `status` ENUM('LULUS', 'TIDAK LULUS') NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `peserta_npm_unique` (`npm`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
