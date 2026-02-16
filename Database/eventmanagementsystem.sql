-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 15, 2025 at 08:46 AM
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
-- Database: `eventmanagementsystem`
--

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `target_audience` enum('all','students','organizers','participants') NOT NULL DEFAULT 'all',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `title`, `content`, `created_by`, `target_audience`, `created_at`, `updated_at`) VALUES
(6, 'Ceremony', 'Ceremony for cheer up', 2, 'all', '2025-09-13 01:20:04', '2025-09-13 01:20:04'),
(7, 'Final Year Ceremony', 'Attended everyone this ceremony', 1, 'all', '2025-09-13 05:54:22', '2025-09-13 05:54:22'),
(8, 'Defence Day', 'Be ready for defence day competition', 1, 'all', '2025-09-13 14:07:35', '2025-09-13 14:07:35'),
(9, 'danger', 'come down guys, quickly.', 9, 'all', '2025-09-14 06:23:45', '2025-09-14 06:23:45'),
(10, 'Mannan', 'Mannan Is coming in our next concert', 8, 'all', '2025-09-14 23:53:05', '2025-09-14 23:53:05'),
(12, 'Techathon', 'we are announce for winner of techathon', 1, 'all', '2025-09-14 23:58:17', '2025-09-14 23:58:17'),
(13, 'Show Skills', 'Are you ready', 2, 'all', '2025-09-15 01:05:59', '2025-09-15 01:05:59');

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `event_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `attended` tinyint(1) NOT NULL DEFAULT 0,
  `marked_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `event_id`, `student_id`, `attended`, `marked_at`, `created_at`, `updated_at`) VALUES
(2, 6, 2, 1, '2025-09-15 01:02:52', '2025-09-14 01:22:46', '2025-09-15 01:02:52'),
(4, 3, 2, 1, '2025-09-14 06:20:01', '2025-09-14 01:28:19', '2025-09-14 06:20:01'),
(9, 11, 4, 0, NULL, '2025-09-15 00:41:54', '2025-09-15 00:41:54'),
(10, 3, 4, 0, NULL, '2025-09-15 01:37:40', '2025-09-15 01:37:40');

-- --------------------------------------------------------

--
-- Table structure for table `certificates`
--

