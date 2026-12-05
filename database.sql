-- Elite Scholars Complete Database Structure & Sample Seed Data
-- Compatible with MySQL 5.7+ / MariaDB 10.4+ (XAMPP & InfinityFree phpMyAdmin)
-- NOTE: Select your target database first in phpMyAdmin before importing.

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET NAMES utf8mb4 */;

-- --------------------------------------------------------
-- 1. Table: `feedbacks` (Contact Us & Feedback Submissions)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `feedbacks` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `subject` varchar(50) NOT NULL,
  `message` text NOT NULL,
  `rating` int(11) DEFAULT NULL,
  `department` varchar(50) DEFAULT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Pending',
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- 2. Table: `admissions` (Online Admission Applications)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `admissions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `application_no` varchar(30) NOT NULL,
  `student_name` varchar(120) NOT NULL,
  `father_name` varchar(120) NOT NULL,
  `dob` date NOT NULL,
  `gender` varchar(20) NOT NULL,
  `grade_applying` varchar(50) NOT NULL,
  `campus` varchar(100) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `email` varchar(120) NOT NULL,
  `previous_school` varchar(150) DEFAULT NULL,
  `address` text NOT NULL,
  `status` varchar(30) DEFAULT 'Under Review',
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_app_no` (`application_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- 3. Table: `signups` (Homepage Quick Signup / Inquiries)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `signups` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `email` varchar(120) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- 4. Table: `donations` (Scholarship & Education Fund)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `donations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `receipt_no` varchar(30) NOT NULL,
  `donor_name` varchar(120) NOT NULL,
  `email` varchar(120) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `fund_type` varchar(80) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `message` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- 5. Table: `students` (Student Portal Accounts)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `students` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `roll_no` varchar(30) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(120) NOT NULL,
  `father_name` varchar(120) NOT NULL,
  `grade` varchar(50) NOT NULL,
  `section` varchar(20) NOT NULL,
  `campus` varchar(100) NOT NULL,
  `attendance_pct` int(11) DEFAULT 94,
  `fee_status` varchar(30) DEFAULT 'Paid',
  `fee_amount` int(11) DEFAULT 8500,
  `challan_no` varchar(40) DEFAULT NULL,
  `gpa` varchar(10) DEFAULT '3.85',
  `email` varchar(120) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_roll_no` (`roll_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- 6. Table: `student_results` (Subject-Wise Exam Marks)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `student_results` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `roll_no` varchar(30) NOT NULL,
  `subject` varchar(80) NOT NULL,
  `total_marks` int(11) NOT NULL DEFAULT 100,
  `obtained_marks` int(11) NOT NULL,
  `grade_letter` varchar(5) NOT NULL,
  `remarks` varchar(100) DEFAULT 'Good',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Sample Seed Data (Demo Student Password: 'elite123')
-- --------------------------------------------------------
INSERT IGNORE INTO `students` (`id`, `roll_no`, `password_hash`, `full_name`, `father_name`, `grade`, `section`, `campus`, `attendance_pct`, `fee_status`, `fee_amount`, `challan_no`, `gpa`, `email`, `phone`) VALUES
(1, 'ES-2026-101', '$2y$10$9Y6na5ZYc5V8/VmoWhARR.FpfXP/nRm..I6dqsTnT1/fDuoMve5u6', 'Hamza Tariq', 'Tariq Mahmood', 'S.S.C Part I', 'A', 'Main Campus, Karachi', 96, 'Paid', 9500, 'CH-2026-8841', '3.92', 'hamza.101@elitescholars.edu.pk', '+92 300 4512389'),
(2, 'ES-2026-102', '$2y$10$9Y6na5ZYc5V8/VmoWhARR.FpfXP/nRm..I6dqsTnT1/fDuoMve5u6', 'Ayesha Siddiqa', 'Imran Siddiqui', 'Grade 8', 'B', 'North Campus, Lahore', 92, 'Pending', 7800, 'CH-2026-8842', '3.78', 'ayesha.102@elitescholars.edu.pk', '+92 321 7745120'),
(3, 'ES-2026-103', '$2y$10$9Y6na5ZYc5V8/VmoWhARR.FpfXP/nRm..I6dqsTnT1/fDuoMve5u6', 'Bilal Ahmed', 'Kamran Ahmed', 'S.S.C Part II', 'A', 'Central Campus, Islamabad', 95, 'Paid', 10200, 'CH-2026-8843', '3.96', 'bilal.103@elitescholars.edu.pk', '+92 311 9981234');

INSERT IGNORE INTO `student_results` (`id`, `roll_no`, `subject`, `total_marks`, `obtained_marks`, `grade_letter`, `remarks`) VALUES
(1, 'ES-2026-101', 'English', 100, 91, 'A+', 'Excellent'),
(2, 'ES-2026-101', 'Mathematics', 100, 96, 'A+', 'Outstanding'),
(3, 'ES-2026-101', 'Physics', 100, 89, 'A', 'Very Good'),
(4, 'ES-2026-101', 'Urdu', 100, 87, 'A', 'Very Good'),
(5, 'ES-2026-101', 'Computer Science', 100, 95, 'A+', 'Distinction'),
(6, 'ES-2026-102', 'English', 100, 84, 'A', 'Very Good'),
(7, 'ES-2026-102', 'Mathematics', 100, 88, 'A', 'Very Good'),
(8, 'ES-2026-102', 'General Science', 100, 90, 'A+', 'Excellent'),
(9, 'ES-2026-102', 'Urdu', 100, 82, 'A', 'Good'),
(10, 'ES-2026-102', 'Islamiat', 100, 93, 'A+', 'Excellent'),
(11, 'ES-2026-103', 'Physics', 100, 94, 'A+', 'Distinction'),
(12, 'ES-2026-103', 'Chemistry', 100, 92, 'A+', 'Excellent'),
(13, 'ES-2026-103', 'Mathematics', 100, 98, 'A+', 'Top Scorer'),
(14, 'ES-2026-103', 'English', 100, 90, 'A+', 'Excellent'),
(15, 'ES-2026-103', 'Pakistan Studies', 100, 89, 'A', 'Very Good');

COMMIT;
