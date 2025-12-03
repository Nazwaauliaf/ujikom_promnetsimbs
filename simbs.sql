-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 03, 2025 at 12:58 PM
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
-- Database: `simbs`
--

-- --------------------------------------------------------

--
-- Table structure for table `data_buku`
--

CREATE TABLE `data_buku` (
  `id_buku` int(100) NOT NULL,
  `nama_buku` varchar(50) NOT NULL,
  `deskripsi` varchar(100) NOT NULL,
  `id_kategori` varchar(255) NOT NULL,
  `tahun_terbit` varchar(100) NOT NULL,
  `tanggal_input` varchar(100) NOT NULL,
  `penulis` varchar(50) NOT NULL,
  `harga` int(11) DEFAULT NULL,
  `cover_buku` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `data_buku`
--

INSERT INTO `data_buku` (`id_buku`, `nama_buku`, `deskripsi`, `id_kategori`, `tahun_terbit`, `tanggal_input`, `penulis`, `harga`, `cover_buku`) VALUES
(1, 'Teluk Alaska', 'Teluk Alaska menceritakan kisah remaja tentang Anastasia Mysha yang pendiam dan sering di-bully, ser', '1', '2021-07-19', '2025-11-28', ' Eka Aryani ', 85000, 'cover1.jpg'),
(6, 'Filosofi Teras', 'Buku Filosofi Teras adalah panduan praktis tentang filsafat Yunani-Romawi kuno yang disebut Stoikism', '2', '2022-09-25', '2025-11-05', 'Henry Manampiring', 90000, 'cover3.jpg'),
(7, '172 Days', 'Novel 172 Days adalah kisah nyata perjalanan cinta Nadzira yang mengenai pernikahannya dengan Ameer ', '1', '2023-01-18', '2025-11-04', 'Nadzira Shafa', 80000, 'cover2.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `data_kategori`
--

CREATE TABLE `data_kategori` (
  `id_kategori` int(100) NOT NULL,
  `nama_kategori` varchar(225) NOT NULL,
  `tanggal_input` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `data_kategori`
--

INSERT INTO `data_kategori` (`id_kategori`, `nama_kategori`, `tanggal_input`) VALUES
(1, 'Fiksi', ''),
(2, 'Non-Fiksi', '');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(100) NOT NULL,
  `username` varchar(150) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `username`, `email`, `password`) VALUES
(2, 'awa', 'nazwa@gmail.com', '$2y$10$dd1rbaSp3e.XKLKJeA4Yj.Ls7L5goEVSTBs3QW/C4YsRYD0gMuJZ6'),
(4, 'intan', 'intan@gmail.com', '$2y$10$FSQL5eKT/OGAyH8dPWLlBOlAWv5APLv93pKaiAeJ1T5kqVoQ1A8xi'),
(7, 'fermata', 'ferma@gmail.com', '$2y$10$9SYGaN5b2wlQj/pXiIdKHO31BqZSZ518YlGEfWj6hEjhVA1XKpunO');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `data_buku`
--
ALTER TABLE `data_buku`
  ADD PRIMARY KEY (`id_buku`) USING BTREE;

--
-- Indexes for table `data_kategori`
--
ALTER TABLE `data_kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `data_buku`
--
ALTER TABLE `data_buku`
  MODIFY `id_buku` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `data_kategori`
--
ALTER TABLE `data_kategori`
  MODIFY `id_kategori` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
