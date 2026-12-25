-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 25, 2026 at 08:45 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `safe_route`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `ip_address`, `created_at`, `updated_at`) VALUES
(1, 1, 'risk_summary', 'Risk summary for Gulshan (0 verified reports)', '127.0.0.1', '2026-12-24 13:18:43', '2026-12-24 13:18:43'),
(2, 1, 'risk_summary', 'Risk summary for Gulshan (0 verified reports)', '127.0.0.1', '2026-12-24 13:18:44', '2026-12-24 13:18:44'),
(3, 1, 'risk_summary', 'Risk summary for Gulshan (0 verified reports)', '127.0.0.1', '2026-12-24 13:18:48', '2026-12-24 13:18:48'),
(4, 1, 'risk_summary', 'Risk summary for Gulshan (0 verified reports)', '127.0.0.1', '2026-12-24 13:18:49', '2026-12-24 13:18:49');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('saferoute-cache-356a192b7913b04c54574d18c28d46e6395428ab', 'i:5;', 1798139972),
('saferoute-cache-356a192b7913b04c54574d18c28d46e6395428ab:timer', 'i:1798139972;', 1798139972);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) UNSIGNED NOT NULL,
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
(4, '2026_12_03_192513_add_role_and_phone_to_users_table', 2),
(5, '2026_12_03_202635_create_trusted_contacts_table', 3),
(6, '2026_12_03_202821_create_trips_table', 4),
(7, '2026_12_03_202912_create_trip_locations_table', 5),
(8, '2026_12_03_203006_create_trip_shares_table', 6),
(9, '2026_12_03_203050_create_sos_alerts_table', 7),
(10, '2026_12_03_203130_create_notifications_table', 8),
(11, '2026_12_03_203309_create_safety_categories_table', 9),
(12, '2026_12_03_203410_create_safety_reports_table', 10),
(13, '2026_12_03_203519_create_safe_places_table', 11),
(14, '2026_12_03_203610_create_report_verifications_table', 12),
(15, '2026_12_03_203732_create_activity_logs_table', 13),
(16, '2026_12_05_143701_add_sos_fields_to_trusted_contacts_table', 14),
(17, '2026_12_05_143734_create_sos_preferences_table', 14),
(18, '2026_12_05_143740_create_trusted_contact_verifications_table', 14),
(19, '2026_12_05_144759_create_personal_access_tokens_table', 15),
(20, '2026_12_05_163001_add_alert_type_to_sos_alerts_table', 16),
(21, '2026_12_05_163112_add_acknowledged_at_to_notifications_table', 17),
(22, '2026_12_04_110317_add_route_details_to_trips_table', 18),
(23, '2026_12_04_110318_create_saved_routes_table', 18),
(24, '2026_12_07_120000_add_incident_details_to_safety_reports_table', 19),
(25, '2026_12_11_132415_add_acknowledgement_fields_to_notifications_table', 20),
(26, '2026_12_15_040215_create_trusted_contact_devices_table', 21),
(27, '2026_12_15_042950_add_push_registration_fields_to_trusted_contacts_table', 22),
(28, '2026_12_15_052023_add_telegram_to_trusted_contacts_table', 23),
(29, '2026_12_15_190309_add_escalation_to_sos_alerts', 24),
(30, '2026_12_16_064331_add_tracking_to_trips_table', 24),
(31, '2026_12_16_230000_add_route_polyline_to_trips_table', 25),
(32, '2026_12_17_120000_add_checkin_fields_to_trips_table', 25),
(33, '2026_12_12_180000_add_suggestion_details_to_safe_places_table', 26),
(34, '2026_12_19_150000_add_weekly_digest_enabled_to_users_table', 26);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `trip_id` bigint(20) UNSIGNED DEFAULT NULL,
  `sos_alert_id` bigint(20) UNSIGNED DEFAULT NULL,
  `trusted_contact_id` bigint(20) UNSIGNED DEFAULT NULL,
  `type` varchar(255) NOT NULL,
  `recipient` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `resend_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `last_resent_at` timestamp NULL DEFAULT NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `acknowledged_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `acknowledgement_token_hash` varchar(255) DEFAULT NULL,
  `acknowledgement_response` varchar(255) DEFAULT NULL,
  `handed_off_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `trip_id`, `sos_alert_id`, `trusted_contact_id`, `type`, `recipient`, `message`, `status`, `resend_count`, `last_resent_at`, `sent_at`, `acknowledged_at`, `created_at`, `updated_at`, `acknowledgement_token_hash`, `acknowledgement_response`, `handed_off_at`) VALUES
(2, 13, NULL, NULL, NULL, 'messenger', 'Recipient not confirmed (native sharing)', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', 'pending', 0, NULL, NULL, NULL, '2026-12-09 07:19:27', '2026-12-09 07:19:27', NULL, NULL, NULL),
(3, 13, NULL, NULL, NULL, 'messenger', 'Recipient not confirmed (native sharing)', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', 'pending', 0, NULL, NULL, NULL, '2026-12-09 08:41:30', '2026-12-09 08:41:30', NULL, NULL, NULL),
(4, 13, NULL, NULL, 10, 'whatsapp', '+8801711731579', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', 'pending', 0, NULL, NULL, NULL, '2026-12-09 08:42:15', '2026-12-09 08:42:15', NULL, NULL, NULL),
(5, 13, NULL, NULL, NULL, 'messenger', 'Recipient not confirmed (native sharing)', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', 'pending', 0, NULL, NULL, NULL, '2026-12-09 08:46:29', '2026-12-09 08:46:29', NULL, NULL, NULL),
(43, 13, NULL, 36, 10, 'whatsapp', '+8801711731579', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nPlease confirm that you received this SOS alert:\nhttp://127.0.0.1:8000/acknowledge/2fe74387dd6e549fe4dc8bd12cafd02df25e60ff620ba722daa99e2e9e8a4678', 'pending', 1, '2026-12-16 01:04:17', NULL, '2026-12-16 01:04:51', '2026-12-12 11:27:53', '2026-12-16 01:04:51', '6e946731e396b608e1b7242142be53df16565447e4abe7eac8a3baff240fe07b', 'received', NULL),
(44, 13, NULL, 37, 10, 'whatsapp', '+8801711731579', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.786768761748,90.387467932225\n\nPlease confirm that you received this SOS alert:\nhttp://127.0.0.1:8000/acknowledge/c59260a158ca2dcf09f34f60f180a6479986f835fc36158b37640eba79866fc9', 'pending', 0, NULL, NULL, '2026-12-12 11:43:58', '2026-12-12 11:29:09', '2026-12-12 11:43:58', 'f31603f1afec383fcf610e69e80ef529e80bfb363d98c0d8ae6283269dfe2874', 'responding', NULL),
(45, 1, NULL, 38, 16, 'whatsapp', '+8801611101725', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nPlease confirm that you received this SOS alert:\nhttp://127.0.0.1:8000/acknowledge/df01da7db93deefc4a4dfe0680a2fb1c28b648c9ea6f314188117936dca81daa', 'pending', 2, '2026-12-16 01:07:29', NULL, NULL, '2026-12-12 11:39:59', '2026-12-16 01:07:29', '6b056a96b405044d6d89130494a7503003cc2aacb200bb4f43667530fa56bce8', NULL, NULL),
(46, 1, NULL, 39, 16, 'whatsapp', '+8801611101725', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.786825888485,90.387479324132\n\nPlease confirm that you received this SOS alert:\nhttp://127.0.0.1:8000/acknowledge/9487169e7e9bb999878a659c812a9746f37e8c639c50235642fcf6af318ef446', 'pending', 2, '2026-12-16 01:07:34', NULL, NULL, '2026-12-12 11:40:25', '2026-12-16 01:07:34', '84b6a0a96ff30e6696bfd83165b261716a1e966728c31c82f98c82829d4763a0', NULL, NULL),
(47, 1, 7, 40, 16, 'sms', '+8801611101725', 'Missed check-in alert: A trip has passed its expected arrival time.', 'pending', 0, NULL, NULL, NULL, '2026-12-12 12:28:00', '2026-12-12 12:28:00', NULL, NULL, NULL),
(48, 13, NULL, 41, 10, 'whatsapp', '+8801711731579', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nPlease confirm that you received this SOS alert:\nhttp://127.0.0.1:8000/acknowledge/87faa780d1dc61703ed0b05ec040c7ec5b5a3afcb4ae1e89219f0facc701ddc9', 'pending', 1, '2026-12-16 01:04:18', NULL, '2026-12-16 01:04:46', '2026-12-12 23:46:13', '2026-12-16 01:04:46', '56a1a4715316d3d95035e35984d7585652badb2880308ece60ec3f959a7d0afa', 'received', NULL),
(49, 1, NULL, 42, 18, 'telegram', '+8801884959230', '🚨 SOS ALERT from Nusrat Jahan\n\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nSent 15 Dec 2026, 5:50 PM via SafeRoute', 'sent', 2, '2026-12-16 01:07:36', '2026-12-15 11:50:34', NULL, '2026-12-15 11:50:28', '2026-12-16 01:07:36', 'a65c862636390d39f40feb35a2508ad36a068b5b842b3686a3c44cd7ab33dbe2', NULL, NULL),
(50, 1, NULL, 43, 18, 'telegram', '+8801884959230', '🚨 SOS ALERT from Nusrat Jahan\n\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nSent 15 Dec 2026, 5:50 PM via SafeRoute', 'sent', 2, '2026-12-16 01:07:38', '2026-12-15 11:50:48', NULL, '2026-12-15 11:50:47', '2026-12-16 01:07:38', '1d95cabe8a02c25a425af8153c44f0d210550fdf36e4950e4679f1f75a8f3194', NULL, NULL),
(51, 1, NULL, 44, 18, 'whatsapp', '+8801884959230', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nPlease confirm that you received this SOS alert:\nhttp://127.0.0.1:8000/acknowledge/adba28e10dc854415619a4634efcc2f317730a5f5d2c920358a12d0413dbf727', 'pending', 2, '2026-12-16 01:07:39', NULL, NULL, '2026-12-15 11:54:16', '2026-12-16 01:07:39', '11617e30af26bd7f756491405177c161bef53003a587d4cbb542eff688738e40', NULL, NULL),
(53, 13, NULL, 46, 10, 'telegram', '+8801711731579', '🚨 SOS ALERT from Sabbir Ahmed\n\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nSent 15 Dec 2026, 6:07 PM via SafeRoute', 'sent', 0, NULL, '2026-12-15 12:07:56', '2026-12-15 12:09:28', '2026-12-15 12:07:54', '2026-12-15 12:09:28', '6de678a3f69eaeefb65d17383f815b4b20821889dfd480200aebb68cc8cd6135', 'unable_to_help', NULL),
(54, 13, NULL, 47, 10, 'whatsapp', '+8801711731579', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nPlease confirm that you received this SOS alert:\nhttp://127.0.0.1:8000/acknowledge/9befabd1cc5ef06b850cf05d626888035c37984c813f3e651066d2e616a95e7b', 'pending', 0, NULL, NULL, '2026-12-15 12:09:20', '2026-12-15 12:08:12', '2026-12-15 12:09:20', '4f22d36bf346416f4e7186c7d8430e7d6efa1e5f18424b225160131e5a894dae', 'unable_to_help', NULL),
(55, 13, NULL, 48, 10, 'telegram', '+8801711731579', '🚨 SOS ALERT from Sabbir Ahmed\n\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nSent 15 Dec 2026, 6:10 PM via SafeRoute', 'sent', 0, NULL, '2026-12-15 12:10:27', '2026-12-15 12:11:26', '2026-12-15 12:10:25', '2026-12-15 12:11:26', '2065284fdea1e57bcb3db0138e6983884137318cd363050ab523e9eb240c069a', 'responding', NULL),
(56, 13, NULL, 49, 10, 'whatsapp', '+8801711731579', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nPlease confirm that you received this SOS alert:\nhttp://127.0.0.1:8000/acknowledge/db5d1c49328d2c0e3f03802a2be552aaa114a663e195d689fee0e117bb2d4dbd', 'pending', 0, NULL, NULL, '2026-12-15 12:11:30', '2026-12-15 12:10:32', '2026-12-15 12:11:30', '909c97524af0d4b07fa5801f0927346439c90527b9004399e1d96598f157f49b', 'received', NULL),
(57, 24, NULL, 50, 5, 'sms', '+8801712345678', 'SOS ALERT from Test User (SafeRoute)\nEmergency! I need help. Please check my location and contact me immediately.\nLast known location: unavailable\nTime: 15 Dec 2026, 6:55 PM', 'pending', 2, '2026-12-16 01:07:40', NULL, NULL, '2026-12-15 12:55:35', '2026-12-16 01:07:40', '9597be978a758827eee426a171f7038f37b9e13ef202c02d5cffb1432aa18486', NULL, NULL),
(58, 24, NULL, 51, 5, 'sms', '+8801712345678', 'SOS ALERT from Test User (SafeRoute)\nEmergency! I need help. Please check my location and contact me immediately.\nLast known location: unavailable\nTime: 15 Dec 2026, 7:12 PM\nTap to respond: http://127.0.0.1:1675/api/acknowledge/bd7616b9f5e23fe2e6a53782c8fab917348e93387a7bb1320b6184cda47a5043', 'pending', 2, '2026-12-16 01:07:40', NULL, NULL, '2026-12-15 13:12:39', '2026-12-16 01:07:40', '26c1693b211700b7c0adff649198f35cec92506eb1602e351ef6423b3970503e', NULL, NULL),
(82, 13, NULL, 36, 11, 'sms', '+8801822222766', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\nTap to respond: http://127.0.0.1:8000/respond/87b4b20e0da0c4b92f8f6dedc7adeaac17b84e1b336c4ab58549d77c35bd2716', 'pending', 0, NULL, NULL, NULL, '2026-12-16 01:04:18', '2026-12-16 01:04:18', '2a9ead7b38feb9835aee704693b6fac2f93fe070bc0c00e7d0d508d7e952a340', NULL, NULL),
(83, 1, NULL, 38, 12, 'sms', '+16505553438', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\nTap to respond: http://127.0.0.1:8000/respond/d6833584ece002a0489a10440b0ec1c848f2ec7cd80d67e81b601803feb20020', 'pending', 1, '2026-12-16 01:07:29', NULL, NULL, '2026-12-16 01:04:18', '2026-12-16 01:07:29', '506921a4d8ec3e41db5f37743bd42199f88e7d89918b4ed98d9c788371515852', NULL, NULL),
(84, 1, NULL, 39, 12, 'sms', '+16505553438', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.786825888485,90.387479324132\nTap to respond: http://127.0.0.1:8000/respond/28556aee5e8e952b7f16009b7f4da64137a926abf8ee54d79f69bbe955693e91', 'pending', 1, '2026-12-16 01:07:34', NULL, NULL, '2026-12-16 01:04:18', '2026-12-16 01:07:34', '4e0b040f6026fe3f7a6c6ac7bd017503a5a9739bedffee57e01d1b1285249203', NULL, NULL),
(85, 13, NULL, 41, 11, 'sms', '+8801822222766', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\nTap to respond: http://127.0.0.1:8000/respond/d2e536126f05873e7c024f58d793110ea942b83f84e0e769c83824c16ebe4481', 'pending', 0, NULL, NULL, NULL, '2026-12-16 01:04:21', '2026-12-16 01:04:21', 'e5211d701b1f34211773e41e7707d4babb4873741d4f8c867936bc4ecf86a54a', NULL, NULL),
(86, 1, NULL, 42, 12, 'sms', '+16505553438', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\nTap to respond: http://127.0.0.1:8000/respond/fc0915e74e9e4a625c1dae2a44b205a4a402631c4c787b142206953742acaf5b', 'pending', 1, '2026-12-16 01:07:38', NULL, NULL, '2026-12-16 01:04:22', '2026-12-16 01:07:38', '8c7ab39f72f202e710168872b4a5829ca90af8ad4f886a81c30eafbf0a5e74d7', NULL, NULL),
(87, 1, NULL, 43, 12, 'sms', '+16505553438', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\nTap to respond: http://127.0.0.1:8000/respond/d729139195e11ed4f95366e54aa1847d742f127a3ef22316b7c3361c390730be', 'pending', 1, '2026-12-16 01:07:39', NULL, NULL, '2026-12-16 01:04:24', '2026-12-16 01:07:39', '160930d954c7a2eec5f314737a3d04c696da06db976d599b52c1a7f53d84e8cf', NULL, NULL),
(88, 1, NULL, 44, 12, 'sms', '+16505553438', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\nTap to respond: http://127.0.0.1:8000/respond/8cb12844d233d92b41884e2836f78aa688f3c8acc8ff1f7e8f36308a2f98baa9', 'pending', 1, '2026-12-16 01:07:40', NULL, NULL, '2026-12-16 01:04:25', '2026-12-16 01:07:40', '57d9e30456d50ee74dd0377fd17be989b1eca701dc950c5a0a6f4a6cb6ee8004', NULL, NULL),
(110, 1, NULL, 38, 18, 'sms', '+8801884959230', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\nTap to respond: http://127.0.0.1:8000/respond/b9feffe4675043924b78dc1d25274f4ef4cf497f67deff6263f0bdd344d96d96', 'pending', 0, NULL, NULL, NULL, '2026-12-16 01:07:29', '2026-12-16 01:07:29', 'f7dd30d459c5c1d8aa92211241e5300607f5f0fcdfedbbcb05c3c5eeb3fb4d4f', NULL, NULL),
(111, 1, NULL, 39, 18, 'sms', '+8801884959230', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.786825888485,90.387479324132\nTap to respond: http://127.0.0.1:8000/respond/6ed825a2e41f363192aefcb57c602bc6d833cdbe0d7bbf704d49a78d75ab9382', 'pending', 0, NULL, NULL, NULL, '2026-12-16 01:07:34', '2026-12-16 01:07:34', '871a8ccc49b4087aabd246d287729cae65e371ab026ce64ff0faa088806be1ee', NULL, NULL),
(112, 1, NULL, 42, 16, 'sms', '+8801611101725', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\nTap to respond: http://127.0.0.1:8000/respond/2f3670ac53ad2f65a779de695f34179743bd024886ff3e3368fde6c9001effcc', 'pending', 0, NULL, NULL, NULL, '2026-12-16 01:07:38', '2026-12-16 01:07:38', '678c3f3fe0dff1682418e79207e8c65bf0cd6b2d43c56b744627bac385065cc3', NULL, NULL),
(113, 1, NULL, 43, 16, 'sms', '+8801611101725', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\nTap to respond: http://127.0.0.1:8000/respond/a677384b2f8ded29d55c019a9f029a175bf8984c9fa119bf3b7d2ca3ed144ec0', 'pending', 0, NULL, NULL, NULL, '2026-12-16 01:07:39', '2026-12-16 01:07:39', 'd960db31279af50b4d683ca39e3a4f0e83f99f0228994befd1ea8fe2952a8282', NULL, NULL),
(114, 1, NULL, 44, 16, 'sms', '+8801611101725', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\nTap to respond: http://127.0.0.1:8000/respond/78f35e28ba3bbd85a179573860b1d8a5ea768341f3e2e137d6f2f44b57266014', 'pending', 0, NULL, NULL, NULL, '2026-12-16 01:07:40', '2026-12-16 01:07:40', '79772e90c82894b58723c842c0d45061a265f1bb56700b65116e634eae8b53eb', NULL, NULL),
(116, 1, 7, 52, 18, 'whatsapp', '+8801884959230', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786801199936,90.387527513687\n\nLive tracking:\nhttp://127.0.0.1:8000/track/vbY1np1YIpu6NTBImnaSP7x1ut2oWg95NcIKBfPU\n\nPlease confirm that you received this SOS alert:\nhttp://127.0.0.1:8000/acknowledge/761e1fb081cb99356d43385b6d59881a8428ceba235999a844f8bf165249dbac', 'pending', 0, NULL, NULL, NULL, '2026-12-16 01:12:23', '2026-12-16 01:12:23', '48d50b0d652f23381762a3a8fadf829dc0db2dcee87fffbe6136e0e3f80ed432', NULL, NULL),
(117, 1, 7, 53, 18, 'telegram', '+8801884959230', '🚨 SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786814567264,90.387538446178\n\nLive tracking:\nhttp://127.0.0.1:8000/track/vbY1np1YIpu6NTBImnaSP7x1ut2oWg95NcIKBfPU\n\nSent 16 Dec 2026, 9:42 AM via SafeRoute', 'sent', 0, NULL, '2026-12-16 03:42:47', '2026-12-16 03:44:04', '2026-12-16 03:42:45', '2026-12-16 03:44:04', '32c00a3064bd400a666ea675e8cdee6ec8766a989ece72f55dc570e0351d8bb9', 'on_my_way', NULL),
(118, 13, NULL, 54, 20, 'whatsapp', '+8801884959230', 'SOS ALERT from Sabbir Ahmed:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786746175673,90.387548562684\n\nPlease confirm that you received this SOS alert:\nhttp://127.0.0.1:8000/respond/bcb1ab912882859aeda2267e11ac48865af845c92a03f61d29fa505a1014003d', 'pending', 3, '2026-12-16 04:17:01', NULL, NULL, '2026-12-16 04:08:15', '2026-12-16 04:17:01', 'de894aa91678123654b7ac408d7645523ef8164ee135e6b2a79422cb40c1e4e7', NULL, NULL),
(119, 13, NULL, 55, 20, 'telegram', '+8801884959230', '🚨 SOS ALERT from Sabbir Ahmed:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786848798642,90.387539553823\n\nSent 16 Dec 2026, 10:09 AM via SafeRoute', 'sent', 2, '2026-12-16 04:14:06', '2026-12-16 04:09:22', '2026-12-16 04:16:30', '2026-12-16 04:09:15', '2026-12-16 04:16:30', 'abbc313eeab88f3b08435e082e3f106a7cb002ff725f2b14f3f26632cc51e214', 'on_my_way', NULL),
(120, 13, NULL, 54, 10, 'sms', '+8801711731579', 'SOS ALERT from Sabbir Ahmed:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786746175673,90.387548562684\nTap to respond: http://127.0.0.1:8000/respond/0573c12f95ec4af9b6e0372420c9f6e5763550caec33976258b04f61832373d2', 'pending', 2, '2026-12-16 04:17:03', NULL, NULL, '2026-12-16 04:11:04', '2026-12-16 04:17:03', '784188b346edababc53a60a135ce127cf127fd2e5dfae2c187be2c894c737428', NULL, NULL),
(121, 13, NULL, 55, 10, 'sms', '+8801711731579', 'SOS ALERT from Sabbir Ahmed:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786848798642,90.387539553823\nTap to respond: http://127.0.0.1:8000/respond/9c50116446ce5f3de9594dd84124dae485dc3ab621ddb8bdc9b26638b6a9f1a4', 'pending', 1, '2026-12-16 04:14:08', NULL, NULL, '2026-12-16 04:12:03', '2026-12-16 04:14:08', '89c2ad69f4041fdc4a2579c78ca17d474c89ba032e56ac7136576ddf94aba6cf', NULL, NULL),
(122, 13, NULL, 54, 11, 'sms', '+8801822222766', 'SOS ALERT from Sabbir Ahmed:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786746175673,90.387548562684\nTap to respond: http://127.0.0.1:8000/respond/617cbda8729b17c9c017bfd7bdebd5f8c66dd83cc31000fc5ede489334c81555', 'pending', 1, '2026-12-16 04:17:05', NULL, NULL, '2026-12-16 04:14:06', '2026-12-16 04:17:05', '9fb8912754829cf120bf413ab31a1c3198c77f09928ecb8e88bdbdde8e6a49e8', NULL, NULL),
(123, 13, NULL, 55, 11, 'sms', '+8801822222766', 'SOS ALERT from Sabbir Ahmed:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786848798642,90.387539553823\nTap to respond: http://127.0.0.1:8000/respond/da8d0078c7e0af922fa494ed8e94cfefd3045edceeccabb85fa7b3d27b5eca44', 'pending', 0, NULL, NULL, NULL, '2026-12-16 04:14:09', '2026-12-16 04:14:09', '6340e9fb000880cd9adc7ad7447780ae3759288a315c9dd0e216654383a6ab00', NULL, NULL),
(124, 13, NULL, 54, 17, 'sms', '+8801611101725', 'SOS ALERT from Sabbir Ahmed:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786746175673,90.387548562684\nTap to respond: http://127.0.0.1:8000/respond/c990d81999c89ca66ab01e6027788bfabcedf89896447a5acc11f28518abd0e3', 'pending', 0, NULL, NULL, NULL, '2026-12-16 04:17:05', '2026-12-16 04:17:05', 'ca3c1a78b2f68253299deff576471dc98d5f6ebe1f979c44bdf92f8c36d478bf', NULL, NULL),
(125, 1, 8, 56, 18, 'whatsapp', '+8801884959230', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786801805377,90.387538511186\n\nLive tracking:\nhttp://127.0.0.1:8000/track/LgWAgumasgxKMLJmUgo1nagBW8NCVSxm5gj1e8Q7\n\nPlease confirm that you received this SOS alert:\nhttp://127.0.0.1:8000/respond/895a51e526c87e2a392acf0fe678b319bf24c9b1eb3fe865b37fb1cea23d530a', 'pending', 1, '2026-12-16 04:21:01', NULL, NULL, '2026-12-16 04:18:30', '2026-12-16 04:21:01', '61f51f18fd8d1af044f2fe18d62f4a96b20135b2e4199c4d6acac45c119d0c0f', NULL, NULL),
(126, 1, 8, 56, 12, 'sms', '+16505553438', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786801805377,90.387538511186\n\nLive tracking:\nhttp://127.0.0.1:8000/track/LgWAgumasgxKMLJmUgo1nagBW8NCVSxm5gj1e8Q7\nTap to respond: http://127.0.0.1:8000/respond/df7b99791e1f2adcbd8106fb5ab55fdc96a8d77ebf60f8ce6252f2221b2ff031', 'pending', 0, NULL, NULL, NULL, '2026-12-16 04:21:02', '2026-12-16 04:21:02', 'ced6b0af15b2c3361450bf46ed43274033bf79e13beea7f551b0b95ee71dfe38', NULL, NULL),
(127, 1, 9, 57, 18, 'whatsapp', '+8801884959230', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786766039034,90.38752321724\n\nLive tracking:\nhttp://127.0.0.1:8000/track/8hnBjkyMFtPcGcNNaro0nviZok2yqkO1sNVTyfCk\n\nPlease confirm that you received this SOS alert:\nhttp://127.0.0.1:8000/respond/b392b2c93e55ffe3d081ba13e60286d83800114c3a1346f2c4271e4ad1f29a6c', 'pending', 0, NULL, NULL, NULL, '2026-12-16 04:22:05', '2026-12-16 04:22:05', '0326bca7d590e9c1b0e160ec2bb4c01e0a1eb3016d92bc43379830e47936c510', NULL, NULL),
(128, 1, 9, 58, 18, 'whatsapp', '+8801884959230', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786778077324,90.387561232423\n\nLive tracking:\nhttps://airplane-application-distinguished-advice.trycloudflare.com/track/8hnBjkyMFtPcGcNNaro0nviZok2yqkO1sNVTyfCk\n\nPlease confirm that you received this SOS alert:\nhttps://airplane-application-distinguished-advice.trycloudflare.com/respond/5b9c187f999fa9e6bd805c06ee9b4b8e937b5285ac2e62827f35d065f1d095de', 'pending', 3, '2026-12-16 04:32:00', NULL, NULL, '2026-12-16 04:23:55', '2026-12-16 04:32:00', 'a0ebd90344208f269d7f4cc770f05ff31857f1d24bf2855cef6cbcf25e097deb', NULL, NULL),
(129, 1, 9, 59, 18, 'whatsapp', '+8801884959230', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786782316932,90.387540839713\n\nLive tracking:\nhttps://airplane-application-distinguished-advice.trycloudflare.com/track/8hnBjkyMFtPcGcNNaro0nviZok2yqkO1sNVTyfCk\n\nPlease confirm that you received this SOS alert:\nhttps://airplane-application-distinguished-advice.trycloudflare.com/respond/72dbabe366d076ab7c0217171d688d92a91b855390743b0311a37bdaf0b871d4', 'pending', 3, '2026-12-16 04:32:04', NULL, NULL, '2026-12-16 04:24:43', '2026-12-16 04:32:04', '4208c620b18cf930b51d5dce7fec3819d7e551a07d7050de7a3bc8fc1ec643b3', NULL, NULL),
(130, 1, 9, 58, 12, 'sms', '+16505553438', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786778077324,90.387561232423\n\nLive tracking:\nhttps://airplane-application-distinguished-advice.trycloudflare.com/track/8hnBjkyMFtPcGcNNaro0nviZok2yqkO1sNVTyfCk\nTap to respond: https://airplane-application-distinguished-advice.trycloudflare.com/respond/a18a778d0d63961d60db1e7ccf39d56d51b6b74cb5fe1819013229992b96bc68', 'pending', 2, '2026-12-16 04:32:04', NULL, NULL, '2026-12-16 04:26:08', '2026-12-16 04:32:04', 'bcfc57c26cea281c9cfc9bd59357271ede0d0520ae66d3674cd2c705bd6b3914', NULL, NULL),
(131, 1, 9, 59, 12, 'sms', '+16505553438', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786782316932,90.387540839713\n\nLive tracking:\nhttps://airplane-application-distinguished-advice.trycloudflare.com/track/8hnBjkyMFtPcGcNNaro0nviZok2yqkO1sNVTyfCk\nTap to respond: https://airplane-application-distinguished-advice.trycloudflare.com/respond/7104b8607a78122756ca562c7e88356787396e8a3702d9a988aa73d6e25c395d', 'pending', 2, '2026-12-16 04:32:09', NULL, NULL, '2026-12-16 04:27:03', '2026-12-16 04:32:09', 'fc697a66993e8576db1a1ab1d38053c01fb73888edb0d54a3cc1077e1cda200c', NULL, NULL),
(132, 1, 9, 58, 16, 'sms', '+8801611101725', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786778077324,90.387561232423\n\nLive tracking:\nhttps://airplane-application-distinguished-advice.trycloudflare.com/track/8hnBjkyMFtPcGcNNaro0nviZok2yqkO1sNVTyfCk\nTap to respond: https://airplane-application-distinguished-advice.trycloudflare.com/respond/fd15422f56fd1f5f7d601094dde93951d83e0178aef5504141a9714558416ad8', 'pending', 1, '2026-12-16 04:32:04', NULL, NULL, '2026-12-16 04:29:07', '2026-12-16 04:32:04', '5e24b42ea97b183da564adc5ea6b8879dcb7c236347cba3397e4c01dfad580ec', NULL, NULL),
(133, 1, 9, 59, 16, 'sms', '+8801611101725', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786782316932,90.387540839713\n\nLive tracking:\nhttps://airplane-application-distinguished-advice.trycloudflare.com/track/8hnBjkyMFtPcGcNNaro0nviZok2yqkO1sNVTyfCk\nTap to respond: https://airplane-application-distinguished-advice.trycloudflare.com/respond/e02cb12cff3b19e1f5b2e33c52797370b250c5e88159242da4489b8192751416', 'pending', 1, '2026-12-16 04:32:09', NULL, NULL, '2026-12-16 04:29:09', '2026-12-16 04:32:09', '3cdbb628c37c14d35259e18ea4f351fa8b1db2488e8be928c11c60648821d035', NULL, NULL),
(134, 1, 9, 60, 18, 'whatsapp', '+8801884959230', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786727073084,90.387470167213\n\nLive tracking:\nhttps://airplane-application-distinguished-advice.trycloudflare.com/track/8hnBjkyMFtPcGcNNaro0nviZok2yqkO1sNVTyfCk\n\nPlease confirm that you received this SOS alert:\nhttps://airplane-application-distinguished-advice.trycloudflare.com/respond/70b8d830454cd22f959d5e4b2500ea1b5d3b02038fdc079e6be1d2ee1b04ec0e', 'pending', 1, '2026-12-16 04:32:09', NULL, NULL, '2026-12-16 04:29:21', '2026-12-16 04:32:09', '092e14bff267834a65fcff0f1b83cd363c979538a49ade8bff8221551a4c2eae', NULL, NULL),
(135, 1, 9, 58, NULL, 'sms', '+8801711456316', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786778077324,90.387561232423\n\nLive tracking:\nhttps://airplane-application-distinguished-advice.trycloudflare.com/track/8hnBjkyMFtPcGcNNaro0nviZok2yqkO1sNVTyfCk\nTap to respond: https://airplane-application-distinguished-advice.trycloudflare.com/respond/3f4e25fcf5320460c220cfca4fe19eac165cd0539b08dacf064b537b0ee42c8b', 'pending', 0, NULL, NULL, NULL, '2026-12-16 04:32:04', '2026-12-16 04:32:04', '29a1466059eb37b8d6e8d258de276dd77f445610fcd57ab9faefa7e9c1bba548', NULL, NULL),
(136, 1, 9, 59, NULL, 'sms', '+8801711456316', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786782316932,90.387540839713\n\nLive tracking:\nhttps://airplane-application-distinguished-advice.trycloudflare.com/track/8hnBjkyMFtPcGcNNaro0nviZok2yqkO1sNVTyfCk\nTap to respond: https://airplane-application-distinguished-advice.trycloudflare.com/respond/e2c935465361db9b1519d8ff6fc65485bbe38e7dbbe05c9ad07853572192345b', 'pending', 0, NULL, NULL, NULL, '2026-12-16 04:32:09', '2026-12-16 04:32:09', '354b4c141b1bcab12b0fee845a3c8e7b84167d67aeb00e3362dcdeb73aab506d', NULL, NULL),
(137, 1, 9, 60, 12, 'sms', '+16505553438', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786727073084,90.387470167213\n\nLive tracking:\nhttps://airplane-application-distinguished-advice.trycloudflare.com/track/8hnBjkyMFtPcGcNNaro0nviZok2yqkO1sNVTyfCk\nTap to respond: https://airplane-application-distinguished-advice.trycloudflare.com/respond/6ac0b305ebd6c6a38b15cbe6a4584a792044a53468c6abb9befbb3406ff99c36', 'pending', 0, NULL, NULL, NULL, '2026-12-16 04:32:11', '2026-12-16 04:32:11', '6867fb8d5b9756401ceb053ce8c4215be1b9a78b69a3383493b88b96dd361a6a', NULL, NULL),
(139, 1, 9, 62, 18, 'whatsapp', '+8801884959230', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786736224735,90.387545250337\n\nLive tracking:\nhttps://airplane-application-distinguished-advice.trycloudflare.com/track/8hnBjkyMFtPcGcNNaro0nviZok2yqkO1sNVTyfCk\n\nPlease confirm that you received this SOS alert:\nhttps://airplane-application-distinguished-advice.trycloudflare.com/respond/f85ceb27995388a489ba28bd81910cab50d93083dbea8468abd9cb2286d646a8', 'pending', 0, NULL, NULL, '2026-12-16 04:35:30', '2026-12-16 04:34:49', '2026-12-16 04:35:30', 'b5e4697b2776709efec8c12bb6fffc2f89bbba41c4476e5522fe3a631791231f', 'on_my_way', NULL),
(140, 1, 8, 65, 18, 'sms', '+8801884959230', 'Missed check-in alert: A trip has passed its expected arrival time.', 'pending', 0, NULL, NULL, NULL, '2026-12-16 04:50:00', '2026-12-16 04:50:00', NULL, NULL, NULL),
(141, 1, 8, 66, 18, 'whatsapp', '+8801884959230', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nLive tracking:\nhttps://airplane-application-distinguished-advice.trycloudflare.com/track/LgWAgumasgxKMLJmUgo1nagBW8NCVSxm5gj1e8Q7\n\nPlease confirm that you received this SOS alert:\nhttps://airplane-application-distinguished-advice.trycloudflare.com/respond/df9d8355d88df8652a400c11f2b6b6af8244888d66ae85cf8a049e580fb6edc1', 'prepared', 3, '2026-12-16 11:37:01', NULL, NULL, '2026-12-16 11:30:06', '2026-12-16 11:37:01', '041a59dbdde2713b0e772b5fa5e9d1dcf52bbedf7f8dae75beb96d29c2e1b3da', NULL, NULL),
(142, 1, 8, 66, 12, 'sms', '+16505553438', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nLive tracking:\nhttps://airplane-application-distinguished-advice.trycloudflare.com/track/LgWAgumasgxKMLJmUgo1nagBW8NCVSxm5gj1e8Q7\nTap to respond: https://airplane-application-distinguished-advice.trycloudflare.com/respond/a8d7d8a6feac155b15137d8da79fbe027a27efda416818b98f0aefb2fa3fb089', 'prepared', 2, '2026-12-16 11:37:01', NULL, NULL, '2026-12-16 11:33:01', '2026-12-16 11:37:01', 'ccd03e197146fdedd270a1d1257ad7be374d93a616a143fa9128e5754430fd56', NULL, NULL),
(143, 1, 8, 66, 16, 'sms', '+8801611101725', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nLive tracking:\nhttps://airplane-application-distinguished-advice.trycloudflare.com/track/LgWAgumasgxKMLJmUgo1nagBW8NCVSxm5gj1e8Q7\nTap to respond: https://airplane-application-distinguished-advice.trycloudflare.com/respond/1470fc6b34fd9e1f0d0e3a9a7b8a947c7b19234f0a2a7f61397e78f4446e32f4', 'prepared', 1, '2026-12-16 11:37:01', NULL, NULL, '2026-12-16 11:35:01', '2026-12-16 11:37:01', 'b90fc04cb69c2acba745ab83827a40fd2f74a1d5fc6b7139b5e9886fbbcdf92f', NULL, NULL),
(144, 1, 8, 66, NULL, 'sms', '+8801711456316', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nLive tracking:\nhttps://airplane-application-distinguished-advice.trycloudflare.com/track/LgWAgumasgxKMLJmUgo1nagBW8NCVSxm5gj1e8Q7\nTap to respond: https://airplane-application-distinguished-advice.trycloudflare.com/respond/66713aeb2ac038a301b46d9e795c29c418effab96fd4e3c1bc5dcc7565338e56', 'prepared', 0, NULL, NULL, NULL, '2026-12-16 11:37:01', '2026-12-16 11:37:01', 'd1f67697ba4ffc742e550e1d94811730e0cc9dfb6df14fc6229b6aa82ad97e09', NULL, NULL),
(147, 25, NULL, 68, 14, 'demo', '+8801700000001', 'DEMO: Notification record for Alert #68', 'pending', 0, NULL, NULL, NULL, '2026-12-17 07:37:26', '2026-12-17 07:37:26', NULL, NULL, NULL),
(148, 25, NULL, 68, 15, 'demo', '+8801700000002', 'DEMO: Notification record for Alert #68', 'pending', 0, NULL, NULL, NULL, '2026-12-17 07:37:26', '2026-12-17 07:37:26', NULL, NULL, NULL),
(163, 1, 8, 75, 18, 'whatsapp', '+8801884959230', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786805317371,90.387493059217\n\nLive tracking:\nhttp://127.0.0.1:8000/track/LgWAgumasgxKMLJmUgo1nagBW8NCVSxm5gj1e8Q7\n\nPlease confirm that you received this SOS alert:\nhttp://127.0.0.1:8000/respond/1f8d4925e0f5f7a4fca9101c31d9cb51e3162cc7591ee3200b6b8eb368b3cf0b', 'prepared', 0, NULL, NULL, '2026-12-17 08:05:16', '2026-12-17 08:04:42', '2026-12-17 08:05:16', '9a986a5ac776d41de3298998521328f1a32688886eed706f024c5d7a3c02bca4', 'tracking', NULL),
(164, 4, NULL, 76, 21, 'whatsapp', '+8801884959230', 'SOS ALERT from Fahim Hasan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786697445672,90.387458675047\n\nPlease confirm that you received this SOS alert:\nhttp://127.0.0.1:8000/respond/34ae3a81c19c1858f3b5cf1d096fea97ed05b94c971479d0475dc7b4677f3a5f', 'sent', 3, '2026-12-17 08:24:00', '2026-12-17 08:24:01', NULL, '2026-12-17 08:15:55', '2026-12-17 08:24:01', 'd6694d9038cb672820da9e37d846237ddd0dcce97a0fe8199d8ec751fe803c8e', NULL, NULL),
(165, 25, NULL, 77, 14, 'demo', '+8801700000001', 'DEMO: Notification record for Alert #77', 'pending', 0, NULL, NULL, NULL, '2026-12-19 22:10:07', '2026-12-19 22:10:07', NULL, NULL, NULL),
(166, 25, NULL, 77, 15, 'demo', '+8801700000002', 'DEMO: Notification record for Alert #77', 'pending', 0, NULL, NULL, NULL, '2026-12-19 22:10:07', '2026-12-19 22:10:07', NULL, NULL, NULL),
(167, 1, 8, 78, 18, 'sms', '+8801884959230', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772357196967,90.424118568966\n\nLive tracking:\nhttp://127.0.0.1:8000/track/LgWAgumasgxKMLJmUgo1nagBW8NCVSxm5gj1e8Q7\n\nPlease confirm that you received this SOS alert:\nhttp://127.0.0.1:8000/respond/18e87bbc755bc277ceb78e5555636d3a9a55da2e89555876684e959802647f60', 'prepared', 0, NULL, NULL, NULL, '2026-12-19 22:11:29', '2026-12-19 22:11:29', '1a4e5682b393e25b6b9a71de98444e7813393603312e4887e983d1d1fc9c6233', NULL, NULL),
(168, 1, 10, 79, 18, 'telegram', '7049804645', '⚠️ SAFEROUTE MISSED CHECK-IN\n\nHi Ramina, Nusrat Jahan has not confirmed safe arrival before the expected arrival time and grace period ended.\nDestination: KFC, Gulshan, Dhaka, Dhaka Division, Bangladesh\n\nPlease contact them to check that they are safe.\n\nLast reported location (2026-12-20T04:18:30+00:00):\nhttps://www.google.com/maps?q=23.7722988,90.4241282', 'sent', 0, NULL, '2026-12-19 22:18:31', NULL, '2026-12-19 22:18:30', '2026-12-19 22:18:31', NULL, NULL, NULL),
(169, 1, NULL, 80, 18, 'telegram', '+8801884959230', '🚨 SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772335414602,90.424106551478\n\nSent 20 Dec 2026, 4:19 AM via SafeRoute', 'sent', 0, NULL, '2026-12-19 22:19:25', NULL, '2026-12-19 22:19:23', '2026-12-19 22:19:25', 'b0aaf35496d7c3708788d92c8402cb7e60b8ad21ef5f410ff87397501a60b01f', NULL, NULL),
(170, 1, NULL, 81, 18, 'whatsapp', '+8801884959230', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772373193376,90.424090990869\n\nPlease confirm that you received this SOS alert:\nhttp://127.0.0.1:8000/respond/3fc30b2103e38e37f609b8c46cc04a2f09f5f8de35d821f0908df87756e15108', 'sent', 0, NULL, '2026-12-19 22:20:27', NULL, '2026-12-19 22:20:26', '2026-12-19 22:20:27', '759920758396bab7f480d6b704b20f24ac285da8a05b4de2fc4b1acdb7527839', NULL, NULL),
(171, 1, NULL, 82, 18, 'sms', '+8801884959230', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772341359133,90.424151748281\n\nPlease confirm that you received this SOS alert:\nhttp://127.0.0.1:8000/respond/edf9f848d45feb875f8aaaedbaf6d1f995f6003a71ff5f5096f7c6c6ce59c561', 'sent', 2, '2026-12-19 22:46:00', '2026-12-19 22:46:01', NULL, '2026-12-19 22:39:22', '2026-12-19 22:46:01', '12024a346e54254b7077f0561ac7414db073d26e19d8640fe2ca67d7b8831e14', NULL, NULL),
(172, 1, NULL, 82, 12, 'sms', '+16505553438', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772341359133,90.424151748281\nTap to respond: http://127.0.0.1:8000/respond/04b1eb5d56d316538c18532fb9ae63c644724c73af54f514bacc2aeffe5bb889', 'prepared', 1, '2026-12-19 22:46:01', NULL, NULL, '2026-12-19 22:42:02', '2026-12-19 22:46:01', '468e4cbc3166cce65a89ce68875a2909b212163736c1ecf6bd8d83fbc56f7399', NULL, NULL),
(173, 1, NULL, 82, 16, 'sms', '+8801611101725', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772341359133,90.424151748281\nTap to respond: http://127.0.0.1:8000/respond/8a24ea67833f80e0783a31fbb9eacd317c296a91a6812d578fb9b6bf727e0b1d', 'prepared', 0, NULL, NULL, NULL, '2026-12-19 22:46:01', '2026-12-19 22:46:01', 'b20f2c0c31b84aada56a244a6cc04bb2fbeeef18e84514762a22c05e1ed6f57c', NULL, NULL),
(174, 1, 12, 83, 18, 'sms', '+8801884959230', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772342987659,90.424104919194\n\nLive tracking:\nhttp://127.0.0.1:8000/track/j307Cv453bxEMNwJZsBudRvhqk34RTenJbefMC8A\n\nPlease confirm that you received this SOS alert:\nhttp://127.0.0.1:8000/respond/bae205bbdfdd1aa342e9364fe111358d88dcccf62176500c104f880518d74552', 'sent', 2, '2026-12-19 22:53:00', '2026-12-19 22:53:01', NULL, '2026-12-19 22:47:23', '2026-12-19 22:53:01', '50633e52251a7b91e66e791aefe6074fd07c735a81f154b400ec82d05b061485', NULL, NULL),
(175, 1, 12, 83, 12, 'sms', '+16505553438', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772342987659,90.424104919194\n\nLive tracking:\nhttp://127.0.0.1:8000/track/j307Cv453bxEMNwJZsBudRvhqk34RTenJbefMC8A\nTap to respond: http://127.0.0.1:8000/respond/99abe46d5214977fe0cccbe78c1e2217342b845911d053b601efcbcda9b56a52', 'prepared', 1, '2026-12-19 22:53:02', NULL, NULL, '2026-12-19 22:50:02', '2026-12-19 22:53:02', '28969623f5be022e09c58486954d05708df79a581ca974c583a9dec726f56513', NULL, NULL),
(176, 1, 12, 83, 16, 'sms', '+8801611101725', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772342987659,90.424104919194\n\nLive tracking:\nhttp://127.0.0.1:8000/track/j307Cv453bxEMNwJZsBudRvhqk34RTenJbefMC8A\nTap to respond: http://127.0.0.1:8000/respond/f71de9f89b45ea0ca8519f4f320750b294848fe76f4e7bc217cce35f7445cae2', 'prepared', 0, NULL, NULL, NULL, '2026-12-19 22:53:02', '2026-12-19 22:53:02', '7f2386bd6cc52ec7150e3b745602aca9007285882a920be965987135c02934ec', NULL, NULL),
(177, 1, 13, 84, 18, 'telegram', '7049804645', '⚠️ SAFEROUTE MISSED CHECK-IN\n\nHi Ramina, Nusrat Jahan has not confirmed safe arrival before the expected arrival time and grace period ended.\nDestination: UTTARA UNIVERSITY, Sector 6, Dhaka, Dhaka Division, Bangladesh\n\nPlease contact them to check that they are safe.\n\nLast reported location (2026-12-20T04:54:53+00:00):\nhttps://www.google.com/maps?q=23.7723330,90.4241016', 'sent', 0, NULL, '2026-12-19 22:55:11', NULL, '2026-12-19 22:55:10', '2026-12-19 22:55:11', NULL, NULL, NULL),
(178, 1, 13, 85, 18, 'telegram', '+8801884959230', '🚨 SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772333,90.4241016\n\nLive tracking:\nhttp://127.0.0.1:8000/track/STJIZNolyJwtaXaewJw3pNwcFU9OT2ySrQ7hBe8W\n\nSent 20 Dec 2026, 3:14 PM via SafeRoute', 'sent', 6, '2026-12-20 09:33:00', '2026-12-20 09:33:01', NULL, '2026-12-20 09:14:47', '2026-12-20 09:33:01', 'f31c99061727feae7fd6119a276d5a1cf9dc3e9b098c75403efe636d66fb9225', NULL, NULL),
(179, 1, 13, 85, 12, 'sms', '+16505553438', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772333,90.4241016\n\nLive tracking:\nhttp://127.0.0.1:8000/track/STJIZNolyJwtaXaewJw3pNwcFU9OT2ySrQ7hBe8W\nTap to respond: http://127.0.0.1:8000/respond/c02cec36cdb70c00579081fb87a601c151459c60479ed0ab7ff5b0ede4926615', 'prepared', 2, '2026-12-20 09:33:02', NULL, NULL, '2026-12-20 09:21:02', '2026-12-20 09:33:02', '182351893526994bd18383a2ba0334b8fa2be58d4583423c9157c8480e2e50cd', NULL, NULL),
(180, 1, 13, 85, 12, 'sms', '+16505553438', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772333,90.4241016\n\nLive tracking:\nhttp://127.0.0.1:8000/track/STJIZNolyJwtaXaewJw3pNwcFU9OT2ySrQ7hBe8W\nTap to respond: http://127.0.0.1:8000/respond/ad7a23b2d8497b70a954cf235d531e339fb57877e91aedfb37d1c05e2187ccac', 'prepared', 2, '2026-12-20 09:33:02', NULL, NULL, '2026-12-20 09:21:02', '2026-12-20 09:33:02', '191ae2835178efa5ce3a11846fef863a527bdbfcc20a347d4d5163a6453ad5af', NULL, NULL),
(181, 1, 13, 85, 16, 'sms', '+8801611101725', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772333,90.4241016\n\nLive tracking:\nhttp://127.0.0.1:8000/track/STJIZNolyJwtaXaewJw3pNwcFU9OT2ySrQ7hBe8W\nTap to respond: http://127.0.0.1:8000/respond/ca91f9e808412dd5e643b4b6a77ddb2916920121c138d50fc8a7c0e02c08cda5', 'prepared', 1, '2026-12-20 09:33:02', NULL, NULL, '2026-12-20 09:30:02', '2026-12-20 09:33:02', 'b9bf438f63e3fa60e7aaf0ecd517bdfed4c93ee49cc1e37955dcb6a91165b25e', NULL, NULL),
(182, 1, 13, 85, 16, 'sms', '+8801611101725', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772333,90.4241016\n\nLive tracking:\nhttp://127.0.0.1:8000/track/STJIZNolyJwtaXaewJw3pNwcFU9OT2ySrQ7hBe8W\nTap to respond: http://127.0.0.1:8000/respond/c0a8d422fc03e2649fa0cc18e486417b648c54cc84346bd46ed3340137664627', 'prepared', 1, '2026-12-20 09:33:02', NULL, NULL, '2026-12-20 09:30:02', '2026-12-20 09:33:02', '07981230e9d3540343932b0a16c7cb5b3a73fba92ad21df7432f80f882a021cf', NULL, NULL),
(183, 1, 13, 85, NULL, 'sms', '+8801711456316', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772333,90.4241016\n\nLive tracking:\nhttp://127.0.0.1:8000/track/STJIZNolyJwtaXaewJw3pNwcFU9OT2ySrQ7hBe8W\nTap to respond: http://127.0.0.1:8000/respond/56c69909adbb9ddd23169dbe714a7a6ce9bbb7f3961494e8b89d9980b0a30c06', 'prepared', 0, NULL, NULL, NULL, '2026-12-20 09:33:02', '2026-12-20 09:33:02', '5be4c583d6eafce4a6ffdba49d62528ed1670c6701a910a2ed4ee9228a88ab97', NULL, NULL),
(184, 1, 13, 85, NULL, 'sms', '+8801711456316', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772333,90.4241016\n\nLive tracking:\nhttp://127.0.0.1:8000/track/STJIZNolyJwtaXaewJw3pNwcFU9OT2ySrQ7hBe8W\nTap to respond: http://127.0.0.1:8000/respond/3d875af98b7b2f77763e6d79bcf3716071f46cf647b9ba8ee55a178557d7b3bd', 'prepared', 0, NULL, NULL, NULL, '2026-12-20 09:33:02', '2026-12-20 09:33:02', '15880cf0d1a56a2229c88093c7768de81bb5909930c7479c05bac29624a1afe9', NULL, NULL),
(185, 1, 13, 86, 18, 'telegram', '+8801884959230', '🚨 SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772333,90.4241016\n\nLive tracking:\nhttp://127.0.0.1:8000/track/STJIZNolyJwtaXaewJw3pNwcFU9OT2ySrQ7hBe8W\n\nSent 24 Dec 2026, 6:27 PM via SafeRoute', 'sent', 2, '2026-12-24 12:30:00', '2026-12-24 12:30:01', NULL, '2026-12-24 12:27:03', '2026-12-24 12:30:01', 'cc0a81777227822fa87416b18305b8253faf7ada0a7cecef3fd50492fcf5303b', NULL, NULL),
(186, 1, 13, 86, 12, 'sms', '+16505553438', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772333,90.4241016\n\nLive tracking:\nhttp://127.0.0.1:8000/track/STJIZNolyJwtaXaewJw3pNwcFU9OT2ySrQ7hBe8W\nTap to respond: http://127.0.0.1:8000/respond/26f8fce5aac69e3bfe6d60908c38f23b013d3d8e01c0925c37f800afe63ea99d', 'prepared', 0, NULL, NULL, NULL, '2026-12-24 12:30:02', '2026-12-24 12:30:02', 'bb9fa7f87cf163e6f0df1019f8b626f9c1fbc2d1a66cfe030adc83031afd7b9f', NULL, NULL),
(187, 1, 13, 86, 12, 'sms', '+16505553438', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772333,90.4241016\n\nLive tracking:\nhttp://127.0.0.1:8000/track/STJIZNolyJwtaXaewJw3pNwcFU9OT2ySrQ7hBe8W\nTap to respond: http://127.0.0.1:8000/respond/122123858b4181d4af87cfce5ff7c256063cd7a8acb421133a5dc1d792d20533', 'prepared', 0, NULL, NULL, NULL, '2026-12-24 12:30:02', '2026-12-24 12:30:02', 'f1dff0dbfcd9942483826f560ecdc3ba004f685a8eca44da79d457ab99a6e3c7', NULL, NULL),
(188, 1, 13, 87, 18, 'telegram', '+8801884959230', '🚨 SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772333,90.4241016\n\nLive tracking:\nhttp://127.0.0.1:8000/track/STJIZNolyJwtaXaewJw3pNwcFU9OT2ySrQ7hBe8W\n\nSent 24 Dec 2026, 6:42 PM via SafeRoute', 'sent', 1, '2026-12-24 12:45:00', '2026-12-24 12:45:01', NULL, '2026-12-24 12:42:02', '2026-12-24 12:45:01', '8a46d3483c74883b510cda7535918f19ce00d9609103fde54c7c36702a11898e', NULL, NULL),
(189, 1, 13, 87, 12, 'sms', '+16505553438', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772333,90.4241016\n\nLive tracking:\nhttp://127.0.0.1:8000/track/STJIZNolyJwtaXaewJw3pNwcFU9OT2ySrQ7hBe8W\nTap to respond: http://127.0.0.1:8000/respond/c341d50334907224e6ff0bf452551ad2b59afe5581fae40f297363d2a9efdcaa', 'prepared', 0, NULL, NULL, NULL, '2026-12-24 12:45:02', '2026-12-24 12:45:02', '76034ba9892678f028f0ac59452bfcf025318e0cfbdc1ef47433db7aee81d3a4', NULL, NULL),
(190, 1, 13, 88, 18, 'telegram', '+8801884959230', '🚨 SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772333,90.4241016\n\nLive tracking:\nhttp://127.0.0.1:8000/track/STJIZNolyJwtaXaewJw3pNwcFU9OT2ySrQ7hBe8W\n\nSent 24 Dec 2026, 6:56 PM via SafeRoute', 'sent', 0, NULL, '2026-12-24 12:56:19', '2026-12-24 12:58:38', '2026-12-24 12:56:16', '2026-12-24 12:58:38', 'f41e74a8f604138ae1573407cdbb947589ab48b3fe56d3a258ec28749c80b163', 'on_my_way', NULL),
(191, 1, 14, 89, 18, 'telegram', '7049804645', '⚠️ SAFEROUTE MISSED CHECK-IN\n\nHi Ramina, Nusrat Jahan has not confirmed safe arrival before the expected arrival time and grace period ended.\nDestination: Chillox Banani, Gulshan, Dhaka, Dhaka Division, Bangladesh\n\nPlease contact them to check that they are safe.\n\nNo GPS location was available.', 'sent', 0, NULL, '2026-12-24 13:12:31', NULL, '2026-12-24 13:12:30', '2026-12-24 13:12:31', NULL, NULL, NULL),
(192, 1, 15, 90, 18, 'telegram', '7049804645', '⚠️ SAFEROUTE MISSED CHECK-IN\n\nHi Ramina, Nusrat Jahan has not confirmed safe arrival before the expected arrival time and grace period ended.\nDestination: Banani Rail Station, Gulshan, Dhaka, Dhaka Division, Bangladesh\n\nPlease contact them to check that they are safe.\n\nNo GPS location was available.', 'sent', 0, NULL, '2026-12-24 13:14:41', NULL, '2026-12-24 13:14:40', '2026-12-24 13:14:41', NULL, NULL, NULL);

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
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `personal_access_tokens`
--

INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\User', 23, 'SafeRoute API Token', '86358198244d85782d526781d2b3935c814e259fbc4311f9018ccfc30bc85f51', '[\"*\"]', NULL, NULL, '2026-12-05 09:28:32', '2026-12-05 09:28:32'),
(3, 'App\\Models\\User', 23, 'SafeRoute API Token', '0a6498d3d585575744abe0345e7215cf7112f63999adb87650dbe0818a7d923f', '[\"*\"]', '2026-12-05 10:03:27', NULL, '2026-12-05 10:03:05', '2026-12-05 10:03:27'),
(4, 'App\\Models\\User', 23, 'SafeRoute API Token', '955fc4057faf27ac2d5ace3e6f79961f650c9fa1df0efcb6dd0f33c52b81704d', '[\"*\"]', '2026-12-05 10:14:54', NULL, '2026-12-05 10:14:25', '2026-12-05 10:14:54'),
(5, 'App\\Models\\User', 23, 'SafeRoute API Token', '55bd4866700056e8d2bdda986e6a6692fc397626ca47e9bc2ce1762531c532d3', '[\"*\"]', '2026-12-05 10:23:55', NULL, '2026-12-05 10:22:31', '2026-12-05 10:23:55'),
(6, 'App\\Models\\User', 23, 'SafeRoute API Token', 'ce1c7107ed93c9f6a78502886a37cdf84795eca21e2099ec7bf2bfd2fd3d0fae', '[\"*\"]', '2026-12-05 10:36:34', NULL, '2026-12-05 10:36:16', '2026-12-05 10:36:34'),
(7, 'App\\Models\\User', 23, 'SafeRoute API Token', '5d206c3b711634e1e6a15379ac6304e47af503c5b9ae08901fd5cb13430a9e27', '[\"*\"]', '2026-12-05 10:43:08', NULL, '2026-12-05 10:39:25', '2026-12-05 10:43:08'),
(8, 'App\\Models\\User', 23, 'SafeRoute API Token', 'b511e202b3fc88196b5ec1fea796bcb772361390e95a49c9418a180b2899e41a', '[\"*\"]', '2026-12-05 10:48:23', NULL, '2026-12-05 10:43:19', '2026-12-05 10:48:23'),
(9, 'App\\Models\\User', 23, 'SafeRoute API Token', '34f27e69530410dee25606c842f8e6bdd166046a5ac4023e7b73719bbf3cfab1', '[\"*\"]', NULL, NULL, '2026-12-05 11:00:00', '2026-12-05 11:00:00'),
(10, 'App\\Models\\User', 24, 'SafeRoute API Token', '860a2d468034c0590028dd2a0e7c93ea2bba97c45da88120d37e84044779a2f7', '[\"*\"]', NULL, NULL, '2026-12-05 11:20:20', '2026-12-05 11:20:20'),
(11, 'App\\Models\\User', 24, 'SafeRoute API Token', '7dbddaf4c9d71907e657a9a7969291e2f702b9632b9d9f9274193d3a692b4953', '[\"*\"]', '2026-12-05 11:21:46', NULL, '2026-12-05 11:20:53', '2026-12-05 11:21:46'),
(13, 'App\\Models\\User', 24, 'SafeRoute API Token', '5c4519ebeeead218dd4beb602b29de1db8b585252a8aadf0e76ec8fbd685f376', '[\"*\"]', '2026-12-05 11:27:17', NULL, '2026-12-05 11:23:20', '2026-12-05 11:27:17'),
(14, 'App\\Models\\User', 24, 'SafeRoute API Token', '3d32caf81044c4f630f22fa3673f7762741d60ffb823e706507363471f2aa3cc', '[\"*\"]', '2026-12-05 11:26:10', NULL, '2026-12-05 11:24:17', '2026-12-05 11:26:10'),
(15, 'App\\Models\\User', 24, 'SafeRoute API Token', '8fe6c677c027873946ca90fc31e3498db0d84219689596b5ded83ad0c454fff5', '[\"*\"]', '2026-12-05 11:38:57', NULL, '2026-12-05 11:28:28', '2026-12-05 11:38:57'),
(66, 'App\\Models\\User', 24, 'SafeRoute API Token', 'b37f5042def46f51bee50d9f138adb0bb77d67667006c9eac159ac75f021dbc9', '[\"*\"]', '2026-12-15 13:12:39', NULL, '2026-12-15 12:51:39', '2026-12-15 13:12:39'),
(85, 'App\\Models\\User', 1, 'SafeRoute Web Token', '742cb471164e2f8f1985c87d68c3009d9c077b73bcc0f3935ea5a25727129128', '[\"*\"]', NULL, NULL, '2026-12-19 22:10:53', '2026-12-19 22:10:53'),
(86, 'App\\Models\\User', 1, 'SafeRoute Web Token', '65e3f5d11a79f1967950312f30ec95dd16639b66b4a20aeaaa6cda31e948aa31', '[\"*\"]', NULL, NULL, '2026-12-20 09:12:41', '2026-12-20 09:12:41'),
(87, 'App\\Models\\User', 1, 'SafeRoute Web Token', '4e8fdc4bd50a9e08d7fdd1051724772ddcde74c5d8f8cf49111c46ed1bf1de98', '[\"*\"]', NULL, NULL, '2026-12-21 08:48:31', '2026-12-21 08:48:31'),
(88, 'App\\Models\\User', 1, 'SafeRoute Web Token', '5f69ea5ef60e4b4bf92c7d8a83b5d19ff16f02ceb52d35b9c10ec7f5bf7d36a2', '[\"*\"]', NULL, NULL, '2026-12-23 09:57:17', '2026-12-23 09:57:17'),
(89, 'App\\Models\\User', 1, 'SafeRoute Web Token', '4c3dda659b006f4fcbbb697d86c233fd4bd3af9f0304cc20094e49f5c71ac080', '[\"*\"]', NULL, NULL, '2026-12-24 12:26:44', '2026-12-24 12:26:44');

-- --------------------------------------------------------

--
-- Table structure for table `report_verifications`
--

CREATE TABLE `report_verifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `report_id` bigint(20) UNSIGNED NOT NULL,
  `verified_by` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(255) NOT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `report_verifications`
