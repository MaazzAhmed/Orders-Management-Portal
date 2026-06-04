-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 13, 2026 at 07:57 AM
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
-- Database: `mme_cloud`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('mmecloud-cache-ac3478d69a3c81fa62e60f5c3696165a4e5e6ac4', 'i:1;', 1778567651),
('mmecloud-cache-ac3478d69a3c81fa62e60f5c3696165a4e5e6ac4:timer', 'i:1778567651;', 1778567651),
('mmecloud-cache-gdrive_folder_3e280c6cb1a7c24a2f74d780b35c8578', 's:33:\"1BbfPmVyTKiagNcvDxiNfxintSqouQhAL\";', 1779187447),
('mmecloud-cache-gdrive_folder_aaf8cd5a38bd516e1763f4acf75c98a1', 's:33:\"1urLfEX5I5RWfAkzd1OYB1htZPZJeMLrD\";', 1779188917),
('mmecloud-cache-gdrive_folder_d83dab444fcc7f3ab1a5769114fb5118', 's:33:\"1e-Jy1QO7grP2UprHh_6Qh3K3okqXb49r\";', 1779172805),
('mmecloud-cache-gdrive_folder_e663bf254bd1a39a543c8390a1bfe1ce', 's:33:\"1wh9tlvwiaO504OKmnC9UxOq7k-mGiFLx\";', 1779172807),
('mmecloud-cache-gdrive_folder_ee7613e9a430da9a7eb964fc99248485', 's:33:\"1x8rB3F_3qpRdnxK9Fr54pdnz2XbxNpx_\";', 1779172807),
('mmecloud-cache-maaza4101@gmail.com|127.0.0.1', 'i:1;', 1778581242),
('mmecloud-cache-maaza4101@gmail.com|127.0.0.1:timer', 'i:1778581242;', 1778581242),
('mmecloud-cache-spatie.permission.cache', 'a:3:{s:5:\"alias\";a:3:{s:1:\"a\";s:2:\"id\";s:1:\"b\";s:4:\"name\";s:1:\"c\";s:10:\"guard_name\";}s:11:\"permissions\";a:19:{i:0;a:3:{s:1:\"a\";i:1;s:1:\"b\";s:12:\"create_order\";s:1:\"c\";s:3:\"web\";}i:1;a:3:{s:1:\"a\";i:2;s:1:\"b\";s:10:\"view_order\";s:1:\"c\";s:3:\"web\";}i:2;a:3:{s:1:\"a\";i:3;s:1:\"b\";s:10:\"edit_order\";s:1:\"c\";s:3:\"web\";}i:3;a:3:{s:1:\"a\";i:4;s:1:\"b\";s:23:\"send_order_chat_message\";s:1:\"c\";s:3:\"web\";}i:4;a:3:{s:1:\"a\";i:5;s:1:\"b\";s:15:\"view_order_chat\";s:1:\"c\";s:3:\"web\";}i:5;a:3:{s:1:\"a\";i:6;s:1:\"b\";s:18:\"upload_order_files\";s:1:\"c\";s:3:\"web\";}i:6;a:3:{s:1:\"a\";i:7;s:1:\"b\";s:25:\"view_download_order_files\";s:1:\"c\";s:3:\"web\";}i:7;a:3:{s:1:\"a\";i:8;s:1:\"b\";s:17:\"create_order_task\";s:1:\"c\";s:3:\"web\";}i:8;a:3:{s:1:\"a\";i:9;s:1:\"b\";s:15:\"edit_order_task\";s:1:\"c\";s:3:\"web\";}i:9;a:3:{s:1:\"a\";i:10;s:1:\"b\";s:24:\"add_team_member_to_order\";s:1:\"c\";s:3:\"web\";}i:10;a:3:{s:1:\"a\";i:11;s:1:\"b\";s:26:\"view_team_members_in_order\";s:1:\"c\";s:3:\"web\";}i:11;a:3:{s:1:\"a\";i:12;s:1:\"b\";s:29:\"remove_team_member_from_order\";s:1:\"c\";s:3:\"web\";}i:12;a:3:{s:1:\"a\";i:13;s:1:\"b\";s:19:\"change_order_status\";s:1:\"c\";s:3:\"web\";}i:13;a:3:{s:1:\"a\";i:14;s:1:\"b\";s:10:\"view_users\";s:1:\"c\";s:3:\"web\";}i:14;a:3:{s:1:\"a\";i:15;s:1:\"b\";s:17:\"view_user_details\";s:1:\"c\";s:3:\"web\";}i:15;a:3:{s:1:\"a\";i:16;s:1:\"b\";s:11:\"create_user\";s:1:\"c\";s:3:\"web\";}i:16;a:3:{s:1:\"a\";i:17;s:1:\"b\";s:9:\"edit_user\";s:1:\"c\";s:3:\"web\";}i:17;a:3:{s:1:\"a\";i:18;s:1:\"b\";s:24:\"activate_deactivate_user\";s:1:\"c\";s:3:\"web\";}i:18;a:3:{s:1:\"a\";i:19;s:1:\"b\";s:11:\"delete_user\";s:1:\"c\";s:3:\"web\";}}s:5:\"roles\";a:0:{}}', 1778672133);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'SMM', '2026-04-11 02:31:53', '2026-04-11 02:31:53'),
(2, 'BD', '2026-04-11 02:31:53', '2026-04-11 02:31:53'),
(3, 'DEVELOPER BD CLIENT', '2026-04-11 02:31:53', '2026-04-11 02:31:53'),
(4, 'PMS', '2026-05-12 11:26:41', '2026-05-12 11:26:41');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `files`
--

CREATE TABLE `files` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_name_user` varchar(255) DEFAULT NULL,
  `uploaded_date` datetime DEFAULT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `uploaded_user` bigint(20) UNSIGNED NOT NULL,
  `file_size` int(11) DEFAULT NULL,
  `file_description` text DEFAULT NULL,
  `file_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `files`
--

