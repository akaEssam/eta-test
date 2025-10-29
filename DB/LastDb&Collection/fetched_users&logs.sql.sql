-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3308
-- Generation Time: Apr 19, 2023 at 09:37 PM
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
-- Database: `accounting_lates_4.17`
--

-- --------------------------------------------------------

--
-- Table structure for table `api_useage_statistics`
--

CREATE TABLE `api_useage_statistics` (
  `id` int(11) NOT NULL,
  `title` char(255) NOT NULL,
  `branch` char(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `api_useage_statistics`
--

INSERT INTO `api_useage_statistics` (`id`, `title`, `branch`, `status`, `created_at`, `updated_at`) VALUES
(1, 'list Invoice', 'arkan', 1, '2023-04-19 19:35:45', '2023-04-19 19:35:45'),
(2, 'create Invoice', 'arkan', 1, '2023-04-19 19:36:32', '2023-04-19 19:36:32'),
(3, 'list Invoice', 'giza', 1, '2023-04-19 19:56:06', '2023-04-19 19:56:06'),
(4, 'list plan', 'giza', 1, '2023-04-19 19:56:38', '2023-04-19 19:56:38'),
(5, 'list package', 'downTown', 1, '2023-04-19 19:57:05', '2023-04-19 19:57:05'),
(6, 'list package', 'downTown', 1, '2023-04-19 20:04:32', '2023-04-19 20:04:32'),
(7, 'list plan', 'giza', 1, '2023-04-19 20:04:38', '2023-04-19 20:04:38');

-- --------------------------------------------------------

--
-- Table structure for table `users_fetched_api`
--

CREATE TABLE `users_fetched_api` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated` timestamp NULL DEFAULT NULL,
  `deleted` timestamp NULL DEFAULT NULL,
  `creatorid` bigint(20) UNSIGNED DEFAULT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `first_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `position` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `clientid` bigint(20) UNSIGNED DEFAULT NULL,
  `account_owner` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'no',
  `primary_admin` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'no',
  `avatar_directory` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar_filename` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'team',
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `role_id` bigint(20) UNSIGNED DEFAULT NULL,
  `last_seen` timestamp NULL DEFAULT NULL,
  `theme` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'default',
  `last_ip_address` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `social_facebook` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `social_twitter` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `social_linkedin` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `social_github` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `social_dribble` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pref_language` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'english',
  `pref_email_notifications` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'yes',
  `pref_leftmenu_position` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `pref_statspanel_position` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'collapsed',
  `pref_filter_own_tasks` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'no',
  `pref_filter_own_projects` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'yes',
  `pref_filter_show_archived_projects` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'no',
  `pref_filter_show_archived_tasks` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'no',
  `pref_filter_show_archived_leads` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'no',
  `pref_filter_own_leads` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'no',
  `pref_view_tasks_layout` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'kanban',
  `pref_view_leads_layout` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'list',
  `forgot_password_token` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `forgot_password_token_expiry` timestamp NULL DEFAULT NULL,
  `force_password_change` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'no',
  `notifications_system` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'yes_email',
  `notifications_new_project` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'no',
  `notifications_projects_activity` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'yes_email',
  `notifications_billing_activity` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'yes_email',
  `notifications_new_assignement` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'yes_email',
  `notifications_leads_activity` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'yes_email',
  `notifications_tasks_activity` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'yes_email',
  `notifications_tickets_activity` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'yes_email',
  `thridparty_stripe_customer_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dashboard_access` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'no',
  `welcome_email_sent` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'no',
  `gender` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `height` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `weight` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `device_token` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `have_pt_session` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `membership_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subscription_end_date` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users_fetched_api`
--

INSERT INTO `users_fetched_api` (`id`, `created`, `updated`, `deleted`, `creatorid`, `email`, `first_name`, `last_name`, `phone`, `position`, `clientid`, `account_owner`, `primary_admin`, `avatar_directory`, `avatar_filename`, `type`, `status`, `role_id`, `last_seen`, `theme`, `last_ip_address`, `social_facebook`, `social_twitter`, `social_linkedin`, `social_github`, `social_dribble`, `pref_language`, `pref_email_notifications`, `pref_leftmenu_position`, `pref_statspanel_position`, `pref_filter_own_tasks`, `pref_filter_own_projects`, `pref_filter_show_archived_projects`, `pref_filter_show_archived_tasks`, `pref_filter_show_archived_leads`, `pref_filter_own_leads`, `pref_view_tasks_layout`, `pref_view_leads_layout`, `forgot_password_token`, `forgot_password_token_expiry`, `force_password_change`, `notifications_system`, `notifications_new_project`, `notifications_projects_activity`, `notifications_billing_activity`, `notifications_new_assignement`, `notifications_leads_activity`, `notifications_tasks_activity`, `notifications_tickets_activity`, `thridparty_stripe_customer_id`, `dashboard_access`, `welcome_email_sent`, `gender`, `height`, `weight`, `notes`, `device_token`, `have_pt_session`, `avatar`, `membership_id`, `subscription_end_date`, `created_at`, `updated_at`) VALUES
(1, '2021-03-04 12:12:44', '2023-04-19 14:10:02', NULL, 0, 'asinteractive@hotmail.com', 'Ahmed', 'Sakr', NULL, NULL, NULL, 'no', 'yes', NULL, NULL, 'team', 'active', 1, '2023-04-19 16:10:02', 'default', '196.152.76.24', NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'open', 'collapsed', 'no', 'yes', 'no', 'no', 'no', 'no', 'kanban', 'list', NULL, NULL, 'no', 'yes_email', 'no', 'yes_email', 'yes_email', 'yes_email', 'yes_email', 'yes_email', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(342, '2021-05-19 09:05:25', '2023-04-02 10:20:26', NULL, 1, 'a.saad@la7gym.com', 'Ahmed', 'Saad', '01004384351', NULL, NULL, 'no', 'no', NULL, NULL, 'team', 'active', 11, '2023-04-02 12:20:26', 'default', '196.132.42.238', NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'collapsed', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'no', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(343, '2021-05-19 09:24:14', '2023-01-31 20:16:09', NULL, 1, 'i.sweid@la7gym.com', 'Ingy', 'Sweid', '01012427473', NULL, NULL, 'no', 'no', NULL, NULL, 'team', 'active', 11, '2023-01-31 21:16:09', 'default', '197.47.228.160', NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'collapsed', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'no', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(344, '2021-05-19 09:26:07', '2021-05-19 09:51:46', NULL, 1, 'm.eissa@la7gym.com', 'Menna', 'Eissa', '01099407424', NULL, NULL, 'no', 'no', NULL, NULL, 'team', 'active', 11, NULL, 'default', NULL, NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'collapsed', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'yes', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(345, '2021-05-19 09:28:14', '2021-05-19 09:49:22', NULL, 1, 'Ahmed.Osama0094@gmail.com', 'Ahmed', 'Osama', '01210590840', NULL, NULL, 'no', 'no', NULL, NULL, 'team', 'active', 11, NULL, 'default', NULL, NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'collapsed', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'yes', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(346, '2021-05-19 09:29:43', '2021-05-19 09:52:41', NULL, 1, 'o.korayem@la7gym.com', 'Omar', 'korayem', '01068766669', NULL, NULL, 'no', 'no', NULL, NULL, 'team', 'active', 11, NULL, 'default', NULL, NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'collapsed', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'yes', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(347, '2021-05-19 09:32:53', '2021-05-19 09:51:25', NULL, 1, 'k.hamada@la7gym.com', 'Kareem', 'Ebied', '01021222712', NULL, NULL, 'no', 'no', NULL, NULL, 'team', 'active', 18, NULL, 'default', NULL, NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'collapsed', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'no', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(348, '2021-05-19 09:33:37', '2021-05-19 09:34:02', NULL, 1, 'hadiialaa2@gmail.com', 'Hadii', 'Alaa Hafez', '01003336313', NULL, NULL, 'no', 'no', NULL, NULL, 'team', 'active', 11, NULL, 'default', NULL, NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'collapsed', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'yes', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(349, '2021-05-19 09:38:10', '2023-01-31 15:09:05', NULL, 1, 'h.elkobrossy@la7gym.com', 'Habiba', 'El- Kobrossy', '01067754737', NULL, NULL, 'no', 'no', NULL, NULL, 'team', 'active', 11, '2023-01-31 16:09:05', 'default', '2c0f:fc89:801d:3d58:d9de:1a1:71d6:85c4', NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'collapsed', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'no', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(350, '2021-05-19 09:40:05', '2021-05-19 09:40:27', NULL, 1, 'nadine_okda@hotmail.com', 'Nadine', 'Okda', '01111881048', NULL, NULL, 'no', 'no', NULL, NULL, 'team', 'active', 11, NULL, 'default', NULL, NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'collapsed', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'yes', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(351, '2021-05-19 09:41:38', '2022-12-19 16:22:56', NULL, 1, 'm.gamal@la7gym.com', 'Mohamed', 'Gamal', '01092650402', NULL, NULL, 'no', 'no', NULL, NULL, 'team', 'active', 1, '2022-12-11 15:26:53', 'default', '45.240.176.247', NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'open', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'no', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(352, '2021-05-19 09:44:50', '2021-07-17 11:34:43', NULL, 1, 'n.abdelaziz@la7gym.com', 'Nuha', 'Abdelaziz', '01112629195', NULL, NULL, 'no', 'no', NULL, NULL, 'team', 'active', 12, '2021-07-17 13:34:43', 'default', '45.100.161.202', NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'collapsed', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'no', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(353, '2021-05-19 09:45:48', '2021-09-02 17:22:10', NULL, 1, 's.khalil@la7gym.com', 'Sheren', 'Khalil', '01151444070', 'Admin Sales', NULL, 'no', 'no', NULL, NULL, 'team', 'active', 12, '2021-09-02 19:22:10', 'default', '45.240.168.173', NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'collapsed', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'no', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(354, '2021-05-19 09:47:05', '2022-01-31 15:07:28', NULL, 1, 'H.waffa@la7gym.com', 'Hagar', 'Wafaa Abdelfattah', '01153444728', 'EX, Admin Sales', NULL, 'no', 'no', NULL, NULL, 'team', 'active', 12, '2022-01-15 19:38:05', 'default', '45.240.177.5', NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'open', 'collapsed', 'no', 'no', 'no', 'no', 'yes', 'no', 'kanban', 'list', NULL, NULL, 'no', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(355, '2021-05-19 09:53:24', '2021-05-19 09:53:46', NULL, 1, 'y.elserfy@la7gym.com', 'Yousef', 'El Serafy', '01210022148', NULL, NULL, 'no', 'no', NULL, NULL, 'team', 'active', 11, NULL, 'default', NULL, NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'collapsed', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'yes', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(356, '2021-05-19 09:54:17', '2021-05-19 09:54:35', NULL, 1, 'h.abuelmakarem@la7gym.com', 'Hania', 'Aboulmakarem', '01227266662', NULL, NULL, 'no', 'no', NULL, NULL, 'team', 'active', 11, NULL, 'default', NULL, NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'collapsed', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'yes', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(357, '2021-05-19 09:55:05', '2021-05-19 09:55:05', NULL, 1, 'm.ezz@la7gym.com', 'Mahmoud', 'Ezz', NULL, NULL, NULL, 'no', 'no', NULL, NULL, 'team', 'active', 11, NULL, 'default', NULL, NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'collapsed', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'yes', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(358, '2021-05-19 09:57:39', '2023-04-19 18:40:13', NULL, 1, 'k.elnokaly@la7gym.com', 'Karim', 'El- Nokaly', '01001403944', 'General Manager', NULL, 'no', 'no', NULL, NULL, 'team', 'active', 1, '2023-04-19 20:40:13', 'default', '196.158.152.11', NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'open', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'no', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(359, '2021-05-20 10:04:48', '2023-04-19 16:08:55', NULL, 1, 'y.barakat@la7gym.com', 'Youssef', 'Barakat', '01111962788', 'Sales Managaer', NULL, 'no', 'no', NULL, NULL, 'team', 'active', 1, '2023-04-19 18:08:55', 'default', '102.46.231.166', NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'open', 'open', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'list', NULL, NULL, 'no', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(553, '2021-05-27 11:05:39', '2021-05-27 11:05:39', NULL, 1, 'admin1@la7gym.com', 'YOGA', 'CLASS', NULL, NULL, NULL, 'no', 'no', NULL, NULL, 'team', 'active', 21, NULL, 'default', NULL, NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'collapsed', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'yes', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(554, '2021-05-27 11:06:45', '2021-05-27 11:06:45', NULL, 1, 'KICKNESS@LA7GYM.COM', 'KICKNESS', 'CLASS', NULL, NULL, NULL, 'no', 'no', NULL, NULL, 'team', 'active', 21, NULL, 'default', NULL, NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'collapsed', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'yes', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(555, '2021-05-27 11:07:53', '2021-05-27 11:07:53', NULL, 1, 'L.I.F.E@la7gym.com', 'L.I.F.E', 'CLASS', NULL, NULL, NULL, 'no', 'no', NULL, NULL, 'team', 'active', 21, NULL, 'default', NULL, NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'collapsed', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'yes', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(556, '2021-05-27 11:08:30', '2021-05-27 11:08:30', NULL, 1, 'LOWEREXTREME@la7gym.com', 'LOWER EXTREME', 'CLASS', NULL, NULL, NULL, 'no', 'no', NULL, NULL, 'team', 'active', 21, NULL, 'default', NULL, NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'collapsed', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'yes', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(557, '2021-05-27 11:08:57', '2021-05-27 11:08:57', NULL, 1, 'KIDNESSCLASS@la7gym.com', 'KIDNESS', 'CLASS', NULL, NULL, NULL, 'no', 'no', NULL, NULL, 'team', 'active', 21, NULL, 'default', NULL, NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'collapsed', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'yes', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(558, '2021-05-27 11:14:12', '2021-05-27 11:14:12', NULL, 1, 'Motiv8@la7gym.com', 'MOTIV8', 'CLASS', NULL, NULL, NULL, 'no', 'no', NULL, NULL, 'team', 'active', 21, NULL, 'default', NULL, NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'collapsed', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'yes', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(559, '2021-05-27 11:15:10', '2021-05-27 11:15:10', NULL, 1, 'FLEXIFIT@la7gym.com', 'FLEXIFIT', 'CLASS', NULL, NULL, NULL, 'no', 'no', NULL, NULL, 'team', 'active', 21, NULL, 'default', NULL, NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'collapsed', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'yes', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(734, '2021-06-02 08:19:11', '2021-06-02 08:19:11', NULL, 1, 'innbody@hotmail.com', 'In-body', 'in', NULL, NULL, NULL, 'no', 'no', NULL, NULL, 'team', 'active', 9, NULL, 'default', NULL, NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'collapsed', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'yes', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(945, '2021-06-14 09:05:17', '2021-06-14 09:05:17', NULL, 1, 'Walkin@la7gym.com', 'Walk', '-in', NULL, NULL, NULL, 'no', 'no', NULL, NULL, 'team', 'active', 9, NULL, 'default', NULL, NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'collapsed', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'yes', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(1105, '2021-08-08 15:33:14', '2023-04-19 18:57:11', NULL, 1, 'a.shawky@la7gym.com', 'Amr', 'Shawky', '01156282666', 'Admin Sales', NULL, 'no', 'no', 'lZ2vY54uQCZOGdozUcFIo8Q3JuUIbVEuCeHpyihf', 'avatar.jpg', 'team', 'active', 12, '2023-04-19 20:57:11', 'default', '45.240.177.110', NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'open', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', '', '2021-08-13 18:07:39', 'no', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(1108, '2021-08-10 06:15:23', '2021-11-09 12:06:41', NULL, 1, 'n.eldeeb@la7gym.com', 'Norhan', 'El Deeb', '01021525773', 'Admin Sales', NULL, 'no', 'no', NULL, NULL, 'team', 'active', 12, '2021-09-29 08:08:09', 'default', '45.240.166.70', NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'open', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'no', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(1112, '2021-08-12 09:38:33', '2023-03-21 18:14:35', '2023-03-21 19:14:35', 1, '', 'Hazem', 'Al Nemr', '01012101342', 'Operations Manager', NULL, 'no', 'no', 'WGxtxxPvm6zeyD8QeYGfj3crHz5b1uN6wKWUfEgi', '', 'team', 'deleted', 1, '2022-10-31 20:15:25', 'default', '196.153.160.202', NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'collapsed', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'no', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(1153, '2021-09-09 11:54:04', '2023-04-17 11:32:31', NULL, 358, 'm.shafik@la7gym.com', 'Mayar', 'Shafik', '01148447144', 'Admin / Sales', NULL, 'no', 'no', 'y9a1RGLpLcamtGuru1vEiSfq3D0T8euhGpUBbjJN', 'avatar.jpg', 'team', 'active', 12, '2023-04-17 13:32:31', 'default', '45.240.177.110', NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'open', 'open', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'list', 'EtmHBnK5G3KHP59IoktAWH5Bv8ZiVQrCINawBEHNXyNaEnKPBJ', '2022-05-16 12:44:42', 'no', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', 'female', '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(1216, '2021-10-03 18:18:03', '2021-10-03 18:18:03', NULL, 359, 'FullBodyKattlebell@la7gym.com', 'Full Body Kattlebell', 'Class', NULL, NULL, NULL, 'no', 'no', NULL, NULL, 'team', 'active', 21, NULL, 'default', NULL, NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'collapsed', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'yes', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(1369, '2022-02-13 14:37:59', '2022-02-13 14:37:59', NULL, 359, 'Hitthebeat@la7gym.com', 'Hit', 'The beat', NULL, NULL, NULL, 'no', 'no', NULL, NULL, 'team', 'active', 21, NULL, 'default', NULL, NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'collapsed', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'yes', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(1371, '2022-02-13 16:09:51', '2022-02-13 16:09:51', NULL, 359, 'Poweryoga@la7gym.com', 'Power Yoga', 'Class', NULL, NULL, NULL, 'no', 'no', NULL, NULL, 'team', 'active', 21, NULL, 'default', NULL, NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'collapsed', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'yes', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(1427, '2022-03-16 12:14:09', '2022-03-16 12:14:09', NULL, 359, 'w.soliman@la7gym.com', 'Wael', 'Soliman', NULL, NULL, NULL, 'no', 'no', NULL, NULL, 'team', 'active', 11, NULL, 'default', NULL, NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'collapsed', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'yes', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(1493, '2022-05-05 12:01:51', '2022-08-24 12:21:21', NULL, 1112, 'd.mohamed@la7gym.com', 'Donia', 'Mohamed', '01113316034', 'Admin Sales', NULL, 'no', 'no', NULL, NULL, 'team', 'active', 12, '2022-08-24 14:21:21', 'default', '102.46.52.156', NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'open', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'yes', 'kanban', 'list', NULL, NULL, 'no', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(1517, '2022-05-23 04:58:01', '2022-09-27 12:07:43', NULL, 1112, 'show@gmqail.com', 'SHOW UP', 'Program', NULL, NULL, NULL, 'no', 'no', NULL, NULL, 'team', 'active', 21, NULL, 'default', NULL, NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'collapsed', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'yes', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(1534, '2022-05-31 07:09:51', '2022-06-07 12:01:52', NULL, 1112, 'extreme@gmail.com', 'EXTREME', 'By Menna', NULL, NULL, NULL, 'no', 'no', NULL, NULL, 'team', 'active', 21, NULL, 'default', NULL, NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'collapsed', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'no', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(1555, '2022-06-10 01:53:21', '2022-12-31 10:27:29', NULL, 359, 'N.mohamed@la7gym.com', 'Nouran', 'Mohamed', NULL, NULL, NULL, 'no', 'no', 'rZZ13gpOvv2AhNJxmeopPz5ThML5ZdCtyBhdwwsL', 'avatar.jpg', 'team', 'active', 12, '2022-12-31 11:27:29', 'default', '45.240.176.247', NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'open', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'no', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', 'female', '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(1590, '2022-07-03 11:51:38', '2022-07-03 11:51:38', NULL, 358, 'm.abdelaziz@la7gym.com', 'Mostafa', 'AbdelAziz', NULL, NULL, NULL, 'no', 'no', NULL, NULL, 'team', 'active', 11, NULL, 'default', NULL, NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'collapsed', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'yes', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(1593, '2022-07-04 15:36:56', '2023-03-26 19:10:58', NULL, 358, 'a.sweif@la7gym.com', 'Abdelrahman', 'Sweif', NULL, 'Coach', NULL, 'no', 'no', NULL, NULL, 'team', 'active', 11, NULL, 'default', NULL, NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'collapsed', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'yes', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(1707, '2022-10-03 04:52:41', '2022-10-03 04:52:41', NULL, 359, 'BURN-LIFT@LA7GYM.COM', 'BURN & LIFT', 'CLASS', NULL, NULL, NULL, 'no', 'no', NULL, NULL, 'team', 'active', 21, NULL, 'default', NULL, NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'collapsed', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'yes', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(1708, '2022-10-03 04:53:28', '2022-10-03 04:53:28', NULL, 359, 'MMA@LA7GYM.COM', 'MMA CONDITIONING', 'CLASS', NULL, NULL, NULL, 'no', 'no', NULL, NULL, 'team', 'active', 21, NULL, 'default', NULL, NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'collapsed', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'yes', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(1812, '2023-01-09 15:11:47', '2023-04-19 18:33:46', NULL, 359, 'k.elassal@la7gym.com', 'Khalid', 'El-Assal', '01028151515', 'Admin / Sales', NULL, 'no', 'no', NULL, NULL, 'team', 'active', 12, '2023-04-19 20:33:46', 'default', '45.240.177.110', NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'open', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'yes', 'kanban', 'kanban', NULL, NULL, 'no', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', 'male', '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(1912, '2023-03-15 13:19:52', '2023-03-15 13:19:52', NULL, 359, 'Ramadan@la7gym.com', 'Ramadan', 'Program - Ingy Sweid', NULL, NULL, NULL, 'no', 'no', NULL, NULL, 'team', 'active', 21, NULL, 'default', NULL, NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'collapsed', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'yes', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(1923, '2023-03-21 13:00:56', '2023-03-21 18:15:51', NULL, 359, 'o.Abuelalaa@la7gym.com', 'Omar', 'Abolelaa', NULL, NULL, NULL, 'no', 'no', NULL, NULL, 'team', 'active', 11, NULL, 'default', NULL, NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'collapsed', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'yes', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(1925, '2023-03-22 14:00:14', '2023-03-22 14:00:14', NULL, 358, 'lamis.amr@la7gym.com', 'Lamis', 'Amr', NULL, NULL, NULL, 'no', 'no', NULL, NULL, 'team', 'active', 11, NULL, 'default', NULL, NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'collapsed', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'yes', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08'),
(1926, '2023-03-22 14:00:45', '2023-03-22 14:00:45', NULL, 358, 'i.tarek@la7gym.com', 'Ingy', 'Tarek', NULL, NULL, NULL, 'no', 'no', NULL, NULL, 'team', 'active', 11, NULL, 'default', NULL, NULL, NULL, NULL, NULL, NULL, 'english', 'yes', 'collapsed', 'collapsed', 'no', 'no', 'no', 'no', 'no', 'no', 'kanban', 'kanban', NULL, NULL, 'yes', 'yes_email', 'no', 'yes', 'yes_email', 'yes_email', 'yes', 'yes', 'yes_email', NULL, 'no', 'no', NULL, '170', '80', NULL, NULL, '0', 'https://uptown.lemonzestapps.com/storage/avatars/system/default_avatar.jpg', NULL, NULL, '2023-04-19 20:57:08', '2023-04-19 20:57:08');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `api_useage_statistics`
--
ALTER TABLE `api_useage_statistics`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users_fetched_api`
--
ALTER TABLE `users_fetched_api`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `api_useage_statistics`
--
ALTER TABLE `api_useage_statistics`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users_fetched_api`
--
ALTER TABLE `users_fetched_api`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1927;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
