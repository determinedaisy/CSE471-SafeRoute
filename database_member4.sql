-- SafeRoute Member 4 MySQL Dump (converted from SQLite)
-- Generated: 2026-12-25 15:46:08 UTC

SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";

-- --------------------------------------------------------
-- Table structure for table `activity_logs`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `activity_logs`;
CREATE TABLE `activity_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT NULL DEFAULT NULL,
  `action` VARCHAR(255) NOT NULL,
  `description` LONGTEXT NULL DEFAULT NULL,
  `ip_address` VARCHAR(255) NULL DEFAULT NULL,
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `activity_logs` (18 rows)
INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `ip_address`, `created_at`, `updated_at`) VALUES
(1, 4, 'risk_summary', 'Risk summary for Dhanmondi (0 verified reports)', '127.0.0.1', '2026-12-12 18:20:01', '2026-12-12 18:20:01'),
(2, 4, 'risk_summary', 'Risk summary for Dhanmondi (0 verified reports)', '127.0.0.1', '2026-12-12 18:20:03', '2026-12-12 18:20:03'),
(3, 4, 'risk_summary', 'Risk summary for Mirpur (3 verified reports)', '127.0.0.1', '2026-12-13 01:41:49', '2026-12-13 01:41:49'),
(4, 4, 'risk_summary', 'Risk summary for Dhanmondi (4 verified reports)', '127.0.0.1', '2026-12-13 01:41:58', '2026-12-13 01:41:58'),
(5, 4, 'risk_summary', 'Risk summary for Badda (2 verified reports)', '127.0.0.1', '2026-12-13 01:42:08', '2026-12-13 01:42:08'),
(6, 4, 'risk_summary', 'Risk summary for Badda (2 verified reports)', '127.0.0.1', '2026-12-13 01:42:31', '2026-12-13 01:42:31'),
(7, 4, 'risk_summary', 'Risk summary for Shantinagar (0 verified reports)', '127.0.0.1', '2026-12-13 01:42:55', '2026-12-13 01:42:55'),
(8, 4, 'risk_summary', 'Risk summary for Shantinagar (0 verified reports)', '127.0.0.1', '2026-12-13 01:42:56', '2026-12-13 01:42:56'),
(9, 4, 'risk_summary', 'Risk summary for Ramna (0 verified reports)', '127.0.0.1', '2026-12-13 02:42:44', '2026-12-13 02:42:44'),
(10, 4, 'risk_summary', 'Risk summary for Ramna (0 verified reports)', '127.0.0.1', '2026-12-13 02:42:47', '2026-12-13 02:42:47'),
(11, 4, 'risk_summary', 'Risk summary for ramna (0 verified reports)', '127.0.0.1', '2026-12-13 02:50:29', '2026-12-13 02:50:29'),
(12, 4, 'risk_summary', 'Risk summary for ramna (0 verified reports)', '127.0.0.1', '2026-12-13 02:50:31', '2026-12-13 02:50:31'),
(13, 5, 'risk_summary', 'Risk summary for Gulshan (2 verified reports)', '127.0.0.1', '2026-12-13 05:25:56', '2026-12-13 05:25:56'),
(14, 5, 'risk_summary', 'Risk summary for Khilgaon (0 verified reports)', '127.0.0.1', '2026-12-13 05:26:12', '2026-12-13 05:26:12'),
(15, 5, 'risk_summary', 'Risk summary for Khilgaon (0 verified reports)', '127.0.0.1', '2026-12-13 05:26:14', '2026-12-13 05:26:14'),
(16, 5, 'risk_summary', 'Risk summary for Dhanmondi (5 verified reports)', '127.0.0.1', '2026-12-13 06:05:10', '2026-12-13 06:05:10'),
(17, 6, 'risk_summary', 'Risk summary for Dhanmondi (5 verified reports)', '127.0.0.1', '2026-12-19 09:06:46', '2026-12-19 09:06:46'),
(18, 8, 'risk_summary', 'Risk summary for Uttara (3 verified reports)', '127.0.0.1', '2026-12-24 20:15:43', '2026-12-24 20:15:43');

-- --------------------------------------------------------
-- Table structure for table `cache`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key` VARCHAR(255) NOT NULL,
  `value` LONGTEXT NOT NULL,
  `expiration` INT NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `cache` (16 rows)
INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-trusted-contact-otp:5:3', 'b:1;', 1797139558),
('laravel-cache-ac3478d69a3c81fa62e60f5c3696165a4e5e6ac4:timer', 'i:1797141968;', 1797141969),
('laravel-cache-ac3478d69a3c81fa62e60f5c3696165a4e5e6ac4', 'i:1;', 1797141969),
('laravel-cache-c1dfd96eea8cc2b62785275bca38ac261256e278:timer', 'i:1797671256;', 1797671256),
('laravel-cache-c1dfd96eea8cc2b62785275bca38ac261256e278', 'i:1;', 1797671256),
('laravel-cache-trusted-contact-otp:4:4', 'b:1;', 1797672150),
('laravel-cache-1b6453892473a467d07372d45eb05abc2031647a:timer', 'i:1797672269;', 1797672269),
('laravel-cache-1b6453892473a467d07372d45eb05abc2031647a', 'i:1;', 1797672270),
('laravel-cache-902ba3cda1883801594b6e1b452790cc53948fda:timer', 'i:1797743759;', 1797743759),
('laravel-cache-902ba3cda1883801594b6e1b452790cc53948fda', 'i:2;', 1797743759),
('laravel-cache-trusted-contact-otp:7:5', 'b:1;', 1797743759),
('laravel-cache-trusted-contact-otp:8:6', 'b:1;', 1798135353),
('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba:timer', 'i:1798143164;', 1798143164),
('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba', 'i:1;', 1798143165),
('laravel-cache-fe5dbbcea5ce7e2988b8c69bcfdfde8904aabc1f:timer', 'i:1798143392;', 1798143392),
('laravel-cache-fe5dbbcea5ce7e2988b8c69bcfdfde8904aabc1f', 'i:1;', 1798143392);

