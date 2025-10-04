-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 30, 2025 at 07:44 PM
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
-- Table structure for table `thongtin`
--

CREATE TABLE `thongtin` (
  `id` int(11) NOT NULL,
  `tieu_de` varchar(255) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `noi_dung` text DEFAULT NULL,
  `ngay_dang` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `thongtin`
--

INSERT INTO `thongtin` (`id`, `tieu_de`, `image_url`, `noi_dung`, `ngay_dang`) VALUES
(1, 'Bùng cháy cùng âm nhạc', 'images/3.jpg', 'Theo thông tin được ban tổ chức chia sẻ trong buổi họp báo hôm 11/5 tại TP HP, sự kiện sẽ diễn ra tại khu thành Phố thủy Nguyên( Hải Phòng). Đây là phiên bản thứ 9, cũng là lần trở lại miền Bắc của Pepsi Ravolution sau gần 5 năm.', '2025-05-01'),
(3, '(PLVN) -  Tối 26/4, đêm nhạc mang tên The East Live Concert diễn ra tại Quảng trường Thống Nhất – TPHải Dương (tỉnh Hải Dương) thu hút sự tham gia của hàng ngàn khán giả trong và ngoài tỉnh Hải Dương.', 'images/4.jpg', 'Sự kiện nằm trong chuỗi hoạt động chào mừng kỷ niệm 50 năm Giải phóng miền Nam – Thống nhất đất nước (30/4/1975 – 30/4/2025) tại TP Hải Dương, do Trung Tâm Văn hóa, thể thao và Truyền thông TP Hải Dương chủ trì tổ chức.Lấy chủ đề “Hướng về phía Đông”, đêm nhạc mang tên The East Live Concert mang đến một hành trình cảm xúc lấy cảm hứng từ hoa hướng dương – loài hoa luôn hướng về mặt trời, biểu tượng cho sự sống mãnh liệt, trí tuệ, niềm tin và khát vọng không ngừng vươn lên...\r\n\r\n', NULL),
(4, 'Yuki no Hana', 'images/5.jpg', 'Yuki no Hana là bài nhạc Anime hay nhất trong tác phẩm kinh điển, lấy nước mắt của người xem – Mộ Đom Đóm. Bộ phim tái hiện tác động mà chiến tranh phi nhân đạo gây nên, dẫn đến bao nỗi đau cho người dân vô tội. Ở hoàn cảnh sự đói khổ giày vò, con người trở nên vô cảm với đồng loại của mình thì tình cảm giữa hai anh em mồ côi lại vụt sáng.', '2025-04-30');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `thongtin`
--
ALTER TABLE `thongtin`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `thongtin`
--
ALTER TABLE `thongtin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
