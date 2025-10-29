-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3308
-- Generation Time: Apr 16, 2023 at 08:51 PM
-- Server version: 5.7.33
-- PHP Version: 8.1.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `accounting_last`
--

-- --------------------------------------------------------

--
-- Table structure for table `vacationgeneral`
--

CREATE TABLE `vacationgeneral` (
  `id` int(11) NOT NULL,
  `created_by` int(11) NOT NULL,
  `title` char(255) NOT NULL,
  `days` tinyint(4) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `vacationgeneral`
--

INSERT INTO `vacationgeneral` (`id`, `created_by`, `title`, `days`, `created_at`, `updated_at`) VALUES
(2, 30, '3eed', 5, '2023-04-16 16:00:14', '2023-04-16 16:00:51');

-- --------------------------------------------------------

--
-- Table structure for table `vacationtypes`
--

CREATE TABLE `vacationtypes` (
  `id` tinyint(4) NOT NULL,
  `title` text NOT NULL,
  `created_by` int(11) NOT NULL,
  `icon` char(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `vacationtypes`
--

INSERT INTO `vacationtypes` (`id`, `title`, `created_by`, `icon`, `created_at`, `updated_at`) VALUES
(1, 'annual leave', 30, '941681245894.png', '2023-04-07 13:32:25', '2023-04-11 20:44:54'),
(2, 'emergency', 30, '961681244753.png', '2023-04-07 13:33:19', '2023-04-07 13:33:19'),
(3, 'sick', 30, '961681244753.png', '2023-04-07 13:33:32', '2023-04-07 13:33:32'),
(4, 'marriage', 30, '961681244753.png', '2023-04-07 13:33:59', '2023-04-07 13:33:59'),
(5, 'maternity', 30, '961681244753.png', '2023-04-07 13:35:10', '2023-04-07 13:49:03'),
(6, 'unpaid leave', 30, '961681244753.png', '2023-04-07 13:35:38', '2023-04-07 13:35:38'),
(7, 'military service', 30, '961681244753.png', '2023-04-07 13:36:11', '2023-04-07 13:36:11'),
(8, 'test', 30, '961681244753.png', '2023-04-11 20:25:53', '2023-04-11 20:25:53'),
(9, 'xxxx', 30, '111681245403.png', '2023-04-11 20:36:43', '2023-04-11 20:36:43');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `vacationgeneral`
--
ALTER TABLE `vacationgeneral`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vacationtypes`
--
ALTER TABLE `vacationtypes`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `vacationgeneral`
--
ALTER TABLE `vacationgeneral`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `vacationtypes`
--
ALTER TABLE `vacationtypes`
  MODIFY `id` tinyint(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
