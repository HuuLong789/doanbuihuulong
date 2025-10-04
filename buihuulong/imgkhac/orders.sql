-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 30, 2025 at 07:43 PM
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
-- Database: `sanpham`
--

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `ten_sp` varchar(255) DEFAULT NULL,
  `so_luong` int(11) DEFAULT NULL,
  `gia` decimal(10,2) DEFAULT NULL,
  `ho_ten` varchar(255) DEFAULT NULL,
  `dia_chi` text DEFAULT NULL,
  `sdt` varchar(20) DEFAULT NULL,
  `ngay_dat` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `ten_sp`, `so_luong`, `gia`, `ho_ten`, `dia_chi`, `sdt`, `ngay_dat`) VALUES
(16, 'nhac remix', 1, 250000.00, 'qá', '2', '2', '2025-05-30 18:05:13'),
(17, 'nhac EDM', 1, 320000.00, 'qá', 'gff', '0987654321', '2025-05-30 21:45:29'),
(18, 'nhac houselak', 1, 450000.00, 'qá', 'gff', '0987654321', '2025-05-30 21:45:29'),
(19, 'nhac EDM', 5, 320000.00, 'qá', 'uy', '111111111111', '2025-05-30 23:16:05'),
(20, 'nhac houselak', 1, 450000.00, 'qá', 'uy', '111111111111', '2025-05-30 23:16:05'),
(21, 'nhac EDM', 1, 320000.00, 'qá', 'EWE', '1234567890', '2025-05-31 00:21:36');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
