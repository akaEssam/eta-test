-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3308
-- Generation Time: May 26, 2023 at 01:56 PM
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
(39, 'test data', 'test data ar', 3, 1, 1, 1, 'test data', 1, '2023-05-21 16:12:11', '2023-05-21 16:12:11', 26),
(41, 'test code', 'تجريبي للكود', 101010001, 1, 1, 1, 'test', 1, '2023-05-21 17:49:47', '2023-05-21 17:49:47', 17),
(42, 'Test code 2', 'كود تجؤيبي 2', 101030001, 1, 1, 1, 'test data', 1, '2023-05-21 17:53:29', '2023-05-21 17:53:29', 19),
(43, 'x account', 'تجؤيبي 3', 101040001, 1, 1, 1, 'test', 1, '2023-05-21 17:54:50', '2023-05-21 17:54:50', 20),
(44, 'test 4', 'Lareina Sellers', 101040002, 1, 1, 1, 'test', 1, '2023-05-21 17:55:38', '2023-05-21 17:55:38', 20),
(45, 'test 200', 'test ar', 102040001, 1, 1, 1, 'test', 1, '2023-05-21 18:23:50', '2023-05-21 18:23:50', 50),
(46, 'hhjk', 'lkn', 102040002, 1, 1, 1, NULL, 1, '2023-05-21 18:43:01', '2023-05-21 18:43:01', 50),
(47, 'Banking', 'تحويلات بنكية', 2, 6, 17, 1, NULL, 1, '2023-05-25 15:39:15', '2023-05-25 15:39:15', 51);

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
(50, 'Whitewash Works', 1, NULL, NULL, 102040000),
(51, 'Banking Transfer', 17, NULL, NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `chart_of_account_sub_types`
--

CREATE TABLE `chart_of_account_sub_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '1',
  `type` int(11) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chart_of_account_sub_types`
--

INSERT INTO `chart_of_account_sub_types` (`id`, `name`, `type`, `created_at`, `updated_at`) VALUES
(1, 'Current Asset', 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00'),
(2, 'Fixed Asset', 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00'),
(3, 'Inventory', 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00'),
(4, 'Non-current Asset', 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00'),
(5, 'Prepayment', 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00'),
(6, 'Bank & Cash', 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00'),
(7, 'Depreciation', 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00'),
(8, 'Current Liability', 2, '2022-10-24 05:53:00', '2022-10-24 05:53:00'),
(9, 'Liability', 2, '2022-10-24 05:53:00', '2022-10-24 05:53:00'),
(10, 'Non-current Liability', 2, '2022-10-24 05:53:00', '2022-10-24 05:53:00'),
(11, 'Direct Costs', 3, '2022-10-24 05:53:00', '2022-10-24 05:53:00'),
(12, 'Expense', 3, '2022-10-24 05:53:00', '2022-10-24 05:53:00'),
(13, 'Revenue', 4, '2022-10-24 05:53:00', '2022-10-24 05:53:00'),
(14, 'Sales', 4, '2022-10-24 05:53:00', '2022-10-24 05:53:00'),
(15, 'Other Income', 4, '2022-10-24 05:53:00', '2022-10-24 05:53:00'),
(16, 'Equity', 5, '2022-10-24 05:53:00', '2022-10-24 05:53:00'),
(17, 'Banking Transfer', 6, NULL, NULL);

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
(5, 'Equity', 1, '2022-10-24 05:53:00', '2022-10-24 05:53:00', 1),
(6, 'Banking\r\n', 1, NULL, NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `custom_journal_settings`
--

CREATE TABLE `custom_journal_settings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `from` char(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `added_by` int(11) NOT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `count` tinyint(4) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `custom_journal_settings`
--

INSERT INTO `custom_journal_settings` (`id`, `user_id`, `from`, `created_at`, `updated_at`, `added_by`, `branch_id`, `status`, `count`) VALUES
(10, 30, '2023-02', '2023-05-24 16:57:22', '2023-05-24 16:57:22', 1, 1, 1, 5),
(11, 1, '2023-02', '2023-05-24 17:34:07', '2023-05-24 17:34:07', 1, 1, 1, 5),
(12, 1, '2023-03', '2023-05-24 17:35:13', '2023-05-24 17:35:13', 1, 1, 1, 2);

-- --------------------------------------------------------

--
-- Table structure for table `journal_entries`
--

CREATE TABLE `journal_entries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `reference` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `journal_id` int(11) NOT NULL DEFAULT '0',
  `created_by` int(11) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '0',
  `auto_ref_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `journal_entries`
--

INSERT INTO `journal_entries` (`id`, `date`, `reference`, `description`, `journal_id`, `created_by`, `created_at`, `updated_at`, `branch_id`, `status`, `auto_ref_id`) VALUES
(2, '2023-05-25', 'BNK', 'Auto Created Journal', 2, 1, '2023-05-25 17:12:11', '2023-05-25 17:12:11', 2, 1, 12),
(3, '2023-05-26', '12', 'test', 3, 1, '2023-05-25 18:03:32', '2023-05-25 18:03:32', 2, 1, NULL),
(4, '2023-05-26', 'BNK', 'Auto Created Journal', 0, 1, '2023-05-26 13:10:14', '2023-05-26 13:10:14', 1, 1, 13),
(5, '2023-05-26', 'BNK', 'Auto Created Journal', 0, 1, '2023-05-26 13:11:20', '2023-05-26 13:11:20', 1, 1, 14),
(6, '2023-05-27', '357', 'test', 1, 1, '2023-05-26 13:14:17', '2023-05-26 13:16:16', 1, 1, NULL),
(7, '2023-05-25', '6565', NULL, 2, 1, '2023-05-26 13:17:26', '2023-05-26 13:17:32', 1, 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `journal_items`
--

CREATE TABLE `journal_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `journal` int(11) NOT NULL DEFAULT '0',
  `account` int(11) NOT NULL DEFAULT '0',
  `description` text COLLATE utf8mb4_unicode_ci,
  `debit` double(8,2) NOT NULL DEFAULT '0.00',
  `credit` double(8,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `journal_items`
--

INSERT INTO `journal_items` (`id`, `journal`, `account`, `description`, `debit`, `credit`, `created_at`, `updated_at`) VALUES
(3, 2, 47, NULL, 200.00, 0.00, '2023-05-25 17:12:11', '2023-05-25 17:12:11'),
(4, 2, 44, NULL, 0.00, 200.00, '2022-05-25 17:12:11', '2023-05-25 17:12:11'),
(5, 3, 45, NULL, 10.00, 0.00, '2023-05-25 18:03:32', '2023-05-25 18:03:32'),
(6, 3, 44, NULL, 0.00, 10.00, '2023-05-25 18:03:33', '2023-05-25 18:03:33'),
(7, 4, 47, NULL, 0.00, 2000.00, '2023-05-26 13:10:14', '2023-05-26 13:10:14'),
(8, 5, 47, NULL, 0.00, 300.00, '2023-05-26 13:11:20', '2023-05-26 13:11:20'),
(9, 6, 44, NULL, 20.00, 0.00, '2023-05-26 13:14:17', '2023-05-26 13:16:10'),
(10, 6, 45, NULL, 0.00, 20.00, '2023-05-26 13:14:17', '2023-05-26 13:16:10'),
(11, 7, 44, NULL, 0.00, 100.00, '2023-05-26 13:17:26', '2023-05-26 13:17:26'),
(12, 7, 46, NULL, 100.00, 0.00, '2023-05-26 13:17:26', '2023-05-26 13:17:26');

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
-- Indexes for table `chart_of_account_sub_types`
--
ALTER TABLE `chart_of_account_sub_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `chart_of_account_types`
--
ALTER TABLE `chart_of_account_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `custom_journal_settings`
--
ALTER TABLE `custom_journal_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_entries`
--
ALTER TABLE `journal_entries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_items`
--
ALTER TABLE `journal_items`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `chart_of_accounts`
--
ALTER TABLE `chart_of_accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `chart_of_account_last_sub_types`
--
ALTER TABLE `chart_of_account_last_sub_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `chart_of_account_sub_types`
--
ALTER TABLE `chart_of_account_sub_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `chart_of_account_types`
--
ALTER TABLE `chart_of_account_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `custom_journal_settings`
--
ALTER TABLE `custom_journal_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `journal_entries`
--
ALTER TABLE `journal_entries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `journal_items`
--
ALTER TABLE `journal_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