INSERT INTO `files` (`id`, `file_name`, `file_name_user`, `uploaded_date`, `order_id`, `uploaded_user`, `file_size`, `file_description`, `file_url`, `created_at`, `updated_at`) VALUES
(1, 'Screenshot 2026-04-20 115445.png', 'Screenshot 2026-04-20 115445.png', '2026-04-30 05:34:05', 1, 5, 292138, NULL, 'https://drive.google.com/file/d/139yIKMakg0DLE5YCHb4qSwnqDs5PUegY/view?usp=drivesdk', '2026-04-30 00:34:05', '2026-04-30 00:34:05'),
(2, 'Screenshot 2026-04-20 115445.png', 'Screenshot 2026-04-20 115445.png', '2026-04-30 07:26:13', 2, 5, 292138, NULL, 'https://drive.google.com/file/d/1XKf7F-s3ttc8km5G7Jpf6iWeYVUpVZId/view?usp=drivesdk', '2026-04-30 02:26:13', '2026-04-30 02:26:13'),
(3, 'task2.drawio.png', 'task2.drawio.png', '2026-04-30 07:26:16', 2, 5, 157284, NULL, 'https://drive.google.com/file/d/1q_QJD44nQSIRBGHdAMWmxOepbNGjCsvM/view?usp=drivesdk', '2026-04-30 02:26:16', '2026-04-30 02:26:16'),
(4, 'Screenshot 2026-04-20 115445.png', 'Abc', '2026-04-30 07:44:38', 3, 5, 292138, 'Test description', 'https://drive.google.com/file/d/1_VKMo_4uV941YmnAUB4uG4pE-iNEWVO_/view?usp=drivesdk', '2026-04-30 02:44:38', '2026-04-30 02:44:38'),
(5, 'dreamcar.webp', 's', '2026-04-30 10:11:41', 4, 5, 67186, 'd', 'https://drive.google.com/file/d/18Ni1jY_L-qk7ms3fssS0sYUpBihaPn9J/view?usp=drivesdk', '2026-04-30 05:11:41', '2026-04-30 05:11:41'),
(6, 'Screenshot 2026-04-20 115445.png', 'ds', '2026-04-30 10:29:26', 5, 5, 292138, 'ds', 'https://drive.google.com/file/d/1Rkn1g6Eac4SyeRJiuSeSYXICDkigFIDv/view?usp=drivesdk', '2026-04-30 05:29:26', '2026-04-30 05:29:26'),
(7, 'Screenshot 2026-04-20 115445.png', 'sda', '2026-05-02 06:35:20', 7, 5, 292138, 'dsa d', 'https://drive.google.com/file/d/1iR3lhSaVQH3-SFdbrt_BqB5Nqhurho4B/view?usp=drivesdk', '2026-05-02 01:35:20', '2026-05-02 01:35:20'),
(8, 'Screenshot 2026-04-20 115445.png', 'sfddddd', '2026-05-02 06:47:04', 8, 5, 292138, 'fds sdf', 'https://drive.google.com/file/d/1aUYOBkzm-7v9RGJqy8Ra9wmZ0VwI3Qgz/view?usp=drivesdk', '2026-05-02 01:47:04', '2026-05-08 01:13:43'),
(9, 'Coexistence_API_Flow (1).docx', 'dsa', '2026-05-02 09:54:55', 9, 5, 29119, 'dsa', 'https://docs.google.com/document/d/1UDJYGw-0jbts0eeO71_UY-Z3PWEj0TQL/edit?usp=drivesdk&ouid=110130974400245683331&rtpof=true&sd=true', '2026-05-02 04:54:55', '2026-05-02 04:54:55'),
(10, 'Screenshot 2026-04-20 115445.png', 'sad', '2026-05-08 05:36:44', 10, 3, 292138, 'dsa d', 'https://drive.google.com/file/d/1VV7HidPWqpIQDYIu_npkjFMXGZzwS-DN/view?usp=drivesdk', '2026-05-08 00:36:44', '2026-05-08 00:36:44'),
(11, 'download.jfif', 'df', '2026-05-08 06:17:41', 8, 5, 7681, 'df', 'https://drive.google.com/file/d/16YJm0cxUWa_PT_qEuzk3HvMr2HV5F7pl/view?usp=drivesdk', '2026-05-08 01:17:41', '2026-05-08 01:17:41'),
(12, 'Screenshot 2026-04-20 115445.png', 'qwertyu', '2026-05-08 06:21:08', 8, 5, 292138, 'qwer qwerty qwerty qwrty qerty qwerty qwrety qwerty qwerty qwerty qwerty', 'https://drive.google.com/file/d/1h2fQfXeAi__nRuOsXN1QN9qilbheyBIQ/view?usp=drivesdk', '2026-05-08 01:21:08', '2026-05-08 01:21:08'),
(13, 'Screenshot 2026-04-20 115445.png', 'dsa sad', '2026-05-08 06:22:45', 9, 5, 292138, 'sad sad sda', 'https://drive.google.com/file/d/1aR5IZ3xAr5xx6NxXnS966GMLRK8TLRvU/view?usp=drivesdk', '2026-05-08 01:22:45', '2026-05-08 01:22:45'),
(14, 'Screenshot 2026-04-20 115445.png', 'ads', '2026-05-08 06:32:37', 9, 5, 292138, 'dsasad', 'https://drive.google.com/file/d/1TQv0KTQSfpiNySPVWc35Zo-HJIqlSLOi/view?usp=drivesdk', '2026-05-08 01:32:37', '2026-05-08 01:32:37'),
(15, 'Screenshot 2026-04-20 115445.png', 'ads', '2026-05-08 06:32:41', 9, 5, 292138, 'dsasad', 'https://drive.google.com/file/d/1kCnAdFAsx6wjMg4tPnZ_A8iuxKlKbL01/view?usp=drivesdk', '2026-05-08 01:32:41', '2026-05-08 01:32:41'),
(16, 'Screenshot 2026-04-20 115445.png', 'fds', '2026-05-08 06:46:33', 9, 5, 292138, 'fds dsf', 'https://drive.google.com/file/d/14ih9th5rHws41sMl1251tPk_sg5-9EIN/view?usp=drivesdk', '2026-05-08 01:46:33', '2026-05-08 01:46:33'),
(17, '1774425304_dreamcar.webp', 'sda', '2026-05-08 06:48:45', 9, 5, 67186, 'sad', 'https://drive.google.com/file/d/1oZBP5q3t6KernCnihbZzvvZgeqYxOYYL/view?usp=drivesdk', '2026-05-08 01:48:45', '2026-05-08 01:48:45'),
(18, 'download.jfif', 'testing', '2026-05-08 06:51:35', 9, 5, 7681, 'testing', 'https://drive.google.com/file/d/1GBW-aZa65dDHb03bixRRVzvZG3E0X_WK/view?usp=drivesdk', '2026-05-08 01:51:35', '2026-05-08 01:51:35'),
(19, 'dreamcar.webp', 'Final Testing', '2026-05-08 07:11:01', 9, 5, 67186, 'Final Testing Final Testing Final Testing', 'https://drive.google.com/file/d/1Q5QKsqTGOIU-lcZXZN8NggkzsQlGyNJM/view?usp=drivesdk', '2026-05-08 02:11:01', '2026-05-08 02:11:01'),
(20, 'dreamcar.webp', 'Final Testing', '2026-05-08 07:11:15', 9, 5, 67186, 'Final Testing Final Testing Final Testing', 'https://drive.google.com/file/d/1O7Y6khcwB7DG2CSsFmCu4G2zueV6YhKz/view?usp=drivesdk', '2026-05-08 02:11:15', '2026-05-08 02:11:15'),
(22, '10mb.pdf', 'Testing', '2026-05-12 11:07:12', 12, 5, 10490314, 'Testing file from orders', 'https://drive.google.com/file/d/19vGUO2TosV4cLzxLut_gJ59sAQF7XNXm/view?usp=drivesdk', '2026-05-12 06:07:12', '2026-05-12 06:07:12'),
(23, 'sfd.zip', 'sda', '2026-05-12 11:40:12', 12, 5, 292331, 'df ff sss fdfd fdg fdfd gg fd fd gfds  sf fdsf f f g gfgf gf fg', 'https://drive.google.com/file/d/1-MSXbR_zKb5ylWPuiX2pcgN_iUnZ8a89/view?usp=drivesdk', '2026-05-12 06:40:12', '2026-05-12 06:40:12'),
(24, 'sfd.png', 'sda', '2026-05-12 15:44:14', 11, 5, 292138, NULL, 'https://drive.google.com/file/d/1E578YGZKXfyq5NvPKIzxjDAKmofwPoGJ/view?usp=drivesdk', '2026-05-12 10:44:14', '2026-05-12 10:44:14'),
(25, 'sfd.png', 'dsf', '2026-05-12 16:08:42', 13, 5, 292138, 'dfs', 'https://drive.google.com/file/d/1L0ysYptFV-0OTeq_nrZtivlyaCKD17Sq/view?usp=drivesdk', '2026-05-12 11:08:42', '2026-05-12 11:08:42');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_04_09_045107_create_permission_tables', 1),
(5, '2026_04_09_061609_create_departments_table', 1),
(6, '2026_04_09_061942_add_fields_to_users_table', 1),
(7, '2026_04_09_062040_create_orders_table', 1),
(8, '2026_04_09_062117_create_files_table', 1),
(9, '2026_04_09_062342_create_tasks_table', 2),
(10, '2026_04_09_074323_add_role_id_to_users_table', 2),
(11, '2026_04_20_061251_add_suspend_reason_to_users_table', 3),
(12, '2026_04_21_063328_add_two_factor_to_users_table', 4),
(13, '2026_04_24_111845_add_order_id_to_orders_table', 5),
(14, '2026_04_24_113258_create_order_team_members_table', 5),
(15, '2026_04_27_053012_create_notifications_table', 5),
(16, '2026_04_28_100502_update_orders_table_replace_client_id_with_client_department_id', 6),
(17, '2026_04_28_111037_rename_client_department_id_to_department_id_in_orders_table', 7),
(18, '2026_04_30_065341_add_open_to_freelancers_to_orders_table', 8),
(19, '2026_04_30_065518_create_order_freelancer_responses_table', 9),
(20, '2026_05_02_105212_create_order_revisions_table', 10),
(21, '2026_05_04_113655_create_order_chats_table', 11),
(22, '2026_05_04_113714_create_order_chat_attachments_table', 11),
(23, '2026_05_04_113731_create_order_chat_notifications_table', 11),
(24, '2026_05_07_065237_add_reply_to_id_to_order_chats_table', 12),
(25, '2026_05_07_065245_create_order_chat_mentions_table', 12),
(26, '2026_05_09_111844_add_notification_indexes', 13),
(27, '2026_05_11_132509_create_order_qas_table', 14);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_permissions`
--

INSERT INTO `model_has_permissions` (`permission_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 3),
(1, 'App\\Models\\User', 6),
(1, 'App\\Models\\User', 7),
(1, 'App\\Models\\User', 8),
(1, 'App\\Models\\User', 9),
(2, 'App\\Models\\User', 3),
(2, 'App\\Models\\User', 6),
(2, 'App\\Models\\User', 7),
(2, 'App\\Models\\User', 8),
(2, 'App\\Models\\User', 9),
(3, 'App\\Models\\User', 3),
(3, 'App\\Models\\User', 7),
(3, 'App\\Models\\User', 8),
(3, 'App\\Models\\User', 9),
(4, 'App\\Models\\User', 3),
(4, 'App\\Models\\User', 7),
(4, 'App\\Models\\User', 9),
(5, 'App\\Models\\User', 3),
(5, 'App\\Models\\User', 7),
(5, 'App\\Models\\User', 9),
(6, 'App\\Models\\User', 3),
(6, 'App\\Models\\User', 9),
(7, 'App\\Models\\User', 3),
(7, 'App\\Models\\User', 9),
(8, 'App\\Models\\User', 3),
(9, 'App\\Models\\User', 3),
(10, 'App\\Models\\User', 3),
(11, 'App\\Models\\User', 3),
(13, 'App\\Models\\User', 3),
(14, 'App\\Models\\User', 2),
(14, 'App\\Models\\User', 3),
(14, 'App\\Models\\User', 6),
(15, 'App\\Models\\User', 3),
(17, 'App\\Models\\User', 2),
(17, 'App\\Models\\User', 3);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 5),
(2, 'App\\Models\\User', 2),
(2, 'App\\Models\\User', 3),
(3, 'App\\Models\\User', 6),
(4, 'App\\Models\\User', 9),
(5, 'App\\Models\\User', 7),
(5, 'App\\Models\\User', 8);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` char(36) NOT NULL,
  `type` varchar(255) NOT NULL,
  `notifiable_type` varchar(255) NOT NULL,
  `notifiable_id` bigint(20) UNSIGNED NOT NULL,
  `data` text NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
('09fef044-8ef1-4996-95f0-78b30172cf56', 'App\\Notifications\\OrderQaAddedNotification', 'App\\Models\\User', 3, '{\"type\":\"order_qa_added\",\"order_db_id\":8,\"qa_id\":2,\"order_ref\":\"#00007\",\"order_title\":\"sfdss\",\"message\":\"QA revision added for order #00007: sfdss\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/orders\\/8\",\"icon\":\"ri-error-warning-line\",\"color\":\"warning\",\"sound\":true}', NULL, '2026-05-11 10:33:19', '2026-05-11 10:33:19'),
('1191bfa1-59e9-47e2-a6c8-dcac8264f190', 'App\\Notifications\\OrderCreatedNotification', 'App\\Models\\User', 3, '{\"type\":\"order_created\",\"order_db_id\":11,\"order_ref\":\"#00010\",\"order_title\":\"Assessment 02 - Part B: Clinical Scenario - Knowledge Based- 1000 Words - AR - IQ - MAK\",\"message\":\"You were assigned to order #00010: Assessment 02 - Part B: Clinical Scenario - Knowledge Based- 1000 Words - AR - IQ - MAK\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/orders\\/11\",\"icon\":\"ri-file-list-3-line\",\"color\":\"primary\",\"sound\":true}', NULL, '2026-05-09 07:12:17', '2026-05-09 07:12:17'),
('3bc73614-0534-4ca6-a736-00ef60eb2a8f', 'App\\Notifications\\OrderQaAddedNotification', 'App\\Models\\User', 6, '{\"type\":\"order_qa_added\",\"order_db_id\":12,\"qa_id\":3,\"order_ref\":\"#00011\",\"order_title\":\"OC - 02 Online Classes - 07 Weeks - DW - IA - DA\",\"message\":\"QA revision added for order #00011: OC - 02 Online Classes - 07 Weeks - DW - IA - DA\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/orders\\/12\",\"icon\":\"ri-error-warning-line\",\"color\":\"warning\",\"sound\":true}', NULL, '2026-05-12 07:09:24', '2026-05-12 07:09:24'),
('41a3413f-004c-4c08-babb-c3145d5dc37d', 'App\\Notifications\\TaskAssignedNotification', 'App\\Models\\User', 3, '{\"type\":\"task_assigned\",\"order_db_id\":12,\"order_ref\":\"#00011\",\"order_title\":\"OC - 02 Online Classes - 07 Weeks - DW - IA - DA\",\"task_id\":4,\"message\":\"New task assigned: Task\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/orders\\/12\",\"icon\":\"ri-task-line\",\"color\":\"primary\",\"sound\":true}', NULL, '2026-05-12 06:35:24', '2026-05-12 06:35:24'),
('4a2dbc64-4f15-487e-9067-e65e56be55b4', 'App\\Notifications\\OrderFileUploadedNotification', 'App\\Models\\User', 6, '{\"type\":\"order_file_uploaded\",\"order_db_id\":9,\"file_id\":21,\"order_ref\":\"#00008\",\"order_title\":\"dsas sda\",\"file_name\":\"ddd\",\"message\":\"New file uploaded in order #00008: dsas sda\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/orders\\/9\",\"icon\":\"ri-file-upload-line\",\"color\":\"info\",\"sound\":true}', NULL, '2026-05-08 02:24:07', '2026-05-08 02:24:07'),
('59fae6d2-1527-486d-a23d-777ea055d345', 'App\\Notifications\\RevisionAssignedNotification', 'App\\Models\\User', 3, '{\"type\":\"revision_assigned\",\"order_db_id\":11,\"order_ref\":\"#00010\",\"order_title\":\"Assessment 02 - Part B: Clinical Scenario - Knowledge Based- 1000 Words - AR - IQ - MAK\",\"revision_id\":8,\"message\":\"New revision assigned: Testing\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/orders\\/11\",\"icon\":\"ri-refresh-line\",\"color\":\"info\",\"sound\":true}', NULL, '2026-05-12 06:50:12', '2026-05-12 06:50:12'),
('5b67ba46-7b82-4bc8-bae3-045753ea7115', 'App\\Notifications\\OrderCreatedNotification', 'App\\Models\\User', 3, '{\"type\":\"order_created\",\"order_db_id\":13,\"order_ref\":\"#00012\",\"order_title\":\"Tesint\",\"message\":\"You were assigned to order #00012: Tesint\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/orders\\/13\",\"icon\":\"ri-file-list-3-line\",\"color\":\"primary\",\"sound\":true}', NULL, '2026-05-12 11:08:49', '2026-05-12 11:08:49'),
('5ff19d80-71e4-47dd-99af-6ad0137f0c72', 'App\\Notifications\\OrderQaAddedNotification', 'App\\Models\\User', 5, '{\"type\":\"order_qa_added\",\"order_db_id\":12,\"qa_id\":3,\"order_ref\":\"#00011\",\"order_title\":\"OC - 02 Online Classes - 07 Weeks - DW - IA - DA\",\"message\":\"QA revision added for order #00011: OC - 02 Online Classes - 07 Weeks - DW - IA - DA\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/orders\\/12\",\"icon\":\"ri-error-warning-line\",\"color\":\"warning\",\"sound\":true}', NULL, '2026-05-12 07:09:24', '2026-05-12 07:09:24'),
('601cdc10-274d-4704-8adb-fca2e3468ab6', 'App\\Notifications\\OrderQaAddedNotification', 'App\\Models\\User', 7, '{\"type\":\"order_qa_added\",\"order_db_id\":12,\"qa_id\":3,\"order_ref\":\"#00011\",\"order_title\":\"OC - 02 Online Classes - 07 Weeks - DW - IA - DA\",\"message\":\"QA revision added for order #00011: OC - 02 Online Classes - 07 Weeks - DW - IA - DA\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/orders\\/12\",\"icon\":\"ri-error-warning-line\",\"color\":\"warning\",\"sound\":true}', NULL, '2026-05-12 07:09:24', '2026-05-12 07:09:24'),
('710cabfa-6d86-4a5a-8380-3da55b98c252', 'App\\Notifications\\OrderQaAddedNotification', 'App\\Models\\User', 3, '{\"type\":\"order_qa_added\",\"order_db_id\":8,\"qa_id\":1,\"order_ref\":\"#00007\",\"order_title\":\"sfdss\",\"message\":\"QA revision added for order #00007: sfdss\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/orders\\/8\",\"icon\":\"ri-error-warning-line\",\"color\":\"warning\",\"sound\":true}', NULL, '2026-05-11 10:23:54', '2026-05-11 10:23:54'),
('71ba77b8-9f80-48e0-ae87-832333c04b45', 'App\\Notifications\\OrderQaAddedNotification', 'App\\Models\\User', 4, '{\"type\":\"order_qa_added\",\"order_db_id\":8,\"qa_id\":1,\"order_ref\":\"#00007\",\"order_title\":\"sfdss\",\"message\":\"QA revision added for order #00007: sfdss\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/orders\\/8\",\"icon\":\"ri-error-warning-line\",\"color\":\"warning\",\"sound\":true}', NULL, '2026-05-11 10:23:54', '2026-05-11 10:23:54'),
('8d114df1-71b8-44fb-8908-d6a632814821', 'App\\Notifications\\OrderFileUploadedNotification', 'App\\Models\\User', 6, '{\"type\":\"order_file_uploaded\",\"order_db_id\":11,\"file_id\":24,\"order_ref\":\"#00010\",\"order_title\":\"Assessment 02 - Part B: Clinical Scenario - Knowledge Based- 1000 Words - AR - IQ - MAK\",\"file_name\":\"sda\",\"message\":\"New file uploaded in order #00010: Assessment 02 - Part B: Clinical Scenario - Knowledge Based- 1000 Words - AR - IQ - MAK\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/orders\\/11\",\"icon\":\"ri-file-upload-line\",\"color\":\"info\",\"sound\":true}', NULL, '2026-05-12 10:44:20', '2026-05-12 10:44:20'),
('a18986f4-4b61-4346-8bfb-644460f8eaf0', 'App\\Notifications\\OrderFileUploadedNotification', 'App\\Models\\User', 3, '{\"type\":\"order_file_uploaded\",\"order_db_id\":11,\"file_id\":24,\"order_ref\":\"#00010\",\"order_title\":\"Assessment 02 - Part B: Clinical Scenario - Knowledge Based- 1000 Words - AR - IQ - MAK\",\"file_name\":\"sda\",\"message\":\"New file uploaded in order #00010: Assessment 02 - Part B: Clinical Scenario - Knowledge Based- 1000 Words - AR - IQ - MAK\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/orders\\/11\",\"icon\":\"ri-file-upload-line\",\"color\":\"info\",\"sound\":true}', NULL, '2026-05-12 10:44:18', '2026-05-12 10:44:18'),
('a9759856-89c1-4ce6-bc17-895466c45db8', 'App\\Notifications\\RevisionAssignedNotification', 'App\\Models\\User', 3, '{\"type\":\"revision_assigned\",\"order_db_id\":8,\"order_ref\":\"#00007\",\"order_title\":\"sfdss\",\"revision_id\":7,\"message\":\"New revision assigned: dsf fd s\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/orders\\/8\",\"icon\":\"ri-refresh-line\",\"color\":\"info\",\"sound\":true}', NULL, '2026-05-09 04:49:55', '2026-05-09 04:49:55'),
('b17bf987-ef20-43bd-80ce-9db35bc46ac3', 'App\\Notifications\\OrderQaAddedNotification', 'App\\Models\\User', 2, '{\"type\":\"order_qa_added\",\"order_db_id\":8,\"qa_id\":2,\"order_ref\":\"#00007\",\"order_title\":\"sfdss\",\"message\":\"QA revision added for order #00007: sfdss\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/orders\\/8\",\"icon\":\"ri-error-warning-line\",\"color\":\"warning\",\"sound\":true}', NULL, '2026-05-11 10:33:19', '2026-05-11 10:33:19'),
('bbfaeb5a-b336-4104-a633-9a88c8f75e43', 'App\\Notifications\\TaskAssignedNotification', 'App\\Models\\User', 3, '{\"type\":\"task_assigned\",\"order_db_id\":12,\"order_ref\":\"#00011\",\"order_title\":\"OC - 02 Online Classes - 07 Weeks - DW - IA - DA\",\"task_id\":5,\"message\":\"New task assigned: sda\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/orders\\/12\",\"icon\":\"ri-task-line\",\"color\":\"primary\",\"sound\":true}', NULL, '2026-05-12 06:36:36', '2026-05-12 06:36:36'),
('be958ce9-9924-4b5a-b562-b6d33068d25b', 'App\\Notifications\\OrderQaAddedNotification', 'App\\Models\\User', 7, '{\"type\":\"order_qa_added\",\"order_db_id\":8,\"qa_id\":1,\"order_ref\":\"#00007\",\"order_title\":\"sfdss\",\"message\":\"QA revision added for order #00007: sfdss\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/orders\\/8\",\"icon\":\"ri-error-warning-line\",\"color\":\"warning\",\"sound\":true}', '2026-05-11 10:24:33', '2026-05-11 10:23:54', '2026-05-11 10:24:33'),
('c5d23e6f-9138-49e9-8752-0d140fc7df86', 'App\\Notifications\\OrderQaAddedNotification', 'App\\Models\\User', 2, '{\"type\":\"order_qa_added\",\"order_db_id\":8,\"qa_id\":1,\"order_ref\":\"#00007\",\"order_title\":\"sfdss\",\"message\":\"QA revision added for order #00007: sfdss\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/orders\\/8\",\"icon\":\"ri-error-warning-line\",\"color\":\"warning\",\"sound\":true}', NULL, '2026-05-11 10:23:54', '2026-05-11 10:23:54'),
('c65a1d29-70c5-49b2-b544-01d8caf1502e', 'App\\Notifications\\OrderFileUploadedNotification', 'App\\Models\\User', 3, '{\"type\":\"order_file_uploaded\",\"order_db_id\":12,\"file_id\":23,\"order_ref\":\"#00011\",\"order_title\":\"OC - 02 Online Classes - 07 Weeks - DW - IA - DA\",\"file_name\":\"sda\",\"message\":\"New file uploaded in order #00011: OC - 02 Online Classes - 07 Weeks - DW - IA - DA\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/orders\\/12\",\"icon\":\"ri-file-upload-line\",\"color\":\"info\",\"sound\":true}', NULL, '2026-05-12 06:40:18', '2026-05-12 06:40:18'),
('da5487a6-f06f-4caf-85f6-7d77da945556', 'App\\Notifications\\OrderQaAddedNotification', 'App\\Models\\User', 3, '{\"type\":\"order_qa_added\",\"order_db_id\":12,\"qa_id\":3,\"order_ref\":\"#00011\",\"order_title\":\"OC - 02 Online Classes - 07 Weeks - DW - IA - DA\",\"message\":\"QA revision added for order #00011: OC - 02 Online Classes - 07 Weeks - DW - IA - DA\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/orders\\/12\",\"icon\":\"ri-error-warning-line\",\"color\":\"warning\",\"sound\":true}', NULL, '2026-05-12 07:09:24', '2026-05-12 07:09:24'),
('df1844dc-82bb-4e2e-b70d-23e61679bf58', 'App\\Notifications\\OrderQaAddedNotification', 'App\\Models\\User', 4, '{\"type\":\"order_qa_added\",\"order_db_id\":8,\"qa_id\":2,\"order_ref\":\"#00007\",\"order_title\":\"sfdss\",\"message\":\"QA revision added for order #00007: sfdss\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/orders\\/8\",\"icon\":\"ri-error-warning-line\",\"color\":\"warning\",\"sound\":true}', NULL, '2026-05-11 10:33:19', '2026-05-11 10:33:19'),
('e015070f-9247-4bcd-bdd4-83ca5b385383', 'App\\Notifications\\OrderFileUploadedNotification', 'App\\Models\\User', 6, '{\"type\":\"order_file_uploaded\",\"order_db_id\":12,\"file_id\":23,\"order_ref\":\"#00011\",\"order_title\":\"OC - 02 Online Classes - 07 Weeks - DW - IA - DA\",\"file_name\":\"sda\",\"message\":\"New file uploaded in order #00011: OC - 02 Online Classes - 07 Weeks - DW - IA - DA\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/orders\\/12\",\"icon\":\"ri-file-upload-line\",\"color\":\"info\",\"sound\":true}', NULL, '2026-05-12 06:40:20', '2026-05-12 06:40:20'),
('e331ec8f-6edc-4560-9084-9455fef86b24', 'App\\Notifications\\OrderCreatedNotification', 'App\\Models\\User', 3, '{\"type\":\"order_created\",\"order_db_id\":12,\"order_ref\":\"#00011\",\"order_title\":\"OC - 02 Online Classes - 07 Weeks - DW - IA - DA\",\"message\":\"You were assigned to order #00011: OC - 02 Online Classes - 07 Weeks - DW - IA - DA\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/orders\\/12\",\"icon\":\"ri-file-list-3-line\",\"color\":\"primary\",\"sound\":true}', '2026-05-12 06:08:25', '2026-05-12 06:07:16', '2026-05-12 06:08:25'),
('e5ea72b0-036a-4e36-9783-ec2ea8285ba2', 'App\\Notifications\\OrderQaAddedNotification', 'App\\Models\\User', 7, '{\"type\":\"order_qa_added\",\"order_db_id\":8,\"qa_id\":2,\"order_ref\":\"#00007\",\"order_title\":\"sfdss\",\"message\":\"QA revision added for order #00007: sfdss\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/orders\\/8\",\"icon\":\"ri-error-warning-line\",\"color\":\"warning\",\"sound\":true}', NULL, '2026-05-11 10:33:19', '2026-05-11 10:33:19'),
('eb2bfb22-97ad-4a4b-b822-e4be3382ef35', 'App\\Notifications\\FreelancerOrderAcceptedNotification', 'App\\Models\\User', 3, '{\"type\":\"freelancer_order_accepted\",\"order_db_id\":12,\"order_ref\":\"#00011\",\"order_title\":\"OC - 02 Online Classes - 07 Weeks - DW - IA - DA\",\"message\":\"freelancer accepted order #00011: OC - 02 Online Classes - 07 Weeks - DW - IA - DA\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/orders\\/12\",\"icon\":\"ri-user-add-line\",\"color\":\"success\",\"sound\":true}', NULL, '2026-05-12 06:43:23', '2026-05-12 06:43:23');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` varchar(20) DEFAULT NULL,
  `order_title` varchar(255) NOT NULL,
  `department_id` bigint(20) UNSIGNED DEFAULT NULL,
  `progress` int(11) NOT NULL DEFAULT 0,
  `status` enum('Done','On Hold','Active','Cancelled','Revision') NOT NULL DEFAULT 'Active',
  `open_to_freelancers` tinyint(1) NOT NULL DEFAULT 0,
  `start_date` datetime DEFAULT NULL,
  `deadline` datetime DEFAULT NULL,
  `writer_deadline` datetime DEFAULT NULL,
  `service_type` enum('ESSAY WRITING','DISSERTATION WRITING','COURSEWORK WRITING','ASSIGNMENT WRITING','TERM PAPERS','RESEARCH PAPERS','EDITING','FORMATTING','PROOFREADING','THESIS WRITING','CUSTOM ESSAY WRITING','COLLEGE ESSAYS','WRITE MY PAPER','COLLEGE PAPERS','SCHOOL PAPERS','BUY ESSAY PAPER','WRITE MY ESSAY','CHEAP ESSAYS') DEFAULT NULL,
  `product_type` enum('Argumentative Essay','Comparison Essay','Descriptive Essay','Evaluation Essay','Expository Essay','Informal Essay','Cause And Effect Essay','Comparison And Contrast Essay','Classification Essay','Literary Essay','Research Essay','Review Essay','Persuasive Essay','Sequence Essay','Narrative Essay','Presentation','Dissertation Formatting') DEFAULT NULL,
  `number_of_pages` int(11) NOT NULL DEFAULT 1,
  `academic_level` enum('High School','Under Graduate','Master','Ph.D') DEFAULT NULL,
  `subject_area` varchar(255) DEFAULT NULL,
  `referencing_style` enum('APA','CBE','Chicago','Harvard','MLA','Oxford','Turabian','Vancouver','OSCOLA') DEFAULT NULL,
  `number_of_references` int(11) NOT NULL DEFAULT 0,
  `preferred_language_style` enum('ENGLISH (U.S)','ENGLISH (U.K)') DEFAULT NULL,
  `description` text DEFAULT NULL,
  `signed` varchar(250) DEFAULT NULL,
  `order_country` varchar(250) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_id`, `order_title`, `department_id`, `progress`, `status`, `open_to_freelancers`, `start_date`, `deadline`, `writer_deadline`, `service_type`, `product_type`, `number_of_pages`, `academic_level`, `subject_area`, `referencing_style`, `number_of_references`, `preferred_language_style`, `description`, `signed`, `order_country`, `user_id`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, '#00001', 'Testing Order For MME', 3, 30, 'Active', 0, '2026-04-30 05:34:01', '2026-04-30 15:31:00', '2026-04-30 15:31:00', 'COURSEWORK WRITING', 'Argumentative Essay', 2, 'High School', 'Public Health', 'APA', 2, 'ENGLISH (U.S)', '<p>wf a</p>', 'Webnike', 'Argentina', 5, '2026-05-02 01:32:41', '2026-04-30 00:34:01', '2026-05-02 01:32:41'),
(2, '#00002', 'Testing Order For MME', 3, 31, 'Active', 1, '2026-04-30 07:26:06', '2026-04-30 17:25:00', '2026-04-30 17:25:00', 'DISSERTATION WRITING', 'Comparison Essay', 3, 'Under Graduate', 'English Literature', 'CBE', 3, 'ENGLISH (U.K)', '<p>dsf dsf&nbsp;</p>', 'Webnike', 'Argentina', 5, NULL, '2026-04-30 02:26:06', '2026-04-30 02:26:06'),
(3, '#00003', 'dsf', 3, 32, 'Active', 0, '2026-04-30 07:44:31', '2026-04-30 17:43:00', '2026-04-30 17:43:00', 'DISSERTATION WRITING', 'Comparison Essay', 4, 'High School', 'English Literature', 'CBE', 44, 'ENGLISH (U.K)', '<p>fdsds</p>', 'web', 'Australia', 5, NULL, '2026-04-30 02:44:31', '2026-04-30 05:24:59'),
(4, '#00004', 'fds', 2, 35, 'Active', 0, '2026-04-30 10:11:35', '2026-04-30 20:10:00', '2026-04-30 20:10:00', 'COURSEWORK WRITING', 'Evaluation Essay', 3, 'Master', 'American Literature', 'Harvard', 3, 'ENGLISH (U.K)', '<p>dsf</p>', 'Webnike', 'Australia', 5, '2026-05-02 01:12:44', '2026-04-30 05:11:35', '2026-05-02 01:12:44'),
(5, '#00005', 'free', 3, 34, 'Active', 0, '2026-04-30 10:29:20', '2026-04-30 20:28:00', '2026-04-30 20:28:00', 'DISSERTATION WRITING', 'Descriptive Essay', 2, 'Under Graduate', 'English Literature', 'CBE', 2, 'ENGLISH (U.K)', '<p>ds&nbsp;</p>', 'Webnike', 'Austria', 5, NULL, '2026-04-30 05:29:20', '2026-04-30 05:29:55'),
(7, '#00006', 'Testing Order For MME', 3, 18, 'Active', 1, '2026-05-02 06:35:14', '2026-05-02 16:32:00', '2026-05-02 16:32:00', 'DISSERTATION WRITING', 'Descriptive Essay', 2, 'Under Graduate', 'English Literature', 'CBE', 2, 'ENGLISH (U.K)', '<p>dsf</p>', 'Webnike', 'Albania', 5, NULL, '2026-05-02 01:35:14', '2026-05-02 01:35:14'),
(8, '#00007', 'sfdss', 3, 0, 'Revision', 0, '2026-05-02 06:46:59', '2026-05-02 16:42:00', '2026-05-02 16:42:00', 'DISSERTATION WRITING', 'Descriptive Essay', 2, 'High School', 'English Literature', 'APA', 2, 'ENGLISH (U.K)', '<p>dsf fds&nbsp;</p>', 'Webnike', 'Brazil', 5, NULL, '2026-05-02 01:46:59', '2026-05-11 10:42:47'),
(9, '#00008', 'dsas sda', 3, 26, 'Revision', 0, '2026-05-02 09:54:50', '2026-05-02 19:45:00', '2026-05-02 19:45:00', 'COURSEWORK WRITING', 'Evaluation Essay', 3, 'High School', 'English Literature', 'Harvard', 2, 'ENGLISH (U.K)', '<p>sda&nbsp;</p>', 'Webnike', 'Albania', 5, NULL, '2026-05-02 04:54:50', '2026-05-02 06:51:39'),
(10, '#00009', 'dsf', 3, 18, 'Active', 0, '2026-05-08 05:36:38', '2026-05-23 15:17:00', '2026-05-15 15:17:00', 'DISSERTATION WRITING', 'Argumentative Essay', 32, 'High School', 'Public Health', 'APA', 2, 'ENGLISH (U.S)', '<p>ds dsf dsf sfds&nbsp;</p>', 'WebNike', 'Afghanistan', 3, NULL, '2026-05-08 00:36:38', '2026-05-08 00:36:38'),
(11, '#00010', 'Assessment 02 - Part B: Clinical Scenario - Knowledge Based- 1000 Words - AR - IQ - MAK', 3, 0, 'Revision', 1, '2026-05-09 12:12:13', '2026-05-09 17:11:00', '2026-05-12 17:11:00', 'DISSERTATION WRITING', 'Comparison Essay', 2, 'High School', 'Public Health', 'CBE', 2, 'ENGLISH (U.S)', '<p style=\"margin: 0px 0px 10px; font-family: Oxygen; font-size: 15px;\"><span style=\"font-weight: bold;\">Please find the attached file. This order is from Australia.</span></p><p style=\"margin: 0px 0px 10px; font-family: Oxygen; font-size: 15px;\"><span style=\"font-weight: bold; background-color: yellow;\">Note : We only need to complete Assessment Part B.</span></p><p style=\"margin: 0px 0px 10px; font-family: Oxygen; font-size: 15px;\"><span style=\"font-weight: bold; background-color: yellow;\">Note : Please complete the assessment part B according to the instructions. Client need very high quality of work.</span></p><p style=\"margin: 0px 0px 10px; font-family: Oxygen; font-size: 15px;\"><br></p><p style=\"margin: 0px 0px 10px; font-family: Oxygen; font-size: 15px;\"><span style=\"font-weight: bold;\">Order Details:&nbsp;</span></p><p style=\"margin: 0px 0px 10px; font-family: Oxygen; font-size: 15px;\"><span style=\"font-weight: 700;\">Assessment part B word count : 1000 Words&nbsp;</span></p><p style=\"margin: 0px 0px 10px; font-family: Oxygen; font-size: 15px;\"><span style=\"font-weight: 700;\">Referencing format: APA</span></p>', 'WebNike', 'Albania', 3, NULL, '2026-05-09 07:12:13', '2026-05-12 06:50:08'),
(12, '#00011', 'OC - 02 Online Classes - 07 Weeks - DW - IA - DA', 3, 0, 'Revision', 0, '2026-05-12 11:07:03', '2026-05-30 16:01:00', '2026-05-16 16:01:00', 'ESSAY WRITING', 'Argumentative Essay', 22, 'High School', 'Public Health', 'MLA', 2, 'ENGLISH (U.S)', '<p style=\"margin: 0px 0px 10px; font-size: 17.5px; line-height: 1.25; color: rgb(151, 151, 151); font-family: Oxygen; background-color: rgb(251, 251, 251);\"><span style=\"font-weight: bold;\"><span style=\"font-size: 18px;\">Please find the attached file this order is from USA.&nbsp;</span><br><span style=\"font-size: 18px;\">Order Details;&nbsp;</span><br></span><br></p><p style=\"margin: 0px 0px 10px; font-size: 17.5px; line-height: 1.25; color: rgb(151, 151, 151); font-family: Oxygen; background-color: rgb(251, 251, 251);\"><span style=\"background-color: yellow;\">We need to complete everything in both courses for the client. Each course has 8 weeks in total, and the client has already completed 1 week. Now we need to complete the remaining 7 weeks for both courses.</span></p><p style=\"margin: 0px 0px 10px; font-size: 17.5px; line-height: 1.25; color: rgb(151, 151, 151); font-family: Oxygen; background-color: rgb(251, 251, 251);\"><br></p><p style=\"margin: 0px 0px 10px; font-size: 17.5px; line-height: 1.25; color: rgb(151, 151, 151); font-family: Oxygen; background-color: rgb(251, 251, 251);\">I have attached screenshots of both of the client courses. Kindly check them.</p><p style=\"margin: 0px 0px 10px; font-size: 17.5px; line-height: 1.25; color: rgb(151, 151, 151); font-family: Oxygen; background-color: rgb(251, 251, 251);\"><br></p><p style=\"margin: 0px 0px 10px; font-size: 17.5px; line-height: 1.25; color: rgb(151, 151, 151); font-family: Oxygen; background-color: rgb(251, 251, 251);\"><span style=\"background-color: rgb(0, 255, 255);\">Before logging into the client portal, please use a VPN or proxy for access.</span></p><p style=\"margin: 0px 0px 10px; font-size: 17.5px; line-height: 1.25; color: rgb(151, 151, 151); font-family: Oxygen; background-color: rgb(251, 251, 251);\"><span style=\"background-color: rgb(0, 255, 255);\">The client portal requires two-factor authentication code. Kindly inform us before logging into the client portal so we can proceed accordingly.</span></p><p style=\"margin: 0px 0px 10px; font-size: 17.5px; line-height: 1.25; color: rgb(151, 151, 151); font-family: Oxygen; background-color: rgb(251, 251, 251);\"><br></p><p style=\"margin: 0px 0px 10px; font-size: 17.5px; line-height: 1.25; color: rgb(151, 151, 151); font-family: Oxygen; background-color: rgb(251, 251, 251);\"><span style=\"background-color: rgb(255, 255, 0);\">After login choose brightspace.</span></p><p style=\"margin: 0px 0px 10px; font-size: 17.5px; line-height: 1.25; color: rgb(151, 151, 151); font-family: Oxygen; background-color: rgb(251, 251, 251);\"><br></p><p style=\"margin: 0px 0px 10px; font-size: 17.5px; line-height: 1.25; color: rgb(151, 151, 151); font-family: Oxygen; background-color: rgb(251, 251, 251);\"><span style=\"font-weight: bold; text-decoration-line: underline;\">Logging Information:</span></p><p style=\"margin: 0px 0px 10px; font-size: 17.5px; line-height: 1.25; color: rgb(151, 151, 151); font-family: Oxygen; background-color: rgb(251, 251, 251);\">URL :&nbsp;<span style=\"background-color: rgb(0, 255, 255);\">my.snhu.edu</span></p><p style=\"margin: 0px 0px 10px; font-size: 17.5px; line-height: 1.25; color: rgb(151, 151, 151); font-family: Oxygen; background-color: rgb(251, 251, 251);\">Username:&nbsp;<span style=\"background-color: rgb(0, 255, 255);\">Danielle.walton2@snhu.edu</span></p><p style=\"margin: 0px 0px 10px; font-size: 17.5px; line-height: 1.25; color: rgb(151, 151, 151); font-family: Oxygen; background-color: rgb(251, 251, 251);\">password:&nbsp;<span style=\"background-color: rgb(0, 255, 255);\">Ladybug209$</span></p><p style=\"margin: 0px 0px 10px; font-size: 17.5px; line-height: 1.25; color: rgb(151, 151, 151); font-family: Oxygen; background-color: rgb(251, 251, 251);\"><br></p><p style=\"margin: 0px; font-size: 17.5px; line-height: 1.25; color: rgb(151, 151, 151); font-family: Oxygen; background-color: rgb(251, 251, 251);\"><span style=\"font-weight: bold; text-decoration-line: underline;\">Note :</span>&nbsp;Kindly check all details of both of the client courses carefully. After that, create an Excel sheet including all tasks from both courses with their names and deadlines, Also upload the file on portal and manage all work accordingly, ensuring every task is completed 2–3 days before the deadline.</p>', 'Webnike', 'Saudi Arabia', 5, NULL, '2026-05-12 06:07:03', '2026-05-12 07:09:24'),
(13, '#00012', 'Tesint', 3, 0, 'Active', 0, '2026-05-12 16:08:36', '2026-05-21 21:07:00', '2026-05-23 21:07:00', 'ESSAY WRITING', 'Argumentative Essay', 2, 'High School', 'Asian Literature', 'CBE', 22, 'ENGLISH (U.S)', '<p>dsf dfs dsf&nbsp;</p>', 'Webnike', 'Afghanistan', 5, NULL, '2026-05-12 11:08:36', '2026-05-12 11:08:36');

-- --------------------------------------------------------

--
-- Table structure for table `order_chats`
--

CREATE TABLE `order_chats` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `sender_id` bigint(20) UNSIGNED NOT NULL,
  `reply_to_id` bigint(20) UNSIGNED DEFAULT NULL,
  `message` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_chats`
