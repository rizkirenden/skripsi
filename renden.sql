-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping structure for table dbskripsi.admins
CREATE TABLE IF NOT EXISTS `admins` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_depan` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_belakang` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_telp` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `admins_username_unique` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table dbskripsi.admins: ~0 rows (approximately)
DELETE FROM `admins`;
INSERT INTO `admins` (`id`, `nama_depan`, `nama_belakang`, `no_telp`, `username`, `password`, `created_at`, `updated_at`) VALUES
	(1, 'rizki', 'renden', '082196230006', 'admin', '$2y$12$pMiaSBjgrj5lVUsYogI7AO62ZYIZ1vpkEbSwHP1Bo3C8Xft2iA2O2', NULL, NULL);

-- Dumping structure for table dbskripsi.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table dbskripsi.failed_jobs: ~0 rows (approximately)
DELETE FROM `failed_jobs`;

-- Dumping structure for table dbskripsi.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table dbskripsi.migrations: ~8 rows (approximately)
DELETE FROM `migrations`;
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '2014_10_12_000000_create_users_table', 1),
	(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
	(3, '2019_08_19_000000_create_failed_jobs_table', 1),
	(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
	(5, '2024_07_25_134523_create_admins_table', 1),
	(6, '2024_08_02_143007_create_sensors_table', 1),
	(7, '2024_09_27_035019_create_penggunas_table', 1),
	(8, '2024_10_05_140940_add_deleted_at_to_sensors_table', 2);

-- Dumping structure for table dbskripsi.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table dbskripsi.password_reset_tokens: ~0 rows (approximately)
DELETE FROM `password_reset_tokens`;

-- Dumping structure for table dbskripsi.penggunas
CREATE TABLE IF NOT EXISTS `penggunas` (
  `id_pengguna` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_sensor` bigint unsigned NOT NULL,
  `nama_depan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_belakang` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `latitude` decimal(10,7) NOT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `no_telp` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_pengguna`),
  UNIQUE KEY `penggunas_username_unique` (`username`),
  KEY `penggunas_id_sensor_foreign` (`id_sensor`),
  CONSTRAINT `penggunas_id_sensor_foreign` FOREIGN KEY (`id_sensor`) REFERENCES `sensors` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table dbskripsi.penggunas: ~20 rows (approximately)
DELETE FROM `penggunas`;
INSERT INTO `penggunas` (`id_pengguna`, `id_sensor`, `nama_depan`, `nama_belakang`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `latitude`, `longitude`, `no_telp`, `username`, `password`, `created_at`, `updated_at`) VALUES
	(1, 6, 'Ottilie', 'Mertz', 'Katelynnview', '2003-08-25', '74460 Schroeder Wells Suite 985\nNorth Clydestad, CO 38695-8279', 31.9983700, -94.0361660, '1-401-435-1145', 'ephraim.lueilwitz', '$2y$12$5pF9JIOsw2uuRrD452jPiO5NH3SQfea9.sUFjsqiY9hcFTj8qIzoa', '2024-10-04 09:46:40', '2024-10-04 09:46:40'),
	(2, 5, 'Ariel', 'Waelchi', 'Port Bella', '1984-06-01', '4035 Ervin Turnpike\nWest Retta, KY 21597-4557', 53.6774670, 85.9625140, '1-601-525-6988', 'ppurdy', '$2y$12$zLJ2R2/384wfhP/yKMKZyec.u3PkJGg60y6kiX9980n1zcvvfuCq2', '2024-10-04 09:46:40', '2024-10-04 09:46:40'),
	(3, 9, 'Justine', 'Cruickshank', 'Schmidtbury', '2016-09-01', '687 Luigi Lane Apt. 720\nMosciskistad, NE 54457-6509', 25.7199630, -50.8034010, '1-364-414-1815', 'santa.gorczany', '$2y$12$BdXI7kKZACeHdpKxpD.uou3C3.ObBBDqXZ2HAk1xc/.NG40nn45Uq', '2024-10-04 09:46:40', '2024-10-04 09:46:40'),
	(5, 4, 'Frieda', 'Aufderhar', 'Lake Zackmouth', '1991-04-18', 'Rumah orang', -6.7326520, -39.6931790, '+1.216.792.7081', 'spinka.maude', '$2y$12$1lKsM9BMUja5TGzU2XZc7urRvjs9UFQ8/7uHVMfmEMjEijRoZUDqW', '2024-10-04 09:46:40', '2024-10-05 09:02:43'),
	(6, 8, 'Rafael', 'Medhurst', 'East Keelyton', '1994-04-07', '470 Lakin Neck Suite 136\nFramifurt, LA 76552-4384', -59.2646070, 42.0818300, '+1 (763) 265-9499', 'tommie04', '$2y$12$HcTT2I0Dx3JQK7BWCfzUj.y5GYfwPcwgq8jOVVw4K/2ep7Rc033I6', '2024-10-04 09:46:41', '2024-10-04 09:46:41'),
	(7, 7, 'Peggie', 'Dare', 'West Camren', '2004-07-27', '5935 Nolan Fort Suite 759\nNelliefurt, IA 27845', -8.2622400, -179.0288630, '408-587-9373', 'fschoen', '$2y$12$UXHnyHhdzzzoPEcrPrsH7O9wGP2EGVdkxVr5Nj01CrkLiS0hSUWxW', '2024-10-04 09:46:41', '2024-10-04 09:46:41'),
	(8, 20, 'Granville', 'Gutmann', 'South Jerrellshire', '1974-11-12', '59855 Mueller Valleys\nNorth Edenport, NM 40185', -40.1751130, 174.4553920, '+1 (838) 500-7011', 'xkautzer', '$2y$12$zAW5caLEAUgCQCyMDPPr4eArExx48h3aSs12Roce3wrrmmYKZ8LY.', '2024-10-04 09:46:41', '2024-10-04 09:46:41'),
	(9, 18, 'Mackenzie', 'Swaniawski', 'Antwonhaven', '1988-04-24', '45036 Nathan Unions\nNew Keely, MO 04520', 69.9567260, 117.8788430, '808.517.8398', 'jlehner', '$2y$12$xM4QmL.2T9cqyfqp.jEYwucTVDqKZO6vhTlNTfbULGDxdpilYlm7y', '2024-10-04 09:46:41', '2024-10-04 09:46:41'),
	(10, 19, 'Isom', 'Goodwin', 'West Makenna', '2020-02-26', '64612 Keyshawn Estates Suite 014\nEarleneport, MS 61093', -28.2021400, -25.3460560, '775.507.8997', 'mkoelpin', '$2y$12$H2lpCTTtnLYIFA4ASYgWQ.tDiGm9soZZ6NygAXz4EFYi/fRxqYIzK', '2024-10-04 09:46:42', '2024-10-04 09:46:42'),
	(11, 15, 'Chelsie', 'Yost', 'Katelynnshire', '2004-10-01', '598 Vivien Springs Apt. 138\nKunzeview, NE 69317-2261', -14.3310850, 59.2019050, '(332) 977-6773', 'hill.jennings', '$2y$12$pMjX5wmQKcd1zfmT8GY76.W/hDJDr3/K7tomY.yi29LLam38T4Y0i', '2024-10-04 09:46:42', '2024-10-04 09:46:42'),
	(12, 14, 'Karelle', 'Schinner', 'Lake Darwin', '1991-01-24', '135 Barton Field Apt. 693\nPort Alvahchester, DE 97559-0146', 20.2076740, 44.0245950, '341.261.5361', 'cydney.ritchie', '$2y$12$RiCUYRtU8evuc344CRExa.5f2I42Ws3Ou9obIKPoaFOzNse35KnG.', '2024-10-04 09:46:42', '2024-10-04 09:46:42'),
	(13, 13, 'Jerod', 'Mitchell', 'North Valentine', '2014-06-08', '4754 Cruickshank Prairie\nBrakusmouth, CO 21325-4298', -88.8465350, -87.1982870, '+1-503-234-4001', 'noemi.oberbrunner', '$2y$12$JUSFtLue9smOoQGoz27cZenJcFj4j2i5wJROJcIxIG6jWN/ji9.fG', '2024-10-04 09:46:42', '2024-10-04 09:46:42'),
	(14, 3, 'Wyman', 'Jacobson', 'East Quintonfurt', '1990-01-01', 'Jl. admin', -6.2000000, 106.8166660, '081234567890', 'greenholt.declan', '$2y$12$TDi5OgpBOHN7HGMDTEIsfedUF1orH6/0AHsHXMaNFASVxo81pKdXK', '2024-10-04 09:46:42', '2024-11-12 04:22:21'),
	(15, 17, 'Joey', 'Rippin', 'West Zetta', '2019-07-05', '694 Jayne Plain\nLuciousburgh, SC 50917', 57.2535560, 4.2928950, '+1.682.209.7031', 'efeil', '$2y$12$jBaVDJsZ1BfKE3QMoX7onuvMqSjA54vRJ5dtXEeEN962JfqoIY8TW', '2024-10-04 09:46:43', '2024-10-04 09:46:43'),
	(16, 11, 'Geoffrey', 'Carter', 'Harberland', '1977-12-16', '424 Hoppe Mountains\nNew Georgianna, NC 99790', 31.2082590, -126.8910850, '586.443.2229', 'isadore.grant', '$2y$12$hl8aeJWdJwB3LfUbHbvtk.j3p5DyXcvSd/L6YQa64c35kssxP0CBy', '2024-10-04 09:46:43', '2024-10-04 09:46:43'),
	(17, 16, 'Lula', 'Turner', 'East Gregorystad', '1975-01-27', '127 Tierra Via Suite 863\nBodechester, MO 29827-4536', 62.0388800, 69.2911880, '(817) 598-4715', 'lavern05', '$2y$12$FEUoVfNnj/u9MfIQO9KxrO7UcyxnOgEoIHFMP2mdcfM8PdsbhMmHi', '2024-10-04 09:46:43', '2024-10-04 09:46:43'),
	(19, 10, 'Modesto', 'Aufderhar', 'Lake Taniahaven', '2010-05-19', '44861 Bart Track Apt. 322\nJuliefort, WY 85065-8802', 1.9101720, -84.3481610, '+1-559-275-6447', 'quinn05', '$2y$12$xkh4sVuuMwuAkTgqd64ZkO5DnV2vEfQ0Jt2NalX6w9ekLe.sxBgRW', '2024-10-04 09:46:44', '2024-10-04 09:46:44'),
	(20, 12, 'Marlin', 'Swaniawski', 'Littlefort', '2020-10-06', '866 Barry Mountains Suite 256\nNew Leilachester, ME 62238-6305', -47.3727270, -170.4930710, '+19159324037', 'nicolas.dimitri', '$2y$12$Ls.1JWBCFGiNtZqFltKkzOdsf0YJH1ISFnK1q7qfalSSzvTuW4CVe', '2024-10-04 09:46:44', '2024-10-04 09:46:44');

-- Dumping structure for table dbskripsi.personal_access_tokens
CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table dbskripsi.personal_access_tokens: ~12 rows (approximately)
DELETE FROM `personal_access_tokens`;
INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
	(1, 'App\\Models\\User', 26, 'auth_token', '7191eba2b634daaba2b4c3f9ab38489baf273087919d22ae2b29ff96eb82b57c', '["*"]', NULL, NULL, '2024-10-04 10:31:18', '2024-10-04 10:31:18'),
	(2, 'App\\Models\\User', 26, 'auth_token', '011931d7fcf8dd6da1ad6bb4a3671cf12a08a9a1ad733d959d2f810c9fff5f25', '["*"]', NULL, NULL, '2024-10-04 11:06:53', '2024-10-04 11:06:53'),
	(3, 'App\\Models\\User', 26, 'auth_token', 'f3ce0b55240fec376ae3b3a6441c6aaad50af5af2ef940a6e4bb26b641f7898b', '["*"]', NULL, NULL, '2024-10-04 11:08:35', '2024-10-04 11:08:35'),
	(4, 'App\\Models\\User', 26, 'auth_token', '5231bfdbd860b899467bf6471ca807bf32c3d2a10afcb4c7f32f59edbaa4d85d', '["*"]', NULL, NULL, '2024-10-04 11:16:14', '2024-10-04 11:16:14'),
	(5, 'App\\Models\\User', 27, 'auth_token', '1c8d6b1f981ba8031bab662df2ad5d337cb4634e318587a2ffdd6374e0d9fefe', '["*"]', NULL, NULL, '2024-10-05 04:28:31', '2024-10-05 04:28:31'),
	(6, 'App\\Models\\User', 26, 'auth_token', 'd30ce218410716553508ef5121cca73d0b6bd8b60201b51c74567a0ba9348048', '["*"]', NULL, NULL, '2024-10-05 18:32:13', '2024-10-05 18:32:13'),
	(7, 'App\\Models\\User', 26, 'auth_token', 'd6f4d31f8a534991aab7628b513db2e087314e16758c605bf7e821282a24c525', '["*"]', NULL, NULL, '2024-10-05 18:46:05', '2024-10-05 18:46:05'),
	(8, 'App\\Models\\User', 26, 'auth_token', '77529f70c8ca0dd4af078ac7bd1c05148730dd0183a92f7b7db9f3355c206d73', '["*"]', NULL, NULL, '2024-10-06 14:23:59', '2024-10-06 14:23:59'),
	(9, 'App\\Models\\User', 26, 'auth_token', 'c503d69760da1fa06d30a916c0c7d38d20e6fb128926ba6dfa0fb29186e04400', '["*"]', NULL, NULL, '2024-10-06 14:30:11', '2024-10-06 14:30:11'),
	(10, 'App\\Models\\User', 35, 'auth_token', 'e63100704de9352b116a6206a26786cf25454f03ffb135b785877807c21a9600', '["*"]', NULL, NULL, '2024-10-06 14:57:51', '2024-10-06 14:57:51'),
	(11, 'App\\Models\\User', 26, 'auth_token', '02eec7083d833b4215f666d8020df12c238aa3a2837b21e9237fb6d19a4a776a', '["*"]', NULL, NULL, '2024-10-06 15:23:09', '2024-10-06 15:23:09'),
	(12, 'App\\Models\\User', 26, 'auth_token', '2a8d9d4b251eda98ec1c340c1d177e86c22f2c292b2f6c209b89112592e5fc52', '["*"]', NULL, NULL, '2024-10-06 15:23:33', '2024-10-06 15:23:33'),
	(13, 'App\\Models\\User', 26, 'auth_token', '576ad56b5e71acc4dc04e4721446a4e5c447c2c987cce2ae8a1a1b7365f266c3', '["*"]', NULL, NULL, '2024-10-07 06:59:28', '2024-10-07 06:59:28'),
	(14, 'App\\Models\\User', 27, 'auth_token', '89669f1266e62ea9124d76b99eb0fbf45a7e773ebce00069dcce7f6d52358a3b', '["*"]', NULL, NULL, '2024-11-13 01:47:54', '2024-11-13 01:47:54');

-- Dumping structure for table dbskripsi.sensors
CREATE TABLE IF NOT EXISTS `sensors` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `temperature` double(8,2) NOT NULL,
  `gas` double(8,2) NOT NULL,
  `flame` double(8,2) NOT NULL,
  `wifi_status` enum('online','offline') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sensors_user_id_foreign` (`user_id`),
  CONSTRAINT `sensors_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table dbskripsi.sensors: ~20 rows (approximately)
DELETE FROM `sensors`;
INSERT INTO `sensors` (`id`, `user_id`, `temperature`, `gas`, `flame`, `wifi_status`, `created_at`, `updated_at`, `deleted_at`) VALUES
	(3, 23, 83.00, 159.00, 943.00, 'offline', '2024-10-04 09:46:39', '2024-10-04 09:46:39', NULL),
	(4, 24, 89.00, 211.00, 688.00, 'online', '2024-10-04 09:46:39', '2024-10-04 09:46:39', NULL),
	(5, 25, 75.00, 137.00, 487.00, 'offline', '2024-10-04 09:46:39', '2024-10-04 09:46:39', NULL),
	(6, 26, 37.40, 38.60, 1007.00, 'online', '2024-10-04 09:46:39', '2024-10-08 03:29:27', NULL),
	(7, 27, 60.00, 374.00, 52.00, 'online', '2024-10-04 09:46:39', '2024-10-04 09:46:39', NULL),
	(8, 28, 23.00, 196.00, 311.00, 'online', '2024-10-04 09:46:39', '2024-10-04 09:46:39', NULL),
	(9, 29, 69.00, 201.00, 418.00, 'online', '2024-10-04 09:46:39', '2024-10-04 09:46:39', NULL),
	(10, 30, 66.00, 112.00, 477.00, 'online', '2024-10-04 09:46:39', '2024-10-04 09:46:39', NULL),
	(11, 31, 50.00, 267.00, 831.00, 'offline', '2024-10-04 09:46:39', '2024-10-04 09:46:39', NULL),
	(12, 32, 90.00, 261.00, 426.00, 'offline', '2024-10-04 09:46:39', '2024-10-04 09:46:39', NULL),
	(13, 33, 98.00, 327.00, 631.00, 'online', '2024-10-04 09:46:39', '2024-11-11 14:26:39', NULL),
	(14, 34, 57.00, 196.00, 162.00, 'online', '2024-10-04 09:46:39', '2024-10-04 09:46:39', NULL),
	(15, 35, 25.00, 121.00, 25.00, 'online', '2024-10-04 09:46:39', '2024-10-06 15:22:46', NULL),
	(16, 36, 77.00, 269.00, 17.00, 'online', '2024-10-04 09:46:39', '2024-10-04 09:46:39', NULL),
	(17, 37, 21.00, 180.00, 963.00, 'online', '2024-10-04 09:46:39', '2024-10-04 09:46:39', NULL),
	(18, 38, 94.00, 366.00, 886.00, 'online', '2024-10-04 09:46:39', '2024-10-04 09:46:39', NULL),
	(19, 39, 48.00, 338.00, 337.00, 'online', '2024-10-04 09:46:39', '2024-10-04 09:46:39', NULL),
	(20, 40, 55.00, 218.00, 258.00, 'offline', '2024-10-04 09:46:39', '2024-10-04 09:46:39', NULL);

-- Dumping structure for table dbskripsi.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table dbskripsi.users: ~40 rows (approximately)
DELETE FROM `users`;
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 'Denis DuBuque', 'jaskolski.carol@example.com', '2024-10-04 09:46:30', '$2y$12$cDzon/3S4Z0NOqeWAIWxlejrSh9NT0q5qyWgs6MuL47PwjjBW/hv.', '5FiehC6oHn', '2024-10-04 09:46:34', '2024-10-04 09:46:34'),
	(2, 'Prof. Delbert Mills Jr.', 'bessie86@example.org', '2024-10-04 09:46:30', '$2y$12$o/WmXdEQQMn0xKVBcWyRruue4UpAetiOo05XpsA41cXhzbyTnUFxa', 'YDckVkogRt', '2024-10-04 09:46:34', '2024-10-04 09:46:34'),
	(3, 'Jaime Waelchi Jr.', 'daniella37@example.net', '2024-10-04 09:46:30', '$2y$12$QUCgipOdOzyFVjKDhIkPS.z.bBOtMnZRsc0QtWsCr4mWmqEGVOnd2', 'ijwk4jzy5w', '2024-10-04 09:46:34', '2024-10-04 09:46:34'),
	(4, 'Mallory Fadel', 'myra.jaskolski@example.net', '2024-10-04 09:46:30', '$2y$12$g2mdeHPL210UbrSrGFytH.HNRHrZn1jSCL8jLs/9mdeFIIr5zHvSi', 'EFUdOdjgk7', '2024-10-04 09:46:34', '2024-10-04 09:46:34'),
	(5, 'Neal Treutel', 'tyler40@example.net', '2024-10-04 09:46:31', '$2y$12$KN3xWVIu5gE4qGQEg18cAuxEn8ahlBMNcn8AgqSQt4HzdXPb.dCJi', 'hue0ovWU69', '2024-10-04 09:46:34', '2024-10-04 09:46:34'),
	(6, 'Haley Shanahan', 'esteban99@example.net', '2024-10-04 09:46:31', '$2y$12$RQkps9dNIlk2ylQf9InKneSauQ0.li/BndvvA8suUhAYy1Yqd/HWi', 'A9RGYScAVh', '2024-10-04 09:46:34', '2024-10-04 09:46:34'),
	(7, 'Alex Senger', 'kub.casey@example.net', '2024-10-04 09:46:31', '$2y$12$9txPS9u/3om6LmjnFGEaheXJ1YAw33d6At0YWWa5M3Y33prGPt4Na', 'amjzGEPzW0', '2024-10-04 09:46:34', '2024-10-04 09:46:34'),
	(8, 'Rachael Kilback MD', 'coleman76@example.net', '2024-10-04 09:46:31', '$2y$12$WjKlE9jYNwlX1W0Q3FSHQOtqsPkPYNQbUvVvZftuo/PCnbMugmfri', 'up4wAD16KI', '2024-10-04 09:46:34', '2024-10-04 09:46:34'),
	(9, 'Thea McLaughlin', 'berge.ruthe@example.com', '2024-10-04 09:46:32', '$2y$12$Gjm5rY1UY5Dfga9xNuX3L.hqF/JW/IpBtCbt5ddGIwEBD4Z6Fi4fW', 'Fly6TgtqFZ', '2024-10-04 09:46:34', '2024-10-04 09:46:34'),
	(10, 'Reece VonRueden', 'xfranecki@example.org', '2024-10-04 09:46:32', '$2y$12$kTYb/W.P53LB59q0ZSraPOZZYiyyX/M9rw0RFYYIuNoaIy9pelqPi', 'dwilKwtV4t', '2024-10-04 09:46:34', '2024-10-04 09:46:34'),
	(11, 'Katlynn Zieme', 'swift.romaine@example.com', '2024-10-04 09:46:32', '$2y$12$cSDT4w544bC8VSgtFyvwOOF7Nx6HvMbHYwbL9rE8LDETGJsX.A9Km', 'uKcQpm9cSP', '2024-10-04 09:46:34', '2024-10-04 09:46:34'),
	(12, 'Harold Effertz', 'iullrich@example.net', '2024-10-04 09:46:32', '$2y$12$D19CMgzm8H3YEn9VLmeBOOaZc7239esaKMq7EM8fR5CpyaqOqfqmK', 'D6jvwl20JF', '2024-10-04 09:46:34', '2024-10-04 09:46:34'),
	(13, 'Fermin Dibbert', 'xstokes@example.com', '2024-10-04 09:46:32', '$2y$12$F0c/o0rRVcUslwmrXhSud.aATA77LHnV8zfcp1DwhW6DCcMyBqdva', 'ZGW2bTbeDy', '2024-10-04 09:46:34', '2024-10-04 09:46:34'),
	(14, 'Bradly Walter II', 'towne.walter@example.org', '2024-10-04 09:46:33', '$2y$12$i3QH4gho/aN3Io6GuiVcYe2tQ4cBq3NJgtqIgo.M6trzOyrwF8Q2K', 'GS0adTQkNW', '2024-10-04 09:46:34', '2024-10-04 09:46:34'),
	(15, 'Prof. Neal Miller', 'reuben91@example.net', '2024-10-04 09:46:33', '$2y$12$GWGePcffZxInUtktMoJoV.OPtgm5qSjFkkIMl18.sMSmaw5sMl3PC', 'f8VoFYZVJ4', '2024-10-04 09:46:34', '2024-10-04 09:46:34'),
	(16, 'Obie Schumm', 'felicity22@example.com', '2024-10-04 09:46:33', '$2y$12$9kZjZpJLxowDJD/Kqr0pcergzwGEaiXeYKSAylVh2m3BESIGsxqci', 'ULGc5elAqt', '2024-10-04 09:46:34', '2024-10-04 09:46:34'),
	(17, 'Edgardo Corkery', 'anastasia24@example.org', '2024-10-04 09:46:33', '$2y$12$h2y5sBkBm34n2z16KCK8gem692j7BhwhX12irKuDg8uuVjE/Zn8Tu', '4tBE0SdwkC', '2024-10-04 09:46:34', '2024-10-04 09:46:34'),
	(18, 'Dr. Bret Tromp Sr.', 'bhowell@example.com', '2024-10-04 09:46:34', '$2y$12$nTZOmEhlVamf9JoVqVa0jOvERVeSX7bN5vcfNJwkg0KqeO6ar9MLu', 'OdS9wbr1r3', '2024-10-04 09:46:34', '2024-10-04 09:46:34'),
	(19, 'Alda Lebsack I', 'bergstrom.murray@example.net', '2024-10-04 09:46:34', '$2y$12$FONBVPA0QOrxTtAH1m0ZeeDf78Ad8hWCEPYqGqQmJNI57TP1jlCGa', '59Ew2Xk8K3', '2024-10-04 09:46:34', '2024-10-04 09:46:34'),
	(20, 'Prof. Larry Schumm', 'jalyn04@example.org', '2024-10-04 09:46:34', '$2y$12$SlzPCq8dY4jpIiFZkOAnzOmVOJl/QKUMVFPgVbL.L8qkBGBTvW/Ry', 'JFJ5jjvaeD', '2024-10-04 09:46:34', '2024-10-04 09:46:34'),
	(23, 'John 1234', 'bednar.cathy@example.net', '2024-10-04 09:46:35', '$2y$12$kdfurKd6wh5QzSa5uOfdQ.lhqdgXPj8C5NlDaqfzcQB5ILFHVMvWe', 'ZF8D6mkOxm', '2024-10-04 09:46:35', '2024-11-12 04:22:21'),
	(24, 'Dr. Gino Hand', 'hubert76@example.net', '2024-10-04 09:46:35', '$2y$12$nGc5BoudASgKHe8yaTrYMe.LAk17MRy62KSALk1cL4RlZX.TeoLk6', 'L30S9aJ4o3', '2024-10-04 09:46:35', '2024-10-04 09:46:35'),
	(25, 'Dashawn Reynolds Sr.', 'stiedemann.randi@example.net', '2024-10-04 09:46:35', '$2y$12$EwTxSlO.JlWunXu0sjzJ..7lmfxuLAEec4Gu1TKZh9.1SI/9EtrJC', 'QPlrkUnMoM', '2024-10-04 09:46:36', '2024-10-04 09:46:36'),
	(26, 'Prof. Ayana Rohan Jr.', 'goldner.althea@example.com', '2024-10-04 09:46:36', '$2y$12$kl0iGsAZV0DpnTm7u3bJYuzsxJY.VkdsOJ1YgtTYdyZDtoDNiM6yq', 'tZx59E3wEyq0MfLcVpLppB7kjy2go43AtMLN1fLZbvYVLziqctHKOwu2BCi3', '2024-10-04 09:46:36', '2024-10-04 09:46:36'),
	(27, 'Elias Kuhic', 'cruickshank.gretchen@example.org', '2024-10-04 09:46:36', '$2y$12$HYRA/vTSWszOhOXL/wEwvubFVszPUdGZdwecqj2rX88jfO.lk2OI.', 'XNQrZdLnRvyHXeHFlwevglkO7emkZmeE2x6qjmAHLLYebZEhgnRHkTdjqStO', '2024-10-04 09:46:36', '2024-10-04 09:46:36'),
	(28, 'Corene Krajcik', 'julian.bednar@example.com', '2024-10-04 09:46:36', '$2y$12$17BAXQeucr1LhatssxH4Kevt6aeKhqWG5uowx/kwOfRZSfw6nzf9a', 'ppHCS8LfCX', '2024-10-04 09:46:36', '2024-10-04 09:46:36'),
	(29, 'Winnifred Hodkiewicz', 'boehm.eunice@example.com', '2024-10-04 09:46:36', '$2y$12$XT03WJJu3WgFh1G.UhPmG.eq7LqCDbfykwnEtm5AQoyCcNxxhrHnS', '3reN7JQoPz', '2024-10-04 09:46:37', '2024-10-04 09:46:37'),
	(30, 'Kasandra Borer', 'waldo76@example.net', '2024-10-04 09:46:37', '$2y$12$U4zM2UE25Hkpqj36djugTuAWGpOR5H5EQhg.Vudtn8Nr5GWgolr4u', '9AVSjVwcCE', '2024-10-04 09:46:37', '2024-10-04 09:46:37'),
	(31, 'Ulices Durgan DVM', 'emilia41@example.com', '2024-10-04 09:46:37', '$2y$12$huVqzh7oCFNL97Gk8pAYXe1V9CSWRF/xJrPSO7kOOpAuBd.Aks77S', 'mYAIJUt334', '2024-10-04 09:46:37', '2024-10-04 09:46:37'),
	(32, 'Keyon Pouros PhD', 'nsmitham@example.com', '2024-10-04 09:46:37', '$2y$12$9JhPuM9osuxZJ6XWqgE/G.hYUm6YCl95rqsbVofoEl8lnup0U6GXy', '9MixQGpYQQ', '2024-10-04 09:46:37', '2024-10-04 09:46:37'),
	(33, 'Blanca Koelpin', 'lreynolds@example.com', '2024-10-04 09:46:37', '$2y$12$tQZUK2Mojc.fpTaljZdtrOa/jy3RuT8Z7W/ntw9JwTRv//xWMmj/O', 'dWt5sPairT', '2024-10-04 09:46:38', '2024-10-04 09:46:38'),
	(34, 'Emiliano Lind', 'maximillia.russel@example.org', '2024-10-04 09:46:38', '$2y$12$HMPnvDYwd8qMotdny15mve2xez15T7M1OxUnvaEQBRE3/kT9qnvnO', 'QMmFU5nYiM', '2024-10-04 09:46:38', '2024-10-04 09:46:38'),
	(35, 'Miss Liliana Schiller Sr.', 'brakus.sabrina@example.com', '2024-10-04 09:46:38', '$2y$12$CEB.h9PKMGPvIKy20z/Ey.cw6DkJa/4J3./r7ujshi44fO1ofILgi', 'UCGtfy76So', '2024-10-04 09:46:38', '2024-10-04 09:46:38'),
	(36, 'Alisa Champlin Jr.', 'tkassulke@example.org', '2024-10-04 09:46:38', '$2y$12$nnGEEVSVmf0H2F1CV/ZHUOsT9hcIwZ3xwBmjp2/Nc9nz8FhGpUkXm', 'MbCs6QT6l6', '2024-10-04 09:46:38', '2024-10-04 09:46:38'),
	(37, 'Justina McCullough III', 'bartoletti.ariane@example.com', '2024-10-04 09:46:38', '$2y$12$2658znrbUWTBm8RksxCqdOT2xc0yKPDUk9Aa4Vsr69rSrP51YpwIi', 'wFybNOnN7S', '2024-10-04 09:46:39', '2024-10-04 09:46:39'),
	(38, 'Christ Stracke DVM', 'fbrakus@example.org', '2024-10-04 09:46:39', '$2y$12$aSsE9oNlrpNIbCJOfv.Vj.kHwFngUFe0oD0OTLylyOaXa02Pbu16.', '2jccuI0tjW', '2024-10-04 09:46:39', '2024-10-04 09:46:39'),
	(39, 'Turner Hoeger', 'corene93@example.org', '2024-10-04 09:46:39', '$2y$12$ZYFBPfEcMlgOV5CWUNV4/.kl.4Ot0oJNoYzl6Lc039GBnireDvrpm', 'ZXrmej1bs7', '2024-10-04 09:46:39', '2024-10-04 09:46:39'),
	(40, 'Kelton Willms', 'schowalter.jovany@example.net', '2024-10-04 09:46:39', '$2y$12$hSnQQvzDenLu6DAfhmsAoOpnwhIhcnY.CiAE9EN1GHvwcDWw5CZdG', 'Q1VwlFWHDs', '2024-10-04 09:46:39', '2024-10-04 09:46:39');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