--

INSERT INTO `report_verifications` (`id`, `report_id`, `verified_by`, `status`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 1, 13, 'confirmed', NULL, '2026-12-12 10:01:11', '2026-12-12 10:01:11');

-- --------------------------------------------------------

--
-- Table structure for table `safety_categories`
--

CREATE TABLE `safety_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `safety_categories`
--

INSERT INTO `safety_categories` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Harassment', NULL, '2026-12-24 12:30:49', '2026-12-24 12:30:49'),
(2, 'Theft', NULL, '2026-12-24 12:30:49', '2026-12-24 12:30:49'),
(3, 'Unsafe Area', NULL, '2026-12-24 12:30:49', '2026-12-24 12:30:49'),
(4, 'Poor Lighting', NULL, '2026-12-24 12:30:49', '2026-12-24 12:30:49'),
(5, 'Suspicious Activity', NULL, '2026-12-24 12:30:49', '2026-12-24 12:30:49'),
(6, 'Road Safety', NULL, '2026-12-24 12:30:49', '2026-12-24 12:30:49'),
(7, 'Other', NULL, '2026-12-24 12:30:49', '2026-12-24 12:30:49');

-- --------------------------------------------------------

--
-- Table structure for table `safety_reports`
--

CREATE TABLE `safety_reports` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `description` text NOT NULL,
  `incident_date` date DEFAULT NULL,
  `incident_time` time DEFAULT NULL,
  `severity` tinyint(3) UNSIGNED DEFAULT NULL,
  `original_description` text DEFAULT NULL,
  `ai_edited` tinyint(1) NOT NULL DEFAULT 0,
  `latitude` decimal(10,7) NOT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `safety_reports`
--

INSERT INTO `safety_reports` (`id`, `user_id`, `category_id`, `description`, `incident_date`, `incident_time`, `severity`, `original_description`, `ai_edited`, `latitude`, `longitude`, `address`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 5, 'Theft.', '2026-12-12', '21:58:00', 3, 'theft', 1, 23.8680958, 90.3936080, 'EDU-MATH, 11, লেক ড্রাইভ রোড, সেক্টর ৭, উত্তরা, ঢাকা, ঢাকা মহানগর, ঢাকা জেলা, ঢাকা বিভাগ, 1230, বাংলাদেশ', 'verified', '2026-12-12 09:59:30', '2026-12-12 10:01:11');

-- --------------------------------------------------------

--
-- Table structure for table `safe_places`
--

CREATE TABLE `safe_places` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `latitude` decimal(10,7) NOT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `suggested_by` bigint(20) UNSIGNED DEFAULT NULL,
  `reason` text DEFAULT NULL,
  `opening_hours` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `safe_places`
--

INSERT INTO `safe_places` (`id`, `approved_by`, `name`, `category`, `description`, `address`, `latitude`, `longitude`, `phone`, `status`, `created_at`, `updated_at`, `suggested_by`, `reason`, `opening_hours`) VALUES
(1, 11, 'Lazz Pharma Dhanmondi', 'pharmacy', 'Open 24/7. Well-lit main road entrance with security staff.', 'Satmasjid Road, Dhanmondi, Dhaka', 23.7465000, 90.3760000, '01711000001', 'approved', '2026-12-11 06:57:16', '2026-12-11 06:57:16', NULL, NULL, NULL),
(2, 11, 'Dhanmondi Police Station', 'police_station', '24-hour emergency help desk and patrol dispatch.', 'Road 6, Dhanmondi, Dhaka', 23.7412000, 90.3795000, '01320039520', 'approved', '2026-12-11 06:57:16', '2026-12-11 06:57:16', NULL, NULL, NULL),
(3, 11, 'Square Hospital Emergency', 'hospital', '24/7 emergency medical care and well-lit ambulance bay.', '18/F Bir Uttam Qazi Nuruzzaman Sarak, Panthapath, Dhaka', 23.7529000, 90.3815000, '10616', 'approved', '2026-12-11 06:57:16', '2026-12-11 06:57:16', NULL, NULL, NULL),
(4, 11, 'BRAC University Security Gate', 'women_help_desk', '24-hour campus security and safe waiting area.', 'Kha 224 Bir Uttam Rafiqul Islam Ave, Merul Badda, Dhaka', 23.7726000, 90.4253000, '09638464646', 'approved', '2026-12-11 06:57:16', '2026-12-11 06:57:16', NULL, NULL, NULL),
(5, NULL, 'Popular Diagnostic 24h Pharmacy', 'pharmacy', 'Open late night near Science Lab intersection.', 'Road 2, Dhanmondi, Dhaka', 23.7392000, 90.3812000, '01711000002', 'pending', '2026-12-11 06:57:16', '2026-12-11 06:57:16', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `saved_routes`
--

CREATE TABLE `saved_routes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `start_location` varchar(255) NOT NULL,
  `destination` varchar(255) NOT NULL,
  `travel_mode` varchar(255) NOT NULL,
  `distance_km` decimal(10,2) NOT NULL,
  `estimated_duration_minutes` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `saved_routes`