--

INSERT INTO `order_chats` (`id`, `order_id`, `sender_id`, `reply_to_id`, `message`, `created_at`, `updated_at`) VALUES
(3, 4, 5, NULL, 'dsf', '2026-05-04 07:06:22', '2026-05-04 07:06:22'),
(4, 4, 5, NULL, 'fd', '2026-05-04 07:07:56', '2026-05-04 07:07:56'),
(5, 4, 5, NULL, 'dd', '2026-05-04 07:08:03', '2026-05-04 07:08:03'),
(6, 4, 7, NULL, 'ds', '2026-05-04 07:08:10', '2026-05-04 07:08:10'),
(7, 4, 7, NULL, 'sd', '2026-05-04 07:08:20', '2026-05-04 07:08:20'),
(8, 4, 7, NULL, 'sdsd', '2026-05-04 07:08:32', '2026-05-04 07:08:32'),
(9, 4, 7, NULL, 'sdsd', '2026-05-04 07:08:50', '2026-05-04 07:08:50'),
(11, 4, 7, NULL, 'sds', '2026-05-04 07:15:57', '2026-05-04 07:15:57'),
(12, 4, 7, NULL, NULL, '2026-05-04 07:16:14', '2026-05-04 07:16:14'),
(15, 4, 7, NULL, NULL, '2026-05-04 07:23:39', '2026-05-04 07:23:39'),
(16, 8, 5, NULL, 'Hello', '2026-05-06 05:56:19', '2026-05-06 05:56:19'),
(17, 8, 7, NULL, 'ssff', '2026-05-06 06:22:10', '2026-05-06 06:22:10'),
(18, 8, 5, NULL, 'Hello', '2026-05-06 06:23:01', '2026-05-06 06:23:01'),
(19, 8, 5, NULL, '123', '2026-05-06 06:23:15', '2026-05-06 06:23:15'),
(20, 8, 5, NULL, 'dd', '2026-05-06 06:28:13', '2026-05-06 06:28:13'),
(21, 8, 5, NULL, '😂😂😂', '2026-05-06 06:28:25', '2026-05-06 06:28:25'),
(22, 8, 5, 17, 'Abc', '2026-05-07 02:09:22', '2026-05-07 02:09:22'),
(23, 8, 5, NULL, '@freelancer_1221  Check this', '2026-05-07 02:10:09', '2026-05-07 02:10:09'),
(24, 2, 5, NULL, 'Hello', '2026-05-07 02:10:44', '2026-05-07 02:10:44'),
(25, 2, 5, NULL, '123', '2026-05-07 02:10:46', '2026-05-07 02:10:46'),
(26, 2, 5, 24, '3232', '2026-05-07 02:10:53', '2026-05-07 02:10:53'),
(27, 2, 5, NULL, 'dd', '2026-05-07 02:15:58', '2026-05-07 02:15:58'),
(28, 2, 5, 24, '232', '2026-05-07 02:16:37', '2026-05-07 02:16:37'),
(29, 2, 5, 24, '123', '2026-05-07 02:19:50', '2026-05-07 02:19:50'),
(30, 2, 5, NULL, '21', '2026-05-07 02:25:07', '2026-05-07 02:25:07'),
(31, 2, 5, NULL, 'ddd', '2026-05-07 02:27:16', '2026-05-07 02:27:16'),
(32, 2, 5, NULL, '22', '2026-05-07 02:34:44', '2026-05-07 02:34:44'),
(33, 2, 7, NULL, 'f', '2026-05-07 02:36:22', '2026-05-07 02:36:22'),
(34, 2, 5, NULL, 'rr', '2026-05-07 02:36:32', '2026-05-07 02:36:32'),
(35, 2, 5, NULL, 'dd', '2026-05-07 02:36:43', '2026-05-07 02:36:43'),
(36, 2, 5, NULL, 'df', '2026-05-07 02:46:02', '2026-05-07 02:46:02'),
(37, 2, 7, NULL, '1', '2026-05-07 02:49:41', '2026-05-07 02:49:41'),
(38, 2, 5, NULL, '11', '2026-05-07 02:50:00', '2026-05-07 02:50:00'),
(39, 2, 7, NULL, '22', '2026-05-07 02:50:10', '2026-05-07 02:50:10'),
(40, 2, 5, NULL, '1', '2026-05-07 02:50:26', '2026-05-07 02:50:26'),
(41, 2, 7, NULL, '22', '2026-05-07 02:50:41', '2026-05-07 02:50:41'),
(42, 2, 7, NULL, '11', '2026-05-07 02:50:53', '2026-05-07 02:50:53'),
(43, 2, 5, NULL, '222', '2026-05-07 02:51:00', '2026-05-07 02:51:00'),
(44, 2, 5, NULL, '22', '2026-05-07 02:51:16', '2026-05-07 02:51:16'),
(45, 2, 7, 44, 'sda', '2026-05-07 02:51:27', '2026-05-07 02:51:27'),
(46, 2, 5, NULL, 'asda', '2026-05-07 02:51:44', '2026-05-07 02:51:44'),
(47, 2, 5, NULL, 'ads', '2026-05-07 02:51:54', '2026-05-07 02:51:54'),
(48, 2, 7, NULL, 'gf', '2026-05-07 02:57:16', '2026-05-07 02:57:16'),
(49, 2, 5, NULL, 'fds', '2026-05-07 02:57:29', '2026-05-07 02:57:29'),
(50, 2, 7, NULL, 'dasa', '2026-05-07 02:57:46', '2026-05-07 02:57:46'),
(51, 2, 5, NULL, 'sad', '2026-05-07 02:57:53', '2026-05-07 02:57:53'),
(52, 2, 7, NULL, 'dsa', '2026-05-07 03:02:08', '2026-05-07 03:02:08'),
(53, 2, 7, NULL, 'ad', '2026-05-07 03:02:15', '2026-05-07 03:02:15'),
(54, 2, 5, NULL, 'adsd', '2026-05-07 03:02:46', '2026-05-07 03:02:46'),
(55, 2, 5, NULL, 'ds', '2026-05-07 03:02:56', '2026-05-07 03:02:56'),
(56, 2, 5, NULL, 'asd', '2026-05-07 03:03:05', '2026-05-07 03:03:05'),
(57, 2, 5, NULL, 'sad', '2026-05-07 03:03:15', '2026-05-07 03:03:15'),
(58, 2, 7, NULL, 'sadasd', '2026-05-07 03:03:35', '2026-05-07 03:03:35'),
(59, 2, 7, NULL, 'ads', '2026-05-07 03:03:43', '2026-05-07 03:03:43'),
(60, 2, 5, NULL, 'dsa', '2026-05-07 03:15:06', '2026-05-07 03:15:06'),
(61, 2, 5, NULL, 'sda', '2026-05-07 03:15:14', '2026-05-07 03:15:14'),
(62, 2, 7, NULL, 's', '2026-05-07 03:30:26', '2026-05-07 03:30:26'),
(63, 2, 5, NULL, 'sad', '2026-05-07 03:30:48', '2026-05-07 03:30:48'),
(64, 2, 7, NULL, '1', '2026-05-07 03:30:54', '2026-05-07 03:30:54'),
(65, 2, 7, NULL, 'd', '2026-05-07 03:31:07', '2026-05-07 03:31:07'),
(66, 2, 5, NULL, 'd', '2026-05-07 03:31:18', '2026-05-07 03:31:18'),
(67, 2, 5, NULL, 'ss', '2026-05-07 03:34:37', '2026-05-07 03:34:37'),
(68, 2, 7, NULL, 'das', '2026-05-07 04:39:27', '2026-05-07 04:39:27'),
(69, 2, 7, NULL, 'sad', '2026-05-07 04:39:46', '2026-05-07 04:39:46'),
(70, 2, 7, NULL, '@freelancer_1221  adas sa', '2026-05-07 04:40:03', '2026-05-07 04:40:03'),
(71, 2, 5, NULL, 'dsa', '2026-05-07 04:40:23', '2026-05-07 04:40:23'),
(72, 2, 7, 24, 'Hey', '2026-05-07 04:40:54', '2026-05-07 04:40:54'),
(73, 2, 5, 70, 'e', '2026-05-07 04:41:25', '2026-05-07 04:41:25'),
(74, 2, 5, NULL, 'ddd', '2026-05-07 05:05:21', '2026-05-07 05:05:21'),
(75, 2, 5, NULL, 'fds', '2026-05-07 05:11:32', '2026-05-07 05:11:32'),
(76, 2, 5, NULL, 'sfa', '2026-05-07 05:11:50', '2026-05-07 05:11:50'),
(77, 2, 5, NULL, 'dfs', '2026-05-07 05:11:58', '2026-05-07 05:11:58'),
(78, 2, 5, NULL, 'dsf', '2026-05-07 05:12:31', '2026-05-07 05:12:31'),
(79, 2, 5, NULL, 'asd', '2026-05-07 05:12:41', '2026-05-07 05:12:41'),
(80, 2, 5, NULL, 'dsf', '2026-05-07 05:12:54', '2026-05-07 05:12:54'),
(81, 2, 5, NULL, 'ads', '2026-05-07 05:14:20', '2026-05-07 05:14:20'),
(82, 2, 5, NULL, 'fa', '2026-05-07 05:14:31', '2026-05-07 05:14:31'),
(83, 2, 5, NULL, 'ads', '2026-05-07 05:15:12', '2026-05-07 05:15:12'),
(84, 2, 5, NULL, 'fds', '2026-05-07 05:16:26', '2026-05-07 05:16:26'),
(85, 2, 5, NULL, 'fdsds', '2026-05-07 05:16:47', '2026-05-07 05:16:47'),
(86, 2, 5, NULL, 'dsa', '2026-05-07 05:32:11', '2026-05-07 05:32:11'),
(87, 2, 5, NULL, 'dsa', '2026-05-07 05:32:22', '2026-05-07 05:32:22'),
(88, 2, 5, NULL, 'dsa', '2026-05-07 05:35:42', '2026-05-07 05:35:42'),
(89, 2, 5, NULL, 'dsf', '2026-05-07 05:35:54', '2026-05-07 05:35:54'),
(90, 2, 5, NULL, 'sad', '2026-05-07 05:38:46', '2026-05-07 05:38:46'),
(91, 2, 5, NULL, 'sadf', '2026-05-07 05:40:37', '2026-05-07 05:40:37'),
(92, 2, 5, NULL, 'ds', '2026-05-07 05:40:47', '2026-05-07 05:40:47'),
(93, 2, 5, NULL, 'dsa', '2026-05-07 06:07:39', '2026-05-07 06:07:39'),
(94, 2, 5, NULL, 'fsd', '2026-05-07 06:07:54', '2026-05-07 06:07:54'),
(95, 2, 5, NULL, 'sda', '2026-05-07 06:08:07', '2026-05-07 06:08:07'),
(96, 2, 5, NULL, 'dsasa', '2026-05-07 06:14:00', '2026-05-07 06:14:00'),
(97, 2, 5, NULL, 'fds', '2026-05-07 06:14:17', '2026-05-07 06:14:17'),
(98, 2, 5, NULL, 'das', '2026-05-07 06:18:28', '2026-05-07 06:18:28'),
(99, 2, 5, NULL, 'da dsa dsa', '2026-05-07 06:24:49', '2026-05-07 06:24:49'),
(100, 2, 7, 83, 'fdsfdsd', '2026-05-07 06:26:13', '2026-05-07 06:26:13'),
(101, 2, 5, NULL, 'f', '2026-05-07 06:34:01', '2026-05-07 06:34:01'),
(102, 2, 5, NULL, 'das', '2026-05-07 06:34:06', '2026-05-07 06:34:06'),
(103, 2, 5, NULL, 'ddffdsfs', '2026-05-07 06:35:31', '2026-05-07 06:35:31'),
(104, 2, 7, NULL, 'dad @m', '2026-05-07 06:36:41', '2026-05-07 06:36:41'),
(105, 2, 7, NULL, 'sisj @maaz ddd', '2026-05-07 06:36:54', '2026-05-07 06:36:54'),
(106, 2, 5, NULL, 's', '2026-05-07 06:50:45', '2026-05-07 06:50:45'),
(107, 2, 5, NULL, 'sadsad sad sa sa das', '2026-05-07 07:19:00', '2026-05-07 07:19:00'),
(108, 9, 5, NULL, 'dsf', '2026-05-08 00:03:56', '2026-05-08 00:03:56'),
(109, 8, 5, 23, '@freelancer_1221  ffff fff ff ggg hhh kk ll hh ee rr', '2026-05-08 12:16:07', '2026-05-08 12:16:07'),
(110, 8, 5, NULL, 'fsd', '2026-05-09 05:07:39', '2026-05-09 05:07:39'),
(111, 8, 3, NULL, 'dfs ds', '2026-05-09 05:50:06', '2026-05-09 05:50:06'),
(112, 8, 3, NULL, 'se', '2026-05-09 05:50:15', '2026-05-09 05:50:15'),
(113, 8, 3, NULL, '12345678', '2026-05-09 05:50:25', '2026-05-09 05:50:25'),
(114, 11, 3, NULL, 'dfs', '2026-05-09 07:12:27', '2026-05-09 07:12:27'),
(115, 11, 3, NULL, 'sdasd', '2026-05-09 07:13:02', '2026-05-09 07:13:02'),
(116, 11, 5, NULL, 'df', '2026-05-09 07:13:16', '2026-05-09 07:13:16'),
(117, 11, 3, NULL, 'das', '2026-05-09 07:13:25', '2026-05-09 07:13:25'),
(118, 11, 5, NULL, 'dsfs', '2026-05-09 07:13:43', '2026-05-09 07:13:43'),
(119, 11, 5, NULL, 'dfs dsf', '2026-05-09 07:14:10', '2026-05-09 07:14:10'),
(120, 11, 5, NULL, 'dsfsd', '2026-05-09 07:14:18', '2026-05-09 07:14:18'),
(121, 11, 3, NULL, 'sad sad sda sa ad dsa sad ew rwqrwqe', '2026-05-09 07:51:56', '2026-05-09 07:51:56'),
(122, 11, 3, NULL, 'ads', '2026-05-09 07:52:12', '2026-05-09 07:52:12'),
(123, 11, 5, 121, 'fds fds dsf fds sdf', '2026-05-11 07:01:34', '2026-05-11 07:01:34'),
(124, 11, 5, NULL, 'dsa ddd', '2026-05-11 07:09:46', '2026-05-11 07:09:46'),
(125, 11, 5, NULL, 'er', '2026-05-11 07:10:02', '2026-05-11 07:10:02'),
(126, 8, 3, NULL, 'dsa', '2026-05-11 07:10:56', '2026-05-11 07:10:56'),
(127, 8, 5, NULL, 'dsffds df sfds', '2026-05-11 07:11:30', '2026-05-11 07:11:30'),
(128, 8, 5, 127, 'fdsds', '2026-05-11 07:11:56', '2026-05-11 07:11:56'),
(130, 8, 3, NULL, 'dsf dsfdsf ds', '2026-05-11 07:12:47', '2026-05-11 07:12:47'),
(131, 8, 5, NULL, NULL, '2026-05-11 11:57:36', '2026-05-11 11:57:36');

