-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 28, 2025 at 08:39 AM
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
-- Database: `sisuang`
--

-- --------------------------------------------------------

--
-- Table structure for table `guru`
--

CREATE TABLE `guru` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `no_hp` varchar(15) DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `program_les_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `guru`
--

INSERT INTO `guru` (`id`, `user_id`, `no_hp`, `status`, `created_at`, `updated_at`, `program_les_id`) VALUES
(3, 8, '08888888888', 'aktif', '2025-08-13 19:42:02', '2025-08-19 17:20:18', 1),
(4, 10, '088', 'aktif', '2025-08-19 17:07:57', '2025-08-19 17:07:57', 3),
(5, 12, '099', 'aktif', '2025-08-19 18:10:45', '2025-08-19 18:10:45', 2),
(6, 14, '0912', 'aktif', '2025-08-26 19:22:09', '2025-08-26 19:23:18', 4),
(8, 22, '34534545', 'aktif', '2025-08-27 17:23:35', '2025-08-27 17:25:03', 5);

-- --------------------------------------------------------

--
-- Table structure for table `kategori_pengeluaran`
--

CREATE TABLE `kategori_pengeluaran` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(50) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori_pengeluaran`
--

INSERT INTO `kategori_pengeluaran` (`id`, `nama_kategori`, `created_at`) VALUES
(1, 'Gaji Guru', '2025-08-13 20:27:46'),
(2, 'Sewa Gedung', '2025-08-13 20:27:46'),
(3, 'Listrik & Air', '2025-08-13 20:27:46'),
(4, 'ATK', '2025-08-13 20:27:46'),
(5, 'Perawatan Peralatan', '2025-08-13 20:27:46'),
(6, 'Promosi & Iklan', '2025-08-13 20:27:46'),
(7, 'Transportasi', '2025-08-13 20:27:46'),
(8, 'Konsumsi', '2025-08-13 20:27:46'),
(9, 'Lain-lain', '2025-08-13 20:27:46');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id` int(11) NOT NULL,
  `siswa_id` int(11) DEFAULT NULL,
  `guru_id` int(11) DEFAULT NULL,
  `bulan` date DEFAULT NULL,
  `nominal` decimal(12,2) DEFAULT NULL,
  `metode_bayar` enum('tunai','transfer','e-wallet') DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `status` enum('pending','lunas') DEFAULT 'pending',
  `admin_confirmed` tinyint(1) DEFAULT 0,
  `confirmed_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id`, `siswa_id`, `guru_id`, `bulan`, `nominal`, `metode_bayar`, `catatan`, `status`, `admin_confirmed`, `confirmed_by`, `created_at`, `updated_at`) VALUES
(3, 3, 3, '2025-08-01', 800000.00, 'transfer', 'gg', 'lunas', 1, 7, '2025-08-13 19:59:24', '2025-08-13 19:59:46'),
(5, 6, 6, '2025-08-01', 600000.00, 'tunai', 'gg', 'lunas', 1, 7, '2025-08-27 19:56:14', '2025-08-27 19:57:21'),
(6, 10, 6, '2025-08-01', 600000.00, 'tunai', 'gg', 'lunas', 1, 7, '2025-08-27 20:07:46', '2025-08-27 20:08:31'),
(8, 11, 6, '2025-08-01', 600000.00, 'transfer', 'gg', 'lunas', 1, 7, '2025-08-27 20:20:28', '2025-08-27 20:20:47'),
(9, 6, 6, '2025-09-01', 600000.00, 'transfer', 'buat besok', 'lunas', 1, 7, '2025-08-27 17:30:48', '2025-08-27 17:31:19'),
(10, 6, 6, '2025-07-01', 600000.00, 'transfer', 'dd', 'lunas', 1, 7, '2025-08-27 20:26:30', '2025-08-27 20:27:51'),
(11, 11, 6, '2025-06-01', 600000.00, 'tunai', 'gg', 'lunas', 1, 7, '2025-08-27 20:26:57', '2025-08-27 20:27:53'),
(12, 11, 6, '2025-06-01', 600000.00, 'tunai', 'gg', 'lunas', 1, 7, '2025-08-27 20:27:07', '2025-08-27 20:27:55'),
(13, 11, 6, '2025-05-01', 600000.00, 'tunai', 'gg', 'lunas', 1, 7, '2025-08-27 20:27:16', '2025-08-27 20:27:57'),
(14, 10, 6, '2025-05-01', 600000.00, 'tunai', 'gg', 'lunas', 1, 7, '2025-08-27 20:27:37', '2025-08-27 20:27:59');

-- --------------------------------------------------------

--
-- Table structure for table `pengeluaran`
--

CREATE TABLE `pengeluaran` (
  `id` int(11) NOT NULL,
  `kategori_id` int(11) DEFAULT NULL,
  `deskripsi` varchar(255) DEFAULT NULL,
  `jumlah` decimal(12,2) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `metode_bayar` enum('tunai','transfer') DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengeluaran`
