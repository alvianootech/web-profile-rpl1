-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 01, 2026 at 09:27 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `web_profile_rpl1`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int UNSIGNED NOT NULL,
  `username` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password_hash`, `created_at`) VALUES
(1, 'admin', '$2y$10$uMcKZNz.tkIo7ckbc.3bxOR.gJTZTbVuxX2uJl31ARVO060wGZ2CG', '2026-12-01 07:26:46');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int UNSIGNED NOT NULL,
  `platform` varchar(50) NOT NULL,
  `label` varchar(100) NOT NULL,
  `value` varchar(255) NOT NULL,
  `url` varchar(255) DEFAULT NULL,
  `sort_order` int NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `galeri`
--

CREATE TABLE `galeri` (
  `id` int UNSIGNED NOT NULL,
  `kategori` varchar(80) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `foto` varchar(255) NOT NULL,
  `sort_order` int NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `galeri`
--

INSERT INTO `galeri` (`id`, `kategori`, `judul`, `foto`, `sort_order`) VALUES
(1, 'Kegiatan Kelas', 'Diskusi Kelas', 'assets/images/galeri/contoh-foto-galeri-1.jpg', 1),
(2, 'Kegiatan Kelas', 'Presentasi Bareng', 'assets/images/galeri/contoh-foto-galeri-1.jpg', 2),
(3, 'Proyek', 'Pengerjaan Proyek', 'assets/images/galeri/contoh-foto-galeri-1.jpg', 3),
(4, 'Proyek', 'Uji Coba Aplikasi', 'assets/images/galeri/contoh-foto-galeri-1.jpg', 4),
(5, 'Foto Bersama', 'Foto Kelas', 'assets/images/galeri/contoh-foto-galeri-1.jpg', 5),
(6, 'Foto Bersama', 'Hari Biasa', 'assets/images/galeri/contoh-foto-galeri-1.jpg', 6);

-- --------------------------------------------------------

--
-- Table structure for table `pembuat`
--

CREATE TABLE `pembuat` (
  `id` int UNSIGNED NOT NULL,
  `nama` varchar(150) NOT NULL,
  `peran` varchar(100) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `sort_order` int NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pembuat`
--

INSERT INTO `pembuat` (`id`, `nama`, `peran`, `foto`, `sort_order`) VALUES
(1, 'ALVIANO IBNU IBRAHIM', 'Pengembang 1', '', 1),
(2, 'HIZAM AHMAD AL GHIFARI', 'Pengembang 2', '', 2),
(3, 'KHAISAN RAIHAN SAPUTRA', 'Pengembang 3', '', 3),
(4, 'RIZKY SUMARSONO', 'Pengembang 4', '', 4);

-- --------------------------------------------------------

--
-- Table structure for table `pengurus`
--

CREATE TABLE `pengurus` (
  `id` int UNSIGNED NOT NULL,
  `nama` varchar(150) NOT NULL,
  `jabatan` varchar(80) NOT NULL,
  `sort_order` int NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `perjalanan`
--

CREATE TABLE `perjalanan` (
  `id` int UNSIGNED NOT NULL,
  `tahun` varchar(20) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `deskripsi` text,
  `sort_order` int NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `perjalanan`
--

INSERT INTO `perjalanan` (`id`, `tahun`, `judul`, `deskripsi`, `sort_order`) VALUES
(1, '2024', 'Awal Mula', 'Kelas XII RPL 1 dibentuk di SMK Negeri 1 Pacitan.', 1),
(2, '2025', 'Membangun Ritme', 'Susunan pengurus: ketua, wakil ketua, sekretaris, dan bendahara.', 2),
(3, '2026', 'Kelas XII', 'Galeri kelas berisi enam foto kegiatan.', 3);

-- --------------------------------------------------------

--
-- Table structure for table `profile`
--

CREATE TABLE `profile` (
  `id` tinyint UNSIGNED NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `display_name` varchar(150) NOT NULL,
  `role` varchar(150) DEFAULT NULL,
  `tagline` varchar(255) DEFAULT NULL,
  `hero_desc` text,
  `about` text,
  `photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `profile`
--

INSERT INTO `profile` (`id`, `full_name`, `display_name`, `role`, `tagline`, `hero_desc`, `about`, `photo`) VALUES
(1, 'XII RPL 1 SMK Negeri 1 Pacitan', 'XII RPL 1', 'Rekayasa Perangkat Lunak', 'Belajar, berkarya, dan tumbuh bersama.', 'Halo, kami XII RPL 1 dari SMK Negeri 1 Pacitan. Mampir sebentar, kenalan sama kami, dan lihat kegiatan kelas di sini.', '26 siswa angkatan 2024 di SMK Negeri 1 Pacitan, dengan satu wali kelas dan empat pengurus.', 'assets/images/hero/contoh-foto-hero.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` int UNSIGNED NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text,
  `tech` varchar(255) DEFAULT NULL,
  `demo_url` varchar(255) DEFAULT NULL,
  `repo_url` varchar(255) DEFAULT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'draft',
  `featured` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `k` varchar(60) NOT NULL,
  `v` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`k`, `v`) VALUES
('angkatan', '2024'),
('seeded', '1'),
('sekolah', 'SMK Negeri 1 Pacitan'),
('stat_guru', '1'),
('stat_kegiatan', '8'),
('wali_foto', 'assets/images/guru/contoh-foto-guru.jpg'),
('wali_keterangan', 'Mendampingi 26 siswa XII RPL 1 di SMK Negeri 1 Pacitan.'),
('wali_nama', 'Nama Wali Kelas'),
('wali_peran', 'Wali Kelas');

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id` int UNSIGNED NOT NULL,
  `nama` varchar(150) NOT NULL,
  `jabatan` varchar(80) NOT NULL DEFAULT 'Anggota',
  `deskripsi_singkat` varchar(255) DEFAULT NULL,
  `tentang_saya` text,
  `foto` varchar(255) DEFAULT NULL,
  `sosmed` json DEFAULT NULL,
  `sort_order` int NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `skills`
--

CREATE TABLE `skills` (
  `id` int UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `category` varchar(50) NOT NULL,
  `sort_order` int NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `galeri`
--
ALTER TABLE `galeri`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pembuat`
--
ALTER TABLE `pembuat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengurus`
--
ALTER TABLE `pengurus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `perjalanan`
--
ALTER TABLE `perjalanan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `profile`
--
ALTER TABLE `profile`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`k`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `skills`
--
ALTER TABLE `skills`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `galeri`
--
ALTER TABLE `galeri`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `pembuat`
--
ALTER TABLE `pembuat`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pengurus`
--
ALTER TABLE `pengurus`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `perjalanan`
--
ALTER TABLE `perjalanan`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `skills`
--
ALTER TABLE `skills`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
