-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 20, 2025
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
-- Create database if not exists and use it
--

CREATE DATABASE IF NOT EXISTS `rental_ps` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `rental_ps`;

-- --------------------------------------------------------

--
-- Drop existing tables if they exist
--

DROP TABLE IF EXISTS `transaksi`;
DROP TABLE IF EXISTS `ps_list`;
DROP TABLE IF EXISTS `users`;

-- --------------------------------------------------------

--
-- Table structure for table `ps_list`
--

CREATE TABLE `ps_list` (
  `id` int(11) NOT NULL,
  `nama_ps` varchar(50) NOT NULL,
  `harga_per_jam` int(11) NOT NULL,
  `status` enum('tersedia','digunakan','maintenance') DEFAULT 'tersedia'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ps_list`
--

INSERT INTO `ps_list` (`id`, `nama_ps`, `harga_per_jam`, `status`) VALUES
(1, 'PS2', 5000, 'tersedia'),
(2, 'PS3', 7000, 'tersedia'),
(3, 'PS4', 10000, 'tersedia'),
(4, 'PS5', 15000, 'tersedia');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL,
  `level` enum('nonmember','reguler','gold') DEFAULT 'nonmember',
  `role` enum('user','admin') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `level`, `role`) VALUES
(1, 'admin', 'admin123', 'gold', 'admin'),
(2, 'krissspt', '1234', 'gold', 'user'),
(3, 'Kr1ss', 'Krisna', 'gold', 'user'),
(4, 'Kr1ssw', '123', 'reguler', 'user'),
(5, 'demo_user', 'demo123', 'nonmember', 'user');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `id_ps` int(11) NOT NULL,
  `lama_sewa` float NOT NULL,
  `total_bayar` double NOT NULL,
  `cashback` double NOT NULL,
  `total_asli` double NOT NULL,
  `waktu_mulai` datetime DEFAULT NULL,
  `waktu_selesai` datetime DEFAULT NULL,
  `status` enum('menunggu','aktif','selesai') DEFAULT 'menunggu',
  `tanggal_transaksi` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping sample data for table `transaksi` (untuk demo)
--

INSERT INTO `transaksi` (`id`, `user_id`, `id_ps`, `lama_sewa`, `total_bayar`, `cashback`, `total_asli`, `waktu_mulai`, `waktu_selesai`, `status`, `tanggal_transaksi`) VALUES
(1, 2, 3, 2, 19000, 1000, 20000, '2025-08-20 10:00:00', '2025-08-20 12:00:00', 'selesai', '2025-08-20 09:45:00'),
(2, 3, 4, 1, 14250, 750, 15000, '2025-08-20 14:00:00', NULL, 'aktif', '2025-08-20 13:30:00'),
(3, 4, 2, 3, 20580, 420, 21000, NULL, NULL, 'menunggu', '2025-08-20 15:00:00'),
(4, 5, 1, 1, 5000, 0, 5000, NULL, NULL, 'menunggu', '2025-08-20 15:30:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ps_list`
--
ALTER TABLE `ps_list`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_user` (`user_id`),
  ADD KEY `fk_ps` (`id_ps`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ps_list`
--
ALTER TABLE `ps_list`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `fk_ps` FOREIGN KEY (`id_ps`) REFERENCES `ps_list` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;