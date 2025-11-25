-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 25, 2025 at 05:33 PM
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
-- Database: `gendersmart_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `activities`
--

CREATE TABLE `activities` (
  `id` int(11) NOT NULL,
  `faculty_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `file_path` varchar(500) DEFAULT NULL,
  `file_type` enum('pdf','doc','docx','jpg','jpeg','png') DEFAULT NULL,
  `file_size` int(11) DEFAULT NULL,
  `activity_type` enum('assignment','quiz','project','presentation') NOT NULL,
  `deadline` datetime NOT NULL,
  `points` int(11) NOT NULL,
  `close_after_deadline` tinyint(1) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admin_activity_log`
--

CREATE TABLE `admin_activity_log` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `action` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_activity_log`
--

INSERT INTO `admin_activity_log` (`id`, `admin_id`, `action`, `description`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 1, 'admin_registered', 'New admin account created: mamEsme', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-04 06:40:45'),
(2, 1, 'add_faculty', 'Added faculty account: Zoe Antique (BSIT01)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-04 08:00:17'),
(3, 1, 'add_faculty', 'Added faculty account: Zoe Antique (BSIT01)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-05 00:49:20'),
(4, 1, 'add_faculty', 'Added faculty account: Zoe Antique (BSIT01)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-05 07:20:34'),
(5, 1, 'add_faculty', 'Added faculty account: Zoe Antique (BSIT01)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-05 13:05:58'),
(6, 1, 'add_faculty', 'Added faculty account: Zoe Antique (BSIT01)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-05 15:19:28'),
(7, 1, 'add_faculty', 'Added faculty account: Zoe Antique (BSIT01)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-06 04:13:12'),
(8, 1, 'add_faculty', 'Added faculty account: Zoe Antique (BSIT01)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-06 04:14:10'),
(9, 1, 'add_faculty', 'Added faculty account: Zoe Antique (BSIT01)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-08 10:35:00'),
(10, 1, 'add_faculty', 'Added faculty account: Zoe Antique (bertr)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-12 15:36:18'),
(11, 1, 'add_faculty', 'Added faculty account: Zoe Antique (BSIT01)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-12 15:43:59'),
(12, 1, 'add_faculty', 'Added faculty account: Zoe Antique (BSIT01)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-12 15:45:58'),
(13, 1, 'add_faculty', 'Added faculty account: Zoe Antique (BSIT01)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-12 15:55:20'),
(14, 1, 'add_faculty', 'Added faculty account: Zoe Antique (BSIT01)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-16 06:08:05'),
(15, 5, 'admin_registered', 'New admin account created: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-24 21:50:17'),
(16, 5, 'add_faculty', 'Added faculty account: John Doe (BSIT02) - Email failed to send', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-24 22:53:58'),
(17, 5, 'add_faculty', 'Added faculty account: John Smith (BSIT07) - Email config not found', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-25 00:02:48'),
(18, 5, 'add_faculty', 'Added faculty account: John Smith (BSIT09) - Email config not found', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-25 00:03:30'),
(19, 5, 'add_faculty', 'Added faculty account: John Smith (BSIT09) - Email config not found', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-25 00:04:19'),
(20, 5, 'add_faculty', 'Added faculty account: John Smith (BSIT09) - Email config not found', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-25 00:08:08'),
(21, 5, 'add_faculty', 'Added faculty account: John Smith (BSIT09) - Email config not found', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-25 00:08:22'),
(22, 5, 'add_faculty', 'Added faculty account: John Smith (BSIT09) - Email config not found', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-25 00:17:39'),
(23, 5, 'add_faculty', 'Added faculty account: John Smith (BSIT09) - Email config not found', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-25 00:22:07'),
(24, 5, 'add_faculty', 'Added faculty account: John Smith (BSIT09) - Email sent successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-25 00:23:57'),
(25, 5, 'add_faculty', 'Added faculty account: Derek Trial (BSIT07) - Email sent successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-25 12:46:26');

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `role` enum('super_admin','admin','moderator') DEFAULT 'admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_active` tinyint(1) DEFAULT 1,
  `last_login` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_users`
--

INSERT INTO `admin_users` (`id`, `username`, `password`, `full_name`, `email`, `role`, `created_at`, `updated_at`, `is_active`, `last_login`) VALUES
(1, 'mamEsme', '$2y$10$ODeS2Fo4rBWFxrsk4a5Gtes2oZd3clJc9.URlFY/8.d1yhCX6cG36', 'Esmeralda Elizabeth Bravo', 'delatorrederek917@gmail.com', 'admin', '2025-11-04 06:40:45', '2025-11-16 06:06:31', 1, '2025-11-16 06:06:31'),
(5, 'admin', '$2y$10$SggoTfJDA/CHoihc/flm5eKTvJtj3YHqIrFNMssGLU88n8rUZmoiq', 'Admin', 'tomgayas26@gmail.com', 'admin', '2025-11-24 21:50:17', '2025-11-25 12:44:59', 1, '2025-11-25 12:44:59');

-- --------------------------------------------------------

--
-- Table structure for table `faculty_accounts`
--

CREATE TABLE `faculty_accounts` (
  `id` int(11) NOT NULL,
  `faculty_id` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `course` varchar(200) NOT NULL,
  `year_level` varchar(50) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `last_login` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faculty_accounts`
--

INSERT INTO `faculty_accounts` (`id`, `faculty_id`, `password`, `full_name`, `email`, `course`, `year_level`, `is_active`, `created_by`, `created_at`, `updated_at`, `last_login`) VALUES
(13, 'BSIT01', '$2y$10$v5z9VLh9xGjJA4Ckrefz5.iEets3lhOgIAhE6ar8YBxmwmQaTpx2G', 'Zoe Antique', 'zoeantique15@gmail.com', 'Bachelor of Science in Computer Science (BSCS)', '4th Year', 1, 1, '2025-11-16 06:08:05', '2025-11-16 06:08:05', NULL),
(27, 'BSIT09', '$2y$10$qghM9kjNORvStBygzr8zmOB1McBTP0fcoe0uvUTxODKmVnMOueqMK', 'John Smith', 'tomgayas26@gmail.com', 'Bachelor of Science in Fisheries and Aquatic Sciences (BSFAS)', '1st Year', 1, 5, '2025-11-25 00:23:52', '2025-11-25 16:29:12', '2025-11-25 16:29:12'),
(28, 'BSIT07', '$2y$10$uRkG7T3xZWj9cBs0T6Tsr.crzyueREy8k4OMuwsjZ5NV049CltdHy', 'Derek Trial', 'rderekdelatorre05@gmail.com', 'Bachelor of Science in Fisheries and Aquatic Sciences (BSFAS)', '1st Year', 1, 5, '2025-11-25 12:46:22', '2025-11-25 12:51:04', '2025-11-25 12:51:04');

-- --------------------------------------------------------

--
-- Table structure for table `modules`
--

CREATE TABLE `modules` (
  `id` int(11) NOT NULL,
  `faculty_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_type` enum('pdf','doc','docx','jpg','jpeg','png') NOT NULL,
  `file_size` int(11) NOT NULL,
  `module_type` enum('lesson','assignment','reference') NOT NULL,
  `quiz_questions` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `student_id` varchar(20) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `gender` varchar(20) NOT NULL,
  `course` varchar(100) NOT NULL,
  `year_level` varchar(20) NOT NULL,
  `status` enum('pending','accepted','rejected') DEFAULT 'pending',
  `faculty_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `accepted_at` timestamp NULL DEFAULT NULL,
  `rejected_at` timestamp NULL DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `student_id`, `full_name`, `password`, `gender`, `course`, `year_level`, `status`, `faculty_id`, `created_at`, `updated_at`, `accepted_at`, `rejected_at`, `rejection_reason`) VALUES
(12, '2024-0001', 'John Doe', '$2y$10$ODeS2Fo4rBWFxrsk4a5Gtes2oZd3clJc9.URlFY/8.d1yhCX6cG36', 'Male', 'Bachelor of Science in Computer Science (BSCS)', '4th Year', 'accepted', 13, '2025-11-24 21:46:23', '2025-11-24 21:46:23', NULL, NULL, NULL),
(13, '2024002', 'John Smith', '$2y$10$IAF0YvvK2nx1b6DVZfw8hOZw68C0LOL0sWd4xI8CdQtJ1ABhA7.5S', 'Male', 'Bachelor of Science in Business Administration (BSBA)', '4th Year', 'pending', 13, '2025-11-24 22:06:20', '2025-11-24 22:06:20', NULL, NULL, NULL),
(14, '2024-0003', 'Test Student 1', '$2y$10$ODeS2Fo4rBWFxrsk4a5Gtes2oZd3clJc9.URlFY/8.d1yhCX6cG36', 'Male', 'Bachelor of Science in Fisheries and Aquatic Sciences (BSFAS)', '1st Year', 'accepted', 27, '2025-11-25 05:36:30', '2025-11-25 05:38:39', '2025-11-25 05:38:39', NULL, NULL),
(15, '2024-0004', 'Test Student 2', '$2y$10$ODeS2Fo4rBWFxrsk4a5Gtes2oZd3clJc9.URlFY/8.d1yhCX6cG36', 'Female', 'Bachelor of Science in Fisheries and Aquatic Sciences (BSFAS)', '1st Year', 'accepted', 27, '2025-11-25 05:36:30', '2025-11-25 05:41:40', '2025-11-25 05:41:40', NULL, NULL),
(17, '2024-005', 'John Trial', '$2y$10$RrFAyaK60EfkFOAaGXiyLO0xBFKbMTCpibEptuWkUxLTm2teVhNsK', 'Male', 'Bachelor of Science in Fisheries and Aquatic Sciences (BSFAS)', '1st Year', 'accepted', 27, '2025-11-25 05:43:50', '2025-11-25 05:51:32', '2025-11-25 05:51:32', NULL, NULL),
(18, '2024-006', 'Trial Trial', '$2y$10$3Q8IubLKVLwSeDRZ74XDZOvRgKAqIAy4sLuLKTFadP1fBbBRi1jRG', 'Male', 'Bachelor of Science in Fisheries and Aquatic Sciences (BSFAS)', '1st Year', 'accepted', 27, '2025-11-25 06:12:16', '2025-11-25 06:12:54', '2025-11-25 06:12:54', NULL, NULL),
(19, '2024-009', 'Test User', '$2y$10$yA9mLgW69GMHN2WFtUOOA.eDwyPSnvifCVpzB1STluyRGQkcQQaru', 'Male', 'Bachelor of Science in Fisheries and Aquatic Sciences (BSFAS)', '1st Year', 'accepted', 28, '2025-11-25 12:48:36', '2025-11-25 12:49:34', '2025-11-25 12:49:34', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `student_activity_log`
--

CREATE TABLE `student_activity_log` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `action` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_activity_log`
--

INSERT INTO `student_activity_log` (`id`, `student_id`, `action`, `description`, `ip_address`, `user_agent`, `created_at`) VALUES
(15, 14, 'accepted', 'Student accepted by faculty', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-25 05:38:39'),
(16, 15, 'accepted', 'Student accepted by faculty', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-25 05:41:40'),
(17, 17, 'accepted', 'Student accepted by faculty', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-25 05:51:32'),
(18, 17, 'login', 'Student logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-25 05:51:49'),
(19, 17, 'login', 'Student logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-25 05:51:49'),
(20, 18, 'accepted', 'Student accepted by faculty', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-25 06:12:54'),
(21, 18, 'login', 'Student logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-25 06:13:24'),
(22, 18, 'login', 'Student logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-25 06:13:24'),
(23, 18, 'login', 'Student logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-25 09:16:56'),
(24, 19, 'accepted', 'Student accepted by faculty', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-25 12:49:34'),
(25, 19, 'login', 'Student logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-25 12:50:02'),
(26, 19, 'login', 'Student logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-25 12:50:02'),
(27, 19, 'login', 'Student logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-25 12:52:53'),
(28, 19, 'login', 'Student logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-25 12:52:53'),
(29, 19, 'login', 'Student logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-25 12:55:23'),
(30, 19, 'login', 'Student logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-25 12:55:23'),
(31, 19, 'login', 'Student logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-25 15:53:55'),
(32, 19, 'login', 'Student logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-25 15:53:55'),
(33, 19, 'login', 'Student logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-25 15:55:18'),
(34, 19, 'login', 'Student logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-25 15:55:18'),
(35, 19, 'login', 'Student logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-25 16:22:59'),
(36, 19, 'login', 'Student logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', '2025-11-25 16:22:59');

-- --------------------------------------------------------

--
-- Table structure for table `student_activity_submissions`
--

CREATE TABLE `student_activity_submissions` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `activity_id` int(11) NOT NULL,
  `submission_file` varchar(500) DEFAULT NULL,
  `submission_text` text DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `grade` decimal(5,2) DEFAULT NULL,
  `feedback` text DEFAULT NULL,
  `is_late` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `student_game_scores`
--

CREATE TABLE `student_game_scores` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `game_type` varchar(50) DEFAULT 'gender_quiz',
  `score` int(11) NOT NULL,
  `max_score` int(11) NOT NULL,
  `percentage` decimal(5,2) NOT NULL,
  `played_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `total_points` int(11) DEFAULT 0,
  `games_played` int(11) DEFAULT 0,
  `high_score` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `student_game_sessions`
--

CREATE TABLE `student_game_sessions` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `game_type` enum('4_pics_gender','gender_quiz','memory_match') NOT NULL,
  `score` int(11) NOT NULL,
  `level_reached` int(11) NOT NULL,
  `time_spent` int(11) NOT NULL,
  `hints_used` int(11) DEFAULT 0,
  `completed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_game_sessions`
--

INSERT INTO `student_game_sessions` (`id`, `student_id`, `game_type`, `score`, `level_reached`, `time_spent`, `hints_used`, `completed_at`) VALUES
(1, 19, '4_pics_gender', 2, 3, 1740, 0, '2025-11-25 13:47:49'),
(2, 19, 'memory_match', 140, 1, 66, 0, '2025-11-25 15:02:30'),
(3, 19, 'memory_match', 130, 1, 66, 0, '2025-11-25 15:06:35'),
(4, 19, 'memory_match', 126, 1, 66, 0, '2025-11-25 15:14:00'),
(5, 19, 'gender_quiz', 19, 1, 180, 0, '2025-11-25 15:39:21'),
(6, 19, 'memory_match', 124, 1, 65, 0, '2025-11-25 16:23:54');

-- --------------------------------------------------------

--
-- Table structure for table `student_game_stats`
--

CREATE TABLE `student_game_stats` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `game_type` enum('4_pics_gender','gender_quiz','memory_match') NOT NULL,
  `total_points` int(11) DEFAULT 0,
  `games_played` int(11) DEFAULT 0,
  `high_score` int(11) DEFAULT 0,
  `average_score` decimal(5,2) DEFAULT 0.00,
  `total_time_played` int(11) DEFAULT 0,
  `last_played` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_game_stats`
--

INSERT INTO `student_game_stats` (`id`, `student_id`, `game_type`, `total_points`, `games_played`, `high_score`, `average_score`, `total_time_played`, `last_played`, `created_at`, `updated_at`) VALUES
(1, 19, 'memory_match', 520, 4, 140, 130.00, 263, '2025-11-25 16:23:54', '2025-11-25 15:14:00', '2025-11-25 16:23:54'),
(2, 19, 'gender_quiz', 19, 1, 19, 19.00, 180, '2025-11-25 15:39:21', '2025-11-25 15:39:21', '2025-11-25 15:39:21');

-- --------------------------------------------------------

--
-- Table structure for table `student_module_access`
--

CREATE TABLE `student_module_access` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL,
  `accessed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `completion_status` enum('not_started','in_progress','completed') DEFAULT 'not_started',
  `quiz_score` decimal(5,2) DEFAULT NULL,
  `quiz_attempts` int(11) DEFAULT 0,
  `last_accessed` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_module_access`
--

INSERT INTO `student_module_access` (`id`, `student_id`, `module_id`, `accessed_at`, `completion_status`, `quiz_score`, `quiz_attempts`, `last_accessed`) VALUES
(0, 18, 1, '2025-11-25 06:45:54', 'completed', 20.00, 1, '2025-11-25 06:45:54'),
(0, 19, 1, '2025-11-25 12:50:28', 'completed', 20.00, 1, '2025-11-25 12:50:28');

-- --------------------------------------------------------

--
-- Table structure for table `webinars`
--

CREATE TABLE `webinars` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `speaker_name` varchar(100) NOT NULL,
  `speaker_title` varchar(100) DEFAULT NULL,
  `speaker_avatar` varchar(255) DEFAULT NULL,
  `webinar_date` datetime NOT NULL,
  `duration` int(11) NOT NULL,
  `category` enum('upcoming','recorded','popular') DEFAULT 'upcoming',
  `webinar_link` varchar(500) DEFAULT NULL,
  `google_form_link` varchar(500) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `webinars`
--

INSERT INTO `webinars` (`id`, `title`, `description`, `speaker_name`, `speaker_title`, `speaker_avatar`, `webinar_date`, `duration`, `category`, `webinar_link`, `google_form_link`, `image_url`, `is_active`, `created_by`, `created_at`, `updated_at`) VALUES
(2, 'ewrwer', 'trter', 'rtert', 'rtert', NULL, '2025-11-22 23:55:00', 4, 'upcoming', 'https://www.youtube.com/watch?v=rbnpG5MfGlM&list=RDrbnpG5MfGlM&start_radio=1', 'https://forms.google.com/test', NULL, 1, 1, '2025-11-12 15:55:42', '2025-11-12 15:55:42');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activities`
--
ALTER TABLE `activities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `faculty_id` (`faculty_id`);

--
-- Indexes for table `admin_activity_log`
--
ALTER TABLE `admin_activity_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `faculty_accounts`
--
ALTER TABLE `faculty_accounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `faculty_id` (`faculty_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `modules`
--
ALTER TABLE `modules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `faculty_id` (`faculty_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`),
  ADD KEY `faculty_id` (`faculty_id`);

--
-- Indexes for table `student_activity_log`
--
ALTER TABLE `student_activity_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `student_activity_submissions`
--
ALTER TABLE `student_activity_submissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_student_activity` (`student_id`,`activity_id`),
  ADD KEY `activity_id` (`activity_id`);

--
-- Indexes for table `student_game_scores`
--
ALTER TABLE `student_game_scores`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_student_game` (`student_id`,`game_type`),
  ADD KEY `idx_total_points` (`total_points`);

--
-- Indexes for table `student_game_sessions`
--
ALTER TABLE `student_game_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_student_game` (`student_id`,`game_type`),
  ADD KEY `idx_completed_at` (`completed_at`);

--
-- Indexes for table `student_game_stats`
--
ALTER TABLE `student_game_stats`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_student_game` (`student_id`,`game_type`),
  ADD KEY `idx_game_points` (`game_type`,`total_points`);

--
-- Indexes for table `webinars`
--
ALTER TABLE `webinars`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activities`
--
ALTER TABLE `activities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `admin_activity_log`
--
ALTER TABLE `admin_activity_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `faculty_accounts`
--
ALTER TABLE `faculty_accounts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `modules`
--
ALTER TABLE `modules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `student_activity_log`
--
ALTER TABLE `student_activity_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `student_activity_submissions`
--
ALTER TABLE `student_activity_submissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `student_game_scores`
--
ALTER TABLE `student_game_scores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `student_game_sessions`
--
ALTER TABLE `student_game_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `student_game_stats`
--
ALTER TABLE `student_game_stats`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `webinars`
--
ALTER TABLE `webinars`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activities`
--
ALTER TABLE `activities`
  ADD CONSTRAINT `activities_ibfk_1` FOREIGN KEY (`faculty_id`) REFERENCES `faculty_accounts` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `admin_activity_log`
--
ALTER TABLE `admin_activity_log`
  ADD CONSTRAINT `admin_activity_log_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admin_users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `faculty_accounts`
--
ALTER TABLE `faculty_accounts`
  ADD CONSTRAINT `faculty_accounts_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `admin_users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `modules`
--
ALTER TABLE `modules`
  ADD CONSTRAINT `modules_ibfk_1` FOREIGN KEY (`faculty_id`) REFERENCES `faculty_accounts` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_ibfk_1` FOREIGN KEY (`faculty_id`) REFERENCES `faculty_accounts` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `student_activity_log`
--
ALTER TABLE `student_activity_log`
  ADD CONSTRAINT `student_activity_log_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `student_activity_submissions`
--
ALTER TABLE `student_activity_submissions`
  ADD CONSTRAINT `student_activity_submissions_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_activity_submissions_ibfk_2` FOREIGN KEY (`activity_id`) REFERENCES `activities` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `student_game_scores`
--
ALTER TABLE `student_game_scores`
  ADD CONSTRAINT `student_game_scores_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `student_game_sessions`
--
ALTER TABLE `student_game_sessions`
  ADD CONSTRAINT `student_game_sessions_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `student_game_stats`
--
ALTER TABLE `student_game_stats`
  ADD CONSTRAINT `student_game_stats_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `webinars`
--
ALTER TABLE `webinars`
  ADD CONSTRAINT `webinars_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `admin_users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
