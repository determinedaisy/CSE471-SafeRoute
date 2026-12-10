-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 10, 2026 at 04:40 PM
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
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Nusrat Jahan', 'nusrat.jahan@saferoute.test', '+8801000000001', NULL, '$2y$12$067v7omgXk66Df3LCMVaq.2Q/9LqUWp4LINZvCiLBDF/TF.P.ne4q', 'commuter', NULL, '2026-12-03 13:54:03', '2026-12-07 03:18:54'),
(2, 'Tanvir Ahmed', 'tanvir.ahmed@saferoute.test', '+8801000000002', NULL, '$2y$12$Fcm1llSl4UL6PR5pEKRoH.7sqrgTgjmCStMEJtO4x/eA4pZoMP2O6', 'commuter', NULL, '2026-12-03 13:54:03', '2026-12-07 03:18:54'),
(3, 'Sadia Rahman', 'sadia.rahman@saferoute.test', '+8801000000003', NULL, '$2y$12$9EZm7mGzNX/kVScqxYCHtOWWycpJsk0VHdPz41TXS/aw5F8nN2F4W', 'commuter', NULL, '2026-12-03 13:54:04', '2026-12-07 03:18:54'),
(4, 'Fahim Hasan', 'fahim.hasan@saferoute.test', '+8801000000004', NULL, '$2y$12$lESJ..n891UrLCaPDd6QnOLkUZ6d/72HT6O0lvTzQd4WgiDL.mAbK', 'commuter', NULL, '2026-12-03 13:54:04', '2026-12-07 03:18:54'),
(5, 'Ayesha Islam', 'ayesha.islam@saferoute.test', '+8801000000005', NULL, '$2y$12$3rS.4DvOy5ofX01cXrkszeZTxWFQLj2MWLOFJgiTFmlGYzAFt8Ixq', 'commuter', NULL, '2026-12-03 13:54:04', '2026-12-07 03:18:55'),
(6, 'Mahmud Hossain', 'mahmud.hossain@saferoute.test', '+8801000000006', NULL, '$2y$12$Pghv9Tilu7zDZpEnGosU9Ocrvj/HAje8SxJyfxByBLvFYXu9horfC', 'commuter', NULL, '2026-12-03 13:54:05', '2026-12-07 03:18:55'),
(7, 'Samia Akter', 'samia.akter@saferoute.test', '+8801000000007', NULL, '$2y$12$pSipo6O1RvG2aLbwqQTNu.2GyzgeuSi2oKnIAm8xktvPRiEgm9l3u', 'commuter', NULL, '2026-12-03 13:54:05', '2026-12-07 03:18:55'),
(8, 'Raihan Kabir', 'raihan.kabir@saferoute.test', '+8801000000008', NULL, '$2y$12$.AQvndhk2uppj6jR6DwT1ubi/C2SyeVwCtp6mxBMoEGF9iwxSKzui', 'commuter', NULL, '2026-12-03 13:54:05', '2026-12-07 03:18:55'),
(9, 'Farzana Noor', 'farzana.noor@saferoute.test', '+8801000000009', NULL, '$2y$12$SgaK4xcMn4u57Vy3sEn/ZehjOUNXoqDRgoA5Ge95r0t9lb6uyYwPa', 'commuter', NULL, '2026-12-03 13:54:05', '2026-12-07 03:18:56'),
(10, 'Arif Chowdhury', 'arif.chowdhury@saferoute.test', '+8801000000010', NULL, '$2y$12$yhAghlLcoTRtjBmIhQ4vP.XtiS55mzmRegInyF7nTWc85h2Vl6d.C', 'commuter', NULL, '2026-12-03 13:54:06', '2026-12-07 03:18:56'),
(11, 'Imran Hossain', 'imran.hossain@saferoute.test', '+8802000000001', NULL, '$2y$12$1j9mLOUfvZeAsj4nfoTn5Or01VaMsZ4ALIs.u/FTvT19SlYnwEnVS', 'admin', NULL, '2026-12-03 13:54:13', '2026-12-07 03:18:56'),
(12, 'Maliha Karim', 'maliha.karim@saferoute.test', '+8802000000002', NULL, '$2y$12$VSU/aMGsTjCF8vHFOqeHSuKAvhq7Z/x9SKFtOD/x6WWOKRWTTpS/y', 'admin', NULL, '2026-12-03 13:54:13', '2026-12-07 03:18:56'),
(13, 'Sabbir Ahmed', 'sabbir.ahmed@saferoute.test', '+8802000000003', NULL, '$2y$12$m/BI.oQ6KhuxcWLoxfXroOlfwZIdG/b2WBxKWtN6eEsBy1Q1kpUtq', 'admin', NULL, '2026-12-03 13:54:14', '2026-12-07 03:18:57'),
(14, 'Tanjina Sultana', 'tanjina.sultana@saferoute.test', '+8802000000004', NULL, '$2y$12$e6aD.Bu.EnPYAo7AHxYtFOpP5gvp1fR1y4iq8lCtbpyw.ZkTamzmK', 'admin', NULL, '2026-12-03 13:54:14', '2026-12-07 03:18:57'),
(15, 'Rezaul Islam', 'rezaul.islam@saferoute.test', '+8802000000005', NULL, '$2y$12$LZclAVFSGOHpcwRU/AlZxeepiZWT/BAMO4nNxqgkj72pYaEDuRjt2', 'admin', NULL, '2026-12-03 13:54:14', '2026-12-07 03:18:57'),
(16, 'Nabila Hasan', 'nabila.hasan@saferoute.test', '+8802000000006', NULL, '$2y$12$FITccgrFUHpl2QOvHiDMxuJJUD3pmVY4q509nJtJi7ST/h98D4ZB6', 'admin', NULL, '2026-12-03 13:54:15', '2026-12-07 03:18:58'),
(17, 'Shakib Rahman', 'shakib.rahman@saferoute.test', '+8802000000007', NULL, '$2y$12$ujyq.Ae6zPW1Qn2oHXHQluCB/t2grk0aNFfV3xNEREujbSw9Iqqf.', 'admin', NULL, '2026-12-03 13:54:15', '2026-12-07 03:18:58'),
(18, 'Mehedi Hassan', 'mehedi.hassan@saferoute.test', '+8802000000008', NULL, '$2y$12$usP.X4cp8jgwXLvgyHDuROQtGeS9CNGTXAxoB0bO.v9nJ6TgFqfFq', 'admin', NULL, '2026-12-03 13:54:15', '2026-12-07 03:18:58'),
(19, 'Tasnim Akter', 'tasnim.akter@saferoute.test', '+8802000000009', NULL, '$2y$12$ZjHcniLkoNVTYILqi/tX2.aXtnRqAwi9xykCUDm6mi582n/77u6/i', 'admin', NULL, '2026-12-03 13:54:15', '2026-12-07 03:18:58'),
(20, 'Faisal Mahmud', 'faisal.mahmud@saferoute.test', '+8802000000010', NULL, '$2y$12$isgEVEf/ZV9dLvPL2vHECOyD9osXaUB/r0KbiDdtQV9/PrcW5HVRK', 'admin', NULL, '2026-12-03 13:54:16', '2026-12-07 03:18:59'),
(21, 'Nusrat', 'nusrat.admin@saferoute.com', '+8801700000001', NULL, '$2y$12$bJ6P3/pQb2uXpjggr0NELeHsAGnGjJEXy//JyHTZOBpT627szCINC', 'commuter', NULL, '2026-12-03 14:07:11', '2026-12-03 14:07:11'),
(22, 'Pikachu', 'pikachu.admin@saferoute.com', '+8801700011195', NULL, '$2y$12$Cf.NgLkJU9Gngin1Gem5XOWeGKEL/IpUcANkfvpqaZApa06Yu7LA6', 'commuter', NULL, '2026-12-03 14:24:43', '2026-12-03 14:24:43'),
(23, 'Test Commuter', 'commuter01@example.com', '01712345678', NULL, '$2y$12$lch7.TM7b8gpJcIUnfLjQey2VXZgP1tAZXKr6XOsJhccko6xy8BXm', 'commuter', NULL, '2026-12-05 09:28:32', '2026-12-05 09:28:32'),
(24, 'Test User', 'test1675_unique@example.com', '01812345679', NULL, '$2y$12$Smopl2TmlbrM3u6hx5NpBOn81VYvNhCJU0KNeY5N5iA3wHE3E.zHC', 'commuter', NULL, '2026-12-05 11:20:20', '2026-12-05 11:20:20'),
(25, 'Test User', 'test@example.com', '01347114653', NULL, '$2y$12$m0h6YbpbcJIqWyg./Qpzs.Rr3nc4M9IOn9HIvkTYg3eebR/l1qlt6', 'commuter', NULL, '2026-12-05 12:16:17', '2026-12-05 12:59:30');

--
-- Indexes for dumped tables
--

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
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
