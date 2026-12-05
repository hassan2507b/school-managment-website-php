<?php
/**
 * Shared database connection and auto-schema initializer for Elite Scholars.
 * Keeps compatibility with existing feedbacks_db / feedbacks.sql schema.
 */

mysqli_report(MYSQLI_REPORT_OFF);

$dbHost = "localhost";     // InfinityFree: e.g. sqlXXX.infinityfree.com
$dbUser = "root";          // InfinityFree: e.g. if0_XXXXXXXX
$dbPass = "";              // InfinityFree: your vPanel / hosting password
$dbName = "feedback_db";   // InfinityFree: e.g. if0_XXXXXXXX_feedback_db

function getDbConnection(): ?mysqli
{
    global $dbHost, $dbUser, $dbPass, $dbName;
    static $conn = null;
    static $initialized = false;

    if ($conn instanceof mysqli && @$conn->ping()) {
        return $conn;
    }

    // First try connecting directly to the target database (required on InfinityFree / live hosting)
    $directConn = @new mysqli($dbHost, $dbUser, $dbPass, $dbName);
    if (!$directConn->connect_error) {
        $directConn->set_charset("utf8mb4");
        $conn = $directConn;
    } else {
        // Fallback for local XAMPP where the database might not exist yet
        $serverConn = @new mysqli($dbHost, $dbUser, $dbPass);
        if ($serverConn->connect_error) {
            return null;
        }
        $serverConn->set_charset("utf8mb4");
        @$serverConn->query("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
        if (!$serverConn->select_db($dbName)) {
            $serverConn->close();
            return null;
        }
        $conn = $serverConn;
    }

    if (!$initialized) {
        initializeSchoolSchema($conn);
        $initialized = true;
    }

    return $conn;
}

function initializeSchoolSchema(mysqli $conn): void
{
    $conn->query("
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
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
    ");

    $conn->query("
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
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
    ");

    $conn->query("
        CREATE TABLE IF NOT EXISTS `signups` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `name` varchar(120) NOT NULL,
            `email` varchar(120) NOT NULL,
            `phone` varchar(30) NOT NULL,
            `created_at` datetime DEFAULT current_timestamp(),
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
    ");

    $conn->query("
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
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
    ");

    $conn->query("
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
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
    ");

    $conn->query("
        CREATE TABLE IF NOT EXISTS `student_results` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `roll_no` varchar(30) NOT NULL,
            `subject` varchar(80) NOT NULL,
            `total_marks` int(11) NOT NULL DEFAULT 100,
            `obtained_marks` int(11) NOT NULL,
            `grade_letter` varchar(5) NOT NULL,
            `remarks` varchar(100) DEFAULT 'Good',
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
    ");

    // Seed sample students if empty so Student Portal works immediately
    $countRes = $conn->query("SELECT COUNT(*) AS cnt FROM `students`");
    $row = $countRes ? $countRes->fetch_assoc() : ['cnt' => 0];
    if ((int)($row['cnt'] ?? 0) === 0) {
        $demoPass = password_hash("elite123", PASSWORD_DEFAULT);
        $students = [
            ['ES-2026-101', $demoPass, 'Hamza Tariq', 'Tariq Mahmood', 'S.S.C Part I', 'A', 'Main Campus, Karachi', 96, 'Paid', 9500, 'CH-2026-8841', '3.92', 'hamza.101@elitescholars.edu.pk', '+92 300 4512389'],
            ['ES-2026-102', $demoPass, 'Ayesha Siddiqa', 'Imran Siddiqui', 'Grade 8', 'B', 'North Campus, Lahore', 92, 'Pending', 7800, 'CH-2026-8842', '3.78', 'ayesha.102@elitescholars.edu.pk', '+92 321 7745120'],
            ['ES-2026-103', $demoPass, 'Bilal Ahmed', 'Kamran Ahmed', 'S.S.C Part II', 'A', 'Central Campus, Islamabad', 95, 'Paid', 10200, 'CH-2026-8843', '3.96', 'bilal.103@elitescholars.edu.pk', '+92 311 9981234'],
        ];

        $stmt = $conn->prepare("INSERT INTO `students` (roll_no, password_hash, full_name, father_name, grade, section, campus, attendance_pct, fee_status, fee_amount, challan_no, gpa, email, phone) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        if ($stmt) {
            foreach ($students as $s) {
                $stmt->bind_param("sssssssisissss", $s[0], $s[1], $s[2], $s[3], $s[4], $s[5], $s[6], $s[7], $s[8], $s[9], $s[10], $s[11], $s[12], $s[13]);
                $stmt->execute();
            }
            $stmt->close();
        }

        $results = [
            ['ES-2026-101', 'English', 100, 91, 'A+', 'Excellent'],
            ['ES-2026-101', 'Mathematics', 100, 96, 'A+', 'Outstanding'],
            ['ES-2026-101', 'Physics', 100, 89, 'A', 'Very Good'],
            ['ES-2026-101', 'Urdu', 100, 87, 'A', 'Very Good'],
            ['ES-2026-101', 'Computer Science', 100, 95, 'A+', 'Distinction'],
            ['ES-2026-102', 'English', 100, 84, 'A', 'Very Good'],
            ['ES-2026-102', 'Mathematics', 100, 88, 'A', 'Very Good'],
            ['ES-2026-102', 'General Science', 100, 90, 'A+', 'Excellent'],
            ['ES-2026-102', 'Urdu', 100, 82, 'A', 'Good'],
            ['ES-2026-102', 'Islamiat', 100, 93, 'A+', 'Excellent'],
            ['ES-2026-103', 'Physics', 100, 94, 'A+', 'Distinction'],
            ['ES-2026-103', 'Chemistry', 100, 92, 'A+', 'Excellent'],
            ['ES-2026-103', 'Mathematics', 100, 98, 'A+', 'Top Scorer'],
            ['ES-2026-103', 'English', 100, 90, 'A+', 'Excellent'],
            ['ES-2026-103', 'Pakistan Studies', 100, 89, 'A', 'Very Good'],
        ];

        $rStmt = $conn->prepare("INSERT INTO `student_results` (roll_no, subject, total_marks, obtained_marks, grade_letter, remarks) VALUES (?, ?, ?, ?, ?, ?)");
        if ($rStmt) {
            foreach ($results as $r) {
                $rStmt->bind_param("ssiiss", $r[0], $r[1], $r[2], $r[3], $r[4], $r[5]);
                $rStmt->execute();
            }
            $rStmt->close();
        }
    }
}
