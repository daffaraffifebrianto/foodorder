-- phpMyAdmin SQL Dump
-- version 5.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 12, 2026 at 07:22 AM
-- Server version: 10.4.11-MariaDB
-- PHP Version: 7.4.3

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `food_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `detail_pesanan`
--

CREATE TABLE `detail_pesanan` (
  `id_detail` int(11) NOT NULL,
  `id_pesanan` int(11) NOT NULL,
  `id_menu` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `detail_pesanan`
--

INSERT INTO `detail_pesanan` (`id_detail`, `id_pesanan`, `id_menu`, `jumlah`, `subtotal`) VALUES
(1, 1, 1, 1, '15000.00'),
(2, 1, 5, 1, '8000.00'),
(3, 2, 1, 1, '15000.00'),
(4, 2, 5, 1, '8000.00'),
(5, 3, 1, 1, '15000.00'),
(6, 3, 5, 1, '8000.00'),
(7, 4, 1, 1, '15000.00'),
(8, 4, 5, 1, '8000.00'),
(9, 5, 1, 1, '15000.00'),
(10, 5, 2, 1, '12000.00'),
(11, 5, 5, 2, '16000.00'),
(12, 6, 5, 1, '8000.00'),
(13, 7, 1, 1, '15000.00'),
(14, 7, 5, 1, '8000.00'),
(15, 8, 1, 1, '15000.00'),
(16, 8, 5, 1, '8000.00'),
(17, 9, 1, 1, '15000.00'),
(18, 9, 4, 1, '5000.00'),
(19, 10, 1, 1, '15000.00'),
(20, 10, 4, 1, '5000.00');

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `id_menu` int(11) NOT NULL,
  `nama_menu` varchar(100) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `harga` decimal(12,2) NOT NULL,
  `stok` int(11) NOT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`id_menu`, `nama_menu`, `kategori`, `harga`, `stok`, `deskripsi`) VALUES
(1, 'Nasi Goreng', 'Makanan', '15000.00', 11, 'Nasi goreng spesial'),
(2, 'Mie Ayam', 'Makanan', '12000.00', 14, 'Mie ayam lezat'),
(3, 'Ayam Geprek', 'Makanan', '18000.00', 20, 'Ayam geprek pedas'),
(4, 'Es Teh', 'Minuman', '5000.00', 28, 'Es teh manis'),
(5, 'Jus Jeruk', 'Minuman', '8000.00', 0, 'Jus jeruk segar'),
(7, 'burger sepesial', 'Makanan', '15000.00', 10, ''),
(8, 'pizza', 'Makanan', '20000.00', 10, ''),
(9, 'juice apel', 'Minuman', '10000.00', 10, '');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `id_pesanan` int(11) NOT NULL,
  `nama_pelanggan` varchar(100) NOT NULL,
  `tanggal_pesanan` datetime DEFAULT current_timestamp(),
  `total_harga` decimal(12,2) NOT NULL,
  `status_pesanan` varchar(30) DEFAULT 'Diproses'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pesanan`
--

INSERT INTO `pesanan` (`id_pesanan`, `nama_pelanggan`, `tanggal_pesanan`, `total_harga`, `status_pesanan`) VALUES
(1, 'NISA', '2026-12-11 07:22:13', '23000.00', 'Diproses'),
(2, 'NISA', '2026-12-11 07:24:12', '23000.00', 'Diproses'),
(3, 'NISA', '2026-12-11 07:25:32', '23000.00', 'Diproses'),
(4, 'NISA', '2026-12-11 07:28:07', '23000.00', 'Diproses'),
(5, 'ica', '2026-12-11 07:37:44', '43000.00', 'Diproses'),
(6, 'ica', '2026-12-11 07:44:53', '8000.00', 'Diproses'),
(7, 'ica', '2026-12-11 07:51:49', '23000.00', 'Diproses'),
(8, 'ica', '2026-12-12 12:07:16', '23000.00', 'Diproses'),
(9, 'raffi', '2026-12-12 12:09:53', '20000.00', 'Diproses'),
(10, 'raffi', '2026-12-12 12:18:24', '20000.00', 'Diproses');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_pesanan` (`id_pesanan`),
  ADD KEY `id_menu` (`id_menu`);

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id_menu`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id_pesanan`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `id_menu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id_pesanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD CONSTRAINT `detail_pesanan_ibfk_1` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`),
  ADD CONSTRAINT `detail_pesanan_ibfk_2` FOREIGN KEY (`id_menu`) REFERENCES `menu` (`id_menu`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
