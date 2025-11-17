-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 17 نوفمبر 2025 الساعة 14:54
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `jablh`
--

-- --------------------------------------------------------

--
-- بنية الجدول `logindata`
--

CREATE TABLE `logindata` (
  `id` smallint(11) NOT NULL,
  `username` text NOT NULL,
  `password` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `logindata`
--

INSERT INTO `logindata` (`id`, `username`, `password`) VALUES
(1, 'mo_31_m', 'mo31m'),
(2, 'mo_31_m', 'mo31m'),
(6, 'mohammed1', '1234'),
(8, 'Marzoq', '2005'),
(9, 'Marzoq2', '2005'),
(10, 'TTT', '1234'),
(11, 'Mohannad Nabil Ahmed', '123456'),
(12, 'mo_361_m', '$2y$10$M7FKncJiA89aKqojidDYs.m7UEoE64vaSHrk.n7lzpbVI1m6Jy3ce');

-- --------------------------------------------------------

--
-- بنية الجدول `signupdata`
--

CREATE TABLE `signupdata` (
  `id` smallint(1) NOT NULL,
  `username` text NOT NULL,
  `password` text NOT NULL,
  `confirmPassword` text NOT NULL,
  `email` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- بنية الجدول `gallery_items`
--

CREATE TABLE `gallery_items` (
  `id` int(11) NOT NULL,
  `category` enum('clothes','arms','houses','inscriptions','currencies') NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `signupdata`
--

INSERT INTO `signupdata` (`id`, `username`, `password`, `confirmPassword`, `email`) VALUES
(3, 'mo_31_', '$2y$10$M7Af45GnHOxQouYDZCBkGenDqwYr1KHoTZ1Hl2bDNbiGhDfAtntau', '', 'djuhd@gmail.com'),
(4, 'mrzooq', '1234', '', 'mrzooq@gmail.com'),
(5, 'mohammed', '1234', '', 'mohammed@gmail.com'),
(6, 'mohammed1', '1234', '', 'mohammed1@gmail.com'),
(8, 'Marzoq', '2005', '', 'Marzoq@gmail.com'),
(9, 'Marzoq2', '2005', '', 'Marzoq2@gmail.com'),
(10, 'TTT', '1234', '', 'TTT@GAMIL.COM'),
(11, 'Mohannad Nabil Ahmed', '123456', '', 'mo_31_m@gmail.com'),
(12, 'mo_361_m', '$2y$10$M7FKncJiA89aKqojidDYs.m7UEoE64vaSHrk.n7lzpbVI1m6Jy3ce', '', 'mo_361_m@gmail.com');

--
-- القوادح `signupdata`
--
DELIMITER $$
CREATE TRIGGER `adddatatologi` AFTER INSERT ON `signupdata` FOR EACH ROW BEGIN
    INSERT INTO logindata (id , username, password)
    VALUES (NEW.id, NEW.username, NEW.password);
END
$$
DELIMITER ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `logindata`
--
ALTER TABLE `logindata`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `signupdata`
--
ALTER TABLE `signupdata`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery_items`
--
ALTER TABLE `gallery_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_idx` (`category`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `logindata`
--
ALTER TABLE `logindata`
  MODIFY `id` smallint(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `signupdata`
--
ALTER TABLE `signupdata`
  MODIFY `id` smallint(1) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `gallery_items`
--
ALTER TABLE `gallery_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
