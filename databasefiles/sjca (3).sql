-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 25, 2023 at 09:48 AM
-- Server version: 10.4.17-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sjca`
--

-- --------------------------------------------------------

--
-- Table structure for table `admission_portal`
--

CREATE TABLE `admission_portal` (
  `id` int(11) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `age` varchar(255) NOT NULL,
  `date_of_birth` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `state_of_origin` varchar(255) NOT NULL,
  `lga` varchar(255) NOT NULL,
  `nationality` varchar(255) NOT NULL,
  `religion` varchar(255) NOT NULL,
  `name_of_school` varchar(255) NOT NULL,
  `school_address` varchar(255) NOT NULL,
  `present_class` varchar(255) NOT NULL,
  `class_seeking` varchar(255) NOT NULL,
  `class_obtained` varchar(255) NOT NULL,
  `department` varchar(255) NOT NULL,
  `parent_name` varchar(255) NOT NULL,
  `home_address` varchar(255) NOT NULL,
  `telephone` varchar(255) NOT NULL,
  `father_occupation` varchar(255) NOT NULL,
  `mother_occupation` varchar(255) NOT NULL,
  `guardian_occupation` varchar(255) NOT NULL,
  `sickness` varchar(255) NOT NULL,
  `method_sickness` varchar(255) NOT NULL,
  `attestation_name` varchar(255) NOT NULL,
  `date_attestation` varchar(255) NOT NULL,
  `picture` text CHARACTER SET latin1 NOT NULL,
  `prev_result` text CHARACTER SET latin1 NOT NULL,
  `signature` text CHARACTER SET latin1 NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `class`
--

CREATE TABLE `class` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `class`
--

INSERT INTO `class` (`id`, `title`) VALUES
(1, 'JSS1A'),
(2, 'JSS1B'),
(3, 'JSS2A'),
(4, 'JSS2B');

-- --------------------------------------------------------

--
-- Table structure for table `class_average`
--

CREATE TABLE `class_average` (
  `id` int(11) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `sess` varchar(255) NOT NULL,
  `term` varchar(255) NOT NULL,
  `total` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `class_average`
--

INSERT INTO `class_average` (`id`, `subject`, `sess`, `term`, `total`, `class`) VALUES
(1, 'BASIC SCIENCE AND TECH 1(BASIC SCIENCE)', '2023 / 2024', 'First Term', '59', 'JSS2'),
(2, 'BASIC SCIENCE AND TECH 2(BASIC TECH)', '2023 / 2024', 'First Term', '41', 'JSS2'),
(3, 'BASIC SCIENCE AND TECH 3(COMPUTER STD)', '2023 / 2024', 'Third Term', '56', 'JSS2'),
(4, 'BASIC SCIENCE AND TECH 4(PHE)', '2023 / 2024', 'First Term', '47', 'JSS2'),
(5, 'BUSINESS STUDIES', '2023 / 2024', 'First Term', '46', 'JSS2'),
(6, 'C C A 1(FINE ART)', '2023 / 2024', 'Third Term', '55', 'JSS2'),
(7, 'C C A 2 (MUSIC)', '2023 / 2024', 'First Term', '57', 'JSS2'),
(8, 'ENGLISH', '2023 / 2024', 'Third Term', '60', 'JSS2'),
(9, 'FRENCH', '2023 / 2024', 'First Term', '52', 'JSS2'),
(10, 'HISTORY', '2023 / 2024', 'Third Term', '45', 'JSS2'),
(11, 'MATHEMATICS', '2023 / 2024', 'First Term', '61', 'JSS2'),
(12, 'PREVOCATIONAL STUDIES 1 (AGRIC SCIENCE)', '2023 / 2024', 'Third Term', '60', 'JSS2'),
(13, 'PREVOCATIONAL STUDIES 2 (HOME ECONOMICS)', '2023 / 2024', 'First Term', '44', 'JSS2'),
(14, 'RELIGION AND NATIONAL VALUES 1(CRS)', '2023 / 2024', 'Third Term', '58', 'JSS2'),
(15, 'RELIGION AND NATIONAL VALUES 2(NATIONALS VALUES)', '2023 / 2024', 'First Term', '57', 'JSS2'),
(16, 'YORUBA', '2023 / 2024', 'First Term', '39', 'JSS2'),
(17, 'BASIC SCIENCE AND TECH 1(BASIC SCIENCE)', '2023 / 2024', 'Second Term', '59', 'JSS2'),
(18, 'BASIC SCIENCE AND TECH 2(BASIC TECH)', '2023 / 2024', 'Second Term', '52', 'JSS2'),
(19, 'BASIC SCIENCE AND TECH 3(COMPUTER STD)', '2023 / 2024', 'Third Term', '56', 'JSS2'),
(20, 'BASIC SCIENCE AND TECH 4(PHE)', '2023 / 2024', 'Second Term', '57', 'JSS2'),
(21, 'BUSINESS STUDIES', '2023 / 2024', 'Second Term', '52', 'JSS2'),
(22, 'C C A 1(FINE ART)', '2023 / 2024', 'Third Term', '55', 'JSS2'),
(23, 'C C A 2 (MUSIC)', '2023 / 2024', 'Second Term', '55', 'JSS2'),
(24, 'ENGLISH', '2023 / 2024', 'Third Term', '60', 'JSS2'),
(25, 'FRENCH', '2023 / 2024', 'Second Term', '65', 'JSS2'),
(26, 'HISTORY', '2023 / 2024', 'Third Term', '45', 'JSS2'),
(27, 'MATHEMATICS', '2023 / 2024', 'Second Term', '62', 'JSS2'),
(28, 'PREVOCATIONAL STUDIES 1 (AGRIC SCIENCE)', '2023 / 2024', 'Third Term', '60', 'JSS2'),
(29, 'PREVOCATIONAL STUDIES 2 (HOME ECONOMICS)', '2023 / 2024', 'Second Term', '60', 'JSS2'),
(30, 'RELIGION AND NATIONAL VALUES 1(CRS)', '2023 / 2024', 'Third Term', '58', 'JSS2'),
(31, 'RELIGION AND NATIONAL VALUES 2(NATIONALS VALUES)', '2023 / 2024', 'Second Term', '60', 'JSS2'),
(32, 'YORUBA', '2023 / 2024', 'Second Term', '53', 'JSS2'),
(33, 'BASIC SCIENCE AND TECH 1(BASIC SCIENCE)', '2023 / 2024', 'Third Term', '60', 'JSS2'),
(34, 'BASIC SCIENCE AND TECH 2(BASIC TECH)', '2023 / 2024', 'Third Term', '48', 'JSS2'),
(35, 'BASIC SCIENCE AND TECH 3(COMPUTER STD)', '2023 / 2024', 'Third Term', '56', 'JSS2'),
(36, 'BASIC SCIENCE AND TECH 4(PHE)', '2023 / 2024', 'Third Term', '57', 'JSS2'),
(37, 'BUSINESS STUDIES', '2023 / 2024', 'Third Term', '50', 'JSS2'),
(38, 'C C A 1(FINE ART)', '2023 / 2024', 'Third Term', '55', 'JSS2'),
(39, 'C C A 2 (MUSIC)', '2023 / 2024', 'Third Term', '54', 'JSS2'),
(40, 'ENGLISH', '2023 / 2024', 'Third Term', '60', 'JSS2'),
(41, 'FRENCH', '2023 / 2024', 'Third Term', '60', 'JSS2'),
(42, 'HISTORY', '2023 / 2024', 'Third Term', '45', 'JSS2'),
(43, 'MATHEMATICS', '2023 / 2024', 'Third Term', '61', 'JSS2'),
(44, 'PREVOCATIONAL STUDIES 1 (AGRIC SCIENCE)', '2023 / 2024', 'Third Term', '60', 'JSS2'),
(45, 'PREVOCATIONAL STUDIES 2 (HOME ECONOMICS)', '2023 / 2024', 'Third Term', '55', 'JSS2'),
(46, 'RELIGION AND NATIONAL VALUES 1(CRS)', '2023 / 2024', 'Third Term', '58', 'JSS2'),
(47, 'RELIGION AND NATIONAL VALUES 2(NATIONALS VALUES)', '2023 / 2024', 'Third Term', '61', 'JSS2'),
(48, 'YORUBA', '2023 / 2024', 'Third Term', '55', 'JSS2'),
(49, 'BIOLOGY', '2023 / 2024', 'First Term', '63', 'SSS1'),
(50, 'PHYSICS', '2023 / 2024', 'First Term', '66', 'SSS1'),
(51, 'CHEMISTRY', '2023 / 2024', 'First Term', '57', 'SSS1'),
(52, 'MATHEMATICS', '2023 / 2024', 'First Term', '65', 'SSS1'),
(53, 'ENGLISH', '2023 / 2024', 'First Term', '59', 'SSS1');

-- --------------------------------------------------------

--
-- Table structure for table `class_position`
--

CREATE TABLE `class_position` (
  `id` int(11) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `sub_class` varchar(255) NOT NULL,
  `session` varchar(255) NOT NULL,
  `term` varchar(255) NOT NULL,
  `total` int(50) NOT NULL,
  `ranks` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `class_position`
--

INSERT INTO `class_position` (`id`, `fullname`, `class`, `sub_class`, `session`, `term`, `total`, `ranks`) VALUES
(1, ' OBEMBE PEACE MODUPEOLUWA ', 'JSS2', 'JSS2 ', '2023 / 2024', 'First Term', 807, '1st'),
(2, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'JSS2', 'JSS2 ', '2023 / 2024', 'First Term', 779, '2nd'),
(3, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'JSS2', 'JSS2 ', '2023 / 2024', 'Second Term', 868, '1st'),
(4, ' OBEMBE PEACE MODUPEOLUWA ', 'JSS2', 'JSS2 ', '2023 / 2024', 'Second Term', 839, '2nd'),
(5, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'JSS2', 'JSS2 ', '2023 / 2024', 'Third Term', 852, '1st'),
(6, ' OBEMBE PEACE MODUPEOLUWA ', 'JSS2', 'JSS2 ', '2023 / 2024', 'Third Term', 843, '2nd');

-- --------------------------------------------------------

--
-- Table structure for table `first_record`
--

CREATE TABLE `first_record` (
  `id` int(11) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `session` varchar(255) NOT NULL,
  `term` varchar(255) NOT NULL,
  `p_comment` varchar(255) NOT NULL,
  `t_comment` varchar(255) NOT NULL,
  `attendance` int(255) NOT NULL,
  `score` int(50) NOT NULL,
  `average` varchar(255) NOT NULL,
  `percentage` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `first_record`
--

INSERT INTO `first_record` (`id`, `fullname`, `gender`, `class`, `session`, `term`, `p_comment`, `t_comment`, `attendance`, `score`, `average`, `percentage`) VALUES
(1, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2 ', '2023 / 2024', 'First Term', 'TRY TO BE ATTENTIVE IN CLASS', 'PUT MORE EFFORT', 121, 779, '48.7', '48.69'),
(2, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2 ', '2023 / 2024', 'First Term', 'TRY TO BE ATTENTIVE IN CLASS', 'PUT MORE EFFORT', 121, 807, '50.4', '50.44'),
(3, 'ABIODUN ADEOLA RACHAEL ', 'Female ', 'SSS1 ', '2023 / 2024', 'First Term', 'TRY TO BE ATTENTIVE IN CLASS', 'VERY GOOD RESULT', 121, 320, '64.0', '64.00'),
(4, 'JIMOH KABIRAT DAMILOLA ', 'Female ', 'SSS3 ', '2023 / 2024', 'First Term', 'EXCELLENT RESULTS', 'PUT MORE EFFORT', 122, 46, '46.0', '46.00'),
(5, 'ADENIYI BOLUWATIFE OLAMILEKAN ', 'Male ', 'SSS1 ', '2023 / 2024', 'First Term', 'EXCELLENT RESULTS', 'PUT MORE EFFORT', 122, 297, '59.4', '59.40'),
(6, 'ADEJUGBE ADESEWA ELIZABETH  ', 'Female ', 'JSS1 ', '2023 / 2024', 'First Term', 'EXCELLENT RESULTS', 'PUT MORE EFFORT', 121, 55, '55.0', '55.00');

-- --------------------------------------------------------

--
-- Table structure for table `first_term_temp`
--

CREATE TABLE `first_term_temp` (
  `id` int(255) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `Term` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `first_ca` int(255) NOT NULL,
  `second_ca` int(255) NOT NULL,
  `exam` int(255) NOT NULL,
  `total` int(255) NOT NULL,
  `grade` varchar(255) NOT NULL,
  `remark` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `session` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `first_term_temp`
--

INSERT INTO `first_term_temp` (`id`, `fullname`, `gender`, `Term`, `subject`, `first_ca`, `second_ca`, `exam`, `total`, `grade`, `remark`, `class`, `session`) VALUES
(1, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'First Term', 'BASIC SCIENCE AND TECH 1(BASIC SCIENCE)', 19, 0, 45, 64, 'C', 'VERY GOOD', 'JSS2 ', '2023 / 2024'),
(2, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'First Term', 'BASIC SCIENCE AND TECH 2(BASIC TECH)', 12, 0, 27, 39, 'F', 'FAILED', 'JSS2 ', '2023 / 2024'),
(3, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'First Term', 'BASIC SCIENCE AND TECH 3(COMPUTER STD)', 8, 0, 39, 47, 'P', 'PASSED', 'JSS2 ', '2023 / 2024'),
(4, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'First Term', 'BASIC SCIENCE AND TECH 4(PHE)', 8, 0, 31, 39, 'F', 'FAILED', 'JSS2 ', '2023 / 2024'),
(5, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'First Term', 'BUSINESS STUDIES', 13, 0, 36, 49, 'P', 'PASSED', 'JSS2 ', '2023 / 2024'),
(6, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'First Term', 'C C A 1(FINE ART)', 6, 0, 39, 45, 'P', 'PASSED', 'JSS2 ', '2023 / 2024'),
(7, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'First Term', 'C C A 2 (MUSIC)', 17, 0, 35, 52, 'C', 'GOOD', 'JSS2 ', '2023 / 2024'),
(8, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'First Term', 'ENGLISH', 19, 0, 30, 49, 'P', 'PASSED', 'JSS2 ', '2023 / 2024'),
(9, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'First Term', 'MATHEMATICS', 24, 0, 42, 66, 'C', 'VERY GOOD', 'JSS2 ', '2023 / 2024'),
(10, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'First Term', 'PREVOCATIONAL STUDIES 1 (AGRIC SCIENCE)', 14, 0, 35, 49, 'P', 'PASSED', 'JSS2 ', '2023 / 2024'),
(11, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'First Term', 'PREVOCATIONAL STUDIES 2 (HOME ECONOMICS)', 12, 0, 45, 57, 'C', 'GOOD', 'JSS2 ', '2023 / 2024'),
(12, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'First Term', 'HISTORY', 15, 0, 13, 28, 'F', 'FAILED', 'JSS2 ', '2023 / 2024'),
(13, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'First Term', 'RELIGION AND NATIONAL VALUES 1(CRS)', 18, 0, 31, 49, 'P', 'PASSED', 'JSS2 ', '2023 / 2024'),
(14, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'First Term', 'RELIGION AND NATIONAL VALUES 2(NATIONALS VALUES)', 15, 0, 35, 50, 'C', 'GOOD', 'JSS2 ', '2023 / 2024'),
(15, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'First Term', 'YORUBA', 11, 0, 22, 33, 'F', 'FAILED', 'JSS2 ', '2023 / 2024'),
(16, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'First Term', 'BASIC SCIENCE AND TECH 1(BASIC SCIENCE)', 19, 0, 35, 54, 'C', 'GOOD', 'JSS2 ', '2023 / 2024'),
(17, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'First Term', 'BASIC SCIENCE AND TECH 2(BASIC TECH)', 12, 0, 30, 42, 'P', 'PASSED', 'JSS2 ', '2023 / 2024'),
(18, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'First Term', 'BASIC SCIENCE AND TECH 3(COMPUTER STD)', 14, 0, 40, 54, 'C', 'GOOD', 'JSS2 ', '2023 / 2024'),
(19, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'First Term', 'BASIC SCIENCE AND TECH 4(PHE)', 21, 0, 34, 55, 'C', 'GOOD', 'JSS2 ', '2023 / 2024'),
(20, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'First Term', 'BUSINESS STUDIES', 11, 0, 32, 43, 'P', 'PASSED', 'JSS2 ', '2023 / 2024'),
(21, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'First Term', 'C C A 1(FINE ART)', 17, 0, 35, 52, 'C', 'GOOD', 'JSS2 ', '2023 / 2024'),
(22, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'First Term', 'C C A 2 (MUSIC)', 17, 0, 44, 61, 'C', 'VERY GOOD', 'JSS2 ', '2023 / 2024'),
(23, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'First Term', 'ENGLISH', 20, 0, 42, 62, 'C', 'VERY GOOD', 'JSS2 ', '2023 / 2024'),
(24, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'First Term', 'FRENCH', 11, 0, 29, 40, 'P', 'PASSED', 'JSS2 ', '2023 / 2024'),
(25, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'First Term', 'HISTORY', 12, 0, 23, 35, 'F', 'FAILED', 'JSS2 ', '2023 / 2024'),
(26, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'First Term', 'MATHEMATICS', 16, 0, 39, 55, 'C', 'GOOD', 'JSS2 ', '2023 / 2024'),
(27, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'First Term', 'PREVOCATIONAL STUDIES 1 (AGRIC SCIENCE)', 23, 0, 41, 64, 'C', 'VERY GOOD', 'JSS2 ', '2023 / 2024'),
(28, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'First Term', 'PREVOCATIONAL STUDIES 2 (HOME ECONOMICS)', 10, 0, 20, 30, 'F', 'FAILED', 'JSS2 ', '2023 / 2024'),
(29, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'First Term', 'RELIGION AND NATIONAL VALUES 1(CRS)', 19, 0, 32, 51, 'C', 'GOOD', 'JSS2 ', '2023 / 2024'),
(30, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'First Term', 'RELIGION AND NATIONAL VALUES 2(NATIONALS VALUES)', 21, 0, 43, 64, 'C', 'VERY GOOD', 'JSS2 ', '2023 / 2024'),
(31, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'First Term', 'YORUBA', 16, 0, 29, 45, 'P', 'PASSED', 'JSS2 ', '2023 / 2024'),
(32, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'First Term', 'FRENCH', 10, 0, 53, 63, 'C', 'VERY GOOD', 'JSS2 ', '2023 / 2024'),
(33, 'ABIODUN ADEOLA RACHAEL ', 'Female ', 'First Term', 'BIOLOGY', 23, 0, 44, 67, 'B3', 'GOOD', 'SSS1 ', '2023 / 2024'),
(34, 'ABIODUN ADEOLA RACHAEL ', 'Female ', 'First Term', 'CHEMISTRY', 19, 0, 39, 58, 'C5', 'CREDIT', 'SSS1 ', '2023 / 2024'),
(35, 'ABIODUN ADEOLA RACHAEL ', 'Female ', 'First Term', 'ENGLISH', 16, 0, 31, 47, 'D7', 'PASSED', 'SSS1 ', '2023 / 2024'),
(36, 'ABIODUN ADEOLA RACHAEL ', 'Female ', 'First Term', 'MATHEMATICS', 24, 0, 46, 70, 'B2', 'VERY GOOD', 'SSS1 ', '2023 / 2024'),
(37, 'ABIODUN ADEOLA RACHAEL ', 'Female ', 'First Term', 'PHYSICS', 24, 0, 54, 78, 'A1', 'DISTINCTION', 'SSS1 ', '2023 / 2024'),
(53, 'JIMOH KABIRAT DAMILOLA ', 'Female ', 'First Term', 'BIOLOGY', 12, 0, 34, 46, 'D7', 'PASSED', 'SSS3 ', '2023 / 2024'),
(54, 'ADENIYI BOLUWATIFE OLAMILEKAN ', 'Male ', 'First Term', 'BIOLOGY', 23, 0, 36, 59, 'C5', 'CREDIT', 'SSS1 ', '2023 / 2024'),
(55, 'ADENIYI BOLUWATIFE OLAMILEKAN ', 'Male ', 'First Term', 'CHEMISTRY', 18, 0, 38, 56, 'C5', 'CREDIT', 'SSS1 ', '2023 / 2024'),
(56, 'ADENIYI BOLUWATIFE OLAMILEKAN ', 'Male ', 'First Term', 'ENGLISH', 22, 0, 48, 70, 'B2', 'VERY GOOD', 'SSS1 ', '2023 / 2024'),
(57, 'ADENIYI BOLUWATIFE OLAMILEKAN ', 'Male ', 'First Term', 'MATHEMATICS', 20, 0, 39, 59, 'C5', 'CREDIT', 'SSS1 ', '2023 / 2024'),
(58, 'ADENIYI BOLUWATIFE OLAMILEKAN ', 'Male ', 'First Term', 'PHYSICS', 16, 0, 37, 53, 'C6', 'CREDIT', 'SSS1 ', '2023 / 2024'),
(59, 'ADEJUGBE ADESEWA ELIZABETH  ', 'Female ', 'First Term', 'BASIC SCIENCE AND TECH 1(BASIC SCIENCE)', 12, 0, 43, 55, 'C', 'GOOD', 'JSS1 ', '2023 / 2024'),
(60, 'ADEJUGBE ADESEWA ELIZABETH  ', 'Female ', 'First Term', 'BASIC SCIENCE AND TECH 2(BASIC TECH)', 18, 0, 0, 18, 'F', 'FAILED', 'JSS1 ', '2023 / 2024');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `id` int(11) NOT NULL,
  `Username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  `image_url` text CHARACTER SET latin1 NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`id`, `Username`, `email`, `password`, `role`, `image_url`) VALUES
