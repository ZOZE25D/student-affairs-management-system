-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 23, 2025 at 10:50 PM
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
-- Database: `eae`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `Admin_id` int(10) NOT NULL,
  `Name` text NOT NULL,
  `Email` text NOT NULL,
  `Title` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `Attendance_id` int(10) NOT NULL,
  `Student_id` int(10) NOT NULL,
  `Faculty_id` int(10) NOT NULL,
  `date` date NOT NULL,
  `statues` text NOT NULL,
  `semester` text NOT NULL,
  `section` text NOT NULL,
  `course` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `book`
--

CREATE TABLE `book` (
  `id` int(11) NOT NULL,
  `Book_info` text NOT NULL,
  `Book_name` text NOT NULL,
  `Course_name` text NOT NULL,
  `year` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `book`
--

INSERT INTO `book` (`id`, `Book_info`, `Book_name`, `Course_name`, `year`) VALUES
(1, '', 'book 1', 'course 1', '0000-00-00'),
(2, '', 'dddd', 'ffff', '0000-00-00'),
(3, '', 'dddd', 'ffff', '0000-00-00'),
(4, '', 'dddd', 'ffff', '0000-00-00'),
(5, '', 'dddd', 'ffff', '0000-00-00'),
(6, '', 'dddd', 'ffff', '0000-00-00'),
(7, '', 'dddd', 'ffff', '0000-00-00');

-- --------------------------------------------------------

--
-- Table structure for table `chatbot`
--

CREATE TABLE `chatbot` (
  `id` int(11) NOT NULL,
  `sender` varchar(10) NOT NULL,
  `messege` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chatbot`
--

INSERT INTO `chatbot` (`id`, `sender`, `messege`, `created_at`) VALUES
(1, 'user', 'hello', '2025-04-30 23:36:59'),
(2, 'user', 'hello', '2025-04-30 23:37:20'),
(3, 'bot', 'Hello! How can I help you today?', '2025-04-30 23:37:20'),
(4, 'user', 'hello', '2025-04-30 23:44:47'),
(5, 'user', 'hello', '2025-04-30 23:45:25'),
(6, 'bot', 'Hello! How can I help you today?', '2025-04-30 23:45:25'),
(7, 'user', 'hi', '2025-04-30 23:45:29'),
(8, 'bot', 'Hi there! How can I assist you?', '2025-04-30 23:45:29'),
(9, 'user', 'hi', '2025-04-30 23:50:20'),
(10, 'bot', 'Sorry, I couldn\'t find an answer to that question.', '2025-04-30 23:50:20'),
(11, 'user', 'hi', '2025-04-30 23:52:32'),
(12, 'bot', 'Sorry, I couldn\'t find an answer to that question.', '2025-04-30 23:52:32'),
(13, 'user', 'What are your working hours?', '2025-04-30 23:52:35'),
(14, 'bot', 'We are open from Monday to Friday, 9 AM to 6 PM.', '2025-04-30 23:52:35'),
(15, 'user', 'What services do you offer?', '2025-04-30 23:52:37'),
(16, 'bot', 'Sorry, I couldn\'t find an answer to that question.', '2025-04-30 23:52:37'),
(17, 'user', 'Where are you located?', '2025-04-30 23:52:37'),
(18, 'bot', 'Sorry, I couldn\'t find an answer to that question.', '2025-04-30 23:52:37'),
(19, 'user', 'How can I contact support?', '2025-04-30 23:52:38'),
(20, 'bot', 'Sorry, I couldn\'t find an answer to that question.', '2025-04-30 23:52:38'),
(21, 'user', 'How can I contact support?', '2025-04-30 23:53:22'),
(22, 'bot', 'Sorry, I couldn\'t find an answer to that question.', '2025-04-30 23:53:22'),
(23, 'user', 'How can I contact support?', '2025-04-30 23:53:30'),
(24, 'bot', 'Sorry, I couldn\'t find an answer to that question.', '2025-04-30 23:53:30'),
(25, 'user', 'What services do you offer?', '2025-04-30 23:53:36'),
(26, 'bot', 'Sorry, I couldn\'t find an answer to that question.', '2025-04-30 23:53:36'),
(27, 'user', 'How can I contact support?', '2025-04-30 23:53:37'),
(28, 'bot', 'Sorry, I couldn\'t find an answer to that question.', '2025-04-30 23:53:37'),
(29, 'user', 'Where are you located?', '2025-04-30 23:53:38'),
(30, 'bot', 'Sorry, I couldn\'t find an answer to that question.', '2025-04-30 23:53:38'),
(31, 'user', 'What are your working hours?', '2025-04-30 23:53:39'),
(32, 'bot', 'We are open from Monday to Friday, 9 AM to 6 PM.', '2025-04-30 23:53:39'),
(33, 'user', 'What services do you offer?', '2025-04-30 23:53:41'),
(34, 'bot', 'Sorry, I couldn\'t find an answer to that question.', '2025-04-30 23:53:41'),
(35, 'user', 'How can I contact support?', '2025-04-30 23:53:43'),
(36, 'bot', 'Sorry, I couldn\'t find an answer to that question.', '2025-04-30 23:53:43'),
(37, 'user', 'How can I contact support?', '2025-04-30 23:55:17'),
(38, 'bot', 'Sorry, I couldn\'t find an answer to that question.', '2025-04-30 23:55:17'),
(39, 'user', 'What are your working hours?', '2025-04-30 23:55:18'),
(40, 'bot', 'Sorry, I couldn\'t find an answer to that question.', '2025-04-30 23:55:18'),
(41, 'user', 'What services do you offer?', '2025-04-30 23:55:21'),
(42, 'bot', 'Sorry, I couldn\'t find an answer to that question.', '2025-04-30 23:55:21'),
(43, 'user', 'How can I contact support?', '2025-04-30 23:55:22'),
(44, 'bot', 'Sorry, I couldn\'t find an answer to that question.', '2025-04-30 23:55:22'),
(45, 'user', 'Where are you located?', '2025-04-30 23:55:23'),
(46, 'bot', 'Sorry, I couldn\'t find an answer to that question.', '2025-04-30 23:55:23'),
(47, 'user', 'What are your working hours?', '2025-04-30 23:55:24'),
(48, 'bot', 'Sorry, I couldn\'t find an answer to that question.', '2025-04-30 23:55:24'),
(49, 'user', 'What are your working hours?', '2025-04-30 23:56:31'),
(50, 'bot', 'Sorry, I couldn\'t find an answer to that question.', '2025-04-30 23:56:31'),
(51, 'user', 'I need To khnow my grades', '2025-04-30 23:56:34'),
(52, 'bot', 'Sorry, I couldn\'t find an answer to that question.', '2025-04-30 23:56:34'),
(53, 'user', 'I need To khnow my grades', '2025-04-30 23:58:24'),
(54, 'bot', 'Sorry, I couldn\'t find an answer to that question.', '2025-04-30 23:58:24'),
(55, 'user', 'I need To khnow my grades', '2025-04-30 23:58:25'),
(56, 'bot', 'Sorry, I couldn\'t find an answer to that question.', '2025-04-30 23:58:25'),
(57, 'user', 'I need To khnow my grades', '2025-04-30 23:58:26'),
(58, 'bot', 'Sorry, I couldn\'t find an answer to that question.', '2025-04-30 23:58:26'),
(59, 'user', 'I need To khnow my grades', '2025-04-30 23:58:26'),
(60, 'bot', 'Sorry, I couldn\'t find an answer to that question.', '2025-04-30 23:58:26'),
(61, 'user', 'I need To khnow my grades', '2025-04-30 23:58:26'),
(62, 'bot', 'Sorry, I couldn\'t find an answer to that question.', '2025-04-30 23:58:26'),
(63, 'user', 'I need To khnow my grades', '2025-04-30 23:59:30'),
(64, 'bot', 'Sorry, I couldn\'t find an answer to that question.', '2025-04-30 23:59:30'),
(65, 'user', 'What services do you offer?', '2025-04-30 23:59:32'),
(66, 'bot', 'We offer web development, software solutions, and IT consulting.', '2025-04-30 23:59:32'),
(67, 'user', 'What services do you offer?', '2025-05-01 00:00:33'),
(68, 'bot', 'We offer web development, software solutions, and IT consulting.', '2025-05-01 00:00:33'),
(69, 'user', 'What are your working hours?', '2025-05-01 00:00:36'),
(70, 'bot', 'Sorry, I couldn\'t find an answer to that question.', '2025-05-01 00:00:36'),
(71, 'user', 'What services do you offer?', '2025-05-01 00:00:38'),
(72, 'bot', 'We offer web development, software solutions, and IT consulting.', '2025-05-01 00:00:38'),
(73, 'user', 'How can I contact support?', '2025-05-01 00:00:40'),
(74, 'bot', 'Sorry, I couldn\'t find an answer to that question.', '2025-05-01 00:00:40'),
(75, 'user', 'Where are you located?', '2025-05-01 00:00:41'),
(76, 'bot', 'Sorry, I couldn\'t find an answer to that question.', '2025-05-01 00:00:41'),
(77, 'user', 'What are your working hours?', '2025-05-01 00:01:19'),
(78, 'bot', 'Sorry, I couldn\'t find an answer to that question.', '2025-05-01 00:01:19'),
(79, 'user', 'What are your working hours?', '2025-05-01 00:03:01'),
(80, 'user', 'What are your working hours?', '2025-05-01 00:05:34'),
(81, 'bot', 'Sorry, I couldn\'t find an answer to that question.', '2025-05-01 00:05:34'),
(82, 'user', 'I need To khnow my grades', '2025-05-01 00:05:39'),
(83, 'bot', 'You score 80', '2025-05-01 00:05:39'),
(84, 'user', 'What services do you offer?', '2025-05-01 00:05:40'),
(85, 'bot', 'We offer web development, software solutions, and IT consulting.', '2025-05-01 00:05:40'),
(86, 'user', 'I need To khnow my grades', '2025-05-01 00:05:41'),
(87, 'bot', 'You score 80', '2025-05-01 00:05:41'),
(88, 'user', 'I need To khnow my grades', '2025-05-01 00:06:30'),
(89, 'bot', 'You score 80', '2025-05-01 00:06:30'),
(90, 'user', 'I need To khnow my grades', '2025-05-01 00:07:02'),
(91, 'bot', 'You score 80', '2025-05-01 00:07:02'),
(92, 'user', 'I need To khnow my grades', '2025-05-01 00:07:50'),
(93, 'bot', 'You score 80', '2025-05-01 00:07:50'),
(94, 'user', 'I need To khnow my grades', '2025-05-01 00:08:02'),
(95, 'bot', 'You score 80', '2025-05-01 00:08:02'),
(96, 'user', 'I need To khnow my grades', '2025-05-01 00:08:52'),
(97, 'bot', 'You score 80', '2025-05-01 00:08:52'),
(98, 'user', 'i need to khnow scadule', '2025-05-01 00:08:55'),
(99, 'bot', 'shcadule is wendsday thursday suterday\r\n', '2025-05-01 00:08:55'),
(100, 'user', 'I need To khnow my grades', '2025-05-01 00:08:55'),
(101, 'bot', 'You score 80', '2025-05-01 00:08:55'),
(102, 'user', 'i need to khnow scadule', '2025-05-01 00:08:56'),
(103, 'bot', 'shcadule is wendsday thursday suterday\r\n', '2025-05-01 00:08:56'),
(104, 'user', 'I need To khnow my grades', '2025-05-01 00:08:57'),
(105, 'bot', 'You score 80', '2025-05-01 00:08:57');

-- --------------------------------------------------------

--
-- Table structure for table `chatbot_reply`
--

CREATE TABLE `chatbot_reply` (
  `id` int(11) NOT NULL,
  `keyword` text NOT NULL,
  `reply` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chatbot_reply`
--

INSERT INTO `chatbot_reply` (`id`, `keyword`, `reply`) VALUES
(1, 'hello', 'Hello! How can I help you today?'),
(2, 'hi', 'Hi there! How can I assist you?'),
(3, 'hours', 'We are open Sunday to Thursday, 9 AM to 5 PM.');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(10) NOT NULL,
  `name` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `name`) VALUES
(1, 'Course1'),
(2, 'Course2'),
(3, 'Course3');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `Dr_id` int(10) NOT NULL,
  `Dr_name` text NOT NULL,
  `title` text NOT NULL,
  `statues` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`Dr_id`, `Dr_name`, `title`, `statues`) VALUES