CREATE TABLE `certificates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `event_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `certificate_url` varchar(255) NOT NULL,
  `fee_paid` tinyint(1) NOT NULL DEFAULT 0,
  `issued_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `certificates`
--

INSERT INTO `certificates` (`id`, `event_id`, `student_id`, `certificate_url`, `fee_paid`, `issued_at`, `created_at`, `updated_at`) VALUES
(3, 3, 2, 'certificates/mmD330cbfkNwTl4iuVEwSwEbEJsrLrQZuPca9SpU.pdf', 1, '2025-09-15 01:03:30', '2025-09-14 06:20:51', '2025-09-15 01:03:30');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `subject`, `message`, `created_at`, `updated_at`) VALUES
(1, 'Waqas Munir', 'waqasmultan230@gmail.com', 'Complain', 'cgjj ufuttfu', '2025-09-14 00:30:39', '2025-09-14 00:30:39');

-- --------------------------------------------------------

--
-- Table structure for table `eventregistrations`
--

CREATE TABLE `eventregistrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `event_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `eventregistrations`
--

INSERT INTO `eventregistrations` (`id`, `event_id`, `student_id`, `status`, `created_at`, `updated_at`) VALUES
(30, 6, 2, 'approved', '2025-09-14 01:22:46', '2025-09-14 06:18:19'),
(32, 3, 2, 'pending', '2025-09-14 01:28:19', '2025-09-14 01:28:19'),
(37, 11, 4, 'pending', '2025-09-15 00:41:54', '2025-09-15 00:41:54'),
(38, 3, 4, 'pending', '2025-09-15 01:37:40', '2025-09-15 01:37:40');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `category` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `venue` varchar(100) NOT NULL,
  `organizer_id` bigint(20) UNSIGNED NOT NULL,
  `banner_image` varchar(255) DEFAULT NULL,
  `max_participants` int(11) DEFAULT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `title`, `description`, `category`, `date`, `time`, `venue`, `organizer_id`, `banner_image`, `max_participants`, `status`, `created_at`, `updated_at`) VALUES
(3, 'Ceremony', 'good', 'Cultural', '2025-09-17', '10:01:00', 'College', 2, 'uploads/events/mHU3sNw0rpa8wf8bORxlZIFA1RN5M9DMUnkdl7qe.jpg', 102, 'approved', '2025-09-12 03:59:52', '2025-09-15 01:07:55'),
(6, 'Competition', 'Competition is nessary for up moral', 'Technical', '2025-09-18', '10:01:00', 'College', 2, 'uploads/events/02PfYZaCERD7MBgmxovziLJCUZ2qsidU9wXjWavL.jpg', 10, 'approved', '2025-09-12 17:03:04', '2025-09-15 01:08:08'),
(9, 'HackVerse 2.0 – 24-Hour Hackathon', 'HackVerse 2.0 is back — bigger, bolder, and more innovative! This 24-hour coding marathon challenges students to build creative tech solutions to real-world problems. Work in teams, ideate, prototype, and present your project to industry experts. Exciting prizes, networking opportunities, and mentorship await! Open to all branches — whether you\'re a coder, designer, or innovator, this is your stage.', 'Technical', '2025-09-17', '13:52:00', 'Computer Science Block, Lab 3 & Online (Hybrid)', 9, 'uploads/events/2sjiCK6Sl7Ykv3iTeYRplDax0hVkbaxQXABrmAwV.jpg', 100, 'approved', '2025-09-14 03:53:03', '2025-09-14 06:31:09'),
(10, 'Moot', 'Up rising lawyers who practices the artificial in a court room', 'Workshop', '2025-09-04', '15:46:00', 'College Venue', 9, 'uploads/events/yUXXHW4gkTVgOaj9o7OwOHcuy9p5qS1LTr75M96X.jpg', 10, 'approved', '2025-09-14 04:47:10', '2025-09-14 04:47:40'),
(11, 'Independance Day', '14th August 1947', 'Cultural', '2025-09-19', '08:18:00', 'College Auditorium', 9, 'uploads/events/fjNTRI6YNaEIhMWz7jxjcFE1WwpdJ1mIUmTDHJvi.jpg', 100, 'approved', '2025-09-14 06:15:48', '2025-09-15 01:07:05'),
(12, 'Techathon', 'Participate with full moral.', 'Other', '2025-09-16', '12:01:00', 'College Deutorium', 2, 'uploads/events/ggFTDmvDk6p7cJDUeCXz5b0t7Ieg6ODcld1EEAJI.jpg', 30, 'approved', '2025-09-15 01:01:21', '2025-09-15 01:07:39');

-- --------------------------------------------------------

--
-- Table structure for table `event_seating`
--

CREATE TABLE `event_seating` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `event_id` bigint(20) UNSIGNED NOT NULL,
  `total_seats` int(11) NOT NULL,
  `seats_booked` int(11) NOT NULL DEFAULT 0,
  `waitlist_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `event_seating`
--

INSERT INTO `event_seating` (`id`, `event_id`, `total_seats`, `seats_booked`, `waitlist_enabled`, `created_at`, `updated_at`) VALUES
(1, 3, 102, 4, 1, '2025-09-12 08:04:05', '2025-09-12 17:03:49'),
(3, 6, 10, 2, 0, '2025-09-14 06:18:19', '2025-09-15 01:02:31');

-- --------------------------------------------------------

--
-- Table structure for table `event_share_log`
--

CREATE TABLE `event_share_log` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `event_id` bigint(20) UNSIGNED NOT NULL,
  `platform` varchar(50) NOT NULL,
  `share_message` text DEFAULT NULL,
  `shared_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `event_waitlist`
--

CREATE TABLE `event_waitlist` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `registration_id` bigint(20) UNSIGNED NOT NULL,
  `event_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'waiting',
  `waitlist_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `favourites`
--

CREATE TABLE `favourites` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `media_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `favourites`
--

INSERT INTO `favourites` (`id`, `user_id`, `media_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2025-09-13 07:33:55', '2025-09-13 07:33:55'),
(2, 1, 3, '2025-09-13 07:52:01', '2025-09-13 07:52:01'),
(3, 3, 2, '2025-09-13 08:04:42', '2025-09-13 08:04:42'),
(4, 3, 7, '2025-09-14 04:41:21', '2025-09-14 04:41:21');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `event_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `rating` int(11) NOT NULL,
  `comments` text DEFAULT NULL,
  `admin_reply` text DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `event_id`, `student_id`, `rating`, `comments`, `admin_reply`, `submitted_at`, `created_at`, `updated_at`) VALUES
