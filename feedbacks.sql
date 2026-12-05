-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 27, 2025 at 02:45 PM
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
-- Database: `feedback_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `feedbacks`
--

CREATE TABLE `feedbacks` (
  `id` int(11) NOT NULL,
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
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedbacks`
--

INSERT INTO `feedbacks` (`id`, `full_name`, `email`, `phone`, `subject`, `message`, `rating`, `department`, `attachment`, `city`, `status`, `created_at`) VALUES
(1, '', '', '', '', '', NULL, NULL, NULL, NULL, 'Pending', '2025-08-06 19:01:01'),
(2, '', '', '', '', '', NULL, NULL, NULL, NULL, 'Pending', '2025-08-06 19:01:08'),
(3, '', '', '', '', '', NULL, NULL, NULL, NULL, 'Pending', '2025-08-06 19:02:12'),
(4, '', '', '', '', '', NULL, NULL, NULL, NULL, 'Pending', '2025-08-06 19:03:21'),
(5, '', '', '', '', '', NULL, NULL, NULL, NULL, 'Pending', '2025-08-06 19:03:39'),
(6, '', '', '', '', '', NULL, NULL, NULL, NULL, 'Pending', '2025-08-06 19:03:53'),
(7, '', '', '', '', '', NULL, NULL, NULL, NULL, 'Pending', '2025-08-06 19:06:07'),
(8, '', '', '', '', '', NULL, NULL, NULL, NULL, 'Pending', '2025-08-06 19:06:10'),
(9, '', '', '', '', '', NULL, NULL, NULL, NULL, 'Pending', '2025-08-06 19:06:26'),
(10, '', '', '', '', '', NULL, NULL, NULL, NULL, 'Pending', '2025-08-06 19:08:52'),
(11, '', '', '', '', '', NULL, NULL, NULL, NULL, 'Pending', '2025-08-06 19:11:59'),
(12, '', '', '', '', '', NULL, NULL, NULL, NULL, 'Pending', '2025-08-06 19:14:56'),
(13, '', '', '', '', '', NULL, NULL, NULL, NULL, 'Pending', '2025-08-06 19:15:30'),
(14, '', '', '', '', '', NULL, NULL, NULL, NULL, 'Pending', '2025-08-24 09:16:12'),
(15, '', '', '', '', '', NULL, NULL, NULL, NULL, 'Pending', '2025-08-24 09:16:34'),
(16, '', '', '', '', '', NULL, NULL, NULL, NULL, 'Pending', '2025-08-27 14:10:22'),
(17, '', '', '', '', '', NULL, NULL, NULL, NULL, 'Pending', '2025-08-27 14:41:21'),
(18, '', '', '', '', '', NULL, NULL, NULL, NULL, 'Pending', '2025-08-27 14:43:32');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `feedbacks`
--
ALTER TABLE `feedbacks`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `feedbacks`
--
ALTER TABLE `feedbacks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
