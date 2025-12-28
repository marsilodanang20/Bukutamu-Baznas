-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 27, 2025 at 06:28 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `laravel_buktam`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `categories_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `categories_type`, `created_at`, `updated_at`) VALUES
(1, 'Sosial dan Kemanusiaan', '2025-12-25 17:40:06', '2025-12-26 15:53:06'),
(2, 'Pemberdayaan Ekonomi Umat', '2025-12-25 17:40:06', '2025-12-26 16:21:57'),
(3, 'Pendidikan dan Kesehatan', '2025-12-25 17:40:06', '2025-12-26 15:53:32'),
(4, 'Umum', '2025-12-25 17:40:06', '2025-12-26 16:22:16');

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `id` bigint UNSIGNED NOT NULL,
  `hp` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gender` char(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `age` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nipnim` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `institute` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_job` bigint UNSIGNED NOT NULL,
  `id_education` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`id`, `hp`, `name`, `gender`, `email`, `age`, `nipnim`, `institute`, `address`, `id_job`, `id_education`, `created_at`, `updated_at`) VALUES
(3, '0123456789', 'Jamal', 'Pria', 'jamal@gmail.com', '27', '220511102', 'PA SUMBER', 'Cirebon', 6, 4, '2025-12-26 16:48:12', '2025-12-26 16:48:12'),
(4, '123456789', 'Danang', 'Pria', 'danang@gmail.com', '21', '220511102', 'UMC', 'Cirebon', 2, 4, '2025-12-26 18:02:23', '2025-12-26 18:02:23');

-- --------------------------------------------------------

--
-- Table structure for table `education`
--

CREATE TABLE `education` (
  `id` bigint UNSIGNED NOT NULL,
  `education_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `education`
--

INSERT INTO `education` (`id`, `education_type`, `created_at`, `updated_at`) VALUES
(1, 'SMP/Sederajat atau di Bawahnya', '2025-12-25 17:40:06', '2025-12-26 16:34:22'),
(2, 'SMA/SMK/Sederajat', '2025-12-25 17:40:06', '2025-12-26 16:34:40'),
(3, 'Diploma (D1/D2/D3)', '2025-12-25 17:40:06', '2025-12-25 17:40:06'),
(4, 'Sarjana (D4/S1)', '2025-12-25 17:40:06', '2025-12-25 17:40:06'),
(5, 'Magister (S2)', '2025-12-25 17:40:06', '2025-12-25 17:40:06'),
(6, 'Doktor (S3)', '2025-12-25 17:40:06', '2025-12-25 17:40:06');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` bigint UNSIGNED NOT NULL,
  `id_transaction` bigint UNSIGNED NOT NULL,
  `service` int NOT NULL,
  `facility` int NOT NULL,
  `dataqualities` int NOT NULL,
  `suggestions` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `id_transaction`, `service`, `facility`, `dataqualities`, `suggestions`, `created_at`, `updated_at`) VALUES
(1, 3, 5, 4, 5, 'Mantapp pelayanan nya!', '2025-12-26 17:10:31', '2025-12-26 17:10:31'),
(2, 4, 5, 5, 5, 'Mantap Gan!', '2025-12-26 18:03:37', '2025-12-26 18:03:37');

-- --------------------------------------------------------

--
-- Table structure for table `job`
--