--

INSERT INTO `pengeluaran` (`id`, `kategori_id`, `deskripsi`, `jumlah`, `tanggal`, `metode_bayar`, `created_by`, `created_at`) VALUES
(1, 1, 'menggaji si guru', 500000.00, '2025-08-14', 'transfer', 7, '2025-08-13 20:29:01'),
(2, 6, 'iklan di fesbuk', 500000.00, '2025-08-26', 'transfer', 7, '2025-08-26 19:37:22'),
(3, 1, 'gg', 500000.00, '2025-07-01', 'tunai', 7, '2025-08-27 20:29:05'),
(4, 5, 'gg', 500000.00, '2025-05-09', 'tunai', 7, '2025-08-27 20:29:36');

-- --------------------------------------------------------

--
-- Table structure for table `pesan`
--

CREATE TABLE `pesan` (
  `id` int(11) NOT NULL,
  `pengirim_id` int(11) NOT NULL,
  `penerima_id` int(11) DEFAULT NULL,
  `judul` varchar(255) NOT NULL,
  `isi` text NOT NULL,
  `tipe` enum('personal','broadcast') DEFAULT 'personal',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pesan`
--

INSERT INTO `pesan` (`id`, `pengirim_id`, `penerima_id`, `judul`, `isi`, `tipe`, `created_at`) VALUES
(54, 7, 15, 'gg', 'gg', '', '2025-08-27 20:52:37');

-- --------------------------------------------------------

--
-- Table structure for table `program_les`
--

CREATE TABLE `program_les` (
  `id` int(11) NOT NULL,
  `nama_program` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `tarif_bulanan` decimal(12,2) NOT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `program_les`
--

INSERT INTO `program_les` (`id`, `nama_program`, `deskripsi`, `tarif_bulanan`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Matematika SMA 3x/minggu', 'Program intensif matematika untuk SMA', 800000.00, 'aktif', '2025-08-13 19:32:13', '2025-08-13 19:32:13'),
(2, 'IPA SMA 3x/minggu', 'Program intensif IPA untuk SMA', 800000.00, 'aktif', '2025-08-13 19:35:26', '2025-08-19 17:20:56'),
(3, 'Biologi 5x/minggu', 'Les Biologi ', 500000.00, 'aktif', '2025-08-13 19:49:07', '2025-08-13 19:49:07'),
(4, 'IPS 4x/Minggu', 'IPS', 600000.00, 'aktif', '2025-08-26 19:23:07', '2025-08-26 19:23:07'),
(5, 'Bahasa Inggris SMA 3x/minggu', 'biar bisa enggress\r\n', 700000.00, 'aktif', '2025-08-27 17:24:50', '2025-08-27 17:24:50');

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `no_hp` varchar(15) DEFAULT NULL,
  `program_les_id` int(11) DEFAULT NULL,
  `guru_id` int(11) DEFAULT NULL,
  `status` enum('aktif','keluar') DEFAULT 'aktif',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`id`, `user_id`, `no_hp`, `program_les_id`, `guru_id`, `status`, `created_at`, `updated_at`) VALUES
(3, 9, '08686868688', 1, 3, 'aktif', '2025-08-13 19:42:56', '2025-08-13 19:42:56'),
(4, 11, '088', 3, 4, 'aktif', '2025-08-19 17:32:34', '2025-08-19 17:32:34'),
(5, 13, '098', 2, 5, 'aktif', '2025-08-19 18:11:40', '2025-08-19 18:11:40'),
(6, 15, '0853', 4, 6, 'aktif', '2025-08-26 19:32:59', '2025-08-26 19:32:59'),
(7, 16, '03430', 1, 3, 'aktif', '2025-08-26 19:33:33', '2025-08-26 19:33:33'),
(8, 17, '05943', 2, 5, 'aktif', '2025-08-26 19:34:21', '2025-08-26 19:34:21'),
(9, 18, '0343942', 3, 4, 'aktif', '2025-08-26 19:35:01', '2025-08-26 19:35:01'),
(10, 19, '0349324', 4, 6, 'aktif', '2025-08-26 19:35:45', '2025-08-26 19:35:45'),
(11, 21, '043534095', 4, 6, 'aktif', '2025-08-27 20:16:39', '2025-08-27 20:16:39'),
(12, 23, '46546546', 5, 8, 'aktif', '2025-08-27 17:25:47', '2025-08-27 17:25:47'),
(13, 24, '3495834095', 5, 8, 'aktif', '2025-08-27 17:26:36', '2025-08-27 17:26:36');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','guru','siswa') NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
(7, 'admin', 'admin@admin.com', '$2y$10$8iM9D6p4KJ/hdgrcaVpHcePIiAjjqP2U9cRhWJGiYHDGfb9QkYoXW', 'admin', '2025-08-13 19:40:58', '2025-08-27 21:24:07'),
(8, 'dodik', 'dodik@dodik.com', '$2y$10$V3suGT2qm0UY7v6aOCg2B.5QrLhCN.nMxZUnrlxzzjUbH.XMu9Hry', 'guru', '2025-08-13 19:42:02', '2025-08-19 18:08:43'),
(9, 'siswa', 'siswa@siswa.com', '$2y$10$FMBpk7pY3ikxcEBileJ1A.DZcxOsDgUeC3GZUQld5bsYBjzctQ30O', 'siswa', '2025-08-13 19:42:56', '2025-08-13 19:42:56'),
(10, 'didik', 'didik@didik.com', '$2y$10$8wiuqtg667TKMY9zL4/QzumOpPDhbJKHZORCllxAhmEGkdqoheFdm', 'guru', '2025-08-19 17:07:57', '2025-08-19 17:07:57'),
(11, 'adam', 'adam@adam.com', '$2y$10$Zk71E2b/npzXyk5h/h8/WeSNjLYN2s/avKsTBptV57kijIhFx40XO', 'siswa', '2025-08-19 17:32:34', '2025-08-19 17:32:34'),
(12, 'dodo', 'dodo@dodo.com', '$2y$10$qxRTx0Wt8EgtDdS6g5FtHuKs7N2RJPXxD4kfF1QbvSvxbhVhLmdIe', 'guru', '2025-08-19 18:10:45', '2025-08-19 18:10:45'),
(13, 'amel', 'amel@amel.com', '$2y$10$WFuMbhYeDB8YrtmBVaGzme2EhVFwJMDgYOqr5hOlq28dOBLT/SvN2', 'siswa', '2025-08-19 18:11:40', '2025-08-19 18:11:40'),
(14, 'didi', 'didi@didi.com', '$2y$10$QIk4EIRAYRfV0pK2p1Za/eA9ECT7/DpwdY9IKuxBplATvGm2Z6mLW', 'guru', '2025-08-26 19:22:08', '2025-08-26 19:22:08'),
(15, 'agus', 'agus@agus.com', '$2y$10$.lA/2YoI8n65.hgF4I0emeZEyyegCYD98p59XFbho5t4UsHLkZsYi', 'siswa', '2025-08-26 19:32:59', '2025-08-26 19:32:59'),
(16, 'sisi', 'sisi@sisi.com', '$2y$10$W7m0Ke6p3L7iJmvcdxzlyOkAiFLZcq9RZxr30FOcO4cDgqd1/anoS', 'siswa', '2025-08-26 19:33:33', '2025-08-26 19:33:33'),
(17, 'yono', 'yono@yono.com', '$2y$10$jz9BZa1aPEFm6wn9B9SCfu/KzuAIIHTvnUUzRpjJPerLaHECW1WCy', 'siswa', '2025-08-26 19:34:21', '2025-08-26 19:34:21'),
(18, 'lala', 'lala@lala.com', '$2y$10$ihRWATrSereXxnvOEJu1S.H1UZ3Pe5u6GmEK1rJPPUmG66jDGJBu.', 'siswa', '2025-08-26 19:35:01', '2025-08-26 19:35:01'),
(19, 'denis', 'denis@denis.com', '$2y$10$eZlvdCrHtDQeY098fHfCBOGV53w8GmjZdXZ7WliIC2tIdq85LSRVC', 'siswa', '2025-08-26 19:35:45', '2025-08-26 19:35:45'),
(21, 'upin', 'upin@upin.com', '$2y$10$ig32gvIjHAmqWnyuV5zBsOU6978dHSCNHsA/ufzWZqsgsU1k5Upue', 'siswa', '2025-08-27 20:16:39', '2025-08-27 20:16:39'),
(22, 'dede', 'dede@dede.com', '$2y$10$SrigSAC5oSk8W87Zf.j.fekiB3uBq/c4pns7OSPvDaF6RXfoY9tPS', 'guru', '2025-08-27 17:23:35', '2025-08-27 17:23:35'),
(23, 'ipin', 'ipin@ipin.com', '$2y$10$JG5NMRMBqYd30zSmyKBlQ.Nh5L1R96CyQxZrHaCCrscARa74CNV.C', 'siswa', '2025-08-27 17:25:47', '2025-08-27 17:25:47'),
(24, 'epen', 'epen@epen.com', '$2y$10$nEyJEkjUcx/7IE0GYoRP6.Krl5jx1yNTM7q8DyfpkjNzvjTFdMPg.', 'siswa', '2025-08-27 17:26:36', '2025-08-27 17:26:36');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `guru`
--
ALTER TABLE `guru`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `fk_guru_program` (`program_les_id`);

--
-- Indexes for table `kategori_pengeluaran`
--
ALTER TABLE `kategori_pengeluaran`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `siswa_id` (`siswa_id`),
  ADD KEY `guru_id` (`guru_id`),
  ADD KEY `confirmed_by` (`confirmed_by`);

--
-- Indexes for table `pengeluaran`
--
ALTER TABLE `pengeluaran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kategori_id` (`kategori_id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `pesan`
--
ALTER TABLE `pesan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pengirim_id` (`pengirim_id`),
  ADD KEY `penerima_id` (`penerima_id`);

--
-- Indexes for table `program_les`
--
ALTER TABLE `program_les`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `program_les_id` (`program_les_id`),
  ADD KEY `guru_id` (`guru_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `guru`
--
ALTER TABLE `guru`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `kategori_pengeluaran`
--
ALTER TABLE `kategori_pengeluaran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `pengeluaran`
--
ALTER TABLE `pengeluaran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pesan`
--
ALTER TABLE `pesan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `program_les`
--
ALTER TABLE `program_les`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `guru`
--
ALTER TABLE `guru`
  ADD CONSTRAINT `fk_guru_program` FOREIGN KEY (`program_les_id`) REFERENCES `program_les` (`id`),
  ADD CONSTRAINT `guru_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pembayaran_ibfk_2` FOREIGN KEY (`guru_id`) REFERENCES `guru` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pembayaran_ibfk_3` FOREIGN KEY (`confirmed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `pengeluaran`
--
ALTER TABLE `pengeluaran`
  ADD CONSTRAINT `pengeluaran_ibfk_1` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_pengeluaran` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pengeluaran_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `pesan`
--
ALTER TABLE `pesan`
  ADD CONSTRAINT `pesan_ibfk_1` FOREIGN KEY (`pengirim_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pesan_ibfk_2` FOREIGN KEY (`penerima_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `siswa`
--
ALTER TABLE `siswa`
  ADD CONSTRAINT `siswa_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `siswa_ibfk_2` FOREIGN KEY (`program_les_id`) REFERENCES `program_les` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `siswa_ibfk_3` FOREIGN KEY (`guru_id`) REFERENCES `guru` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