--

INSERT INTO `saved_routes` (`id`, `user_id`, `name`, `start_location`, `destination`, `travel_mode`, `distance_km`, `estimated_duration_minutes`, `created_at`, `updated_at`) VALUES
(1, 1, 'work', 'Jigatola, Dhaka 1205, Bangladesh', '3 No, West Panthapath Rd, Dhaka 1215, Bangladesh', 'cng', 3.54, 16, '2026-12-16 04:17:41', '2026-12-16 04:17:41');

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
('iIMJvyLEBJI3k7e34ScGaOAjzFjw3QuOX64K4Bco', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJHRDljd0Y4aWRTY2h6QjVZUFRiNHpINWhxYkJaeWxwa3pabGZ5OXo2IiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL3Nvcy1wcmVmZXJlbmNlcyJ9LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2Rhc2hib2FyZCIsInJvdXRlIjoiZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiZTAzMDk2NTJmNDg1OTg4ZmRjNmY3OTcxMmU4YTdjOTUwZTFhMWIwOGVjYjE2YWI4ZjM3MDUyY2M4M2FkMDRlMCIsImFwaV90b2tlbiI6Ijg5fHA5WUs3MWFHUTZvanQ1SUxwRXBiT0ZNckI3MHpDWnpVc2NNUTlMSnI2YTQ5YTE2YSJ9', 1798140289);

-- --------------------------------------------------------

--
-- Table structure for table `sos_alerts`
--

CREATE TABLE `sos_alerts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `trip_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `alert_type` varchar(255) NOT NULL DEFAULT 'sos',
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `escalation_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `last_escalated_at` timestamp NULL DEFAULT NULL,
  `triggered_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `resolved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sos_alerts`
--

INSERT INTO `sos_alerts` (`id`, `trip_id`, `user_id`, `alert_type`, `latitude`, `longitude`, `message`, `status`, `escalation_count`, `last_escalated_at`, `triggered_at`, `resolved_at`, `created_at`, `updated_at`) VALUES
(36, NULL, 13, 'sos', NULL, NULL, 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', 'resolved', 1, '2026-12-16 01:04:18', '2026-12-16 07:09:39', '2026-12-16 01:09:39', '2026-12-12 11:27:53', '2026-12-16 01:09:39'),
(37, NULL, 13, 'sos', 23.7867688, 90.3874679, 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.786768761748,90.387467932225', 'resolved', 0, NULL, '2026-12-16 07:09:39', '2026-12-16 01:09:39', '2026-12-12 11:29:09', '2026-12-16 01:09:39'),
(38, NULL, 1, 'sos', NULL, NULL, 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', 'resolved', 2, '2026-12-16 01:07:34', '2026-12-16 07:09:39', '2026-12-16 01:09:39', '2026-12-12 11:39:59', '2026-12-16 01:09:39'),
(39, NULL, 1, 'sos', 23.7868259, 90.3874793, 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.786825888485,90.387479324132', 'resolved', 2, '2026-12-16 01:07:36', '2026-12-16 07:09:39', '2026-12-16 01:09:39', '2026-12-12 11:40:25', '2026-12-16 01:09:39'),
(40, 7, 1, 'missed_checkin', NULL, NULL, 'The expected trip arrival time has passed without completion.', 'resolved', 0, NULL, '2026-12-16 07:09:39', '2026-12-16 01:09:39', '2026-12-12 12:28:00', '2026-12-16 01:09:39'),
(41, NULL, 13, 'sos', NULL, NULL, 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', 'resolved', 1, '2026-12-16 01:04:21', '2026-12-16 07:09:39', '2026-12-16 01:09:39', '2026-12-12 23:46:13', '2026-12-16 01:09:39'),
(42, NULL, 1, 'sos', NULL, NULL, 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', 'resolved', 2, '2026-12-16 01:07:38', '2026-12-16 07:09:39', '2026-12-16 01:09:39', '2026-12-15 11:50:28', '2026-12-16 01:09:39'),
(43, NULL, 1, 'sos', NULL, NULL, 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', 'resolved', 2, '2026-12-16 01:07:39', '2026-12-16 07:09:39', '2026-12-16 01:09:39', '2026-12-15 11:50:47', '2026-12-16 01:09:39'),
(44, NULL, 1, 'sos', NULL, NULL, 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', 'resolved', 2, '2026-12-16 01:07:40', '2026-12-16 07:09:39', '2026-12-16 01:09:39', '2026-12-15 11:54:16', '2026-12-16 01:09:39'),
(46, NULL, 13, 'sos', NULL, NULL, 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', 'resolved', 0, NULL, '2026-12-16 07:09:39', '2026-12-16 01:09:39', '2026-12-15 12:07:54', '2026-12-16 01:09:39'),
(47, NULL, 13, 'sos', NULL, NULL, 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', 'resolved', 0, NULL, '2026-12-16 07:09:39', '2026-12-16 01:09:39', '2026-12-15 12:08:12', '2026-12-16 01:09:39'),
(48, NULL, 13, 'sos', NULL, NULL, 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', 'resolved', 0, NULL, '2026-12-16 07:09:39', '2026-12-16 01:09:39', '2026-12-15 12:10:25', '2026-12-16 01:09:39'),
(49, NULL, 13, 'sos', NULL, NULL, 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', 'resolved', 0, NULL, '2026-12-16 07:09:39', '2026-12-16 01:09:39', '2026-12-15 12:10:32', '2026-12-16 01:09:39'),
(50, NULL, 24, 'sos', NULL, NULL, 'SOS ALERT from Test User (SafeRoute)\nEmergency! I need help. Please check my location and contact me immediately.\nLast known location: unavailable\nTime: 15 Dec 2026, 6:55 PM', 'resolved', 2, '2026-12-16 01:07:40', '2026-12-16 07:09:39', '2026-12-16 01:09:39', '2026-12-15 12:55:35', '2026-12-16 01:09:39'),
(51, NULL, 24, 'sos', NULL, NULL, 'SOS ALERT from Test User (SafeRoute)\nEmergency! I need help. Please check my location and contact me immediately.\nLast known location: unavailable\nTime: 15 Dec 2026, 7:12 PM', 'resolved', 2, '2026-12-16 01:07:40', '2026-12-16 07:09:39', '2026-12-16 01:09:39', '2026-12-15 13:12:39', '2026-12-16 01:09:39'),
(52, 7, 1, 'sos', 23.7868012, 90.3875275, 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786801199936,90.387527513687\n\nLive tracking:\nhttp://127.0.0.1:8000/track/vbY1np1YIpu6NTBImnaSP7x1ut2oWg95NcIKBfPU', 'resolved', 0, NULL, '2026-12-16 07:14:20', '2026-12-16 01:14:20', '2026-12-16 01:12:23', '2026-12-16 01:14:20'),
(53, 7, 1, 'sos', 23.7868146, 90.3875384, 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786814567264,90.387538446178\n\nLive tracking:\nhttp://127.0.0.1:8000/track/vbY1np1YIpu6NTBImnaSP7x1ut2oWg95NcIKBfPU', 'resolved', 0, NULL, '2026-12-16 09:45:08', '2026-12-16 03:45:08', '2026-12-16 03:42:45', '2026-12-16 03:45:08'),
(54, NULL, 13, 'sos', 23.7867462, 90.3875486, 'SOS ALERT from Sabbir Ahmed:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786746175673,90.387548562684', 'resolved', 3, '2026-12-16 04:17:05', '2026-12-16 11:02:49', '2026-12-16 05:02:49', '2026-12-16 04:08:15', '2026-12-16 05:02:49'),
(55, NULL, 13, 'sos', 23.7868488, 90.3875396, 'SOS ALERT from Sabbir Ahmed:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786848798642,90.387539553823', 'resolved', 2, '2026-12-16 04:14:09', '2026-12-16 11:01:12', '2026-12-16 05:01:12', '2026-12-16 04:09:15', '2026-12-16 05:01:12'),
(56, 8, 1, 'sos', 23.7868018, 90.3875385, 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786801805377,90.387538511186\n\nLive tracking:\nhttp://127.0.0.1:8000/track/LgWAgumasgxKMLJmUgo1nagBW8NCVSxm5gj1e8Q7', 'resolved', 1, '2026-12-16 04:21:02', '2026-12-16 10:21:51', '2026-12-16 04:21:51', '2026-12-16 04:18:30', '2026-12-16 04:21:51'),
(57, 9, 1, 'sos', 23.7867660, 90.3875232, 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786766039034,90.38752321724\n\nLive tracking:\nhttp://127.0.0.1:8000/track/8hnBjkyMFtPcGcNNaro0nviZok2yqkO1sNVTyfCk', 'resolved', 0, NULL, '2026-12-16 10:23:43', '2026-12-16 04:23:43', '2026-12-16 04:22:05', '2026-12-16 04:23:43'),
(58, 9, 1, 'sos', 23.7867781, 90.3875612, 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786778077324,90.387561232423\n\nLive tracking:\nhttps://airplane-application-distinguished-advice.trycloudflare.com/track/8hnBjkyMFtPcGcNNaro0nviZok2yqkO1sNVTyfCk', 'resolved', 3, '2026-12-16 04:32:04', '2026-12-16 17:37:41', '2026-12-16 11:37:41', '2026-12-16 04:23:55', '2026-12-16 11:37:41'),
(59, 9, 1, 'sos', 23.7867823, 90.3875408, 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786782316932,90.387540839713\n\nLive tracking:\nhttps://airplane-application-distinguished-advice.trycloudflare.com/track/8hnBjkyMFtPcGcNNaro0nviZok2yqkO1sNVTyfCk', 'resolved', 3, '2026-12-16 04:32:09', '2026-12-16 17:29:47', '2026-12-16 11:29:47', '2026-12-16 04:24:43', '2026-12-16 11:29:47'),
(60, 9, 1, 'sos', 23.7867271, 90.3874702, 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786727073084,90.387470167213\n\nLive tracking:\nhttps://airplane-application-distinguished-advice.trycloudflare.com/track/8hnBjkyMFtPcGcNNaro0nviZok2yqkO1sNVTyfCk', 'resolved', 1, '2026-12-16 04:32:11', '2026-12-16 10:34:38', '2026-12-16 04:34:38', '2026-12-16 04:29:21', '2026-12-16 04:34:38'),
(62, 9, 1, 'sos', 23.7867362, 90.3875453, 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786736224735,90.387545250337\n\nLive tracking:\nhttps://airplane-application-distinguished-advice.trycloudflare.com/track/8hnBjkyMFtPcGcNNaro0nviZok2yqkO1sNVTyfCk', 'resolved', 0, NULL, '2026-12-16 10:35:41', '2026-12-16 04:35:41', '2026-12-16 04:34:49', '2026-12-16 04:35:41'),
(63, 2, 15, 'missed_checkin', NULL, NULL, 'The expected trip arrival time has passed without completion.', 'active', 0, NULL, '2026-12-16 04:50:00', NULL, '2026-12-16 04:50:00', '2026-12-16 04:50:00'),
(64, 3, 15, 'missed_checkin', NULL, NULL, 'The expected trip arrival time has passed without completion.', 'active', 0, NULL, '2026-12-16 04:50:00', NULL, '2026-12-16 04:50:00', '2026-12-16 04:50:00'),
(65, 8, 1, 'missed_checkin', NULL, NULL, 'The expected trip arrival time has passed without completion.', 'resolved', 0, NULL, '2026-12-20 04:12:42', '2026-12-19 22:12:42', '2026-12-16 04:50:00', '2026-12-19 22:12:42'),
(66, 8, 1, 'sos', NULL, NULL, 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nLive tracking:\nhttps://airplane-application-distinguished-advice.trycloudflare.com/track/LgWAgumasgxKMLJmUgo1nagBW8NCVSxm5gj1e8Q7', 'resolved', 3, '2026-12-16 11:37:01', '2026-12-16 17:37:24', '2026-12-16 11:37:24', '2026-12-16 11:30:06', '2026-12-16 11:37:24'),
(68, NULL, 25, 'missed_checkin', 23.7806000, 90.4070000, 'DEMO: Sample missed check-in alert for testing.', 'active', 0, NULL, '2026-12-16 07:37:26', NULL, '2026-12-17 07:37:26', '2026-12-17 07:37:26'),
(75, 8, 1, 'sos', 23.7868053, 90.3874931, 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786805317371,90.387493059217\n\nLive tracking:\nhttp://127.0.0.1:8000/track/LgWAgumasgxKMLJmUgo1nagBW8NCVSxm5gj1e8Q7', 'resolved', 0, NULL, '2026-12-17 14:05:38', '2026-12-17 08:05:38', '2026-12-17 08:04:42', '2026-12-17 08:05:38'),
(76, NULL, 4, 'sos', 23.7866974, 90.3874587, 'SOS ALERT from Fahim Hasan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786697445672,90.387458675047', 'active', 3, '2026-12-17 08:24:02', '2026-12-17 14:24:02', NULL, '2026-12-17 08:15:55', '2026-12-17 08:24:02'),
(77, NULL, 25, 'sos', 23.8103000, 90.4125000, 'DEMO: Sample SOS alert for testing the Alert Log.', 'resolved', 0, NULL, '2026-12-17 22:10:07', '2026-12-17 22:20:07', '2026-12-19 22:10:07', '2026-12-19 22:10:07'),
(78, 8, 1, 'sos', 23.7723572, 90.4241186, 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772357196967,90.424118568966\n\nLive tracking:\nhttp://127.0.0.1:8000/track/LgWAgumasgxKMLJmUgo1nagBW8NCVSxm5gj1e8Q7', 'resolved', 0, NULL, '2026-12-20 04:11:59', '2026-12-19 22:11:59', '2026-12-19 22:11:29', '2026-12-19 22:11:59'),
(79, 10, 1, 'missed_checkin', 23.7722988, 90.4241282, 'Expected arrival and grace period passed without safe arrival confirmation.', 'resolved', 0, NULL, '2026-12-20 04:19:04', '2026-12-19 22:19:04', '2026-12-19 22:18:30', '2026-12-19 22:19:04'),
(80, NULL, 1, 'sos', 23.7723354, 90.4241066, 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772335414602,90.424106551478', 'resolved', 0, NULL, '2026-12-20 04:20:15', '2026-12-19 22:20:15', '2026-12-19 22:19:23', '2026-12-19 22:20:15'),
(81, NULL, 1, 'sos', 23.7723732, 90.4240910, 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772373193376,90.424090990869', 'resolved', 0, NULL, '2026-12-20 04:21:27', '2026-12-19 22:21:27', '2026-12-19 22:20:26', '2026-12-19 22:21:27'),
(82, NULL, 1, 'sos', 23.7723414, 90.4241517, 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772341359133,90.424151748281', 'resolved', 2, '2026-12-19 22:46:02', '2026-12-20 04:46:07', '2026-12-19 22:46:07', '2026-12-19 22:39:22', '2026-12-19 22:46:07'),
(83, 12, 1, 'sos', 23.7723430, 90.4241049, 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772342987659,90.424104919194\n\nLive tracking:\nhttp://127.0.0.1:8000/track/j307Cv453bxEMNwJZsBudRvhqk34RTenJbefMC8A', 'resolved', 2, '2026-12-19 22:53:02', '2026-12-20 04:53:40', '2026-12-19 22:53:40', '2026-12-19 22:47:23', '2026-12-19 22:53:40'),
(84, 13, 1, 'missed_checkin', 23.7723330, 90.4241016, 'Expected arrival and grace period passed without safe arrival confirmation.', 'resolved', 0, NULL, '2026-12-24 19:11:50', '2026-12-24 13:11:50', '2026-12-19 22:55:10', '2026-12-24 13:11:50'),
(85, 13, 1, 'sos', 23.7723330, 90.4241016, 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772333,90.4241016\n\nLive tracking:\nhttp://127.0.0.1:8000/track/STJIZNolyJwtaXaewJw3pNwcFU9OT2ySrQ7hBe8W', 'resolved', 3, '2026-12-20 09:33:05', '2026-12-21 14:48:55', '2026-12-21 08:48:55', '2026-12-20 09:14:47', '2026-12-21 08:48:55'),
(86, 13, 1, 'sos', 23.7723330, 90.4241016, 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772333,90.4241016\n\nLive tracking:\nhttp://127.0.0.1:8000/track/STJIZNolyJwtaXaewJw3pNwcFU9OT2ySrQ7hBe8W', 'resolved', 1, '2026-12-24 12:30:06', '2026-12-24 18:32:08', '2026-12-24 12:32:08', '2026-12-24 12:27:03', '2026-12-24 12:32:08'),
(87, 13, 1, 'sos', 23.7723330, 90.4241016, 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772333,90.4241016\n\nLive tracking:\nhttp://127.0.0.1:8000/track/STJIZNolyJwtaXaewJw3pNwcFU9OT2ySrQ7hBe8W', 'resolved', 1, '2026-12-24 12:45:02', '2026-12-24 18:46:10', '2026-12-24 12:46:10', '2026-12-24 12:42:02', '2026-12-24 12:46:10'),
(88, 13, 1, 'sos', 23.7723330, 90.4241016, 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772333,90.4241016\n\nLive tracking:\nhttp://127.0.0.1:8000/track/STJIZNolyJwtaXaewJw3pNwcFU9OT2ySrQ7hBe8W', 'resolved', 0, NULL, '2026-12-24 18:59:36', '2026-12-24 12:59:36', '2026-12-24 12:56:16', '2026-12-24 12:59:36'),
(89, 14, 1, 'missed_checkin', NULL, NULL, 'Expected arrival and grace period passed without safe arrival confirmation.', 'resolved', 0, NULL, '2026-12-24 19:12:37', '2026-12-24 13:12:37', '2026-12-24 13:12:30', '2026-12-24 13:12:37'),
(90, 15, 1, 'missed_checkin', NULL, NULL, 'Expected arrival and grace period passed without safe arrival confirmation.', 'resolved', 0, NULL, '2026-12-24 19:15:38', '2026-12-24 13:15:38', '2026-12-24 13:14:40', '2026-12-24 13:15:38');

-- --------------------------------------------------------

--
-- Table structure for table `sos_preferences`
--

CREATE TABLE `sos_preferences` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `preset_message` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sos_preferences`
--

INSERT INTO `sos_preferences` (`id`, `user_id`, `preset_message`, `created_at`, `updated_at`) VALUES
(1, 24, 'Emergency! I need help. Please check my location and contact me immediately.', '2026-12-05 11:33:22', '2026-12-05 11:33:22'),
(2, 25, 'SOS! I need help. Please check on me immediately.', '2026-12-05 12:42:08', '2026-12-05 12:44:11'),
(3, 13, 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', '2026-12-07 10:13:14', '2026-12-07 10:13:14'),
(4, 1, 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', '2026-12-09 09:12:25', '2026-12-09 09:12:25'),
(5, 2, 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', '2026-12-11 08:06:13', '2026-12-11 08:06:13'),
(6, 4, 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', '2026-12-17 08:15:46', '2026-12-17 08:15:46');

-- --------------------------------------------------------

--
-- Table structure for table `trips`
--

CREATE TABLE `trips` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `start_location` varchar(255) NOT NULL,
  `destination` varchar(255) NOT NULL,
  `start_latitude` decimal(10,7) DEFAULT NULL,
  `start_longitude` decimal(10,7) DEFAULT NULL,
  `destination_latitude` decimal(10,7) DEFAULT NULL,
  `destination_longitude` decimal(10,7) DEFAULT NULL,
  `started_at` timestamp NULL DEFAULT NULL,
  `expected_arrival` timestamp NULL DEFAULT NULL,
  `ended_at` timestamp NULL DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'planned',
  `tracking_token` varchar(64) DEFAULT NULL,
  `last_latitude` decimal(10,7) DEFAULT NULL,
  `last_longitude` decimal(10,7) DEFAULT NULL,
  `last_location_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `travel_mode` varchar(255) DEFAULT NULL,
  `distance_km` decimal(10,2) DEFAULT NULL,
  `estimated_duration_minutes` int(10) UNSIGNED DEFAULT NULL,
  `route_polyline` longtext DEFAULT NULL,
  `checkin_contact_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`checkin_contact_ids`)),
  `checkin_grace_seconds` smallint(5) UNSIGNED DEFAULT NULL,
  `checkin_reminded_at` timestamp NULL DEFAULT NULL,
  `checkin_alerted_at` timestamp NULL DEFAULT NULL,
  `checkin_delivery` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`checkin_delivery`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `trips`
--

INSERT INTO `trips` (`id`, `user_id`, `start_location`, `destination`, `start_latitude`, `start_longitude`, `destination_latitude`, `destination_longitude`, `started_at`, `expected_arrival`, `ended_at`, `status`, `tracking_token`, `last_latitude`, `last_longitude`, `last_location_at`, `created_at`, `updated_at`, `travel_mode`, `distance_km`, `estimated_duration_minutes`, `route_polyline`, `checkin_contact_ids`, `checkin_grace_seconds`, `checkin_reminded_at`, `checkin_alerted_at`, `checkin_delivery`) VALUES
(1, 13, 'Mirpur-1, Dhaka, Bangladesh', 'Mirpur-10, ঢাকা, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-09 08:21:25', '2026-12-09 08:44:25', '2026-12-09 08:21:29', 'completed', NULL, NULL, NULL, NULL, '2026-12-09 08:21:25', '2026-12-09 08:21:29', 'bus', 3.74, 23, NULL, NULL, NULL, NULL, NULL, NULL),
(2, 15, 'Mirpur-10, ঢাকা, Bangladesh', 'Mirpur-1, Dhaka, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-10 10:23:12', '2026-12-10 10:55:12', NULL, 'active', NULL, NULL, NULL, NULL, '2026-12-10 10:23:12', '2026-12-10 10:23:12', 'bus', 3.38, 32, NULL, NULL, NULL, NULL, NULL, NULL),
(3, 15, 'Mirpur-10, ঢাকা, Bangladesh', 'Mirpur-1, Dhaka, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-10 10:23:16', '2026-12-10 10:55:16', NULL, 'active', NULL, NULL, NULL, NULL, '2026-12-10 10:23:16', '2026-12-10 10:23:16', 'bus', 3.38, 32, NULL, NULL, NULL, NULL, NULL, NULL),
(4, 13, 'Mirpur-10, ঢাকা, Bangladesh', 'Mirpur-1, Dhaka, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-11 12:02:41', '2026-12-11 12:16:41', '2026-12-11 12:02:51', 'completed', NULL, NULL, NULL, NULL, '2026-12-11 12:02:41', '2026-12-11 12:02:51', 'cng', 3.45, 14, NULL, NULL, NULL, NULL, NULL, NULL),
(5, 1, 'Mirpur-1, Dhaka, Bangladesh', 'Mirpur-10, ঢাকা, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-12 08:58:06', '2026-12-12 09:11:06', '2026-12-12 11:41:48', 'completed', NULL, NULL, NULL, NULL, '2026-12-12 08:58:06', '2026-12-12 11:41:48', 'car', 3.36, 13, NULL, NULL, NULL, NULL, NULL, NULL),
(6, 1, 'Mirpur-1, Dhaka, Bangladesh', 'Mirpur-10, ঢাকা, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-12 08:58:18', '2026-12-12 09:11:18', '2026-12-12 09:29:38', 'completed', NULL, NULL, NULL, NULL, '2026-12-12 08:58:18', '2026-12-12 09:29:38', 'car', 3.36, 13, NULL, NULL, NULL, NULL, NULL, NULL),
(7, 1, 'Uttara, Dhaka, Bangladesh', 'Badda, Dhaka, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-12 11:42:11', '2026-12-12 12:27:11', '2026-12-16 04:17:51', 'completed', 'vbY1np1YIpu6NTBImnaSP7x1ut2oWg95NcIKBfPU', 23.7868177, 90.3875795, '2026-12-16 03:44:45', '2026-12-12 11:42:11', '2026-12-16 04:17:51', 'cng', 14.61, 45, NULL, NULL, NULL, NULL, NULL, NULL),
(8, 1, 'Jigatola, Dhaka 1205, Bangladesh', '3 No, West Panthapath Rd, Dhaka 1215, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-16 04:17:54', '2026-12-16 04:33:54', '2026-12-19 22:12:42', 'completed', NULL, NULL, NULL, NULL, '2026-12-16 04:17:54', '2026-12-19 22:12:42', 'cng', 3.54, 16, NULL, NULL, NULL, NULL, NULL, NULL),
(9, 1, 'Corner View Rd, Dhaka, Bangladesh', 'Jigatola, Dhaka 1205, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-16 04:21:38', '2026-12-16 04:57:38', '2026-12-16 04:36:05', 'completed', '8hnBjkyMFtPcGcNNaro0nviZok2yqkO1sNVTyfCk', 23.7867578, 90.3875333, '2026-12-16 04:35:36', '2026-12-16 04:21:38', '2026-12-16 04:36:05', 'cng', 13.95, 36, NULL, NULL, NULL, NULL, NULL, NULL),
(10, 1, 'Police Plaza, Gulshan, Dhaka, Dhaka Division, Bangladesh', 'KFC, Gulshan, Dhaka, Dhaka Division, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-19 22:17:53', '2026-12-19 22:17:53', '2026-12-19 22:19:04', 'completed', NULL, NULL, NULL, NULL, '2026-12-19 22:17:53', '2026-12-19 22:19:04', 'walking', 2.37, 34, NULL, '[18]', 30, '2026-12-19 22:18:00', '2026-12-19 22:18:30', '[{\"contact_id\":18,\"status\":\"accepted\",\"name\":\"Ramina\"}]'),
(11, 1, 'Police Line Pond, Rajarbag, Dhaka, Dhaka Division, Bangladesh', 'Chattogram, Chattogram Division, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-19 22:46:42', '2026-12-20 04:50:42', '2026-12-19 22:47:00', 'completed', NULL, NULL, NULL, NULL, '2026-12-19 22:46:42', '2026-12-19 22:47:00', 'bus', 320.07, 359, NULL, '[]', 300, NULL, NULL, NULL),
(12, 1, 'Police Line Pond, Rajarbag, Dhaka, Dhaka Division, Bangladesh', 'Chattogram, Chattogram Division, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-19 22:47:11', '2026-12-19 22:47:11', '2026-12-19 22:53:25', 'completed', NULL, NULL, NULL, NULL, '2026-12-19 22:47:11', '2026-12-19 22:53:25', 'bus', 320.07, 359, NULL, '[18]', 30, NULL, NULL, NULL),
(13, 1, 'Police Road, Dogair, Dhaka, Dhaka Division, Bangladesh', 'UTTARA UNIVERSITY, Sector 6, Dhaka, Dhaka Division, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-19 22:54:31', '2026-12-19 22:54:31', '2026-12-24 13:11:50', 'completed', NULL, NULL, NULL, NULL, '2026-12-19 22:54:31', '2026-12-24 13:11:50', 'cng', 31.19, 64, NULL, '[18]', 30, '2026-12-19 22:54:40', '2026-12-19 22:55:10', '[{\"contact_id\":18,\"status\":\"accepted\",\"name\":\"Ramina\"}]'),
(14, 1, 'Police Plaza, Gulshan, Dhaka, Dhaka Division, Bangladesh', 'Chillox Banani, Gulshan, Dhaka, Dhaka Division, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-24 13:12:00', '2026-12-24 13:12:00', '2026-12-24 13:12:37', 'completed', NULL, NULL, NULL, NULL, '2026-12-24 13:12:00', '2026-12-24 13:12:37', 'cng', 4.48, 6, NULL, '[18]', 30, '2026-12-24 13:12:00', '2026-12-24 13:12:30', '[{\"contact_id\":18,\"status\":\"accepted\",\"name\":\"Ramina\"}]'),
(15, 1, 'Police Plaza Jetty, Gulshan, Dhaka, Dhaka Division, Bangladesh', 'Banani Rail Station, Gulshan, Dhaka, Dhaka Division, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-24 13:14:08', '2026-12-24 13:14:08', '2026-12-24 13:15:38', 'completed', NULL, NULL, NULL, NULL, '2026-12-24 13:14:08', '2026-12-24 13:15:38', 'cng', 10.51, 13, NULL, '[18]', 30, '2026-12-24 13:14:10', '2026-12-24 13:14:40', '[{\"contact_id\":18,\"status\":\"accepted\",\"name\":\"Ramina\"}]');

-- --------------------------------------------------------

--
-- Table structure for table `trip_locations`
--

CREATE TABLE `trip_locations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `trip_id` bigint(20) UNSIGNED NOT NULL,
  `latitude` decimal(10,7) NOT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `accuracy` decimal(8,2) DEFAULT NULL,
  `recorded_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `trip_shares`
--

CREATE TABLE `trip_shares` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `trip_id` bigint(20) UNSIGNED NOT NULL,
  `trusted_contact_id` bigint(20) UNSIGNED NOT NULL,
  `token_hash` varchar(64) NOT NULL,
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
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
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `relationship` varchar(255) DEFAULT NULL,
  `priority_order` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `is_selected_for_sos` tinyint(1) NOT NULL DEFAULT 1,
  `phone_verified_at` timestamp NULL DEFAULT NULL,
  `telegram_chat_id` varchar(32) DEFAULT NULL,
  `telegram_linked_at` timestamp NULL DEFAULT NULL,
  `telegram_link_token_hash` varchar(64) DEFAULT NULL,
  `telegram_link_expires_at` timestamp NULL DEFAULT NULL,
  `push_registration_token_hash` varchar(64) DEFAULT NULL,
  `push_registration_expires_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `trusted_contacts`
--

INSERT INTO `trusted_contacts` (`id`, `user_id`, `name`, `phone`, `email`, `created_at`, `updated_at`, `relationship`, `priority_order`, `is_selected_for_sos`, `phone_verified_at`, `telegram_chat_id`, `telegram_linked_at`, `telegram_link_token_hash`, `telegram_link_expires_at`, `push_registration_token_hash`, `push_registration_expires_at`) VALUES
(1, 23, 'Rahim Ahmed', '+8801712345678', 'rahim@example.com', '2026-12-05 10:03:27', '2026-12-05 10:03:27', 'Brother', 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(2, 24, 'Rahim Ahmed', '+8801712345678', 'rahim@example.com', '2026-12-05 11:23:33', '2026-12-05 11:23:33', 'Brother', 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(3, 24, 'Rahim Ahmed', '+8801712345678', 'rahim@example.com', '2026-12-05 11:27:17', '2026-12-05 11:27:17', 'Brother', 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(5, 24, 'Rahim Ahmed', '+8801712345678', 'rahim@example.com', '2026-12-05 11:34:33', '2026-12-05 11:38:57', 'Brother', 1, 1, '2026-12-05 11:38:57', NULL, NULL, NULL, NULL, NULL, NULL),
(6, 25, 'Rahim Ahmed', '+8801711111111', 'rahim.test@example.com', '2026-12-05 12:41:18', '2026-12-07 02:54:56', 'Brother', 2, 0, '2026-12-07 02:54:56', NULL, NULL, NULL, NULL, NULL, NULL),
(7, 25, 'Nusrat Akter', '+8801822222222', 'nusrat.test@example.com', '2026-12-05 12:41:25', '2026-12-06 08:50:09', 'Friend', 1, 1, '2026-12-06 08:50:09', NULL, NULL, NULL, NULL, NULL, NULL),
(8, 25, 'Moltres', '+8801932838275', 'moltres@gmail.com', '2026-12-05 21:41:59', '2026-12-06 23:34:06', 'Family', 3, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(9, 3, 'Karim Uddin', '+8801822222761', 'karim.uddin@gmail.com', '2026-12-07 03:12:08', '2026-12-07 03:12:08', 'Family', 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(10, 13, 'Naima Siddik', '+8801711731579', 'naima@gmail.com', '2026-12-07 10:12:30', '2026-12-16 04:08:02', 'Family', 1, 0, '2026-12-09 06:55:20', NULL, '2026-12-15 12:04:58', NULL, NULL, NULL, NULL),
(11, 13, 'Anika', '+8801822222766', 'anika@gmail.com', '2026-12-09 08:40:23', '2026-12-11 09:41:58', 'Friend', 2, 0, '2026-12-09 08:41:10', NULL, NULL, NULL, NULL, NULL, NULL),
(12, 1, 'Rahim Ahmed', '+16505553438', 'rahim@gmail.com', '2026-12-09 09:07:00', '2026-12-24 12:26:58', 'Family', 1, 1, '2026-12-09 09:12:13', NULL, NULL, NULL, NULL, NULL, NULL),
(13, 2, 'Rahim Ahmed', '+8801932838279', 'rahim@gmail.com', '2026-12-09 09:50:48', '2026-12-11 08:06:13', 'Family', 1, 1, '2026-12-11 08:05:59', NULL, NULL, NULL, NULL, NULL, NULL),
(14, 25, 'Demo Trusted Contact 1', '+8801700000001', NULL, '2026-12-09 10:43:22', '2026-12-09 10:43:22', 'Family', 1, 1, '2026-12-09 10:43:22', NULL, NULL, NULL, NULL, NULL, NULL),
(15, 25, 'Demo Trusted Contact 2', '+8801700000002', NULL, '2026-12-09 10:43:22', '2026-12-09 10:43:22', 'Friend', 2, 1, '2026-12-09 10:43:22', NULL, NULL, NULL, NULL, NULL, NULL),
(16, 1, 'Abir', '+8801611101725', 'jahin@gmail.com', '2026-12-12 11:39:11', '2026-12-24 12:26:58', 'Friend', 2, 1, '2026-12-12 11:39:37', NULL, NULL, 'd67ec4c237025ad301e4dccb512620192821feecdc5a7b9f666321fe55f25153', '2026-12-16 11:46:53', '005054d24f71d587a247a58a963abc1d4af8b4ca1eb37c8d0a7160ba8381e56d', '2026-12-14 23:12:55'),
(17, 13, 'Abir', '+8801611101725', 'jahin@gmail.com', '2026-12-12 23:26:36', '2026-12-12 23:40:58', 'Friend', 3, 0, '2026-12-12 23:40:58', NULL, NULL, NULL, NULL, NULL, NULL),
(18, 1, 'Ramina', '+8801884959230', 'mashiyat.rk26@gmail.com', '2026-12-14 22:46:07', '2026-12-19 22:16:32', 'Family', 3, 1, '2026-12-14 22:46:49', '7049804645', '2026-12-19 22:16:32', NULL, NULL, 'b64e527915e099409c983fc7bf4147bf1b86467e64b758320ed4f48437ff26e4', '2026-12-14 23:17:13'),
(20, 13, 'Ramina Siddika', '+8801884959230', 'ramina.siddika@gmail.com', '2026-12-16 04:06:05', '2026-12-16 04:08:02', 'Friend', 4, 1, '2026-12-16 04:06:38', NULL, '2026-12-16 04:07:34', NULL, NULL, NULL, NULL),
(21, 4, 'Ramina Siddika', '+8801884959230', 'ramina.siddika@gmail.com', '2026-12-17 08:14:20', '2026-12-17 08:15:46', 'Family', 1, 1, '2026-12-17 08:14:42', NULL, '2026-12-17 08:15:14', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `trusted_contact_devices`
--

CREATE TABLE `trusted_contact_devices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `trusted_contact_id` bigint(20) UNSIGNED NOT NULL,
  `fcm_token` text NOT NULL,
  `device_name` varchar(255) DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `trusted_contact_verifications`
--

CREATE TABLE `trusted_contact_verifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `trusted_contact_id` bigint(20) UNSIGNED NOT NULL,
  `otp_hash` varchar(255) NOT NULL,
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `attempts` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `trusted_contact_verifications`
--

INSERT INTO `trusted_contact_verifications` (`id`, `trusted_contact_id`, `otp_hash`, `expires_at`, `attempts`, `verified_at`, `created_at`, `updated_at`) VALUES
(1, 5, '$2y$12$Sz/st428rNrOVwhqmU/rqeY2U2ioquXbBVWfpQRscrW8rh/iAIthW', '2026-12-05 17:38:57', 1, '2026-12-05 11:38:57', '2026-12-05 11:37:46', '2026-12-05 11:38:57'),
(5, 6, '$2y$12$KkWMhuByV460z3Md3d36je.0/czu5h8krKYOiAzGUzKu57ozW4VUy', '2026-12-07 08:54:56', 0, '2026-12-07 02:54:56', '2026-12-07 02:53:56', '2026-12-07 02:54:56'),
(6, 10, '$2y$12$HurvPTyhx1DF.qJdQXSdp.z4801MbW./AYoUQL2dygKVt2yNoOMwW', '2026-12-07 16:12:57', 0, '2026-12-07 10:12:57', '2026-12-07 10:12:35', '2026-12-07 10:12:57'),
(7, 10, '$2y$12$6aKzgVLQMub7RxJAKacmk.NyAA19srjzJ.YC9sv9kk8EQbGmZirx.', '2026-12-09 12:55:20', 0, '2026-12-09 06:55:20', '2026-12-09 06:54:56', '2026-12-09 06:55:20'),
(8, 11, '$2y$12$GA9wN09tAE9cWmTAFQrQyOgp3L6nE/Q2tn8OpPSraYV/yuvjQaVbu', '2026-12-09 14:41:10', 0, '2026-12-09 08:41:10', '2026-12-09 08:40:34', '2026-12-09 08:41:10'),
(9, 12, '$2y$12$ghd4UpFKwwdFUpwnCrL.dOjiw0BIHVkAYas/g1mv7ib1hRvFsi/5K', '2026-12-09 15:12:13', 0, '2026-12-09 09:12:13', '2026-12-09 09:11:46', '2026-12-09 09:12:13'),
(10, 13, '$2y$12$PWV.RFzbmFYu8EUL5NogpOs2F8ctvB0X4A4q5MqUrD.jX3H6NExk2', '2026-12-11 14:05:59', 0, '2026-12-11 08:05:59', '2026-12-11 08:05:48', '2026-12-11 08:05:59'),
(11, 16, '$2y$12$9ykwPcjYO9.F1b3msChDc.ufEuYT5odC5nlWDo2IhVnaa8LPYHvn2', '2026-12-12 17:39:37', 0, '2026-12-12 11:39:37', '2026-12-12 11:39:16', '2026-12-12 11:39:37'),
(12, 17, '$2y$12$ImF3ug9sI/hDGLr4lJMV7Os8jV5bkouAD58zlJoWTAOoPSxZwXZ7e', '2026-12-13 05:40:58', 0, '2026-12-12 23:40:58', '2026-12-12 23:40:32', '2026-12-12 23:40:58'),
(13, 18, '$2y$12$1xHWNjT9LM7lpWEBFzbr3uZBaqaldYb2Ba066CkZqLEgu8ZjwYvY6', '2026-12-15 04:46:49', 0, '2026-12-14 22:46:49', '2026-12-14 22:46:11', '2026-12-14 22:46:49'),
(15, 20, '$2y$12$nYXjukdgpDCosixR5zOrseeR.KFOL8H0w7FFNXCil/RbonYCxweSu', '2026-12-16 10:06:38', 0, '2026-12-16 04:06:38', '2026-12-16 04:06:17', '2026-12-16 04:06:38'),
(16, 21, '$2y$12$3DfGwtJ21Tdm/Hdxu9VQy.MFRMg.eKBZ1xQUK03ckwO7V6/1xFiSC', '2026-12-17 14:14:42', 0, '2026-12-17 08:14:42', '2026-12-17 08:14:24', '2026-12-17 08:14:42');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'commuter',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `weekly_digest_enabled` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`, `weekly_digest_enabled`) VALUES
(1, 'Nusrat Jahan', 'melissahbg047@gmail.com', '+8801000000001', NULL, '$2y$12$067v7omgXk66Df3LCMVaq.2Q/9LqUWp4LINZvCiLBDF/TF.P.ne4q', 'commuter', NULL, '2026-12-03 13:54:03', '2026-12-07 03:18:54', 0),
(2, 'Tanvir Ahmed', 'tanvir.ahmed@saferoute.test', '+8801000000002', NULL, '$2y$12$Fcm1llSl4UL6PR5pEKRoH.7sqrgTgjmCStMEJtO4x/eA4pZoMP2O6', 'commuter', NULL, '2026-12-03 13:54:03', '2026-12-07 03:18:54', 0),
(3, 'Sadia Rahman', 'sadia.rahman@saferoute.test', '+8801000000003', NULL, '$2y$12$9EZm7mGzNX/kVScqxYCHtOWWycpJsk0VHdPz41TXS/aw5F8nN2F4W', 'commuter', NULL, '2026-12-03 13:54:04', '2026-12-07 03:18:54', 0),
(4, 'Fahim Hasan', 'fahim.hasan@saferoute.test', '+8801000000004', NULL, '$2y$12$lESJ..n891UrLCaPDd6QnOLkUZ6d/72HT6O0lvTzQd4WgiDL.mAbK', 'commuter', NULL, '2026-12-03 13:54:04', '2026-12-07 03:18:54', 0),
(5, 'Ayesha Islam', 'ayesha.islam@saferoute.test', '+8801000000005', NULL, '$2y$12$3rS.4DvOy5ofX01cXrkszeZTxWFQLj2MWLOFJgiTFmlGYzAFt8Ixq', 'commuter', NULL, '2026-12-03 13:54:04', '2026-12-07 03:18:55', 0),
(6, 'Mahmud Hossain', 'mahmud.hossain@saferoute.test', '+8801000000006', NULL, '$2y$12$Pghv9Tilu7zDZpEnGosU9Ocrvj/HAje8SxJyfxByBLvFYXu9horfC', 'commuter', NULL, '2026-12-03 13:54:05', '2026-12-07 03:18:55', 0),
(7, 'Samia Akter', 'samia.akter@saferoute.test', '+8801000000007', NULL, '$2y$12$pSipo6O1RvG2aLbwqQTNu.2GyzgeuSi2oKnIAm8xktvPRiEgm9l3u', 'commuter', NULL, '2026-12-03 13:54:05', '2026-12-07 03:18:55', 0),
(8, 'Raihan Kabir', 'raihan.kabir@saferoute.test', '+8801000000008', NULL, '$2y$12$.AQvndhk2uppj6jR6DwT1ubi/C2SyeVwCtp6mxBMoEGF9iwxSKzui', 'commuter', NULL, '2026-12-03 13:54:05', '2026-12-07 03:18:55', 0),
(9, 'Farzana Noor', 'farzana.noor@saferoute.test', '+8801000000009', NULL, '$2y$12$SgaK4xcMn4u57Vy3sEn/ZehjOUNXoqDRgoA5Ge95r0t9lb6uyYwPa', 'commuter', NULL, '2026-12-03 13:54:05', '2026-12-07 03:18:56', 0),
(10, 'Arif Chowdhury', 'arif.chowdhury@saferoute.test', '+8801000000010', NULL, '$2y$12$yhAghlLcoTRtjBmIhQ4vP.XtiS55mzmRegInyF7nTWc85h2Vl6d.C', 'commuter', NULL, '2026-12-03 13:54:06', '2026-12-07 03:18:56', 0),
(11, 'Imran Hossain', 'imran.hossain@saferoute.test', '+8802000000001', NULL, '$2y$12$1j9mLOUfvZeAsj4nfoTn5Or01VaMsZ4ALIs.u/FTvT19SlYnwEnVS', 'admin', NULL, '2026-12-03 13:54:13', '2026-12-07 03:18:56', 0),
(12, 'Maliha Karim', 'maliha.karim@saferoute.test', '+8802000000002', NULL, '$2y$12$VSU/aMGsTjCF8vHFOqeHSuKAvhq7Z/x9SKFtOD/x6WWOKRWTTpS/y', 'admin', NULL, '2026-12-03 13:54:13', '2026-12-07 03:18:56', 0),
(13, 'Sabbir Ahmed', 'sabbir.ahmed@saferoute.test', '+8802000000003', NULL, '$2y$12$m/BI.oQ6KhuxcWLoxfXroOlfwZIdG/b2WBxKWtN6eEsBy1Q1kpUtq', 'admin', NULL, '2026-12-03 13:54:14', '2026-12-07 03:18:57', 0),
(14, 'Tanjina Sultana', 'tanjina.sultana@saferoute.test', '+8802000000004', NULL, '$2y$12$e6aD.Bu.EnPYAo7AHxYtFOpP5gvp1fR1y4iq8lCtbpyw.ZkTamzmK', 'admin', NULL, '2026-12-03 13:54:14', '2026-12-07 03:18:57', 0),
(15, 'Rezaul Islam', 'rezaul.islam@saferoute.test', '+8802000000005', NULL, '$2y$12$LZclAVFSGOHpcwRU/AlZxeepiZWT/BAMO4nNxqgkj72pYaEDuRjt2', 'admin', NULL, '2026-12-03 13:54:14', '2026-12-07 03:18:57', 0),
(16, 'Nabila Hasan', 'nabila.hasan@saferoute.test', '+8802000000006', NULL, '$2y$12$FITccgrFUHpl2QOvHiDMxuJJUD3pmVY4q509nJtJi7ST/h98D4ZB6', 'admin', NULL, '2026-12-03 13:54:15', '2026-12-07 03:18:58', 0),
(17, 'Shakib Rahman', 'shakib.rahman@saferoute.test', '+8802000000007', NULL, '$2y$12$ujyq.Ae6zPW1Qn2oHXHQluCB/t2grk0aNFfV3xNEREujbSw9Iqqf.', 'admin', NULL, '2026-12-03 13:54:15', '2026-12-07 03:18:58', 0),
(18, 'Mehedi Hassan', 'mehedi.hassan@saferoute.test', '+8802000000008', NULL, '$2y$12$usP.X4cp8jgwXLvgyHDuROQtGeS9CNGTXAxoB0bO.v9nJ6TgFqfFq', 'admin', NULL, '2026-12-03 13:54:15', '2026-12-07 03:18:58', 0),
(19, 'Tasnim Akter', 'tasnim.akter@saferoute.test', '+8802000000009', NULL, '$2y$12$ZjHcniLkoNVTYILqi/tX2.aXtnRqAwi9xykCUDm6mi582n/77u6/i', 'admin', NULL, '2026-12-03 13:54:15', '2026-12-07 03:18:58', 0),
(20, 'Faisal Mahmud', 'faisal.mahmud@saferoute.test', '+8802000000010', NULL, '$2y$12$isgEVEf/ZV9dLvPL2vHECOyD9osXaUB/r0KbiDdtQV9/PrcW5HVRK', 'admin', NULL, '2026-12-03 13:54:16', '2026-12-07 03:18:59', 0),
(21, 'Nusrat', 'nusrat.admin@saferoute.com', '+8801700000001', NULL, '$2y$12$bJ6P3/pQb2uXpjggr0NELeHsAGnGjJEXy//JyHTZOBpT627szCINC', 'commuter', NULL, '2026-12-03 14:07:11', '2026-12-03 14:07:11', 0),
(22, 'Pikachu', 'pikachu.admin@saferoute.com', '+8801700011195', NULL, '$2y$12$Cf.NgLkJU9Gngin1Gem5XOWeGKEL/IpUcANkfvpqaZApa06Yu7LA6', 'commuter', NULL, '2026-12-03 14:24:43', '2026-12-03 14:24:43', 0),
(23, 'Test Commuter', 'commuter01@example.com', '01712345678', NULL, '$2y$12$lch7.TM7b8gpJcIUnfLjQey2VXZgP1tAZXKr6XOsJhccko6xy8BXm', 'commuter', NULL, '2026-12-05 09:28:32', '2026-12-05 09:28:32', 0),
(24, 'Test User', 'test1675_unique@example.com', '01812345679', NULL, '$2y$12$Smopl2TmlbrM3u6hx5NpBOn81VYvNhCJU0KNeY5N5iA3wHE3E.zHC', 'commuter', NULL, '2026-12-05 11:20:20', '2026-12-05 11:20:20', 0),
(25, 'Test User', 'test@example.com', '01347114653', NULL, '$2y$12$m0h6YbpbcJIqWyg./Qpzs.Rr3nc4M9IOn9HIvkTYg3eebR/l1qlt6', 'commuter', NULL, '2026-12-05 12:16:17', '2026-12-05 12:59:30', 0);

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
-- Indexes for table `safety_reports`
--
ALTER TABLE `safety_reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `safety_reports_user_id_foreign` (`user_id`),
  ADD KEY `safety_reports_category_id_foreign` (`category_id`),
  ADD KEY `safety_reports_incident_date_index` (`incident_date`);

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
  ADD UNIQUE KEY `trusted_contact_devices_fcm_token_unique` (`fcm_token`) USING HASH,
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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=193;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=90;

--
-- AUTO_INCREMENT for table `report_verifications`
--
ALTER TABLE `report_verifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `safety_categories`
--
ALTER TABLE `safety_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `safety_reports`
--
ALTER TABLE `safety_reports`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `safe_places`
--
ALTER TABLE `safe_places`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `saved_routes`
--
ALTER TABLE `saved_routes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sos_alerts`
--
ALTER TABLE `sos_alerts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- AUTO_INCREMENT for table `sos_preferences`
--
ALTER TABLE `sos_preferences`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `trips`
--
ALTER TABLE `trips`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `trip_locations`
--
ALTER TABLE `trip_locations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `trip_shares`
--
ALTER TABLE `trip_shares`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `trusted_contacts`
--
ALTER TABLE `trusted_contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `trusted_contact_devices`
--
ALTER TABLE `trusted_contact_devices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `trusted_contact_verifications`
--
ALTER TABLE `trusted_contact_verifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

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
-- Constraints for table `report_verifications`
--
ALTER TABLE `report_verifications`
  ADD CONSTRAINT `report_verifications_report_id_foreign` FOREIGN KEY (`report_id`) REFERENCES `safety_reports` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `report_verifications_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `safety_reports`
--
ALTER TABLE `safety_reports`
  ADD CONSTRAINT `safety_reports_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `safety_categories` (`id`),
  ADD CONSTRAINT `safety_reports_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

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
