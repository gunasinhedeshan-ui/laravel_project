-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 12, 2025 at 08:41 PM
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
-- Database: `attendance_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `active_qrcodes`
--

CREATE TABLE `active_qrcodes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `lecturer_id` bigint(20) UNSIGNED NOT NULL,
  `token` varchar(255) NOT NULL,
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `active_qrcodes`
--

INSERT INTO `active_qrcodes` (`id`, `course_id`, `lecturer_id`, `token`, `expires_at`, `created_at`, `updated_at`) VALUES
(18, 1, 1, 'FmMM6QF5jpENACGC92LDyz9g1pUwowwvjuTDdghqRKuXdeW6KzLKulK0EZ4p', '2025-12-13 00:36:22', '2025-12-13 00:06:22', '2025-12-13 00:06:22');

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin@admin.com', '$2y$12$evyRmmspQdEpIMqpsCyV4e5XcS.NKq/7oIYpJfgwVqrKQDvc8bf1y', NULL, '2025-11-24 21:46:38', '2025-11-24 21:46:38');

-- --------------------------------------------------------

--
-- Table structure for table `attendances`
--

CREATE TABLE `attendances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendances`
--

INSERT INTO `attendances` (`id`, `student_id`, `course_id`, `date`, `time`, `created_at`, `updated_at`) VALUES
(1, 13, 1, '2025-11-24', '18:55:57', '2025-11-24 23:55:57', '2025-11-24 23:55:57'),
(2, 1, 1, '2025-12-05', '08:21:44', '2025-12-05 13:21:44', '2025-12-05 13:21:44'),
(3, 18, 1, '2025-12-12', '08:22:55', '2025-12-12 13:22:55', '2025-12-12 13:22:55'),
(4, 1, 1, '2025-12-12', '18:37:32', '2025-12-12 23:37:32', '2025-12-12 23:37:32'),
(5, 20, 1, '2025-12-12', '18:47:41', '2025-12-12 23:47:41', '2025-12-12 23:47:41');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `code`, `name`, `created_at`, `updated_at`) VALUES
(1, 'CS101', 'Introduction to Programming', '2025-11-24 15:51:17', '2025-11-24 15:51:17');

-- --------------------------------------------------------

--
-- Table structure for table `course_lecturer`
--

