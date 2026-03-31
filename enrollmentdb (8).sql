-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 31, 2026 at 09:39 AM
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
-- Database: `enrollmentdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `admission`
--

CREATE TABLE `admission` (
  `id` int(10) UNSIGNED NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `birthdate` date NOT NULL,
  `contact_number` varchar(20) NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `email` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `religion` varchar(100) DEFAULT NULL,
  `indigenous_identity` varchar(100) DEFAULT NULL,
  `lrn` varchar(20) NOT NULL,
  `school_graduated` varchar(255) DEFAULT NULL,
  `year_graduated` year(4) DEFAULT NULL,
  `good_moral` varchar(255) DEFAULT NULL,
  `valid_id` varchar(255) DEFAULT NULL,
  `sh_gwa` decimal(3,1) DEFAULT NULL,
  `mother_name` varchar(255) DEFAULT NULL,
  `father_name` varchar(255) DEFAULT NULL,
  `school_year_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_approved` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0 = false, 1 = true',
  `remarks` varchar(255) DEFAULT NULL,
  `assessment_score` int(5) DEFAULT NULL,
  `assessment_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admission`
--

INSERT INTO `admission` (`id`, `fullname`, `birthdate`, `contact_number`, `gender`, `email`, `address`, `religion`, `indigenous_identity`, `lrn`, `school_graduated`, `year_graduated`, `good_moral`, `valid_id`, `sh_gwa`, `mother_name`, `father_name`, `school_year_id`, `created_at`, `updated_at`, `is_approved`, `remarks`, `assessment_score`, `assessment_date`) VALUES
(9, 'Meljam Torrecampo', '2004-01-20', '09123456789', 'Male', 'meljam@gmail.com', 'Dulag, Leyte', 'Roman Catholic', '', '1234567890', 'Leyte National High School', '2023', 'andrea.png', 'andrea2.png', 6.2, 'Meljam', 'Torrecampo', 5, '2026-03-31 05:15:22', '2026-03-31 05:42:49', 1, 'OK! Nice!!!', 4, '2026-03-31');

-- --------------------------------------------------------

--
-- Table structure for table `assessment_questions`
--

CREATE TABLE `assessment_questions` (
  `id` int(10) UNSIGNED NOT NULL,
  `question` text NOT NULL,
  `choice_1` varchar(255) NOT NULL,
  `choice_2` varchar(255) NOT NULL,
  `choice_3` varchar(255) NOT NULL,
  `answer` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `assessment_questions`
--

INSERT INTO `assessment_questions` (`id`, `question`, `choice_1`, `choice_2`, `choice_3`, `answer`) VALUES
(1, 'What is the capital city of the Philippines?', 'Manila', 'Cebu', 'Davao', 'Manila'),
(2, 'Which number is a prime number?', '9', '11', '15', '11'),
(3, 'What does CPU stand for?', 'Central Processing Unit', 'Computer Personal Unit', 'Central Print Unit', 'Central Processing Unit'),
(4, 'Which planet is known as the Red Planet?', 'Venus', 'Mars', 'Jupiter', 'Mars'),
(5, 'What is 15 + 7?', '21', '22', '23', '22'),
(6, 'Which language is primarily used for web page structure?', 'HTML', 'Python', 'Java', 'HTML'),
(7, 'Who wrote the Philippine national anthem?', 'Jose Rizal', 'Julian Felipe', 'Andres Bonifacio', 'Julian Felipe'),
(8, 'What is the square root of 64?', '6', '8', '10', '8'),
(9, 'Which device is used to input text into a computer?', 'Monitor', 'Keyboard', 'Printer', 'Keyboard'),
(10, 'Which ocean is the largest?', 'Indian Ocean', 'Pacific Ocean', 'Atlantic Ocean', 'Pacific Ocean');

-- --------------------------------------------------------

--
-- Table structure for table `assessment_scores`
--

CREATE TABLE `assessment_scores` (
  `id` int(10) UNSIGNED NOT NULL,
  `admission_id` int(10) UNSIGNED NOT NULL,
  `question_id` int(10) UNSIGNED NOT NULL,
  `selected_answer` varchar(255) NOT NULL,
  `is_correct` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `assessment_scores`
--

INSERT INTO `assessment_scores` (`id`, `admission_id`, `question_id`, `selected_answer`, `is_correct`, `created_at`) VALUES
(71, 9, 1, 'Cebu', 0, '2026-03-31 05:15:44'),
(72, 9, 2, '11', 1, '2026-03-31 05:15:44'),
(73, 9, 3, 'Computer Personal Unit', 0, '2026-03-31 05:15:44'),
(74, 9, 4, 'Mars', 1, '2026-03-31 05:15:44'),
(75, 9, 5, '22', 1, '2026-03-31 05:15:44'),
(76, 9, 6, 'Python', 0, '2026-03-31 05:15:44'),
(77, 9, 7, 'Jose Rizal', 0, '2026-03-31 05:15:44'),
(78, 9, 8, '8', 1, '2026-03-31 05:15:44'),
(79, 9, 9, 'Monitor', 0, '2026-03-31 05:15:44'),
(80, 9, 10, 'Indian Ocean', 0, '2026-03-31 05:15:45');

-- --------------------------------------------------------

--
-- Table structure for table `clearance`
--

CREATE TABLE `clearance` (
  `id` int(10) UNSIGNED NOT NULL,
  `enrollment_id` int(10) UNSIGNED NOT NULL,
  `course_code` varchar(20) NOT NULL,
  `has_signed` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `signed_at` timestamp NULL DEFAULT NULL,
  `signaturee_id` int(11) DEFAULT NULL,
  `type` enum('COURSE','LIBRARIAN','FACULTY','REGISTRAR','SSG','STUDENTORG','CASHIER') DEFAULT 'COURSE'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `course`
--

CREATE TABLE `course` (
  `code` varchar(20) NOT NULL,
  `description` varchar(255) NOT NULL,
  `unit` int(11) NOT NULL,
  `prerequisite` varchar(20) DEFAULT NULL,
  `subject_type` enum('MAJOR','MINOR') DEFAULT 'MAJOR',
  `year_level` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `course`
--

INSERT INTO `course` (`code`, `description`, `unit`, `prerequisite`, `subject_type`, `year_level`) VALUES
('123', '12345', 3, NULL, 'MAJOR', 2),
('ABC123', 'Learn Alphabet', 10, NULL, 'MAJOR', 1);

-- --------------------------------------------------------

--
-- Table structure for table `enrollments`
--

CREATE TABLE `enrollments` (
  `id` int(10) UNSIGNED NOT NULL,
  `student_id` int(11) NOT NULL,
  `school_year_id` int(10) UNSIGNED NOT NULL,
  `department` varchar(50) DEFAULT 'IT',
  `has_paid` enum('0','1') NOT NULL DEFAULT '0',
  `has_clearance` tinyint(1) DEFAULT 0,
  `is_admission` tinyint(1) DEFAULT 1,
  `is_accepted` tinyint(1) DEFAULT 0,
  `enrollment_datetime` datetime DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `course_code` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrollments`
