-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3308
-- Generation Time: May 18, 2023 at 03:54 PM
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
-- Database: `accounting_5_10`
--

-- --------------------------------------------------------

--
-- Table structure for table `chart_of_accounts`
--

CREATE TABLE `chart_of_accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_ar` text COLLATE utf8mb4_unicode_ci,
  `code` int(11) NOT NULL DEFAULT '0',
  `type` int(11) NOT NULL DEFAULT '0',
  `sub_type` int(11) NOT NULL DEFAULT '0',
  `is_enabled` int(11) NOT NULL DEFAULT '1',
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_by` int(11) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `category` tinyint(4) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chart_of_accounts`
--

INSERT INTO `chart_of_accounts` (`id`, `name`, `name_ar`, `code`, `type`, `sub_type`, `is_enabled`, `description`, `created_by`, `created_at`, `updated_at`, `category`) VALUES
(1, 'Accounts Receivable', NULL, 120, 1, 1, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', 1),
(2, 'Computer Equipment', NULL, 160, 1, 2, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', 1),
(3, 'Office Equipment', NULL, 150, 1, 2, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', 1),
(4, 'Inventory', NULL, 140, 1, 3, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', 1),
(5, 'Budget - Finance Staff', NULL, 857, 1, 6, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', 1),
(6, 'Accumulated Depreciation', NULL, 170, 1, 7, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', 1),
(7, 'Accounts Payable', NULL, 200, 2, 8, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', 1),
(8, 'Accruals', NULL, 205, 2, 8, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', 1),
(9, 'Office Equipment', NULL, 150, 2, 8, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', 1),
(10, 'Clearing Account', NULL, 855, 2, 8, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', 1),
(11, 'Employee Benefits Payable', NULL, 235, 2, 8, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', 1),
(12, 'Employee Deductions payable', NULL, 236, 2, 8, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', 1),
(13, 'Historical Adjustments', NULL, 255, 2, 8, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', 1),
(14, 'Revenue Received in Advance', NULL, 835, 2, 8, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', 1),
(15, 'Rounding', NULL, 260, 2, 8, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', 1),
(16, 'Costs of Goods Sold', NULL, 500, 3, 11, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', 1),
(17, 'Advertising', NULL, 600, 3, 12, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', 1),
(18, 'Automobile Expenses', NULL, 644, 3, 12, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', 1),
(19, 'Bad Debts', NULL, 684, 3, 12, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', 1),
(20, 'Bank Revaluations', NULL, 810, 3, 12, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', 1),
(21, 'Bank Service Charges', NULL, 605, 3, 12, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', 1),
(22, 'Consulting & Accounting', NULL, 615, 3, 12, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', 1),
(23, 'Depreciation', NULL, 700, 3, 12, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', 1),
(24, 'General Expenses', NULL, 628, 3, 12, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', 1),
(25, 'Interest Income', NULL, 460, 4, 13, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', 1),
(26, 'Other Revenue', NULL, 470, 4, 13, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', 1),
(27, 'Purchase Discount', NULL, 475, 4, 13, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', 1),
(28, 'Sales', NULL, 400, 4, 13, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', 1),
(29, 'Common Stock', NULL, 330, 5, 16, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', 1),
(30, 'Owners Contribution', NULL, 300, 5, 16, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', 1),
(31, 'Owners Draw', NULL, 310, 5, 16, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', 1),
(32, 'Retained Earnings', NULL, 320, 5, 16, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', 1),
(33, 'test', 'اختباري', 11, 1, 2, 1, NULL, 1, '2023-01-02 01:06:40', '2023-05-17 17:41:11', 1),
(34, 'Desirae Walls', NULL, 0, 3, 11, 1, 'Dolor exercitation m', 1, '2023-01-03 02:36:58', '2023-01-03 02:36:58', 1),
(35, 'Desirae Walls', NULL, 0, 3, 11, 1, 'Dolor exercitation m', 1, '2023-01-03 02:37:00', '2023-01-03 02:37:00', 1),
(36, 'test', 'ar', 0, 1, 2, 1, NULL, 1, '2023-05-17 17:38:41', '2023-05-17 17:38:41', 1),
(37, 'test today', 'test today   ar', 123, 1, 2, 1, NULL, 1, '2023-05-18 08:04:02', '2023-05-18 08:04:02', 1),
(38, 'Katelyn Miles', 'Eve Gentry', 0, 2, 9, 1, 'Possimus commodo do', 1, '2023-05-18 08:05:30', '2023-05-18 08:05:30', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `chart_of_accounts`
--
ALTER TABLE `chart_of_accounts`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `chart_of_accounts`
--
ALTER TABLE `chart_of_accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