(11, 6, 4, 5, 'Very Good competition', 'Thanks', '2025-09-13 19:32:35', '2025-09-13 14:32:35', '2025-09-15 01:05:19');

-- --------------------------------------------------------

--
-- Table structure for table `media_gallery`
--

CREATE TABLE `media_gallery` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `event_id` bigint(20) UNSIGNED NOT NULL,
  `file_type` varchar(255) NOT NULL,
  `file_url` varchar(255) NOT NULL,
  `uploaded_by` bigint(20) UNSIGNED NOT NULL,
  `caption` varchar(150) DEFAULT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `media_gallery`
--

INSERT INTO `media_gallery` (`id`, `event_id`, `file_type`, `file_url`, `uploaded_by`, `caption`, `uploaded_at`, `created_at`, `updated_at`) VALUES
(1, 3, 'image/jpeg', 'media_gallery/ChLCJBMXNCb8Aavmnuxn2mCvsiEzZjr3Q4TrCsP7.jpg', 1, 'Motivation Event', '2025-09-13 12:02:07', '2025-09-13 07:02:07', '2025-09-13 07:02:07'),
(2, 3, 'image/jpeg', 'media_gallery/r4MqGIEQ8muwl1mDq0vbUYRU5NVMGcoo1SaagIT1.jpg', 1, 'Concert', '2025-09-13 12:20:01', '2025-09-13 07:20:01', '2025-09-13 07:20:01'),
(5, 3, 'image/jpeg', 'media_gallery/WvfzAXB0a24HckU8N8jfJjfr4E35aDbbKhYCKazK.jpg', 2, 'Final meeting', '2025-09-13 13:17:41', '2025-09-13 08:17:41', '2025-09-13 08:17:41'),
(15, 3, 'image/jpeg', 'media_gallery/kGQDvicEoUtR1nptfYZL4T0k5stmAtQGVZw1N1TH.jpg', 8, 'Night Show', '2025-09-15 06:11:03', '2025-09-15 01:11:03', '2025-09-15 01:11:03'),
(16, 6, 'image/jpeg', 'media_gallery/M6Hk8scwzmTFpVCSf88RNAZ6RS4hoHcrYRQxt192.jpg', 1, 'Light House', '2025-09-15 06:43:36', '2025-09-15 01:43:36', '2025-09-15 01:43:36'),
(17, 9, 'image/jpeg', 'media_gallery/FEPXs6GZanK7j1hGZxJmJqWzH0rfkWcWK3fw4aRB.jpg', 1, 'Night', '2025-09-15 06:43:55', '2025-09-15 01:43:55', '2025-09-15 01:43:55'),
(18, 11, 'image/jpeg', 'media_gallery/RsizNuv1of4cv548QQoT79u4sRwabQ1VnrviXzS0.jpg', 1, 'Event Auditorium', '2025-09-15 06:44:12', '2025-09-15 01:44:12', '2025-09-15 01:44:12');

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
(1, '2025_09_10_114940_create__registers_table', 1),
(2, '2025_09_10_115622_add_role_to_registers_table', 1),
(3, '2025_09_11_094336_create_events_table', 1),
(4, '2025_09_11_095010_create_event_seating_table', 1),
(5, '2025_09_11_095157_create__eventregistrations_table', 1),
(6, '2025_09_11_095342_create_event_waitlist_table', 1),
(7, '2025_09_11_095501_create_attendance_table', 1),
(8, '2025_09_11_095705_create_feedback_table', 1),
(9, '2025_09_11_095804_create_certificates_table', 1),
(10, '2025_09_11_095845_create_media_gallery_table', 1),
(11, '2025_09_11_100122_create_calendar_sync_table', 1),
(12, '2025_09_11_100220_create_event_share_log_table', 1),
(13, '2025_09_11_100304_create_announcements_table', 1),
(14, '2025_09_11_100347_create_notifications_table', 1),
(15, '2025_09_11_170636_create_sessions_table', 2),
(16, '2025_09_13_002114_add_admin_reply_to_feedback_table', 3),
(17, '2025_09_13_122934_create_favourites_table', 4),
(18, '2025_09_14_045656_create_contacts_table', 5),
(20, '2025_09_14_062439_alter_marked_at_nullable_on_attendance_table', 6);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` enum('event','registration','system','announcement') NOT NULL DEFAULT 'system',
  `related_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `related_id`, `is_read`, `created_at`, `updated_at`) VALUES
