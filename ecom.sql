-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 15, 2024 at 11:53 AM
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
-- Database: `ecom`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admin_users`
--

INSERT INTO `admin_users` (`id`, `username`, `password`) VALUES
(1, 'admin', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `alumni_academics`
--

CREATE TABLE `alumni_academics` (
  `id` int(11) NOT NULL,
  `usertype` varchar(255) NOT NULL,
  `feedtype` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `name` varchar(255) DEFAULT NULL,
  `department` varchar(255) DEFAULT NULL,
  `graduation_year` varchar(255) DEFAULT NULL,
  `designation` varchar(255) DEFAULT NULL,
  `organization` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `parent_name` varchar(255) DEFAULT NULL,
  `child_name` varchar(255) DEFAULT NULL,
  `batch` varchar(255) DEFAULT NULL,
  `roll_number` varchar(255) DEFAULT NULL,
  `semester` varchar(255) DEFAULT NULL,
  `question_41` text DEFAULT NULL,
  `question_42` text DEFAULT NULL,
  `question_43` text DEFAULT NULL,
  `question_44` text DEFAULT NULL,
  `question_45` text DEFAULT NULL,
  `question_46` text DEFAULT NULL,
  `question_47` text DEFAULT NULL,
  `question_48` text DEFAULT NULL,
  `question_49` text DEFAULT NULL,
  `question_50` text DEFAULT NULL,
  `question_51` text DEFAULT NULL,
  `question_52` text DEFAULT NULL,
  `question_53` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `alumni_academics`
--

INSERT INTO `alumni_academics` (`id`, `usertype`, `feedtype`, `created_at`, `name`, `department`, `graduation_year`, `designation`, `organization`, `email`, `parent_name`, `child_name`, `batch`, `roll_number`, `semester`, `question_41`, `question_42`, `question_43`, `question_44`, `question_45`, `question_46`, `question_47`, `question_48`, `question_49`, `question_50`, `question_51`, `question_52`, `question_53`) VALUES
(1, 'alumni', 'Academics', '2023-07-29 14:45:50', 'Pradnya Sanjeev More', 'MCA', '2023', 'Job', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', '2', '1', '2', '3', '2', '1', '2', '3', '4', '3', '2', '1'),
(2, 'alumni', 'Academics', '2024-07-29 17:26:11', 'Shweta Nitin Gaikwad', 'MCA', '2024', 'Teacher', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', '2', '3', '2', '3', '4', '3', '4', '5', '3', '2', '3', '4'),
(3, 'alumni', 'Academics', '2024-07-30 08:49:24', 'Supriya Vijay Patil', 'MCA', '2024', 'Job', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '3', '2', '4', '5', '2', '3', '4', '2', '4', '4', '2', '4', '5');

-- --------------------------------------------------------

--
-- Table structure for table `alumni_curriculum`
--

CREATE TABLE `alumni_curriculum` (
  `id` int(11) NOT NULL,
  `usertype` varchar(255) NOT NULL,
  `feedtype` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `name` varchar(255) DEFAULT NULL,
  `department` varchar(255) DEFAULT NULL,
  `graduation_year` varchar(255) DEFAULT NULL,
  `designation` varchar(255) DEFAULT NULL,
  `organization` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `parent_name` varchar(255) DEFAULT NULL,
  `child_name` varchar(255) DEFAULT NULL,
  `batch` varchar(255) DEFAULT NULL,
  `roll_number` varchar(255) DEFAULT NULL,
  `semester` varchar(255) DEFAULT NULL,
  `question_1` text DEFAULT NULL,
  `question_2` text DEFAULT NULL,
  `question_3` text DEFAULT NULL,
  `question_4` text DEFAULT NULL,
  `question_5` text DEFAULT NULL,
  `question_6` text DEFAULT NULL,
  `question_7` text DEFAULT NULL,
  `question_8` text DEFAULT NULL,
  `question_9` text DEFAULT NULL,
  `question_10` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `alumni_curriculum`
--

INSERT INTO `alumni_curriculum` (`id`, `usertype`, `feedtype`, `created_at`, `name`, `department`, `graduation_year`, `designation`, `organization`, `email`, `parent_name`, `child_name`, `batch`, `roll_number`, `semester`, `question_1`, `question_2`, `question_3`, `question_4`, `question_5`, `question_6`, `question_7`, `question_8`, `question_9`, `question_10`) VALUES
(1, 'alumni', 'Curriculum', '2023-07-12 09:21:16', 'Shweta Nitin Gaikwad', 'Engineering', '2024', 'job', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2', '2', '2', '2', '2', '2', '2', '2', '2', '2'),
(2, 'alumni', 'Curriculum', '2024-07-29 07:51:25', 'Nikita Nitin Gaikwad', 'Engineering', '2023', 'Teacher', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', '2', '3', '4', '5', '4', '3', '2', '1', '2');

-- --------------------------------------------------------

--
-- Table structure for table `differentoption`
--

CREATE TABLE `differentoption` (
  `id` int(11) NOT NULL,
  `usertype_id` int(11) NOT NULL,
  `feedtype_id` int(11) NOT NULL,
  `question` text NOT NULL,
  `options` text NOT NULL,
  `value` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employer_curriculum`
