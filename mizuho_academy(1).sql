-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 03, 2026 at 05:51 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mizuho_academy`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendances`
--

CREATE TABLE `attendances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `attendance_session_id` bigint(20) UNSIGNED DEFAULT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `session_token` varchar(64) DEFAULT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendances`
--

INSERT INTO `attendances` (`id`, `attendance_session_id`, `course_id`, `session_token`, `student_id`, `user_id`, `created_at`, `updated_at`) VALUES
(25, 11, 1, 'XwQvwrTkpDqa', 17, 17, '2025-12-19 09:33:18', NULL),
(26, 12, 1, 'tENoISAAFtUZ', 17, 17, '2025-12-19 09:35:01', NULL),
(27, 13, 1, 'GwtKlexNOqaf', 17, 17, '2025-12-19 09:36:56', NULL),
(28, 14, 1, 'I3PDNL7aY2L2', 17, 17, '2025-12-19 09:48:40', NULL),
(29, 15, 1, 'OB9yarVPyWEj', 11, 17, '2025-12-19 09:56:26', NULL),
(30, 16, 1, 'zYhZAlgXipKV', 11, 17, '2025-12-19 10:51:46', NULL),
(31, 17, 5, '5OxHdrdVF0wq', 11, 17, '2026-01-02 22:29:50', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `attendance_sessions`
--

CREATE TABLE `attendance_sessions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `lecturer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `token` varchar(64) DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendance_sessions`
--

INSERT INTO `attendance_sessions` (`id`, `course_id`, `lecturer_id`, `name`, `token`, `expires_at`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 1, 18, 'week2', 'VjuBrWTVzF0w', '2025-12-10 22:55:01', NULL, '2025-12-10 22:39:26', '2025-12-10 22:40:01'),
(2, 5, 18, 'week3', 'r2JEpVXe0fxQ', '2025-12-10 22:57:18', NULL, '2025-12-10 22:42:15', '2025-12-10 22:42:18'),
(3, 5, 18, 'week 4', 'Okdv8M1AUmMF', '2025-12-10 23:42:20', NULL, '2025-12-10 23:27:12', '2025-12-10 23:27:20'),
(4, 1, 18, 'week 5', 'bezcDmdBFn4G', '2025-12-17 08:48:45', NULL, '2025-12-17 08:33:40', '2025-12-17 08:33:45'),
(5, 7, 29, 'week01', 'UXlZ4QB3KLVi', '2025-12-17 08:56:39', NULL, '2025-12-17 08:41:37', '2025-12-17 08:41:39'),
(6, 5, 18, 'week 5', 'qA19KW73NrMC', '2025-12-19 09:10:25', NULL, '2025-12-19 08:55:22', '2025-12-19 08:55:25'),
(7, 1, 18, 'week A', 'wlmVx0PLFvBL', '2025-12-19 09:23:57', NULL, '2025-12-19 09:08:53', '2025-12-19 09:08:57'),
(8, 1, 18, 'weekB', 'dX8SQl9gbrHQ', '2025-12-19 09:30:10', NULL, '2025-12-19 09:15:07', '2025-12-19 09:15:10'),
(13, 1, 18, 'weekV', 'GwtKlexNOqaf', '2025-12-19 09:51:27', NULL, '2025-12-19 09:36:21', '2025-12-19 09:36:27'),
(14, 1, 18, 'qwert', 'I3PDNL7aY2L2', '2025-12-19 10:01:32', NULL, '2025-12-19 09:46:29', '2025-12-19 09:46:32'),
(15, 1, 18, 'qwertyu', 'OB9yarVPyWEj', '2025-12-19 10:10:57', NULL, '2025-12-19 09:55:55', '2025-12-19 09:55:57'),
(16, 1, 18, 'test', 'zYhZAlgXipKV', '2025-12-19 11:05:43', NULL, '2025-12-19 10:50:40', '2025-12-19 10:50:43'),
(17, 5, 18, 'Week 5', '5OxHdrdVF0wq', '2026-01-02 22:44:05', NULL, '2026-01-02 22:29:02', '2026-01-02 22:29:05');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `lecturer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `code`, `title`, `description`, `lecturer_id`, `created_at`, `updated_at`) VALUES
(1, 'IT 121', 'DSA', NULL, 6, '2025-11-17 00:12:56', '2025-11-19 10:09:35'),
(5, 'FA 01', 'Painting', 'Department of Fine Arts', 6, '2025-11-23 21:54:55', '2025-11-23 22:35:02'),
(6, 'FA 02', 'Draving', 'Department of Fine Arts', 6, '2025-11-23 21:55:23', '2025-11-23 22:35:06'),
(7, 'FA 03', 'Sculture', 'Department of Fine Arts', 9, '2025-11-23 21:55:51', '2025-12-17 08:39:18'),
(8, 'FA 04', 'Art History', 'Department of Fine Arts', NULL, '2025-11-23 21:56:20', '2025-11-23 21:56:20'),
(9, 'FA 05', 'Printmaking', 'Department of Fine Arts', NULL, '2025-11-23 21:57:06', '2025-11-23 21:57:06'),
(10, 'GD01', 'Visual Designing', 'Department of Graphic Designing', NULL, '2025-11-23 21:58:47', '2025-11-23 21:58:47'),
(11, 'GD02', 'Typology', 'Department of Graphic Designing', NULL, '2025-11-23 21:59:10', '2025-11-23 21:59:10'),
(12, 'GD03', 'Branding & Identity', 'Department of Graphic Designing', NULL, '2025-11-23 21:59:44', '2025-11-23 21:59:44'),
(13, 'GD04', 'Graphic Design Studio', 'Department of Graphic Designing', NULL, '2025-11-23 22:01:49', '2025-11-23 22:01:49'),
(14, 'GD05', 'Digital Illustration', 'Department of Graphic Designing', NULL, '2025-11-23 22:02:19', '2025-11-23 22:02:19'),
(15, 'FD01', 'Pattern Making', 'Department of Fashion Designing', NULL, '2025-11-23 22:03:46', '2025-11-23 22:03:46'),
(16, 'FD02', 'Garment Construction', 'Department of Fashion Designing', NULL, '2025-11-23 22:04:27', '2025-11-23 22:04:27'),
(17, 'FD03', 'Fashion Illustration', 'Department of Fashion Designing', NULL, '2025-11-23 22:05:04', '2025-11-23 22:05:04'),
(18, 'FD04', 'Textile Science', 'Department of Fashion Designing', NULL, '2025-11-23 22:05:43', '2025-11-23 22:05:43'),
(19, 'FD05', 'Fashion Merchandising', 'Department of Fashion Designing', NULL, '2025-11-23 22:06:25', '2025-11-23 22:06:25'),
(20, 'ID01', 'Space Planing', 'Department of Interior Designing', NULL, '2025-11-23 22:07:16', '2025-11-23 22:07:16'),
(21, 'ID02', 'Colour Theory', 'Department of Interior Designing', NULL, '2025-11-23 22:07:42', '2025-11-23 22:07:42'),
(22, 'ID03', 'Firniture Designing', 'Department of Interior Designing', NULL, '2025-11-23 22:08:22', '2025-11-23 22:08:22'),
(23, 'ID04', 'Interior Design Studio', 'Department of Interior Designing', NULL, '2025-11-23 22:08:59', '2025-11-23 22:08:59'),
(24, 'ID05', 'Sustainable Design', 'Department of Interior Designing', NULL, '2025-11-23 22:09:44', '2025-11-23 22:09:44'),
(26, 'PG02', 'Studio Ligting', 'Department of Photography', NULL, '2025-11-23 22:11:41', '2025-11-23 22:11:41'),
(27, 'PG01', 'Photography Fundamentals', 'Department of Photography', NULL, '2025-11-23 22:12:25', '2025-11-23 22:12:25'),
(28, 'PG03', 'Portrait Photography', 'Department of Photography', NULL, '2025-11-23 22:13:00', '2025-11-23 22:13:00'),
(29, 'SP01', 'Sculpture Studio', 'Department of Sculpture', NULL, '2025-11-23 22:13:57', '2025-11-23 22:13:57'),
(30, 'SP02', 'Figure Drawing', 'Department of Sculpture', NULL, '2025-11-23 22:14:22', '2025-11-23 22:14:22'),
(31, 'SP03', 'Casting & MOdling', 'Department of Sculpture', NULL, '2025-11-23 22:14:51', '2025-11-23 22:14:51'),
(32, 'DM01', 'Digital Art', 'Department of Digital Media', NULL, '2025-11-23 22:15:36', '2025-11-23 22:15:36'),
(33, 'DM02', 'Animation Fundamentals', 'Department of Digital Media', NULL, '2025-11-23 22:16:13', '2025-11-23 22:16:13'),
(34, 'DM03', 'Game Designing', 'Department of Digital Media', NULL, '2025-11-23 22:16:40', '2025-11-23 22:16:40');