(2, 4, 'Event', 'Today we are announced for a event', 'announcement', NULL, 0, '2025-09-13 00:40:02', '2025-09-13 00:40:02'),
(3, 5, 'Event', 'Today we are announced for a event', 'announcement', NULL, 0, '2025-09-13 00:40:02', '2025-09-13 00:40:02'),
(5, 4, 'Sport event', 'Today we announce for a sport event', 'announcement', NULL, 0, '2025-09-13 00:47:50', '2025-09-13 00:47:50'),
(6, 5, 'Sport event', 'Today we announce for a sport event', 'announcement', NULL, 0, '2025-09-13 00:47:50', '2025-09-13 00:47:50'),
(8, 4, 'Sports', 'Play with Full Courage', 'announcement', NULL, 0, '2025-09-13 01:11:19', '2025-09-13 01:11:19'),
(9, 5, 'Sports', 'Play with Full Courage', 'announcement', NULL, 0, '2025-09-13 01:11:19', '2025-09-13 01:11:19'),
(11, 4, 'Ceremony', 'Ceremony for cheer up', 'announcement', NULL, 0, '2025-09-13 01:20:05', '2025-09-13 01:20:05'),
(12, 5, 'Ceremony', 'Ceremony for cheer up', 'announcement', NULL, 0, '2025-09-13 01:20:05', '2025-09-13 01:20:05'),
(14, 4, 'Final Year Ceremony', 'Attended everyone this ceremony', 'announcement', NULL, 1, '2025-09-13 05:54:36', '2025-09-14 23:59:29'),
(15, 5, 'Final Year Ceremony', 'Attended everyone this ceremony', 'announcement', NULL, 0, '2025-09-13 05:54:36', '2025-09-13 05:54:36'),
(17, 4, 'Defence Day', 'Be ready for defence day competition', 'announcement', NULL, 1, '2025-09-13 14:07:56', '2025-09-14 23:51:43'),
(18, 5, 'Defence Day', 'Be ready for defence day competition', 'announcement', NULL, 0, '2025-09-13 14:07:56', '2025-09-13 14:07:56'),
(19, 1, 'danger', 'come down guys, quickly.', 'announcement', NULL, 0, '2025-09-14 06:23:45', '2025-09-14 06:23:45'),
(21, 4, 'danger', 'come down guys, quickly.', 'announcement', NULL, 1, '2025-09-14 06:23:45', '2025-09-14 23:51:39'),
(22, 5, 'danger', 'come down guys, quickly.', 'announcement', NULL, 0, '2025-09-14 06:23:46', '2025-09-14 06:23:46'),
(23, 10, 'danger', 'come down guys, quickly.', 'announcement', NULL, 0, '2025-09-14 06:23:46', '2025-09-14 06:23:46'),
(24, 13, 'danger', 'come down guys, quickly.', 'announcement', NULL, 0, '2025-09-14 06:23:46', '2025-09-14 06:23:46'),
(25, 14, 'danger', 'come down guys, quickly.', 'announcement', NULL, 0, '2025-09-14 06:23:46', '2025-09-14 06:23:46'),
(26, 4, 'Techathon', 'we are announce for winner of techathon', 'announcement', NULL, 0, '2025-09-14 23:58:37', '2025-09-14 23:58:37'),
(27, 5, 'Techathon', 'we are announce for winner of techathon', 'announcement', NULL, 0, '2025-09-14 23:58:37', '2025-09-14 23:58:37'),
(28, 10, 'Techathon', 'we are announce for winner of techathon', 'announcement', NULL, 0, '2025-09-14 23:58:37', '2025-09-14 23:58:37'),
(29, 13, 'Techathon', 'we are announce for winner of techathon', 'announcement', NULL, 0, '2025-09-14 23:58:37', '2025-09-14 23:58:37'),
(30, 14, 'Techathon', 'we are announce for winner of techathon', 'announcement', NULL, 0, '2025-09-14 23:58:37', '2025-09-14 23:58:37'),
(31, 4, 'Show Skills', 'Are you ready', 'announcement', NULL, 0, '2025-09-15 01:05:59', '2025-09-15 01:05:59'),
(32, 5, 'Show Skills', 'Are you ready', 'announcement', NULL, 0, '2025-09-15 01:05:59', '2025-09-15 01:05:59'),
(33, 10, 'Show Skills', 'Are you ready', 'announcement', NULL, 0, '2025-09-15 01:05:59', '2025-09-15 01:05:59'),
(34, 13, 'Show Skills', 'Are you ready', 'announcement', NULL, 0, '2025-09-15 01:05:59', '2025-09-15 01:05:59'),
(35, 14, 'Show Skills', 'Are you ready', 'announcement', NULL, 0, '2025-09-15 01:05:59', '2025-09-15 01:05:59'),
(36, 8, 'Hello', 'Hi everyone', 'announcement', NULL, 0, '2025-09-15 01:23:06', '2025-09-15 01:23:06'),
(37, 5, 'Hello', 'Hi everyone', 'announcement', NULL, 0, '2025-09-15 01:23:06', '2025-09-15 01:23:06'),
(38, 14, 'Hello', 'Hi everyone', 'announcement', NULL, 0, '2025-09-15 01:23:06', '2025-09-15 01:23:06'),
(39, 2, 'Hello', 'Hi everyone', 'announcement', NULL, 0, '2025-09-15 01:23:06', '2025-09-15 01:23:06'),
(40, 9, 'Hello', 'Hi everyone', 'announcement', NULL, 0, '2025-09-15 01:23:06', '2025-09-15 01:23:06'),
(41, 4, 'Hello', 'Hi everyone', 'announcement', NULL, 0, '2025-09-15 01:23:06', '2025-09-15 01:23:06'),
(42, 10, 'Hello', 'Hi everyone', 'announcement', NULL, 0, '2025-09-15 01:23:06', '2025-09-15 01:23:06'),
(43, 13, 'Hello', 'Hi everyone', 'announcement', NULL, 0, '2025-09-15 01:23:06', '2025-09-15 01:23:06'),
(44, 1, 'Hello', 'Hi everyone', 'announcement', NULL, 0, '2025-09-15 01:23:06', '2025-09-15 01:23:06'),
(45, 6, 'Hello', 'Hi everyone', 'announcement', NULL, 0, '2025-09-15 01:23:06', '2025-09-15 01:23:06'),
(46, 8, 'hi', 'hi everyone', 'announcement', NULL, 0, '2025-09-15 01:24:09', '2025-09-15 01:24:09'),
(47, 5, 'hi', 'hi everyone', 'announcement', NULL, 0, '2025-09-15 01:24:09', '2025-09-15 01:24:09'),
(48, 14, 'hi', 'hi everyone', 'announcement', NULL, 0, '2025-09-15 01:24:09', '2025-09-15 01:24:09'),
(49, 2, 'hi', 'hi everyone', 'announcement', NULL, 0, '2025-09-15 01:24:09', '2025-09-15 01:24:09'),
(50, 9, 'hi', 'hi everyone', 'announcement', NULL, 0, '2025-09-15 01:24:09', '2025-09-15 01:24:09'),
(51, 4, 'hi', 'hi everyone', 'announcement', NULL, 0, '2025-09-15 01:24:09', '2025-09-15 01:24:09'),
(52, 10, 'hi', 'hi everyone', 'announcement', NULL, 0, '2025-09-15 01:24:09', '2025-09-15 01:24:09'),
(53, 13, 'hi', 'hi everyone', 'announcement', NULL, 0, '2025-09-15 01:24:09', '2025-09-15 01:24:09'),
(54, 1, 'hi', 'hi everyone', 'announcement', NULL, 0, '2025-09-15 01:24:09', '2025-09-15 01:24:09'),
(55, 6, 'hi', 'hi everyone', 'announcement', NULL, 0, '2025-09-15 01:24:09', '2025-09-15 01:24:09');

