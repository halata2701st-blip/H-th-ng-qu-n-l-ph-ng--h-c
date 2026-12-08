-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 17, 2026 at 07:55 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `quan`
--

-- --------------------------------------------------------

--
-- Table structure for table `lich_muon_phong`
--

CREATE TABLE `lich_muon_phong` (
  `ma_lich` int NOT NULL,
  `ma_phong` varchar(20) DEFAULT NULL,
  `id_nguoi_dung` int DEFAULT NULL,
  `ngay_su_dung` date NOT NULL,
  `tiet_bat_dau` int NOT NULL,
  `tiet_ket_thuc` int NOT NULL,
  `muc_dich` varchar(255) DEFAULT NULL,
  `trang_thai_duyet` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `nguoi_dung`
--

CREATE TABLE `nguoi_dung` (
  `id_nguoi_dung` int NOT NULL,
  `ten_dang_nhap` varchar(50) NOT NULL,
  `mat_khau` varchar(255) NOT NULL,
  `ho_ten` varchar(100) NOT NULL,
  `vai_tro` varchar(50) NOT NULL,
  `don_vi` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `phong_hoc`
--

CREATE TABLE `phong_hoc` (
  `ma_phong` varchar(20) NOT NULL,
  `ten_phong` varchar(50) NOT NULL,
  `ma_toa` varchar(10) DEFAULT NULL,
  `suc_chua` int NOT NULL,
  `loai_phong` varchar(50) DEFAULT NULL,
  `trang_thai` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `thiet_bi`
--

CREATE TABLE `thiet_bi` (
  `ma_thiet_bi` int NOT NULL,
  `ten_thiet_bi` varchar(100) NOT NULL,
  `so_luong` int NOT NULL,
  `tinh_trang` varchar(50) DEFAULT NULL,
  `ma_phong` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `toa_nha`
--

CREATE TABLE `toa_nha` (
  `ma_toa` varchar(10) NOT NULL,
  `ten_toa` varchar(100) NOT NULL,
  `so_tang` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `lich_muon_phong`
--
ALTER TABLE `lich_muon_phong`
  ADD PRIMARY KEY (`ma_lich`),
  ADD KEY `ma_phong` (`ma_phong`),
  ADD KEY `id_nguoi_dung` (`id_nguoi_dung`);

--
-- Indexes for table `nguoi_dung`
--
ALTER TABLE `nguoi_dung`
  ADD PRIMARY KEY (`id_nguoi_dung`),
  ADD UNIQUE KEY `ten_dang_nhap` (`ten_dang_nhap`);

--
-- Indexes for table `phong_hoc`
--
ALTER TABLE `phong_hoc`
  ADD PRIMARY KEY (`ma_phong`),
  ADD KEY `ma_toa` (`ma_toa`);

--
-- Indexes for table `thiet_bi`
--
ALTER TABLE `thiet_bi`
  ADD PRIMARY KEY (`ma_thiet_bi`),
  ADD KEY `ma_phong` (`ma_phong`);

--
-- Indexes for table `toa_nha`
--
ALTER TABLE `toa_nha`
  ADD PRIMARY KEY (`ma_toa`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `lich_muon_phong`
--
ALTER TABLE `lich_muon_phong`
  MODIFY `ma_lich` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `nguoi_dung`
--
ALTER TABLE `nguoi_dung`
  MODIFY `id_nguoi_dung` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `thiet_bi`
--
ALTER TABLE `thiet_bi`
  MODIFY `ma_thiet_bi` int NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `lich_muon_phong`
--
ALTER TABLE `lich_muon_phong`
  ADD CONSTRAINT `lich_muon_phong_ibfk_1` FOREIGN KEY (`ma_phong`) REFERENCES `phong_hoc` (`ma_phong`),
  ADD CONSTRAINT `lich_muon_phong_ibfk_2` FOREIGN KEY (`id_nguoi_dung`) REFERENCES `nguoi_dung` (`id_nguoi_dung`);

--
-- Constraints for table `phong_hoc`
--
ALTER TABLE `phong_hoc`
  ADD CONSTRAINT `phong_hoc_ibfk_1` FOREIGN KEY (`ma_toa`) REFERENCES `toa_nha` (`ma_toa`);

--
-- Constraints for table `thiet_bi`
--
ALTER TABLE `thiet_bi`
  ADD CONSTRAINT `thiet_bi_ibfk_1` FOREIGN KEY (`ma_phong`) REFERENCES `phong_hoc` (`ma_phong`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
