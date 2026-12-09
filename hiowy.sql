-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 09, 2026 at 09:05 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hiowy`
--

-- --------------------------------------------------------

--
-- Table structure for table `access_logs`
--

CREATE TABLE `access_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `user_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_role` varchar(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `action` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `student_report_id` bigint UNSIGNED DEFAULT NULL,
  `details` text COLLATE utf8mb4_unicode_ci,
  `ip_address` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `access_logs`
--

INSERT INTO `access_logs` (`id`, `user_id`, `user_name`, `user_role`, `action`, `student_report_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, NULL, 'bk@smptelkompwt.sch.id', 'system', 'login_failed', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-25 13:52:21'),
(2, NULL, 'bk@smptelkompwt.sch.id', 'system', 'login_failed', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-25 13:53:28'),
(3, NULL, 'bk@smptelkompwt.sch.id', 'system', '2fa_failed', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-25 14:15:20'),
(4, NULL, 'bk@smptelkompwt.sch.id', 'system', '2fa_failed', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-25 14:16:04'),
(5, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'login_success', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-25 14:16:30'),
(6, NULL, 'bk@smptelkompwt.sch.id', 'system', 'login_failed', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Mobile/15E148 Safari/604.1', '2026-11-26 01:47:03'),
(7, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'login_success', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Mobile/15E148 Safari/604.1', '2026-11-26 01:47:41'),
(8, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'logout', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Mobile/15E148 Safari/604.1', '2026-11-26 01:47:53'),
(9, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'login_success', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Mobile/15E148 Safari/604.1', '2026-11-26 01:52:00'),
(10, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'view_report', 1, NULL, '127.0.0.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Mobile/15E148 Safari/604.1', '2026-11-26 01:52:06'),
(11, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'reply_report', 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 01:52:24'),
(12, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'view_report', 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 01:52:26'),
(13, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'view_report', 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 01:57:41'),
(14, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'view_report', 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 01:59:38'),
(15, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'view_report', 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 01:59:55'),
(16, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'update_status', 1, 'eyJpdiI6ImN6Uit6SG5JcERPWkRuaXQvVmQ5OWc9PSIsInZhbHVlIjoiTEx1N3VscHZCWVlNeThQNGFqYjRWbGpuUXdVUEJKNXRIM1hZSklyT29haUtiNXlkQVA1TlVqTVpkeFlFb3JWVyIsIm1hYyI6IjkzY2RjZDk5MGY2NzU4NzU3YjlmNmFiMmIyNWRmYzQ5YzIxYzQ3ZDg5YzFkOWQwMGRjOWY0MDZiNDcwOGM3NWYiLCJ0YWciOiIifQ==', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 02:01:08'),
(17, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'view_report', 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 02:01:09'),
(18, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'login_success', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 07:30:57'),
(19, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'view_report', 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 07:32:15'),
(20, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'view_report', 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 07:43:08'),
(21, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'export_statistics_pdf', NULL, 'eyJpdiI6IlBxRW9yQy9yZ3czNjhSNDFkeTVCd0E9PSIsInZhbHVlIjoidkpUbFdDdmtvUEl3cG9MTFRLcS9IWlc3Q2tqdGlGamZGZXM0Y3k0V0xJbGVSQWdLS1JhTUFTN05INU5XRDN0diIsIm1hYyI6IjgzMDYwYTM1NTI3MDVhNjI2OWU3YzlmZGE1NTM2Y2E4ZWZhNTllMTgyMzA3MzVjYTFjN2NmZDQzOTc5ZTZjYjAiLCJ0YWciOiIifQ==', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 07:50:07'),
(22, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'export_statistics_pdf', NULL, 'eyJpdiI6IjZRSlA3RFF3ZElPMThlQUtLeHVhbUE9PSIsInZhbHVlIjoiZkZSNGNCWFFOWlhhVTBDNSt5N3JJeWRwOExlcmh3TTg5MHR4RW50akdEd3Z6ZnJzUVhKVTRxajFrcmxWSTFUZCIsIm1hYyI6IjQ4NDQ5NTliYmYxMDE3MzZmYWM0ZjBhYzIwZGIzODllY2Q2MTRkMTA5NGU2ZmY4NzMxZTk3OGIxYTQ2NTc2MDciLCJ0YWciOiIifQ==', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 07:50:39'),
(23, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'export_statistics_csv', NULL, 'eyJpdiI6IlJBRDFzbDAram45MFoxYUlEVklXUUE9PSIsInZhbHVlIjoiTHVUSTU0N0E2R3luYWFWOUNjVlVtdXpVd00wSjRwcWFIc090bkQ5VUFxMk05ZnZ6b0xLOVdvbDB1SXo4TE5pVCIsIm1hYyI6ImZhM2M3NWI2YTE2ZjkxODBmYmI4OTEzZDE5ZjAxOWI5ZDA5ZTVmYWI1OGJhODIwZGJlMGUwNGM2NWY1YmRmMmEiLCJ0YWciOiIifQ==', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 07:50:46'),
(24, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'export_statistics_pdf', NULL, 'eyJpdiI6IkQyM2ppbU9wUHM4YjkrQW1LaE5oaXc9PSIsInZhbHVlIjoiUnlta0ZaK1dmNWxUSWZXR2xIYlJvcFV6VzIrdXRuSlI2RTJZN3Y3Vm1lL2Z1ckJwV25lQWhWZWJ0Tmp4RXBScCIsIm1hYyI6ImY5MGQ5YmUxZGFlZmViYjA0NGY0YzE2YTkwNTk0NGM5N2U0MGNhNDAwNjViNmZlZDJlMGFkYzcxM2M1NDc5ZWUiLCJ0YWciOiIifQ==', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 07:50:55'),
(25, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'view_report', 1, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-26 07:55:00'),
(26, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'login_success', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Mobile/15E148 Safari/604.1', '2026-12-01 10:08:31'),
(27, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'login_success', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-01 15:38:23'),
(28, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'view_report', 2, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-01 15:38:38'),
(29, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'view_report', 2, NULL, '127.0.0.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Mobile/15E148 Safari/604.1', '2026-12-01 15:52:11'),
(30, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'view_report', 2, NULL, '127.0.0.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Mobile/15E148 Safari/604.1', '2026-12-01 15:56:26'),
(31, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'view_report', 2, NULL, '127.0.0.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Mobile/15E148 Safari/604.1', '2026-12-01 16:01:30'),
(32, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'update_status', 2, 'eyJpdiI6IjVJRGpOYjU3SkZKcXdjM2txa2tHM3c9PSIsInZhbHVlIjoiM0JDQkZacFBvcW5mU0dqais1K1J5NWh0ZkRWY3VWTHFlUVhITnd2bERzMD0iLCJtYWMiOiI3YmNmYjQxNmYxODMyOWU0ZGNlYTA4OWNkMWM0YmNkMzQ4MGEyZDI0NzE5ZjdmMTNjNWUyYWI2YmE3NzViZTU4IiwidGFnIjoiIn0=', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-01 16:02:22'),
(33, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'view_report', 2, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-01 16:02:24'),
(34, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'view_report', 2, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-01 16:02:41'),
(35, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'view_report', 2, NULL, '127.0.0.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Mobile/15E148 Safari/604.1', '2026-12-01 16:04:35'),
(36, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'login_success', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Mobile/15E148 Safari/604.1', '2026-12-02 00:43:59'),
(37, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'view_report', 2, NULL, '127.0.0.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Mobile/15E148 Safari/604.1', '2026-12-02 00:44:55'),
(38, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'login_success', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Mobile/15E148 Safari/604.1', '2026-12-02 17:08:49'),
(39, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'view_report', 2, NULL, '127.0.0.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Mobile/15E148 Safari/604.1', '2026-12-02 17:11:00'),
(40, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'login_success', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Mobile/15E148 Safari/604.1', '2026-12-02 17:54:59'),
(41, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'login_success', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Mobile/15E148 Safari/604.1', '2026-12-03 04:29:12'),
(42, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'view_report', 2, NULL, '127.0.0.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Mobile/15E148 Safari/604.1', '2026-12-03 04:35:20'),
(43, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'reply_report', 2, NULL, '127.0.0.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Mobile/15E148 Safari/604.1', '2026-12-03 04:35:32'),
(44, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'view_report', 2, NULL, '127.0.0.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Mobile/15E148 Safari/604.1', '2026-12-03 04:35:33'),
(45, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'mark_iseng', 1, 'eyJpdiI6IlF1TjN5Tjh0T1pId1pPV0dEZmFUREE9PSIsInZhbHVlIjoicWd6eW9CdjZwamNJOGpTdE9yckVXdz09IiwibWFjIjoiMDM0ZDBmNTE3NzM2OTc3OGNmMzkzZWUxNWYwYTdiNDEzZmIyYTk4NWM4MjY5NjcyNmNjNWJmNjY2Yzg0ODE2ZCIsInRhZyI6IiJ9', '127.0.0.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Mobile/15E148 Safari/604.1', '2026-12-03 04:50:02'),
(46, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'view_report', 1, NULL, '127.0.0.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Mobile/15E148 Safari/604.1', '2026-12-03 04:50:16'),
(47, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'view_report', 2, NULL, '127.0.0.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Mobile/15E148 Safari/604.1', '2026-12-03 05:04:45'),
(48, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'login_success', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-03 15:04:45'),
(49, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'view_report', 2, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-03 15:04:56'),
(50, NULL, 'bk@smptelkompwt.sch.id', 'system', 'login_failed', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-04 03:02:13'),
(51, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'login_success', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-04 03:04:00'),
(52, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'view_report', 2, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-04 03:05:50'),
(53, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'logout', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-04 03:13:45'),
(54, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'login_success', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-04 03:30:49'),
(55, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'logout', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-04 03:42:05'),
(56, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'login_success', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-04 08:27:12'),
(57, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'logout', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-04 08:33:35'),
(58, NULL, 'asdasdsa@aldjasld', 'system', 'login_failed', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-04 08:34:23'),
(59, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'login_success', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-04 09:23:42'),
(60, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'view_report', 2, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-04 09:24:14'),
(61, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'login_success', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-04 10:24:16'),
(62, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'view_report', 2, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-04 10:24:36'),
(63, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'login_success', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Linux; Android 14; SM-A556B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36', '2026-12-06 14:05:14'),
(64, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'unarchive_report', 1, 'eyJpdiI6IjJwTmdORnNaTWVWUEo5cnl4dDA4eWc9PSIsInZhbHVlIjoiWGlYZVFQRlhUS1BaRjNiVDZSOGRwWTJqMS9nOXFwTEpJeTdUemFtR29END0iLCJtYWMiOiJjNmVlNWJlMDhiMmZiZmY3MzY3MjA5MTk2NDE5MzczNmMxZWYzN2M1NGY0ZjYyNjk3MjczMGQwYzI1NmI2OWNmIiwidGFnIjoiIn0=', '127.0.0.1', 'Mozilla/5.0 (Linux; Android 14; SM-A556B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36', '2026-12-06 14:06:38'),
(65, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'login_success', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-09 07:50:11'),
(66, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'view_report', 4, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-09 07:56:39'),
(67, 1, 'Koordinator BK SMP Telkom Purwokerto', 'bk', 'export_statistics_pdf', NULL, 'eyJpdiI6IkFoV2RGTUp0SXJvSklmbDVvejh2MHc9PSIsInZhbHVlIjoiN29CUGZPZnhyZEJ4aEZ0bG5wNHljK2pOWGNCeUdTUEZwRGxQdDFzaUYrZU8wRDVNaWF2RC9TRGtvaEdWR0kyWSIsIm1hYyI6ImY0NjFlYjlhNDM0ZTZiZDkwZDU0ZTIzYWRlYjVmMGMxMjQ4NjcwMDk5YjMzZGE3OGIzYjliYzY3MDBkOTRkMmUiLCJ0YWciOiIifQ==', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-09 07:57:47');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `forwards`
--

CREATE TABLE `forwards` (
  `id` bigint UNSIGNED NOT NULL,
  `student_report_id` bigint UNSIGNED NOT NULL,
  `from_user_id` bigint UNSIGNED NOT NULL,
  `to_user_id` bigint UNSIGNED NOT NULL,
  `summary` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `forwarded_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `incident_categories`
--

CREATE TABLE `incident_categories` (
  `id` bigint UNSIGNED NOT NULL,
  `label` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `permendikbud_type` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `permanent` tinyint(1) NOT NULL DEFAULT '0',
  `visible_to_kesiswaan` tinyint(1) NOT NULL DEFAULT '1',
  `order_index` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `incident_categories`
--

INSERT INTO `incident_categories` (`id`, `label`, `permendikbud_type`, `active`, `permanent`, `visible_to_kesiswaan`, `order_index`, `created_at`, `updated_at`) VALUES
(1, 'Ejekan & Intimidasi Verbal', 'Perundungan Verbal / Kekerasan Psikis (Permendikbudristek 46/2023)', 1, 0, 1, 1, '2026-11-25 14:16:51', '2026-11-25 14:16:51'),
(2, 'Perundungan Fisik & Pemukulan', 'Kekerasan Fisik (Permendikbudristek 46/2023)', 1, 0, 1, 2, '2026-11-25 14:16:51', '2026-11-25 14:16:51'),
(3, 'Pengucilan & Diskriminasi Sosial', 'Diskriminasi & Intoleransi (Permendikbudristek 46/2023)', 1, 0, 1, 3, '2026-11-25 14:16:51', '2026-11-25 14:16:51'),
(4, 'Pelecehan Melalui Chat & Medsos', 'Perundungan Daring (Permendikbudristek 46/2023)', 1, 0, 1, 4, '2026-11-25 14:16:51', '2026-11-25 14:16:51'),
(5, 'Sentuhan atau Perilaku Tidak Pantas', 'Kekerasan Seksual (Permendikbudristek 46/2023)', 1, 0, 1, 5, '2026-11-25 14:16:51', '2026-11-25 14:16:51'),
(6, 'Pemerasan & Tekanan Kelompok', 'Kekerasan Psikis / Pemerasan (Permendikbudristek 46/2023)', 1, 0, 1, 6, '2026-11-25 14:16:51', '2026-11-25 14:16:51'),
(7, 'Masalah Pribadi & Teman Cerita', 'Pendampingan Konseling / Lainnya', 1, 1, 0, 7, '2026-11-25 14:16:51', '2026-11-25 14:16:51');

-- --------------------------------------------------------

--
-- Table structure for table `incident_locations`
--

CREATE TABLE `incident_locations` (
  `id` bigint UNSIGNED NOT NULL,
  `label` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `permanent` tinyint(1) NOT NULL DEFAULT '0',
  `order_index` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `incident_locations`
--

INSERT INTO `incident_locations` (`id`, `label`, `active`, `permanent`, `order_index`, `created_at`, `updated_at`) VALUES
(1, 'Ruang Kelas', 1, 0, 1, '2026-11-25 14:16:51', '2026-11-25 14:16:51'),
(2, 'Kantin Sekolah', 1, 0, 2, '2026-11-25 14:16:51', '2026-11-25 14:16:51'),
(3, 'Toilet & Kamar Mandi', 1, 0, 3, '2026-11-25 14:16:51', '2026-11-25 14:16:51'),
(4, 'Lapangan & Area Olahraga', 1, 0, 4, '2026-11-25 14:16:51', '2026-11-25 14:16:51'),
(5, 'Koridor & Area Tangga', 1, 0, 5, '2026-11-25 14:16:51', '2026-11-25 14:16:51'),
(6, 'Perjalanan ke / dari Sekolah', 1, 0, 6, '2026-11-25 14:16:51', '2026-11-25 14:16:51'),
(7, 'Daring (Chat & Media Sosial)', 1, 0, 7, '2026-11-25 14:16:51', '2026-11-25 14:16:51');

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
-- Table structure for table `learning_materials`
--

CREATE TABLE `learning_materials` (
  `id` bigint UNSIGNED NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `audience` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'siswa',
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_visible` tinyint(1) NOT NULL DEFAULT '1',
  `author_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Guru BK',
  `author_id` bigint UNSIGNED DEFAULT NULL,
  `views_count` int UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `learning_materials`
--

INSERT INTO `learning_materials` (`id`, `code`, `title`, `audience`, `content`, `is_visible`, `author_name`, `author_id`, `views_count`, `created_at`, `updated_at`) VALUES
(1, 'BK-DARURAT-001', 'Pengertian & Bentuk Perundungan (Permendikbudristek 46/2023)', 'umum', 'Perundungan adalah tindakan menyakiti, mengintimidasi, atau merendahkan orang lain secara fisik, verbal, sosial (pengucilan), daring/siber, maupun seksual yang dilakukan secara berulang atau disertai ketimpangan kuasa.\n\nBentuk kekerasan yang perlu dikenali bersama meliputi:\n1. Kekerasan Fisik: memukul, mendorong, merusak barang milik teman.\n2. Kekerasan Psikis / Verbal: mengejek, memberi julukan buruk, mengancam, menyebarkan rumor.\n3. Pengucilan Sosial: sengaja memutus pertemanan atau melarang siswa lain bergaul dengan korban.\n4. Perundungan Daring: komentar jahat, penyebaran foto/aib tanpa izin, atau teror lewat chat/media sosial.', 1, 'Koordinator BK SMP Telkom Purwokerto', 1, 9, '2026-11-26 07:50:25', '2026-12-09 07:51:40'),
(2, 'BK-EDU-001', 'Langkah yang Dapat Diambil Jika Kamu Korban Perundungan', 'siswa', 'Kamu berhak merasa aman di sekolah. Jika kamu mengalami perundungan:\n1. Kamu tidak bersalah atas perlakuan buruk yang kamu terima.\n2. Catat kejadian (apa yang terjadi, kapan, siapa yang menyaksikan) dan simpan tangkapan layar bila terjadi secara daring.\n3. Segera ceritakan kepada Guru BK, wali kelas, atau orang tua — atau gunakan portal HiOwy untuk melaporkan secara aman.\n4. Jika berada dalam bahaya fisik mendesak, segera menjauh ke area ramai/ruang guru dan gunakan kontak darurat sekolah.', 1, 'Koordinator BK SMP Telkom Purwokerto', 1, 9, '2026-11-26 07:50:25', '2026-12-06 14:41:41'),
(3, 'BK-EDU-002', 'Peran Saksi & Teman Korban: Cara Aman Membantu', 'siswa', 'Dukungan saksi dan teman sangat berarti untuk memutus perundungan:\n1. Dampingi korban dan ajak ia menjauh dari situasi berbahaya tanpa membalas dengan kekerasan baru.\n2. Tunjukkan bahwa kamu memihak keamanan dengan menemani temanmu di kelas atau jam istirahat.\n3. Laporkan apa yang kamu saksikan melalui HiOwy sebagai \'Saksi Kejadian\' atau \'Teman Korban\'.\n4. Jangan ikut menyebarkan rekaman atau komentar yang mempermalukan korban di media sosial.', 1, 'Koordinator BK SMP Telkom Purwokerto', 1, 9, '2026-11-26 07:50:25', '2026-12-06 14:41:41'),
(4, 'BK-EDU-003', 'Panduan Orang Tua / Wali Mendampingi Anak', 'orang_tua', 'Perhatikan perubahan perilaku anak seperti enggan berangkat sekolah, sulit tidur, murung tiba-tiba, atau luka tanpa alasan jelas:\n1. Dengarkan cerita anak dengan tenang tanpa menghakimi atau menyalahkan.\n2. Jalin komunikasi langsung dengan Guru BK dan Wali Kelas untuk pendampingan sekolah.\n3. Orang tua/wali juga dapat menyampaikan laporan awal melalui portal resmi HiOwy dengan memilih peran \'Orang Tua / Wali Siswa\'.', 1, 'Koordinator BK SMP Telkom Purwokerto', 1, 9, '2026-11-26 07:50:25', '2026-12-06 14:41:41');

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
(4, '2026_11_06_000001_add_two_factor_and_role_to_users_table', 1),
(5, '2026_11_06_000002_add_google_id_and_school_name_to_users_table', 1),
(6, '2026_11_06_000003_add_avatar_to_users_table', 1),
(7, '2026_11_12_000001_create_learning_materials_table', 1),
(8, '2026_11_12_000002_create_school_management_tables', 1),
(9, '2026_11_13_000001_create_student_reports_table', 1),
(10, '2026_11_13_043202_add_counselor_fields_to_student_reports_table', 1),
(11, '2026_11_19_000001_harden_users_table_m1', 1),
(12, '2026_11_19_000002_harden_student_reports_table_m2_m3', 1),
(13, '2026_11_19_000003_create_m4_tables_and_update_reports', 1),
(14, '2026_11_19_000004_create_access_logs_and_training_flag', 1),
(15, '2026_11_19_000005_add_ml_columns_to_student_reports', 1),
(16, '2026_11_22_000001_add_uat_compliance_fields', 1),
(17, '2026_11_25_000001_apply_revision_defaults', 1),
(18, '2026_12_06_213011_expand_student_report_submission_fields', 2);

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
-- Table structure for table `report_messages`
--

CREATE TABLE `report_messages` (
  `id` bigint UNSIGNED NOT NULL,
  `student_report_id` bigint UNSIGNED NOT NULL,
  `sender` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sent_date` date NOT NULL,
  `bk_sent_time` varchar(16) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `read_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `report_messages`
--

INSERT INTO `report_messages` (`id`, `student_report_id`, `sender`, `user_id`, `body`, `sent_date`, `bk_sent_time`, `read_at`) VALUES
(1, 1, 'bk', 1, 'eyJpdiI6IkVQWDVoLzZBbmxDczEvM0hBbmIxZ1E9PSIsInZhbHVlIjoidjNuWjcvSmVEY2ZFZEhzTGYvN2U3Zz09IiwibWFjIjoiMGJmZTkxN2JjNzBmNDJiZjRkOWJhM2JhNGI3YjllYjNjM2NkYTY1NDQ0YzVhYzM3MzEzOWFhYzdhMGZiYzNmYiIsInRhZyI6IiJ9', '2026-11-26', '08:52 WIB', '2026-11-26 01:52:47'),
(2, 1, 'reporter', NULL, 'eyJpdiI6IkNnNytRV3cyTTUvRW9WWXkxSEs4c3c9PSIsInZhbHVlIjoicGNyeDNaRTJqRFQxbTAzdUJiVmF0UT09IiwibWFjIjoiYzkyMDVkNjM4YjJhYmQ3MTc2NzY3ZjYxMGU0ZWQwYmFjNjdmNWUyMTA2NjJmY2Q5ZDEyMzc0YzdiYmFmOWQ2MSIsInRhZyI6IiJ9', '2026-11-26', NULL, '2026-11-26 01:59:55'),
(3, 2, 'bk', 1, 'eyJpdiI6InFzckJoWXR3MlhsN1Zad0tzVFNCaWc9PSIsInZhbHVlIjoibDdmaTZQZ3dYN08xaHNqMVpGbHpCZz09IiwibWFjIjoiYmI1NzcwZDYyYzVhZjllYmEyNGFhNjZhNzc1NDgzZmJkNjNmMzkxOGVjMWM1NTAwYTgxODY5MzVjNjUwOWQ1YSIsInRhZyI6IiJ9', '2026-12-03', '11:35 WIB', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `retention_summaries`
--

CREATE TABLE `retention_summaries` (
  `id` bigint UNSIGNED NOT NULL,
  `retention_date` date NOT NULL,
  `deleted_reports_count` int UNSIGNED NOT NULL DEFAULT '0',
  `summary_payload` json NOT NULL,
  `executed_by` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `school_settings`
--

CREATE TABLE `school_settings` (
  `id` bigint UNSIGNED NOT NULL,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `school_settings`
--

INSERT INTO `school_settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES
(1, 'school_name', 'SMP Telkom Purwokerto', '2026-11-25 13:52:07', '2026-11-25 13:52:07'),
(2, 'training_mode', '0', '2026-11-25 13:52:08', '2026-11-25 13:52:08'),
(3, 'nlp_enabled', '0', '2026-11-25 13:52:08', '2026-11-25 13:52:08'),
(4, 'reading_hours', 'Senin–Jumat, 07.00–15.00 WIB (Hari Kerja Sekolah)', '2026-11-25 13:52:08', '2026-11-25 13:52:08'),
(5, 'emergency_contact', '', '2026-11-25 13:52:08', '2026-11-25 13:52:08'),
(6, 'school_website_url', '', '2026-11-25 13:52:08', '2026-11-25 13:52:08'),
(7, 'school_logo', '', '2026-11-25 13:52:08', '2026-11-25 13:52:08'),
(8, 'retention_date', '', '2026-11-25 13:52:08', '2026-11-25 13:52:08'),
(9, 'story_max_length', '2000', '2026-11-25 13:52:08', '2026-11-25 13:52:08'),
(10, 'reading_day_start', 'Senin', '2026-11-25 13:52:08', '2026-11-25 13:52:08'),
(11, 'reading_day_end', 'Jumat', '2026-11-25 13:52:08', '2026-11-25 13:52:08'),
(12, 'reading_time_start', '07:00', '2026-11-25 13:52:08', '2026-11-25 13:52:08'),
(13, 'reading_time_end', '15:00', '2026-11-25 13:52:08', '2026-11-25 13:52:08');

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
('4coJykDyfQLxXrQ1no9mdj8XBg1pznhg7YYzetz3', NULL, '127.0.0.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Mobile/15E148 Safari/604.1', 'eyJfdG9rZW4iOiIzSkVFSUMyRWdiWnFiZjV0Tmx6cmVPQ1h2Tllob0RGR0RiNHdzYUNFIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9fQ==', 1796356036),
('BZNXZJIHvwGdOnnvAf34TaAGoYHKH4HbbpJ8yGnX', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJiQzIwWElzYjBoN2ZhWW1kaVgwNlhwOXNKQmx2RHpFQ0N4WENKd2xPIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL3NcL2xhcG9yIiwicm91dGUiOiJwdWJsaWMucmVwb3J0In0sImF1dGgiOnsiMmZhIjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxLCJwYXNzd29yZF9oYXNoX3dlYiI6ImUzZWQ2Nzg2MDM5ZGFlY2JhOTk4ZDhmNWNhNmQ1YzVlOTZiOTZiMGQ4ZmQ0ZmM0ZWQwODY5Zjk1OTRiZDdhNDEifQ==', 1796379907),
('l6sacRWEmcXcIhcQJhQHbQmPPmTzAzBEDmoOxmQO', NULL, '127.0.0.1', 'Mozilla/5.0 (Linux; Android 14; SM-A556B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36', 'eyJfdG9rZW4iOiJ0UUdkNUpPdlBUcGdobWYzSjFDaERuU3ltV3YwSHlsTzVid1JvZlJGIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9zXC9sYXBvciIsInJvdXRlIjoicHVibGljLnJlcG9ydCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1796466245),
('mFUmovvCuLUJEY2627xFXTV195p9BjBLHSCYmuuE', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJCWWFPSXBzVFNMZWVUclZIWGhzNVpLSDByTlFHaURmbXVuQVpiVDBjIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9zXC9sYXBvciIsInJvdXRlIjoicHVibGljLnJlcG9ydCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImF1dGgiOnsiMmZhIjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxLCJwYXNzd29yZF9oYXNoX3dlYiI6ImUzZWQ2Nzg2MDM5ZGFlY2JhOTk4ZDhmNWNhNmQ1YzVlOTZiOTZiMGQ4ZmQ0ZmM0ZWQwODY5Zjk1OTRiZDdhNDEifQ==', 1796568107),
('QRBrO2HgaIN1M1TbG7YvwFZnEEPiFasQfeVH0Q2g', 1, '127.0.0.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Mobile/15E148 Safari/604.1', 'eyJfdG9rZW4iOiJ4N2NtSHhuWVRNYnZ1M2xSVGdUcEh6RTU0UDgyTnh0VjIyYkw2b2UwIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9zXC9sYXBvciIsInJvdXRlIjoicHVibGljLnJlcG9ydCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImF1dGgiOnsiMmZhIjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxLCJwYXNzd29yZF9oYXNoX3dlYiI6ImUzZWQ2Nzg2MDM5ZGFlY2JhOTk4ZDhmNWNhNmQ1YzVlOTZiOTZiMGQ4ZmQ0ZmM0ZWQwODY5Zjk1OTRiZDdhNDEifQ==', 1796310559),
('RhdyVU7Y5BmZp5FXnSr14xDtPmBY279PIG13HtE5', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiIxRWdUckZhdWE2d3pIdEFRUjFRVG1kMTVzVXZscXRCV3h6SHZIMktTIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9ia1wvcmVwb3J0c1wvMiIsInJvdXRlIjoiYmsucmVwb3J0cy5zaG93In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwiYXV0aCI6eyIyZmEiOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiZTNlZDY3ODYwMzlkYWVjYmE5OThkOGY1Y2E2ZDVjNWU5NmI5NmIwZDhmZDRmYzRlZDA4NjlmOTU5NGJkN2E0MSJ9', 1796376255),
('TW85LR9DR5SuN43xGVjw998Jn5BmGgcLXmKuH1yy', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiI1ZWpVaXczMlNoZnpvU0pjeEY5Vk4wcnUxNGk0ak55bEp6eHo2V2hFIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9iayIsInJvdXRlIjoiYmsuZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwiYXV0aCI6eyIyZmEiOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiZTNlZDY3ODYwMzlkYWVjYmE5OThkOGY1Y2E2ZDVjNWU5NmI5NmIwZDhmZDRmYzRlZDA4NjlmOTU5NGJkN2E0MSJ9', 1796803517),
('Y0Jfcfn8Skn9tL0IEi5dc5JJfbAoedIXuG1VZErA', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJoaExEYlRVSElQcXZSdW9LbDV0c0tESXNBa0ZmMU1LTTlVN2J5allQIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1796658076),
('YrhlN8CEdSeqyi1VWJrgjmbkNvFGqrr5s32xvjp7', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJxVm9yZWRWMjAwYjlwSWJNdkZKZldWckVUdnpta1lHQ28yQTE0TzF4IiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL3R3by1mYWN0b3IiLCJyb3V0ZSI6InR3by1mYWN0b3Iuc2V0dXAifSwiYXV0aCI6eyIyZmEiOnsidXNlcl9pZCI6MSwiZW1haWwiOiJia0BzbXB0ZWxrb21wd3Quc2NoLmlkIiwicmVtZW1iZXIiOmZhbHNlLCJpc19maXJzdF90aW1lIjpmYWxzZSwiZXhwaXJlc19hdCI6MTc5NjM3NDI4NH19fQ==', 1796373447);

-- --------------------------------------------------------

--
-- Table structure for table `staff_members`
--

CREATE TABLE `staff_members` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'kesiswaan',
  `class_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `invited_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `student_reports`
--

CREATE TABLE `student_reports` (
  `id` bigint UNSIGNED NOT NULL,
  `ticket_hash` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `location` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `involved_parties` text COLLATE utf8mb4_unicode_ci,
  `urgency` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Sedang',
  `reporter_role` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Siswa',
  `incident_time` varchar(160) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `incident_date` date DEFAULT NULL,
  `story` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_anonymous` tinyint(1) NOT NULL DEFAULT '1',
  `reporter_name` text COLLATE utf8mb4_unicode_ci,
  `reporter_class` text COLLATE utf8mb4_unicode_ci,
  `reporter_contact` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum_dibaca',
  `bk_read_at` timestamp NULL DEFAULT NULL,
  `assigned_counselor` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `internal_notes` text COLLATE utf8mb4_unicode_ci,
  `kesiswaan_notes` text COLLATE utf8mb4_unicode_ci,
  `submitted_date` date DEFAULT NULL,
  `submitted_daypart` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pagi',
  `status_updated_date` date DEFAULT NULL,
  `archived_at` timestamp NULL DEFAULT NULL,
  `archive_reason` varchar(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_training` tinyint(1) NOT NULL DEFAULT '0',
  `ml_label` tinyint DEFAULT NULL,
  `ml_confidence` decimal(5,4) DEFAULT NULL,
  `ml_model_version` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ml_status` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum_diklasifikasi'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `student_reports`
--

INSERT INTO `student_reports` (`id`, `ticket_hash`, `category`, `location`, `involved_parties`, `urgency`, `reporter_role`, `incident_time`, `incident_date`, `story`, `is_anonymous`, `reporter_name`, `reporter_class`, `reporter_contact`, `status`, `bk_read_at`, `assigned_counselor`, `internal_notes`, `kesiswaan_notes`, `submitted_date`, `submitted_daypart`, `status_updated_date`, `archived_at`, `archive_reason`, `is_training`, `ml_label`, `ml_confidence`, `ml_model_version`, `ml_status`) VALUES
(1, 'e81d795db4ab4996d4f78515352ad32567338499f162844bd8e1faea0be35847', 'Ejekan & Intimidasi Verbal', 'Lainnya: sadlasjdalskjdklasjdlkas', 'eyJpdiI6IkEvMUNIZkZKbXJhbjZ0cGo2T3BXT3c9PSIsInZhbHVlIjoiajJEVzBaV1YxQ2d5WHI0dGwvVDNIUHdmc0cwMUhiYUdqdjNRMkhTdi9NWT0iLCJtYWMiOiJjNWY5YThhMGQxMDEwY2NiNDlkZmVhYWM4NDQzNTJjMGVkYzVmY2IwZjBmMzUwZDAwMjdjZjA4ODQwMzE0NTM4IiwidGFnIjoiIn0=', 'Sedang', 'Siswa (Korban Langsung)', 'Malam (Daring / Luar Sekolah)', '2026-11-04', 'eyJpdiI6ImxFeTFQNzVaOTM5eWhTaGQzZHRBeXc9PSIsInZhbHVlIjoiQ3BNcGl2czZ0S3E1UTVJSFJyUjlUdz09IiwibWFjIjoiZjJiZThmMTU1M2FjZWFkNDE0ZWI5MTFlMmYwNGM4YjY0ZWJkNTA2YzgyMTRkNWU4YWRiN2E5NDgyYzRmYTQxNyIsInRhZyI6IiJ9', 0, 'eyJpdiI6IllXSlROTHpOWjZWMU0xU1JvY00vRFE9PSIsInZhbHVlIjoiQlpGTUJwbXY0T20yOG9pakh0RUFQdz09IiwibWFjIjoiNjE2Yjk2NzNiNTU1MTc1M2FiZmQxZGFmNDZhYTEzZTBkMDlkYjI1MmJjZmQyMGY1NjQ3ODEyZTRlMDFiN2UyZSIsInRhZyI6IiJ9', 'eyJpdiI6Ik9udkpyVFdyWHJwZmdTWkIzUmtSdnc9PSIsInZhbHVlIjoieStOVExXOTByL3VQWTE3OCsxa3Jndz09IiwibWFjIjoiN2IzNzg0YjA5ZmQ0ZTVjOGVjMzY5NGQwMTJjMjNlOTkzMzBlZDg5OTM4OWU2M2FkNjA3NGM3NGUwNGNkOTZjMiIsInRhZyI6IiJ9', 'eyJpdiI6Im1PTDhtcXFZVkd2R2E2Z1VabHFpOGc9PSIsInZhbHVlIjoiRy9XWkNjaUUrVFYyZVZBeTNzQ3ZnZz09IiwibWFjIjoiYjViNTY4OTY4OGI2MDU4ZWRmNzg3MDc1YTRjNDVkOTdmYTI2MzYxY2NmMWVmY2NiNDBhZWJhOGFmNDYxYzA4MiIsInRhZyI6IiJ9', 'dibaca', '2026-11-26 01:52:06', NULL, NULL, NULL, '2026-11-26', 'pagi', '2026-12-06', NULL, NULL, 0, NULL, NULL, NULL, 'belum_diklasifikasi'),
(2, 'a3afeea13131208a4aa210f4efae599fadfbb2921895170683cd87ef18bc67c5', 'Ejekan & Intimidasi Verbal', 'Kantin Sekolah', 'eyJpdiI6IjFhWWdkaXFPanRHL2ovVjBIY2Qzd1E9PSIsInZhbHVlIjoidEdyY3NlSkJJcTJBTEZJOVNXd3RRUT09IiwibWFjIjoiZGM2ZjRiZThhZDBiODdhZWM0MDNhNzZmMTBlZjJkMzcwMTdhNDhkOTJkNmJlZjA5MjBjMGE3ZTM3Njc1ZjEyNiIsInRhZyI6IiJ9', 'Sedang', 'Saksi Kejadian', 'Malam (Daring / Luar Sekolah)', '2026-12-01', 'eyJpdiI6InZxTElYVlc4eTZaTWpuUFJ2VWRPOHc9PSIsInZhbHVlIjoiZEZMM05UTmp1cW4xNk9RSDVrbS81OXoxVG0xM2pXNFozWkNyV3k1ZGpaOD0iLCJtYWMiOiI0OTEwZTIwOGE3YTM3MDgzNGFiNTE5MzkyOTRlMzAyNTc5M2EyZjEyMTk3MDIyYTEzM2MwMzMxNDM5ZWMxYTAyIiwidGFnIjoiIn0=', 1, NULL, NULL, NULL, 'ditindaklanjuti', '2026-12-01 15:38:38', 'Koordinator BK SMP Telkom Purwokerto', NULL, NULL, '2026-12-01', 'sore', '2026-12-03', NULL, NULL, 0, NULL, NULL, NULL, 'belum_diklasifikasi'),
(3, '1b7617cb07a624688d861b5e58840f1f678ba8c44b288a9b12b4802f5414dfc6', 'Ejekan & Intimidasi Verbal', 'Ruang Kelas', NULL, 'Rendah', 'Siswa (Korban Langsung)', 'Malam (Daring / Luar Sekolah)', '2026-12-01', 'eyJpdiI6IlRBUnZ2N0FZWms3MjBIcTZRUlRrYVE9PSIsInZhbHVlIjoiWHVSN2dLbE9sTTFsdHFpUDF1Q3lWTkpRRlJKRDdLNmxTSzh0NWxWWU1JaXdHYjJWak9hTElBWmRwTld5UjRCR2w1QXRqWk1iRG1IcEFOdW9odTBrdlZyWUptYmVaL2lPWlBWNzcyMzVMRUl4UUZEQXZWeHMvV1NWTzhCVFF6NmMiLCJtYWMiOiI1N2M4MjE4Y2EzM2QwZTU2NjhmMTgzZjk2ZGJhM2YyZjZmYzA2OTExZTczZWM4OTBmM2UzOTczOGVmOGFmZjU0IiwidGFnIjoiIn0=', 1, NULL, NULL, NULL, 'belum_dibaca', NULL, NULL, NULL, NULL, '2026-12-05', 'sore', '2026-12-05', NULL, NULL, 0, NULL, NULL, NULL, 'belum_diklasifikasi'),
(4, 'd2e68bdaa78eb179c202a5f448318d932607120726736e265748abcafe9daf21', 'Pelecehan Melalui Chat & Medsos', 'Ruang Kelas', NULL, 'Sedang', 'Siswa (Korban Langsung)', 'Pagi (Jam Pelajaran Sekolah)', '2026-12-02', 'eyJpdiI6Ik9iVDF3eXV5Q21pNjJSRjdZUmNRS3c9PSIsInZhbHVlIjoiaUlwNlJnWWQ2VUx3aXE1dXVLZVFRZz09IiwibWFjIjoiNDViOTZhOGQ1YjRkMzQ1MWExNzM4NTZhZGM1ODRjYTZmMjkzYTBkYjE1ZTE3YmFmNjRkOGNkNTQzYTUxNTFmYiIsInRhZyI6IiJ9', 1, NULL, NULL, NULL, 'dibaca', '2026-12-09 07:56:39', NULL, NULL, NULL, '2026-12-05', 'sore', '2026-12-09', NULL, NULL, 0, NULL, NULL, NULL, 'belum_diklasifikasi');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `two_factor_secret` text COLLATE utf8mb4_unicode_ci,
  `two_factor_recovery_codes` text COLLATE utf8mb4_unicode_ci,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `avatar`, `email`, `email_verified_at`, `password`, `role`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Koordinator BK SMP Telkom Purwokerto', NULL, 'bk@smptelkompwt.sch.id', NULL, '$2y$12$Z7Z1Am/MGLZLWTHSLqPJ1Oi3ufvGe.J6SDsX.ytasMROBBS8UEZVC', 'bk', 'eyJpdiI6InM3RGN4WlVZZHdYdUZheVRPbEpTVnc9PSIsInZhbHVlIjoiU3RSMFNJK1EvVHpJQUpROVVkNnErQUhIczlWRjdZZHpCWEkrMHRRcy8xTklGcE5ISDRWUjNzalhBVTdaSFdWMyIsIm1hYyI6IjkwYTIyMjgwY2I0ZjNjYTI2OGIyZTVlMGNmYzJlMmJjMzc3NDI5ZTEzMmM1MDBhMDFhNTMyMTlkYmJiMjZiYTkiLCJ0YWciOiIifQ==', 'eyJpdiI6InRPVGt4QW5hNkhmNWNIV0JkYjBjU1E9PSIsInZhbHVlIjoiTGN6Z0M3Yk03eHhLUmxZMkE5M0krZDdMR0pSSnVmajUwNnNodzJzTHJHd3lqZUYzK1BGVGE5SFd4LzYwWXdxeURQaGZ2dVF6RWF1dU5aMEZZQTcyQndoMEc0MVlRd2tGUXI5czlZUWNxNzhjVFlEVUIvbElnWGZFdU5kK2cxQWc3RWtWYWtib2JHTDZodC95S2RIbElnPT0iLCJtYWMiOiI0NDZkYmMwODVlMDA0MzcwZTI3MzBjNzBiOTFhYWQ3YWZmMGM1NjdkYmViMDIyYmZiNjExYzkxNWMzOGU1ZWRkIiwidGFnIjoiIn0=', '2026-12-09 07:50:11', NULL, '2026-11-25 14:14:01', '2026-12-09 07:50:11');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `access_logs`
--
ALTER TABLE `access_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `access_logs_user_id_foreign` (`user_id`),
  ADD KEY `access_logs_student_report_id_foreign` (`student_report_id`),
  ADD KEY `access_logs_action_index` (`action`),
  ADD KEY `access_logs_created_at_index` (`created_at`);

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
-- Indexes for table `forwards`
--
ALTER TABLE `forwards`
  ADD PRIMARY KEY (`id`),
  ADD KEY `forwards_student_report_id_foreign` (`student_report_id`),
  ADD KEY `forwards_from_user_id_foreign` (`from_user_id`),
  ADD KEY `forwards_to_user_id_foreign` (`to_user_id`);

--
-- Indexes for table `incident_categories`
--
ALTER TABLE `incident_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `incident_locations`
--
ALTER TABLE `incident_locations`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `learning_materials`
--
ALTER TABLE `learning_materials`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `learning_materials_code_unique` (`code`),
  ADD KEY `learning_materials_author_id_foreign` (`author_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `report_messages`
--
ALTER TABLE `report_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `report_messages_student_report_id_foreign` (`student_report_id`),
  ADD KEY `report_messages_user_id_foreign` (`user_id`);

--
-- Indexes for table `retention_summaries`
--
ALTER TABLE `retention_summaries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `school_settings`
--
ALTER TABLE `school_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `school_settings_key_unique` (`key`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `staff_members`
--
ALTER TABLE `staff_members`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `student_reports`
--
ALTER TABLE `student_reports`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_reports_ticket_hash_unique` (`ticket_hash`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `access_logs`
--
ALTER TABLE `access_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `forwards`
--
ALTER TABLE `forwards`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `incident_categories`
--
ALTER TABLE `incident_categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `incident_locations`
--
ALTER TABLE `incident_locations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `learning_materials`
--
ALTER TABLE `learning_materials`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `report_messages`
--
ALTER TABLE `report_messages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `retention_summaries`
--
ALTER TABLE `retention_summaries`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `school_settings`
--
ALTER TABLE `school_settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `staff_members`
--
ALTER TABLE `staff_members`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `student_reports`
--
ALTER TABLE `student_reports`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `access_logs`
--
ALTER TABLE `access_logs`
  ADD CONSTRAINT `access_logs_student_report_id_foreign` FOREIGN KEY (`student_report_id`) REFERENCES `student_reports` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `access_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `forwards`
--
ALTER TABLE `forwards`
  ADD CONSTRAINT `forwards_from_user_id_foreign` FOREIGN KEY (`from_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `forwards_student_report_id_foreign` FOREIGN KEY (`student_report_id`) REFERENCES `student_reports` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `forwards_to_user_id_foreign` FOREIGN KEY (`to_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `learning_materials`
--
ALTER TABLE `learning_materials`
  ADD CONSTRAINT `learning_materials_author_id_foreign` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `report_messages`
--
ALTER TABLE `report_messages`
  ADD CONSTRAINT `report_messages_student_report_id_foreign` FOREIGN KEY (`student_report_id`) REFERENCES `student_reports` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `report_messages_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