CREATE TABLE `course_lecturer` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `lecturer_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `course_lecturer`
--

INSERT INTO `course_lecturer` (`id`, `course_id`, `lecturer_id`, `created_at`, `updated_at`) VALUES
(4, 1, 1, '2025-11-24 15:51:17', '2025-11-24 15:51:17'),
(5, 1, 2, NULL, NULL),
(6, 1, 5, NULL, NULL),
(7, 1, 7, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `course_student`
--

CREATE TABLE `course_student` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `course_student`
--

INSERT INTO `course_student` (`id`, `course_id`, `student_id`, `created_at`, `updated_at`) VALUES
(4, 1, 1, '2025-11-24 15:51:17', '2025-11-24 15:51:17'),
(7, 1, 3, NULL, NULL),
(8, 1, 4, NULL, NULL),
(9, 1, 5, NULL, NULL),
(10, 1, 6, NULL, NULL),
(11, 1, 7, NULL, NULL),
(12, 1, 8, NULL, NULL),
(13, 1, 9, NULL, NULL),
(14, 1, 13, NULL, NULL),
(15, 1, 14, NULL, NULL),
(16, 1, 16, NULL, NULL),
(17, 1, 17, NULL, NULL),
(18, 1, 18, NULL, NULL),
(19, 1, 20, NULL, NULL);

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
-- Table structure for table `lecturers`
--

CREATE TABLE `lecturers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `department` varchar(255) NOT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lecturers`
--

INSERT INTO `lecturers` (`id`, `name`, `email`, `password`, `department`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Dr. Smith', 'smith@college.com', '$2y$12$VLOjRnr85Gn0cHLVuMq1WeUt38Mx1yqljfjAmh1J2AYjzCx3ibamK', 'Computer Science', 'approved', '2025-11-24 15:01:53', '2025-11-24 20:19:30'),
(2, 'Khan', 'khan@college.com', '$2y$12$2SHnAnxX6qth.ld.oZBXCu1QJeaP2lrKP1D7GP21cAmUwcvA58SRa', 'Computer Science', 'approved', '2025-11-24 22:44:28', '2025-11-24 22:44:28'),
(3, 'iop', 'i@gmail.com', '123456', 'IT', 'pending', '2025-11-24 22:50:21', '2025-11-24 22:50:21'),
(4, 'lec', 'l@gmail.com', '$2y$12$1tXBJTGfvBTzeaiiHsC4yuHg4vENICtUWd.WW42tWA95jdtgXIGjC', 'Com', 'approved', '2025-11-24 23:50:23', '2025-11-24 23:50:36'),
(5, 'dila', 'dila@gmail.com', '$2y$12$KSjxIflQrc7iRGUDTOWDjetBxjpSoNvDXlMJAjs.Fo4peoT.JnPdq', 'Computer Science', 'approved', '2025-11-24 23:54:40', '2025-11-24 23:54:40'),
(6, 'lyg', 'ly@gmail.com', '$2y$12$XF1nzZ0Jybbm1GR4DI2plOU4mWXEFPVHpeQCoDpa.x3T/Kq7iUfd6', 'data', 'approved', '2025-12-04 15:06:27', '2025-12-12 19:05:08'),
(7, 'Yuzi', 'yuzi@gmail.com', '$2y$12$.ljrrG1/tVwgb/kt1YE8Suut0AJYBd.547dA7Lqslz3jFdScfkhJS', 'Computer Science', 'approved', '2025-12-12 13:16:58', '2025-12-12 13:16:58');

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
(4, '2025_11_24_141147_create_lecturers_table', 1),
(5, '2025_11_24_141206_create_students_table', 1),
(6, '2025_11_24_141220_create_courses_table', 1),
(7, '2025_11_24_141238_create_course_lecturer_table', 1),
(8, '2025_11_24_141252_create_course_student_table', 1),
(10, '2025_11_24_141323_create_attendances_table', 1),
(11, '2025_11_24_141308_create_active_qrcodes_table', 2),
(12, '2025_11_24_164528_create_admins_table', 3);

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
('FmOqRStc18gVY1fLUIWgCLGRgPnLHu3j6LT9ceDc', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiaWVhQXBPRnNvMlhTV0x2N01FeTZZaGhxbW5TQVdhNmU1WkY3SEJxbCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6MzoidXJsIjthOjE6e3M6ODoiaW50ZW5kZWQiO3M6NDM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sZWN0dXJlci9hdHRlbmRhbmNlLzEiO319', 1765568435);

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `student_id` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `name`, `email`, `student_id`, `password`, `status`, `created_at`, `updated_at`) VALUES
(1, 'John Doe', 'john@student.com', 'STU001', '$2y$12$3kRgFg0s7hrm.3i3lxCkPu/Wl4JugOb3DpfeKpYRgH7zM57ZtivMG', 'approved', '2025-11-24 15:01:53', '2025-11-24 20:45:27'),
(2, 'Nadee', 'nadee@gmail.com', '123456', '$2y$12$LkWwKSh4RWJGbYfGT8.KMuxRIF8xE6HCKrbGrKVSEdDU.hzbDPxna', 'approved', '2025-11-24 21:13:42', '2025-12-12 19:05:01'),
(3, 'test', 'test2@test.com', 'STU002', '$2y$12$Oech3nNCuq4SsZU/Iij1U.bOCMPFD7vdVok6rN0QP7cS2rnNfmjjq', 'approved', '2025-11-24 21:20:17', '2025-11-24 21:20:49'),
(4, 'Alice Johnson', 'alice@college.com', 'STU004', '$2y$12$ua0zfPgfKT8Tyoy7Pj6cuujTQxqyyYxFJdnAsAOI5T9BLrOM/rXVW', 'approved', '2025-11-24 21:25:41', '2025-11-24 21:25:41'),
(5, 'sam', 'sam@gmail.com', '789', '$2y$12$uCIcmJmt7wMYZdM2apWs/OzuUgjhxs.soeMxWVJUcZaGB6X6uZBqi', 'approved', '2025-11-24 21:56:19', '2025-11-24 21:56:19'),
(6, 'Lisa', 'lisa@gmail.com', '999', '$2y$12$jmIRdrJg7EAhepL008hnO.JoLjVTI1/.nI4aF/zwmWznhD5JbNuA6', 'approved', '2025-11-24 22:11:16', '2025-11-24 22:11:16'),
(7, 'Ali', 'ali@gmail.com', '123', '$2y$12$4k1HkOHvZ1XhhcZzBQHBZ.hJXdrRexEeAHFWZE0UDiGD10.TrSrEO', 'approved', '2025-11-24 22:20:38', '2025-11-24 22:20:38'),
(8, 'Test User', 'test123@gmail.com', 'TEST999', '$2y$12$b2FoQbnuelVB8Fp9jr510.SLsDrxnG8E0Ntlq8MnX6Fx8W7xFmdwu', 'approved', '2025-11-24 22:26:44', '2025-11-24 22:26:44'),
(9, 'ruk', 'ruk@gmail.com', '456', '$2y$12$HzY9/F9BsQrXzFSpQoiLme.z0TA582XGzxFifFHp7euGyecQqGRL6', 'approved', '2025-11-24 22:49:22', '2025-11-24 22:49:22'),
(10, 'wima', 'wim@gmail.com', '1239', '123456', 'pending', '2025-11-24 23:04:02', '2025-11-24 23:04:02'),
(11, 'jo', 'jo@gmail.com', '789456', '$2y$12$eGQrOWYOicKuW4JnuuITy./eNQxH42MHH.G.dVXViRfUCV3pXy9Oi', 'pending', '2025-11-24 23:19:23', '2025-11-24 23:19:23'),
(12, 'qq', 'q@gmail.com', '4562', '$2y$12$e/k4fAN0tQZhG38NRvcG6.zYIQgNSNStcrq9.gLMe/vI4s4bKHPcG', 'approved', '2025-11-24 23:33:26', '2025-11-24 23:35:58'),
(13, 'Nadun', 'nadun@gmail.com', '7895', '$2y$12$142XTq3n5Es/zrM8gRHHw.5dkXe/5T9zMextNjuFKsl836Hg6dYye', 'approved', '2025-11-24 23:53:48', '2025-11-24 23:53:48'),
(14, 'Lakshi', 'lak@gmail.com', '123147', '$2y$12$bciBgr2QaJhQ/U8VwxXDXuqAOtUO9R9h0a22MQvsPu.25AXei4cRC', 'approved', '2025-12-04 14:39:48', '2025-12-04 14:39:48'),
(15, 'lakshi', 'lakh@gmail.com', '147852', '$2y$12$9PpPzP0UsdJPoji8UDnpreEXg9XCPphEZHF1tc5sgCDFNNQ6g9dlG', 'pending', '2025-12-04 15:05:32', '2025-12-04 15:05:32'),
(16, 'Nirmal', 'nirmal@gmail.com', 'STU789456', '$2y$12$05X5/XOzWn7dV.7UvAbOI.QI/SqND9nmNYWHALC5MBGHZiZDVDjk.', 'approved', '2025-12-05 13:28:31', '2025-12-05 13:28:31'),
(17, 'Lahiru', 'lahiru@gmail.com', 'STU008', '$2y$12$mIsbJjVslG5QH/J8fJggQOpx/rmA5SKMy6fOpcLECb3eIXUt14G8m', 'approved', '2025-12-05 13:31:07', '2025-12-05 13:31:07'),
(18, 'Yu', 'yu@gmail.com', '741', '$2y$12$S/RLelZy889xY1h8OX1tSuTDCocvoe4Ddl5YhPIcVoei9Gffo3mjC', 'approved', '2025-12-12 13:18:58', '2025-12-12 13:18:58'),
(19, 'thusha', 'thusha@gmail.com', '852', '$2y$12$R/o.4SCk9Mf./WXlXLCNUeNgahhNC5XNoQzKqK.tJsKjd.rHN02vm', 'rejected', '2025-12-12 16:01:50', '2025-12-12 19:05:13'),
(20, 'QQ', 'qq@gmail.com', '963', '$2y$12$iOV1AH3uB.LsTHIydNjlz.R5twhluEldTcFT.aFXcHXFLdx/U84FO', 'approved', '2025-12-12 23:44:25', '2025-12-12 23:44:25');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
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

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@admin.com', NULL, '$2y$12$yKgVj.tA4rqslD01Bs7i9.g6aFxJKHIwiX.ycMkZsLfHT0ufT9lQm', NULL, '2025-11-24 15:01:53', '2025-11-24 20:15:23');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `active_qrcodes`
--
ALTER TABLE `active_qrcodes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `active_qrcodes_token_unique` (`token`),
  ADD KEY `active_qrcodes_course_id_foreign` (`course_id`),
  ADD KEY `active_qrcodes_lecturer_id_foreign` (`lecturer_id`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admins_email_unique` (`email`);

--
-- Indexes for table `attendances`
--
ALTER TABLE `attendances`
  ADD PRIMARY KEY (`id`),
  ADD KEY `attendances_student_id_foreign` (`student_id`),
  ADD KEY `attendances_course_id_foreign` (`course_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `courses_code_unique` (`code`);

--
-- Indexes for table `course_lecturer`
--
ALTER TABLE `course_lecturer`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_lecturer_course_id_foreign` (`course_id`),
  ADD KEY `course_lecturer_lecturer_id_foreign` (`lecturer_id`);

--
-- Indexes for table `course_student`
--
ALTER TABLE `course_student`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_student_course_id_foreign` (`course_id`),
  ADD KEY `course_student_student_id_foreign` (`student_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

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
-- Indexes for table `lecturers`
--
ALTER TABLE `lecturers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `lecturers_email_unique` (`email`);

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
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `students_email_unique` (`email`),
  ADD UNIQUE KEY `students_student_id_unique` (`student_id`);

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
-- AUTO_INCREMENT for table `active_qrcodes`
--
ALTER TABLE `active_qrcodes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `attendances`
--
ALTER TABLE `attendances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `course_lecturer`
--
ALTER TABLE `course_lecturer`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `course_student`
--
ALTER TABLE `course_student`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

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
-- AUTO_INCREMENT for table `lecturers`
--
ALTER TABLE `lecturers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `active_qrcodes`
--
ALTER TABLE `active_qrcodes`
  ADD CONSTRAINT `active_qrcodes_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `active_qrcodes_lecturer_id_foreign` FOREIGN KEY (`lecturer_id`) REFERENCES `lecturers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `attendances`
--
ALTER TABLE `attendances`
  ADD CONSTRAINT `attendances_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`),
  ADD CONSTRAINT `attendances_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`);

--
-- Constraints for table `course_lecturer`
--
ALTER TABLE `course_lecturer`
  ADD CONSTRAINT `course_lecturer_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `course_lecturer_lecturer_id_foreign` FOREIGN KEY (`lecturer_id`) REFERENCES `lecturers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `course_student`
--
ALTER TABLE `course_student`
  ADD CONSTRAINT `course_student_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `course_student_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