--

CREATE TABLE `employer_curriculum` (
  `id` int(11) NOT NULL,
  `usertype` varchar(255) NOT NULL,
  `feedtype` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `name` varchar(255) DEFAULT NULL,
  `department` varchar(255) DEFAULT NULL,
  `graduation_year` varchar(255) DEFAULT NULL,
  `designation` varchar(255) DEFAULT NULL,
  `organization` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `parent_name` varchar(255) DEFAULT NULL,
  `child_name` varchar(255) DEFAULT NULL,
  `batch` varchar(255) DEFAULT NULL,
  `roll_number` varchar(255) DEFAULT NULL,
  `semester` varchar(255) DEFAULT NULL,
  `question_11` text DEFAULT NULL,
  `question_12` text DEFAULT NULL,
  `question_13` text DEFAULT NULL,
  `question_14` text DEFAULT NULL,
  `question_15` text DEFAULT NULL,
  `question_16` text DEFAULT NULL,
  `question_17` text DEFAULT NULL,
  `question_18` text DEFAULT NULL,
  `question_19` text DEFAULT NULL,
  `question_20` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `employer_curriculum`
--

INSERT INTO `employer_curriculum` (`id`, `usertype`, `feedtype`, `created_at`, `name`, `department`, `graduation_year`, `designation`, `organization`, `email`, `parent_name`, `child_name`, `batch`, `roll_number`, `semester`, `question_11`, `question_12`, `question_13`, `question_14`, `question_15`, `question_16`, `question_17`, `question_18`, `question_19`, `question_20`) VALUES
(1, 'employer', 'Curriculum', '2024-08-02 07:13:58', 'Ankita Vijay Pawar', 'MBA', NULL, 'HR', 'Infosys', 'ankitapawar@gmail.com', NULL, NULL, NULL, NULL, NULL, '1', '2', '3', '5', '4', '3', '2', '3', '4', '2'),
(2, 'employer', 'Curriculum', '2024-08-02 07:41:53', 'Dhanashri Amit Ghadage', 'MBA', NULL, 'HR', 'TCS', 'dhanughadage@gmail.com', NULL, NULL, NULL, NULL, NULL, '1', '3', '2', '4', '1', '5', '3', '4', '2', '4'),
(3, 'employer', 'Curriculum', '2024-08-02 07:47:02', 'Nikita Nitin Gaikwad', 'MCA', NULL, 'HR', 'Wipro', 'nikitagaikwad@gmail.com', NULL, NULL, NULL, NULL, NULL, '3', '4', '3', '5', '2', '4', '2', ' 5', '1', '1'),
(4, 'employer', 'Curriculum', '2024-08-02 09:17:25', 'Anuja Sunil Gaikwad', 'MBA', NULL, 'HR', 'Infosys', 'anu@810gmail.com', NULL, NULL, NULL, NULL, NULL, '2', '1', '3', '2', '5', '2', '1', '3', '4', '1');

-- --------------------------------------------------------

--
-- Table structure for table `facultydepartment`
--

CREATE TABLE `facultydepartment` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `facultydepartment`
--

INSERT INTO `facultydepartment` (`id`, `name`) VALUES
(1, 'MBA'),
(3, 'MCA'),
(4, 'Engineering');

-- --------------------------------------------------------

--
-- Table structure for table `facultylogin`
--

CREATE TABLE `facultylogin` (
  `id` int(11) NOT NULL,
  `department_id` int(11) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `facultylogin`
--

INSERT INTO `facultylogin` (`id`, `department_id`, `fullname`, `username`, `password`) VALUES
(1, 1, 'Shweta Gaikwad', 'Shwet', '123'),
(2, 4, 'Pradnya Sanjeev More', 'Pradnyamca', '123');

-- --------------------------------------------------------

--
-- Table structure for table `feedback_academics`
--

CREATE TABLE `feedback_academics` (
  `id` int(11) NOT NULL,
  `usertype` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `question_41` varchar(255) DEFAULT NULL,
  `question_42` varchar(255) DEFAULT NULL,
  `question_43` varchar(255) DEFAULT NULL,
  `question_44` varchar(255) DEFAULT NULL,
  `question_45` varchar(255) DEFAULT NULL,
  `question_46` varchar(255) DEFAULT NULL,
  `question_47` varchar(255) DEFAULT NULL,
  `question_48` varchar(255) DEFAULT NULL,
  `question_49` varchar(255) DEFAULT NULL,
  `question_50` varchar(255) DEFAULT NULL,
  `question_51` varchar(255) DEFAULT NULL,
  `question_52` varchar(255) DEFAULT NULL,
  `question_53` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `feedback_curriculum`
--

CREATE TABLE `feedback_curriculum` (
  `id` int(11) NOT NULL,
  `usertype` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `question_21` varchar(255) DEFAULT NULL,
  `question_22` varchar(255) DEFAULT NULL,
  `question_23` varchar(255) DEFAULT NULL,
  `question_24` varchar(255) DEFAULT NULL,
  `question_25` varchar(255) DEFAULT NULL,
  `question_26` varchar(255) DEFAULT NULL,
  `question_27` varchar(255) DEFAULT NULL,
  `question_28` varchar(255) DEFAULT NULL,
  `question_29` varchar(255) DEFAULT NULL,
  `question_30` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `feedtype`
--

CREATE TABLE `feedtype` (
  `id` int(11) NOT NULL,
  `usertype_id` int(11) NOT NULL,
  `feedtype` varchar(255) NOT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `start_date` date NOT NULL,
  `end_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedtype`
--

INSERT INTO `feedtype` (`id`, `usertype_id`, `feedtype`, `status`, `start_date`, `end_date`) VALUES
(1, 1, 'Curriculum', 'active', '2024-08-05', '2024-08-07'),
(2, 1, 'Academics', 'active', '2024-08-10', '2024-08-13'),
(3, 2, 'Curriculum', 'active', '2024-08-02', '2024-08-06'),
(4, 2, 'Academics', 'active', '0000-00-00', '0000-00-00'),
(5, 5, 'Curriculum', 'active', '2024-07-30', '2024-08-05'),
(6, 5, 'Academics', 'active', '2024-07-24', '2024-08-05'),
(7, 5, 'Institutional', 'active', '0000-00-00', '0000-00-00'),
(8, 3, 'Curriculum', 'active', '2024-08-02', '2024-08-05'),
(9, 4, 'Curriculum', 'active', '0000-00-00', '0000-00-00'),
(10, 3, 'Academics', 'active', '0000-00-00', '0000-00-00'),
(11, 4, 'Academics', 'active', '0000-00-00', '0000-00-00');

-- --------------------------------------------------------

--
-- Table structure for table `form`
--

CREATE TABLE `form` (
  `id` int(11) NOT NULL,
  `usertype_id` int(11) NOT NULL,
  `feedtype_id` int(11) NOT NULL,
  `question` text NOT NULL,
  `options` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `form`
--

INSERT INTO `form` (`id`, `usertype_id`, `feedtype_id`, `question`, `options`) VALUES
(9, 1, 0, 'x', 'a:1:{i:0;s:1:\"x\";}'),
(12, 1, 1, 'how are you', 'a:1:{i:0;s:1:\"a\";}'),
(19, 1, 0, 'fxf', 'a:5:{i:0;s:2:\"sx\";i:1;s:1:\"s\";i:2;s:2:\"fd\";i:3;s:2:\"dg\";i:4;s:2:\"re\";}'),
(35, 1, 0, 'what are you doing?', 'a:2:{i:0;s:7:\"nothing\";i:1;s:7:\"playing\";}'),
(36, 1, 0, 'how are you', 'a:2:{i:0;s:2:\"no\";i:1;s:3:\"yes\";}'),
(37, 2, 0, 'how are you', 'a:1:{i:0;s:4:\"fsfs\";}'),
(38, 1, 0, 'sdf', 'a:1:{i:0;s:3:\"sss\";}'),
(39, 5, 0, 's', 'a:1:{i:0;s:1:\"s\";}'),
(40, 2, 0, 'What is your name?', 'a:2:{i:0;s:6:\"nikita\";i:1;s:7:\"pradnya\";}'),
(41, 2, 0, 'What is your name?', 'a:2:{i:0;s:6:\"nikita\";i:1;s:7:\"pradnya\";}'),
(42, 1, 0, 'What is your name?', 'a:0:{}'),
(43, 2, 0, 'What is your name?', 'a:0:{}'),
(44, 2, 0, 'What is your name?', 'a:0:{}'),
(45, 1, 0, 'qwerty', 'a:0:{}'),
(46, 1, 2, 'how are you', 'a:1:{i:0;s:5:\"11111\";}'),
(47, 2, 4, 'how are you', 'a:1:{i:0;s:5:\"11111\";}'),
(48, 2, 4, 'what are you doing?', 'a:1:{i:0;s:5:\"22222\";}'),
(49, 2, 3, 'how are you', 'a:1:{i:0;s:6:\"qqqqqq\";}'),
(50, 2, 4, 'dssdsd', 'a:0:{}'),
(51, 1, 2, 'how are you', 'a:0:{}'),
(52, 2, 3, 'how are you', 'a:0:{}');

-- --------------------------------------------------------

--
-- Table structure for table `form1`
--

CREATE TABLE `form1` (
  `id` int(11) NOT NULL,
  `usertype_id` int(11) NOT NULL,
  `feedtype_id` int(11) NOT NULL,
  `question` text NOT NULL,
  `options` text NOT NULL,
  `option_values` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `form1`
--

INSERT INTO `form1` (`id`, `usertype_id`, `feedtype_id`, `question`, `options`, `option_values`) VALUES
(1, 1, 1, 'how are you', 'a:3:{i:0;s:5:\"11111\";i:1;s:5:\"22222\";i:2;s:5:\"33333\";}', 'a:3:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";}'),
(2, 5, 6, 'dssdsd', 'a:2:{i:0;s:5:\"11111\";i:1;s:5:\"22222\";}', 'a:2:{i:0;s:1:\"1\";i:1;s:1:\"2\";}'),
(3, 5, 6, 'what are you doing?', 'a:3:{i:0;s:4:\"1111\";i:1;s:3:\"222\";i:2;s:3:\"333\";}', 'a:3:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";}'),
(4, 2, 4, 'how are you', 'a:1:{i:0;s:2:\"dd\";}', 'a:1:{i:0;s:1:\"1\";}'),
(5, 2, 3, 'how are you', 'a:1:{i:0;s:6:\"shweta\";}', 'a:1:{i:0;s:1:\"1\";}'),
(6, 5, 6, 'how are you', 'a:1:{i:0;s:5:\"11111\";}', 'a:1:{i:0;s:2:\"dd\";}');

-- --------------------------------------------------------

--
-- Table structure for table `notes`
--

CREATE TABLE `notes` (
  `id` int(11) NOT NULL,
  `usertype_id` int(11) NOT NULL,
  `feedtype_id` int(11) NOT NULL,
  `note` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `notes`
--

INSERT INTO `notes` (`id`, `usertype_id`, `feedtype_id`, `note`) VALUES
(1, 2, 3, '5 - Excellent  4 - Very Good  3 - Good  2 - Satisfactory  1 - Poor'),
(7, 4, 9, '	5 - Excellent 4 - Very Good 3 - Good 2 - Satisfactory 1 - Poor'),
(8, 3, 8, '5 - Excellent 4 - Very Good 3 - Good 2 - Satisfactory 1 - Poor'),
(9, 1, 1, '5 - Excellent 4 - Very Good 3 - Good 2 - Satisfactory 1 - Poor'),
(10, 1, 2, '5 - Excellent 4 - Very Good 3 - Good 2 - Satisfactory 1 - Poor');

-- --------------------------------------------------------

--
-- Table structure for table `parent_curriculum`
--

CREATE TABLE `parent_curriculum` (
  `id` int(11) NOT NULL,
  `usertype` varchar(255) NOT NULL,
  `feedtype` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `name` varchar(255) DEFAULT NULL,
  `department` varchar(255) DEFAULT NULL,
  `graduation_year` varchar(255) DEFAULT NULL,
  `designation` varchar(255) DEFAULT NULL,
  `organization` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `parent_name` varchar(255) DEFAULT NULL,
  `child_name` varchar(255) DEFAULT NULL,
  `batch` varchar(255) DEFAULT NULL,
  `roll_number` varchar(255) DEFAULT NULL,
  `semester` varchar(255) DEFAULT NULL,
  `question_21` text DEFAULT NULL,
  `question_22` text DEFAULT NULL,
  `question_23` text DEFAULT NULL,
  `question_24` text DEFAULT NULL,
  `question_25` text DEFAULT NULL,
  `question_26` text DEFAULT NULL,
  `question_27` text DEFAULT NULL,
  `question_28` text DEFAULT NULL,
  `question_29` text DEFAULT NULL,
  `question_30` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `parent_curriculum`
--

INSERT INTO `parent_curriculum` (`id`, `usertype`, `feedtype`, `created_at`, `name`, `department`, `graduation_year`, `designation`, `organization`, `email`, `parent_name`, `child_name`, `batch`, `roll_number`, `semester`, `question_21`, `question_22`, `question_23`, `question_24`, `question_25`, `question_26`, `question_27`, `question_28`, `question_29`, `question_30`) VALUES
(1, 'parent', 'Curriculum', '2024-07-28 09:24:13', NULL, 'MBA', NULL, NULL, NULL, 'shwetan21cs@gmail.com', 'nitin', 'shweta', '2021', NULL, NULL, '1', '1', '1', '2', '2', '2', '1', '3', '3', '4'),
(2, 'parent', 'Curriculum', '2024-08-02 17:15:40', NULL, 'MCA', NULL, NULL, NULL, 'nitingaikwad@gmail.com', 'Nitin Narayan Gaikwad', 'Nikita Nitin Gaikwad', '2024', NULL, NULL, '3', '4', '3', '2', '3', '5', '1', '3', '4', '5');

-- --------------------------------------------------------

--
-- Table structure for table `sameoption`
--

CREATE TABLE `sameoption` (
  `id` int(11) NOT NULL,
  `usertype_id` int(11) NOT NULL,
  `feedtype_id` int(11) NOT NULL,
  `question` text NOT NULL,
  `options` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `sameoption`
--

INSERT INTO `sameoption` (`id`, `usertype_id`, `feedtype_id`, `question`, `options`) VALUES
(1, 1, 1, 'Curriculum is focused on recent advances in technology', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(2, 1, 1, 'Provide necessary technical skills to face the industry', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(3, 1, 1, 'Encompassed job oriented content that will help in getting a job', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(4, 1, 1, 'Provided the knowledge that is to be required.', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(5, 1, 1, 'Extended an opportunity to develop personality, communication & leadership skills', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(6, 1, 1, 'Facilitated to improve students ability to formulate, analyze and solve problems', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(7, 1, 1, 'Inculcated necessary values to have a concern for the society', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(8, 1, 1, 'Expanded students understanding on the ethical and environmental issues concerning engineering in', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(9, 1, 1, 'The laboratory enhanced students understanding of the concepts', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(10, 1, 1, 'The laboratory enabled students to apply the learnt theory practically', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(11, 2, 3, 'Curriculum is focused on recent advances in technology', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(12, 2, 3, 'Provide necessary technical skills to face the industry', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(13, 2, 3, 'Encompassed job oriented content that will help in getting a job', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(14, 2, 3, 'Provided the knowledge that is to be required.', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(15, 2, 3, 'Extended an opportunity to develop personality, communication & leadership skills', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(16, 2, 3, 'Facilitated to improve students ability to formulate, analyze and solve problems', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(17, 2, 3, 'Inculcated necessary values to have a concern for the society', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(18, 2, 3, 'Expanded students understanding on the ethical and environmental issues concerning engineering in', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:2:\" 5\";}'),
(19, 2, 3, 'The laboratory enhanced students understanding of the concepts', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(20, 2, 3, 'The laboratory enabled students to apply the learnt theory practically', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(21, 3, 8, 'Curriculum is focused on recent advances in technology', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(22, 3, 8, 'Provide necessary technical skills to face the industry', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(23, 3, 8, 'Encompassed job oriented content that will help in getting a job', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(24, 3, 8, 'Provided the knowledge that is to be required.', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(25, 3, 8, 'Extended an opportunity to develop personality, communication & leadership skills', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(26, 3, 8, 'Facilitated to improve students ability to formulate, analyze and solve problems', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(27, 3, 8, 'Inculcated necessary values to have a concern for the society', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(28, 3, 8, 'Expanded students understanding on the ethical and environmental issues concerning engineering in', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(29, 3, 8, 'The laboratory enhanced students understanding of the concepts', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(30, 3, 8, 'The laboratory enabled students to apply the learnt theory practically', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(31, 4, 9, 'Curriculum is focused on recent advances in technology', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(32, 4, 9, 'Provide necessary technical skills to face the industry', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(33, 4, 9, 'Encompassed job oriented content that will help in getting a job', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(34, 4, 9, 'Provided the knowledge that is to be required.', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(35, 4, 9, 'Extended an opportunity to develop personality, communication & leadership skills', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(36, 4, 9, 'Facilitated to improve students ability to formulate, analyze and solve problems', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(37, 4, 9, 'Inculcated necessary values to have a concern for the society', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(38, 4, 9, 'Expanded students understanding on the ethical and environmental issues concerning engineering in', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(39, 4, 9, 'The laboratory enhanced students understanding of the concepts', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(40, 4, 9, 'The laboratory enabled students to apply the learnt theory practically', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(41, 1, 2, 'Admission Procedure', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(42, 1, 2, 'Fee structure', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(43, 1, 2, 'Environment', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(44, 1, 2, 'Infrastructure and Lab facilities', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(45, 1, 2, 'Faculty', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(46, 1, 2, 'Project Guidance', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(47, 1, 2, 'Quality of support material', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(48, 1, 2, 'Training & Placement', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(49, 1, 2, 'Library', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(50, 1, 2, 'Canteen Facilities', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(51, 1, 2, 'Hostel Facilities', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(52, 1, 2, 'Overall Rating of the University', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(53, 1, 2, 'Alumni Association/ Network of Old friends.', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(54, 2, 4, 'Knowledge based on curriculum', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(55, 2, 4, 'Communication Skill', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(56, 2, 4, 'Management Skill', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(57, 2, 4, 'Contribution in development of Organization/Nation', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(58, 2, 4, 'Instruction/Teaching capability', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(59, 2, 4, 'Overall behavior with colleagues/students ,People', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(60, 2, 4, 'Leadership Qualities & Decision Making', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(61, 2, 4, 'Follows ethics and principles in profession/job', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(62, 3, 10, 'Are you satisfied with the quality of teaching offered by the college?', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(63, 3, 10, 'Are you satisfied with the student discipline of the Institute?', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(64, 3, 10, 'Are you satisfied with the examination system adopted in the Institute?', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(65, 3, 10, 'Does your ward/institute regularly inform you about his/her performance?', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(66, 3, 10, 'The extent to which facilities of YTC satisfies you?', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(67, 3, 10, 'Are the faculty/Wardens/Heads appraising you about your ward?', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(68, 3, 10, 'Does the institute charge any extra fees other than as per government rate?', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(69, 4, 11, 'The system followed by the college for the design and development of curriculum is effective.', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(70, 4, 11, 'The curriculum has been updated from time to time and followed by the college.', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(71, 4, 11, 'Student centered learning resources are available in the college', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(72, 4, 11, 'The class work is taking place as per schedule', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(73, 4, 11, 'The facilities of central Library are adequate', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(74, 4, 11, 'The teachers, students are encouraged to organize, participate in seminars/workshops/symposia/conferences.', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(75, 4, 11, 'The teachers are encouraged to establish linkage with other institutions, take-up consultancy services.', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(76, 4, 11, 'The evaluation system followed by the college is effective.', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(77, 4, 11, 'The labs are adequately equipped', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(78, 4, 11, 'The infrastructure available in the college is adequate.', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(79, 4, 11, 'The administration is sincerely putting efforts for the development of the institution.', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(80, 4, 11, 'The MoUs entered by the college enhance the scope for mutual co-operation with institutions and research organizations of repute.', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(81, 4, 11, 'The faculties are given freedom to express their opinion.', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(82, 4, 11, 'The IQAC is working well for promoting quality in the institution.', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(83, 4, 11, 'The College is providing adequate opportunities and support to the faculty and their family members.', 'a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}'),
(84, 5, 5, 'Curriculum is focused on recent advances in technology', 'a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;}'),
(85, 5, 5, 'Provide necessary technical skills to face the industry', 'a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;}'),
(86, 5, 5, 'Encompassed job oriented content that will help in getting a job', 'a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;}'),
(87, 5, 5, 'Provided the knowledge that is to be required.', 'a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;}'),
(88, 5, 5, 'Extended an opportunity to develop personality, communication & leadership skills', 'a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;}'),
(89, 5, 5, 'Facilitated to improve students ability to formulate, analyze and solve problems', 'a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;}'),
(90, 5, 5, 'Inculcated necessary values to have a concern for the society', 'a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;}'),
(91, 5, 5, 'Expanded students understanding on the ethical and environmental issues concerning engineering in society', 'a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;}'),
(92, 5, 5, 'The laboratory enhanced students understanding of the concepts', 'a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;}'),
(93, 5, 5, 'The laboratory enabled students to apply the learnt theory practically', 'a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;}');

-- --------------------------------------------------------

--
-- Table structure for table `studentdepartment`
--

CREATE TABLE `studentdepartment` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `studentdepartment`
--

INSERT INTO `studentdepartment` (`id`, `name`) VALUES
(1, 'Engineering'),
(2, 'MCA-1'),
(3, 'MBA'),
(4, 'Pharmacy');

-- --------------------------------------------------------

--
-- Table structure for table `studentlogin`
--

CREATE TABLE `studentlogin` (
  `id` int(11) NOT NULL,
  `department` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `studentlogin`
--

INSERT INTO `studentlogin` (`id`, `department`, `username`, `password`) VALUES
(1, 'MCA', 'MCA1', 'mca@123'),
(3, 'MBA', 'MBA', 'mba@456'),
(4, 'Engineering', 'Engineering', 'eng@789'),
(6, 'Pharmacy', 'pharm', '123');

-- --------------------------------------------------------

--
-- Table structure for table `stud_acaddetails`
--

CREATE TABLE `stud_acaddetails` (
  `id` int(11) NOT NULL,
  `department` varchar(255) DEFAULT NULL,
  `division` varchar(255) DEFAULT NULL,
  `semester` varchar(255) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `usertype`
--

CREATE TABLE `usertype` (
  `id` int(11) NOT NULL,
  `usertype` varchar(255) NOT NULL,
  `status` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `usertype`
--

INSERT INTO `usertype` (`id`, `usertype`, `status`) VALUES
(1, 'Alumni', 1),
(2, 'Employer', 1),
(3, 'Parent', 1),
(4, 'Faculty', 1),
(5, 'Student', 1),
(6, 'Non-Teaching Staff', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `alumni_academics`
--
ALTER TABLE `alumni_academics`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `alumni_curriculum`
--
ALTER TABLE `alumni_curriculum`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `differentoption`
--
ALTER TABLE `differentoption`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usertype_id` (`usertype_id`),
  ADD KEY `feedtype_id` (`feedtype_id`);

--
-- Indexes for table `employer_curriculum`
--
ALTER TABLE `employer_curriculum`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `facultydepartment`
--
ALTER TABLE `facultydepartment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `facultylogin`
--
ALTER TABLE `facultylogin`
  ADD PRIMARY KEY (`id`),
  ADD KEY `department_id` (`department_id`);

--
-- Indexes for table `feedback_academics`
--
ALTER TABLE `feedback_academics`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback_curriculum`
--
ALTER TABLE `feedback_curriculum`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedtype`
--
ALTER TABLE `feedtype`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `form`
--
ALTER TABLE `form`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `form1`
--
ALTER TABLE `form1`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notes`
--
ALTER TABLE `notes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usertype_id` (`usertype_id`),
  ADD KEY `feedtype_id` (`feedtype_id`);

--
-- Indexes for table `parent_curriculum`
--
ALTER TABLE `parent_curriculum`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sameoption`
--
ALTER TABLE `sameoption`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `studentdepartment`
--
ALTER TABLE `studentdepartment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `studentlogin`
--
ALTER TABLE `studentlogin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stud_acaddetails`
--
ALTER TABLE `stud_acaddetails`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `usertype`
--
ALTER TABLE `usertype`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `alumni_academics`
--
ALTER TABLE `alumni_academics`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `alumni_curriculum`
--
ALTER TABLE `alumni_curriculum`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `differentoption`
--
ALTER TABLE `differentoption`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employer_curriculum`
--
ALTER TABLE `employer_curriculum`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `facultydepartment`
--
ALTER TABLE `facultydepartment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `facultylogin`
--
ALTER TABLE `facultylogin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `feedback_academics`
--
ALTER TABLE `feedback_academics`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `feedback_curriculum`
--
ALTER TABLE `feedback_curriculum`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `feedtype`
--
ALTER TABLE `feedtype`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `form`
--
ALTER TABLE `form`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `form1`
--
ALTER TABLE `form1`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `notes`
--
ALTER TABLE `notes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `parent_curriculum`
--
ALTER TABLE `parent_curriculum`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `sameoption`
--
ALTER TABLE `sameoption`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=94;

--
-- AUTO_INCREMENT for table `studentdepartment`
--
ALTER TABLE `studentdepartment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `studentlogin`
--
ALTER TABLE `studentlogin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `stud_acaddetails`
--
ALTER TABLE `stud_acaddetails`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `usertype`
--
ALTER TABLE `usertype`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `differentoption`
--
ALTER TABLE `differentoption`
  ADD CONSTRAINT `differentoption_ibfk_1` FOREIGN KEY (`usertype_id`) REFERENCES `usertype` (`id`),
  ADD CONSTRAINT `differentoption_ibfk_2` FOREIGN KEY (`feedtype_id`) REFERENCES `feedtype` (`id`);

--
-- Constraints for table `facultylogin`
--
ALTER TABLE `facultylogin`
  ADD CONSTRAINT `facultylogin_ibfk_1` FOREIGN KEY (`department_id`) REFERENCES `facultydepartment` (`id`);

--
-- Constraints for table `notes`
--
ALTER TABLE `notes`
  ADD CONSTRAINT `notes_ibfk_1` FOREIGN KEY (`usertype_id`) REFERENCES `usertype` (`id`),
  ADD CONSTRAINT `notes_ibfk_2` FOREIGN KEY (`feedtype_id`) REFERENCES `feedtype` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
