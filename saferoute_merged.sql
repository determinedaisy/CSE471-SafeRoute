-- SafeRoute merged database: four source dumps, 25 December 2026.
-- PRIVATE: includes account password hashes and personal contact/location data.
-- Import only into a NEW database; do not run on a production or existing merged database.
-- No DROP, TRUNCATE or REPLACE queries. Stop all SafeRoute background workers before importing.
SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';
SET NAMES utf8mb4;
SET time_zone = '+00:00';
CREATE DATABASE `saferoute_merged` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `saferoute_merged`;

CREATE TABLE `activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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

CREATE TABLE `report_custom_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `report_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(60) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `report_verifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `report_id` bigint(20) UNSIGNED NOT NULL,
  `verified_by` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(255) NOT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `safety_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `safety_consents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `share_location` tinyint(1) NOT NULL DEFAULT 0,
  `email_requests` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `safety_location_pings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `latitude` decimal(10,7) NOT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `recorded_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `safety_notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `report_id` bigint(20) UNSIGNED DEFAULT NULL,
  `type` varchar(30) NOT NULL,
  `title` varchar(255) NOT NULL,
  `body` text NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `emailed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `safety_point_events` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `report_id` bigint(20) UNSIGNED DEFAULT NULL,
  `type` varchar(30) NOT NULL,
  `points` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `safety_reports` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `custom_category` varchar(60) DEFAULT NULL,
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

CREATE TABLE `safety_report_confirmations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `report_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `decision` varchar(10) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `safety_top_reporter_approvals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `report_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `safety_user_profiles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `points` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `verified_reports` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `confirmations_given` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `false_reports` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `suspended_until` timestamp NULL DEFAULT NULL,
  `suspension_reason` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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

CREATE TABLE `sos_preferences` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `preset_message` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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

CREATE TABLE `trusted_contact_devices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `trusted_contact_id` bigint(20) UNSIGNED NOT NULL,
  `fcm_token` text NOT NULL,
  `device_name` varchar(255) DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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

ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `activity_logs_user_id_foreign` (`user_id`);
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `notifications_acknowledgement_token_hash_unique` (`acknowledgement_token_hash`),
  ADD KEY `notifications_user_id_foreign` (`user_id`),
  ADD KEY `notifications_trip_id_foreign` (`trip_id`),
  ADD KEY `notifications_sos_alert_id_foreign` (`sos_alert_id`),
  ADD KEY `notifications_trusted_contact_id_foreign` (`trusted_contact_id`);
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);
ALTER TABLE `report_custom_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `report_custom_categories_report_id_unique` (`report_id`);
ALTER TABLE `report_verifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `report_verifications_report_id_foreign` (`report_id`),
  ADD KEY `report_verifications_verified_by_foreign` (`verified_by`);
ALTER TABLE `safety_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `safety_categories_name_unique` (`name`);
ALTER TABLE `safety_consents`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `safety_consents_user_id_unique` (`user_id`);
ALTER TABLE `safety_location_pings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `safety_location_pings_recorded_at_index` (`recorded_at`),
  ADD KEY `safety_location_pings_user_id_recorded_at_index` (`user_id`,`recorded_at`);
ALTER TABLE `safety_notifications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `safety_notifications_user_id_report_id_type_unique` (`user_id`,`report_id`,`type`),
  ADD KEY `safety_notifications_report_id_foreign` (`report_id`),
  ADD KEY `safety_notifications_user_id_read_at_index` (`user_id`,`read_at`);
ALTER TABLE `safety_point_events`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `safety_point_events_user_id_report_id_type_unique` (`user_id`,`report_id`,`type`),
  ADD KEY `safety_point_events_report_id_foreign` (`report_id`);
ALTER TABLE `safety_reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `safety_reports_user_id_foreign` (`user_id`),
  ADD KEY `safety_reports_category_id_foreign` (`category_id`),
  ADD KEY `safety_reports_incident_date_index` (`incident_date`);
ALTER TABLE `safety_report_confirmations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `safety_report_confirmations_report_id_user_id_unique` (`report_id`,`user_id`),
  ADD KEY `safety_report_confirmations_user_id_foreign` (`user_id`);
ALTER TABLE `safety_top_reporter_approvals`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `safety_top_reporter_approvals_report_id_user_id_unique` (`report_id`,`user_id`),
  ADD KEY `safety_top_reporter_approvals_user_id_foreign` (`user_id`);
ALTER TABLE `safety_user_profiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `safety_user_profiles_user_id_unique` (`user_id`);
ALTER TABLE `safe_places`
  ADD PRIMARY KEY (`id`),
  ADD KEY `safe_places_approved_by_foreign` (`approved_by`),
  ADD KEY `safe_places_suggested_by_index` (`suggested_by`);
ALTER TABLE `saved_routes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `saved_routes_user_id_foreign` (`user_id`);
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);
ALTER TABLE `sos_alerts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sos_alerts_trip_id_foreign` (`trip_id`),
  ADD KEY `sos_alerts_user_id_foreign` (`user_id`);
ALTER TABLE `sos_preferences`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sos_preferences_user_id_unique` (`user_id`);
ALTER TABLE `trips`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `trips_tracking_token_unique` (`tracking_token`),
  ADD KEY `trips_user_id_foreign` (`user_id`);
ALTER TABLE `trip_locations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `trip_locations_trip_id_foreign` (`trip_id`);
ALTER TABLE `trip_shares`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `trip_shares_token_hash_unique` (`token_hash`),
  ADD KEY `trip_shares_trip_id_foreign` (`trip_id`),
  ADD KEY `trip_shares_trusted_contact_id_foreign` (`trusted_contact_id`);
ALTER TABLE `trusted_contacts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `trusted_contacts_push_registration_token_hash_unique` (`push_registration_token_hash`),
  ADD KEY `trusted_contacts_user_id_foreign` (`user_id`),
  ADD KEY `trusted_contacts_telegram_link_token_hash_index` (`telegram_link_token_hash`);
ALTER TABLE `trusted_contact_devices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `trusted_contact_devices_fcm_token_unique` (`fcm_token`) USING HASH,
  ADD KEY `trusted_contact_devices_trusted_contact_id_foreign` (`trusted_contact_id`);
ALTER TABLE `trusted_contact_verifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `trusted_contact_verifications_trusted_contact_id_foreign` (`trusted_contact_id`);
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_phone_unique` (`phone`);
ALTER TABLE `activity_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=195;
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;
ALTER TABLE `report_custom_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
ALTER TABLE `report_verifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
ALTER TABLE `safety_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
ALTER TABLE `safety_consents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
ALTER TABLE `safety_location_pings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
ALTER TABLE `safety_notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
ALTER TABLE `safety_point_events`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
ALTER TABLE `safety_reports`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;
ALTER TABLE `safety_report_confirmations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
ALTER TABLE `safety_top_reporter_approvals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
ALTER TABLE `safety_user_profiles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
ALTER TABLE `safe_places`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
ALTER TABLE `saved_routes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
ALTER TABLE `sos_alerts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=104;
ALTER TABLE `sos_preferences`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
ALTER TABLE `trips`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;
ALTER TABLE `trip_locations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
ALTER TABLE `trip_shares`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
ALTER TABLE `trusted_contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;
ALTER TABLE `trusted_contact_devices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
ALTER TABLE `trusted_contact_verifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_sos_alert_id_foreign` FOREIGN KEY (`sos_alert_id`) REFERENCES `sos_alerts` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `notifications_trip_id_foreign` FOREIGN KEY (`trip_id`) REFERENCES `trips` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `notifications_trusted_contact_id_foreign` FOREIGN KEY (`trusted_contact_id`) REFERENCES `trusted_contacts` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
ALTER TABLE `report_custom_categories`
  ADD CONSTRAINT `report_custom_categories_report_id_foreign` FOREIGN KEY (`report_id`) REFERENCES `safety_reports` (`id`) ON DELETE CASCADE;
ALTER TABLE `report_verifications`
  ADD CONSTRAINT `report_verifications_report_id_foreign` FOREIGN KEY (`report_id`) REFERENCES `safety_reports` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `report_verifications_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;
ALTER TABLE `safety_consents`
  ADD CONSTRAINT `safety_consents_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
ALTER TABLE `safety_location_pings`
  ADD CONSTRAINT `safety_location_pings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
ALTER TABLE `safety_notifications`
  ADD CONSTRAINT `safety_notifications_report_id_foreign` FOREIGN KEY (`report_id`) REFERENCES `safety_reports` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `safety_notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
ALTER TABLE `safety_point_events`
  ADD CONSTRAINT `safety_point_events_report_id_foreign` FOREIGN KEY (`report_id`) REFERENCES `safety_reports` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `safety_point_events_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
ALTER TABLE `safety_reports`
  ADD CONSTRAINT `safety_reports_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `safety_categories` (`id`),
  ADD CONSTRAINT `safety_reports_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
ALTER TABLE `safety_report_confirmations`
  ADD CONSTRAINT `safety_report_confirmations_report_id_foreign` FOREIGN KEY (`report_id`) REFERENCES `safety_reports` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `safety_report_confirmations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
ALTER TABLE `safety_top_reporter_approvals`
  ADD CONSTRAINT `safety_top_reporter_approvals_report_id_foreign` FOREIGN KEY (`report_id`) REFERENCES `safety_reports` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `safety_top_reporter_approvals_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
ALTER TABLE `safety_user_profiles`
  ADD CONSTRAINT `safety_user_profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
ALTER TABLE `safe_places`
  ADD CONSTRAINT `safe_places_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;
ALTER TABLE `saved_routes`
  ADD CONSTRAINT `saved_routes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
ALTER TABLE `sos_alerts`
  ADD CONSTRAINT `sos_alerts_trip_id_foreign` FOREIGN KEY (`trip_id`) REFERENCES `trips` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `sos_alerts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
ALTER TABLE `sos_preferences`
  ADD CONSTRAINT `sos_preferences_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
ALTER TABLE `trips`
  ADD CONSTRAINT `trips_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
ALTER TABLE `trip_locations`
  ADD CONSTRAINT `trip_locations_trip_id_foreign` FOREIGN KEY (`trip_id`) REFERENCES `trips` (`id`) ON DELETE CASCADE;
ALTER TABLE `trip_shares`
  ADD CONSTRAINT `trip_shares_trip_id_foreign` FOREIGN KEY (`trip_id`) REFERENCES `trips` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `trip_shares_trusted_contact_id_foreign` FOREIGN KEY (`trusted_contact_id`) REFERENCES `trusted_contacts` (`id`) ON DELETE CASCADE;
ALTER TABLE `trusted_contacts`
  ADD CONSTRAINT `trusted_contacts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
ALTER TABLE `trusted_contact_devices`
  ADD CONSTRAINT `trusted_contact_devices_trusted_contact_id_foreign` FOREIGN KEY (`trusted_contact_id`) REFERENCES `trusted_contacts` (`id`) ON DELETE CASCADE;
ALTER TABLE `trusted_contact_verifications`
  ADD CONSTRAINT `trusted_contact_verifications_trusted_contact_id_foreign` FOREIGN KEY (`trusted_contact_id`) REFERENCES `trusted_contacts` (`id`) ON DELETE CASCADE;

