-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 04, 2025 at 06:16 AM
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
-- Database: `toko_sejahtera`
--

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` int(11) NOT NULL,
  `nama_pelanggan` varchar(100) NOT NULL,
  `no_hp` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `nama_pelanggan`, `no_hp`) VALUES
(1, 'Andi Wijaya', '081234567890'),
(2, 'Budi Santoso', '081345678901'),
(3, 'Citra Dewi', '081456789012'),
(4, 'Dewi Lestari', '081567890123'),
(5, 'Eko Prasetyo', '081678901234'),
(6, 'Fira Ramadhani', '081789012345'),
(7, 'Gilang Permata', '081890123456'),
(8, 'Hani Fitriani', '081901234567'),
(9, 'Indra Maulana', '082012345678'),
(10, 'Joko Susilo', '082123456789'),
(11, 'riyan', '089765263787'),
(12, 'riyan', '089765263787');

-- --------------------------------------------------------

--
-- Table structure for table `penjualan`
--

CREATE TABLE `penjualan` (
  `id_penjualan` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `id_pelanggan` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `jumlah` int(11) NOT NULL,
  `total_harga` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `penjualan`
--

INSERT INTO `penjualan` (`id_penjualan`, `id_produk`, `id_pelanggan`, `tanggal`, `jumlah`, `total_harga`) VALUES
(1, 1, 3, '2025-03-10', 2, 10000),
(2, 5, 1, '2025-03-11', 3, 42000),
(3, 2, 7, '2025-03-12', 1, 12000),
(4, 6, 4, '2025-03-13', 5, 10000),
(5, 10, 2, '2025-03-14', 2, 30000),
(6, 3, 9, '2025-03-15', 1, 8000),
(7, 8, 5, '2025-03-16', 2, 20000),
(8, 4, 10, '2025-03-17', 1, 18000),
(9, 7, 6, '2025-03-18', 4, 12000),
(10, 8, 8, '2025-03-19', 3, 30000),
(11, 1, 9, '2025-12-02', 6, 30000),
(12, 6, 9, '2025-12-02', 3, 6000),
(16, 5, 5, '2025-12-03', 2, 28000),
(17, 1, 1, '2025-12-04', 2, 10000);

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id_produk` int(11) NOT NULL,
  `nama_produk` varchar(100) NOT NULL,
  `harga` int(11) NOT NULL,
  `stok` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id_produk`, `nama_produk`, `harga`, `stok`) VALUES
(1, 'Sabun Mandi', 5000, 92),
(2, 'Shampoo', 12000, 80),
(3, 'Pasta Gigi', 8000, 90),
(4, 'Minyak Goreng 1L', 18000, 50),
(5, 'Beras 1kg', 14000, 198),
(6, 'Teh Celup', 2000, 297),
(7, 'Kopi Sachet', 3000, 250),
(8, 'Roti Tawar', 10000, 57),
(9, 'Telur Ayam (1 butir)', 3000, 506),
(10, 'Gula Pasir 1kg', 15000, 120),
(11, 'minyak sania', 32000, 30),
(12, 'w', 12, 1),
(13, 'minyak sania', 3455, 122),
(14, 'minyak sania', 400000, 12);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`);

--
-- Indexes for table `penjualan`
--
ALTER TABLE `penjualan`
  ADD PRIMARY KEY (`id_penjualan`),
  ADD KEY `id_produk` (`id_produk`),
  ADD KEY `id_pelanggan` (`id_pelanggan`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `penjualan`
--
ALTER TABLE `penjualan`
  MODIFY `id_penjualan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `penjualan`
--
ALTER TABLE `penjualan`
  ADD CONSTRAINT `penjualan_ibfk_1` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON DELETE CASCADE,
  ADD CONSTRAINT `penjualan_ibfk_2` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
