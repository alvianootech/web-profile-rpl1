-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 01, 2026 at 10:00 AM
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

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`id`, `nama`, `jabatan`, `deskripsi_singkat`, `tentang_saya`, `foto`, `sosmed`, `sort_order`) VALUES
(27, 'ADHE I GEDHE MADAREZA', 'Wakil Ketua', 'yyyy', NULL, '', NULL, 1),
(28, 'AFKA FEBRYANSAH', 'Anggota', 'YYYY', NULL, '', NULL, 2),
(29, 'ALVIANO IBNU IBRAHIM', 'Anggota', 'YYYY', NULL, '', NULL, 3),
(30, 'ANGGRAENI LYLA NUREFFENDI', 'Anggota', 'YYYY', NULL, '', NULL, 4),
(31, 'ARTANTYO BASKORO AMALDI', 'Anggota', 'yyyy', NULL, '', NULL, 5),
(32, 'BILQIS MAULANA AR RASYAD', 'Anggota', 'YYYY', NULL, '', NULL, 6),
(33, 'BINTANG ARRUM  WULANDARI', 'Anggota', 'yyyy', NULL, '', NULL, 7),
(34, 'DAFA FIANDRA SETIADI', 'Anggota', 'YYYY', NULL, '', NULL, 8),
(35, 'DITO ERFANA', 'Anggota', 'yyyy', NULL, '', NULL, 9),
(36, 'FAGUS RIDWAN', 'Anggota', '', NULL, '', NULL, 10),
(37, 'FAIZAL RABBANI AHMAD', 'Anggota', '', NULL, '', NULL, 11),
(38, 'GALUH KURNIAWAN', 'Anggota', 'yyyy', NULL, '', NULL, 12),
(39, 'GUSYAM MULYANA', 'Anggota', 'YYYY', NULL, '', NULL, 13),
(40, 'HIZAM AHMAD AL GHIFARI', 'Anggota', 'yyyy', NULL, '', NULL, 14),
(41, 'INDRA SETYAWAN', 'Anggota', 'yyyy', NULL, '', NULL, 15),
(42, 'INES ARDYNINGRUM', 'Anggota', 'yyyy', NULL, '', NULL, 16),
(43, 'INTAN FEBYANA', 'Anggota', 'YYYY', NULL, '', NULL, 17),
(44, 'KHAISAN RAIHAN SAPUTRA', 'Anggota', 'yyyy', NULL, '', NULL, 18),
(45, 'KHANZA FEBRINA MULYA SAPUTRI', 'Anggota', 'YYYY', NULL, '', NULL, 19),
(46, 'MAZDALENA RUSDIANSYAH', 'Anggota', 'YYYY', NULL, '', NULL, 20),
(47, 'MUHAMMAD ASHARI', 'Anggota', 'YYYY', NULL, '', NULL, 21),
(48, 'NANDRA GOLDIANSYAH PUTRA', 'Anggota', 'yyyy', NULL, '', NULL, 22),
(49, 'NERIZA ILYAS NUR AMJAD', 'Anggota', 'yyyy', NULL, '', NULL, 23),
(50, 'RADITYA PUTRA SETIAWAN', 'Anggota', 'YYYY', NULL, '', NULL, 24),
(51, 'RESIKA DIAN PRANGIRA', 'Anggota', 'yyyy', NULL, '', NULL, 25),
(52, 'RIZKY SUMARSONO', 'Anggota', '', NULL, '', NULL, 26);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
