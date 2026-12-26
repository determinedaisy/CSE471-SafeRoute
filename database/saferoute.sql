-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 25, 2026 at 03:26 PM
-- Server version: 26.10.0
-- PHP Version: 8.6.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `saferoute`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `action` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-902ba3cda1883801594b6e1b452790cc53948fda', 'i:2;', 1798061584),
('laravel-cache-902ba3cda1883801594b6e1b452790cc53948fda:timer', 'i:1798061584;', 1798061584),
('laravel-cache-geo-suggest:231fb7dc4cf710f4a26981421ffe8c92', 'a:5:{i:0;a:4:{s:5:\"label\";s:34:\"Mirpur Khas Division, SD, Pakistan\";s:3:\"lat\";d:24.9644;s:3:\"lng\";d:69.98645;s:4:\"bbox\";N;}i:1;a:4:{s:5:\"label\";s:44:\"মিরপুর ১০, Dhaka, Bangladesh\";s:3:\"lat\";d:23.808365;s:3:\"lng\";d:90.368261;s:4:\"bbox\";N;}i:2;a:4:{s:5:\"label\";s:44:\"মিরপুর ১১, Dhaka, Bangladesh\";s:3:\"lat\";d:23.819096;s:3:\"lng\";d:90.365281;s:4:\"bbox\";N;}i:3;a:4:{s:5:\"label\";s:82:\"মিরপুর ১০ মেট্রো স্টেশন, Dhaka, Bangladesh\";s:3:\"lat\";d:23.808348;s:3:\"lng\";d:90.368193;s:4:\"bbox\";a:4:{i:0;d:23.807528;i:1;d:90.3678475;i:2;d:23.8091808;i:3;d:90.3685278;}}i:4;a:4:{s:5:\"label\";s:91:\"মিরপুর ১১ মেট্রোরেল স্টেশন, Dhaka, Bangladesh\";s:3:\"lat\";d:23.819121;s:3:\"lng\";d:90.365249;s:4:\"bbox\";a:4:{i:0;d:23.8182952;i:1;d:90.364892;i:2;d:23.8199565;i:3;d:90.3655986;}}}', 1798061905),
('laravel-cache-geo-suggest:2426cf2b1878f9f23883cbce389529a1', 'a:5:{i:0;a:4:{s:5:\"label\";s:34:\"Mirpur Khas Division, SD, Pakistan\";s:3:\"lat\";d:24.9644;s:3:\"lng\";d:69.98645;s:4:\"bbox\";N;}i:1;a:4:{s:5:\"label\";s:44:\"মিরপুর ১০, Dhaka, Bangladesh\";s:3:\"lat\";d:23.808365;s:3:\"lng\";d:90.368261;s:4:\"bbox\";N;}i:2;a:4:{s:5:\"label\";s:44:\"মিরপুর ১১, Dhaka, Bangladesh\";s:3:\"lat\";d:23.819096;s:3:\"lng\";d:90.365281;s:4:\"bbox\";N;}i:3;a:4:{s:5:\"label\";s:82:\"মিরপুর ১০ মেট্রো স্টেশন, Dhaka, Bangladesh\";s:3:\"lat\";d:23.808348;s:3:\"lng\";d:90.368193;s:4:\"bbox\";a:4:{i:0;d:23.807528;i:1;d:90.3678475;i:2;d:23.8091808;i:3;d:90.3685278;}}i:4;a:4:{s:5:\"label\";s:91:\"মিরপুর ১১ মেট্রোরেল স্টেশন, Dhaka, Bangladesh\";s:3:\"lat\";d:23.819121;s:3:\"lng\";d:90.365249;s:4:\"bbox\";a:4:{i:0;d:23.8182952;i:1;d:90.364892;i:2;d:23.8199565;i:3;d:90.3655986;}}}', 1798061906),
('laravel-cache-geo-suggest:98d6a32d0ab167857d61723906191b5d', 'a:5:{i:0;a:4:{s:5:\"label\";s:41:\"Mirror\'s Gents Parlour, Dhaka, Bangladesh\";s:3:\"lat\";d:23.810225;s:3:\"lng\";d:90.367861;s:4:\"bbox\";N;}i:1;a:4:{s:5:\"label\";s:31:\"Men\'s Mirror, Dhaka, Bangladesh\";s:3:\"lat\";d:23.751552;s:3:\"lng\";d:90.373869;s:4:\"bbox\";N;}i:2;a:4:{s:5:\"label\";s:57:\"The Mirror - A Taste Of Fusion Cuisine, Dhaka, Bangladesh\";s:3:\"lat\";d:23.74556;s:3:\"lng\";d:90.37951;s:4:\"bbox\";N;}i:3;a:4:{s:5:\"label\";s:33:\"Mirror Lake, Federal Way, WA, USA\";s:3:\"lat\";d:47.324839;s:3:\"lng\";d:-122.339934;s:4:\"bbox\";a:4:{i:0;d:47.319839;i:1;d:-122.344934;i:2;d:47.329839;i:3;d:-122.334934;}}i:4;a:4:{s:5:\"label\";s:19:\"Mirrormont, WA, USA\";s:3:\"lat\";d:47.46204;s:3:\"lng\";d:-121.979804;s:4:\"bbox\";a:4:{i:0;d:47.43549;i:1;d:-122.054727;i:2;d:47.497961;i:3;d:-121.950205;}}}', 1798061910),
('laravel-cache-geo-suggest:b066f35ec62f95d1b2b76a5dd200b70b', 'a:5:{i:0;a:4:{s:5:\"label\";s:24:\"Mirzapur, DH, Bangladesh\";s:3:\"lat\";d:24.10287;s:3:\"lng\";d:90.09841;s:4:\"bbox\";a:4:{i:0;d:24.08287;i:1;d:90.07841;i:2;d:24.12287;i:3;d:90.11841;}}i:1;a:4:{s:5:\"label\";s:34:\"Mirpur Khas Division, SD, Pakistan\";s:3:\"lat\";d:24.9644;s:3:\"lng\";d:69.98645;s:4:\"bbox\";N;}i:2;a:4:{s:5:\"label\";s:25:\"Mirab Shewa, OR, Ethiopia\";s:3:\"lat\";d:9.130769;s:3:\"lng\";d:37.876142;s:4:\"bbox\";a:4:{i:0;d:8.31551;i:1;d:37.030472;i:2;d:9.941409;i:3;d:38.712372;}}i:3;a:4:{s:5:\"label\";s:18:\"Miranda, Venezuela\";s:3:\"lat\";d:10.290358;s:3:\"lng\";d:-66.395494;s:4:\"bbox\";a:4:{i:0;d:9.939981;i:1;d:-67.22;i:2;d:10.654583;i:3;d:-65.431009;}}i:4;a:4:{s:5:\"label\";s:25:\"Mirab Gojam, AM, Ethiopia\";s:3:\"lat\";d:11.223502;s:3:\"lng\";d:37.370191;s:4:\"bbox\";a:4:{i:0;d:10.286711;i:1;d:36.510883;i:2;d:11.946078;i:3;d:37.857563;}}}', 1798061904),
('laravel-cache-geo-suggest:f40e237ced6912d919fbfee8a434e8ab', 'a:5:{i:0;a:4:{s:5:\"label\";s:34:\"Mirpur Khas Division, SD, Pakistan\";s:3:\"lat\";d:24.9644;s:3:\"lng\";d:69.98645;s:4:\"bbox\";N;}i:1;a:4:{s:5:\"label\";s:44:\"মিরপুর ১০, Dhaka, Bangladesh\";s:3:\"lat\";d:23.808365;s:3:\"lng\";d:90.368261;s:4:\"bbox\";N;}i:2;a:4:{s:5:\"label\";s:44:\"মিরপুর ১১, Dhaka, Bangladesh\";s:3:\"lat\";d:23.819096;s:3:\"lng\";d:90.365281;s:4:\"bbox\";N;}i:3;a:4:{s:5:\"label\";s:82:\"মিরপুর ১০ মেট্রো স্টেশন, Dhaka, Bangladesh\";s:3:\"lat\";d:23.808348;s:3:\"lng\";d:90.368193;s:4:\"bbox\";a:4:{i:0;d:23.807528;i:1;d:90.3678475;i:2;d:23.8091808;i:3;d:90.3685278;}}i:4;a:4:{s:5:\"label\";s:91:\"মিরপুর ১১ মেট্রোরেল স্টেশন, Dhaka, Bangladesh\";s:3:\"lat\";d:23.819121;s:3:\"lng\";d:90.365249;s:4:\"bbox\";a:4:{i:0;d:23.8182952;i:1;d:90.364892;i:2;d:23.8199565;i:3;d:90.3655986;}}}', 1798061906);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_12_03_192513_add_role_and_phone_to_users_table', 1),
(5, '2026_12_03_202635_create_trusted_contacts_table', 1),
(6, '2026_12_03_202821_create_trips_table', 1),
(7, '2026_12_03_202912_create_trip_locations_table', 1),
(8, '2026_12_03_203006_create_trip_shares_table', 1),
(9, '2026_12_03_203050_create_sos_alerts_table', 1),
(10, '2026_12_03_203130_create_notifications_table', 1),
(11, '2026_12_03_203309_create_safety_categories_table', 1),
(12, '2026_12_03_203410_create_safety_reports_table', 1),
(13, '2026_12_03_203519_create_safe_places_table', 1),
(14, '2026_12_03_203610_create_report_verifications_table', 1),
(15, '2026_12_03_203732_create_activity_logs_table', 1),
(16, '2026_12_05_131058_create_personal_access_tokens_table', 2),
(18, '2026_12_04_110317_add_route_details_to_trips_table', 3),
(19, '2026_12_04_110318_create_saved_routes_table', 3),
(20, '2026_12_05_143701_add_sos_fields_to_trusted_contacts_table', 3),
(21, '2026_12_05_143734_create_sos_preferences_table', 3),
(22, '2026_12_05_143740_create_trusted_contact_verifications_table', 3),
(23, '2026_12_05_144759_create_personal_access_tokens_table', 3),
(24, '2026_12_05_163001_add_alert_type_to_sos_alerts_table', 3),
(25, '2026_12_05_163112_add_acknowledged_at_to_notifications_table', 3),
(26, '2026_12_07_120000_add_incident_details_to_safety_reports_table', 4),
(27, '2026_12_11_132415_add_acknowledgement_fields_to_notifications_table', 5),
(28, '2026_12_16_120000_add_custom_category_to_safety_reports_table', 6),
(29, '2026_12_15_040215_create_trusted_contact_devices_table', 7),
(30, '2026_12_15_042950_add_push_registration_fields_to_trusted_contacts_table', 7),
(31, '2026_12_15_052023_add_telegram_to_trusted_contacts_table', 7),
(32, '2026_12_15_190309_add_escalation_to_sos_alerts', 7),
(33, '2026_12_16_064331_add_tracking_to_trips_table', 7),
(34, '2026_12_16_130000_create_report_custom_categories_table', 7),
(35, '2026_12_16_230000_add_route_polyline_to_trips_table', 7),
(36, '2026_12_17_120000_add_checkin_fields_to_trips_table', 7),
(37, '2026_12_18_100000_create_safety_user_profiles_table', 7),
(38, '2026_12_18_100100_create_safety_point_events_table', 7),
(39, '2026_12_18_110000_create_safety_confirmation_tables', 7),
(40, '2026_12_12_180000_add_suggestion_details_to_safe_places_table', 8),
(41, '2026_12_19_150000_add_weekly_digest_enabled_to_users_table', 8),
(42, '2026_12_23_190215_create_safety_top_reporter_approvals_table', 8);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `trip_id` bigint UNSIGNED DEFAULT NULL,
  `sos_alert_id` bigint UNSIGNED DEFAULT NULL,
  `trusted_contact_id` bigint UNSIGNED DEFAULT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `recipient` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `resend_count` int UNSIGNED NOT NULL DEFAULT '0',
  `last_resent_at` timestamp NULL DEFAULT NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `acknowledged_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `acknowledgement_token_hash` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `acknowledgement_response` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `handed_off_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `personal_access_tokens`
