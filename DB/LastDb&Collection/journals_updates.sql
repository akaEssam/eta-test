-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3308
-- Generation Time: May 21, 2023 at 06:26 PM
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
  `child_sub_type` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chart_of_accounts`
--

INSERT INTO `chart_of_accounts` (`id`, `name`, `name_ar`, `code`, `type`, `sub_type`, `is_enabled`, `description`, `created_by`, `created_at`, `updated_at`, `child_sub_type`) VALUES
(1, 'Accounts Receivable', NULL, 120, 1, 1, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', NULL),
(2, 'Computer Equipment', NULL, 160, 1, 2, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', NULL),
(3, 'Office Equipment', NULL, 150, 1, 2, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', NULL),
(4, 'Inventory', NULL, 140, 1, 3, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', NULL),
(5, 'Budget - Finance Staff', NULL, 857, 1, 6, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', NULL),
(6, 'Accumulated Depreciation', NULL, 170, 1, 7, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', NULL),
(7, 'Accounts Payable', NULL, 200, 2, 8, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', NULL),
(8, 'Accruals', NULL, 205, 2, 8, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', NULL),
(9, 'Office Equipment', NULL, 150, 2, 8, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', NULL),
(10, 'Clearing Account', NULL, 855, 2, 8, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', NULL),
(11, 'Employee Benefits Payable', NULL, 235, 2, 8, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', NULL),
(12, 'Employee Deductions payable', NULL, 236, 2, 8, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', NULL),
(13, 'Historical Adjustments', NULL, 255, 2, 8, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', NULL),
(14, 'Revenue Received in Advance', NULL, 835, 2, 8, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', NULL),
(15, 'Rounding', NULL, 260, 2, 8, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', NULL),
(16, 'Costs of Goods Sold', NULL, 500, 3, 11, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', NULL),
(17, 'Advertising', NULL, 600, 3, 12, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', NULL),
(18, 'Automobile Expenses', NULL, 644, 3, 12, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', NULL),
(19, 'Bad Debts', NULL, 684, 3, 12, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', NULL),
(20, 'Bank Revaluations', NULL, 810, 3, 12, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', NULL),
(21, 'Bank Service Charges', NULL, 605, 3, 12, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', NULL),
(22, 'Consulting & Accounting', NULL, 615, 3, 12, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', NULL),
(23, 'Depreciation', NULL, 700, 3, 12, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', NULL),
(24, 'General Expenses', NULL, 628, 3, 12, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', NULL),
(25, 'Interest Income', NULL, 460, 4, 13, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', NULL),
(26, 'Other Revenue', NULL, 470, 4, 13, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', NULL),
(27, 'Purchase Discount', NULL, 475, 4, 13, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', NULL),
(28, 'Sales', NULL, 400, 4, 13, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', NULL),
(29, 'Common Stock', NULL, 330, 5, 16, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', NULL),
(30, 'Owners Contribution', NULL, 300, 5, 16, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', NULL),
(31, 'Owners Draw', NULL, 310, 5, 16, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', NULL),
(32, 'Retained Earnings', NULL, 320, 5, 16, 1, NULL, 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', NULL),
(33, 'test', 'اختباري', 11, 1, 2, 1, NULL, 1, '2023-01-02 01:06:40', '2023-05-17 17:41:11', NULL),
(34, 'Desirae Walls', NULL, 0, 3, 11, 1, 'Dolor exercitation m', 1, '2023-01-03 02:36:58', '2023-01-03 02:36:58', NULL),
(35, 'Desirae Walls', NULL, 0, 3, 11, 1, 'Dolor exercitation m', 1, '2023-01-03 02:37:00', '2023-01-03 02:37:00', NULL),
(36, 'test', 'ar', 0, 1, 2, 1, NULL, 1, '2023-05-17 17:38:41', '2023-05-17 17:38:41', NULL),
(37, 'test today', 'test today   ar', 123, 1, 2, 1, NULL, 1, '2023-05-18 08:04:02', '2023-05-18 08:04:02', NULL),
(38, 'Katelyn Miles', 'Eve Gentry', 0, 2, 9, 1, 'Possimus commodo do', 1, '2023-05-18 08:05:30', '2023-05-18 08:05:30', NULL),
(39, 'test data', 'test data ar', 3, 1, 1, 1, 'test data', 1, '2023-05-21 16:12:11', '2023-05-21 16:12:11', 26),
(40, 'test 21-5', 'test ar', 44, 1, 1, 1, NULL, 1, '2023-05-21 17:48:11', '2023-05-21 17:48:11', 101020001),
(41, 'test code', 'تجريبي للكود', 101010001, 1, 1, 1, 'test', 1, '2023-05-21 17:49:47', '2023-05-21 17:49:47', 17),
(42, 'Test code 2', 'كود تجؤيبي 2', 101030001, 1, 1, 1, 'test data', 1, '2023-05-21 17:53:29', '2023-05-21 17:53:29', 19),
(43, 'x account', 'تجؤيبي 3', 101040001, 1, 1, 1, 'test', 1, '2023-05-21 17:54:50', '2023-05-21 17:54:50', 20),
(44, 'test 4', 'Lareina Sellers', 101040002, 1, 1, 1, 'test', 1, '2023-05-21 17:55:38', '2023-05-21 17:55:38', 20),
(45, 'test 200', 'test ar', 102040001, 1, 1, 1, 'test', 1, '2023-05-21 18:23:50', '2023-05-21 18:23:50', 50);

-- --------------------------------------------------------

--
-- Table structure for table `chart_of_account_last_sub_types`
--

CREATE TABLE `chart_of_account_last_sub_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '1',
  `type` int(11) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `code` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chart_of_account_last_sub_types`
--

INSERT INTO `chart_of_account_last_sub_types` (`id`, `name`, `type`, `created_at`, `updated_at`, `code`) VALUES
(17, 'Land', 1, '2023-05-21 16:18:39', '2023-05-21 16:18:39', 101010000),
(18, 'Buildings', 1, '2023-05-21 16:18:39', '2023-05-21 16:18:39', 101020000),
(19, 'Infrastructure', 1, NULL, NULL, 101030000),
(20, 'Machinery & Equipments', 1, NULL, NULL, 101040000),
(21, 'Vehicles', 1, NULL, NULL, 101050000),
(22, 'Tools', 1, NULL, NULL, 101060000),
(23, 'Air Condition', 1, NULL, NULL, 101070000),
(24, 'Furniture and Fixtures', 1, NULL, NULL, 101080000),
(25, 'Office Equipments ', 1, NULL, NULL, 101090000),
(26, 'Computers & Softwares  ', 1, NULL, NULL, 101100000),
(27, 'Accumulated Depreciation', 1, NULL, NULL, 101110000),
(28, 'Projects Under Progress', 1, NULL, NULL, 102000000),
(29, 'Construction Works', 1, NULL, NULL, 102010000),
(30, 'Finishing Works', 1, NULL, NULL, 102020000),
(31, 'Building Works', 1, NULL, NULL, 102030000),
(32, 'Painting Works', 1, NULL, NULL, 102050000),
(33, 'Flags & Ceramic Works', 1, NULL, NULL, 102060000),
(34, 'Marbles & Granite Works', 1, NULL, NULL, 102070000),
(35, 'Wooden Works', 1, NULL, NULL, 102080000),
(36, 'Metal Works', 1, NULL, NULL, 102090000),
(37, 'Glasses & Mirrors Works', 1, NULL, NULL, 102100000),
(38, 'Ironing Works', 1, NULL, NULL, 102110000),
(39, 'Electricity Works', 1, NULL, NULL, 102120000),
(40, 'Sanitary Works ', 1, NULL, NULL, 102130000),
(41, 'Mechanical Works', 1, NULL, NULL, 102140000),
(42, 'Air-condition Works', 1, NULL, NULL, 102150000),
(43, 'Other Works', 1, NULL, NULL, 102160000),
(44, 'Non-Current Assets', 1, NULL, NULL, 103000000),
(45, 'Investment Property', 1, NULL, NULL, 103010000),
(46, 'Goodwill', 1, NULL, NULL, 103020000),
(47, 'Non-Current Receivables', 1, NULL, NULL, 103030000),
(48, 'Other Non-Current Assets', 1, NULL, NULL, 103040000),
(49, 'Deferred Tax Assets', 1, NULL, NULL, 103050000),
(50, 'Whitewash Works', 1, NULL, NULL, 102040000);

-- --------------------------------------------------------

--
-- Table structure for table `chart_of_account_types`
--

CREATE TABLE `chart_of_account_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` int(11) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `category` tinyint(4) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chart_of_account_types`
--

INSERT INTO `chart_of_account_types` (`id`, `name`, `created_by`, `created_at`, `updated_at`, `category`) VALUES
(1, 'Assets', 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', 1),
(2, 'Liabilities', 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', 1),
(3, 'Expenses', 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', 2),
(4, 'Income', 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', 2),
(5, 'Equity', 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `chart_of_accounts`
--
ALTER TABLE `chart_of_accounts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `chart_of_account_last_sub_types`
--
ALTER TABLE `chart_of_account_last_sub_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `chart_of_account_types`
--
ALTER TABLE `chart_of_account_types`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `chart_of_accounts`
--
ALTER TABLE `chart_of_accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `chart_of_account_last_sub_types`
--
ALTER TABLE `chart_of_account_last_sub_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `chart_of_account_types`
--
ALTER TABLE `chart_of_account_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