-- --------------------------------------------------------

--
-- Table structure for table `course_requests`
--

CREATE TABLE `course_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `requester_type` varchar(255) NOT NULL,
  `requester_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `message` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `course_requests`
--

INSERT INTO `course_requests` (`id`, `course_id`, `requester_type`, `requester_id`, `status`, `message`, `created_at`, `updated_at`) VALUES
(1, 1, 'App\\Models\\Lecturer', 6, 'approved', NULL, '2025-11-17 00:37:08', '2025-11-19 10:09:35'),
(2, 1, 'App\\Models\\Student', 11, 'approved', NULL, '2025-11-17 00:40:18', '2025-11-19 10:58:32'),
(7, 1, 'App\\Models\\Student', 11, 'approved', NULL, '2025-11-23 22:27:33', '2025-11-23 22:34:31'),
(8, 5, 'App\\Models\\Student', 11, 'approved', NULL, '2025-11-23 22:28:09', '2025-11-23 22:34:36'),
(9, 7, 'App\\Models\\Student', 11, 'approved', NULL, '2025-11-23 22:28:17', '2025-11-23 22:34:41'),
(10, 34, 'App\\Models\\Student', 11, 'approved', NULL, '2025-11-23 22:28:28', '2025-11-23 22:34:45'),
(11, 24, 'App\\Models\\Student', 11, 'approved', NULL, '2025-11-23 22:28:32', '2025-11-23 22:34:49'),
(12, 6, 'App\\Models\\Student', 11, 'approved', NULL, '2025-11-23 22:29:26', '2025-11-23 22:34:53'),
(13, 5, 'App\\Models\\Student', 18, 'approved', NULL, '2025-11-23 22:30:31', '2025-11-23 22:34:57'),
(14, 6, 'App\\Models\\Student', 18, 'approved', NULL, '2025-11-23 22:30:35', '2025-11-23 22:35:18'),
(15, 5, 'App\\Models\\Student', 17, 'approved', NULL, '2025-11-23 22:31:17', '2025-11-23 22:35:15'),
(16, 6, 'App\\Models\\Student', 17, 'pending', NULL, '2025-11-23 22:31:20', '2025-11-23 22:31:20'),
(17, 5, 'App\\Models\\Student', 15, 'approved', NULL, '2025-11-23 22:32:42', '2025-11-23 22:35:24'),
(18, 6, 'App\\Models\\Student', 15, 'pending', NULL, '2025-11-23 22:32:46', '2025-11-23 22:32:46'),
(19, 5, 'App\\Models\\Lecturer', 6, 'approved', NULL, '2025-11-23 22:33:06', '2025-11-23 22:35:02'),
(20, 6, 'App\\Models\\Lecturer', 6, 'approved', NULL, '2025-11-23 22:33:10', '2025-11-23 22:35:06'),
(21, 7, 'App\\Models\\Lecturer', 9, 'approved', NULL, '2025-12-17 08:38:37', '2025-12-17 08:39:18');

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
(2, 1, 11, '2025-11-19 10:58:32', '2025-11-19 10:58:32'),
(3, 5, 11, '2025-11-23 22:34:36', '2025-11-23 22:34:36'),
(4, 7, 11, '2025-11-23 22:34:41', '2025-11-23 22:34:41'),
(5, 34, 11, '2025-11-23 22:34:45', '2025-11-23 22:34:45'),
(6, 24, 11, '2025-11-23 22:34:49', '2025-11-23 22:34:49'),
(7, 6, 11, '2025-11-23 22:34:53', '2025-11-23 22:34:53'),
(8, 5, 18, '2025-11-23 22:34:57', '2025-11-23 22:34:57'),
(9, 5, 17, '2025-11-23 22:35:15', '2025-11-23 22:35:15'),
(10, 6, 18, '2025-11-23 22:35:18', '2025-11-23 22:35:18'),
(11, 5, 15, '2025-11-23 22:35:24', '2025-11-23 22:35:24');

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
-- Table structure for table `lecturers`
--

