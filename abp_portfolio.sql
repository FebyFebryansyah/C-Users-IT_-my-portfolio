-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 11, 2026 at 05:25 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `abp_portfolio`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `created_at`, `updated_at`) VALUES
(1, 'Andhika Bayu Permana', 'admin@abp.dev', '$2y$10$dE/EooGtziSQk52Su.T/4edgD0aREN7AdrhwRvO9vm5sovfAqBdZy', '2026-05-04 10:18:50', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `experiences`
--

CREATE TABLE `experiences` (
  `id` int(10) UNSIGNED NOT NULL,
  `company` varchar(150) NOT NULL,
  `role` varchar(150) NOT NULL,
  `from` varchar(20) DEFAULT NULL,
  `to` varchar(20) DEFAULT NULL,
  `desc` text DEFAULT NULL,
  `tags` text DEFAULT NULL COMMENT 'JSON array',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `experiences`
--

INSERT INTO `experiences` (`id`, `company`, `role`, `from`, `to`, `desc`, `tags`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'PT. Teknologi Maju', 'Senior Full Stack Developer', 'Jan 2023', 'Sekarang', 'Memimpin pengembangan platform e-commerce skala besar dengan lebih dari 100k pengguna aktif. Bertanggung jawab atas arsitektur sistem, code review, dan mentoring junior developer.', '[\"React\",\"Laravel\",\"PostgreSQL\",\"Docker\"]', 1, '2026-05-04 10:18:50', NULL),
(2, 'Startup Digital ID', 'Full Stack Developer', 'Mar 2021', 'Des 2022', 'Membangun aplikasi mobile dan web untuk klien dari berbagai industri. Terlibat dari tahap perencanaan hingga deployment dan maintenance.', '[\"Flutter\",\"Node.js\",\"MySQL\",\"Firebase\"]', 2, '2026-05-04 10:18:50', NULL),
(3, 'Freelance', 'Web & Mobile Developer', 'Jan 2019', 'Feb 2021', 'Mengerjakan berbagai proyek freelance untuk klien lokal dan internasional, mulai dari landing page, sistem informasi, hingga aplikasi mobile.', '[\"Vue.js\",\"CodeIgniter\",\"Android\",\"iOS\"]', 3, '2026-05-04 10:18:50', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `budget` varchar(100) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `name`, `email`, `subject`, `budget`, `message`, `is_read`, `created_at`, `updated_at`) VALUES
(1, 'Budi Santoso', 'budi@example.com', 'Butuh Website Company Profile', 'Rp 5.000.000 - Rp 10.000.000', 'Halo, saya butuh website company profile untuk perusahaan kami. Apakah bisa diskusi lebih lanjut?', 1, '2026-05-04 10:18:50', '2026-05-04 04:00:03'),
(2, 'FEBY FEBRYANSYAH', 'febyfebryansyah123@gmail.com', 'APLIKASI', '10000000', 'BUAT APLIKASI ECCOMERCE', 1, '2026-05-04 04:37:31', '2026-05-04 04:37:46'),
(3, 'Feby', 'febyfebryansyah123@gmail.com', 'web', '89999999', 'testing all semuanya gaisssss', 0, '2026-05-08 03:51:21', '2026-05-08 03:51:21'),
(4, 'FEBY FEBRYANSYAH', 'febyfebryansyah123@gmail.com', 'E-comerce', '9999999', 'testing pemrograman pemula', 0, '2026-05-08 03:58:54', '2026-05-08 03:58:54');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(10) UNSIGNED NOT NULL,
  `number` varchar(10) NOT NULL,
  `icon` text DEFAULT NULL,
  `title` varchar(150) NOT NULL,
  `desc` text DEFAULT NULL,
  `tags` text DEFAULT NULL COMMENT 'JSON array',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `number`, `icon`, `title`, `desc`, `tags`, `sort_order`, `created_at`, `updated_at`) VALUES
(2, '02', '<svg width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"1.5\"><rect x=\"5\" y=\"2\" width=\"14\" height=\"20\" rx=\"2\"/><line x1=\"12\" y1=\"18\" x2=\"12.01\" y2=\"18\"/></svg>', 'Mobile App', 'Aplikasi iOS & Android dari satu codebase. Performa native, pengalaman pengguna yang luar biasa.', '[\"Flutter\",\"React Native\",\"Swift\"]', 2, '2026-05-04 10:18:50', NULL),
(3, '03', '<svg width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"1.5\"><polyline points=\"22 12 18 12 15 21 9 3 6 12 2 12\"/></svg>', 'Backend & API', 'Arsitektur backend yang solid, API yang efisien, dan database yang teroptimasi untuk skala enterprise.', '[\"Node.js\",\"Python\",\"PostgreSQL\",\"Firebase\"]', 3, '2026-05-04 10:18:50', NULL),
(4, '04', '<svg width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"1.5\"><circle cx=\"12\" cy=\"8\" r=\"4\"/><path d=\"M4 20c0-4 3.6-7 8-7s8 3 8 7\"/></svg>', 'UI/UX Design', 'Desain antarmuka yang indah dan intuitif. User-centered thinking hingga prototyping interaktif siap handoff.', '[\"Figma\",\"Prototyping\",\"Design System\"]', 4, '2026-05-04 10:18:50', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `works`
--

CREATE TABLE `works` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `desc` text DEFAULT NULL,
  `desc_full` text DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `year` varchar(10) DEFAULT NULL,
  `url` varchar(500) DEFAULT NULL,
  `image` varchar(500) DEFAULT NULL,
  `color` varchar(50) NOT NULL DEFAULT '#1a1a2e',
  `progress` int(11) NOT NULL DEFAULT 100,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `works`
--

INSERT INTO `works` (`id`, `title`, `desc`, `desc_full`, `category`, `year`, `url`, `image`, `color`, `progress`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'E-Commerce Platform', 'Platform belanja online dengan fitur lengkap, payment gateway, dan dashboard analytics real-time.', NULL, 'Web Development', '2024', 'https://test', 'assets/images/works/1778039523_d3b82bec8ec0a5ce9fa7.png', '#000000', 100, 1, '2026-05-04 10:18:50', '2026-05-06 03:52:03'),
(2, 'Flight Booking App', 'Aplikasi pemesanan tiket pesawat cross-platform dengan UI yang intuitif dan performa native.', NULL, 'Mobile App', '2024', 'https://test', 'assets/images/works/1778039534_22005467b40a58e0e5ab.png', '#000000', 95, 2, '2026-05-04 10:18:50', '2026-05-06 03:52:14'),
(3, 'Dashboard Analytics', 'Dashboard analytics real-time untuk monitoring bisnis dengan visualisasi data interaktif.', NULL, 'Web Development', '2023', 'https://test', 'assets/images/works/1777956762_6abefb5a1bb4a728bf29.png', '#000000', 100, 3, '2026-05-04 10:18:50', '2026-05-05 04:52:42'),
(4, 'Restaurant POS System', 'Sistem kasir restoran dengan manajemen menu, order, dan laporan penjualan harian.', NULL, 'Web Development', '2023', 'https://test', 'assets/images/works/1778039545_d0cc4a7dbf0b1322cd5a.png', '#000000', 90, 4, '2026-05-04 10:18:50', '2026-05-06 03:52:25'),
(6, 'Aplikasi Sepatu', 'Apk Sepatu', NULL, 'Enterprise · Logistik', '2026', 'https://test', 'assets/images/works/1778038720_f04d1e2d69c0b11b9299.png', '#1212d9', 100, 4, '2026-05-06 03:36:46', '2026-05-06 03:38:40'),
(7, 'Aplikasi Ticketing', 'Aplikasi Ticketing', NULL, 'Web Development', '2026', 'https://test', 'assets/images/works/1778038983_ba095cd41903c38cf58e.png', '#ffffff', 100, 6, '2026-05-06 03:43:03', '2026-05-06 03:43:03');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `experiences`
--
ALTER TABLE `experiences`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `works`
--
ALTER TABLE `works`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `experiences`
--
ALTER TABLE `experiences`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `works`
--
ALTER TABLE `works`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