-- --------------------------------------------------------

--
-- Table structure for table `order_chat_attachments`
--

CREATE TABLE `order_chat_attachments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_chat_id` bigint(20) UNSIGNED NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_name_user` varchar(255) DEFAULT NULL,
  `mime_type` varchar(255) DEFAULT NULL,
  `file_size` bigint(20) UNSIGNED DEFAULT NULL,
  `file_url` varchar(255) DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `drive_file_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_chat_attachments`
--

INSERT INTO `order_chat_attachments` (`id`, `order_chat_id`, `file_name`, `file_name_user`, `mime_type`, `file_size`, `file_url`, `file_path`, `drive_file_id`, `created_at`, `updated_at`) VALUES
(1, 12, '20260504121614_uzmF0nTE_Changes of DB Task.pdf', 'Changes of DB Task.pdf', 'application/octet-stream', 258684, 'http://127.0.0.1:8000/storage/chat-files/2026/May/4/20260504121614_uzmF0nTE_Changes of DB Task.pdf', 'chat-files/2026/May/4/20260504121614_uzmF0nTE_Changes of DB Task.pdf', NULL, '2026-05-04 07:16:14', '2026-05-04 07:16:14'),
(2, 15, '20260504122339_WehOCGcL_Changes of DB Task.pdf', 'Changes of DB Task.pdf', 'application/octet-stream', 258684, 'https://drive.google.com/file/d/1BF7hhGV0AlwBCMZDXhAwdSsngpnhjgku/view?usp=drivesdk', 'Chats/2026/May/4/20260504122339_WehOCGcL_Changes of DB Task.pdf', '1BF7hhGV0AlwBCMZDXhAwdSsngpnhjgku', '2026-05-04 07:23:49', '2026-05-04 07:23:49'),
(3, 18, '20260506112301_eHvc6cJs_Screenshot 2026-04-20 115445.png', 'Screenshot 2026-04-20 115445.png', 'application/octet-stream', 292138, 'https://drive.google.com/file/d/1zuIS7mbt_vYFaHqkSdUi9a8xtDmppxbr/view?usp=drivesdk', 'Chats/2026/May/8/20260506112301_eHvc6cJs_Screenshot 2026-04-20 115445.png', '1zuIS7mbt_vYFaHqkSdUi9a8xtDmppxbr', '2026-05-06 06:23:08', '2026-05-06 06:23:08'),
(4, 130, '20260511121247_yyBfmRT6_Screenshot 2026-04-20 115445.png', 'Screenshot 2026-04-20 115445.png', 'application/octet-stream', 292138, 'https://drive.google.com/file/d/188mquHZxWnSNoxzh1WmJXvC51FA9R7M8/view?usp=drivesdk', 'Chats/2026/May/8/20260511121247_yyBfmRT6_Screenshot 2026-04-20 115445.png', '188mquHZxWnSNoxzh1WmJXvC51FA9R7M8', '2026-05-11 07:12:55', '2026-05-11 07:12:55'),
(5, 131, '20260511165736_CtcWY2JX_Affiliate_Management_System.pdf', 'Affiliate_Management_System.pdf', 'application/octet-stream', 297851, 'https://drive.google.com/file/d/1EmDMdlHHmqS2laJGbohpFqHNPdznyD9W/view?usp=drivesdk', 'Chats/2026/May/8/20260511165736_CtcWY2JX_Affiliate_Management_System.pdf', '1EmDMdlHHmqS2laJGbohpFqHNPdznyD9W', '2026-05-11 11:57:43', '2026-05-11 11:57:43');

-- --------------------------------------------------------

--
-- Table structure for table `order_chat_mentions`
--

CREATE TABLE `order_chat_mentions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_chat_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_chat_mentions`
--

INSERT INTO `order_chat_mentions` (`id`, `order_chat_id`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 23, 7, '2026-05-07 02:10:09', '2026-05-07 02:10:09'),
(2, 70, 7, '2026-05-07 04:40:03', '2026-05-07 04:40:03'),
(3, 105, 5, '2026-05-07 06:36:54', '2026-05-07 06:36:54'),
(4, 109, 7, '2026-05-08 12:16:07', '2026-05-08 12:16:07');

-- --------------------------------------------------------

--
-- Table structure for table `order_chat_notifications`
--

CREATE TABLE `order_chat_notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_chat_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `sender_id` bigint(20) UNSIGNED NOT NULL,
  `receiver_id` bigint(20) UNSIGNED NOT NULL,
  `is_seen` tinyint(1) NOT NULL DEFAULT 0,
  `seen_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_chat_notifications`
