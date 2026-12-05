-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 05, 2026 at 05:34 PM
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

DROP TABLE IF EXISTS `admins`;
CREATE TABLE `admins` (
  `id` int UNSIGNED NOT NULL,
  `username` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password_hash`, `created_at`) VALUES
(1, 'admin', '$2y$10$xI3iBvrJvnQzLXMi5H2g/OtE6CkKjkqb0TET5Rvrkr9Z7zUWx3vX2', '2026-12-01 15:26:46');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

DROP TABLE IF EXISTS `contacts`;
CREATE TABLE `contacts` (
  `id` int UNSIGNED NOT NULL,
  `platform` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `label` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `value` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `url` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sort_order` int NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `platform`, `label`, `value`, `url`, `sort_order`) VALUES
(1, 'Instagram', 'Instagram Kelas', 'https://instagram.com/r1volution24._', 'https://instagram.com/r1volution24._', 1),
(2, 'TikTok', 'Tiktok Kelas', 'https://tiktok.com/@r1volution24_', 'https://tiktok.com/@r1volution24_', 2);

-- --------------------------------------------------------

--
-- Table structure for table `galeri`
--

DROP TABLE IF EXISTS `galeri`;
CREATE TABLE `galeri` (
  `id` int UNSIGNED NOT NULL,
  `kategori` varchar(80) COLLATE utf8mb4_general_ci NOT NULL,
  `judul` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `foto` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `sort_order` int NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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

DROP TABLE IF EXISTS `pembuat`;
CREATE TABLE `pembuat` (
  `id` int UNSIGNED NOT NULL,
  `nama` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `peran` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `foto` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sort_order` int NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pembuat`
--

INSERT INTO `pembuat` (`id`, `nama`, `peran`, `foto`, `sort_order`) VALUES
(1, 'ALVIANO IBNU IBRAHIM', 'Lead Full-Stack & DevOps Engineer', '', 1),
(2, 'HIZAM AHMAD AL GHIFARI', 'Database Support', '', 2),
(3, 'KHAISAN RAIHAN SAPUTRA', 'Project Manager', '', 3),
(4, 'RIZKY SUMARSONO', 'Full-Stack Developer', '', 4);

-- --------------------------------------------------------

--
-- Table structure for table `pengurus`
--

DROP TABLE IF EXISTS `pengurus`;
CREATE TABLE `pengurus` (
  `id` int UNSIGNED NOT NULL,
  `nama` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `jabatan` varchar(80) COLLATE utf8mb4_general_ci NOT NULL,
  `sort_order` int NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengurus`
--

INSERT INTO `pengurus` (`id`, `nama`, `jabatan`, `sort_order`) VALUES
(5, 'KHAISAN RAIHAN SAPUTRA', 'Ketua Kelas', 1),
(6, 'ADHE I GEDHE MADAREZA', 'Wakil Ketua', 2),
(7, 'INES ARDYNINGRUM', 'Sekretaris 1', 3),
(8, 'ANGGRAENI LYLA NUREFFENDI', 'Bendahara 1', 4);

-- --------------------------------------------------------

--
-- Table structure for table `perjalanan`
--

DROP TABLE IF EXISTS `perjalanan`;
CREATE TABLE `perjalanan` (
  `id` int UNSIGNED NOT NULL,
  `tahun` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `judul` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_general_ci,
  `sort_order` int NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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

DROP TABLE IF EXISTS `profile`;
CREATE TABLE `profile` (
  `id` tinyint UNSIGNED NOT NULL,
  `full_name` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `display_name` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `role` varchar(150) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tagline` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `hero_desc` text COLLATE utf8mb4_general_ci,
  `about` text COLLATE utf8mb4_general_ci,
  `photo` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `profile`
--

INSERT INTO `profile` (`id`, `full_name`, `display_name`, `role`, `tagline`, `hero_desc`, `about`, `photo`) VALUES
(1, 'XII RPL 1 SMK Negeri 1 Pacitan', 'XII RPL 1', 'Rekayasa Perangkat Lunak', 'Belajar, berkarya, dan tumbuh bersama.', 'Halo, kami XII RPL 1 dari SMK Negeri 1 Pacitan. Mampir sebentar, kenalan sama kami, dan lihat kegiatan kelas di sini.', '26 siswa angkatan 2024 di SMK Negeri 1 Pacitan, dengan satu wali kelas dan empat pengurus.', 'assets/uploads/img_d69e690bf0ccfa5b.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

DROP TABLE IF EXISTS `projects`;
CREATE TABLE `projects` (
  `id` int UNSIGNED NOT NULL,
  `title` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `tech` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `demo_url` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `repo_url` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `thumbnail` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'draft',
  `featured` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings` (
  `k` varchar(60) COLLATE utf8mb4_general_ci NOT NULL,
  `v` text COLLATE utf8mb4_general_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`k`, `v`) VALUES
('angkatan', '2024'),
('seeded', '1'),
('sekolah', 'SMK Negeri 1 Pacitan'),
('stat_guru', '2'),
('stat_kegiatan', '8'),
('wali_foto', ''),
('wali_keterangan', 'Mendampingi 26 siswa XII RPL 1 di SMK Negeri 1 Pacitan.'),
('wali_nama', 'Niken'),
('wali_peran', 'Wali Kelas 12');

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

DROP TABLE IF EXISTS `siswa`;
CREATE TABLE `siswa` (
  `id` int UNSIGNED NOT NULL,
  `nama` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `jabatan` varchar(80) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Anggota',
  `deskripsi_singkat` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tentang_saya` text COLLATE utf8mb4_general_ci,
  `foto` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sosmed` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `sort_order` int NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`id`, `nama`, `jabatan`, `deskripsi_singkat`, `tentang_saya`, `foto`, `sosmed`, `sort_order`) VALUES
(27, 'ADHE I GEDHE MADAREZA', 'Wakil Ketua', 'Y', '', 'assets/uploads/img_e79181181ed093c8.webp', NULL, 1),
(28, 'AFKA FEBRYANSAH', 'Anggota', 'Y', '', '', NULL, 2),
(29, 'ALVIANO IBNU IBRAHIM', 'Anggota', 'YYYY', 'yyyy', 'assets/uploads/img_ba1daa812e4dbe3a.webp', '{\"instagram\":\"https://www.instagram.com/baimxxz__\",\"tikTok\":\"https://www.tiktok.com/@itsmebaimm_\"}', 3),
(30, 'ANGGRAENI LYLA NUREFFENDI', 'Bendahara 1', 'YYYY', 'yyyy', 'assets/uploads/img_78adf4017831bade.webp', '{\"instagram\":\"https://www.instagram.com/anggraenilylaa__\",\"tikTok\":\"https://www.tiktok.com/@anggraenilylaa\"}', 4),
(31, 'ARTANTYO BASKORO AMALDI', 'Anggota', 'yyyy', 'yyyy', 'assets/uploads/img_0408de8d8b932cc4.webp', '{\"instagram\":\"https://www.instagram.com/tiyyosaja\",\"tikTok\":\"https://www.tiktok.com/@yyoajaa\"}', 5),
(32, 'BILQIS MAULANA AR RASYAD', 'Anggota', 'YYYY', 'yyyy', '', NULL, 6),
(33, 'BINTANG ARRUM  WULANDARI', 'Anggota', 'yyyy', 'yyyy', 'assets/uploads/img_9121504bceb69d70.webp', '{\"instagram\":\"https://www.instagram.com/bintanggarrum_\",\"tikTok\":\"https://www.tiktok.com/@bintang.arrum\"}', 7),
(34, 'DAFA FIANDRA SETIADI', 'Anggota', 'YYYY', 'yyyy', 'assets/uploads/img_11c44ec0f4430b73.webp', '{\"instagram\":\"https://www.instagram.com/fiandradafa\",\"tikTok\":\"https://www.tiktok.com/@fian_dafa\"}', 8),
(35, 'DITO ERFANA', 'Anggota', 'yyyy', 'yyyy', 'assets/uploads/img_9a6c6a3c36ebea59.webp', '{\"instagram\":\"https://www.instagram.com/ditoerff_\",\"tikTok\":\"https://www.tiktok.com/@erpannn_02\"}', 9),
(36, 'FAGUS RIDWAN', 'Anggota', '', 'yyyy', 'assets/uploads/img_b2c0f183cc6408d0.webp', '{\"instagram\":\"https://www.instagram.com/rfgusss\"}', 10),
(37, 'FAIZAL RABBANI AHMAD', 'Anggota', 'Y', '', '', NULL, 11),
(38, 'GALUH KURNIAWAN', 'Anggota', 'Y', '', '', NULL, 12),
(39, 'GUSYAM MULYANA', 'Anggota', 'Y', '', 'assets/uploads/img_17c5843f6766227a.webp', NULL, 13),
(40, 'HIZAM AHMAD AL GHIFARI', 'Anggota', 'yyyy', 'yyyy', 'assets/uploads/img_aeed21aa738aff16.webp', '{\"instagram\":\"https://instagram.com/hizamahmad_\",\"tiktok\":\"https://tiktok.com/@hizammm_\"}', 14),
(41, 'INDRA SETYAWAN', 'Anggota', 'yyyy', '', 'assets/uploads/img_e57fe9165fbc333a.webp', '{\"instagram\":\"https://www.instagram.com/ndraastywn_\",\"tikTok\":\"https://www.tiktok.com/@ndraastywn_\"}', 15),
(42, 'INES ARDYNINGRUM', 'Sekretaris 1', 'yyyy', 'yyyy', 'assets/uploads/img_4eec2716f425f7ad.webp', '{\"instagram\":\"https://www.instagram.com/inessazzaa_\",\"tikTok\":\"https://www.tiktok.com/@rummm009\"}', 16),
(43, 'INTAN FEBYANA', 'Anggota', 'Y', '', '', NULL, 17),
(44, 'KHAISAN RAIHAN SAPUTRA', 'Ketua Kelas', 'Y', '', '', NULL, 18),
(45, 'KHANZA FEBRINA MULYA SAPUTRI', 'Anggota', 'YYYY', 'yyyy', 'assets/uploads/img_197f4ee1468de749.webp', '{\"instagram\":\"https://www.instagram.com/khzafmys_\",\"tikTok\":\"https://www.tiktok.com/@kzfmss_\"}', 19),
(46, 'MAZDALENA RUSDIANSYAH', 'Anggota', 'YYYY', 'yyyy', 'assets/uploads/img_e945ceacaf3400fa.webp', '{\"instagram\":\"https://www.instagram.com/mazdaa110\",\"tikTok\":\"https://www.tiktok.com/@mzda_01\"}', 20),
(47, 'MUHAMMAD ASHARI', 'Anggota', 'Y', '', '', NULL, 21),
(48, 'NANDRA GOLDIANSYAH PUTRA', 'Anggota', 'yyyy', 'yyyy', 'assets/uploads/img_866f71c41567728d.webp', '{\"instagram\":\"https://www.instagram.com/gold_ians\",\"tikTok\":\"https://www.tiktok.com/@yutinih\"}', 22),
(49, 'NERIZA ILYAS NUR AMJAD', 'Anggota', 'yyyy', 'yyyy', 'assets/uploads/img_3b47009170dca959.webp', '{\"instagram\":\"https://www.instagram.com/nrzilys\"}', 23),
(50, 'RADITYA PUTRA SETIAWAN', 'Anggota', 'YYYY', 'yyyy', 'assets/uploads/img_e17d35237f9c2720.webp', '{\"instagram\":\"https://www.instagram.com/raditya_bs1\"}', 24),
(51, 'RESIKA DIAN PRANGIRA', 'Anggota', 'yyyy', 'yyyy', 'assets/uploads/img_253f8b667481a595.webp', '{\"instagram\":\"https://www.instagram.com/_res1kapiwpiw\",\"tikTok\":\"https://www.tiktok.com/@resikaraten\"}', 25),
(52, 'RIZKY SUMARSONO', 'Anggota', 'yyyy', 'yyyy', 'assets/uploads/img_eface993a2b80fa4.webp', '{\"instagram\":\"https://instagram.com/rysolok\",\"tiktok\":\"https://tiktok.com/@slothrylok\"}', 26);

-- --------------------------------------------------------

--
-- Table structure for table `skills`
--

DROP TABLE IF EXISTS `skills`;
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
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `galeri`
--
ALTER TABLE `galeri`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `pembuat`
--
ALTER TABLE `pembuat`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pengurus`
--
ALTER TABLE `pengurus`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `perjalanan`
--
ALTER TABLE `perjalanan`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `skills`
--
ALTER TABLE `skills`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