-- --------------------------------------------------------

--
-- Table structure for table `registers`
--

CREATE TABLE `registers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL COMMENT 'Full name of the user',
  `email` varchar(255) NOT NULL COMMENT 'Unique email address',
  `department` varchar(255) NOT NULL COMMENT 'Department name',
  `enrollment_id` varchar(255) NOT NULL COMMENT 'Unique enrollment ID',
  `password` varchar(255) NOT NULL COMMENT 'Hashed password',
  `role` enum('participant','organizer','admin') NOT NULL DEFAULT 'participant',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `registers`
--

INSERT INTO `registers` (`id`, `name`, `email`, `department`, `enrollment_id`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Waqas Munir', 'waqasmultan230@gmail.com', 'Admin', '152', '$2y$12$FS7O6TcfMqRvInyQxKnpde7O4P0ih46/WvkpuW1Td/KrSa0W3sZd6', 'admin', '2025-09-11 12:09:36', '2025-09-12 16:06:04'),
(2, 'Mudassir Ali', 'mudassir@gmail.com', 'CS', '156', '$2y$12$StztaI7YOSu8ZH/R8.HJzOMV0Xn/mF74bg2Ded5ixt3vQRhgoqre.', 'organizer', '2025-09-11 12:13:59', '2025-09-15 01:00:03'),
(4, 'owais', 'owais@gmail.com', 'CS', '288', '$2y$12$3bRwKRVjM6LTOO8zjysNWuXEpYL3B3Nw0rLzHSkfZY.d6wS7lLU2a', 'participant', '2025-09-12 08:33:55', '2025-09-12 08:33:55'),
(5, 'Ahmad Khan', 'ahmad@gmail.com', 'SE', '33333', '$2y$12$E4ICxWDx/y9XBOfdVtAGJOGvgo1xqBjsj07pvk5PJo7p2.5hndx7q', 'participant', '2025-09-12 15:30:20', '2025-09-12 15:30:20'),
(6, 'Zubair Ali', 'zubair@gmail.com', 'IT', '8678', '$2y$12$AIaS8VenqWAVyJeG6kIuzupWZg4I6Gox0btQij8PJAuxrxgqn//UO', 'organizer', '2025-09-12 15:42:16', '2025-09-12 15:42:16'),
(8, 'Admin', 'admin@gmail.com', 'CS', '1001', '$2y$12$S07jmBh4xkqk8rBL6rXjc.9MQBlBT98AbJn1aOeFwhSURMkQ/Ra4a', 'admin', '2025-09-14 03:22:36', '2025-09-15 01:12:21'),
(9, 'Organizer', 'organizer@gmail', 'IT', '1006666', '$2y$12$5Rkv1BXSp1GoULRzvaqR2O5rA/DR9V5YwcYgId5kbYX05GKRm30Qy', 'organizer', '2025-09-14 03:23:19', '2025-09-14 06:25:29'),
(10, 'Participant', 'participant@gmail.com', 'SE', '10021', '$2y$12$4VJHNw/ymMovf6XFXyTscOtu519LWzaVzuYJxCTACiI0MN/HBiCZy', 'participant', '2025-09-14 03:23:56', '2025-09-14 03:23:56'),
(13, 'userlast', 'user@gmail.com', 'CS', '1000111', '$2y$12$tjAYVb/zDvpC2JNN/aFgU.Lj.4aeR52RmSrYg61pZVj7i.Yk0KzGm', 'participant', '2025-09-14 03:38:21', '2025-09-14 03:38:21'),
(14, 'Ali', 'ali1@gmail.com', 'IT', '1100', '$2y$12$cfPY5f.YdNe3CRttL6yMo.OdD.b7RbfUWD082K.OzE7ikKDInFg7u', 'participant', '2025-09-14 05:34:35', '2025-09-14 05:34:35');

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
('Fl3gchnRJYfw5rVNCTJeK4Zfo5SWjcQX5M2mE5e7', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTo2OntzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czoyMToiaHR0cDovLzEyNy4wLjAuMTo4MDAwIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo2OiJfdG9rZW4iO3M6NDA6IlZtS1c4SmxJWXRsQjNzNGc3bUJuZEs4N213bWpObVZzVEpMR2VtT1ciO3M6MTA6IkxvZ2dlZFVzZXIiO2k6MTtzOjg6IlVzZXJSb2xlIjtzOjU6ImFkbWluIjtzOjg6IlVzZXJOYW1lIjtzOjExOiJXYXFhcyBNdW5pciI7fQ==', 1757918692);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `announcements_created_by_foreign` (`created_by`);

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `attendance_event_id_student_id_unique` (`event_id`,`student_id`),
  ADD KEY `attendance_student_id_foreign` (`student_id`);

--
-- Indexes for table `certificates`
--
ALTER TABLE `certificates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `certificates_event_id_student_id_unique` (`event_id`,`student_id`),
  ADD KEY `certificates_student_id_foreign` (`student_id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `eventregistrations`
--
ALTER TABLE `eventregistrations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `eventregistrations_event_id_student_id_unique` (`event_id`,`student_id`),
  ADD KEY `eventregistrations_student_id_foreign` (`student_id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `events_organizer_id_foreign` (`organizer_id`);

--
-- Indexes for table `event_seating`
--
ALTER TABLE `event_seating`
  ADD PRIMARY KEY (`id`),
  ADD KEY `event_seating_event_id_foreign` (`event_id`);

--
-- Indexes for table `event_share_log`
--
ALTER TABLE `event_share_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `event_share_log_user_id_foreign` (`user_id`),
  ADD KEY `event_share_log_event_id_foreign` (`event_id`);

--
-- Indexes for table `event_waitlist`
--
ALTER TABLE `event_waitlist`
  ADD PRIMARY KEY (`id`),
  ADD KEY `event_waitlist_registration_id_foreign` (`registration_id`),
  ADD KEY `event_waitlist_event_id_foreign` (`event_id`),
  ADD KEY `event_waitlist_student_id_foreign` (`student_id`);

--
-- Indexes for table `favourites`
--
ALTER TABLE `favourites`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `feedback_event_id_student_id_unique` (`event_id`,`student_id`),
  ADD KEY `feedback_student_id_foreign` (`student_id`);

--
-- Indexes for table `media_gallery`
--
ALTER TABLE `media_gallery`
  ADD PRIMARY KEY (`id`),
  ADD KEY `media_gallery_event_id_foreign` (`event_id`),
  ADD KEY `media_gallery_uploaded_by_foreign` (`uploaded_by`);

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
  ADD KEY `notifications_user_id_foreign` (`user_id`);

--
-- Indexes for table `registers`
--
ALTER TABLE `registers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `registers_email_unique` (`email`),
  ADD UNIQUE KEY `registers_enrollment_id_unique` (`enrollment_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `certificates`
--
ALTER TABLE `certificates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `eventregistrations`
--
ALTER TABLE `eventregistrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `event_seating`
--
ALTER TABLE `event_seating`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `event_share_log`
--
ALTER TABLE `event_share_log`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `event_waitlist`
--
ALTER TABLE `event_waitlist`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `favourites`
--
ALTER TABLE `favourites`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `media_gallery`
--
ALTER TABLE `media_gallery`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `registers`
--
ALTER TABLE `registers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `announcements`
--
ALTER TABLE `announcements`
  ADD CONSTRAINT `announcements_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `registers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `registers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `certificates`
--
ALTER TABLE `certificates`
  ADD CONSTRAINT `certificates_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `certificates_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `registers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `eventregistrations`
--
ALTER TABLE `eventregistrations`
  ADD CONSTRAINT `eventregistrations_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `eventregistrations_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `registers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `events_organizer_id_foreign` FOREIGN KEY (`organizer_id`) REFERENCES `registers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `event_seating`
--
ALTER TABLE `event_seating`
  ADD CONSTRAINT `event_seating_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `event_share_log`
--
ALTER TABLE `event_share_log`
  ADD CONSTRAINT `event_share_log_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `event_share_log_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `registers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `event_waitlist`
--
ALTER TABLE `event_waitlist`
  ADD CONSTRAINT `event_waitlist_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `event_waitlist_registration_id_foreign` FOREIGN KEY (`registration_id`) REFERENCES `eventregistrations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `event_waitlist_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `registers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `feedback_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `registers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `media_gallery`
--
ALTER TABLE `media_gallery`
  ADD CONSTRAINT `media_gallery_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `media_gallery_uploaded_by_foreign` FOREIGN KEY (`uploaded_by`) REFERENCES `registers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `registers` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