CREATE TABLE `lecturers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `lecturer_id` varchar(255) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `department` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lecturers`
--

INSERT INTO `lecturers` (`id`, `user_id`, `lecturer_id`, `full_name`, `department`, `phone`, `created_at`, `updated_at`) VALUES
(4, 13, 'lec01', 'Olya', 'IT', '1234567', '2025-11-15 05:52:43', '2025-11-15 05:52:43'),
(5, 15, 'lec2', 'Elisha', 'it', '1234567', '2025-11-15 06:08:04', '2025-11-15 06:08:04'),
(6, 18, 'lec3', 'Rebeka', 'BSC', '23456789', '2025-11-17 00:27:50', '2025-11-22 05:36:27'),
(7, 21, 'lec4', 'Megha', 'EE', '123', '2025-11-23 06:54:49', '2025-11-23 06:54:49'),
(8, 27, 'lec5', 'Kaitho', 'Fine Arts', NULL, '2025-11-23 22:26:49', '2025-11-23 22:26:49'),
(9, 29, 'testlec', 'testLec', 'hr', '1234567', '2025-12-17 08:37:53', '2025-12-17 08:37:53');

-- --------------------------------------------------------

--
-- Table structure for table `lecture_notes`
--

CREATE TABLE `lecture_notes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `lecturer_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `original_filename` varchar(255) DEFAULT NULL,
  `mime_type` varchar(255) DEFAULT NULL,
  `size` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lecture_notes`
--

INSERT INTO `lecture_notes` (`id`, `course_id`, `lecturer_id`, `title`, `file_path`, `original_filename`, `mime_type`, `size`, `created_at`, `updated_at`) VALUES
(1, 1, 6, 'Lec1', 'notes/fkAte4zA756ryfZzZpQn0jqb9dwU18w05KPpduGC.pdf', 'IT196 WD - UT02.pdf', 'application/pdf', 140797, '2025-11-19 10:17:32', '2025-11-19 10:17:32'),
(2, 5, 6, 'Img', 'notes/4XcSKj785e1A7stLTaN9dUiYShzMr72eIgjxACUr.png', '50c8758f3761c4439554fe289424150e-removebg-preview.png', 'image/png', 91124, '2025-11-23 22:36:53', '2025-11-23 22:36:53');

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
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2014_10_12_100000_create_password_resets_table', 1),
(4, '2019_08_19_000000_create_failed_jobs_table', 1),
(5, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(6, '2025_11_07_041940_add_role_to_users_table', 1),
(7, '2025_11_07_042121_create_students_table', 1),
(8, '2025_11_07_042134_create_lecturers_table', 1),
(9, '2025_11_15_044402_create_courses_table', 2),
(10, '2025_11_15_044408_create_course_requests_table', 2),
(11, '2025_11_15_044426_create_course_student_table', 2),
(12, '2025_11_15_044436_create_lecture_notes_table', 2),
(13, '2025_11_17_090335_create_notifications_table', 3),
(14, '2025_11_22_103426_create_attendance_sessions_table', 4),
(15, '2025_11_22_103450_create_attendances_table', 4),
(16, '2025_11_23_000001_create_attendances_table', 4),
(17, '2025_11_23_120000_add_session_token_to_attendances_table', 5),
(18, '2025_11_23_130500_drop_attendance_session_fk_and_nullable', 6),
(19, '2025_12_11_000001_create_attendance_sessions_table', 7),
(20, '2025_12_11_010000_fix_attendance_sessions_columns', 8),
(21, '2025_12_11_020000_add_name_to_attendance_sessions', 9),
(22, '2025_12_11_030000_make_token_nullable_on_attendance_sessions', 10);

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
('00c2979b-7312-434b-98fc-480f42cef41f', 'App\\Notifications\\CourseRequestStatusChanged', 'App\\Models\\User', 17, '{\"course_id\":34,\"course_title\":\"Game Designing\",\"status\":\"approved\",\"message\":null}', NULL, '2025-11-23 22:34:45', '2025-11-23 22:34:45'),
('1f46a34f-b3d8-4ec4-a763-a158c7807aa2', 'App\\Notifications\\CourseRequestStatusChanged', 'App\\Models\\User', 17, '{\"course_id\":6,\"course_title\":\"Draving\",\"status\":\"approved\",\"message\":null}', NULL, '2025-11-23 22:34:53', '2025-11-23 22:34:53'),
('402447fd-6d07-4836-9ebb-4cd31fae8301', 'App\\Notifications\\CourseRequestStatusChanged', 'App\\Models\\User', 17, '{\"course_id\":24,\"course_title\":\"Sustainable Design\",\"status\":\"approved\",\"message\":null}', NULL, '2025-11-23 22:34:50', '2025-11-23 22:34:50'),
('43a47491-f8bf-42d8-80a9-2b2739441e95', 'App\\Notifications\\CourseRequestStatusChanged', 'App\\Models\\User', 23, '{\"course_id\":5,\"course_title\":\"Painting\",\"status\":\"approved\",\"message\":null}', NULL, '2025-11-23 22:35:24', '2025-11-23 22:35:24'),
('5b5f916d-8313-4350-9985-54497ba31309', 'App\\Notifications\\CourseRequestStatusChanged', 'App\\Models\\User', 18, '{\"course_id\":1,\"course_title\":\"DSA\",\"status\":\"approved\",\"message\":null}', NULL, '2025-11-19 10:09:40', '2025-11-19 10:09:40'),
('5b956998-31df-4ec3-9929-1a0c8bf6615c', 'App\\Notifications\\CourseRequestStatusChanged', 'App\\Models\\User', 18, '{\"course_id\":5,\"course_title\":\"Painting\",\"status\":\"approved\",\"message\":null}', NULL, '2025-11-23 22:35:02', '2025-11-23 22:35:02'),
('5e537253-fd5f-4f61-9c2f-9a937cb66211', 'App\\Notifications\\CourseRequestStatusChanged', 'App\\Models\\User', 17, '{\"course_id\":1,\"course_title\":\"DSA\",\"status\":\"approved\",\"message\":null}', NULL, '2025-11-19 10:58:32', '2025-11-19 10:58:32'),
('64f65005-6a54-4a27-91f9-39a68833db0e', 'App\\Notifications\\CourseRequestStatusChanged', 'App\\Models\\User', 18, '{\"course_id\":2,\"course_title\":\"SAD\",\"status\":\"approved\",\"message\":null}', NULL, '2025-11-23 10:36:35', '2025-11-23 10:36:35'),
('696c0e8a-4fa2-4d97-af32-17bfecd0929f', 'App\\Notifications\\CourseRequestStatusChanged', 'App\\Models\\User', 17, '{\"course_id\":7,\"course_title\":\"Sculture\",\"status\":\"approved\",\"message\":null}', NULL, '2025-11-23 22:34:41', '2025-11-23 22:34:41'),
('70e8e61c-4cd2-4c10-8502-5be5aca15928', 'App\\Notifications\\CourseRequestStatusChanged', 'App\\Models\\User', 17, '{\"course_id\":1,\"course_title\":\"DSA\",\"status\":\"approved\",\"message\":null}', NULL, '2025-11-23 22:34:31', '2025-11-23 22:34:31'),
('8485798d-97ed-4aff-adc4-6987c82c72f2', 'App\\Notifications\\CourseRequestStatusChanged', 'App\\Models\\User', 18, '{\"course_id\":6,\"course_title\":\"Draving\",\"status\":\"approved\",\"message\":null}', NULL, '2025-11-23 22:35:06', '2025-11-23 22:35:06'),
('9cd6bfbf-82d2-4926-849d-7eeb95c4341e', 'App\\Notifications\\CourseRequestStatusChanged', 'App\\Models\\User', 17, '{\"course_id\":2,\"course_title\":\"SAD\",\"status\":\"approved\",\"message\":null}', NULL, '2025-11-19 10:20:49', '2025-11-19 10:20:49'),
('b9e30b42-835e-40ec-bc90-0399184c1521', 'App\\Notifications\\CourseRequestStatusChanged', 'App\\Models\\User', 26, '{\"course_id\":6,\"course_title\":\"Draving\",\"status\":\"approved\",\"message\":null}', NULL, '2025-11-23 22:35:18', '2025-11-23 22:35:18'),
('c3e09c33-bb82-4d72-8168-837a126bbbf5', 'App\\Notifications\\CourseRequestStatusChanged', 'App\\Models\\User', 25, '{\"course_id\":5,\"course_title\":\"Painting\",\"status\":\"approved\",\"message\":null}', NULL, '2025-11-23 22:35:15', '2025-11-23 22:35:15'),
('d016ebec-e9fb-4c22-ad23-03a8e1f01ae1', 'App\\Notifications\\CourseRequestStatusChanged', 'App\\Models\\User', 17, '{\"course_id\":5,\"course_title\":\"Painting\",\"status\":\"approved\",\"message\":null}', NULL, '2025-11-23 22:34:36', '2025-11-23 22:34:36'),
('d45b208a-7462-44c2-b39d-b027377af77f', 'App\\Notifications\\CourseRequestStatusChanged', 'App\\Models\\User', 29, '{\"course_id\":7,\"course_title\":\"Sculture\",\"status\":\"approved\",\"message\":null}', NULL, '2025-12-17 08:39:22', '2025-12-17 08:39:22'),
('f9ac1cdd-39bd-49b7-aa6c-ae7dab77233d', 'App\\Notifications\\CourseRequestStatusChanged', 'App\\Models\\User', 26, '{\"course_id\":5,\"course_title\":\"Painting\",\"status\":\"approved\",\"message\":null}', NULL, '2025-11-23 22:34:57', '2025-11-23 22:34:57');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` varchar(255) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `dob` date DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `course` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `user_id`, `student_id`, `full_name`, `dob`, `phone`, `course`, `created_at`, `updated_at`) VALUES
(1, 2, 'bsc/01', 'Luna', '2000-02-23', '0712893672', 'bsc', '2025-11-09 00:49:53', '2025-11-09 00:53:26'),
(2, 4, 'Bsc/02', 'Dewan', '2000-02-03', '1234567890', 'Bsc', '2025-11-10 00:39:40', '2025-11-10 00:39:40'),
(3, 5, 'bsc/03', 'Mariya', '2003-02-21', '123456789', 'bsc', '2025-11-10 00:47:53', '2025-11-10 00:47:53'),
(4, 6, 'bsc/04', 'Luka', '2000-03-31', '1234567', 'IT', '2025-11-10 23:19:33', '2025-11-10 23:19:33'),
(8, 10, 'bsc/8', 'imashi', '2000-02-07', '1234567890', 'hr', '2025-11-14 22:51:03', '2025-11-14 22:51:03'),
(11, 17, 'stu1', 'agra', '2000-02-02', '1234567890', 'tr', '2025-11-15 07:24:47', '2025-11-15 07:24:47'),
(13, 20, 'stu2', 'Nubia', '2000-03-31', '12345678', 'EE', '2025-11-23 06:53:32', '2025-11-23 06:53:32'),
(14, 22, 'Stu3', 'Akira', '2000-01-14', '01234567', 'Fine Art', '2025-11-23 22:19:38', '2025-11-23 22:19:38'),
(15, 23, 'stu4', 'Maya', '1999-11-28', '01234567', 'Graphic Design', '2025-11-23 22:21:30', '2025-11-23 22:21:30'),
(16, 24, 'stu5', 'Leila', '2001-02-22', NULL, 'Fine Art', '2025-11-23 22:22:58', '2025-11-23 22:23:11'),
(17, 25, 'stu6', 'Ethan', NULL, NULL, 'Fine Art', '2025-11-23 22:23:51', '2025-11-23 22:24:15'),
(18, 26, 'stu7', 'Kavitha', '2003-03-03', NULL, 'Fine Art', '2025-11-23 22:25:23', '2025-11-23 22:25:23'),
(19, 28, 'teststu', 'teststu', NULL, NULL, 'Drawing', '2025-12-17 08:36:18', '2025-12-17 08:36:18');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'student',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'System Admin', 'admin@gmail.com', 'admin', NULL, '$2y$12$ciWHDqz6d/F62nod.rZmN.Hsml7nc62IiBuY6U4i67c9L9s8akP.W', NULL, '2025-11-06 23:12:19', '2025-11-06 23:12:19'),
(2, 'Luna', 'luna@gmail.com', 'student', NULL, '$2y$12$FMcfZBevjX1mOUqMOuO9huw9kyBnTJzAsz7rY4WllrLbFT0CiExt.', NULL, '2025-11-09 00:49:53', '2025-11-09 00:49:53'),
(4, 'Dewan', 'dewan@gmail.com', 'student', NULL, '$2y$12$fHaPyBE2T6j6GO8KFiIk5OqadTkcLoY9u38slUJmC7LdP4OGL.FE6', NULL, '2025-11-10 00:39:40', '2025-11-10 00:39:40'),
(5, 'Mariya', 'mariya@gmail.com', 'student', NULL, '$2y$12$F.uZG/kzyXe5ZbRPCPzTv.AtDnWSHIxtsSQMvf/l0oYGShkf6X.ai', NULL, '2025-11-10 00:47:53', '2025-11-10 00:47:53'),
(6, 'Luka', 'lika@gmail.com', 'lecturer', NULL, '$2y$12$uTR.MGXckdIpZCpjEqiK3..pBuwpaYpoLO3pt2IzY3gqKAyukP9/m', NULL, '2025-11-10 23:19:33', '2025-11-15 05:43:21'),
(10, 'imashi', 'imashitharanga067@gmail.com', 'student', NULL, '$2y$12$n4EV7E.DFdIV94fIuJEKEO1R.IhY..yAsskHWRtpmj0qCChzPUOg2', NULL, '2025-11-14 22:51:03', '2025-11-14 22:51:03'),
(13, 'Olya', 'olya@gmail.com', 'lecturer', NULL, '$2y$12$iPqOZ.ZIiKkg5OnoNp1krOneqY4Oz1qZl2Qp18jkvrxXFTi2rMcNK', NULL, '2025-11-15 05:52:43', '2025-11-15 05:52:43'),
(15, 'Elisha', 'elisha@gmail.com', 'lecturer', NULL, '$2y$12$X1CKiWvF2uQnRlZo2kAhe.CTd2eoQu/itz2bFcG7AVsJZBm3ckxtW', NULL, '2025-11-15 06:08:04', '2025-11-15 06:08:04'),
(17, 'agra', 'agra@gmail.com', 'student', NULL, '$2y$12$8uhahQwL2m94qUEbIXLxU.jaO7kDAU/pXnVrYGI/y/hWB5D6LsstK', NULL, '2025-11-15 07:24:47', '2025-11-15 07:24:47'),
(18, 'Rebeka', 'rebeka@gmail.com', 'lecturer', NULL, '$2y$12$IR6etBlhpQrJ7gJDQFJIIuBmMpqYp5ewI/SLg1B99jncGaZr0z9dC', NULL, '2025-11-17 00:27:50', '2025-11-17 00:27:50'),
(20, 'Nubia', 'nubia@gmail.com', 'student', NULL, '$2y$12$GuZ3ZyG7BlWggX/XmkmhSOTRtsXJmoMWmWaf5KOLEu2LgFx0QakQK', NULL, '2025-11-23 06:53:32', '2025-11-23 06:53:32'),
(21, 'Megha', 'megha@gmail.com', 'lecturer', NULL, '$2y$12$TC70T/3Ni2jKsb585HdF6.XDUfObDrQCXsz57acDf5v.RhyOpVjjy', NULL, '2025-11-23 06:54:49', '2025-11-23 06:54:49'),
(22, 'Akira', 'akira@gmail.com', 'student', NULL, '$2y$12$RyQK99j2q9cxvQa9BZ4UOuXEv4wt0S96EVC.UoArsGRRLVh0dIPGW', NULL, '2025-11-23 22:19:38', '2025-11-23 22:19:38'),
(23, 'Maya', 'maya@gmail.com', 'student', NULL, '$2y$12$jQawmLHW939oYU34BfvE4eZ1e9kT3QOCXMBRWqhH4QWUjMfgf9/6S', NULL, '2025-11-23 22:21:30', '2025-11-23 22:21:30'),
(24, 'Leila', 'leila@gmail.com', 'student', NULL, '$2y$12$ctWcwEC4IF6A35W0GEP6juQl8pi6j7u9gTLZhpBZtG6J6lMq2dH0W', NULL, '2025-11-23 22:22:58', '2025-11-23 22:22:58'),
(25, 'Ethan', 'ethan@gmail.com', 'student', NULL, '$2y$12$TQwKXiY82PwisS4exrevYulgJQWL5xM3LbvuoBDN.ak.F9t3cSLye', NULL, '2025-11-23 22:23:51', '2025-11-23 22:23:51'),
(26, 'Kavitha', 'kavitha@gmail.com', 'student', NULL, '$2y$12$PwnJwqMalwd5S0nKCD0x1OIg31NoEixhfJ8u1ain4m7QGeNx9/qqO', NULL, '2025-11-23 22:25:23', '2025-11-23 22:25:23'),
(27, 'Kaitho', 'kaitho@gmail.com', 'lecturer', NULL, '$2y$12$BhbiUdGDUITM3aVUVx7MD.zrTkFs/S.rnk.LIsUPuajX0N0q2Xntu', NULL, '2025-11-23 22:26:49', '2025-11-23 22:26:49'),
(28, 'teststu', 'stu@gmail.com', 'student', NULL, '$2y$12$uA0w3JGuQXvGFXjr6r0THu2jJip9fjdOsBH8WEU0pXqoxearShN.6', NULL, '2025-12-17 08:36:18', '2025-12-17 08:36:18'),
(29, 'testLec', 'testlec@gmail.com', 'lecturer', NULL, '$2y$12$suD60IzYbnImNc2CIuKxS.yVIRtvtpSGPZpbI9hxDNMJjULjmA.y2', NULL, '2025-12-17 08:37:53', '2025-12-17 08:37:53');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendances`
--
ALTER TABLE `attendances`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_session_student` (`attendance_session_id`,`student_id`),
  ADD KEY `attendances_course_id_foreign` (`course_id`),
  ADD KEY `attendances_student_id_foreign` (`student_id`),
  ADD KEY `attendances_user_id_foreign` (`user_id`),
  ADD KEY `attendances_session_token_index` (`session_token`);