-- --------------------------------------------------------
-- Table structure for table `cache_locks`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
  `key` VARCHAR(255) NOT NULL,
  `owner` VARCHAR(255) NOT NULL,
  `expiration` INT NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `failed_jobs`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` VARCHAR(255) NOT NULL,
  `connection` VARCHAR(255) NOT NULL,
  `queue` VARCHAR(255) NOT NULL,
  `payload` LONGTEXT NOT NULL,
  `exception` LONGTEXT NOT NULL,
  `failed_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `job_batches`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE `job_batches` (
  `id` VARCHAR(255) NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `total_jobs` INT NOT NULL,
  `pending_jobs` INT NOT NULL,
  `failed_jobs` INT NOT NULL,
  `failed_job_ids` LONGTEXT NOT NULL,
  `options` LONGTEXT NULL DEFAULT NULL,
  `cancelled_at` INT NULL DEFAULT NULL,
  `created_at` INT NOT NULL,
  `finished_at` INT NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `jobs`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` VARCHAR(255) NOT NULL,
  `payload` LONGTEXT NOT NULL,
  `attempts` INT NOT NULL,
  `reserved_at` INT NULL DEFAULT NULL,
  `available_at` INT NOT NULL,
  `created_at` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `migrations`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` VARCHAR(255) NOT NULL,
  `batch` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `migrations` (35 rows)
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
(16, '2026_12_05_123049_create_personal_access_tokens_table', 1),
(17, '2026_12_04_110317_add_route_details_to_trips_table', 2),
(18, '2026_12_04_110318_create_saved_routes_table', 2),
(19, '2026_12_05_143701_add_sos_fields_to_trusted_contacts_table', 2),
(20, '2026_12_05_143734_create_sos_preferences_table', 2),
(21, '2026_12_05_143740_create_trusted_contact_verifications_table', 2),
(22, '2026_12_05_144759_create_personal_access_tokens_table', 2),
(23, '2026_12_05_163001_add_alert_type_to_sos_alerts_table', 2),
(24, '2026_12_05_163112_add_acknowledged_at_to_notifications_table', 2),
(25, '2026_12_07_120000_add_incident_details_to_safety_reports_table', 2),
(26, '2026_12_11_132415_add_acknowledgement_fields_to_notifications_table', 2),
(27, '2026_12_12_180000_add_suggestion_details_to_safe_places_table', 2),
(28, '2026_12_15_040215_create_trusted_contact_devices_table', 3),
(29, '2026_12_15_042950_add_push_registration_fields_to_trusted_contacts_table', 3),
(30, '2026_12_15_052023_add_telegram_to_trusted_contacts_table', 3),
(31, '2026_12_15_190309_add_escalation_to_sos_alerts', 3),
(32, '2026_12_16_064331_add_tracking_to_trips_table', 3),
(33, '2026_12_16_230000_add_route_polyline_to_trips_table', 3),
(34, '2026_12_17_120000_add_checkin_fields_to_trips_table', 3),
(35, '2026_12_19_150000_add_weekly_digest_enabled_to_users_table', 3);

-- --------------------------------------------------------
-- Table structure for table `notifications`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `notifications`;
CREATE TABLE `notifications` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT NULL DEFAULT NULL,
  `trip_id` INT NULL DEFAULT NULL,
  `sos_alert_id` INT NULL DEFAULT NULL,
  `trusted_contact_id` INT NULL DEFAULT NULL,
  `type` VARCHAR(255) NOT NULL,
  `recipient` VARCHAR(255) NOT NULL,
  `message` LONGTEXT NOT NULL,
  `status` VARCHAR(255) NOT NULL DEFAULT 'pending',
  `sent_at` DATETIME NULL DEFAULT NULL,
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  `acknowledged_at` DATETIME NULL DEFAULT NULL,
  `acknowledgement_token_hash` VARCHAR(255) NULL DEFAULT NULL,
  `acknowledgement_response` VARCHAR(255) NULL DEFAULT NULL,
  `handed_off_at` DATETIME NULL DEFAULT NULL,
  `resend_count` INT NOT NULL DEFAULT '0',
  `last_resent_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `notifications` (4 rows)
INSERT INTO `notifications` (`id`, `user_id`, `trip_id`, `sos_alert_id`, `trusted_contact_id`, `type`, `recipient`, `message`, `status`, `sent_at`, `created_at`, `updated_at`, `acknowledged_at`, `acknowledgement_token_hash`, `acknowledgement_response`, `handed_off_at`, `resend_count`, `last_resent_at`) VALUES
(1, 1, NULL, 1, 1, 'demo', '+8801700000001', 'DEMO: Notification record for Alert #1', 'pending', NULL, '2026-12-13 01:50:46', '2026-12-13 01:50:46', NULL, NULL, NULL, NULL, 0, NULL),
(2, 1, NULL, 1, 2, 'demo', '+8801700000002', 'DEMO: Notification record for Alert #1', 'pending', NULL, '2026-12-13 01:50:46', '2026-12-13 01:50:46', NULL, NULL, NULL, NULL, 0, NULL),
(3, 1, NULL, 2, 1, 'demo', '+8801700000001', 'DEMO: Notification record for Alert #2', 'pending', NULL, '2026-12-13 01:50:46', '2026-12-13 01:50:46', NULL, NULL, NULL, NULL, 0, NULL),
(4, 1, NULL, 2, 2, 'demo', '+8801700000002', 'DEMO: Notification record for Alert #2', 'pending', NULL, '2026-12-13 01:50:46', '2026-12-13 01:50:46', NULL, NULL, NULL, NULL, 0, NULL);

-- --------------------------------------------------------
-- Table structure for table `password_reset_tokens`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` VARCHAR(255) NOT NULL,
  `token` VARCHAR(255) NOT NULL,
  `created_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `personal_access_tokens`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `personal_access_tokens`;
CREATE TABLE `personal_access_tokens` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `tokenable_type` VARCHAR(255) NOT NULL,
  `tokenable_id` INT NOT NULL,
  `name` LONGTEXT NOT NULL,
  `token` VARCHAR(255) NOT NULL,
  `abilities` LONGTEXT NULL DEFAULT NULL,
  `last_used_at` DATETIME NULL DEFAULT NULL,
  `expires_at` DATETIME NULL DEFAULT NULL,
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `personal_access_tokens` (2 rows)
INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(8, 'App\\Models\\User', 7, 'SafeRoute Web Token', '2150b23fc898416ed29e3e1e6c45cb5e946a85b0c650eb20faa845dfa1ef9ef2', '[\"*\"]', NULL, NULL, '2026-12-20 05:17:14', '2026-12-20 05:17:14'),
(9, 'App\\Models\\User', 8, 'SafeRoute Web Token', '77b65cbff5edc9c961a9bcb955a3001023182b5141bbf943873b7bc57c16a832', '[\"*\"]', NULL, NULL, '2026-12-24 18:03:51', '2026-12-24 18:03:51');

-- --------------------------------------------------------
-- Table structure for table `report_verifications`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `report_verifications`;
CREATE TABLE `report_verifications` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `report_id` INT NOT NULL,
  `verified_by` INT NOT NULL,
  `status` VARCHAR(255) NOT NULL,
  `remarks` LONGTEXT NULL DEFAULT NULL,
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `report_verifications` (1 rows)
INSERT INTO `report_verifications` (`id`, `report_id`, `verified_by`, `status`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 5, 4, 'confirmed', NULL, '2026-12-13 02:50:08', '2026-12-13 02:50:08');

-- --------------------------------------------------------
-- Table structure for table `safe_places`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `safe_places`;
CREATE TABLE `safe_places` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `approved_by` INT NULL DEFAULT NULL,
  `name` VARCHAR(255) NOT NULL,
  `category` VARCHAR(255) NOT NULL,
  `description` LONGTEXT NULL DEFAULT NULL,
  `address` VARCHAR(255) NULL DEFAULT NULL,
  `latitude` DECIMAL(12,6) NOT NULL,
  `longitude` DECIMAL(12,6) NOT NULL,
  `phone` VARCHAR(255) NULL DEFAULT NULL,
  `status` VARCHAR(255) NOT NULL DEFAULT 'pending',
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  `suggested_by` INT NULL DEFAULT NULL,
  `reason` LONGTEXT NULL DEFAULT NULL,
  `opening_hours` VARCHAR(255) NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `safe_places` (8 rows)
INSERT INTO `safe_places` (`id`, `approved_by`, `name`, `category`, `description`, `address`, `latitude`, `longitude`, `phone`, `status`, `created_at`, `updated_at`, `suggested_by`, `reason`, `opening_hours`) VALUES
(1, 1, 'Lazz Pharma Dhanmondi', 'pharmacy', 'Open 24/7. Well-lit main road entrance.', 'Satmasjid Road, Dhanmondi, Dhaka', 23.7465, 90.376, '01711000001', 'approved', '2026-12-05 12:48:32', '2026-12-05 12:48:32', NULL, NULL, NULL),
(2, NULL, 'Dhanmondi Police Station', 'police_station', '24-hour emergency desk.', 'Road 6, Dhanmondi, Dhaka', 23.7412, 90.3795, '01320039520', 'rejected', '2026-12-05 12:48:32', '2026-12-19 09:15:01', NULL, NULL, NULL),
(4, 1, 'Green Life Hospital Pharmacy', 'pharmacy', 'Open 24 hours, security guard at entrance', 'Green Road, Dhanmondi, Dhaka', 23.7435, 90.3842, '01711223344', 'approved', '2026-12-05 15:52:50', '2026-12-13 02:39:04', NULL, NULL, NULL),
(5, 1, 'Brac University', 'other', NULL, 'Brac university, ডিআইটি রোড, Merul Badda, Gulshan, Dhaka, Dhaka Metropolitan, Dhaka District, Dhaka Division, 1029, Bangladesh', 23.773207, 90.424537, '0123142365', 'approved', '2026-12-13 01:40:59', '2026-12-13 02:38:53', 4, 'Security guard at the gate, educational institution', '8 AM - 8 PM'),
(6, 1, 'Square Hospital Emergency', 'hospital', '24/7 emergency medical care and well-lit ambulance bay.', '18/F Bir Uttam Qazi Nuruzzaman Sarak, Panthapath, Dhaka', 23.7529, 90.3815, '10616', 'approved', '2026-12-13 01:50:47', '2026-12-13 01:50:47', NULL, NULL, NULL),
(7, 1, 'BRAC University Security Gate', 'women_help_desk', '24-hour campus security and safe waiting area.', 'Kha 224 Bir Uttam Rafiqul Islam Ave, Merul Badda, Dhaka', 23.7726, 90.4253, '09638464646', 'approved', '2026-12-13 01:50:47', '2026-12-13 01:50:47', NULL, NULL, NULL),
(8, 1, 'Popular Diagnostic 24h Pharmacy', 'pharmacy', 'Open late night near Science Lab intersection.', 'Road 2, Dhanmondi, Dhaka', 23.7392, 90.3812, '01711000002', 'approved', '2026-12-13 01:50:47', '2026-12-19 09:08:57', NULL, NULL, NULL),
(9, NULL, 'btv tv station', 'shelter', NULL, 'Banasree-Hatirjheel U Loop, Daspara, Ulon, Rampura, Dhaka, Dhaka Metropolitan, Dhaka District, Dhaka Division, 1219, Bangladesh', 23.766359, 90.422813, '01235658623', 'pending', '2026-12-19 09:14:23', '2026-12-19 09:14:23', 1, 'Well lit, sceurity guard at the door.', '8 AM - 5 PM');

-- --------------------------------------------------------
-- Table structure for table `safety_categories`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `safety_categories`;
CREATE TABLE `safety_categories` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `description` LONGTEXT NULL DEFAULT NULL,
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `safety_categories` (7 rows)
INSERT INTO `safety_categories` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Harassment', NULL, '2026-12-13 01:50:46', '2026-12-13 01:50:46'),
(2, 'Theft', NULL, '2026-12-13 01:50:46', '2026-12-13 01:50:46'),
(3, 'Unsafe Area', NULL, '2026-12-13 01:50:46', '2026-12-13 01:50:46'),
(4, 'Poor Lighting', NULL, '2026-12-13 01:50:46', '2026-12-13 01:50:46'),
(5, 'Suspicious Activity', NULL, '2026-12-13 01:50:46', '2026-12-13 01:50:46'),
(6, 'Road Safety', NULL, '2026-12-13 01:50:46', '2026-12-13 01:50:46'),
(7, 'Other', NULL, '2026-12-13 01:50:46', '2026-12-13 01:50:46');

-- --------------------------------------------------------
-- Table structure for table `safety_reports`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `safety_reports`;
CREATE TABLE `safety_reports` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `category_id` INT NOT NULL,
  `description` LONGTEXT NOT NULL,
  `latitude` DECIMAL(12,6) NOT NULL,
  `longitude` DECIMAL(12,6) NOT NULL,
  `address` VARCHAR(255) NULL DEFAULT NULL,
  `status` VARCHAR(255) NOT NULL DEFAULT 'pending',
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  `incident_date` DATE NULL DEFAULT NULL,
  `incident_time` TIME NULL DEFAULT NULL,
  `severity` INT NULL DEFAULT NULL,
  `original_description` LONGTEXT NULL DEFAULT NULL,
  `ai_edited` INT NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `safety_reports` (17 rows)
INSERT INTO `safety_reports` (`id`, `user_id`, `category_id`, `description`, `latitude`, `longitude`, `address`, `status`, `created_at`, `updated_at`, `incident_date`, `incident_time`, `severity`, `original_description`, `ai_edited`) VALUES
(1, 1, 4, 'Streetlights out along the lake side path.', 23.7461, 90.3742, 'Dhanmondi Lake Road, Dhanmondi, Dhaka', 'verified', '2026-12-12 18:32:18', '2026-12-12 18:32:18', '2026-12-10', '22:15', 2, NULL, 0),
(2, 1, 1, 'Verbal harassment near the bus stop after dark.', 23.7465, 90.376, 'Satmasjid Road, Dhanmondi, Dhaka', 'verified', '2026-12-12 18:32:18', '2026-12-12 18:32:18', '2026-12-08', '21:40', 5, NULL, 0),
(3, 1, 2, 'Phone snatched from a rickshaw passenger.', 23.7508, 90.3721, 'Road 27, Dhanmondi, Dhaka', 'verified', '2026-12-12 18:32:19', '2026-12-12 18:32:19', '2026-12-05', '20:30', 4, NULL, 0),
(4, 1, 5, 'Group loitering near the closed shops.', 23.7433, 90.3769, 'Road 5, Dhanmondi, Dhaka', 'verified', '2026-12-12 18:32:19', '2026-12-12 18:32:19', '2026-12-01', '23:05', 3, NULL, 0),
(5, 1, 4, 'Very dark underpass near Science Lab.', 23.7392, 90.3812, 'Science Lab, Dhanmondi, Dhaka', 'verified', '2026-12-12 18:32:19', '2026-12-13 02:50:08', '2026-12-11', '19:50', 2, NULL, 0),
(6, 1, 2, 'Bag snatching reported near the Mirpur 10 flyover.', 23.8069, 90.3687, 'Mirpur 10, Dhaka', 'verified', '2026-12-12 18:32:19', '2026-12-12 18:32:19', '2026-12-09', '20:10', 4, NULL, 0),
(7, 1, 3, 'Isolated stretch with no shops after 9 PM.', 23.8186, 90.3659, 'Mirpur 11, Dhaka', 'verified', '2026-12-12 18:32:20', '2026-12-12 18:32:20', '2026-12-04', '21:20', 3, NULL, 0),
(8, 1, 6, 'Open manhole near the market entrance.', 23.8275, 90.3662, 'Mirpur 12, Dhaka', 'verified', '2026-12-12 18:32:20', '2026-12-12 18:32:20', '2026-12-07', '10:30', 3, NULL, 0),
(9, 1, 6, 'Broken footpath tiles, hard to walk at night.', 23.7925, 90.4078, 'Gulshan 2, Dhaka', 'verified', '2026-12-12 18:32:20', '2026-12-12 18:32:20', '2026-12-06', '18:45', 3, NULL, 0),
(10, 1, 4, 'Dim lighting on the service road.', 23.7806, 90.4167, 'Gulshan 1, Dhaka', 'verified', '2026-12-12 18:32:20', '2026-12-12 18:32:20', '2026-12-03', '22:00', 2, NULL, 0),
(11, 1, 1, 'Catcalling near the Sector 7 park.', 23.8759, 90.3795, 'Sector 7, Uttara, Dhaka', 'verified', '2026-12-12 18:32:20', '2026-12-12 18:32:20', '2026-12-11', '21:55', 5, NULL, 0),
(12, 1, 5, 'Motorbike following pedestrians.', 23.87, 90.399, 'Sector 10, Uttara, Dhaka', 'verified', '2026-12-12 18:32:20', '2026-12-12 18:32:20', '2026-12-02', '23:30', 3, NULL, 0),
(13, 1, 3, 'Empty road near the lakeside after midnight.', 23.865, 90.401, 'Sector 4, Uttara, Dhaka', 'verified', '2026-12-12 18:32:21', '2026-12-12 18:32:21', '2026-11-29', '00:30', 3, NULL, 0),
(14, 1, 2, 'Pickpocketing at the crowded bus stop.', 23.7726, 90.4253, 'Merul Badda, Dhaka', 'verified', '2026-12-12 18:32:21', '2026-12-12 18:32:21', '2026-12-08', '17:30', 4, NULL, 0),
(15, 1, 1, 'Harassment reported near the overpass.', 23.781, 90.426, 'Badda, Dhaka', 'verified', '2026-12-12 18:32:21', '2026-12-12 18:32:21', '2026-11-30', '21:10', 5, NULL, 0),
(16, 1, 4, 'Broken lights near the Link Road underpass.', 23.78, 90.419, 'Link Road, Badda, Dhaka', 'pending', '2026-12-12 18:32:21', '2026-12-12 18:32:21', '2026-12-07', '20:40', 2, NULL, 0),
(17, 4, 3, 'someone tried to follow me and grab me', 23.7378917, 90.4016195, '23.73789, 90.40162', 'pending', '2026-12-13 02:49:45', '2026-12-13 02:49:45', '2026-12-13', '08:48', 3, NULL, 0);

-- --------------------------------------------------------
-- Table structure for table `saved_routes`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `saved_routes`;
CREATE TABLE `saved_routes` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `start_location` VARCHAR(255) NOT NULL,
  `destination` VARCHAR(255) NOT NULL,
  `travel_mode` VARCHAR(255) NOT NULL,
  `distance_km` DECIMAL(12,6) NOT NULL,
  `estimated_duration_minutes` INT NOT NULL,
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `sessions`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` VARCHAR(255) NOT NULL,
  `user_id` INT NULL DEFAULT NULL,
  `ip_address` VARCHAR(255) NULL DEFAULT NULL,
  `user_agent` LONGTEXT NULL DEFAULT NULL,
  `payload` LONGTEXT NOT NULL,
  `last_activity` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `sessions` (2 rows)
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('Al33wXgp4kaeE9d3ZnKSX9dHGTciQmNza6iDBuAa', 8, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJ0VlExNFNoZU1GTEdMVEVOUXNva2o5QTdIY1lhcWwwTzhYajlpMVRWIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2Rhc2hib2FyZCIsInJvdXRlIjoiZGFzaGJvYXJkIn0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjo4LCJwYXNzd29yZF9oYXNoX3dlYiI6ImUwYTI3ZDQ5MDI3MmNkZDI5YmUxNGFkYjkyMzYzMGNiYzk2ODFlY2JlNjJhNTBhNjZhZDJlMzM1MTIxMTkyNmMiLCJhcGlfdG9rZW4iOiI5fGpvdFVrUURndUc2WTVDcDVFcE1leXFzY3VEcG1wTllpaEpzeXlzdkQyNjlkOTJjMiJ9', 1798143366),
('6sihVmoPELbq88M1pkdE4dShU4d4S87QxRERptZX', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJMNGJRR1dDZmtqZ1ZUSWVjZkY5U3NPUmZLUU9lZmU3b1N2aTJuRzgzIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9hcGlcL3RyYWNrXC9IWGc2TzlQdzRhTTJRakdrcmhsYjRBbml0dG5nbUVGSndEeG1ueHFGIiwicm91dGUiOm51bGx9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1798143105);

-- --------------------------------------------------------
-- Table structure for table `sos_alerts`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `sos_alerts`;
CREATE TABLE `sos_alerts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `trip_id` INT NULL DEFAULT NULL,
  `user_id` INT NOT NULL,
  `latitude` DECIMAL(12,6) NULL DEFAULT NULL,
  `longitude` DECIMAL(12,6) NULL DEFAULT NULL,
  `message` LONGTEXT NULL DEFAULT NULL,
  `status` VARCHAR(255) NOT NULL DEFAULT 'active',
  `triggered_at` DATETIME NOT NULL,
  `resolved_at` DATETIME NULL DEFAULT NULL,
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  `alert_type` VARCHAR(255) NOT NULL DEFAULT 'sos',
  `escalation_count` INT NOT NULL DEFAULT '0',
  `last_escalated_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `sos_alerts` (2 rows)
INSERT INTO `sos_alerts` (`id`, `trip_id`, `user_id`, `latitude`, `longitude`, `message`, `status`, `triggered_at`, `resolved_at`, `created_at`, `updated_at`, `alert_type`, `escalation_count`, `last_escalated_at`) VALUES
(1, NULL, 1, 23.8103, 90.4125, 'DEMO: Sample SOS alert for testing the Alert Log.', 'resolved', '2026-12-11 01:50:46', '2026-12-11 02:00:46', '2026-12-13 01:50:46', '2026-12-13 01:50:46', 'sos', 0, NULL),
(2, NULL, 1, 23.7806, 90.407, 'DEMO: Sample missed check-in alert for testing.', 'active', '2026-12-12 01:50:46', NULL, '2026-12-13 01:50:46', '2026-12-13 01:50:46', 'missed_checkin', 0, NULL);

-- --------------------------------------------------------
-- Table structure for table `sos_preferences`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `sos_preferences`;
CREATE TABLE `sos_preferences` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `preset_message` LONGTEXT NULL DEFAULT NULL,
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `sos_preferences` (3 rows)
INSERT INTO `sos_preferences` (`id`, `user_id`, `preset_message`, `created_at`, `updated_at`) VALUES
(1, 4, 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', '2026-12-19 09:24:03', '2026-12-19 09:24:03'),
(2, 7, 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', '2026-12-20 05:16:10', '2026-12-20 05:16:10'),
(3, 8, 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', '2026-12-24 20:12:51', '2026-12-24 20:12:51');

-- --------------------------------------------------------
-- Table structure for table `trip_locations`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `trip_locations`;
CREATE TABLE `trip_locations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `trip_id` INT NOT NULL,
  `latitude` DECIMAL(12,6) NOT NULL,
  `longitude` DECIMAL(12,6) NOT NULL,
  `accuracy` DECIMAL(12,6) NULL DEFAULT NULL,
  `recorded_at` DATETIME NOT NULL,
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `trip_shares`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `trip_shares`;
CREATE TABLE `trip_shares` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `trip_id` INT NOT NULL,
  `trusted_contact_id` INT NOT NULL,
  `token_hash` VARCHAR(255) NOT NULL,
  `expires_at` DATETIME NOT NULL,
  `accessed_at` DATETIME NULL DEFAULT NULL,
  `acknowledged_at` DATETIME NULL DEFAULT NULL,
  `revoked_at` DATETIME NULL DEFAULT NULL,
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `trips`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `trips`;
CREATE TABLE `trips` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `start_location` VARCHAR(255) NOT NULL,
  `destination` VARCHAR(255) NOT NULL,
  `start_latitude` DECIMAL(12,6) NULL DEFAULT NULL,
  `start_longitude` DECIMAL(12,6) NULL DEFAULT NULL,
  `destination_latitude` DECIMAL(12,6) NULL DEFAULT NULL,
  `destination_longitude` DECIMAL(12,6) NULL DEFAULT NULL,
  `started_at` DATETIME NULL DEFAULT NULL,
  `expected_arrival` DATETIME NULL DEFAULT NULL,
  `ended_at` DATETIME NULL DEFAULT NULL,
  `status` VARCHAR(255) NOT NULL DEFAULT 'planned',
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  `travel_mode` VARCHAR(255) NULL DEFAULT NULL,
  `distance_km` DECIMAL(12,6) NULL DEFAULT NULL,
  `estimated_duration_minutes` INT NULL DEFAULT NULL,
  `tracking_token` VARCHAR(255) NULL DEFAULT NULL,
  `last_latitude` DECIMAL(12,6) NULL DEFAULT NULL,
  `last_longitude` DECIMAL(12,6) NULL DEFAULT NULL,
  `last_location_at` DATETIME NULL DEFAULT NULL,
  `route_polyline` LONGTEXT NULL DEFAULT NULL,
  `checkin_contact_ids` LONGTEXT NULL DEFAULT NULL,
  `checkin_grace_seconds` INT NULL DEFAULT NULL,
  `checkin_reminded_at` DATETIME NULL DEFAULT NULL,
  `checkin_alerted_at` DATETIME NULL DEFAULT NULL,
  `checkin_delivery` LONGTEXT NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `trips` (1 rows)
INSERT INTO `trips` (`id`, `user_id`, `start_location`, `destination`, `start_latitude`, `start_longitude`, `destination_latitude`, `destination_longitude`, `started_at`, `expected_arrival`, `ended_at`, `status`, `created_at`, `updated_at`, `travel_mode`, `distance_km`, `estimated_duration_minutes`, `tracking_token`, `last_latitude`, `last_longitude`, `last_location_at`, `route_polyline`, `checkin_contact_ids`, `checkin_grace_seconds`, `checkin_reminded_at`, `checkin_alerted_at`, `checkin_delivery`) VALUES
(1, 8, 'Green Road Staff Quarter, Gate 1, Kalabagan Area, Dhaka, Dhaka Division, Bangladesh', 'Azimpur Etimkhana Road, Azimpur, Dhaka, Dhaka Division, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-24 20:11:11', '2026-12-24 20:11:11', '2026-12-24 20:12:03', 'completed', '2026-12-24 20:11:11', '2026-12-24 20:12:03', 'car', 2.94, 5, NULL, NULL, NULL, NULL, NULL, '[]', 30, NULL, NULL, NULL);

-- --------------------------------------------------------
-- Table structure for table `trusted_contact_devices`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `trusted_contact_devices`;
CREATE TABLE `trusted_contact_devices` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `trusted_contact_id` INT NOT NULL,
  `fcm_token` LONGTEXT NOT NULL,
  `device_name` VARCHAR(255) NULL DEFAULT NULL,
  `last_used_at` DATETIME NULL DEFAULT NULL,
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `trusted_contact_verifications`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `trusted_contact_verifications`;
CREATE TABLE `trusted_contact_verifications` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `trusted_contact_id` INT NOT NULL,
  `otp_hash` VARCHAR(255) NOT NULL,
  `expires_at` DATETIME NOT NULL,
  `attempts` INT NOT NULL DEFAULT '0',
  `verified_at` DATETIME NULL DEFAULT NULL,
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `trusted_contact_verifications` (4 rows)
INSERT INTO `trusted_contact_verifications` (`id`, `trusted_contact_id`, `otp_hash`, `expires_at`, `attempts`, `verified_at`, `created_at`, `updated_at`) VALUES
(1, 3, '$2y$12$YGPDjFISFs7cjaGC0zHXoOtQowoRTrmkZSlflO6YSxSHxZAZEMxzG', '2026-12-13 05:26:59', 0, NULL, '2026-12-13 05:24:59', '2026-12-13 05:24:59'),
(2, 4, '$2y$12$OVkePi0DeQIjhVHgYPI5K./wR1PlX5JoBZeUo/gNHVPoiXtgDsC3a', '2026-12-19 09:23:31', 0, '2026-12-19 09:23:31', '2026-12-19 09:21:31', '2026-12-19 09:23:31'),
(3, 5, '$2y$12$39Ox7H1OAf.S7w8UyahWOO/KriBuL9GEUhBLLQBbON78uMPCEKnFK', '2026-12-20 05:17:00', 0, '2026-12-20 05:15:44', '2026-12-20 05:15:00', '2026-12-20 05:15:44'),
(4, 6, '$2y$12$1AB9Xo91nN52PwIh7iE59uDDcE9X3jrh1q94PuBgkh5WHnHotygt.', '2026-12-24 18:03:34', 0, '2026-12-24 18:03:11', '2026-12-24 18:01:34', '2026-12-24 18:03:11');

-- --------------------------------------------------------
-- Table structure for table `trusted_contacts`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `trusted_contacts`;
CREATE TABLE `trusted_contacts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NULL DEFAULT NULL,
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  `relationship` VARCHAR(255) NULL DEFAULT NULL,
  `priority_order` INT NOT NULL DEFAULT '1',
  `is_selected_for_sos` INT NOT NULL DEFAULT '1',
  `phone_verified_at` DATETIME NULL DEFAULT NULL,
  `push_registration_token_hash` VARCHAR(255) NULL DEFAULT NULL,
  `push_registration_expires_at` DATETIME NULL DEFAULT NULL,
  `telegram_chat_id` VARCHAR(255) NULL DEFAULT NULL,
  `telegram_linked_at` DATETIME NULL DEFAULT NULL,
  `telegram_link_token_hash` VARCHAR(255) NULL DEFAULT NULL,
  `telegram_link_expires_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `trusted_contacts` (6 rows)
INSERT INTO `trusted_contacts` (`id`, `user_id`, `name`, `phone`, `email`, `created_at`, `updated_at`, `relationship`, `priority_order`, `is_selected_for_sos`, `phone_verified_at`, `push_registration_token_hash`, `push_registration_expires_at`, `telegram_chat_id`, `telegram_linked_at`, `telegram_link_token_hash`, `telegram_link_expires_at`) VALUES
(1, 1, 'Demo Trusted Contact 1', '+8801700000001', NULL, '2026-12-13 01:50:46', '2026-12-13 01:50:46', 'Family', 1, 1, '2026-12-13 01:50:46', NULL, NULL, NULL, NULL, NULL, NULL),
(2, 1, 'Demo Trusted Contact 2', '+8801700000002', NULL, '2026-12-13 01:50:46', '2026-12-13 01:50:46', 'Friend', 2, 1, '2026-12-13 01:50:46', NULL, NULL, NULL, NULL, NULL, NULL),
(3, 5, 'Sarah Gomez', '+8801621363153', 'sarahgomaez16@gmail.com', '2026-12-13 05:24:06', '2026-12-13 05:24:06', 'friend', 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(4, 4, 'Reilynn Frost', '+8801755752388', 'rey.frost.16@gmail.com', '2026-12-19 09:17:51', '2026-12-19 09:24:03', 'friend', 1, 1, '2026-12-19 09:23:31', NULL, NULL, NULL, NULL, NULL, NULL),
(5, 7, 'Reilynn Frost', '+8801550673991', 'frost.hikari.26@gmail.com', '2026-12-20 05:09:00', '2026-12-20 05:16:10', 'family', 1, 1, '2026-12-20 05:15:44', NULL, NULL, NULL, NULL, NULL, NULL),
(6, 8, 'Fouzia rasna', '+8801755752388', 'rasnafriha26@gmail.com', '2026-12-24 18:01:26', '2026-12-24 20:13:15', 'family', 1, 1, '2026-12-24 18:03:11', NULL, NULL, NULL, NULL, '61afca99ead238e026d14ac80253824c9d1b182b124b1a042802ae2b50262cf0', '2026-12-25 20:13:15');

-- --------------------------------------------------------
-- Table structure for table `users`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `email_verified_at` DATETIME NULL DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `remember_token` VARCHAR(255) NULL DEFAULT NULL,
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  `phone` VARCHAR(255) NOT NULL,
  `role` VARCHAR(255) NOT NULL DEFAULT 'commuter',
  `weekly_digest_enabled` INT NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `users` (8 rows)
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `phone`, `role`, `weekly_digest_enabled`) VALUES
(1, 'Test User', 'test@example.com', NULL, '$2y$12$OXK3jR0jxbjGS5wKh.La2uCr3QhLoLmIIVENlfhbyjBb8cuLSUL.q', NULL, '2026-12-05 12:48:32', '2026-12-05 12:48:32', '01700000000', 'admin', 0),
(2, 'Reilynn Frost', 'rey.frost.16@gmail.com', NULL, '$2y$12$5wkAVQFldnIMOPWGoz3FLes1SFXPLsl4pdLNlF7zwLlOvPAh661cy', NULL, '2026-12-05 12:52:00', '2026-12-05 12:52:00', '01314252543', 'commuter', 0),
(3, 'Reilynn Frost', 'frost.hikari.26@gmail.com', NULL, '$2y$12$74uRq0a/gZFQ3yAjA2wFjOuJY3oE8o/VF1v9bxRnUG9mjWKGXa8Sq', NULL, '2026-12-10 06:50:45', '2026-12-10 06:50:45', '01314252651', 'commuter', 0),
(4, 'Fouzia rasna', 'rasnafriha26@gmail.com', NULL, '$2y$12$gf44OHjcsA.mzjjqP6kOiOev0o2rncR.HJXYIFfKPzOONXPQmYsAa', NULL, '2026-12-12 18:13:10', '2026-12-12 18:13:10', '01621363153', 'commuter', 0),
(5, 'Fouzia Fariha', 'fouziarasna20@gmail.com', NULL, '$2y$12$7yyS9pCsQLET1I4gx1y4mOZoCNbraH2nKzJCHmKOf9VhS9cyvY9jm', NULL, '2026-12-13 05:23:23', '2026-12-13 05:23:23', '01362594265', 'commuter', 0),
(6, 'Farhan Fuad', 'farhan.fuad.12@gmail.com', NULL, '$2y$12$2UNt/a6oAB.ZQs2ifNCFtuKNU1Q9B3YqsdQVvG3fhnAxMTAVakrQe', NULL, '2026-12-19 09:02:27', '2026-12-19 09:02:27', '01232123023', 'commuter', 0),
(7, 'Hikari Frost', 'asiakhatun1980@gmail.com', NULL, '$2y$12$rutC.R4wHw/3jdyk/yCvCOQj7O8ivHyUb05En5yjjoSOSsoaLBPvm', NULL, '2026-12-20 05:07:51', '2026-12-20 05:07:51', '01755752388', 'commuter', 0),
(8, 'Asia Khatun', 'asia018160@gmail.com', NULL, '$2y$12$MDrZOZqoTlj5B.PJErMcOeHc5VqXaDPSWyHpQ3qtNJwiDY.At4Cke', NULL, '2026-12-24 17:50:16', '2026-12-24 17:50:16', '01816011336', 'commuter', 0);

SET FOREIGN_KEY_CHECKS = 1;