CREATE TABLE `job` (
  `id` bigint UNSIGNED NOT NULL,
  `job_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `job`
--

INSERT INTO `job` (`id`, `job_type`, `created_at`, `updated_at`) VALUES
(1, 'Aparatur Sipil Negara (ASN)', '2025-12-25 17:40:06', '2025-12-26 16:30:46'),
(2, 'Pelajar / Mahasiswa', '2025-12-25 17:40:06', '2025-12-26 16:31:03'),
(3, 'Pendidik (Guru / Dosen)', '2025-12-25 17:40:06', '2025-12-26 16:31:56'),
(4, 'Peneliti / Akademisi', '2025-12-25 17:40:06', '2025-12-26 16:32:13'),
(5, 'Wiraswasta / Pengusaha', '2025-12-25 17:40:06', '2025-12-26 16:32:32'),
(6, 'Karyawan Swasta', '2025-12-26 16:32:47', '2025-12-26 16:32:47'),
(7, 'Masyarakat Umum', '2025-12-26 16:33:00', '2025-12-26 16:33:00');

-- --------------------------------------------------------

--
-- Table structure for table `media`
--

CREATE TABLE `media` (
  `id` bigint UNSIGNED NOT NULL,
  `media_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `media`
--

INSERT INTO `media` (`id`, `media_type`, `created_at`, `updated_at`) VALUES
(1, 'WhatsApp', '2025-12-25 17:40:06', '2025-12-25 17:40:06'),
(2, 'Email', '2025-12-25 17:40:06', '2025-12-25 17:40:06'),
(3, 'Facebook', '2025-12-25 17:40:06', '2025-12-25 17:40:06'),
(4, 'Instagram', '2025-12-25 17:40:06', '2025-12-25 17:40:06'),
(5, 'Datang Langsung', '2025-12-25 17:40:06', '2025-12-26 15:50:16');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000004_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2022_07_20_040629_create_education_table', 1),
(6, '2022_07_20_042223_create_job_table', 1),
(7, '2022_07_20_054149_create_service_table', 1),
(8, '2022_07_20_060315_create_media_table', 1),
(9, '2022_07_20_063436_create_customer_table', 1),
(10, '2022_07_25_014126_create_categories_table', 1),
(11, '2022_07_25_015653_create_sub_categories_table', 1),
(12, '2022_07_26_081937_create_purpose_table', 1),
(13, '2022_07_26_081938_create_transactions_table', 1),
(14, '2022_07_30_081933_create_feedback_table', 1),
(15, '2022_08_03_204932_delete_column_at_transactions_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `purpose`
--

CREATE TABLE `purpose` (
  `id` bigint UNSIGNED NOT NULL,
  `purpose_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `purpose`
--

INSERT INTO `purpose` (`id`, `purpose_type`, `created_at`, `updated_at`) VALUES
(1, 'Permohonan Informasi dan Data BAZNAS', '2025-12-25 17:40:06', '2025-12-26 16:26:40'),
(2, 'Konsultasi Zakat, Infak, dan Sedekah (ZIS)', '2025-12-25 17:40:06', '2025-12-26 16:27:47'),
(3, 'Pengajuan Bantuan / Rekomendasi Mustahik', '2025-12-25 17:40:06', '2025-12-26 16:28:03'),
(4, 'Penelitian, Skripsi, Tesis, atau Disertasi', '2025-12-25 17:40:06', '2025-12-26 16:28:16'),
(5, 'Layanan Umum dan Keperluan Lainnya', '2025-12-25 17:40:06', '2025-12-26 16:28:39');

-- --------------------------------------------------------

--
-- Table structure for table `service`
--

CREATE TABLE `service` (
  `id` bigint UNSIGNED NOT NULL,
  `service_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `service`
--

INSERT INTO `service` (`id`, `service_type`, `created_at`, `updated_at`) VALUES
(1, 'Informasi dan Permintaan Data Zakat', '2025-12-25 17:40:06', '2025-12-26 15:51:44'),
(2, 'Konsultasi Zakat, Infak, dan Sedekah', '2025-12-25 17:40:06', '2025-12-26 15:51:58'),
(3, 'Pengajuan Bantuan / Rekomendasi Mustahik', '2025-12-25 17:40:06', '2025-12-26 15:52:13'),
(4, 'Umum (lain-lain)', '2025-12-25 17:40:06', '2025-12-25 17:40:06');

-- --------------------------------------------------------

--
-- Table structure for table `sub_categories`
--

CREATE TABLE `sub_categories` (
  `id` bigint UNSIGNED NOT NULL,
  `sub_categories_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_categories` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sub_categories`
--

INSERT INTO `sub_categories` (`id`, `sub_categories_type`, `id_categories`, `created_at`, `updated_at`) VALUES
(1, 'Fakir dan Miskin', 1, '2025-12-25 17:40:06', '2025-12-26 16:02:16'),
(2, 'Anak Yatim dan Dhuafa', 1, '2025-12-25 17:40:06', '2025-12-26 16:09:26'),
(3, 'Disabilitas', 1, '2025-12-25 17:40:06', '2025-12-26 16:09:34'),
(4, 'Lansia', 1, '2025-12-25 17:40:06', '2025-12-26 16:09:42'),
(5, 'Bantuan Kemanusiaan Darurat', 1, '2025-12-25 17:40:06', '2025-12-26 16:08:16'),
(6, 'Rumah Layak Huni', 1, '2025-12-25 17:40:06', '2025-12-26 16:08:53'),
(7, 'Sosial Keagamaan', 1, '2025-12-25 17:40:06', '2025-12-26 16:10:12'),
(8, 'UMKM Mustahik', 2, '2025-12-25 17:40:06', '2025-12-26 16:11:18'),
(9, 'Bantuan Modal Usaha', 2, '2025-12-25 17:40:06', '2025-12-26 16:11:32'),
(10, 'Zakat Produktif', 2, '2025-12-25 17:40:06', '2025-12-26 16:11:56'),
(11, 'Pelatihan Keterampilan', 2, '2025-12-25 17:40:06', '2025-12-26 16:12:43'),
(12, 'Pemberdayaan Ekonomi Keluarga', 2, '2025-12-25 17:40:06', '2025-12-26 16:13:09'),
(13, 'Beasiswa Pendidikan', 3, '2025-12-25 17:40:06', '2025-12-26 16:13:51'),
(14, 'Bantuan Biaya Sekolah', 3, '2025-12-25 17:40:06', '2025-12-26 16:14:21'),
(15, 'Bantuan Sarana Pendidikan', 3, '2025-12-25 17:40:06', '2025-12-26 16:14:49'),
(16, 'Bantuan Pengobatan', 3, '2025-12-25 17:40:06', '2025-12-26 16:15:13'),
(17, 'Layanan Kesehatan Mustahik', 3, '2025-12-25 17:40:06', '2025-12-26 16:15:50'),
(18, 'Informasi Program BAZNAS', 4, '2025-12-25 17:40:06', '2025-12-26 16:16:46'),
(19, 'Administrasi dan Surat Menyurat', 4, '2025-12-25 17:40:06', '2025-12-26 16:19:30'),
(20, 'Konsultasi Umum', 4, '2025-12-25 17:40:06', '2025-12-26 16:19:53'),
(21, 'Kerja Sama dan Kemitraan', 4, '2025-12-25 17:40:06', '2025-12-26 16:20:20'),
(33, 'Umum (lain-lain)', 4, '2025-12-25 17:40:06', '2025-12-25 17:40:06');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` bigint UNSIGNED NOT NULL,
  `id_customer` bigint UNSIGNED NOT NULL,
  `id_media` bigint UNSIGNED NOT NULL,
  `id_service` bigint UNSIGNED NOT NULL,
  `id_purpose` bigint UNSIGNED NOT NULL,
  `data` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_sub_categories` bigint UNSIGNED NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `id_customer`, `id_media`, `id_service`, `id_purpose`, `data`, `id_sub_categories`, `status`, `created_at`, `updated_at`) VALUES
(3, 3, 5, 3, 3, 'Test', 19, 1, '2025-12-26 16:48:12', '2025-12-26 16:52:35'),
(4, 4, 5, 4, 5, 'Testing', 33, 1, '2025-12-26 18:02:23', '2025-12-26 18:02:57');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('Super Admin','Admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Admin',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Wahyu Fajar Robyansyah', 'wahyufajar3110@gmail.com', 'Super Admin', NULL, '$2y$10$fU/5ynt98yaMn3lwnE98m.AT6/TXlftq1puTHdXEDvF0RJlpTgVQi', NULL, '2025-12-25 17:40:06', '2025-12-25 17:40:06'),
(2, 'Darman Saragih', 'darman123@gmail.com', 'Super Admin', NULL, '$2y$10$Qg1bgglvuPjpFShSojBc.epAQ6iuZSHoTzp.w4cR2a5RibzXGrjrW', NULL, '2025-12-25 17:40:06', '2025-12-25 17:40:06'),
(3, 'Qorina Anindhita', 'orin123@gmail.com', 'Super Admin', NULL, '$2y$10$2F8GfWy5SSzF/jtYEG4YlORB.DAI06xSRPLdZ/YiCPhSu5k2eOeeO', NULL, '2025-12-25 17:40:06', '2025-12-25 17:40:06'),
(4, 'Marsilo Danang W', 'danang@gmail.com', 'Admin', NULL, '$2y$10$gD6iIjzOflpJfbaVF2Sr/.cf1FnpgD4VTmBqkGnW3tULkZ6SVdkrO', NULL, '2025-12-25 17:44:36', '2025-12-25 17:44:36');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id_job_foreign` (`id_job`),
  ADD KEY `customer_id_education_foreign` (`id_education`);

--
-- Indexes for table `education`
--
ALTER TABLE `education`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `feedback_id_transaction_foreign` (`id_transaction`);

--
-- Indexes for table `job`
--
ALTER TABLE `job`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `media`
--
ALTER TABLE `media`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `purpose`
--
ALTER TABLE `purpose`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `service`
--
ALTER TABLE `service`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sub_categories`
--
ALTER TABLE `sub_categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sub_categories_id_categories_foreign` (`id_categories`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transactions_id_customer_foreign` (`id_customer`),
  ADD KEY `transactions_id_media_foreign` (`id_media`),
  ADD KEY `transactions_id_service_foreign` (`id_service`),
  ADD KEY `transactions_id_purpose_foreign` (`id_purpose`),
  ADD KEY `transactions_id_sub_categories_foreign` (`id_sub_categories`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `education`
--
ALTER TABLE `education`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `job`
--
ALTER TABLE `job`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `media`
--
ALTER TABLE `media`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `purpose`
--
ALTER TABLE `purpose`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `service`
--
ALTER TABLE `service`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `sub_categories`
--
ALTER TABLE `sub_categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `customer`
--
ALTER TABLE `customer`
  ADD CONSTRAINT `customer_id_education_foreign` FOREIGN KEY (`id_education`) REFERENCES `education` (`id`),
  ADD CONSTRAINT `customer_id_job_foreign` FOREIGN KEY (`id_job`) REFERENCES `job` (`id`);

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_id_transaction_foreign` FOREIGN KEY (`id_transaction`) REFERENCES `transactions` (`id`);

--
-- Constraints for table `sub_categories`
--
ALTER TABLE `sub_categories`
  ADD CONSTRAINT `sub_categories_id_categories_foreign` FOREIGN KEY (`id_categories`) REFERENCES `categories` (`id`);

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_id_customer_foreign` FOREIGN KEY (`id_customer`) REFERENCES `customer` (`id`),
  ADD CONSTRAINT `transactions_id_media_foreign` FOREIGN KEY (`id_media`) REFERENCES `media` (`id`),
  ADD CONSTRAINT `transactions_id_purpose_foreign` FOREIGN KEY (`id_purpose`) REFERENCES `purpose` (`id`),
  ADD CONSTRAINT `transactions_id_service_foreign` FOREIGN KEY (`id_service`) REFERENCES `service` (`id`),
  ADD CONSTRAINT `transactions_id_sub_categories_foreign` FOREIGN KEY (`id_sub_categories`) REFERENCES `sub_categories` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