--

INSERT INTO `enrollments` (`id`, `student_id`, `school_year_id`, `department`, `has_paid`, `has_clearance`, `is_admission`, `is_accepted`, `enrollment_datetime`, `created_at`, `updated_at`, `course_code`) VALUES
(38, 127, 5, 'IT', '0', 0, 1, 1, '2026-03-31 13:38:47', '2026-03-31 05:38:47', '2026-03-31 05:38:55', '123');

-- --------------------------------------------------------

--
-- Table structure for table `fees`
--

CREATE TABLE `fees` (
  `fee_id` int(11) NOT NULL,
  `fee_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `fee_type` enum('TUITION','LAB','COMPUTER','MISC','ACTIVITY','OTHER') NOT NULL,
  `is_fhe_covered` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fees`
--

INSERT INTO `fees` (`fee_id`, `fee_name`, `description`, `amount`, `fee_type`, `is_fhe_covered`, `created_at`, `updated_at`) VALUES
(17, 'Library Fee', 'Access to campus library resources', 150.00, 'MISC', 1, '2026-03-19 07:26:20', '2026-03-19 07:26:20'),
(18, 'Registration Fee', 'Semester registration administrative fee', 50.00, 'MISC', 1, '2026-03-19 07:26:20', '2026-03-19 07:26:20'),
(19, 'Athletic Fee', 'Athletic and sports activities support', 150.00, 'ACTIVITY', 1, '2026-03-19 07:26:20', '2026-03-19 07:26:20'),
(20, 'Dental Fee', 'Dental services and checkup', 50.00, 'MISC', 1, '2026-03-19 07:26:20', '2026-03-19 07:26:20'),
(21, 'Guidance Fee', 'Guidance services support', 30.00, 'MISC', 1, '2026-03-19 07:26:20', '2026-03-19 07:26:20'),
(22, 'Internet Fee', 'Campus internet access', 100.00, 'MISC', 1, '2026-03-19 07:26:20', '2026-03-19 07:26:20'),
(23, 'Medical Fee', 'Medical services support', 50.00, 'MISC', 1, '2026-03-19 07:26:20', '2026-03-19 07:26:20'),
(24, 'Student Council Fee (Tertiary)', 'Student council and governance', 50.00, 'ACTIVITY', 1, '2026-03-19 07:26:20', '2026-03-19 07:26:20'),
(25, 'Student Activities Fee', 'General student activities support', 50.00, 'ACTIVITY', 1, '2026-03-19 07:26:20', '2026-03-19 07:26:20'),
(26, 'SCUAA Fee', 'Athletic event participation fee', 15.00, 'ACTIVITY', 1, '2026-03-19 07:26:20', '2026-03-19 07:26:20'),
(27, 'School Organ Fee', 'Support for student organizations', 100.00, 'ACTIVITY', 1, '2026-03-19 07:26:20', '2026-03-19 07:26:20'),
(28, 'Development Fee', 'College development / infrastructure support', 500.00, 'OTHER', 1, '2026-03-19 07:26:20', '2026-03-19 07:26:20'),
(29, 'Cultural Fee', 'Cultural and arts activities support', 150.00, 'ACTIVITY', 1, '2026-03-19 07:26:20', '2026-03-19 07:26:20'),
(30, 'Tuition Fee', 'Tuition fee per unit for enrolled students', 50.00, 'TUITION', 1, '2026-03-19 09:06:13', '2026-03-20 02:00:41'),
(31, 'Laboratory Fee', 'General laboratory fee for subjects with labs', 475.00, 'LAB', 1, '2026-03-19 09:06:13', '2026-03-19 09:06:13'),
(32, 'Computer Fee', 'Computer fee for subjects with IT/computer requirements', 200.00, 'COMPUTER', 1, '2026-03-19 09:06:13', '2026-03-19 09:10:21');

-- --------------------------------------------------------

--
-- Table structure for table `fhe_submissions`
--

CREATE TABLE `fhe_submissions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `school_year_id` int(10) UNSIGNED NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `signature_path` varchar(255) DEFAULT NULL,
  `type` enum('VOLUNTARY','INVOLUNTARY') NOT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `guardian_name` varchar(150) DEFAULT NULL,
  `relationship` varchar(100) DEFAULT NULL,
  `guardian_signature` varchar(255) DEFAULT NULL,
  `status` enum('PENDING','APPROVED','REJECTED') DEFAULT 'PENDING',
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fhe_submissions`
--

INSERT INTO `fhe_submissions` (`id`, `user_id`, `school_year_id`, `file_path`, `signature_path`, `type`, `amount`, `guardian_name`, `relationship`, `guardian_signature`, `status`, `submitted_at`, `updated_at`) VALUES
(9, 127, 5, '', 'uploads/fhe/signatures/student_9.png', 'INVOLUNTARY', 0.00, 'Christian Coquiat', 'Daddy', 'uploads/fhe/signatures/guardian_9.png', 'PENDING', '2026-03-31 01:53:44', '2026-03-31 01:55:57');

-- --------------------------------------------------------

--
-- Table structure for table `grades`
--

CREATE TABLE `grades` (
  `id` int(10) UNSIGNED NOT NULL,
  `remarks` varchar(50) DEFAULT NULL,
  `gwa` decimal(4,2) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `enrollment_id` int(10) UNSIGNED NOT NULL,
  `course_code` varchar(20) NOT NULL,
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `instructor_assignment`
--

CREATE TABLE `instructor_assignment` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `course_code` varchar(20) NOT NULL,
  `day` enum('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday') NOT NULL,
  `time_start` time NOT NULL,
  `time_end` time NOT NULL,
  `school_year_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `instructor_assignment`
--

INSERT INTO `instructor_assignment` (`id`, `user_id`, `course_code`, `day`, `time_start`, `time_end`, `school_year_id`) VALUES
(18, 139, '123', 'Monday', '13:00:00', '17:00:00', 5);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(10) UNSIGNED NOT NULL,
  `sender` varchar(100) NOT NULL,
  `student_id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `type` enum('system','admission','enrollment','announcement') DEFAULT 'system',
  `url` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `sent_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `fee_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `school_year_id` int(10) UNSIGNED DEFAULT NULL,
  `amount_paid` decimal(10,2) NOT NULL,
  `payment_method` enum('CASH','BANK','FHE') DEFAULT 'FHE',
  `payment_status` enum('PENDING','PAID','CANCELLED') DEFAULT 'PENDING',
  `reference_no` varchar(100) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `fee_id`, `user_id`, `school_year_id`, `amount_paid`, `payment_method`, `payment_status`, `reference_no`, `notes`, `paid_at`, `created_at`, `updated_at`) VALUES
(148, 17, 127, 5, 150.00, 'FHE', 'PAID', '', NULL, '2026-03-30 01:36:21', '2026-03-30 01:36:21', '2026-03-30 01:36:21'),
(149, 18, 127, 5, 50.00, 'FHE', 'PAID', '', NULL, '2026-03-30 01:36:21', '2026-03-30 01:36:21', '2026-03-30 01:36:21'),
(150, 19, 127, 5, 150.00, 'FHE', 'PAID', '', NULL, '2026-03-30 01:36:21', '2026-03-30 01:36:21', '2026-03-30 01:36:21'),
(151, 20, 127, 5, 50.00, 'FHE', 'PAID', '', NULL, '2026-03-30 01:36:21', '2026-03-30 01:36:21', '2026-03-30 01:36:21'),
(152, 21, 127, 5, 30.00, 'FHE', 'PAID', '', NULL, '2026-03-30 01:36:21', '2026-03-30 01:36:21', '2026-03-30 01:36:21'),
(153, 22, 127, 5, 100.00, 'FHE', 'PAID', '', NULL, '2026-03-30 01:36:21', '2026-03-30 01:36:21', '2026-03-30 01:36:21'),
(154, 23, 127, 5, 50.00, 'FHE', 'PAID', '', NULL, '2026-03-30 01:36:21', '2026-03-30 01:36:21', '2026-03-30 01:36:21'),
(155, 24, 127, 5, 50.00, 'FHE', 'PAID', '', NULL, '2026-03-30 01:36:21', '2026-03-30 01:36:21', '2026-03-30 01:36:21'),
(156, 25, 127, 5, 50.00, 'FHE', 'PAID', '', NULL, '2026-03-30 01:36:21', '2026-03-30 01:36:21', '2026-03-30 01:36:21'),
(157, 26, 127, 5, 15.00, 'FHE', 'PAID', '', NULL, '2026-03-30 01:36:21', '2026-03-30 01:36:21', '2026-03-30 01:36:21'),
(158, 27, 127, 5, 100.00, 'FHE', 'PAID', '', NULL, '2026-03-30 01:36:21', '2026-03-30 01:36:21', '2026-03-30 01:36:21'),
(159, 28, 127, 5, 500.00, 'FHE', 'PAID', '', NULL, '2026-03-30 01:36:21', '2026-03-30 01:36:21', '2026-03-30 01:36:21'),
(160, 29, 127, 5, 150.00, 'FHE', 'PAID', '', NULL, '2026-03-30 01:36:21', '2026-03-30 01:36:21', '2026-03-30 01:36:21'),
(161, 30, 127, 5, 50.00, 'FHE', 'PAID', '', NULL, '2026-03-30 01:36:21', '2026-03-30 01:36:21', '2026-03-30 01:36:21'),
(162, 31, 127, 5, 475.00, 'FHE', 'PAID', '', NULL, '2026-03-30 01:36:21', '2026-03-30 01:36:21', '2026-03-30 01:36:21'),
(163, 32, 127, 5, 200.00, 'FHE', 'PAID', '', NULL, '2026-03-30 01:36:21', '2026-03-30 01:36:21', '2026-03-30 01:36:21');

-- --------------------------------------------------------

--
-- Table structure for table `school_year`
--

CREATE TABLE `school_year` (
  `id` int(10) UNSIGNED NOT NULL,
  `start_year` year(4) NOT NULL,
  `end_year` year(4) NOT NULL,
  `semester` enum('1st','2nd','Summer') NOT NULL,
  `is_started` tinyint(1) DEFAULT 0,
  `is_ended` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `school_year`
--

INSERT INTO `school_year` (`id`, `start_year`, `end_year`, `semester`, `is_started`, `is_ended`, `created_at`, `updated_at`) VALUES
(5, '2026', '2027', '2nd', 1, 0, '2026-03-30 07:31:08', '2026-03-31 05:12:42');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `role` enum('STUDENT','FACULTY','SSG','CASHIER','REGISTRAR','STUDENTORG','LIBRARIAN','ADMIN','INSTRUCTOR') NOT NULL DEFAULT 'STUDENT',
  `year` tinyint(1) NOT NULL DEFAULT 1,
  `profile_pic` varchar(255) DEFAULT 'default.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `password`, `email`, `role`, `year`, `profile_pic`) VALUES
(4, '1', '$2y$10$csVOUXT.PQAxpzYq20SdNuJQM744EmkxH1G9YrR1HlR3CN9FA07O.', '1', 'FACULTY', 0, 'default.png'),
(127, 'Christian Coquiat', '$2y$10$Q6ynG1vedK/GVfcjytFfUe./0W5l.EEyBOp3cJNetIsFpCkSfziAa', 'christian.coquiat@evsu.edu.ph', 'STUDENT', 2, 'user_127_1773898354.png'),
(135, 'John roque', '$2y$10$csVOUXT.PQAxpzYq20SdNuJQM744EmkxH1G9YrR1HlR3CN9FA07O.', 'jr@gmail.com', 'CASHIER', 0, 'default.png'),
(136, 'john', '$2y$10$csVOUXT.PQAxpzYq20SdNuJQM744EmkxH1G9YrR1HlR3CN9FA07O.', 'j@gmail.com', 'SSG', 0, 'default.png'),
(137, 'emman', '$2y$10$csVOUXT.PQAxpzYq20SdNuJQM744EmkxH1G9YrR1HlR3CN9FA07O.', 'e@gmail.com', 'STUDENTORG', 0, 'default.png'),
(138, 'andrea', '$2y$10$csVOUXT.PQAxpzYq20SdNuJQM744EmkxH1G9YrR1HlR3CN9FA07O.', 'a@gmail.com', 'LIBRARIAN', 0, 'default.png'),
(139, 'Maricar Juanillo', '$2y$10$RJmNKR6EaTW7EPQNZXEsEeHrr.XOkT3AR0veebh1ts1gSAHnZFvgq', 'm@gmail.com', 'INSTRUCTOR', 0, 'default.png'),
(140, 'JC', '$2y$10$RJmNKR6EaTW7EPQNZXEsEeHrr.XOkT3AR0veebh1ts1gSAHnZFvgq', 'jc', 'REGISTRAR', 0, 'default.png'),
(145, 'Admin User', '$2y$10$RJmNKR6EaTW7EPQNZXEsEeHrr.XOkT3AR0veebh1ts1gSAHnZFvgq', 'admin', 'ADMIN', 1, 'default.png'),
(148, 'Dave Malate', '$2y$10$PxbpvbSYE2W574suEUjYHeYxT6Wo.VdQNeFcudcMn0iQrQ9ch7cfO', 'dave@gmail.com', 'STUDENTORG', 0, 'default.png');

-- --------------------------------------------------------

--
-- Table structure for table `user_activity_logs`
--

CREATE TABLE `user_activity_logs` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `action` varchar(100) NOT NULL,
  `module` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`payload`)),
  `status` enum('SUCCESS','FAILED') DEFAULT 'SUCCESS',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_activity_logs`
--

INSERT INTO `user_activity_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `user_agent`, `payload`, `status`, `created_at`) VALUES
(1, 127, 'DOWNLOAD_PDF', 'grades', 'Downloaded grades PDF', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 'SUCCESS', '2026-03-30 04:09:16'),
(2, 127, 'DOWNLOAD_PDF', 'grades', 'Downloaded grades PDF', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 'SUCCESS', '2026-03-30 04:11:00'),
(3, 127, 'DOWNLOAD_PDF', 'grades', 'Downloaded grades PDF', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 'SUCCESS', '2026-03-30 04:12:12'),
(4, 127, 'DOWNLOAD_PDF', 'grades', 'Downloaded grades PDF', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 'SUCCESS', '2026-03-30 04:12:35'),
(5, 127, 'DOWNLOAD_PDF', 'grades', 'Downloaded grades PDF', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 'SUCCESS', '2026-03-30 04:14:10'),
(6, 127, 'DOWNLOAD_PDF', 'grades', 'Downloaded grades PDF', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 'SUCCESS', '2026-03-30 04:14:20'),
(7, 127, 'DOWNLOAD_PDF', 'grades', 'Downloaded grades PDF', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 'SUCCESS', '2026-03-30 04:15:11'),
(8, 127, 'LOGIN', 'AUTH', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '{\"email\":\"christian.coquiat@evsu.edu.ph\"}', 'SUCCESS', '2026-03-31 01:34:12'),
(9, 127, 'VIEW_PRESELECT', 'ENROLLMENT', 'Viewed preselect page', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '{\"school_year_id\":\"5\",\"year_level\":\"2\"}', 'SUCCESS', '2026-03-31 01:43:24'),
(10, 127, 'VIEW_PRESELECT', 'ENROLLMENT', 'Viewed preselect page', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '{\"school_year_id\":\"5\",\"year_level\":\"2\"}', 'SUCCESS', '2026-03-31 01:43:27'),
(11, 127, 'VIEW_PRESELECT', 'ENROLLMENT', 'Viewed preselect page', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '{\"school_year_id\":\"5\",\"year_level\":\"2\"}', 'SUCCESS', '2026-03-31 01:43:39'),
(12, 127, 'VIEW_PRESELECT', 'ENROLLMENT', 'Viewed preselect page', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '{\"school_year_id\":\"5\",\"year_level\":\"2\"}', 'SUCCESS', '2026-03-31 01:46:31'),
(13, 127, 'SUBMIT_PRESELECT', 'ENROLLMENT', 'Preselected subjects successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '{\"inserted\":[\"123\"],\"skipped\":[],\"school_year_id\":\"5\"}', 'SUCCESS', '2026-03-31 01:46:34'),
(14, 127, 'VIEW_PRESELECT', 'ENROLLMENT', 'Viewed preselect page', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '{\"school_year_id\":\"5\",\"year_level\":\"2\"}', 'SUCCESS', '2026-03-31 01:46:34'),
(15, 127, 'GENERATE_FHE', 'FHE', 'FHE form generated', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '{\"type\":\"INVOLUNTARY\",\"amount\":null,\"school_year_id\":\"5\"}', 'SUCCESS', '2026-03-31 01:52:25'),
(16, 127, 'GENERATE_FHE', 'FHE', 'FHE form generated', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '{\"type\":\"INVOLUNTARY\",\"amount\":null,\"school_year_id\":\"5\"}', 'SUCCESS', '2026-03-31 01:53:44'),
(17, 127, 'UPDATE_FHE', 'FHE', 'FHE submission updated', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '{\"fhe_id\":\"9\",\"type\":\"INVOLUNTARY\",\"amount\":\"\"}', 'SUCCESS', '2026-03-31 01:55:57'),
(18, 127, 'VIEW_LEDGER', 'LEDGER', 'Viewed ledger page', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', NULL, 'SUCCESS', '2026-03-31 01:57:20'),
(19, 4, 'LOGIN', 'AUTH', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '{\"email\":\"1\"}', 'SUCCESS', '2026-03-31 02:42:39'),
(20, 127, 'LOGIN', 'AUTH', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '{\"email\":\"christian.coquiat@evsu.edu.ph\"}', 'SUCCESS', '2026-03-31 02:42:55'),
(21, 127, 'LOGIN', 'AUTH', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '{\"email\":\"christian.coquiat@evsu.edu.ph\"}', 'SUCCESS', '2026-03-31 03:53:57'),
(22, 140, 'LOGIN', 'AUTH', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '{\"email\":\"jc\"}', 'SUCCESS', '2026-03-31 04:24:51'),
(23, 4, 'LOGIN', 'AUTH', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '{\"email\":\"1\"}', 'SUCCESS', '2026-03-31 04:28:58'),
(24, 140, 'LOGIN', 'AUTH', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '{\"email\":\"jc\"}', 'SUCCESS', '2026-03-31 04:29:16'),
(25, 4, 'LOGIN', 'AUTH', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '{\"email\":\"1\"}', 'SUCCESS', '2026-03-31 04:45:58'),
(26, 4, 'LOGIN', 'AUTH', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '{\"email\":\"1\"}', 'SUCCESS', '2026-03-31 05:15:58'),
(27, 140, 'LOGIN', 'AUTH', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '{\"email\":\"jc\"}', 'SUCCESS', '2026-03-31 05:26:36'),
(28, 145, 'LOGIN', 'AUTH', 'User logged in successfully', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', '{\"email\":\"admin\"}', 'SUCCESS', '2026-03-31 06:00:47');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admission`
--
ALTER TABLE `admission`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_admission_school_year` (`school_year_id`);

--
-- Indexes for table `assessment_questions`
--
ALTER TABLE `assessment_questions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `assessment_scores`
--
ALTER TABLE `assessment_scores`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admission_id` (`admission_id`),
  ADD KEY `question_id` (`question_id`);

--
-- Indexes for table `clearance`
--
ALTER TABLE `clearance`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_clearance_enrollment` (`enrollment_id`),
  ADD KEY `fk_clearance_course` (`course_code`),
  ADD KEY `fk_clearance_signaturee` (`signaturee_id`);

--
-- Indexes for table `course`
--
ALTER TABLE `course`
  ADD PRIMARY KEY (`code`),
  ADD KEY `prerequisite` (`prerequisite`);

--
-- Indexes for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `school_year_id` (`school_year_id`);

--
-- Indexes for table `fees`
--
ALTER TABLE `fees`
  ADD PRIMARY KEY (`fee_id`);

--
-- Indexes for table `fhe_submissions`
--
ALTER TABLE `fhe_submissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `school_year_id` (`school_year_id`);

--
-- Indexes for table `grades`
--
ALTER TABLE `grades`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_grade_user` (`user_id`),
  ADD KEY `fk_grade_enrollment` (`enrollment_id`),
  ADD KEY `fk_grade_course` (`course_code`);

--
-- Indexes for table `instructor_assignment`
--
ALTER TABLE `instructor_assignment`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `course_code` (`course_code`),
  ADD KEY `school_year_id` (`school_year_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `fk_payment_fee` (`fee_id`),
  ADD KEY `fk_payment_user` (`user_id`),
  ADD KEY `fk_payment_school_year` (`school_year_id`);

--
-- Indexes for table `school_year`
--
ALTER TABLE `school_year`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_activity_logs`
--
ALTER TABLE `user_activity_logs`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admission`
--
ALTER TABLE `admission`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `assessment_questions`
--
ALTER TABLE `assessment_questions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `assessment_scores`
--
ALTER TABLE `assessment_scores`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=81;

--
-- AUTO_INCREMENT for table `clearance`
--
ALTER TABLE `clearance`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `fees`
--
ALTER TABLE `fees`
  MODIFY `fee_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `fhe_submissions`
--
ALTER TABLE `fhe_submissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `grades`
--
ALTER TABLE `grades`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `instructor_assignment`
--
ALTER TABLE `instructor_assignment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=164;

--
-- AUTO_INCREMENT for table `school_year`
--
ALTER TABLE `school_year`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=149;

--
-- AUTO_INCREMENT for table `user_activity_logs`
--
ALTER TABLE `user_activity_logs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admission`
--
ALTER TABLE `admission`
  ADD CONSTRAINT `fk_admission_school_year` FOREIGN KEY (`school_year_id`) REFERENCES `school_year` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `assessment_scores`
--
ALTER TABLE `assessment_scores`
  ADD CONSTRAINT `assessment_scores_ibfk_1` FOREIGN KEY (`admission_id`) REFERENCES `admission` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `assessment_scores_ibfk_2` FOREIGN KEY (`question_id`) REFERENCES `assessment_questions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `clearance`
--
ALTER TABLE `clearance`
  ADD CONSTRAINT `fk_clearance_course` FOREIGN KEY (`course_code`) REFERENCES `course` (`code`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_clearance_enrollment` FOREIGN KEY (`enrollment_id`) REFERENCES `enrollments` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_clearance_signaturee` FOREIGN KEY (`signaturee_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `course`
--
ALTER TABLE `course`
  ADD CONSTRAINT `course_ibfk_1` FOREIGN KEY (`prerequisite`) REFERENCES `course` (`code`);

--
-- Constraints for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD CONSTRAINT `enrollments_ibfk_2` FOREIGN KEY (`school_year_id`) REFERENCES `school_year` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_student` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `fhe_submissions`
--
ALTER TABLE `fhe_submissions`
  ADD CONSTRAINT `fhe_submissions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fhe_submissions_ibfk_2` FOREIGN KEY (`school_year_id`) REFERENCES `school_year` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `grades`
--
ALTER TABLE `grades`
  ADD CONSTRAINT `fk_grade_course` FOREIGN KEY (`course_code`) REFERENCES `course` (`code`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_grade_enrollment` FOREIGN KEY (`enrollment_id`) REFERENCES `enrollments` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_grade_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `instructor_assignment`
--
ALTER TABLE `instructor_assignment`
  ADD CONSTRAINT `instructor_assignment_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `instructor_assignment_ibfk_2` FOREIGN KEY (`course_code`) REFERENCES `course` (`code`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `instructor_assignment_ibfk_3` FOREIGN KEY (`school_year_id`) REFERENCES `school_year` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `fk_payment_fee` FOREIGN KEY (`fee_id`) REFERENCES `fees` (`fee_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_payment_school_year` FOREIGN KEY (`school_year_id`) REFERENCES `school_year` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_payment_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