(1, 'chyke', 'ayomi', '0000', 'Admin', 'profile.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `login_history`
--

CREATE TABLE `login_history` (
  `id` int(11) NOT NULL,
  `user_name` varchar(255) NOT NULL,
  `user_id` int(11) NOT NULL,
  `login_time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `logout_time` datetime NOT NULL,
  `status` varchar(11) NOT NULL,
  `image_url` text CHARACTER SET latin1 NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `login_history`
--

INSERT INTO `login_history` (`id`, `user_name`, `user_id`, `login_time`, `logout_time`, `status`, `image_url`) VALUES
(1, 'chyke', 1, '2023-10-21 13:54:30', '0000-00-00 00:00:00', 'login', 'profile.jpeg'),
(2, 'chyke', 1, '2023-10-23 05:39:11', '0000-00-00 00:00:00', 'login', 'profile.jpeg'),
(3, 'chyke', 1, '2023-10-25 04:58:54', '0000-00-00 00:00:00', 'login', 'profile.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `principal_remark`
--

CREATE TABLE `principal_remark` (
  `id` int(255) NOT NULL,
  `remark` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `principal_remark`
--

INSERT INTO `principal_remark` (`id`, `remark`) VALUES
(1, 'EXCELLENT RESULTS'),
(2, 'TRY TO BE ATTENTIVE IN CLASS');

-- --------------------------------------------------------

--
-- Table structure for table `principal_signature`
--

CREATE TABLE `principal_signature` (
  `id` int(11) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `image_url` text CHARACTER SET latin1 NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `principal_signature`
--

INSERT INTO `principal_signature` (`id`, `owner`, `image_url`) VALUES
(1, 'Mr Pascal', 'sign2.png');

-- --------------------------------------------------------

--
-- Table structure for table `resumption`
--

CREATE TABLE `resumption` (
  `id` int(11) NOT NULL,
  `next_term` varchar(255) NOT NULL,
  `term` varchar(255) NOT NULL,
  `session` varchar(255) NOT NULL,
  `open_term` varchar(255) NOT NULL,
  `no_school_open` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `resumption`
--

INSERT INTO `resumption` (`id`, `next_term`, `term`, `session`, `open_term`, `no_school_open`) VALUES
(1, '2023-12-06', 'First Term', '2023 / 2024', '2023-10-18', 178),
(2, '2023-12-14', 'Second Term', '2023 / 2024', '2023-10-20', 190),
(3, '2024-02-29', 'Third Term', '2023 / 2024', '2023-12-15', 167);

-- --------------------------------------------------------

--
-- Table structure for table `second_record`
--

CREATE TABLE `second_record` (
  `id` int(11) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `session` varchar(255) NOT NULL,
  `term` varchar(255) NOT NULL,
  `p_comment` varchar(255) NOT NULL,
  `t_comment` varchar(255) NOT NULL,
  `score` int(50) NOT NULL,
  `attendance` int(255) NOT NULL,
  `average` varchar(255) NOT NULL,
  `percentage` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `second_record`
--

INSERT INTO `second_record` (`id`, `fullname`, `gender`, `class`, `session`, `term`, `p_comment`, `t_comment`, `score`, `attendance`, `average`, `percentage`) VALUES
(1, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2 ', '2023 / 2024', 'Second Term', 'TRY TO BE ATTENTIVE IN CLASS', 'PUT MORE EFFORT', 868, 112, '54.3', '54.25'),
(2, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2 ', '2023 / 2024', 'Second Term', 'TRY TO BE ATTENTIVE IN CLASS', 'PUT MORE EFFORT', 839, 112, '52.4', '52.44');

-- --------------------------------------------------------

--
-- Table structure for table `second_term_temp`
--

CREATE TABLE `second_term_temp` (
  `id` int(255) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `Term` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `first_ca` int(255) NOT NULL,
  `second_ca` int(255) NOT NULL,
  `exam` int(255) NOT NULL,
  `cumm` int(50) NOT NULL,
  `actual` int(50) NOT NULL,
  `term_first` int(50) NOT NULL,
  `total` int(255) NOT NULL,
  `grade` varchar(255) NOT NULL,
  `remark` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `session` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `second_term_temp`
--

INSERT INTO `second_term_temp` (`id`, `fullname`, `gender`, `Term`, `subject`, `first_ca`, `second_ca`, `exam`, `cumm`, `actual`, `term_first`, `total`, `grade`, `remark`, `class`, `session`) VALUES
(1, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'Second Term', 'BASIC SCIENCE AND TECH 1(BASIC SCIENCE)', 18, 0, 34, 58, 116, 64, 52, 'C', 'GOOD', 'JSS2 ', '2023 / 2024'),
(2, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'Second Term', 'BASIC SCIENCE AND TECH 2(BASIC TECH)', 21, 0, 39, 50, 99, 39, 60, 'C', 'GOOD', 'JSS2 ', '2023 / 2024'),
(3, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'Second Term', 'BASIC SCIENCE AND TECH 3(COMPUTER STD)', 24, 0, 45, 58, 116, 47, 69, 'C', 'GOOD', 'JSS2 ', '2023 / 2024'),
(4, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'Second Term', 'BASIC SCIENCE AND TECH 4(PHE)', 19, 0, 32, 45, 90, 39, 51, 'P', 'PASSED', 'JSS2 ', '2023 / 2024'),
(5, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'Second Term', 'BUSINESS STUDIES', 20, 0, 35, 52, 104, 49, 55, 'C', 'GOOD', 'JSS2 ', '2023 / 2024'),
(6, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'Second Term', 'C C A 1(FINE ART)', 17, 0, 37, 50, 99, 45, 54, 'C', 'GOOD', 'JSS2 ', '2023 / 2024'),
(7, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'Second Term', 'C C A 2 (MUSIC)', 12, 0, 33, 49, 97, 52, 45, 'P', 'PASSED', 'JSS2 ', '2023 / 2024'),
(8, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'Second Term', 'ENGLISH', 23, 0, 44, 58, 116, 49, 67, 'C', 'GOOD', 'JSS2 ', '2023 / 2024'),
(9, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'Second Term', 'FRENCH', 24, 0, 43, 65, 130, 63, 67, 'C', 'VERY GOOD', 'JSS2 ', '2023 / 2024'),
(10, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'Second Term', 'HISTORY', 20, 0, 41, 45, 89, 28, 61, 'P', 'PASSED', 'JSS2 ', '2023 / 2024'),
(11, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'Second Term', 'MATHEMATICS', 19, 0, 39, 62, 124, 66, 58, 'C', 'VERY GOOD', 'JSS2 ', '2023 / 2024'),
(12, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'Second Term', 'PREVOCATIONAL STUDIES 1 (AGRIC SCIENCE)', 16, 0, 37, 51, 102, 49, 53, 'C', 'GOOD', 'JSS2 ', '2023 / 2024'),
(13, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'Second Term', 'PREVOCATIONAL STUDIES 2 (HOME ECONOMICS)', 25, 0, 38, 60, 120, 57, 63, 'C', 'VERY GOOD', 'JSS2 ', '2023 / 2024'),
(14, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'Second Term', 'RELIGION AND NATIONAL VALUES 1(CRS)', 28, 0, 47, 62, 124, 49, 75, 'C', 'VERY GOOD', 'JSS2 ', '2023 / 2024'),
(15, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'Second Term', 'RELIGION AND NATIONAL VALUES 2(NATIONALS VALUES)', 16, 0, 37, 52, 103, 50, 53, 'C', 'GOOD', 'JSS2 ', '2023 / 2024'),
(16, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'Second Term', 'YORUBA', 20, 0, 49, 51, 102, 33, 69, 'C', 'GOOD', 'JSS2 ', '2023 / 2024'),
(17, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'Second Term', 'BASIC SCIENCE AND TECH 1(BASIC SCIENCE)', 19, 0, 44, 59, 117, 54, 63, 'C', 'GOOD', 'JSS2 ', '2023 / 2024'),
(18, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'Second Term', 'BASIC SCIENCE AND TECH 2(BASIC TECH)', 24, 0, 37, 52, 103, 42, 61, 'C', 'GOOD', 'JSS2 ', '2023 / 2024'),
(19, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'Second Term', 'BASIC SCIENCE AND TECH 3(COMPUTER STD)', 21, 0, 34, 55, 109, 54, 55, 'C', 'GOOD', 'JSS2 ', '2023 / 2024'),
(20, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'Second Term', 'BASIC SCIENCE AND TECH 4(PHE)', 19, 0, 39, 57, 113, 55, 58, 'C', 'GOOD', 'JSS2 ', '2023 / 2024'),
(21, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'Second Term', 'BUSINESS STUDIES', 16, 0, 35, 47, 94, 43, 51, 'P', 'PASSED', 'JSS2 ', '2023 / 2024'),
(22, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'Second Term', 'C C A 1(FINE ART)', 8, 0, 18, 39, 78, 52, 26, 'F', 'FAILED', 'JSS2 ', '2023 / 2024'),
(23, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'Second Term', 'C C A 2 (MUSIC)', 15, 0, 34, 55, 110, 61, 49, 'C', 'GOOD', 'JSS2 ', '2023 / 2024'),
(24, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'Second Term', 'ENGLISH', 21, 0, 36, 60, 119, 62, 57, 'C', 'VERY GOOD', 'JSS2 ', '2023 / 2024'),
(25, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'Second Term', 'FRENCH', 12, 0, 43, 48, 95, 40, 55, 'P', 'PASSED', 'JSS2 ', '2023 / 2024'),
(26, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'Second Term', 'HISTORY', 17, 0, 36, 44, 88, 35, 53, 'P', 'PASSED', 'JSS2 ', '2023 / 2024'),
(27, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'Second Term', 'MATHEMATICS', 19, 0, 33, 54, 107, 55, 52, 'C', 'GOOD', 'JSS2 ', '2023 / 2024'),
(28, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'Second Term', 'PREVOCATIONAL STUDIES 1 (AGRIC SCIENCE)', 18, 0, 43, 63, 125, 64, 61, 'C', 'VERY GOOD', 'JSS2 ', '2023 / 2024'),
(29, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'Second Term', 'PREVOCATIONAL STUDIES 2 (HOME ECONOMICS)', 23, 0, 34, 44, 87, 30, 57, 'P', 'PASSED', 'JSS2 ', '2023 / 2024'),
(30, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'Second Term', 'RELIGION AND NATIONAL VALUES 1(CRS)', 11, 0, 35, 49, 97, 51, 46, 'P', 'PASSED', 'JSS2 ', '2023 / 2024'),
(31, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'Second Term', 'RELIGION AND NATIONAL VALUES 2(NATIONALS VALUES)', 18, 0, 37, 60, 119, 64, 55, 'C', 'VERY GOOD', 'JSS2 ', '2023 / 2024'),
(32, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'Second Term', 'YORUBA', 19, 0, 42, 53, 106, 45, 61, 'C', 'GOOD', 'JSS2 ', '2023 / 2024');

-- --------------------------------------------------------

--
-- Table structure for table `session`
--

CREATE TABLE `session` (
  `id` int(255) NOT NULL,
  `session_one` varchar(255) NOT NULL,
  `session_two` varchar(255) NOT NULL,
  `active` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `session`
--

INSERT INTO `session` (`id`, `session_one`, `session_two`, `active`) VALUES
(1, '2023', '2024', 'Yes');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(255) NOT NULL,
  `reg_no` varchar(255) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `date_of_birth` text NOT NULL,
  `department` varchar(255) NOT NULL,
  `home_address` varchar(255) NOT NULL,
  `parent_no` varchar(255) NOT NULL,
  `basic` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `class_ref` varchar(255) NOT NULL,
  `state_of_origin` varchar(255) NOT NULL,
  `lga` varchar(255) NOT NULL,
  `image_url` text CHARACTER SET latin1 NOT NULL,
  `visible` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `reg_no`, `fullname`, `gender`, `date_of_birth`, `department`, `home_address`, `parent_no`, `basic`, `class`, `class_ref`, `state_of_origin`, `lga`, `image_url`, `visible`) VALUES
(1, 'RHS-1 /2023/2024', 'ADEJUGBE ADESEWA ELIZABETH ', 'Female', '8/1/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1A', 'Ekiti', 'Moba', 'default2.svg', 1),
(2, 'RHS-2 /2023/2024', 'ADEWALE GOODNESS DEBORAH', 'Female', '8/2/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1A', 'Ekiti', 'Moba', 'default2.svg', 1),
(3, 'RHS-3 /2023/2024', 'ADEYEMI OLUWATOBILOBA', 'Male', '8/3/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1A', 'Ekiti', 'Moba', 'default1.svg', 1),
(4, 'RHS-4 /2023/2024', 'AKINOLA SEKEMI TEMILOLA', 'Female', '8/4/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1A', 'Ekiti', 'Moba', 'default2.svg', 1),
(5, 'RHS-5 /2023/2024', 'ANIMASAHUN ABDULMALIK OLALEKAN', 'Male', '8/5/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1A', 'Ekiti', 'Moba', 'default1.svg', 1),
(6, 'RHS-6 /2023/2024', 'ANTHONY VIVIAN GRACE', 'Female', '8/6/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1A', 'Ekiti', 'Moba', 'default2.svg', 1),
(7, 'RHS-7 /2023/2024', 'ATAYERO FIREPEMI ELIZABETH', 'Female', '8/7/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1A', 'Ekiti', 'Moba', 'default2.svg', 1),
(8, 'RHS-8 /2023/2024', 'AWE ISEOLUWA ESTHER', 'Female', '8/8/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1A', 'Ekiti', 'Moba', 'default2.svg', 1),
(9, 'RHS-9 /2023/2024', 'AYEKUSEYIN OFUMUSHI', 'Male', '8/9/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1A', 'Ekiti', 'Moba', 'default1.svg', 1),
(10, 'RHS-10 /2023/2024', 'DAUDA RASHEED', 'Male', '8/10/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1A', 'Ekiti', 'Moba', 'default1.svg', 1),
(11, 'RHS-11 /2023/2024', 'DAVID DEBORAH', 'Female', '8/11/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1A', 'Ekiti', 'Moba', 'default2.svg', 1),
(12, 'RHS-12 /2023/2024', 'ESAN IBUKUNOLUWA', 'Female', '8/12/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1A', 'Ekiti', 'Moba', 'default2.svg', 1),
(13, 'RHS-13 /2023/2024', 'FOLORUNSHO OLUWAJOMILOJU', 'Female', '8/13/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1A', 'Ekiti', 'Moba', 'default2.svg', 1),
(14, 'RHS-14 /2023/2024', 'IMONIDE PRECIOUS', 'Female', '8/14/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1A', 'Ekiti', 'Moba', 'default2.svg', 1),
(15, 'RHS-15 /2023/2024', 'KOMOLAFE NIFEMI', 'Male', '8/15/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1A', 'Ekiti', 'Moba', 'default1.svg', 1),
(16, 'RHS-16 /2023/2024', 'NNAMNI PROMISE EBUBE', 'Male', '8/16/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1A', 'Ekiti', 'Moba', 'default1.svg', 1),
(17, 'RHS-17 /2023/2024', 'OJUMU ENI-IBUKUN HERITAGE', 'Female', '8/17/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1A', 'Ekiti', 'Moba', 'default2.svg', 1),
(18, 'RHS-18 /2023/2024', 'OKORIE VICTORIA CHINYE', 'Female', '2023-10-18', '', 'EDS', '2354', 'Basic7', 'JSS1', '', 'Delta', 'Obubra', 'default2.svg', 1),
(19, 'RHS-19 /2023/2024', 'OLADELE DANIEL', 'Male', '8/19/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1A', 'Ekiti', 'Moba', 'default1.svg', 1),
(20, 'RHS-20 /2023/2024', 'OLADELE PRECIOUS TOBILOBA', 'Female', '8/20/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1A', 'Ekiti', 'Moba', 'default2.svg', 1),
(21, 'RHS-21 /2023/2024', 'OLAJIDE SAMUEL', 'Male', '8/21/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1A', 'Ekiti', 'Moba', 'default1.svg', 1),
(22, 'RHS-22 /2023/2024', 'OLAOBI DARASIMI', 'Male', '8/22/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1A', 'Ekiti', 'Moba', 'default1.svg', 1),
(23, 'RHS-23 /2023/2024', 'OLAWALE ISREAL OLADELE', 'Male', '8/23/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1A', 'Ekiti', 'Moba', 'default1.svg', 1),
(24, 'RHS-24 /2023/2024', 'OLONADE TEMITOPE PEMISIRE', 'Female', '8/24/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1A', 'Ekiti', 'Moba', 'default2.svg', 1),
(25, 'RHS-25 /2023/2024', 'OLOWE OPEYEMI DORCAS', 'Female', '8/25/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1A', 'Ekiti', 'Moba', 'default2.svg', 1),
(26, 'RHS-26 /2023/2024', 'OLOWOYO TEMITOPE CHRISTIANAH', 'Female', '8/26/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1A', 'Ekiti', 'Moba', 'default2.svg', 1),
(27, 'RHS-27 /2023/2024', 'OLUWOLE PRAISE JESUTOMIYOSI', 'Female', '8/27/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1A', 'Ekiti', 'Moba', 'default2.svg', 1),
(28, 'RHS-28 /2023/2024', 'OMOTAYO TIMOTHY AYOMITIDE R.', 'Male', '8/28/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1A', 'Ekiti', 'Moba', 'default1.svg', 1),
(29, 'RHS-29 /2023/2024', 'ORIMOGUNJE MOBOLAJI SAMUEL', 'Male', '8/29/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1A', 'Ekiti', 'Moba', 'default1.svg', 1),
(30, 'RHS-30 /2023/2024', 'OYENIRAN OLUWASEUN JOHN', 'Male', '8/30/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1A', 'Ekiti', 'Moba', 'default1.svg', 1),
(31, 'RHS-31 /2023/2024', 'WOLI ABDULMUIZZ', 'Male', '8/31/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1A', 'Ekiti', 'Moba', 'default1.svg', 1),
(32, 'RHS-32 /2023/2024', 'ABDULATEEF ABDULRAHMON', 'Male', '9/1/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1B', 'Osun', 'Ilesa East', 'default1.svg', 1),
(33, 'RHS-33 /2023/2024', 'ABE OLUWAJOMILOJU', 'Male', '9/2/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1B', 'Osun', 'Ilesa East', 'default1.svg', 1),
(34, 'RHS-34 /2023/2024', 'ABIODUN GOODNESS', 'Female', '9/3/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1B', 'Osun', 'Ilesa East', 'default2.svg', 1),
(35, 'RHS-35 /2023/2024', 'ADEDEJI DEBORAH', 'Female', '9/4/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1B', 'Osun', 'Ilesa East', 'default2.svg', 1),
(36, 'RHS-36 /2023/2024', 'ADENIPEKUN PEMISISRE VICTORIA', 'Female', '9/5/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1B', 'Osun', 'Ilesa East', 'default2.svg', 1),
(37, 'RHS-37 /2023/2024', 'ADEPOJU BOSEDE', 'Female', '9/6/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1B', 'Osun', 'Ilesa East', 'default2.svg', 1),
(38, 'RHS-38 /2023/2024', 'ADEPOJU SOLOMON OLAMIDE', 'Male', '9/7/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1B', 'Osun', 'Ilesa East', 'default1.svg', 1),
(39, 'RHS-39 /2023/2024', 'ADEYEYE PRAISE ADEIYE', 'Male', '9/8/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1B', 'Osun', 'Ilesa East', 'default1.svg', 1),
(40, 'RHS-40 /2023/2024', 'AJAYI DANIEL DAMILARE', 'Male', '9/9/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1B', 'Osun', 'Ilesa East', 'default1.svg', 1),
(41, 'RHS-41 /2023/2024', 'AJIBOYE GLADDYS', 'Female', '9/10/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1B', 'Osun', 'Ilesa East', 'default2.svg', 1),
(42, 'RHS-42 /2023/2024', 'AKINYEMI DARASIMI EZEKIEL', 'Male', '9/11/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1B', 'Osun', 'Ilesa East', 'default1.svg', 1),
(43, 'RHS-43 /2023/2024', 'ARIYIBI LEKAN PAUL', 'Male', '9/12/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1B', 'Osun', 'Ilesa East', 'default1.svg', 1),
(44, 'RHS-44 /2023/2024', 'AUGUSTINA GIFT SUCCESS', 'Female', '9/13/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1B', 'Osun', 'Ilesa East', 'default2.svg', 1),
(45, 'RHS-45 /2023/2024', 'AYENI DEBORAH OPEYEMI ', 'Female', '9/14/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1B', 'Osun', 'Ilesa East', 'default2.svg', 1),
(46, 'RHS-46 /2023/2024', 'AYOOLA PROMISE EMMAUEL', 'Male', '9/15/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1B', 'Osun', 'Ilesa East', 'default1.svg', 1),
(47, 'RHS-47 /2023/2024', 'BOLUWAJI OYINDAMOLA TESTIMONY', 'Female', '9/16/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1B', 'Osun', 'Ilesa East', 'default2.svg', 1),
(48, 'RHS-48 /2023/2024', 'EWAH COMFORT CHINOYEREM', 'Female', '9/17/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1B', 'Osun', 'Ilesa East', 'default2.svg', 1),
(49, 'RHS-49 /2023/2024', 'IMONIDE PEACE', 'Female', '9/18/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1B', 'Osun', 'Ilesa East', 'default2.svg', 1),
(50, 'RHS-50 /2023/2024', 'KOLAWOLE ADESEWA', 'Female', '9/19/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1B', 'Osun', 'Ilesa East', 'default2.svg', 1),
(51, 'RHS-51 /2023/2024', 'OBAJOLOWO OLAMIPOSI AMOS', 'Male', '9/20/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1B', 'Osun', 'Ilesa East', 'default1.svg', 1),
(52, 'RHS-52 /2023/2024', 'OBI DANIEL CHISOM', 'Male', '9/21/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1B', 'Osun', 'Ilesa East', 'default1.svg', 1),
(53, 'RHS-53 /2023/2024', 'OJEKA GREATNESS ODUN', 'Female', '9/22/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1B', 'Osun', 'Ilesa East', 'default2.svg', 1),
(54, 'RHS-54 /2023/2024', 'OJO OLUWAFERANMI JOSHUA', 'Male', '9/23/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1B', 'Osun', 'Ilesa East', 'default1.svg', 1),
(55, 'RHS-55 /2023/2024', 'OLADELE JESSE GIFT', 'Male', '9/24/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1B', 'Osun', 'Ilesa East', 'default1.svg', 1),
(56, 'RHS-56 /2023/2024', 'OLADIMEJI EMMANUEL OLAMIDE', 'Male', '9/25/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1B', 'Osun', 'Ilesa East', 'default1.svg', 1),
(57, 'RHS-57 /2023/2024', 'OLANREWAJU RHODA OLUWABUSOLAMI', 'Female', '9/26/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1B', 'Osun', 'Ilesa East', 'default2.svg', 1),
(58, 'RHS-58 /2023/2024', 'OLAWALE GOD\'S FAVOUR TEMIDIRE', 'Female', '9/27/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1B', 'Osun', 'Ilesa East', 'default2.svg', 1),
(59, 'RHS-59 /2023/2024', 'OLURANTI FIFUNMI JAMES', 'Male', '9/28/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1B', 'Osun', 'Ilesa East', 'default1.svg', 1),
(60, 'RHS-60 /2023/2024', 'ONI KEHINDE', 'Female', '9/29/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1B', 'Osun', 'Ilesa East', 'default2.svg', 1),
(61, 'RHS-61 /2023/2024', 'ONI TAIWO EMMANUEL', 'Male', '9/30/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1B', 'Osun', 'Ilesa East', 'default1.svg', 1),
(62, 'RHS-62 /2023/2024', 'SHAWN DAVID CHIDUMEBI', 'Male', '10/1/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1B', 'Osun', 'Ilesa East', 'default1.svg', 1),
(63, 'RHS-63 /2023/2024', 'TEMITOPE MIRACLE OLUWASEUN', 'Male', '10/2/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1B', 'Osun', 'Ilesa East', 'default1.svg', 1),
(64, 'RHS-64 /2023/2024', 'ADEGBITE KEREN GOLD', 'Female', '10/3/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1C', 'Osun', 'Ilesa East', 'default2.svg', 1),
(65, 'RHS-65 /2023/2024', 'ADETONA IDOWU', 'Male', '10/4/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1C', 'Osun', 'Ilesa East', 'default1.svg', 1),
(66, 'RHS-66 /2023/2024', 'ADEYEMO MATTHEW BIDEMI', 'Male', '10/5/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1C', 'Osun', 'Ilesa East', 'default1.svg', 1),
(67, 'RHS-67 /2023/2024', 'ADEYEYE ERITOSIN ISREAL', 'Male', '10/6/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1C', 'Osun', 'Ilesa East', 'default1.svg', 1),
(68, 'RHS-68 /2023/2024', 'ADUROJA FRANKLIN', 'Male', '10/7/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1C', 'Osun', 'Ilesa East', 'default1.svg', 1),
(69, 'RHS-69 /2023/2024', 'AJIBORO GRACE OLUWADARASIMI', 'Female', '10/8/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1C', 'Osun', 'Ilesa East', 'default2.svg', 1),
(70, 'RHS-70 /2023/2024', 'AKINLOYE OLAMILEKAN BASHIT', 'Male', '10/9/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1C', 'Osun', 'Ilesa East', 'default1.svg', 1),
(71, 'RHS-71 /2023/2024', 'AKINOLA PRAISE', 'Male', '10/10/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1C', 'Osun', 'Ilesa East', 'default1.svg', 1),
(72, 'RHS-72 /2023/2024', 'AROGUNDADE OLAMIDE', 'Male', '10/11/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1C', 'Osun', 'Ilesa East', 'default1.svg', 1),
(73, 'RHS-73 /2023/2024', 'AWOTAYO ADEMIPOSI', 'Male', '10/12/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1C', 'Osun', 'Ilesa East', 'default1.svg', 1),
(74, 'RHS-74 /2023/2024', 'AWOYEMI ABOLADE', 'Female', '10/13/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1C', 'Osun', 'Ilesa East', 'default2.svg', 1),
(75, 'RHS-75 /2023/2024', 'AYENI MARVELLOUS EMMANUEL', 'Male', '10/14/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1C', 'Osun', 'Ilesa East', 'default1.svg', 1),
(76, 'RHS-76 /2023/2024', 'CHUKWUEMEKA TESTIMONY CHIDERA', 'Female', '10/15/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1C', 'Osun', 'Ilesa East', 'default2.svg', 1),
(77, 'RHS-77 /2023/2024', 'CLEMENT GRACE OHEJI', 'Female', '10/16/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1C', 'Osun', 'Ilesa East', 'default2.svg', 1),
(78, 'RHS-78 /2023/2024', 'EEGUNJOBI JOSHUA OLUWASEUN', 'Male', '10/17/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1C', 'Osun', 'Ilesa East', 'default1.svg', 1),
(79, 'RHS-79 /2023/2024', 'FAJINMI MUHAMMED', 'Male', '10/18/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1C', 'Osun', 'Ilesa East', 'default1.svg', 1),
(80, 'RHS-80 /2023/2024', 'FALOMO TEMITOPE PAMILERIN', 'Male', '10/19/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1C', 'Osun', 'Ilesa East', 'default1.svg', 1),
(81, 'RHS-81 /2023/2024', 'IBUOYE SAMUEL OBALOLUWA', 'Male', '10/20/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1C', 'Osun', 'Ilesa East', 'default1.svg', 1),
(82, 'RHS-82 /2023/2024', 'IDOWU EMMANUEL AYOMIDE', 'Female', '10/21/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1C', 'Osun', 'Ilesa East', 'default2.svg', 1),
(83, 'RHS-83 /2023/2024', 'IDOWU OBALOLUWA', 'Male', '10/22/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1C', 'Osun', 'Ilesa East', 'default1.svg', 1),
(84, 'RHS-84 /2023/2024', 'KAYODE ELIJAH', 'Male', '10/23/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1C', 'Osun', 'Ilesa East', 'default1.svg', 1),
(85, 'RHS-85 /2023/2024', 'MUSA USMAN IYANU', 'Male', '10/24/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1C', 'Osun', 'Ilesa East', 'default1.svg', 1),
(86, 'RHS-86 /2023/2024', 'OGUNMOKUN HERITAGE ADEKEMI', 'Female', '10/25/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1C', 'Osun', 'Ilesa East', 'default2.svg', 1),
(87, 'RHS-87 /2023/2024', 'OKE RUTH OLUWADARASIMI', 'Female', '10/26/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1C', 'Osun', 'Ilesa East', 'default2.svg', 1),
(88, 'RHS-88 /2023/2024', 'OKE TOFUNMI CHRISTIANAH', 'Female', '10/27/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1C', 'Osun', 'Ilesa East', 'default2.svg', 1),
(89, 'RHS-89 /2023/2024', 'OLUSOJI PEMISIRE BASIT', 'Male', '10/28/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1C', 'Osun', 'Ilesa East', 'default1.svg', 1),
(90, 'RHS-90 /2023/2024', 'RAUF MUTMAINAT', 'Female', '10/29/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1C', 'Osun', 'Ilesa East', 'default2.svg', 1),
(91, 'RHS-91 /2023/2024', 'SAMSON OLUWANIFEMI GIFT', 'Female', '10/30/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1C', 'Osun', 'Ilesa East', 'default2.svg', 1),
(92, 'RHS-92 /2023/2024', 'AREGBESOLA TOLUWANIMI ESTHER', 'Female', '10/31/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1C', 'Osun', 'Ilesa East', 'default2.svg', 1),
(93, 'RHS-93 /2023/2024', 'ABDULAKEEM SOFIYAT', 'Female', '11/1/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1D', 'Osun', 'Ilesa East', 'default2.svg', 1),
(94, 'RHS-94 /2023/2024', 'ABIDOYE ESTHER BADERINSOLA', 'Female', '11/2/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1D', 'Osun', 'Ilesa East', 'default2.svg', 1),
(95, 'RHS-95 /2023/2024', 'ADEBAYO PRISCILLA', 'Female', '11/3/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1D', 'Osun', 'Ilesa East', 'default2.svg', 1),
(96, 'RHS-96 /2023/2024', 'ADEBIYI CHRISTIANAH', 'Female', '11/4/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1D', 'Osun', 'Ilesa East', 'default2.svg', 1),
(97, 'RHS-97 /2023/2024', 'ADEDEJI GOODNESS ADESEWA', 'Female', '11/5/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1D', 'Osun', 'Ilesa East', 'default2.svg', 1),
(98, 'RHS-98 /2023/2024', 'ADELEKE QUDUS AYOMIDE', 'Male', '11/6/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1D', 'Osun', 'Ilesa East', 'default1.svg', 1),
(99, 'RHS-99 /2023/2024', 'ADESOKUN GLORY', 'Female', '11/7/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1D', 'Osun', 'Ilesa East', 'default2.svg', 1),
(100, 'RHS-100 /2023/2024', 'AGBOOLA DAVID IREAYOMIDE', 'Male', '11/8/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1D', 'Osun', 'Ilesa East', 'default1.svg', 1),
(101, 'RHS-101 /2023/2024', 'AJIBADE ALIYAT FADEKEMI', 'Female', '11/9/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1D', 'Osun', 'Ilesa East', 'default2.svg', 1),
(102, 'RHS-102 /2023/2024', 'ALUKO TIMOTHY ADEROGBA', 'Male', '11/10/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1D', 'Osun', 'Ilesa East', 'default1.svg', 1),
(103, 'RHS-103 /2023/2024', 'EKUNBOYEJO SALEWA RAIMAT', 'Female', '11/11/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1D', 'Osun', 'Ilesa East', 'default2.svg', 1),
(104, 'RHS-104 /2023/2024', 'EKUNDAYO TIMILEYIN AANUOLUWAPO', 'Female', '11/12/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1D', 'Osun', 'Ilesa East', 'default2.svg', 1),
(105, 'RHS-105 /2023/2024', 'ESIONE BESTMAN', 'Male', '11/13/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1D', 'Osun', 'Ilesa East', 'default1.svg', 1),
(106, 'RHS-106 /2023/2024', 'FASASI TESLIM SEMILORE', 'Male', '11/14/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1D', 'Osun', 'Ilesa East', 'default1.svg', 1),
(107, 'RHS-107 /2023/2024', 'OLADAPO OREOFE ESTHER', 'Female', '11/15/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1D', 'Osun', 'Ilesa East', 'default2.svg', 1),
(108, 'RHS-108 /2023/2024', 'OLADIMAJI KANYINSOLA PEACE', 'Female', '11/16/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1D', 'Osun', 'Ilesa East', 'default2.svg', 1),
(109, 'RHS-109 /2023/2024', 'OLAGUNJU ESTHER ISEOLUWA', 'Female', '11/17/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1D', 'Osun', 'Ilesa East', 'default2.svg', 1),
(110, 'RHS-110 /2023/2024', 'OLAJIDE JOLAADE', 'Male', '11/18/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1D', 'Osun', 'Ilesa East', 'default1.svg', 1),
(111, 'RHS-111 /2023/2024', 'OLANIYAN SOMOD', 'Male', '11/19/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1D', 'Osun', 'Ilesa East', 'default1.svg', 1),
(112, 'RHS-112 /2023/2024', 'OLATUNBOSUN ADURAGBEMI FOLASADE', 'Female', '11/20/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1D', 'Osun', 'Ilesa East', 'default2.svg', 1),
(113, 'RHS-113 /2023/2024', 'OLAYEMI REJOICE', 'Female', '11/21/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1D', 'Osun', 'Ilesa East', 'default2.svg', 1),
(114, 'RHS-114 /2023/2024', 'OLUKOJU AYOYINKA FLORA', 'Female', '11/22/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1D', 'Osun', 'Ilesa East', 'default2.svg', 1),
(115, 'RHS-115 /2023/2024', 'OLUWADUMIYE ZACHARIAH ENIOLA', 'Female', '11/23/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1D', 'Osun', 'Ilesa East', 'default2.svg', 1),
(116, 'RHS-116 /2023/2024', 'OLUWAPAMILERIN BRIGHT', 'Male', '11/24/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1D', 'Osun', 'Ilesa East', 'default1.svg', 1),
(117, 'RHS-117 /2023/2024', 'OMOBOWALE NYLESON EMMANUEL', 'Male', '11/25/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1D', 'Osun', 'Ilesa East', 'default1.svg', 1),
(118, 'RHS-118 /2023/2024', 'OMUVWIE CASSANDRA BEAUTY', 'Female', '11/26/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1D', 'Osun', 'Ilesa East', 'default2.svg', 1),
(119, 'RHS-119 /2023/2024', 'ONIGBINDE WALIYULLAHI OLANSILE', 'Male', '11/27/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1D', 'Osun', 'Ilesa East', 'default1.svg', 1),
(120, 'RHS-120 /2023/2024', 'TOLUWASE GOODNES SAMUEL', 'Male', '11/28/2023', '', 'EDS', '2354', 'Basic7', 'JSS1', 'JSS1D', 'Osun', 'Ilesa East', 'default1.svg', 1),
(121, 'RHS-121 /2023/2024', 'ABDULWAHAB ABDULMALIK OLALEKAN', 'Male', '8/1/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2A', 'Ekiti', 'Moba', 'default1.svg', 1),
(122, 'RHS-122 /2023/2024', 'ADEDEJI DEBORAH OLUWABORI', 'Female', '10/2/2023', '', 'SDF', '2354', 'Basic8', 'JSS2', 'JSS2A', 'Ekiti', 'Ido Osi', 'default2.svg', 1),
(123, 'RHS-123 /2023/2024', 'ADELOWO PRECIOUS ELIZABETH', 'Female', '10/2/2023', '', 'SDF', '2354', 'Basic8', 'JSS2', 'JSS2A', 'Cross River', 'Ogoja', 'default2.svg', 1),
(124, 'RHS-124 /2023/2024', 'ADEMOLA IGE ELIZABETH', 'Female', '10/4/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2A', 'Imo', 'Aboh Mbaise', 'default2.svg', 1),
(125, 'RHS-125 /2023/2024', 'ADENIYI ESTHER FUNMILAYO', 'Female', '10/2/2023', '', 'SDF', '2354', 'Basic8', 'JSS2', 'JSS2A', 'Imo', 'Ihitte-Uboma', 'default2.svg', 1),
(126, 'RHS-126 /2023/2024', 'ADEPOJU EMMANUEL ABIODUN', 'Male', '10/1/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2A', 'Enugu', 'Nkanu East', 'default1.svg', 1),
(127, 'RHS-127 /2023/2024', 'ADEPOJU FERANMI ODUNAYO', 'Male', '10/3/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2A', 'Ekiti', 'Ikole', 'default1.svg', 1),
(128, 'RHS-128 /2023/2024', 'ADETUNJI MARVELLOUS ADEYINKA', 'Male', '10/1/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2A', 'Osun', 'Ilesa East', 'default1.svg', 1),
(129, 'RHS-129 /2023/2024', 'ADEYEMI OLUWAJUWON ISAIAH', 'Male', '10/2/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2A', 'Ekiti', 'Ilejemeje', 'default1.svg', 1),
(130, 'RHS-130 /2023/2024', 'ADEYEYE ERITOSIN ISRAEL', 'Male', '10/2/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2A', 'Imo', 'Ihitte-Uboma', 'default1.svg', 1),
(131, 'RHS-131 /2023/2024', 'AJAYI MIRACLE OBALOLUWA', 'Male', '10/2/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2A', 'Imo', 'Ihitte-Uboma', 'default1.svg', 1),
(132, 'RHS-132 /2023/2024', 'AJILORE HERITAGE SAMUEL', 'Male', '10/4/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2A', 'Imo', 'Ihitte-Uboma', 'default1.svg', 1),
(133, 'RHS-133 /2023/2024', 'AKANMU TESTIMONY ISAAC', 'Male', '10/3/2023', '', 'SDF', '2354', 'Basic8', 'JSS2', 'JSS2A', 'Ondo', 'Idanre', 'default1.svg', 1),
(134, 'RHS-134 /2023/2024', 'ALESINLOYE FAROUK OLAMIPOSI', 'Male', '7/3/2023', '', 'SDF', '2354', 'Basic8', 'JSS2', 'JSS2A', 'Osun', 'Ilesa East', 'default1.svg', 1),
(135, 'RHS-135 /2023/2024', 'AWOLUSI DAMILOLA TOFUNMI', 'Female', '10/3/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2A', 'Delta', 'Patani', 'default2.svg', 1),
(136, 'RHS-136 /2023/2024', 'AWOYIOLA MARIAM OPEYEMI', 'Female', '10/3/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2A', 'Gombe', 'Nafada', 'default2.svg', 1),
(137, 'RHS-137 /2023/2024', 'AYENI OVERCOMER OLUWAJOMILOJU', 'Female', '10/4/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2A', 'Gombe', 'Nafada', 'default2.svg', 1),
(138, 'RHS-138 /2023/2024', 'BABATUNDE PROGRESS OLUWASEMILORE', 'Male', '10/5/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2A', 'Gombe', 'Nafada', 'default1.svg', 1),
(139, 'RHS-139 /2023/2024', 'BADMUS HALIAT PRECIOUS', 'Female', '10/6/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2A', 'Gombe', 'Nafada', 'default2.svg', 1),
(140, 'RHS-140 /2023/2024', 'EHIBOR SAMSON JUSTUS', 'Male', '10/7/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2A', 'Gombe', 'Nafada', 'default1.svg', 1),
(141, 'RHS-141 /2023/2024', 'FATAI MARY ADURAGBEMI', 'Female', '10/8/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2A', 'Gombe', 'Nafada', 'default2.svg', 1),
(142, 'RHS-142 /2023/2024', 'GBADEBO MOYIN ABIGAIL', 'Female', '10/9/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2A', 'Gombe', 'Nafada', 'default2.svg', 1),
(143, 'RHS-143 /2023/2024', 'HAMMED AISHAT', 'Female', '10/10/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2A', 'Gombe', 'Nafada', 'default2.svg', 1),
(144, 'RHS-144 /2023/2024', 'ODOGUN MERCY ABIGAEL', 'Female', '10/11/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2A', 'Gombe', 'Nafada', 'default2.svg', 1),
(145, 'RHS-145 /2023/2024', 'OKOH ANTHONY IKECHUKWU', 'Male', '10/12/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2A', 'Gombe', 'Nafada', 'default1.svg', 1),
(146, 'RHS-146 /2023/2024', 'OLAIDE ISRAEL TOLUWANI', 'Male', '10/13/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2A', 'Gombe', 'Nafada', 'default1.svg', 1),
(147, 'RHS-147 /2023/2024', 'OLAMILEKAN MOFIFOLUWA RACHAEL', 'Female', '10/14/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2A', 'Gombe', 'Nafada', 'default2.svg', 1),
(148, 'RHS-148 /2023/2024', 'OLAWUMI VICTOR OBALOLUWA', 'Male', '10/15/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2A', 'Gombe', 'Nafada', 'default1.svg', 1),
(149, 'RHS-149 /2023/2024', 'OLAYEMI REJOICE', 'Female', '10/16/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2A', 'Gombe', 'Nafada', 'default2.svg', 1),
(150, 'RHS-150 /2023/2024', 'ORILOYE MIRACLE ESHIOSUAMEYAH', 'Female', '10/17/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2A', 'Gombe', 'Nafada', 'default2.svg', 1),
(151, 'RHS-151 /2023/2024', 'SAMUEL OLUWAFEMI ADEDEJI', 'Male', '10/18/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2A', 'Gombe', 'Nafada', 'default1.svg', 1),
(152, 'RHS-152 /2023/2024', 'UZAMOT ABIBAT ADEBUKOLA', 'Female', '10/19/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2A', 'Gombe', 'Nafada', 'default2.svg', 1),
(153, 'RHS-153 /2023/2024', 'ADEBAYO JOSHUA FAITH', 'Male', '10/20/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2B', 'Gombe', 'Nafada', 'default1.svg', 1),
(154, 'RHS-154 /2023/2024', 'AJAYI MERCY', 'Female', '10/21/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2B', 'Gombe', 'Nafada', 'default2.svg', 1),
(155, 'RHS-155 /2023/2024', 'AKPHOMRUGBE EMMANUEL APHESIRI', 'Male', '10/22/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2B', 'Gombe', 'Nafada', 'default1.svg', 1),
(156, 'RHS-156 /2023/2024', 'ALOKO VERAH ESHIKHOSELI', 'Female', '10/23/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2B', 'Gombe', 'Nafada', 'default2.svg', 1),
(157, 'RHS-157 /2023/2024', 'ALUKO CLEMENT ADESOLA', 'Male', '10/24/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2B', 'Gombe', 'Nafada', 'default1.svg', 1),
(158, 'RHS-158 /2023/2024', 'ANIFOWOSE LOVETH OLANIKE', 'Female', '10/25/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2B', 'Gombe', 'Nafada', 'default2.svg', 1),
(159, 'RHS-159 /2023/2024', 'AWOYEMI AYOBAMI SUCCESS', 'Male', '10/26/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2B', 'Gombe', 'Nafada', 'default1.svg', 1),
(160, 'RHS-160 /2023/2024', 'BABATUNDE TABITHA JESUDARASIMI', 'Female', '10/27/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2B', 'Gombe', 'Nafada', 'default2.svg', 1),
(161, 'RHS-161 /2023/2024', 'DARE PRISCILLA MODUPEOLUWA', 'Female', '10/28/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2B', 'Gombe', 'Nafada', 'default2.svg', 1),
(162, 'RHS-162 /2023/2024', 'FAJUYIGBE OREOLUWA ESTHER', 'Female', '10/29/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2B', 'Gombe', 'Nafada', 'default2.svg', 1),
(163, 'RHS-163 /2023/2024', 'KOLADE PATRICIA OLAMIDE', 'Female', '10/30/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2B', 'Gombe', 'Nafada', 'default2.svg', 1),
(164, 'RHS-164 /2023/2024', 'MARQUIS EMMANUEL', 'Male', '10/31/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2B', 'Gombe', 'Nafada', 'default1.svg', 1),
(165, 'RHS-165 /2023/2024', 'MBAJI EMMANUELLA OLUCHUKWU', 'Female', '11/1/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2B', 'Gombe', 'Nafada', 'default2.svg', 1),
(166, 'RHS-166 /2023/2024', 'NWAEZE CHRISTIANA CHIGOZIE', 'Female', '11/2/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2B', 'Gombe', 'Nafada', 'default2.svg', 1),
(167, 'RHS-167 /2023/2024', 'OBEMBE PEACE MODUPEOLUWA', 'Female', '11/3/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2B', 'Gombe', 'Nafada', 'default2.svg', 1),
(168, 'RHS-168 /2023/2024', 'OGINNI PRISCILLA OMOBOLAJI', 'Female', '11/4/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2B', 'Gombe', 'Nafada', 'default2.svg', 1),
(169, 'RHS-169 /2023/2024', 'OJEKA REJOICE ADYIA', 'Female', '11/5/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2B', 'Gombe', 'Nafada', 'default2.svg', 1),
(170, 'RHS-170 /2023/2024', 'OJOLOWO ROKIBAT OLUWATUNMISE', 'Female', '11/6/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2B', 'Gombe', 'Nafada', 'default2.svg', 1),
(171, 'RHS-171 /2023/2024', 'OLAIFA PROMISE OLAMIDE', 'Female', '11/7/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2B', 'Gombe', 'Nafada', 'default2.svg', 1),
(172, 'RHS-172 /2023/2024', 'OLALEMI ADEOLA FAITH', 'Female', '11/8/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2B', 'Gombe', 'Nafada', 'default2.svg', 1),
(173, 'RHS-173 /2023/2024', 'OLAMILEKAN PELUMI TIMOTHY', 'Male', '11/9/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2B', 'Gombe', 'Nafada', 'default1.svg', 1),
(174, 'RHS-174 /2023/2024', 'OLOWE SEMILORE ESTHER', 'Female', '11/10/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2B', 'Gombe', 'Nafada', 'default2.svg', 1),
(175, 'RHS-175 /2023/2024', 'OLUDAYO JEREMIAH OLUWASEYI', 'Male', '11/11/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2B', 'Gombe', 'Nafada', 'default1.svg', 1),
(176, 'RHS-176 /2023/2024', 'OLUWAYE EMMANUEL OLADIMEJI', 'Male', '11/12/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2B', 'Gombe', 'Nafada', 'default1.svg', 1),
(177, 'RHS-177 /2023/2024', 'OMOJOLA OPEYEMI', 'Female', '11/13/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2B', 'Gombe', 'Nafada', 'default2.svg', 1),
(178, 'RHS-178 /2023/2024', 'ONI OLUWATOFUNMI MARY', 'Female', '11/14/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2B', 'Gombe', 'Nafada', 'default2.svg', 1),
(179, 'RHS-179 /2023/2024', 'ORIOWO HOLINESS MARY', 'Female', '11/15/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2B', 'Gombe', 'Nafada', 'default2.svg', 1),
(180, 'RHS-180 /2023/2024', 'SASONA JOSHUA ANJOLAOLUWA', 'Male', '11/16/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2B', 'Gombe', 'Nafada', 'default1.svg', 1),
(181, 'RHS-181 /2023/2024', 'SHAIBU MIRACLE', 'Female', '11/17/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2B', 'Gombe', 'Nafada', 'default2.svg', 1),
(182, 'RHS-182 /2023/2024', 'WOLI MUIZAT OLAYEMI', 'Female', '11/18/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2B', 'Gombe', 'Nafada', 'default2.svg', 1),
(183, 'RHS-183 /2023/2024', 'YUSUF POPOLA OLAITAN', 'Male', '11/19/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2B', 'Gombe', 'Nafada', 'default1.svg', 1),
(184, 'RHS-184 /2023/2024', 'ABIODUN ADEMOLA EMMANUEL', 'Male', '11/20/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2C', 'Gombe', 'Nafada', 'default1.svg', 1),
(185, 'RHS-185 /2023/2024', 'ADEBISI TAIWO ADEDAYO', 'Male', '11/21/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2C', 'Gombe', 'Nafada', 'default1.svg', 1),
(186, 'RHS-186 /2023/2024', 'ADELOWO PRECIOUS IYANUOLUWA', 'Female', '11/22/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2C', 'Gombe', 'Nafada', 'default2.svg', 1),
(187, 'RHS-187 /2023/2024', 'ADENIYI IDOWU ENIOLA', 'Male', '11/23/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2C', 'Gombe', 'Nafada', 'default1.svg', 1),
(188, 'RHS-188 /2023/2024', 'ADEPOJU ABOSEDE ESTHER', 'Female', '11/24/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2C', 'Gombe', 'Nafada', 'default2.svg', 1),
(189, 'RHS-189 /2023/2024', 'ADEWALE REJOICE AYOMIDE', 'Female', '11/25/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2C', 'Gombe', 'Nafada', 'default2.svg', 1),
(190, 'RHS-190 /2023/2024', 'ADIGUN CHRISTIANAH ABIOLA', 'Female', '11/26/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2C', 'Gombe', 'Nafada', 'default2.svg', 1),
(191, 'RHS-191 /2023/2024', 'AJAYI AYOMIDE JOSHUA', 'Male', '11/27/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2C', 'Gombe', 'Nafada', 'default1.svg', 1),
(192, 'RHS-192 /2023/2024', 'AKANDE OLAMIDE OLAMIPOSI', 'Male', '11/28/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2C', 'Gombe', 'Nafada', 'default1.svg', 1),
(193, 'RHS-193 /2023/2024', 'AKINLOYE OLAMILEKAN BASHIT', 'Male', '11/29/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2C', 'Gombe', 'Nafada', 'default1.svg', 1),
(194, 'RHS-194 /2023/2024', 'ALONGE MARY OMOLOLA', 'Female', '11/30/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2C', 'Gombe', 'Nafada', 'default2.svg', 1),
(195, 'RHS-195 /2023/2024', 'AREOLA ANJOLAJESU EMMANUELLA', 'Female', '12/1/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2C', 'Gombe', 'Nafada', 'default2.svg', 1),
(196, 'RHS-196 /2023/2024', 'AWOJUYIGBE ISRAEL OLAREWAJU', 'Male', '12/2/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2C', 'Gombe', 'Nafada', 'default1.svg', 1),
(197, 'RHS-197 /2023/2024', 'EKUNDAYO ISRAEL ABOLADE', 'Male', '12/3/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2C', 'Gombe', 'Nafada', 'default1.svg', 1),
(198, 'RHS-198 /2023/2024', 'FAKUADE PRAISE AYOMIKUN', 'Female', '12/4/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2C', 'Gombe', 'Nafada', 'default2.svg', 1),
(199, 'RHS-199 /2023/2024', 'FAMILUSI MIRACLE REBECCA', 'Female', '12/5/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2C', 'Gombe', 'Nafada', 'default2.svg', 1),
(200, 'RHS-200 /2023/2024', 'IBIRONKE MARY OLUWANIFEMI', 'Female', '12/6/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2C', 'Gombe', 'Nafada', 'default2.svg', 1),
(201, 'RHS-201 /2023/2024', 'IGE EMMANUEL GOODLUCK', 'Male', '12/7/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2C', 'Gombe', 'Nafada', 'default1.svg', 1),
(202, 'RHS-202 /2023/2024', 'ISHOLA EZEKIEL OLUWADAMILARE', 'Male', '12/8/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2C', 'Gombe', 'Nafada', 'default1.svg', 1),
(203, 'RHS-203 /2023/2024', 'JEGEDE ELIZABETH OLUWATOFUNMI', 'Female', '12/9/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2C', 'Gombe', 'Nafada', 'default2.svg', 1),
(204, 'RHS-204 /2023/2024', 'KOMOLAFE NIFEMI PEACE', 'Female', '12/10/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2C', 'Gombe', 'Nafada', 'default2.svg', 1),
(205, 'RHS-205 /2023/2024', 'MATTHEW VICTOR OPEYEMI', 'Male', '12/11/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2C', 'Gombe', 'Nafada', 'default1.svg', 1),
(206, 'RHS-206 /2023/2024', 'ODELEYE AKINBOBOLA MIRACLE', 'Male', '12/12/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2C', 'Gombe', 'Nafada', 'default1.svg', 1),
(207, 'RHS-207 /2023/2024', 'OKE DEBORAH', 'Female', '12/13/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2C', 'Gombe', 'Nafada', 'default2.svg', 1),
(208, 'RHS-208 /2023/2024', 'OLAGUNJU MARVELLOUS ABRAHAM', 'Male', '12/14/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2C', 'Gombe', 'Nafada', 'default1.svg', 1),
(209, 'RHS-209 /2023/2024', 'OLATUNBOSUN OMOWUMI OKIKIOLA', 'Female', '12/15/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2C', 'Gombe', 'Nafada', 'default2.svg', 1),
(210, 'RHS-210 /2023/2024', 'OLATUNJI KEHINDE SUCCESS', 'Male', '12/16/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2C', 'Gombe', 'Nafada', 'default1.svg', 1),
(211, 'RHS-211 /2023/2024', 'OSUOLALE MUHAMMED ADEGBOYE', 'Male', '12/17/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2C', 'Gombe', 'Nafada', 'default1.svg', 1),
(212, 'RHS-212 /2023/2024', 'OYEWOLE EMMANUEL TOMIWA', 'Male', '12/18/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2C', 'Gombe', 'Nafada', 'default1.svg', 1),
(213, 'RHS-213 /2023/2024', 'TEMITOPE OLUWASEYI AYOMIDE', 'Male', '12/19/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2C', 'Gombe', 'Nafada', 'default1.svg', 1),
(214, 'RHS-214 /2023/2024', 'THOMPSON ZION TOLUWANI', 'Male', '12/20/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2C', 'Gombe', 'Nafada', 'default1.svg', 1),
(215, 'RHS-215 /2023/2024', 'ADEBISI KEHINDE FIKAYO', 'Female', '12/21/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2D', 'Gombe', 'Nafada', 'default2.svg', 1),
(216, 'RHS-216 /2023/2024', 'ADERIBIGBE VICTOR TOBILOBA', 'Male', '12/22/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2D', 'Gombe', 'Nafada', 'default1.svg', 1),
(217, 'RHS-217 /2023/2024', 'ADEYERI TEMITAYO JACOB', 'Male', '12/23/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2D', 'Gombe', 'Nafada', 'default1.svg', 1),
(218, 'RHS-218 /2023/2024', 'ADEYEYE DEBORAH ADEWUMI', 'Female', '12/24/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2D', 'Gombe', 'Nafada', 'default2.svg', 1),
(219, 'RHS-219 /2023/2024', 'AJAYI DEBORAH OLAMIDE', 'Female', '12/25/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2D', 'Gombe', 'Nafada', 'default2.svg', 1),
(220, 'RHS-220 /2023/2024', 'AJILORE OLAYINKA ESTHER', 'Female', '12/26/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2D', 'Gombe', 'Nafada', 'default2.svg', 1),
(221, 'RHS-221 /2023/2024', 'ALUKO EWAOLUWA DEBORAH', 'Female', '12/27/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2D', 'Gombe', 'Nafada', 'default2.svg', 1),
(222, 'RHS-222 /2023/2024', 'AREGBESOLA OLUWATOBILOBA', 'Male', '12/28/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2D', 'Gombe', 'Nafada', 'default1.svg', 1),
(223, 'RHS-223 /2023/2024', 'AYODEJI DOLAPO OLUWANIFEMI', 'Female', '12/29/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2D', 'Gombe', 'Nafada', 'default2.svg', 1),
(224, 'RHS-224 /2023/2024', 'AYOOLA VICTORIA YETUNDE', 'Female', '12/30/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2D', 'Gombe', 'Nafada', 'default2.svg', 1),
(225, 'RHS-225 /2023/2024', 'DARAMOLA ELIZABETH ABOLADE', 'Female', '12/31/2023', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2D', 'Gombe', 'Nafada', 'default2.svg', 1),
(226, 'RHS-226 /2023/2024', 'EKPENYOUNG MERCY FERANMI', 'Female', '1/1/2024', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2D', 'Gombe', 'Nafada', 'default2.svg', 1),
(227, 'RHS-227 /2023/2024', 'FADARE OLUWADARASIMI MARGRET', 'Female', '1/2/2024', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2D', 'Gombe', 'Nafada', 'default2.svg', 1),
(228, 'RHS-228 /2023/2024', 'FALODE OLUWAJOMILOJU OREOLUWA', 'Female', '1/3/2024', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2D', 'Gombe', 'Nafada', 'default2.svg', 1),
(229, 'RHS-229 /2023/2024', 'FOLORUNSHO ORIYOMI', 'Female', '1/4/2024', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2D', 'Gombe', 'Nafada', 'default2.svg', 1),
(230, 'RHS-230 /2023/2024', 'GBONJUBOLA EMMANUEL OLUWAFERANMI', 'Male', '1/5/2024', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2D', 'Gombe', 'Nafada', 'default1.svg', 1),
(231, 'RHS-231 /2023/2024', 'ILESANMI TOLASHE ANTHONY', 'Male', '1/6/2024', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2D', 'Gombe', 'Nafada', 'default1.svg', 1),
(232, 'RHS-232 /2023/2024', 'KAREEM AISHAT OYINDAMOLA', 'Female', '1/7/2024', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2D', 'Gombe', 'Nafada', 'default2.svg', 1),
(233, 'RHS-233 /2023/2024', 'OGUNSINA EMMANUEL OLADOTUN', 'Male', '1/8/2024', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2D', 'Gombe', 'Nafada', 'default1.svg', 1),
(234, 'RHS-234 /2023/2024', 'OJO JAMES OLUWASEMILORE', 'Male', '1/9/2024', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2D', 'Gombe', 'Nafada', 'default1.svg', 1),
(235, 'RHS-235 /2023/2024', 'OLADELE DUMININU EMMANUEL', 'Male', '1/10/2024', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2D', 'Gombe', 'Nafada', 'default1.svg', 1),
(236, 'RHS-236 /2023/2024', 'OLAOBI TESTIMONY AYOMIDE', 'Male', '1/11/2024', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2D', 'Gombe', 'Nafada', 'default1.svg', 1),
(237, 'RHS-237 /2023/2024', 'OLAYINKA TOLULOPE MARGARET', 'Female', '1/12/2024', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2D', 'Gombe', 'Nafada', 'default2.svg', 1),
(238, 'RHS-238 /2023/2024', 'OLOFINTOYE DORCAS OLUWATOSIN', 'Female', '1/13/2024', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2D', 'Gombe', 'Nafada', 'default2.svg', 1),
(239, 'RHS-239 /2023/2024', 'OLOWOOKERE OLUWADARASIMI MARY', 'Female', '1/14/2024', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2D', 'Gombe', 'Nafada', 'default2.svg', 1),
(240, 'RHS-240 /2023/2024', 'OLUSESI OLUWASEYI ABRAHAM', 'Male', '1/15/2024', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2D', 'Gombe', 'Nafada', 'default1.svg', 1),
(241, 'RHS-241 /2023/2024', 'OREDOLA HASSAN OPEYEMI', 'Male', '1/16/2024', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2D', 'Gombe', 'Nafada', 'default1.svg', 1),
(242, 'RHS-242 /2023/2024', 'ORJI EMMANUEL ONYEDIKACHI', 'Male', '1/17/2024', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2D', 'Gombe', 'Nafada', 'default1.svg', 1),
(243, 'RHS-243 /2023/2024', 'OWOLABI OLUWANIFEMI LYDIA', 'Female', '1/18/2024', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2D', 'Gombe', 'Nafada', 'default2.svg', 1),
(244, 'RHS-244 /2023/2024', 'OYEBAMIJI MERCY DEBORAH', 'Female', '1/19/2024', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2D', 'Gombe', 'Nafada', 'default2.svg', 1),
(245, 'RHS-245 /2023/2024', 'UKOJE BLESSING EDEBO', 'Female', '1/20/2024', '', 'EDS', '2354', 'Basic8', 'JSS2', 'JSS2D', 'Gombe', 'Nafada', 'default2.svg', 1),
(246, 'RHS-246 /2023/2024', 'ADEBIYI VICTORIA', 'Female', '1/21/2024', '', 'EDS', '2354', 'Basic8', 'JSS3', 'JSS3A', 'Gombe', 'Nafada', 'default2.svg', 1),
(247, 'RHS-247 /2023/2024', 'ADEWALE MARVELLOUS AYOMIDE', 'Male', '1/22/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3A', 'Gombe', 'Nafada', 'default1.svg', 1),
(248, 'RHS-248 /2023/2024', 'ADEYEMI SAMUEL AKOLADE', 'Male', '1/23/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3A', 'Gombe', 'Nafada', 'default1.svg', 1),
(249, 'RHS-249 /2023/2024', 'ADEYEYE MOLOLUWA SAMUEL', 'Male', '1/24/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3A', 'Gombe', 'Nafada', 'default1.svg', 1),
(250, 'RHS-250 /2023/2024', 'AKINDELE ISRAEL MOSADOLUWA', 'Male', '1/25/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3A', 'Gombe', 'Nafada', 'default1.svg', 1),
(251, 'RHS-251 /2023/2024', 'ALO JOHN OLUWABAMISE', 'Male', '1/26/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3A', 'Gombe', 'Nafada', 'default1.svg', 1),
(252, 'RHS-252 /2023/2024', 'AYODELE ISAIAH TEMITOPE', 'Male', '1/27/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3A', 'Gombe', 'Nafada', 'default1.svg', 1),
(253, 'RHS-253 /2023/2024', 'BABALOLA VICTORIA', 'Female', '1/28/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3A', 'Gombe', 'Nafada', 'default2.svg', 1),
(254, 'RHS-254 /2023/2024', 'BUSARI MALIK', 'Male', '1/29/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3A', 'Gombe', 'Nafada', 'default1.svg', 1),
(255, 'RHS-255 /2023/2024', 'FAMILUSI SUCCESS DAVID', 'Male', '1/30/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3A', 'Gombe', 'Nafada', 'default1.svg', 1),
(256, 'RHS-256 /2023/2024', 'FAMUREWA MICHAEL', 'Male', '1/31/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3A', 'Gombe', 'Nafada', 'default1.svg', 1),
(257, 'RHS-257 /2023/2024', 'FATUNBI OLUROMOLA LOVETH', 'Female', '2/1/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3A', 'Gombe', 'Nafada', 'default2.svg', 1),
(258, 'RHS-258 /2023/2024', 'IBIRONKE PAUL DARASIMI', 'Male', '2/2/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3A', 'Gombe', 'Nafada', 'default1.svg', 1),
(259, 'RHS-259 /2023/2024', 'OJAROTADE MIRACLE', 'Male', '2/3/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3A', 'Gombe', 'Nafada', 'default1.svg', 1),
(260, 'RHS-260 /2023/2024', 'OLATUNJI TEMILOLUWA DEBORAH', 'Female', '2/4/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3A', 'Gombe', 'Nafada', 'default2.svg', 1),
(261, 'RHS-261 /2023/2024', 'OLAWUMI LOVETH OLOLADE', 'Female', '2/5/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3A', 'Gombe', 'Nafada', 'default2.svg', 1),
(262, 'RHS-262 /2023/2024', 'OLUMIDE PETER OLUWAFIKAYOMI', 'Male', '2/6/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3A', 'Gombe', 'Nafada', 'default1.svg', 1),
(263, 'RHS-263 /2023/2024', 'OMISAKIN GIFT OLUWANIFEMI', 'Female', '2/7/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3A', 'Gombe', 'Nafada', 'default2.svg', 1),
(264, 'RHS-264 /2023/2024', 'OMMUVVIE NAOMI AMANDA', 'Female', '2/8/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3A', 'Gombe', 'Nafada', 'default2.svg', 1),
(265, 'RHS-265 /2023/2024', 'ONI GIDEON OLUWANIFESIMI', 'Male', '2/9/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3A', 'Gombe', 'Nafada', 'default1.svg', 1),
(266, 'RHS-266 /2023/2024', 'OSUNKILE FORTUNE ISRAEL', 'Male', '2/10/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3A', 'Gombe', 'Nafada', 'default1.svg', 1),
(267, 'RHS-267 /2023/2024', 'PAMMER GLORIA OLUWATOBI', 'Female', '2/11/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3A', 'Gombe', 'Nafada', 'default2.svg', 1),
(268, 'RHS-268 /2023/2024', 'UMUJE ABIGAIL', 'Female', '2/12/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3A', 'Gombe', 'Nafada', 'default2.svg', 1),
(269, 'RHS-269 /2023/2024', 'WUZOR GOODNESS UGOCHUKWU', 'Male', '2/13/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3A', 'Gombe', 'Nafada', 'default1.svg', 1),
(270, 'RHS-270 /2023/2024', 'ABIOLA IRETIOLA ELIZABETH', 'Female', '2/14/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3B', 'Gombe', 'Nafada', 'default2.svg', 1),
(271, 'RHS-271 /2023/2024', 'ADEBISI MARVELLOUS AYOMIDE', 'Male', '2/15/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3B', 'Gombe', 'Nafada', 'default1.svg', 1),
(272, 'RHS-272 /2023/2024', 'ADENUGA OLUWADARASIMI', 'Female', '2/16/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3B', 'Gombe', 'Nafada', 'default2.svg', 1),
(273, 'RHS-273 /2023/2024', 'ADEWUMI DAVID ADEPONLE', 'Male', '2/17/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3B', 'Gombe', 'Nafada', 'default1.svg', 1),
(274, 'RHS-274 /2023/2024', 'ADEYEMI MIRACLE GABRIEL', 'Male', '2/18/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3B', 'Gombe', 'Nafada', 'default1.svg', 1),
(275, 'RHS-275 /2023/2024', 'AJAYI BOLUWATIFE EZEKIEL', 'Male', '2/19/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3B', 'Gombe', 'Nafada', 'default1.svg', 1),
(276, 'RHS-276 /2023/2024', 'ATAMA MARVIN', 'Male', '2/20/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3B', 'Gombe', 'Nafada', 'default1.svg', 1),
(277, 'RHS-277 /2023/2024', 'AYENI ISRAEL ADETOMI', 'Male', '2/21/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3B', 'Gombe', 'Nafada', 'default1.svg', 1),
(278, 'RHS-278 /2023/2024', 'GBADEBO JULIUS BABATUNDE', 'Male', '2/22/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3B', 'Gombe', 'Nafada', 'default1.svg', 1),
(279, 'RHS-279 /2023/2024', 'MATTHEW PRECIOUS GOODLUCK', 'Male', '2/23/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3B', 'Gombe', 'Nafada', 'default1.svg', 1),
(280, 'RHS-280 /2023/2024', 'OBADARE INIOLUWA REBECCA', 'Female', '2/24/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3B', 'Gombe', 'Nafada', 'default2.svg', 1),
(281, 'RHS-281 /2023/2024', 'OBAFEMI DAVID TOLULOPE', 'Male', '2/25/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3B', 'Gombe', 'Nafada', 'default1.svg', 1),
(282, 'RHS-282 /2023/2024', 'ODUNMBAKU AYOMIDE MAGARET', 'Female', '2/26/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3B', 'Gombe', 'Nafada', 'default2.svg', 1),
(283, 'RHS-283 /2023/2024', 'OGBONA FAVOUR OBIOMA', 'Female', '2/27/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3B', 'Gombe', 'Nafada', 'default2.svg', 1),
(284, 'RHS-284 /2023/2024', 'OLADAPO OLUWASEMILORE ABIGAIL', 'Female', '2/28/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3B', 'Gombe', 'Nafada', 'default2.svg', 1),
(285, 'RHS-285 /2023/2024', 'OLADOSU DORATHY ENIOLA', 'Female', '2/29/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3B', 'Gombe', 'Nafada', 'default2.svg', 1),
(286, 'RHS-286 /2023/2024', 'OLAJIDE VICTOR IFEOLUWA', 'Male', '3/1/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3B', 'Gombe', 'Nafada', 'default1.svg', 1),
(287, 'RHS-287 /2023/2024', 'OLO KEHINDE MONISOLA', 'Female', '3/2/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3B', 'Gombe', 'Nafada', 'default2.svg', 1),
(288, 'RHS-288 /2023/2024', 'OLO TAIWO MOYOSOLA', 'Male', '3/3/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3B', 'Gombe', 'Nafada', 'default1.svg', 1),
(289, 'RHS-289 /2023/2024', 'OLUWASANYA ADENIYI', 'Male', '3/4/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3B', 'Gombe', 'Nafada', 'default1.svg', 1),
(290, 'RHS-290 /2023/2024', 'OLUYEMI EMMANUEL OLUWATOBI', 'Male', '3/5/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3B', 'Gombe', 'Nafada', 'default1.svg', 1),
(291, 'RHS-291 /2023/2024', 'ONIFADE JOSEPH OLUWANIFEMI', 'Male', '3/6/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3B', 'Gombe', 'Nafada', 'default1.svg', 1),
(292, 'RHS-292 /2023/2024', 'SABITU MISTURA BEST', 'Female', '3/7/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3B', 'Gombe', 'Nafada', 'default2.svg', 1),
(293, 'RHS-293 /2023/2024', 'SUNDAY OLAJUWON FOLORUNSHO', 'Male', '3/8/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3B', 'Gombe', 'Nafada', 'default1.svg', 1),
(294, 'RHS-294 /2023/2024', 'SUNDAY RUTH OMOLOLA', 'Female', '3/9/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3B', 'Gombe', 'Nafada', 'default2.svg', 1),
(295, 'RHS-295 /2023/2024', 'TIAMIYU TESLIM AYOMIDE', 'Male', '3/10/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3B', 'Gombe', 'Nafada', 'default1.svg', 1),
(296, 'RHS-296 /2023/2024', 'ABIODUN NIFEMI', 'Female', '3/11/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3C', 'Gombe', 'Nafada', 'default2.svg', 1),
(297, 'RHS-297 /2023/2024', 'ADEBISI ADETOBA MICHAEL', 'Male', '3/12/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3C', 'Gombe', 'Nafada', 'default1.svg', 1),
(298, 'RHS-298 /2023/2024', 'ADEFOKUN ADEIFEOLUWA ESTHER', 'Female', '3/13/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3C', 'Gombe', 'Nafada', 'default2.svg', 1),
(299, 'RHS-299 /2023/2024', 'ADEMOLA BOBOLA ADEKUNLE', 'Male', '3/14/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3C', 'Gombe', 'Nafada', 'default1.svg', 1),
(300, 'RHS-300 /2023/2024', 'ADUBI ISEOLUWA MARY', 'Female', '3/15/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3C', 'Gombe', 'Nafada', 'default2.svg', 1),
(301, 'RHS-301 /2023/2024', 'AJEWOLE JOMILOJU PETER', 'Male', '3/16/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3C', 'Gombe', 'Nafada', 'default1.svg', 1),
(302, 'RHS-302 /2023/2024', 'AKINBODE KEHINDE ESTHER', 'Female', '3/17/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3C', 'Gombe', 'Nafada', 'default2.svg', 1),
(303, 'RHS-303 /2023/2024', 'AKINDELE ANJOLA DEBORAH', 'Female', '3/18/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3C', 'Gombe', 'Nafada', 'default2.svg', 1),
(304, 'RHS-304 /2023/2024', 'AREOLA JOSEPH AYOMIDE', 'Male', '3/19/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3C', 'Gombe', 'Nafada', 'default1.svg', 1),
(305, 'RHS-305 /2023/2024', 'AYINDE ADEBOLA OLUWADAMILARE', 'Male', '3/20/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3C', 'Gombe', 'Nafada', 'default1.svg', 1),
(306, 'RHS-306 /2023/2024', 'AYOGOKE OYINDAMOLA OLATUNDE', 'Male', '3/21/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3C', 'Gombe', 'Nafada', 'default1.svg', 1),
(307, 'RHS-307 /2023/2024', 'AZEEZ FAWAZ AYOMIDE', 'Male', '3/22/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3C', 'Gombe', 'Nafada', 'default1.svg', 1),
(308, 'RHS-308 /2023/2024', 'BABATUNDE OLUWASEGUN ABIODUN', 'Male', '3/23/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3C', 'Gombe', 'Nafada', 'default1.svg', 1),
(309, 'RHS-309 /2023/2024', 'BABATUNDE PRECIOUS DAVID', 'Male', '3/24/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3C', 'Gombe', 'Nafada', 'default1.svg', 1),
(310, 'RHS-310 /2023/2024', 'EKUNDARE PEACE ABIODUN', 'Female', '3/25/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3C', 'Gombe', 'Nafada', 'default2.svg', 1),
(311, 'RHS-311 /2023/2024', 'EKUNDAYO GRACE OMOTAYO', 'Female', '3/26/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3C', 'Gombe', 'Nafada', 'default2.svg', 1),
(312, 'RHS-312 /2023/2024', 'JIMOH MUIZ OLAMILEKAN', 'Male', '3/27/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3C', 'Gombe', 'Nafada', 'default1.svg', 1);
INSERT INTO `students` (`id`, `reg_no`, `fullname`, `gender`, `date_of_birth`, `department`, `home_address`, `parent_no`, `basic`, `class`, `class_ref`, `state_of_origin`, `lga`, `image_url`, `visible`) VALUES
(313, 'RHS-313 /2023/2024', 'OGEDENGBE SAMUEL OLUWASEUN', 'Male', '3/28/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3C', 'Gombe', 'Nafada', 'default1.svg', 1),
(314, 'RHS-314 /2023/2024', 'OLADAPO DORCAS DAMILOLA', 'Female', '3/29/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3C', 'Gombe', 'Nafada', 'default2.svg', 1),
(315, 'RHS-315 /2023/2024', 'OLAGUNJU GLORIA ABIOYE', 'Female', '3/30/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3C', 'Gombe', 'Nafada', 'default2.svg', 1),
(316, 'RHS-316 /2023/2024', 'OLAGUNJU MISHAEL OLORUNYOMI', 'Male', '3/31/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3C', 'Gombe', 'Nafada', 'default1.svg', 1),
(317, 'RHS-317 /2023/2024', 'OLAOSEBIKAN DARASIMI', 'Female', '4/1/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3C', 'Gombe', 'Nafada', 'default2.svg', 1),
(318, 'RHS-318 /2023/2024', 'OLAREWAJU TESTIMONY LUKE', 'Male', '4/2/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3C', 'Gombe', 'Nafada', 'default1.svg', 1),
(319, 'RHS-319 /2023/2024', 'OLUWAFEMI JOSHUA DAMILARE', 'Male', '4/3/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3C', 'Gombe', 'Nafada', 'default1.svg', 1),
(320, 'RHS-320 /2023/2024', 'OLUWAFEMI OLUWATIMILEHIN SARAH', 'Female', '4/4/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3C', 'Gombe', 'Nafada', 'default2.svg', 1),
(321, 'RHS-321 /2023/2024', 'ADEOSUN HEZEKIAH KAYODE', 'Male', '4/5/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3D', 'Gombe', 'Nafada', 'default1.svg', 1),
(322, 'RHS-322 /2023/2024', 'ADEPOJU AJIBIKE HANNAH', 'Female', '4/6/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3D', 'Gombe', 'Nafada', 'default2.svg', 1),
(323, 'RHS-323 /2023/2024', 'ADEYEYE ADEOLA JOSEPHINE', 'Female', '4/7/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3D', 'Gombe', 'Nafada', 'default2.svg', 1),
(324, 'RHS-324 /2023/2024', 'AGBAJE OLUWADAMILARE GOODLUCK', 'Male', '4/8/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3D', 'Gombe', 'Nafada', 'default1.svg', 1),
(325, 'RHS-325 /2023/2024', 'AGUNBIADE ELIJAH OLUWADAMILOLA', 'Male', '4/9/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3D', 'Gombe', 'Nafada', 'default1.svg', 1),
(326, 'RHS-326 /2023/2024', 'AKINBODE TAIWO MARY', 'Female', '4/10/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3D', 'Gombe', 'Nafada', 'default2.svg', 1),
(327, 'RHS-327 /2023/2024', 'AWOKUSIBE IYANUOLUWA ISAAC', 'Male', '4/11/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3D', 'Gombe', 'Nafada', 'default1.svg', 1),
(328, 'RHS-328 /2023/2024', 'AYENI VICTORIA YETUNDE', 'Female', '4/12/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3D', 'Gombe', 'Nafada', 'default2.svg', 1),
(329, 'RHS-329 /2023/2024', 'BABATUNDE DANIEL DELIGHT', 'Male', '4/13/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3D', 'Gombe', 'Nafada', 'default1.svg', 1),
(330, 'RHS-330 /2023/2024', 'DUROJAYE RHODA DARASIMI', 'Female', '4/14/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3D', 'Gombe', 'Nafada', 'default2.svg', 1),
(331, 'RHS-331 /2023/2024', 'GBADEBO ELIJAH SUNDAY', 'Male', '4/15/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3D', 'Gombe', 'Nafada', 'default1.svg', 1),
(332, 'RHS-332 /2023/2024', 'IBRAHIM HAWAWU', 'Female', '4/16/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3D', 'Gombe', 'Nafada', 'default2.svg', 1),
(333, 'RHS-333 /2023/2024', 'OGUNRINU OLAMIDE ABISOLA', 'Female', '4/17/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3D', 'Gombe', 'Nafada', 'default2.svg', 1),
(334, 'RHS-334 /2023/2024', 'OJO OLUWANIFEMI DAVID', 'Male', '4/18/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3D', 'Gombe', 'Nafada', 'default1.svg', 1),
(335, 'RHS-335 /2023/2024', 'OLAWALE GOODNESS TEMITAYO', 'Male', '4/19/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3D', 'Gombe', 'Nafada', 'default1.svg', 1),
(336, 'RHS-336 /2023/2024', 'OLAYINKA IKEOLUWA PHEBE', 'Female', '4/20/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3D', 'Gombe', 'Nafada', 'default2.svg', 1),
(337, 'RHS-337 /2023/2024', 'OLUFEMI TIMILEYIN SUCCESS', 'Female', '4/21/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3D', 'Gombe', 'Nafada', 'default2.svg', 1),
(338, 'RHS-338 /2023/2024', 'OLUWASEUN EMMANUEL OLUWATIMILEHIN', 'Male', '4/22/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3D', 'Gombe', 'Nafada', 'default1.svg', 1),
(339, 'RHS-339 /2023/2024', 'ONI HERITAGE', 'Female', '4/23/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3D', 'Gombe', 'Nafada', 'default2.svg', 1),
(340, 'RHS-340 /2023/2024', 'TAIWO EYITOPE LOIS', 'Female', '4/24/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3D', 'Gombe', 'Nafada', 'default2.svg', 1),
(341, 'RHS-341 /2023/2024', 'WASIU AZEEZ OLUWADAMILARE', 'Male', '4/25/2024', '', 'EDS', '2354', 'Basic9', 'JSS3', 'JSS3D', 'Gombe', 'Nafada', 'default1.svg', 1),
(342, 'RHS-342 /2023/2024', 'ABIODUN ADEOLA RACHAEL', 'Female', '4/26/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1A', 'Gombe', 'Nafada', 'default2.svg', 1),
(343, 'RHS-343 /2023/2024', 'ADENIYI BOLUWATIFE OLAMILEKAN', 'Male', '4/27/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1A', 'Gombe', 'Nafada', 'default1.svg', 1),
(344, 'RHS-344 /2023/2024', 'ADEOLU ADEITE PROSPER', 'Female', '4/28/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1A', 'Gombe', 'Nafada', 'default2.svg', 1),
(345, 'RHS-345 /2023/2024', 'ADETUNJI GIDEON ADEAYO', 'Male', '4/29/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1A', 'Gombe', 'Nafada', 'default1.svg', 1),
(346, 'RHS-346 /2023/2024', 'ADEWALE ADEOLA MARY', 'Female', '4/30/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1A', 'Gombe', 'Nafada', 'default2.svg', 1),
(347, 'RHS-347 /2023/2024', 'ADEYEMI ADEREMI FAVOUR', 'Female', '5/1/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1A', 'Gombe', 'Nafada', 'default2.svg', 1),
(348, 'RHS-348 /2023/2024', 'ADEYEMI GBOLAHAN ENOCH', 'Male', '5/2/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1A', 'Gombe', 'Nafada', 'default1.svg', 1),
(349, 'RHS-349 /2023/2024', 'ADEYEMI INIOLUWA MERCY', 'Female', '5/3/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1A', 'Gombe', 'Nafada', 'default2.svg', 1),
(350, 'RHS-350 /2023/2024', 'AGBAFOR RUTH CHINECHEREM', 'Female', '5/4/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1A', 'Gombe', 'Nafada', 'default2.svg', 1),
(351, 'RHS-351 /2023/2024', 'AJAYI AJIBOLA EBENEZER', 'Male', '5/5/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1A', 'Gombe', 'Nafada', 'default1.svg', 1),
(352, 'RHS-352 /2023/2024', 'AKINJAGUNLA IWALOLA', 'Female', '5/6/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1A', 'Gombe', 'Nafada', 'default2.svg', 1),
(353, 'RHS-353 /2023/2024', 'ALAKE GLORIA AANUOLUWAPO', 'Female', '5/7/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1A', 'Gombe', 'Nafada', 'default2.svg', 1),
(354, 'RHS-354 /2023/2024', 'ALAKE OREOLUWA DANIEL', 'Male', '5/8/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1A', 'Gombe', 'Nafada', 'default1.svg', 1),
(355, 'RHS-355 /2023/2024', 'ALONGE ISREAL OLADAPO', 'Male', '5/9/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1A', 'Gombe', 'Nafada', 'default1.svg', 1),
(356, 'RHS-356 /2023/2024', 'ATEWOGBADE NIFEMI', 'Female', '5/10/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1A', 'Gombe', 'Nafada', 'default2.svg', 1),
(357, 'RHS-357 /2023/2024', 'AYANRINDE KEHINDE BOLUWATIFE', 'Female', '5/11/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1A', 'Gombe', 'Nafada', 'default2.svg', 1),
(358, 'RHS-358 /2023/2024', 'AYOOLA PRECIOUS', 'Female', '5/12/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1A', 'Gombe', 'Nafada', 'default2.svg', 1),
(359, 'RHS-359 /2023/2024', 'BALOGUN OMOWUMI BLESSING', 'Female', '5/13/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1A', 'Gombe', 'Nafada', 'default2.svg', 1),
(360, 'RHS-360 /2023/2024', 'BELLO OYINKANSOLA ESTHER', 'Female', '5/14/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1A', 'Gombe', 'Nafada', 'default2.svg', 1),
(361, 'RHS-361 /2023/2024', 'BOLUWAJI OLUWADAMILARE EMMANUEL', 'Male', '5/15/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1A', 'Gombe', 'Nafada', 'default1.svg', 1),
(362, 'RHS-362 /2023/2024', 'DARAMOLA TOMIWA', 'Male', '5/16/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1A', 'Gombe', 'Nafada', 'default1.svg', 1),
(363, 'RHS-363 /2023/2024', 'ESIONE GOODLUCK CHIEMERIE', 'Female', '5/17/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1A', 'Gombe', 'Nafada', 'default2.svg', 1),
(364, 'RHS-364 /2023/2024', 'FALADE ADEYEMI JULIAHNA', 'Female', '5/18/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1A', 'Gombe', 'Nafada', 'default2.svg', 1),
(365, 'RHS-365 /2023/2024', 'FALUYI MERCY ELIZABETH', 'Female', '5/19/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1A', 'Gombe', 'Nafada', 'default2.svg', 1),
(366, 'RHS-366 /2023/2024', 'FAPOHUNDA OLAYINKA SAMUEL', 'Male', '5/20/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1A', 'Gombe', 'Nafada', 'default1.svg', 1),
(367, 'RHS-367 /2023/2024', 'FATIREGUN SAMUEL OLADELE', 'Male', '5/21/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1A', 'Gombe', 'Nafada', 'default1.svg', 1),
(368, 'RHS-368 /2023/2024', 'ISMAILA KADIJAT AYOMIDE', 'Female', '5/22/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1A', 'Gombe', 'Nafada', 'default2.svg', 1),
(369, 'RHS-369 /2023/2024', 'ISOLA SAMUEL OLATUNBOSUN', 'Male', '5/23/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1A', 'Gombe', 'Nafada', 'default1.svg', 1),
(370, 'RHS-370 /2023/2024', 'OJEKA JOEL', 'Male', '5/24/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1A', 'Gombe', 'Nafada', 'default1.svg', 1),
(371, 'RHS-371 /2023/2024', 'OJO BISOLA OGOOLUWA', 'Female', '5/25/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1A', 'Gombe', 'Nafada', 'default2.svg', 1),
(372, 'RHS-372 /2023/2024', 'OJO OLUWADEMILADE QUEENET', 'Female', '5/26/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1A', 'Gombe', 'Nafada', 'default2.svg', 1),
(373, 'RHS-373 /2023/2024', 'OLADIPUPO PEACE DORCAS', 'Female', '5/27/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1A', 'Gombe', 'Nafada', 'default2.svg', 1),
(374, 'RHS-374 /2023/2024', 'OLOWOOKERE TIMILEYIN SAMUEL', 'Male', '5/28/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1A', 'Gombe', 'Nafada', 'default1.svg', 1),
(375, 'RHS-375 /2023/2024', 'OLUWABUSAYO SUCCESS OLUWAFUNKE', 'Female', '5/29/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1A', 'Gombe', 'Nafada', 'default2.svg', 1),
(376, 'RHS-376 /2023/2024', 'OMOTADE ADEWOLE TESTIMONY', 'Male', '5/30/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1A', 'Gombe', 'Nafada', 'default1.svg', 1),
(377, 'RHS-377 /2023/2024', 'OMOTAYO MICHAEL AKOREDE', 'Male', '5/31/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1A', 'Gombe', 'Nafada', 'default1.svg', 1),
(378, 'RHS-378 /2023/2024', 'SUURU OLANREWAJU EMMANUEL', 'Male', '6/1/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1A', 'Gombe', 'Nafada', 'default1.svg', 1),
(379, 'RHS-379 /2023/2024', 'TOLUWASE KANYINSOLA DEBORAH', 'Female', '6/2/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1A', 'Gombe', 'Nafada', 'default2.svg', 1),
(380, 'RHS-380 /2023/2024', 'ABDULWAHEED MARIAM', 'Female', '6/3/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1B', 'Gombe', 'Nafada', 'default2.svg', 1),
(381, 'RHS-381 /2023/2024', 'ABIDOYE DANIEL', 'Male', '6/4/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1B', 'Gombe', 'Nafada', 'default1.svg', 1),
(382, 'RHS-382 /2023/2024', 'ABIDOYE GODDEY ADEGOKE', 'Male', '6/5/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1B', 'Gombe', 'Nafada', 'default1.svg', 1),
(383, 'RHS-383 /2023/2024', 'ABIOLA OKIKIOLA', 'Female', '6/6/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1B', 'Gombe', 'Nafada', 'default2.svg', 1),
(384, 'RHS-384 /2023/2024', 'ADEGOKE TEMITOPE JEDIDAH', 'Male', '6/7/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1B', 'Gombe', 'Nafada', 'default1.svg', 1),
(385, 'RHS-385 /2023/2024', 'ADEMOKOYA AYOMIDE MARY', 'Female', '6/8/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1B', 'Gombe', 'Nafada', 'default2.svg', 1),
(386, 'RHS-386 /2023/2024', 'ADENIYI ABIODUN SAMUEL', 'Male', '6/9/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1B', 'Gombe', 'Nafada', 'default1.svg', 1),
(387, 'RHS-387 /2023/2024', 'ADEYEMI ADEDAYO ODUNAYO', 'Female', '6/10/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1B', 'Gombe', 'Nafada', 'default2.svg', 1),
(388, 'RHS-388 /2023/2024', 'AGBAFOR FAITHFULLNESS MINESOOMA', 'Female', '6/11/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1B', 'Gombe', 'Nafada', 'default2.svg', 1),
(389, 'RHS-389 /2023/2024', 'AJIBOLA FAVOUR ABIMBOLA', 'Female', '6/12/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1B', 'Gombe', 'Nafada', 'default2.svg', 1),
(390, 'RHS-390 /2023/2024', 'AKANMU SAMUEL PEACE', 'Male', '6/13/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1B', 'Gombe', 'Nafada', 'default1.svg', 1),
(391, 'RHS-391 /2023/2024', 'AKINPELU DANIEL NIFEMI', 'Male', '6/14/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1B', 'Gombe', 'Nafada', 'default1.svg', 1),
(392, 'RHS-392 /2023/2024', 'ALOKO VICTOR OMOKHOSELI', 'Male', '6/15/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1B', 'Gombe', 'Nafada', 'default1.svg', 1),
(393, 'RHS-393 /2023/2024', 'ANIMASAHUN FIYINFOLUWA MARY', 'Female', '6/16/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1B', 'Gombe', 'Nafada', 'default2.svg', 1),
(394, 'RHS-394 /2023/2024', 'AYANRINDE TAIWO OYINKANSOLA', 'Female', '6/17/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1B', 'Gombe', 'Nafada', 'default2.svg', 1),
(395, 'RHS-395 /2023/2024', 'AYENI BOLUWATIFE LOVETH', 'Female', '6/18/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1B', 'Gombe', 'Nafada', 'default2.svg', 1),
(396, 'RHS-396 /2023/2024', 'AYODEJI AYOMIDE ISAAC', 'Male', '6/19/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1B', 'Gombe', 'Nafada', 'default1.svg', 1),
(397, 'RHS-397 /2023/2024', 'BABALOLA TOFUNMI HANNAH', 'Female', '6/20/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1B', 'Gombe', 'Nafada', 'default2.svg', 1),
(398, 'RHS-398 /2023/2024', 'CHINEMUCHI KELECHI', 'Female', '6/21/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1B', 'Gombe', 'Nafada', 'default2.svg', 1),
(399, 'RHS-399 /2023/2024', 'DADA OLUWAREMILEKUN ELIZABETH', 'Female', '6/22/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1B', 'Gombe', 'Nafada', 'default2.svg', 1),
(400, 'RHS-400 /2023/2024', 'EHIBOR SAMSON GAIUS', 'Male', '6/23/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1B', 'Gombe', 'Nafada', 'default1.svg', 1),
(401, 'RHS-401 /2023/2024', 'FADAHUNSI TOFUNMI RACHAEL', 'Female', '6/24/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1B', 'Gombe', 'Nafada', 'default2.svg', 1),
(402, 'RHS-402 /2023/2024', 'FATAI AISHAT AYOMIDE', 'Female', '6/25/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1B', 'Gombe', 'Nafada', 'default2.svg', 1),
(403, 'RHS-403 /2023/2024', 'GBOYELADE SODIQ', 'Male', '6/26/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1B', 'Gombe', 'Nafada', 'default1.svg', 1),
(404, 'RHS-404 /2023/2024', 'IWATAN ODUNAYO OLUWOLE', 'Male', '6/27/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1B', 'Gombe', 'Nafada', 'default1.svg', 1),
(405, 'RHS-405 /2023/2024', 'JEGEDE IYEWUMI PRECIOUS', 'Female', '6/28/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1B', 'Gombe', 'Nafada', 'default2.svg', 1),
(406, 'RHS-406 /2023/2024', 'KAREEM AKOLADE TAOFEEK', 'Male', '6/29/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1B', 'Gombe', 'Nafada', 'default1.svg', 1),
(407, 'RHS-407 /2023/2024', 'MAKINDE CLEMENT OLUWAKOREDE', 'Male', '6/30/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1B', 'Gombe', 'Nafada', 'default1.svg', 1),
(408, 'RHS-408 /2023/2024', 'MOSHOOD RAMAT OLAIDE OLAIDE', 'Female', '7/1/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1B', 'Gombe', 'Nafada', 'default2.svg', 1),
(409, 'RHS-409 /2023/2024', 'OGINNI MARVELOUS OYINLOLA', 'Female', '7/2/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1B', 'Gombe', 'Nafada', 'default2.svg', 1),
(410, 'RHS-410 /2023/2024', 'OGUNDEPO VINCENT OLUWADARASIMI', 'Male', '7/3/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1B', 'Gombe', 'Nafada', 'default1.svg', 1),
(411, 'RHS-411 /2023/2024', 'OJO GABRIEL OLAWALE', 'Male', '7/4/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1B', 'Gombe', 'Nafada', 'default1.svg', 1),
(412, 'RHS-412 /2023/2024', 'OJO TIMILEHIN TOFUNMI', 'Female', '7/5/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1B', 'Gombe', 'Nafada', 'default2.svg', 1),
(413, 'RHS-413 /2023/2024', 'OLAOLUWA AJIBOLA JAMES', 'Male', '7/6/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1B', 'Gombe', 'Nafada', 'default1.svg', 1),
(414, 'RHS-414 /2023/2024', 'OLAYODE PRAISE JOSEPH', 'Male', '7/7/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1B', 'Gombe', 'Nafada', 'default1.svg', 1),
(415, 'RHS-415 /2023/2024', 'OLOWOOKERE MAYOKUN TEMILOLA', 'Female', '7/8/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1B', 'Gombe', 'Nafada', 'default2.svg', 1),
(416, 'RHS-416 /2023/2024', 'OMIDELE GREAT-MERCY HENRY', 'Male', '7/9/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1B', 'Gombe', 'Nafada', 'default1.svg', 1),
(417, 'RHS-417 /2023/2024', 'TAIWO OBALOLUWA ISRAEL', 'Male', '7/10/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1B', 'Gombe', 'Nafada', 'default1.svg', 1),
(418, 'RHS-418 /2023/2024', 'ABIOLA FEYISARA OLAYINKA', 'Female', '7/11/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1C', 'Gombe', 'Nafada', 'default2.svg', 1),
(419, 'RHS-419 /2023/2024', 'ADEDEJI GRACE ADEOLA', 'Female', '7/12/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1C', 'Gombe', 'Nafada', 'default2.svg', 1),
(420, 'RHS-420 /2023/2024', 'ADEFIOYE DAMILARE STEPHEN', 'Male', '7/13/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1C', 'Gombe', 'Nafada', 'default1.svg', 1),
(421, 'RHS-421 /2023/2024', 'ADELEGAN SAMUEL BABATUNDE', 'Male', '7/14/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1C', 'Gombe', 'Nafada', 'default1.svg', 1),
(422, 'RHS-422 /2023/2024', 'ADESUJI AYOMIDE PRECIOUS', 'Female', '7/15/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1C', 'Gombe', 'Nafada', 'default2.svg', 1),
(423, 'RHS-423 /2023/2024', 'ADETUN BRIGHT AGBOOLA', 'Male', '7/16/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1C', 'Gombe', 'Nafada', 'default1.svg', 1),
(424, 'RHS-424 /2023/2024', 'ADEYEMI KEHINDE', 'Female', '7/17/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1C', 'Gombe', 'Nafada', 'default2.svg', 1),
(425, 'RHS-425 /2023/2024', 'AJAYI OLUWAJASAYOMI GOD\'S CARE', 'Female', '7/18/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1C', 'Gombe', 'Nafada', 'default2.svg', 1),
(426, 'RHS-426 /2023/2024', 'AJIJOLA OLUWADAMILOLA EMMANUEL', 'Male', '7/19/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1C', 'Gombe', 'Nafada', 'default1.svg', 1),
(427, 'RHS-427 /2023/2024', 'AJISAFE PAUL ADESOLA', 'Male', '7/20/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1C', 'Gombe', 'Nafada', 'default1.svg', 1),
(428, 'RHS-428 /2023/2024', 'ALOKO VICTORIA', 'Female', '7/21/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1C', 'Gombe', 'Nafada', 'default2.svg', 1),
(429, 'RHS-429 /2023/2024', 'AREMU JOHN OLUWADARASIMI', 'Male', '7/22/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1C', 'Gombe', 'Nafada', 'default1.svg', 1),
(430, 'RHS-430 /2023/2024', 'AROGUNDADE ADEFIOLA JOY', 'Female', '7/23/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1C', 'Gombe', 'Nafada', 'default2.svg', 1),
(431, 'RHS-431 /2023/2024', 'AROWOLO DESMOND FOLARIN', 'Male', '7/24/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1C', 'Gombe', 'Nafada', 'default1.svg', 1),
(432, 'RHS-432 /2023/2024', 'AWE BABALOLA EBENEZER', 'Male', '7/25/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1C', 'Gombe', 'Nafada', 'default1.svg', 1),
(433, 'RHS-433 /2023/2024', 'AWOYEMI AYOMIDE JUDE', 'Male', '7/26/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1C', 'Gombe', 'Nafada', 'default1.svg', 1),
(434, 'RHS-434 /2023/2024', 'BABADE BUKUNMI MATTHEW', 'Male', '7/27/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1C', 'Gombe', 'Nafada', 'default1.svg', 1),
(435, 'RHS-435 /2023/2024', 'DADA GLORIA OLUWADARASIMI', 'Female', '7/28/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1C', 'Gombe', 'Nafada', 'default2.svg', 1),
(436, 'RHS-436 /2023/2024', 'FAPOHUNDA VICTOR', 'Male', '7/29/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1C', 'Gombe', 'Nafada', 'default1.svg', 1),
(437, 'RHS-437 /2023/2024', 'FAYANJU LYDIA ABOLADE', 'Female', '7/30/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1C', 'Gombe', 'Nafada', 'default2.svg', 1),
(438, 'RHS-438 /2023/2024', 'IDOWU KEHINDE RACHAEL', 'Female', '7/31/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1C', 'Gombe', 'Nafada', 'default2.svg', 1),
(439, 'RHS-439 /2023/2024', 'ILESANMI ABIMBOLA', 'Female', '8/1/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1C', 'Gombe', 'Nafada', 'default2.svg', 1),
(440, 'RHS-440 /2023/2024', 'ISHOLA BRIGHT AMOS', 'Male', '8/2/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1C', 'Gombe', 'Nafada', 'default1.svg', 1),
(441, 'RHS-441 /2023/2024', 'NNAMANI TRIUMPH', 'Female', '8/3/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1C', 'Gombe', 'Nafada', 'default2.svg', 1),
(442, 'RHS-442 /2023/2024', 'OBAJOLOWO OLUWANIFEMI RACHEAL', 'Female', '8/4/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1C', 'Gombe', 'Nafada', 'default2.svg', 1),
(443, 'RHS-443 /2023/2024', 'OLADAPO OLUWANIFEMI GLORIA', 'Female', '8/5/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1C', 'Gombe', 'Nafada', 'default2.svg', 1),
(444, 'RHS-444 /2023/2024', 'OLADEJI JESULOSE', 'Female', '8/6/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1C', 'Gombe', 'Nafada', 'default2.svg', 1),
(445, 'RHS-445 /2023/2024', 'OLADIPUPO AYOMIDE ELIZABETH', 'Female', '8/7/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1C', 'Gombe', 'Nafada', 'default2.svg', 1),
(446, 'RHS-446 /2023/2024', 'OLALEYE IBUKUNOLUWA MARY', 'Female', '8/8/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1C', 'Gombe', 'Nafada', 'default2.svg', 1),
(447, 'RHS-447 /2023/2024', 'OLATUNJI TAIWO RUTH', 'Female', '8/9/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1C', 'Gombe', 'Nafada', 'default2.svg', 1),
(448, 'RHS-448 /2023/2024', 'OLAYINKA JOSEPH GOSPEL', 'Male', '8/10/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1C', 'Gombe', 'Nafada', 'default1.svg', 1),
(449, 'RHS-449 /2023/2024', 'ONI DANIEL EYITAYO', 'Male', '8/11/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1C', 'Gombe', 'Nafada', 'default1.svg', 1),
(450, 'RHS-450 /2023/2024', 'OYEKANMI MERCY TOLUWALOPE', 'Female', '8/12/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1C', 'Gombe', 'Nafada', 'default2.svg', 1),
(451, 'RHS-451 /2023/2024', 'SAMUEL ISRAEL', 'Male', '8/13/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1C', 'Gombe', 'Nafada', 'default1.svg', 1),
(452, 'RHS-452 /2023/2024', 'SOLAUDEEN RODIAT', 'Female', '8/14/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1C', 'Gombe', 'Nafada', 'default2.svg', 1),
(453, 'RHS-453 /2023/2024', 'ABDULHAMMED HAMIDAT', 'Female', '8/15/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1D', 'Gombe', 'Nafada', 'default2.svg', 1),
(454, 'RHS-454 /2023/2024', 'ABIOLA KAMALDEEN', 'Male', '8/16/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1D', 'Gombe', 'Nafada', 'default1.svg', 1),
(455, 'RHS-455 /2023/2024', 'ADEBOYEJO MAXWELL OLUWAMAYOMIPOSI', 'Male', '8/17/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1D', 'Gombe', 'Nafada', 'default1.svg', 1),
(456, 'RHS-456 /2023/2024', 'ADEDEJI MERCY', 'Female', '8/18/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1D', 'Gombe', 'Nafada', 'default2.svg', 1),
(457, 'RHS-457 /2023/2024', 'ADEFOWOPE DARASIMI', 'Female', '8/19/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1D', 'Gombe', 'Nafada', 'default2.svg', 1),
(458, 'RHS-458 /2023/2024', 'ADENIGBA SEGUN EMMANUEL', 'Male', '8/20/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1D', 'Gombe', 'Nafada', 'default1.svg', 1),
(459, 'RHS-459 /2023/2024', 'ADENIPEKUN OLUWAJUWONLO EMMANUEL', 'Male', '8/21/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1D', 'Gombe', 'Nafada', 'default1.svg', 1),
(460, 'RHS-460 /2023/2024', 'ADEWUMI SUNDAY BOLUWATIFE', 'Female', '8/22/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1D', 'Gombe', 'Nafada', 'default2.svg', 1),
(461, 'RHS-461 /2023/2024', 'ADEYEMI TAIWO ADEDOTUN', 'Male', '8/23/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1D', 'Gombe', 'Nafada', 'default1.svg', 1),
(462, 'RHS-462 /2023/2024', 'ADEYEYE OKIKIOLA PRECIOUS', 'Female', '8/24/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1D', 'Gombe', 'Nafada', 'default2.svg', 1),
(463, 'RHS-463 /2023/2024', 'AFOLAYAN JOHNSON SEYI', 'Male', '8/25/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1D', 'Gombe', 'Nafada', 'default1.svg', 1),
(464, 'RHS-464 /2023/2024', 'AJAYI CHRISTIANAH MOYINOLUWA', 'Female', '8/26/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1D', 'Gombe', 'Nafada', 'default2.svg', 1),
(465, 'RHS-465 /2023/2024', 'ANIFOWOSE TOBILOBA JOSEPH', 'Male', '8/27/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1D', 'Gombe', 'Nafada', 'default1.svg', 1),
(466, 'RHS-466 /2023/2024', 'AWOPETU TOBILOBA VICTOR', 'Male', '8/28/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1D', 'Gombe', 'Nafada', 'default1.svg', 1),
(467, 'RHS-467 /2023/2024', 'AYODELE ISAIAH GOD\'SWILL', 'Male', '8/29/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1D', 'Gombe', 'Nafada', 'default1.svg', 1),
(468, 'RHS-468 /2023/2024', 'BABATUNDE PRECIOUS OLAREWAJU', 'Male', '8/30/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1D', 'Gombe', 'Nafada', 'default1.svg', 1),
(469, 'RHS-469 /2023/2024', 'BADMOS SODIQ AYOMIDE', 'Male', '8/31/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1D', 'Gombe', 'Nafada', 'default1.svg', 1),
(470, 'RHS-470 /2023/2024', 'CHUKWUEMEKA EMMANUEL OBINA', 'Male', '9/1/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1D', 'Gombe', 'Nafada', 'default1.svg', 1),
(471, 'RHS-471 /2023/2024', 'DAMILARE YETUNDE MARY', 'Female', '9/2/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1D', 'Gombe', 'Nafada', 'default2.svg', 1),
(472, 'RHS-472 /2023/2024', 'DESMOND EMMANUEL IBUKUNOLUWA', 'Male', '9/3/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1D', 'Gombe', 'Nafada', 'default1.svg', 1),
(473, 'RHS-473 /2023/2024', 'FALOSEYI AYOMIDE BLESSING', 'Female', '9/4/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1D', 'Gombe', 'Nafada', 'default2.svg', 1),
(474, 'RHS-474 /2023/2024', 'FAMUREWA EWAOLUWA', 'Female', '9/5/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1D', 'Gombe', 'Nafada', 'default2.svg', 1),
(475, 'RHS-475 /2023/2024', 'FOLORUNSHO OYINDAMOLA', 'Male', '9/6/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1D', 'Gombe', 'Nafada', 'default1.svg', 1),
(476, 'RHS-476 /2023/2024', 'FRIDAY HAPPINESS OLUWAFERANMI', 'Female', '9/7/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1D', 'Gombe', 'Nafada', 'default2.svg', 1),
(477, 'RHS-477 /2023/2024', 'IDOWU TAIWO REBECCA', 'Female', '9/8/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1D', 'Gombe', 'Nafada', 'default2.svg', 1),
(478, 'RHS-478 /2023/2024', 'JOHNSON MICHAEL', 'Male', '9/9/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1D', 'Gombe', 'Nafada', 'default1.svg', 1),
(479, 'RHS-479 /2023/2024', 'OJO OLUWANIFEMI PHEBE', 'Female', '9/10/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1D', 'Gombe', 'Nafada', 'default2.svg', 1),
(480, 'RHS-480 /2023/2024', 'OLAITAN PRECIOUS OLUWANIFEMI', 'Female', '9/11/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1D', 'Gombe', 'Nafada', 'default2.svg', 1),
(481, 'RHS-481 /2023/2024', 'OLAKUNLE INIOLUWA ESTHER', 'Female', '9/12/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1D', 'Gombe', 'Nafada', 'default2.svg', 1),
(482, 'RHS-482 /2023/2024', 'OLALEMI ADEWUMI RACHAEL', 'Female', '9/13/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1D', 'Gombe', 'Nafada', 'default2.svg', 1),
(483, 'RHS-483 /2023/2024', 'OLANIRAN TREASURE', 'Female', '9/14/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1D', 'Gombe', 'Nafada', 'default2.svg', 1),
(484, 'RHS-484 /2023/2024', 'OLAOSEBIKAN PRECIOUS OLAMIDE', 'Female', '9/15/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1D', 'Gombe', 'Nafada', 'default2.svg', 1),
(485, 'RHS-485 /2023/2024', 'OLORUNTOYIN JESUTOMIWO DESMOND', 'Male', '9/16/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1D', 'Gombe', 'Nafada', 'default1.svg', 1),
(486, 'RHS-486 /2023/2024', 'OLUWATOSIN ADESEWA RACHAEL', 'Female', '9/17/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1D', 'Gombe', 'Nafada', 'default2.svg', 1),
(487, 'RHS-487 /2023/2024', 'OMONIYI ISRAEL FAVOUR', 'Male', '9/18/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1D', 'Gombe', 'Nafada', 'default1.svg', 1),
(488, 'RHS-488 /2023/2024', 'OTI ABOLADE GIFT', 'Female', '9/19/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1D', 'Gombe', 'Nafada', 'default2.svg', 1),
(489, 'RHS-489 /2023/2024', 'OWOPETU ELIZABETH IYANUOLUWA', 'Female', '9/20/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1D', 'Gombe', 'Nafada', 'default2.svg', 1),
(490, 'RHS-490 /2023/2024', 'SABITU HERITAGE', 'Male', '9/21/2024', '', 'EDS', '2354', '', 'SSS1', 'SSS1D', 'Gombe', 'Nafada', 'default1.svg', 1),
(491, 'RHS-491 /2023/2024', 'ABIODUN OLUWANIFEMI EUNICE', 'Female', '9/22/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2A', 'Gombe', 'Nafada', 'default2.svg', 1),
(492, 'RHS-492 /2023/2024', 'ADEBAYO FAVOUR ADEDUTAN', 'Female', '9/23/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2A', 'Gombe', 'Nafada', 'default2.svg', 1),
(493, 'RHS-493 /2023/2024', 'ADEJOLA BLESSING ABISOLA', 'Female', '9/24/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2A', 'Gombe', 'Nafada', 'default2.svg', 1),
(494, 'RHS-494 /2023/2024', 'ADELEKE AYOBAMI ADEWALE', 'Male', '9/25/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2A', 'Gombe', 'Nafada', 'default1.svg', 1),
(495, 'RHS-495 /2023/2024', 'ADEPOJU JESUTOFUNMI JULIANAH', 'Female', '9/26/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2A', 'Gombe', 'Nafada', 'default2.svg', 1),
(496, 'RHS-496 /2023/2024', 'ADESINA GOODNESS OLAMIDE', 'Female', '9/27/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2A', 'Gombe', 'Nafada', 'default2.svg', 1),
(497, 'RHS-497 /2023/2024', 'ADUMADEYIN DAVID AKINTUNDE', 'Male', '9/28/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2A', 'Gombe', 'Nafada', 'default1.svg', 1),
(498, 'RHS-498 /2023/2024', 'AJAGUNA IYEWUMI OLUWADARASIMI', 'Female', '9/29/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2A', 'Gombe', 'Nafada', 'default2.svg', 1),
(499, 'RHS-499 /2023/2024', 'AKINOLA EXCELLENCE ELIZABETH', 'Female', '9/30/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2A', 'Gombe', 'Nafada', 'default2.svg', 1),
(500, 'RHS-500 /2023/2024', 'AKINYEMI SARAH ATINUKE', 'Female', '10/1/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2A', 'Gombe', 'Nafada', 'default2.svg', 1),
(501, 'RHS-501 /2023/2024', 'ALO STEPHEN OLUWAFIFUNMI', 'Male', '10/2/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2A', 'Gombe', 'Nafada', 'default1.svg', 1),
(502, 'RHS-502 /2023/2024', 'ALUKO BRIGHT JOSIAH', 'Male', '10/3/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2A', 'Gombe', 'Nafada', 'default1.svg', 1),
(503, 'RHS-503 /2023/2024', 'AMURE OLUWAFISAYOMI RACHAEL', 'Female', '10/4/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2A', 'Gombe', 'Nafada', 'default2.svg', 1),
(504, 'RHS-504 /2023/2024', 'ARIYO OLUWATIMILEHIN DEBORAH', 'Female', '10/5/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2A', 'Gombe', 'Nafada', 'default2.svg', 1),
(505, 'RHS-505 /2023/2024', 'ASAOLU ELIZABETH OLUWASEUN', 'Female', '10/6/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2A', 'Gombe', 'Nafada', 'default2.svg', 1),
(506, 'RHS-506 /2023/2024', 'AYENI KEHINDE AYOBAMI', 'Male', '10/7/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2A', 'Gombe', 'Nafada', 'default1.svg', 1),
(507, 'RHS-507 /2023/2024', 'FALODE GBEMISOLA ESTHER', 'Female', '10/8/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2A', 'Gombe', 'Nafada', 'default2.svg', 1),
(508, 'RHS-508 /2023/2024', 'FAYEBA KANYINSOLA ESTHER', 'Female', '10/9/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2A', 'Gombe', 'Nafada', 'default2.svg', 1),
(509, 'RHS-509 /2023/2024', 'KAYODE SAMSON ADEBUSAYO', 'Male', '10/10/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2A', 'Gombe', 'Nafada', 'default1.svg', 1),
(510, 'RHS-510 /2023/2024', 'KOMOLAFE SODIQ TIMILEHIN', 'Male', '10/11/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2A', 'Gombe', 'Nafada', 'default1.svg', 1),
(511, 'RHS-511 /2023/2024', 'ODOGUN EMMANUEL', 'Male', '10/12/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2A', 'Gombe', 'Nafada', 'default1.svg', 1),
(512, 'RHS-512 /2023/2024', 'OKOYA BASHIT GBOLAHAN', 'Male', '10/13/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2A', 'Gombe', 'Nafada', 'default1.svg', 1),
(513, 'RHS-513 /2023/2024', 'OKUNOLA ABIGAEL OLUWAFIFUNMI', 'Female', '10/14/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2A', 'Gombe', 'Nafada', 'default2.svg', 1),
(514, 'RHS-514 /2023/2024', 'OLADELE TIJESUNIMI ESTHER', 'Female', '10/15/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2A', 'Gombe', 'Nafada', 'default2.svg', 1),
(515, 'RHS-515 /2023/2024', 'OLALEMI ADEDAMOLA MOSES', 'Male', '10/16/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2A', 'Gombe', 'Nafada', 'default1.svg', 1),
(516, 'RHS-516 /2023/2024', 'OLAREWAJU OLAJUMOKE AYOMIDE', 'Female', '10/17/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2A', 'Gombe', 'Nafada', 'default2.svg', 1),
(517, 'RHS-517 /2023/2024', 'OLAWALE MERCY TEMIDAYO', 'Female', '10/18/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2A', 'Gombe', 'Nafada', 'default2.svg', 1),
(518, 'RHS-518 /2023/2024', 'OLOWOYO MERCY ELIZABETH', 'Female', '10/19/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2A', 'Gombe', 'Nafada', 'default2.svg', 1),
(519, 'RHS-519 /2023/2024', 'ORIMOGUNJE JESUJOBA ESTHER', 'Female', '10/20/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2A', 'Gombe', 'Nafada', 'default2.svg', 1),
(520, 'RHS-520 /2023/2024', 'ORIOWO OLADIMEJI JONATHAN', 'Male', '10/21/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2A', 'Gombe', 'Nafada', 'default1.svg', 1),
(521, 'RHS-521 /2023/2024', 'ORIOWO OTITOOLUWA', 'Male', '10/22/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2A', 'Gombe', 'Nafada', 'default1.svg', 1),
(522, 'RHS-522 /2023/2024', 'SANUSI ISMAIL', 'Male', '10/23/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2A', 'Gombe', 'Nafada', 'default1.svg', 1),
(523, 'RHS-523 /2023/2024', 'ADEDEJI VICTOR ADENIYI', 'Male', '10/24/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2B', 'Gombe', 'Nafada', 'default1.svg', 1),
(524, 'RHS-524 /2023/2024', 'ADENIRAN TOMISIN SUSAN', 'Female', '10/25/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2B', 'Gombe', 'Nafada', 'default2.svg', 1),
(525, 'RHS-525 /2023/2024', 'ADETUNJI ABAYOMI FELIX', 'Male', '10/26/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2B', 'Gombe', 'Nafada', 'default1.svg', 1),
(526, 'RHS-526 /2023/2024', 'ADEWALE ABDULWARIS AKOREDE', 'Male', '10/27/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2B', 'Gombe', 'Nafada', 'default1.svg', 1),
(527, 'RHS-527 /2023/2024', 'AFOLABI ALABA SAMUEL', 'Male', '10/28/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2B', 'Gombe', 'Nafada', 'default1.svg', 1),
(528, 'RHS-528 /2023/2024', 'AJILORE VICTOR OLUWATOBI', 'Male', '10/29/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2B', 'Gombe', 'Nafada', 'default1.svg', 1),
(529, 'RHS-529 /2023/2024', 'AKINWALE EBUNOLUWA PHEBE', 'Female', '10/30/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2B', 'Gombe', 'Nafada', 'default2.svg', 1),
(530, 'RHS-530 /2023/2024', 'AKINYEMI EMMANUEL DADA', 'Male', '10/31/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2B', 'Gombe', 'Nafada', 'default1.svg', 1),
(531, 'RHS-531 /2023/2024', 'AKPHOMRUGHE ONOME ISRAEL', 'Male', '11/1/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2B', 'Gombe', 'Nafada', 'default1.svg', 1),
(532, 'RHS-532 /2023/2024', 'ANJORIN EMMANUEL OLUWASEUN', 'Male', '11/2/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2B', 'Gombe', 'Nafada', 'default1.svg', 1),
(533, 'RHS-533 /2023/2024', 'AYENI FOLASADE ELIZABETH', 'Female', '11/3/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2B', 'Gombe', 'Nafada', 'default2.svg', 1),
(534, 'RHS-534 /2023/2024', 'AYENI TAIWO AYOMIDE', 'Male', '11/4/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2B', 'Gombe', 'Nafada', 'default1.svg', 1),
(535, 'RHS-535 /2023/2024', 'AYODEJI AYOTOMIWA MOSOPEOLUWA', 'Male', '11/5/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2B', 'Gombe', 'Nafada', 'default1.svg', 1),
(536, 'RHS-536 /2023/2024', 'BABADE ISRAEL OLALEKAN', 'Male', '11/6/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2B', 'Gombe', 'Nafada', 'default1.svg', 1),
(537, 'RHS-537 /2023/2024', 'FALAYE ISRAEL OMOKOLADE', 'Male', '11/7/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2B', 'Gombe', 'Nafada', 'default1.svg', 1),
(538, 'RHS-538 /2023/2024', 'FASAKIN GOODNESS PETER', 'Male', '11/8/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2B', 'Gombe', 'Nafada', 'default1.svg', 1),
(539, 'RHS-539 /2023/2024', 'GIWA MARVELLOUS YETUNDE', 'Female', '11/9/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2B', 'Gombe', 'Nafada', 'default2.svg', 1),
(540, 'RHS-540 /2023/2024', 'IDRIS HABIBAT AYOBAMI', 'Female', '11/10/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2B', 'Gombe', 'Nafada', 'default2.svg', 1),
(541, 'RHS-541 /2023/2024', 'KAREEM ANGEL OLAMIDE', 'Female', '11/11/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2B', 'Gombe', 'Nafada', 'default2.svg', 1),
(542, 'RHS-542 /2023/2024', 'MARUF AANUOLUWAPO COMFORT', 'Female', '11/12/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2B', 'Gombe', 'Nafada', 'default2.svg', 1),
(543, 'RHS-543 /2023/2024', 'OGUNDIPE FOLAKEMI OLAMIDE', 'Female', '11/13/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2B', 'Gombe', 'Nafada', 'default2.svg', 1),
(544, 'RHS-544 /2023/2024', 'OLALEMI ADETOLA ELIZABETH', 'Female', '11/14/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2B', 'Gombe', 'Nafada', 'default2.svg', 1),
(545, 'RHS-545 /2023/2024', 'OLANBIWONUN DAMILOLA ISRAEL', 'Male', '11/15/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2B', 'Gombe', 'Nafada', 'default1.svg', 1),
(546, 'RHS-546 /2023/2024', 'OLATUBOSUN AYOMIDE SAMSON', 'Male', '11/16/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2B', 'Gombe', 'Nafada', 'default1.svg', 1),
(547, 'RHS-547 /2023/2024', 'OLAYIDE FAVOUR TOBILOBA', 'Male', '11/17/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2B', 'Gombe', 'Nafada', 'default1.svg', 1),
(548, 'RHS-548 /2023/2024', 'OLORUNTOYIN JESUTOMIWA DOMINION', 'Male', '11/18/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2B', 'Gombe', 'Nafada', 'default1.svg', 1),
(549, 'RHS-549 /2023/2024', 'OLOWE ADEDAMOLA OLUBUNMI', 'Female', '11/19/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2B', 'Gombe', 'Nafada', 'default2.svg', 1),
(550, 'RHS-550 /2023/2024', 'OLUWAFEMI OLUWATOFUNMI MARYN', 'Female', '11/20/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2B', 'Gombe', 'Nafada', 'default2.svg', 1),
(551, 'RHS-551 /2023/2024', 'ONI OLUWADARASIMI DEBORAH', 'Female', '11/21/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2B', 'Gombe', 'Nafada', 'default2.svg', 1),
(552, 'RHS-552 /2023/2024', 'OWOLABI SARAT FEYISARA', 'Female', '11/22/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2B', 'Gombe', 'Nafada', 'default2.svg', 1),
(553, 'RHS-553 /2023/2024', 'RAUF MUBARAK AYOMIDE', 'Male', '11/23/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2B', 'Gombe', 'Nafada', 'default1.svg', 1),
(554, 'RHS-554 /2023/2024', 'SASONA EMMANUEL', 'Male', '11/24/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2B', 'Gombe', 'Nafada', 'default1.svg', 1),
(555, 'RHS-555 /2023/2024', 'ABDUL-LATEEF FATHIA OMOSHILEOLA', 'Female', '11/25/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2C', 'Gombe', 'Nafada', 'default2.svg', 1),
(556, 'RHS-556 /2023/2024', 'ABDULAZEEZ MARIAM YETUNDE', 'Female', '11/26/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2C', 'Gombe', 'Nafada', 'default2.svg', 1),
(557, 'RHS-557 /2023/2024', 'ABDULMUEEZ HARUNA HALIMAT', 'Female', '11/27/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2C', 'Gombe', 'Nafada', 'default2.svg', 1),
(558, 'RHS-558 /2023/2024', 'ABIADE ABDULLAHI AYOMIDE', 'Male', '11/28/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2C', 'Gombe', 'Nafada', 'default1.svg', 1),
(559, 'RHS-559 /2023/2024', 'ADEBISI PRECIOUS EMMANUEL', 'Male', '11/29/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2C', 'Gombe', 'Nafada', 'default1.svg', 1),
(560, 'RHS-560 /2023/2024', 'ADEWALE SOLOMON OLUWAFIKAYOMI', 'Male', '11/30/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2C', 'Gombe', 'Nafada', 'default1.svg', 1),
(561, 'RHS-561 /2023/2024', 'ADEWOLE TEMILOLUWA RUTH', 'Female', '12/1/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2C', 'Gombe', 'Nafada', 'default2.svg', 1),
(562, 'RHS-562 /2023/2024', 'AGBOOLA DARASIMI', 'Female', '12/2/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2C', 'Gombe', 'Nafada', 'default2.svg', 1),
(563, 'RHS-563 /2023/2024', 'AJAYI FAVOUR OMOWUMI', 'Female', '12/3/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2C', 'Gombe', 'Nafada', 'default2.svg', 1),
(564, 'RHS-564 /2023/2024', 'AJEWOLE SAMUEL ADEDOYIN', 'Male', '12/4/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2C', 'Gombe', 'Nafada', 'default1.svg', 1),
(565, 'RHS-565 /2023/2024', 'ALUKO ESTHER OPEYEMI', 'Female', '12/5/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2C', 'Gombe', 'Nafada', 'default2.svg', 1),
(566, 'RHS-566 /2023/2024', 'AREOLA FOPESAYO BIBIJESU', 'Male', '12/6/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2C', 'Gombe', 'Nafada', 'default1.svg', 1),
(567, 'RHS-567 /2023/2024', 'AROWOLO MOTUNRAYO DEBORAH', 'Female', '12/7/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2C', 'Gombe', 'Nafada', 'default2.svg', 1),
(568, 'RHS-568 /2023/2024', 'AWE ALEX ENIADE', 'Male', '12/8/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2C', 'Gombe', 'Nafada', 'default1.svg', 1),
(569, 'RHS-569 /2023/2024', 'AWOKUSIBE PEACE BUKOLA', 'Female', '12/9/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2C', 'Gombe', 'Nafada', 'default2.svg', 1),
(570, 'RHS-570 /2023/2024', 'AWOPEJU TENIOLA CHARITY', 'Female', '12/10/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2C', 'Gombe', 'Nafada', 'default2.svg', 1),
(571, 'RHS-571 /2023/2024', 'AYOOLA OYINDAMOLA ESTHER', 'Female', '12/11/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2C', 'Gombe', 'Nafada', 'default2.svg', 1),
(572, 'RHS-572 /2023/2024', 'BADMUS AZEEZ ADENIYI', 'Male', '12/12/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2C', 'Gombe', 'Nafada', 'default1.svg', 1),
(573, 'RHS-573 /2023/2024', 'EBINUM ELIZABETH OLUWAFEYIKEMI', 'Female', '12/13/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2C', 'Gombe', 'Nafada', 'default2.svg', 1),
(574, 'RHS-574 /2023/2024', 'FRIDAY VICTOR OLUWAPAMILERIN', 'Male', '12/14/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2C', 'Gombe', 'Nafada', 'default1.svg', 1),
(575, 'RHS-575 /2023/2024', 'GIWA VICTOR OLASUNKANMI', 'Male', '12/15/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2C', 'Gombe', 'Nafada', 'default1.svg', 1),
(576, 'RHS-576 /2023/2024', 'KOLADE OLUWAFEMI JOSEPH', 'Male', '12/16/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2C', 'Gombe', 'Nafada', 'default1.svg', 1),
(577, 'RHS-577 /2023/2024', 'OBASANMI MAYOWA', 'Male', '12/17/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2C', 'Gombe', 'Nafada', 'default1.svg', 1),
(578, 'RHS-578 /2023/2024', 'OGEDENGBE OLUWAGBOTEMI VICTORIA', 'Female', '12/18/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2C', 'Gombe', 'Nafada', 'default2.svg', 1),
(579, 'RHS-579 /2023/2024', 'OGUNMOKUN TOFUNMI OMOTAYO', 'Female', '12/19/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2C', 'Gombe', 'Nafada', 'default2.svg', 1),
(580, 'RHS-580 /2023/2024', 'OJEDELE OLUWAFAJULOHAN SAMUEL', 'Male', '12/20/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2C', 'Gombe', 'Nafada', 'default1.svg', 1),
(581, 'RHS-581 /2023/2024', 'OLAREWAJU AYOMIDE', 'Female', '12/21/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2C', 'Gombe', 'Nafada', 'default2.svg', 1),
(582, 'RHS-582 /2023/2024', 'OLAYINKA INIOLUWA ISAAC', 'Male', '12/22/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2C', 'Gombe', 'Nafada', 'default1.svg', 1),
(583, 'RHS-583 /2023/2024', 'OLOYEDE MARY OLUWANIFEMI', 'Female', '12/23/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2C', 'Gombe', 'Nafada', 'default2.svg', 1),
(584, 'RHS-584 /2023/2024', 'OPAWALE GIDEON GLORY', 'Male', '12/24/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2C', 'Gombe', 'Nafada', 'default1.svg', 1),
(585, 'RHS-585 /2023/2024', 'OWOLABI OLUWASEUNFUNMI PAUL', 'Male', '12/25/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2C', 'Gombe', 'Nafada', 'default1.svg', 1),
(586, 'RHS-586 /2023/2024', 'OYEYEMI OLALEKAN DESMOND', 'Male', '12/26/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2C', 'Gombe', 'Nafada', 'default1.svg', 1),
(587, 'RHS-587 /2023/2024', 'SAMSON SAMUEL BOLUWATIFE', 'Male', '12/27/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2C', 'Gombe', 'Nafada', 'default1.svg', 1),
(588, 'RHS-588 /2023/2024', 'ADEBISI FAVOUR AYOBAMI', 'Male', '12/28/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2D', 'Gombe', 'Nafada', 'default1.svg', 1),
(589, 'RHS-589 /2023/2024', 'ADEMOKOYA EMMANUEL WALE', 'Male', '12/29/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2D', 'Gombe', 'Nafada', 'default1.svg', 1),
(590, 'RHS-590 /2023/2024', 'ADENIYI OREOFE OLUWASEUNFUNMI', 'Female', '12/30/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2D', 'Gombe', 'Nafada', 'default2.svg', 1),
(591, 'RHS-591 /2023/2024', 'AJAYI NINIOLA CHRISTIANAH', 'Female', '12/31/2024', '', 'EDS', '2354', '', 'SSS2', 'SSS2D', 'Gombe', 'Nafada', 'default2.svg', 1),
(592, 'RHS-592 /2023/2024', 'AJEWOLE REJOICE OPEYEMI', 'Female', '1/1/2025', '', 'EDS', '2354', '', 'SSS2', 'SSS2D', 'Gombe', 'Nafada', 'default2.svg', 1),
(593, 'RHS-593 /2023/2024', 'AJIBOYE DAVID TOBILOBA', 'Male', '1/2/2025', '', 'EDS', '2354', '', 'SSS2', 'SSS2D', 'Gombe', 'Nafada', 'default1.svg', 1),
(594, 'RHS-594 /2023/2024', 'AKANBI GIDEON OLUWASEUN', 'Male', '1/3/2025', '', 'EDS', '2354', '', 'SSS2', 'SSS2D', 'Gombe', 'Nafada', 'default1.svg', 1),
(595, 'RHS-595 /2023/2024', 'AKINOLA DOLAPO MARY', 'Female', '1/4/2025', '', 'EDS', '2354', '', 'SSS2', 'SSS2D', 'Gombe', 'Nafada', 'default2.svg', 1),
(596, 'RHS-596 /2023/2024', 'AKINYEMI AJOKE OLUWADAMILOLA', 'Female', '1/5/2025', '', 'EDS', '2354', '', 'SSS2', 'SSS2D', 'Gombe', 'Nafada', 'default2.svg', 1),
(597, 'RHS-597/2023/2024', 'AUDU TITILOPE ELIZABETH', 'Female', '1/6/2025', '', 'EDS', '2354', '', 'SSS2', 'SSS2D', 'Gombe', 'Nafada', 'default2.svg', 1),
(598, 'RHS-598/2023/2024', 'AYENI TOBILOBA', 'Male', '1/7/2025', '', 'EDS', '2354', '', 'SSS2', 'SSS2D', 'Gombe', 'Nafada', 'default1.svg', 1),
(599, 'RHS-599/2023/2024', 'BABALOLA VICTOR JESUTOFUNMI', 'Male', '1/8/2025', '', 'EDS', '2354', '', 'SSS2', 'SSS2D', 'Gombe', 'Nafada', 'default1.svg', 1),
(600, 'RHS-600/2023/2024', 'BEPO ADEOLA PRECIOUS', 'Female', '1/9/2025', '', 'EDS', '2354', '', 'SSS2', 'SSS2D', 'Gombe', 'Nafada', 'default2.svg', 1),
(601, 'RHS-601/2023/2024', 'DURODOLA OLUWAPAMILERIN OLUWADUNSIN', 'Male', '1/10/2025', '', 'EDS', '2354', '', 'SSS2', 'SSS2D', 'Gombe', 'Nafada', 'default1.svg', 1),
(602, 'RHS-602/2023/2024', 'ENE BLESSING OLUWATOBILOBA', 'Female', '1/11/2025', '', 'EDS', '2354', '', 'SSS2', 'SSS2D', 'Gombe', 'Nafada', 'default2.svg', 1),
(603, 'RHS-603/2023/2024', 'FAGBEMIRO PRECIOUS AANUOLUWAPO', 'Female', '1/12/2025', '', 'EDS', '2354', '', 'SSS2', 'SSS2D', 'Gombe', 'Nafada', 'default2.svg', 1),
(604, 'RHS-604/2023/2024', 'FOLORUNSHO TAIWO OLAMIDE', 'Female', '1/13/2025', '', 'EDS', '2354', '', 'SSS2', 'SSS2D', 'Gombe', 'Nafada', 'default2.svg', 1),
(605, 'RHS-605/2023/2024', 'IDOWU BOLANLE REBECCA', 'Female', '1/14/2025', '', 'EDS', '2354', '', 'SSS2', 'SSS2D', 'Gombe', 'Nafada', 'default2.svg', 1),
(606, 'RHS-606/2023/2024', 'KAYODE ADURAGBEMI TIMILEHIN', 'Male', '1/15/2025', '', 'EDS', '2354', '', 'SSS2', 'SSS2D', 'Gombe', 'Nafada', 'default1.svg', 1),
(607, 'RHS-607/2023/2024', 'KOMOLAFE AKINYEMI AYOMIDE', 'Male', '1/16/2025', '', 'EDS', '2354', '', 'SSS2', 'SSS2D', 'Gombe', 'Nafada', 'default1.svg', 1),
(608, 'RHS-608/2023/2024', 'OJO CALEB OLAJIDE', 'Male', '1/17/2025', '', 'EDS', '2354', '', 'SSS2', 'SSS2D', 'Gombe', 'Nafada', 'default1.svg', 1),
(609, 'RHS-609/2023/2024', 'OKE OLUWANIFEMI', 'Male', '1/18/2025', '', 'EDS', '2354', '', 'SSS2', 'SSS2D', 'Gombe', 'Nafada', 'default1.svg', 1),
(610, 'RHS-610/2023/2024', 'OLADEJO SUNDAY AYOMIDE', 'Male', '1/19/2025', '', 'EDS', '2354', '', 'SSS2', 'SSS2D', 'Gombe', 'Nafada', 'default1.svg', 1),
(611, 'RHS-611/2023/2024', 'OLAGUNJU FAITH OLUWABUNMI', 'Female', '1/20/2025', '', 'EDS', '2354', '', 'SSS2', 'SSS2D', 'Gombe', 'Nafada', 'default2.svg', 1),
(612, 'RHS-612/2023/2024', 'OLAGUNJU OLALAKEN AYOMIDE', 'Male', '1/21/2025', '', 'EDS', '2354', '', 'SSS2', 'SSS2D', 'Gombe', 'Nafada', 'default1.svg', 1),
(613, 'RHS-613/2023/2024', 'OLALEKAN ESTHER PAMILERIN', 'Female', '1/22/2025', '', 'EDS', '2354', '', 'SSS2', 'SSS2D', 'Gombe', 'Nafada', 'default2.svg', 1),
(614, 'RHS-614/2023/2024', 'OLOWOOKERE CONVENANT KOLADE', 'Male', '1/23/2025', '', 'EDS', '2354', '', 'SSS2', 'SSS2D', 'Gombe', 'Nafada', 'default1.svg', 1),
(615, 'RHS-615/2023/2024', 'OLUSAKIN AKINBOBOLA BLESSING', 'Male', '1/24/2025', '', 'EDS', '2354', '', 'SSS2', 'SSS2D', 'Gombe', 'Nafada', 'default1.svg', 1),
(616, 'RHS-616/2023/2024', 'OLUWAYE SAMUEL ADEOYE', 'Male', '1/25/2025', '', 'EDS', '2354', '', 'SSS2', 'SSS2D', 'Gombe', 'Nafada', 'default1.svg', 1),
(617, 'RHS-617/2023/2024', 'OMOTADE ADEBOLA SURPRISE', 'Female', '1/26/2025', '', 'EDS', '2354', '', 'SSS2', 'SSS2D', 'Gombe', 'Nafada', 'default2.svg', 1),
(618, 'RHS-618/2023/2024', 'OYEDELE GIDEON OLAITAN', 'Male', '1/27/2025', '', 'EDS', '2354', '', 'SSS2', 'SSS2D', 'Gombe', 'Nafada', 'default1.svg', 1),
(619, 'RHS-619/2023/2024', 'OYUNDOYIN GOODNESS SUNDAY', 'Male', '1/28/2025', '', 'EDS', '2354', '', 'SSS2', 'SSS2D', 'Gombe', 'Nafada', 'default1.svg', 1),
(620, 'RHS-620/2023/2024', 'PHILIP-NKEM JOY FLOURISH', 'Female', '1/29/2025', '', 'EDS', '2354', '', 'SSS2', 'SSS2D', 'Gombe', 'Nafada', 'default2.svg', 1),
(621, 'RHS-621/2023/2024', 'UMUJE FAVOUR MERCY', 'Female', '1/30/2025', '', 'EDS', '2354', '', 'SSS2', 'SSS2D', 'Gombe', 'Nafada', 'default2.svg', 1),
(622, 'RHS-622/2023/2024', 'ADEBAYO EMMANUEL OLAYIWOLA', 'Male', '1/31/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3A', 'Gombe', 'Nafada', 'default1.svg', 1),
(623, 'RHS-623/2023/2024', 'ADEKUNLE ESTHER ADENIKE', 'Female', '2/1/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3A', 'Gombe', 'Nafada', 'default2.svg', 1),
(624, 'RHS-624/2023/2024', 'ADEOSUN MARY NIFEMI', 'Female', '2/2/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3A', 'Gombe', 'Nafada', 'default2.svg', 1),
(625, 'RHS-625/2023/2024', 'AJAYI OLAREWAJU JOEL', 'Male', '2/3/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3A', 'Gombe', 'Nafada', 'default1.svg', 1),
(626, 'RHS-626/2023/2024', 'AKANBI SILAS FAITHFULNESS', 'Male', '2/4/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3A', 'Gombe', 'Nafada', 'default1.svg', 1),
(627, 'RHS-627/2023/2024', 'AMURE FEYISARA MOYINOLUWA', 'Female', '2/5/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3A', 'Gombe', 'Nafada', 'default2.svg', 1),
(628, 'RHS-628/2023/2024', 'ANJORIN BOLUWATIFE', '', '2/6/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3A', 'Gombe', 'Nafada', '', 1),
(629, 'RHS-629/2023/2024', 'ANWUTA DANIEL PETER', 'Male', '2/7/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3A', 'Gombe', 'Nafada', 'default1.svg', 1),
(630, 'RHS-630/2023/2024', 'AREMU RACHAEL ENIOLA', 'Female', '2/8/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3A', 'Gombe', 'Nafada', 'default2.svg', 1),
(631, 'RHS-631/2023/2024', 'AWE ABISOLA ELIZABETH', 'Female', '2/9/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3A', 'Gombe', 'Nafada', 'default2.svg', 1),
(632, 'RHS-632/2023/2024', 'AYOOLA LAWRENCE AYODEJI', 'Male', '2/10/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3A', 'Gombe', 'Nafada', 'default1.svg', 1),
(633, 'RHS-633/2023/2024', 'BEPO ADEYEMI EMMANUEL', 'Male', '2/11/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3A', 'Gombe', 'Nafada', 'default1.svg', 1),
(634, 'RHS-634/2023/2024', 'FAMILUSI AYOMIDE HEZEKIAH', 'Male', '2/12/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3A', 'Gombe', 'Nafada', 'default1.svg', 1);
INSERT INTO `students` (`id`, `reg_no`, `fullname`, `gender`, `date_of_birth`, `department`, `home_address`, `parent_no`, `basic`, `class`, `class_ref`, `state_of_origin`, `lga`, `image_url`, `visible`) VALUES
(635, 'RHS-635/2023/2024', 'FOWOWE JESUTOFUNMI CHRISTIANAH', 'Female', '2/13/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3A', 'Gombe', 'Nafada', 'default2.svg', 1),
(636, 'RHS-636/2023/2024', 'HAASTRUP JOSHUA JUWON', 'Male', '2/14/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3A', 'Gombe', 'Nafada', 'default1.svg', 1),
(637, 'RHS-637/2023/2024', 'HAMMED HAWAWU', 'Female', '2/15/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3A', 'Gombe', 'Nafada', 'default2.svg', 1),
(638, 'RHS-638/2023/2024', 'IBIKUNLE PEACE JOSIAH', 'Male', '2/16/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3A', 'Gombe', 'Nafada', 'default1.svg', 1),
(639, 'RHS-639/2023/2024', 'IBIRONKE GRACE TAIWO', 'Female', '2/17/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3A', 'Gombe', 'Nafada', 'default2.svg', 1),
(640, 'RHS-640/2023/2024', 'IBUOYE MARVELLOUS MAYOKUN', 'Female', '2/18/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3A', 'Gombe', 'Nafada', 'default2.svg', 1),
(641, 'RHS-641/2023/2024', 'OBAFEMI DEBORAH TITILAYO', 'Female', '2/19/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3A', 'Gombe', 'Nafada', 'default2.svg', 1),
(642, 'RHS-642/2023/2024', 'OGBONNA JESSICA OLUCHI', 'Female', '2/20/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3A', 'Gombe', 'Nafada', 'default2.svg', 1),
(643, 'RHS-643/2023/2024', 'OGUNDELE FAVOUR OLUSOLA', 'Female', '2/21/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3A', 'Gombe', 'Nafada', 'default2.svg', 1),
(644, 'RHS-644/2023/2024', 'OJO OLUWATISE KING', 'Male', '2/22/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3A', 'Gombe', 'Nafada', 'default1.svg', 1),
(645, 'RHS-645/2023/2024', 'OLAGUNJU TIMILEHIN ISRAEL', 'Male', '2/23/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3A', 'Gombe', 'Nafada', 'default1.svg', 1),
(646, 'RHS-646/2023/2024', 'OLARINOYE OPEYEMI OLUWATOYIN', 'Female', '2/24/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3A', 'Gombe', 'Nafada', 'default2.svg', 1),
(647, 'RHS-647/2023/2024', 'OLAYEMI ESTHER AANUOLUWAPO', 'Female', '2/25/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3A', 'Gombe', 'Nafada', 'default2.svg', 1),
(648, 'RHS-648/2023/2024', 'OLAYODE FAITH GOODNESS', 'Female', '2/26/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3A', 'Gombe', 'Nafada', 'default2.svg', 1),
(649, 'RHS-649/2023/2024', 'OLORUNFEMI JUWON DANIEL', 'Male', '2/27/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3A', 'Gombe', 'Nafada', 'default1.svg', 1),
(650, 'RHS-650/2023/2024', 'OLUSESI ADURAGBEMI DIMEJI', 'Male', '2/28/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3A', 'Gombe', 'Nafada', 'default1.svg', 1),
(651, 'RHS-651/2023/2024', 'OLUWABUSAYO OLUWAGBENGA EMMANUEL', 'Male', '3/1/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3A', 'Gombe', 'Nafada', 'default1.svg', 1),
(652, 'RHS-652/2023/2024', 'OLUWASANYA OYINLOLA CHRISTIANAH', 'Female', '3/2/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3A', 'Gombe', 'Nafada', 'default2.svg', 1),
(653, 'RHS-653/2023/2024', 'OMIDELE GOODNESS KING-HENRY', 'Male', '3/3/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3A', 'Gombe', 'Nafada', 'default1.svg', 1),
(654, 'RHS-654/2023/2024', 'OMONIYI KEHINDE PAMILERIN', 'Female', '3/4/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3A', 'Gombe', 'Nafada', 'default2.svg', 1),
(655, 'RHS-655/2023/2024', 'ONI AKIN PHILIP', 'Male', '3/5/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3A', 'Gombe', 'Nafada', 'default1.svg', 1),
(656, 'RHS-656/2023/2024', 'ORJI FAVOUR NGOZI', 'Female', '3/6/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3A', 'Gombe', 'Nafada', 'default2.svg', 1),
(657, 'RHS-657/2023/2024', 'ADEOSUN TIMILEYIN ANJOOLAOLUWA', 'Female', '3/7/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3B', 'Gombe', 'Nafada', 'default2.svg', 1),
(658, 'RHS-658/2023/2024', 'ADEYEMI DANIEL SEGUN', 'Male', '3/8/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3B', 'Gombe', 'Nafada', 'default1.svg', 1),
(659, 'RHS-659/2023/2024', 'ADEYEYE OORE-OFE RUTH', 'Female', '3/9/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3B', 'Gombe', 'Nafada', 'default2.svg', 1),
(660, 'RHS-660/2023/2024', 'AJAYI ABOSEDE', 'Female', '3/10/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3B', 'Gombe', 'Nafada', 'default2.svg', 1),
(661, 'RHS-661/2023/2024', 'AJILORE PRECIOUS OPEYEMI', 'Female', '3/11/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3B', 'Gombe', 'Nafada', 'default2.svg', 1),
(662, 'RHS-662/2023/2024', 'AJISAFE VICTOR DARASIMI', 'Male', '3/12/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3B', 'Gombe', 'Nafada', 'default1.svg', 1),
(663, 'RHS-663/2023/2024', 'AKINPELU PHILIP OLUWADAMILARE', 'Male', '3/13/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3B', 'Gombe', 'Nafada', 'default1.svg', 1),
(664, 'RHS-664/2023/2024', 'AKINTUNJI ABIGAEL IFEOLUWA', 'Female', '3/14/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3B', 'Gombe', 'Nafada', 'default2.svg', 1),
(665, 'RHS-665/2023/2024', 'AKINWALE IYANUOLUWA', 'Female', '3/15/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3B', 'Gombe', 'Nafada', 'default2.svg', 1),
(666, 'RHS-666/2023/2024', 'AWE ABRAHAM KAYODE', 'Male', '3/16/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3B', 'Gombe', 'Nafada', 'default1.svg', 1),
(667, 'RHS-667/2023/2024', 'FAKOLADE TEMILOLUWA OLUWABAMIDELE', 'Male', '3/17/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3B', 'Gombe', 'Nafada', 'default1.svg', 1),
(668, 'RHS-668/2023/2024', 'FALODE ESTHER OYETOLA', 'Female', '3/18/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3B', 'Gombe', 'Nafada', 'default2.svg', 1),
(669, 'RHS-669/2023/2024', 'FASAKIN MOYEFOLUWA', 'Female', '3/19/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3B', 'Gombe', 'Nafada', 'default2.svg', 1),
(670, 'RHS-670/2023/2024', 'RHS/1819/211?', 'Male', '3/20/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3B', 'Gombe', 'Nafada', 'default1.svg', 1),
(671, 'RHS-671/2023/2024', 'FOLORUNSO EZRA AYO', 'Male', '3/21/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3B', 'Gombe', 'Nafada', 'default1.svg', 1),
(672, 'RHS-672/2023/2024', 'HAMMED SELIM OLADIMEJI', 'Male', '3/22/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3B', 'Gombe', 'Nafada', 'default1.svg', 1),
(673, 'RHS-673/2023/2024', 'IJITONA BOLUWATIFE DAMILOLA', 'Male', '3/23/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3B', 'Gombe', 'Nafada', 'default1.svg', 1),
(674, 'RHS-674/2023/2024', 'ILESANMI TOMIWA ANTONIA', 'Female', '3/24/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3B', 'Gombe', 'Nafada', 'default2.svg', 1),
(675, 'RHS-675/2023/2024', 'OBE OYINDAMOLA BUKOLA', 'Female', '3/25/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3B', 'Gombe', 'Nafada', 'default2.svg', 1),
(676, 'RHS-676/2023/2024', 'OBEMBE ELIZABETH OLAYINKA', 'Female', '3/26/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3B', 'Gombe', 'Nafada', 'default2.svg', 1),
(677, 'RHS-677/2023/2024', 'OGINNI OLOLADE', 'Female', '3/27/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3B', 'Gombe', 'Nafada', 'default2.svg', 1),
(678, 'RHS-678/2023/2024', 'OGUNSOLA ROLAND JOSHUA', 'Male', '3/28/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3B', 'Gombe', 'Nafada', 'default1.svg', 1),
(679, 'RHS-679/2023/2024', 'OGUNYEMI ANJUWON VICTOR', 'Male', '3/29/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3B', 'Gombe', 'Nafada', 'default1.svg', 1),
(680, 'RHS-680/2023/2024', 'OKENIYI OLAMILEKAN PROMISE', 'Male', '3/30/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3B', 'Gombe', 'Nafada', 'default1.svg', 1),
(681, 'RHS-681/2023/2024', 'OLAMILEKAN HERITAGE ABIODUN', 'Female', '3/31/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3B', 'Gombe', 'Nafada', 'default2.svg', 1),
(682, 'RHS-682/2023/2024', 'OLATUNDE TUNMISE MARY', 'Female', '4/1/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3B', 'Gombe', 'Nafada', 'default2.svg', 1),
(683, 'RHS-683/2023/2024', 'OLOWONIYI MARTHA OLUWAPELUMI', 'Female', '4/2/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3B', 'Gombe', 'Nafada', 'default2.svg', 1),
(684, 'RHS-684/2023/2024', 'OLOWOYEYE VICTOR AYOMIDE', 'Male', '4/3/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3B', 'Gombe', 'Nafada', 'default1.svg', 1),
(685, 'RHS-685/2023/2024', 'OLUWAROTIMI ADESEWA ELIZABETH', 'Female', '4/4/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3B', 'Gombe', 'Nafada', 'default2.svg', 1),
(686, 'RHS-686/2023/2024', 'OMOLE OLALEKAN JOSEPH', 'Male', '4/5/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3B', 'Gombe', 'Nafada', 'default1.svg', 1),
(687, 'RHS-687/2023/2024', 'ONI FISAYO JETRO', 'Male', '4/6/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3B', 'Gombe', 'Nafada', 'default1.svg', 1),
(688, 'RHS-688/2023/2024', 'OYEYEMI ISRAEL OLUWADAMILARE', 'Male', '4/7/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3B', 'Gombe', 'Nafada', 'default1.svg', 1),
(689, 'RHS-689/2023/2024', 'SULAIMON NURUDEEN OLUWAPELUMI', 'Male', '4/8/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3B', 'Gombe', 'Nafada', 'default1.svg', 1),
(690, 'RHS-690/2023/2024', 'TAIWO EYITAYO VICTORIA', 'Female', '4/9/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3B', 'Gombe', 'Nafada', 'default2.svg', 1),
(691, 'RHS-691/2023/2024', 'WUZOR LESLEY PETER', 'Male', '4/10/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3B', 'Gombe', 'Nafada', 'default1.svg', 1),
(692, 'RHS-692/2023/2024', 'ABDULWAHEED ZAINAB', 'Female', '4/11/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3C', 'Gombe', 'Nafada', 'default2.svg', 1),
(693, 'RHS-693/2023/2024', 'ABIDOYE BADERINWA EMMANUEL', 'Male', '4/12/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3C', 'Gombe', 'Nafada', 'default1.svg', 1),
(694, 'RHS-694/2023/2024', 'ABIODUN ISRAEL OPEYEMI', 'Male', '4/13/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3C', 'Gombe', 'Nafada', 'default1.svg', 1),
(695, 'RHS-695/2023/2024', 'ADEDEJI OROOLUWATUNMISE LOIS', 'Female', '4/14/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3C', 'Gombe', 'Nafada', 'default2.svg', 1),
(696, 'RHS-696/2023/2024', 'ADENIYI JOY', 'Female', '4/15/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3C', 'Gombe', 'Nafada', 'default2.svg', 1),
(697, 'RHS-697/2023/2024', 'ADEYEMI HELLEN', 'Female', '4/16/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3C', 'Gombe', 'Nafada', 'default2.svg', 1),
(698, 'RHS-698/2023/2024', 'ADEYEMI OLUWANIFEMI IBUKUN', 'Male', '4/17/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3C', 'Gombe', 'Nafada', 'default1.svg', 1),
(699, 'RHS-699/2023/2024', 'ADEYEYE SAMUEL IYANUOLUWA', 'Male', '4/18/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3C', 'Gombe', 'Nafada', 'default1.svg', 1),
(700, 'RHS-700/2023/2024', 'AGBAJE MUIZ ARANBAMBI', 'Male', '4/19/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3C', 'Gombe', 'Nafada', 'default1.svg', 1),
(701, 'RHS-701/2023/2024', 'AKANJI IBRAHIM OLUWAFERANMI', 'Male', '4/20/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3C', 'Gombe', 'Nafada', 'default1.svg', 1),
(702, 'RHS-702/2023/2024', 'ALUKO DANIEL OLUWADARASIMI', 'Male', '4/21/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3C', 'Gombe', 'Nafada', 'default1.svg', 1),
(703, 'RHS-703/2023/2024', 'AMINU IBRAHIM BOBOLA', 'Male', '4/22/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3C', 'Gombe', 'Nafada', 'default1.svg', 1),
(704, 'RHS-704/2023/2024', 'ATAMA MERRY-MAN OJOCHEGBE', 'Male', '4/23/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3C', 'Gombe', 'Nafada', 'default1.svg', 1),
(705, 'RHS-705/2023/2024', 'AYENI OLUWASEYIFUNMI GRACE', 'Female', '4/24/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3C', 'Gombe', 'Nafada', 'default2.svg', 1),
(706, 'RHS-706/2023/2024', 'BABALOLA NIFEMI MARY', 'Female', '4/25/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3C', 'Gombe', 'Nafada', 'default2.svg', 1),
(707, 'RHS-707/2023/2024', 'EKUNDARE MICHAEL JESUFERANMI', 'Male', '4/26/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3C', 'Gombe', 'Nafada', 'default1.svg', 1),
(708, 'RHS-708/2023/2024', 'ESAN PRECIOUS', 'Female', '4/27/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3C', 'Gombe', 'Nafada', 'default2.svg', 1),
(709, 'RHS-709/2023/2024', 'JIMOH KABIRAT DAMILOLA', 'Female', '4/28/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3C', 'Gombe', 'Nafada', 'default2.svg', 1),
(710, 'RHS-710/2023/2024', 'OJIROMOLA OLUWADARASIMI FELICIA', 'Female', '4/29/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3C', 'Gombe', 'Nafada', 'default2.svg', 1),
(711, 'RHS-711/2023/2024', 'OLUWADARE FAITH OLUWATOBILOBA', 'Male', '4/30/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3C', 'Gombe', 'Nafada', 'default1.svg', 1),
(712, 'RHS-712/2023/2024', 'OMOLE TESTIMONY ESTHER', 'Female', '5/1/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3C', 'Gombe', 'Nafada', 'default2.svg', 1),
(713, 'RHS-713/2023/2024', 'OMONIYI TAIWO MARY', 'Female', '5/2/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3C', 'Gombe', 'Nafada', 'default2.svg', 1),
(714, 'RHS-714/2023/2024', 'OPAFUNSO OLUWANIFEMI', 'Male', '5/3/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3C', 'Gombe', 'Nafada', 'default1.svg', 1),
(715, 'RHS-715/2023/2024', 'SHAIBU SAMSON OSEMUDIAMEN', 'Male', '5/4/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3C', 'Gombe', 'Nafada', 'default1.svg', 1),
(716, 'RHS-716/2023/2024', 'WUZOR DANIEL NKEMAKA', 'Male', '5/5/2025', '', 'EDS', '2354', '', 'SSS3', 'SSS3C', 'Gombe', 'Nafada', 'default1.svg', 1);

-- --------------------------------------------------------

--
-- Table structure for table `subject`
--

CREATE TABLE `subject` (
  `id` int(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `sect` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `subject`
--

INSERT INTO `subject` (`id`, `subject`, `sect`) VALUES
(1, 'BASIC SCIENCE AND TECH 1(BASIC SCIENCE)', 'Junior'),
(2, 'BASIC SCIENCE AND TECH 2(BASIC TECH)', 'Junior'),
(3, 'BASIC SCIENCE AND TECH 3(COMPUTER STD)', 'Junior'),
(4, 'BASIC SCIENCE AND TECH 4(PHE)', 'Junior'),
(5, 'BUSINESS STUDIES', 'Junior'),
(6, 'C C A 1(FINE ART)', 'Junior'),
(7, 'C C A 2 (MUSIC)', 'Junior'),
(8, 'ENGLISH', 'Junior'),
(9, 'FRENCH', 'Junior'),
(10, 'HISTORY', 'Junior'),
(11, 'MATHEMATICS', 'Junior'),
(12, 'PREVOCATIONAL STUDIES 1 (AGRIC SCIENCE)', 'Junior'),
(13, 'PREVOCATIONAL STUDIES 2 (HOME ECONOMICS)', 'Junior'),
(14, 'RELIGION AND NATIONAL VALUES 1(CRS)', 'Junior'),
(15, 'RELIGION AND NATIONAL VALUES 2(NATIONALS VALUES)', 'Junior'),
(16, 'YORUBA', 'Junior'),
(17, 'BIOLOGY', 'Senior'),
(18, 'PHYSICS', 'Senior'),
(19, 'CHEMISTRY', 'Senior'),
(20, 'MATHEMATICS', 'Senior'),
(21, 'ENGLISH', 'Senior');

-- --------------------------------------------------------

--
-- Table structure for table `sub_position`
--

CREATE TABLE `sub_position` (
  `id` int(255) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `sub_class` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `session` varchar(255) NOT NULL,
  `term` varchar(255) NOT NULL,
  `total` int(50) NOT NULL,
  `rank` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `sub_position`
--

INSERT INTO `sub_position` (`id`, `fullname`, `gender`, `class`, `sub_class`, `subject`, `session`, `term`, `total`, `rank`) VALUES
(1, 'OKORIE VICTORIA CHINYE', 'Female ', 'JSS1', 'JSS1 ', 'MATHEMATICS', '2023 / 2024', 'First Term', 66, '1st'),
(2, ' OGUNMOKUN HERITAGE ADEKEMI ', 'Female ', 'JSS1', 'JSS1 ', 'MATHEMATICS', '2023 / 2024', 'First Term', 61, '2nd'),
(3, ' OGUNMOKUN HERITAGE ADEKEMI ', 'Female ', 'JSS1', 'JSS1 ', 'BST', '2023 / 2024', 'First Term', 79, '1st'),
(4, 'OKORIE VICTORIA CHINYE', 'Female ', 'JSS1', 'JSS1 ', 'BST', '2023 / 2024', 'First Term', 55, '2nd'),
(5, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'BASIC SCIENCE AND TECH 1(BASIC SCIENCE)', '2023 / 2024', 'First Term', 64, '1st'),
(6, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'BASIC SCIENCE AND TECH 1(BASIC SCIENCE)', '2023 / 2024', 'First Term', 54, '2nd'),
(7, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'BASIC SCIENCE AND TECH 2(BASIC TECH)', '2023 / 2024', 'First Term', 42, '1st'),
(8, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'BASIC SCIENCE AND TECH 2(BASIC TECH)', '2023 / 2024', 'First Term', 39, '2nd'),
(9, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'BASIC SCIENCE AND TECH 3(COMPUTER STD)', '2023 / 2024', 'First Term', 54, '1st'),
(10, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'BASIC SCIENCE AND TECH 3(COMPUTER STD)', '2023 / 2024', 'First Term', 56, '1st'),
(11, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'BASIC SCIENCE AND TECH 4(PHE)', '2023 / 2024', 'First Term', 55, '1st'),
(12, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'BASIC SCIENCE AND TECH 4(PHE)', '2023 / 2024', 'First Term', 39, '2nd'),
(13, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'BUSINESS STUDIES', '2023 / 2024', 'First Term', 49, '1st'),
(14, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'BUSINESS STUDIES', '2023 / 2024', 'First Term', 43, '2nd'),
(15, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'C C A 1(FINE ART)', '2023 / 2024', 'First Term', 52, '1st'),
(16, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'C C A 1(FINE ART)', '2023 / 2024', 'First Term', 55, '1st'),
(17, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'C C A 2 (MUSIC)', '2023 / 2024', 'First Term', 61, '1st'),
(18, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'C C A 2 (MUSIC)', '2023 / 2024', 'First Term', 52, '2nd'),
(19, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'ENGLISH', '2023 / 2024', 'First Term', 60, '1st'),
(20, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'ENGLISH', '2023 / 2024', 'First Term', 49, '2nd'),
(21, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'FRENCH', '2023 / 2024', 'First Term', 63, '1st'),
(22, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'FRENCH', '2023 / 2024', 'First Term', 40, '2nd'),
(23, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'HISTORY', '2023 / 2024', 'First Term', 45, '1st'),
(24, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'HISTORY', '2023 / 2024', 'First Term', 45, '1st'),
(25, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'MATHEMATICS', '2023 / 2024', 'First Term', 66, '1st'),
(26, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'MATHEMATICS', '2023 / 2024', 'First Term', 55, '2nd'),
(27, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'PREVOCATIONAL STUDIES 1 (AGRIC SCIENCE)', '2023 / 2024', 'First Term', 60, '1st'),
(28, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'PREVOCATIONAL STUDIES 1 (AGRIC SCIENCE)', '2023 / 2024', 'First Term', 49, '2nd'),
(29, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'PREVOCATIONAL STUDIES 2 (HOME ECONOMICS)', '2023 / 2024', 'First Term', 57, '1st'),
(30, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'PREVOCATIONAL STUDIES 2 (HOME ECONOMICS)', '2023 / 2024', 'First Term', 30, '2nd'),
(31, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'RELIGION AND NATIONAL VALUES 1(CRS)', '2023 / 2024', 'First Term', 51, '1st'),
(32, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'RELIGION AND NATIONAL VALUES 1(CRS)', '2023 / 2024', 'First Term', 58, '1st'),
(33, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'RELIGION AND NATIONAL VALUES 2(NATIONALS VALUES)', '2023 / 2024', 'First Term', 64, '1st'),
(34, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'RELIGION AND NATIONAL VALUES 2(NATIONALS VALUES)', '2023 / 2024', 'First Term', 50, '2nd'),
(35, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'YORUBA', '2023 / 2024', 'First Term', 45, '1st'),
(36, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'YORUBA', '2023 / 2024', 'First Term', 33, '2nd'),
(37, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'BASIC SCIENCE AND TECH 1(BASIC SCIENCE)', '2023 / 2024', 'Second Term', 59, '1st'),
(38, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'BASIC SCIENCE AND TECH 1(BASIC SCIENCE)', '2023 / 2024', 'Second Term', 58, '2nd'),
(39, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'BASIC SCIENCE AND TECH 2(BASIC TECH)', '2023 / 2024', 'Second Term', 52, '1st'),
(40, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'BASIC SCIENCE AND TECH 2(BASIC TECH)', '2023 / 2024', 'Second Term', 50, '2nd'),
(41, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'BASIC SCIENCE AND TECH 3(COMPUTER STD)', '2023 / 2024', 'Second Term', 56, '1st'),
(42, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'BASIC SCIENCE AND TECH 3(COMPUTER STD)', '2023 / 2024', 'Second Term', 55, '2nd'),
(43, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'BASIC SCIENCE AND TECH 4(PHE)', '2023 / 2024', 'Second Term', 57, '1st'),
(44, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'BASIC SCIENCE AND TECH 4(PHE)', '2023 / 2024', 'Second Term', 45, '2nd'),
(45, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'BUSINESS STUDIES', '2023 / 2024', 'Second Term', 52, '1st'),
(46, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'BUSINESS STUDIES', '2023 / 2024', 'Second Term', 47, '2nd'),
(47, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'C C A 1(FINE ART)', '2023 / 2024', 'Second Term', 55, '1st'),
(48, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'C C A 1(FINE ART)', '2023 / 2024', 'Second Term', 39, '2nd'),
(49, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'C C A 2 (MUSIC)', '2023 / 2024', 'Second Term', 55, '1st'),
(50, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'C C A 2 (MUSIC)', '2023 / 2024', 'Second Term', 49, '2nd'),
(51, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'ENGLISH', '2023 / 2024', 'Second Term', 60, '1st'),
(52, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'ENGLISH', '2023 / 2024', 'Second Term', 58, '2nd'),
(53, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'FRENCH', '2023 / 2024', 'Second Term', 65, '1st'),
(54, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'FRENCH', '2023 / 2024', 'Second Term', 48, '2nd'),
(55, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'HISTORY', '2023 / 2024', 'Second Term', 45, '1st'),
(56, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'HISTORY', '2023 / 2024', 'Second Term', 45, '1st'),
(57, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'MATHEMATICS', '2023 / 2024', 'Second Term', 62, '1st'),
(58, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'MATHEMATICS', '2023 / 2024', 'Second Term', 54, '2nd'),
(59, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'PREVOCATIONAL STUDIES 1 (AGRIC SCIENCE)', '2023 / 2024', 'Second Term', 60, '1st'),
(60, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'PREVOCATIONAL STUDIES 1 (AGRIC SCIENCE)', '2023 / 2024', 'Second Term', 51, '2nd'),
(61, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'PREVOCATIONAL STUDIES 2 (HOME ECONOMICS)', '2023 / 2024', 'Second Term', 60, '1st'),
(62, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'PREVOCATIONAL STUDIES 2 (HOME ECONOMICS)', '2023 / 2024', 'Second Term', 44, '2nd'),
(63, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'RELIGION AND NATIONAL VALUES 1(CRS)', '2023 / 2024', 'Second Term', 58, '1st'),
(64, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'RELIGION AND NATIONAL VALUES 1(CRS)', '2023 / 2024', 'Second Term', 49, '2nd'),
(65, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'RELIGION AND NATIONAL VALUES 2(NATIONALS VALUES)', '2023 / 2024', 'Second Term', 60, '1st'),
(66, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'RELIGION AND NATIONAL VALUES 2(NATIONALS VALUES)', '2023 / 2024', 'Second Term', 52, '2nd'),
(67, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'YORUBA', '2023 / 2024', 'Second Term', 53, '1st'),
(68, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'YORUBA', '2023 / 2024', 'Second Term', 51, '2nd'),
(69, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'BASIC SCIENCE AND TECH 1(BASIC SCIENCE)', '2023 / 2024', 'Third Term', 60, '1st'),
(70, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'BASIC SCIENCE AND TECH 1(BASIC SCIENCE)', '2023 / 2024', 'Third Term', 59, '2nd'),
(71, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'BASIC SCIENCE AND TECH 2(BASIC TECH)', '2023 / 2024', 'Third Term', 48, '1st'),
(72, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'BASIC SCIENCE AND TECH 2(BASIC TECH)', '2023 / 2024', 'Third Term', 48, '2nd'),
(73, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'BASIC SCIENCE AND TECH 3(COMPUTER STD)', '2023 / 2024', 'Third Term', 56, '1st'),
(74, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'BASIC SCIENCE AND TECH 3(COMPUTER STD)', '2023 / 2024', 'Third Term', 56, '2nd'),
(75, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'BASIC SCIENCE AND TECH 4(PHE)', '2023 / 2024', 'Third Term', 57, '1st'),
(76, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'BASIC SCIENCE AND TECH 4(PHE)', '2023 / 2024', 'Third Term', 51, '2nd'),
(77, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'BUSINESS STUDIES', '2023 / 2024', 'Third Term', 50, '1st'),
(78, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'BUSINESS STUDIES', '2023 / 2024', 'Third Term', 46, '2nd'),
(79, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'C C A 1(FINE ART)', '2023 / 2024', 'Third Term', 55, '1st'),
(80, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'C C A 1(FINE ART)', '2023 / 2024', 'Third Term', 45, '2nd'),
(81, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'C C A 2 (MUSIC)', '2023 / 2024', 'Third Term', 54, '1st'),
(82, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'C C A 2 (MUSIC)', '2023 / 2024', 'Third Term', 53, '2nd'),
(83, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'ENGLISH', '2023 / 2024', 'Third Term', 60, '1st'),
(84, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'ENGLISH', '2023 / 2024', 'Third Term', 53, '2nd'),
(85, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'FRENCH', '2023 / 2024', 'Third Term', 60, '1st'),
(86, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'FRENCH', '2023 / 2024', 'Third Term', 43, '2nd'),
(87, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'HISTORY', '2023 / 2024', 'Third Term', 45, '1st'),
(88, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'HISTORY', '2023 / 2024', 'Third Term', 38, '2nd'),
(89, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'MATHEMATICS', '2023 / 2024', 'Third Term', 61, '1st'),
(90, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'MATHEMATICS', '2023 / 2024', 'Third Term', 53, '2nd'),
(91, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'PREVOCATIONAL STUDIES 1 (AGRIC SCIENCE)', '2023 / 2024', 'Third Term', 60, '1st'),
(92, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'PREVOCATIONAL STUDIES 1 (AGRIC SCIENCE)', '2023 / 2024', 'Third Term', 56, '2nd'),
(93, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'PREVOCATIONAL STUDIES 2 (HOME ECONOMICS)', '2023 / 2024', 'Third Term', 55, '1st'),
(94, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'PREVOCATIONAL STUDIES 2 (HOME ECONOMICS)', '2023 / 2024', 'Third Term', 43, '2nd'),
(95, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'RELIGION AND NATIONAL VALUES 1(CRS)', '2023 / 2024', 'Third Term', 58, '1st'),
(96, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'RELIGION AND NATIONAL VALUES 1(CRS)', '2023 / 2024', 'Third Term', 58, '2nd'),
(97, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'RELIGION AND NATIONAL VALUES 2(NATIONALS VALUES)', '2023 / 2024', 'Third Term', 61, '1st'),
(98, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'RELIGION AND NATIONAL VALUES 2(NATIONALS VALUES)', '2023 / 2024', 'Third Term', 57, '2nd'),
(99, ' OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2', 'JSS2 ', 'YORUBA', '2023 / 2024', 'Third Term', 55, '1st'),
(100, ' ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2', 'JSS2 ', 'YORUBA', '2023 / 2024', 'Third Term', 41, '2nd'),
(101, ' ABIODUN ADEOLA RACHAEL ', 'Female ', 'SSS1', 'SSS1 ', 'BIOLOGY', '2023 / 2024', 'First Term', 67, '1st'),
(102, ' ADENIYI BOLUWATIFE OLAMILEKAN ', 'Male ', 'SSS1', 'SSS1 ', 'BIOLOGY', '2023 / 2024', 'First Term', 59, '2nd'),
(103, ' ABIODUN ADEOLA RACHAEL ', 'Female ', 'SSS1', 'SSS1 ', 'PHYSICS', '2023 / 2024', 'First Term', 78, '1st'),
(104, ' ADENIYI BOLUWATIFE OLAMILEKAN ', 'Male ', 'SSS1', 'SSS1 ', 'PHYSICS', '2023 / 2024', 'First Term', 53, '2nd'),
(105, ' ABIODUN ADEOLA RACHAEL ', 'Female ', 'SSS1', 'SSS1 ', 'CHEMISTRY', '2023 / 2024', 'First Term', 58, '1st'),
(106, ' ADENIYI BOLUWATIFE OLAMILEKAN ', 'Male ', 'SSS1', 'SSS1 ', 'CHEMISTRY', '2023 / 2024', 'First Term', 56, '2nd'),
(107, ' ABIODUN ADEOLA RACHAEL ', 'Female ', 'SSS1', 'SSS1 ', 'MATHEMATICS', '2023 / 2024', 'First Term', 70, '1st'),
(108, ' ADENIYI BOLUWATIFE OLAMILEKAN ', 'Male ', 'SSS1', 'SSS1 ', 'MATHEMATICS', '2023 / 2024', 'First Term', 59, '2nd'),
(109, ' ADENIYI BOLUWATIFE OLAMILEKAN ', 'Male ', 'SSS1', 'SSS1 ', 'ENGLISH', '2023 / 2024', 'First Term', 70, '1st'),
(110, ' ABIODUN ADEOLA RACHAEL ', 'Female ', 'SSS1', 'SSS1 ', 'ENGLISH', '2023 / 2024', 'First Term', 47, '2nd');

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `id` int(255) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `active` varchar(255) NOT NULL,
  `prom` varchar(255) NOT NULL,
  `discipline` varchar(255) NOT NULL,
  `sub_taken` varchar(255) NOT NULL,
  `class_taken` varchar(255) NOT NULL,
  `home_address` varchar(255) NOT NULL,
  `tel` varchar(255) NOT NULL,
  `qualification` varchar(255) NOT NULL,
  `image_url` text CHARACTER SET latin1 NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `fullname`, `active`, `prom`, `discipline`, `sub_taken`, `class_taken`, `home_address`, `tel`, `qualification`, `image_url`) VALUES
(1, 'POLYCARP SIKEMI', 'Yes', 'Mr', 'Data Science', 'MATHEMATICS', 'JSS1A', 'sasa', '098', 'BSC', 'ayo.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `teacher_remark`
--

CREATE TABLE `teacher_remark` (
  `id` int(255) NOT NULL,
  `remark` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `teacher_remark`
--

INSERT INTO `teacher_remark` (`id`, `remark`) VALUES
(1, 'VERY GOOD RESULT'),
(2, 'PUT MORE EFFORT');

-- --------------------------------------------------------

--
-- Table structure for table `teacher_signature`
--

CREATE TABLE `teacher_signature` (
  `id` int(11) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `class` varchar(11) NOT NULL,
  `image_url` text CHARACTER SET latin1 NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `teacher_signature`
--

INSERT INTO `teacher_signature` (`id`, `owner`, `class`, `image_url`) VALUES
(1, 'POLYCARP SIKEMI', 'JSS1A', 'sign1.png');

-- --------------------------------------------------------

--
-- Table structure for table `third_record`
--

CREATE TABLE `third_record` (
  `id` int(11) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `session` varchar(255) NOT NULL,
  `term` varchar(255) NOT NULL,
  `p_comment` varchar(255) NOT NULL,
  `t_comment` varchar(255) NOT NULL,
  `attendance` int(255) NOT NULL,
  `score` int(50) NOT NULL,
  `average` varchar(255) NOT NULL,
  `percentage` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `third_record`
--

INSERT INTO `third_record` (`id`, `fullname`, `gender`, `class`, `session`, `term`, `p_comment`, `t_comment`, `attendance`, `score`, `average`, `percentage`) VALUES
(1, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'JSS2 ', '2023 / 2024', 'Third Term', 'TRY TO BE ATTENTIVE IN CLASS', 'PUT MORE EFFORT', 132, 852, '53.3', '53.25'),
(2, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'JSS2 ', '2023 / 2024', 'Third Term', 'TRY TO BE ATTENTIVE IN CLASS', 'PUT MORE EFFORT', 128, 843, '52.7', '52.69');

-- --------------------------------------------------------

--
-- Table structure for table `third_term_temp`
--

CREATE TABLE `third_term_temp` (
  `id` int(255) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `Term` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `first_ca` int(255) NOT NULL,
  `second_ca` int(255) NOT NULL,
  `exam` int(255) NOT NULL,
  `actual` int(50) NOT NULL,
  `cumm` int(50) NOT NULL,
  `term_first` int(50) NOT NULL,
  `term_second` int(50) NOT NULL,
  `total` int(255) NOT NULL,
  `grade` varchar(255) NOT NULL,
  `remark` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `session` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `third_term_temp`
--

INSERT INTO `third_term_temp` (`id`, `fullname`, `gender`, `Term`, `subject`, `first_ca`, `second_ca`, `exam`, `actual`, `cumm`, `term_first`, `term_second`, `total`, `grade`, `remark`, `class`, `session`) VALUES
(1, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'Third Term', 'BASIC SCIENCE AND TECH 1(BASIC SCIENCE)', 23, 0, 32, 177, 59, 64, 58, 55, 'C', 'VERY GOOD', 'JSS2 ', '2023 / 2024'),
(2, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'Third Term', 'BASIC SCIENCE AND TECH 2(BASIC TECH)', 17, 0, 39, 145, 48, 39, 50, 56, 'P', 'PASSED', 'JSS2 ', '2023 / 2024'),
(3, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'Third Term', 'BASIC SCIENCE AND TECH 3(COMPUTER STD)', 21, 0, 41, 167, 56, 47, 58, 62, 'C', 'VERY GOOD', 'JSS2 ', '2023 / 2024'),
(4, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'Third Term', 'BASIC SCIENCE AND TECH 4(PHE)', 23, 0, 46, 153, 51, 39, 45, 69, 'C', 'VERY GOOD', 'JSS2 ', '2023 / 2024'),
(5, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'Third Term', 'BUSINESS STUDIES', 16, 0, 34, 151, 50, 49, 52, 50, 'C', 'VERY GOOD', 'JSS2 ', '2023 / 2024'),
(6, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'Third Term', 'C C A 1(FINE ART)', 26, 0, 44, 165, 55, 45, 50, 70, 'C', 'VERY GOOD', 'JSS2 ', '2023 / 2024'),
(7, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'Third Term', 'C C A 2 (MUSIC)', 22, 0, 38, 161, 54, 52, 49, 60, 'C', 'VERY GOOD', 'JSS2 ', '2023 / 2024'),
(8, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'Third Term', 'ENGLISH', 18, 0, 34, 159, 53, 49, 58, 52, 'C', 'VERY GOOD', 'JSS2 ', '2023 / 2024'),
(9, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'Third Term', 'FRENCH', 14, 0, 37, 179, 60, 63, 65, 51, 'C', 'VERY GOOD', 'JSS2 ', '2023 / 2024'),
(10, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'Third Term', 'HISTORY', 11, 0, 31, 115, 38, 28, 45, 42, 'F', 'FAILED', 'JSS2 ', '2023 / 2024'),
(11, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'Third Term', 'MATHEMATICS', 19, 0, 35, 182, 61, 66, 62, 54, 'C', 'VERY GOOD', 'JSS2 ', '2023 / 2024'),
(12, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'Third Term', 'PREVOCATIONAL STUDIES 1 (AGRIC SCIENCE)', 23, 0, 46, 169, 56, 49, 51, 69, 'C', 'VERY GOOD', 'JSS2 ', '2023 / 2024'),
(13, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'Third Term', 'PREVOCATIONAL STUDIES 2 (HOME ECONOMICS)', 16, 0, 32, 165, 55, 57, 60, 48, 'C', 'VERY GOOD', 'JSS2 ', '2023 / 2024'),
(14, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'Third Term', 'RELIGION AND NATIONAL VALUES 1(CRS)', 24, 0, 38, 173, 58, 49, 62, 62, 'C', 'VERY GOOD', 'JSS2 ', '2023 / 2024'),
(15, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'Third Term', 'RELIGION AND NATIONAL VALUES 2(NATIONALS VALUES)', 26, 0, 42, 170, 57, 50, 52, 68, 'C', 'VERY GOOD', 'JSS2 ', '2023 / 2024'),
(16, 'ABDULWAHAB ABDULMALIK OLALEKAN ', 'Male ', 'Third Term', 'YORUBA', 10, 0, 30, 124, 41, 33, 51, 40, 'P', 'PASSED', 'JSS2 ', '2023 / 2024'),
(17, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'Third Term', 'BASIC SCIENCE AND TECH 1(BASIC SCIENCE)', 24, 0, 43, 180, 60, 54, 59, 67, 'C', 'VERY GOOD', 'JSS2 ', '2023 / 2024'),
(18, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'Third Term', 'BASIC SCIENCE AND TECH 2(BASIC TECH)', 15, 0, 35, 144, 48, 42, 52, 50, 'P', 'PASSED', 'JSS2 ', '2023 / 2024'),
(19, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'Third Term', 'BASIC SCIENCE AND TECH 3(COMPUTER STD)', 16, 0, 42, 167, 56, 54, 55, 58, 'C', 'VERY GOOD', 'JSS2 ', '2023 / 2024'),
(20, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'Third Term', 'BASIC SCIENCE AND TECH 4(PHE)', 21, 0, 39, 172, 57, 55, 57, 60, 'C', 'VERY GOOD', 'JSS2 ', '2023 / 2024'),
(21, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'Third Term', 'BUSINESS STUDIES', 14, 0, 35, 139, 46, 43, 47, 49, 'P', 'PASSED', 'JSS2 ', '2023 / 2024'),
(22, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'Third Term', 'C C A 1(FINE ART)', 12, 0, 32, 135, 45, 52, 39, 44, 'P', 'PASSED', 'JSS2 ', '2023 / 2024'),
(23, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'Third Term', 'C C A 2 (MUSIC)', 11, 0, 32, 159, 53, 61, 55, 43, 'C', 'VERY GOOD', 'JSS2 ', '2023 / 2024'),
(24, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'Third Term', 'ENGLISH', 21, 0, 36, 179, 60, 62, 60, 57, 'C', 'VERY GOOD', 'JSS2 ', '2023 / 2024'),
(25, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'Third Term', 'FRENCH', 16, 0, 26, 130, 43, 40, 48, 42, 'P', 'PASSED', 'JSS2 ', '2023 / 2024'),
(26, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'Third Term', 'HISTORY', 19, 0, 38, 136, 45, 35, 44, 57, 'P', 'PASSED', 'JSS2 ', '2023 / 2024'),
(27, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'Third Term', 'MATHEMATICS', 15, 0, 35, 159, 53, 55, 54, 50, 'C', 'VERY GOOD', 'JSS2 ', '2023 / 2024'),
(28, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'Third Term', 'PREVOCATIONAL STUDIES 1 (AGRIC SCIENCE)', 17, 0, 37, 181, 60, 64, 63, 54, 'C', 'VERY GOOD', 'JSS2 ', '2023 / 2024'),
(29, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'Third Term', 'PREVOCATIONAL STUDIES 2 (HOME ECONOMICS)', 18, 0, 37, 129, 43, 30, 44, 55, 'P', 'PASSED', 'JSS2 ', '2023 / 2024'),
(30, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'Third Term', 'RELIGION AND NATIONAL VALUES 1(CRS)', 26, 0, 48, 174, 58, 51, 49, 74, 'C', 'VERY GOOD', 'JSS2 ', '2023 / 2024'),
(31, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'Third Term', 'RELIGION AND NATIONAL VALUES 2(NATIONALS VALUES)', 24, 0, 34, 182, 61, 64, 60, 58, 'C', 'VERY GOOD', 'JSS2 ', '2023 / 2024'),
(32, 'OBEMBE PEACE MODUPEOLUWA ', 'Female ', 'Third Term', 'YORUBA', 21, 0, 46, 165, 55, 45, 53, 67, 'C', 'VERY GOOD', 'JSS2 ', '2023 / 2024');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admission_portal`
--
ALTER TABLE `admission_portal`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `class`
--
ALTER TABLE `class`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `class_average`
--
ALTER TABLE `class_average`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `class_position`
--
ALTER TABLE `class_position`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `first_record`
--
ALTER TABLE `first_record`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `first_term_temp`
--
ALTER TABLE `first_term_temp`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login_history`
--
ALTER TABLE `login_history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `principal_remark`
--
ALTER TABLE `principal_remark`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `principal_signature`
--
ALTER TABLE `principal_signature`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `resumption`
--
ALTER TABLE `resumption`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `second_record`
--
ALTER TABLE `second_record`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `second_term_temp`
--
ALTER TABLE `second_term_temp`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `session`
--
ALTER TABLE `session`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subject`
--
ALTER TABLE `subject`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sub_position`
--
ALTER TABLE `sub_position`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `teacher_remark`
--
ALTER TABLE `teacher_remark`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `teacher_signature`
--
ALTER TABLE `teacher_signature`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `third_record`
--
ALTER TABLE `third_record`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `third_term_temp`
--
ALTER TABLE `third_term_temp`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admission_portal`
--
ALTER TABLE `admission_portal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `class`
--
ALTER TABLE `class`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `class_average`
--
ALTER TABLE `class_average`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `class_position`
--
ALTER TABLE `class_position`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `first_record`
--
ALTER TABLE `first_record`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `first_term_temp`
--
ALTER TABLE `first_term_temp`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `login_history`
--
ALTER TABLE `login_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `principal_remark`
--
ALTER TABLE `principal_remark`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `principal_signature`
--
ALTER TABLE `principal_signature`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `resumption`
--
ALTER TABLE `resumption`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `second_record`
--
ALTER TABLE `second_record`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `second_term_temp`
--
ALTER TABLE `second_term_temp`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `session`
--
ALTER TABLE `session`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=717;

--
-- AUTO_INCREMENT for table `subject`
--
ALTER TABLE `subject`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `sub_position`
--
ALTER TABLE `sub_position`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=111;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `teacher_remark`
--
ALTER TABLE `teacher_remark`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `teacher_signature`
--
ALTER TABLE `teacher_signature`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `third_record`
--
ALTER TABLE `third_record`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `third_term_temp`
--
ALTER TABLE `third_term_temp`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