START TRANSACTION;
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
(16, '2026_12_04_110317_add_route_details_to_trips_table', 2),
(17, '2026_12_04_110318_create_saved_routes_table', 2),
(18, '2026_12_04_110838_create_personal_access_tokens_table', 3),
(19, '2026_12_05_123049_create_personal_access_tokens_table', 1),
(20, '2026_12_05_131058_create_personal_access_tokens_table', 2),
(21, '2026_12_05_143701_add_sos_fields_to_trusted_contacts_table', 4),
(22, '2026_12_05_143734_create_sos_preferences_table', 4),
(23, '2026_12_05_143740_create_trusted_contact_verifications_table', 4),
(24, '2026_12_05_144759_create_personal_access_tokens_table', 5),
(25, '2026_12_05_163001_add_alert_type_to_sos_alerts_table', 5),
(26, '2026_12_05_163112_add_acknowledged_at_to_notifications_table', 5),
(27, '2026_12_07_120000_add_incident_details_to_safety_reports_table', 6),
(28, '2026_12_11_132415_add_acknowledgement_fields_to_notifications_table', 7),
(29, '2026_12_12_180000_add_suggestion_details_to_safe_places_table', 11),
(30, '2026_12_15_040215_create_trusted_contact_devices_table', 8),
(31, '2026_12_15_042950_add_push_registration_fields_to_trusted_contacts_table', 8),
(32, '2026_12_15_052023_add_telegram_to_trusted_contacts_table', 8),
(33, '2026_12_15_190309_add_escalation_to_sos_alerts', 8),
(34, '2026_12_16_064331_add_tracking_to_trips_table', 8),
(35, '2026_12_16_120000_add_custom_category_to_safety_reports_table', 6),
(36, '2026_12_16_130000_create_report_custom_categories_table', 12),
(37, '2026_12_16_230000_add_route_polyline_to_trips_table', 9),
(38, '2026_12_17_120000_add_checkin_fields_to_trips_table', 10),
(39, '2026_12_18_100000_create_safety_user_profiles_table', 12),
(40, '2026_12_18_100100_create_safety_point_events_table', 12);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(41, '2026_12_18_110000_create_safety_confirmation_tables', 12),
(42, '2026_12_19_150000_add_weekly_digest_enabled_to_users_table', 11),
(43, '2026_12_23_190215_create_safety_top_reporter_approvals_table', 12);
INSERT INTO `safety_categories` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Harassment', NULL, '2026-12-25 09:45:53', '2026-12-25 09:45:53'),
(2, 'Theft', NULL, '2026-12-25 09:45:53', '2026-12-25 09:45:53'),
(3, 'Unsafe Area', NULL, '2026-12-25 09:45:53', '2026-12-25 09:45:53'),
(4, 'Poor Lighting', NULL, '2026-12-25 09:45:53', '2026-12-25 09:45:53'),
(5, 'Suspicious Activity', NULL, '2026-12-25 09:45:53', '2026-12-25 09:45:53'),
(6, 'Road Safety', NULL, '2026-12-25 09:45:53', '2026-12-25 09:45:53'),
(7, 'Other', NULL, '2026-12-25 09:45:53', '2026-12-25 09:45:53');
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`, `weekly_digest_enabled`) VALUES
(1, 'Nusrat Jahan', 'labiba.binte.arif@g.bracu.ac.bd', '+8801000000001', NULL, '$2y$12$yIlYck9JMEp44jFwOEjrPeLXn0R0Qqo2VFwlTtaCldP57XEsOkjx6', 'commuter', NULL, '2026-12-03 13:54:03', '2026-12-10 10:11:18', 0),
(2, 'Tanvir Ahmed', 'tanvir.ahmed@saferoute.test', '+8801000000002', NULL, '$2y$12$Fcm1llSl4UL6PR5pEKRoH.7sqrgTgjmCStMEJtO4x/eA4pZoMP2O6', 'commuter', NULL, '2026-12-03 13:54:03', '2026-12-07 03:18:54', 0),
(3, 'Sadia Rahman', 'sadia.rahman@saferoute.test', '+8801000000003', NULL, '$2y$12$9EZm7mGzNX/kVScqxYCHtOWWycpJsk0VHdPz41TXS/aw5F8nN2F4W', 'commuter', NULL, '2026-12-03 13:54:04', '2026-12-07 03:18:54', 0),
(4, 'Fahim Hasan', 'fahim.hasan@saferoute.test', '+8801000000004', NULL, '$2y$12$lESJ..n891UrLCaPDd6QnOLkUZ6d/72HT6O0lvTzQd4WgiDL.mAbK', 'commuter', NULL, '2026-12-03 13:54:04', '2026-12-07 03:18:54', 0),
(5, 'Ayesha Islam', 'ayesha.islam@saferoute.test', '+8801000000005', NULL, '$2y$12$3rS.4DvOy5ofX01cXrkszeZTxWFQLj2MWLOFJgiTFmlGYzAFt8Ixq', 'commuter', NULL, '2026-12-03 13:54:04', '2026-12-07 03:18:55', 0),
(6, 'Mahmud Hossain', 'mahmud.hossain@saferoute.test', '+8801000000006', NULL, '$2y$12$Pghv9Tilu7zDZpEnGosU9Ocrvj/HAje8SxJyfxByBLvFYXu9horfC', 'commuter', NULL, '2026-12-03 13:54:05', '2026-12-07 03:18:55', 0),
(7, 'Samia Akter', 'samia.akter@saferoute.test', '+8801000000007', NULL, '$2y$12$pSipo6O1RvG2aLbwqQTNu.2GyzgeuSi2oKnIAm8xktvPRiEgm9l3u', 'commuter', NULL, '2026-12-03 13:54:05', '2026-12-07 03:18:55', 0),
(8, 'Raihan Kabir', 'raihan.kabir@saferoute.test', '+8801000000008', NULL, '$2y$12$.AQvndhk2uppj6jR6DwT1ubi/C2SyeVwCtp6mxBMoEGF9iwxSKzui', 'commuter', NULL, '2026-12-03 13:54:05', '2026-12-07 03:18:55', 0),
(9, 'Farzana Noor', 'farzana.noor@saferoute.test', '+8801000000009', NULL, '$2y$12$SgaK4xcMn4u57Vy3sEn/ZehjOUNXoqDRgoA5Ge95r0t9lb6uyYwPa', 'commuter', NULL, '2026-12-03 13:54:05', '2026-12-07 03:18:56', 0),
(10, 'Arif Chowdhury', 'arif.chowdhury@saferoute.test', '+8801000000010', NULL, '$2y$12$yhAghlLcoTRtjBmIhQ4vP.XtiS55mzmRegInyF7nTWc85h2Vl6d.C', 'commuter', NULL, '2026-12-03 13:54:06', '2026-12-07 03:18:56', 0),
(11, 'Imran Hossain', 'imran.hossain@saferoute.test', '+8802000000001', NULL, '$2y$12$8VJtaPEiKRpHyAqvpthuD.rcRfl9zNSzj11BLnm9FFaNsGZ.Agdjq', 'admin', NULL, '2026-12-03 13:54:13', '2026-12-10 10:03:49', 0),
(12, 'Maliha Karim', 'maliha.karim@saferoute.test', '+8802000000002', NULL, '$2y$12$VSU/aMGsTjCF8vHFOqeHSuKAvhq7Z/x9SKFtOD/x6WWOKRWTTpS/y', 'admin', NULL, '2026-12-03 13:54:13', '2026-12-07 03:18:56', 0),
(13, 'Sabbir Ahmed', 'sabbir.ahmed@saferoute.test', '+8802000000003', NULL, '$2y$12$m/BI.oQ6KhuxcWLoxfXroOlfwZIdG/b2WBxKWtN6eEsBy1Q1kpUtq', 'admin', NULL, '2026-12-03 13:54:14', '2026-12-07 03:18:57', 0),
(14, 'Tanjina Sultana', 'tanjina.sultana@saferoute.test', '+8802000000004', NULL, '$2y$12$e6aD.Bu.EnPYAo7AHxYtFOpP5gvp1fR1y4iq8lCtbpyw.ZkTamzmK', 'admin', NULL, '2026-12-03 13:54:14', '2026-12-07 03:18:57', 0),
(15, 'Rezaul Islam', 'rezaul.islam@saferoute.test', '+8802000000005', NULL, '$2y$12$LZclAVFSGOHpcwRU/AlZxeepiZWT/BAMO4nNxqgkj72pYaEDuRjt2', 'admin', NULL, '2026-12-03 13:54:14', '2026-12-07 03:18:57', 0),
(16, 'Nabila Hasan', 'nabila.hasan@saferoute.test', '+8802000000006', NULL, '$2y$12$FITccgrFUHpl2QOvHiDMxuJJUD3pmVY4q509nJtJi7ST/h98D4ZB6', 'admin', NULL, '2026-12-03 13:54:15', '2026-12-07 03:18:58', 0),
(17, 'Shakib Rahman', 'shakib.rahman@saferoute.test', '+8802000000007', NULL, '$2y$12$ujyq.Ae6zPW1Qn2oHXHQluCB/t2grk0aNFfV3xNEREujbSw9Iqqf.', 'admin', NULL, '2026-12-03 13:54:15', '2026-12-07 03:18:58', 0),
(18, 'Mehedi Hassan', 'mehedi.hassan@saferoute.test', '+8802000000008', NULL, '$2y$12$usP.X4cp8jgwXLvgyHDuROQtGeS9CNGTXAxoB0bO.v9nJ6TgFqfFq', 'admin', NULL, '2026-12-03 13:54:15', '2026-12-07 03:18:58', 0),
(19, 'Tasnim Akter', 'tasnim.akter@saferoute.test', '+8802000000009', NULL, '$2y$12$ZjHcniLkoNVTYILqi/tX2.aXtnRqAwi9xykCUDm6mi582n/77u6/i', 'admin', NULL, '2026-12-03 13:54:15', '2026-12-07 03:18:58', 0),
(20, 'Faisal Mahmud', 'faisal.mahmud@saferoute.test', '+8802000000010', NULL, '$2y$12$isgEVEf/ZV9dLvPL2vHECOyD9osXaUB/r0KbiDdtQV9/PrcW5HVRK', 'admin', NULL, '2026-12-03 13:54:16', '2026-12-07 03:18:59', 0),
(21, 'Nusrat', 'nusrat.admin@saferoute.com', '+8801700000001', NULL, '$2y$12$bJ6P3/pQb2uXpjggr0NELeTsAGnGjJEXy//JyHTZOBpT627szCINC', 'commuter', NULL, '2026-12-03 14:07:11', '2026-12-03 14:07:11', 0),
(22, 'Pikachu', 'pikachu.admin@saferoute.com', '+8801700011195', NULL, '$2y$12$Cf.NgLkJU9Gngin1Gem5XOWeGKEL/IpUcANkfvpqaZApa06Yu7LA6', 'commuter', NULL, '2026-12-03 14:24:43', '2026-12-03 14:24:43', 0),
(23, 'Test Commuter', 'commuter01@example.com', '01712345678', NULL, '$2y$12$lch7.TM7b8gpJcIUnfLjQey2VXZgP1tAZXKr6XOsJhccko6xy8BXm', 'commuter', NULL, '2026-12-05 09:28:32', '2026-12-05 09:28:32', 0),
(24, 'Test User', 'test1675_unique@example.com', '01812345679', NULL, '$2y$12$Smopl2TmlbrM3u6hx5NpBOn81VYvNhCJU0KNeY5N5iA3wHE3E.zHC', 'commuter', NULL, '2026-12-05 11:20:20', '2026-12-05 11:20:20', 0),
(25, 'Test User', 'test@example.com', '01347114653', NULL, '$2y$12$m0h6YbpbcJIqWyg./Qpzs.Rr3nc4M9IOn9HIvkTYg3eebR/l1qlt6', 'commuter', NULL, '2026-12-05 12:16:17', '2026-12-05 12:59:30', 0),
(26, 'User Two', 'two@example.com', '01800000000', NULL, '$2y$12$xyouTWR0ySbbnphaTC0CBusPp7mynInTUVu1khB4.tu/ND7TEBtLa', 'commuter', NULL, '2026-12-05 08:06:23', '2026-12-23 12:58:43', 0),
(27, 'Moriarty', 'moriarty@gmail.com', '01789691170', NULL, '$2y$12$xyouTWR0ySbbnphaTC0CBusPp7mynInTUVu1khB4.tu/ND7TEBtLa', 'commuter', NULL, '2026-12-09 11:44:51', '2026-12-23 12:58:43', 0),
(28, 'abcd', 'abcd@gmail.com', '01967268087', NULL, '$2y$12$xyouTWR0ySbbnphaTC0CBusPp7mynInTUVu1khB4.tu/ND7TEBtLa', 'commuter', NULL, '2026-12-10 11:20:40', '2026-12-23 12:58:43', 0),
(29, 'Review Admin', 'admin@example.com', '01900000000', NULL, '$2y$12$xyouTWR0ySbbnphaTC0CBusPp7mynInTUVu1khB4.tu/ND7TEBtLa', 'admin', NULL, '2026-12-15 17:54:04', '2026-12-23 12:58:43', 0),
(30, 'Kafka Hibino', 'kafkahibino@gmail.com', '01999999999', NULL, '$2y$12$xyouTWR0ySbbnphaTC0CBusPp7mynInTUVu1khB4.tu/ND7TEBtLa', 'admin', NULL, '2026-12-15 18:05:38', '2026-12-23 12:58:43', 0),
(31, 'Hinata', 'hinata@gmail.com', '01777777777', NULL, '$2y$12$xyouTWR0ySbbnphaTC0CBusPp7mynInTUVu1khB4.tu/ND7TEBtLa', 'commuter', NULL, '2026-12-15 18:15:49', '2026-12-23 12:58:43', 0),
(32, 'Mahi', 'mahi@gmail.com', '01666666666', NULL, '$2y$12$xyouTWR0ySbbnphaTC0CBusPp7mynInTUVu1khB4.tu/ND7TEBtLa', 'commuter', NULL, '2026-12-19 10:45:54', '2026-12-23 12:58:43', 0),
(33, 'Akira', 'demo.commuter01@saferoute.test', '01890000001', NULL, '$2y$12$xyouTWR0ySbbnphaTC0CBusPp7mynInTUVu1khB4.tu/ND7TEBtLa', 'commuter', NULL, '2026-12-19 22:31:00', '2026-12-23 12:58:43', 0),
(34, 'Yuki', 'demo.commuter02@saferoute.test', '01890000002', NULL, '$2y$12$xyouTWR0ySbbnphaTC0CBusPp7mynInTUVu1khB4.tu/ND7TEBtLa', 'commuter', NULL, '2026-12-19 22:31:00', '2026-12-23 12:58:43', 0),
(35, 'Ren', 'demo.commuter03@saferoute.test', '01890000003', NULL, '$2y$12$xyouTWR0ySbbnphaTC0CBusPp7mynInTUVu1khB4.tu/ND7TEBtLa', 'commuter', NULL, '2026-12-19 22:31:00', '2026-12-23 12:58:43', 0),
(36, 'Sora', 'demo.commuter04@saferoute.test', '01890000004', NULL, '$2y$12$xyouTWR0ySbbnphaTC0CBusPp7mynInTUVu1khB4.tu/ND7TEBtLa', 'commuter', NULL, '2026-12-19 22:31:01', '2026-12-23 12:58:43', 0),
(37, 'Rei', 'demo.commuter05@saferoute.test', '01890000005', NULL, '$2y$12$xyouTWR0ySbbnphaTC0CBusPp7mynInTUVu1khB4.tu/ND7TEBtLa', 'commuter', NULL, '2026-12-19 22:31:01', '2026-12-23 12:58:43', 0),
(38, 'Aki', 'demo.commuter06@saferoute.test', '01890000006', NULL, '$2y$12$xyouTWR0ySbbnphaTC0CBusPp7mynInTUVu1khB4.tu/ND7TEBtLa', 'commuter', NULL, '2026-12-19 22:31:01', '2026-12-23 12:58:43', 0),
(39, 'Kaito', 'demo.commuter07@saferoute.test', '01890000007', NULL, '$2y$12$xyouTWR0ySbbnphaTC0CBusPp7mynInTUVu1khB4.tu/ND7TEBtLa', 'commuter', NULL, '2026-12-19 22:31:01', '2026-12-23 12:58:43', 0),
(40, 'Mika', 'demo.commuter08@saferoute.test', '01890000008', NULL, '$2y$12$xyouTWR0ySbbnphaTC0CBusPp7mynInTUVu1khB4.tu/ND7TEBtLa', 'commuter', NULL, '2026-12-19 22:31:01', '2026-12-23 12:58:43', 0);
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`, `weekly_digest_enabled`) VALUES
(41, 'Rin', 'demo.commuter09@saferoute.test', '01890000009', NULL, '$2y$12$xyouTWR0ySbbnphaTC0CBusPp7mynInTUVu1khB4.tu/ND7TEBtLa', 'commuter', NULL, '2026-12-19 22:31:02', '2026-12-23 12:58:43', 0),
(42, 'Anika', 'demo.bengali01@saferoute.test', '01890000011', NULL, '$2y$12$xyouTWR0ySbbnphaTC0CBusPp7mynInTUVu1khB4.tu/ND7TEBtLa', 'commuter', NULL, '2026-12-19 22:34:25', '2026-12-23 12:58:43', 0),
(43, 'Fahim', 'demo.bengali02@saferoute.test', '01890000012', NULL, '$2y$12$xyouTWR0ySbbnphaTC0CBusPp7mynInTUVu1khB4.tu/ND7TEBtLa', 'commuter', NULL, '2026-12-19 22:34:25', '2026-12-23 12:58:43', 0),
(44, 'Reilynn Frost', 'rey.frost.16@gmail.com', '01314252543', NULL, '$2y$12$5wkAVQFldnIMOPWGoz3FLes1SFXPLsl4pdLNlF7zwLlOvPAh661cy', 'commuter', NULL, '2026-12-05 12:52:00', '2026-12-05 12:52:00', 0),
(45, 'Reilynn Frost', 'frost.hikari.26@gmail.com', '01314252651', NULL, '$2y$12$74uRq0a/gZFQ3yAjA2wFjOuJY3oE8o/VF1v9bxRnUG9mjWKGXa8Sq', 'commuter', NULL, '2026-12-10 06:50:45', '2026-12-10 06:50:45', 0),
(46, 'Fouzia rasna', 'rasnafriha26@gmail.com', '01621363153', NULL, '$2y$12$gf44OHjcsA.mzjjqP6kOiOev0o2rncR.HJXYIFfKPzOONXPQmYsAa', 'commuter', NULL, '2026-12-12 18:13:10', '2026-12-12 18:13:10', 0),
(47, 'Fouzia Fariha', 'fouziarasna20@gmail.com', '01362594265', NULL, '$2y$12$7yyS9pCsQLET1I4gx1y4mOZoCNbraH2nKzJCHmKOf9VhS9cyvY9jm', 'commuter', NULL, '2026-12-13 05:23:23', '2026-12-13 05:23:23', 0),
(48, 'Farhan Fuad', 'farhan.fuad.12@gmail.com', '01232123023', NULL, '$2y$12$2UNt/a6oAB.ZQs2ifNCFtuKNU1Q9B3YqsdQVvG3fhnAxMTAVakrQe', 'commuter', NULL, '2026-12-19 09:02:27', '2026-12-19 09:02:27', 0),
(49, 'Hikari Frost', 'asiakhatun1980@gmail.com', '01755752388', NULL, '$2y$12$rutC.R4wHw/3jdyk/yCvCOQj7O8ivHyUb05En5yjjoSOSsoaLBPvm', 'commuter', NULL, '2026-12-20 05:07:51', '2026-12-20 05:07:51', 0),
(50, 'Asia Khatun', 'asia018160@gmail.com', '01816011336', NULL, '$2y$12$MDrZOZqoTlj5B.PJErMcOeHc5VqXaDPSWyHpQ3qtNJwiDY.At4Cke', 'commuter', NULL, '2026-12-24 17:50:16', '2026-12-24 17:50:16', 0);
INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `ip_address`, `created_at`, `updated_at`) VALUES
(1, 1, 'risk_summary', 'Risk summary for Dhanmondi (0 verified reports)', '127.0.0.1', '2026-12-25 09:25:20', '2026-12-25 09:25:20'),
(2, 1, 'risk_summary', 'Risk summary for Gulshan (0 verified reports)', '127.0.0.1', '2026-12-24 13:18:43', '2026-12-24 13:18:43'),
(3, 1, 'risk_summary', 'Risk summary for Gulshan (0 verified reports)', '127.0.0.1', '2026-12-24 13:18:44', '2026-12-24 13:18:44'),
(4, 1, 'risk_summary', 'Risk summary for Gulshan (0 verified reports)', '127.0.0.1', '2026-12-24 13:18:48', '2026-12-24 13:18:48'),
(5, 1, 'risk_summary', 'Risk summary for Gulshan (0 verified reports)', '127.0.0.1', '2026-12-24 13:18:49', '2026-12-24 13:18:49'),
(6, 46, 'risk_summary', 'Risk summary for Dhanmondi (0 verified reports)', '127.0.0.1', '2026-12-12 18:20:01', '2026-12-12 18:20:01'),
(7, 46, 'risk_summary', 'Risk summary for Dhanmondi (0 verified reports)', '127.0.0.1', '2026-12-12 18:20:03', '2026-12-12 18:20:03'),
(8, 46, 'risk_summary', 'Risk summary for Mirpur (3 verified reports)', '127.0.0.1', '2026-12-13 01:41:49', '2026-12-13 01:41:49'),
(9, 46, 'risk_summary', 'Risk summary for Dhanmondi (4 verified reports)', '127.0.0.1', '2026-12-13 01:41:58', '2026-12-13 01:41:58'),
(10, 46, 'risk_summary', 'Risk summary for Badda (2 verified reports)', '127.0.0.1', '2026-12-13 01:42:08', '2026-12-13 01:42:08'),
(11, 46, 'risk_summary', 'Risk summary for Badda (2 verified reports)', '127.0.0.1', '2026-12-13 01:42:31', '2026-12-13 01:42:31'),
(12, 46, 'risk_summary', 'Risk summary for Shantinagar (0 verified reports)', '127.0.0.1', '2026-12-13 01:42:55', '2026-12-13 01:42:55'),
(13, 46, 'risk_summary', 'Risk summary for Shantinagar (0 verified reports)', '127.0.0.1', '2026-12-13 01:42:56', '2026-12-13 01:42:56'),
(14, 46, 'risk_summary', 'Risk summary for Ramna (0 verified reports)', '127.0.0.1', '2026-12-13 02:42:44', '2026-12-13 02:42:44'),
(15, 46, 'risk_summary', 'Risk summary for Ramna (0 verified reports)', '127.0.0.1', '2026-12-13 02:42:47', '2026-12-13 02:42:47'),
(16, 46, 'risk_summary', 'Risk summary for ramna (0 verified reports)', '127.0.0.1', '2026-12-13 02:50:29', '2026-12-13 02:50:29'),
(17, 46, 'risk_summary', 'Risk summary for ramna (0 verified reports)', '127.0.0.1', '2026-12-13 02:50:31', '2026-12-13 02:50:31'),
(18, 47, 'risk_summary', 'Risk summary for Gulshan (2 verified reports)', '127.0.0.1', '2026-12-13 05:25:56', '2026-12-13 05:25:56'),
(19, 47, 'risk_summary', 'Risk summary for Khilgaon (0 verified reports)', '127.0.0.1', '2026-12-13 05:26:12', '2026-12-13 05:26:12'),
(20, 47, 'risk_summary', 'Risk summary for Khilgaon (0 verified reports)', '127.0.0.1', '2026-12-13 05:26:14', '2026-12-13 05:26:14'),
(21, 47, 'risk_summary', 'Risk summary for Dhanmondi (5 verified reports)', '127.0.0.1', '2026-12-13 06:05:10', '2026-12-13 06:05:10'),
(22, 48, 'risk_summary', 'Risk summary for Dhanmondi (5 verified reports)', '127.0.0.1', '2026-12-19 09:06:46', '2026-12-19 09:06:46'),
(23, 50, 'risk_summary', 'Risk summary for Uttara (3 verified reports)', '127.0.0.1', '2026-12-24 20:15:43', '2026-12-24 20:15:43');
INSERT INTO `safe_places` (`id`, `approved_by`, `name`, `category`, `description`, `address`, `latitude`, `longitude`, `phone`, `status`, `created_at`, `updated_at`, `suggested_by`, `reason`, `opening_hours`) VALUES
(1, 11, 'Lazz Pharma Dhanmondi', 'pharmacy', 'Open 24/7. Well-lit main road entrance with security staff.', 'Satmasjid Road, Dhanmondi, Dhaka', 23.7465000, 90.3760000, '01711000001', 'approved', '2026-12-11 06:57:16', '2026-12-11 06:57:16', NULL, NULL, NULL),
(2, NULL, 'Dhanmondi Police Station', 'police_station', '24-hour emergency desk.', 'Road 6, Dhanmondi, Dhaka', 23.7412, 90.3795, '01320039520', 'rejected', '2026-12-05 12:48:32', '2026-12-19 09:15:01', NULL, NULL, NULL),
(3, 25, 'Square Hospital Emergency', 'hospital', '24/7 emergency medical care and well-lit ambulance bay.', '18/F Bir Uttam Qazi Nuruzzaman Sarak, Panthapath, Dhaka', 23.7529, 90.3815, '10616', 'approved', '2026-12-13 01:50:47', '2026-12-13 01:50:47', NULL, NULL, NULL),
(4, 25, 'BRAC University Security Gate', 'women_help_desk', '24-hour campus security and safe waiting area.', 'Kha 224 Bir Uttam Rafiqul Islam Ave, Merul Badda, Dhaka', 23.7726, 90.4253, '09638464646', 'approved', '2026-12-13 01:50:47', '2026-12-13 01:50:47', NULL, NULL, NULL),
(5, 25, 'Popular Diagnostic 24h Pharmacy', 'pharmacy', 'Open late night near Science Lab intersection.', 'Road 2, Dhanmondi, Dhaka', 23.7392, 90.3812, '01711000002', 'approved', '2026-12-13 01:50:47', '2026-12-19 09:08:57', NULL, NULL, NULL),
(6, 25, 'Green Life Hospital Pharmacy', 'pharmacy', 'Open 24 hours, security guard at entrance', 'Green Road, Dhanmondi, Dhaka', 23.7435, 90.3842, '01711223344', 'approved', '2026-12-05 15:52:50', '2026-12-13 02:39:04', NULL, NULL, NULL),
(7, 25, 'Brac University', 'other', NULL, 'Brac university, ডিআইটি রোড, Merul Badda, Gulshan, Dhaka, Dhaka Metropolitan, Dhaka District, Dhaka Division, 1029, Bangladesh', 23.773207, 90.424537, '0123142365', 'approved', '2026-12-13 01:40:59', '2026-12-13 02:38:53', 46, 'Security guard at the gate, educational institution', '8 AM - 8 PM'),
(8, NULL, 'btv tv station', 'shelter', NULL, 'Banasree-Hatirjheel U Loop, Daspara, Ulon, Rampura, Dhaka, Dhaka Metropolitan, Dhaka District, Dhaka Division, 1219, Bangladesh', 23.766359, 90.422813, '01235658623', 'pending', '2026-12-19 09:14:23', '2026-12-19 09:14:23', 25, 'Well lit, sceurity guard at the door.', '8 AM - 5 PM');
INSERT INTO `safety_consents` (`id`, `user_id`, `share_location`, `email_requests`, `created_at`, `updated_at`) VALUES
(1, 30, 1, 1, '2026-12-19 10:27:02', '2026-12-19 23:44:09'),
(2, 32, 1, 1, '2026-12-19 10:46:11', '2026-12-19 22:20:07');
INSERT INTO `safety_reports` (`id`, `user_id`, `category_id`, `custom_category`, `description`, `incident_date`, `incident_time`, `severity`, `original_description`, `ai_edited`, `latitude`, `longitude`, `address`, `status`, `created_at`, `updated_at`) VALUES
(1, 11, 4, NULL, 'Police assistance requested regarding a thief.', '2026-12-10', '23:40:00', 2, 'cry cry cry', 1, 23.8773859, 90.3904662, 'সেক্টর ১১, উত্তরা, ঢাকা, ঢাকা মহানগর, ঢাকা জেলা, ঢাকা বিভাগ, 1231, বাংলাদেশ', 'verified', '2026-12-10 11:45:20', '2026-12-10 12:02:38'),
(2, 1, 5, NULL, 'An incident involving police, a thief, and a killing.', '2026-12-11', '00:00:00', 3, 'police thief kill', 1, 23.7730788, 90.4244863, 'Brac university, ডিআইটি রোড, মেরুল বাড্ডা, গুলশান, ঢাকা, ঢাকা মহানগর, ঢাকা জেলা, ঢাকা বিভাগ, 1029, বাংলাদেশ', 'verified', '2026-12-10 12:01:39', '2026-12-12 10:01:10'),
(3, 1, 4, NULL, 'An incident involving a thief, a crying child, and a killing.', '2026-12-12', '21:55:00', 2, 'kill thief cry child', 1, 23.8779895, 90.3912163, 'সড়ক ৯, সেক্টর ১১, উত্তরা, ঢাকা, ঢাকা মহানগর, ঢাকা জেলা, ঢাকা বিভাগ, 1231, বাংলাদেশ', 'verified', '2026-12-12 09:58:41', '2026-12-12 10:01:08'),
(4, 1, 4, NULL, 'light broke', '2026-12-13', '12:05:00', 2, NULL, 0, 23.8779656, 90.3909445, 'Milestone College, সড়ক ৯, সেক্টর ১১, উত্তরা, ঢাকা, ঢাকা মহানগর, ঢাকা জেলা, ঢাকা বিভাগ, 1231, বাংলাদেশ', 'pending', '2026-12-13 00:17:09', '2026-12-13 00:17:09'),
(5, 26, 5, NULL, 'Group loitering near the underpass', '2026-12-06', '20:10:00', 3, NULL, 0, 23.7800000, 90.4160000, 'Test location', 'verified', '2026-12-08 14:01:03', '2026-12-08 14:16:17'),
(6, 26, 6, NULL, 'Broken footpath near the crossing', '2026-12-07', '08:30:00', 3, NULL, 0, 23.7700000, 90.4200000, 'Test location', 'verified', '2026-12-08 14:01:03', '2026-12-08 14:16:16'),
(7, 28, 2, NULL, 'A phone thief took a phone.', '2026-12-10', '23:53:00', 4, 'a phone thief take phone', 1, 23.7809230, 90.4071770, 'BRAC University Building 3, Dhaka, Bangladesh', 'pending', '2026-12-10 11:56:09', '2026-12-10 11:56:09'),
(8, 26, 1, NULL, '[DEMO DATA] Harassment reported near Gulshan 2. Fictional test incident.', '2026-12-18', '20:30:00', 4, NULL, 0, 23.7937000, 90.4140000, 'Gulshan 2, Dhaka', 'verified', '2026-12-20 04:29:18', '2026-12-20 04:29:18'),
(9, 27, 2, NULL, '[DEMO DATA] Theft reported near Banani railway crossing. Fictional test incident.', '2026-12-17', '21:15:00', 4, NULL, 0, 23.7930000, 90.4043000, 'Banani, Dhaka', 'verified', '2026-12-20 04:29:18', '2026-12-20 04:29:18'),
(10, 28, 4, NULL, '[DEMO DATA] Poor street lighting near Mohakhali. Fictional test incident.', '2026-12-18', '19:00:00', 3, NULL, 0, 23.7808000, 90.4167000, 'Mohakhali, Dhaka', 'verified', '2026-12-20 04:29:18', '2026-12-20 04:29:18'),
(11, 31, 5, NULL, '[DEMO DATA] Suspicious activity reported near Farmgate. Fictional test incident.', '2026-12-19', '22:00:00', 3, NULL, 0, 23.7578000, 90.3890000, 'Farmgate, Dhaka', 'verified', '2026-12-20 04:29:18', '2026-12-20 04:29:18'),
(12, 32, 3, NULL, 'Unsafe poorly monitored lane near Shahbagh. Fictional test incident.', '2026-12-18', '23:00:00', 3, NULL, 0, 23.7389000, 90.3957000, 'Shahbagh, Dhaka', 'pending', '2026-12-20 04:29:18', '2026-12-19 23:36:09'),
(13, 26, 6, NULL, '[DEMO DATA] Road safety concern near Dhanmondi 27. Fictional test incident.', '2026-12-19', '18:30:00', 3, NULL, 0, 23.7516000, 90.3760000, 'Dhanmondi 27, Dhaka', 'verified', '2026-12-20 04:29:18', '2026-12-20 04:29:18'),
(14, 27, 4, NULL, '[DEMO DATA] Poor lighting reported near Mirpur 10. Awaiting verification.', '2026-12-19', '20:00:00', 3, NULL, 0, 23.8067000, 90.3687000, 'Mirpur 10, Dhaka', 'pending', '2026-12-20 04:29:18', '2026-12-20 04:29:18'),
(15, 28, 2, NULL, '[DEMO DATA] Theft concern near Motijheel. Awaiting verification.', '2026-12-19', '21:00:00', 4, NULL, 0, 23.7330000, 90.4172000, 'Motijheel, Dhaka', 'verified', '2026-12-20 04:29:18', '2026-12-19 23:46:40'),
(16, 31, 3, NULL, '[DEMO DATA] Unsafe isolated road near Badda. Awaiting verification.', '2026-12-19', '22:30:00', 5, NULL, 0, 23.7800000, 90.4250000, 'Badda, Dhaka', 'pending', '2026-12-20 04:29:18', '2026-12-20 04:29:18'),
(17, 32, 2, NULL, 'A purse was stolen.', '2026-12-15', '11:36:00', 4, 'My purse got stolen', 1, 23.7395631, 90.3957868, 'Ityadi Medical Centre, Dhaka, Bangladesh', 'pending', '2026-12-19 23:37:03', '2026-12-19 23:37:03'),
(18, 30, 5, NULL, 'A suspicious looking man might be a pickpocket.', '2026-12-20', '11:40:00', 3, 'A suspicious looking man might be a pickpocket', 1, 23.9234313, 90.7161713, 'Narsingdi Uchcha Balika Bidya Niketan, DH, Bangladesh', 'pending', '2026-12-19 23:45:40', '2026-12-19 23:45:40'),
(19, 1, 5, NULL, 'Theft.', '2026-12-12', '21:58:00', 3, 'theft', 1, 23.8680958, 90.3936080, 'EDU-MATH, 11, লেক ড্রাইভ রোড, সেক্টর ৭, উত্তরা, ঢাকা, ঢাকা মহানগর, ঢাকা জেলা, ঢাকা বিভাগ, 1230, বাংলাদেশ', 'verified', '2026-12-12 09:59:30', '2026-12-12 10:01:11'),
(20, 25, 4, NULL, 'Streetlights out along the lake side path.', '2026-12-10', '22:15', 2, NULL, 0, 23.7461, 90.3742, 'Dhanmondi Lake Road, Dhanmondi, Dhaka', 'verified', '2026-12-12 18:32:18', '2026-12-12 18:32:18'),
(21, 25, 1, NULL, 'Verbal harassment near the bus stop after dark.', '2026-12-08', '21:40', 5, NULL, 0, 23.7465, 90.376, 'Satmasjid Road, Dhanmondi, Dhaka', 'verified', '2026-12-12 18:32:18', '2026-12-12 18:32:18'),
(22, 25, 2, NULL, 'Phone snatched from a rickshaw passenger.', '2026-12-05', '20:30', 4, NULL, 0, 23.7508, 90.3721, 'Road 27, Dhanmondi, Dhaka', 'verified', '2026-12-12 18:32:19', '2026-12-12 18:32:19'),
(23, 25, 5, NULL, 'Group loitering near the closed shops.', '2026-12-01', '23:05', 3, NULL, 0, 23.7433, 90.3769, 'Road 5, Dhanmondi, Dhaka', 'verified', '2026-12-12 18:32:19', '2026-12-12 18:32:19'),
(24, 25, 4, NULL, 'Very dark underpass near Science Lab.', '2026-12-11', '19:50', 2, NULL, 0, 23.7392, 90.3812, 'Science Lab, Dhanmondi, Dhaka', 'verified', '2026-12-12 18:32:19', '2026-12-13 02:50:08'),
(25, 25, 2, NULL, 'Bag snatching reported near the Mirpur 10 flyover.', '2026-12-09', '20:10', 4, NULL, 0, 23.8069, 90.3687, 'Mirpur 10, Dhaka', 'verified', '2026-12-12 18:32:19', '2026-12-12 18:32:19'),
(26, 25, 3, NULL, 'Isolated stretch with no shops after 9 PM.', '2026-12-04', '21:20', 3, NULL, 0, 23.8186, 90.3659, 'Mirpur 11, Dhaka', 'verified', '2026-12-12 18:32:20', '2026-12-12 18:32:20'),
(27, 25, 6, NULL, 'Open manhole near the market entrance.', '2026-12-07', '10:30', 3, NULL, 0, 23.8275, 90.3662, 'Mirpur 12, Dhaka', 'verified', '2026-12-12 18:32:20', '2026-12-12 18:32:20'),
(28, 25, 6, NULL, 'Broken footpath tiles, hard to walk at night.', '2026-12-06', '18:45', 3, NULL, 0, 23.7925, 90.4078, 'Gulshan 2, Dhaka', 'verified', '2026-12-12 18:32:20', '2026-12-12 18:32:20'),
(29, 25, 4, NULL, 'Dim lighting on the service road.', '2026-12-03', '22:00', 2, NULL, 0, 23.7806, 90.4167, 'Gulshan 1, Dhaka', 'verified', '2026-12-12 18:32:20', '2026-12-12 18:32:20'),
(30, 25, 1, NULL, 'Catcalling near the Sector 7 park.', '2026-12-11', '21:55', 5, NULL, 0, 23.8759, 90.3795, 'Sector 7, Uttara, Dhaka', 'verified', '2026-12-12 18:32:20', '2026-12-12 18:32:20'),
(31, 25, 5, NULL, 'Motorbike following pedestrians.', '2026-12-02', '23:30', 3, NULL, 0, 23.87, 90.399, 'Sector 10, Uttara, Dhaka', 'verified', '2026-12-12 18:32:20', '2026-12-12 18:32:20'),
(32, 25, 3, NULL, 'Empty road near the lakeside after midnight.', '2026-11-29', '00:30', 3, NULL, 0, 23.865, 90.401, 'Sector 4, Uttara, Dhaka', 'verified', '2026-12-12 18:32:21', '2026-12-12 18:32:21'),
(33, 25, 2, NULL, 'Pickpocketing at the crowded bus stop.', '2026-12-08', '17:30', 4, NULL, 0, 23.7726, 90.4253, 'Merul Badda, Dhaka', 'verified', '2026-12-12 18:32:21', '2026-12-12 18:32:21'),
(34, 25, 1, NULL, 'Harassment reported near the overpass.', '2026-11-30', '21:10', 5, NULL, 0, 23.781, 90.426, 'Badda, Dhaka', 'verified', '2026-12-12 18:32:21', '2026-12-12 18:32:21'),
(35, 25, 4, NULL, 'Broken lights near the Link Road underpass.', '2026-12-07', '20:40', 2, NULL, 0, 23.78, 90.419, 'Link Road, Badda, Dhaka', 'pending', '2026-12-12 18:32:21', '2026-12-12 18:32:21'),
(36, 46, 3, NULL, 'someone tried to follow me and grab me', '2026-12-13', '08:48', 3, NULL, 0, 23.7378917, 90.4016195, '23.73789, 90.40162', 'pending', '2026-12-13 02:49:45', '2026-12-13 02:49:45');
INSERT INTO `safety_user_profiles` (`id`, `user_id`, `points`, `verified_reports`, `confirmations_given`, `false_reports`, `suspended_until`, `suspension_reason`, `created_at`, `updated_at`) VALUES
(1, 30, 0, 0, 0, 0, NULL, NULL, '2026-12-19 10:44:25', '2026-12-19 10:44:25'),
(2, 32, 260, 1, 3, 0, NULL, NULL, '2026-12-19 22:19:47', '2026-12-19 23:46:40'),
(3, 27, 1750, 12, 15, 0, NULL, NULL, '2026-12-20 04:29:17', '2026-12-20 04:29:17'),
(4, 28, 1300, 9, 12, 0, NULL, NULL, '2026-12-20 04:29:17', '2026-12-19 23:46:40'),
(5, 31, 800, 5, 8, 0, NULL, NULL, '2026-12-20 04:29:17', '2026-12-20 04:29:17'),
(6, 26, 550, 3, 5, 0, NULL, NULL, '2026-12-20 04:29:17', '2026-12-20 04:29:17'),
(7, 33, 0, 0, 0, 0, NULL, NULL, '2026-12-19 22:31:00', '2026-12-19 22:31:00'),
(8, 34, 0, 0, 0, 0, NULL, NULL, '2026-12-19 22:31:00', '2026-12-19 22:31:00'),
(9, 35, 0, 0, 0, 0, NULL, NULL, '2026-12-19 22:31:00', '2026-12-19 22:31:00'),
(10, 36, 0, 0, 0, 0, NULL, NULL, '2026-12-19 22:31:01', '2026-12-19 22:31:01'),
(11, 37, 0, 0, 0, 0, NULL, NULL, '2026-12-19 22:31:01', '2026-12-19 22:31:01'),
(12, 38, 0, 0, 0, 0, NULL, NULL, '2026-12-19 22:31:01', '2026-12-19 22:31:01'),
(13, 39, 0, 0, 0, 0, NULL, NULL, '2026-12-19 22:31:01', '2026-12-19 22:31:01'),
(14, 40, 0, 0, 0, 0, NULL, NULL, '2026-12-19 22:31:01', '2026-12-19 22:31:01'),
(15, 41, 0, 0, 0, 0, NULL, NULL, '2026-12-19 22:31:02', '2026-12-19 22:31:02'),
(16, 42, 0, 0, 0, 0, NULL, NULL, '2026-12-19 22:34:25', '2026-12-19 22:34:25'),
(17, 43, 0, 0, 0, 0, NULL, NULL, '2026-12-19 22:34:25', '2026-12-19 22:34:25');
INSERT INTO `saved_routes` (`id`, `user_id`, `name`, `start_location`, `destination`, `travel_mode`, `distance_km`, `estimated_duration_minutes`, `created_at`, `updated_at`) VALUES
(1, 1, 'home', 'Kha 224, Pragati Sarani, Dhaka 1212, Bangladesh', 'Dhanmondi, Dhaka 1205, Bangladesh', 'car', 10.93, 32, '2026-12-12 23:59:51', '2026-12-12 23:59:51'),
(2, 28, 'trip01', 'Kha 224, Pragati Sarani, Dhaka 1212, Bangladesh', 'Mirpur-1, Dhaka, Bangladesh', 'bus', 13.84, 63, '2026-12-10 11:29:23', '2026-12-10 11:29:23'),
(3, 1, 'work', 'Jigatola, Dhaka 1205, Bangladesh', '3 No, West Panthapath Rd, Dhaka 1215, Bangladesh', 'cng', 3.54, 16, '2026-12-16 04:17:41', '2026-12-16 04:17:41');
INSERT INTO `sos_preferences` (`id`, `user_id`, `preset_message`, `created_at`, `updated_at`) VALUES
(1, 1, 'hello check', '2026-12-10 10:11:46', '2026-12-12 11:25:37'),
(2, 24, 'Emergency! I need help. Please check my location and contact me immediately.', '2026-12-05 11:33:22', '2026-12-05 11:33:22'),
(3, 25, 'SOS! I need help. Please check on me immediately.', '2026-12-05 12:42:08', '2026-12-05 12:44:11'),
(4, 13, 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', '2026-12-07 10:13:14', '2026-12-07 10:13:14'),
(5, 2, 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', '2026-12-11 08:06:13', '2026-12-11 08:06:13'),
(6, 4, 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', '2026-12-17 08:15:46', '2026-12-17 08:15:46'),
(7, 46, 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', '2026-12-19 09:24:03', '2026-12-19 09:24:03'),
(8, 49, 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', '2026-12-20 05:16:10', '2026-12-20 05:16:10'),
(9, 50, 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', '2026-12-24 20:12:51', '2026-12-24 20:12:51');
INSERT INTO `trips` (`id`, `user_id`, `start_location`, `destination`, `start_latitude`, `start_longitude`, `destination_latitude`, `destination_longitude`, `started_at`, `expected_arrival`, `ended_at`, `status`, `tracking_token`, `last_latitude`, `last_longitude`, `last_location_at`, `created_at`, `updated_at`, `travel_mode`, `distance_km`, `estimated_duration_minutes`, `route_polyline`, `checkin_contact_ids`, `checkin_grace_seconds`, `checkin_reminded_at`, `checkin_alerted_at`, `checkin_delivery`) VALUES
(1, 1, 'Dia Bari Rd, Dhaka, Bangladesh', '754 Satmasjid Road, Dhaka 1205, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-10 14:49:45', '2026-12-10 15:43:45', '2026-12-10 14:49:48', 'completed', NULL, NULL, NULL, NULL, '2026-12-10 14:49:45', '2026-12-10 14:49:48', 'cng', 19.35, 54, NULL, NULL, NULL, NULL, NULL, NULL),
(2, 1, 'Umonpur - Hutaura Rd, Umonpur, Bangladesh', '754 Satmasjid Road, Dhaka 1205, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-10 14:50:00', '2026-12-10 15:43:00', '2026-12-10 14:50:02', 'completed', NULL, NULL, NULL, NULL, '2026-12-10 14:50:00', '2026-12-10 14:50:02', 'cng', 23.73, 53, NULL, NULL, NULL, NULL, NULL, NULL),
(3, 1, 'Bus Stop, Daulotpur - Pragpur Rd, Pragpur, Bangladesh', 'Konabari, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-10 14:50:35', '2026-12-10 20:01:35', '2026-12-12 10:23:29', 'completed', NULL, NULL, NULL, NULL, '2026-12-10 14:50:35', '2026-12-12 10:23:29', 'car', 240.00, 311, NULL, NULL, NULL, NULL, NULL, NULL),
(4, 1, 'Sector 11, Dhaka 1230, Bangladesh', 'Garib-E-Newaz Ave, Dhaka 1230, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-12 09:47:38', '2026-12-12 09:57:38', '2026-12-12 10:23:26', 'completed', NULL, NULL, NULL, NULL, '2026-12-12 09:47:38', '2026-12-12 10:23:26', 'walking', 0.68, 10, NULL, NULL, NULL, NULL, NULL, NULL),
(5, 1, 'House:76 Road No 16, Dhaka 1229, Bangladesh', 'Garib-E-Newaz Ave, Dhaka 1230, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-12 09:50:26', '2026-12-12 10:01:26', '2026-12-12 10:23:22', 'completed', NULL, NULL, NULL, NULL, '2026-12-12 09:50:26', '2026-12-12 10:23:22', 'walking', 0.76, 11, NULL, NULL, NULL, NULL, NULL, NULL),
(6, 1, 'Mosjidul Akbar Eidgah Field, Zoo Road, Dhaka 1216, Bangladesh', 'Unnamed Road, Dhaka 1230, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-12 10:24:09', '2026-12-12 10:58:09', '2026-12-12 10:24:37', 'completed', NULL, NULL, NULL, NULL, '2026-12-12 10:24:09', '2026-12-12 10:24:37', 'cng', 14.66, 34, NULL, NULL, NULL, NULL, NULL, NULL),
(7, 1, 'Kha 224, Pragati Sarani, Dhaka 1212, Bangladesh', 'Dhanmondi, Dhaka 1205, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-12 23:58:29', '2026-12-13 00:30:29', '2026-12-16 10:06:33', 'completed', NULL, NULL, NULL, NULL, '2026-12-12 23:58:29', '2026-12-16 10:06:33', 'car', 10.93, 32, NULL, NULL, NULL, NULL, NULL, NULL),
(8, 1, 'Brahmanbaria, Bangladesh', '566/C, Dhaka 1219, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-16 09:57:47', '2026-12-16 13:07:47', '2026-12-16 10:06:30', 'completed', NULL, NULL, NULL, NULL, '2026-12-16 09:57:47', '2026-12-16 10:06:30', 'cng', 102.77, 190, NULL, NULL, NULL, NULL, NULL, NULL),
(9, 1, 'Kha 224, Pragati Sarani, Dhaka 1212, Bangladesh', 'Plot No. 105, Police Plaza, Gulshan Shopping Center, 167 Dhaka 1212, Dhaka 1212, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-16 10:09:26', '2026-12-16 10:19:26', '2026-12-16 10:12:25', 'completed', NULL, NULL, NULL, NULL, '2026-12-16 10:09:26', '2026-12-16 10:12:25', 'car', 2.07, 10, NULL, NULL, NULL, NULL, NULL, NULL),
(10, 1, 'House-45(2nd Floor, Road-15 Rabindra Sarani Rd, Dhaka 1230, Bangladesh', 'House No, Vivek Heights(Ground floor, 2nd floor, House no: 88, 01 সড়ক-১৮, ঢাকা 1230, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-16 10:15:14', '2026-12-16 10:46:14', '2026-12-16 10:34:39', 'completed', NULL, NULL, NULL, NULL, '2026-12-16 10:15:14', '2026-12-16 10:34:39', 'walking', 2.15, 31, NULL, NULL, NULL, NULL, NULL, NULL),
(11, 1, 'Sector- 7, Uttara, Dhaka 1230, Bangladesh', 'House No, Vivek Heights(Ground floor, 2nd floor, House no: 88, 01 সড়ক-১৮, ঢাকা 1230, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-16 10:43:39', '2026-12-16 11:07:39', '2026-12-16 10:51:17', 'completed', NULL, NULL, NULL, NULL, '2026-12-16 10:43:39', '2026-12-16 10:51:17', 'walking', 1.66, 24, NULL, NULL, NULL, NULL, NULL, NULL),
(12, 1, 'House No, Vivek Heights(Ground floor, 2nd floor, House no: 88, 01 সড়ক-১৮, ঢাকা 1230, Bangladesh', 'Sector- 7, Uttara, Dhaka 1230, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-16 11:24:48', '2026-12-16 11:25:48', '2026-12-16 12:33:20', 'completed', NULL, NULL, NULL, NULL, '2026-12-16 11:24:48', '2026-12-16 12:33:20', 'cng', 0.05, 1, NULL, NULL, NULL, NULL, NULL, NULL),
(13, 1, 'House No, Vivek Heights(Ground floor, 2nd floor, House no: 88, 01 সড়ক-১৮, ঢাকা 1230, Bangladesh', 'Concord Sohel Square, 75 Satmasjid Road, Dhaka 1209, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-16 12:41:51', '2026-12-16 16:38:51', '2026-12-16 12:43:12', 'completed', NULL, NULL, NULL, NULL, '2026-12-16 12:41:51', '2026-12-16 12:43:12', 'walking', 17.07, 237, NULL, NULL, NULL, NULL, NULL, NULL),
(14, 1, 'House No, Vivek Heights(Ground floor, 2nd floor, House no: 88, 01 সড়ক-১৮, ঢাকা 1230, Bangladesh', 'Concord Sohel Square, 75 Satmasjid Road, Dhaka 1209, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-16 12:43:18', '2026-12-16 16:40:18', '2026-12-16 12:43:25', 'completed', NULL, NULL, NULL, NULL, '2026-12-16 12:43:18', '2026-12-16 12:43:25', 'walking', 17.07, 237, NULL, NULL, NULL, NULL, NULL, NULL),
(15, 1, 'House No, Vivek Heights(Ground floor, 2nd floor, House no: 88, 01 সড়ক-১৮, ঢাকা 1230, Bangladesh', 'House-45(2nd Floor, Road-15 Rabindra Sarani Rd, Dhaka 1230, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-16 12:56:51', '2026-12-16 12:59:51', '2026-12-16 13:02:28', 'completed', NULL, NULL, NULL, NULL, '2026-12-16 12:56:51', '2026-12-16 13:02:28', 'walking', 0.13, 3, NULL, NULL, NULL, NULL, NULL, NULL),
(16, 1, 'House No, Vivek Heights(Ground floor, 2nd floor, House no: 88, 01 সড়ক-১৮, ঢাকা 1230, Bangladesh', 'Sector- 7, Uttara, Dhaka 1230, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-16 13:03:25', '2026-12-16 13:04:25', '2026-12-16 23:15:30', 'completed', NULL, NULL, NULL, NULL, '2026-12-16 13:03:25', '2026-12-16 23:15:30', 'car', 0.05, 1, NULL, '[1]', 300, '2026-12-16 13:04:32', '2026-12-16 13:09:33', '[{"contact_id":1,"status":"failed","name":"Labiba Binte Arif"}]'),
(17, 1, 'House Building, House # 12 Road-05, Dhaka 1230, Bangladesh', '107/A Sonargaon Janapath Rd, Dhaka 1230, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-16 23:17:10', '2026-12-16 23:18:10', '2026-12-16 23:19:10', 'completed', NULL, NULL, NULL, NULL, '2026-12-16 23:17:10', '2026-12-16 23:19:10', 'car', 0.93, 5, NULL, '[1]', 30, '2026-12-16 23:18:14', '2026-12-16 23:18:44', '[{"contact_id":1,"status":"accepted","name":"Labiba Binte Arif"}]'),
(18, 1, 'VCF2+W42, Dhaka - Mymensingh Rd, Dhaka 1230, Bangladesh', '107/A Sonargaon Janapath Rd, Dhaka 1230, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-16 23:33:11', '2026-12-16 23:42:11', '2026-12-16 23:47:34', 'completed', NULL, NULL, NULL, NULL, '2026-12-16 23:33:11', '2026-12-16 23:47:34', 'car', 1.15, 4, NULL, '[1]', 300, '2026-12-16 23:42:13', '2026-12-16 23:47:14', '[{"contact_id":1,"status":"accepted","name":"Labiba Binte Arif"}]'),
(19, 1, 'Kha 224, Pragati Sarani, Dhaka 1212, Bangladesh', 'House 22, 1st Floor, Crystal Palace, Road No 140, গুলশান এভিনিউ, ঢাকা 1212, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-17 00:04:17', '2026-12-17 00:19:17', '2026-12-17 00:04:37', 'completed', NULL, NULL, NULL, NULL, '2026-12-17 00:04:17', '2026-12-17 00:04:37', 'cng', 1.87, 10, NULL, '[]', 300, NULL, NULL, NULL),
(20, 1, 'Kha 224, Pragati Sarani, Dhaka 1212, Bangladesh', 'House 22, 1st Floor, Crystal Palace, Road No 140, গুলশান এভিনিউ, ঢাকা 1212, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-17 00:04:47', '2026-12-17 00:19:47', '2026-12-17 00:27:23', 'completed', NULL, NULL, NULL, NULL, '2026-12-17 00:04:47', '2026-12-17 00:27:23', 'cng', 1.87, 10, NULL, '[1]', 300, NULL, NULL, NULL),
(21, 1, 'Kha 224, Pragati Sarani, Dhaka 1212, Bangladesh', 'Progati Sarani, Dhaka 1212, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-17 00:29:32', '2026-12-17 00:30:32', '2026-12-17 00:35:22', 'completed', NULL, NULL, NULL, NULL, '2026-12-17 00:29:32', '2026-12-17 00:35:22', 'car', 0.38, 4, NULL, '[1]', 30, '2026-12-17 00:30:34', '2026-12-17 00:31:04', '[{"contact_id":1,"status":"failed","name":"Labiba Binte Arif"}]'),
(22, 1, 'Kha 224, Pragati Sarani, Dhaka 1212, Bangladesh', 'Progati Sarani, Dhaka 1212, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-17 00:35:37', '2026-12-17 00:36:37', '2026-12-17 00:39:29', 'completed', NULL, NULL, NULL, NULL, '2026-12-17 00:35:37', '2026-12-17 00:39:29', 'walking', 0.38, 6, NULL, '[1]', 30, '2026-12-17 00:36:44', '2026-12-17 00:37:14', '[{"contact_id":1,"status":"accepted","name":"Labiba Binte Arif"}]'),
(23, 1, 'Bread & Beyond, Gulshan, Dhaka, Dhaka Division, Bangladesh', 'BRAC University, Gulshan, Dhaka, Dhaka Division, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-17 01:21:13', '2026-12-17 01:22:13', '2026-12-17 01:23:32', 'completed', NULL, NULL, NULL, NULL, '2026-12-17 01:21:13', '2026-12-17 01:23:32', 'car', 5.21, 21, NULL, '[1]', 30, '2026-12-17 01:22:14', '2026-12-17 01:22:44', '[{"contact_id":1,"status":"accepted","name":"Labiba Binte Arif"}]'),
(24, 1, 'KFC, Gulshan, Dhaka, Dhaka Division, Bangladesh', 'Police Plaza, Gulshan, Dhaka, Dhaka Division, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-19 11:11:19', '2026-12-19 11:12:19', '2026-12-19 11:15:11', 'completed', NULL, NULL, NULL, NULL, '2026-12-19 11:11:19', '2026-12-19 11:15:11', 'car', 3.51, 11, NULL, '[1]', 30, '2026-12-19 11:12:23', '2026-12-19 11:12:53', '[{"contact_id":1,"status":"accepted","name":"Labiba Binte Arif"}]'),
(25, 1, 'KFC, Gulshan, Dhaka, Dhaka Division, Bangladesh', 'Police Plaza, Gulshan, Dhaka, Dhaka Division, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-19 11:15:40', '2026-12-19 11:16:40', '2026-12-19 13:33:27', 'completed', NULL, NULL, NULL, NULL, '2026-12-19 11:15:40', '2026-12-19 13:33:27', 'walking', 2.37, 34, NULL, '[]', 30, '2026-12-19 11:16:43', '2026-12-19 11:17:13', '[]'),
(26, 1, 'BRAC, Choto Paity, Dhaka, Dhaka Division, Bangladesh', 'BRAC, Lalbag, Dhaka, Dhaka Division, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-19 13:53:22', '2026-12-19 13:53:22', '2026-12-19 13:54:06', 'completed', NULL, NULL, NULL, NULL, '2026-12-19 13:53:22', '2026-12-19 13:54:06', 'cng', 14.98, 53, NULL, '[]', 30, '2026-12-19 13:53:23', '2026-12-19 13:53:53', '[]'),
(27, 1, 'BRAC, Jhau Char, Dhaka, Dhaka Division, Bangladesh', 'Vatara, Nurer Chala, Dhaka, Dhaka Division, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-19 14:10:18', '2026-12-19 15:19:18', '2026-12-19 14:10:26', 'completed', NULL, NULL, NULL, NULL, '2026-12-19 14:10:18', '2026-12-19 14:10:26', 'cng', 25.13, 64, NULL, '[]', 300, NULL, NULL, NULL),
(28, 1, 'Kavazo, Gulshan, Dhaka, Dhaka Division, Bangladesh', 'KFC, Gulshan, Dhaka, Dhaka Division, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-19 14:22:23', '2026-12-19 14:22:23', '2026-12-19 14:23:13', 'completed', NULL, NULL, NULL, NULL, '2026-12-19 14:22:23', '2026-12-19 14:23:13', 'walking', 1.07, 15, NULL, '[]', 30, NULL, NULL, NULL),
(29, 1, 'Kavazo, Gulshan, Dhaka, Dhaka Division, Bangladesh', 'KFC, Gulshan, Dhaka, Dhaka Division, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-19 14:24:39', '2026-12-19 14:24:39', '2026-12-19 14:25:30', 'completed', NULL, NULL, NULL, NULL, '2026-12-19 14:24:39', '2026-12-19 14:25:30', 'cng', 2.02, 9, NULL, '[]', 30, NULL, NULL, NULL),
(30, 1, 'Kavazo, Gulshan, Dhaka, Dhaka Division, Bangladesh', 'Uttara, Dhaka, Dhaka Division, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-19 14:25:52', '2026-12-19 14:53:52', '2026-12-19 14:26:02', 'completed', NULL, NULL, NULL, NULL, '2026-12-19 14:25:52', '2026-12-19 14:26:02', 'cng', 13.04, 23, NULL, '[1]', 300, NULL, NULL, NULL),
(31, 1, 'Kavazo, Gulshan, Dhaka, Dhaka Division, Bangladesh', 'Uttara, Dhaka, Dhaka Division, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-19 14:26:10', '2026-12-19 14:26:10', '2026-12-19 14:27:17', 'completed', NULL, NULL, NULL, NULL, '2026-12-19 14:26:10', '2026-12-19 14:27:17', 'cng', 13.04, 23, NULL, '[1]', 30, NULL, NULL, NULL),
(32, 1, 'Kavazo, Gulshan, Dhaka, Dhaka Division, Bangladesh', 'Uttara, Dhaka, Dhaka Division, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-19 14:29:18', '2026-12-19 14:29:18', '2026-12-19 14:31:11', 'completed', NULL, NULL, NULL, NULL, '2026-12-19 14:29:18', '2026-12-19 14:31:11', 'cng', 13.04, 23, NULL, '[1]', 30, NULL, NULL, NULL),
(33, 1, 'Kavazo, Gulshan, Dhaka, Dhaka Division, Bangladesh', 'Uttara, Dhaka, Dhaka Division, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-19 14:31:23', '2026-12-19 14:31:23', '2026-12-19 14:34:59', 'completed', NULL, NULL, NULL, NULL, '2026-12-19 14:31:23', '2026-12-19 14:34:59', 'cng', 13.04, 23, NULL, '[1]', 30, '2026-12-19 14:33:22', '2026-12-19 14:34:33', '[{"contact_id":1,"status":"accepted","name":"Labiba Binte Arif"}]'),
(34, 1, 'Kavazo, Gulshan, Dhaka, Dhaka Division, Bangladesh', 'Uttara, Dhaka, Dhaka Division, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-19 14:35:18', '2026-12-19 14:35:18', '2026-12-19 22:01:13', 'completed', NULL, NULL, NULL, NULL, '2026-12-19 14:35:18', '2026-12-19 22:01:13', 'car', 13.04, 23, NULL, '[1]', 30, '2026-12-19 14:35:23', '2026-12-19 14:35:53', '[{"contact_id":1,"status":"accepted","name":"Labiba Binte Arif"}]'),
(35, 1, 'BRAC University, Gulshan, Dhaka, Dhaka Division, Bangladesh', 'Square Hospital, Panthopath, Dhaka, Dhaka Division, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-19 22:37:45', '2026-12-19 22:37:45', '2026-12-19 22:51:34', 'completed', NULL, NULL, NULL, NULL, '2026-12-19 22:37:45', '2026-12-19 22:51:34', 'walking', 6.42, 91, NULL, '[]', 30, '2026-12-19 22:37:52', '2026-12-19 22:38:24', '[]'),
(36, 1, 'Hatirjheel Lake, Noyatola, Dhaka, Dhaka Division, Bangladesh', 'BRAC University, Gulshan, Dhaka, Dhaka Division, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-19 22:52:06', '2026-12-19 22:52:06', '2026-12-19 22:52:27', 'completed', NULL, NULL, NULL, NULL, '2026-12-19 22:52:06', '2026-12-19 22:52:27', 'walking', 3.80, 36, NULL, '[1]', 30, '2026-12-19 22:52:13', NULL, NULL),
(37, 1, 'Hatirjheel Lake, Noyatola, Dhaka, Dhaka Division, Bangladesh', 'BRAC University, Gulshan, Dhaka, Dhaka Division, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-19 22:52:58', '2026-12-19 22:52:58', '2026-12-19 22:53:20', 'completed', NULL, NULL, NULL, NULL, '2026-12-19 22:52:58', '2026-12-19 22:53:20', 'walking', 3.80, 36, NULL, '[1]', 30, '2026-12-19 22:53:03', NULL, NULL),
(38, 1, 'BRAC University Building 5 (UB5), Gulshan, Dhaka, Dhaka Division, Bangladesh', 'Police Plaza, Gulshan, Dhaka, Dhaka Division, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-19 23:41:36', '2026-12-19 23:41:36', '2026-12-19 23:43:34', 'completed', NULL, NULL, NULL, NULL, '2026-12-19 23:41:36', '2026-12-19 23:43:34', 'walking', 2.01, 28, NULL, '[1]', 30, '2026-12-19 23:41:43', '2026-12-19 23:42:13', '[{"contact_id":1,"status":"accepted","name":"Labiba Binte Arif"}]'),
(39, 1, 'BRAC Center, Gulshan, Dhaka, Dhaka Division, Bangladesh', 'Police Plaza, Gulshan, Dhaka, Dhaka Division, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-22 23:06:24', '2026-12-22 23:06:24', '2026-12-23 07:28:38', 'completed', NULL, NULL, NULL, NULL, '2026-12-22 23:06:24', '2026-12-23 07:28:38', 'walking', 1.83, 25, NULL, '[1]', 30, '2026-12-22 23:06:33', '2026-12-22 23:07:04', '[{"contact_id":1,"status":"accepted","name":"Labiba Binte Arif"}]'),
(40, 1, 'BRAC University Building 5 (UB5), Gulshan, Dhaka, Dhaka Division, Bangladesh', 'Police Plaza, Gulshan, Dhaka, Dhaka Division, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-23 08:25:22', '2026-12-23 08:25:22', '2026-12-23 08:29:46', 'completed', NULL, NULL, NULL, NULL, '2026-12-23 08:25:22', '2026-12-23 08:29:46', 'car', 4.13, 8, NULL, '[]', 30, '2026-12-23 08:25:23', '2026-12-23 08:25:54', '[]');
INSERT INTO `trips` (`id`, `user_id`, `start_location`, `destination`, `start_latitude`, `start_longitude`, `destination_latitude`, `destination_longitude`, `started_at`, `expected_arrival`, `ended_at`, `status`, `tracking_token`, `last_latitude`, `last_longitude`, `last_location_at`, `created_at`, `updated_at`, `travel_mode`, `distance_km`, `estimated_duration_minutes`, `route_polyline`, `checkin_contact_ids`, `checkin_grace_seconds`, `checkin_reminded_at`, `checkin_alerted_at`, `checkin_delivery`) VALUES
(41, 1, 'BRAC University Building 5 (UB5), Gulshan, Dhaka, Dhaka Division, Bangladesh', 'Police Plaza, Gulshan, Dhaka, Dhaka Division, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-23 08:29:58', '2026-12-23 08:29:58', '2026-12-23 08:30:45', 'completed', NULL, NULL, NULL, NULL, '2026-12-23 08:29:58', '2026-12-23 08:30:45', 'car', 3.10, 7, NULL, '[1]', 30, '2026-12-23 08:30:03', '2026-12-23 08:30:33', '[{"contact_id":1,"status":"accepted","name":"Labiba Binte Arif"}]'),
(42, 1, 'BRAC University, Gulshan, Dhaka, Dhaka Division, Bangladesh', 'Tabaq Coffee, Gulshan, Dhaka, Dhaka Division, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-25 08:41:34', '2026-12-25 08:51:34', '2026-12-25 08:45:18', 'completed', NULL, NULL, NULL, NULL, '2026-12-25 08:41:34', '2026-12-25 08:45:18', 'car', 1.91, 5, NULL, '[1]', 300, NULL, NULL, NULL),
(43, 1, 'BRAC University, Gulshan, Dhaka, Dhaka Division, Bangladesh', 'Tabaq Coffee, Gulshan, Dhaka, Dhaka Division, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-25 08:49:18', '2026-12-25 08:59:18', '2026-12-25 09:47:30', 'completed', NULL, NULL, NULL, NULL, '2026-12-25 08:49:18', '2026-12-25 09:47:30', 'car', 1.91, 5, NULL, '[1]', 300, '2026-12-25 08:59:24', '2026-12-25 09:04:24', '[{"contact_id":1,"status":"accepted","name":"Labiba Binte Arif"}]'),
(44, 28, 'Kha 224, Pragati Sarani, Dhaka 1212, Bangladesh', 'Mirpur-1, Dhaka, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-10 11:29:10', '2026-12-10 12:32:10', '2026-12-10 11:29:33', 'completed', NULL, NULL, NULL, NULL, '2026-12-10 11:29:10', '2026-12-10 11:29:33', 'bus', 13.84, 63, NULL, NULL, NULL, NULL, NULL, NULL),
(45, 32, 'মিরপুর ১০, Dhaka, Bangladesh', 'মিরপুর ১১ মেট্রোরেল স্টেশন, Dhaka, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-19 23:49:47', '2026-12-20 00:00:47', NULL, 'cancelled', NULL, NULL, NULL, NULL, '2026-12-19 23:49:47', '2026-12-19 23:49:47', 'cng', 1.60, 6, 'kaipC_aqfP~Ey@FWLKLCRFLT@TKRSHQAMKsFfAoDv@cG|@gBZ_HtAyIvAi@LaOfCsKnB', '[]', 300, NULL, NULL, NULL),
(46, 13, 'Mirpur-1, Dhaka, Bangladesh', 'Mirpur-10, ঢাকা, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-09 08:21:25', '2026-12-09 08:44:25', '2026-12-09 08:21:29', 'completed', NULL, NULL, NULL, NULL, '2026-12-09 08:21:25', '2026-12-09 08:21:29', 'bus', 3.74, 23, NULL, NULL, NULL, NULL, NULL, NULL),
(47, 15, 'Mirpur-10, ঢাকা, Bangladesh', 'Mirpur-1, Dhaka, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-10 10:23:12', '2026-12-10 10:55:12', NULL, 'cancelled', NULL, NULL, NULL, NULL, '2026-12-10 10:23:12', '2026-12-10 10:23:12', 'bus', 3.38, 32, NULL, NULL, NULL, NULL, NULL, NULL),
(48, 15, 'Mirpur-10, ঢাকা, Bangladesh', 'Mirpur-1, Dhaka, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-10 10:23:16', '2026-12-10 10:55:16', NULL, 'cancelled', NULL, NULL, NULL, NULL, '2026-12-10 10:23:16', '2026-12-10 10:23:16', 'bus', 3.38, 32, NULL, NULL, NULL, NULL, NULL, NULL),
(49, 13, 'Mirpur-10, ঢাকা, Bangladesh', 'Mirpur-1, Dhaka, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-11 12:02:41', '2026-12-11 12:16:41', '2026-12-11 12:02:51', 'completed', NULL, NULL, NULL, NULL, '2026-12-11 12:02:41', '2026-12-11 12:02:51', 'cng', 3.45, 14, NULL, NULL, NULL, NULL, NULL, NULL),
(50, 1, 'Mirpur-1, Dhaka, Bangladesh', 'Mirpur-10, ঢাকা, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-12 08:58:06', '2026-12-12 09:11:06', '2026-12-12 11:41:48', 'completed', NULL, NULL, NULL, NULL, '2026-12-12 08:58:06', '2026-12-12 11:41:48', 'car', 3.36, 13, NULL, NULL, NULL, NULL, NULL, NULL),
(51, 1, 'Mirpur-1, Dhaka, Bangladesh', 'Mirpur-10, ঢাকা, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-12 08:58:18', '2026-12-12 09:11:18', '2026-12-12 09:29:38', 'completed', NULL, NULL, NULL, NULL, '2026-12-12 08:58:18', '2026-12-12 09:29:38', 'car', 3.36, 13, NULL, NULL, NULL, NULL, NULL, NULL),
(52, 1, 'Uttara, Dhaka, Bangladesh', 'Badda, Dhaka, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-12 11:42:11', '2026-12-12 12:27:11', '2026-12-16 04:17:51', 'completed', NULL, NULL, NULL, NULL, '2026-12-12 11:42:11', '2026-12-16 04:17:51', 'cng', 14.61, 45, NULL, NULL, NULL, NULL, NULL, NULL),
(53, 1, 'Jigatola, Dhaka 1205, Bangladesh', '3 No, West Panthapath Rd, Dhaka 1215, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-16 04:17:54', '2026-12-16 04:33:54', '2026-12-19 22:12:42', 'completed', NULL, NULL, NULL, NULL, '2026-12-16 04:17:54', '2026-12-19 22:12:42', 'cng', 3.54, 16, NULL, NULL, NULL, NULL, NULL, NULL),
(54, 1, 'Corner View Rd, Dhaka, Bangladesh', 'Jigatola, Dhaka 1205, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-16 04:21:38', '2026-12-16 04:57:38', '2026-12-16 04:36:05', 'completed', NULL, NULL, NULL, NULL, '2026-12-16 04:21:38', '2026-12-16 04:36:05', 'cng', 13.95, 36, NULL, NULL, NULL, NULL, NULL, NULL),
(55, 1, 'Police Plaza, Gulshan, Dhaka, Dhaka Division, Bangladesh', 'KFC, Gulshan, Dhaka, Dhaka Division, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-19 22:17:53', '2026-12-19 22:17:53', '2026-12-19 22:19:04', 'completed', NULL, NULL, NULL, NULL, '2026-12-19 22:17:53', '2026-12-19 22:19:04', 'walking', 2.37, 34, NULL, '[21]', 30, '2026-12-19 22:18:00', '2026-12-19 22:18:30', '[{"contact_id":21,"status":"accepted","name":"Ramina"}]'),
(56, 1, 'Police Line Pond, Rajarbag, Dhaka, Dhaka Division, Bangladesh', 'Chattogram, Chattogram Division, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-19 22:46:42', '2026-12-20 04:50:42', '2026-12-19 22:47:00', 'completed', NULL, NULL, NULL, NULL, '2026-12-19 22:46:42', '2026-12-19 22:47:00', 'bus', 320.07, 359, NULL, '[]', 300, NULL, NULL, NULL),
(57, 1, 'Police Line Pond, Rajarbag, Dhaka, Dhaka Division, Bangladesh', 'Chattogram, Chattogram Division, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-19 22:47:11', '2026-12-19 22:47:11', '2026-12-19 22:53:25', 'completed', NULL, NULL, NULL, NULL, '2026-12-19 22:47:11', '2026-12-19 22:53:25', 'bus', 320.07, 359, NULL, '[21]', 30, NULL, NULL, NULL),
(58, 1, 'Police Road, Dogair, Dhaka, Dhaka Division, Bangladesh', 'UTTARA UNIVERSITY, Sector 6, Dhaka, Dhaka Division, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-19 22:54:31', '2026-12-19 22:54:31', '2026-12-24 13:11:50', 'completed', NULL, NULL, NULL, NULL, '2026-12-19 22:54:31', '2026-12-24 13:11:50', 'cng', 31.19, 64, NULL, '[21]', 30, '2026-12-19 22:54:40', '2026-12-19 22:55:10', '[{"contact_id":21,"status":"accepted","name":"Ramina"}]'),
(59, 1, 'Police Plaza, Gulshan, Dhaka, Dhaka Division, Bangladesh', 'Chillox Banani, Gulshan, Dhaka, Dhaka Division, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-24 13:12:00', '2026-12-24 13:12:00', '2026-12-24 13:12:37', 'completed', NULL, NULL, NULL, NULL, '2026-12-24 13:12:00', '2026-12-24 13:12:37', 'cng', 4.48, 6, NULL, '[21]', 30, '2026-12-24 13:12:00', '2026-12-24 13:12:30', '[{"contact_id":21,"status":"accepted","name":"Ramina"}]'),
(60, 1, 'Police Plaza Jetty, Gulshan, Dhaka, Dhaka Division, Bangladesh', 'Banani Rail Station, Gulshan, Dhaka, Dhaka Division, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-24 13:14:08', '2026-12-24 13:14:08', '2026-12-24 13:15:38', 'completed', NULL, NULL, NULL, NULL, '2026-12-24 13:14:08', '2026-12-24 13:15:38', 'cng', 10.51, 13, NULL, '[21]', 30, '2026-12-24 13:14:10', '2026-12-24 13:14:40', '[{"contact_id":21,"status":"accepted","name":"Ramina"}]'),
(61, 50, 'Green Road Staff Quarter, Gate 1, Kalabagan Area, Dhaka, Dhaka Division, Bangladesh', 'Azimpur Etimkhana Road, Azimpur, Dhaka, Dhaka Division, Bangladesh', NULL, NULL, NULL, NULL, '2026-12-24 20:11:11', '2026-12-24 20:11:11', '2026-12-24 20:12:03', 'completed', NULL, NULL, NULL, NULL, '2026-12-24 20:11:11', '2026-12-24 20:12:03', 'car', 2.94, 5, NULL, '[]', 30, NULL, NULL, NULL);
INSERT INTO `trusted_contacts` (`id`, `user_id`, `name`, `phone`, `email`, `created_at`, `updated_at`, `relationship`, `priority_order`, `is_selected_for_sos`, `phone_verified_at`, `telegram_chat_id`, `telegram_linked_at`, `telegram_link_token_hash`, `telegram_link_expires_at`, `push_registration_token_hash`, `push_registration_expires_at`) VALUES
(1, 1, 'Labiba Binte Arif', '+8801711731579', 'labibabinte6253@gmail.com', '2026-12-10 10:12:06', '2026-12-16 09:32:23', 'Friend', 1, 1, '2026-12-10 10:12:42', '1128710377', '2026-12-16 09:32:23', NULL, NULL, NULL, NULL),
(2, 25, 'Demo Trusted Contact 1', '+8801700000001', NULL, '2026-12-13 01:50:46', '2026-12-13 01:50:46', 'Family', 1, 1, '2026-12-13 01:50:46', NULL, NULL, NULL, NULL, NULL, NULL),
(3, 25, 'Demo Trusted Contact 2', '+8801700000002', NULL, '2026-12-13 01:50:46', '2026-12-13 01:50:46', 'Friend', 2, 1, '2026-12-13 01:50:46', NULL, NULL, NULL, NULL, NULL, NULL),
(4, 1, 'Imran', '+8801755732905', 'labibabinte6253@gmail.com', '2026-12-12 08:23:06', '2026-12-19 23:35:56', 'Family', 2, 0, '2026-12-12 08:23:35', NULL, NULL, NULL, NULL, NULL, NULL),
(5, 1, 'Sumaila', '+8801911283214', 'labibabinte6253@gmail.com', '2026-12-12 10:39:38', '2026-12-12 23:21:05', 'sister', 3, 0, '2026-12-12 10:40:05', NULL, NULL, NULL, NULL, NULL, NULL),
(6, 1, 'Mashiyat', '+8801789320534', 'labibabinte6253@gmail.com', '2026-12-12 10:44:25', '2026-12-16 12:03:03', 'Friend', 4, 1, '2026-12-12 10:44:41', '7049804645', '2026-12-16 12:02:20', NULL, NULL, NULL, NULL),
(7, 1, 'Maisha', '+8801675005600', 'labibabinte6253@gmail.com', '2026-12-12 23:20:05', '2026-12-16 09:31:49', 'Sister', 5, 0, '2026-12-12 23:20:49', NULL, NULL, NULL, NULL, NULL, NULL),
(8, 27, 'William', '+88019853728449', 'william@gmail.com', '2026-12-09 11:48:56', '2026-12-09 11:50:51', 'friend?', 1, 0, '2026-12-09 11:50:51', NULL, NULL, NULL, NULL, NULL, NULL),
(9, 23, 'Rahim Ahmed', '+8801712345678', 'rahim@example.com', '2026-12-05 10:03:27', '2026-12-05 10:03:27', 'Brother', 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(10, 24, 'Rahim Ahmed', '+8801712345678', 'rahim@example.com', '2026-12-05 11:34:33', '2026-12-05 11:38:57', 'Brother', 1, 1, '2026-12-05 11:38:57', NULL, NULL, NULL, NULL, NULL, NULL),
(11, 25, 'Rahim Ahmed', '+8801711111111', 'rahim.test@example.com', '2026-12-05 12:41:18', '2026-12-07 02:54:56', 'Brother', 2, 0, '2026-12-07 02:54:56', NULL, NULL, NULL, NULL, NULL, NULL),
(12, 25, 'Nusrat Akter', '+8801822222222', 'nusrat.test@example.com', '2026-12-05 12:41:25', '2026-12-06 08:50:09', 'Friend', 1, 1, '2026-12-06 08:50:09', NULL, NULL, NULL, NULL, NULL, NULL),
(13, 25, 'Moltres', '+8801932838275', 'moltres@gmail.com', '2026-12-05 21:41:59', '2026-12-06 23:34:06', 'Family', 3, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(14, 3, 'Karim Uddin', '+8801822222761', 'karim.uddin@gmail.com', '2026-12-07 03:12:08', '2026-12-07 03:12:08', 'Family', 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(15, 13, 'Naima Siddik', '+8801711731579', 'naima@gmail.com', '2026-12-07 10:12:30', '2026-12-16 04:08:02', 'Family', 1, 0, '2026-12-09 06:55:20', NULL, '2026-12-15 12:04:58', NULL, NULL, NULL, NULL),
(16, 13, 'Anika', '+8801822222766', 'anika@gmail.com', '2026-12-09 08:40:23', '2026-12-11 09:41:58', 'Friend', 2, 0, '2026-12-09 08:41:10', NULL, NULL, NULL, NULL, NULL, NULL),
(17, 1, 'Rahim Ahmed', '+16505553438', 'rahim@gmail.com', '2026-12-09 09:07:00', '2026-12-24 12:26:58', 'Family', 1, 1, '2026-12-09 09:12:13', NULL, NULL, NULL, NULL, NULL, NULL),
(18, 2, 'Rahim Ahmed', '+8801932838279', 'rahim@gmail.com', '2026-12-09 09:50:48', '2026-12-11 08:06:13', 'Family', 1, 1, '2026-12-11 08:05:59', NULL, NULL, NULL, NULL, NULL, NULL),
(19, 1, 'Abir', '+8801611101725', 'jahin@gmail.com', '2026-12-12 11:39:11', '2026-12-24 12:26:58', 'Friend', 2, 1, '2026-12-12 11:39:37', NULL, NULL, NULL, NULL, NULL, NULL),
(20, 13, 'Abir', '+8801611101725', 'jahin@gmail.com', '2026-12-12 23:26:36', '2026-12-12 23:40:58', 'Friend', 3, 0, '2026-12-12 23:40:58', NULL, NULL, NULL, NULL, NULL, NULL),
(21, 1, 'Ramina', '+8801884959230', 'mashiyat.rk26@gmail.com', '2026-12-14 22:46:07', '2026-12-19 22:16:32', 'Family', 3, 1, '2026-12-14 22:46:49', '7049804645', '2026-12-19 22:16:32', NULL, NULL, NULL, NULL),
(22, 13, 'Ramina Siddika', '+8801884959230', 'ramina.siddika@gmail.com', '2026-12-16 04:06:05', '2026-12-16 04:08:02', 'Friend', 4, 1, '2026-12-16 04:06:38', NULL, '2026-12-16 04:07:34', NULL, NULL, NULL, NULL),
(23, 4, 'Ramina Siddika', '+8801884959230', 'ramina.siddika@gmail.com', '2026-12-17 08:14:20', '2026-12-17 08:15:46', 'Family', 1, 1, '2026-12-17 08:14:42', NULL, '2026-12-17 08:15:14', NULL, NULL, NULL, NULL),
(24, 47, 'Sarah Gomez', '+8801621363153', 'sarahgomaez16@gmail.com', '2026-12-13 05:24:06', '2026-12-13 05:24:06', 'friend', 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(25, 46, 'Reilynn Frost', '+8801755752388', 'rey.frost.16@gmail.com', '2026-12-19 09:17:51', '2026-12-19 09:24:03', 'friend', 1, 1, '2026-12-19 09:23:31', NULL, NULL, NULL, NULL, NULL, NULL),
(26, 49, 'Reilynn Frost', '+8801550673991', 'frost.hikari.26@gmail.com', '2026-12-20 05:09:00', '2026-12-20 05:16:10', 'family', 1, 1, '2026-12-20 05:15:44', NULL, NULL, NULL, NULL, NULL, NULL),
(27, 50, 'Fouzia rasna', '+8801755752388', 'rasnafriha26@gmail.com', '2026-12-24 18:01:26', '2026-12-24 20:13:15', 'family', 1, 1, '2026-12-24 18:03:11', NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `report_verifications` (`id`, `report_id`, `verified_by`, `status`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'confirmed', NULL, '2026-12-10 12:02:38', '2026-12-10 12:02:38'),
(2, 3, 11, 'confirmed', NULL, '2026-12-12 10:01:08', '2026-12-12 10:01:08'),
(3, 2, 11, 'confirmed', NULL, '2026-12-12 10:01:10', '2026-12-12 10:01:10'),
(4, 19, 13, 'confirmed', NULL, '2026-12-12 10:01:11', '2026-12-12 10:01:11'),
(5, 24, 46, 'confirmed', NULL, '2026-12-13 02:50:08', '2026-12-13 02:50:08');
INSERT INTO `safety_notifications` (`id`, `user_id`, `report_id`, `type`, `title`, `body`, `read_at`, `emailed_at`, `created_at`, `updated_at`) VALUES
(1, 26, 14, 'confirm_request', 'Demo: Report verification requested', 'This is a fictional demo incident. Please test the report verification feature.', NULL, NULL, '2026-12-20 04:29:18', '2026-12-20 04:29:18'),
(2, 28, 14, 'confirm_request', 'Demo: Report verification requested', 'This is a fictional demo incident. Please test the report verification feature.', NULL, NULL, '2026-12-20 04:29:18', '2026-12-20 04:29:18'),
(3, 27, 15, 'confirm_request', 'Demo: Report verification requested', 'This is a fictional demo incident. Please test the report verification feature.', NULL, NULL, '2026-12-20 04:29:18', '2026-12-20 04:29:18'),
(4, 32, 15, 'confirm_request', 'Demo: Report verification requested', 'This is a fictional demo incident. Please test the report verification feature.', '2026-12-19 23:35:23', NULL, '2026-12-20 04:29:18', '2026-12-19 23:35:23'),
(5, 26, 16, 'confirm_request', 'Demo: Report verification requested', 'This is a fictional demo incident. Please test the report verification feature.', NULL, NULL, '2026-12-20 04:29:18', '2026-12-20 04:29:18'),
(6, 28, 15, 'report_verified', 'Your report was verified', 'Your report is now verified and shown on the heatmap. You earned points.', NULL, NULL, '2026-12-19 23:46:40', '2026-12-19 23:46:40');
INSERT INTO `safety_point_events` (`id`, `user_id`, `report_id`, `type`, `points`, `created_at`, `updated_at`) VALUES
(1, 27, NULL, 'demo_adjustment', 1750, '2026-12-20 04:29:17', '2026-12-20 04:29:17'),
(2, 28, NULL, 'demo_adjustment', 1250, '2026-12-20 04:29:17', '2026-12-20 04:29:17'),
(3, 31, NULL, 'demo_adjustment', 800, '2026-12-20 04:29:17', '2026-12-20 04:29:17'),
(4, 26, NULL, 'demo_adjustment', 550, '2026-12-20 04:29:17', '2026-12-20 04:29:17'),
(5, 32, NULL, 'demo_adjustment', 250, '2026-12-20 04:29:17', '2026-12-20 04:29:17'),
(6, 32, 15, 'confirmation_given', 10, '2026-12-19 23:46:39', '2026-12-19 23:46:39'),
(7, 28, 15, 'report_verified', 50, '2026-12-19 23:46:40', '2026-12-19 23:46:40');
INSERT INTO `safety_report_confirmations` (`id`, `report_id`, `user_id`, `decision`, `created_at`, `updated_at`) VALUES
(1, 15, 32, 'confirmed', '2026-12-19 23:46:39', '2026-12-19 23:46:39');
INSERT INTO `sos_alerts` (`id`, `trip_id`, `user_id`, `alert_type`, `latitude`, `longitude`, `message`, `status`, `escalation_count`, `last_escalated_at`, `triggered_at`, `resolved_at`, `created_at`, `updated_at`) VALUES
(1, NULL, 1, 'sos', NULL, NULL, 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', 'resolved', 0, NULL, '2026-12-16 17:35:30', '2026-12-16 11:35:30', '2026-12-10 10:13:54', '2026-12-16 11:35:30'),
(2, NULL, 25, 'sos', 23.8103000, 90.4125000, 'DEMO: Sample SOS alert for testing the Alert Log.', 'resolved', 0, NULL, '2026-12-10 08:20:51', '2026-12-10 08:30:51', '2026-12-12 08:20:51', '2026-12-12 08:20:51'),
(3, NULL, 25, 'missed_checkin', 23.7806000, 90.4070000, 'DEMO: Sample missed check-in alert for testing.\n[Imported historical alert; closed to prevent automatic escalation.]', 'resolved', 0, NULL, '2026-12-11 08:20:51', NULL, '2026-12-12 08:20:51', '2026-12-12 08:20:51'),
(4, NULL, 1, 'sos', NULL, NULL, 'this is an demo text to check if feature is working', 'resolved', 0, NULL, '2026-12-16 17:35:22', '2026-12-16 11:35:22', '2026-12-12 08:24:27', '2026-12-16 11:35:22'),
(5, NULL, 1, 'sos', NULL, NULL, 'this is an demo text to check if feature is working', 'resolved', 0, NULL, '2026-12-16 17:35:12', '2026-12-16 11:35:12', '2026-12-12 08:24:56', '2026-12-16 11:35:12'),
(6, NULL, 1, 'sos', NULL, NULL, 'this is an demo text to check if feature is working', 'resolved', 0, NULL, '2026-12-16 17:34:01', '2026-12-16 11:34:01', '2026-12-12 08:27:15', '2026-12-16 11:34:01'),
(7, NULL, 1, 'sos', NULL, NULL, 'this is an demo text to check if feature is working 123', 'resolved', 0, NULL, '2026-12-16 17:33:49', '2026-12-16 11:33:49', '2026-12-12 09:22:54', '2026-12-16 11:33:49'),
(8, NULL, 1, 'sos', 23.8752974, 90.3903947, 'this is an demo text to check if feature is working\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.875297376597,90.390394662131', 'resolved', 0, NULL, '2026-12-16 17:33:40', '2026-12-16 11:33:40', '2026-12-12 10:41:08', '2026-12-16 11:33:40'),
(9, NULL, 1, 'sos', 23.8752978, 90.3903424, 'this is an demo text to check if feature is working\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.875297824302,90.390342402863', 'resolved', 0, NULL, '2026-12-16 17:33:32', '2026-12-16 11:33:32', '2026-12-12 10:42:31', '2026-12-16 11:33:32'),
(10, NULL, 1, 'sos', 23.8752984, 90.3903499, 'this is an demo text to check if feature is working\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.875298385709,90.39034994277', 'resolved', 0, NULL, '2026-12-16 17:33:21', '2026-12-16 11:33:21', '2026-12-12 10:42:58', '2026-12-16 11:33:21'),
(11, NULL, 1, 'sos', 23.8753266, 90.3902228, 'this is an demo text to check if feature is working\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.875326611655,90.390222777087', 'resolved', 0, NULL, '2026-12-16 17:33:11', '2026-12-16 11:33:11', '2026-12-12 10:43:35', '2026-12-16 11:33:11'),
(12, NULL, 1, 'sos', 23.8752760, 90.3902685, 'this is an demo text to check if feature is working\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.875276015325,90.390268509475', 'resolved', 0, NULL, '2026-12-16 17:33:02', '2026-12-16 11:33:02', '2026-12-12 10:45:00', '2026-12-16 11:33:02'),
(13, NULL, 1, 'sos', 23.8753147, 90.3903049, 'this is an demo text to check if feature is working\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.875314652003,90.39030491059', 'resolved', 0, NULL, '2026-12-16 17:32:51', '2026-12-16 11:32:51', '2026-12-12 10:45:25', '2026-12-16 11:32:51'),
(14, NULL, 1, 'sos', 23.8752987, 90.3904125, 'this is an demo text to check if feature is working\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.875298749782,90.390412480003', 'resolved', 0, NULL, '2026-12-16 17:31:02', '2026-12-16 11:31:02', '2026-12-12 10:55:27', '2026-12-16 11:31:02'),
(15, NULL, 1, 'sos', 23.8753645, 90.3901733, 'this is an demo text to check if feature is working\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.875364501069,90.39017334279', 'resolved', 0, NULL, '2026-12-16 17:30:53', '2026-12-16 11:30:53', '2026-12-12 11:24:22', '2026-12-16 11:30:53'),
(16, NULL, 1, 'sos', 23.8754026, 90.3901255, 'this is an demo text to check if feature is working\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.875402587091,90.390125451801', 'resolved', 0, NULL, '2026-12-16 17:27:19', '2026-12-16 11:27:19', '2026-12-12 11:25:06', '2026-12-16 11:27:19'),
(17, NULL, 1, 'sos', 23.8754026, 90.3901255, 'hello check\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.875402587091,90.390125451801', 'resolved', 0, NULL, '2026-12-16 17:27:10', '2026-12-16 11:27:10', '2026-12-12 11:25:26', '2026-12-16 11:27:10'),
(18, NULL, 1, 'sos', 23.8753046, 90.3904339, 'hello check\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.875304640466,90.390433918659', 'resolved', 0, NULL, '2026-12-16 17:27:02', '2026-12-16 11:27:02', '2026-12-12 11:25:52', '2026-12-16 11:27:02'),
(19, NULL, 1, 'sos', 23.7729050, 90.4241900, 'hello check\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.772905,90.42419', 'resolved', 0, NULL, '2026-12-16 17:26:52', '2026-12-16 11:26:52', '2026-12-12 22:34:25', '2026-12-16 11:26:52'),
(20, NULL, 1, 'sos', 23.7728727, 90.4241269, 'hello check\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.772872696432,90.424126854298', 'resolved', 0, NULL, '2026-12-16 17:04:38', '2026-12-16 11:04:38', '2026-12-12 23:21:29', '2026-12-16 11:04:38'),
(21, NULL, 1, 'sos', 23.7729452, 90.4241584, 'hello check\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.772945154053,90.424158367062', 'resolved', 1, '2026-12-16 09:21:04', '2026-12-16 15:21:21', '2026-12-16 09:21:21', '2026-12-12 23:48:33', '2026-12-16 09:21:21'),
(22, 7, 1, 'missed_checkin', NULL, NULL, 'The expected trip arrival time has passed without completion.\n[Imported historical alert; closed to prevent automatic escalation.]', 'resolved', 0, NULL, '2026-12-16 09:31:03', NULL, '2026-12-16 09:31:03', '2026-12-16 09:31:03'),
(23, 7, 1, 'sos', 23.8754140, 90.3902165, 'SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.875413968002,90.390216546403\n\nLive tracking:\n[expired private link removed during merge]', 'resolved', 0, NULL, '2026-12-16 15:33:54', '2026-12-16 09:33:54', '2026-12-16 09:32:55', '2026-12-16 09:33:54'),
(24, 7, 1, 'sos', 23.8753263, 90.3902911, 'SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.875326264199,90.390291122643\n\nLive tracking:\n[expired private link removed during merge]', 'resolved', 0, NULL, '2026-12-16 16:57:03', '2026-12-16 10:57:02', '2026-12-16 09:34:51', '2026-12-16 10:57:03'),
(25, 11, 1, 'sos', 23.8754101, 90.3902167, 'SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.875410056613,90.390216711748\n\nLive tracking:\n[expired private link removed during merge]', 'resolved', 3, '2026-12-16 10:53:07', '2026-12-16 17:55:48', '2026-12-16 10:56:29', '2026-12-16 10:44:40', '2026-12-16 10:56:29'),
(26, 12, 1, 'missed_checkin', NULL, NULL, 'The expected trip arrival time has passed without completion.\n[Imported historical alert; closed to prevent automatic escalation.]', 'resolved', 0, NULL, '2026-12-16 11:26:04', NULL, '2026-12-16 11:26:04', '2026-12-16 11:26:04'),
(27, 12, 1, 'sos', 23.8752899, 90.3904572, 'SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.875289948973,90.390457233554\n\nLive tracking:\n[expired private link removed during merge]', 'resolved', 1, '2026-12-16 11:30:09', '2026-12-16 17:30:09', '2026-12-16 11:30:08', '2026-12-16 11:27:44', '2026-12-16 11:30:09'),
(28, 12, 1, 'sos', 23.8753119, 90.3904537, 'SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.875311907523,90.39045371278\n\nLive tracking:\n[expired private link removed during merge]', 'resolved', 2, '2026-12-16 11:45:08', '2026-12-16 17:47:09', '2026-12-16 11:47:09', '2026-12-16 11:39:32', '2026-12-16 11:47:09'),
(29, 12, 1, 'sos', 23.8685000, 94.1312000, 'SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.8685,94.1312\n\nLive tracking:\n[expired private link removed during merge]', 'resolved', 0, NULL, '2026-12-16 18:00:18', '2026-12-16 12:00:18', '2026-12-16 11:52:26', '2026-12-16 12:00:18'),
(30, 12, 1, 'sos', 23.8752616, 90.3904244, 'SOS ALERT from Nusrat Jahan:\nyo\n\nMy last known location:\nhttps://www.google.com/maps?q=23.875261619262,90.390424404879\n\nLive tracking:\n[expired private link removed during merge]', 'resolved', 0, NULL, '2026-12-19 17:06:36', '2026-12-19 11:06:36', '2026-12-16 12:03:16', '2026-12-19 11:06:36'),
(31, 15, 1, 'missed_checkin', NULL, NULL, 'The expected trip arrival time has passed without completion.', 'resolved', 0, NULL, '2026-12-16 19:02:28', '2026-12-16 13:02:28', '2026-12-16 13:00:03', '2026-12-16 13:02:28'),
(32, 16, 1, 'missed_checkin', 23.8752875, 90.3904371, 'Expected arrival and grace period passed without safe arrival confirmation.', 'resolved', 0, NULL, '2026-12-17 05:15:30', '2026-12-16 23:15:30', '2026-12-16 13:09:33', '2026-12-16 23:15:30'),
(33, 17, 1, 'missed_checkin', 23.7775811, 90.4165506, 'Expected arrival and grace period passed without safe arrival confirmation.', 'resolved', 0, NULL, '2026-12-17 05:19:10', '2026-12-16 23:19:10', '2026-12-16 23:18:44', '2026-12-16 23:19:10'),
(34, 18, 1, 'missed_checkin', 23.7775327, 90.4165050, 'Expected arrival and grace period passed without safe arrival confirmation.', 'resolved', 0, NULL, '2026-12-17 05:47:34', '2026-12-16 23:47:34', '2026-12-16 23:47:14', '2026-12-16 23:47:34'),
(35, 21, 1, 'missed_checkin', 23.7775472, 90.4165046, 'Expected arrival and grace period passed without safe arrival confirmation.', 'resolved', 0, NULL, '2026-12-17 06:35:22', '2026-12-17 00:35:22', '2026-12-17 00:31:04', '2026-12-17 00:35:22'),
(36, 22, 1, 'missed_checkin', 23.7778961, 90.4165317, 'Expected arrival and grace period passed without safe arrival confirmation.', 'resolved', 0, NULL, '2026-12-17 06:39:29', '2026-12-17 00:39:29', '2026-12-17 00:37:14', '2026-12-17 00:39:29'),
(37, 23, 1, 'missed_checkin', 23.7780466, 90.4165630, 'Expected arrival and grace period passed without safe arrival confirmation.', 'resolved', 0, NULL, '2026-12-17 07:23:32', '2026-12-17 01:23:32', '2026-12-17 01:22:44', '2026-12-17 01:23:32'),
(38, NULL, 1, 'sos', 23.8753024, 90.3904437, 'SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.875302380845,90.390443713725', 'resolved', 0, NULL, '2026-12-19 17:07:40', '2026-12-19 11:07:40', '2026-12-19 11:07:03', '2026-12-19 11:07:40'),
(39, 24, 1, 'missed_checkin', 23.8753178, 90.3902781, 'Expected arrival and grace period passed without safe arrival confirmation.', 'resolved', 0, NULL, '2026-12-19 17:15:11', '2026-12-19 11:15:11', '2026-12-19 11:12:53', '2026-12-19 11:15:11'),
(40, 25, 1, 'missed_checkin', 23.8753066, 90.3904192, 'Expected arrival and grace period passed without safe arrival confirmation.', 'resolved', 0, NULL, '2026-12-19 19:33:27', '2026-12-19 13:33:27', '2026-12-19 11:17:13', '2026-12-19 13:33:27');
INSERT INTO `sos_alerts` (`id`, `trip_id`, `user_id`, `alert_type`, `latitude`, `longitude`, `message`, `status`, `escalation_count`, `last_escalated_at`, `triggered_at`, `resolved_at`, `created_at`, `updated_at`) VALUES
(41, 26, 1, 'missed_checkin', 23.8753641, 90.3903350, 'Expected arrival and grace period passed without safe arrival confirmation.', 'resolved', 0, NULL, '2026-12-19 19:54:06', '2026-12-19 13:54:06', '2026-12-19 13:53:53', '2026-12-19 13:54:06'),
(42, NULL, 1, 'missed_checkin', 23.8753456, 90.3903024, 'Expected arrival and grace period passed without safe arrival confirmation.', 'resolved', 0, NULL, '2026-12-19 20:10:00', '2026-12-19 14:10:00', '2026-12-19 14:00:54', '2026-12-19 14:10:00'),
(43, 33, 1, 'missed_checkin', NULL, NULL, 'Expected arrival and grace period passed without safe arrival confirmation.', 'resolved', 0, NULL, '2026-12-19 20:34:59', '2026-12-19 14:34:59', '2026-12-19 14:34:33', '2026-12-19 14:34:59'),
(44, 34, 1, 'missed_checkin', 23.8753440, 90.3903109, 'Expected arrival and grace period passed without safe arrival confirmation.', 'resolved', 0, NULL, '2026-12-20 04:01:13', '2026-12-19 22:01:13', '2026-12-19 14:35:53', '2026-12-19 22:01:13'),
(45, 34, 1, 'sos', 23.8753806, 90.3902309, 'SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.875380634033,90.390230902011\n\nLive tracking:\n[expired private link removed during merge]', 'resolved', 0, NULL, '2026-12-19 20:37:03', '2026-12-19 14:37:03', '2026-12-19 14:36:15', '2026-12-19 14:37:03'),
(46, NULL, 1, 'sos', 23.7729198, 90.4241016, 'SOS ALERT from Nusrat Jahan:\nhello check up on me\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772919758003,90.424101572616', 'resolved', 3, '2026-12-19 22:21:16', '2026-12-20 05:53:38', '2026-12-19 23:53:38', '2026-12-19 22:12:04', '2026-12-19 23:53:38'),
(47, NULL, 1, 'sos', 23.7729495, 90.4241570, 'SOS ALERT from Nusrat Jahan:\nhello check up on me\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772949505522,90.424157009944', 'resolved', 0, NULL, '2026-12-20 04:23:40', '2026-12-19 22:23:40', '2026-12-19 22:21:08', '2026-12-19 22:23:40'),
(48, 35, 1, 'missed_checkin', 23.7728754, 90.4241559, 'Expected arrival and grace period passed without safe arrival confirmation.', 'resolved', 0, NULL, '2026-12-20 04:51:34', '2026-12-19 22:51:34', '2026-12-19 22:38:24', '2026-12-19 22:51:34'),
(49, NULL, 1, 'sos', 23.7729452, 90.4241584, 'SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772945154053,90.424158367062', 'resolved', 3, '2026-12-19 23:43:12', '2026-12-20 05:44:04', '2026-12-19 23:44:04', '2026-12-19 23:36:34', '2026-12-19 23:44:04'),
(50, 38, 1, 'missed_checkin', NULL, NULL, 'Expected arrival and grace period passed without safe arrival confirmation.', 'resolved', 0, NULL, '2026-12-20 05:43:34', '2026-12-19 23:43:34', '2026-12-19 23:42:13', '2026-12-19 23:43:34'),
(51, NULL, 1, 'sos', 23.7729452, 90.4241584, 'SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772945154053,90.424158367062', 'resolved', 3, '2026-12-19 23:53:12', '2026-12-20 05:53:18', '2026-12-19 23:53:18', '2026-12-19 23:44:27', '2026-12-19 23:53:18'),
(52, 39, 1, 'missed_checkin', 23.7732780, 90.4248690, 'Expected arrival and grace period passed without safe arrival confirmation.', 'resolved', 0, NULL, '2026-12-23 13:28:38', '2026-12-23 07:28:38', '2026-12-22 23:07:03', '2026-12-23 07:28:38'),
(53, 40, 1, 'missed_checkin', 23.8753150, 90.3903306, 'Expected arrival and grace period passed without safe arrival confirmation.', 'resolved', 0, NULL, '2026-12-23 14:29:46', '2026-12-23 08:29:46', '2026-12-23 08:25:54', '2026-12-23 08:29:46'),
(54, 41, 1, 'missed_checkin', 23.8753154, 90.3903052, 'Expected arrival and grace period passed without safe arrival confirmation.', 'resolved', 0, NULL, '2026-12-23 14:30:45', '2026-12-23 08:30:45', '2026-12-23 08:30:33', '2026-12-23 08:30:45'),
(55, 43, 1, 'missed_checkin', 23.8752954, 90.3903880, 'Expected arrival and grace period passed without safe arrival confirmation.', 'resolved', 0, NULL, '2026-12-25 15:47:30', '2026-12-25 09:47:30', '2026-12-25 09:04:24', '2026-12-25 09:47:30'),
(56, NULL, 13, 'sos', NULL, NULL, 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', 'resolved', 1, '2026-12-16 01:04:18', '2026-12-16 07:09:39', '2026-12-16 01:09:39', '2026-12-12 11:27:53', '2026-12-16 01:09:39'),
(57, NULL, 13, 'sos', 23.7867688, 90.3874679, 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.786768761748,90.387467932225', 'resolved', 0, NULL, '2026-12-16 07:09:39', '2026-12-16 01:09:39', '2026-12-12 11:29:09', '2026-12-16 01:09:39'),
(58, NULL, 1, 'sos', NULL, NULL, 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', 'resolved', 2, '2026-12-16 01:07:34', '2026-12-16 07:09:39', '2026-12-16 01:09:39', '2026-12-12 11:39:59', '2026-12-16 01:09:39'),
(59, NULL, 1, 'sos', 23.7868259, 90.3874793, 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.786825888485,90.387479324132', 'resolved', 2, '2026-12-16 01:07:36', '2026-12-16 07:09:39', '2026-12-16 01:09:39', '2026-12-12 11:40:25', '2026-12-16 01:09:39'),
(60, 52, 1, 'missed_checkin', NULL, NULL, 'The expected trip arrival time has passed without completion.', 'resolved', 0, NULL, '2026-12-16 07:09:39', '2026-12-16 01:09:39', '2026-12-12 12:28:00', '2026-12-16 01:09:39'),
(61, NULL, 13, 'sos', NULL, NULL, 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', 'resolved', 1, '2026-12-16 01:04:21', '2026-12-16 07:09:39', '2026-12-16 01:09:39', '2026-12-12 23:46:13', '2026-12-16 01:09:39'),
(62, NULL, 1, 'sos', NULL, NULL, 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', 'resolved', 2, '2026-12-16 01:07:38', '2026-12-16 07:09:39', '2026-12-16 01:09:39', '2026-12-15 11:50:28', '2026-12-16 01:09:39'),
(63, NULL, 1, 'sos', NULL, NULL, 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', 'resolved', 2, '2026-12-16 01:07:39', '2026-12-16 07:09:39', '2026-12-16 01:09:39', '2026-12-15 11:50:47', '2026-12-16 01:09:39'),
(64, NULL, 1, 'sos', NULL, NULL, 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', 'resolved', 2, '2026-12-16 01:07:40', '2026-12-16 07:09:39', '2026-12-16 01:09:39', '2026-12-15 11:54:16', '2026-12-16 01:09:39'),
(65, NULL, 13, 'sos', NULL, NULL, 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', 'resolved', 0, NULL, '2026-12-16 07:09:39', '2026-12-16 01:09:39', '2026-12-15 12:07:54', '2026-12-16 01:09:39'),
(66, NULL, 13, 'sos', NULL, NULL, 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', 'resolved', 0, NULL, '2026-12-16 07:09:39', '2026-12-16 01:09:39', '2026-12-15 12:08:12', '2026-12-16 01:09:39'),
(67, NULL, 13, 'sos', NULL, NULL, 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', 'resolved', 0, NULL, '2026-12-16 07:09:39', '2026-12-16 01:09:39', '2026-12-15 12:10:25', '2026-12-16 01:09:39'),
(68, NULL, 13, 'sos', NULL, NULL, 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', 'resolved', 0, NULL, '2026-12-16 07:09:39', '2026-12-16 01:09:39', '2026-12-15 12:10:32', '2026-12-16 01:09:39'),
(69, NULL, 24, 'sos', NULL, NULL, 'SOS ALERT from Test User (SafeRoute)\nEmergency! I need help. Please check my location and contact me immediately.\nLast known location: unavailable\nTime: 15 Dec 2026, 6:55 PM', 'resolved', 2, '2026-12-16 01:07:40', '2026-12-16 07:09:39', '2026-12-16 01:09:39', '2026-12-15 12:55:35', '2026-12-16 01:09:39'),
(70, NULL, 24, 'sos', NULL, NULL, 'SOS ALERT from Test User (SafeRoute)\nEmergency! I need help. Please check my location and contact me immediately.\nLast known location: unavailable\nTime: 15 Dec 2026, 7:12 PM', 'resolved', 2, '2026-12-16 01:07:40', '2026-12-16 07:09:39', '2026-12-16 01:09:39', '2026-12-15 13:12:39', '2026-12-16 01:09:39'),
(71, 52, 1, 'sos', 23.7868012, 90.3875275, 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786801199936,90.387527513687\n\nLive tracking:\n[expired private link removed during merge]', 'resolved', 0, NULL, '2026-12-16 07:14:20', '2026-12-16 01:14:20', '2026-12-16 01:12:23', '2026-12-16 01:14:20'),
(72, 52, 1, 'sos', 23.7868146, 90.3875384, 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786814567264,90.387538446178\n\nLive tracking:\n[expired private link removed during merge]', 'resolved', 0, NULL, '2026-12-16 09:45:08', '2026-12-16 03:45:08', '2026-12-16 03:42:45', '2026-12-16 03:45:08'),
(73, NULL, 13, 'sos', 23.7867462, 90.3875486, 'SOS ALERT from Sabbir Ahmed:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786746175673,90.387548562684', 'resolved', 3, '2026-12-16 04:17:05', '2026-12-16 11:02:49', '2026-12-16 05:02:49', '2026-12-16 04:08:15', '2026-12-16 05:02:49'),
(74, NULL, 13, 'sos', 23.7868488, 90.3875396, 'SOS ALERT from Sabbir Ahmed:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786848798642,90.387539553823', 'resolved', 2, '2026-12-16 04:14:09', '2026-12-16 11:01:12', '2026-12-16 05:01:12', '2026-12-16 04:09:15', '2026-12-16 05:01:12'),
(75, 53, 1, 'sos', 23.7868018, 90.3875385, 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786801805377,90.387538511186\n\nLive tracking:\n[expired private link removed during merge]', 'resolved', 1, '2026-12-16 04:21:02', '2026-12-16 10:21:51', '2026-12-16 04:21:51', '2026-12-16 04:18:30', '2026-12-16 04:21:51'),
(76, 54, 1, 'sos', 23.7867660, 90.3875232, 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786766039034,90.38752321724\n\nLive tracking:\n[expired private link removed during merge]', 'resolved', 0, NULL, '2026-12-16 10:23:43', '2026-12-16 04:23:43', '2026-12-16 04:22:05', '2026-12-16 04:23:43'),
(77, 54, 1, 'sos', 23.7867781, 90.3875612, 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786778077324,90.387561232423\n\nLive tracking:\n[expired private link removed during merge]', 'resolved', 3, '2026-12-16 04:32:04', '2026-12-16 17:37:41', '2026-12-16 11:37:41', '2026-12-16 04:23:55', '2026-12-16 11:37:41'),
(78, 54, 1, 'sos', 23.7867823, 90.3875408, 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786782316932,90.387540839713\n\nLive tracking:\n[expired private link removed during merge]', 'resolved', 3, '2026-12-16 04:32:09', '2026-12-16 17:29:47', '2026-12-16 11:29:47', '2026-12-16 04:24:43', '2026-12-16 11:29:47'),
(79, 54, 1, 'sos', 23.7867271, 90.3874702, 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786727073084,90.387470167213\n\nLive tracking:\n[expired private link removed during merge]', 'resolved', 1, '2026-12-16 04:32:11', '2026-12-16 10:34:38', '2026-12-16 04:34:38', '2026-12-16 04:29:21', '2026-12-16 04:34:38'),
(80, 54, 1, 'sos', 23.7867362, 90.3875453, 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786736224735,90.387545250337\n\nLive tracking:\n[expired private link removed during merge]', 'resolved', 0, NULL, '2026-12-16 10:35:41', '2026-12-16 04:35:41', '2026-12-16 04:34:49', '2026-12-16 04:35:41');
INSERT INTO `sos_alerts` (`id`, `trip_id`, `user_id`, `alert_type`, `latitude`, `longitude`, `message`, `status`, `escalation_count`, `last_escalated_at`, `triggered_at`, `resolved_at`, `created_at`, `updated_at`) VALUES
(81, 47, 15, 'missed_checkin', NULL, NULL, 'The expected trip arrival time has passed without completion.\n[Imported historical alert; closed to prevent automatic escalation.]', 'resolved', 0, NULL, '2026-12-16 04:50:00', NULL, '2026-12-16 04:50:00', '2026-12-16 04:50:00'),
(82, 48, 15, 'missed_checkin', NULL, NULL, 'The expected trip arrival time has passed without completion.\n[Imported historical alert; closed to prevent automatic escalation.]', 'resolved', 0, NULL, '2026-12-16 04:50:00', NULL, '2026-12-16 04:50:00', '2026-12-16 04:50:00'),
(83, 53, 1, 'missed_checkin', NULL, NULL, 'The expected trip arrival time has passed without completion.', 'resolved', 0, NULL, '2026-12-20 04:12:42', '2026-12-19 22:12:42', '2026-12-16 04:50:00', '2026-12-19 22:12:42'),
(84, 53, 1, 'sos', NULL, NULL, 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nLive tracking:\n[expired private link removed during merge]', 'resolved', 3, '2026-12-16 11:37:01', '2026-12-16 17:37:24', '2026-12-16 11:37:24', '2026-12-16 11:30:06', '2026-12-16 11:37:24'),
(85, NULL, 25, 'missed_checkin', 23.7806000, 90.4070000, 'DEMO: Sample missed check-in alert for testing.\n[Imported historical alert; closed to prevent automatic escalation.]', 'resolved', 0, NULL, '2026-12-16 07:37:26', NULL, '2026-12-17 07:37:26', '2026-12-17 07:37:26'),
(86, 53, 1, 'sos', 23.7868053, 90.3874931, 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786805317371,90.387493059217\n\nLive tracking:\n[expired private link removed during merge]', 'resolved', 0, NULL, '2026-12-17 14:05:38', '2026-12-17 08:05:38', '2026-12-17 08:04:42', '2026-12-17 08:05:38'),
(87, NULL, 4, 'sos', 23.7866974, 90.3874587, 'SOS ALERT from Fahim Hasan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786697445672,90.387458675047\n[Imported historical alert; closed to prevent automatic escalation.]', 'resolved', 3, '2026-12-17 08:24:02', '2026-12-17 14:24:02', NULL, '2026-12-17 08:15:55', '2026-12-17 08:24:02'),
(88, NULL, 25, 'sos', 23.8103000, 90.4125000, 'DEMO: Sample SOS alert for testing the Alert Log.', 'resolved', 0, NULL, '2026-12-17 22:10:07', '2026-12-17 22:20:07', '2026-12-19 22:10:07', '2026-12-19 22:10:07'),
(89, 53, 1, 'sos', 23.7723572, 90.4241186, 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772357196967,90.424118568966\n\nLive tracking:\n[expired private link removed during merge]', 'resolved', 0, NULL, '2026-12-20 04:11:59', '2026-12-19 22:11:59', '2026-12-19 22:11:29', '2026-12-19 22:11:59'),
(90, 55, 1, 'missed_checkin', 23.7722988, 90.4241282, 'Expected arrival and grace period passed without safe arrival confirmation.', 'resolved', 0, NULL, '2026-12-20 04:19:04', '2026-12-19 22:19:04', '2026-12-19 22:18:30', '2026-12-19 22:19:04'),
(91, NULL, 1, 'sos', 23.7723354, 90.4241066, 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772335414602,90.424106551478', 'resolved', 0, NULL, '2026-12-20 04:20:15', '2026-12-19 22:20:15', '2026-12-19 22:19:23', '2026-12-19 22:20:15'),
(92, NULL, 1, 'sos', 23.7723732, 90.4240910, 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772373193376,90.424090990869', 'resolved', 0, NULL, '2026-12-20 04:21:27', '2026-12-19 22:21:27', '2026-12-19 22:20:26', '2026-12-19 22:21:27'),
(93, NULL, 1, 'sos', 23.7723414, 90.4241517, 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772341359133,90.424151748281', 'resolved', 2, '2026-12-19 22:46:02', '2026-12-20 04:46:07', '2026-12-19 22:46:07', '2026-12-19 22:39:22', '2026-12-19 22:46:07'),
(94, 57, 1, 'sos', 23.7723430, 90.4241049, 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772342987659,90.424104919194\n\nLive tracking:\n[expired private link removed during merge]', 'resolved', 2, '2026-12-19 22:53:02', '2026-12-20 04:53:40', '2026-12-19 22:53:40', '2026-12-19 22:47:23', '2026-12-19 22:53:40'),
(95, 58, 1, 'missed_checkin', 23.7723330, 90.4241016, 'Expected arrival and grace period passed without safe arrival confirmation.', 'resolved', 0, NULL, '2026-12-24 19:11:50', '2026-12-24 13:11:50', '2026-12-19 22:55:10', '2026-12-24 13:11:50'),
(96, 58, 1, 'sos', 23.7723330, 90.4241016, 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772333,90.4241016\n\nLive tracking:\n[expired private link removed during merge]', 'resolved', 3, '2026-12-20 09:33:05', '2026-12-21 14:48:55', '2026-12-21 08:48:55', '2026-12-20 09:14:47', '2026-12-21 08:48:55'),
(97, 58, 1, 'sos', 23.7723330, 90.4241016, 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772333,90.4241016\n\nLive tracking:\n[expired private link removed during merge]', 'resolved', 1, '2026-12-24 12:30:06', '2026-12-24 18:32:08', '2026-12-24 12:32:08', '2026-12-24 12:27:03', '2026-12-24 12:32:08'),
(98, 58, 1, 'sos', 23.7723330, 90.4241016, 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772333,90.4241016\n\nLive tracking:\n[expired private link removed during merge]', 'resolved', 1, '2026-12-24 12:45:02', '2026-12-24 18:46:10', '2026-12-24 12:46:10', '2026-12-24 12:42:02', '2026-12-24 12:46:10'),
(99, 58, 1, 'sos', 23.7723330, 90.4241016, 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772333,90.4241016\n\nLive tracking:\n[expired private link removed during merge]', 'resolved', 0, NULL, '2026-12-24 18:59:36', '2026-12-24 12:59:36', '2026-12-24 12:56:16', '2026-12-24 12:59:36'),
(100, 59, 1, 'missed_checkin', NULL, NULL, 'Expected arrival and grace period passed without safe arrival confirmation.', 'resolved', 0, NULL, '2026-12-24 19:12:37', '2026-12-24 13:12:37', '2026-12-24 13:12:30', '2026-12-24 13:12:37'),
(101, 60, 1, 'missed_checkin', NULL, NULL, 'Expected arrival and grace period passed without safe arrival confirmation.', 'resolved', 0, NULL, '2026-12-24 19:15:38', '2026-12-24 13:15:38', '2026-12-24 13:14:40', '2026-12-24 13:15:38'),
(102, NULL, 25, 'sos', 23.8103, 90.4125, 'DEMO: Sample SOS alert for testing the Alert Log.', 'resolved', 0, NULL, '2026-12-11 01:50:46', '2026-12-11 02:00:46', '2026-12-13 01:50:46', '2026-12-13 01:50:46'),
(103, NULL, 25, 'missed_checkin', 23.7806, 90.407, 'DEMO: Sample missed check-in alert for testing.\n[Imported historical alert; closed to prevent automatic escalation.]', 'resolved', 0, NULL, '2026-12-12 01:50:46', NULL, '2026-12-13 01:50:46', '2026-12-13 01:50:46');
INSERT INTO `notifications` (`id`, `user_id`, `trip_id`, `sos_alert_id`, `trusted_contact_id`, `type`, `recipient`, `message`, `status`, `resend_count`, `last_resent_at`, `sent_at`, `acknowledged_at`, `created_at`, `updated_at`, `acknowledgement_token_hash`, `acknowledgement_response`, `handed_off_at`) VALUES
(1, NULL, NULL, NULL, NULL, 'whatsapp', '+8801711731579', 'I need gone', 'failed', 0, NULL, NULL, NULL, '2026-12-10 09:19:10', '2026-12-10 09:19:10', NULL, NULL, NULL),
(2, NULL, NULL, NULL, NULL, 'messenger', '+8801711731579', 'I need gone', 'failed', 0, NULL, NULL, NULL, '2026-12-10 09:19:45', '2026-12-10 09:19:45', NULL, NULL, NULL),
(3, NULL, NULL, NULL, NULL, 'messenger', '+8801711731579', 'I need gone', 'failed', 0, NULL, NULL, NULL, '2026-12-10 09:21:47', '2026-12-10 09:21:47', NULL, NULL, NULL),
(4, NULL, NULL, NULL, NULL, 'messenger', '+8801711731579', 'I need gone', 'failed', 0, NULL, NULL, NULL, '2026-12-10 09:22:02', '2026-12-10 09:22:02', NULL, NULL, NULL),
(5, NULL, NULL, NULL, NULL, 'demo', '+8801700000001', 'DEMO: Notification record for Alert #5', 'failed', 0, NULL, NULL, NULL, '2026-12-10 09:35:48', '2026-12-10 09:35:48', NULL, NULL, NULL),
(6, NULL, NULL, NULL, NULL, 'demo', '+8801700000002', 'DEMO: Notification record for Alert #5', 'failed', 0, NULL, NULL, NULL, '2026-12-10 09:35:48', '2026-12-10 09:35:48', NULL, NULL, NULL),
(7, NULL, NULL, NULL, NULL, 'demo', '+8801700000001', 'DEMO: Notification record for Alert #6', 'failed', 0, NULL, NULL, NULL, '2026-12-10 09:35:48', '2026-12-10 09:35:48', NULL, NULL, NULL),
(8, NULL, NULL, NULL, NULL, 'demo', '+8801700000002', 'DEMO: Notification record for Alert #6', 'failed', 0, NULL, NULL, NULL, '2026-12-10 09:35:48', '2026-12-10 09:35:48', NULL, NULL, NULL),
(9, 1, NULL, 1, 1, 'whatsapp', '+8801711731579', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', 'failed', 0, NULL, NULL, NULL, '2026-12-10 10:13:54', '2026-12-10 10:13:54', NULL, NULL, NULL),
(10, 25, NULL, 2, 2, 'demo', '+8801700000001', 'DEMO: Notification record for Alert #8', 'failed', 0, NULL, NULL, NULL, '2026-12-12 08:20:51', '2026-12-12 08:20:51', NULL, NULL, NULL),
(11, 25, NULL, 2, 3, 'demo', '+8801700000002', 'DEMO: Notification record for Alert #8', 'failed', 0, NULL, NULL, NULL, '2026-12-12 08:20:51', '2026-12-12 08:20:51', NULL, NULL, NULL),
(12, 25, NULL, 3, 2, 'demo', '+8801700000001', 'DEMO: Notification record for Alert #9', 'failed', 0, NULL, NULL, NULL, '2026-12-12 08:20:51', '2026-12-12 08:20:51', NULL, NULL, NULL),
(13, 25, NULL, 3, 3, 'demo', '+8801700000002', 'DEMO: Notification record for Alert #9', 'failed', 0, NULL, NULL, NULL, '2026-12-12 08:20:51', '2026-12-12 08:20:51', NULL, NULL, NULL),
(14, 1, NULL, 4, 1, 'sms', '+8801711731579', 'this is an demo text to check if feature is working\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'failed', 0, NULL, NULL, NULL, '2026-12-12 08:24:27', '2026-12-12 08:24:27', NULL, NULL, NULL),
(15, 1, NULL, 4, 4, 'sms', '+8801755732905', 'this is an demo text to check if feature is working\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'failed', 0, NULL, NULL, NULL, '2026-12-12 08:24:27', '2026-12-12 08:24:27', NULL, NULL, NULL),
(16, 1, NULL, 5, 1, 'whatsapp', '+8801711731579', 'this is an demo text to check if feature is working\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'failed', 0, NULL, NULL, NULL, '2026-12-12 08:24:56', '2026-12-12 08:24:56', NULL, NULL, NULL),
(17, 1, NULL, 5, 4, 'whatsapp', '+8801755732905', 'this is an demo text to check if feature is working\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'failed', 0, NULL, NULL, NULL, '2026-12-12 08:24:56', '2026-12-12 08:24:56', NULL, NULL, NULL),
(18, 1, NULL, 6, 1, 'messenger', '+8801711731579', 'this is an demo text to check if feature is working\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'failed', 0, NULL, NULL, NULL, '2026-12-12 08:27:15', '2026-12-12 08:27:15', NULL, NULL, NULL),
(19, 1, NULL, 6, 4, 'messenger', '+8801755732905', 'this is an demo text to check if feature is working\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'failed', 0, NULL, NULL, NULL, '2026-12-12 08:27:15', '2026-12-12 08:27:15', NULL, NULL, NULL),
(20, 1, NULL, 7, 4, 'whatsapp', '+8801755732905', 'this is an demo text to check if feature is working 123\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'failed', 0, NULL, NULL, '2026-12-12 09:25:34', '2026-12-12 09:22:54', '2026-12-12 09:25:34', NULL, 'responding', NULL),
(21, 1, NULL, 8, 5, 'whatsapp', '+8801911283214', 'this is an demo text to check if feature is working\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.875297376597,90.390394662131\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'failed', 0, NULL, NULL, NULL, '2026-12-12 10:41:08', '2026-12-12 10:41:08', NULL, NULL, NULL),
(22, 1, NULL, 9, 4, 'whatsapp', '+8801755732905', 'this is an demo text to check if feature is working\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.875297824302,90.390342402863\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'failed', 0, NULL, NULL, NULL, '2026-12-12 10:42:31', '2026-12-12 10:42:31', NULL, NULL, NULL),
(23, 1, NULL, 10, 4, 'whatsapp', '+8801755732905', 'this is an demo text to check if feature is working\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.875298385709,90.39034994277\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'failed', 0, NULL, NULL, NULL, '2026-12-12 10:42:58', '2026-12-12 10:42:58', NULL, NULL, NULL),
(24, 1, NULL, 11, 1, 'whatsapp', '+8801711731579', 'this is an demo text to check if feature is working\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.875326611655,90.390222777087\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'failed', 0, NULL, NULL, NULL, '2026-12-12 10:43:35', '2026-12-12 10:43:35', NULL, NULL, NULL),
(25, 1, NULL, 12, 6, 'sms', '+8801789320534', 'this is an demo text to check if feature is working\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.875276015325,90.390268509475\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'failed', 0, NULL, NULL, NULL, '2026-12-12 10:45:00', '2026-12-12 10:45:00', NULL, NULL, NULL),
(26, 1, NULL, 13, 6, 'whatsapp', '+8801789320534', 'this is an demo text to check if feature is working\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.875314652003,90.39030491059\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'failed', 0, NULL, NULL, NULL, '2026-12-12 10:45:25', '2026-12-12 10:45:25', NULL, NULL, NULL),
(27, 1, NULL, 14, 6, 'whatsapp', '+8801789320534', 'this is an demo text to check if feature is working\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.875298749782,90.390412480003\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'failed', 0, NULL, NULL, NULL, '2026-12-12 10:55:27', '2026-12-12 10:55:27', NULL, NULL, NULL),
(28, 1, NULL, 15, 6, 'whatsapp', '+8801789320534', 'this is an demo text to check if feature is working\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.875364501069,90.39017334279\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'failed', 0, NULL, NULL, NULL, '2026-12-12 11:24:22', '2026-12-12 11:24:22', NULL, NULL, NULL),
(29, 1, NULL, 16, 6, 'sms', '+8801789320534', 'this is an demo text to check if feature is working\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.875402587091,90.390125451801\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'failed', 0, NULL, NULL, NULL, '2026-12-12 11:25:06', '2026-12-12 11:25:06', NULL, NULL, NULL),
(30, 1, NULL, 17, 6, 'sms', '+8801789320534', 'hello check\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.875402587091,90.390125451801\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'failed', 0, NULL, NULL, NULL, '2026-12-12 11:25:26', '2026-12-12 11:25:26', NULL, NULL, NULL),
(31, 1, NULL, 18, 5, 'whatsapp', '+8801911283214', 'hello check\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.875304640466,90.390433918659\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'failed', 0, NULL, NULL, NULL, '2026-12-12 11:25:52', '2026-12-12 11:25:52', NULL, NULL, NULL),
(32, 1, NULL, 18, 6, 'whatsapp', '+8801789320534', 'hello check\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.875304640466,90.390433918659\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'failed', 0, NULL, NULL, NULL, '2026-12-12 11:25:52', '2026-12-12 11:25:52', NULL, NULL, NULL),
(33, 1, NULL, 19, 5, 'whatsapp', '+8801911283214', 'hello check\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.772905,90.42419\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'failed', 0, NULL, NULL, NULL, '2026-12-12 22:34:25', '2026-12-12 22:34:25', NULL, NULL, NULL),
(34, 1, NULL, 20, 7, 'whatsapp', '+8801675005600', 'hello check\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.772872696432,90.424126854298\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'failed', 0, NULL, NULL, '2026-12-12 23:22:39', '2026-12-12 23:21:29', '2026-12-12 23:22:39', NULL, 'responding', NULL),
(35, 1, NULL, 21, 7, 'whatsapp', '+8801675005600', 'hello check\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.772945154053,90.424158367062\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'failed', 1, '2026-12-16 09:21:04', NULL, NULL, '2026-12-12 23:48:33', '2026-12-16 09:21:04', NULL, NULL, NULL),
(36, 1, NULL, 21, 1, 'sms', '+8801711731579', 'hello check\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.772945154053,90.424158367062\nTap to respond: [expired private link removed during merge]', 'prepared', 0, NULL, NULL, NULL, '2026-12-16 09:21:04', '2026-12-16 09:21:04', NULL, NULL, NULL),
(37, 1, 7, 22, 7, 'sms', '+8801675005600', 'Missed check-in alert: A trip has passed its expected arrival time.', 'failed', 0, NULL, NULL, NULL, '2026-12-16 09:31:03', '2026-12-16 09:31:03', NULL, NULL, NULL),
(38, 1, 7, 23, 1, 'telegram', '+8801711731579', '🚨 SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.875413968002,90.390216546403\n\nLive tracking:\n[expired private link removed during merge]\n\nSent 16 Dec 2026, 3:32 PM via SafeRoute', 'sent', 0, NULL, '2026-12-16 09:32:58', '2026-12-16 09:33:35', '2026-12-16 09:32:55', '2026-12-16 09:33:35', NULL, 'tracking', NULL),
(39, 1, 7, 24, 1, 'telegram', '+8801711731579', '🚨 SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.875326264199,90.390291122643\n\nLive tracking:\n[expired private link removed during merge]\n\nSent 16 Dec 2026, 3:34 PM via SafeRoute', 'sent', 0, NULL, '2026-12-16 09:34:53', '2026-12-16 09:35:22', '2026-12-16 09:34:51', '2026-12-16 09:35:22', NULL, 'unable_to_help', NULL),
(40, 1, 11, 25, 1, 'telegram', '+8801711731579', '🚨 SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.875410056613,90.390216711748\n\nLive tracking:\n[expired private link removed during merge]\n\nSent 16 Dec 2026, 4:44 PM via SafeRoute', 'sent', 4, '2026-12-16 10:53:05', '2026-12-16 10:53:06', '2026-12-16 10:53:45', '2026-12-16 10:44:40', '2026-12-16 10:53:45', NULL, 'on_my_way', NULL);
INSERT INTO `notifications` (`id`, `user_id`, `trip_id`, `sos_alert_id`, `trusted_contact_id`, `type`, `recipient`, `message`, `status`, `resend_count`, `last_resent_at`, `sent_at`, `acknowledged_at`, `created_at`, `updated_at`, `acknowledgement_token_hash`, `acknowledgement_response`, `handed_off_at`) VALUES
(41, 1, 11, 25, 4, 'sms', '+8801755732905', 'SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.875410056613,90.390216711748\n\nLive tracking:\n[expired private link removed during merge]\nTap to respond: [expired private link removed during merge]', 'prepared', 2, '2026-12-16 10:53:07', NULL, NULL, '2026-12-16 10:47:09', '2026-12-16 10:53:07', NULL, NULL, NULL),
(42, 1, 11, 25, 4, 'sms', '+8801755732905', 'SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.875410056613,90.390216711748\n\nLive tracking:\n[expired private link removed during merge]\nTap to respond: [expired private link removed during merge]', 'prepared', 2, '2026-12-16 10:53:07', NULL, NULL, '2026-12-16 10:47:09', '2026-12-16 10:53:07', NULL, NULL, NULL),
(43, 1, 11, 25, 5, 'sms', '+8801911283214', 'SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.875410056613,90.390216711748\n\nLive tracking:\n[expired private link removed during merge]\nTap to respond: [expired private link removed during merge]', 'prepared', 1, '2026-12-16 10:53:07', NULL, NULL, '2026-12-16 10:50:08', '2026-12-16 10:53:07', NULL, NULL, NULL),
(44, 1, 11, 25, 5, 'sms', '+8801911283214', 'SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.875410056613,90.390216711748\n\nLive tracking:\n[expired private link removed during merge]\nTap to respond: [expired private link removed during merge]', 'prepared', 1, '2026-12-16 10:53:07', NULL, NULL, '2026-12-16 10:50:08', '2026-12-16 10:53:07', NULL, NULL, NULL),
(45, 1, 11, 25, 6, 'sms', '+8801789320534', 'SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.875410056613,90.390216711748\n\nLive tracking:\n[expired private link removed during merge]\nTap to respond: [expired private link removed during merge]', 'prepared', 0, NULL, NULL, NULL, '2026-12-16 10:53:07', '2026-12-16 10:53:07', NULL, NULL, NULL),
(46, 1, 11, 25, 6, 'sms', '+8801789320534', 'SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.875410056613,90.390216711748\n\nLive tracking:\n[expired private link removed during merge]\nTap to respond: [expired private link removed during merge]', 'prepared', 0, NULL, NULL, NULL, '2026-12-16 10:53:07', '2026-12-16 10:53:07', NULL, NULL, NULL),
(47, 1, 12, 26, 1, 'sms', '+8801711731579', 'Missed check-in alert: A trip has passed its expected arrival time.', 'failed', 0, NULL, NULL, NULL, '2026-12-16 11:26:04', '2026-12-16 11:26:04', NULL, NULL, NULL),
(48, 1, 12, 27, 1, 'whatsapp', '+8801711731579', 'SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.875289948973,90.390457233554\n\nLive tracking:\n[expired private link removed during merge]\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'sent', 1, '2026-12-16 11:30:06', '2026-12-16 11:30:07', NULL, '2026-12-16 11:27:44', '2026-12-16 11:30:07', NULL, NULL, NULL),
(49, 1, 12, 27, 4, 'sms', '+8801755732905', 'SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.875289948973,90.390457233554\n\nLive tracking:\n[expired private link removed during merge]\nTap to respond: [expired private link removed during merge]', 'prepared', 0, NULL, NULL, NULL, '2026-12-16 11:30:08', '2026-12-16 11:30:08', NULL, NULL, NULL),
(50, 1, 12, 27, 4, 'sms', '+8801755732905', 'SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.875289948973,90.390457233554\n\nLive tracking:\n[expired private link removed during merge]\nTap to respond: [expired private link removed during merge]', 'prepared', 0, NULL, NULL, NULL, '2026-12-16 11:30:09', '2026-12-16 11:30:09', NULL, NULL, NULL),
(51, 1, 12, 28, 1, 'telegram', '+8801711731579', '🚨 SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.875311907523,90.39045371278\n\nLive tracking:\n[expired private link removed during merge]\n\nSent 16 Dec 2026, 5:39 PM via SafeRoute', 'sent', 3, '2026-12-16 11:45:06', '2026-12-16 11:45:07', '2026-12-16 11:47:00', '2026-12-16 11:39:32', '2026-12-16 11:47:00', NULL, 'tracking', NULL),
(52, 1, 12, 28, 4, 'sms', '+8801755732905', 'SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.875311907523,90.39045371278\n\nLive tracking:\n[expired private link removed during merge]\nTap to respond: [expired private link removed during merge]', 'prepared', 1, '2026-12-16 11:45:08', NULL, NULL, '2026-12-16 11:42:08', '2026-12-16 11:45:08', NULL, NULL, NULL),
(53, 1, 12, 28, 4, 'sms', '+8801755732905', 'SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.875311907523,90.39045371278\n\nLive tracking:\n[expired private link removed during merge]\nTap to respond: [expired private link removed during merge]', 'prepared', 1, '2026-12-16 11:45:08', NULL, NULL, '2026-12-16 11:42:08', '2026-12-16 11:45:08', NULL, NULL, NULL),
(54, 1, 12, 28, 5, 'sms', '+8801911283214', 'SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.875311907523,90.39045371278\n\nLive tracking:\n[expired private link removed during merge]\nTap to respond: [expired private link removed during merge]', 'prepared', 0, NULL, NULL, NULL, '2026-12-16 11:45:08', '2026-12-16 11:45:08', NULL, NULL, NULL),
(55, 1, 12, 28, 5, 'sms', '+8801911283214', 'SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.875311907523,90.39045371278\n\nLive tracking:\n[expired private link removed during merge]\nTap to respond: [expired private link removed during merge]', 'prepared', 0, NULL, NULL, NULL, '2026-12-16 11:45:08', '2026-12-16 11:45:08', NULL, NULL, NULL),
(56, 1, 12, 29, 1, 'whatsapp', '+8801711731579', 'SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.8685,94.1312\n\nLive tracking:\n[expired private link removed during merge]\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'sent', 0, NULL, '2026-12-16 11:52:27', '2026-12-16 11:53:57', '2026-12-16 11:52:26', '2026-12-16 11:53:57', NULL, 'tracking', NULL),
(57, 1, 12, 30, 1, 'telegram', '+8801711731579', '🚨 SOS ALERT from Nusrat Jahan:\nyo\n\nMy last known location:\nhttps://www.google.com/maps?q=23.875261619262,90.390424404879\n\nLive tracking:\n[expired private link removed during merge]\n\nSent 16 Dec 2026, 6:03 PM via SafeRoute', 'sent', 0, NULL, '2026-12-16 12:03:18', '2026-12-16 12:03:46', '2026-12-16 12:03:16', '2026-12-16 12:03:46', NULL, 'unable_to_help', NULL),
(58, 1, 12, 30, 6, 'telegram', '+8801789320534', '🚨 SOS ALERT from Nusrat Jahan:\nyo\n\nMy last known location:\nhttps://www.google.com/maps?q=23.875261619262,90.390424404879\n\nLive tracking:\n[expired private link removed during merge]\n\nSent 16 Dec 2026, 6:03 PM via SafeRoute', 'sent', 0, NULL, '2026-12-16 12:03:20', NULL, '2026-12-16 12:03:16', '2026-12-16 12:03:20', NULL, NULL, NULL),
(59, 1, 15, 31, 1, 'sms', '+8801711731579', 'Missed check-in alert: A trip has passed its expected arrival time.', 'failed', 0, NULL, NULL, NULL, '2026-12-16 13:00:03', '2026-12-16 13:00:03', NULL, NULL, NULL),
(60, 1, 15, 31, 6, 'sms', '+8801789320534', 'Missed check-in alert: A trip has passed its expected arrival time.', 'failed', 0, NULL, NULL, NULL, '2026-12-16 13:00:03', '2026-12-16 13:00:03', NULL, NULL, NULL),
(61, 1, 16, 32, 1, 'telegram', 'Labiba Binte Arif', 'Historical missed check-in Telegram delivery. Original delivery result: failed. Expected arrival and grace period passed without safe arrival confirmation.\nLast recorded alert location: https://www.google.com/maps?q=23.8752875,90.3904371', 'failed', 0, NULL, NULL, NULL, '2026-12-16 23:57:37', '2026-12-16 23:57:37', NULL, NULL, NULL),
(62, 1, 17, 33, 1, 'telegram', 'Labiba Binte Arif', 'Historical missed check-in Telegram delivery. Original delivery result: accepted. Expected arrival and grace period passed without safe arrival confirmation.\nLast recorded alert location: https://www.google.com/maps?q=23.7775811,90.4165506', 'sent', 0, NULL, NULL, NULL, '2026-12-16 23:57:38', '2026-12-16 23:57:38', NULL, NULL, NULL),
(63, 1, 18, 34, 1, 'telegram', 'Labiba Binte Arif', 'Historical missed check-in Telegram delivery. Original delivery result: accepted. Expected arrival and grace period passed without safe arrival confirmation.\nLast recorded alert location: https://www.google.com/maps?q=23.7775327,90.4165050', 'sent', 0, NULL, NULL, NULL, '2026-12-16 23:57:38', '2026-12-16 23:57:38', NULL, NULL, NULL),
(64, 1, 21, 35, 1, 'telegram', '1128710377', '⚠️ SAFEROUTE MISSED CHECK-IN\n\nHi Labiba Binte Arif, Nusrat Jahan has not confirmed safe arrival before the expected arrival time and grace period ended.\nDestination: Progati Sarani, Dhaka 1212, Bangladesh\n\nPlease contact them to check that they are safe.\n\nLast reported location (2026-12-17T06:30:55+00:00):\nhttps://www.google.com/maps?q=23.7775472,90.4165046', 'failed', 0, NULL, NULL, NULL, '2026-12-17 00:31:04', '2026-12-17 00:31:14', NULL, NULL, NULL),
(65, 1, 22, 36, 1, 'telegram', '1128710377', '⚠️ SAFEROUTE MISSED CHECK-IN\n\nHi Labiba Binte Arif, Nusrat Jahan has not confirmed safe arrival before the expected arrival time and grace period ended.\nDestination: Progati Sarani, Dhaka 1212, Bangladesh\n\nPlease contact them to check that they are safe.\n\nLast reported location (2026-12-17T06:37:08+00:00):\nhttps://www.google.com/maps?q=23.7778961,90.4165317', 'sent', 0, NULL, '2026-12-17 00:37:16', '2026-12-17 00:37:57', '2026-12-17 00:37:14', '2026-12-17 00:37:57', NULL, 'tracking', NULL),
(66, 1, 23, 37, 1, 'telegram', '1128710377', '⚠️ SAFEROUTE MISSED CHECK-IN\n\nHi Labiba Binte Arif, Nusrat Jahan has not confirmed safe arrival before the expected arrival time and grace period ended.\nDestination: BRAC University, Gulshan, Dhaka, Dhaka Division, Bangladesh\n\nPlease contact them to check that they are safe.\n\nLast reported location (2026-12-17T07:22:31+00:00):\nhttps://www.google.com/maps?q=23.7780466,90.4165630', 'sent', 0, NULL, '2026-12-17 01:22:46', '2026-12-17 01:23:24', '2026-12-17 01:22:44', '2026-12-17 01:23:24', NULL, 'on_my_way', NULL),
(67, 1, NULL, 38, 1, 'telegram', '+8801711731579', '🚨 SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.875302380845,90.390443713725\n\nSent 19 Dec 2026, 5:07 PM via SafeRoute', 'sent', 0, NULL, '2026-12-19 11:07:05', '2026-12-19 11:07:33', '2026-12-19 11:07:03', '2026-12-19 11:07:33', NULL, 'on_my_way', NULL),
(68, 1, 24, 39, 1, 'telegram', '1128710377', '⚠️ SAFEROUTE MISSED CHECK-IN\n\nHi Labiba Binte Arif, Nusrat Jahan has not confirmed safe arrival before the expected arrival time and grace period ended.\nDestination: Police Plaza, Gulshan, Dhaka, Dhaka Division, Bangladesh\n\nPlease contact them to check that they are safe.\n\nLast reported location (2026-12-19T17:11:38+00:00):\nhttps://www.google.com/maps?q=23.8753178,90.3902781', 'sent', 0, NULL, '2026-12-19 11:13:01', NULL, '2026-12-19 11:12:54', '2026-12-19 11:13:01', NULL, NULL, NULL),
(69, 1, NULL, 42, 1, 'telegram', '1128710377', '⚠️ SAFEROUTE MISSED CHECK-IN\n\nHi Labiba Binte Arif, Nusrat Jahan has not confirmed safe arrival before the expected arrival time and grace period ended.\nDestination: Dhanmondi, Dhaka, Dhaka Division, Bangladesh\n\nPlease contact them to check that they are safe.\n\nLast reported location (2026-12-19T20:00:44+00:00):\nhttps://www.google.com/maps?q=23.8753456,90.3903024', 'sent', 0, NULL, '2026-12-19 14:01:00', NULL, '2026-12-19 14:00:54', '2026-12-19 14:01:00', NULL, NULL, NULL),
(70, 1, 33, 43, 1, 'telegram', '1128710377', '⚠️ SAFEROUTE MISSED CHECK-IN\n\nHi Labiba Binte Arif, Nusrat Jahan has not confirmed safe arrival before the expected arrival time and grace period ended.\nDestination: Uttara, Dhaka, Dhaka Division, Bangladesh\n\nPlease contact them to check that they are safe.\n\nNo GPS location was available.', 'sent', 0, NULL, '2026-12-19 14:34:34', NULL, '2026-12-19 14:34:33', '2026-12-19 14:34:34', NULL, NULL, NULL),
(71, 1, 34, 44, 1, 'telegram', '1128710377', '⚠️ SAFEROUTE MISSED CHECK-IN\n\nHi Labiba Binte Arif, Nusrat Jahan has not confirmed safe arrival before the expected arrival time and grace period ended.\nDestination: Uttara, Dhaka, Dhaka Division, Bangladesh\n\nPlease contact them to check that they are safe.\n\nLast reported location (2026-12-19T20:35:43+00:00):\nhttps://www.google.com/maps?q=23.8753440,90.3903109', 'sent', 0, NULL, '2026-12-19 14:35:55', NULL, '2026-12-19 14:35:53', '2026-12-19 14:35:55', NULL, NULL, NULL),
(72, 1, 34, 45, 1, 'telegram', '+8801711731579', '🚨 SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.875380634033,90.390230902011\n\nLive tracking:\n[expired private link removed during merge]\n\nSent 19 Dec 2026, 8:36 PM via SafeRoute', 'sent', 0, NULL, '2026-12-19 14:36:17', NULL, '2026-12-19 14:36:15', '2026-12-19 14:36:17', NULL, NULL, NULL),
(73, 1, 34, 45, 6, 'telegram', '+8801789320534', '🚨 SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.875380634033,90.390230902011\n\nLive tracking:\n[expired private link removed during merge]\n\nSent 19 Dec 2026, 8:36 PM via SafeRoute', 'sent', 0, NULL, '2026-12-19 14:36:20', NULL, '2026-12-19 14:36:15', '2026-12-19 14:36:20', NULL, NULL, NULL),
(74, 1, NULL, 46, 1, 'sms', '+8801711731579', 'SOS ALERT from Nusrat Jahan:\nhello check up on me\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772919758003,90.424101572616\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'sent', 3, '2026-12-19 22:21:04', '2026-12-19 22:21:05', NULL, '2026-12-19 22:12:04', '2026-12-19 22:21:05', NULL, NULL, NULL),
(75, 1, NULL, 46, 6, 'sms', '+8801789320534', 'SOS ALERT from Nusrat Jahan:\nhello check up on me\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772919758003,90.424101572616\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'sent', 3, '2026-12-19 22:21:06', '2026-12-19 22:21:11', NULL, '2026-12-19 22:12:04', '2026-12-19 22:21:11', NULL, NULL, NULL),
(76, 1, NULL, 46, 4, 'sms', '+8801755732905', 'SOS ALERT from Nusrat Jahan:\nhello check up on me\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772919758003,90.424101572616\nTap to respond: [expired private link removed during merge]', 'prepared', 2, '2026-12-19 22:21:12', NULL, NULL, '2026-12-19 22:15:05', '2026-12-19 22:21:12', NULL, NULL, NULL),
(77, 1, NULL, 46, 5, 'sms', '+8801911283214', 'SOS ALERT from Nusrat Jahan:\nhello check up on me\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772919758003,90.424101572616\nTap to respond: [expired private link removed during merge]', 'prepared', 1, '2026-12-19 22:21:12', NULL, NULL, '2026-12-19 22:18:07', '2026-12-19 22:21:12', NULL, NULL, NULL),
(78, 1, NULL, 47, 1, 'telegram', '+8801711731579', '🚨 SOS ALERT from Nusrat Jahan:\nhello check up on me\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772949505522,90.424157009944\n\nSent 20 Dec 2026, 4:21 AM via SafeRoute', 'sent', 0, NULL, '2026-12-19 22:21:10', NULL, '2026-12-19 22:21:08', '2026-12-19 22:21:10', NULL, NULL, NULL),
(79, 1, NULL, 47, 6, 'telegram', '+8801789320534', '🚨 SOS ALERT from Nusrat Jahan:\nhello check up on me\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772949505522,90.424157009944\n\nSent 20 Dec 2026, 4:21 AM via SafeRoute', 'sent', 0, NULL, '2026-12-19 22:21:11', NULL, '2026-12-19 22:21:08', '2026-12-19 22:21:11', NULL, NULL, NULL),
(80, 1, NULL, 46, 7, 'sms', '+8801675005600', 'SOS ALERT from Nusrat Jahan:\nhello check up on me\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772919758003,90.424101572616\nTap to respond: [expired private link removed during merge]', 'prepared', 0, NULL, NULL, NULL, '2026-12-19 22:21:12', '2026-12-19 22:21:12', NULL, NULL, NULL);
INSERT INTO `notifications` (`id`, `user_id`, `trip_id`, `sos_alert_id`, `trusted_contact_id`, `type`, `recipient`, `message`, `status`, `resend_count`, `last_resent_at`, `sent_at`, `acknowledged_at`, `created_at`, `updated_at`, `acknowledgement_token_hash`, `acknowledgement_response`, `handed_off_at`) VALUES
(81, 1, NULL, 49, 1, 'telegram', '+8801711731579', '🚨 SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772945154053,90.424158367062\n\nSent 20 Dec 2026, 5:36 AM via SafeRoute', 'sent', 5, '2026-12-19 23:43:04', '2026-12-19 23:43:05', NULL, '2026-12-19 23:36:34', '2026-12-19 23:43:05', NULL, NULL, NULL),
(82, 1, NULL, 49, 6, 'telegram', '+8801789320534', '🚨 SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772945154053,90.424158367062\n\nSent 20 Dec 2026, 5:36 AM via SafeRoute', 'sent', 3, '2026-12-19 23:43:06', '2026-12-19 23:43:07', NULL, '2026-12-19 23:36:34', '2026-12-19 23:43:07', NULL, NULL, NULL),
(83, 1, NULL, 49, 4, 'sms', '+8801755732905', 'SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772945154053,90.424158367062\nTap to respond: [expired private link removed during merge]', 'prepared', 2, '2026-12-19 23:43:07', NULL, NULL, '2026-12-19 23:37:17', '2026-12-19 23:43:07', NULL, NULL, NULL),
(84, 1, NULL, 49, 5, 'sms', '+8801911283214', 'SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772945154053,90.424158367062\nTap to respond: [expired private link removed during merge]', 'prepared', 1, '2026-12-19 23:43:07', NULL, NULL, '2026-12-19 23:40:13', '2026-12-19 23:43:07', NULL, NULL, NULL),
(85, 1, NULL, 49, 5, 'sms', '+8801911283214', 'SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772945154053,90.424158367062\nTap to respond: [expired private link removed during merge]', 'prepared', 1, '2026-12-19 23:43:08', NULL, NULL, '2026-12-19 23:40:15', '2026-12-19 23:43:08', NULL, NULL, NULL),
(86, 1, 38, 50, 1, 'telegram', '1128710377', '⚠️ SAFEROUTE MISSED CHECK-IN\n\nHi Labiba Binte Arif, Nusrat Jahan has not confirmed safe arrival before the expected arrival time and grace period ended.\nDestination: Police Plaza, Gulshan, Dhaka, Dhaka Division, Bangladesh\n\nPlease contact them to check that they are safe.\n\nNo GPS location was available.', 'sent', 0, NULL, '2026-12-19 23:42:15', NULL, '2026-12-19 23:42:13', '2026-12-19 23:42:15', NULL, NULL, NULL),
(87, 1, NULL, 49, 7, 'sms', '+8801675005600', 'SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772945154053,90.424158367062\nTap to respond: [expired private link removed during merge]', 'prepared', 0, NULL, NULL, NULL, '2026-12-19 23:43:07', '2026-12-19 23:43:07', NULL, NULL, NULL),
(88, 1, NULL, 49, 7, 'sms', '+8801675005600', 'SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772945154053,90.424158367062\nTap to respond: [expired private link removed during merge]', 'prepared', 0, NULL, NULL, NULL, '2026-12-19 23:43:08', '2026-12-19 23:43:08', NULL, NULL, NULL),
(89, 1, NULL, 51, 1, 'sms', '+8801711731579', 'SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772945154053,90.424158367062\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'sent', 6, '2026-12-19 23:53:04', '2026-12-19 23:53:05', NULL, '2026-12-19 23:44:27', '2026-12-19 23:53:05', NULL, NULL, NULL),
(90, 1, NULL, 51, 6, 'sms', '+8801789320534', 'SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772945154053,90.424158367062\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'sent', 3, '2026-12-19 23:53:05', '2026-12-19 23:53:06', NULL, '2026-12-19 23:44:27', '2026-12-19 23:53:06', NULL, NULL, NULL),
(91, 1, NULL, 51, 4, 'sms', '+8801755732905', 'SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772945154053,90.424158367062\nTap to respond: [expired private link removed during merge]', 'prepared', 2, '2026-12-19 23:53:07', NULL, NULL, '2026-12-19 23:47:07', '2026-12-19 23:53:07', NULL, NULL, NULL),
(92, 1, NULL, 51, 4, 'sms', '+8801755732905', 'SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772945154053,90.424158367062\nTap to respond: [expired private link removed during merge]', 'prepared', 2, '2026-12-19 23:53:07', NULL, NULL, '2026-12-19 23:47:07', '2026-12-19 23:53:07', NULL, NULL, NULL),
(93, 1, NULL, 51, 5, 'sms', '+8801911283214', 'SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772945154053,90.424158367062\nTap to respond: [expired private link removed during merge]', 'prepared', 1, '2026-12-19 23:53:07', NULL, NULL, '2026-12-19 23:50:08', '2026-12-19 23:53:07', NULL, NULL, NULL),
(94, 1, NULL, 51, 5, 'sms', '+8801911283214', 'SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772945154053,90.424158367062\nTap to respond: [expired private link removed during merge]', 'prepared', 1, '2026-12-19 23:53:07', NULL, NULL, '2026-12-19 23:50:08', '2026-12-19 23:53:07', NULL, NULL, NULL),
(95, 1, NULL, 51, 7, 'sms', '+8801675005600', 'SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772945154053,90.424158367062\nTap to respond: [expired private link removed during merge]', 'prepared', 0, NULL, NULL, NULL, '2026-12-19 23:53:07', '2026-12-19 23:53:07', NULL, NULL, NULL),
(96, 1, NULL, 51, 7, 'sms', '+8801675005600', 'SOS ALERT from Nusrat Jahan:\nhello check\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772945154053,90.424158367062\nTap to respond: [expired private link removed during merge]', 'prepared', 0, NULL, NULL, NULL, '2026-12-19 23:53:07', '2026-12-19 23:53:07', NULL, NULL, NULL),
(97, 1, 39, 52, 1, 'telegram', '1128710377', '⚠️ SAFEROUTE MISSED CHECK-IN\n\nHi Labiba Binte Arif, Nusrat Jahan has not confirmed safe arrival before the expected arrival time and grace period ended.\nDestination: Police Plaza, Gulshan, Dhaka, Dhaka Division, Bangladesh\n\nPlease contact them to check that they are safe.\n\nLast reported location (2026-12-23T05:06:56+00:00):\nhttps://www.google.com/maps?q=23.7732780,90.4248690', 'sent', 0, NULL, '2026-12-22 23:07:05', NULL, '2026-12-22 23:07:04', '2026-12-22 23:07:05', NULL, NULL, NULL),
(98, 1, 41, 54, 1, 'telegram', '1128710377', '⚠️ SAFEROUTE MISSED CHECK-IN\n\nHi Labiba Binte Arif, Nusrat Jahan has not confirmed safe arrival before the expected arrival time and grace period ended.\nDestination: Police Plaza, Gulshan, Dhaka, Dhaka Division, Bangladesh\n\nPlease contact them to check that they are safe.\n\nLast reported location (2026-12-23T14:30:24+00:00):\nhttps://www.openstreetmap.org/?mlat=23.8753154&mlon=90.3903052#map=16/23.8753154/90.3903052', 'sent', 0, NULL, '2026-12-23 08:30:34', NULL, '2026-12-23 08:30:33', '2026-12-23 08:30:34', NULL, NULL, NULL),
(99, 1, 43, 55, 1, 'telegram', '1128710377', '⚠️ SAFEROUTE MISSED CHECK-IN\n\nHi Labiba Binte Arif, Nusrat Jahan has not confirmed safe arrival before the expected arrival time and grace period ended.\nDestination: Tabaq Coffee, Gulshan, Dhaka, Dhaka Division, Bangladesh\n\nPlease contact them to check that they are safe.\n\nLast reported location (2026-12-25T15:04:21+00:00):\nhttps://www.openstreetmap.org/?mlat=23.8752954&mlon=90.3903880#map=16/23.8752954/90.3903880', 'sent', 0, NULL, '2026-12-25 09:04:26', NULL, '2026-12-25 09:04:24', '2026-12-25 09:04:26', NULL, NULL, NULL),
(100, 13, NULL, NULL, NULL, 'messenger', 'Recipient not confirmed (native sharing)', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', 'failed', 0, NULL, NULL, NULL, '2026-12-09 07:19:27', '2026-12-09 07:19:27', NULL, NULL, NULL),
(101, 13, NULL, NULL, NULL, 'messenger', 'Recipient not confirmed (native sharing)', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', 'failed', 0, NULL, NULL, NULL, '2026-12-09 08:41:30', '2026-12-09 08:41:30', NULL, NULL, NULL),
(102, 13, NULL, NULL, 15, 'whatsapp', '+8801711731579', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', 'failed', 0, NULL, NULL, NULL, '2026-12-09 08:42:15', '2026-12-09 08:42:15', NULL, NULL, NULL),
(103, 13, NULL, NULL, NULL, 'messenger', 'Recipient not confirmed (native sharing)', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.', 'failed', 0, NULL, NULL, NULL, '2026-12-09 08:46:29', '2026-12-09 08:46:29', NULL, NULL, NULL),
(104, 13, NULL, 56, 15, 'whatsapp', '+8801711731579', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'failed', 1, '2026-12-16 01:04:17', NULL, '2026-12-16 01:04:51', '2026-12-12 11:27:53', '2026-12-16 01:04:51', NULL, 'received', NULL),
(105, 13, NULL, 57, 15, 'whatsapp', '+8801711731579', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.786768761748,90.387467932225\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'failed', 0, NULL, NULL, '2026-12-12 11:43:58', '2026-12-12 11:29:09', '2026-12-12 11:43:58', NULL, 'responding', NULL),
(106, 1, NULL, 58, 19, 'whatsapp', '+8801611101725', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'failed', 2, '2026-12-16 01:07:29', NULL, NULL, '2026-12-12 11:39:59', '2026-12-16 01:07:29', NULL, NULL, NULL),
(107, 1, NULL, 59, 19, 'whatsapp', '+8801611101725', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.786825888485,90.387479324132\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'failed', 2, '2026-12-16 01:07:34', NULL, NULL, '2026-12-12 11:40:25', '2026-12-16 01:07:34', NULL, NULL, NULL),
(108, 1, 52, 60, 19, 'sms', '+8801611101725', 'Missed check-in alert: A trip has passed its expected arrival time.', 'failed', 0, NULL, NULL, NULL, '2026-12-12 12:28:00', '2026-12-12 12:28:00', NULL, NULL, NULL),
(109, 13, NULL, 61, 15, 'whatsapp', '+8801711731579', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'failed', 1, '2026-12-16 01:04:18', NULL, '2026-12-16 01:04:46', '2026-12-12 23:46:13', '2026-12-16 01:04:46', NULL, 'received', NULL),
(110, 1, NULL, 62, 21, 'telegram', '+8801884959230', '🚨 SOS ALERT from Nusrat Jahan\n\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nSent 15 Dec 2026, 5:50 PM via SafeRoute', 'sent', 2, '2026-12-16 01:07:36', '2026-12-15 11:50:34', NULL, '2026-12-15 11:50:28', '2026-12-16 01:07:36', NULL, NULL, NULL),
(111, 1, NULL, 63, 21, 'telegram', '+8801884959230', '🚨 SOS ALERT from Nusrat Jahan\n\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nSent 15 Dec 2026, 5:50 PM via SafeRoute', 'sent', 2, '2026-12-16 01:07:38', '2026-12-15 11:50:48', NULL, '2026-12-15 11:50:47', '2026-12-16 01:07:38', NULL, NULL, NULL),
(112, 1, NULL, 64, 21, 'whatsapp', '+8801884959230', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'failed', 2, '2026-12-16 01:07:39', NULL, NULL, '2026-12-15 11:54:16', '2026-12-16 01:07:39', NULL, NULL, NULL),
(113, 13, NULL, 65, 15, 'telegram', '+8801711731579', '🚨 SOS ALERT from Sabbir Ahmed\n\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nSent 15 Dec 2026, 6:07 PM via SafeRoute', 'sent', 0, NULL, '2026-12-15 12:07:56', '2026-12-15 12:09:28', '2026-12-15 12:07:54', '2026-12-15 12:09:28', NULL, 'unable_to_help', NULL),
(114, 13, NULL, 66, 15, 'whatsapp', '+8801711731579', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'failed', 0, NULL, NULL, '2026-12-15 12:09:20', '2026-12-15 12:08:12', '2026-12-15 12:09:20', NULL, 'unable_to_help', NULL),
(115, 13, NULL, 67, 15, 'telegram', '+8801711731579', '🚨 SOS ALERT from Sabbir Ahmed\n\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nSent 15 Dec 2026, 6:10 PM via SafeRoute', 'sent', 0, NULL, '2026-12-15 12:10:27', '2026-12-15 12:11:26', '2026-12-15 12:10:25', '2026-12-15 12:11:26', NULL, 'responding', NULL),
(116, 13, NULL, 68, 15, 'whatsapp', '+8801711731579', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'failed', 0, NULL, NULL, '2026-12-15 12:11:30', '2026-12-15 12:10:32', '2026-12-15 12:11:30', NULL, 'received', NULL),
(117, 24, NULL, 69, 10, 'sms', '+8801712345678', 'SOS ALERT from Test User (SafeRoute)\nEmergency! I need help. Please check my location and contact me immediately.\nLast known location: unavailable\nTime: 15 Dec 2026, 6:55 PM', 'failed', 2, '2026-12-16 01:07:40', NULL, NULL, '2026-12-15 12:55:35', '2026-12-16 01:07:40', NULL, NULL, NULL),
(118, 24, NULL, 70, 10, 'sms', '+8801712345678', 'SOS ALERT from Test User (SafeRoute)\nEmergency! I need help. Please check my location and contact me immediately.\nLast known location: unavailable\nTime: 15 Dec 2026, 7:12 PM\nTap to respond: [expired private link removed during merge]', 'failed', 2, '2026-12-16 01:07:40', NULL, NULL, '2026-12-15 13:12:39', '2026-12-16 01:07:40', NULL, NULL, NULL),
(119, 13, NULL, 56, 16, 'sms', '+8801822222766', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\nTap to respond: [expired private link removed during merge]', 'failed', 0, NULL, NULL, NULL, '2026-12-16 01:04:18', '2026-12-16 01:04:18', NULL, NULL, NULL),
(120, 1, NULL, 58, 17, 'sms', '+16505553438', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\nTap to respond: [expired private link removed during merge]', 'failed', 1, '2026-12-16 01:07:29', NULL, NULL, '2026-12-16 01:04:18', '2026-12-16 01:07:29', NULL, NULL, NULL);
INSERT INTO `notifications` (`id`, `user_id`, `trip_id`, `sos_alert_id`, `trusted_contact_id`, `type`, `recipient`, `message`, `status`, `resend_count`, `last_resent_at`, `sent_at`, `acknowledged_at`, `created_at`, `updated_at`, `acknowledgement_token_hash`, `acknowledgement_response`, `handed_off_at`) VALUES
(121, 1, NULL, 59, 17, 'sms', '+16505553438', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.786825888485,90.387479324132\nTap to respond: [expired private link removed during merge]', 'failed', 1, '2026-12-16 01:07:34', NULL, NULL, '2026-12-16 01:04:18', '2026-12-16 01:07:34', NULL, NULL, NULL),
(122, 13, NULL, 61, 16, 'sms', '+8801822222766', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\nTap to respond: [expired private link removed during merge]', 'failed', 0, NULL, NULL, NULL, '2026-12-16 01:04:21', '2026-12-16 01:04:21', NULL, NULL, NULL),
(123, 1, NULL, 62, 17, 'sms', '+16505553438', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\nTap to respond: [expired private link removed during merge]', 'failed', 1, '2026-12-16 01:07:38', NULL, NULL, '2026-12-16 01:04:22', '2026-12-16 01:07:38', NULL, NULL, NULL),
(124, 1, NULL, 63, 17, 'sms', '+16505553438', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\nTap to respond: [expired private link removed during merge]', 'failed', 1, '2026-12-16 01:07:39', NULL, NULL, '2026-12-16 01:04:24', '2026-12-16 01:07:39', NULL, NULL, NULL),
(125, 1, NULL, 64, 17, 'sms', '+16505553438', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\nTap to respond: [expired private link removed during merge]', 'failed', 1, '2026-12-16 01:07:40', NULL, NULL, '2026-12-16 01:04:25', '2026-12-16 01:07:40', NULL, NULL, NULL),
(126, 1, NULL, 58, 21, 'sms', '+8801884959230', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\nTap to respond: [expired private link removed during merge]', 'failed', 0, NULL, NULL, NULL, '2026-12-16 01:07:29', '2026-12-16 01:07:29', NULL, NULL, NULL),
(127, 1, NULL, 59, 21, 'sms', '+8801884959230', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=23.786825888485,90.387479324132\nTap to respond: [expired private link removed during merge]', 'failed', 0, NULL, NULL, NULL, '2026-12-16 01:07:34', '2026-12-16 01:07:34', NULL, NULL, NULL),
(128, 1, NULL, 62, 19, 'sms', '+8801611101725', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\nTap to respond: [expired private link removed during merge]', 'failed', 0, NULL, NULL, NULL, '2026-12-16 01:07:38', '2026-12-16 01:07:38', NULL, NULL, NULL),
(129, 1, NULL, 63, 19, 'sms', '+8801611101725', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\nTap to respond: [expired private link removed during merge]', 'failed', 0, NULL, NULL, NULL, '2026-12-16 01:07:39', '2026-12-16 01:07:39', NULL, NULL, NULL),
(130, 1, NULL, 64, 19, 'sms', '+8801611101725', 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.\nTap to respond: [expired private link removed during merge]', 'failed', 0, NULL, NULL, NULL, '2026-12-16 01:07:40', '2026-12-16 01:07:40', NULL, NULL, NULL),
(131, 1, 52, 71, 21, 'whatsapp', '+8801884959230', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786801199936,90.387527513687\n\nLive tracking:\n[expired private link removed during merge]\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'failed', 0, NULL, NULL, NULL, '2026-12-16 01:12:23', '2026-12-16 01:12:23', NULL, NULL, NULL),
(132, 1, 52, 72, 21, 'telegram', '+8801884959230', '🚨 SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786814567264,90.387538446178\n\nLive tracking:\n[expired private link removed during merge]\n\nSent 16 Dec 2026, 9:42 AM via SafeRoute', 'sent', 0, NULL, '2026-12-16 03:42:47', '2026-12-16 03:44:04', '2026-12-16 03:42:45', '2026-12-16 03:44:04', NULL, 'on_my_way', NULL),
(133, 13, NULL, 73, 22, 'whatsapp', '+8801884959230', 'SOS ALERT from Sabbir Ahmed:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786746175673,90.387548562684\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'failed', 3, '2026-12-16 04:17:01', NULL, NULL, '2026-12-16 04:08:15', '2026-12-16 04:17:01', NULL, NULL, NULL),
(134, 13, NULL, 74, 22, 'telegram', '+8801884959230', '🚨 SOS ALERT from Sabbir Ahmed:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786848798642,90.387539553823\n\nSent 16 Dec 2026, 10:09 AM via SafeRoute', 'sent', 2, '2026-12-16 04:14:06', '2026-12-16 04:09:22', '2026-12-16 04:16:30', '2026-12-16 04:09:15', '2026-12-16 04:16:30', NULL, 'on_my_way', NULL),
(135, 13, NULL, 73, 15, 'sms', '+8801711731579', 'SOS ALERT from Sabbir Ahmed:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786746175673,90.387548562684\nTap to respond: [expired private link removed during merge]', 'failed', 2, '2026-12-16 04:17:03', NULL, NULL, '2026-12-16 04:11:04', '2026-12-16 04:17:03', NULL, NULL, NULL),
(136, 13, NULL, 74, 15, 'sms', '+8801711731579', 'SOS ALERT from Sabbir Ahmed:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786848798642,90.387539553823\nTap to respond: [expired private link removed during merge]', 'failed', 1, '2026-12-16 04:14:08', NULL, NULL, '2026-12-16 04:12:03', '2026-12-16 04:14:08', NULL, NULL, NULL),
(137, 13, NULL, 73, 16, 'sms', '+8801822222766', 'SOS ALERT from Sabbir Ahmed:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786746175673,90.387548562684\nTap to respond: [expired private link removed during merge]', 'failed', 1, '2026-12-16 04:17:05', NULL, NULL, '2026-12-16 04:14:06', '2026-12-16 04:17:05', NULL, NULL, NULL),
(138, 13, NULL, 74, 16, 'sms', '+8801822222766', 'SOS ALERT from Sabbir Ahmed:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786848798642,90.387539553823\nTap to respond: [expired private link removed during merge]', 'failed', 0, NULL, NULL, NULL, '2026-12-16 04:14:09', '2026-12-16 04:14:09', NULL, NULL, NULL),
(139, 13, NULL, 73, 20, 'sms', '+8801611101725', 'SOS ALERT from Sabbir Ahmed:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786746175673,90.387548562684\nTap to respond: [expired private link removed during merge]', 'failed', 0, NULL, NULL, NULL, '2026-12-16 04:17:05', '2026-12-16 04:17:05', NULL, NULL, NULL),
(140, 1, 53, 75, 21, 'whatsapp', '+8801884959230', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786801805377,90.387538511186\n\nLive tracking:\n[expired private link removed during merge]\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'failed', 1, '2026-12-16 04:21:01', NULL, NULL, '2026-12-16 04:18:30', '2026-12-16 04:21:01', NULL, NULL, NULL),
(141, 1, 53, 75, 17, 'sms', '+16505553438', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786801805377,90.387538511186\n\nLive tracking:\n[expired private link removed during merge]\nTap to respond: [expired private link removed during merge]', 'failed', 0, NULL, NULL, NULL, '2026-12-16 04:21:02', '2026-12-16 04:21:02', NULL, NULL, NULL),
(142, 1, 54, 76, 21, 'whatsapp', '+8801884959230', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786766039034,90.38752321724\n\nLive tracking:\n[expired private link removed during merge]\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'failed', 0, NULL, NULL, NULL, '2026-12-16 04:22:05', '2026-12-16 04:22:05', NULL, NULL, NULL),
(143, 1, 54, 77, 21, 'whatsapp', '+8801884959230', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786778077324,90.387561232423\n\nLive tracking:\n[expired private link removed during merge]\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'failed', 3, '2026-12-16 04:32:00', NULL, NULL, '2026-12-16 04:23:55', '2026-12-16 04:32:00', NULL, NULL, NULL),
(144, 1, 54, 78, 21, 'whatsapp', '+8801884959230', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786782316932,90.387540839713\n\nLive tracking:\n[expired private link removed during merge]\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'failed', 3, '2026-12-16 04:32:04', NULL, NULL, '2026-12-16 04:24:43', '2026-12-16 04:32:04', NULL, NULL, NULL),
(145, 1, 54, 77, 17, 'sms', '+16505553438', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786778077324,90.387561232423\n\nLive tracking:\n[expired private link removed during merge]\nTap to respond: [expired private link removed during merge]', 'failed', 2, '2026-12-16 04:32:04', NULL, NULL, '2026-12-16 04:26:08', '2026-12-16 04:32:04', NULL, NULL, NULL),
(146, 1, 54, 78, 17, 'sms', '+16505553438', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786782316932,90.387540839713\n\nLive tracking:\n[expired private link removed during merge]\nTap to respond: [expired private link removed during merge]', 'failed', 2, '2026-12-16 04:32:09', NULL, NULL, '2026-12-16 04:27:03', '2026-12-16 04:32:09', NULL, NULL, NULL),
(147, 1, 54, 77, 19, 'sms', '+8801611101725', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786778077324,90.387561232423\n\nLive tracking:\n[expired private link removed during merge]\nTap to respond: [expired private link removed during merge]', 'failed', 1, '2026-12-16 04:32:04', NULL, NULL, '2026-12-16 04:29:07', '2026-12-16 04:32:04', NULL, NULL, NULL),
(148, 1, 54, 78, 19, 'sms', '+8801611101725', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786782316932,90.387540839713\n\nLive tracking:\n[expired private link removed during merge]\nTap to respond: [expired private link removed during merge]', 'failed', 1, '2026-12-16 04:32:09', NULL, NULL, '2026-12-16 04:29:09', '2026-12-16 04:32:09', NULL, NULL, NULL),
(149, 1, 54, 79, 21, 'whatsapp', '+8801884959230', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786727073084,90.387470167213\n\nLive tracking:\n[expired private link removed during merge]\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'failed', 1, '2026-12-16 04:32:09', NULL, NULL, '2026-12-16 04:29:21', '2026-12-16 04:32:09', NULL, NULL, NULL),
(150, 1, 54, 77, NULL, 'sms', '+8801711456316', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786778077324,90.387561232423\n\nLive tracking:\n[expired private link removed during merge]\nTap to respond: [expired private link removed during merge]', 'failed', 0, NULL, NULL, NULL, '2026-12-16 04:32:04', '2026-12-16 04:32:04', NULL, NULL, NULL),
(151, 1, 54, 78, NULL, 'sms', '+8801711456316', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786782316932,90.387540839713\n\nLive tracking:\n[expired private link removed during merge]\nTap to respond: [expired private link removed during merge]', 'failed', 0, NULL, NULL, NULL, '2026-12-16 04:32:09', '2026-12-16 04:32:09', NULL, NULL, NULL),
(152, 1, 54, 79, 17, 'sms', '+16505553438', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786727073084,90.387470167213\n\nLive tracking:\n[expired private link removed during merge]\nTap to respond: [expired private link removed during merge]', 'failed', 0, NULL, NULL, NULL, '2026-12-16 04:32:11', '2026-12-16 04:32:11', NULL, NULL, NULL),
(153, 1, 54, 80, 21, 'whatsapp', '+8801884959230', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786736224735,90.387545250337\n\nLive tracking:\n[expired private link removed during merge]\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'failed', 0, NULL, NULL, '2026-12-16 04:35:30', '2026-12-16 04:34:49', '2026-12-16 04:35:30', NULL, 'on_my_way', NULL),
(154, 1, 53, 83, 21, 'sms', '+8801884959230', 'Missed check-in alert: A trip has passed its expected arrival time.', 'failed', 0, NULL, NULL, NULL, '2026-12-16 04:50:00', '2026-12-16 04:50:00', NULL, NULL, NULL),
(155, 1, 53, 84, 21, 'whatsapp', '+8801884959230', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nLive tracking:\n[expired private link removed during merge]\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'prepared', 3, '2026-12-16 11:37:01', NULL, NULL, '2026-12-16 11:30:06', '2026-12-16 11:37:01', NULL, NULL, NULL),
(156, 1, 53, 84, 17, 'sms', '+16505553438', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nLive tracking:\n[expired private link removed during merge]\nTap to respond: [expired private link removed during merge]', 'prepared', 2, '2026-12-16 11:37:01', NULL, NULL, '2026-12-16 11:33:01', '2026-12-16 11:37:01', NULL, NULL, NULL),
(157, 1, 53, 84, 19, 'sms', '+8801611101725', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nLive tracking:\n[expired private link removed during merge]\nTap to respond: [expired private link removed during merge]', 'prepared', 1, '2026-12-16 11:37:01', NULL, NULL, '2026-12-16 11:35:01', '2026-12-16 11:37:01', NULL, NULL, NULL),
(158, 1, 53, 84, NULL, 'sms', '+8801711456316', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nLive tracking:\n[expired private link removed during merge]\nTap to respond: [expired private link removed during merge]', 'prepared', 0, NULL, NULL, NULL, '2026-12-16 11:37:01', '2026-12-16 11:37:01', NULL, NULL, NULL),
(159, 25, NULL, 85, 2, 'demo', '+8801700000001', 'DEMO: Notification record for Alert #68', 'failed', 0, NULL, NULL, NULL, '2026-12-17 07:37:26', '2026-12-17 07:37:26', NULL, NULL, NULL),
(160, 25, NULL, 85, 3, 'demo', '+8801700000002', 'DEMO: Notification record for Alert #68', 'failed', 0, NULL, NULL, NULL, '2026-12-17 07:37:26', '2026-12-17 07:37:26', NULL, NULL, NULL);
INSERT INTO `notifications` (`id`, `user_id`, `trip_id`, `sos_alert_id`, `trusted_contact_id`, `type`, `recipient`, `message`, `status`, `resend_count`, `last_resent_at`, `sent_at`, `acknowledged_at`, `created_at`, `updated_at`, `acknowledgement_token_hash`, `acknowledgement_response`, `handed_off_at`) VALUES
(161, 1, 53, 86, 21, 'whatsapp', '+8801884959230', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786805317371,90.387493059217\n\nLive tracking:\n[expired private link removed during merge]\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'prepared', 0, NULL, NULL, '2026-12-17 08:05:16', '2026-12-17 08:04:42', '2026-12-17 08:05:16', NULL, 'tracking', NULL),
(162, 4, NULL, 87, 23, 'whatsapp', '+8801884959230', 'SOS ALERT from Fahim Hasan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.786697445672,90.387458675047\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'sent', 3, '2026-12-17 08:24:00', '2026-12-17 08:24:01', NULL, '2026-12-17 08:15:55', '2026-12-17 08:24:01', NULL, NULL, NULL),
(163, 25, NULL, 88, 2, 'demo', '+8801700000001', 'DEMO: Notification record for Alert #77', 'failed', 0, NULL, NULL, NULL, '2026-12-19 22:10:07', '2026-12-19 22:10:07', NULL, NULL, NULL),
(164, 25, NULL, 88, 3, 'demo', '+8801700000002', 'DEMO: Notification record for Alert #77', 'failed', 0, NULL, NULL, NULL, '2026-12-19 22:10:07', '2026-12-19 22:10:07', NULL, NULL, NULL),
(165, 1, 53, 89, 21, 'sms', '+8801884959230', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772357196967,90.424118568966\n\nLive tracking:\n[expired private link removed during merge]\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'prepared', 0, NULL, NULL, NULL, '2026-12-19 22:11:29', '2026-12-19 22:11:29', NULL, NULL, NULL),
(166, 1, 55, 90, 21, 'telegram', '7049804645', '⚠️ SAFEROUTE MISSED CHECK-IN\n\nHi Ramina, Nusrat Jahan has not confirmed safe arrival before the expected arrival time and grace period ended.\nDestination: KFC, Gulshan, Dhaka, Dhaka Division, Bangladesh\n\nPlease contact them to check that they are safe.\n\nLast reported location (2026-12-20T04:18:30+00:00):\nhttps://www.google.com/maps?q=23.7722988,90.4241282', 'sent', 0, NULL, '2026-12-19 22:18:31', NULL, '2026-12-19 22:18:30', '2026-12-19 22:18:31', NULL, NULL, NULL),
(167, 1, NULL, 91, 21, 'telegram', '+8801884959230', '🚨 SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772335414602,90.424106551478\n\nSent 20 Dec 2026, 4:19 AM via SafeRoute', 'sent', 0, NULL, '2026-12-19 22:19:25', NULL, '2026-12-19 22:19:23', '2026-12-19 22:19:25', NULL, NULL, NULL),
(168, 1, NULL, 92, 21, 'whatsapp', '+8801884959230', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772373193376,90.424090990869\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'sent', 0, NULL, '2026-12-19 22:20:27', NULL, '2026-12-19 22:20:26', '2026-12-19 22:20:27', NULL, NULL, NULL),
(169, 1, NULL, 93, 21, 'sms', '+8801884959230', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772341359133,90.424151748281\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'sent', 2, '2026-12-19 22:46:00', '2026-12-19 22:46:01', NULL, '2026-12-19 22:39:22', '2026-12-19 22:46:01', NULL, NULL, NULL),
(170, 1, NULL, 93, 17, 'sms', '+16505553438', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772341359133,90.424151748281\nTap to respond: [expired private link removed during merge]', 'prepared', 1, '2026-12-19 22:46:01', NULL, NULL, '2026-12-19 22:42:02', '2026-12-19 22:46:01', NULL, NULL, NULL),
(171, 1, NULL, 93, 19, 'sms', '+8801611101725', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772341359133,90.424151748281\nTap to respond: [expired private link removed during merge]', 'prepared', 0, NULL, NULL, NULL, '2026-12-19 22:46:01', '2026-12-19 22:46:01', NULL, NULL, NULL),
(172, 1, 57, 94, 21, 'sms', '+8801884959230', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772342987659,90.424104919194\n\nLive tracking:\n[expired private link removed during merge]\n\nPlease confirm that you received this SOS alert:\n[expired private link removed during merge]', 'sent', 2, '2026-12-19 22:53:00', '2026-12-19 22:53:01', NULL, '2026-12-19 22:47:23', '2026-12-19 22:53:01', NULL, NULL, NULL),
(173, 1, 57, 94, 17, 'sms', '+16505553438', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772342987659,90.424104919194\n\nLive tracking:\n[expired private link removed during merge]\nTap to respond: [expired private link removed during merge]', 'prepared', 1, '2026-12-19 22:53:02', NULL, NULL, '2026-12-19 22:50:02', '2026-12-19 22:53:02', NULL, NULL, NULL),
(174, 1, 57, 94, 19, 'sms', '+8801611101725', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772342987659,90.424104919194\n\nLive tracking:\n[expired private link removed during merge]\nTap to respond: [expired private link removed during merge]', 'prepared', 0, NULL, NULL, NULL, '2026-12-19 22:53:02', '2026-12-19 22:53:02', NULL, NULL, NULL),
(175, 1, 58, 95, 21, 'telegram', '7049804645', '⚠️ SAFEROUTE MISSED CHECK-IN\n\nHi Ramina, Nusrat Jahan has not confirmed safe arrival before the expected arrival time and grace period ended.\nDestination: UTTARA UNIVERSITY, Sector 6, Dhaka, Dhaka Division, Bangladesh\n\nPlease contact them to check that they are safe.\n\nLast reported location (2026-12-20T04:54:53+00:00):\nhttps://www.google.com/maps?q=23.7723330,90.4241016', 'sent', 0, NULL, '2026-12-19 22:55:11', NULL, '2026-12-19 22:55:10', '2026-12-19 22:55:11', NULL, NULL, NULL),
(176, 1, 58, 96, 21, 'telegram', '+8801884959230', '🚨 SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772333,90.4241016\n\nLive tracking:\n[expired private link removed during merge]\n\nSent 20 Dec 2026, 3:14 PM via SafeRoute', 'sent', 6, '2026-12-20 09:33:00', '2026-12-20 09:33:01', NULL, '2026-12-20 09:14:47', '2026-12-20 09:33:01', NULL, NULL, NULL),
(177, 1, 58, 96, 17, 'sms', '+16505553438', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772333,90.4241016\n\nLive tracking:\n[expired private link removed during merge]\nTap to respond: [expired private link removed during merge]', 'prepared', 2, '2026-12-20 09:33:02', NULL, NULL, '2026-12-20 09:21:02', '2026-12-20 09:33:02', NULL, NULL, NULL),
(178, 1, 58, 96, 17, 'sms', '+16505553438', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772333,90.4241016\n\nLive tracking:\n[expired private link removed during merge]\nTap to respond: [expired private link removed during merge]', 'prepared', 2, '2026-12-20 09:33:02', NULL, NULL, '2026-12-20 09:21:02', '2026-12-20 09:33:02', NULL, NULL, NULL),
(179, 1, 58, 96, 19, 'sms', '+8801611101725', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772333,90.4241016\n\nLive tracking:\n[expired private link removed during merge]\nTap to respond: [expired private link removed during merge]', 'prepared', 1, '2026-12-20 09:33:02', NULL, NULL, '2026-12-20 09:30:02', '2026-12-20 09:33:02', NULL, NULL, NULL),
(180, 1, 58, 96, 19, 'sms', '+8801611101725', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772333,90.4241016\n\nLive tracking:\n[expired private link removed during merge]\nTap to respond: [expired private link removed during merge]', 'prepared', 1, '2026-12-20 09:33:02', NULL, NULL, '2026-12-20 09:30:02', '2026-12-20 09:33:02', NULL, NULL, NULL),
(181, 1, 58, 96, NULL, 'sms', '+8801711456316', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772333,90.4241016\n\nLive tracking:\n[expired private link removed during merge]\nTap to respond: [expired private link removed during merge]', 'prepared', 0, NULL, NULL, NULL, '2026-12-20 09:33:02', '2026-12-20 09:33:02', NULL, NULL, NULL),
(182, 1, 58, 96, NULL, 'sms', '+8801711456316', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772333,90.4241016\n\nLive tracking:\n[expired private link removed during merge]\nTap to respond: [expired private link removed during merge]', 'prepared', 0, NULL, NULL, NULL, '2026-12-20 09:33:02', '2026-12-20 09:33:02', NULL, NULL, NULL),
(183, 1, 58, 97, 21, 'telegram', '+8801884959230', '🚨 SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772333,90.4241016\n\nLive tracking:\n[expired private link removed during merge]\n\nSent 24 Dec 2026, 6:27 PM via SafeRoute', 'sent', 2, '2026-12-24 12:30:00', '2026-12-24 12:30:01', NULL, '2026-12-24 12:27:03', '2026-12-24 12:30:01', NULL, NULL, NULL),
(184, 1, 58, 97, 17, 'sms', '+16505553438', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772333,90.4241016\n\nLive tracking:\n[expired private link removed during merge]\nTap to respond: [expired private link removed during merge]', 'prepared', 0, NULL, NULL, NULL, '2026-12-24 12:30:02', '2026-12-24 12:30:02', NULL, NULL, NULL),
(185, 1, 58, 97, 17, 'sms', '+16505553438', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772333,90.4241016\n\nLive tracking:\n[expired private link removed during merge]\nTap to respond: [expired private link removed during merge]', 'prepared', 0, NULL, NULL, NULL, '2026-12-24 12:30:02', '2026-12-24 12:30:02', NULL, NULL, NULL),
(186, 1, 58, 98, 21, 'telegram', '+8801884959230', '🚨 SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772333,90.4241016\n\nLive tracking:\n[expired private link removed during merge]\n\nSent 24 Dec 2026, 6:42 PM via SafeRoute', 'sent', 1, '2026-12-24 12:45:00', '2026-12-24 12:45:01', NULL, '2026-12-24 12:42:02', '2026-12-24 12:45:01', NULL, NULL, NULL),
(187, 1, 58, 98, 17, 'sms', '+16505553438', 'SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772333,90.4241016\n\nLive tracking:\n[expired private link removed during merge]\nTap to respond: [expired private link removed during merge]', 'prepared', 0, NULL, NULL, NULL, '2026-12-24 12:45:02', '2026-12-24 12:45:02', NULL, NULL, NULL),
(188, 1, 58, 99, 21, 'telegram', '+8801884959230', '🚨 SOS ALERT from Nusrat Jahan:\nI need help. I am in an emergency. Please contact me and check on me as soon as possible.\n\nMy last known location:\nhttps://www.google.com/maps?q=23.772333,90.4241016\n\nLive tracking:\n[expired private link removed during merge]\n\nSent 24 Dec 2026, 6:56 PM via SafeRoute', 'sent', 0, NULL, '2026-12-24 12:56:19', '2026-12-24 12:58:38', '2026-12-24 12:56:16', '2026-12-24 12:58:38', NULL, 'on_my_way', NULL),
(189, 1, 59, 100, 21, 'telegram', '7049804645', '⚠️ SAFEROUTE MISSED CHECK-IN\n\nHi Ramina, Nusrat Jahan has not confirmed safe arrival before the expected arrival time and grace period ended.\nDestination: Chillox Banani, Gulshan, Dhaka, Dhaka Division, Bangladesh\n\nPlease contact them to check that they are safe.\n\nNo GPS location was available.', 'sent', 0, NULL, '2026-12-24 13:12:31', NULL, '2026-12-24 13:12:30', '2026-12-24 13:12:31', NULL, NULL, NULL),
(190, 1, 60, 101, 21, 'telegram', '7049804645', '⚠️ SAFEROUTE MISSED CHECK-IN\n\nHi Ramina, Nusrat Jahan has not confirmed safe arrival before the expected arrival time and grace period ended.\nDestination: Banani Rail Station, Gulshan, Dhaka, Dhaka Division, Bangladesh\n\nPlease contact them to check that they are safe.\n\nNo GPS location was available.', 'sent', 0, NULL, '2026-12-24 13:14:41', NULL, '2026-12-24 13:14:40', '2026-12-24 13:14:41', NULL, NULL, NULL),
(191, 25, NULL, 102, 2, 'demo', '+8801700000001', 'DEMO: Notification record for Alert #1', 'failed', 0, NULL, NULL, NULL, '2026-12-13 01:50:46', '2026-12-13 01:50:46', NULL, NULL, NULL),
(192, 25, NULL, 102, 3, 'demo', '+8801700000002', 'DEMO: Notification record for Alert #1', 'failed', 0, NULL, NULL, NULL, '2026-12-13 01:50:46', '2026-12-13 01:50:46', NULL, NULL, NULL),
(193, 25, NULL, 103, 2, 'demo', '+8801700000001', 'DEMO: Notification record for Alert #2', 'failed', 0, NULL, NULL, NULL, '2026-12-13 01:50:46', '2026-12-13 01:50:46', NULL, NULL, NULL),
(194, 25, NULL, 103, 3, 'demo', '+8801700000002', 'DEMO: Notification record for Alert #2', 'failed', 0, NULL, NULL, NULL, '2026-12-13 01:50:46', '2026-12-13 01:50:46', NULL, NULL, NULL);
COMMIT;
