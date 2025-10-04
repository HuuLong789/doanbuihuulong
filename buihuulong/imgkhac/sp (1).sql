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
-- Table structure for table `sp`
--

CREATE TABLE `sp` (
  `ID` int(11) NOT NULL,
  `ma_sp` int(50) NOT NULL,
  `ten_sp` varchar(50) NOT NULL,
  `gia_sp` double NOT NULL,
  `anh_sp` varchar(50) NOT NULL,
  `the_loai` varchar(10) NOT NULL,
  `giam_gia` int(11) DEFAULT 0,
  `mo_ta` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `sp`
--

INSERT INTO `sp` (`ID`, `ma_sp`, `ten_sp`, `gia_sp`, `anh_sp`, `the_loai`, `giam_gia`, `mo_ta`) VALUES
(1, 1, 'nhac EDM', 400000, 'images/3.jpg', 'EDM', 20, 'là thẻ loại nhạc giúp thư giãn tinh thần sau mệt mổi'),
(2, 2, 'nhac remix', 500000, 'images/1.jpg', 'Remix', 50, NULL),
(3, 3, 'nhac houselak', 500000, 'images/2.jpg', 'houselak', 10, NULL),
(11, 1, 'nhac EDM', 400000, 'images/3.jpg', 'EDM', 20, 'là thẻ loại nhạc giúp thư giãn tinh thần sau mệt mổi'),
(12, 3, 'nhac houselak', 500000, 'images/2.jpg', 'houselak', 10, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `sp`
--
ALTER TABLE `sp`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `sp`
--
ALTER TABLE `sp`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