(2020, 'Hussein', 'head', 'active'),
(2030, 'aashry', 'Dr', 'active'),
(2040, 'Ashmawy', 'DR', 'active'),
(2050, 'sara', 'Eng', 'active'),
(2070, 'name', 'Eng', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `email`
--

CREATE TABLE `email` (
  `Email_id` int(10) NOT NULL,
  `User_name` text NOT NULL,
  `password` int(20) NOT NULL,
  `Faculty_id` int(10) NOT NULL,
  `subject` text NOT NULL,
  `content` text NOT NULL,
  `Date_time` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `exam`
--

CREATE TABLE `exam` (
  `Exam_id` int(10) NOT NULL,
  `Course_id` int(10) NOT NULL,
  `Date` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `exam_schadule`
--

CREATE TABLE `exam_schadule` (
  `Schudle_id` int(10) NOT NULL,
  `Exam_id` int(10) NOT NULL,
  `Date` int(10) NOT NULL,
  `Exam_name` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `faculty`
--

CREATE TABLE `faculty` (
  `id` int(10) NOT NULL,
  `Faculty_name` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faculty`
--

INSERT INTO `faculty` (`id`, `Faculty_name`) VALUES
(1, 'Engineering'),
(2, 'Computer scince'),
(3, 'Journalism'),
(4, 'Commerce'),
(5, 'English Commerce');

-- --------------------------------------------------------

--
-- Table structure for table `faq`
--

CREATE TABLE `faq` (
  `id` int(11) NOT NULL,
  `question` text NOT NULL,
  `answer` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faq`
--

INSERT INTO `faq` (`id`, `question`, `answer`) VALUES
(1, 'I need To khnow my grades\r\n', 'You score 80'),
(2, 'i need to khnow scadule', 'shcadule is wendsday thursday suterday\r\n');

-- --------------------------------------------------------

--
-- Table structure for table `grades`
--

CREATE TABLE `grades` (
  `id` int(10) NOT NULL,
  `ref_id` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `assignment` varchar(50) NOT NULL,
  `attend` varchar(50) NOT NULL,
  `works` varchar(50) NOT NULL,
  `final` varchar(50) NOT NULL,
  `total` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `grades`
--

INSERT INTO `grades` (`id`, `ref_id`, `name`, `assignment`, `attend`, `works`, `final`, `total`) VALUES
(4, 'STU4321001', 'Student 1', 'Assignment A', '✔️', 'Done', 'Science', '80%'),
(5, 'STU4321001', 'Student 1', 'Assignment A', '❌', 'Done', 'Science', '80%'),
(8, '666666', 'sgjsg', '5', '63', '3', '3', '74'),
(9, '9855', 'sksk', '66', '8', '55', '6', '135'),
(10, '9855', 'sksk', '66', '8', '55', '6', '135'),
(11, '9855', 'sksk', '66', '8', '55', '6', '135'),
(12, '546', 'dd', '5', '5', '5', '5', '20'),
(13, '546', 'dd', '5', '5', '5', '5', '20');

-- --------------------------------------------------------

--
-- Table structure for table `library`
--

CREATE TABLE `library` (
  `id` int(11) NOT NULL,
  `courser` text NOT NULL,
  `levels` text NOT NULL,
  `books` text NOT NULL,
  `doctors` text NOT NULL,
  `year` text NOT NULL,
  `creation` text NOT NULL,
  `edit` text NOT NULL,
  `delete` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `library`
--

INSERT INTO `library` (`id`, `courser`, `levels`, `books`, `doctors`, `year`, `creation`, `edit`, `delete`) VALUES
(1, 'CS', 'level 1', 'book 1', 'doctor 1\r\n', 'Done', 'Done', 'edit', 'delete'),
(2, 'Engineer', 'Level 2', 'book 2', 'doctor 2', 'Done', 'Done', 'edit', 'delete'),
(3, 'commerce', 'Level 3', 'book 3', 'doctor 3', 'Done', 'Done', 'edit', 'delete'),
(4, 'English commerce', 'level 4', 'book 4', 'doctor 4', 'Done', 'Done', 'edit', 'delete');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `id` int(11) NOT NULL,
  `username` text NOT NULL,
  `password` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`id`, `username`, `password`) VALUES
(1, 'ziad', 'admin'),
(2, 'Noor', '123456');

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `Invoice_id` int(10) NOT NULL,
  `Payment_id` int(11) NOT NULL,
  `Issue_date` int(11) NOT NULL,
  `amount` int(11) NOT NULL,
  `statue` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `schadule`
--

CREATE TABLE `schadule` (
  `Schadule_id` int(10) NOT NULL,
  `Faculty` text NOT NULL,
  `Courses` text NOT NULL,
  `leactures` text NOT NULL,
  `sections` text NOT NULL,
  `date` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sections`
--

CREATE TABLE `sections` (
  `id` int(11) NOT NULL,
  `section_name` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sections`
--

INSERT INTO `sections` (`id`, `section_name`) VALUES
(2, 'Computer Scince'),
(3, 'Enginering'),
(4, 'Journalism'),
(5, 'Commerce'),
(6, 'English commerce\r\n');

-- --------------------------------------------------------

--
-- Table structure for table `sidebar`
--

CREATE TABLE `sidebar` (
  `Dashboard` text NOT NULL,
  `Library` text NOT NULL,
  `Account` text NOT NULL,
  `Attendance` text NOT NULL,
  `Payments` text NOT NULL,
  `Courses` text NOT NULL,
  `Scheadule` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `Total` int(11) NOT NULL,
  `Total_Payment` int(20) NOT NULL,
  `Succes_Students` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `Total`, `Total_Payment`, `Succes_Students`) VALUES
(2, 15000, 20000, 12000);

-- --------------------------------------------------------

--
-- Table structure for table `transport`
--

CREATE TABLE `transport` (
  `Transportation_id` int(10) NOT NULL,
  `Route` text NOT NULL,
  `Pickup` text NOT NULL,
  `Schadule` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `book`
--
ALTER TABLE `book`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `chatbot`
--
ALTER TABLE `chatbot`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `chatbot_reply`
--
ALTER TABLE `chatbot_reply`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`Dr_id`);

--
-- Indexes for table `faculty`
--
ALTER TABLE `faculty`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `faq`
--
ALTER TABLE `faq`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `grades`
--
ALTER TABLE `grades`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `library`
--
ALTER TABLE `library`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sections`
--
ALTER TABLE `sections`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `book`
--
ALTER TABLE `book`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `chatbot`
--
ALTER TABLE `chatbot`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=106;

--
-- AUTO_INCREMENT for table `chatbot_reply`
--
ALTER TABLE `chatbot_reply`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `Dr_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2071;

--
-- AUTO_INCREMENT for table `faculty`
--
ALTER TABLE `faculty`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `faq`
--
ALTER TABLE `faq`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `grades`
--
ALTER TABLE `grades`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `library`
--
ALTER TABLE `library`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `sections`
--
ALTER TABLE `sections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