--
-- Indexes for table `attendance_sessions`
--
ALTER TABLE `attendance_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `attendance_sessions_course_id_foreign` (`course_id`),
  ADD KEY `attendance_sessions_created_by_foreign` (`created_by`),
  ADD KEY `attendance_sessions_token_index` (`token`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `courses_code_unique` (`code`),
  ADD KEY `courses_lecturer_id_foreign` (`lecturer_id`);

--
-- Indexes for table `course_requests`
--
ALTER TABLE `course_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_requests_course_id_foreign` (`course_id`);

--
-- Indexes for table `course_student`
--
ALTER TABLE `course_student`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `course_student_course_id_student_id_unique` (`course_id`,`student_id`),
  ADD KEY `course_student_student_id_foreign` (`student_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `lecturers`
--
ALTER TABLE `lecturers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `lecturers_lecturer_id_unique` (`lecturer_id`),
  ADD KEY `lecturers_user_id_foreign` (`user_id`);

--
-- Indexes for table `lecture_notes`
--
ALTER TABLE `lecture_notes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lecture_notes_course_id_foreign` (`course_id`),
  ADD KEY `lecture_notes_lecturer_id_foreign` (`lecturer_id`);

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
  ADD KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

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
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `students_student_id_unique` (`student_id`),
  ADD KEY `students_user_id_foreign` (`user_id`);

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
-- AUTO_INCREMENT for table `attendances`
--
ALTER TABLE `attendances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `attendance_sessions`
--
ALTER TABLE `attendance_sessions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `course_requests`
--
ALTER TABLE `course_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `course_student`
--
ALTER TABLE `course_student`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lecturers`
--
ALTER TABLE `lecturers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `lecture_notes`
--
ALTER TABLE `lecture_notes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendances`
--
ALTER TABLE `attendances`
  ADD CONSTRAINT `attendances_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendances_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendances_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `attendance_sessions`
--
ALTER TABLE `attendance_sessions`
  ADD CONSTRAINT `attendance_sessions_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_sessions_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `courses_lecturer_id_foreign` FOREIGN KEY (`lecturer_id`) REFERENCES `lecturers` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `course_requests`
--
ALTER TABLE `course_requests`
  ADD CONSTRAINT `course_requests_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `course_student`
--
ALTER TABLE `course_student`
  ADD CONSTRAINT `course_student_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `course_student_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `lecturers`
--
ALTER TABLE `lecturers`
  ADD CONSTRAINT `lecturers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `lecture_notes`
--
ALTER TABLE `lecture_notes`
  ADD CONSTRAINT `lecture_notes_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `lecture_notes_lecturer_id_foreign` FOREIGN KEY (`lecturer_id`) REFERENCES `lecturers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