--

INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\User', 1, 'postman', '13ad5230b2c22c7b6fbfc66f9f09a48fc9ea884c1e8c7ebb2e552a23e2bb6e51', '[\"*\"]', NULL, NULL, '2026-12-05 08:06:23', '2026-12-05 08:06:23'),
(2, 'App\\Models\\User', 3, 'postman', '00f4d5bc9e10202bbd288c57d64a0fd1a24139a802b256f917c8d885eb9cb632', '[\"*\"]', NULL, NULL, '2026-12-05 08:06:23', '2026-12-05 08:06:23'),
(3, 'App\\Models\\User', 1, 'postman', 'b2e2d623c1da36772b2f903c2a2dbbeda469207400ae721b387bb702a9becc2b', '[\"*\"]', '2026-12-05 10:37:29', NULL, '2026-12-05 09:24:46', '2026-12-05 10:37:29'),
(4, 'App\\Models\\User', 3, 'postman', '4480791031e51312401d75fe79d6c9234380076b177dcb19e472bcfcfdd3473c', '[\"*\"]', '2026-12-05 09:54:48', NULL, '2026-12-05 09:24:46', '2026-12-05 09:54:48'),
(5, 'App\\Models\\User', 1, 'SafeRoute Web Token', '1aef4c4317c36c2ef90e05c3be2c28856958bf899c9ece249b952925987a60f6', '[\"*\"]', NULL, NULL, '2026-12-08 14:05:00', '2026-12-08 14:05:00'),
(6, 'App\\Models\\User', 4, 'SafeRoute Web Token', '23941750b5de7745b60e5ac053ac1915b3bb0a5060151f3055d841425ca004cc', '[\"*\"]', '2026-12-09 12:01:18', NULL, '2026-12-09 11:59:08', '2026-12-09 12:01:18'),
(22, 'App\\Models\\User', 9, 'SafeRoute Web Token', '824e59a485ab43d7ce72a7578a292dddcd077775f3a0f0bc3745063614abc816', '[\"*\"]', NULL, NULL, '2026-12-20 00:21:08', '2026-12-20 00:21:08'),
(23, 'App\\Models\\User', 7, 'SafeRoute Web Token', '5c62e3c5ff74fedf4e27602b6088ecb6a5a79964a535dc847eb322223d42be50', '[\"*\"]', NULL, NULL, '2026-12-23 13:52:31', '2026-12-23 13:52:31');

-- --------------------------------------------------------

--
-- Table structure for table `report_custom_categories`
--

CREATE TABLE `report_custom_categories` (
  `id` bigint UNSIGNED NOT NULL,
  `report_id` bigint UNSIGNED NOT NULL,
  `name` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `report_verifications`
--

CREATE TABLE `report_verifications` (
  `id` bigint UNSIGNED NOT NULL,
  `report_id` bigint UNSIGNED NOT NULL,
  `verified_by` bigint UNSIGNED NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remarks` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `safety_categories`
--

CREATE TABLE `safety_categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `safety_categories`
--

INSERT INTO `safety_categories` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Harassment', NULL, '2026-12-05 07:30:10', '2026-12-05 07:30:10'),
(2, 'Theft', NULL, '2026-12-05 07:30:10', '2026-12-05 07:30:10'),
(3, 'Unsafe Area', NULL, '2026-12-05 07:30:10', '2026-12-05 07:30:10'),
(4, 'Poor Lighting', NULL, '2026-12-05 07:30:10', '2026-12-05 07:30:10'),
(5, 'Suspicious Activity', NULL, '2026-12-05 07:30:10', '2026-12-05 07:30:10'),
(6, 'Road Safety', NULL, '2026-12-05 07:30:10', '2026-12-05 07:30:10'),
(7, 'Other', NULL, '2026-12-05 07:30:10', '2026-12-05 07:30:10');

-- --------------------------------------------------------

--
-- Table structure for table `safety_consents`
--

CREATE TABLE `safety_consents` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `share_location` tinyint(1) NOT NULL DEFAULT '0',
  `email_requests` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `safety_consents`
--

INSERT INTO `safety_consents` (`id`, `user_id`, `share_location`, `email_requests`, `created_at`, `updated_at`) VALUES
(1, 7, 1, 1, '2026-12-19 10:27:02', '2026-12-19 23:44:09'),
(2, 9, 1, 1, '2026-12-19 10:46:11', '2026-12-19 22:20:07');

-- --------------------------------------------------------

--
-- Table structure for table `safety_location_pings`
--

CREATE TABLE `safety_location_pings` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `latitude` decimal(10,7) NOT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `recorded_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `safety_notifications`
--

CREATE TABLE `safety_notifications` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `report_id` bigint UNSIGNED DEFAULT NULL,
  `type` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `emailed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `safety_notifications`
--

INSERT INTO `safety_notifications` (`id`, `user_id`, `report_id`, `type`, `title`, `body`, `read_at`, `emailed_at`, `created_at`, `updated_at`) VALUES
(1, 3, 24, 'confirm_request', 'Demo: Report verification requested', 'This is a fictional demo incident. Please test the report verification feature.', NULL, NULL, '2026-12-20 04:29:18', '2026-12-20 04:29:18'),
(2, 5, 24, 'confirm_request', 'Demo: Report verification requested', 'This is a fictional demo incident. Please test the report verification feature.', NULL, NULL, '2026-12-20 04:29:18', '2026-12-20 04:29:18'),
(3, 4, 25, 'confirm_request', 'Demo: Report verification requested', 'This is a fictional demo incident. Please test the report verification feature.', NULL, NULL, '2026-12-20 04:29:18', '2026-12-20 04:29:18'),
(4, 9, 25, 'confirm_request', 'Demo: Report verification requested', 'This is a fictional demo incident. Please test the report verification feature.', '2026-12-19 23:35:23', NULL, '2026-12-20 04:29:18', '2026-12-19 23:35:23'),
(5, 3, 26, 'confirm_request', 'Demo: Report verification requested', 'This is a fictional demo incident. Please test the report verification feature.', NULL, NULL, '2026-12-20 04:29:18', '2026-12-20 04:29:18'),
(6, 5, 25, 'report_verified', 'Your report was verified', 'Your report is now verified and shown on the heatmap. You earned points.', NULL, NULL, '2026-12-19 23:46:40', '2026-12-19 23:46:40');

-- --------------------------------------------------------

--
-- Table structure for table `safety_point_events`
--

CREATE TABLE `safety_point_events` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `report_id` bigint UNSIGNED DEFAULT NULL,
  `type` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `points` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `safety_point_events`
--

INSERT INTO `safety_point_events` (`id`, `user_id`, `report_id`, `type`, `points`, `created_at`, `updated_at`) VALUES
(1, 4, NULL, 'demo_adjustment', 1750, '2026-12-20 04:29:17', '2026-12-20 04:29:17'),
(2, 5, NULL, 'demo_adjustment', 1250, '2026-12-20 04:29:17', '2026-12-20 04:29:17'),
(3, 8, NULL, 'demo_adjustment', 800, '2026-12-20 04:29:17', '2026-12-20 04:29:17'),
(4, 3, NULL, 'demo_adjustment', 550, '2026-12-20 04:29:17', '2026-12-20 04:29:17'),
(5, 9, NULL, 'demo_adjustment', 250, '2026-12-20 04:29:17', '2026-12-20 04:29:17'),
(8, 9, 25, 'confirmation_given', 10, '2026-12-19 23:46:39', '2026-12-19 23:46:39'),
(9, 5, 25, 'report_verified', 50, '2026-12-19 23:46:40', '2026-12-19 23:46:40');

-- --------------------------------------------------------

--
-- Table structure for table `safety_reports`
--

CREATE TABLE `safety_reports` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `custom_category` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `incident_date` date DEFAULT NULL,
  `incident_time` time DEFAULT NULL,
  `severity` tinyint UNSIGNED DEFAULT NULL,
  `original_description` text COLLATE utf8mb4_unicode_ci,
  `ai_edited` tinyint(1) NOT NULL DEFAULT '0',
  `latitude` decimal(10,7) NOT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `safety_reports`
--

INSERT INTO `safety_reports` (`id`, `user_id`, `category_id`, `custom_category`, `description`, `incident_date`, `incident_time`, `severity`, `original_description`, `ai_edited`, `latitude`, `longitude`, `address`, `status`, `created_at`, `updated_at`) VALUES
(15, 3, 5, NULL, 'Group loitering near the underpass', '2026-12-06', '20:10:00', 3, NULL, 0, 23.7800000, 90.4160000, 'Test location', 'verified', '2026-12-08 14:01:03', '2026-12-08 14:16:17'),
(16, 3, 6, NULL, 'Broken footpath near the crossing', '2026-12-07', '08:30:00', 3, NULL, 0, 23.7700000, 90.4200000, 'Test location', 'verified', '2026-12-08 14:01:03', '2026-12-08 14:16:16'),
(17, 5, 2, NULL, 'A phone thief took a phone.', '2026-12-10', '23:53:00', 4, 'a phone thief take phone', 1, 23.7809230, 90.4071770, 'BRAC University Building 3, Dhaka, Bangladesh', 'pending', '2026-12-10 11:56:09', '2026-12-10 11:56:09'),
(18, 3, 1, NULL, '[DEMO DATA] Harassment reported near Gulshan 2. Fictional test incident.', '2026-12-18', '20:30:00', 4, NULL, 0, 23.7937000, 90.4140000, 'Gulshan 2, Dhaka', 'verified', '2026-12-20 04:29:18', '2026-12-20 04:29:18'),
(19, 4, 2, NULL, '[DEMO DATA] Theft reported near Banani railway crossing. Fictional test incident.', '2026-12-17', '21:15:00', 4, NULL, 0, 23.7930000, 90.4043000, 'Banani, Dhaka', 'verified', '2026-12-20 04:29:18', '2026-12-20 04:29:18'),
(20, 5, 4, NULL, '[DEMO DATA] Poor street lighting near Mohakhali. Fictional test incident.', '2026-12-18', '19:00:00', 3, NULL, 0, 23.7808000, 90.4167000, 'Mohakhali, Dhaka', 'verified', '2026-12-20 04:29:18', '2026-12-20 04:29:18'),
(21, 8, 5, NULL, '[DEMO DATA] Suspicious activity reported near Farmgate. Fictional test incident.', '2026-12-19', '22:00:00', 3, NULL, 0, 23.7578000, 90.3890000, 'Farmgate, Dhaka', 'verified', '2026-12-20 04:29:18', '2026-12-20 04:29:18'),
(22, 9, 3, NULL, 'Unsafe poorly monitored lane near Shahbagh. Fictional test incident.', '2026-12-18', '23:00:00', 3, NULL, 0, 23.7389000, 90.3957000, 'Shahbagh, Dhaka', 'pending', '2026-12-20 04:29:18', '2026-12-19 23:36:09'),
(23, 3, 6, NULL, '[DEMO DATA] Road safety concern near Dhanmondi 27. Fictional test incident.', '2026-12-19', '18:30:00', 3, NULL, 0, 23.7516000, 90.3760000, 'Dhanmondi 27, Dhaka', 'verified', '2026-12-20 04:29:18', '2026-12-20 04:29:18'),
(24, 4, 4, NULL, '[DEMO DATA] Poor lighting reported near Mirpur 10. Awaiting verification.', '2026-12-19', '20:00:00', 3, NULL, 0, 23.8067000, 90.3687000, 'Mirpur 10, Dhaka', 'pending', '2026-12-20 04:29:18', '2026-12-20 04:29:18'),
(25, 5, 2, NULL, '[DEMO DATA] Theft concern near Motijheel. Awaiting verification.', '2026-12-19', '21:00:00', 4, NULL, 0, 23.7330000, 90.4172000, 'Motijheel, Dhaka', 'verified', '2026-12-20 04:29:18', '2026-12-19 23:46:40'),
(26, 8, 3, NULL, '[DEMO DATA] Unsafe isolated road near Badda. Awaiting verification.', '2026-12-19', '22:30:00', 5, NULL, 0, 23.7800000, 90.4250000, 'Badda, Dhaka', 'pending', '2026-12-20 04:29:18', '2026-12-20 04:29:18'),
(27, 9, 2, NULL, 'A purse was stolen.', '2026-12-15', '11:36:00', 4, 'My purse got stolen', 1, 23.7395631, 90.3957868, 'Ityadi Medical Centre, Dhaka, Bangladesh', 'pending', '2026-12-19 23:37:03', '2026-12-19 23:37:03'),
(28, 7, 5, NULL, 'A suspicious looking man might be a pickpocket.', '2026-12-20', '11:40:00', 3, 'A suspicious looking man might be a pickpocket', 1, 23.9234313, 90.7161713, 'Narsingdi Uchcha Balika Bidya Niketan, DH, Bangladesh', 'pending', '2026-12-19 23:45:40', '2026-12-19 23:45:40');

-- --------------------------------------------------------

--
-- Table structure for table `safety_report_confirmations`
--

CREATE TABLE `safety_report_confirmations` (
  `id` bigint UNSIGNED NOT NULL,
  `report_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `decision` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `safety_report_confirmations`
--

INSERT INTO `safety_report_confirmations` (`id`, `report_id`, `user_id`, `decision`, `created_at`, `updated_at`) VALUES
(1, 25, 9, 'confirmed', '2026-12-19 23:46:39', '2026-12-19 23:46:39');

-- --------------------------------------------------------

--
-- Table structure for table `safety_top_reporter_approvals`
--

CREATE TABLE `safety_top_reporter_approvals` (
  `id` bigint UNSIGNED NOT NULL,
  `report_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `safety_user_profiles`
--

CREATE TABLE `safety_user_profiles` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `points` int UNSIGNED NOT NULL DEFAULT '0',
  `verified_reports` int UNSIGNED NOT NULL DEFAULT '0',
  `confirmations_given` int UNSIGNED NOT NULL DEFAULT '0',
  `false_reports` int UNSIGNED NOT NULL DEFAULT '0',
  `suspended_until` timestamp NULL DEFAULT NULL,
  `suspension_reason` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `safety_user_profiles`
--

INSERT INTO `safety_user_profiles` (`id`, `user_id`, `points`, `verified_reports`, `confirmations_given`, `false_reports`, `suspended_until`, `suspension_reason`, `created_at`, `updated_at`) VALUES
(1, 7, 0, 0, 0, 0, NULL, NULL, '2026-12-19 10:44:25', '2026-12-19 10:44:25'),
(2, 9, 260, 1, 3, 0, NULL, NULL, '2026-12-19 22:19:47', '2026-12-19 23:46:40'),
(3, 4, 1750, 12, 15, 0, NULL, NULL, '2026-12-20 04:29:17', '2026-12-20 04:29:17'),
(4, 5, 1300, 9, 12, 0, NULL, NULL, '2026-12-20 04:29:17', '2026-12-19 23:46:40'),
(5, 8, 800, 5, 8, 0, NULL, NULL, '2026-12-20 04:29:17', '2026-12-20 04:29:17'),
(6, 3, 550, 3, 5, 0, NULL, NULL, '2026-12-20 04:29:17', '2026-12-20 04:29:17'),
(8, 10, 0, 0, 0, 0, NULL, NULL, '2026-12-19 22:31:00', '2026-12-19 22:31:00'),
(9, 11, 0, 0, 0, 0, NULL, NULL, '2026-12-19 22:31:00', '2026-12-19 22:31:00'),
(10, 12, 0, 0, 0, 0, NULL, NULL, '2026-12-19 22:31:00', '2026-12-19 22:31:00'),
(11, 13, 0, 0, 0, 0, NULL, NULL, '2026-12-19 22:31:01', '2026-12-19 22:31:01'),
(12, 14, 0, 0, 0, 0, NULL, NULL, '2026-12-19 22:31:01', '2026-12-19 22:31:01'),
(13, 15, 0, 0, 0, 0, NULL, NULL, '2026-12-19 22:31:01', '2026-12-19 22:31:01'),
(14, 16, 0, 0, 0, 0, NULL, NULL, '2026-12-19 22:31:01', '2026-12-19 22:31:01'),
(15, 17, 0, 0, 0, 0, NULL, NULL, '2026-12-19 22:31:01', '2026-12-19 22:31:01'),
(16, 18, 0, 0, 0, 0, NULL, NULL, '2026-12-19 22:31:02', '2026-12-19 22:31:02'),
(18, 20, 0, 0, 0, 0, NULL, NULL, '2026-12-19 22:34:25', '2026-12-19 22:34:25'),
(19, 21, 0, 0, 0, 0, NULL, NULL, '2026-12-19 22:34:25', '2026-12-19 22:34:25');

-- --------------------------------------------------------

--
-- Table structure for table `safe_places`
--

CREATE TABLE `safe_places` (
  `id` bigint UNSIGNED NOT NULL,
  `approved_by` bigint UNSIGNED DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitude` decimal(10,7) NOT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `suggested_by` bigint UNSIGNED DEFAULT NULL,
  `reason` text COLLATE utf8mb4_unicode_ci,
  `opening_hours` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `saved_routes`
--

CREATE TABLE `saved_routes` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_location` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `destination` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `travel_mode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `distance_km` decimal(10,2) NOT NULL,
  `estimated_duration_minutes` int UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `saved_routes`
--

INSERT INTO `saved_routes` (`id`, `user_id`, `name`, `start_location`, `destination`, `travel_mode`, `distance_km`, `estimated_duration_minutes`, `created_at`, `updated_at`) VALUES
(1, 5, 'trip01', 'Kha 224, Pragati Sarani, Dhaka 1212, Bangladesh', 'Mirpur-1, Dhaka, Bangladesh', 'bus', 13.84, 63, '2026-12-10 11:29:23', '2026-12-10 11:29:23');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('FKHSuynhP38FUcqkiF1GvwohcUkgCXsI53taAkwQ', 7, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.4 Safari/605.1.15', 'eyJfdG9rZW4iOiJ3SU42aGd0VHhkRjhPaTUwWkRXeXRQWDZYWEVQdTlnMENEbDdud0lsIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjEyODZcL2FkbWluXC9haS1iYWNrdXBcL3N0YXR1cyIsInJvdXRlIjoiYWRtaW4uYWktYmFja3VwLnN0YXR1cyJ9LCJ1cmwiOnsiaW50ZW5kZWQiOiJodHRwOlwvXC8xMjcuMC4wLjE6MTI4NlwvYWRtaW5cL2FpLWJhY2t1cD91dG1fc291cmNlPWNoYXRncHQuY29tIn0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjo3LCJwYXNzd29yZF9oYXNoX3dlYiI6Ijc0MDczYTYwYmJkYjBjMzAwZDkwMTU3ZmRiOTc2ZjM2YTJjZWM4MmQ1NzBmZjI0ZjYzNzhjNDBjYzVlMGY3N2IiLCJhcGlfdG9rZW4iOiIyM3xFZGZxZlRDSGhUcVhwcUNmRWdZWnpmWTdYZWlzaXlSMlBRQXU4NThqODBmNTVmODUifQ==', 1798068268),
('jdxaVzngCGgHDIHatPTew05KeKkkfp6OT8IQkMZ8', NULL, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.4 Safari/605.1.15', 'eyJfdG9rZW4iOiJqclg1dGZDQUxIMGV6QmdDMXJ4OGRqaGJkSWFYd0VpVGlLRGdtaG1KIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMToxMjg2XC9hZG1pblwvYWktYmFja3VwXC9zdGF0dXMiLCJyb3V0ZSI6ImFkbWluLmFpLWJhY2t1cC5zdGF0dXMifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798211673),
('pVD53inULW0SU1VLKiQXJf0BQ689dSqN4i2pmfRq', NULL, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.4 Safari/605.1.15', 'eyJfdG9rZW4iOiJUZ2RKdmRtTTlaYmlTVEtZWW1YY29XM3FqYmdvdk9HQVlaT3FLVnpBIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMToxMjg2XC9hZG1pblwvYWktYmFja3VwXC9zdGF0dXMiLCJyb3V0ZSI6ImFkbWluLmFpLWJhY2t1cC5zdGF0dXMifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798101525),
('YBky1B7ujP4EW5UbVIbKVBRynNOOjtNtML5k0eX0', NULL, '127.0.0.1', 'curl/8.7.1', 'eyJfdG9rZW4iOiJPQWFOS0QyVDc1T0VQeHBXTFhiNWdybnBtZ2szUEJLTDRyTjg5T1d0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMToxMjg2XC9zYWZldHlcL2RhdGFcL2dlb1wvc3VnZ2VzdD9xPWJyYWMlMjB1bmkiLCJyb3V0ZSI6InNhZmV0eS4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798061406);

-- --------------------------------------------------------

--
-- Table structure for table `sos_alerts`
--

CREATE TABLE `sos_alerts` (
  `id` bigint UNSIGNED NOT NULL,
  `trip_id` bigint UNSIGNED DEFAULT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `alert_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'sos',
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `escalation_count` int UNSIGNED NOT NULL DEFAULT '0',
  `last_escalated_at` timestamp NULL DEFAULT NULL,
  `triggered_at` timestamp NOT NULL,
  `resolved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sos_preferences`
--

CREATE TABLE `sos_preferences` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `preset_message` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `trips`
--

CREATE TABLE `trips` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `start_location` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `destination` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_latitude` decimal(10,7) DEFAULT NULL,
  `start_longitude` decimal(10,7) DEFAULT NULL,
  `destination_latitude` decimal(10,7) DEFAULT NULL,
  `destination_longitude` decimal(10,7) DEFAULT NULL,
  `started_at` timestamp NULL DEFAULT NULL,
  `expected_arrival` timestamp NULL DEFAULT NULL,
  `ended_at` timestamp NULL DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'planned',
  `tracking_token` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_latitude` decimal(10,7) DEFAULT NULL,
  `last_longitude` decimal(10,7) DEFAULT NULL,
  `last_location_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `travel_mode` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `distance_km` decimal(10,2) DEFAULT NULL,
  `estimated_duration_minutes` int UNSIGNED DEFAULT NULL,
  `route_polyline` longtext COLLATE utf8mb4_unicode_ci,
  `checkin_contact_ids` json DEFAULT NULL,
  `checkin_grace_seconds` smallint UNSIGNED DEFAULT NULL,
  `checkin_reminded_at` timestamp NULL DEFAULT NULL,
  `checkin_alerted_at` timestamp NULL DEFAULT NULL,
  `checkin_delivery` json DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `trips`
--

INSERT INTO `trips` (`id`, `user_id`, `start_location`, `destination`, `start_latitude`, `start_longitude`, `destination_latitude`, `destination_longitude`, `started_at`, `expected_arrival`, `ended_at`, `status`, `tracking_token`, `last_latitude`, `last_longitude`, `last_location_at`, `created_at`, `updated_at`, `travel_mode`, `distance_km`, `estimated_duration_minutes`, `route_polyline`, `checkin_contact_ids`, `checkin_grace_seconds`, `checkin_reminded_at`, `checkin_alerted_at`, `checkin_delivery`) VALUES
(1, 5, 'Kha 224, Pragati Sarani, Dhaka 1212, Bangladesh', 'Mirpur-1, Dhaka, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-10 11:29:10', '2026-12-10 12:32:10', '2026-12-10 11:29:33', 'completed', NULL, NULL, NULL, NULL, '2026-12-10 11:29:10', '2026-12-10 11:29:33', 'bus', 13.84, 63, NULL, NULL, NULL, NULL, NULL, NULL),
(2, 9, 'মিরপুর ১০, Dhaka, Bangladesh', 'মিরপুর ১১ মেট্রোরেল স্টেশন, Dhaka, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-19 23:49:47', '2026-12-20 00:00:47', NULL, 'active', 'UmMCb8Pg5FZ0RrFlkSMRlOpcxmw1yygKfTjBDOxP', NULL, NULL, NULL, '2026-12-19 23:49:47', '2026-12-19 23:49:47', 'cng', 1.60, 6, 'kaipC_aqfP~Ey@FWLKLCRFLT@TKRSHQAMKsFfAoDv@cG|@gBZ_HtAyIvAi@LaOfCsKnB', '[]', 300, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `trip_locations`
--

CREATE TABLE `trip_locations` (
  `id` bigint UNSIGNED NOT NULL,
  `trip_id` bigint UNSIGNED NOT NULL,
  `latitude` decimal(10,7) NOT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `accuracy` decimal(8,2) DEFAULT NULL,
  `recorded_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `trip_shares`
--

CREATE TABLE `trip_shares` (
  `id` bigint UNSIGNED NOT NULL,
  `trip_id` bigint UNSIGNED NOT NULL,
  `trusted_contact_id` bigint UNSIGNED NOT NULL,
  `token_hash` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expires_at` timestamp NOT NULL,
  `accessed_at` timestamp NULL DEFAULT NULL,
  `acknowledged_at` timestamp NULL DEFAULT NULL,
  `revoked_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `trusted_contacts`
--

CREATE TABLE `trusted_contacts` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `relationship` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `priority_order` int UNSIGNED NOT NULL DEFAULT '1',
  `is_selected_for_sos` tinyint(1) NOT NULL DEFAULT '1',
  `phone_verified_at` timestamp NULL DEFAULT NULL,
  `telegram_chat_id` varchar(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telegram_linked_at` timestamp NULL DEFAULT NULL,
  `telegram_link_token_hash` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telegram_link_expires_at` timestamp NULL DEFAULT NULL,
  `push_registration_token_hash` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `push_registration_expires_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `trusted_contacts`
--

INSERT INTO `trusted_contacts` (`id`, `user_id`, `name`, `phone`, `email`, `created_at`, `updated_at`, `relationship`, `priority_order`, `is_selected_for_sos`, `phone_verified_at`, `telegram_chat_id`, `telegram_linked_at`, `telegram_link_token_hash`, `telegram_link_expires_at`, `push_registration_token_hash`, `push_registration_expires_at`) VALUES
(1, 4, 'William', '+88019853728449', 'william@gmail.com', '2026-12-09 11:48:56', '2026-12-09 11:50:51', 'friend?', 1, 0, '2026-12-09 11:50:51', NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `trusted_contact_devices`
--

CREATE TABLE `trusted_contact_devices` (
  `id` bigint UNSIGNED NOT NULL,
  `trusted_contact_id` bigint UNSIGNED NOT NULL,
  `fcm_token` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `device_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `trusted_contact_verifications`
--

CREATE TABLE `trusted_contact_verifications` (
  `id` bigint UNSIGNED NOT NULL,
  `trusted_contact_id` bigint UNSIGNED NOT NULL,
  `otp_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expires_at` timestamp NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL DEFAULT '0',
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `trusted_contact_verifications`
--

INSERT INTO `trusted_contact_verifications` (`id`, `trusted_contact_id`, `otp_hash`, `expires_at`, `attempts`, `verified_at`, `created_at`, `updated_at`) VALUES
(1, 1, '$2y$12$sJm5NfuAYQqyoULHyCS/p.iZShC0BQAG1q2.kBLKEajvobaepuacm', '2026-12-09 11:51:04', 0, '2026-12-09 11:50:51', '2026-12-09 11:49:04', '2026-12-09 11:50:51');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'commuter',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `weekly_digest_enabled` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`, `weekly_digest_enabled`) VALUES
(3, 'User Two', 'two@example.com', '01800000000', NULL, '$2y$12$xyouTWR0ySbbnphaTC0CBusPp7mynInTUVu1khB4.tu/ND7TEBtLa', 'commuter', NULL, '2026-12-05 08:06:23', '2026-12-23 12:58:43', 0),
(4, 'Moriarty', 'moriarty@gmail.com', '01789691170', NULL, '$2y$12$xyouTWR0ySbbnphaTC0CBusPp7mynInTUVu1khB4.tu/ND7TEBtLa', 'commuter', NULL, '2026-12-09 11:44:51', '2026-12-23 12:58:43', 0),
(5, 'abcd', 'abcd@gmail.com', '01967268087', NULL, '$2y$12$xyouTWR0ySbbnphaTC0CBusPp7mynInTUVu1khB4.tu/ND7TEBtLa', 'commuter', NULL, '2026-12-10 11:20:40', '2026-12-23 12:58:43', 0),
(6, 'Review Admin', 'admin@example.com', '01900000000', NULL, '$2y$12$xyouTWR0ySbbnphaTC0CBusPp7mynInTUVu1khB4.tu/ND7TEBtLa', 'admin', NULL, '2026-12-15 17:54:04', '2026-12-23 12:58:43', 0),
(7, 'Kafka Hibino', 'kafkahibino@gmail.com', '01999999999', NULL, '$2y$12$xyouTWR0ySbbnphaTC0CBusPp7mynInTUVu1khB4.tu/ND7TEBtLa', 'admin', NULL, '2026-12-15 18:05:38', '2026-12-23 12:58:43', 0),
(8, 'Hinata', 'hinata@gmail.com', '01777777777', NULL, '$2y$12$xyouTWR0ySbbnphaTC0CBusPp7mynInTUVu1khB4.tu/ND7TEBtLa', 'commuter', NULL, '2026-12-15 18:15:49', '2026-12-23 12:58:43', 0),
(9, 'Mahi', 'mahi@gmail.com', '01666666666', NULL, '$2y$12$xyouTWR0ySbbnphaTC0CBusPp7mynInTUVu1khB4.tu/ND7TEBtLa', 'commuter', NULL, '2026-12-19 10:45:54', '2026-12-23 12:58:43', 0),
(10, 'Akira', 'demo.commuter01@saferoute.test', '01890000001', NULL, '$2y$12$xyouTWR0ySbbnphaTC0CBusPp7mynInTUVu1khB4.tu/ND7TEBtLa', 'commuter', NULL, '2026-12-19 22:31:00', '2026-12-23 12:58:43', 0),
(11, 'Yuki', 'demo.commuter02@saferoute.test', '01890000002', NULL, '$2y$12$xyouTWR0ySbbnphaTC0CBusPp7mynInTUVu1khB4.tu/ND7TEBtLa', 'commuter', NULL, '2026-12-19 22:31:00', '2026-12-23 12:58:43', 0),
(12, 'Ren', 'demo.commuter03@saferoute.test', '01890000003', NULL, '$2y$12$xyouTWR0ySbbnphaTC0CBusPp7mynInTUVu1khB4.tu/ND7TEBtLa', 'commuter', NULL, '2026-12-19 22:31:00', '2026-12-23 12:58:43', 0),
(13, 'Sora', 'demo.commuter04@saferoute.test', '01890000004', NULL, '$2y$12$xyouTWR0ySbbnphaTC0CBusPp7mynInTUVu1khB4.tu/ND7TEBtLa', 'commuter', NULL, '2026-12-19 22:31:01', '2026-12-23 12:58:43', 0),
(14, 'Rei', 'demo.commuter05@saferoute.test', '01890000005', NULL, '$2y$12$xyouTWR0ySbbnphaTC0CBusPp7mynInTUVu1khB4.tu/ND7TEBtLa', 'commuter', NULL, '2026-12-19 22:31:01', '2026-12-23 12:58:43', 0),
(15, 'Aki', 'demo.commuter06@saferoute.test', '01890000006', NULL, '$2y$12$xyouTWR0ySbbnphaTC0CBusPp7mynInTUVu1khB4.tu/ND7TEBtLa', 'commuter', NULL, '2026-12-19 22:31:01', '2026-12-23 12:58:43', 0),
(16, 'Kaito', 'demo.commuter07@saferoute.test', '01890000007', NULL, '$2y$12$xyouTWR0ySbbnphaTC0CBusPp7mynInTUVu1khB4.tu/ND7TEBtLa', 'commuter', NULL, '2026-12-19 22:31:01', '2026-12-23 12:58:43', 0),
(17, 'Mika', 'demo.commuter08@saferoute.test', '01890000008', NULL, '$2y$12$xyouTWR0ySbbnphaTC0CBusPp7mynInTUVu1khB4.tu/ND7TEBtLa', 'commuter', NULL, '2026-12-19 22:31:01', '2026-12-23 12:58:43', 0),
(18, 'Rin', 'demo.commuter09@saferoute.test', '01890000009', NULL, '$2y$12$xyouTWR0ySbbnphaTC0CBusPp7mynInTUVu1khB4.tu/ND7TEBtLa', 'commuter', NULL, '2026-12-19 22:31:02', '2026-12-23 12:58:43', 0),
(20, 'Anika', 'demo.bengali01@saferoute.test', '01890000011', NULL, '$2y$12$xyouTWR0ySbbnphaTC0CBusPp7mynInTUVu1khB4.tu/ND7TEBtLa', 'commuter', NULL, '2026-12-19 22:34:25', '2026-12-23 12:58:43', 0),
(21, 'Fahim', 'demo.bengali02@saferoute.test', '01890000012', NULL, '$2y$12$xyouTWR0ySbbnphaTC0CBusPp7mynInTUVu1khB4.tu/ND7TEBtLa', 'commuter', NULL, '2026-12-19 22:34:25', '2026-12-23 12:58:43', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `activity_logs_user_id_foreign` (`user_id`);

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
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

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
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `notifications_acknowledgement_token_hash_unique` (`acknowledgement_token_hash`),
  ADD KEY `notifications_user_id_foreign` (`user_id`),
  ADD KEY `notifications_trip_id_foreign` (`trip_id`),
  ADD KEY `notifications_sos_alert_id_foreign` (`sos_alert_id`),
  ADD KEY `notifications_trusted_contact_id_foreign` (`trusted_contact_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indexes for table `report_custom_categories`
--
ALTER TABLE `report_custom_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `report_custom_categories_report_id_unique` (`report_id`);

--
-- Indexes for table `report_verifications`
--
ALTER TABLE `report_verifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `report_verifications_report_id_foreign` (`report_id`),
  ADD KEY `report_verifications_verified_by_foreign` (`verified_by`);

--
-- Indexes for table `safety_categories`
--
ALTER TABLE `safety_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `safety_categories_name_unique` (`name`);

--
-- Indexes for table `safety_consents`
--
ALTER TABLE `safety_consents`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `safety_consents_user_id_unique` (`user_id`);

--
-- Indexes for table `safety_location_pings`
--
ALTER TABLE `safety_location_pings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `safety_location_pings_recorded_at_index` (`recorded_at`),
  ADD KEY `safety_location_pings_user_id_recorded_at_index` (`user_id`,`recorded_at`);

--
-- Indexes for table `safety_notifications`
--
ALTER TABLE `safety_notifications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `safety_notifications_user_id_report_id_type_unique` (`user_id`,`report_id`,`type`),
  ADD KEY `safety_notifications_report_id_foreign` (`report_id`),
  ADD KEY `safety_notifications_user_id_read_at_index` (`user_id`,`read_at`);

--
-- Indexes for table `safety_point_events`
--
ALTER TABLE `safety_point_events`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `safety_point_events_user_id_report_id_type_unique` (`user_id`,`report_id`,`type`),
  ADD KEY `safety_point_events_report_id_foreign` (`report_id`);

--
-- Indexes for table `safety_reports`
--
ALTER TABLE `safety_reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `safety_reports_user_id_foreign` (`user_id`),
  ADD KEY `safety_reports_category_id_foreign` (`category_id`),
  ADD KEY `safety_reports_incident_date_index` (`incident_date`);

--
-- Indexes for table `safety_report_confirmations`
--
ALTER TABLE `safety_report_confirmations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `safety_report_confirmations_report_id_user_id_unique` (`report_id`,`user_id`),
  ADD KEY `safety_report_confirmations_user_id_foreign` (`user_id`);

--
-- Indexes for table `safety_top_reporter_approvals`
--
ALTER TABLE `safety_top_reporter_approvals`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `safety_top_reporter_approvals_report_id_user_id_unique` (`report_id`,`user_id`),
  ADD KEY `safety_top_reporter_approvals_user_id_foreign` (`user_id`);

--
-- Indexes for table `safety_user_profiles`
--
ALTER TABLE `safety_user_profiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `safety_user_profiles_user_id_unique` (`user_id`);

--
-- Indexes for table `safe_places`
--
ALTER TABLE `safe_places`
  ADD PRIMARY KEY (`id`),
  ADD KEY `safe_places_approved_by_foreign` (`approved_by`),
  ADD KEY `safe_places_suggested_by_index` (`suggested_by`);

--
-- Indexes for table `saved_routes`
--
ALTER TABLE `saved_routes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `saved_routes_user_id_foreign` (`user_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `sos_alerts`
--
ALTER TABLE `sos_alerts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sos_alerts_trip_id_foreign` (`trip_id`),
  ADD KEY `sos_alerts_user_id_foreign` (`user_id`);

--
-- Indexes for table `sos_preferences`
--
ALTER TABLE `sos_preferences`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sos_preferences_user_id_unique` (`user_id`);

--
-- Indexes for table `trips`
--
ALTER TABLE `trips`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `trips_tracking_token_unique` (`tracking_token`),
  ADD KEY `trips_user_id_foreign` (`user_id`);

--
-- Indexes for table `trip_locations`
--
ALTER TABLE `trip_locations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `trip_locations_trip_id_foreign` (`trip_id`);

--
-- Indexes for table `trip_shares`
--
ALTER TABLE `trip_shares`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `trip_shares_token_hash_unique` (`token_hash`),
  ADD KEY `trip_shares_trip_id_foreign` (`trip_id`),
  ADD KEY `trip_shares_trusted_contact_id_foreign` (`trusted_contact_id`);

--
-- Indexes for table `trusted_contacts`
--
ALTER TABLE `trusted_contacts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `trusted_contacts_push_registration_token_hash_unique` (`push_registration_token_hash`),
  ADD KEY `trusted_contacts_user_id_foreign` (`user_id`),
  ADD KEY `trusted_contacts_telegram_link_token_hash_index` (`telegram_link_token_hash`);

--
-- Indexes for table `trusted_contact_devices`
--
ALTER TABLE `trusted_contact_devices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `trusted_contact_devices_fcm_token_unique` (`fcm_token`),
  ADD KEY `trusted_contact_devices_trusted_contact_id_foreign` (`trusted_contact_id`);

--
-- Indexes for table `trusted_contact_verifications`
--
ALTER TABLE `trusted_contact_verifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `trusted_contact_verifications_trusted_contact_id_foreign` (`trusted_contact_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_phone_unique` (`phone`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `report_custom_categories`
--
ALTER TABLE `report_custom_categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `report_verifications`
--
ALTER TABLE `report_verifications`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `safety_categories`
--
ALTER TABLE `safety_categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `safety_consents`
--
ALTER TABLE `safety_consents`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `safety_location_pings`
--
ALTER TABLE `safety_location_pings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `safety_notifications`
--
ALTER TABLE `safety_notifications`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `safety_point_events`
--
ALTER TABLE `safety_point_events`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `safety_reports`
--
ALTER TABLE `safety_reports`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `safety_report_confirmations`
--
ALTER TABLE `safety_report_confirmations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `safety_top_reporter_approvals`
--
ALTER TABLE `safety_top_reporter_approvals`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `safety_user_profiles`
--
ALTER TABLE `safety_user_profiles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `safe_places`
--
ALTER TABLE `safe_places`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `saved_routes`
--
ALTER TABLE `saved_routes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sos_alerts`
--
ALTER TABLE `sos_alerts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sos_preferences`
--
ALTER TABLE `sos_preferences`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `trips`
--
ALTER TABLE `trips`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `trip_locations`
--
ALTER TABLE `trip_locations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `trip_shares`
--
ALTER TABLE `trip_shares`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `trusted_contacts`
--
ALTER TABLE `trusted_contacts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `trusted_contact_devices`
--
ALTER TABLE `trusted_contact_devices`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `trusted_contact_verifications`
--
ALTER TABLE `trusted_contact_verifications`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_sos_alert_id_foreign` FOREIGN KEY (`sos_alert_id`) REFERENCES `sos_alerts` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `notifications_trip_id_foreign` FOREIGN KEY (`trip_id`) REFERENCES `trips` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `notifications_trusted_contact_id_foreign` FOREIGN KEY (`trusted_contact_id`) REFERENCES `trusted_contacts` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `report_custom_categories`
--
ALTER TABLE `report_custom_categories`
  ADD CONSTRAINT `report_custom_categories_report_id_foreign` FOREIGN KEY (`report_id`) REFERENCES `safety_reports` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `report_verifications`
--
ALTER TABLE `report_verifications`
  ADD CONSTRAINT `report_verifications_report_id_foreign` FOREIGN KEY (`report_id`) REFERENCES `safety_reports` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `report_verifications_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `safety_consents`
--
ALTER TABLE `safety_consents`
  ADD CONSTRAINT `safety_consents_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `safety_location_pings`
--
ALTER TABLE `safety_location_pings`
  ADD CONSTRAINT `safety_location_pings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `safety_notifications`
--
ALTER TABLE `safety_notifications`
  ADD CONSTRAINT `safety_notifications_report_id_foreign` FOREIGN KEY (`report_id`) REFERENCES `safety_reports` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `safety_notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `safety_point_events`
--
ALTER TABLE `safety_point_events`
  ADD CONSTRAINT `safety_point_events_report_id_foreign` FOREIGN KEY (`report_id`) REFERENCES `safety_reports` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `safety_point_events_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `safety_reports`
--
ALTER TABLE `safety_reports`
  ADD CONSTRAINT `safety_reports_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `safety_categories` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `safety_reports_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `safety_report_confirmations`
--
ALTER TABLE `safety_report_confirmations`
  ADD CONSTRAINT `safety_report_confirmations_report_id_foreign` FOREIGN KEY (`report_id`) REFERENCES `safety_reports` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `safety_report_confirmations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `safety_top_reporter_approvals`
--
ALTER TABLE `safety_top_reporter_approvals`
  ADD CONSTRAINT `safety_top_reporter_approvals_report_id_foreign` FOREIGN KEY (`report_id`) REFERENCES `safety_reports` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `safety_top_reporter_approvals_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `safety_user_profiles`
--
ALTER TABLE `safety_user_profiles`
  ADD CONSTRAINT `safety_user_profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `safe_places`
--
ALTER TABLE `safe_places`
  ADD CONSTRAINT `safe_places_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `saved_routes`
--
ALTER TABLE `saved_routes`
  ADD CONSTRAINT `saved_routes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sos_alerts`
--
ALTER TABLE `sos_alerts`
  ADD CONSTRAINT `sos_alerts_trip_id_foreign` FOREIGN KEY (`trip_id`) REFERENCES `trips` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `sos_alerts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sos_preferences`
--
ALTER TABLE `sos_preferences`
  ADD CONSTRAINT `sos_preferences_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `trips`
--
ALTER TABLE `trips`
  ADD CONSTRAINT `trips_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `trip_locations`
--
ALTER TABLE `trip_locations`
  ADD CONSTRAINT `trip_locations_trip_id_foreign` FOREIGN KEY (`trip_id`) REFERENCES `trips` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `trip_shares`
--
ALTER TABLE `trip_shares`
  ADD CONSTRAINT `trip_shares_trip_id_foreign` FOREIGN KEY (`trip_id`) REFERENCES `trips` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `trip_shares_trusted_contact_id_foreign` FOREIGN KEY (`trusted_contact_id`) REFERENCES `trusted_contacts` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `trusted_contacts`
--
ALTER TABLE `trusted_contacts`
  ADD CONSTRAINT `trusted_contacts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `trusted_contact_devices`
--
ALTER TABLE `trusted_contact_devices`
  ADD CONSTRAINT `trusted_contact_devices_trusted_contact_id_foreign` FOREIGN KEY (`trusted_contact_id`) REFERENCES `trusted_contacts` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `trusted_contact_verifications`
--
ALTER TABLE `trusted_contact_verifications`
  ADD CONSTRAINT `trusted_contact_verifications_trusted_contact_id_foreign` FOREIGN KEY (`trusted_contact_id`) REFERENCES `trusted_contacts` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