--

INSERT INTO `order_chat_notifications` (`id`, `order_chat_id`, `order_id`, `sender_id`, `receiver_id`, `is_seen`, `seen_at`, `created_at`, `updated_at`) VALUES
(1, 3, 4, 5, 7, 1, '2026-05-04 07:07:40', '2026-05-04 07:06:22', '2026-05-04 07:07:40'),
(2, 4, 4, 5, 7, 1, '2026-05-04 07:07:56', '2026-05-04 07:07:56', '2026-05-04 07:07:56'),
(3, 5, 4, 5, 7, 1, '2026-05-04 07:08:05', '2026-05-04 07:08:03', '2026-05-04 07:08:05'),
(4, 6, 4, 7, 5, 1, '2026-05-04 07:08:11', '2026-05-04 07:08:10', '2026-05-04 07:08:11'),
(5, 7, 4, 7, 5, 1, '2026-05-04 07:08:34', '2026-05-04 07:08:20', '2026-05-04 07:08:34'),
(6, 8, 4, 7, 5, 1, '2026-05-04 07:08:34', '2026-05-04 07:08:32', '2026-05-04 07:08:34'),
(7, 9, 4, 7, 5, 1, '2026-05-04 07:09:13', '2026-05-04 07:08:50', '2026-05-04 07:09:13'),
(8, 11, 4, 7, 5, 1, '2026-05-04 07:24:16', '2026-05-04 07:15:57', '2026-05-04 07:24:16'),
(9, 12, 4, 7, 5, 1, '2026-05-04 07:24:16', '2026-05-04 07:16:14', '2026-05-04 07:24:16'),
(10, 15, 4, 7, 5, 1, '2026-05-04 07:24:16', '2026-05-04 07:23:49', '2026-05-04 07:24:16'),
(11, 16, 8, 5, 3, 1, '2026-05-08 00:14:37', '2026-05-06 05:56:19', '2026-05-08 00:14:37'),
(12, 16, 8, 5, 7, 1, '2026-05-06 05:59:32', '2026-05-06 05:56:19', '2026-05-06 05:59:32'),
(13, 17, 8, 7, 3, 1, '2026-05-08 00:14:37', '2026-05-06 06:22:10', '2026-05-08 00:14:37'),
(14, 17, 8, 7, 5, 1, '2026-05-06 06:22:11', '2026-05-06 06:22:10', '2026-05-06 06:22:11'),
(15, 18, 8, 5, 3, 1, '2026-05-08 00:14:37', '2026-05-06 06:23:08', '2026-05-08 00:14:37'),
(16, 18, 8, 5, 7, 1, '2026-05-06 06:23:23', '2026-05-06 06:23:08', '2026-05-06 06:23:23'),
(17, 19, 8, 5, 3, 1, '2026-05-08 00:14:37', '2026-05-06 06:23:15', '2026-05-08 00:14:37'),
(18, 19, 8, 5, 7, 1, '2026-05-06 06:23:23', '2026-05-06 06:23:15', '2026-05-06 06:23:23'),
(19, 20, 8, 5, 3, 1, '2026-05-08 00:14:37', '2026-05-06 06:28:13', '2026-05-08 00:14:37'),
(20, 20, 8, 5, 7, 1, '2026-05-06 06:28:58', '2026-05-06 06:28:13', '2026-05-06 06:28:58'),
(21, 21, 8, 5, 3, 1, '2026-05-08 00:14:37', '2026-05-06 06:28:25', '2026-05-08 00:14:37'),
(22, 21, 8, 5, 7, 1, '2026-05-06 06:28:58', '2026-05-06 06:28:25', '2026-05-06 06:28:58'),
(23, 22, 8, 5, 3, 1, '2026-05-08 00:14:37', '2026-05-07 02:09:22', '2026-05-08 00:14:37'),
(24, 22, 8, 5, 7, 1, '2026-05-07 02:35:24', '2026-05-07 02:09:22', '2026-05-07 02:35:24'),
(25, 23, 8, 5, 3, 1, '2026-05-08 00:14:37', '2026-05-07 02:10:09', '2026-05-08 00:14:37'),
(26, 23, 8, 5, 7, 1, '2026-05-07 02:35:24', '2026-05-07 02:10:09', '2026-05-07 02:35:24'),
(27, 24, 2, 5, 7, 1, '2026-05-07 02:35:41', '2026-05-07 02:10:44', '2026-05-07 02:35:41'),
(28, 25, 2, 5, 7, 1, '2026-05-07 02:35:41', '2026-05-07 02:10:46', '2026-05-07 02:35:41'),
(29, 26, 2, 5, 7, 1, '2026-05-07 02:35:41', '2026-05-07 02:10:53', '2026-05-07 02:35:41'),
(30, 27, 2, 5, 7, 1, '2026-05-07 02:35:41', '2026-05-07 02:15:58', '2026-05-07 02:35:41'),
(31, 28, 2, 5, 7, 1, '2026-05-07 02:35:41', '2026-05-07 02:16:37', '2026-05-07 02:35:41'),
(32, 29, 2, 5, 7, 1, '2026-05-07 02:35:41', '2026-05-07 02:19:50', '2026-05-07 02:35:41'),
(33, 30, 2, 5, 7, 1, '2026-05-07 02:35:41', '2026-05-07 02:25:07', '2026-05-07 02:35:41'),
(34, 31, 2, 5, 7, 1, '2026-05-07 02:35:41', '2026-05-07 02:27:16', '2026-05-07 02:35:41'),
(35, 32, 2, 5, 7, 1, '2026-05-07 02:35:41', '2026-05-07 02:34:44', '2026-05-07 02:35:41'),
(36, 33, 2, 7, 5, 1, '2026-05-07 02:36:23', '2026-05-07 02:36:22', '2026-05-07 02:36:23'),
(37, 34, 2, 5, 7, 1, '2026-05-07 02:36:37', '2026-05-07 02:36:32', '2026-05-07 02:36:37'),
(38, 35, 2, 5, 7, 1, '2026-05-07 02:36:44', '2026-05-07 02:36:43', '2026-05-07 02:36:44'),
(39, 36, 2, 5, 7, 1, '2026-05-07 02:46:04', '2026-05-07 02:46:02', '2026-05-07 02:46:04'),
(40, 37, 2, 7, 5, 1, '2026-05-07 02:50:35', '2026-05-07 02:49:41', '2026-05-07 02:50:35'),
(41, 38, 2, 5, 7, 1, '2026-05-07 02:50:02', '2026-05-07 02:50:00', '2026-05-07 02:50:02'),
(42, 39, 2, 7, 5, 1, '2026-05-07 02:50:35', '2026-05-07 02:50:10', '2026-05-07 02:50:35'),
(43, 40, 2, 5, 7, 1, '2026-05-07 02:50:26', '2026-05-07 02:50:26', '2026-05-07 02:50:26'),
(44, 41, 2, 7, 5, 1, '2026-05-07 02:50:43', '2026-05-07 02:50:41', '2026-05-07 02:50:43'),
(45, 42, 2, 7, 5, 1, '2026-05-07 02:50:54', '2026-05-07 02:50:53', '2026-05-07 02:50:54'),
(46, 43, 2, 5, 7, 1, '2026-05-07 02:51:02', '2026-05-07 02:51:00', '2026-05-07 02:51:02'),
(47, 44, 2, 5, 7, 1, '2026-05-07 02:51:17', '2026-05-07 02:51:16', '2026-05-07 02:51:17'),
(48, 45, 2, 7, 5, 1, '2026-05-07 02:51:29', '2026-05-07 02:51:27', '2026-05-07 02:51:29'),
(49, 46, 2, 5, 7, 1, '2026-05-07 02:51:44', '2026-05-07 02:51:44', '2026-05-07 02:51:44'),
(50, 47, 2, 5, 7, 1, '2026-05-07 02:51:54', '2026-05-07 02:51:54', '2026-05-07 02:51:54'),
(51, 48, 2, 7, 5, 1, '2026-05-07 02:57:18', '2026-05-07 02:57:16', '2026-05-07 02:57:18'),
(52, 49, 2, 5, 7, 1, '2026-05-07 02:57:30', '2026-05-07 02:57:29', '2026-05-07 02:57:30'),
(53, 50, 2, 7, 5, 1, '2026-05-07 02:57:47', '2026-05-07 02:57:46', '2026-05-07 02:57:47'),
(54, 51, 2, 5, 7, 1, '2026-05-07 02:57:55', '2026-05-07 02:57:53', '2026-05-07 02:57:55'),
(55, 52, 2, 7, 5, 1, '2026-05-07 03:02:12', '2026-05-07 03:02:08', '2026-05-07 03:02:12'),
(56, 53, 2, 7, 5, 1, '2026-05-07 03:02:16', '2026-05-07 03:02:15', '2026-05-07 03:02:16'),
(57, 54, 2, 5, 7, 1, '2026-05-07 03:02:48', '2026-05-07 03:02:46', '2026-05-07 03:02:48'),
(58, 55, 2, 5, 7, 1, '2026-05-07 03:02:57', '2026-05-07 03:02:56', '2026-05-07 03:02:57'),
(59, 56, 2, 5, 7, 1, '2026-05-07 03:03:06', '2026-05-07 03:03:05', '2026-05-07 03:03:06'),
(60, 57, 2, 5, 7, 1, '2026-05-07 03:03:18', '2026-05-07 03:03:15', '2026-05-07 03:03:18'),
(61, 58, 2, 7, 5, 1, '2026-05-07 03:03:36', '2026-05-07 03:03:35', '2026-05-07 03:03:36'),
(62, 59, 2, 7, 5, 1, '2026-05-07 03:03:45', '2026-05-07 03:03:43', '2026-05-07 03:03:45'),
(63, 60, 2, 5, 7, 1, '2026-05-07 03:15:07', '2026-05-07 03:15:06', '2026-05-07 03:15:07'),
(64, 61, 2, 5, 7, 1, '2026-05-07 03:15:16', '2026-05-07 03:15:14', '2026-05-07 03:15:16'),
(65, 62, 2, 7, 5, 1, '2026-05-07 03:30:36', '2026-05-07 03:30:26', '2026-05-07 03:30:36'),
(66, 63, 2, 5, 7, 1, '2026-05-07 03:30:52', '2026-05-07 03:30:48', '2026-05-07 03:30:52'),
(67, 64, 2, 7, 5, 1, '2026-05-07 03:30:56', '2026-05-07 03:30:54', '2026-05-07 03:30:56'),
(68, 65, 2, 7, 5, 1, '2026-05-07 03:31:08', '2026-05-07 03:31:07', '2026-05-07 03:31:08'),
(69, 66, 2, 5, 7, 1, '2026-05-07 03:31:19', '2026-05-07 03:31:18', '2026-05-07 03:31:19'),
(70, 67, 2, 5, 7, 1, '2026-05-07 04:39:17', '2026-05-07 03:34:37', '2026-05-07 04:39:17'),
(71, 68, 2, 7, 5, 1, '2026-05-07 04:39:34', '2026-05-07 04:39:27', '2026-05-07 04:39:34'),
(72, 69, 2, 7, 5, 1, '2026-05-07 04:39:47', '2026-05-07 04:39:46', '2026-05-07 04:39:47'),
(73, 70, 2, 7, 5, 1, '2026-05-07 04:40:06', '2026-05-07 04:40:03', '2026-05-07 04:40:06'),
(74, 71, 2, 5, 7, 1, '2026-05-07 04:40:26', '2026-05-07 04:40:23', '2026-05-07 04:40:26'),
(75, 72, 2, 7, 5, 1, '2026-05-07 04:41:06', '2026-05-07 04:40:54', '2026-05-07 04:41:06'),
(76, 73, 2, 5, 7, 1, '2026-05-07 04:41:27', '2026-05-07 04:41:25', '2026-05-07 04:41:27'),
(77, 74, 2, 5, 7, 1, '2026-05-07 05:05:23', '2026-05-07 05:05:21', '2026-05-07 05:05:23'),
(78, 75, 2, 5, 7, 1, '2026-05-07 05:11:34', '2026-05-07 05:11:32', '2026-05-07 05:11:34'),
(79, 76, 2, 5, 7, 1, '2026-05-07 05:11:51', '2026-05-07 05:11:50', '2026-05-07 05:11:51'),
(80, 77, 2, 5, 7, 1, '2026-05-07 05:11:59', '2026-05-07 05:11:58', '2026-05-07 05:11:59'),
(81, 78, 2, 5, 7, 1, '2026-05-07 05:12:32', '2026-05-07 05:12:31', '2026-05-07 05:12:32'),
(82, 79, 2, 5, 7, 1, '2026-05-07 05:12:42', '2026-05-07 05:12:41', '2026-05-07 05:12:42'),
(83, 80, 2, 5, 7, 1, '2026-05-07 05:12:55', '2026-05-07 05:12:54', '2026-05-07 05:12:55'),
(84, 81, 2, 5, 7, 1, '2026-05-07 05:14:21', '2026-05-07 05:14:20', '2026-05-07 05:14:21'),
(85, 82, 2, 5, 7, 1, '2026-05-07 05:14:31', '2026-05-07 05:14:31', '2026-05-07 05:14:31'),
(86, 83, 2, 5, 7, 1, '2026-05-07 05:15:13', '2026-05-07 05:15:12', '2026-05-07 05:15:13'),
(87, 84, 2, 5, 7, 1, '2026-05-07 05:16:28', '2026-05-07 05:16:26', '2026-05-07 05:16:28'),
(88, 85, 2, 5, 7, 1, '2026-05-07 05:16:49', '2026-05-07 05:16:47', '2026-05-07 05:16:49'),
(89, 86, 2, 5, 7, 1, '2026-05-07 05:32:15', '2026-05-07 05:32:11', '2026-05-07 05:32:15'),
(90, 87, 2, 5, 7, 1, '2026-05-07 05:32:24', '2026-05-07 05:32:22', '2026-05-07 05:32:24'),
(91, 88, 2, 5, 7, 1, '2026-05-07 05:35:43', '2026-05-07 05:35:42', '2026-05-07 05:35:43'),
(92, 89, 2, 5, 7, 1, '2026-05-07 05:35:55', '2026-05-07 05:35:54', '2026-05-07 05:35:55'),
(93, 90, 2, 5, 7, 1, '2026-05-07 05:38:48', '2026-05-07 05:38:46', '2026-05-07 05:38:48'),
(94, 91, 2, 5, 7, 1, '2026-05-07 05:40:39', '2026-05-07 05:40:37', '2026-05-07 05:40:39'),
(95, 92, 2, 5, 7, 1, '2026-05-07 05:40:48', '2026-05-07 05:40:47', '2026-05-07 05:40:48'),
(96, 93, 2, 5, 7, 1, '2026-05-07 06:07:41', '2026-05-07 06:07:39', '2026-05-07 06:07:41'),
(97, 94, 2, 5, 7, 1, '2026-05-07 06:07:56', '2026-05-07 06:07:55', '2026-05-07 06:07:56'),
(98, 95, 2, 5, 7, 1, '2026-05-07 06:08:08', '2026-05-07 06:08:07', '2026-05-07 06:08:08'),
(99, 96, 2, 5, 7, 1, '2026-05-07 06:14:02', '2026-05-07 06:14:00', '2026-05-07 06:14:02'),
(100, 97, 2, 5, 7, 1, '2026-05-07 06:14:20', '2026-05-07 06:14:17', '2026-05-07 06:14:20'),
(101, 98, 2, 5, 7, 1, '2026-05-07 06:18:29', '2026-05-07 06:18:28', '2026-05-07 06:18:29'),
(102, 99, 2, 5, 7, 1, '2026-05-07 06:24:50', '2026-05-07 06:24:49', '2026-05-07 06:24:50'),
(103, 100, 2, 7, 5, 1, '2026-05-07 06:26:17', '2026-05-07 06:26:13', '2026-05-07 06:26:17'),
(104, 101, 2, 5, 7, 1, '2026-05-07 06:34:05', '2026-05-07 06:34:01', '2026-05-07 06:34:05'),
(105, 102, 2, 5, 7, 1, '2026-05-07 06:34:08', '2026-05-07 06:34:06', '2026-05-07 06:34:08'),
(106, 103, 2, 5, 7, 1, '2026-05-07 06:36:12', '2026-05-07 06:35:31', '2026-05-07 06:36:12'),
(107, 104, 2, 7, 5, 1, '2026-05-07 06:36:56', '2026-05-07 06:36:41', '2026-05-07 06:36:56'),
(108, 105, 2, 7, 5, 1, '2026-05-07 06:36:56', '2026-05-07 06:36:54', '2026-05-07 06:36:56'),
(109, 106, 2, 5, 7, 1, '2026-05-08 00:08:34', '2026-05-07 06:50:45', '2026-05-08 00:08:34'),
(110, 107, 2, 5, 7, 1, '2026-05-08 00:08:34', '2026-05-07 07:19:00', '2026-05-08 00:08:34'),
(111, 109, 8, 5, 3, 1, '2026-05-09 05:46:42', '2026-05-08 12:16:07', '2026-05-09 05:46:42'),
(112, 109, 8, 5, 7, 1, '2026-05-11 10:24:32', '2026-05-08 12:16:07', '2026-05-11 10:24:32'),
(113, 110, 8, 5, 3, 1, '2026-05-09 05:46:22', '2026-05-09 05:07:39', '2026-05-09 05:46:22'),
(114, 110, 8, 5, 7, 1, '2026-05-11 10:24:32', '2026-05-09 05:07:39', '2026-05-11 10:24:32'),
(115, 111, 8, 3, 7, 1, '2026-05-11 10:24:32', '2026-05-09 05:50:06', '2026-05-11 10:24:32'),
(116, 111, 8, 3, 5, 1, '2026-05-09 05:50:32', '2026-05-09 05:50:06', '2026-05-09 05:50:32'),
(117, 112, 8, 3, 7, 1, '2026-05-11 10:24:32', '2026-05-09 05:50:15', '2026-05-11 10:24:32'),
(118, 112, 8, 3, 5, 1, '2026-05-09 05:50:32', '2026-05-09 05:50:15', '2026-05-09 05:50:32'),
(119, 113, 8, 3, 7, 1, '2026-05-11 10:24:32', '2026-05-09 05:50:25', '2026-05-11 10:24:32'),
(120, 113, 8, 3, 5, 1, '2026-05-09 06:28:39', '2026-05-09 05:50:25', '2026-05-09 06:28:39'),
(121, 116, 11, 5, 3, 1, '2026-05-09 07:13:17', '2026-05-09 07:13:16', '2026-05-09 07:13:17'),
(122, 118, 11, 5, 3, 1, '2026-05-09 07:14:03', '2026-05-09 07:13:43', '2026-05-09 07:14:03'),
(123, 119, 11, 5, 3, 1, '2026-05-09 07:14:14', '2026-05-09 07:14:10', '2026-05-09 07:14:14'),
(124, 120, 11, 5, 3, 1, '2026-05-09 07:14:21', '2026-05-09 07:14:18', '2026-05-09 07:14:21'),
(125, 123, 11, 5, 3, 1, '2026-05-11 07:01:39', '2026-05-11 07:01:34', '2026-05-11 07:01:39'),
(126, 124, 11, 5, 3, 1, '2026-05-11 10:45:52', '2026-05-11 07:09:46', '2026-05-11 10:45:52'),
(127, 125, 11, 5, 3, 1, '2026-05-11 10:45:52', '2026-05-11 07:10:02', '2026-05-11 10:45:52'),
(128, 126, 8, 3, 7, 1, '2026-05-11 10:24:32', '2026-05-11 07:10:56', '2026-05-11 10:24:32'),
(129, 126, 8, 3, 5, 1, '2026-05-11 07:11:17', '2026-05-11 07:10:56', '2026-05-11 07:11:17'),
(130, 127, 8, 5, 3, 1, '2026-05-11 07:11:42', '2026-05-11 07:11:30', '2026-05-11 07:11:42'),
(131, 127, 8, 5, 7, 1, '2026-05-11 10:24:32', '2026-05-11 07:11:30', '2026-05-11 10:24:32'),
(132, 128, 8, 5, 3, 1, '2026-05-11 07:12:02', '2026-05-11 07:11:56', '2026-05-11 07:12:02'),
(133, 128, 8, 5, 7, 1, '2026-05-11 10:24:32', '2026-05-11 07:11:56', '2026-05-11 10:24:32'),
(134, 130, 8, 3, 7, 1, '2026-05-11 10:24:32', '2026-05-11 07:12:55', '2026-05-11 10:24:32'),
(135, 130, 8, 3, 5, 1, '2026-05-11 07:13:05', '2026-05-11 07:12:55', '2026-05-11 07:13:05'),
(136, 131, 8, 5, 3, 1, '2026-05-11 11:57:57', '2026-05-11 11:57:43', '2026-05-11 11:57:57'),
(137, 131, 8, 5, 7, 1, '2026-05-11 11:58:50', '2026-05-11 11:57:43', '2026-05-11 11:58:50');

-- --------------------------------------------------------

--
-- Table structure for table `order_freelancer_responses`
--

CREATE TABLE `order_freelancer_responses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('rejected') NOT NULL DEFAULT 'rejected',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_freelancer_responses`
--

INSERT INTO `order_freelancer_responses` (`id`, `order_id`, `user_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 3, 7, 'rejected', '2026-04-30 05:12:34', '2026-04-30 05:12:34'),
(2, 7, 7, 'rejected', '2026-05-12 06:44:47', '2026-05-12 06:44:47');

-- --------------------------------------------------------

--
-- Table structure for table `order_qas`
--

CREATE TABLE `order_qas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `description` longtext NOT NULL,
  `posted_date` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_qas`
--

INSERT INTO `order_qas` (`id`, `order_id`, `user_id`, `description`, `posted_date`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 8, 5, 'sad sda dsa sad', '2026-05-11 10:23:54', '2026-05-11 10:23:54', '2026-05-11 10:23:54', NULL),
(2, 8, 5, 'ww vwqwe  e', '2026-05-11 10:33:19', '2026-05-11 10:33:19', '2026-05-11 10:33:19', NULL),
(3, 12, 9, 'ds adsa dsa dsa', '2026-05-12 07:09:24', '2026-05-12 07:09:24', '2026-05-12 07:09:24', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `order_revisions`
--

CREATE TABLE `order_revisions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `posted_date` datetime DEFAULT NULL,
  `deadline` datetime DEFAULT NULL,
  `status` enum('Pending','Completed','Not Started','In Progress') NOT NULL DEFAULT 'Pending',
  `assigned_to` bigint(20) UNSIGNED DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_revisions`
--

INSERT INTO `order_revisions` (`id`, `order_id`, `title`, `description`, `posted_date`, `deadline`, `status`, `assigned_to`, `created_by`, `created_at`, `updated_at`) VALUES
(2, 8, 'New Changes', 'Jldi sy karo', '2026-05-02 16:11:00', '2026-05-15 16:11:00', 'In Progress', 3, 5, '2026-05-02 06:11:37', '2026-05-02 06:11:37'),
(5, 9, 'dsa', 'dsa dsa', '2026-05-02 16:51:00', '2026-05-15 16:51:00', 'Pending', 5, 5, '2026-05-02 06:51:39', '2026-05-02 06:51:39'),
(7, 8, 'dsf fd s', 'sdfs d dsf sfd', '2026-05-09 09:45:00', '2026-05-15 09:49:00', 'In Progress', 3, 5, '2026-05-09 04:49:50', '2026-05-09 04:49:50'),
(8, 11, 'Testing', 'dsa v  fdsfhk sds dkjfdsk jkfds fkdsl jfifosj sfdsj ifds jidsf ij fdfsfdisj dsfijfds ijfdsi ijfds jifds ijfd sijfdsi jifds ji', '2026-05-12 11:47:00', '2026-05-21 11:49:00', 'Pending', 3, 5, '2026-05-12 06:50:08', '2026-05-12 06:50:08');

-- --------------------------------------------------------

--
-- Table structure for table `order_team_members`
--

CREATE TABLE `order_team_members` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `assigned_role` varchar(255) DEFAULT NULL,
  `status` enum('pending','accepted','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_team_members`
--

INSERT INTO `order_team_members` (`id`, `order_id`, `user_id`, `assigned_role`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 5, NULL, 'pending', '2026-04-30 02:26:06', '2026-04-30 02:26:06'),
(2, 3, 5, NULL, 'pending', '2026-04-30 02:44:31', '2026-04-30 02:44:31'),
(3, 2, 7, 'Freelancer', 'accepted', '2026-04-30 03:14:01', '2026-04-30 03:14:01'),
(4, 4, 5, NULL, 'pending', '2026-04-30 05:11:35', '2026-04-30 05:11:35'),
(5, 4, 7, 'Freelancer', 'accepted', '2026-04-30 05:15:39', '2026-04-30 05:15:39'),
(6, 3, 8, 'Freelancer', 'accepted', '2026-04-30 05:24:59', '2026-04-30 05:24:59'),
(7, 5, 5, NULL, 'pending', '2026-04-30 05:29:20', '2026-04-30 05:29:20'),
(8, 5, 8, 'Freelancer', 'accepted', '2026-04-30 05:29:55', '2026-04-30 05:29:55'),
(10, 7, 5, NULL, 'pending', '2026-05-02 01:35:14', '2026-05-02 01:35:14'),
(11, 8, 3, NULL, 'pending', '2026-05-02 01:46:59', '2026-05-11 10:42:47'),
(12, 8, 7, NULL, 'pending', '2026-05-02 01:46:59', '2026-05-11 10:42:47'),
(13, 9, 5, NULL, 'pending', '2026-05-02 04:54:50', '2026-05-02 04:54:50'),
(14, 10, 7, NULL, 'pending', '2026-05-08 00:36:38', '2026-05-08 00:36:38'),
(15, 11, 3, NULL, 'pending', '2026-05-09 07:12:13', '2026-05-12 06:47:06'),
(17, 12, 7, 'Freelancer', 'accepted', '2026-05-12 06:43:23', '2026-05-12 07:03:52'),
(18, 13, 3, NULL, 'pending', '2026-05-12 11:08:36', '2026-05-12 11:08:36');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'create_order', 'web', '2026-04-11 02:31:53', '2026-04-11 02:31:53'),
(2, 'view_order', 'web', '2026-04-11 02:31:53', '2026-04-11 02:31:53'),
(3, 'edit_order', 'web', '2026-04-11 02:31:53', '2026-04-11 02:31:53'),
(4, 'send_order_chat_message', 'web', '2026-04-11 02:31:53', '2026-04-11 02:31:53'),
(5, 'view_order_chat', 'web', '2026-04-11 02:31:53', '2026-04-11 02:31:53'),
(6, 'upload_order_files', 'web', '2026-04-11 02:31:53', '2026-04-11 02:31:53'),
(7, 'view_download_order_files', 'web', '2026-04-11 02:31:53', '2026-04-11 02:31:53'),
(8, 'create_order_task', 'web', '2026-04-11 02:31:53', '2026-04-11 02:31:53'),
(9, 'edit_order_task', 'web', '2026-04-11 02:31:53', '2026-04-11 02:31:53'),
(10, 'add_team_member_to_order', 'web', '2026-04-11 02:31:53', '2026-04-11 02:31:53'),
(11, 'view_team_members_in_order', 'web', '2026-04-11 02:31:53', '2026-04-11 02:31:53'),
(12, 'remove_team_member_from_order', 'web', '2026-04-11 02:31:53', '2026-04-11 02:31:53'),
(13, 'change_order_status', 'web', '2026-04-11 02:31:53', '2026-04-11 02:31:53'),
(14, 'view_users', 'web', '2026-04-11 02:31:53', '2026-04-11 02:31:53'),
(15, 'view_user_details', 'web', '2026-04-11 02:31:53', '2026-04-11 02:31:53'),
(16, 'create_user', 'web', '2026-04-11 02:31:53', '2026-04-11 02:31:53'),
(17, 'edit_user', 'web', '2026-04-11 02:31:53', '2026-04-11 02:31:53'),
(18, 'activate_deactivate_user', 'web', '2026-04-11 02:31:53', '2026-04-11 02:31:53'),
(19, 'delete_user', 'web', '2026-04-11 02:31:53', '2026-04-11 02:31:53');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'web', '2026-04-11 02:31:53', '2026-04-11 02:31:53'),
(2, 'Manager', 'web', '2026-04-11 02:31:53', '2026-04-11 02:31:53'),
(3, 'Writer', 'web', '2026-04-11 02:31:53', '2026-04-11 02:31:53'),
(4, 'QA', 'web', '2026-04-11 02:31:53', '2026-04-11 02:31:53'),
(5, 'Freelancer', 'web', '2026-04-11 02:31:53', '2026-04-11 02:31:53'),
(6, 'Client', 'web', '2026-04-11 02:31:53', '2026-04-11 02:31:53');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('2rPknCuQog1nikT6kIIQEzk4Ar6TRhx3BIf8qsAw', 9, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiRGpSUXIyQ3Nia1FZaU5JY3plSmFaemVaUUR5eVRENWM5Z1J3enRDTCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6OTtzOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czoyODoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL29yZGVycyI7czo1OiJyb3V0ZSI7czoxMjoib3JkZXJzLmluZGV4Ijt9czoxODoidGVtcF9nb29nbGVfc2VjcmV0IjtzOjE2OiJTVU1NM0ZJWUxFUEE0TFE0Ijt9', 1778587555),
('9Oyte5pBrlsjlLaPngP4m0LojL5twUcwot3mdm8f', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiZ05TcDZROHNLMXk1MU4xQXllaGxwZVlXQ2tHQmpuckw1anhYSm8zWiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MztzOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czoyODoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL29yZGVycyI7czo1OiJyb3V0ZSI7czoxMjoib3JkZXJzLmluZGV4Ijt9fQ==', 1778587554),
('PFU8UL6QkT4bNIR81JxBdsGzdbremQ942uy7BStL', 7, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiTEpVSUZJcjAwb29jSWtqR1M0T043elFkUDh1YXZOWkZ2Y2JNdVBPYiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6NztzOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czozNToiaHR0cDovLzEyNy4wLjAuMTo4MDAwL29yZGVycy9jcmVhdGUiO3M6NToicm91dGUiO3M6MTM6Im9yZGVycy5jcmVhdGUiO319', 1778587667),
('v9NKyzBpAuwXYT6t5vYOahV1LgX6mcBYc85Pue0h', 5, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoia2dVN3gzV0lha25WeUlSSnFOMnNoVVoxdldzRXBpNjRVMWdUZEdIOCI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjI3OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvdXNlcnMiO3M6NToicm91dGUiO3M6MTE6InVzZXJzLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6NTt9', 1778587614);

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `task_name` varchar(255) NOT NULL,
  `task_description` text DEFAULT NULL,
  `assigned_to` bigint(20) UNSIGNED NOT NULL,
  `priority` enum('Low','Medium','High') NOT NULL DEFAULT 'Medium',
  `status` enum('In Progress','Pending','Completed','Not Started') NOT NULL DEFAULT 'Not Started',
  `due_date` datetime DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tasks`
--

INSERT INTO `tasks` (`id`, `order_id`, `task_name`, `task_description`, `assigned_to`, `priority`, `status`, `due_date`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 8, 'Task', 'Desct Description Desct Description Desct Description Desct Description Desct Description', 3, 'Low', 'Completed', '2026-04-30 00:00:00', 5, '2026-05-04 00:32:54', '2026-05-12 05:56:05'),
(2, 8, 's', 'ds dsa', 7, 'Medium', 'Pending', '2026-05-08 00:00:00', 3, '2026-05-08 00:16:41', '2026-05-08 00:16:41'),
(3, 10, 'ds', 'ds', 7, 'Medium', 'Pending', '2026-05-08 00:00:00', 3, '2026-05-08 00:37:11', '2026-05-08 00:37:11'),
(4, 12, 'Task', 'dsf fds dsf dfs dsf', 3, 'Low', 'Completed', '2026-05-13 00:00:00', 5, '2026-05-12 06:35:20', '2026-05-12 06:37:58'),
(5, 12, 'sda', 'dsa ds fdfds ds df dfdf sree t szf', 3, 'Medium', 'Completed', '2026-05-12 00:00:00', 5, '2026-05-12 06:36:30', '2026-05-12 06:38:16');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `department_id` bigint(20) UNSIGNED DEFAULT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `phone_number` varchar(255) DEFAULT NULL,
  `level` varchar(255) DEFAULT NULL,
  `client_company` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive','suspend') NOT NULL DEFAULT 'active',
  `suspend_reason` text DEFAULT NULL,
  `gender` enum('Male','Female') DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `last_login_ip` varchar(255) DEFAULT NULL,
  `google2fa_secret` varchar(255) DEFAULT NULL,
  `google2fa_confirmed` tinyint(1) NOT NULL DEFAULT 0,
  `two_factor_code` varchar(6) DEFAULT NULL,
  `two_factor_expires_at` timestamp NULL DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `department_id`, `role_id`, `phone_number`, `level`, `client_company`, `status`, `suspend_reason`, `gender`, `bio`, `profile_image`, `last_login_at`, `last_login_ip`, `google2fa_secret`, `google2fa_confirmed`, `two_factor_code`, `two_factor_expires_at`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(2, 'abc', 'abc123', 1, 2, '03172135853', 'Senior', NULL, 'active', NULL, 'Male', 'Tester', 'profile-images/5M1bh9KqUPsZOZsclBF5YmHcobV9NrJP0CQbik50.jpg', NULL, NULL, NULL, 0, NULL, NULL, 'abc@gmail.com', NULL, '$2y$12$fqIB9Q9tLmaW24XEHzLp7evSlZ0ivmRxBd0fNeYO3c4RUrga059CS', NULL, '2026-04-11 03:11:23', '2026-04-20 01:48:44'),
(3, 'daniy', 'dani6229', 3, 6, '03172135855', 'Senior', NULL, 'active', NULL, 'Male', 'sdf dsf dsf', 'profile-images/s9FjBIVKRKfxm5t24s1wrbk2loVP4gvMKdpqRuNR.png', '2026-05-08 00:12:30', '127.0.0.1', 'T4K3FGUSWNMGURJN', 1, NULL, NULL, 'dani@gmail.com', NULL, '$2y$12$BSVUiFpHYtslvrixgKYZmuUZSBc/UZ90msRXS2Ww.RSy81jnMIQOS', 'w29Voxod2TOcPDfu7c9p142kXxXiWUMxItMoWht65uVbYen5hOaYXzyvmzmR', '2026-04-11 05:10:33', '2026-05-08 00:13:28'),
(4, 'test', 'tesg', 1, 2, '034334345354', 'Senior', NULL, 'active', NULL, 'Male', 'fds', 'profile-images/bEljcaVtRo91qcSheVKKQpLrblS5tQ40fxkGz3u2.jpg', NULL, NULL, NULL, 0, NULL, NULL, 'test@gmail.com', NULL, '$2y$12$LvrS50PGcax97reF1tF8c.XhSeO3GPova.eciv6i8YVcRfs7WJdqi', NULL, '2026-04-11 07:07:35', '2026-04-14 06:19:24'),
(5, 'Maaz Ahmed', 'maaz', NULL, 1, '03172135853', 'Senior', NULL, 'active', NULL, 'Male', 'Developer', 'profile-images/1mxdbhn59FUQKWxwATOqhMvA0HE2Cc9vO97unKj1.jpg', '2026-05-12 10:31:41', '127.0.0.1', 'EX33G3FWPRHJBGNB', 1, NULL, NULL, 'maaza42101@gmail.com', NULL, '$2y$12$41F8kb6h.k39iRIYiCf4YeLsBADduxhXj43L0TEv7FBPpA0UybuQW', 'gIwCkAv9EhuGbb0sitS3XhV18dQOCMsfENDTVKYyeB17LSpYtByfY57qxydQ', '2026-04-15 01:43:37', '2026-05-12 10:31:41'),
(6, 'Qadama Alam', 'qadama_12', 3, 3, '03172135854', 'Senior', NULL, 'active', NULL, 'Male', 'ds fds', NULL, '2026-04-29 06:21:22', '127.0.0.1', NULL, 0, NULL, NULL, 'qadamaalam@gmail.com', NULL, '$2y$12$jITADHNo/XtLoFekh7Dx2.60Lp2lxrdO0jr7a3.BFxt0FDDXtXveS', 'pZOyUcqSiOQwwuSG413CKJfckuFpJs6fRV13NBM8dinlCqO5ISyts1FrmQQc', '2026-04-29 05:51:43', '2026-04-29 06:21:22'),
(7, 'freelancer', 'freelancer_1221', NULL, 5, '0232432432342', 'dd', NULL, 'active', NULL, 'Male', 'da', 'profile-images/aFUnVVUJCpi3l7d9NOgzKQLHBOpaFygVXoGkz8YU.jpg', '2026-05-08 00:08:33', '127.0.0.1', '6ODNPYBQB3JAHBR2', 1, NULL, NULL, 'freelancer@gmail.com', NULL, '$2y$12$RG3sfx/gFWKWLCb.QJ3vXO1cmSwwMeoCu1.MM.UqtBaMH8Bo/2cWK', 'Gu4tbjJkWzLibjxSzGplg0LEcUApCkzMlVDuWhZ0f6mGeFHaWwoZx1gTRrr6', '2026-04-30 03:13:06', '2026-05-08 00:08:33'),
(8, 'free', 'fre121', NULL, 5, '033323232323', 'Senior', NULL, 'active', NULL, 'Male', 'dsaf', 'profile-images/jReBsGYNygWLtcpRO4JZo4WLzw7n8c9SBqgCU9OY.png', NULL, NULL, 'NKTR65VTT2NTPB43', 1, NULL, NULL, 'free@gmail.com', NULL, '$2y$12$mFelWhMD2lUx2vSm0VO/Mep9xScW1ZREY16aksA3MHxOfAACFF.gK', NULL, '2026-04-30 05:15:28', '2026-04-30 05:17:02'),
(9, 'Qa', 'qa', NULL, 4, '03172135853', 'Senior', NULL, 'active', NULL, 'Male', 'dsaf dsa  dsa d asa sad sad df s', 'profile-images/poY5HRWRqjLqlXwwEIC2zdz6S4yofiAPxSHktuj1.png', NULL, NULL, 'SUMM3FIYLEPA4LQ4', 1, NULL, NULL, 'qa@gmail.com', NULL, '$2y$12$3mrz8UVbcBHbWzxIyG/92uxbswCl1rHMLdzq2FD2XEnxMcqgMD3qS', NULL, '2026-05-12 06:58:10', '2026-05-12 10:20:16');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `files`
--
ALTER TABLE `files`
  ADD PRIMARY KEY (`id`),
  ADD KEY `files_order_id_foreign` (`order_id`),
  ADD KEY `files_uploaded_user_foreign` (`uploaded_user`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`),
  ADD KEY `notifications_user_read_created_idx` (`notifiable_type`,`notifiable_id`,`read_at`,`created_at`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_order_id_unique` (`order_id`),
  ADD KEY `orders_user_id_foreign` (`user_id`),
  ADD KEY `orders_department_id_foreign` (`department_id`);

--
-- Indexes for table `order_chats`
--
ALTER TABLE `order_chats`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_chats_sender_id_foreign` (`sender_id`),
  ADD KEY `order_chats_order_id_created_at_index` (`order_id`,`created_at`),
  ADD KEY `order_chats_reply_to_id_foreign` (`reply_to_id`);

--
-- Indexes for table `order_chat_attachments`
--
ALTER TABLE `order_chat_attachments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_chat_attachments_order_chat_id_foreign` (`order_chat_id`);

--
-- Indexes for table `order_chat_mentions`
--
ALTER TABLE `order_chat_mentions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_chat_mentions_order_chat_id_foreign` (`order_chat_id`),
  ADD KEY `order_chat_mentions_user_id_foreign` (`user_id`);

--
-- Indexes for table `order_chat_notifications`
--
ALTER TABLE `order_chat_notifications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_chat_notifications_order_chat_id_receiver_id_unique` (`order_chat_id`,`receiver_id`),
  ADD KEY `order_chat_notifications_sender_id_foreign` (`sender_id`),
  ADD KEY `order_chat_notifications_order_id_receiver_id_is_seen_index` (`order_id`,`receiver_id`,`is_seen`),
  ADD KEY `chat_notify_receiver_seen_created_idx` (`receiver_id`,`is_seen`,`created_at`);

--
-- Indexes for table `order_freelancer_responses`
--
ALTER TABLE `order_freelancer_responses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_freelancer_responses_order_id_user_id_unique` (`order_id`,`user_id`),
  ADD KEY `order_freelancer_responses_user_id_foreign` (`user_id`);

--
-- Indexes for table `order_qas`
--
ALTER TABLE `order_qas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_qas_order_id_created_at_index` (`order_id`,`created_at`),
  ADD KEY `order_qas_user_id_created_at_index` (`user_id`,`created_at`);

--
-- Indexes for table `order_revisions`
--
ALTER TABLE `order_revisions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_revisions_order_id_foreign` (`order_id`),
  ADD KEY `order_revisions_assigned_to_foreign` (`assigned_to`),
  ADD KEY `order_revisions_created_by_foreign` (`created_by`);

--
-- Indexes for table `order_team_members`
--
ALTER TABLE `order_team_members`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_team_members_order_id_user_id_unique` (`order_id`,`user_id`),
  ADD KEY `order_team_members_user_id_foreign` (`user_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tasks_order_id_foreign` (`order_id`),
  ADD KEY `tasks_assigned_to_foreign` (`assigned_to`),
  ADD KEY `tasks_created_by_foreign` (`created_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD KEY `users_department_id_foreign` (`department_id`),
  ADD KEY `users_role_id_foreign` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `files`
--
ALTER TABLE `files`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `order_chats`
--
ALTER TABLE `order_chats`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=142;

--
-- AUTO_INCREMENT for table `order_chat_attachments`
--
ALTER TABLE `order_chat_attachments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `order_chat_mentions`
--
ALTER TABLE `order_chat_mentions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `order_chat_notifications`
--
ALTER TABLE `order_chat_notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=148;

--
-- AUTO_INCREMENT for table `order_freelancer_responses`
--
ALTER TABLE `order_freelancer_responses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `order_qas`
--
ALTER TABLE `order_qas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `order_revisions`
--
ALTER TABLE `order_revisions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `order_team_members`
--
ALTER TABLE `order_team_members`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `files`
--
ALTER TABLE `files`
  ADD CONSTRAINT `files_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `files_uploaded_user_foreign` FOREIGN KEY (`uploaded_user`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_chats`
--
ALTER TABLE `order_chats`
  ADD CONSTRAINT `order_chats_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_chats_reply_to_id_foreign` FOREIGN KEY (`reply_to_id`) REFERENCES `order_chats` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `order_chats_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_chat_attachments`
--
ALTER TABLE `order_chat_attachments`
  ADD CONSTRAINT `order_chat_attachments_order_chat_id_foreign` FOREIGN KEY (`order_chat_id`) REFERENCES `order_chats` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_chat_mentions`
--
ALTER TABLE `order_chat_mentions`
  ADD CONSTRAINT `order_chat_mentions_order_chat_id_foreign` FOREIGN KEY (`order_chat_id`) REFERENCES `order_chats` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_chat_mentions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_chat_notifications`
--
ALTER TABLE `order_chat_notifications`
  ADD CONSTRAINT `order_chat_notifications_order_chat_id_foreign` FOREIGN KEY (`order_chat_id`) REFERENCES `order_chats` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_chat_notifications_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_chat_notifications_receiver_id_foreign` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_chat_notifications_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_freelancer_responses`
--
ALTER TABLE `order_freelancer_responses`
  ADD CONSTRAINT `order_freelancer_responses_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_freelancer_responses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_qas`
--
ALTER TABLE `order_qas`
  ADD CONSTRAINT `order_qas_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_qas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_revisions`
--
ALTER TABLE `order_revisions`
  ADD CONSTRAINT `order_revisions_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `order_revisions_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `order_revisions_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_team_members`
--
ALTER TABLE `order_team_members`
  ADD CONSTRAINT `order_team_members_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_team_members_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tasks`
--
ALTER TABLE `tasks`
  ADD CONSTRAINT `tasks_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tasks_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `tasks_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
