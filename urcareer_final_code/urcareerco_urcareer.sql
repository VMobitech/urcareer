-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 16, 2025 at 05:49 AM
-- Server version: 8.0.44
-- PHP Version: 8.4.15

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `urcareerco_urcareer`
--

-- --------------------------------------------------------

--
-- Table structure for table `contact_us`
--

CREATE TABLE `contact_us` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` varchar(255) NOT NULL,
  `created_datetime` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `contact_us`
--

INSERT INTO `contact_us` (`id`, `user_id`, `subject`, `message`, `created_datetime`) VALUES
(1, 10, 'how to send to screen recording status ', 'hi', '2024-08-26 16:06:58'),
(2, 10, 'how to send to screen recording status ', 'hi', '2024-08-26 16:06:59'),
(3, 2, 'Insta posts', 'The app is getting crashed in Insta post share', '2024-10-08 19:06:57'),
(4, 567, 'Job portal ', 'it\'s working good and helpful for all unemployment and students ', '2025-01-30 09:32:55');

-- --------------------------------------------------------

--
-- Table structure for table `tb_about_us`
--

CREATE TABLE `tb_about_us` (
  `id` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` mediumtext NOT NULL,
  `status` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_about_us`
--

INSERT INTO `tb_about_us` (`id`, `title`, `description`, `status`) VALUES
(1, 'about_us', '<p style=\"text-align: justify; \"><font color=\"#000000\" style=\"background-color: rgb(255, 255, 255);\">Ur Career is an online job search site for job seekers and employers looking for talent. </font></p><p style=\"text-align: justify; \"><font color=\"#000000\" style=\"background-color: rgb(255, 255, 255);\">We are a simple and intuitive platform for job searchers to land their dream job faster and easier.</font></p><p style=\"text-align: justify; \"><font color=\"#000000\" style=\"background-color: rgb(255, 255, 255);\"> We at Ur Career, strive every day to help people find the best jobs and our employers find the top talent. We use cutting-edge technologies to show the most relevant jobs and candidates to our job seekers and recruiters. Ur Career provides thousands of opportunities for both people looking for jobs and recruiters that are hiring. It is a modern and innovative online employment site that streamlines and makes career management, and talent management easy. Changing the way people look for jobs and companies hire is at the heart of our business. We innovate to connect people with their dream jobs and improve their lives.</font></p>', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tb_admin`
--

CREATE TABLE `tb_admin` (
  `admin_id` int NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `mobile` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `modified_time` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Dumping data for table `tb_admin`
--

INSERT INTO `tb_admin` (`admin_id`, `username`, `password`, `email`, `name`, `mobile`, `image`, `modified_time`) VALUES
(1, 'versatilemobitech', 'e194b579b79679e5571a68e3939a309121302b08', 'urcareer@gmail.com', 'Versatile mobitech pvt ltd', '8078999888', NULL, '2024-09-05 13:23:41');

-- --------------------------------------------------------

--
-- Table structure for table `tb_admin_group`
--

CREATE TABLE `tb_admin_group` (
  `id` int NOT NULL,
  `admin_id` int NOT NULL,
  `group_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Table structure for table `tb_admin_old`
--

CREATE TABLE `tb_admin_old` (
  `admin_id` int NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `mobile` bigint DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_time` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `modified_time` timestamp NULL DEFAULT NULL,
  `status` tinyint NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_answers`
--

CREATE TABLE `tb_answers` (
  `answer_id` int NOT NULL,
  `post_id` int NOT NULL,
  `user_id` int NOT NULL,
  `answer` mediumtext NOT NULL,
  `category_id` int NOT NULL,
  `sub_category_id` int NOT NULL,
  `created_datetime` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tb_banners`
--

CREATE TABLE `tb_banners` (
  `banner_id` int NOT NULL,
  `banner_name` varchar(255) NOT NULL,
  `banner_image` varchar(255) NOT NULL,
  `created_time` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `status` int NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_banners`
--

INSERT INTO `tb_banners` (`banner_id`, `banner_name`, `banner_image`, `created_time`, `status`) VALUES
(1, 'banner1', 'appman.jpg', '2024-02-26 06:33:18', 1),
(11, 'workallo', 'workallo.jpg', '2024-05-07 07:46:56', 1),
(13, 'trycraft', 'trycraftbanner.jpg', '2024-02-26 06:35:27', 1),
(14, 'ORP', 'orp.jpg', '2024-02-26 06:36:28', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tb_books_post`
--

CREATE TABLE `tb_books_post` (
  `book_id` int NOT NULL,
  `user_id` int NOT NULL,
  `category_id` int NOT NULL DEFAULT '4',
  `category_name` varchar(255) NOT NULL,
  `book_title` mediumtext NOT NULL,
  `book_price` varchar(10) NOT NULL,
  `description` mediumtext NOT NULL,
  `location` varchar(255) NOT NULL,
  `language` varchar(255) NOT NULL,
  `publisher` mediumtext NOT NULL,
  `edition` varchar(255) NOT NULL,
  `display_image` varchar(255) NOT NULL,
  `created_datetime` datetime NOT NULL,
  `modified_time` datetime DEFAULT NULL,
  `status` tinyint DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_books_post`
--

INSERT INTO `tb_books_post` (`book_id`, `user_id`, `category_id`, `category_name`, `book_title`, `book_price`, `description`, `location`, `language`, `publisher`, `edition`, `display_image`, `created_datetime`, `modified_time`, `status`) VALUES
(1, 1, 4, '', 'General Studies ', '350', 'General studies programs tend to emphasize an interdisciplinary approach, often requiring courses across various subjects. However, many programs still require students to pursue a concentration, minor, or major.', 'Ashok Nagar, Kukatpally Housing Board Colony, Kukatpally, Hyderabad, Telangana 500085, India', '', '', '', '202408131211400.jpg', '2024-08-13 12:11:40', '2025-10-28 11:51:10', 2);

-- --------------------------------------------------------

--
-- Table structure for table `tb_category`
--

CREATE TABLE `tb_category` (
  `category_id` int NOT NULL,
  `category_name` varchar(30) NOT NULL,
  `category_image` varchar(30) NOT NULL,
  `created_datetime` datetime NOT NULL,
  `status` tinyint NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_category`
--

INSERT INTO `tb_category` (`category_id`, `category_name`, `category_image`, `created_datetime`, `status`) VALUES
(1, 'Government Jobs', 'cat_govt_job.svg', '2021-07-13 16:21:27', 1),
(2, 'Private Jobs', 'cat_pvt_job.svg', '2021-07-13 16:21:27', 1),
(3, 'Institutions', 'cat_inst_job.svg', '2021-07-13 16:22:31', 1),
(4, 'Books', 'cat_books.svg', '2021-07-13 16:22:31', 1),
(5, 'Videos', 'cat_videos.svg', '2021-07-13 16:24:00', 1),
(6, 'Current affairs', 'cat_curaff.svg', '2021-07-13 16:24:00', 1),
(7, 'Results', 'cat_res.svg', '2021-07-13 16:24:45', 1),
(8, 'Questionnarie', 'cat_ques.svg', '2021-07-13 16:24:45', 1),
(9, 'Insta Jobs/Posts', 'cat_insta.svg', '2021-07-13 16:26:15', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tb_chat`
--

CREATE TABLE `tb_chat` (
  `chat_id` int NOT NULL,
  `job_id` int NOT NULL,
  `sender_id` int NOT NULL,
  `receiver_id` int NOT NULL,
  `category_id` int NOT NULL,
  `sub_category_id` int NOT NULL,
  `message` varchar(255) NOT NULL,
  `is_read` enum('0','1') NOT NULL,
  `datetime` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` tinyint NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_chat`
--

INSERT INTO `tb_chat` (`chat_id`, `job_id`, `sender_id`, `receiver_id`, `category_id`, `sub_category_id`, `message`, `is_read`, `datetime`, `status`) VALUES
(20, 9, 1, 585, 2, 13, 'hlo', '1', '2025-12-08 16:05:50', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tb_chat_responses`
--

CREATE TABLE `tb_chat_responses` (
  `response_id` int NOT NULL,
  `chat_id` int NOT NULL,
  `job_id` int NOT NULL,
  `category_id` int NOT NULL,
  `sub_category_id` int NOT NULL,
  `message` mediumtext NOT NULL,
  `attachment` mediumtext,
  `is_read` enum('0','1') NOT NULL COMMENT 'unread=0,read=1',
  `sender_id` int NOT NULL,
  `receiver_id` int NOT NULL,
  `datetime` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` tinyint NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_chat_responses`
--

INSERT INTO `tb_chat_responses` (`response_id`, `chat_id`, `job_id`, `category_id`, `sub_category_id`, `message`, `attachment`, `is_read`, `sender_id`, `receiver_id`, `datetime`, `status`) VALUES
(110, 20, 9, 2, 13, 'Hi', NULL, '1', 585, 1, '2025-12-08 16:05:14', 1),
(111, 20, 9, 2, 13, 'hlo', NULL, '1', 1, 585, '2025-12-08 16:05:50', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tb_city_list`
--

CREATE TABLE `tb_city_list` (
  `city_id` int NOT NULL,
  `state_id` int NOT NULL,
  `city_name` varchar(255) NOT NULL,
  `created_datetime` datetime NOT NULL,
  `status` tinyint NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_city_list`
--

INSERT INTO `tb_city_list` (`city_id`, `state_id`, `city_name`, `created_datetime`, `status`) VALUES
(2, 36, 'Adilabad', '2021-07-29 14:01:35', 1),
(4, 36, 'Adilabad', '2021-07-29 13:44:59', 1),
(5, 36, 'Armoor', '2021-07-29 13:44:59', 1),
(6, 36, 'Asifabad', '2021-07-29 13:44:59', 1),
(7, 36, 'Badepally', '2021-07-29 13:44:59', 1),
(8, 36, 'Banswada', '2021-07-29 13:44:59', 1),
(9, 36, 'Bellampalli', '2021-07-29 13:44:59', 1),
(10, 36, 'Bhadrachalam', '2021-07-29 13:44:59', 1),
(11, 36, 'Bhainsa', '2021-07-29 13:44:59', 1),
(12, 36, 'Bhongir', '2021-07-29 13:44:59', 1),
(13, 36, 'Bhupalpally', '2021-07-29 13:44:59', 1),
(14, 36, 'Bodhan', '2021-07-29 13:44:59', 1),
(15, 36, 'Bollaram', '2021-07-29 13:44:59', 1),
(16, 36, 'Devarkonda', '2021-07-29 13:44:59', 1),
(17, 36, 'Farooqnagar', '2021-07-29 13:44:59', 1),
(18, 36, 'Gadwal', '2021-07-29 13:44:59', 1),
(19, 36, 'Gajwel', '2021-07-29 13:44:59', 1),
(20, 36, 'Ghatkesar', '2021-07-29 13:44:59', 1),
(21, 36, 'Hyderabad', '2021-07-29 13:44:59', 1),
(22, 36, 'Jagtial', '2021-07-29 13:44:59', 1),
(23, 36, 'Jangaon', '2021-07-29 13:44:59', 1),
(24, 36, 'Kagaznagar', '2021-07-29 13:44:59', 1),
(25, 36, 'Kalwakurthy', '2021-07-29 13:44:59', 1),
(26, 36, 'Kamareddy', '2021-07-29 13:44:59', 1),
(27, 36, 'Karimnagar', '2021-07-29 13:44:59', 1),
(28, 36, 'Khammam', '2021-07-29 13:44:59', 1),
(29, 36, 'Kodada', '2021-07-29 13:44:59', 1),
(30, 36, 'Koratla', '2021-07-29 13:44:59', 1),
(31, 36, 'Kottagudem', '2021-07-29 13:44:59', 1),
(32, 36, 'Kyathampalle', '2021-07-29 13:44:59', 1),
(33, 36, 'Madhira', '2021-07-29 13:44:59', 1),
(34, 36, 'Mahabubabad', '2021-07-29 13:44:59', 1),
(35, 36, 'Mahbubnagar', '2021-07-29 13:44:59', 1),
(36, 36, 'Mancherial', '2021-07-29 13:44:59', 1),
(37, 36, 'Mandamarri', '2021-07-29 13:44:59', 1),
(38, 36, 'Manuguru', '2021-07-29 13:44:59', 1),
(39, 36, 'Medak', '2021-07-29 13:44:59', 1),
(40, 36, 'Medchal', '2021-07-29 13:44:59', 1),
(41, 36, 'Miryalaguda', '2021-07-29 13:44:59', 1),
(42, 36, 'Nagar Karnul', '2021-07-29 13:44:59', 1),
(43, 36, 'Nakrekal', '2021-07-29 13:44:59', 1),
(44, 36, 'Nalgonda', '2021-07-29 13:44:59', 1),
(45, 36, 'Narayanpet', '2021-07-29 13:44:59', 1),
(46, 36, 'Narsampet', '2021-07-29 13:44:59', 1),
(47, 36, 'Nirmal', '2021-07-29 13:44:59', 1),
(48, 36, 'Nizamabad', '2021-07-29 13:44:59', 1),
(49, 36, 'Palwancha', '2021-07-29 13:44:59', 1),
(50, 36, 'Peddapalli', '2021-07-29 13:44:59', 1),
(51, 36, 'Ramagundam', '2021-07-29 13:44:59', 1),
(52, 36, 'Ranga Reddy district', '2021-07-29 13:44:59', 1),
(53, 36, 'Sadasivpet', '2021-07-29 13:44:59', 1),
(54, 36, 'Sangareddy', '2021-07-29 13:44:59', 1),
(55, 36, 'Sarapaka', '2021-07-29 13:44:59', 1),
(56, 36, 'Sathupalle', '2021-07-29 13:44:59', 1),
(57, 36, 'Secunderabad', '2021-07-29 13:44:59', 1),
(58, 36, 'Siddipet', '2021-07-29 13:44:59', 1),
(59, 36, 'Singapur', '2021-07-29 13:44:59', 1),
(60, 36, 'Sircilla', '2021-07-29 13:44:59', 1),
(61, 36, 'Suryapet', '2021-07-29 13:44:59', 1),
(62, 36, 'Tandur', '2021-07-29 13:44:59', 1),
(63, 36, 'Vemulawada', '2021-07-29 13:44:59', 1),
(64, 36, 'Vikarabad', '2021-07-29 13:44:59', 1),
(65, 36, 'Wanaparthy', '2021-07-29 13:44:59', 1),
(66, 36, 'Warangal', '2021-07-29 13:44:59', 1),
(67, 36, 'Yellandu', '2021-07-29 13:44:59', 1),
(68, 36, 'Zahirabad', '2021-07-29 13:44:59', 1),
(70, 2, 'kurnool', '2021-09-27 13:12:05', 1),
(73, 40, 'Vijayawada', '2021-11-08 11:11:11', 1),
(74, 40, 'Rajahmundry', '2021-11-08 11:12:05', 1),
(76, 40, 'Nellore', '2021-11-08 11:14:16', 1),
(77, 40, 'Kurnool', '2021-11-08 11:14:44', 1),
(78, 40, 'Kakinada', '2021-11-08 11:15:01', 1),
(79, 40, 'Kadapa', '2021-11-08 11:15:44', 1),
(80, 40, 'Tirupati', '2021-11-08 11:15:58', 1),
(81, 40, 'Anantapuram', '2021-11-08 11:16:43', 1),
(82, 40, 'Vizianagaram', '2021-11-08 11:17:02', 1),
(83, 40, 'Eluru', '2021-11-08 11:17:22', 1),
(84, 40, 'Nandyal', '2021-11-08 11:17:41', 1),
(85, 40, 'Ongole', '2021-11-08 11:17:54', 1),
(86, 40, 'Adoni', '2021-11-08 11:18:10', 1),
(87, 40, 'Madanapalle', '2021-11-08 11:18:33', 1),
(88, 40, 'Machilipatnam', '2021-11-08 11:19:06', 1),
(89, 40, 'Tenali', '2021-11-08 11:19:18', 1),
(90, 40, 'Proddatur', '2021-11-08 11:19:33', 1),
(91, 40, 'Chittoor', '2021-11-08 11:19:56', 1),
(92, 40, 'Hindupur', '2021-11-08 11:20:10', 1),
(93, 40, 'Srikakulam', '2021-11-08 11:20:33', 1),
(94, 40, 'Bhimavaram', '2021-11-08 11:20:45', 1),
(95, 40, 'Gudivada', '2021-11-08 11:20:59', 1),
(96, 40, 'Guntakal', '2021-11-08 11:21:13', 1),
(97, 40, 'Tadepalligudem', '2021-11-08 11:21:26', 1),
(98, 40, 'Dharmavaram', '2021-11-08 11:21:50', 1),
(99, 40, 'Narasaraopet', '2021-11-08 11:22:04', 1),
(100, 40, 'Tadipatri', '2021-11-08 11:22:20', 1),
(101, 40, 'Mangalagiri', '2021-11-08 11:22:48', 1),
(102, 40, 'Chilakaluripet', '2021-11-08 11:23:06', 1),
(103, 4, 'Guwahati', '2021-11-08 11:25:45', 1),
(104, 5, 'Patna', '2021-11-08 12:06:56', 1),
(105, 5, 'Gaya', '2021-11-08 12:07:15', 1),
(106, 5, 'Bhagalpur', '2021-11-08 12:07:32', 1),
(107, 5, 'Muzaffarpur', '2021-11-08 12:07:48', 1),
(108, 5, 'Darbhanga', '2021-11-08 12:08:03', 1),
(109, 5, 'Purnia', '2021-11-08 12:08:21', 1),
(110, 5, 'Bihar Sharif', '2021-11-08 12:08:35', 1),
(111, 5, 'Arrah', '2021-11-08 12:08:55', 1),
(112, 5, 'Begusarai', '2021-11-08 12:09:51', 1),
(113, 5, 'Katihar', '2021-11-08 12:14:55', 1),
(114, 5, 'Munger', '2021-11-08 12:15:09', 1),
(115, 5, 'Chhapra', '2021-11-08 12:15:23', 1),
(116, 5, 'Danapur', '2021-11-08 12:19:04', 1),
(117, 5, 'Bettiah', '2021-11-08 12:19:25', 1),
(118, 5, 'Saharsa', '2021-11-08 12:19:45', 1),
(119, 5, 'Hajipur', '2021-11-08 12:19:56', 1),
(120, 5, 'Sasaram', '2021-11-08 12:20:13', 1),
(121, 5, 'Dehri', '2021-11-08 12:20:26', 1),
(122, 5, 'Siwan', '2021-11-08 12:20:42', 1),
(123, 5, 'Motihari', '2021-11-08 12:20:53', 1),
(124, 5, 'Nawada', '2021-11-08 12:21:06', 1),
(125, 5, 'Bagaha', '2021-11-08 12:21:17', 1),
(126, 5, 'Buxar', '2021-11-08 12:21:37', 1),
(127, 5, 'Kishanganj', '2021-11-08 12:21:49', 1),
(128, 5, 'Sitamarhi', '2021-11-08 12:22:07', 1),
(129, 5, 'Jamalpur', '2021-11-08 12:22:18', 1),
(130, 5, 'Jehanabad', '2021-11-08 12:22:29', 1),
(131, 5, 'Aurangabad', '2021-11-08 12:22:41', 1),
(132, 6, 'Atal Nagar', '2021-11-08 12:30:23', 1),
(133, 6, 'Raipur', '2021-11-08 12:30:37', 1),
(134, 6, 'Bhilai', '2021-11-08 12:30:52', 1),
(135, 6, 'Bilaspur', '2021-11-08 12:31:03', 1),
(136, 6, 'Korba', '2021-11-08 12:31:17', 1),
(137, 6, 'Rajnandgaon', '2021-11-08 12:31:28', 1),
(138, 6, 'Raigarh', '2021-11-08 12:31:39', 1),
(139, 6, 'Jagdalpur', '2021-11-08 12:31:50', 1),
(140, 6, 'Ambikapur', '2021-11-08 12:32:01', 1),
(141, 6, 'Chirmiri', '2021-11-08 12:32:12', 1),
(142, 6, 'Dhamtari', '2021-11-08 12:32:22', 1),
(143, 6, 'Mahasamund', '2021-11-08 12:32:34', 1),
(144, 9, 'Lal Kot', '2021-11-08 12:38:14', 1),
(145, 9, 'Mehrauli', '2021-11-08 12:38:29', 1),
(146, 9, 'Siri', '2021-11-08 12:38:43', 1),
(147, 9, 'Tughlakabad', '2021-11-08 12:38:57', 1),
(148, 9, 'Firozabad', '2021-11-08 12:39:09', 1),
(149, 9, 'Shergarh', '2021-11-08 12:39:28', 1),
(150, 9, 'Shahjehabanad', '2021-11-08 12:39:41', 1),
(151, 9, 'New Delhi', '2021-11-08 12:39:56', 1),
(152, 12, 'Ahmedabad', '2021-11-08 12:47:20', 1),
(153, 12, 'Surat', '2021-11-08 12:47:35', 1),
(154, 12, 'Vadodara', '2021-11-08 12:47:47', 1),
(155, 12, 'Rajkot', '2021-11-08 12:48:00', 1),
(156, 12, 'Bhavnagar', '2021-11-08 12:48:12', 1),
(157, 12, 'Jamnagar', '2021-11-08 12:48:23', 1),
(158, 12, 'Junagadh', '2021-11-08 12:48:34', 1),
(159, 12, 'Gandhinagar', '2021-11-08 12:48:59', 1),
(160, 12, 'Gandhidham', '2021-11-08 12:49:12', 1),
(161, 12, 'Anand', '2021-11-08 12:49:23', 1),
(162, 12, 'Navsari', '2021-11-08 12:49:35', 1),
(163, 12, 'Morbi', '2021-11-08 12:49:44', 1),
(164, 12, 'Nadiad', '2021-11-08 12:49:54', 1),
(165, 12, 'Surendranagar', '2021-11-08 12:50:06', 1),
(166, 12, 'Bharuch', '2021-11-08 12:50:18', 1),
(167, 12, 'Mehsana', '2021-11-08 12:50:29', 1),
(168, 12, 'Bhuj', '2021-11-08 12:50:39', 1),
(169, 12, 'Porbandar', '2021-11-08 12:50:51', 1),
(170, 12, 'Palanpur', '2021-11-08 12:51:03', 1),
(171, 12, 'Valsad', '2021-11-08 12:51:14', 1),
(172, 12, 'Vapi', '2021-11-08 12:51:26', 1),
(173, 12, 'Gondal', '2021-11-08 12:51:37', 1),
(174, 12, 'Veraval', '2021-11-08 12:52:00', 1),
(175, 12, 'Godhra', '2021-11-08 12:52:10', 1),
(176, 12, 'Patan', '2021-11-08 12:52:21', 1),
(177, 12, 'Kalol', '2021-11-08 12:52:30', 1),
(178, 12, 'Dahod', '2021-11-08 12:52:41', 1),
(179, 12, 'Botad', '2021-11-08 12:52:51', 1),
(180, 12, 'Amreli', '2021-11-08 12:53:01', 1),
(181, 12, 'Deesa', '2021-11-08 12:53:13', 1),
(182, 12, 'Jetpur', '2021-11-08 12:53:25', 1),
(183, 12, 'Bardoli', '2021-11-08 12:53:35', 1),
(184, 12, 'Umreth', '2021-11-08 12:53:46', 1),
(185, 12, 'Modasa', '2021-11-08 12:54:02', 1),
(186, 14, 'Faridabad', '2021-11-08 12:56:31', 1),
(187, 14, 'Gurugram', '2021-11-08 12:56:48', 1),
(188, 14, 'Panipat', '2021-11-08 12:57:03', 1),
(189, 14, 'Ambala', '2021-11-08 12:57:14', 1),
(190, 14, 'Yamunanagar', '2021-11-08 12:57:28', 1),
(191, 14, 'Rohtak', '2021-11-08 12:57:39', 1),
(192, 14, 'Hisar', '2021-11-08 12:57:49', 1),
(193, 14, 'Karnal', '2021-11-08 12:58:00', 1),
(194, 14, 'Sonipat', '2021-11-08 12:58:12', 1),
(195, 14, 'Panchkula', '2021-11-08 12:58:23', 1),
(196, 14, 'Bhiwani', '2021-11-08 12:58:35', 1),
(197, 14, 'Sirsa', '2021-11-08 12:58:45', 1),
(198, 14, 'Bahadurgarh', '2021-11-08 12:58:57', 1),
(199, 14, 'Jind', '2021-11-08 12:59:09', 1),
(200, 14, 'Thanesar', '2021-11-08 12:59:19', 1),
(201, 14, 'Kaithal', '2021-11-08 12:59:31', 1),
(202, 14, 'Rewari', '2021-11-08 12:59:43', 1),
(203, 14, 'Mahendergarh', '2021-11-08 12:59:55', 1),
(204, 14, 'Pundri', '2021-11-08 13:00:05', 1),
(205, 14, 'Kosli', '2021-11-08 13:00:16', 1),
(206, 13, 'Shimla', '2021-11-08 13:03:06', 1),
(207, 13, 'Dharamsala', '2021-11-08 13:03:18', 1),
(208, 13, 'Solan', '2021-11-08 13:04:11', 1),
(209, 13, 'Mandi', '2021-11-08 13:04:32', 1),
(210, 13, 'Palampur', '2021-11-08 13:05:08', 1),
(211, 13, 'Baddi', '2021-11-08 13:05:30', 1),
(212, 13, 'Nahan', '2021-11-08 13:05:45', 1),
(213, 13, 'Paonta Sahib', '2021-11-08 13:05:58', 1),
(214, 13, 'Sundarnagar', '2021-11-08 13:06:27', 1),
(215, 13, 'Chamba', '2021-11-08 13:06:37', 1),
(216, 13, 'Una', '2021-11-08 13:06:48', 1),
(217, 13, 'Kullu', '2021-11-08 13:06:58', 1),
(218, 13, 'Hamirpur', '2021-11-08 13:07:21', 1),
(219, 13, 'Bilaspur', '2021-11-08 13:07:33', 1),
(220, 13, 'Yol Cantonment', '2021-11-08 13:07:44', 1),
(221, 13, 'Nalagarh', '2021-11-08 13:08:26', 1),
(222, 13, 'Nurpur', '2021-11-08 13:08:36', 1),
(223, 13, 'Kangra', '2021-11-08 13:08:52', 1),
(224, 13, 'Santokhgarh', '2021-11-08 13:09:13', 1),
(225, 13, 'Mehatpur Basdehra', '2021-11-08 13:15:57', 1),
(226, 13, 'Parwanoo', '2021-11-08 13:16:32', 1),
(227, 13, 'Manali', '2021-11-08 13:16:43', 1),
(228, 16, 'Jamshedpur', '2021-11-08 13:34:54', 1),
(229, 16, 'Dhanbad', '2021-11-08 13:35:05', 1),
(230, 16, 'Ranchi', '2021-11-08 13:35:22', 1),
(231, 16, 'Bokaro Steel City', '2021-11-08 13:35:35', 1),
(232, 16, 'Deoghar', '2021-11-08 13:35:50', 1),
(233, 16, 'Phusro', '2021-11-08 13:36:05', 1),
(234, 16, 'Hazaribagh', '2021-11-08 13:36:18', 1),
(235, 16, 'Giridih', '2021-11-08 13:36:30', 1),
(236, 16, 'Ramgarh', '2021-11-08 13:36:59', 1),
(237, 16, 'Ramgarh', '2021-11-08 13:37:01', 1),
(238, 16, 'Medininagar', '2021-11-08 13:37:12', 1),
(239, 16, 'Chirkunda', '2021-11-08 13:37:23', 1),
(240, 18, 'Bengaluru', '2021-11-08 13:58:11', 1),
(241, 18, 'Hubballi-Dharwad', '2021-11-08 13:58:30', 1),
(242, 18, 'Mysuru', '2021-11-08 13:58:48', 1),
(243, 18, 'Kalaburagi', '2021-11-08 13:59:04', 1),
(244, 18, 'Mangaluru', '2021-11-08 14:02:38', 1),
(245, 18, 'Belagavi', '2021-11-08 14:08:01', 1),
(246, 18, 'Davanagere', '2021-11-08 14:08:14', 1),
(247, 18, 'Ballari', '2021-11-08 14:08:26', 1),
(248, 18, 'Vijayapura', '2021-11-08 14:08:37', 1),
(249, 18, 'Shimoga', '2021-11-08 14:08:51', 1),
(250, 18, 'Tumakuru', '2021-11-08 14:09:04', 1),
(251, 18, 'Raichur', '2021-11-08 14:20:06', 1),
(252, 18, 'Bidar', '2021-11-08 14:20:21', 1),
(253, 18, 'Hospet', '2021-11-08 14:21:12', 1),
(254, 18, 'Gadag-Betageri', '2021-11-08 14:21:33', 1),
(255, 18, 'Robertsonpet', '2021-11-08 14:21:44', 1),
(256, 18, 'Hassan', '2021-11-08 14:21:54', 1),
(257, 18, 'Bhadravati', '2021-11-08 14:22:25', 1),
(258, 18, 'Chitradurga', '2021-11-08 14:24:31', 1),
(259, 18, 'Udupi', '2021-11-08 14:24:52', 1),
(260, 18, 'Kolar', '2021-11-08 14:26:07', 1),
(261, 18, 'Mandya', '2021-11-08 14:26:22', 1),
(262, 44, 'test1', '2021-11-11 11:36:02', 1),
(265, 40, 'guntur', '2021-12-16 06:49:29', 1),
(266, 31, 'Madurai', '2022-03-07 13:17:46', 1),
(267, 31, 'Coimbatore', '2022-03-07 13:18:09', 1),
(268, 31, 'Salem', '2022-03-07 13:18:21', 1),
(269, 31, 'Chennai', '2022-03-07 13:18:37', 1),
(270, 31, 'Tiruchirappalli', '2022-03-07 13:19:16', 1),
(271, 31, 'Erode', '2022-03-07 13:19:37', 1),
(272, 31, 'Thoothukudi', '2022-03-07 13:20:06', 1),
(273, 31, 'Tirunelveli', '2022-03-07 13:20:37', 1),
(274, 31, 'Vellore', '2022-03-07 13:20:55', 1),
(275, 31, 'Thanjavur', '2022-03-07 13:21:18', 1),
(276, 36, 'Dindigul', '2022-03-07 13:21:33', 1),
(277, 31, 'Cuddalore', '2022-03-07 13:21:48', 1),
(278, 31, 'Kanchipuram', '2022-03-07 13:22:10', 1),
(279, 31, 'Kumbakonam', '2022-03-07 13:22:31', 1),
(280, 31, 'Hosur', '2022-03-07 13:22:52', 1),
(281, 31, 'Nagercoil', '2022-03-07 13:23:13', 1),
(282, 31, 'Karur', '2022-03-07 13:23:28', 1),
(283, 31, 'Karaikudi', '2022-03-07 13:23:50', 1),
(284, 31, 'Ooty', '2022-03-07 13:24:02', 1),
(285, 31, 'Nagapattinam', '2022-03-07 13:24:21', 1),
(286, 31, 'Sivakasi', '2022-03-07 13:24:45', 1),
(287, 31, 'Pudukkottai', '2022-03-07 13:25:02', 1),
(288, 31, 'Rajapalayam', '2022-03-07 13:25:32', 1),
(289, 31, 'Ambur', '2022-03-07 13:25:44', 1),
(290, 31, 'Theni', '2022-03-07 13:25:56', 1),
(291, 31, 'Neyveli', '2022-03-07 13:26:11', 1),
(292, 31, 'Pollachi', '2022-03-07 13:26:41', 1),
(293, 31, 'Gudiyatham', '2022-03-07 13:27:04', 1),
(294, 31, 'Vandavasi', '2022-03-07 13:27:19', 1),
(295, 31, 'Keelakarai', '2022-03-07 13:27:37', 1),
(296, 31, 'Vaniyambadi', '2022-03-07 13:28:07', 1),
(297, 31, 'Jayankondam', '2022-03-07 13:28:27', 1),
(298, 31, 'Shenkottai', '2022-03-07 13:28:46', 1),
(299, 31, 'Usilampatti', '2022-03-07 13:29:07', 1),
(300, 31, 'Virudhunagar', '2022-03-07 13:29:29', 1),
(301, 31, 'Krishnagiri', '2022-03-07 13:29:47', 1),
(302, 31, 'Ranipet', '2022-03-07 13:30:02', 1),
(303, 31, 'Komarapalayam', '2022-03-07 13:30:31', 1),
(304, 31, 'Namakkal', '2022-03-07 13:30:45', 1),
(305, 31, 'Sivaganga', '2022-03-07 13:30:59', 1),
(306, 31, 'Perambalur', '2022-03-07 13:31:23', 1),
(307, 31, 'Thiruvarur', '2022-03-07 13:31:40', 1),
(308, 31, 'Kodaikanal', '2022-03-07 13:31:57', 1),
(309, 31, 'Dharmapuri', '2022-03-07 13:32:15', 1),
(310, 31, 'Ramanathapuram', '2022-03-07 13:32:41', 1),
(311, 31, 'Viluppuram', '2022-03-07 13:33:10', 1),
(312, 31, 'Ariyalur', '2022-03-07 13:33:33', 1),
(313, 31, 'Chengalpattu', '2022-03-07 13:33:58', 1),
(314, 17, 'Kozhikode', '2022-03-07 13:40:53', 1),
(315, 17, 'Kochi', '2022-03-07 13:41:07', 1),
(316, 17, 'Thiruvananthapuram', '2022-03-07 13:41:36', 1),
(317, 17, 'Thrissur', '2022-03-07 13:41:50', 1),
(318, 17, 'Kollam', '2022-03-07 13:42:01', 1),
(319, 17, 'Kottayam', '2022-03-07 13:42:13', 1),
(320, 17, 'Alappuzha', '2022-03-07 13:42:30', 1),
(321, 17, 'Kannur', '2022-03-07 13:42:42', 1),
(322, 17, 'Palakkad', '2022-03-07 13:43:01', 1),
(323, 17, 'Malappuram', '2022-03-07 13:43:18', 1),
(324, 17, 'Kasaragod', '2022-03-07 13:43:34', 1),
(325, 17, 'Varkala', '2022-03-07 13:43:48', 1),
(326, 17, 'Thalassery', '2022-03-07 13:44:12', 1),
(327, 17, 'Aluva', '2022-03-07 13:44:27', 1),
(328, 17, 'Kayamkulam', '2022-03-07 13:44:43', 1),
(329, 17, 'Kanhangad', '2022-03-07 13:45:14', 1),
(330, 17, 'Neyyattinkara', '2022-03-07 13:45:32', 1),
(331, 17, 'Ponnani', '2022-03-07 13:45:51', 1),
(332, 17, 'Vayala', '2022-03-07 13:46:03', 1),
(333, 17, 'Pathanamthitta', '2022-03-07 13:46:25', 1),
(334, 17, 'kunnamkulam', '2022-03-07 13:46:40', 1),
(335, 17, 'manjeri', '2022-03-07 13:46:55', 1),
(336, 17, 'Tirur', '2022-03-07 13:47:06', 1),
(337, 17, 'Koyilandy', '2022-03-07 13:47:21', 1),
(338, 17, 'Taliparamba', '2022-03-07 13:47:40', 1),
(339, 17, 'Vatakara', '2022-03-07 13:47:53', 1),
(340, 17, 'Payyanur', '2022-03-07 13:48:08', 1),
(341, 17, 'Thrippunithura', '2022-03-07 13:48:57', 1),
(342, 17, 'Thodupuzha', '2022-03-07 13:49:31', 1),
(343, 17, 'Ottapalam', '2022-03-07 13:49:45', 1),
(344, 17, 'pala', '2022-03-07 13:49:56', 1),
(345, 17, 'perumbavoor', '2022-03-07 13:50:12', 1),
(346, 17, 'Kothamangalam', '2022-03-07 13:50:30', 1),
(347, 17, 'Cherthala', '2022-03-07 13:50:44', 1),
(348, 17, 'Muvattupuzha', '2022-03-07 13:51:00', 1),
(349, 17, 'Chalakudy', '2022-03-07 13:51:12', 1),
(350, 17, 'Eloor', '2022-03-07 13:51:27', 1),
(351, 17, 'Nileshwaram', '2022-03-07 13:51:40', 1),
(352, 17, 'Punalur', '2022-03-07 13:51:55', 1),
(353, 17, 'Angamaly', '2022-03-07 13:52:11', 1),
(354, 17, 'Adoor', '2022-03-07 13:52:32', 1),
(355, 17, 'Chengannur', '2022-03-07 13:53:03', 1),
(356, 17, 'Kalpetta', '2022-03-07 13:53:17', 1),
(357, 17, 'Changanassery', '2022-03-07 13:53:48', 1),
(358, 17, 'Nilambur', '2022-03-07 13:54:00', 1),
(359, 17, 'attingal', '2022-03-07 13:54:14', 1),
(360, 17, 'Beypore', '2022-03-07 13:54:29', 1),
(361, 17, 'Vaikom', '2022-03-07 13:54:43', 1),
(362, 17, 'Chittur-Thathamangalam', '2022-03-07 13:55:17', 1),
(363, 45, 'New delhi', '2022-03-07 13:59:31', 1),
(364, 45, 'Siri', '2022-03-07 13:59:41', 1),
(365, 45, 'tughlqabad', '2022-03-07 14:00:05', 1),
(366, 45, 'Jahanpanah', '2022-03-07 14:00:27', 1),
(367, 45, 'Firozobad', '2022-03-07 14:00:49', 1),
(368, 45, 'Shahjahanabad', '2022-03-07 14:01:07', 1),
(369, 45, 'The city around Purana Qila', '2022-03-07 14:01:44', 1),
(370, 38, 'Ludhiana', '2022-03-07 14:11:57', 1),
(371, 38, 'Amritsar', '2022-03-07 14:12:22', 1),
(372, 38, 'patiala', '2022-03-07 14:12:36', 1),
(373, 38, 'Bathinda', '2022-03-07 14:12:54', 1),
(374, 38, 'jalandhar', '2022-03-07 14:13:08', 1),
(375, 38, 'pathankot', '2022-03-07 14:13:25', 1),
(376, 38, 'sahibzada Ajit Singh Nagar', '2022-03-07 14:14:03', 1),
(377, 38, 'Moga', '2022-03-07 14:14:20', 1),
(378, 38, 'Kapurthala', '2022-03-07 14:14:36', 1),
(379, 38, 'Sri Muktsar Sahib', '2022-03-07 14:15:02', 1),
(380, 38, 'Barnala', '2022-03-07 14:15:20', 1),
(381, 38, 'Hoshiarpur', '2022-03-07 14:15:36', 1),
(382, 38, 'Malerkolta', '2022-03-07 14:15:52', 1),
(383, 38, 'Batala', '2022-03-07 14:16:01', 1),
(384, 38, 'Abohar', '2022-03-07 14:16:15', 1),
(385, 38, 'Khanna', '2022-03-07 14:16:27', 1),
(386, 38, 'Firozpur', '2022-03-07 14:16:41', 1),
(387, 38, 'Rajpura', '2022-03-07 14:16:53', 1),
(388, 38, 'Phagwara', '2022-03-07 14:17:31', 1),
(389, 38, 'Gurdaspur', '2022-03-07 14:18:03', 1),
(390, 38, 'Shaheed Bhagat Singh Nagar', '2022-03-07 14:18:37', 1),
(391, 38, 'Sunam', '2022-03-07 14:19:09', 1),
(392, 38, 'Sangrur', '2022-03-07 14:19:25', 1),
(395, 38, 'Tarn Taran Sahib', '2022-03-07 14:20:16', 1),
(396, 38, 'Aur', '2022-03-29 07:03:27', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tb_comments`
--

CREATE TABLE `tb_comments` (
  `comment_id` int NOT NULL,
  `comment` varchar(255) NOT NULL,
  `created_datetime` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_courses_offered`
--

CREATE TABLE `tb_courses_offered` (
  `course_id` int NOT NULL,
  `sub_category_id` int NOT NULL,
  `course_name` text NOT NULL,
  `created_datetime` datetime NOT NULL,
  `modified_datetime` datetime DEFAULT NULL,
  `status` tinyint NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_courses_offered`
--

INSERT INTO `tb_courses_offered` (`course_id`, `sub_category_id`, `course_name`, `created_datetime`, `modified_datetime`, `status`) VALUES
(1, 26, 'Business Management', '2022-03-15 07:53:03', NULL, 1),
(3, 26, 'Geography', '2022-03-15 07:53:33', NULL, 1),
(4, 26, 'Global politics', '2022-03-15 07:53:53', NULL, 1),
(5, 26, 'History Information Technology in Global Society', '2022-03-15 07:54:50', NULL, 1),
(6, 26, 'Philosophy', '2022-03-15 07:55:25', NULL, 1),
(7, 27, 'Java', '2022-03-15 07:55:43', NULL, 1),
(8, 27, 'SAP', '2022-03-15 07:55:54', NULL, 1),
(9, 27, 'Salesforce', '2022-03-15 07:56:06', NULL, 1),
(11, 27, 'Database', '2022-03-15 07:56:31', NULL, 1),
(12, 27, 'Node', '2022-03-15 07:56:42', NULL, 1),
(13, 27, 'UI, Java Script', '2022-03-15 07:57:03', NULL, 1),
(14, 27, 'Android', '2022-03-15 07:57:27', NULL, 1),
(15, 27, 'IOS', '2022-03-15 07:57:34', NULL, 1),
(16, 27, 'AI', '2022-03-15 07:57:57', NULL, 1),
(17, 27, 'Data Science', '2022-03-15 07:58:12', NULL, 1),
(18, 27, 'Devops', '2022-03-15 07:58:32', NULL, 1),
(19, 27, 'Python', '2022-03-15 07:58:41', NULL, 1),
(20, 27, 'AWS', '2022-03-15 07:59:24', NULL, 1),
(21, 27, 'Azure', '2022-03-15 07:59:35', NULL, 1),
(23, 27, 'c, c++', '2022-03-24 08:55:20', NULL, 1),
(24, 34, 'test space Academy', '2022-03-27 05:56:55', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `tb_current_affairs`
--

CREATE TABLE `tb_current_affairs` (
  `current_affairs_id` int NOT NULL,
  `user_id` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` mediumtext NOT NULL,
  `url` mediumtext NOT NULL,
  `job_location` varchar(255) NOT NULL,
  `display_image` varchar(255) NOT NULL,
  `category_id` int NOT NULL,
  `sub_category_id` int NOT NULL,
  `created_datetime` datetime NOT NULL,
  `modified_time` datetime DEFAULT NULL,
  `status` tinyint NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_current_affairs`
--

INSERT INTO `tb_current_affairs` (`current_affairs_id`, `user_id`, `title`, `description`, `url`, `job_location`, `display_image`, `category_id`, `sub_category_id`, `created_datetime`, `modified_time`, `status`) VALUES
(2, 1, 'Corporate Governance ', 'A business organisation having a separate legal entity, ie an identity distinct from its owners, is called a corporation or a company in India.', 'https://www.shankariasparliament.com/current-affairs/gs-iii/gs-iii-economy/indias-policy-transformation-in-corporate-governance', 'Hyderabad ', '20241004223154.jpg', 6, 42, '2024-10-04 22:31:54', '2024-10-04 17:04:29', 1),
(4, 1, 'UPSC competitive Exam ', 'Current Affairs is an avenue of journalism that serves. It often contains a thorough analysis of the content that is done by various important people.', 'https://www.naukri.com/job-listings', 'Hi-tech city, Hyderabad ', '20241007191830.jpg', 6, 43, '2024-10-07 19:18:30', '2024-10-08 05:04:06', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tb_government_jobs`
--

CREATE TABLE `tb_government_jobs` (
  `govt_job_id` int NOT NULL,
  `user_id` int NOT NULL,
  `job_title` varchar(255) NOT NULL,
  `no_of_vacancies` int NOT NULL,
  `qualification_ids` varchar(255) NOT NULL,
  `job_url` mediumtext NOT NULL,
  `job_description` mediumtext NOT NULL,
  `display_image` varchar(255) NOT NULL,
  `category_id` int NOT NULL,
  `sub_category_id` int NOT NULL,
  `created_datetime` datetime NOT NULL,
  `modified_time` datetime DEFAULT NULL,
  `status` tinyint NOT NULL DEFAULT '0' COMMENT '0-pending/1-approve/2-rejected'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_government_jobs`
--

INSERT INTO `tb_government_jobs` (`govt_job_id`, `user_id`, `job_title`, `no_of_vacancies`, `qualification_ids`, `job_url`, `job_description`, `display_image`, `category_id`, `sub_category_id`, `created_datetime`, `modified_time`, `status`) VALUES
(2, 22, 'Transmission Line Engineering ', 0, '0', 'https://hubs.li/Q02Nq1yB0', 'Transmission & Distribution ', '202409041406330.jpg', 1, 5, '2024-09-04 14:06:33', '2024-10-01 04:47:39', 1),
(3, 152, '25000', 0, '0', 'complete ', 'Hanuman l', '202409062315200.jpg', 1, 6, '2024-09-06 23:15:20', '2024-10-01 04:48:05', 2),
(6, 468, 'Software Development Engineering', 0, '0', 'https://shorturl.at/G1kfY', 'GE Digital is hiring for the role of Software Development Engineer\n\nExpected salary: INR 6 - 12 LPA\n\nQualification : Bachelor’s Degree\n\nExperience : Freshers', '202409181840030.jpg', 1, 5, '2024-09-18 18:40:03', '2024-09-19 13:53:30', 1),
(8, 468, 'Software Data Analyst', 0, '0', 'https://lnkd.in/gRcVRf44', 'Tech Mahindra Hiring Fresher Software Engineer \n\nJob Designation : Software Data Analyst\n\nSalary : 4 LPA – 5 LPA\n\nQualification :  B Tech/BE\n\nExperience : Freshers / Experienced\n\nSkill Set :\n- Strong knowledge of SQL, Python, Power BI ,Tableau.\n- Solid understanding of data analytics.\n- Good knowledge in PL/SQL, Oracle Database, . Net frameworks.\n- Sound knowledge in programming languages C, C++, Java, . NET etc.\n- Good knowledge of Software development life cycle ( SDLC ) and testing skills.\n- Strong Scripting skills and debugging skills.', '202409181855230.jpg', 1, 5, '2024-09-18 18:55:23', '2024-09-19 13:53:56', 1),
(9, 468, 'Software Development Engineer', 0, '0', 'https://www.way2fresher.com/job/mountblue-freshers-recruitment-of-software-development-engineer/', 'Mount blue Freshers Recruitment \n\nJob Designation : Software Development Engineer\n\n\nSalary : 4 LPA \n\n\nQualification :  Any Graduate\n\nExperience : Freshers\n\nSkills :\n- Good knowledge in at least one programming languages Javascript, Java, Python, PHP, Ruby, C or C++.\n- Familiar with web development technologies HTML and CSS.\n- Sound working knowledge of MS office applications and document writing skills.\n- Good analytical and problem solving skills.\n- Self-motivated with ability to work in a fast-paced environment.\n\n ', '202409182149200.jpg', 1, 5, '2024-09-18 21:49:20', '2024-09-19 13:54:01', 1),
(10, 468, 'Content Moderation Associate', 0, '0', 'https://www.way2fresher.com/job/wipro-hiring-fresher-content-moderation-associate/', 'Wipro Hiring Fresher Content Moderation Associate\n\n\nJob Designation : Content Moderation Associate\n\n\nQualification : Any Graduate\n\nExperience : Freshers\n\nSalary : Upto 2. 75 LPA\n\nSkill Set :\n- Good knowledge of content management and content moderation.\n- Excellent customer service skills.\n- Sound knowledge in MS Office (Excel, Word etc.).\n- Good Computer knowledge.\n- Analytical approach & logical skills with attention to detail.\n\n\n', '202409182151340.jpg', 1, 5, '2024-09-18 21:51:34', '2024-09-19 13:54:53', 1),
(11, 468, 'Associate Software Engineer ', 0, '0', 'https://www.way2fresher.com/job/ntt-freshers-associate-software-engineer-recruitment/', 'NTT Freshers Associate Software Engineer Recruitment\n\n\nJob Designation : Associate Software Engineer\n\n\nSalary : 6. 5 LPA – 10 LPA\n\n\nQualification : Bachelor’s degree\n\nExperience : Freshers / Experienced\n\nSkill Set :\n- Good knowledge of C++, Java, JavaScript, Python, and SQL .\n- Good knowledge of Object-Oriented Programming concepts & Functional Programming.\n- Sound knowledge of Java technologies and databases.\n- Proficiency in testing and debugging.\n- Good understanding of software development life cycle (SDLC).\nLocation:pune\n\n\n', '202409191716140.jpg', 1, 5, '2024-09-19 17:16:14', '2024-09-19 13:54:54', 1),
(12, 468, 'Fresher Software Engineer', 0, '0', 'https://www.way2fresher.com/job/bank-of-america-recruitment-of-fresher-software-engineer/', 'Bank of America Recruitment of Fresher Software Engineer\n\n\nJob Designation : Software Engineer\n\n\nQualification : BTech\n\nExperience : Freshers\n\nSkill Set :\n- Sound knowledge of programming languages . Net, Java, Angular, React, Python etc.\n- Familiar with UNIX programming and shell scripting.\n- Good knowledge of Software development and testing skills.\n- Good data structures knowledge – with some RDBMS programming skills.\n- Sound knowledge of Devops and full stack development.\n\n\n', '202409191718030.jpg', 1, 5, '2024-09-19 17:18:03', '2024-09-19 13:55:02', 1),
(13, 468, 'Fresher Customer Support Voice Process Executive\n', 0, '0', 'https://www.way2fresher.com/job/sutherland-hiring-fresher-customer-support-voice-process-executive/', 'Sutherland Hiring Fresher Customer Support Voice Process Executive\n\n\nJob Designation : Customer Support Executive \n\n\nSalary : Upto 4 LPA\n\n\nQualification : Any Graduate\n\nExperience : Freshers/ 0 – 2 years\nLocation: Hyderabad \n\nSkill Set :\n- Sound knowledge of browsers (MS Internet Explorer, Mozilla Firefox, Google Chrome),\n- Proficient in MS Office applications like word, excel etc.\n- Effective time management skills and customer handling skills.\n- Good understanding of phone/chat etiquette – Not interrupting, abstains from making unpleasant vocal gestures, etc.\n- Ability to establish call control/multi-task chat queries.\nApplication ends:sep 22 ,2024\n\n\n', '202409191721510.jpg', 1, 5, '2024-09-19 17:21:51', '2024-09-19 13:55:08', 1),
(14, 468, 'Software Development Engineer ', 0, '0', 'https://nexturl.in/d4bht', 'Tesco is hiring for Software Development Engineer\nLocation: Bangalore\nQualification: Any Graduation\nBatch: 2021/ 2022/ 2023/ 2024\nSalary: Up to 9 LPA (Expected)\n', '202409192038220.jpg', 1, 5, '2024-09-19 20:38:22', '2024-10-01 04:48:16', 1),
(19, 468, 'Development Associate', 0, '0', 'https://nexturl.in/sihol', 'Accenture is hiring for New Associate\nLocation: Multiple\nQualification: Any Graduation\nBatch: 2021/ 2022/ 2023/ 2024\nSalary: Up to 4 LPA ', '202409302155020.jpg', 1, 5, '2024-09-30 21:55:02', '2024-10-01 04:48:42', 1),
(20, 468, 'Associate product analyst', 0, '0', 'https://job4freshers.co.in/ptc-off-campus-2024-analyst/', 'Company name:PWC\nJobtype:Fresher\nLocation:Pune\nExpected salary:5LPA\n', '', 1, 5, '2024-10-01 19:18:48', NULL, 0),
(21, 468, 'Associate product analyst', 0, '0', 'https://job4freshers.co.in/ptc-off-campus-2024-analyst/', 'Company name:PWC\nJobtype:Fresher\nLocation:Pune\nExpected salary:5LPA\n', '', 1, 5, '2024-10-01 19:18:58', '2025-02-21 05:05:00', 2),
(22, 468, 'Associate product analyst', 0, '0', 'https://job4freshers.co.in/ptc-off-campus-2024-analyst/', 'Company name:PWC\nJobtype:Fresher\nLocation:Pune\nExpected salary:5LPA\n', '', 1, 5, '2024-10-01 19:19:10', NULL, 0),
(23, 468, 'Associate product analyst', 0, '0', 'https://job4freshers.co.in/ptc-off-campus-2024-analyst/', 'Company name:PWC\nJobtype:Fresher\nLocation:Pune\nExpected salary:5LPA\n', '202410011920290.jpg', 1, 5, '2024-10-01 19:20:29', NULL, 0),
(24, 468, 'Associate product analyst', 0, '0', 'https://job4freshers.co.in/ptc-off-campus-2024-analyst/', 'Company name:PWC\nJobtype:Fresher\nLocation:Pune\nExpected salary:5LPA\n', '202410011921030.jpg', 1, 5, '2024-10-01 19:21:03', NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tb_government_job_qualification`
--

CREATE TABLE `tb_government_job_qualification` (
  `gjq_id` int NOT NULL,
  `govt_job_id` int NOT NULL,
  `qualification_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_government_job_qualification`
--

INSERT INTO `tb_government_job_qualification` (`gjq_id`, `govt_job_id`, `qualification_id`) VALUES
(1, 1, 0),
(2, 2, 0),
(3, 1, 0),
(4, 2, 0),
(5, 3, 0),
(6, 4, 0),
(7, 5, 0),
(8, 6, 0),
(9, 7, 0),
(10, 8, 0),
(11, 9, 0),
(12, 10, 0),
(13, 11, 0),
(14, 12, 0),
(15, 13, 0),
(16, 14, 0),
(17, 0, 0),
(18, 15, 0),
(19, 16, 0),
(20, 17, 0),
(21, 18, 0),
(22, 19, 0),
(23, 20, 0),
(24, 21, 0),
(25, 22, 0),
(26, 23, 0),
(27, 24, 0),
(28, 25, 0),
(29, 25, 0),
(30, 26, 0),
(31, 27, 0),
(32, 28, 0),
(33, 29, 0),
(34, 30, 0),
(35, 31, 0),
(36, 32, 0),
(37, 33, 0),
(38, 34, 0),
(39, 35, 0),
(40, 36, 0),
(41, 37, 0),
(42, 38, 0),
(43, 39, 0),
(44, 40, 0),
(45, 41, 0),
(46, 42, 0),
(47, 43, 0),
(48, 44, 0),
(49, 45, 0),
(50, 46, 0),
(51, 47, 0),
(52, 48, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tb_instant_jobs`
--

CREATE TABLE `tb_instant_jobs` (
  `instant_job_id` int NOT NULL,
  `user_id` int NOT NULL,
  `display_image` varchar(255) NOT NULL,
  `job_title` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `category_id` int NOT NULL,
  `sub_category_id` int NOT NULL,
  `created_datetime` datetime NOT NULL,
  `modified_time` datetime DEFAULT NULL,
  `status` tinyint NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_instant_jobs`
--

INSERT INTO `tb_instant_jobs` (`instant_job_id`, `user_id`, `display_image`, `job_title`, `description`, `category_id`, `sub_category_id`, `created_datetime`, `modified_time`, `status`) VALUES
(1, 1, 'i16.jpeg', '', '', 9, 49, '2024-08-22 18:23:40', '2024-08-22 18:23:40', 0),
(2, 22, '134.jpg', '', '', 9, 49, '2024-08-30 11:26:43', '2024-08-30 05:58:01', 1),
(3, 22, '135.jpg', '', '', 9, 49, '2024-08-30 16:28:30', '2024-08-30 11:02:43', 1),
(4, 22, '136.jpg', '', '', 9, 49, '2024-09-06 11:40:57', '2024-09-10 09:16:54', 1),
(5, 152, '137.jpg', '', '', 9, 49, '2024-09-06 23:17:03', '2024-09-10 09:20:34', 2),
(6, 22, '138.jpg', '', '', 9, 98, '2024-09-13 19:27:52', '2024-09-13 14:40:36', 1),
(7, 22, '139.jpg', '', '', 9, 98, '2024-09-13 19:28:08', '2024-09-13 14:40:30', 1),
(8, 22, '140.jpg', '', '', 9, 98, '2024-09-13 19:28:20', '2024-09-13 14:40:26', 1),
(9, 22, '141.jpg', '', '', 9, 98, '2024-09-13 19:29:36', '2024-09-13 14:40:21', 1),
(10, 22, '142.jpg', '', '', 9, 98, '2024-09-13 19:29:46', '2024-09-13 14:40:16', 1),
(11, 22, '143.jpg', '', '', 9, 98, '2024-09-16 17:14:48', '2024-09-16 11:45:53', 1),
(12, 22, '144.jpg', '', '', 9, 98, '2024-09-16 17:14:59', '2024-09-16 11:45:49', 1),
(13, 178, '145.jpg', '', '', 9, 98, '2024-09-18 10:54:36', '2024-09-18 07:02:58', 1),
(14, 22, '146.jpg', '', '', 9, 98, '2024-09-18 13:42:27', '2024-09-18 08:45:52', 1),
(15, 22, '147.jpg', '', '', 9, 98, '2024-09-18 13:43:13', '2024-09-18 08:45:47', 1),
(16, 22, '148.jpg', '', '', 9, 98, '2024-09-18 13:43:29', '2024-09-18 08:45:42', 1),
(17, 22, '149.jpg', '', '', 9, 98, '2024-09-18 13:44:40', '2024-09-18 08:45:39', 1),
(18, 22, '150.jpg', '', '', 9, 98, '2024-09-18 16:43:42', '2024-09-18 11:13:57', 1),
(19, 22, '151.jpg', '', '', 9, 98, '2024-09-19 16:25:16', '2024-09-19 13:51:53', 1),
(20, 22, '152.jpg', '', '', 9, 98, '2024-09-19 16:25:27', '2024-09-19 13:51:41', 1),
(21, 22, '153.jpg', '', '', 9, 98, '2024-09-19 16:25:37', '2024-09-19 13:51:36', 1),
(22, 22, '154.jpg', '', '', 9, 98, '2024-09-19 16:25:51', '2024-09-19 13:51:30', 1),
(23, 22, '155.jpg', '', '', 9, 98, '2024-09-19 17:04:57', '2024-09-19 13:51:25', 1),
(24, 22, '156.jpg', '', '', 9, 98, '2024-09-20 15:35:55', '2024-09-21 06:10:12', 1),
(25, 22, '157.jpg', '', '', 9, 98, '2024-09-20 17:22:36', '2024-09-21 06:10:07', 1),
(26, 22, '158.jpg', '', '', 9, 98, '2024-09-24 11:58:27', '2024-09-24 12:55:52', 1),
(27, 22, '159.jpg', '', '', 9, 98, '2024-09-24 11:58:41', '2024-09-24 12:55:48', 1),
(28, 22, '160.jpg', '', '', 9, 98, '2024-09-25 21:23:06', '2024-09-25 15:56:49', 1),
(29, 22, '161.jpg', '', '', 9, 98, '2024-09-25 21:23:27', '2024-09-25 15:56:43', 1),
(30, 22, '162.jpg', '', '', 9, 98, '2024-09-25 21:23:54', '2024-09-25 15:56:37', 1),
(31, 22, '163.jpg', '', '', 9, 98, '2024-09-25 21:24:14', '2024-09-25 15:56:32', 1),
(32, 22, '164.jpg', '', '', 9, 98, '2024-09-25 21:24:36', '2024-09-25 15:56:25', 1),
(33, 22, '165.jpg', '', '', 9, 98, '2024-09-25 21:24:49', '2024-09-25 15:56:20', 1),
(34, 468, '166.jpg', '', '', 9, 49, '2024-09-25 22:10:06', '2024-09-27 16:19:57', 1),
(35, 22, '167.jpg', '', '', 9, 98, '2024-09-27 21:46:15', '2024-09-27 16:19:59', 1),
(36, 22, '168.jpg', '', '', 9, 98, '2024-09-27 21:46:25', '2024-09-27 16:19:59', 1),
(37, 22, '169.jpg', '', '', 9, 98, '2024-09-27 21:46:38', '2024-09-27 16:20:27', 1),
(38, 22, '170.jpg', '', '', 9, 98, '2024-09-27 21:49:12', '2024-09-27 16:20:26', 1),
(39, 22, '171.jpg', '', '', 9, 98, '2024-09-27 21:49:26', '2024-09-27 16:20:25', 1),
(40, 22, '172.jpg', '', '', 9, 98, '2024-09-27 21:49:36', '2024-09-27 16:20:19', 1),
(41, 22, '173.jpg', '', '', 9, 98, '2024-09-27 21:50:47', '2024-09-27 16:20:56', 1),
(42, 22, '174.jpg', '', '', 9, 98, '2024-09-30 15:52:57', '2024-09-30 13:15:20', 1),
(43, 22, '175.jpg', '', '', 9, 98, '2024-09-30 15:53:10', '2024-09-30 13:15:26', 1),
(44, 22, '176.jpg', '', '', 9, 98, '2024-09-30 15:53:29', '2024-09-30 13:15:33', 1),
(45, 22, '177.jpg', '', '', 9, 98, '2024-09-30 15:53:41', '2024-09-30 13:15:12', 1),
(46, 22, '178.jpg', '', '', 9, 98, '2024-09-30 15:54:03', '2024-09-30 13:15:06', 1),
(47, 22, '179.jpg', '', '', 9, 98, '2024-09-30 15:54:16', '2024-09-30 13:15:00', 1),
(48, 22, '180.jpg', '', '', 9, 98, '2024-09-30 15:54:28', '2024-09-30 13:14:54', 1),
(49, 22, '181.jpg', '', '', 9, 98, '2024-09-30 15:54:47', '2024-09-30 13:14:49', 1),
(50, 22, '182.jpg', '', '', 9, 98, '2024-09-30 15:55:13', '2024-09-30 13:14:44', 1),
(51, 178, '183.jpg', '', '', 9, 98, '2024-09-30 18:15:13', '2024-09-30 13:14:38', 1),
(52, 22, '184.jpg', '', '', 9, 98, '2024-10-01 18:36:44', '2024-10-01 13:15:19', 1),
(53, 22, '185.jpg', '', '', 9, 98, '2024-10-01 18:36:55', '2024-10-01 13:15:13', 1),
(54, 22, '186.jpg', '', '', 9, 98, '2024-10-01 18:37:09', '2024-10-01 13:15:07', 1),
(55, 22, '187.jpg', '', '', 9, 98, '2024-10-01 18:37:19', '2024-10-01 13:15:02', 1),
(56, 22, '188.jpg', '', '', 9, 98, '2024-10-01 18:40:33', '2024-10-01 13:14:56', 1),
(57, 22, '189.jpg', '', '', 9, 98, '2024-10-01 18:40:45', '2024-10-01 13:14:47', 1),
(58, 22, '190.jpg', '', '', 9, 98, '2024-10-01 18:41:01', '2024-10-01 13:14:42', 1),
(59, 22, '191.jpg', '', '', 9, 98, '2024-10-01 18:41:11', '2024-10-01 13:14:37', 1),
(60, 22, '192.jpg', '', '', 9, 98, '2024-10-01 18:41:21', '2024-10-01 13:14:32', 1),
(61, 486, 'c.jpg', '', '', 9, 98, '2024-10-01 19:12:35', '2024-10-01 13:49:48', 1),
(62, 22, '193.jpg', '', '', 9, 98, '2024-10-04 13:44:44', '2024-10-04 08:44:15', 1),
(63, 22, '194.jpg', '', '', 9, 98, '2024-10-04 13:45:02', '2024-10-04 08:44:08', 1),
(64, 22, '195.jpg', '', '', 9, 98, '2024-10-04 13:45:15', '2024-10-04 08:44:01', 1),
(65, 22, '196.jpg', '', '', 9, 98, '2024-10-04 13:45:29', '2024-10-04 08:43:53', 1),
(66, 22, '197.jpg', '', '', 9, 98, '2024-10-04 13:45:48', '2024-10-04 08:43:48', 1),
(67, 22, '198.jpg', '', '', 9, 98, '2024-10-04 13:46:01', '2024-10-04 08:43:42', 1),
(76, 6, 'i17.jpeg', '', '', 9, 49, '2024-10-08 18:58:36', '2024-10-09 05:38:13', 2);

-- --------------------------------------------------------

--
-- Table structure for table `tb_institute`
--

CREATE TABLE `tb_institute` (
  `institute_id` int NOT NULL,
  `user_id` int NOT NULL,
  `institute_name` varchar(255) NOT NULL,
  `job_title` varchar(255) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `about_institute` longtext NOT NULL,
  `courses_offered` varchar(30) NOT NULL,
  `institute_location` mediumtext NOT NULL,
  `display_image` varchar(255) NOT NULL,
  `category_id` int NOT NULL,
  `sub_category_id` int NOT NULL,
  `created_datetime` datetime NOT NULL,
  `modified_time` datetime DEFAULT NULL,
  `status` tinyint NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_institute`
--

INSERT INTO `tb_institute` (`institute_id`, `user_id`, `institute_name`, `job_title`, `mobile`, `about_institute`, `courses_offered`, `institute_location`, `display_image`, `category_id`, `sub_category_id`, `created_datetime`, `modified_time`, `status`) VALUES
(1, 1, 'Jspiders', '', '', 'JSpiders is the world’s ace software course training organization with an aim to bridge the gap between the demands of the industry and the curriculum of educational institutions.', 'Java', 'Kukatpally, Hyderabad, Telangana, India\n', '202408131148490.jpg', 3, 27, '2024-08-13 11:48:49', '2025-10-28 11:50:48', 1),
(2, 1, 'PR software', '', '', 'Dilsukhnagar, Hyderabad PR Softwares is a software training institute in Hyderabad, Telangana, providing training to tech professionals and career-seeking students in the emerging tech domain', 'Java', 'Dilsukhnagar, Hyderabad.', '202410042209540.jpg', 3, 27, '2024-10-04 22:09:54', '2025-10-28 10:36:53', 2),
(3, 1, 'Aadya institute', '', '', 'Aadya Institute’s mission is to create a pool of high quality software professionals who will meet the demanding needs of multinational organizations for tomorrow’s challenges. Aadya Institute offers variety of Aadya Courses', 'Accounting', 'Bangalore, Karnataka.', '202410042217230.jpg', 3, 28, '2024-10-04 22:17:23', '2024-10-04 17:04:10', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tb_institute_post_courses_offered`
--

CREATE TABLE `tb_institute_post_courses_offered` (
  `institute_course_id` int NOT NULL,
  `institute_id` int NOT NULL,
  `course_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_institute_post_courses_offered`
--

INSERT INTO `tb_institute_post_courses_offered` (`institute_course_id`, `institute_id`, `course_id`) VALUES
(1, 1, 0),
(2, 1, 0),
(3, 2, 0),
(4, 3, 0),
(5, 4, 0),
(6, 1, 0),
(7, 2, 0),
(8, 3, 0),
(9, 4, 0),
(10, 4, 0),
(11, 5, 0),
(12, 6, 0),
(13, 7, 0),
(14, 8, 0),
(15, 9, 0),
(16, 10, 0),
(17, 11, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tb_job_images`
--

CREATE TABLE `tb_job_images` (
  `image_id` int NOT NULL,
  `user_id` int NOT NULL,
  `job_id` int NOT NULL,
  `image_name` varchar(255) NOT NULL,
  `category_id` int NOT NULL,
  `sub_category_id` int NOT NULL,
  `created_datetime` datetime NOT NULL,
  `status` tinyint DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_job_images`
--

INSERT INTO `tb_job_images` (`image_id`, `user_id`, `job_id`, `image_name`, `category_id`, `sub_category_id`, `created_datetime`, `status`) VALUES
(1, 4, 1, '202407311759460.jpeg', 2, 13, '2024-07-31 17:59:46', 1),
(2, 1, 1, '202407311800450.jpg', 1, 2, '2024-07-31 18:00:45', 1),
(3, 1, 1, 'i14.jpeg', 9, 49, '2024-08-02 18:45:47', 1),
(5, 1, 1, '202408021949180.jpg', 3, 26, '2024-08-02 19:49:18', 1),
(7, 1, 2, '202408022006410.jpg', 1, 2, '2024-08-02 20:06:41', 1),
(9, 1, 2, '133.jpg', 9, 51, '2024-08-02 20:20:42', 1),
(10, 1, 3, '1', 9, 49, '2024-08-02 21:09:58', 1),
(11, 8, 4, 'i15.jpeg', 9, 49, '2024-08-08 18:04:55', 1),
(13, 1, 1, '202408121837070.jpg', 1, 6, '2024-08-12 18:37:07', 1),
(17, 1, 1, '202408121932260.jpg', 2, 74, '2024-08-12 19:32:26', 1),
(39, 1, 1, '202408131148490.jpg', 3, 27, '2024-08-13 11:48:49', 1),
(40, 1, 1, '202408131206520.jpg', 4, 0, '2024-08-13 12:06:52', 2),
(41, 1, 1, '202408131211400.jpg', 4, 0, '2024-08-13 12:11:40', 1),
(42, 1, 1, 'i16.jpeg', 9, 49, '2024-08-22 18:23:40', 1),
(43, 22, 2, '134.jpg', 9, 49, '2024-08-30 11:26:43', 1),
(44, 22, 3, '135.jpg', 9, 49, '2024-08-30 16:28:30', 1),
(45, 22, 2, '202409041331200.jpg', 2, 17, '2024-09-04 13:31:20', 1),
(46, 22, 2, '202409041406330.jpg', 1, 5, '2024-09-04 14:06:33', 1),
(47, 1, 3, '202409041710060.jpg', 2, 16, '2024-09-04 17:10:06', 1),
(48, 22, 4, '136.jpg', 9, 49, '2024-09-06 11:40:57', 1),
(49, 152, 3, '202409062315200.jpg', 1, 6, '2024-09-06 23:15:20', 1),
(50, 152, 5, '137.jpg', 9, 49, '2024-09-06 23:17:03', 1),
(51, 22, 4, '202409101207320.jpg', 2, 22, '2024-09-10 12:07:32', 1),
(52, 4, 5, '202409130952000.jpg', 2, 93, '2024-09-13 09:52:00', 2),
(53, 4, 5, '202409130952590.jpg', 2, 93, '2024-09-13 09:52:59', 2),
(54, 4, 5, '202409130953330.jpg', 2, 93, '2024-09-13 09:53:33', 2),
(55, 4, 5, '202409130954220.jpg', 2, 93, '2024-09-13 09:54:22', 2),
(56, 4, 5, '202409130956570.jpg', 2, 93, '2024-09-13 09:56:57', 1),
(57, 4, 5, '202409130957120.jpg', 2, 93, '2024-09-13 09:57:12', 1),
(58, 1, 1, '202409131009330.jpg', 1, 6, '2024-09-13 10:09:33', 1),
(59, 1, 1, '202409131013440.jpg', 1, 6, '2024-09-13 10:13:44', 1),
(60, 22, 6, '138.jpg', 9, 98, '2024-09-13 19:27:52', 1),
(61, 22, 7, '139.jpg', 9, 98, '2024-09-13 19:28:08', 1),
(62, 22, 8, '140.jpg', 9, 98, '2024-09-13 19:28:20', 1),
(63, 22, 9, '141.jpg', 9, 98, '2024-09-13 19:29:36', 1),
(64, 22, 10, '142.jpg', 9, 98, '2024-09-13 19:29:46', 1),
(65, 22, 11, '143.jpg', 9, 98, '2024-09-16 17:14:48', 1),
(66, 22, 12, '144.jpg', 9, 98, '2024-09-16 17:14:59', 1),
(67, 19, 5, '202409181000010.png', 2, 93, '2024-09-18 10:00:01', 1),
(68, 178, 13, '145.jpg', 9, 98, '2024-09-18 10:54:36', 1),
(69, 19, 1, '20240918105449.png', 6, 42, '2024-09-18 10:54:49', 2),
(70, 19, 4, '202409181124150.jpg', 1, 5, '2024-09-18 11:24:15', 1),
(71, 468, 6, '202409181226000.jpg', 2, 20, '2024-09-18 12:26:00', 1),
(72, 22, 14, '146.jpg', 9, 98, '2024-09-18 13:42:27', 1),
(73, 22, 15, '147.jpg', 9, 98, '2024-09-18 13:43:13', 1),
(74, 22, 16, '148.jpg', 9, 98, '2024-09-18 13:43:29', 1),
(75, 22, 17, '149.jpg', 9, 98, '2024-09-18 13:44:40', 1),
(76, 468, 7, '202409181432590.jpg', 2, 16, '2024-09-18 14:32:59', 1),
(77, 19, 5, '202409181622220.jpg', 1, 5, '2024-09-18 16:22:22', 1),
(78, 22, 18, '150.jpg', 9, 98, '2024-09-18 16:43:42', 1),
(79, 468, 6, '202409181840030.jpg', 1, 5, '2024-09-18 18:40:03', 1),
(80, 468, 7, '202409181852090.jpg', 1, 5, '2024-09-18 18:52:09', 1),
(81, 468, 8, '202409181855230.jpg', 1, 5, '2024-09-18 18:55:23', 1),
(82, 468, 9, '202409182149200.jpg', 1, 5, '2024-09-18 21:49:20', 1),
(83, 468, 10, '202409182151340.jpg', 1, 5, '2024-09-18 21:51:34', 1),
(84, 22, 19, '151.jpg', 9, 98, '2024-09-19 16:25:16', 1),
(85, 22, 20, '152.jpg', 9, 98, '2024-09-19 16:25:27', 1),
(86, 22, 21, '153.jpg', 9, 98, '2024-09-19 16:25:37', 1),
(87, 22, 22, '154.jpg', 9, 98, '2024-09-19 16:25:51', 1),
(88, 22, 23, '155.jpg', 9, 98, '2024-09-19 17:04:57', 1),
(89, 468, 11, '202409191716140.jpg', 1, 5, '2024-09-19 17:16:14', 1),
(90, 468, 12, '202409191718030.jpg', 1, 5, '2024-09-19 17:18:03', 1),
(91, 468, 13, '202409191721510.jpg', 1, 5, '2024-09-19 17:21:51', 1),
(92, 468, 14, '202409192038220.jpg', 1, 5, '2024-09-19 20:38:22', 1),
(93, 4, 15, '202409200948050.jpg', 1, 5, '2024-09-20 09:48:05', 1),
(94, 4, 16, '202409201007280.jpg', 1, 5, '2024-09-20 10:07:28', 1),
(95, 22, 24, '156.jpg', 9, 98, '2024-09-20 15:35:55', 1),
(96, 22, 25, '157.jpg', 9, 98, '2024-09-20 17:22:36', 1),
(97, 22, 26, '158.jpg', 9, 98, '2024-09-24 11:58:27', 1),
(98, 22, 27, '159.jpg', 9, 98, '2024-09-24 11:58:41', 1),
(99, 22, 28, '160.jpg', 9, 98, '2024-09-25 21:23:06', 1),
(100, 22, 29, '161.jpg', 9, 98, '2024-09-25 21:23:27', 1),
(101, 22, 30, '162.jpg', 9, 98, '2024-09-25 21:23:54', 1),
(102, 22, 31, '163.jpg', 9, 98, '2024-09-25 21:24:14', 1),
(103, 22, 32, '164.jpg', 9, 98, '2024-09-25 21:24:36', 1),
(104, 22, 33, '165.jpg', 9, 98, '2024-09-25 21:24:49', 1),
(105, 468, 34, '166.jpg', 9, 49, '2024-09-25 22:10:06', 1),
(106, 22, 35, '167.jpg', 9, 98, '2024-09-27 21:46:15', 1),
(107, 22, 36, '168.jpg', 9, 98, '2024-09-27 21:46:25', 1),
(108, 22, 37, '169.jpg', 9, 98, '2024-09-27 21:46:38', 1),
(109, 22, 38, '170.jpg', 9, 98, '2024-09-27 21:49:12', 1),
(110, 22, 39, '171.jpg', 9, 98, '2024-09-27 21:49:26', 1),
(111, 22, 40, '172.jpg', 9, 98, '2024-09-27 21:49:36', 1),
(112, 22, 41, '173.jpg', 9, 98, '2024-09-27 21:50:47', 1),
(113, 22, 42, '174.jpg', 9, 98, '2024-09-30 15:52:57', 1),
(114, 22, 43, '175.jpg', 9, 98, '2024-09-30 15:53:10', 1),
(115, 22, 44, '176.jpg', 9, 98, '2024-09-30 15:53:29', 1),
(116, 22, 45, '177.jpg', 9, 98, '2024-09-30 15:53:41', 1),
(117, 22, 46, '178.jpg', 9, 98, '2024-09-30 15:54:03', 1),
(118, 22, 47, '179.jpg', 9, 98, '2024-09-30 15:54:16', 1),
(119, 22, 48, '180.jpg', 9, 98, '2024-09-30 15:54:28', 1),
(120, 22, 49, '181.jpg', 9, 98, '2024-09-30 15:54:47', 1),
(121, 22, 50, '182.jpg', 9, 98, '2024-09-30 15:55:13', 1),
(122, 178, 51, '183.jpg', 9, 98, '2024-09-30 18:15:13', 1),
(123, 1, 1, '20240930190722.png', 8, 97, '2024-09-30 19:07:22', 1),
(124, 468, 19, '202409302155020.jpg', 1, 5, '2024-09-30 21:55:02', 1),
(125, 4, 8, '202410010937490.jpeg', 2, 93, '2024-10-01 09:37:49', 2),
(126, 22, 52, '184.jpg', 9, 98, '2024-10-01 18:36:44', 1),
(127, 22, 53, '185.jpg', 9, 98, '2024-10-01 18:36:55', 1),
(128, 22, 54, '186.jpg', 9, 98, '2024-10-01 18:37:09', 1),
(129, 22, 55, '187.jpg', 9, 98, '2024-10-01 18:37:19', 1),
(130, 22, 56, '188.jpg', 9, 98, '2024-10-01 18:40:33', 1),
(131, 22, 57, '189.jpg', 9, 98, '2024-10-01 18:40:45', 1),
(132, 22, 58, '190.jpg', 9, 98, '2024-10-01 18:41:01', 1),
(133, 22, 59, '191.jpg', 9, 98, '2024-10-01 18:41:11', 1),
(134, 22, 60, '192.jpg', 9, 98, '2024-10-01 18:41:21', 1),
(135, 486, 61, 'c.jpg', 9, 98, '2024-10-01 19:12:35', 1),
(136, 468, 23, '202410011920290.jpg', 1, 5, '2024-10-01 19:20:29', 1),
(137, 468, 24, '202410011921030.jpg', 1, 5, '2024-10-01 19:21:03', 1),
(138, 1, 2, '20241001201711.png', 8, 47, '2024-10-01 20:17:11', 1),
(139, 1, 9, '202410040930530.png', 2, 13, '2024-10-04 09:30:53', 1),
(140, 468, 3, '20241004133126.jpg', 8, 47, '2024-10-04 13:31:26', 1),
(141, 22, 62, '193.jpg', 9, 98, '2024-10-04 13:44:44', 1),
(142, 22, 63, '194.jpg', 9, 98, '2024-10-04 13:45:02', 1),
(143, 22, 64, '195.jpg', 9, 98, '2024-10-04 13:45:15', 1),
(144, 22, 65, '196.jpg', 9, 98, '2024-10-04 13:45:29', 1),
(145, 22, 66, '197.jpg', 9, 98, '2024-10-04 13:45:48', 1),
(146, 22, 67, '198.jpg', 9, 98, '2024-10-04 13:46:01', 1),
(147, 1, 2, '202410042209540.jpg', 3, 27, '2024-10-04 22:09:54', 1),
(148, 1, 3, '202410042217230.jpg', 3, 28, '2024-10-04 22:17:23', 1),
(149, 1, 2, '20241004223154.jpg', 6, 42, '2024-10-04 22:31:54', 1),
(150, 195, 25, '202410070943180.jpg', 1, 2, '2024-10-07 09:43:18', 1),
(151, 195, 10, '202410070944000.jpg', 2, 13, '2024-10-07 09:44:00', 1),
(152, 195, 4, '202410070944290.jpg', 3, 26, '2024-10-07 09:44:29', 1),
(153, 195, 2, '202410070945020.jpg', 4, 0, '2024-10-07 09:45:02', 1),
(154, 195, 3, '20241007094614.jpg', 6, 42, '2024-10-07 09:46:14', 1),
(155, 195, 4, '20241007094713.jpg', 8, 45, '2024-10-07 09:47:13', 1),
(156, 195, 68, '199.jpg', 9, 49, '2024-10-07 09:47:25', 1),
(157, 1, 5, '20241007184156.jpg', 8, 45, '2024-10-07 18:41:56', 2),
(158, 1, 4, '20241007191830.jpg', 6, 43, '2024-10-07 19:18:30', 1),
(159, 22, 69, '', 9, 98, '2024-10-08 17:39:09', 1),
(160, 22, 70, '', 9, 98, '2024-10-08 17:39:20', 1),
(161, 22, 71, '', 9, 98, '2024-10-08 17:39:30', 1),
(162, 22, 72, '', 9, 98, '2024-10-08 17:39:41', 1),
(163, 22, 73, '', 9, 98, '2024-10-08 18:24:30', 1),
(164, 4, 74, '', 9, 49, '2024-10-08 18:29:54', 1),
(165, 4, 75, '', 9, 51, '2024-10-08 18:41:23', 1),
(166, 6, 76, 'i17.jpeg', 9, 49, '2024-10-08 18:58:36', 1),
(167, 4, 77, '', 9, 49, '2024-10-08 19:09:15', 1),
(168, 4, 78, 'A.jpg', 9, 49, '2024-10-08 19:10:11', 1),
(169, 4, 79, '', 9, 51, '2024-10-08 19:16:46', 1),
(170, 1, 6, '20241008191742.png', 8, 97, '2024-10-08 19:17:42', 1),
(171, 4, 80, '', 9, 51, '2024-10-08 19:25:43', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tb_otp_verification`
--

CREATE TABLE `tb_otp_verification` (
  `id` int NOT NULL,
  `country_code` varchar(10) NOT NULL,
  `phone_number` varchar(20) NOT NULL,
  `otp` varchar(10) NOT NULL,
  `created_time` datetime NOT NULL,
  `status` tinyint NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_otp_verification`
--

INSERT INTO `tb_otp_verification` (`id`, `country_code`, `phone_number`, `otp`, `created_time`, `status`) VALUES
(1, '+91', '9701937744', '0342', '2024-07-30 03:42:13', 1),
(2, '+91', '9390198998', '2581', '2024-07-31 10:10:40', 1),
(3, '+91', '9963307946', '8838', '2024-07-31 11:38:20', 1),
(4, '+91', '9963307946', '4933', '2024-07-31 11:39:17', 1),
(5, '+91', '9390198998', '8937', '2024-07-31 12:06:01', 1),
(6, '+91', '9390198998', '1918', '2024-07-31 12:24:32', 1),
(7, '+91', '9390198998', '3355', '2024-07-31 12:25:09', 1),
(8, '+91', '9963307946', '6649', '2024-07-31 12:29:00', 1),
(9, '+91', '8074073264', '8919', '2024-07-31 12:29:12', 1),
(10, '+91', '9390198998', '1786', '2024-07-31 13:18:28', 1),
(11, '+91', '9390198998', '4879', '2024-07-31 15:53:08', 1),
(12, '+91', '9390198998', '6812', '2024-07-31 15:53:45', 1),
(13, '+91', '9390198998', '3845', '2024-07-31 16:14:47', 1),
(14, '+91', '9390198998', '6685', '2024-07-31 17:36:49', 1),
(15, '+91', '9963307946', '6549', '2024-07-31 17:39:54', 1),
(16, '+91', '9963007946', '3789', '2024-07-31 17:41:25', 1),
(17, '+91', '9963307946', '6569', '2024-07-31 17:41:34', 1),
(18, '+91', '9390198998', '4287', '2024-07-31 17:44:20', 1),
(19, '+91', '8309696849', '3666', '2024-07-31 17:47:36', 1),
(20, '+91', '9390198998', '2162', '2024-07-31 17:55:41', 1),
(21, '+91', '7330700230', '5373', '2024-08-01 21:18:54', 1),
(22, '+91', '9390198998', '5429', '2024-08-02 09:14:04', 1),
(23, '+91', '9390198998', '9733', '2024-08-02 19:08:32', 1),
(24, '+91', '9390198998', '5473', '2024-08-02 19:48:34', 1),
(25, '+91', '9390198998', '1137', '2024-08-02 19:52:27', 1),
(26, '+91', '9701937744', '0342', '2024-08-02 22:57:27', 1),
(27, '+91', '9182989230', '4255', '2024-08-03 07:56:58', 1),
(28, '+44', '7770103904', '1387', '2024-08-03 13:59:20', 1),
(29, '+91', '8074602192', '1498', '2024-08-06 10:25:50', 1),
(30, '+91', '8074602192', '7134', '2024-08-06 10:31:10', 1),
(31, '+91', '8074602192', '2162', '2024-08-06 11:30:11', 1),
(32, '+91', '8074602192', '4593', '2024-08-06 12:08:23', 1),
(33, '+91', '8074602192', '2875', '2024-08-06 12:55:38', 1),
(34, '+91', '8074602192', '5786', '2024-08-06 12:57:36', 1),
(35, '+91', '8074602192', '5959', '2024-08-06 13:00:48', 1),
(36, '+91', '8074682192', '5263', '2024-08-06 13:10:52', 1),
(37, '+91', '8074682192', '6942', '2024-08-06 13:11:15', 1),
(38, '+91', '9390198998', '4683', '2024-08-06 13:12:11', 1),
(39, '+91', '9390198998', '1874', '2024-08-06 14:01:47', 1),
(40, '+91', '9390198998', '9377', '2024-08-06 14:06:05', 1),
(41, '+91', '9390198998', '6546', '2024-08-06 14:11:35', 1),
(42, '+91', '9390198998', '9237', '2024-08-06 14:12:42', 1),
(43, '+91', '9390198998', '4575', '2024-08-06 14:14:15', 1),
(44, '+91', '8074602192', '3949', '2024-08-06 14:21:56', 1),
(45, '+91', '8074602192', '7883', '2024-08-06 14:45:14', 1),
(46, '+91', '8074602192', '3573', '2024-08-07 11:46:05', 1),
(47, '+91', '8074602192', '7347', '2024-08-07 13:18:21', 1),
(48, '+91', '8074602192', '5241', '2024-08-07 13:20:38', 1),
(49, '+91', '9390198998', '5756', '2024-08-07 13:27:52', 1),
(50, '+91', '8074602192', '6589', '2024-08-07 13:28:09', 1),
(51, '+91', '8074602192', '6566', '2024-08-07 13:34:04', 1),
(52, '+91', '8074602192', '9138', '2024-08-07 13:52:15', 1),
(53, '+91', '7038166186', '8546', '2024-08-07 23:41:51', 1),
(54, '+91', '8074602192', '9775', '2024-08-08 10:19:29', 1),
(55, '+91', '8074602192', '6916', '2024-08-08 10:50:31', 1),
(56, '+91', '8074602192', '1667', '2024-08-08 10:51:53', 1),
(57, '+91', '8074602192', '6573', '2024-08-08 11:02:57', 1),
(58, '+91', '8074602192', '1355', '2024-08-08 11:07:34', 1),
(59, '+91', '8074602192', '6847', '2024-08-08 11:17:51', 1),
(60, '+91', '8074602192', '2167', '2024-08-08 11:19:42', 1),
(61, '+91', '8074602192', '4655', '2024-08-08 11:24:58', 1),
(62, '+91', '8074602192', '5746', '2024-08-08 11:32:24', 1),
(63, '+91', '8074602192', '3455', '2024-08-08 11:51:43', 1),
(64, '+91', '8074602192', '2994', '2024-08-08 12:07:33', 1),
(65, '+91', '8074602192', '1771', '2024-08-08 12:19:39', 1),
(66, '+91', '8074602192', '5565', '2024-08-08 12:20:59', 1),
(67, '+91', '9390198998', '5353', '2024-08-08 12:33:00', 1),
(68, '+91', '9390198998', '8543', '2024-08-08 12:39:24', 1),
(69, '+91', '9390198998', '6414', '2024-08-08 12:41:27', 1),
(70, '+91', '8074602192', '6448', '2024-08-08 12:49:47', 1),
(71, '+91', '8074602192', '1921', '2024-08-08 12:52:31', 1),
(72, '+91', '8074602192', '6495', '2024-08-08 12:54:49', 1),
(73, '+91', '8074602192', '5222', '2024-08-08 12:56:00', 1),
(74, '+91', '8074602192', '6249', '2024-08-08 13:06:32', 1),
(75, '+91', '8074602192', '2827', '2024-08-08 13:09:28', 1),
(76, '+91', '8074602192', '1591', '2024-08-08 13:12:47', 1),
(77, '+91', '8074602192', '3872', '2024-08-08 13:17:08', 1),
(78, '+91', '8074602192', '2486', '2024-08-08 13:19:30', 1),
(79, '+91', '8074602192', '2911', '2024-08-08 13:23:03', 1),
(80, '+91', '8074602195', '4764', '2024-08-08 13:24:14', 1),
(81, '+91', '8074602192', '6293', '2024-08-08 13:24:20', 1),
(82, '+91', '8074602192', '6421', '2024-08-08 13:30:43', 1),
(83, '+91', '8074602192', '6147', '2024-08-08 13:32:01', 1),
(84, '+91', '8074602192', '2283', '2024-08-08 13:35:27', 1),
(85, '+91', '8074602192', '2743', '2024-08-08 13:37:36', 1),
(86, '+91', '8074602192', '9492', '2024-08-08 13:39:22', 1),
(87, '+91', '8074602192', '1383', '2024-08-08 13:40:47', 1),
(88, '+91', '8074602192', '2896', '2024-08-08 13:45:51', 1),
(89, '+91', '9390198998', '8387', '2024-08-08 13:54:18', 1),
(90, '+91', '9390198998', '4237', '2024-08-08 13:56:52', 1),
(91, '+91', '9390198998', '5859', '2024-08-08 15:14:24', 1),
(92, '+91', '9959885159', '6288', '2024-08-08 18:02:01', 1),
(93, '+91', '9390198998', '7579', '2024-08-08 18:40:33', 1),
(94, '+91', '9959885159', '5514', '2024-08-10 01:13:48', 1),
(95, '+91', '9390198998', '3984', '2024-08-10 08:14:58', 1),
(96, '+91', '9390198998', '8761', '2024-08-10 08:31:23', 1),
(97, '+91', '9963307946', '8722', '2024-08-10 22:15:56', 1),
(98, '+91', '9390198998', '7635', '2024-08-12 10:06:37', 1),
(99, '+91', '9390198998', '6159', '2024-08-12 10:07:35', 1),
(100, '+91', '8074602192', '6533', '2024-08-12 10:20:58', 1),
(101, '+91', '8074602192', '4866', '2024-08-12 10:21:59', 1),
(102, '+91', '8074602192', '8869', '2024-08-12 10:22:31', 1),
(103, '+91', '9390198998', '1566', '2024-08-12 10:23:10', 1),
(104, '+91', '8074602192', '1969', '2024-08-12 10:25:04', 1),
(105, '+91', '8074602192', '9633', '2024-08-12 10:28:01', 1),
(106, '+91', '8074602192', '2314', '2024-08-12 10:38:51', 1),
(107, '+91', '8074602192', '8695', '2024-08-12 11:04:13', 1),
(108, '+91', '9701937744', '0342', '2024-08-12 12:04:57', 1),
(109, '+91', '9701937744', '0342', '2024-08-12 12:06:02', 1),
(110, '+91', '9390198998', '7268', '2024-08-12 18:05:17', 1),
(111, '+91', '9309019899', '9843', '2024-08-12 19:35:24', 1),
(112, '+91', '9390198998', '5833', '2024-08-12 19:35:38', 1),
(113, '+91', '8074602192', '6257', '2024-08-12 19:43:23', 1),
(114, '+91', '8074602192', '5977', '2024-08-12 19:43:57', 1),
(115, '+91', '9390198998', '8736', '2024-08-12 19:46:06', 1),
(116, '+91', '9390198998', '2761', '2024-08-13 09:25:13', 1),
(117, '+91', '9390198998', '9533', '2024-08-13 10:33:55', 1),
(118, '+91', '9390198998', '4647', '2024-08-13 11:41:04', 1),
(119, '+91', '8074602192', '9857', '2024-08-13 11:57:13', 1),
(120, '+91', '8074602192', '6595', '2024-08-13 17:05:10', 1),
(121, '+91', '8074602192', '4551', '2024-08-13 18:25:53', 1),
(122, '+91', '8074602192', '6483', '2024-08-13 18:45:17', 1),
(123, '+91', '8074602192', '7355', '2024-08-13 18:57:55', 1),
(124, '+91', '8074602192', '2746', '2024-08-13 19:24:47', 1),
(125, '+91', '8074602192', '2934', '2024-08-13 19:28:01', 1),
(126, '+91', '8074602192', '7368', '2024-08-13 19:29:59', 1),
(127, '+91', '8074602192', '6686', '2024-08-13 19:37:08', 1),
(128, '+91', '8074602192', '9215', '2024-08-13 19:38:55', 1),
(129, '+91', '8074602192', '9453', '2024-08-13 19:41:43', 1),
(130, '+91', '8074602192', '2954', '2024-08-13 19:51:16', 1),
(131, '+91', '8074602192', '1555', '2024-08-13 19:53:30', 1),
(132, '+91', '8074602192', '3483', '2024-08-13 19:56:03', 1),
(133, '+91', '9390198998', '4695', '2024-08-13 20:10:40', 1),
(134, '+91', '9390198998', '3691', '2024-08-13 21:37:19', 1),
(135, '+91', '8074602192', '2319', '2024-08-14 09:34:39', 1),
(136, '+91', '8074602192', '8966', '2024-08-14 09:36:21', 1),
(137, '+91', '8074602192', '3711', '2024-08-14 09:37:45', 1),
(138, '+91', '9390198998', '6195', '2024-08-14 09:38:50', 1),
(139, '+91', '8074602192', '7412', '2024-08-14 09:41:39', 1),
(140, '+91', '8074602192', '1784', '2024-08-14 09:47:54', 1),
(141, '+91', '8074602192', '1561', '2024-08-14 10:07:27', 1),
(142, '+91', '8074602192', '6533', '2024-08-14 10:09:56', 1),
(143, '+91', '9390198998', '3911', '2024-08-14 11:03:54', 1),
(144, '+91', '8074602192', '6292', '2024-08-14 11:57:13', 1),
(145, '+91', '9390198998', '6373', '2024-08-14 13:48:31', 1),
(146, '+91', '8074602192', '2165', '2024-08-14 18:34:25', 1),
(147, '+91', '8074602192', '5425', '2024-08-14 18:35:48', 1),
(148, '+91', '9701937744', '0342', '2024-08-15 03:07:30', 1),
(149, '+91', '9701937744', '0342', '2024-08-15 03:07:35', 1),
(150, '+91', '9701937744', '0342', '2024-08-15 03:07:36', 1),
(151, '+91', '9701937744', '0342', '2024-08-15 03:07:42', 1),
(152, '+91', '9390198998', '2479', '2024-08-16 14:51:00', 1),
(153, '+91', '9701937744', '0342', '2024-08-18 16:53:20', 1),
(154, '+91', '9701937744', '0342', '2024-08-18 16:53:27', 1),
(155, '+91', '9701937744', '0342', '2024-08-18 17:32:32', 1),
(156, '+91', '8319017725', '5162', '2024-08-19 20:51:53', 1),
(157, '+91', '6300360719', '4931', '2024-08-21 18:16:24', 1),
(158, '+91', '9553281658', '5863', '2024-08-22 08:38:35', 1),
(159, '+91', '9553281658', '1444', '2024-08-22 12:39:46', 1),
(160, '+91', '9553281658', '9692', '2024-08-22 12:41:00', 1),
(161, '+91', '9553281658', '1979', '2024-08-22 16:21:03', 1),
(162, '+91', '9390198998', '4137', '2024-08-22 17:17:47', 1),
(163, '+91', '9390198998', '3268', '2024-08-23 09:26:24', 1),
(164, '+91', '9553281658', '8862', '2024-08-23 10:42:38', 1),
(165, '+91', '9390198998', '8124', '2024-08-23 13:47:34', 1),
(166, '+91', '9390198998', '9218', '2024-08-23 17:46:45', 1),
(167, '+91', '7095101397', '9887', '2024-08-24 20:59:01', 1),
(168, '+91', '7013901787', '7923', '2024-08-24 21:20:24', 1),
(169, '+91', '9000847357', '5961', '2024-08-25 03:26:39', 1),
(170, '+91', '9603349949', '5114', '2024-08-25 16:38:38', 1),
(171, '+91', '7981096923', '4124', '2024-08-26 11:34:43', 1),
(172, '+91', '9704842396', '6293', '2024-08-26 11:36:26', 1),
(173, '+91', '9704842396', '5973', '2024-08-26 11:36:52', 1),
(174, '+91', '9704842396', '6785', '2024-08-26 11:37:18', 1),
(175, '+91', '9704842396', '8218', '2024-08-26 11:39:32', 1),
(176, '+91', '7995821725', '8213', '2024-08-26 11:51:26', 1),
(177, '+91', '9704842396', '3277', '2024-08-26 11:54:58', 1),
(178, '+91', '9959701219', '4487', '2024-08-26 13:22:30', 1),
(179, '+91', '9959701219', '9885', '2024-08-26 13:22:40', 1),
(180, '+91', '9380097058', '7357', '2024-08-26 14:31:47', 1),
(181, '+91', '8897803183', '5324', '2024-08-26 17:07:43', 1),
(182, '+91', '7661937832', '3379', '2024-08-26 17:46:42', 1),
(183, '+91', '8297797955', '2118', '2024-08-26 18:18:38', 1),
(184, '+91', '7330700230', '4264', '2024-08-26 23:14:54', 1),
(185, '+91', '7995024890', '2949', '2024-08-27 08:06:23', 1),
(186, '+91', '9490978369', '8967', '2024-08-27 08:45:05', 1),
(187, '+91', '9347661358', '9747', '2024-08-27 09:50:00', 1),
(188, '+91', '9553281658', '7236', '2024-08-27 11:56:45', 1),
(189, '+91', '9704842396', '3369', '2024-08-27 13:02:14', 1),
(190, '+91', '9704842396', '6985', '2024-08-27 13:02:45', 1),
(191, '+91', '9390198998', '9637', '2024-08-27 14:19:52', 1),
(192, '+91', '9390198998', '2482', '2024-08-27 14:32:17', 1),
(193, '+91', '9573475609', '1859', '2024-08-27 17:46:28', 1),
(194, '+91', '9346129558', '3289', '2024-08-27 17:47:20', 1),
(195, '+91', '9964543599', '5325', '2024-08-27 17:51:32', 1),
(196, '+91', '9840679740', '3891', '2024-08-27 18:09:20', 1),
(197, '+91', '9666936150', '9259', '2024-08-27 18:18:00', 1),
(198, '+91', '9704556252', '8219', '2024-08-27 18:28:43', 1),
(199, '+91', '6303557107', '1449', '2024-08-27 18:50:56', 1),
(200, '+91', '7815983262', '4344', '2024-08-27 19:07:43', 1),
(201, '+91', '7032973440', '6178', '2024-08-27 19:18:54', 1),
(202, '+91', '9908698177', '8283', '2024-08-27 19:29:57', 1),
(203, '+91', '8088609070', '7722', '2024-08-27 21:41:16', 1),
(204, '+91', '8088609070', '8245', '2024-08-27 21:43:41', 1),
(205, '+91', '6301158750', '4996', '2024-08-27 22:17:28', 1),
(206, '+91', '8904993301', '4968', '2024-08-27 22:43:18', 1),
(207, '+91', '9666232960', '5872', '2024-08-27 23:43:15', 1),
(208, '+91', '9175693346', '2583', '2024-08-28 02:15:04', 1),
(209, '+91', '7569334608', '8639', '2024-08-28 02:15:23', 1),
(210, '+91', '9392096770', '6168', '2024-08-28 03:42:29', 1),
(211, '+91', '9390198998', '9458', '2024-08-28 10:34:01', 1),
(212, '+91', '8778824687', '1911', '2024-08-28 10:47:50', 1),
(213, '+91', '8639887962', '4965', '2024-08-28 10:47:58', 1),
(214, '+91', '9398670193', '7257', '2024-08-28 11:35:30', 1),
(215, '+91', '7569836472', '4139', '2024-08-28 11:37:29', 1),
(216, '+91', '9190103203', '7574', '2024-08-28 12:10:56', 1),
(217, '+91', '9190103203', '9853', '2024-08-28 12:11:48', 1),
(218, '+91', '9190103203', '4495', '2024-08-28 12:13:49', 1),
(219, '+91', '9190103203', '4137', '2024-08-28 12:15:02', 1),
(220, '+91', '9190103203', '6657', '2024-08-28 12:20:23', 1),
(221, '+91', '9180741595', '3686', '2024-08-28 12:28:33', 1),
(222, '+91', '9180741595', '7795', '2024-08-28 12:29:16', 1),
(223, '+91', '9180741595', '2844', '2024-08-28 13:16:42', 1),
(224, '+91', '9010320307', '1846', '2024-08-28 13:17:35', 1),
(225, '+91', '9163009973', '7765', '2024-08-28 14:07:29', 1),
(226, '+91', '6300997397', '5722', '2024-08-28 14:08:42', 1),
(227, '+91', '9179817622', '1339', '2024-08-28 14:52:31', 1),
(228, '+91', '9179817622', '3164', '2024-08-28 14:52:54', 1),
(229, '+91', '7981762218', '6862', '2024-08-28 14:53:49', 1),
(230, '+91', '9100701257', '8634', '2024-08-28 15:57:50', 1),
(231, '+91', '7013222732', '2745', '2024-08-28 16:06:42', 1),
(232, '+91', '7207252092', '6453', '2024-08-28 16:15:36', 1),
(233, '+91', '8374211618', '1322', '2024-08-28 16:27:12', 1),
(234, '+91', '9380283413', '8925', '2024-08-28 17:18:58', 1),
(235, '+91', '9059544914', '7754', '2024-08-28 17:25:13', 1),
(236, '+91', '9059544914', '2425', '2024-08-28 17:25:15', 1),
(237, '+91', '9059544914', '7893', '2024-08-28 17:25:41', 1),
(238, '+91', '6304103500', '6733', '2024-08-28 17:25:41', 1),
(239, '+91', '9676219243', '6897', '2024-08-28 17:27:57', 1),
(240, '+91', '6305474050', '3159', '2024-08-28 17:39:57', 1),
(241, '+91', '9441614773', '8815', '2024-08-28 17:49:16', 1),
(242, '+91', '9441614773', '4252', '2024-08-28 17:50:57', 1),
(243, '+91', '9581212543', '3644', '2024-08-28 18:03:05', 1),
(244, '+91', '9581212543', '8775', '2024-08-28 18:04:10', 1),
(245, '+91', '9390567084', '2473', '2024-08-28 18:24:18', 1),
(246, '+91', '9059544914', '5447', '2024-08-28 18:30:41', 1),
(247, '+91', '7780546977', '1997', '2024-08-28 18:31:24', 1),
(248, '+91', '8247242487', '2865', '2024-08-28 18:34:44', 1),
(249, '+91', '9492554019', '9373', '2024-08-28 18:40:44', 1),
(250, '+91', '8919980451', '8232', '2024-08-28 18:53:39', 1),
(251, '+91', '8919980451', '4462', '2024-08-28 18:56:20', 1),
(252, '+91', '8919980451', '3528', '2024-08-28 18:57:39', 1),
(253, '+91', '8919980451', '5491', '2024-08-28 18:58:34', 1),
(254, '+91', '8919980451', '4712', '2024-08-28 18:59:13', 1),
(255, '+91', '8919980451', '2231', '2024-08-28 19:00:37', 1),
(256, '+91', '9701937744', '0342', '2024-08-28 19:29:37', 1),
(257, '+91', '9701937744', '0342', '2024-08-28 19:30:46', 1),
(258, '+91', '9701937744', '0342', '2024-08-28 19:31:51', 1),
(259, '+91', '9701937744', '0342', '2024-08-28 19:32:57', 1),
(260, '+91', '9701937744', '0342', '2024-08-28 23:26:23', 1),
(261, '+91', '9192939404', '4821', '2024-08-29 08:42:10', 1),
(262, '+91', '9192939404', '2479', '2024-08-29 08:42:44', 1),
(263, '+91', '9293940432', '5883', '2024-08-29 08:43:23', 1),
(264, '+91', '8074602192', '5825', '2024-08-29 10:58:12', 1),
(265, '+91', '8074602192', '5568', '2024-08-29 11:02:28', 1),
(266, '+91', '8074602192', '5753', '2024-08-29 11:11:05', 1),
(267, '+91', '8919980451', '5436', '2024-08-29 12:21:01', 1),
(268, '+91', '8919980451', '9361', '2024-08-29 12:21:26', 1),
(269, '+91', '9148612452', '2689', '2024-08-29 13:55:25', 1),
(270, '+91', '9346635021', '8936', '2024-08-29 14:03:17', 1),
(271, '+91', '6303950004', '4859', '2024-08-29 14:11:30', 1),
(272, '+91', '9581982628', '2969', '2024-08-29 14:12:04', 1),
(273, '+91', '6309870756', '6785', '2024-08-29 14:13:16', 1),
(274, '+91', '6301873731', '8966', '2024-08-29 14:14:28', 1),
(275, '+91', '9191776901', '9957', '2024-08-29 14:15:18', 1),
(276, '+91', '9652250561', '1168', '2024-08-29 14:18:33', 1),
(277, '+91', '8296349693', '5995', '2024-08-29 14:21:58', 1),
(278, '+91', '9163005795', '7599', '2024-08-29 14:25:34', 1),
(279, '+91', '9163005795', '5845', '2024-08-29 14:26:11', 1),
(280, '+91', '9191776901', '2499', '2024-08-29 14:38:58', 1),
(281, '+91', '9191776901', '5518', '2024-08-29 14:45:38', 1),
(282, '+91', '9191776901', '6746', '2024-08-29 14:52:50', 1),
(283, '+91', '9177690142', '4845', '2024-08-29 14:55:48', 1),
(284, '+91', '9177690142', '4145', '2024-08-29 14:56:06', 1),
(285, '+91', '9652124215', '8722', '2024-08-29 15:01:20', 1),
(286, '+91', '7338059839', '8596', '2024-08-29 15:02:16', 1),
(287, '+91', '9652250561', '8578', '2024-08-29 15:04:32', 1),
(288, '+91', '9193988344', '4914', '2024-08-29 15:13:45', 1),
(289, '+91', '9193988344', '6277', '2024-08-29 15:14:24', 1),
(290, '+91', '9193988344', '1671', '2024-08-29 15:14:45', 1),
(291, '+91', '9193988344', '9747', '2024-08-29 15:16:14', 1),
(292, '+91', '9494667748', '1714', '2024-08-29 15:17:12', 1),
(293, '+91', '7204938172', '6652', '2024-08-29 15:47:28', 1),
(294, '+91', '9341455776', '9983', '2024-08-29 15:49:12', 1),
(295, '+91', '7780267041', '9866', '2024-08-29 15:52:23', 1),
(296, '+91', '8309689719', '4574', '2024-08-29 16:01:26', 1),
(297, '+91', '9538096760', '9121', '2024-08-29 16:09:41', 1),
(298, '+91', '6301511625', '1242', '2024-08-29 16:11:29', 1),
(299, '+91', '7483839453', '2681', '2024-08-29 16:36:54', 1),
(300, '+91', '7330711045', '1364', '2024-08-29 17:06:48', 1),
(301, '+91', '9900769653', '5379', '2024-08-29 17:14:33', 1),
(302, '+91', '9640997573', '3422', '2024-08-29 17:20:49', 1),
(303, '+91', '6302368400', '4817', '2024-08-29 17:21:16', 1),
(304, '+91', '9640997573', '9117', '2024-08-29 17:21:35', 1),
(305, '+91', '9640997513', '4884', '2024-08-29 17:22:37', 1),
(306, '+91', '9640997513', '8493', '2024-08-29 17:22:40', 1),
(307, '+91', '8179466975', '4691', '2024-08-29 17:26:29', 1),
(308, '+91', '8179466975', '4676', '2024-08-29 17:27:09', 1),
(309, '+91', '8179466975', '9292', '2024-08-29 17:27:55', 1),
(310, '+91', '8179466975', '8963', '2024-08-29 17:28:51', 1),
(311, '+91', '9989215308', '6878', '2024-08-29 17:29:11', 1),
(312, '+91', '7337426173', '8921', '2024-08-29 17:55:10', 1),
(313, '+91', '7019291181', '7558', '2024-08-29 18:00:51', 1),
(314, '+91', '9183093635', '6768', '2024-08-29 18:08:40', 1),
(315, '+91', '8309363523', '8434', '2024-08-29 18:09:05', 1),
(316, '+91', '9193912170', '1112', '2024-08-29 18:55:47', 1),
(317, '+91', '9193912170', '4738', '2024-08-29 18:56:56', 1),
(318, '+91', '9193912170', '9894', '2024-08-29 18:57:16', 1),
(319, '+91', '9193912170', '1343', '2024-08-29 18:57:33', 1),
(320, '+91', '9193912170', '1861', '2024-08-29 18:57:53', 1),
(321, '+91', '9391217041', '2127', '2024-08-29 18:58:03', 1),
(322, '+91', '9063183005', '7488', '2024-08-29 20:26:13', 1),
(323, '+91', '9390958232', '8161', '2024-08-29 20:51:37', 1),
(324, '+91', '7780385057', '7799', '2024-08-30 09:23:18', 1),
(325, '+91', '7676078845', '2697', '2024-08-30 09:28:11', 1),
(326, '+91', '9964286934', '8362', '2024-08-30 09:32:46', 1),
(327, '+91', '7259114794', '1726', '2024-08-30 09:35:43', 1),
(328, '+91', '7259114794', '1274', '2024-08-30 09:37:08', 1),
(329, '+91', '8861271694', '6272', '2024-08-30 09:53:14', 1),
(330, '+91', '8904464013', '4634', '2024-08-30 09:56:29', 1),
(331, '+91', '9902126170', '9421', '2024-08-30 10:01:39', 1),
(332, '+91', '9880513237', '2456', '2024-08-30 10:06:09', 1),
(333, '+91', '9535956170', '9566', '2024-08-30 10:09:23', 1),
(334, '+91', '8688474645', '6596', '2024-08-30 11:14:54', 1),
(335, '+91', '9347990180', '9688', '2024-08-30 11:25:23', 1),
(336, '+91', '8861153024', '6371', '2024-08-30 11:51:13', 1),
(337, '+91', '9701937744', '0342', '2024-08-30 11:58:43', 1),
(338, '+91', '9701937744', '0342', '2024-08-30 11:59:41', 1),
(339, '+91', '9701937744', '0342', '2024-08-30 12:00:49', 1),
(340, '+91', '9701937744', '0342', '2024-08-30 12:01:54', 1),
(341, '+91', '7259114794', '2243', '2024-08-30 12:21:57', 1),
(342, '+91', '7995440533', '1524', '2024-08-30 12:26:57', 1),
(343, '+91', '8688085201', '5521', '2024-08-30 12:44:55', 1),
(344, '+91', '9030134351', '4771', '2024-08-30 12:54:07', 1),
(345, '+91', '6302630515', '8294', '2024-08-30 13:24:19', 1),
(346, '+91', '6363279609', '6292', '2024-08-30 14:46:31', 1),
(347, '+91', '9030438029', '5951', '2024-08-30 14:50:51', 1),
(348, '+91', '8247229469', '6376', '2024-08-30 16:00:27', 1),
(349, '+91', '9553281658', '4672', '2024-08-30 16:49:24', 1),
(350, '+91', '9676998118', '3541', '2024-08-30 17:52:21', 1),
(351, '+91', '9440095694', '2859', '2024-08-30 19:45:15', 1),
(352, '+91', '9347492728', '2665', '2024-08-30 20:08:24', 1),
(353, '+91', '9347492728', '6837', '2024-08-30 20:16:40', 1),
(354, '+91', '9573213866', '1639', '2024-08-31 07:07:21', 1),
(355, '+91', '9705891388', '5391', '2024-08-31 08:30:39', 1),
(356, '+91', '9186889934', '7989', '2024-08-31 18:50:43', 1),
(357, '+91', '8688993415', '4216', '2024-08-31 18:50:58', 1),
(358, '+91', '7416537414', '7591', '2024-09-01 12:03:49', 1),
(359, '+91', '6362791079', '4146', '2024-09-02 10:09:14', 1),
(360, '+91', '9347750769', '1868', '2024-09-02 10:20:07', 1),
(361, '+91', '6302917955', '4119', '2024-09-02 10:21:39', 1),
(362, '+91', '9553281658', '9929', '2024-09-02 11:00:19', 1),
(363, '+91', '9043066650', '7661', '2024-09-02 12:06:45', 1),
(364, '+91', '6303192817', '9637', '2024-09-02 12:06:49', 1),
(365, '+91', '6303192817', '2754', '2024-09-02 12:07:56', 1),
(366, '+91', '6305642706', '5513', '2024-09-02 12:25:24', 1),
(367, '+91', '9193817308', '5887', '2024-09-02 12:32:10', 1),
(368, '+91', '9244124252', '7678', '2024-09-02 12:32:51', 1),
(369, '+91', '6301873731', '8148', '2024-09-02 12:32:56', 1),
(370, '+91', '9244124252', '9543', '2024-09-02 12:33:30', 1),
(371, '+91', '6303192817', '9514', '2024-09-02 12:53:41', 1),
(372, '+91', '9170139993', '6449', '2024-09-02 13:04:00', 1),
(373, '+91', '7013999342', '3946', '2024-09-02 13:04:19', 1),
(374, '+91', '9908948252', '3293', '2024-09-02 13:58:17', 1),
(375, '+91', '8121357824', '5917', '2024-09-02 16:39:07', 1),
(376, '+91', '9163035179', '3134', '2024-09-02 17:14:47', 1),
(377, '+91', '9163035179', '4533', '2024-09-02 17:15:13', 1),
(378, '+91', '6303517946', '8556', '2024-09-02 17:15:31', 1),
(379, '+91', '9701937744', '0342', '2024-09-02 17:54:23', 1),
(380, '+91', '9701937744', '0342', '2024-09-02 18:08:00', 1),
(381, '+91', '9701937744', '0342', '2024-09-02 18:08:47', 1),
(382, '+91', '9701937744', '0342', '2024-09-02 18:09:52', 1),
(383, '+91', '9701937744', '0342', '2024-09-02 18:10:59', 1),
(384, '+91', '8688802119', '9648', '2024-09-02 18:13:32', 1),
(385, '+91', '7674837609', '6198', '2024-09-02 18:58:53', 1),
(386, '+91', '8309363523', '6255', '2024-09-02 20:12:22', 1),
(387, '+91', '9619164058', '4911', '2024-09-03 00:44:21', 1),
(388, '+91', '9390198998', '1967', '2024-09-03 09:26:36', 1),
(389, '+91', '8074602192', '4617', '2024-09-03 09:30:37', 1),
(390, '+91', '8074602192', '8733', '2024-09-03 09:45:29', 1),
(391, '+91', '8310979976', '9429', '2024-09-03 11:15:12', 1),
(392, '+91', '9113007128', '7465', '2024-09-03 11:20:21', 1),
(393, '+91', '9113007128', '9197', '2024-09-03 11:20:57', 1),
(394, '+91', '9972670752', '7181', '2024-09-03 12:22:07', 1),
(395, '+91', '7893749895', '9834', '2024-09-03 13:58:48', 1),
(396, '+91', '9701937744', '0342', '2024-09-03 14:31:26', 1),
(397, '+91', '9701937744', '0342', '2024-09-03 14:32:52', 1),
(398, '+91', '9701937744', '0342', '2024-09-03 14:34:00', 1),
(399, '+91', '8074602192', '2559', '2024-09-03 18:01:50', 1),
(400, '+91', '8106341852', '1434', '2024-09-03 18:11:06', 1),
(401, '+91', '8074602192', '8518', '2024-09-03 18:22:13', 1),
(402, '+91', '9390198998', '3821', '2024-09-03 18:24:15', 1),
(403, '+91', '9390198998', '9963', '2024-09-03 18:27:32', 1),
(404, '+91', '9390198998', '5343', '2024-09-03 18:29:24', 1),
(405, '+91', '9701937744', '0342', '2024-09-03 18:42:30', 1),
(406, '+91', '9701937744', '0342', '2024-09-03 18:43:39', 1),
(407, '+91', '9701937744', '0342', '2024-09-03 18:44:45', 1),
(408, '+91', '9701937744', '0342', '2024-09-03 18:45:51', 1),
(409, '+91', '9032777901', '8887', '2024-09-03 18:59:47', 1),
(410, '+91', '9832299751', '5618', '2024-09-04 01:45:11', 1),
(411, '+91', '9989856862', '5821', '2024-09-04 12:21:30', 1),
(412, '+91', '6300793412', '2379', '2024-09-04 12:45:37', 1),
(413, '+91', '9000655650', '8399', '2024-09-04 12:52:11', 1),
(414, '+91', '8555869489', '2352', '2024-09-04 13:23:10', 1),
(415, '+91', '7396039243', '4937', '2024-09-04 13:42:00', 1),
(416, '+91', '9121732782', '8274', '2024-09-04 14:04:32', 1),
(417, '+91', '9390206228', '9277', '2024-09-04 16:56:01', 1),
(418, '+91', '9700686299', '9954', '2024-09-04 20:15:36', 1),
(419, '+91', '9700685299', '6174', '2024-09-04 20:16:35', 1),
(420, '+91', '8074212621', '7928', '2024-09-04 20:19:06', 1),
(421, '+91', '9346299377', '9992', '2024-09-05 08:14:02', 1),
(422, '+91', '6303478560', '5793', '2024-09-05 09:33:17', 1),
(423, '+91', '9390198998', '1489', '2024-09-05 12:09:15', 1),
(424, '+91', '9390198998', '5923', '2024-09-05 12:10:03', 1),
(425, '+91', '9390198998', '1616', '2024-09-05 12:10:20', 1),
(426, '+91', '9163055994', '2764', '2024-09-05 12:41:26', 1),
(427, '+91', '9163055994', '7259', '2024-09-05 12:41:46', 1),
(428, '+91', '9163055994', '5399', '2024-09-05 12:42:13', 1),
(429, '+91', '6305599409', '7288', '2024-09-05 12:42:43', 1),
(430, '+91', '9618256308', '9538', '2024-09-05 13:27:44', 1),
(431, '+91', '9390198998', '2194', '2024-09-05 15:06:52', 1),
(432, '+91', '8074602192', '2637', '2024-09-05 15:07:59', 1),
(433, '+91', '8074602192', '4339', '2024-09-05 15:09:19', 1),
(434, '+91', '9390198998', '1428', '2024-09-05 15:09:24', 1),
(435, '+91', '7093342210', '2554', '2024-09-05 15:13:47', 1),
(436, '+91', '9121013389', '2288', '2024-09-05 15:25:52', 1),
(437, '+91', '9121967949', '3183', '2024-09-05 15:26:05', 1),
(438, '+91', '6309138642', '5124', '2024-09-06 09:35:42', 1),
(439, '+91', '9014443350', '4244', '2024-09-06 13:05:00', 1),
(440, '+91', '9390198998', '7186', '2024-09-06 14:15:15', 1),
(441, '+91', '8074602192', '5939', '2024-09-06 14:15:25', 1),
(442, '+91', '9390198998', '1321', '2024-09-06 14:53:35', 1),
(443, '+91', '9390198998', '5936', '2024-09-06 15:07:15', 1),
(444, '+91', '6360562406', '4481', '2024-09-08 19:23:57', 1),
(445, '+91', '9189780474', '2821', '2024-09-09 10:44:55', 1),
(446, '+91', '9189780474', '8838', '2024-09-09 10:45:44', 1),
(447, '+91', '8978047486', '1117', '2024-09-09 10:46:18', 1),
(448, '+91', '8247382198', '8491', '2024-09-09 11:01:32', 1),
(449, '+91', '7330696624', '8396', '2024-09-09 11:23:45', 1),
(450, '+91', '9182352218', '5859', '2024-09-09 11:40:18', 1),
(451, '+91', '7013216911', '7178', '2024-09-09 11:54:51', 1),
(452, '+91', '8919049523', '6957', '2024-09-09 12:08:31', 1),
(453, '+91', '7569522679', '3913', '2024-09-09 12:20:11', 1),
(454, '+91', '7569109941', '6746', '2024-09-09 12:45:31', 1),
(455, '+91', '8096135714', '3917', '2024-09-09 13:11:36', 1),
(456, '+91', '7386724157', '7997', '2024-09-09 13:21:28', 1),
(457, '+91', '7795814269', '5227', '2024-09-09 13:35:24', 1),
(458, '+91', '8019668952', '1989', '2024-09-09 13:48:12', 1),
(459, '+91', '9390886843', '8753', '2024-09-09 14:13:34', 1),
(460, '+91', '9010450680', '4865', '2024-09-09 14:28:03', 1),
(461, '+91', '6309089170', '9637', '2024-09-09 14:31:37', 1),
(462, '+91', '9381029155', '3175', '2024-09-09 15:43:44', 1),
(463, '+91', '8464062016', '5717', '2024-09-09 18:39:03', 1),
(464, '+91', '9032854189', '6775', '2024-09-09 18:45:17', 1),
(465, '+91', '9390415835', '7861', '2024-09-09 18:52:06', 1),
(466, '+91', '9390415835', '4647', '2024-09-09 18:53:03', 1),
(467, '+91', '6281026095', '6941', '2024-09-09 19:08:26', 1),
(468, '+91', '6281026095', '5631', '2024-09-09 19:09:14', 1),
(469, '+91', '9398386530', '4823', '2024-09-09 20:15:22', 1),
(470, '+91', '9666321621', '8673', '2024-09-09 21:35:32', 1),
(471, '+91', '7981792719', '9943', '2024-09-09 22:13:22', 1),
(472, '+91', '9618977729', '2757', '2024-09-10 11:51:15', 1),
(473, '+91', '9392675909', '6334', '2024-09-10 12:09:43', 1),
(474, '+91', '9390198998', '7783', '2024-09-10 12:16:06', 1),
(475, '+91', '9704810291', '4716', '2024-09-10 14:36:30', 1),
(476, '+91', '8523015474', '7626', '2024-09-10 15:20:58', 1),
(477, '+234', '7064473419', '9161', '2024-09-10 15:37:38', 1),
(478, '+234', '7064473419', '5244', '2024-09-10 15:38:15', 1),
(479, '+91', '8688630983', '8628', '2024-09-10 17:19:29', 1),
(480, '+91', '9502308909', '3822', '2024-09-10 17:51:43', 1),
(481, '+91', '9550717469', '4655', '2024-09-10 19:28:20', 1),
(482, '+91', '9346433020', '5447', '2024-09-10 21:10:42', 1),
(483, '+91', '9160061650', '1822', '2024-09-10 21:22:18', 1),
(484, '+91', '9704806037', '9763', '2024-09-10 21:23:27', 1),
(485, '+91', '7396476552', '7916', '2024-09-11 05:57:39', 1),
(486, '+91', '9036862828', '8433', '2024-09-11 09:50:18', 1),
(487, '+91', '8885170604', '8158', '2024-09-11 11:31:10', 1),
(488, '+91', '9493266179', '9984', '2024-09-11 15:04:29', 1),
(489, '+91', '9493266179', '1988', '2024-09-11 15:05:36', 1),
(490, '+91', '9492366179', '3653', '2024-09-11 15:06:19', 1),
(491, '+91', '9160061650', '4333', '2024-09-11 18:18:44', 1),
(492, '+91', '9032284044', '7527', '2024-09-11 19:59:43', 1),
(493, '+91', '9163020417', '1142', '2024-09-11 20:24:01', 1),
(494, '+91', '6302041798', '9131', '2024-09-11 20:24:15', 1),
(495, '+91', '9059216483', '2663', '2024-09-11 20:38:45', 1),
(496, '+91', '8309808696', '6387', '2024-09-11 22:50:29', 1),
(497, '+91', '7729867647', '5937', '2024-09-12 10:36:34', 1),
(498, '+91', '9642430364', '1427', '2024-09-12 15:38:32', 1),
(499, '+91', '9553076188', '3982', '2024-09-12 18:32:10', 1),
(500, '+91', '6300606253', '4621', '2024-09-12 18:39:05', 1),
(501, '+91', '9959211642', '3614', '2024-09-12 23:59:09', 1),
(502, '+91', '9390198998', '9567', '2024-09-13 10:08:28', 1),
(503, '+91', '9390198998', '1124', '2024-09-13 10:32:46', 1),
(504, '+91', '8074602192', '7842', '2024-09-13 10:41:31', 1),
(505, '+91', '9701937744', '0342', '2024-09-13 11:36:20', 1),
(506, '+91', '9701937744', '0342', '2024-09-13 11:37:52', 1),
(507, '+91', '6302314240', '1252', '2024-09-13 11:45:22', 1),
(508, '+91', '9949386129', '6388', '2024-09-13 11:55:56', 1),
(509, '+91', '9701937744', '0342', '2024-09-13 12:01:25', 1),
(510, '+91', '9701937744', '0342', '2024-09-13 12:02:46', 1),
(511, '+91', '9701937744', '0342', '2024-09-13 12:27:21', 1),
(512, '+91', '9701937744', '0342', '2024-09-13 12:29:01', 1),
(513, '+91', '7995232033', '2938', '2024-09-13 15:19:19', 1),
(514, '+91', '9390198998', '1782', '2024-09-13 16:49:38', 1),
(515, '+91', '8074602192', '8785', '2024-09-13 17:03:13', 1),
(516, '+91', '8074602192', '5993', '2024-09-13 17:13:44', 1),
(517, '+91', '7036881791', '6331', '2024-09-13 17:51:38', 1),
(518, '+91', '9701937744', '0342', '2024-09-14 00:53:14', 1),
(519, '+91', '9701937744', '0342', '2024-09-14 00:55:07', 1),
(520, '+91', '9701937744', '0342', '2024-09-14 00:57:15', 1),
(521, '+91', '8260058121', '4254', '2024-09-14 10:38:34', 1),
(522, '+91', '6300212610', '2563', '2024-09-14 10:46:34', 1),
(523, '+91', '7382100409', '7787', '2024-09-14 10:51:40', 1),
(524, '+91', '9391818922', '8857', '2024-09-14 11:01:10', 1),
(525, '+91', '7674061759', '2178', '2024-09-15 09:45:02', 1),
(526, '+91', '6301873731', '6798', '2024-09-15 10:32:09', 1),
(527, '+91', '9490737629', '5682', '2024-09-15 10:50:41', 1),
(528, '+91', '9381393516', '7875', '2024-09-15 14:46:44', 1),
(529, '+91', '9036892828', '2878', '2024-09-15 14:52:14', 1),
(530, '+91', '9177896247', '8658', '2024-09-15 14:56:29', 1),
(531, '+91', '7396414649', '1257', '2024-09-15 14:59:30', 1),
(532, '+91', '9959211642', '6174', '2024-09-15 15:01:53', 1),
(533, '+91', '9959211642', '6538', '2024-09-15 15:02:30', 1),
(534, '+91', '9346299061', '9942', '2024-09-15 15:03:42', 1),
(535, '+91', '9390903923', '7916', '2024-09-15 15:03:55', 1),
(536, '+91', '8095770907', '9521', '2024-09-15 15:06:26', 1),
(537, '+91', '9535779681', '6795', '2024-09-15 15:07:48', 1),
(538, '+91', '7207314628', '2796', '2024-09-15 15:08:52', 1),
(539, '+91', '7659807118', '4485', '2024-09-15 15:11:31', 1),
(540, '+91', '9398670193', '6765', '2024-09-15 15:11:34', 1),
(541, '+91', '7044377523', '8173', '2024-09-15 15:12:47', 1),
(542, '+91', '8897013139', '9244', '2024-09-15 15:13:45', 1),
(543, '+91', '9177896247', '4987', '2024-09-15 15:15:35', 1),
(544, '+91', '9380803869', '9978', '2024-09-15 15:16:20', 1),
(545, '+91', '9748534994', '9327', '2024-09-15 15:17:38', 1),
(546, '+91', '9849463215', '6562', '2024-09-15 15:19:05', 1),
(547, '+91', '9903306754', '3618', '2024-09-15 15:19:30', 1),
(548, '+91', '8074521492', '7483', '2024-09-15 15:21:18', 1),
(549, '+91', '9515637634', '4494', '2024-09-15 15:21:50', 1),
(550, '+91', '9618510681', '9216', '2024-09-15 15:23:19', 1),
(551, '+91', '9163707104', '2478', '2024-09-15 15:23:32', 1),
(552, '+91', '9390684427', '4855', '2024-09-15 15:26:09', 1),
(553, '+91', '8961163030', '7478', '2024-09-15 15:26:28', 1),
(554, '+91', '7330921868', '4237', '2024-09-15 15:28:40', 1),
(555, '+91', '9959893622', '4733', '2024-09-15 15:28:51', 1),
(556, '+91', '9831709430', '7476', '2024-09-15 15:31:15', 1),
(557, '+91', '7396345643', '8719', '2024-09-15 15:31:18', 1),
(558, '+91', '9390056352', '6878', '2024-09-15 15:33:42', 1),
(559, '+91', '9163707896', '1566', '2024-09-15 15:33:51', 1),
(560, '+91', '7729904024', '7153', '2024-09-15 15:35:33', 1),
(561, '+91', '7095080330', '9676', '2024-09-15 15:36:13', 1),
(562, '+91', '7032693466', '4958', '2024-09-15 15:38:10', 1),
(563, '+91', '7989158041', '7523', '2024-09-15 15:38:10', 1),
(564, '+91', '8143306664', '5181', '2024-09-15 15:40:02', 1),
(565, '+91', '8522864974', '9795', '2024-09-15 15:40:29', 1),
(566, '+91', '9182226491', '5625', '2024-09-15 15:41:47', 1),
(567, '+91', '7794886889', '3262', '2024-09-15 15:43:13', 1),
(568, '+91', '8123069829', '6428', '2024-09-15 15:43:42', 1),
(569, '+91', '7386639038', '6125', '2024-09-15 15:45:40', 1),
(570, '+91', '9640604647', '3827', '2024-09-15 15:46:00', 1),
(571, '+91', '6303095539', '5779', '2024-09-15 15:47:33', 1),
(572, '+91', '9390882732', '2221', '2024-09-15 15:47:34', 1),
(573, '+91', '9739496996', '5117', '2024-09-15 15:49:26', 1),
(574, '+91', '8919927804', '4735', '2024-09-15 15:49:37', 1),
(575, '+91', '8790231583', '9959', '2024-09-15 15:51:38', 1),
(576, '+91', '9032156006', '7854', '2024-09-15 15:52:08', 1),
(577, '+91', '9848299721', '8453', '2024-09-15 15:53:57', 1),
(578, '+91', '7780214922', '8354', '2024-09-15 15:54:20', 1),
(579, '+91', '7780214922', '4264', '2024-09-15 15:55:04', 1),
(580, '+91', '8688081481', '2717', '2024-09-15 15:55:54', 1),
(581, '+91', '6366799276', '8773', '2024-09-15 15:56:55', 1),
(582, '+91', '7780495361', '4432', '2024-09-15 15:59:00', 1),
(583, '+91', '7780495361', '6461', '2024-09-15 15:59:11', 1),
(584, '+91', '8309583313', '4652', '2024-09-15 15:59:12', 1),
(585, '+91', '7893677876', '7313', '2024-09-15 16:01:08', 1),
(586, '+91', '9182820309', '9997', '2024-09-15 16:01:54', 1),
(587, '+91', '7483985330', '2312', '2024-09-15 16:03:08', 1),
(588, '+91', '9452004916', '7785', '2024-09-15 16:03:34', 1),
(589, '+91', '7680981752', '9627', '2024-09-15 16:04:52', 1),
(590, '+91', '8867069998', '7255', '2024-09-15 16:05:25', 1),
(591, '+91', '9652394181', '8869', '2024-09-15 16:06:33', 1),
(592, '+91', '9949307760', '3715', '2024-09-15 16:07:28', 1),
(593, '+91', '9676713136', '1527', '2024-09-15 16:08:18', 1),
(594, '+91', '9676713136', '4181', '2024-09-15 16:09:00', 1),
(595, '+91', '9573390953', '4285', '2024-09-15 16:09:32', 1),
(596, '+91', '9000080420', '3437', '2024-09-15 16:10:38', 1),
(597, '+91', '9390602044', '1373', '2024-09-15 16:11:57', 1),
(598, '+91', '7672043946', '8886', '2024-09-15 16:12:45', 1),
(599, '+91', '9390567970', '1891', '2024-09-15 16:14:02', 1),
(600, '+91', '9611665436', '3987', '2024-09-15 16:14:37', 1),
(601, '+91', '9901483357', '4694', '2024-09-15 16:16:31', 1),
(602, '+91', '8185852154', '3238', '2024-09-15 16:16:36', 1),
(603, '+91', '9440472550', '7799', '2024-09-15 16:18:20', 1),
(604, '+91', '7382054759', '9462', '2024-09-15 16:18:25', 1),
(605, '+91', '7569549198', '1885', '2024-09-15 16:20:59', 1),
(606, '+91', '6305467092', '2556', '2024-09-15 16:22:43', 1),
(607, '+91', '9494179714', '4363', '2024-09-15 16:24:42', 1),
(608, '+91', '9505614115', '1426', '2024-09-15 16:26:36', 1),
(609, '+91', '9492720525', '2247', '2024-09-15 16:28:13', 1),
(610, '+91', '9492720525', '8486', '2024-09-15 16:28:14', 1),
(611, '+91', '9492720525', '2925', '2024-09-15 16:28:58', 1),
(612, '+91', '8147610895', '1418', '2024-09-15 16:32:29', 1),
(613, '+91', '9963190094', '8352', '2024-09-15 16:34:41', 1),
(614, '+91', '9353532835', '6239', '2024-09-15 16:37:28', 1),
(615, '+91', '8296710980', '7423', '2024-09-15 16:40:05', 1),
(616, '+91', '8978770426', '3291', '2024-09-15 16:42:02', 1),
(617, '+91', '9380785144', '4296', '2024-09-15 16:43:54', 1),
(618, '+91', '7780442370', '5927', '2024-09-15 16:46:16', 1),
(619, '+91', '9390920349', '8964', '2024-09-15 16:48:35', 1),
(620, '+91', '8884224035', '5269', '2024-09-15 16:51:42', 1),
(621, '+91', '9701856847', '5681', '2024-09-15 16:54:11', 1),
(622, '+91', '9490952178', '9566', '2024-09-15 16:56:06', 1),
(623, '+91', '8978993424', '7946', '2024-09-15 16:59:42', 1),
(624, '+91', '6302220285', '6413', '2024-09-15 17:03:05', 1),
(625, '+91', '9748529486', '3951', '2024-09-15 17:05:05', 1),
(626, '+91', '9748441562', '5926', '2024-09-15 17:06:41', 1),
(627, '+91', '9500849882', '5469', '2024-09-15 17:10:36', 1),
(628, '+91', '7780639404', '4329', '2024-09-15 17:12:37', 1),
(629, '+91', '9052200420', '8818', '2024-09-15 17:14:57', 1),
(630, '+91', '8247772917', '4994', '2024-09-15 17:17:11', 1),
(631, '+91', '9966377356', '4471', '2024-09-15 17:19:01', 1),
(632, '+91', '6309736305', '4844', '2024-09-15 17:20:52', 1),
(633, '+91', '9866039269', '5866', '2024-09-15 17:22:37', 1),
(634, '+91', '7022861897', '3531', '2024-09-15 17:24:29', 1),
(635, '+91', '7780548519', '3919', '2024-09-15 17:26:29', 1),
(636, '+91', '8142567283', '8346', '2024-09-15 17:28:21', 1),
(637, '+91', '6305528680', '5992', '2024-09-15 17:30:23', 1),
(638, '+91', '9844858730', '3961', '2024-09-15 17:32:50', 1),
(639, '+91', '7875250220', '2472', '2024-09-15 17:35:30', 1),
(640, '+91', '7207203101', '4833', '2024-09-15 17:37:40', 1),
(641, '+91', '6300443055', '6494', '2024-09-15 17:39:23', 1),
(642, '+91', '8143913783', '1892', '2024-09-15 17:41:00', 1),
(643, '+91', '9848022338', '5215', '2024-09-16 12:34:29', 1),
(644, '+91', '9908069696', '1216', '2024-09-16 12:58:37', 1),
(645, '+91', '9959916411', '4245', '2024-09-16 13:05:54', 1),
(646, '+91', '9849144400', '1198', '2024-09-16 13:07:32', 1),
(647, '+91', '8686067867', '4395', '2024-09-16 13:20:17', 1),
(648, '+91', '9000245638', '9597', '2024-09-16 13:39:10', 1),
(649, '+91', '7036714754', '6372', '2024-09-16 13:42:21', 1),
(650, '+91', '9398630081', '4737', '2024-09-16 13:54:19', 1),
(651, '+91', '9848899588', '3485', '2024-09-16 13:55:58', 1),
(652, '+91', '9059032832', '8156', '2024-09-16 14:00:36', 1),
(653, '+91', '7702854621', '3212', '2024-09-16 14:02:40', 1),
(654, '+91', '9244409449', '2557', '2024-09-16 14:04:09', 1),
(655, '+91', '9866600033', '4495', '2024-09-16 14:05:32', 1),
(656, '+91', '9959367462', '7753', '2024-09-16 14:06:58', 1),
(657, '+91', '9866600033', '2558', '2024-09-16 14:32:10', 1),
(658, '+91', '9908678740', '2977', '2024-09-16 14:33:10', 1),
(659, '+91', '9550655332', '9987', '2024-09-16 14:34:45', 1),
(660, '+91', '9030786560', '7796', '2024-09-16 14:36:35', 1),
(661, '+91', '7702854621', '1243', '2024-09-16 14:38:24', 1),
(662, '+91', '7702854621', '4466', '2024-09-16 14:38:27', 1),
(663, '+91', '9550738255', '4935', '2024-09-16 14:39:18', 1),
(664, '+91', '9642182400', '2218', '2024-09-16 14:42:14', 1),
(665, '+91', '9959916411', '4714', '2024-09-16 14:42:27', 1),
(666, '+91', '9966036400', '4989', '2024-09-16 14:42:55', 1),
(667, '+91', '9391365285', '8144', '2024-09-16 14:45:23', 1),
(668, '+91', '9985073159', '9895', '2024-09-16 14:47:46', 1),
(669, '+91', '8686585880', '4477', '2024-09-16 14:48:39', 1),
(670, '+91', '9951868542', '6857', '2024-09-16 16:12:42', 1),
(671, '+91', '9701382931', '9752', '2024-09-16 16:13:57', 1),
(672, '+91', '9550738255', '7992', '2024-09-16 16:15:05', 1),
(673, '+91', '9848022246', '7168', '2024-09-16 16:44:46', 1),
(674, '+91', '9246222961', '4265', '2024-09-16 16:46:32', 1),
(675, '+91', '6305323058', '7283', '2024-09-16 16:48:31', 1),
(676, '+91', '6301306651', '3621', '2024-09-16 16:49:59', 1),
(677, '+91', '8374234272', '2469', '2024-09-16 16:52:09', 1),
(678, '+91', '7893952763', '4254', '2024-09-16 16:53:57', 1),
(679, '+91', '9160762861', '5654', '2024-09-16 16:55:33', 1),
(680, '+91', '9551369780', '8435', '2024-09-16 17:38:27', 1),
(681, '+91', '9848603642', '1181', '2024-09-16 17:40:02', 1),
(682, '+91', '6303661972', '5614', '2024-09-16 17:41:53', 1),
(683, '+91', '9356470836', '4134', '2024-09-16 17:43:08', 1),
(684, '+91', '8501844272', '9456', '2024-09-16 19:31:24', 1),
(685, '+91', '7075030307', '1391', '2024-09-16 19:33:46', 1),
(686, '+91', '7075030307', '7533', '2024-09-16 19:34:01', 1),
(687, '+91', '7075030307', '2871', '2024-09-16 19:34:51', 1),
(688, '+91', '7981860336', '7581', '2024-09-16 19:36:36', 1),
(689, '+91', '9663304581', '9744', '2024-09-16 19:37:55', 1),
(690, '+91', '9360880890', '2376', '2024-09-16 19:38:33', 1),
(691, '+91', '9943012558', '2843', '2024-09-16 19:39:28', 1),
(692, '+91', '9390013225', '3929', '2024-09-16 19:40:16', 1),
(693, '+91', '9466300874', '7938', '2024-09-16 19:41:06', 1),
(694, '+91', '8919332523', '5554', '2024-09-16 19:41:49', 1),
(695, '+91', '6305546321', '5755', '2024-09-16 19:42:23', 1),
(696, '+91', '7093829468', '5569', '2024-09-16 19:43:35', 1),
(697, '+91', '9110058423', '2275', '2024-09-16 19:43:57', 1),
(698, '+91', '7032799997', '3784', '2024-09-16 19:45:16', 1),
(699, '+91', '9631258964', '6466', '2024-09-16 19:45:36', 1),
(700, '+91', '7660827642', '5459', '2024-09-16 19:46:52', 1),
(701, '+91', '9337126972', '1991', '2024-09-16 19:47:10', 1),
(702, '+91', '7396452524', '3798', '2024-09-16 19:48:50', 1),
(703, '+91', '9882345678', '8514', '2024-09-16 19:49:09', 1),
(704, '+91', '9390592424', '1554', '2024-09-16 19:50:30', 1),
(705, '+91', '9443521769', '3964', '2024-09-16 19:51:16', 1),
(706, '+91', '9443521769', '7896', '2024-09-16 19:51:42', 1),
(707, '+91', '7670814920', '9792', '2024-09-16 19:51:45', 1),
(708, '+91', '9553990741', '1287', '2024-09-16 19:52:04', 1),
(709, '+91', '9676087105', '4398', '2024-09-16 19:53:15', 1),
(710, '+91', '9321475896', '6711', '2024-09-16 19:53:23', 1),
(711, '+91', '6304808275', '1267', '2024-09-16 19:56:13', 1),
(712, '+91', '9630025846', '9738', '2024-09-16 19:56:19', 1),
(713, '+91', '9640543373', '1762', '2024-09-16 19:57:37', 1),
(714, '+91', '9630004125', '7638', '2024-09-16 19:57:41', 1),
(715, '+91', '8688164532', '1713', '2024-09-16 19:58:58', 1),
(716, '+91', '6300123698', '7259', '2024-09-16 19:59:15', 1),
(717, '+91', '7386883921', '9618', '2024-09-16 20:00:42', 1),
(718, '+91', '9630852123', '9485', '2024-09-16 20:00:57', 1),
(719, '+91', '9390391346', '6692', '2024-09-16 20:02:11', 1),
(720, '+91', '6300048239', '9324', '2024-09-16 20:02:31', 1),
(721, '+91', '7032214350', '4238', '2024-09-16 20:03:27', 1),
(722, '+91', '9336325844', '8915', '2024-09-16 20:04:07', 1),
(723, '+91', '6352280964', '3678', '2024-09-16 20:05:37', 1),
(724, '+91', '9100330274', '1931', '2024-09-16 20:05:39', 1),
(725, '+91', '9360742398', '2842', '2024-09-16 20:07:09', 1),
(726, '+91', '6309381224', '4925', '2024-09-16 20:07:14', 1),
(727, '+91', '9364055236', '9345', '2024-09-16 20:09:04', 1),
(728, '+91', '8790883501', '1267', '2024-09-16 20:09:30', 1),
(729, '+91', '9258634425', '2222', '2024-09-16 20:10:30', 1),
(730, '+91', '9360214568', '4724', '2024-09-16 20:10:58', 1),
(731, '+91', '7067290004', '6177', '2024-09-16 20:11:36', 1),
(732, '+91', '9321478965', '8625', '2024-09-16 20:12:35', 1),
(733, '+91', '9515175587', '1493', '2024-09-16 20:13:16', 1),
(734, '+91', '9365142085', '4139', '2024-09-16 20:14:01', 1),
(735, '+91', '8978303795', '6287', '2024-09-16 20:15:17', 1),
(736, '+91', '9632485280', '6874', '2024-09-16 20:15:32', 1),
(737, '+91', '6388524552', '1152', '2024-09-16 20:16:59', 1),
(738, '+91', '9632145687', '4395', '2024-09-16 20:19:36', 1),
(739, '+91', '9321486072', '7624', '2024-09-16 20:23:21', 1),
(740, '+91', '9312658049', '4779', '2024-09-16 20:25:42', 1),
(741, '+91', '6547832809', '7939', '2024-09-16 20:27:24', 1),
(742, '+91', '9368715008', '4363', '2024-09-16 20:28:50', 1),
(743, '+91', '9321478239', '2843', '2024-09-16 20:29:53', 1),
(744, '+91', '9856669841', '8336', '2024-09-16 21:21:26', 1),
(745, '+91', '9856669841', '2166', '2024-09-16 21:21:34', 1),
(746, '+91', '9512375522', '9517', '2024-09-16 21:22:38', 1),
(747, '+91', '6324700965', '8941', '2024-09-16 21:23:42', 1),
(748, '+91', '9635801455', '5175', '2024-09-16 22:02:07', 1),
(749, '+91', '9711112368', '7127', '2024-09-16 22:03:32', 1),
(750, '+91', '6365542478', '1772', '2024-09-16 22:05:23', 1),
(751, '+91', '9115368439', '6462', '2024-09-16 22:06:59', 1),
(752, '+91', '6355880426', '7164', '2024-09-16 22:08:11', 1),
(753, '+91', '9391528042', '6671', '2024-09-16 22:08:47', 1),
(754, '+91', '9444222800', '3688', '2024-09-16 22:09:35', 1),
(755, '+91', '8688933406', '8693', '2024-09-16 22:10:21', 1),
(756, '+91', '9312807779', '2346', '2024-09-16 22:11:40', 1),
(757, '+91', '7416323140', '4794', '2024-09-16 22:11:46', 1),
(758, '+91', '9550830285', '5961', '2024-09-16 22:13:46', 1),
(759, '+91', '6123400663', '1986', '2024-09-16 22:14:43', 1),
(760, '+91', '9515671798', '2277', '2024-09-16 22:15:10', 1),
(761, '+91', '9221133388', '5448', '2024-09-16 22:16:35', 1),
(762, '+91', '9550797019', '9289', '2024-09-16 22:16:43', 1),
(763, '+91', '8774260225', '6685', '2024-09-16 22:18:03', 1),
(764, '+91', '9502568744', '5443', '2024-09-16 22:18:18', 1),
(765, '+91', '9445666688', '1697', '2024-09-16 22:19:25', 1),
(766, '+91', '6333000852', '2615', '2024-09-16 22:21:51', 1),
(767, '+91', '9133060070', '7524', '2024-09-16 22:22:00', 1),
(768, '+91', '9411133368', '5279', '2024-09-16 22:23:09', 1),
(769, '+91', '8463985003', '8531', '2024-09-16 22:23:24', 1),
(770, '+91', '8463985003', '4923', '2024-09-16 22:23:25', 1),
(771, '+91', '8463985003', '4884', '2024-09-16 22:24:03', 1),
(772, '+91', '9114756380', '6397', '2024-09-16 22:24:46', 1),
(773, '+91', '6305840342', '8389', '2024-09-16 22:25:46', 1),
(774, '+91', '9008863941', '8124', '2024-09-16 22:25:55', 1),
(775, '+91', '9618532343', '4375', '2024-09-16 22:27:08', 1),
(776, '+91', '9114809380', '7169', '2024-09-16 22:27:31', 1),
(777, '+91', '8919354172', '2718', '2024-09-16 22:28:30', 1),
(778, '+91', '9442380008', '9576', '2024-09-16 22:29:21', 1),
(779, '+91', '8688575720', '6638', '2024-09-16 22:29:54', 1),
(780, '+91', '9888000033', '1397', '2024-09-16 22:31:11', 1),
(781, '+91', '7013650842', '5619', '2024-09-16 22:31:21', 1),
(782, '+91', '9842338041', '2482', '2024-09-16 22:32:39', 1),
(783, '+91', '9388011226', '7416', '2024-09-16 22:33:19', 1),
(784, '+91', '9330041177', '3248', '2024-09-16 22:34:48', 1),
(785, '+91', '7093853209', '6475', '2024-09-16 22:34:56', 1),
(786, '+91', '8688497958', '2954', '2024-09-16 22:36:22', 1),
(787, '+91', '6333008569', '6267', '2024-09-16 22:37:31', 1),
(788, '+91', '9666608717', '7728', '2024-09-16 22:38:59', 1),
(789, '+91', '6778856994', '3767', '2024-09-16 22:40:01', 1),
(790, '+91', '9293401634', '2534', '2024-09-16 22:40:42', 1),
(791, '+91', '9390632223', '6271', '2024-09-16 22:42:29', 1),
(792, '+91', '9390999931', '2213', '2024-09-16 22:43:54', 1),
(793, '+91', '9966481176', '8127', '2024-09-16 22:44:45', 1),
(794, '+91', '9676209325', '4937', '2024-09-16 22:45:20', 1),
(795, '+91', '6574790835', '9133', '2024-09-16 22:46:26', 1),
(796, '+91', '6309606585', '9452', '2024-09-16 22:47:08', 1),
(797, '+91', '8884769056', '7546', '2024-09-16 22:48:12', 1),
(798, '+91', '9573487234', '7843', '2024-09-16 22:48:41', 1),
(799, '+91', '8523690446', '5334', '2024-09-16 22:50:11', 1),
(800, '+91', '9177866608', '9943', '2024-09-16 22:51:30', 1),
(801, '+91', '9346693536', '8973', '2024-09-16 22:51:40', 1),
(802, '+91', '9338842580', '9354', '2024-09-16 22:52:50', 1),
(803, '+91', '9652811000', '8737', '2024-09-16 22:53:06', 1),
(804, '+91', '9885484979', '7991', '2024-09-17 13:05:40', 1),
(805, '+91', '9885484979', '4261', '2024-09-17 13:09:37', 1),
(806, '+91', '7013773769', '5659', '2024-09-17 13:10:18', 1),
(807, '+91', '9394734777', '5394', '2024-09-17 13:14:37', 1),
(808, '+91', '8074602192', '1263', '2024-09-17 14:43:59', 1),
(809, '+91', '9701937744', '0342', '2024-09-17 16:38:00', 1),
(810, '+91', '9701937744', '0342', '2024-09-17 16:39:17', 1),
(811, '+91', '8919054565', '1335', '2024-09-17 20:08:39', 1),
(812, '+91', '9440924865', '6536', '2024-09-17 20:13:30', 1),
(813, '+91', '9866509821', '3825', '2024-09-17 20:59:00', 1),
(814, '+91', '9908576738', '5625', '2024-09-18 07:58:58', 1),
(815, '+91', '6300915848', '3271', '2024-09-18 10:57:11', 1),
(816, '+91', '9603853474', '8318', '2024-09-18 12:12:49', 1),
(817, '+91', '8309696849', '9456', '2024-09-18 12:13:42', 1),
(818, '+91', '8074602192', '6828', '2024-09-18 12:26:50', 1),
(819, '+91', '9855668514', '7557', '2024-09-18 13:26:40', 1),
(820, '+91', '9610556938', '5494', '2024-09-18 13:28:26', 1),
(821, '+91', '9631004663', '7588', '2024-09-18 13:28:55', 1),
(822, '+91', '7601046488', '3838', '2024-09-18 13:36:55', 1),
(823, '+91', '9849926226', '9726', '2024-09-18 13:42:45', 1),
(824, '+91', '9036862828', '6241', '2024-09-18 13:44:29', 1),
(825, '+91', '9390335943', '4911', '2024-09-18 13:50:35', 1),
(826, '+91', '9703809023', '3893', '2024-09-18 14:56:03', 1),
(827, '+91', '9398203663', '4169', '2024-09-18 15:11:41', 1),
(828, '+91', '9442336654', '7645', '2024-09-18 15:12:23', 1),
(829, '+91', '8552369871', '4172', '2024-09-18 15:13:25', 1),
(830, '+91', '7330700230', '8478', '2024-09-18 15:14:26', 1),
(831, '+91', '9336885178', '4871', '2024-09-18 15:32:30', 1),
(832, '+91', '9515042573', '5657', '2024-09-18 15:58:36', 1),
(833, '+91', '9553281658', '3372', '2024-09-18 16:00:55', 1);
INSERT INTO `tb_otp_verification` (`id`, `country_code`, `phone_number`, `otp`, `created_time`, `status`) VALUES
(834, '+91', '7729867647', '5335', '2024-09-18 16:03:55', 1),
(835, '+91', '9553281658', '3116', '2024-09-18 16:33:11', 1),
(836, '+91', '7995024863', '4617', '2024-09-18 18:53:53', 1),
(837, '+91', '9346129553', '2649', '2024-09-18 18:54:35', 1),
(838, '+91', '8521473690', '8754', '2024-09-18 18:56:33', 1),
(839, '+91', '9632587410', '7548', '2024-09-18 18:58:52', 1),
(840, '+91', '7528413901', '8611', '2024-09-18 18:59:59', 1),
(841, '+91', '9638524710', '1324', '2024-09-18 19:01:43', 1),
(842, '+91', '9638524710', '7522', '2024-09-18 19:01:53', 1),
(843, '+91', '9638524710', '4992', '2024-09-18 19:02:01', 1),
(844, '+91', '7289634012', '3499', '2024-09-18 19:02:21', 1),
(845, '+91', '8861716216', '8717', '2024-09-18 19:05:46', 1),
(846, '+91', '9701937744', '0342', '2024-09-18 20:06:01', 1),
(847, '+91', '9701937744', '0342', '2024-09-18 20:07:57', 1),
(848, '+91', '9494782622', '3985', '2024-09-18 20:14:42', 1),
(849, '+91', '9494782622', '4292', '2024-09-18 20:18:10', 1),
(850, '+91', '9494782622', '9433', '2024-09-18 20:18:23', 1),
(851, '+91', '6301158750', '2865', '2024-09-18 21:21:20', 1),
(852, '+91', '9903127240', '1835', '2024-09-18 21:23:14', 1),
(853, '+91', '9903127240', '7826', '2024-09-18 21:24:05', 1),
(854, '+91', '9346129553', '5566', '2024-09-18 21:26:00', 1),
(855, '+91', '9908576738', '1416', '2024-09-19 10:05:50', 1),
(856, '+91', '9550232214', '1251', '2024-09-19 11:18:51', 1),
(857, '+91', '9366425870', '8246', '2024-09-19 11:21:22', 1),
(858, '+91', '9108412828', '1833', '2024-09-19 11:51:02', 1),
(859, '+91', '7353248341', '9964', '2024-09-19 11:53:38', 1),
(860, '+91', '9553281658', '6279', '2024-09-19 11:55:03', 1),
(861, '+91', '9908576738', '6369', '2024-09-19 11:56:36', 1),
(862, '+91', '9441614773', '9278', '2024-09-19 12:30:27', 1),
(863, '+91', '9542997397', '6849', '2024-09-19 12:32:46', 1),
(864, '+91', '9542997397', '8122', '2024-09-19 12:32:58', 1),
(865, '+91', '9542997397', '4114', '2024-09-19 12:33:19', 1),
(866, '+91', '9701937744', '0342', '2024-09-19 12:36:07', 1),
(867, '+91', '8521364790', '7631', '2024-09-19 12:36:39', 1),
(868, '+91', '9958863214', '3228', '2024-09-19 12:43:00', 1),
(869, '+91', '9542997397', '6443', '2024-09-19 12:44:34', 1),
(870, '+91', '9542997397', '9734', '2024-09-19 12:46:08', 1),
(871, '+91', '9635488965', '6222', '2024-09-19 14:49:13', 1),
(872, '+91', '6690066994', '2814', '2024-09-19 14:53:22', 1),
(873, '+91', '9187902074', '8383', '2024-09-19 15:44:45', 1),
(874, '+91', '8790207443', '7951', '2024-09-19 15:45:31', 1),
(875, '+91', '7093622466', '5499', '2024-09-19 16:58:49', 1),
(876, '+91', '9704971763', '5578', '2024-09-19 17:47:32', 1),
(877, '+91', '9704971763', '5235', '2024-09-19 17:57:38', 1),
(878, '+91', '9704971763', '6139', '2024-09-19 17:58:23', 1),
(879, '+91', '8688698815', '9944', '2024-09-19 18:28:08', 1),
(880, '+91', '9391340146', '8752', '2024-09-19 18:33:40', 1),
(881, '+91', '6281891160', '6829', '2024-09-19 18:37:27', 1),
(882, '+91', '7569809865', '8762', '2024-09-19 18:51:12', 1),
(883, '+91', '9959395291', '9221', '2024-09-19 19:15:22', 1),
(884, '+91', '9502367419', '8888', '2024-09-19 19:37:54', 1),
(885, '+91', '9502367419', '5829', '2024-09-19 19:39:00', 1),
(886, '+91', '9502367419', '1646', '2024-09-19 19:41:50', 1),
(887, '+91', '8639697295', '1575', '2024-09-19 20:27:03', 1),
(888, '+91', '9391340146', '1661', '2024-09-19 21:03:53', 1),
(889, '+91', '9196522505', '4925', '2024-09-19 21:09:41', 1),
(890, '+91', '9701937744', '0342', '2024-09-20 00:40:47', 1),
(891, '+91', '9494031082', '8846', '2024-09-20 10:03:50', 1),
(892, '+91', '9494031082', '2371', '2024-09-20 10:04:29', 1),
(893, '+91', '9959885159', '8315', '2024-09-20 10:20:05', 1),
(894, '+91', '9866509821', '9213', '2024-09-20 10:23:08', 1),
(895, '+91', '9866509821', '3943', '2024-09-20 10:28:19', 1),
(896, '+91', '9553281658', '1249', '2024-09-20 11:17:10', 1),
(897, '+91', '9553281658', '9316', '2024-09-20 11:27:23', 1),
(898, '+91', '9949291240', '1494', '2024-09-20 14:08:02', 1),
(899, '+91', '8008526297', '4111', '2024-09-20 14:14:59', 1),
(900, '+91', '9701937744', '0342', '2024-09-22 14:12:34', 1),
(901, '+91', '9390198998', '3875', '2024-09-23 08:10:13', 1),
(902, '+91', '6300694318', '9797', '2024-09-23 11:45:58', 1),
(903, '+91', '9036892828', '1584', '2024-09-23 11:47:25', 1),
(904, '+91', '9701257272', '9782', '2024-09-23 11:51:08', 1),
(905, '+91', '8088609070', '9633', '2024-09-23 11:56:28', 1),
(906, '+91', '8884766334', '7957', '2024-09-23 11:59:01', 1),
(907, '+91', '8884766334', '9461', '2024-09-23 12:02:34', 1),
(908, '+91', '9611557571', '1694', '2024-09-23 12:03:21', 1),
(909, '+91', '9611557571', '2622', '2024-09-23 12:04:54', 1),
(910, '+91', '9108042373', '4859', '2024-09-23 12:05:30', 1),
(911, '+91', '9611557571', '6186', '2024-09-23 12:49:11', 1),
(912, '+91', '7815899587', '5542', '2024-09-23 13:24:50', 1),
(913, '+91', '9441469886', '5526', '2024-09-23 13:28:37', 1),
(914, '+91', '9441469865', '8159', '2024-09-23 13:29:15', 1),
(915, '+91', '9964456869', '4948', '2024-09-23 14:24:13', 1),
(916, '+91', '9701937744', '0342', '2024-09-23 15:03:18', 1),
(917, '+91', '9701937744', '0342', '2024-09-23 15:03:26', 1),
(918, '+91', '9701937744', '0342', '2024-09-23 19:06:40', 1),
(919, '+91', '9701937744', '0342', '2024-09-23 19:07:47', 1),
(920, '+91', '9701937744', '0342', '2024-09-24 04:12:08', 1),
(921, '+91', '9515042573', '1248', '2024-09-24 11:55:50', 1),
(922, '+91', '9515042573', '3529', '2024-09-24 11:56:33', 1),
(923, '+91', '9701937744', '0342', '2024-09-24 15:10:39', 1),
(924, '+91', '9390198998', '3958', '2024-09-25 10:43:01', 1),
(925, '+91', '9553281658', '7964', '2024-09-25 11:12:55', 1),
(926, '+91', '8500294020', '2736', '2024-09-25 14:54:26', 1),
(927, '+91', '8095889481', '2238', '2024-09-25 16:32:10', 1),
(928, '+91', '9347545639', '4619', '2024-09-25 16:35:48', 1),
(929, '+91', '7259563956', '9444', '2024-09-25 16:43:11', 1),
(930, '+91', '7892720929', '7365', '2024-09-25 16:47:12', 1),
(931, '+91', '8971847989', '1188', '2024-09-25 16:50:23', 1),
(932, '+91', '7207567003', '4234', '2024-09-25 17:09:12', 1),
(933, '+91', '9966991071', '6886', '2024-09-25 17:20:36', 1),
(934, '+91', '9912933234', '9137', '2024-09-25 18:07:59', 1),
(935, '+91', '9949206641', '5316', '2024-09-25 18:25:48', 1),
(936, '+91', '9959417844', '7349', '2024-09-25 18:26:48', 1),
(937, '+91', '7386531500', '8543', '2024-09-25 18:31:37', 1),
(938, '+91', '8143156050', '4884', '2024-09-25 18:35:18', 1),
(939, '+91', '7207217013', '8513', '2024-09-25 18:38:33', 1),
(940, '+91', '7569895590', '8193', '2024-09-25 18:41:56', 1),
(941, '+91', '8688341275', '7395', '2024-09-25 18:49:35', 1),
(942, '+91', '9381540619', '7881', '2024-09-25 18:56:59', 1),
(943, '+91', '9908361463', '2645', '2024-09-25 18:59:00', 1),
(944, '+91', '8309870780', '4331', '2024-09-25 19:42:47', 1),
(945, '+91', '8328386376', '4414', '2024-09-25 19:58:29', 1),
(946, '+91', '8688913242', '9811', '2024-09-26 14:47:20', 1),
(947, '+91', '9866412432', '1349', '2024-09-26 14:49:23', 1),
(948, '+91', '9701844905', '4686', '2024-09-26 14:52:47', 1),
(949, '+91', '6303607800', '4937', '2024-09-26 14:54:36', 1),
(950, '+91', '8341027016', '2497', '2024-09-26 14:56:48', 1),
(951, '+91', '6303951740', '9794', '2024-09-26 15:00:26', 1),
(952, '+91', '9014579898', '3623', '2024-09-26 15:05:16', 1),
(953, '+91', '9014579898', '4514', '2024-09-26 15:05:23', 1),
(954, '+91', '9553281658', '7277', '2024-09-26 15:39:51', 1),
(955, '+91', '9553281658', '8699', '2024-09-26 15:45:00', 1),
(956, '+91', '9553281658', '3692', '2024-09-26 15:45:29', 1),
(957, '+91', '9553281658', '2274', '2024-09-26 15:48:33', 1),
(958, '+91', '9553281658', '9869', '2024-09-26 15:49:32', 1),
(959, '+91', '9553281658', '4743', '2024-09-26 15:50:55', 1),
(960, '+91', '9553281658', '1967', '2024-09-26 15:53:02', 1),
(961, '+91', '9553281658', '7111', '2024-09-26 15:55:24', 1),
(962, '+91', '9108782828', '2637', '2024-09-26 16:11:38', 1),
(963, '+91', '9553281658', '2291', '2024-09-26 16:15:04', 1),
(964, '+91', '9390198998', '4628', '2024-09-26 16:15:10', 1),
(965, '+91', '9553281658', '8934', '2024-09-26 16:25:45', 1),
(966, '+91', '9553281658', '2299', '2024-09-26 16:49:14', 1),
(967, '+91', '9390198998', '4913', '2024-09-26 17:09:49', 1),
(968, '+91', '7022867897', '5331', '2024-09-26 18:10:36', 1),
(969, '+91', '9449351323', '6187', '2024-09-27 04:08:41', 1),
(970, '+91', '9701937744', '0342', '2024-09-27 07:52:53', 1),
(971, '+91', '9611665436', '5943', '2024-09-27 11:49:14', 1),
(972, '+91', '7022861897', '1978', '2024-09-27 16:03:56', 1),
(973, '+91', '9582311989', '8929', '2024-09-28 07:30:48', 1),
(974, '+91', '9582311989', '9943', '2024-09-28 07:31:48', 1),
(975, '+91', '7993844238', '8274', '2024-09-28 12:43:20', 1),
(976, '+91', '8919497937', '5655', '2024-09-30 09:53:25', 1),
(977, '+91', '9988255687', '8377', '2024-09-30 15:19:49', 1),
(978, '+91', '9908255687', '5263', '2024-09-30 15:20:02', 1),
(979, '+91', '9908255687', '6788', '2024-09-30 15:20:27', 1),
(980, '+91', '9908255687', '1522', '2024-09-30 15:20:57', 1),
(981, '+91', '8074602192', '1277', '2024-09-30 18:51:51', 1),
(982, '+91', '9390198998', '3955', '2024-09-30 18:54:38', 1),
(983, '+91', '8074602192', '3776', '2024-10-01 09:32:15', 1),
(984, '+91', '8639697295', '9276', '2024-10-01 18:55:03', 1),
(985, '+91', '8074694632', '4319', '2024-10-01 19:01:37', 1),
(986, '+91', '8074602192', '6691', '2024-10-03 11:18:21', 1),
(987, '+91', '9701937744', '0342', '2024-10-03 15:12:06', 1),
(988, '+91', '9701937744', '0342', '2024-10-03 15:13:25', 1),
(989, '+91', '9812345678', '6155', '2024-10-03 15:14:40', 1),
(990, '+91', '9701937744', '0342', '2024-10-03 15:15:42', 1),
(991, '+91', '9963307946', '1974', '2024-10-03 17:47:33', 1),
(992, '+91', '9701937744', '0342', '2024-10-03 22:00:56', 1),
(993, '+91', '9701937744', '0342', '2024-10-04 14:43:57', 1),
(994, '+91', '9701937743', '3415', '2024-10-04 14:45:05', 1),
(995, '+91', '9701937744', '0342', '2024-10-04 14:45:10', 1),
(996, '+91', '7330700230', '7749', '2024-10-06 17:48:02', 1),
(997, '+91', '7729867647', '1333', '2024-10-07 09:42:08', 1),
(998, '+91', '7729867647', '5328', '2024-10-07 10:05:09', 1),
(999, '+91', '9963307946', '1577', '2024-10-07 11:18:44', 1),
(1000, '+91', '9963307946', '3587', '2024-10-07 11:24:24', 1),
(1001, '+91', '9963307946', '2194', '2024-10-07 11:27:10', 1),
(1002, '+91', '9390198998', '2475', '2024-10-07 13:19:50', 1),
(1003, '+91', '8074602192', '5821', '2024-10-07 13:39:36', 1),
(1004, '+91', '8074602192', '5761', '2024-10-07 13:55:20', 1),
(1005, '+91', '8074602192', '2857', '2024-10-07 14:03:31', 1),
(1006, '+91', '9390198998', '6667', '2024-10-07 14:21:30', 1),
(1007, '+91', '9963307946', '6924', '2024-10-07 15:53:15', 1),
(1008, '+91', '9701937744', '0342', '2024-10-07 16:23:16', 1),
(1009, '+91', '9553281658', '6643', '2024-10-07 18:03:13', 1),
(1010, '+91', '9390198998', '6518', '2024-10-07 18:31:59', 1),
(1011, '+91', '9701937744', '0342', '2024-10-07 23:01:17', 1),
(1012, '+91', '8074602192', '3417', '2024-10-08 11:59:07', 1),
(1013, '+91', '8074602192', '8613', '2024-10-08 12:02:27', 1),
(1014, '+91', '9701937744', '0342', '2024-10-08 12:32:17', 1),
(1015, '+91', '9701937744', '0342', '2024-10-08 12:34:00', 1),
(1016, '+91', '9553281658', '1192', '2024-10-08 18:54:28', 1),
(1017, '+91', '9866509821', '4899', '2024-10-08 18:54:54', 1),
(1018, '+91', '8074602192', '5389', '2024-10-08 19:16:02', 1),
(1019, '+91', '9866509821', '7438', '2024-10-09 11:02:41', 1),
(1020, '+91', '9866509821', '4945', '2024-10-09 15:00:07', 1),
(1021, '+91', '9553281658', '5876', '2024-10-09 15:22:16', 1),
(1022, '+91', '8525555555', '4986', '2024-10-09 15:26:25', 1),
(1023, '+91', '9553281658', '5938', '2024-10-09 15:27:16', 1),
(1024, '+91', '9866509821', '5494', '2024-10-09 15:31:48', 1),
(1025, '+91', '9866061624', '1485', '2024-10-09 15:32:35', 1),
(1026, '+91', '9866061624', '6862', '2024-10-09 15:32:54', 1),
(1027, '+91', '9441800036', '7968', '2024-10-09 15:38:23', 1),
(1028, '+91', '9441800036', '2561', '2024-10-09 15:41:10', 1),
(1029, '+91', '9441800036', '4346', '2024-10-09 15:43:06', 1),
(1030, '+91', '9441800036', '7445', '2024-10-09 15:45:58', 1),
(1031, '+91', '9441800036', '6756', '2024-10-09 15:49:21', 1),
(1032, '+91', '9866509821', '6246', '2024-10-09 15:49:38', 1),
(1033, '+91', '9441800036', '1344', '2024-10-09 15:49:51', 1),
(1034, '+91', '9441800036', '9336', '2024-10-09 15:53:21', 1),
(1035, '+91', '9441800036', '1428', '2024-10-09 15:59:31', 1),
(1036, '+91', '9441800036', '4277', '2024-10-09 16:02:22', 1),
(1037, '+91', '9866509821', '4456', '2024-10-09 16:54:34', 1),
(1038, '+91', '9553281658', '2481', '2024-10-09 17:03:48', 1),
(1039, '+91', '9553281658', '6523', '2024-10-09 17:04:35', 1),
(1040, '+91', '9553281658', '7288', '2024-10-09 17:07:54', 1),
(1041, '+91', '9441800036', '4285', '2024-10-09 17:53:34', 1),
(1042, '+91', '9441800036', '8179', '2024-10-09 17:56:41', 1),
(1043, '+91', '9441800036', '5855', '2024-10-09 18:00:36', 1),
(1044, '+91', '9441800036', '2953', '2024-10-09 18:04:12', 1),
(1045, '+91', '8074602192', '6661', '2024-10-09 18:27:02', 1),
(1046, '+91', '9390198998', '9588', '2024-10-09 19:24:22', 1),
(1047, '+91', '9390198998', '9328', '2024-10-09 19:24:44', 1),
(1048, '+91', '9553281658', '2255', '2024-10-14 10:57:13', 1),
(1049, '+91', '9553281658', '9784', '2024-10-14 10:57:47', 1),
(1050, '+91', '9553281658', '8996', '2024-10-14 10:59:22', 1),
(1051, '+91', '9553281658', '3767', '2024-10-14 11:02:03', 1),
(1052, '+91', '9553281658', '9361', '2024-10-14 11:05:01', 1),
(1053, '+91', '9553281658', '3624', '2024-10-14 11:05:25', 1),
(1054, '+91', '9553281658', '3199', '2024-10-14 11:08:07', 1),
(1055, '+91', '9553281658', '6757', '2024-10-14 11:09:20', 1),
(1056, '+91', '9553281658', '6345', '2024-10-14 11:19:05', 1),
(1057, '+91', '9553281658', '3119', '2024-10-14 11:21:15', 1),
(1058, '+91', '9553281658', '6586', '2024-10-14 11:23:01', 1),
(1059, '+91', '9553281658', '8698', '2024-10-14 11:24:31', 1),
(1060, '+91', '9553281658', '4278', '2024-10-14 11:26:00', 1),
(1061, '+91', '9553281658', '3162', '2024-10-14 11:27:49', 1),
(1062, '+91', '9553281658', '9158', '2024-10-14 11:35:07', 1),
(1063, '+91', '9553281658', '1394', '2024-10-14 11:36:32', 1),
(1064, '+91', '9553281658', '8461', '2024-10-14 13:20:31', 1),
(1065, '+91', '9553281658', '2599', '2024-10-14 13:25:50', 1),
(1066, '+91', '9658585858', '9536', '2024-10-14 13:26:17', 1),
(1067, '+91', '9659685965', '9224', '2024-10-14 13:27:10', 1),
(1068, '+91', '9688484848', '3255', '2024-10-14 13:41:25', 1),
(1069, '+91', '8074602192', '3581', '2024-10-14 13:47:49', 1),
(1070, '+91', '8074602192', '7593', '2024-10-14 13:48:28', 1),
(1071, '+91', '8074602192', '3948', '2024-10-14 13:54:45', 1),
(1072, '+91', '8074602162', '7572', '2024-10-14 13:57:57', 1),
(1073, '+91', '8074602162', '4617', '2024-10-14 13:58:47', 1),
(1074, '+91', '8074602162', '3562', '2024-10-14 13:59:49', 1),
(1075, '+91', '8074602192', '2843', '2024-10-14 14:01:23', 1),
(1076, '+91', '9553281658', '5221', '2024-10-14 14:57:44', 1),
(1077, '+91', '9553581949', '8533', '2024-10-14 15:19:26', 1),
(1078, '+91', '9865858868', '3371', '2024-10-14 15:22:37', 1),
(1079, '+91', '8595555566', '9321', '2024-10-14 15:29:01', 1),
(1080, '+91', '9553281658', '1144', '2024-10-14 15:34:22', 1),
(1081, '+91', '9553281658', '5845', '2024-10-14 15:34:41', 1),
(1082, '+91', '9553281658', '1568', '2024-10-14 15:35:12', 1),
(1083, '+91', '9701937744', '0342', '2024-10-14 15:47:40', 1),
(1084, '+91', '9701937744', '0342', '2024-10-14 15:49:20', 1),
(1085, '+91', '9390198998', '9766', '2024-10-14 16:03:03', 1),
(1086, '+91', '9390198998', '8329', '2024-10-14 16:07:44', 1),
(1087, '+91', '9553281658', '4936', '2024-10-14 16:07:58', 1),
(1088, '+91', '9553281658', '8726', '2024-10-14 17:30:20', 1),
(1089, '+91', '8186072172', '9796', '2024-10-14 18:21:38', 1),
(1090, '+91', '9585658556', '4569', '2024-10-14 18:41:13', 1),
(1091, '+91', '9808099484', '7881', '2024-10-14 18:41:55', 1),
(1092, '+91', '8904848481', '8235', '2024-10-14 18:43:56', 1),
(1093, '+91', '9588558885', '2662', '2024-10-14 18:47:26', 1),
(1094, '+91', '9898895556', '3345', '2024-10-14 18:48:38', 1),
(1095, '+91', '9868555655', '4247', '2024-10-14 18:51:10', 1),
(1096, '+91', '9558525888', '9328', '2024-10-14 18:56:19', 1),
(1097, '+91', '9885855999', '5224', '2024-10-14 18:57:53', 1),
(1098, '+91', '9588588885', '9642', '2024-10-14 18:59:42', 1),
(1099, '+91', '9885555566', '3854', '2024-10-14 19:04:54', 1),
(1100, '+91', '9553281658', '4438', '2024-10-15 11:13:54', 1),
(1101, '+91', '9868656595', '9354', '2024-10-15 11:14:04', 1),
(1102, '+91', '9855994949', '2489', '2024-10-15 11:15:47', 1),
(1103, '+91', '9855994949', '8351', '2024-10-15 11:15:48', 1),
(1104, '+91', '9886646464', '8579', '2024-10-15 11:18:36', 1),
(1105, '+91', '9878784884', '5118', '2024-10-15 11:20:02', 1),
(1106, '+91', '9658555666', '3717', '2024-10-15 11:21:11', 1),
(1107, '+91', '9895555555', '4525', '2024-10-15 11:24:43', 1),
(1108, '+91', '9884888454', '2597', '2024-10-15 11:25:44', 1),
(1109, '+91', '9868556666', '8354', '2024-10-15 11:27:57', 1),
(1110, '+91', '9655655666', '5156', '2024-10-15 11:29:30', 1),
(1111, '+91', '8074694632', '5162', '2024-10-15 11:47:22', 1),
(1112, '+91', '8919497937', '9419', '2024-10-15 11:50:24', 1),
(1113, '+91', '8919497937', '7517', '2024-10-15 11:52:27', 1),
(1114, '+91', '6300915848', '2581', '2024-10-15 11:56:02', 1),
(1115, '+91', '6300915848', '6435', '2024-10-15 11:56:54', 1),
(1116, '+91', '9552552555', '9823', '2024-10-15 12:10:20', 1),
(1117, '+91', '9552552555', '4143', '2024-10-15 12:10:36', 1),
(1118, '+91', '9552552555', '6247', '2024-10-15 12:10:41', 1),
(1119, '+91', '9896866666', '4327', '2024-10-15 12:19:30', 1),
(1120, '+91', '9390198998', '8611', '2024-10-15 12:54:14', 1),
(1121, '+91', '9553281658', '7933', '2024-10-15 13:04:20', 1),
(1122, '+91', '9665744558', '2473', '2024-10-15 13:07:30', 1),
(1123, '+91', '9665744559', '2394', '2024-10-15 13:08:49', 1),
(1124, '+91', '9685555555', '3245', '2024-10-15 13:09:01', 1),
(1125, '+91', '9646646464', '2544', '2024-10-15 13:09:42', 1),
(1126, '+91', '9646646464', '7451', '2024-10-15 13:09:55', 1),
(1127, '+91', '9464646464', '7394', '2024-10-15 13:10:41', 1),
(1128, '+91', '9464646461', '5677', '2024-10-15 13:10:58', 1),
(1129, '+91', '9553281658', '7941', '2024-10-15 13:11:16', 1),
(1130, '+91', '9686556666', '4973', '2024-10-15 13:21:57', 1),
(1131, '+91', '9987456321', '7331', '2024-10-15 13:23:14', 1),
(1132, '+91', '9686556666', '9523', '2024-10-15 13:23:20', 1),
(1133, '+91', '9598989899', '5478', '2024-10-15 13:27:07', 1),
(1134, '+91', '9553281659', '3212', '2024-10-15 13:28:55', 1),
(1135, '+91', '6524646246', '4539', '2024-10-15 13:30:31', 1),
(1136, '+91', '9553281658', '2693', '2024-10-15 13:32:35', 1),
(1137, '+91', '9553281658', '6637', '2024-10-15 13:33:00', 1),
(1138, '+91', '9390198998', '7628', '2024-10-15 13:56:27', 1),
(1139, '+91', '9886546576', '8611', '2024-10-15 13:58:32', 1),
(1140, '+91', '9701937744', '0342', '2024-10-15 14:08:54', 1),
(1141, '+91', '9701937744', '0342', '2024-10-15 14:10:10', 1),
(1142, '+91', '9390198998', '3436', '2024-10-16 09:39:27', 1),
(1143, '+91', '9390198998', '5529', '2024-10-16 09:45:28', 1),
(1144, '+91', '9866061624', '4257', '2024-10-16 11:03:35', 1),
(1145, '+91', '9701937744', '0342', '2024-10-16 11:05:21', 1),
(1146, '+91', '9966788308', '2744', '2024-10-16 11:13:08', 1),
(1147, '+91', '8074602192', '4587', '2024-10-22 18:51:05', 1),
(1148, '+91', '9701937744', '0342', '2024-10-22 19:18:58', 1),
(1149, '+91', '9701937744', '0342', '2024-10-22 19:20:57', 1),
(1150, '+91', '8685926906', '3883', '2024-10-23 15:15:46', 1),
(1151, '+91', '7404626001', '3514', '2024-10-23 15:16:13', 1),
(1152, '+91', '7404626001', '5335', '2024-10-23 15:17:18', 1),
(1153, '+91', '9701937744', '0342', '2024-10-24 11:18:18', 1),
(1154, '+91', '9701937744', '0342', '2024-10-24 11:19:03', 1),
(1155, '+91', '9701937744', '0342', '2024-10-24 11:20:41', 1),
(1156, '+91', '8074602192', '1258', '2024-10-24 20:05:45', 1),
(1157, '+91', '9701937744', '0342', '2024-10-24 20:06:40', 1),
(1158, '+91', '9701937744', '0342', '2024-10-24 20:08:18', 1),
(1159, '+91', '9701937744', '0342', '2024-10-24 20:32:57', 1),
(1160, '+91', '9701937744', '0342', '2024-10-24 20:34:52', 1),
(1161, '+91', '7330700230', '2512', '2024-10-25 11:18:08', 1),
(1162, '+91', '9390198998', '1147', '2024-10-28 09:30:43', 1),
(1163, '+91', '8074602192', '8854', '2024-10-28 09:31:30', 1),
(1164, '+91', '9390198998', '3487', '2024-10-28 13:57:05', 1),
(1165, '+91', '8074602192', '6239', '2024-10-28 14:02:02', 1),
(1166, '+91', '7330700230', '7166', '2024-10-28 14:54:42', 1),
(1167, '+91', '8620738286', '1971', '2024-10-30 19:24:41', 1),
(1168, '+91', '8920738286', '3793', '2024-10-30 19:24:53', 1),
(1169, '+91', '9840947370', '6857', '2024-11-04 01:09:34', 1),
(1170, '+91', '8074602192', '3167', '2024-11-12 10:26:49', 1),
(1171, '+91', '8520083022', '5787', '2024-12-09 22:54:49', 1),
(1172, '+91', '8919497937', '9769', '2024-12-16 16:38:03', 1),
(1173, '+91', '8919497937', '2764', '2024-12-16 16:38:11', 1),
(1174, '+91', '9542108971', '7283', '2024-12-16 16:38:24', 1),
(1175, '+91', '8919497937', '4182', '2024-12-16 16:40:34', 1),
(1176, '+91', '8465832749', '9826', '2024-12-23 07:44:32', 1),
(1177, '+91', '7338401189', '7788', '2024-12-30 12:42:38', 1),
(1178, '+91', '7338401189', '8829', '2024-12-30 12:43:00', 1),
(1179, '+91', '7338401189', '5936', '2024-12-30 12:43:04', 1),
(1180, '+91', '7338401189', '2289', '2024-12-30 12:43:32', 1),
(1181, '+91', '7338401189', '9925', '2024-12-30 12:44:34', 1),
(1182, '+91', '9121219946', '3622', '2024-12-30 18:04:56', 1),
(1183, '+91', '9121219946', '6216', '2024-12-30 18:05:02', 1),
(1184, '+91', '9121219946', '5126', '2024-12-30 18:05:18', 1),
(1185, '+91', '9121219946', '2871', '2024-12-30 18:05:23', 1),
(1186, '+91', '8074602192', '8935', '2025-01-01 19:15:50', 1),
(1187, '+91', '8074602192', '2426', '2025-01-01 19:15:55', 1),
(1188, '+91', '8074602192', '3868', '2025-01-01 19:16:28', 1),
(1189, '+91', '9628423580', '8498', '2025-01-01 21:01:10', 1),
(1190, '+91', '9628423580', '2369', '2025-01-01 21:01:14', 1),
(1191, '+91', '9628423580', '6296', '2025-01-01 21:01:21', 1),
(1192, '+91', '9628423580', '5147', '2025-01-01 21:01:39', 1),
(1193, '+91', '9628423580', '4941', '2025-01-01 21:01:42', 1),
(1194, '+91', '9628423580', '4159', '2025-01-01 21:01:42', 1),
(1195, '+91', '9628423580', '1364', '2025-01-01 21:01:42', 1),
(1196, '+91', '9628423580', '7589', '2025-01-01 21:01:43', 1),
(1197, '+91', '9628423580', '8119', '2025-01-01 21:01:43', 1),
(1198, '+91', '9628423580', '2956', '2025-01-01 21:01:44', 1),
(1199, '+91', '9628423580', '2982', '2025-01-01 21:01:45', 1),
(1200, '+91', '9628423580', '9114', '2025-01-01 21:02:07', 1),
(1201, '+91', '9628423580', '9458', '2025-01-01 21:02:40', 1),
(1202, '+91', '9628423580', '9776', '2025-01-01 21:07:19', 1),
(1203, '+91', '9628423580', '4739', '2025-01-01 21:29:40', 1),
(1204, '+91', '9628423580', '2843', '2025-01-01 23:30:56', 1),
(1205, '+91', '9628423580', '4981', '2025-01-02 13:03:52', 1),
(1206, '+91', '9701937744', '0342', '2025-01-10 20:05:42', 1),
(1207, '+91', '9701937744', '0342', '2025-01-10 20:06:03', 1),
(1208, '+91', '9701937744', '0342', '2025-01-10 20:06:26', 1),
(1209, '+91', '9701937744', '0342', '2025-01-10 20:07:42', 1),
(1210, '+91', '9701937744', '0342', '2025-01-10 20:08:03', 1),
(1211, '+91', '9701937744', '0342', '2025-01-10 20:08:24', 1),
(1212, '+91', '9701937744', '0342', '2025-01-11 07:29:42', 1),
(1213, '+91', '9701937744', '0342', '2025-01-11 07:30:03', 1),
(1214, '+91', '9701937744', '0342', '2025-01-11 07:30:52', 1),
(1215, '+91', '8074602192', '1316', '2025-01-22 16:13:25', 1),
(1216, '+91', '7289037479', '2533', '2025-01-26 11:36:19', 1),
(1217, '+91', '9866061624', '1673', '2025-01-29 11:50:22', 1),
(1218, '+91', '9866061624', '8945', '2025-01-29 11:53:39', 1),
(1219, '+91', '9182153224', '6988', '2025-01-29 12:09:59', 1),
(1220, '+91', '9182153224', '9133', '2025-01-29 12:10:07', 1),
(1221, '+91', '7729867647', '5261', '2025-01-29 14:47:12', 1),
(1222, '+91', '9182153224', '4857', '2025-01-29 15:00:50', 1),
(1223, '+91', '7729867647', '9761', '2025-01-29 15:20:40', 1),
(1224, '+91', '8074602192', '3686', '2025-01-29 15:33:42', 1),
(1225, '+91', '9182153224', '4494', '2025-01-29 16:10:52', 1),
(1226, '+91', '8074602192', '3442', '2025-01-29 16:20:58', 1),
(1227, '+91', '9182145322', '2142', '2025-01-29 16:35:11', 1),
(1228, '+91', '9182153224', '7169', '2025-01-29 16:35:27', 1),
(1229, '+91', '9182153224', '3741', '2025-01-29 16:36:16', 1),
(1230, '+91', '8074602192', '9436', '2025-01-29 16:41:42', 1),
(1231, '+91', '9182153224', '8335', '2025-01-29 18:15:29', 1),
(1232, '+91', '7330700230', '7836', '2025-01-29 18:18:56', 1),
(1233, '+91', '8074602192', '2344', '2025-01-30 09:32:53', 1),
(1234, '+91', '8074602192', '5618', '2025-01-30 09:48:34', 1),
(1235, '+91', '8074602192', '7614', '2025-01-30 09:57:41', 1),
(1236, '+91', '8074602192', '1835', '2025-01-30 09:58:48', 1),
(1237, '+91', '9182153224', '8363', '2025-01-30 10:09:06', 1),
(1238, '+91', '9182153224', '3187', '2025-01-30 10:39:40', 1),
(1239, '+91', '9182153224', '7615', '2025-01-30 10:41:48', 1),
(1240, '+91', '7729867647', '3821', '2025-01-30 19:18:12', 1),
(1241, '+91', '9129876417', '1793', '2025-02-04 11:46:46', 1),
(1242, '+91', '9129876417', '4262', '2025-02-04 12:14:56', 1),
(1243, '+91', '9129876417', '5828', '2025-02-04 12:15:43', 1),
(1244, '+91', '9347708237', '9151', '2025-02-06 11:05:32', 1),
(1245, '+91', '9347708237', '1197', '2025-02-06 11:05:59', 1),
(1246, '+91', '9963307946', '5419', '2025-02-06 12:21:47', 1),
(1247, '+91', '8074602192', '5499', '2025-02-10 10:57:29', 1),
(1248, '+91', '9701937744', '0342', '2025-02-10 11:22:40', 1),
(1249, '+91', '9701937744', '0342', '2025-02-10 11:23:47', 1),
(1250, '+91', '9701937744', '0342', '2025-02-10 11:24:54', 1),
(1251, '+91', '9701937744', '0342', '2025-02-10 15:52:58', 1),
(1252, '+91', '8074602192', '1239', '2025-02-10 16:11:42', 1),
(1253, '+91', '8074602192', '7234', '2025-02-10 16:15:42', 1),
(1254, '+91', '8074602192', '6181', '2025-02-10 16:17:48', 1),
(1255, '+91', '8074602192', '6713', '2025-02-10 16:22:15', 1),
(1256, '+91', '9701937744', '0342', '2025-02-10 17:11:04', 1),
(1257, '+91', '9701937744', '0342', '2025-02-10 17:13:00', 1),
(1258, '+91', '8074602192', '9493', '2025-02-10 17:44:49', 1),
(1259, '+91', '9182153224', '4518', '2025-02-10 18:19:01', 1),
(1260, '+91', '8074602192', '1296', '2025-02-10 18:45:47', 1),
(1261, '+91', '8074602192', '9681', '2025-02-10 19:25:17', 1),
(1262, '+91', '9182153224', '5276', '2025-02-11 09:11:49', 1),
(1263, '+91', '9701937744', '0342', '2025-02-11 10:06:43', 1),
(1264, '+91', '9701937744', '0342', '2025-02-11 10:07:50', 1),
(1265, '+91', '9701937744', '0342', '2025-02-11 10:08:55', 1),
(1266, '+91', '8074602192', '6838', '2025-02-11 10:38:07', 1),
(1267, '+91', '7330700230', '4352', '2025-02-11 10:48:26', 1),
(1268, '+91', '8074602192', '1899', '2025-02-12 09:31:57', 1),
(1269, '+91', '8074602192', '8734', '2025-02-12 10:16:16', 1),
(1270, '+91', '8074602192', '4544', '2025-02-14 09:45:47', 1),
(1271, '+91', '8074694632', '9786', '2025-02-19 10:56:10', 1),
(1272, '+91', '9182153224', '6324', '2025-02-19 11:40:00', 1),
(1273, '+91', '9182153224', '8437', '2025-02-19 11:59:15', 1),
(1274, '+91', '9182153224', '1528', '2025-02-19 12:01:01', 1),
(1275, '+91', '8074602192', '5762', '2025-02-19 17:14:16', 1),
(1276, '+91', '8074602192', '6722', '2025-02-19 17:18:44', 1),
(1277, '+91', '9963307946', '3968', '2025-02-19 19:47:28', 1),
(1278, '+91', '8074694632', '1831', '2025-02-20 09:46:19', 1),
(1279, '+91', '8074602192', '6257', '2025-02-20 09:47:18', 1),
(1280, '+91', '9701937744', '0342', '2025-02-20 13:41:33', 1),
(1281, '+91', '9182153224', '4117', '2025-02-20 13:44:27', 1),
(1282, '+91', '9121219946', '6325', '2025-02-20 21:21:46', 1),
(1283, '+91', '8074602192', '8765', '2025-02-21 09:39:17', 1),
(1284, '+91', '9182153224', '6781', '2025-02-21 09:59:08', 1),
(1285, '+91', '9182153224', '7636', '2025-02-21 10:10:08', 1),
(1286, '+91', '9182153224', '9825', '2025-02-21 10:10:41', 1),
(1287, '+91', '9701937744', '0342', '2025-02-21 10:17:45', 1),
(1288, '+91', '9182153224', '4993', '2025-02-21 10:18:31', 1),
(1289, '+91', '9182153224', '9376', '2025-02-21 10:29:52', 1),
(1290, '+91', '8074602192', '4191', '2025-02-21 10:30:53', 1),
(1291, '+91', '9182153224', '2691', '2025-02-21 10:58:20', 1),
(1292, '+91', '8074073264', '2812', '2025-02-21 11:00:51', 1),
(1293, '+91', '9182153224', '6494', '2025-02-21 11:07:08', 1),
(1294, '+91', '9182153224', '6997', '2025-02-21 11:08:24', 1),
(1295, '+91', '9182153224', '8666', '2025-02-21 11:22:24', 1),
(1296, '+91', '9182153224', '9573', '2025-02-21 11:24:55', 1),
(1297, '+91', '8074602192', '8527', '2025-02-21 12:58:05', 1),
(1298, '+91', '8074602192', '9754', '2025-02-21 12:59:00', 1),
(1299, '+91', '9182153224', '9681', '2025-02-21 22:01:19', 1),
(1300, '+91', '8074602192', '4652', '2025-02-22 09:24:59', 1),
(1301, '+91', '9182153224', '9126', '2025-02-22 10:38:25', 1),
(1302, '+91', '8074602192', '1125', '2025-02-22 10:41:50', 1),
(1303, '+91', '9354185001', '6775', '2025-02-22 10:42:49', 1),
(1304, '+91', '9182153224', '9425', '2025-02-22 10:45:20', 1),
(1305, '+91', '9182153224', '1822', '2025-02-22 10:46:02', 1),
(1306, '+91', '9182153224', '8515', '2025-02-22 10:58:23', 1),
(1307, '+91', '9182153224', '4753', '2025-02-22 11:33:19', 1),
(1308, '+91', '9182153224', '4772', '2025-02-22 12:15:52', 1),
(1309, '+91', '9182153224', '1431', '2025-02-22 12:38:50', 1),
(1310, '+91', '9701937744', '0342', '2025-02-22 13:05:04', 1),
(1311, '+91', '9701937744', '0342', '2025-02-22 13:06:20', 1),
(1312, '+91', '9701937744', '0342', '2025-02-22 15:06:08', 1),
(1313, '+91', '9182153224', '5325', '2025-02-22 15:16:20', 1),
(1314, '+91', '8074602192', '9591', '2025-02-22 15:25:33', 1),
(1315, '+91', '9182153224', '7765', '2025-02-22 15:26:25', 1),
(1316, '+91', '9182153224', '2128', '2025-02-22 15:30:02', 1),
(1317, '+91', '9701937744', '0342', '2025-02-22 16:30:28', 1),
(1318, '+91', '9701937744', '0342', '2025-02-22 19:06:41', 1),
(1319, '+91', '9701937744', '0342', '2025-02-22 19:08:50', 1),
(1320, '+91', '8074602192', '4139', '2025-02-24 09:08:05', 1),
(1321, '+91', '9182153224', '6691', '2025-02-24 09:59:02', 1),
(1322, '+91', '8074694632', '6388', '2025-02-24 10:07:40', 1),
(1323, '+91', '9182153224', '7848', '2025-02-24 10:38:54', 1),
(1324, '+91', '9182153224', '5688', '2025-02-24 11:07:23', 1),
(1325, '+91', '8074694632', '5769', '2025-02-24 17:12:28', 1),
(1326, '+91', '9701937744', '0342', '2025-02-24 18:41:48', 1),
(1327, '+91', '9701937744', '0342', '2025-02-25 03:06:25', 1),
(1328, '+91', '9182153224', '9269', '2025-02-25 09:41:49', 1),
(1329, '+91', '8074602192', '8798', '2025-03-10 16:43:50', 1),
(1330, '+91', '7331101218', '7455', '2025-03-17 15:45:35', 1),
(1331, '+91', '9797647653', '7546', '2025-03-21 12:21:46', 1),
(1332, '+91', '9797647653', '5776', '2025-03-21 12:22:20', 1),
(1333, '+91', '7800233196', '3257', '2025-03-22 22:04:02', 1),
(1334, '+91', '8074694632', '2622', '2025-03-25 11:36:57', 1),
(1335, '+91', '9701937744', '0342', '2025-04-05 14:42:46', 1),
(1336, '+91', '9701937744', '0342', '2025-04-05 14:43:19', 1),
(1337, '+91', '9432833531', '4313', '2025-04-08 22:46:57', 1),
(1338, '+91', '9668838230', '4475', '2025-05-11 13:04:47', 1),
(1339, '+91', '9011539903', '2186', '2025-05-12 11:15:29', 1),
(1340, '+91', '9920100535', '5653', '2025-05-14 07:48:19', 1),
(1341, '+91', '9920100535', '2499', '2025-05-14 07:49:24', 1),
(1342, '+91', '9920100535', '5271', '2025-05-14 07:50:30', 1),
(1343, '+91', '9920100535', '6697', '2025-05-14 07:53:35', 1),
(1344, '+91', '9920100535', '1466', '2025-05-14 07:54:36', 1),
(1345, '+91', '9920100535', '9568', '2025-05-14 07:56:02', 1),
(1346, '+91', '9920100535', '4199', '2025-05-14 10:19:59', 1),
(1347, '+91', '9791136583', '3539', '2025-05-14 11:06:39', 1),
(1348, '+91', '9791136583', '7767', '2025-05-14 11:07:22', 1),
(1349, '+91', '9791136583', '4774', '2025-05-14 11:08:22', 1),
(1350, '+91', '9791136583', '3589', '2025-05-14 11:08:46', 1),
(1351, '+91', '9791136583', '8694', '2025-05-14 11:09:18', 1),
(1352, '+91', '9645924728', '1529', '2025-05-15 00:59:57', 1),
(1353, '+91', '9645924728', '7694', '2025-05-15 01:00:58', 1),
(1354, '+91', '9645924728', '6774', '2025-05-15 01:01:19', 1),
(1355, '+91', '9061230086', '2717', '2025-05-15 08:39:22', 1),
(1356, '+91', '9061230086', '3494', '2025-05-15 08:39:59', 1),
(1357, '+91', '9061230086', '3994', '2025-05-15 08:41:12', 1),
(1358, '+91', '9061230086', '6745', '2025-05-15 08:41:50', 1),
(1359, '+91', '9061230086', '5462', '2025-05-15 08:42:06', 1),
(1360, '+91', '9061230086', '8869', '2025-05-15 08:43:04', 1),
(1361, '+91', '9562775269', '4526', '2025-05-15 08:44:09', 1),
(1362, '+91', '9562775269', '6591', '2025-05-15 08:44:32', 1),
(1363, '+91', '9061230086', '4696', '2025-05-15 08:45:26', 1),
(1364, '+91', '9061230086', '6464', '2025-05-15 08:45:49', 1),
(1365, '+91', '9390198998', '7176', '2025-05-19 15:42:28', 1),
(1366, '+91', '9390198998', '4362', '2025-05-19 15:43:40', 1),
(1367, '+91', '9193812828', '2996', '2025-05-21 08:24:25', 1),
(1368, '+91', '9381282894', '6484', '2025-05-21 08:24:47', 1),
(1369, '+91', '9381282894', '9394', '2025-05-21 08:25:09', 1),
(1370, '+91', '9381282894', '5289', '2025-05-21 08:25:35', 1),
(1371, '+91', '9381282894', '2111', '2025-05-21 08:25:49', 1),
(1372, '+91', '9381282894', '4487', '2025-05-21 08:27:35', 1),
(1373, '+91', '9381282894', '4269', '2025-05-21 08:28:13', 1),
(1374, '+91', '9381282894', '2929', '2025-05-21 15:53:10', 1),
(1375, '+91', '9022824503', '8635', '2025-05-29 11:11:14', 1),
(1376, '+91', '9022824503', '2937', '2025-05-29 11:11:53', 1),
(1377, '+91', '9022824503', '2769', '2025-05-29 11:12:23', 1),
(1378, '+91', '9022824503', '3853', '2025-05-29 11:13:38', 1),
(1379, '+91', '9022824503', '6727', '2025-05-29 11:29:27', 1),
(1380, '+91', '9022824503', '5987', '2025-06-01 18:59:00', 1),
(1381, '+91', '9022824503', '2144', '2025-06-01 19:00:45', 1),
(1382, '+91', '9022824503', '9317', '2025-06-01 19:01:34', 1),
(1383, '+91', '9022824503', '3376', '2025-06-01 19:01:47', 1),
(1384, '+91', '9022824503', '9859', '2025-06-01 19:01:47', 1),
(1385, '+91', '7729867647', '6494', '2025-06-04 13:28:14', 1),
(1386, '+91', '7729867647', '4425', '2025-06-04 13:29:21', 1),
(1387, '+91', '9603853474', '3595', '2025-06-04 16:39:20', 1),
(1388, '+91', '9737884295', '1913', '2025-06-22 14:47:53', 1),
(1389, '+91', '7678201205', '1755', '2025-06-26 15:12:57', 1),
(1390, '+91', '9963307946', '5914', '2025-06-30 14:25:45', 1),
(1391, '+91', '9392148592', '2995', '2025-07-04 23:05:32', 1),
(1392, '+91', '7330700230', '1567', '2025-07-31 14:14:40', 1),
(1393, '+91', '9010408899', '9958', '2025-07-31 22:44:59', 1),
(1394, '+91', '6300876018', '9295', '2025-08-08 07:08:18', 1),
(1395, '+91', '6300876018', '4249', '2025-08-08 07:16:32', 1),
(1396, '+91', '8825783812', '7871', '2025-08-14 10:44:53', 1),
(1397, '+91', '8825783812', '3756', '2025-08-14 10:45:14', 1),
(1398, '+91', '8825783812', '9473', '2025-08-14 10:45:47', 1),
(1399, '+91', '8825783812', '2498', '2025-08-20 15:31:59', 1),
(1400, '+91', '8825783812', '1277', '2025-08-20 15:34:32', 1),
(1401, '+91', '9390198998', '9547', '2025-09-08 09:51:32', 1),
(1402, '+91', '7330700230', '1236', '2025-09-22 11:09:19', 1),
(1403, '+91', '7330700230', '3212', '2025-09-22 11:09:42', 1),
(1404, '+91', '9701937744', '0342', '2025-10-25 23:29:21', 1),
(1405, '+91', '9701937744', '0342', '2025-10-25 23:31:34', 1),
(1406, '+91', '9701937744', '0342', '2025-10-25 23:31:49', 1),
(1407, '+91', '7330700230', '9381', '2025-10-27 10:34:57', 1),
(1408, '+91', '7330700230', '8216', '2025-10-27 18:30:26', 1),
(1409, '+91', '7330700230', '5863', '2025-10-27 18:30:36', 1),
(1410, '+91', '9390198998', '6296', '2025-10-28 11:18:55', 1),
(1411, '+91', '7330700230', '2456', '2025-10-28 11:40:03', 1),
(1412, '+91', '7330700230', '3561', '2025-10-28 11:51:55', 1),
(1413, '+91', '7330700230', '2995', '2025-10-28 12:27:31', 1),
(1414, '+91', '7330700230', '1665', '2025-10-28 14:36:12', 1),
(1415, '+91', '7330700230', '1418', '2025-10-28 14:36:29', 1),
(1416, '+91', '9390198998', '8353', '2025-10-28 14:52:45', 1),
(1417, '+91', '7330700230', '5631', '2025-10-28 18:10:38', 1),
(1418, '+91', '7330700230', '6719', '2025-10-28 19:19:11', 1),
(1419, '+91', '7330700230', '1621', '2025-10-29 09:28:49', 1),
(1420, '+91', '7330700230', '4733', '2025-10-29 09:48:34', 1),
(1421, '+91', '9912804595', '5531', '2025-10-29 10:53:16', 1),
(1422, '+91', '7330700230', '4632', '2025-10-29 11:52:44', 1),
(1423, '+91', '9390198998', '5767', '2025-10-29 11:53:49', 1),
(1424, '+91', '7330700230', '4975', '2025-10-29 18:16:21', 1),
(1425, '+91', '7330700230', '2474', '2025-10-29 18:24:05', 1),
(1426, '+91', '7330700230', '1414', '2025-10-30 11:24:15', 1),
(1427, '+91', '7330700230', '4763', '2025-10-30 15:53:40', 1),
(1428, '+91', '7330700230', '4971', '2025-10-30 15:53:55', 1),
(1429, '+91', '9390198998', '6377', '2025-10-31 15:20:15', 1),
(1430, '+91', '7330700230', '5359', '2025-10-31 16:05:09', 1),
(1431, '+91', '7330700230', '5836', '2025-10-31 16:21:09', 1),
(1432, '+91', '7330700230', '4478', '2025-11-03 11:43:48', 1),
(1433, '+91', '7330700230', '6693', '2025-11-03 12:06:18', 1),
(1434, '+91', '7330700230', '9297', '2025-11-03 12:18:58', 1),
(1435, '+91', '7330700230', '3991', '2025-11-03 12:23:24', 1),
(1436, '+91', '7330700230', '1748', '2025-11-03 12:45:41', 1),
(1437, '+91', '7330700230', '3156', '2025-11-03 12:48:28', 1),
(1438, '+91', '7330700230', '9813', '2025-11-03 13:04:26', 1),
(1439, '+91', '9390198998', '8734', '2025-11-03 15:23:02', 1),
(1440, '+91', '7330700230', '6227', '2025-11-03 15:35:59', 1),
(1441, '+91', '9390198998', '6933', '2025-11-03 15:47:55', 1),
(1442, '+91', '7330700230', '8338', '2025-11-03 15:56:48', 1),
(1443, '+91', '9912804595', '4987', '2025-11-03 17:18:14', 1),
(1444, '+91', '7330700230', '8725', '2025-11-03 17:21:29', 1),
(1445, '+91', '9912804595', '2687', '2025-11-03 17:46:37', 1),
(1446, '+91', '9390198988', '6419', '2025-11-03 18:03:46', 1),
(1447, '+91', '9390198998', '3346', '2025-11-03 18:04:56', 1),
(1448, '+91', '9390198998', '7833', '2025-11-03 20:00:53', 1),
(1449, '+91', '7330700230', '4498', '2025-11-04 11:10:18', 1),
(1450, '+91', '7330700230', '9769', '2025-11-04 11:16:42', 1),
(1451, '+91', '7330700230', '1229', '2025-11-04 11:37:05', 1),
(1452, '+91', '9390198998', '4699', '2025-11-04 14:22:52', 1),
(1453, '+91', '9390198998', '3377', '2025-11-04 14:23:17', 1),
(1454, '+91', '9390198998', '1285', '2025-11-04 16:37:09', 1),
(1455, '+91', '9912804595', '1925', '2025-11-04 17:07:19', 1),
(1456, '+91', '7330700230', '2135', '2025-11-05 10:16:40', 1),
(1457, '+91', '9390198998', '3238', '2025-11-05 10:17:30', 1),
(1458, '+91', '9390198998', '6225', '2025-11-11 18:12:26', 1),
(1459, '+91', '9390198998', '3812', '2025-11-11 18:13:40', 1),
(1460, '+91', '9390198998', '4983', '2025-11-11 18:15:09', 1),
(1461, '+91', '9390198998', '7981', '2025-11-12 10:44:26', 1),
(1462, '+91', '7330700230', '7257', '2025-11-12 11:06:34', 1),
(1463, '+91', '8074694632', '8715', '2025-11-12 13:53:21', 1),
(1464, '+91', '8074694632', '9542', '2025-11-12 14:49:17', 1),
(1465, '+91', '7330700230', '4124', '2025-11-12 14:52:28', 1),
(1466, '+91', '9912804595', '4619', '2025-11-12 16:17:17', 1),
(1467, '+91', '7330700230', '4428', '2025-11-17 10:44:20', 1),
(1468, '+91', '9390198998', '1865', '2025-12-08 16:04:47', 1),
(1469, '+91', '8264831842', '9736', '2025-12-11 20:26:53', 1),
(1470, '+91', '8264831842', '9231', '2025-12-11 20:29:01', 1),
(1471, '+91', '8264831842', '3659', '2025-12-11 20:30:07', 1),
(1472, '+91', '8264831842', '1614', '2025-12-11 20:30:26', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tb_post_comments`
--

CREATE TABLE `tb_post_comments` (
  `post_comment_id` int NOT NULL,
  `post_id` int NOT NULL,
  `user_id` int NOT NULL,
  `comment` text,
  `category_id` int NOT NULL,
  `sub_category_id` int NOT NULL,
  `created_datetime` datetime NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_post_likes`
--

CREATE TABLE `tb_post_likes` (
  `post_like_id` int NOT NULL,
  `post_id` int NOT NULL,
  `user_id` int NOT NULL,
  `category_id` int DEFAULT NULL,
  `sub_category_id` int DEFAULT NULL,
  `created_time` datetime NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_privacy_policy`
--

CREATE TABLE `tb_privacy_policy` (
  `id` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` longtext NOT NULL,
  `status` tinyint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_privacy_policy`
--

INSERT INTO `tb_privacy_policy` (`id`, `title`, `description`, `status`) VALUES
(1, 'Privacy Policy', '<p></p><p style=\"text-align: justify; \">Privacy Policy</p><div style=\"text-align: justify;\">Welcome to Ur Career! Your privacy is of atmost importance to us.</div><p></p><p style=\"text-align: justify; \">This Privacy Policy outlines\nhow we collect, use, disclose, and protect your personal information when you use our\ninnovative online job search platform.\n</p><p style=\"text-align: justify; \">1. Information We Collect:\na. User-Provided Information: When you create an account on Ur Career, we collect information\nsuch as your name, email address, and other details provided during the registration process.\nb. Content: We collect information you provide, including resumes, cover letters, and job\npostings.\nc. Automatically Collected Information: We may collect information about your device, browser,\nIP address, and usage patterns through cookies and similar technologies.\n</p><p style=\"text-align: justify; \"><span style=\"font-size: 14px;\">2. How We Use Your Information:</span></p><p style=\"text-align: justify; \"><span style=\"font-size: 14px;\">a. Personalization: We use your information to personalize your experience on Ur Career,</span></p><p style=\"text-align: justify; \"><span style=\"font-size: 14px;\">providing relevant job suggestions and content.</span></p><p style=\"text-align: justify; \"><span style=\"font-size: 14px;\">b. Communication: We may use your contact information to send you relevant updates,</span></p><p style=\"text-align: justify; \"><span style=\"font-size: 14px;\">newsletters, or notifications related to your account.</span></p><p style=\"text-align: justify; \"><span style=\"font-size: 14px;\">c. Analytics: We analyze user behavior to improve the functionality and user experience of our</span></p><p style=\"text-align: justify; \"><span style=\"font-size: 14px;\">platform.</span></p><p style=\"text-align: justify; \">3. Information Sharing:\na. With Employers: Job seekers profiles and information are shared with employers when they\napply for a job. b. With Third Parties: We may share non-personal, aggregated data with third parties for\nanalytics and business purposes.\nc. Legal Compliance: We may disclose information to comply with legal requirements or respond\nto lawful requests.\n</p><p style=\"text-align: justify; \">4. Data Security:\na. We implement industry-standard security measures to protect your information from\nunauthorized access, disclosure, alteration, and destruction.\nb. Despite our efforts, no method of transmission over the internet or electronic storage is\ncompletely secure; therefore, we cannot guarantee absolute security.\n</p><p style=\"text-align: justify; \">5. Third-Party Links:\nUr Career may contain links to third-party websites. We are not responsible for the privacy\npractices or content of these external sites. Please review their privacy policies before providing\nany personal information. </p><p style=\"text-align: justify; \">6. Access and Control:\na. You can review and update your account information at any time.\nb. You have the right to request the deletion of your account and personal information, subject\nto legal and contractual obligations. </p><p style=\"text-align: justify; \">7. Changes to the Privacy Policy:\nUr Career reserves the right to update and modify this Privacy Policy. We will notify users of any\nmaterial changes, and continued use of the platform constitutes acceptance of the updated\npolicy. </p><p></p><div style=\"text-align: justify;\">8.&nbsp;Children Privacy:</div><div style=\"text-align: justify;\"><span style=\"font-size: 14px;\">Ur Career is not intended for individuals under the age of 16. We do not knowingly collect or&nbsp;</span>solicit personal information from children.</div><div style=\"text-align: justify; \"><span style=\"font-size: 14px;\">9. Contact Us:</span></div><div style=\"text-align: justify;\"><span style=\"font-size: 14px;\">If you have questions or concerns about our Privacy Policy, please contact us at</span></div><div style=\"text-align: justify;\"><span style=\"font-size: 14px;\">[support@urcareer.co.in].</span></div><p></p>', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tb_private_jobs`
--

CREATE TABLE `tb_private_jobs` (
  `private_job_id` int NOT NULL,
  `user_id` int NOT NULL,
  `job_title` varchar(255) NOT NULL,
  `job_description` text NOT NULL,
  `display_image` varchar(255) NOT NULL,
  `qualification_ids` varchar(255) NOT NULL,
  `job_type` enum('Full Time','Part Time','Contract Based') NOT NULL,
  `no_of_vacancies` int NOT NULL,
  `job_location` varchar(255) NOT NULL,
  `category_id` int NOT NULL,
  `sub_category_id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone_number` varchar(255) NOT NULL,
  `employer_name` varchar(255) NOT NULL,
  `created_datetime` datetime NOT NULL,
  `modified_time` datetime DEFAULT NULL,
  `status` tinyint NOT NULL DEFAULT '0' COMMENT '0-pending/1-approve/2-rejected'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_private_jobs`
--

INSERT INTO `tb_private_jobs` (`private_job_id`, `user_id`, `job_title`, `job_description`, `display_image`, `qualification_ids`, `job_type`, `no_of_vacancies`, `job_location`, `category_id`, `sub_category_id`, `name`, `phone_number`, `employer_name`, `created_datetime`, `modified_time`, `status`) VALUES
(2, 22, 'DGM Retailers operationa', 'Any one from Telangana, Andhra ', '202409041331200.jpg', '4', 'Full Time', 0, 'Hyderabad, Telangana, India', 2, 17, '', '', '', '2024-09-04 13:31:20', '2024-09-04 08:17:19', 1),
(3, 1, 'Data analyst', 'We’re on the lookout for talented professionals to join our team in the following roles:\n\nData Analyst for Command Centre\nManager / Sr. Manager - Service Excellence (Command Centre)\nManager - Biomedical Procurement\nManager - Laboratory Procurement\n\nIf you’re passionate about making an impact in healthcare, we want to hear from you!', '202409041710060.jpg', '5', 'Full Time', 0, 'Bengaluru, Karnataka, India', 2, 16, '', '', '', '2024-09-04 17:10:06', '2024-09-10 09:15:01', 1),
(4, 22, 'Senior HR Executive ', '2 to 4 years of experience in payroll and statutory compliance is required \n\n', '202409101207320.jpg', '10', 'Full Time', 0, 'Ernakulam, Kerala, India', 2, 22, '', '', '', '2024-09-10 12:07:32', '2024-09-10 09:15:10', 1),
(6, 468, ' Service Desk (Technical support)', 'Qualification:* BTech (All Branches)\n\n*Experience:* Freshers / 6 months to 1 year\n\n*Walkin Date:* 19th to 20th September 2024 \n\n*Walkin Time:* 11.00 AM to 2.00 PM\n\n*More Details:* https://tinyurl.com/42ys8kd8 \n', '202409181226000.jpg', '13', 'Full Time', 0, 'Hyderabad ', 2, 20, '', '', '', '2024-09-19 09:44:20', '2024-09-19 09:44:20', 1),
(7, 468, 'Document Review Analyst', 'We\'re Hiring Document Review Analyst.\nHybrid work Model ', '202409181432590.jpg', '13', 'Full Time', 0, 'Hyderabad ', 2, 16, '', '', '', '2024-09-18 14:32:59', '2024-09-18 11:47:50', 1),
(9, 1, 'Data entry specialist ', 'We\'re on the lookout for a talented Data Entry Specialist to join our team at Flexisoft Solutions! If you have a passion for working with data and are proficient in MS-Excel, then this is the perfect opportunity for you. As a Data Entry Specialist, you will play a crucial', '202410040930530.png', '2', 'Part Time', 0, 'HITEC City, Hyderabad, Telangana 500081, India', 2, 13, '', '', '', '2024-10-04 09:30:53', '2025-10-28 10:50:33', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tb_private_job_qualification`
--

CREATE TABLE `tb_private_job_qualification` (
  `pjq_id` int NOT NULL,
  `private_job_id` int NOT NULL,
  `qualification_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_private_job_qualification`
--

INSERT INTO `tb_private_job_qualification` (`pjq_id`, `private_job_id`, `qualification_id`) VALUES
(1, 1, 2),
(2, 1, 2),
(3, 2, 4),
(4, 3, 5),
(5, 4, 10),
(6, 5, 5),
(7, 5, 13),
(8, 6, 13),
(9, 7, 13),
(10, 8, 5),
(11, 9, 2),
(12, 10, 6),
(13, 10, 5),
(14, 11, 3),
(15, 12, 3),
(16, 13, 7),
(17, 14, 3),
(18, 15, 2),
(19, 16, 6),
(20, 17, 2),
(21, 18, 5),
(22, 19, 6),
(23, 20, 6),
(24, 21, 2);

-- --------------------------------------------------------

--
-- Table structure for table `tb_qualifications`
--

CREATE TABLE `tb_qualifications` (
  `qualification_id` int NOT NULL,
  `qualification_name` varchar(255) NOT NULL,
  `category_id` int NOT NULL,
  `sub_category_id` int NOT NULL,
  `created_datetime` datetime NOT NULL,
  `status` tinyint NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_qualifications`
--

INSERT INTO `tb_qualifications` (`qualification_id`, `qualification_name`, `category_id`, `sub_category_id`, `created_datetime`, `status`) VALUES
(2, 'SSC', 1, 1, '2021-07-14 13:58:47', 1),
(3, 'INTERMEDIATE', 1, 1, '2021-07-28 12:53:49', 1),
(4, 'DEGREE', 2, 19, '2021-10-29 13:06:17', 1),
(5, 'BE/B.TECH', 2, 25, '2021-11-02 06:44:05', 1),
(6, 'MCA', 2, 25, '2021-11-02 06:44:28', 1),
(7, 'MTECH', 1, 1, '2021-11-03 05:22:14', 1),
(10, 'MBA', 2, 19, '2021-12-16 06:23:55', 1),
(13, 'GRADUATION', 1, 12, '2022-03-17 10:28:52', 1),
(14, 'POST GRADUATION', 1, 12, '2023-06-01 10:25:52', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tb_questionnaire`
--

CREATE TABLE `tb_questionnaire` (
  `questionnaire_id` int NOT NULL,
  `user_id` int NOT NULL,
  `description` mediumtext,
  `display_image` varchar(255) NOT NULL,
  `category_id` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `job_location` varchar(255) NOT NULL,
  `url` varchar(255) NOT NULL,
  `is_seen` tinyint NOT NULL COMMENT 'is_seen=1,Unseen=0',
  `sub_category_id` int NOT NULL,
  `created_datetime` datetime NOT NULL,
  `modified_time` datetime DEFAULT NULL,
  `status` tinyint DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_questionnaire`
--

INSERT INTO `tb_questionnaire` (`questionnaire_id`, `user_id`, `description`, `display_image`, `category_id`, `title`, `job_location`, `url`, `is_seen`, `sub_category_id`, `created_datetime`, `modified_time`, `status`) VALUES
(1, 1, 'The questionnaire method is when the  create questions for employees to answer  about their jobs. They often ask the employee\'s managers and others on the team about their perceptions of the role to identify any gaps between expectations.', '20240930190722.png', 8, 'Project analysis questionnaire ', 'Kukatpally, Hyderabad, Telangana, India', 'https://www.indeed.com/career-advice/interviewing/job-analysis-interview-questions', 0, 97, '2024-09-30 19:07:22', '2025-11-03 06:06:30', 2),
(2, 1, 'HEC survey questionnaire used in the application for data collection were obtained from Quality Enhancement Cell (QEC), BUET Khuzdar which has been designed by Quality Assurance (QA) division of Higher Education Commission (HEC', '20241001201711.png', 8, 'HEC Survey Questionnaire \n\n', 'Hyderabad, Telangana, India', 'https://www.researchgate.net/figure/HEC-Survey-Questionnaire-9_fig2_335927617', 0, 47, '2024-10-01 20:17:11', '2024-10-01 14:57:14', 1),
(3, 468, 'To what extent do you trust AI to make critical business decisions?\n\na) Fully trust AI\nb) Somewhat trust AI\nc) Prefer human decision-making\nd) Not sure', '20241004133126.jpg', 8, 'AI in decision making', 'Hyderabad ', 'https://kpmg.com/xx/en/our-insights/ai-and-technology/trust-in-artificial-intelligence.html', 0, 47, '2024-10-04 13:31:26', '2024-10-08 05:04:33', 1),
(6, 1, 'Questionnaires can be used to collect quantitative and/or qualitative information often ask the employee\'s managers and others on the team about their perceptions of the role to identify', '20241008191742.png', 8, 'Methods of job analysis ', 'Hyderabad, Telangana, India', 'https://www.indeed.com/career-advice/career-development/methods-of-job-analysis#:~:text=The%20questionnaire%20method%20is%20when,identify%20any%20gaps%20between%20expectations.', 0, 97, '2024-10-08 19:17:42', '2024-10-08 19:17:42', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tb_reported_posts`
--

CREATE TABLE `tb_reported_posts` (
  `report_id` int NOT NULL,
  `user_id` int NOT NULL,
  `post_id` int NOT NULL,
  `keyword` varchar(255) NOT NULL,
  `comment` mediumtext,
  `category_id` int NOT NULL,
  `sub_category_id` int NOT NULL,
  `created_datetime` datetime NOT NULL,
  `status` tinyint NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tb_results`
--

CREATE TABLE `tb_results` (
  `results_id` int NOT NULL,
  `user_id` int NOT NULL,
  `category_id` int NOT NULL,
  `category_name` varchar(255) NOT NULL,
  `exam_name` mediumtext NOT NULL,
  `results_url` mediumtext NOT NULL,
  `description` varchar(255) NOT NULL,
  `job_location` varchar(255) NOT NULL,
  `created_datetime` datetime NOT NULL,
  `modified_time` datetime DEFAULT NULL,
  `status` tinyint NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tb_state_list`
--

CREATE TABLE `tb_state_list` (
  `state_id` int UNSIGNED NOT NULL,
  `state` varchar(100) NOT NULL,
  `status` tinyint NOT NULL DEFAULT '1',
  `created_datetime` datetime DEFAULT NULL,
  `updated_on` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_state_list`
--

INSERT INTO `tb_state_list` (`state_id`, `state`, `status`, `created_datetime`, `updated_on`) VALUES
(40, 'Andhra Pradesh', 1, '2021-09-28 06:53:36', '2022-03-11 06:58:07'),
(45, 'Delhi', 1, '2021-12-16 06:43:45', '2022-03-07 13:01:56'),
(6, 'Chattisgarh', 1, NULL, '2022-03-07 13:00:59'),
(7, 'Chandigarh', 1, NULL, '2022-03-07 13:00:29'),
(8, 'Daman And Diu', 1, NULL, '2022-03-07 13:01:45'),
(10, 'Dadra And Nagar Haveli', 1, NULL, '2022-03-07 13:01:28'),
(11, 'Goa', 1, NULL, '2022-03-07 13:02:06'),
(12, 'Gujarat', 1, NULL, '2022-03-07 13:03:46'),
(13, 'Himachal Pradesh', 1, NULL, '2022-03-07 13:04:22'),
(14, 'Haryana', 1, NULL, '2022-03-07 13:04:00'),
(15, 'Jammu And Kashmir', 1, NULL, '2022-03-07 13:04:49'),
(16, 'Jharkhand', 1, NULL, '2022-03-07 13:05:10'),
(17, 'Kerala', 1, NULL, '2022-03-07 13:05:40'),
(18, 'Karnataka', 1, NULL, '2022-03-07 13:05:26'),
(20, 'Meghalaya', 1, NULL, '2022-03-07 13:07:46'),
(21, 'Maharashtra', 1, NULL, '2022-03-07 13:07:06'),
(22, 'Manipur', 1, NULL, '2022-03-07 13:07:23'),
(23, 'Madhya Pradesh', 1, NULL, '2022-03-07 13:06:26'),
(24, 'Mizoram', 1, NULL, '2022-03-07 13:08:04'),
(25, 'Nagaland', 1, NULL, '2022-03-07 13:08:18'),
(26, 'Orissa', 1, NULL, '2022-03-07 13:08:33'),
(28, 'Pondicherry', 1, NULL, '2022-03-07 13:09:47'),
(29, 'Rajasthan', 1, NULL, '2022-03-07 13:10:20'),
(30, 'Sikkim', 1, NULL, '2022-03-07 13:10:32'),
(31, 'Tamil Nadu', 1, NULL, '2022-03-07 13:10:48'),
(32, 'Tripura', 1, NULL, '2022-03-07 13:11:20'),
(33, 'Uttarakhand', 1, NULL, '2022-03-07 13:12:04'),
(34, 'Uttar Pradesh', 1, NULL, '2022-03-07 13:11:42'),
(35, 'West Bengal', 1, NULL, '2022-03-07 13:12:23'),
(36, 'Telangana', 1, NULL, '2022-03-07 13:11:06'),
(38, 'Punjab', 1, '2021-09-27 10:58:40', '2022-03-07 13:10:01'),
(49, 'Arunachal Pradesh', 1, '2022-03-07 12:59:00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tb_sub_category`
--

CREATE TABLE `tb_sub_category` (
  `sub_category_id` int NOT NULL,
  `category_id` int NOT NULL,
  `sub_category_name` varchar(35) NOT NULL,
  `sub_category_description` varchar(255) DEFAULT NULL,
  `sub_category_image` varchar(35) DEFAULT NULL,
  `created_datetime` datetime NOT NULL,
  `modified_time` datetime DEFAULT NULL,
  `status` tinyint NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_sub_category`
--

INSERT INTO `tb_sub_category` (`sub_category_id`, `category_id`, `sub_category_name`, `sub_category_description`, `sub_category_image`, `created_datetime`, `modified_time`, `status`) VALUES
(2, 1, 'Power & Energy', 'Power plant operator, renewable energy specialist, electrical grid technician.', 'power-energy.svg', '2021-07-13 16:40:47', NULL, 1),
(3, 1, 'Paramedical', 'Medical technician, lab assistant, physiotherapist.', 'paramedical.svg', '2021-07-13 16:40:47', NULL, 1),
(4, 1, 'Management', 'Project managers, administrative officers.', 'management.svg', '2021-07-13 16:40:47', NULL, 1),
(5, 1, 'Engineering', 'Civil, mechanical, electrical, and software engineers.', 'engineer.svg', '2021-07-16 18:15:34', NULL, 1),
(6, 1, 'Defence & Police', 'Soldier, police officer, security personnel.', 'defence_police.svg', '2021-07-16 18:15:34', NULL, 1),
(7, 1, 'Defence & Police', 'Soldier, police officer, security personnel.', 'defence_police.svg', '2021-07-16 18:15:34', NULL, 0),
(8, 1, 'Agriculture', 'Agricultural scientist, farm manager.', 'agriculture.svg', '2021-07-16 18:15:34', NULL, 1),
(10, 1, 'Scientist And Research', 'Scientists, research assistants.', 'scientist_research.svg', '2021-07-16 18:15:34', NULL, 1),
(11, 1, 'Law & Judiciary', 'Judge, lawyer, legal advisor.', 'law_judiciary.svg', '2021-07-16 18:15:34', NULL, 1),
(12, 1, 'Information Technology', 'IT specialist, developer, system admin.', 'information-system.svg', '2021-07-16 18:15:34', NULL, 1),
(13, 2, 'Data Entry', 'Data entry clerks, specialists.', 'data_entry.svg', '2021-07-16 18:48:43', NULL, 1),
(14, 2, 'Delivery Boys', 'Delivery drivers, couriers.', 'delivery_boys.svg', '2021-07-16 18:48:43', NULL, 1),
(16, 2, 'Analyst', 'Data analysts, business analysts.', 'analyst.svg', '2021-07-16 18:48:43', NULL, 1),
(17, 2, 'Receptionist', 'Front desk, office assistants.', 'receptionist.svg', '2021-07-16 18:48:43', NULL, 1),
(18, 2, 'Information Officers', 'Information officers, PR coordinators.', 'information_officers.svg', '2021-07-16 18:48:43', NULL, 1),
(19, 2, 'Accountant', 'accountants, bookkeepers.', 'accountant.svg', '2021-07-16 18:48:43', NULL, 1),
(20, 2, 'Customer support Engineers', 'Support engineers, IT helpdesk.', 'cus_sup_eng.svg', '2021-07-16 18:48:43', '2021-11-02 07:38:30', 1),
(21, 2, 'Computer Teacher', NULL, 'computer_teacher.svg', '2021-07-16 18:48:43', '2021-11-02 07:39:20', 0),
(22, 2, 'Admin Executive', 'Admin executives, office managers.', 'admin_executive.svg', '2021-07-16 18:48:43', NULL, 1),
(23, 2, 'Technical Writers', 'Technical writers, content creators.', 'technical_writer.svg', '2021-07-16 18:48:43', NULL, 1),
(24, 2, 'Graphic Designers', 'Graphic designers, multimedia artists.', 'graphic_designers.svg', '2021-07-16 18:48:43', NULL, 1),
(26, 3, 'Group 1&2 Bank Post', 'Banking and finance exam preparation.', 'group1&2bankpos.svg', '2021-07-28 18:47:39', NULL, 1),
(27, 3, 'Software Training', 'Programming and development courses.', 'software_triaining.svg', '2021-07-28 18:47:39', NULL, 1),
(28, 3, 'CA Coaching', 'Accounting and taxation coaching.', 'ca_coaching.svg', '2021-07-28 18:47:39', NULL, 1),
(29, 3, 'Multi Media Training', 'Graphic design and video editing.', 'multimedia_training.svg', '2021-07-28 18:47:39', NULL, 1),
(30, 3, 'Digital Marketing', 'SEO, PPC, and social media strategies.', 'digital_monitering.svg', '2021-07-28 18:47:39', NULL, 1),
(31, 3, 'National Skill Training', 'Vocational and skill development.', 'national_skill_training.svg', '2021-07-28 18:47:39', NULL, 1),
(32, 3, 'Indian Railways Institute', 'Railway operations and logistics.', 'indian_railways_inst.svg', '2021-07-28 18:47:39', NULL, 1),
(33, 3, 'National Power Training Institute', 'Electrical engineering and power systems.', 'national_power_training_inst.svg', '2021-07-28 18:47:39', NULL, 1),
(34, 3, 'Space Academy', 'Astronomy and space engineering.', 'space_academy.svg', '2021-07-28 18:47:39', NULL, 1),
(35, 3, 'Indian Aviation Academy', 'Pilot training and aviation management.', 'indian_aviation_academy.svg', '2021-07-28 18:47:39', NULL, 1),
(36, 3, 'Arise Medical Academy', 'Medical training and healthcare courses.', 'arise_medical_academy.svg', '2021-07-28 18:47:39', NULL, 1),
(37, 5, 'POLITICS', 'Questions on government, policies, and political events.', 'politics.svg', '2021-07-29 12:33:59', NULL, 1),
(38, 5, 'ECONOMY', 'Queries about financial trends, markets, and economic policies.', 'economy.svg', '2021-07-29 12:33:59', NULL, 1),
(39, 5, 'GENERAL', 'Broad questions covering a wide range of current topics.', 'general.svg', '2021-07-29 12:33:59', NULL, 1),
(40, 5, 'SCIENCE', 'Inquiries related to scientific discoveries, research, and technology.', 'science.svg', '2021-07-29 12:33:59', NULL, 1),
(42, 6, 'ECONOMY', 'Updates on global and local financial trends and policies.', 'economy.svg', '2021-07-29 12:33:59', NULL, 1),
(43, 6, 'GENERAL', 'Key events and noteworthy happenings around the world.', 'general.svg', '2021-07-29 12:33:59', NULL, 1),
(45, 8, 'POLITICS', 'Questions on government, policies, and political events.', 'politics.svg', '2021-07-29 12:33:59', NULL, 1),
(46, 8, 'ECONOMY', 'Queries about financial trends, markets, and economic policies.', 'economy.svg', '2021-07-29 12:33:59', NULL, 1),
(47, 8, 'GENERAL', 'Broad questions covering a wide range of current topics.', 'general.svg', '2021-07-29 12:33:59', NULL, 1),
(48, 8, 'SCIENCE', 'Inquiries related to scientific discoveries, research, and technology.', 'science.svg', '2021-07-29 12:33:59', NULL, 1),
(49, 9, 'HELPERS', 'Assistants for home and office tasks.', 'helpers.svg', '2021-07-29 12:33:59', NULL, 1),
(50, 9, 'SALES BOYS/GIRLS', 'Staff to boost sales.', 'sales.svg', '2021-07-29 12:33:59', NULL, 1),
(51, 9, 'DELIVERY BOYS', 'Workers for fast deliveries.', 'delivery_boys.svg', '2021-07-29 12:33:59', NULL, 1),
(65, 6, 'COMMERCE', 'Insights into trade, business strategies, and market dynamics.', 'commerce.svg', '2021-12-16 06:18:19', '2022-03-28 08:08:24', 1),
(67, 6, 'HISTORY', 'Significant historical events and their impact on today’s world.', 'history.svg', '2022-03-24 08:54:42', NULL, 1),
(74, 2, 'QA_ENGINEER', 'QA engineers, software testers.', 'qa_engineer.svg', '2024-05-07 05:04:10', NULL, 1),
(75, 1, 'Education', NULL, 'education.svg', '2022-03-26 19:29:19', NULL, 0),
(77, 3, 'Cybersecurity Training', 'Network security and ethical hacking.', 'gym.svg', '2024-07-24 09:07:58', NULL, 1),
(78, 3, 'Data Science Institute', 'Data science and AI courses.', 'data_science.svg', '2024-07-24 09:39:49', NULL, 1),
(79, 3, 'E-commerce Management', 'Online retail and digital sales.', 'ecommerce.svg', '2024-07-24 09:47:17', NULL, 1),
(80, 2, 'Digital Marketers', 'Digital marketers, SEO experts.', 'digital-campaign.svg', '2024-07-24 10:06:08', NULL, 1),
(81, 2, 'Social Media Managers', 'Social media managers, content creators.', 'social-media.svg', '2024-07-24 10:06:59', NULL, 1),
(82, 2, 'UX/UI Designers', 'UX designers, UI designers.', 'graphic-designer.svg', '2024-07-24 10:07:32', NULL, 1),
(83, 2, 'Cybersecurity Analysts', 'Cybersecurity analysts, security specialists.', 'hack.svg', '2024-07-24 10:07:57', NULL, 1),
(84, 3, 'FinTech Academy', 'Financial technologies and digital payments.', 'bank.svg', '2024-07-24 10:09:31', NULL, 1),
(85, 1, 'Information Technology', NULL, 'information-system.svg', '2024-07-24 10:17:16', NULL, 0),
(86, 1, 'Education', 'Teacher, school admin, education consultant.', 'education.svg', '2024-07-24 10:20:15', NULL, 1),
(87, 1, 'Public Health', 'Public health officer, epidemiologist.', 'public-health.svg', '2024-07-24 10:40:11', NULL, 1),
(88, 1, 'Environmental Services', 'Environmental scientist, conservation officer.', 'eco-friendly-(1).svg', '2024-07-24 10:41:50', NULL, 1),
(89, 1, 'Finance & Accounting', 'Finance manager, accountant.', 'investment.svg', '2024-07-24 10:43:04', NULL, 1),
(90, 1, 'Transportation', 'Planner, engineer, logistics coordinator.', 'delivery-truck.svg', '2024-07-24 10:45:32', NULL, 1),
(91, 1, 'Social Services', 'Social worker, community service manager.', 'social-services.svg', '2024-07-24 10:47:16', NULL, 1),
(92, 1, 'Urban Planning & Development', 'Urban planner, development specialist.', 'city.svg', '2024-07-24 10:48:26', NULL, 1),
(93, 2, 'Others', 'Roles that handle different tasks in various fields.', 'other.svg', '2024-09-12 04:58:25', NULL, 1),
(94, 3, 'Others', 'Roles that handle different tasks in various fields.', 'other.svg', '2024-09-12 04:58:25', NULL, 1),
(95, 5, 'Others', 'Roles that handle different tasks in various fields.', 'other.svg', '2024-09-12 04:58:25', NULL, 1),
(96, 6, 'Others', 'Roles that handle different tasks in various fields.', 'other.svg', '2024-09-12 04:58:25', NULL, 1),
(97, 8, 'Others', 'Roles that handle different tasks in various fields.', 'other.svg', '2024-09-12 04:58:25', NULL, 1),
(98, 9, 'Others', 'Roles that handle different tasks in various fields.', 'other.svg', '2024-09-12 04:58:25', NULL, 1),
(99, 1, 'Others', 'Roles that handle different tasks in various fields.', 'other.svg', '2024-09-12 04:58:25', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `tb_support`
--

CREATE TABLE `tb_support` (
  `id` int NOT NULL,
  `email_id` varchar(255) NOT NULL,
  `contact_number` varchar(20) NOT NULL,
  `whatsapp_number` varchar(20) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_support`
--

INSERT INTO `tb_support` (`id`, `email_id`, `contact_number`, `whatsapp_number`, `status`) VALUES
(1, 'support@urcareer.co.in', '+919701930011', '+919701930011', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tb_terms_and_conditions`
--

CREATE TABLE `tb_terms_and_conditions` (
  `terms_id` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` longtext NOT NULL,
  `status` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_terms_and_conditions`
--

INSERT INTO `tb_terms_and_conditions` (`terms_id`, `title`, `description`, `status`) VALUES
(1, 'Terms And Conditions', '<p style=\"text-align: justify;\">Welcome to Ur Career!</p><p style=\"text-align: justify;\"><br></p><p style=\"text-align: justify;\">Before you dive into the exciting world of career opportunities on our platform, please carefully read and understand the following Terms and Conditions, which govern your use of our innovative online job search platform.</p><p style=\"text-align: justify;\">1. Acceptance of Terms: By accessing or using Ur Career, you agree to be bound by these Terms and Conditions. If you do not agree with any part of these terms, please refrain from using our platform.</p><p style=\"text-align: justify;\">2. User Responsibilities: a. Users must provide accurate and truthful information when creating an account on Ur Career. b. Users are responsible for maintaining the confidentiality of their account credentials. c. Users agree not to engage in any fraudulent or malicious activities on the platform.</p><p style=\"text-align: justify;\">3. Platform Usage: a. Ur Career grants users a limited, non-exclusive, non-transferable, and revocable license to access and use the platform. b. Users agree not to reproduce, modify, distribute, or otherwise exploit any part of Ur Career without explicit written consent.</p><p style=\"text-align: justify;\">4. Content Ownership: a. Users retain ownership of their content (e.g., resumes, job postings), but by providing such content, they grant Ur Career a worldwide, royalty-free, and non-exclusive license to use, reproduce, and distribute it. b. Ur Career reserves the right to remove any content that violates these Terms and Conditions.</p><p style=\"text-align: justify;\">5. Job Postings and Applications: a. Employers are responsible for the accuracy and legality of their job postings. b. Job seekers understand that applying to a job does not guarantee employment, and employers acknowledge that receiving applications does not obligate them to hire.</p><p style=\"text-align: justify;\">6. Platform Modifications: Ur Career reserves the right to modify, suspend, or discontinue the platform or any part thereof at any time. We are not liable for any consequences resulting from such actions.</p><p style=\"text-align: justify;\">7. User Conduct: a. Users agree not to engage in any activity that may interfere with the proper functioning of Ur Career. b. Prohibited activities include, but are not limited to, data scraping, spamming, or attempting to access unauthorized areas of the platform.</p><p style=\"text-align: justify;\">8. Privacy: Our Privacy Policy governs the collection, use, and protection of user information. By using Ur Career, you consent to the practices outlined in our Privacy Policy.</p><p style=\"text-align: justify;\">9. Termination: Ur Career reserves the right to terminate or suspend user accounts for violations of these Terms and Conditions. Users may terminate their accounts at any time.</p><p style=\"text-align: justify;\">10. Disclaimer of Warranties: Ur Career provides the platform on an \"as-is\" and \"as-available\" basis. We do not guarantee the accuracy, completeness, or reliability of any content or information on the platform.</p><p style=\"text-align: justify;\">11. Limitation of Liability: Ur Career is not liable for any direct, indirect, incidental, or consequential damages arising from the use of our platform.</p>', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tb_user`
--

CREATE TABLE `tb_user` (
  `user_id` int NOT NULL,
  `full_name` varchar(35) NOT NULL,
  `email_id` varchar(45) NOT NULL,
  `gender` varchar(30) NOT NULL,
  `country_code` varchar(5) NOT NULL,
  `phone_number` varchar(15) NOT NULL,
  `dob` date DEFAULT NULL,
  `qualification_id` varchar(255) NOT NULL,
  `city_id` int NOT NULL,
  `state_id` int NOT NULL,
  `user_image` varchar(255) NOT NULL,
  `login_token` varchar(100) NOT NULL,
  `device_type` varchar(10) NOT NULL,
  `device_token` mediumtext NOT NULL,
  `is_active` tinyint NOT NULL DEFAULT '1',
  `hash_code` varchar(255) DEFAULT NULL,
  `is_verify` enum('NO','YES') DEFAULT 'NO',
  `created_datetime` datetime NOT NULL,
  `status` tinyint NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_user`
--

INSERT INTO `tb_user` (`user_id`, `full_name`, `email_id`, `gender`, `country_code`, `phone_number`, `dob`, `qualification_id`, `city_id`, `state_id`, `user_image`, `login_token`, `device_type`, `device_token`, `is_active`, `hash_code`, `is_verify`, `created_datetime`, `status`) VALUES
(1, 'Navya', 'navya.kanneti83@gmail.com', 'Female', '+91', '9390198998', '1995-08-08', '', 33, 36, '20251103163202.jpg', '198a7a22ac2af437c67e65fcec059ad85', 'ANDROID', 'exSvl74ZSHC9dvgaV0d5nG:APA91bFwuxvgNPNSbLtEBwHKzxvHKnY8SYwv0UCx3PXID3Qa3kI3V9PPksjDy9p-49DYFwUTeJV8j3jmDYJZb7IbWN7uHsBjf6GYzf7Tk_w3JOdar-pvjP8', 1, '48ab2f9b45957ab574cf005eb8a76760', 'NO', '2024-08-08 18:40:43', 1),
(2, 'Srinivas Mogilipala', 'srinivas@versatileitsol.com', 'Male', '+91', '9959885159', '1983-08-18', '', 21, 36, '20241008190111.jpeg', '270d7196612f591c311e8c340a2f29ad9', 'IOS', 'fYwibG4uikTGmMOZVfzMeB:APA91bHdejHz0LcEV3HE4EouDKQ6sHuPPllyWfMxj694oZLEesWiZM6GhHLUe5acEmEIudh-S715WJFXOEyArf-kRCuakScr5LR9mAFnHZ9CR_x8P32LAQVMYQqFAI6Uf-umflhuKUkw', 1, '060ad92489947d410d897474079c1477', 'NO', '2024-08-10 01:14:00', 1),
(4, 'Vadlakonda BhanuPrakash', 'bhanu@gmail.com', 'Male', '+91', '8074602192', '1998-10-04', '', 17, 36, '20250220103635.jpeg', '4f35807b02fa3bde32ae04c2f694f9afb', 'ANDROID', 'dtXNRmyqcEdQvl97S4nxoV:APA91bFoX2gC39nBEdcG_WBWyqivGgsQPp7qS2GaNj8zjMaKbYssqV-199ewE0waaqwNmsithyLDFUFd29ARmM8IvR5IlI5uufuvHH498ICXrkAmsXvsCl8', 1, '66f041e16a60928b05a7e228a89c3799', 'NO', '2024-08-12 10:25:13', 1),
(5, '', '', '', '+91', '8319017725', NULL, '', 0, 0, '', 'cd26afe808438f8935ed03861cc2f985', 'ANDROID', 'eUcU-DzgT1Sq3JYkwo0AZj:APA91bFh3xiymxFbXAY912B-hltpdIzNdDwhZWI9ukr_y8k-hFC6DOVZpkLWX3yD24vqHLbDHDgR2Ip-YdaQc12cWNwmQrDHI1jsDKc6-GEGFvYRG-5X3v4fzll3mr_jK_9AukfnRkhP', 1, NULL, 'NO', '2024-08-19 20:52:08', 1),
(6, 'Srinu reddy', 'srinu.ios97@gmail.com', 'Male', '+91', '9553281658', '2001-08-22', '', 73, 40, '20240918160254.jpeg', '66a408260c90621a1af045bb05202a6c2', 'IOS', 'f1H7BiL_0ESQuYgzubv_QC:APA91bFEwYLv7NgVOf0VuPgxZxR3B-UmIMAIxGk15RGS8UY9WhwaY_mRTIwPmSUJu2tT12boxi6-l5lFddIPE0NocRZetvwHGWYTzeE2MRav1nvowC_nYsqW_DI9ZhEJaUYA7erkCOAE', 1, '1aa48fc4880bb0c9b8a3bf979d3b917e', 'NO', '2024-08-22 08:38:56', 1),
(7, 'Nampally Akhila', 'akhiakhila049@gmail.com', 'Female', '+91', '7095101397', '2003-05-05', '', 60, 36, '', '7a3f5e73d7e8e083e5bd3a8f125c4f94', 'ANDROID', 'fTmhslczQ1u_cYye_N1Npb:APA91bF9EfgADXX7XoYk3KKlKYAD27nV-T1dVzRwo6v9LRYPL9_39ZC9qQSkR7IzT6B9hxZWirKHI4Qyru8PteZbr98Thzm3DOLCco7jjqCHFyNXMlQi9Qa717gH2fx9R6ndpJp8FXkY', 1, 'bf62768ca46b6c3b5bea9515d1a1fc45', 'NO', '2024-08-24 20:59:12', 1),
(8, 'Annarapu Maniteja', 'manitejaannarapu685@gmail.com', 'Male', '+91', '7013901787', '2006-04-30', '', 60, 36, '', '027a617554dcbbadeb49c0f3502885b0', 'ANDROID', 'dqQFMQWxT_SRcGPvkY-0Nd:APA91bF9cT1wR76P4bo0ncAPhK4-o8lS9Zzx8AtXIDMbXMpXyvzov78IA340f3noAQblpFJGFGvsL0nuygfpKedIddDQYvdUM1-zR1KDeRXQnKhmYQpVJS3NobxxfBg8FJ_WwLp1MCpO', 1, 'b2eb7349035754953b57a32e2841bda5', 'NO', '2024-08-24 21:20:39', 1),
(9, 'Sumair nahdi', 'nahdisumair@gmail.com', 'Male', '+91', '9000847357', '1991-01-05', '', 21, 36, '', 'bba397f66429f7ef555b7085a32402ba', 'ANDROID', 'csvBT97oSz6Lx_iu9cmrVF:APA91bFI_C3mNTq133K1TDwV2ihlFdlwPJGeIek6lDkRtpZWWsqQc2Cr_-1DfeIcMSBPj3D-ye5a6xkNP0Tz7DMUAQO6y-pv2P6pbsyn34Gt-qy-VMcuQdYLAhB_6bFu45C_GUq2CwCO', 1, 'e0c641195b27425bb056ac56f8953d24', 'NO', '2024-08-25 03:26:50', 1),
(10, 'Swamy siliveri', 'swamysilivery8@gmail.com', 'Male', '+91', '9603349949', '1986-08-22', '', 60, 36, '20240825170627.jpg', 'a647b13b44a5a1a3e8592bf8214c5868', 'ANDROID', 'ejSvMPZDSQqjMxrl9iYly4:APA91bHAs-CWeboiPjMrMNKoiGeZLl0c-YCJrtRozVkVE5EgRuxwHovpx2QeiXHBchgiwDe1efZjp6BgpHDEa3FGeX9H3Ntln_LFeGMvwocUk3CKn_2Gp-jOR2PZApwKjUJGOixEGwiI', 1, 'ede7e2b6d13a41ddf9f4bdef84fdc737', 'NO', '2024-08-25 16:38:57', 1),
(11, 'Abhinay', '7981096923abhiyadav@gmail.com', 'Male', '+91', '7981096923', '2004-06-28', '', 50, 36, '', 'bc770ec7b03c127d22aac2132cc2dce0', 'IOS', 'cnDbeIzwokaet3B2TIRc69:APA91bElQevupHvGDUekyfynNWIC5BMt4_cC3kT-y3PMtEPwTxm99nfdnJaU8GJ3Sx_-eOCcEEI0vL0mh1wFm9bZJE8ui6o82ext5YwQt6Xt7I2nkpls0ADhUag9I6Q3TYAm0YQEcFzx', 1, '98dce83da57b0395e163467c9dae521b', 'NO', '2024-08-26 11:34:53', 1),
(12, 'Saipudhari', 'saipudhari703@gmail.com', 'Male', '+91', '7995821725', '1998-10-23', '', 50, 36, '', '74fb404dbae968a99d8cf59b69451081', 'IOS', 'c1JuQywxIUAZshoiN7emn7:APA91bEcikGwKuOTf0dCl3KE7ySXAaNOmkzABJGmgoXXui7kRDJB4_PBCxmDLR2cio53Ei5w8ArBeTZWFfE89o49uJmlDeTaBBoOx56Bx3EWKO1iCtGiUebW7_8viuoVwhM8JKnlRiit', 1, '08419be897405321542838d77f855226', 'NO', '2024-08-26 11:51:34', 1),
(13, 'Udayasri', 'udayasribachu@gmail.com', 'Female', '+91', '9704842396', '1999-08-07', '', 27, 36, '', '13aa013837285003bbb64f3c0c0a0a7127', 'ANDROID', 'eV-Tk-DwSo2SgC4nO4maOq:APA91bG_cHkq-HOlY3r1oe5PB44kc4B1PaFK3o5mWeEyL8026Gtn8vMiJ9AYCdmVaf-zX5WqdX-2I5OX825wXYcu4kZ4BzL6W31_1uGcz-Pd5oJZrwlwpYP8X7VjHhlWpyqUKhAFTHqy', 1, '38b3eff8baf56627478ec76a704e9b52', 'NO', '2024-08-26 11:55:17', 1),
(14, 'Sandeep Varma', 'sangasandeep461@gmail.com', 'Male', '+91', '9959701219', '2003-10-01', '', 27, 36, '', 'c25fbb0ab284e7052a10e8902c1c7d2a', 'ANDROID', 'empty', 1, 'a3c65c2974270fd093ee8a9bf8ae7d0b', 'NO', '2024-08-26 13:23:16', 1),
(15, 'Sumanth BANDAGADDE', 'summusumanth79@gmail.com', 'Male', '+91', '9380097058', '1996-08-26', '', 249, 18, '', 'f21fbbfd214c6ab652b0b692a934c93e', 'ANDROID', 'cdBlevXUTR2ONUF8T9WXri:APA91bF6QYXomk_uMb9WrZVn6YCSsbKXt_gLHAZW5Y79ALVX_H_9lJI1bA0JtSFjOkP1TrBH95B9AQ3ZL2aJddUY1GTjtJxpXav4eh9-vGT_SKjAvGxBzOPPt2BI1W3eQCbRdOCUelc3', 1, '42998cf32d552343bc8e460416382dca', 'NO', '2024-08-26 14:32:06', 1),
(16, 'Vinay Kuragayala', 'vinaykuragayala57@gmail.com', 'Male', '+91', '8897803183', '2000-07-14', '', 63, 36, '', '2efbf4e900d440982dec009f93377002', 'ANDROID', 'cpJPiq8ARyyDfUV8RZAfzR:APA91bF8sj0NZkbaoQsXDWrKPr6fIYNn4RoEjhJ9sWMsjCwz8a2pX0I3jDi8lQjYGWoqjQWVwujrHF4-nW2PIKCmtv5WkNFOQ35r3h7_s17VVSy6VNXmbuO3ERkdkBseiTpJoKxJYPkG', 1, 'b337e84de8752b27eda3a12363109e80', 'NO', '2024-08-26 17:08:14', 1),
(17, 'VILASAGARAPU RAKESH', 'rakeshvilasagarapu@gmail.com', 'Male', '+91', '7661937832', '2003-03-19', '', 22, 36, '', '1c82b264db1bb6ababb93401fadfe29c', 'ANDROID', 'fEs1_7yRR5ufseOQla8BP-:APA91bGE41C60WU02XAxzf6ZDyFaLyMN4deVU5IdUTfMJ_EG2V1PHy57cltc9_tbqze3YxDFDXYIYQ16DV_9dUGbQY21WxEKmFVyPg6K_4D2RXokw9rcRVnwTBAgqjfK_EFDYwne3dZV', 1, '68053af2923e00204c3ca7c6a3150cf7', 'NO', '2024-08-26 17:46:58', 1),
(18, '', '', '', '+91', '8297797955', NULL, '', 0, 0, '', '732eb80cc19993dfe7b4b40bde1fb147', 'ANDROID', 'cGtlhyoyTTGkzhvjp-4_9x:APA91bGDRYJaFIlGayT9R7RvBTypeU4k2ZkM8RlfbFrxi2tKidIMIQyUv3LgWR9jZtaJQlG5o-OJSUYi27p-PLfU_Sxt0MRyj0mQIxpKP-Hn3Sho1qjjteCJTp5LZE5RarYtXdFlEHeJ', 1, NULL, 'NO', '2024-08-26 18:19:03', 1),
(19, 'Rushika Gaddam', 'rushikareddy962@gmail.com', 'Female', '+91', '7330700230', '2002-01-30', '', 80, 40, '20251031175658.jpg', '19f5990308b0963ad5ff694ac162f30622', 'ANDROID', 'eWRZo5hwSqmzeDEsh5DROi:APA91bGnMXF9QgKAl6987o8Xjaq2vA1Do1bjGO7hmAX5wIzCXeYrJgff5MMYBYIyQKFBTkrBtauVU9-JNHPFGQbgwDLVadmY_vtr0-QBYSgvnugaohmmudY', 1, '08b255a5d42b89b0585260b6f2360bdd', 'NO', '2024-08-26 23:15:05', 1),
(20, 'Pranathi Ananthula', 'ananthulapranathi948@gmail.com', 'Female', '+91', '7995024890', '2001-04-12', '', 66, 36, '', '8a1b4d925f86e23da742db488127b28a', 'ANDROID', 'eo3O5wkoRmWjtEPocjd6qb:APA91bHJeHew9i8YAT3rL0GQBHmbBCzuP97dGIw24cbBVWKf7MZNP0cc0prLN30YPLuwvKvhg2JiS6COzWddtoSwDxobMYfsWqyKfmYsX0Ngcg90isj0ZkQyBhLFZjws40WWB1QBzQg8', 1, 'c410003ef13d451727aeff9082c29a5c', 'NO', '2024-08-27 08:06:39', 1),
(21, 'Ravi Penta', 'ravi.penta@gmail.com', 'Male', '+91', '9490978369', '1984-05-02', '', 21, 36, '', 'f54ed1f1835bc7b4a7414aa9a982b226', 'IOS', 'egudyJT9hEaynjMM7U-54K:APA91bECxJzFMrJSX629oHTYgDPIGyqwkEeVcysPlV0Ksu6Q5aOkK8KWeUewBVLAXpiAz0AVlyVxHasCkTUaXPDroro7sYgDf4EWOaCqxIjiBdTukMmXXSzS78X42-5Q5A-q-eYnMtqH', 1, 'ccb0989662211f61edae2e26d58ea92f', 'NO', '2024-08-27 08:45:21', 1),
(22, 'Vemula Venkatesh', 'vemulavenkatesh198@gmail.com', 'Male', '+91', '9347661358', '1999-08-15', '', 265, 40, '', '3255d8c33bf40fc9db2554e2be145683', 'ANDROID', 'dhh6-9GfTq6PtSVJXaDY_t:APA91bFEXx1OvXsQllgXN8clxp9ZmqsTM9FWKTyuRNqNYVX8kQT40ULAghQVE9wQW-jfUi4vSaZgB8WiwBQvDuefzPTZaVy0aEOQTqndAIeZNCA6SwREN4Zl2P4jqWIT8MMAgO8j4jv2', 1, '5ec91aac30eae62f4140325d09b9afd0', 'NO', '2024-08-27 09:50:17', 1),
(23, 'Swaparnika Maddikunta', 'swaparnikamaddikunta@gmail.com', 'Female', '+91', '9573475609', '2002-10-12', '', 27, 36, '', '31cd484c00a837c98fa85430ccb4371e', 'ANDROID', 'dHQycgK0TZykcIonXFApQc:APA91bGhKEhlF_paQpTrzVXIrCU_iJKSzkvZduET28gWYfVbGwkZZFSHDDbwWCTdgd8OeS6TEHKO1QlIvrg-zz6SUQmukPG3pn_Z58M_jczIr74-h2zed4WY65CPQhI0FR-rJIQjUlFm', 1, '0d3180d672e08b4c5312dcdafdf6ef36', 'NO', '2024-08-27 17:46:53', 1),
(24, 'Sahana k', 'sahana.sneha2003@gmail.com', 'Female', '+91', '9346129558', '2003-08-29', '', 92, 40, '', '3f09fefda3a329b7fbc198a018d6e9da', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bGHgpJ7HTFpsb3-9saP1MVSLBd7pA8XMO6e-zyLmrxQE88mnvJf6bwN_OlRLATh64R5GvR4B-iFl2Zg1PGWwxWc-bouFMZsD5g2eMcBRQ4_JhAKfoqNNhXpd1-WYxJThRO4ADPn', 1, '7647966b7343c29048673252e490f736', 'NO', '2024-08-27 17:47:39', 1),
(25, 'Rakesh Angadi', 'rakeshangadi22@gmail.com', 'Male', '+91', '9964543599', '1996-06-28', '', 240, 18, '', 'ca101d00c0cc26a4afe522428a72e998', 'ANDROID', 'cmwGX-k3SyOWhMDkYq3_yi:APA91bGxaasj5f_99P9SRdzqy_y7bIUNSTHZMDRpgP3rJu8CtNnOsrkVsMV8lLkBU5RSPWH9CnwsJuEoPh2hNlhwMYbpcZFtnVXfRdvn2XCNaJoGALs_9bUJ6enpMbqHXvKi81AkHtk5', 1, '846c260d715e5b854ffad5f70a516c88', 'NO', '2024-08-27 17:51:54', 1),
(26, '', '', '', '+91', '9840679740', NULL, '', 0, 0, '', '69984f277f6f8443fac3787d6552cc2c', 'ANDROID', 'cMgLOmytR5GpaDPGszL7Hj:APA91bGuxhfL9rObhgalI_8mSjyj7B7LBZpwqLMXwaT9Jc8p6zvWT4vZm4cJ0JT1YcqT3-hZ8uOIBkxB2GlENsgkiquc_iJMN8gXGPNmuXjKVfsSDlZ9T_plaZsyhiqjmaP24Wy-EfDG', 1, NULL, 'NO', '2024-08-27 18:09:36', 1),
(27, 'Raghu', 'rgundiga@gmail.com', 'Male', '+91', '9666936150', '2003-07-08', '', 81, 40, '', 'ff08774c8f62c22bff2cc0faa7b7c537', 'ANDROID', 'fgWs0XQ7RTmxVc9unaaAw5:APA91bFWq9TB8pqP9isSMhpY4Fbo2a_IsHKZDg0noKcJShciBOMTpcGAwmJeJ44lOk8YyUT0VwnZXiMqQ0h2E-rVG9oV2KdRvh0m6pq-C4pZf9cVB-vCqVcHo8RD7vsJFsVDx5U7SGdO', 1, '6cd67d9b6f0150c77bda2eda01ae484c', 'NO', '2024-08-27 18:18:18', 1),
(28, 'Prakash Kps', 'prakashkps454@gmail.com', 'Male', '+91', '9704556252', '1997-09-12', '', 27, 36, '', '775f6225a1a1538bc636c2b244aaecf8', 'ANDROID', 'fKxuObb0SDmCgc7eZpvvuA:APA91bFIS2Duq-LvhjzKcTI5cRvByvB72_RgD0TK-4pZFJXnR6ezMgzPfTdhtVk47QICrg0kdMRvigsbT6QTm8W_zIQ5p7N2QpWXsyk55hJ5Xldi6RkBQTPOXQ4fflN3msBfTW6uNu-1', 1, 'e2c0be24560d78c5e599c2a9c9d0bbd2', 'NO', '2024-08-27 18:29:13', 1),
(29, 'Harathi ', 'knharathi@gmail.com', 'Female', '+91', '6303557107', '0000-00-00', '', 92, 40, '', 'a65c86084598c3c306f920423098be39', 'ANDROID', 'eVYQHWVDQI2GeBl23XexqH:APA91bGTJ9dYSP135PnWpXGex0XMZf13rFfbhQESka1VuREK6kTYJDx9rL6EuF5hd9kUkvpch6lUPphYR7i8vnhgIn9MPMzOZiJNxcyrKz2Vg_v5tzTZO3tPzDK23XJEd3KVxiHxnDZ1', 1, '8b16ebc056e613024c057be590b542eb', 'NO', '2024-08-27 18:51:06', 1),
(30, 'K Gopal', 'kg394268@gmail.com', 'Male', '+91', '7815983262', '2006-05-13', '', 92, 40, '', '3206e4cfedfa9bb7c70eb618b8b90aaf', 'ANDROID', 'eFwoPzHdRIaFb7TqZF1PA6:APA91bHSRtGViLOdzm4WY-XbPGukwpcuHdLlw0nEVV7hskWf1NXUHLlbVymRM7JjB3xaSOPzxzfQH4WNktmJDwrv9CLm4GMM5gGdJ8AiTVeh0DoZv3nAQIvKJzq6UE5BXSQq-Mut2si_', 1, 'd296c101daa88a51f6ca8cfc1ac79b50', 'NO', '2024-08-27 19:08:00', 1),
(31, '', '', '', '+91', '7032973440', NULL, '', 0, 0, '', '97d3898ce1566c168767db26fc9d4cb4', 'ANDROID', 'fd_ZDpU-T4GnlKW_OFA7n7:APA91bGRkXox4X4c3BOoCMyRcN9WE22P5rENW_3qkvE1rKtvkjrO31NSKBKgzqXD3pUWZ-QWPmOEhdIA95MYVpKwUUoim3gF2kku0JTj9RJgE7Usxl2D2A7Jc3r4-RkUV-mGggQiIFqr', 1, NULL, 'NO', '2024-08-27 19:19:18', 1),
(32, 'Bhavitha', 'bavithadasari@gmail.com', 'Female', '+91', '9908698177', '2005-01-08', '', 81, 40, '', 'c3776755889d20303ff02e4624c2c33f', 'ANDROID', 'd6LsA2eeR66s8qnTBE30iB:APA91bEJMghhlcgREWf7pkvhzl2u9EzWG3PKc8v8nMv4Vrj7-S7hErm8fYiY-W-nBZkAJ517BxsDK4Y3qXRPyVZTgzH6Z3TXylf1lZd8WwMeD97q8ncJIwvbxt2dcWd5ujtqp32ZJdGc', 1, '795c7a7a5ec6b460ec00c5841019b9e9', 'NO', '2024-08-27 19:30:15', 1),
(33, 'Nitish', 'nitheesh.nithu1992@gmail.com', 'Male', '+91', '8088609070', '1993-06-01', '', 81, 40, '20240827214606.jpeg', '33e8339d8599915cc4cebffcf374439b01', 'IOS', 'fEvCSXTe30ZplgskRwTVD6:APA91bEfwdTVE6sr8iD50KgExASUFb58h5SLyVryWz26E-GRsDO6irmmRutf1S_JRuqGVsFzszKD8AilEV2ggrtnGEK3H061Pj42h4vYcD8WMs0JCYusftF7sjMvyqTUE6dyB9RJLBTj', 1, '757b505cfd34c64c85ca5b5690ee5293', 'NO', '2024-08-27 21:41:38', 1),
(34, 'A Madhu sudhan', 'madhussnnmm@gmail.com', 'Male', '+91', '6301158750', '2001-10-15', '', 92, 40, '', '349fccd962782004b969a083a7af90d412', 'ANDROID', 'cyWW74IpQWW4WR95lv3mXH:APA91bFtqy7zxdQidG90FIjS8dXkRUYTKsYheIE_G0Fc7JGjr3QyPHwekDEf8cSZgVQgJ2muGTJLqVLFA-6uir3j2KIkNVY49ZF_baOvE0T4B-ulvYfn0X4dr7xv2GsPDGXvCO-RySFD', 1, '69421f032498c97020180038fddb8e24', 'NO', '2024-08-27 22:17:44', 1),
(35, 'Nandini R', 'nandini3301r@gmail.com', 'Female', '+91', '8904993301', '2005-03-08', '', 240, 18, '', '30ce0c8e98697172f9ee04cba6a43cd7', 'ANDROID', 'cPWOImymSYec1vdQhH7lSE:APA91bHmtcXU85tEPrmW85EYPTnqNyGDpYn63vWkbyLq3jagnI22xHExMqX-pzPKeEncJi7FuqFtt8lhgRgPrA57127o_qXyVQtEVDBuA8BvR2saF4AurObQjn5svT3PbScPwMoR_Xr1', 1, '3fe94a002317b5f9259f82690aeea4cd', 'NO', '2024-08-27 22:43:36', 1),
(36, 'Panjugula shiva goud', 'shivagoudp1996@gmail.com', 'Male', '+91', '9666232960', '1995-06-10', '', 21, 36, '', '35273ef9db85c6c2fdcc55ad9dee598b', 'IOS', 'f4zeXaq51U37uxzWjHeFAa:APA91bFUb-xvb3EWBouWNF2Lihh7wtawL4SwTs8esXuTUzuzoXBwImDMdeY3My9KAXWAh6At-nsiSs672EKW7b0yIWfeaV5ETxoMRBn9NgBg123R2FrXxUOhsgemayvDqtb0KesHeQ03', 1, 'd96409bf894217686ba124d7356686c9', 'NO', '2024-08-27 23:43:26', 1),
(37, 'G Govardhan', 'gg8534204@gmail.com', 'Male', '+91', '7569334608', '2004-10-29', '', 92, 40, '', '0e964aa1383f75320e07e69b5668f33a', 'ANDROID', 'cV3AFha-ToOZNy32brlJMO:APA91bHbcMSwvG4N9A8kcTBDduZmMURxI0AD73RIvDi04WmMOJSx6pJ0yQXY3iBUwdaQ5tiIQKFhM_ii7HOe_x3VcDq0l-JbwbQRJTZH6GKvuY-7zwlZ_waaySREDBAhNApsiGSCfJ2K', 1, 'c3e878e27f52e2a57ace4d9a76fd9acf', 'NO', '2024-08-28 02:15:38', 1),
(38, 'T Ranjith Kumar', 'anilvasudeva534@gmail.com', 'Male', '+91', '9392096770', '2003-06-12', '', 92, 40, '', '2b140efc2e36eb839326ae000709bbb3', 'ANDROID', 'ehTVUdg_R4KOvRmwRkiM1Q:APA91bF9lx1hJc5odJ3B6d2xQm1RYQM_3fdko53qninn-YdQ3QtbXiIV0Bq_y6fEnj4IRTOPo58g70shDUIjN7RkZxi-S3AismrLUfJ1RkBygpOvjsXaEV1IQbJxV2wQmZnzusqhNYWg', 1, '6da9003b743b65f4c0ccd295cc484e57', 'NO', '2024-08-28 03:42:49', 1),
(39, 'MANJUNATH', 'manjunathnagaraj984@gmail.com', 'Male', '+91', '8778824687', '1984-06-04', '', 240, 18, '', '5449dfa7eea2c1938833df2422c820f8', 'ANDROID', 'dpCWFxhjTy2B8_k1r_Yc5e:APA91bH0ETpWpk03SM4p66D3ZQZFdrRb36NO5bftzZ0fY7nAnOSanWJvi3-SyjghesHSzkP3qLlkDVeQN69icxdjNSDUv4N7U9gSSxW09rflTYr4SnEa28BQxDnVfXxiYk5hp2VaHE4b', 1, '88ae6372cfdc5df69a976e893f4d554b', 'NO', '2024-08-28 10:48:13', 1),
(40, 'M Charan Kumar', 'charankumar2772003@gmail.com', 'Male', '+91', '8639887962', '2004-07-27', '', 92, 40, '', '1b1014e19b0f3156e2ddf7bb8a50ef3d', 'ANDROID', 'dJl4f0h8RAWmvlfCTr-MQv:APA91bGvRz-R5M7WyyRxiFukiLf2TdPD3LgZMIdmDiG4SiuD10TkoeXNPPBwSkll-LCWsn-Q9onhCHw5egwpZDWJXbHLvQtMnnoyICYT-8sSMQGDMt4dW-Ils-re2ZeWy2kdXQnB-cU1', 1, 'd5cfead94f5350c12c322b5b664544c1', 'NO', '2024-08-28 10:48:15', 1),
(41, 'Bhanu Prakash', 'prakashbhanu9398@gmail.com', 'Male', '+91', '9398670193', '2003-06-07', '', 92, 40, '', '41da5dd200165cf5438c28237def6d6ef1', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '42998cf32d552343bc8e460416382dca', 'NO', '2024-08-28 11:35:53', 1),
(42, 'Mopuri Gayathri', 'gayathrimopuri8@gmail.com', 'Female', '+91', '7569836472', '2002-05-24', '', 81, 40, '', 'c5ea6712cd487f6663e74fb8d4e8e5b3', 'ANDROID', 'fBH0A15QTBO20FYyS8Br5B:APA91bE7N5P8ALlZsfpu_efPy2MDHSrxRPFmvdC9LWz66x1YQc2wH2AifLikkNY2E-rCJxeNeXVD6z3eSuFaLwsxOZeww6YNyNI0v-ouvo1lHoV7S8JLzKhlkYUEevruNRNUqZMcEzgc', 1, '01386bd6d8e091c2ab4c7c7de644d37b', 'NO', '2024-08-28 11:37:42', 1),
(43, 'Ganesh S', 'ganeshradhaswami123@gmail.com', 'Male', '+91', '9010320307', '1978-08-18', '', 81, 40, '', 'bd246fd9c48c8431ccdbd67ea666430e', 'ANDROID', 'dR18fl8hRNq_erqfYdHZsk:APA91bEtrVoaVhkfZPsndrc8KqMAoOU1WevEqa1Uz77KHu2ok5Fn8wC075wmz3-oX8TnRAjRIgVCnRZ5BR5CyAkyreCK_hgYomD6HGPQsP3itJC10TQosbbXRbuHNnyqMvgbDKhFMwp8', 1, 'b0b183c207f46f0cca7dc63b2604f5cc', 'NO', '2024-08-28 13:17:52', 1),
(44, 'Ramu J. Ramu', 'ramu9494031082@gmail.com', 'Male', '+91', '6300997397', '1998-12-10', '', 92, 40, '', '535777c0b3517cc1f8cb56a3cb6788d9', 'ANDROID', 'fjtc622iQbigMGFRDRE_RA:APA91bFw0uesHPxh7zLrN-VgUffeu5KnjU7ubhZvXEoCooMOBpPjGZBhW4Ulgqp4kShwIbrskE9DgXx0jfDvsINPjxCw_gtab8JQMP9wQtiY67TWn4EYiHOFbaWsSPo5Jbc0r3xPylmV', 1, 'bca82e41ee7b0833588399b1fcd177c7', 'NO', '2024-08-28 14:09:16', 1),
(45, 'Bhanu', 'prakashbp843162@gmail.com', 'Male', '+91', '7981762218', '2006-03-07', '', 81, 40, '', '8cd50436d28c99014712fd957c5b5f25', 'ANDROID', 'fCZaNRabR5m-CEFAyTOG23:APA91bG4SiRHxSKblutagDXEutduxL62Jt_d2eEeQT_8k-w8MBtnnuJ6hJYbCYqi-bfuV-5039MdfSr2JU57rBwq6l1Zx6YSqT4R5qfiuUednorSGiw18AZTA_tmOmBXE6PLrrYL3NSE', 1, '70efdf2ec9b086079795c442636b55fb', 'NO', '2024-08-28 14:54:20', 1),
(46, 'T thippeswamy Thippeswamy', 'thippeswamytthippeswamy91@gmail.com', 'Male', '+91', '9100701257', '1993-07-30', '', 81, 40, '', '7e2fcf6960afcea0b00019c9cead9f86', 'ANDROID', 'crjT0togSjKabraQ-RusdS:APA91bHQooiYi_VOF8hmkrKrGrFpAl5LgfxJPA63_blv1AoQQJ1rbLv3X71WnAg2W10eCAR9mG56bZ3M5qGGl6RRWdemrP5SWH65Y5yocy9y4u4ZIrQYejUkV1yDz3QEHiSbcIsBpHSa', 1, '2a38a4a9316c49e5a833517c45d31070', 'NO', '2024-08-28 15:58:08', 1),
(47, 'Pavan Kumar', 'pk9885338@gmail.com', 'Male', '+91', '7013222732', '2000-08-22', '', 81, 40, '', '53990a23e3fc0835afb91c5c570c01fb', 'ANDROID', 'cy0-WfjZToCPXQodqVxJQu:APA91bFEBs7XIEjXhmcMW_HBGUMSDLb45rJAjelc1UgVMwDK7ZDtE2QT5gmrI8vXhiH-tnKmXZF-RnrckKA5swgsVNdti5Dnip0bVgMPE30hwuQCk9ghNFVT0YpyehEzAoMgjbRKhtcU', 1, '35f4a8d465e6e1edc05f3d8ab658c551', 'NO', '2024-08-28 16:06:53', 1),
(48, 'M NANDA KUMAR', 'nandhanandha39483@gmail.com', 'Male', '+91', '7207252092', '2005-05-30', '', 81, 40, '', '9e25a659754dcb864a70dea91dfbe594', 'ANDROID', 'ff2oOJDURqiXM6Xf4JXQrD:APA91bFX29vHpgAH6pK9HIL_squmtEg9nLX7itd8IGD52Bpb1N09wBm8hK8bikmWw2Bolt0VTiw8u4GBG98Wnvp0sUT212A_ZkMW8_s-aR10ymnX9HVYN5kJgQ1zUH9lKh1nD2OXyrWV', 1, '26657d5ff9020d2abefe558796b99584', 'NO', '2024-08-28 16:16:11', 1),
(49, 'Rachapalli Bhavya', 'rbhavya890@gmail.com', 'Female', '+91', '8374211618', '2001-02-18', '', 81, 40, '', 'a5eb9156456b85fae92bd328cfe36b09', 'ANDROID', 'd60koOfwSFSG8hmK6Bod0D:APA91bGNKAJEo_EZtUoxv2nKgbp2zhwu6qSpjyYtOSSFtFwDr3SI2Me0Ke5mKFxCCLZPPwt2XgldtKdpeyfwcAGe8FbN6FXM1lzYkGOy6QvJqVM1lzCmFUNWzlb6bT4t_7YG9zPfX6e2', 1, '8fe0093bb30d6f8c31474bd0764e6ac0', 'NO', '2024-08-28 16:27:33', 1),
(50, 'Ravi', 'ravitejabv111@gmail.com', 'Male', '+91', '9380283413', '2002-04-28', '', 240, 18, '', 'd176800b37cd7295d1bda5356abe3c87', 'ANDROID', 'eYEJiU6kSpejfJyirg-p1e:APA91bGTBy0jPAQA9BvZ-SK58wM4Re9qgdncfcPzYO5mece-LtbhZrTbDF4USOpvsyKOUTdeY_ObZ56dGXz_EYAIKiSjYRmiaeH6Z2ggi4gJnX0P_UQIW-16QGiQh1MKEIEu74UHLPdT', 1, '757b505cfd34c64c85ca5b5690ee5293', 'NO', '2024-08-28 17:19:15', 1),
(51, 'Aravind p', 'aravindperugu493@gmail.com', 'Male', '+91', '9059544914', '2005-06-14', '', 81, 40, '', '51ac019f6130fbe60e3a56fe4f44273b4e', 'ANDROID', 'emjZXzYNSwGnOEyqRDJPZQ:APA91bHnhOiKB0uU9uKs7iYcx3JlqRszwkFjPqzGpbqXIVLjVecpzs-q-VgSgdxhTXDrEFw1CtriiivIfWw7cTtET6BUWS5a97rnMNDpIfz3-zrDMhcbYm5s_nfBE2j7jc3ZvfMH5ZqZ', 1, '0bb4aec1710521c12ee76289d9440817', 'NO', '2024-08-28 17:25:57', 1),
(52, 'Chitikela balaji', 'omkarbalaji511@gmail.com', 'Male', '+91', '6304103500', '2003-10-10', '', 81, 40, '', 'fbe0a0fb6ab7e381c656c5e1dff04d53', 'ANDROID', 'dsZAgmv9Q12M6J4QKwaaXP:APA91bHlcbmDfCNsBVIuELaCHR1uS0PLqdFrUrnjBVhhdOcuL6ARViYDfBoyjUN4uJFpXyhzMfyG2w9sLsGVc4Kuz65FpnWqg2KIELpX9QEuHa_mIGr-CMe4oBTJBY0qWXtxJiY_8PfF', 1, '2a79ea27c279e471f4d180b08d62b00a', 'NO', '2024-08-28 17:25:58', 1),
(53, 'RAJASEKHAR', 'rajuraja28691@gmail.com', 'Male', '+91', '9676219243', '2005-06-12', '', 81, 40, '', '9edf4f0dbc42b084aad503bf8d318e66', 'ANDROID', 'cqb9uN7fRCe_urZMVu0bY-:APA91bFjq_P1VIg535GjMIMjFTOGRYHJULcQYSVUS9SV5FWaX2_d3VuVVCrL_5tqmPN0wnZ8RaDOkh_wpavZgk-B-1YQ-uXqvq8hOaP568buVl7EU4KyrY4qCvaomo1dzbPP-P2Kc0Ev', 1, '59c33016884a62116be975a9bb8257e3', 'NO', '2024-08-28 17:28:19', 1),
(54, 'CHITIKELA KARTHIK', 'cchitikelakarthik@gmail.com', 'Male', '+91', '6305474050', '2004-05-21', '', 81, 40, '', 'adeda396a21376915cc4caf908d5464c', 'ANDROID', 'eSClY36_TnG-tk-20v__o1:APA91bHta0QgHPHHfYcUlX6vtt05IAQs6GzvopM9NcK88-rRQC1yGq3fzt4MbFrKk10xcWsUJPgJR647uHNhhL8xl6v2nfIVG-Odhsv3iNhw9y_fAjRrK3Er46TZ2fCqMDc9MpKpTGpH', 1, 'e744f91c29ec99f0e662c9177946c627', 'NO', '2024-08-28 17:40:09', 1),
(55, 'Gowthami Jaman Gowthami', 'jamangowthamigowthami@gmail.com', 'Female', '+91', '9441614773', '2002-01-31', '', 92, 40, '', 'adf6104c5ed3f6380a0d0c0baace9e16', 'ANDROID', 'c0RX9xLZRXi92E9xG9CFh5:APA91bFPUUxkzBFXvJu4-8hKIDyYO5qP9dQcuHpkreqhBpWJ2cu6UvfD_anIL3jEQJLDpjnFySoR9bjdOt0shF6W6R8Z95AI3XsSWsiN2BB28T-Ecof_rndlL34p2SlmMRJnOAAPNf03', 1, 'c3992e9a68c5ae12bd18488bc579b30d', 'NO', '2024-08-28 17:51:31', 1),
(56, 'O Akhila', 'akhilaogeti36@gmail.com', 'Female', '+91', '9581212543', '2003-05-14', '', 100, 40, '', '0d7cc0662769234c3435e4c12575cbce', 'ANDROID', 'fhEAIvAqRQijLMZSUnxVym:APA91bGD8cFee1ddiRvyspwa17iqEdMXmDSKIA4ZWihbl8Gl9UUfh7y2SuCynPNiefZJqnhLhao1InbB0LlKJYTu3VCMJX-yBUjv5yolfCyKew_qTKwaeVZ3r27pJPAwuBb3DF5xhV07', 1, '01161aaa0b6d1345dd8fe4e481144d84', 'NO', '2024-08-28 18:04:25', 1),
(57, 'Ram', 'bereelaramu46@gmail.com', 'Male', '+91', '9390567084', '2008-02-26', '', 80, 40, '', 'bd64d7bac909c21d412bcf0506beee5b', 'ANDROID', 'env-bSGdTCOc7qzteNN-mO:APA91bEPn2TsJZk5ZTUfLDf27dN7Dhs6SdysiA3aenEVlJJABcq7OwaeIlso91u60n0wliaGTdj9O9nBETESF2bXG5NKiwTHGezz-d3HMVpRAuyfAwY600BXxN2Xcml6mCaNIYWTwrP5', 1, '069d3bb002acd8d7dd095917f9efe4cb', 'NO', '2024-08-28 18:24:45', 1),
(58, 'Madhan Mohan', '1984madhanmohan@gmail.com', 'Male', '+91', '7780546977', '1999-08-11', '', 92, 40, '', '5579f97fc29531c122507486b3b96545', 'ANDROID', 'fYgPv336RJ2yMucyE2Fcvt:APA91bEOcW1mkY1NI3Jt2uEx078vW_hhPGBGFyedIssl3h55KD2owi8rc57Q0tlwgBxEADmVZaQSrqhNePFi5kYumRUb4700fogAnUyMexeseP_uI0QI4Sk3RL91yu-SNHO2br4RPfFX', 1, '2f55707d4193dc27118a0f19a1985716', 'NO', '2024-08-28 18:31:40', 1),
(59, 'DEVANGAM BHARATH', 'devangambharath07@gmail.com', 'Male', '+91', '8247242487', '2004-01-22', '', 240, 18, '', '0f14f3638b340f7a6b9bc247b714cb46', 'ANDROID', 'eJjuOLnwSnO4lV4COgYrZ3:APA91bFwn9Ae43dHsnW8MoDSJdcDOpd2IRP-wK10y9wULqUSN5X4M7oFa7VAXfv2HWo6I8M398Ie_TOONvELKk-UhPCHN_fQm0ha7BADD5UKbh98igT4iEKxOq15nN7-aeCcb9dF4sL-', 1, '32b30a250abd6331e03a2a1f16466346', 'NO', '2024-08-28 18:35:01', 1),
(60, 'S Babu', 'sb4182524@gmail.com', 'Male', '+91', '9492554019', '1997-07-10', '', 92, 40, '', '7c8fa180e1b41ed9064728d6fabe7bf4', 'ANDROID', 'fZEviB2wQXuBJ0n9awhIjL:APA91bGFGYsfEaNlSJo26vgeh1DFnlUCxSD5NXXSfQX3QnTKK4wwQ-_6D1zVvQbn1Hk8h8UXIONnERrby6QgJ0jsN7VlhCYWhVghAaklDviCKDONYD63rxzp4VKNS9o8wvmD_Biosxju', 1, 'beed13602b9b0e6ecb5b568ff5058f07', 'NO', '2024-08-28 18:40:59', 1),
(61, 'John', 'boracay.gpt12021@gmail.com', 'Male', '+91', '9701937744', '1963-09-12', '', 253, 18, '', '61ad5ec466b9f6f205416330a1dde6e0e6', 'ANDROID', 'cTaEpoG0sk8RpX4v6IK6C4:APA91bG4fYtfDIGzCjnwwrbtvibZ0IPIyHFcOlwrUaq_UmfZQo_R4v1gujfPjHboSfAkyvfTJArUFYG9MSglCTTpifkWEhCbxYSRc2K_UZzlme8jEmgRl4Y', 1, 'dc5689792e08eb2e219dce49e64c885b', 'NO', '2024-08-28 23:26:31', 1),
(62, 'SUDDALLA Baaw', 'suddallab@gmail.com', 'Male', '+91', '9293940432', '1977-08-05', '', 92, 40, '', '7436114e42649839a6894a9de53c4f6f', 'ANDROID', 'etFooUN3TYuy9J69G4joNA:APA91bFBb51eLTfLjRw_XgNr5QAyb-3IxOaa_IpFacXB5u78X6YsaAooHf7_SHaaIjHH06elwUn94FvseK7emTYrY1vlKNj7QTYZiPfjTQHVJTy4yFR9H2GpjRHGKiwFK8P-eu80GAdS', 1, '8d5e957f297893487bd98fa830fa6413', 'NO', '2024-08-29 08:43:47', 1),
(63, 'Gurram Jayakrishna', 'jayadanger14@gmail.com', 'Male', '+91', '8919980451', '2001-07-18', '', 92, 40, '', '8a7cf1a7dda178ba73f3f69dc2e4c941', 'ANDROID', 'fc8JQzK4RjmAm0kcM-UWCB:APA91bHZtYV6-9U3ak39zXMRQ1vRd_DDtBsQauzxNScTCD6ThnGE2ABLyURE5bBOG_FpkoZc8ENp2Dw_IOnwwry_qal_icaybfHENE6jHgu37hv0wnx3wnfJKYtATPsnCxlJtrOzhUa4', 1, '8f14e45fceea167a5a36dedd4bea2543', 'NO', '2024-08-29 12:22:19', 1),
(64, 'Gayithri', 'gayithri914@gmail.com', 'Female', '+91', '9148612452', '2004-07-05', '', 240, 18, '', '2f3b8f9b4c0f6c3f9f1f5b6dc3c614a2', 'ANDROID', 'c_ZOp8nHSA2xupjdD-J0VJ:APA91bF0dcd1qGlWHkLmS-Ykfag6vz9XZjFKWwIbs2Pw7LecWeJtzJc4EpV2LccgLQlqe3kEFP_aZ2YqXWmuOtBkQNLVCyi2X_9YLTdRW2MabWmoG81I1TciXHxyVOJWQ5ar1ZxL_X-3', 1, '4f4adcbf8c6f66dcfc8a3282ac2bf10a', 'NO', '2024-08-29 13:55:58', 1),
(65, 'Basa Gangothri', 'honeychinni0089@gmail.com', 'Female', '+91', '9346635021', '2004-05-09', '', 22, 36, '', '83d0b0e2ec4a719a5ad195cf9239da58', 'ANDROID', 'eiF88cajRGmn7grHjOWRg7:APA91bFaeLEaS2QgbSIZ-mIwqiFT_-N10Le30ltW8i36uUsg5ftIkOVAb91s4nzFI7FCaoDECnK0ZBoVRoNiJsUtT5LdK_qLPbRggZChHKHOaHvHLYgvyZ-FRFDqGqM0eVHXateTKOJw', 1, '0ff8033cf9437c213ee13937b1c4c455', 'NO', '2024-08-29 14:03:36', 1),
(66, 'M V Sruthi', 'shruthisree1432@gmail.com', 'Female', '+91', '6303950004', '2003-08-07', '', 92, 40, '', '9872fe2bc4c7fda331240250f0fcbc21', 'ANDROID', 'd5B1BfPPSnanoLTTI13vql:APA91bFzcZNOZAD33PtC2uC7hGwMCQ6O0PyCQTfW1haMp7orZM0ccJZL2-A_5u4u9w5hz0ex3PTZ4tvxFFt_9scAvTzeiKFLdi2T9KlhC5rBDqunQqVnZesk5ImRTaWLFJdvPEzwAk-y', 1, '138bb0696595b338afbab333c555292a', 'NO', '2024-08-29 14:11:42', 1),
(67, 'G suresh', 'sglp6638@gmail.com', 'Male', '+91', '9581982628', '2000-12-15', '', 81, 40, '', '6659fcfb38e40824d000cc9db65e76af', 'ANDROID', 'c-cpGU1SSQ-AL7Bkv70par:APA91bF4gZ5Q9DskuOQFOnkTJcRPI7aVD0bLf3Y1M2hGJjukgKIHqaCP8h6jFq9k__7qFv4xHypjBtxoEDT1dEFId4t-OTQ9RGmWMgRE3iyXpQPSfppBhhOg1zf32CkHvkcMnkGXhhR5', 1, 'eae27d77ca20db309e056e3d2dcd7d69', 'NO', '2024-08-29 14:12:28', 1),
(68, 'Bhaskar', 'sanjusanju21253@gmail.com', 'Male', '+91', '6309870756', '2000-06-17', '', 92, 40, '', '9254eeb1d07744e010632876be63c2c4', 'ANDROID', 'caJG8c0XR16_QBDv58pmJx:APA91bG0RdlBV62680XPBJ3Q8k6mNWc8B6bN-DY_P-7wSUmQhigfNcTLm37ZXAA4dkQ3nac-QaWWJLbfiJAG9RLC4WnQXg2S6HO9bxjzwBXPves0mKKFvEYPsLTlndYFrfZK3oXGZl0J', 1, '5c04925674920eb58467fb52ce4ef728', 'NO', '2024-08-29 14:13:29', 1),
(69, 'Sruthi', 'sruthi@gmail.com', 'Female', '+91', '6301873731', '0000-00-00', '', 92, 40, '', '694d886eb0c461d5e3b97013cf97f0ec77', 'ANDROID', 'fQTzjaCqQY2DuIIw11mZ2b:APA91bGCjrEfpZf_BKfnaGpYs-E_78cc9ytU_cwuDmFB8jL1KKpOS0jVTxrV7TY0_gvmoFFpPEeB6avfyEJjqOcD-W624EYGGME9scsIbnrVDU0sNIQ1MhYyNl1dJ6ePXDQIMA-h1Edu', 1, '4f4adcbf8c6f66dcfc8a3282ac2bf10a', 'NO', '2024-08-29 14:14:43', 1),
(70, 'Palli Keerthana', 'keerthanapalli416@gmail.com', 'Female', '+91', '9652250561', '2002-03-21', '', 77, 40, '', '935108c48c046d610d7bc0a0a3809df1', 'ANDROID', 'fwuQdOtpTQSozUNg1geOhA:APA91bFw2P-TdTu0N3QN1owX94h_ekp3nkABIDjEkYLHNjI8_hGAcp6gHbP6xA0H6pmJiW2oYNjDnqWUD6-8CzKZ4OF_jDV1aPceNLp4yV_gMcxlyq2oAXiXWrL1eLNIsSg4hLaS0RSF', 1, '66808e327dc79d135ba18e051673d906', 'NO', '2024-08-29 14:18:50', 1),
(71, 'Balaji n', 'balubalaji35813@gmail.com', 'Male', '+91', '8296349693', '1998-07-15', '', 240, 18, '', 'f79897d20aacddb2c95f269010bccea1', 'ANDROID', 'egLnE-a3TXuS6_hwL1DoBA:APA91bH0_EyUhNfNt-OSX6tw4f_ejq0uvnSz1vob7qidFZdns_CjM3orSlHmSe3MR3JLZLOkXj_Vo5EJZeA6DbI8iohPmxEBvOOvgKA70o0ZrXDvbK5j4bRRxq-BSmQgFhet02fsnXsY', 1, 'd34ab169b70c9dcd35e62896010cd9ff', 'NO', '2024-08-29 14:22:18', 1),
(72, 'K narendra', 'knarendraking69@gmail.com', 'Male', '+91', '9177690142', '2008-01-08', '', 92, 40, '', '002268d72694b966fea133646a3b334a', 'ANDROID', 'cQ9qCWIKTqiTZ_qFNij__n:APA91bHl7QNDd6y9-eyG0jbqR1xLMQDjZRU1OaP0V1tF5IlwOtha6DdGpqu0nZdqpKTjGH5glOhjoo3e9vDaGL4aoIofot5K50fCQ4fQqjeaKuC-jJZnGwIfAeNYdSf9Aptvob7w7TAO', 1, 'ac1dd209cbcc5e5d1c6e28598e8cbbe8', 'NO', '2024-08-29 14:56:22', 1),
(73, 'Harshitha', 'harshithaediga4@gmail.com', 'Female', '+91', '9652124215', '2006-04-27', '', 92, 40, '', '38e81231e072349188ea4e0c94a87426', 'ANDROID', 'e2wO7xYBQM2uVqGKv7HwB2:APA91bGHQ60jbBv6G3j9CpsE2QF-LTBcwr0TUVoYaRHOzwLFGA5imaoH3pxPPrYUdeuzoRdr3EIBSrq6Drrde-OuqH-GUwKQyujD9JbkVTgZc-Ghm1D5etjluDjQm215VDdxphZCMbFY', 1, '8d34201a5b85900908db6cae92723617', 'NO', '2024-08-29 15:01:43', 1),
(74, '', '', '', '+91', '7338059839', NULL, '', 0, 0, '', 'b8593e93876ee095a39e7da9a0ba8217', 'ANDROID', 'fWYbb8VPQk2LZCYAoIG8TP:APA91bGwoxhM5XeMKYlER_nLd47AGnxEF34ZcQSz4cYdGVyr6nQA0IwpOmVXu6XLUagCdA-3YTXB4n0am1uK6wJ9HVAXn6BEKAbR6EDDDlysHyew1-6jEjP-uFdfy70cd4Z7yIKcnHAt', 1, NULL, 'NO', '2024-08-29 15:02:46', 1),
(75, 'Amrutha varshini', 'varshinimamrutha@gmail.com', 'Female', '+91', '9494667748', '2005-05-13', '', 77, 40, '', 'c1249201c6c02c917bc3a2525a2d3b34', 'ANDROID', 'edmOijKTRyOk2-bTNaLJF9:APA91bECtbP2bJRNzpfGGMSbBMsDZjBZ5kzbN_J1LcLHsGvT-ee7PnONJDvjCsIrE7VsqCuwb8ekiyikLhvvWuTeA8bKBVHVkpc0To6GaSgiPWLsRh5pUCLaWXNyGB8bDmzTtzeEW8DK', 1, 'db8e1af0cb3aca1ae2d0018624204529', 'NO', '2024-08-29 15:17:30', 1),
(76, 'Madhurya', 'raghum2891@gmail.com', 'Female', '+91', '7204938172', '2005-01-01', '', 240, 18, '', '297b0f1d0b9429d90df1edae08ef06d5', 'ANDROID', 'empty', 1, '766ebcd59621e305170616ba3d3dac32', 'NO', '2024-08-29 15:47:48', 1),
(77, 'K.S.JAYASREE', 'ksjayasree815@gmail.com', 'Female', '+91', '9341455776', '2003-10-31', '', 92, 40, '', 'b8f98d377df8fb7407d876cb4ec6b16e', 'ANDROID', 'fC4sBglZQeqHdOBv1OuSax:APA91bHXM354_ohUf9tnbu1sGXLX-0chSW-w9iuoSViODVLLfC3vg4TFr8y6hdHMDFpj4EX5Z79YF0cbG-YDJ_cQOnN4DwmyLy3ib1o8vIrQlqD1yw8BQEhz-YmygB9kJ3EQyOJrHyeG', 1, '64223ccf70bbb65a3a4aceac37e21016', 'NO', '2024-08-29 15:49:26', 1),
(78, 'N Subhash', 'yogisubhash26@gmail.com', 'Male', '+91', '7780267041', '2003-10-23', '', 92, 40, '', 'cd814861a41a0804570322a72f57320c', 'ANDROID', 'ejcvC1OSQZmyDj3p9uIcJ5:APA91bE9Mfbfe178ZUpCdlrDERy7WlGRU1OVfM7iiwBvV0xtUI3-GbS8RyHkxIvEE_KNxVPX6RyChI6LD3yOEZJ7yyZ4ahDLWFlLuxJOpaYsaBgc3DLsrzrb6H0E_stUZ69XsyNXZJfH', 1, 'e4bb4c5173c2ce17fd8fcd40041c068f', 'NO', '2024-08-29 15:52:38', 1),
(79, 'A.Mithun', 'saimithu415@gmail.com', 'Male', '+91', '8309689719', '2004-01-10', '', 92, 40, '', 'bec5ec32350f7bb3227d7e94c1455d7a', 'ANDROID', 'dc-k1j2OTnO29kX5gTmdUj:APA91bHrHYMDhrw9iLS2BN-fEoKyIzfbpm1kDFIKTaC1fz5F6f1Gl0nKf9p2tTmbLDM448ZftuDUniGLSSg6bkWsDmOp0WCO6hwApp9l72QFNFNXNsUoCzzacgANDQuozZY-hIG8K1jI', 1, '28267ab848bcf807b2ed53c3a8f8fc8a', 'NO', '2024-08-29 16:01:43', 1),
(80, 'Darshan DL', 'dldarshan035@gmail.com', 'Male', '+91', '9538096760', '2000-07-26', '', 240, 18, '', '365ef10b2862727314999d1c122822fe', 'ANDROID', 'f2GMWLOeSYapW9QFTZ_SRq:APA91bHO0Z9TGVH9RYIR7ILLiWsrfwz4brzC682XDG9I9IiVqCzhyIAK0ZzBzIxNnPac0QhWOPkAdPdBcnnZYPTy6TQoL6Ks1Td7JTApq0x2TUMD-5ui0vDzNLBPqwWzgwB5DCdY04WA', 1, '94c7bb58efc3b337800875b5d382a072', 'NO', '2024-08-29 16:09:54', 1),
(81, 'M.deekshitha', 'ddeekshitha082@gmail.com', 'Female', '+91', '6301511625', '2004-05-08', '', 92, 40, '', 'fdc965a1fa5f15bad0ce7d6591e3516d', 'ANDROID', 'fDbYe_TbTEybpoC-0QbZN1:APA91bHbTNo9xNumlvMSypmx1Y7jGlfgw0UUNMfGvnhTds9jR15XANJsgrXoB96PxCRpjwPWXECqJpzBPjK_BYS5KfjIZAEAFlDgR579d8VXcnGQtUSIQjD30Za1IKd76jCLW5KZEWGo', 1, '298f95e1bf9136124592c8d4825a06fc', 'NO', '2024-08-29 16:11:45', 1),
(82, '', '', '', '+91', '7483839453', NULL, '', 0, 0, '', '6461daffa483f88664a71e840d689ac2', 'ANDROID', 'ehSGY8QNTIWUFDWyitPbtZ:APA91bFG0w_B_qI1fZqNvBbmxnWkXOuKj9xrcMEi7gCSkwnSjRrcnP8GU9vKltqnBMIw1_xVAyKuBT-tj2L_TnkFu9ujpd3Lz25pf5Plv9ygpfG1QWq8x6BWflJV2DOVR6ueAEH7JPti', 1, NULL, 'NO', '2024-08-29 16:37:15', 1),
(83, 'Naveen', 'knn22157@gmail.com', 'Male', '+91', '7330711045', '2007-02-16', '', 92, 40, '', 'f0f0013e6117b0b952c4902152fadcc4', 'ANDROID', 'cxG8dNe4STqsm9hS1MOzpJ:APA91bHVPOLdpkYXhHzTsTUFsYWtNFp-RlN_G76jwL5oj2Si1pWaCP3YZg83tSM2gsk68vfK8E_JX0No569P59HnC-nLIp82lOLC27uTRsM2ifu13yEeG6-BCNix5l16SRkLXbt-ZoVv', 1, 'e744f91c29ec99f0e662c9177946c627', 'NO', '2024-08-29 17:07:09', 1),
(84, 'Gagadher', 'naveenkn533@gmail.com', 'Male', '+91', '9900769653', '2004-11-04', '', 92, 40, '', 'aad65279ce76fcb48281cfb5c0899362', 'ANDROID', 'cxG8dNe4STqsm9hS1MOzpJ:APA91bHVPOLdpkYXhHzTsTUFsYWtNFp-RlN_G76jwL5oj2Si1pWaCP3YZg83tSM2gsk68vfK8E_JX0No569P59HnC-nLIp82lOLC27uTRsM2ifu13yEeG6-BCNix5l16SRkLXbt-ZoVv', 1, '8f7d807e1f53eff5f9efbe5cb81090fb', 'NO', '2024-08-29 17:15:02', 1),
(85, 'Kummara sowjanya', 'sowjus179@gmail.com', 'Female', '+91', '6302368400', '2003-03-16', '', 81, 40, '', 'db6142d285b707093bbb93d2e66d1f4e', 'ANDROID', 'cspuRsB0R224dlUmMB_nV7:APA91bEVh4Da8najy9ndN7ZIY-2dNgpTPVP_-5CGMDzKkOhrRx3XwDPbNPU452XkRhJC1pCqrPvva1emKyw0LZn-TypyMC7Z8j-2TYwcQFGSbDs-GtfP5YSsoyQiJXiMzvz1SoLgGnJ0', 1, 'e57c6b956a6521b28495f2886ca0977a', 'NO', '2024-08-29 17:21:43', 1),
(86, 'Hari', 'hh8122579@gmail.com', 'Male', '+91', '9640997513', '2009-02-13', '', 92, 40, '', '89844a63d440c997a50012a573b1cbad', 'ANDROID', 'cxG8dNe4STqsm9hS1MOzpJ:APA91bHVPOLdpkYXhHzTsTUFsYWtNFp-RlN_G76jwL5oj2Si1pWaCP3YZg83tSM2gsk68vfK8E_JX0No569P59HnC-nLIp82lOLC27uTRsM2ifu13yEeG6-BCNix5l16SRkLXbt-ZoVv', 1, 'c8c41c4a18675a74e01c8a20e8a0f662', 'NO', '2024-08-29 17:23:27', 1),
(87, 'Naveen', 'sreenusreenu30693@gmail.com', 'Male', '+91', '9989215308', '2009-02-06', '', 92, 40, '', '1dfd258e81d1ec25aad21ae098bba14b', 'ANDROID', 'cxG8dNe4STqsm9hS1MOzpJ:APA91bHVPOLdpkYXhHzTsTUFsYWtNFp-RlN_G76jwL5oj2Si1pWaCP3YZg83tSM2gsk68vfK8E_JX0No569P59HnC-nLIp82lOLC27uTRsM2ifu13yEeG6-BCNix5l16SRkLXbt-ZoVv', 1, 'b9228e0962a78b84f3d5d92f4faa000b', 'NO', '2024-08-29 17:29:31', 1),
(88, 'Berila bharathi', 'nn2644495@gmail.com', 'Female', '+91', '7337426173', '1991-05-06', '', 81, 40, '', '5cb3613773f512b618ea23e332c88b10', 'ANDROID', 'fPuyXC7UQ6GxdO6QwFF5wk:APA91bFcP8UQWduQq90S8idPOKQE3XCn358qGZHwEZAVsUpPkhQjVM1tjTXAPr2p3DBVBSGC7Ea31LB6GRmXSaaEDiLH2oboDB6m39SOQASClY3bbj4LBh1bjWPj4SRes865ARFaELb2', 1, '4b6538a44a1dfdc2b83477cd76dee98e', 'NO', '2024-08-29 17:55:21', 1),
(89, '', '', '', '+91', '7019291181', NULL, '', 0, 0, '', '20feb490a2c5a66332a7233712fcff53', 'ANDROID', 'd0x1WqNWQ3GR-jc5oDcel8:APA91bFNawGHTLyyjrzRHEql_smvxbTLnNDyftxbP0PjB7LnH3spUpXUvA5HsujqVMzzE0OzD3tD9ZjKNNIMKF6Hddi7gMJ2N6BP3x0sr-BuhtcZAmABGBXfWxfQr4I_sDYueBTMyQmu', 1, NULL, 'NO', '2024-08-29 18:01:15', 1),
(90, 'Suresh Suresh', 'sureshs70570@gmail.com', 'Male', '+91', '8309363523', '2005-02-25', '', 81, 40, '', '90658239f3fa27f55aa37966a399143465', 'ANDROID', 'eRpT0q8HSMeurPbGhXaXze:APA91bH19nJVU8FrD5WDTUfkGSKNVFn_UtatigeY7cCH0m8Mnbct5lRa6-QXm9mLYZGzV3VBf-R5djRNQhl747N4ghzXXzWfkCzOigIEqbGTfqPQ5ZxqR2nzhd5VeoHacBb9xusLtnwb', 1, '89fcd07f20b6785b92134bd6c1d0fa42', 'NO', '2024-08-29 18:09:18', 1),
(91, 'Shabari', 'shabarish8886@gmail.com', 'Male', '+91', '9391217041', '2005-02-25', '', 92, 40, '', 'e6daf8645b9323021363d0d40c8b22e7', 'ANDROID', 'eCalFSZVTeK4TKZ497w8pM:APA91bEBkJEw9RSFM9IdNJX6_d7GpGPh6tLtjFWJ3tiU4XoOg0q01z73FtGinIehF9i-f43sLSNJgnQF9LBiymR8Fw5jhQKRNRaFclRjjZynh6MajQkxBK1rYvVOVgfEQz82oOCZ5LqY', 1, '556f391937dfd4398cbac35e050a2177', 'NO', '2024-08-29 18:58:30', 1),
(92, 'Sreedhar', 'ksanjevarayappa7731@gmail.com', 'Male', '+91', '9063183005', '2007-09-13', '', 92, 40, '', '92dd1e2265ae2aeae9f27b23b1dcc76ae8', 'ANDROID', 'cxG8dNe4STqsm9hS1MOzpJ:APA91bHVPOLdpkYXhHzTsTUFsYWtNFp-RlN_G76jwL5oj2Si1pWaCP3YZg83tSM2gsk68vfK8E_JX0No569P59HnC-nLIp82lOLC27uTRsM2ifu13yEeG6-BCNix5l16SRkLXbt-ZoVv', 1, 'efe937780e95574250dabe07151bdc23', 'NO', '2024-08-29 20:26:37', 1),
(93, 'C Nanda Kumar', 'taraknanda32@gmail.com', 'Male', '+91', '9390958232', '2003-08-26', '', 92, 40, '', '973afcf687ba43cda3b5922cf03dd547', 'ANDROID', 'c5RgAac9TTiK6bowsthSae:APA91bGlpw86YSJVzwAouFmir78kV2oqWiQN_ay02tzjzc_Nq5p3BlWyykNTLvoRabg6sTASYlmx-TbDnQph24LFq1RZFlNq-Kiz_5YvLqxoIydH0_7pKNsB8TsB_TyNJpVGhMNyFgTe', 1, '4ffce04d92a4d6cb21c1494cdfcd6dc1', 'NO', '2024-08-29 20:51:56', 1),
(94, 'Udhay', 'ravikumar960314@gmail.com', 'Male', '+91', '7780385057', '2007-10-11', '', 92, 40, '', '493be0cd8fa3473776cb1a19627c3669', 'ANDROID', 'cxG8dNe4STqsm9hS1MOzpJ:APA91bHVPOLdpkYXhHzTsTUFsYWtNFp-RlN_G76jwL5oj2Si1pWaCP3YZg83tSM2gsk68vfK8E_JX0No569P59HnC-nLIp82lOLC27uTRsM2ifu13yEeG6-BCNix5l16SRkLXbt-ZoVv', 1, '2f55707d4193dc27118a0f19a1985716', 'NO', '2024-08-30 09:23:33', 1),
(95, 'Sai', 'saicharanhcharan@gmail.com', 'Male', '+91', '7676078845', '2006-04-07', '', 92, 40, '', '0173703c37049bceaed946854c8acdd1', 'ANDROID', 'cxG8dNe4STqsm9hS1MOzpJ:APA91bHVPOLdpkYXhHzTsTUFsYWtNFp-RlN_G76jwL5oj2Si1pWaCP3YZg83tSM2gsk68vfK8E_JX0No569P59HnC-nLIp82lOLC27uTRsM2ifu13yEeG6-BCNix5l16SRkLXbt-ZoVv', 1, '4e0928de075538c593fbdabb0c5ef2c3', 'NO', '2024-08-30 09:28:24', 1),
(96, 'Naveen', 'beerappa1467@gmail.com', 'Male', '+91', '8861271694', '2007-02-15', '', 92, 40, '', 'a17c9338b6315de54f699fa8ee232b0b', 'ANDROID', 'cxG8dNe4STqsm9hS1MOzpJ:APA91bHVPOLdpkYXhHzTsTUFsYWtNFp-RlN_G76jwL5oj2Si1pWaCP3YZg83tSM2gsk68vfK8E_JX0No569P59HnC-nLIp82lOLC27uTRsM2ifu13yEeG6-BCNix5l16SRkLXbt-ZoVv', 1, 'da0d1111d2dc5d489242e60ebcbaf988', 'NO', '2024-08-30 09:53:33', 1),
(97, 'Sai', 'karthikkskarthikka18@gmail.com', 'Male', '+91', '8904464013', '2006-04-27', '', 92, 40, '', '2176f9e6531fbd853fb5eb29c6f9b616', 'ANDROID', 'cxG8dNe4STqsm9hS1MOzpJ:APA91bHVPOLdpkYXhHzTsTUFsYWtNFp-RlN_G76jwL5oj2Si1pWaCP3YZg83tSM2gsk68vfK8E_JX0No569P59HnC-nLIp82lOLC27uTRsM2ifu13yEeG6-BCNix5l16SRkLXbt-ZoVv', 1, '0d0fd7c6e093f7b804fa0150b875b868', 'NO', '2024-08-30 09:57:20', 1),
(98, 'Vishnu', 'vishnuvishnu49663@gmail.com', 'Male', '+91', '9902126170', '2007-05-18', '', 92, 40, '', '71076ae26c6da4fbf7d8d615d3e464f5', 'ANDROID', 'cxG8dNe4STqsm9hS1MOzpJ:APA91bHVPOLdpkYXhHzTsTUFsYWtNFp-RlN_G76jwL5oj2Si1pWaCP3YZg83tSM2gsk68vfK8E_JX0No569P59HnC-nLIp82lOLC27uTRsM2ifu13yEeG6-BCNix5l16SRkLXbt-ZoVv', 1, '3ad7c2ebb96fcba7cda0cf54a2e802f5', 'NO', '2024-08-30 10:02:00', 1),
(99, 'Akash', 'lovelttony8343@gmail.com', 'Male', '+91', '9880513237', '2006-01-10', '', 92, 40, '', '87be0d396c073930e84c4e16a5ed256e', 'ANDROID', 'cxG8dNe4STqsm9hS1MOzpJ:APA91bHVPOLdpkYXhHzTsTUFsYWtNFp-RlN_G76jwL5oj2Si1pWaCP3YZg83tSM2gsk68vfK8E_JX0No569P59HnC-nLIp82lOLC27uTRsM2ifu13yEeG6-BCNix5l16SRkLXbt-ZoVv', 1, 'f457c545a9ded88f18ecee47145a72c0', 'NO', '2024-08-30 10:06:29', 1),
(100, 'Naveen', 'jayajayanth244@gamil.com', 'Male', '+91', '9535956170', '2006-10-15', '', 92, 40, '', '9a3f8921f1c8f1ddfc48c07e7509b14d', 'ANDROID', 'cxG8dNe4STqsm9hS1MOzpJ:APA91bHVPOLdpkYXhHzTsTUFsYWtNFp-RlN_G76jwL5oj2Si1pWaCP3YZg83tSM2gsk68vfK8E_JX0No569P59HnC-nLIp82lOLC27uTRsM2ifu13yEeG6-BCNix5l16SRkLXbt-ZoVv', 1, 'f9a40a4780f5e1306c46f1c8daecee3b', 'NO', '2024-08-30 10:09:54', 1),
(101, 'GOLLA RAJESH', 'gollarajesh6000@gmail.com', 'Male', '+91', '8688474645', '2002-06-04', '', 92, 40, '20240830111825.jpg', 'a25d3b4a1486c1e3fcf39c8dfe7a9a96', 'ANDROID', 'eRj9B8T-RtyeRQ2oEouLSD:APA91bFshHTem0iuqa4_PYLMO92i3AzVupo6BRMOEKn7SgthZ2LRlVqievHq59EwQLbpuP4oJyjyiqLAhdiqeVrYGdNdNoP-YbmWD96r7LQV_Q8MKzM23CSPAPF1dq2j68-jreFb9-wm', 1, '9c82c7143c102b71c593d98d96093fde', 'NO', '2024-08-30 11:15:12', 1),
(102, 'Manu', 'mummlamanohar9966@gmail.com', 'Male', '+91', '9347990180', '2002-06-06', '', 81, 40, '', 'ef9ececd35186f800edcfee116153862', 'IOS', 'ceUuikN1a0e8ohyMJFyefA:APA91bFLTmkDNe4WuRF-jWbGZcfVKpov1MpvFy8URBLX1Ko5N7BuroxmZ70QdXH912Uit0qaqjMDRZ1FH3n4YDv8IwA5d_YQyvmt6f1hn5DFLR-oornsIMFXJprVvZLtcR0XQ1CfDQeT', 1, '432aca3a1e345e339f35a30c8f65edce', 'NO', '2024-08-30 11:25:30', 1),
(103, 'Anjali', 'anjali42792@gmail.com', 'Female', '+91', '8861153024', '2003-02-21', '', 240, 18, '', 'de916ea6c6a096c5384ce59e0c4ee76b', 'ANDROID', 'empty', 1, '84f7e69969dea92a925508f7c1f9579a', 'NO', '2024-08-30 11:51:30', 1),
(104, 'Raju', 'raju@7259gmail.com', 'Male', '+91', '7259114794', '2006-04-06', '', 92, 40, '', '9ee4e0abfa58faaf47db4343a82ec677', 'ANDROID', 'cxG8dNe4STqsm9hS1MOzpJ:APA91bHVPOLdpkYXhHzTsTUFsYWtNFp-RlN_G76jwL5oj2Si1pWaCP3YZg83tSM2gsk68vfK8E_JX0No569P59HnC-nLIp82lOLC27uTRsM2ifu13yEeG6-BCNix5l16SRkLXbt-ZoVv', 1, 'e5f6ad6ce374177eef023bf5d0c018b6', 'NO', '2024-08-30 12:24:47', 1),
(105, 'Tadipatri latheef', 'tadipatrilatheef123@gmail.com', 'Male', '+91', '7995440533', '2002-02-28', '', 81, 40, '', 'a3f0f77ea2d9368cfda583a162e12dd0', 'IOS', 'c7CC_A_ZxUBUnyP7lvtj7S:APA91bFbdLLR0s_rNL6shiIpTjl9EYmMqa0DR3ODAQrhc2IrJP3YkwldSmUUNn6OahIdLiPaVAtWZ7DRrRQzLFb4RVDbymKDT9zAV1p7qzzmyY7NAkE3DJ57En_U9q1QlLpx5r_XYhJY', 1, 'd07e70efcfab08731a97e7b91be644de', 'NO', '2024-08-30 12:27:05', 1),
(106, 'UH Shashank', 'shashankshashank3325@gmail.com', 'Male', '+91', '8688085201', '2004-04-13', '', 92, 40, '', '3059d8108e9c39eaa9c4d6ef96915952', 'ANDROID', 'dZHN2i_CQ0OC9efoTgHr2o:APA91bEmYyLRf-AVurKYPMrwU0Y9tevZUQBTx_lNDyGCq6Qn1CTTPQ9ymB6ZjaNtDZaxJqFR77M3Bg4-MTnuBSRRGeFrGD5LuEcpkIg-Wqg__s8DJnpBOWvGwsowUR043xWyA6-eTqYv', 1, 'b4a528955b84f584974e92d025a75d1f', 'NO', '2024-08-30 12:46:42', 1),
(107, 'N Aswini', 'a45413482@gmail.com', 'Female', '+91', '9030134351', '2004-01-25', '', 92, 40, '', '9e539f67f27f8cedd0c67ce477db3fc5', 'ANDROID', 'fp9Gf3E5RPKj8wQZeaiS0h:APA91bHjMaGTVJS3EwRhW8rN-JcVzQNGvRCAXbPG4PF8e7vUjqU-r16FvtcT94DTRhcliFpQRRu9RVGGpsvzQwKe2tXQxaPEz7qMF7DHghHhCkf_5tQ-9V-uO-DyTE66xK721rxkku5e', 1, '89f0fd5c927d466d6ec9a21b9ac34ffa', 'NO', '2024-08-30 12:54:22', 1),
(108, 'Naveen Kumar', 'naveenkumar13433@gmail.com', 'Male', '+91', '6302630515', '2003-10-29', '', 81, 40, '', 'bf053504368a73d6b283686b9c8dcb89', 'ANDROID', 'c72wgapMRnqxBAjM0suhdI:APA91bH4OFbe5DxQqOtP3xlpW-wMottXEHVQZiXRFjTFyB8fSSOX4d43k1rPNoOz0HV99XF-QUfl4SRJ_p7gf-Pnnsk7lr2oWo3PoOYMTOCT_DJQHovoSRV7l0aksxoDIHj-nlqlg6qB', 1, '352407221afb776e3143e8a1a0577885', 'NO', '2024-08-30 13:24:35', 1),
(109, 'Ashwatha Narayana', 'nashwatha80@gmail.com', 'Male', '+91', '6363279609', '2001-06-22', '', 240, 18, '', '0bda8bbd7ee58d415ab503baa61ce270', 'ANDROID', 'fUXwsFGUSWSk7tAkWqx7RP:APA91bFUinxEfB9zNfU2dSTtG3Kv1hr2CeB1Sq4pBlsB1ysvmU3LKxs7SU9mqBcduMIM6Joz7dPgEyojrFylyLAl_ELJcExEzfDLYxRMPSohASrSmtJAqW4orQhIJ2GUiyOxZSq6vpRy', 1, '3e89ebdb49f712c7d90d1b39e348bbbf', 'NO', '2024-08-30 14:46:43', 1),
(110, '', '', '', '+91', '9030438029', NULL, '', 0, 0, '', '40227c97827cf0d23fb23fa6797fc975', 'ANDROID', 'dvNrUNhfS1qJO4yM34fiIS:APA91bGWfrqbFZeavdEjUaDf5OZgJp1YsNgfbrQYNRpTJi1RhIQpjU1ymFf7UoHPOg-fh8PAkyoa0GxF57S074Y0tF3Cqpq8Jk3EDN96UxtPwz6Hu0Hivi1z-7FZBoBM5Tub8k0OyCpj', 1, NULL, 'NO', '2024-08-30 14:51:17', 1),
(111, 'K Siva Prasad', 'sivaram9121@gmail.com', 'Male', '+91', '8247229469', '2003-12-27', '', 92, 40, '', 'f51fcf36652efde01833e80a364cf900', 'ANDROID', 'doM_JQQ_QgOMEogRd8V9r9:APA91bF2z298Vy-LrSov_wYEtQ6wWmqghGFEgwbY5mgPmGKziqfRqNuVv63iIdQ7jsUk3a0EzPXqJlbIpoYaXIte9N7zVEVhplcz5O_bWqw87OSXzyFcIbk-pXl5gAc1Clg-dgpFYODA', 1, '9cc138f8dc04cbf16240daa92d8d50e2', 'NO', '2024-08-30 16:00:44', 1),
(112, ' Charan', 'charanacharana219@gmail.com', 'Male', '+91', '9676998118', '2005-01-02', '', 81, 40, '', '9cf194882580e7c33e58f38c54bd5186', 'ANDROID', 'dMq2SzlSTk-HHuJQj16lN8:APA91bFnf6cMi1_O3xhtbuKOxpQbEHPTrf3k4uG3_WYMwWCz1DBYspAOFYKqakQBl59Dh1boCEi_OUDsnblWfs8a5YuyYIY-GdUEjzlO7PiSKkKq9YhusRgKm_MIQVSqoskQMyxNCjk_', 1, '0d0fd7c6e093f7b804fa0150b875b868', 'NO', '2024-08-30 17:52:36', 1),
(113, 'Golla ALIVELAMMA', 'gollaalivelamma9596@gmail.com', 'Female', '+91', '9440095694', '1976-05-11', '', 92, 40, '', '5da83014f19d475027285b301fcca61f', 'ANDROID', 'fRSS7IRdTmS-fQxy38Crcg:APA91bHe7YANno84TjDnySgpUW9VPe5PISSZFDdzcM-t45onATpO7Irfy5ZZVAzzxS0dTsAHAkA09MFBz0CoqLALMFFnzXGPsE24vS6qb-D-jwRe958oq8d9WH5eEv15Pe5dIjze9aTN', 1, '47d1e990583c9c67424d369f3414728e', 'NO', '2024-08-30 19:45:56', 1),
(114, 'Naveen', 'naveensanju112@gmail.con', 'Male', '+91', '9347492728', '2004-07-19', '', 92, 40, '', '67ec4b7bb8b3eda62d9dca4c9197af2c', 'IOS', 'cHMZ--2aHU04rrY2hbiTZb:APA91bH-PlIpJEtCdcMl4n6SxMm6AqcIcK_362VbT0GI-cQgWHrDLNRRKFFsvXaqNirA8xj4CRboSX51AAPJz_vAfhe5OtkA_JJ5vFJqrgvjQTRE5yJOZE4iVgE-5u4nxKW5vz22vGrK', 1, '3cf166c6b73f030b4f67eeaeba301103', 'NO', '2024-08-30 20:16:52', 1),
(115, 'Naveen Kumar', 'naveenmn79933@gmail.com', 'Male', '+91', '9573213866', '2002-02-24', '', 92, 40, '', '4e8af816ecafaf950f6578de6de466d0', 'ANDROID', 'e2Guq3eLTeq_y9hCzV19t7:APA91bEAkfLXBcBzxG0Y4kLOfZuvslomTbcSuTSi1KnlkjBaxFhB3gGyFMkGLQt68YX_4PK3T9y9LryhQ1O2YF8P8nynJjWR2CEWtDy2XwfeoDzwvPLgc-bdFMaDlCWgI0ETZiLEZCAP', 1, 'fc49306d97602c8ed1be1dfbf0835ead', 'NO', '2024-08-31 07:07:38', 1),
(116, 'Khaleef D', 'moulalid908@gmail.com', 'Male', '+91', '9705891388', '2004-08-10', '', 81, 40, '', 'eb7bba07166ec9be5bcbdf58d72d13ec', 'ANDROID', 'dqWaBjKJQ-GB6JzGR244Q7:APA91bFrXiCbZNxnfm1_K86NFF66mdv5w_1XvgAomO_jP6QJr3yFDWwBiQPrt8Vc9vs0zVjPvt8_PRx78Aj50WxAX84GBwOjrqysMG3A8_UoSkhrwO9v5HH0yQCy4ArWrcRZve4djOWo', 1, '0d7de1aca9299fe63f3e0041f02638a3', 'NO', '2024-08-31 08:30:52', 1),
(117, 'Bayamayappa gari Naveen', 'bnaveen8688@gmail.com', 'Male', '+91', '8688993415', '2004-03-13', '', 92, 40, '', '90865fdf6afd8693226a60b4292269b0', 'ANDROID', 'c0Mt68zWSKyL286M_8DAFW:APA91bEspFb9_cwctbpDqlwoE9b1y-2IcF3i47rDcSZYiGJiN5f5_BN3D6GksJ3wsIlwIPmf2D7FVNyXT1mr45nwAKdcc9ItSzVlPjI23kOGAENgGcjdILDXjhj_WF62HoZowfMrDOns', 1, '202cb962ac59075b964b07152d234b70', 'NO', '2024-08-31 18:51:09', 1),
(118, 'DASARI SAIPRASAD', 'saiprasadbabu69@gmail.com', 'Male', '+91', '7416537414', '2003-04-16', '', 81, 40, '', 'b140e8ebecc98b146f8c9a8c10546ffb', 'ANDROID', 'dBd1HHdbSC2UV1CmlO87x5:APA91bER8jLjruF_t1K9vUx5h7hXtK4v82FSBq-sb_tLyEGSiS2Mbqazd8Q8cV-ZTLn50kxQs2rSg46ByrXSCB-IRkZnTDopsSbrqZXsiqzdoL50jH0yBf2f09gMy8vHUQYyMsZ65x94', 1, '7250eb93b3c18cc9daa29cf58af7a004', 'NO', '2024-09-01 12:03:59', 1),
(119, 'Mahendra Chari', 'mahichari1079@gmail.com', 'Male', '+91', '6362791079', '2001-09-19', '', 240, 18, '', 'b41621c42b167f4a804c681bdd6769db', 'ANDROID', 'ff_vLjHNRSelU7fyp-WZ_4:APA91bGkhAhi8z3Z_inPLsBUnhwO9x9b_JYoUmRfEzxSHUgoeJqv-nn8e4zTvF-7TBGk1cikbLXQFrKR7iiTYAqk-ApQJPfgc6xsG5wuzL3auLWvFjHzomEh_npIdYuCZRit5DRr4-Jy', 1, 'd67d8ab4f4c10bf22aa353e27879133c', 'NO', '2024-09-02 10:09:29', 1),
(120, 'Aswini', 'sai7682002@gmail.com', 'Female', '+91', '6302917955', '2002-09-04', '', 92, 40, '', '3f2cf38bfbed05935bc945ebfc0d27a7', 'ANDROID', 'dEIitA4lSTaqDhd7kWdx_7:APA91bFkmuUjAAx7lEb21xB4G7kXAR31gXwmMWTJjoXj7We8QLIiVfWNa9DuNHqgc__TgjLUVNz_md0VwUMpys_u2djy1YDKxST8jbU0YTadnZiy2TFyeYLk6IqT2Y3NbtcemV9F0kq_', 1, '1aa48fc4880bb0c9b8a3bf979d3b917e', 'NO', '2024-09-02 10:21:55', 1),
(121, 'Monish. G', 'monisaujan964@gmail.com', 'Male', '+91', '9043066650', '2003-10-21', '', 267, 31, '', '2a2cd3a81a84c1aa7e4a7bedf5747b26', 'ANDROID', 'e1IyRLRvQZ-t1UZ2rKPw5l:APA91bHlyqCZ2NIsjkhdOtEosop4qZgE2qjxI5JpQRI0_PSQkERFG2xcaZuVSlBF9dFYwBbmUguPfnSemoilmCLI-uFkFXqGopbOC1EOHkKANpTvjqBJl2XTjrLHxsOuAEpzSqKa0A8N', 1, 'e555ebe0ce426f7f9b2bef0706315e0c', 'NO', '2024-09-02 12:06:58', 1),
(122, 'Sai kumar', 'meteg29720@avashost.com', 'Male', '+91', '6305642706', '2000-09-13', '', 92, 40, '', '7bd2fc8664bbe2050f3a43a6e28211c7', 'ANDROID', 'drVQEw9aRTiY4D80sOCC4i:APA91bG5SbMGIUO5dREUPgL4NVLOs4AnAbgTzqWsWuPlTctrraYHLCyqeUa8VMHJ0zs4Sw0awW3hHq6JiV4xy7ilk5DR99EPVD97v0zm_EmRA5CQp2Tj6lSBrJ999Fs2SVF6ODOmNpub', 1, '9b04d152845ec0a378394003c96da594', 'NO', '2024-09-02 12:25:38', 1),
(123, 'Jesh', 'jamarian.castle@frontbridges.com', 'Male', '+91', '9244124252', '1998-09-09', '', 92, 40, '', '349f2e52691aa13d9edf03d8f15985be', 'ANDROID', 'fLvg7Y-xSLiCZt_1Hr_DE3:APA91bEdm9JEbYrYLYMbXkoBcB8fKWt3BTtAtRuljykaqpRavfRA3oPQ-lbQ5gChUffQUAPKK5sFOosWO3lsfCmbibObs2wumQp6HN7W80oyXxH6r6cQz8Pm6KulfBRfqrqnyZOnbxby', 1, 'd14220ee66aeec73c49038385428ec4c', 'NO', '2024-09-02 12:33:43', 1),
(124, 'Manju Kumar', 'kdtelugugamere@gmail.com', 'Male', '+91', '6303192817', '2004-05-24', '', 81, 40, '', '08d71c58aa8ae4719768dbc489b8c42f', 'ANDROID', 'fGeT5akwTZSmO_ZhNrYQ0A:APA91bHTiKT6EhDnVHoQ2ncedyQdJ-Gs5StH6i8C5rqC-UJ8GGcP93zuYqoEAfzvw0huHkuRUsHd9ePBo11RfWOLs9Ec3EYMAJNZ-Gv4PLYbMB4BCcmMMiEPxi2NIvMnexFdGIXhjWka', 1, '03c6b06952c750899bb03d998e631860', 'NO', '2024-09-02 12:53:55', 1),
(125, 'Charan Royal', 'charanroyal6542@gmail.com', 'Male', '+91', '7013999342', '2003-04-22', '', 81, 40, '', '101f1c023b2ce4da97a7396e19c07be7', 'ANDROID', 'epMSBjusSXuw8ioKOMiD9R:APA91bGmRvi18GFZ1Ofq0RZCgFoyIz3tq8ORrJiWwTVjw7lOZG6FvtAw0bJib_Q_lyn9o3AkoSgiH_kJ6S43RWJXwj47LdN3XPbBOsDxGRQn_NhXKZpdTw9PrTbauQxUx6JwkZqFzG5O', 1, 'd516b13671a4179d9b7b458a6ebdeb92', 'NO', '2024-09-02 13:04:44', 1),
(126, 'Mahantesh', 'mahanteshammu00@gmail.com', 'Male', '+91', '9908948252', '2003-09-24', '', 81, 40, '', 'eeeeb428848a5c28a2000736e2077e67', 'ANDROID', 'eHkQZLwVReOiT1hnbMLwc3:APA91bFSjByZYsAGF7uDFZS_3cuB8b-2zatbcvcQaPMnTPIDF2rrUvFvxxTsN2-JfUdJCmdlgKEFRUaAhESBwq5UYQ-LmdR8dz1Baw85livKAXtx7_fPNAU8LR6RQuKBkNX8vYAftrxc', 1, 'ad61ab143223efbc24c7d2583be69251', 'NO', '2024-09-02 13:58:43', 1),
(127, 'Madhu', 'sai6@gmail.com', 'Male', '+91', '8121357824', '2001-09-02', '', 80, 40, '', '5e01ad2b334d77a10dbee1cc490811aa', 'ANDROID', 'dPe-_4JeRyC4V71yAE8qUM:APA91bEUoBwS1NO4K7Dtw2idRumOCYDRAsTUHore2ihiMU77Jo9HmlbNvzVp-9fq5JS82YtBUhvrBnyaLzE1utY3oKtU_gGBL15o-UNR-TdqvOm6kRlAYovmhM3WATakqOmsiVELWn4d', 1, 'e4da3b7fbbce2345d7772b0674a318d5', 'NO', '2024-09-02 16:39:23', 1),
(128, 'Karthi', 'karthi123@gmail.com', 'Male', '+91', '6303517946', '2000-09-22', '', 86, 40, '', 'c4303e45944a9e424e4d18a4f5b8c8a7', 'ANDROID', 'fnpO75TBTXOCKaWqVv43po:APA91bF4srDpoJmkNg0iULx960WA-By82IeCT24CpIsg4ZEi_ygnficw5K7ssaconpKkuRexHIVWAEKgM5Lxyiy3Rvzi-nWfEwLiqgY_JZx6f3sbOCKMiyrMHKLfreBXu1y70DgFag9S', 1, 'ccb1d45fb76f7c5a0bf619f979c6cf36', 'NO', '2024-09-02 17:15:46', 1),
(129, 'A.neelaveni', 'neelaveni86888@gmail.com', 'Female', '+91', '8688802119', '2006-12-19', '', 92, 40, '', '787193f1510b73823ac49d5b1f5f7c66', 'ANDROID', 'csRhew5tT3S2HtO0qPSQs9:APA91bF_n2ZCgSD7r5WjfzD6J4XjRzWMMTJqb4DnpLf-SG3bGJuF4Lhu73q-2Aksozexi4j7VPtwI2cgTPKVicX_2AHebJm70K9-fsiPBRPsfCiMyn9mXqsRENBLGNJ0M60AKiKopMu-', 1, 'fe131d7f5a6b38b23cc967316c13dae2', 'NO', '2024-09-02 18:13:57', 1),
(130, 'C. B. Bhavana', 'cbbhavana789@gmail.com', 'Female', '+91', '7674837609', '2002-09-13', '', 81, 40, '', '49417d9ea37427529cf257dc28e1b4b8', 'ANDROID', 'fOn2ztFXScaOoBt7GnJEMy:APA91bFRAlxX0b-i2l2AXUd-4bJNo48Jy-G-blGXFV0ARmvvAWf8OrXD7tv-2rKdxRa-c2gPKtpvLLMI5xibW9Dr27P1ykSK6Pg-lhHZ_AJlOumFSPQ71I2UoLIeJSwI3g0ObmBdQLLV', 1, '051e4e127b92f5d98d3c79b195f2b291', 'NO', '2024-09-02 18:59:34', 1);
INSERT INTO `tb_user` (`user_id`, `full_name`, `email_id`, `gender`, `country_code`, `phone_number`, `dob`, `qualification_id`, `city_id`, `state_id`, `user_image`, `login_token`, `device_type`, `device_token`, `is_active`, `hash_code`, `is_verify`, `created_datetime`, `status`) VALUES
(131, 'Jagadish k.v', 'jjagadishkv@gmail.com', 'Male', '+91', '8310979976', '2004-09-03', '', 240, 18, '', '1f9eec97c55c6c303784259b719d0077', 'ANDROID', 'eOf_AMChSBaLTmrbcSfoVb:APA91bEmXfsOnKckrKcPpm0CJE7985oXL_aGuHfLdwY4rUkXcfnloMkB5KXZp76n2fRcTX0LNi152DtmNWQSJb69_KVKiqdvFSFSOCQhUOH_lCdezcsaAlfmgPUJ8chNNAk1edPqO_w2', 1, '9908279ebbf1f9b250ba689db6a0222b', 'NO', '2024-09-03 11:15:28', 1),
(132, 'Girish Giri', 'kotagal414@gmail.com', 'Male', '+91', '9113007128', '2004-09-03', '', 240, 18, '', '2f7bf6b184fc421a6eff5cbaf67b39e6', 'ANDROID', 'cIgdso5vRt2jVFS1EZDWzF:APA91bHSO49Us8ns7LO88mKkX2kUsG5-HeWxjPO1CKydQEK_4vweXavHnnigXxlg8mn3JBAArh9y_hGhileDBkfGRQwf66PVlaex-igTnlTShwmrnYhrpsS4MQv5hIXEuC1zZTn0hf09', 1, '045117b0e0a11a242b9765e79cbf113f', 'NO', '2024-09-03 11:21:13', 1),
(133, 'Navanith', 'navaneethc783@gmail.com', 'Male', '+91', '9972670752', '2004-09-03', '', 240, 18, '', '68e0b33d64429b834d7a91c690870f21', 'ANDROID', 'c6esyUhUQC6vkl1VIK4-p_:APA91bHlXmqEBVooigbSxUSPQJdE_tM100zelUCNb-9PSSev9R67R9uenI3Pj8Od3WIB3ZyQ3ZFCq_nRIWN5yRYShM4GsBqzL2ndUpQMacBq0HsMZK9HLLukNWOUWnvaszTKQhWBXvLw', 1, 'a8abb4bb284b5b27aa7cb790dc20f80b', 'NO', '2024-09-03 12:22:30', 1),
(134, 'Vishnu', 'vishnu69828@gamil.com', 'Male', '+91', '7893749895', '2003-06-10', '', 79, 40, '', '2270c1867680bba4cb767cf4f5612868', 'ANDROID', 'c3_EZPg1QeanR2zguKOOVK:APA91bEBnHKAlErPVa7rpe8VOuhivEZ2YSUX7Wwz1TtvgepKq7GHhC9CPx-s-vk4lzJM6KGdp-nRT0X8ueQcxdEN46tfgf_b3YHB1WJ2-Etu7HnGbvCIVAyVKjGKsTEfn0q-r-OvIRD9', 1, '5f0f5e5f33945135b874349cfbed4fb9', 'NO', '2024-09-03 13:59:00', 1),
(135, 'Dasari aravind', 'cherryaravind225@gmail.com', 'Male', '+91', '8106341852', '2002-02-23', '', 81, 40, '', '4e76feaac9afd1686805e93895cb50ce', 'ANDROID', 'empty', 1, '50c3d7614917b24303ee6a220679dab3', 'NO', '2024-09-03 18:11:18', 1),
(136, '', '', '', '+91', '9032777901', NULL, '', 0, 0, '', 'fd0ffdb8eb1d6d78640301e7d4415d5a', 'ANDROID', 'fJlOXqqSQFSX4q2RxqN5C5:APA91bHxUA35rLtwTjgluDdEHtB6HZ3kmBzGAlOA99p8yCJ0Q0WexjwXW6ip1Bm-zXDOtlNESk0hz1G9aTvnD-x2kC2IcNJaOqWbb5sLr9AcHPYcy6OPh8jwzIb6varnMGpTdQpHe_1S', 1, NULL, 'NO', '2024-09-03 18:59:59', 1),
(137, 'Roja', 'roja.panjala1999@gmail.com', 'Female', '+91', '9989856862', '1999-10-15', '', 37, 36, '', '7318d8a0fb3a544fe6147b6de6f12796', 'ANDROID', 'dUn8-wYGS2S8KtLxSVTj0w:APA91bGRkravdGz4y53r0qubuXmDPUJ07xwfTQKSRhQ0Q6CNZq0UB9k05lQ71p8clJxwcas_MQUya-8ARFxt_B7VjiOlO4yHkDiQaoKD-SfZiF7aoLExaeH8IFZmI6FWWuezjlCK5Qzl', 1, 'a5cdd4aa0048b187f7182f1b9ce7a6a7', 'NO', '2024-09-04 12:21:46', 1),
(138, 'tittala tarunkumar', 'tharunkumartittala@gmail.com', 'Male', '+91', '6300793412', '2004-07-01', '', 79, 40, '', '5ca68b4302a3fcb9c4e3b623a9ff700f', 'ANDROID', 'cJwyKHuvRgmM8gUX6GFedL:APA91bE1cczjtrDS5-yJwPTqZ52A59MzhRSauPtMysSSOEtffelLXRLGdkCJ6IZZd24oZgFi-_FkkmWo1qdzmaNl7yxU1Cl-2MJJFOWWKc_MMCN4ftG6dRXdwytz-b_CY5Z8zjuhJr8d', 1, '3a0772443a0739141292a5429b952fe6', 'NO', '2024-09-04 12:45:55', 1),
(139, 'Sathya', 'sathyavamshi73@gmail.com', 'Male', '+91', '9000655650', '1999-07-07', '', 73, 40, '', '051a6611fea1aac077fdcce700babae6', 'ANDROID', 'fmmHMKeETZSdKDMxcpUeg6:APA91bEBv_NABz82-StDs68FRzUxWRX8HummWSArMpTenAWi02ujUurtctgoyLSmenubqvLgzRH5YorzSMKrJDWVG2YoYHFUmVvx4Md6lDAbbOlQZ7yTSdYLcPkju5YXuubu_GOzsWCc', 1, 'd1c38a09acc34845c6be3a127a5aacaf', 'NO', '2024-09-04 12:52:28', 1),
(140, 'Thanugula Rakesh', 'anjaiaha542@gmail.com', 'Male', '+91', '7396039243', '2007-02-19', '', 22, 36, '', 'a60476c534ef774e728fbd88a79f0bbc', 'ANDROID', 'fC22rLVWRxi-bB7ALOPmCB:APA91bH3EXku5XbpG1zC8zI9M4bMf2aMXs9EevmX98P6g3Ub760wofO82qSK2ylxgLflUFtvehF43ut43seYlKlCHffu7HSl0ZcIHxg4RmWce0hqYppTnQWAeWju8oIdi8E5wC252RDC', 1, 'a8c88a0055f636e4a163a5e3d16adab7', 'NO', '2024-09-04 13:42:14', 1),
(141, 'Kushan Seepathi', 'kushanseepathi@gmail.com', 'Male', '+91', '9121732782', '2004-06-03', '', 27, 36, '', 'd1f58ad6c413e647a1319a2a0a3a9fb6', 'ANDROID', 'clYNh0N7QIqxHXgdPJqYHS:APA91bHYFM1wpz9yOxDJlxrKBmzZMIdhJg3-rRQF5Bq2256V25UqNPguMVHDXybENPUOXXz91T75YavMergE6wetVUPQOlT8z-bNLbxolG4930yylVqbDwOKGyVKx7hPs70mixzWl2i3', 1, '58a2fc6ed39fd083f55d4182bf88826d', 'NO', '2024-09-04 14:04:47', 1),
(142, 'vinith', 'vinithparsha123@gmail.con', 'Male', '+91', '9390206228', '2001-06-21', '', 21, 36, '', '82539c4655edfec084db1133bcd282e3', 'IOS', 'eV7Lm300kEKjpL1SGctSa4:APA91bEpfe3Tc8ndJbWqqp2tz-l3teeMf_pXolrSK1ypAopnge11oauSt3IoPUJmKhuCzD9G8hhlBgONHJZMJp5a1a9Hkbyy9Bdx6fGnGx5LBD9wN6LA7AROR-Ts-tWci5568M-aIeHC', 1, 'd56b9fc4b0f1be8871f5e1c40c0067e7', 'NO', '2024-09-04 16:56:16', 1),
(143, 'E. Kavitha', 'emintu2013@gmail.com', 'Female', '+91', '9700685299', '1986-07-27', '', 66, 36, '', '44f571428d3192f33cb31958093ae97d', 'ANDROID', 'f2jdxDM1T3Opn5YVy-iF53:APA91bHw7Ek2FWlcZhLa2OROUrXBzCZN6XEtDNXAfdvUJ9kltMtCWv52YWB8-k-4kt24cMNoONzZzg-BWDQV8uxeiPuVuzqh8sMwGgXodlnqFHnnuWu7JBSVcH-mhlH5tbyATWZox5vM', 1, 'd395771085aab05244a4fb8fd91bf4ee', 'NO', '2024-09-04 20:17:04', 1),
(144, 'Hari', 'sureshsuri4096@gmail.com', 'Male', '+91', '8074212621', '2000-09-04', '', 81, 40, '', '4a219a8686e12c9f4971968880669d32', 'ANDROID', 'eHkQZLwVReOiT1hnbMLwc3:APA91bFSjByZYsAGF7uDFZS_3cuB8b-2zatbcvcQaPMnTPIDF2rrUvFvxxTsN2-JfUdJCmdlgKEFRUaAhESBwq5UYQ-LmdR8dz1Baw85livKAXtx7_fPNAU8LR6RQuKBkNX8vYAftrxc', 1, 'd645920e395fedad7bbbed0eca3fe2e0', 'NO', '2024-09-04 20:19:18', 1),
(145, 'Harish', 'harishdon815@gmail.com', 'Male', '+91', '9346299377', '2000-07-02', '', 79, 40, '', '0403ac0b15106daa37d3767e37bca94a', 'IOS', 'f3KsQ--S7k6cuk4BDLtgrK:APA91bER9jx20_cSJ3kHZ9UngWtUgzH1b7qLbBuW2uMGaCSsgWShimPSQTCgoLwW11jjvFP6y_gGgipXefsyEWZBE5_nEBmEEOUj_couZ4YqZDJc_fuWIIL0I76j7ohA58AVXl4tp3UD', 1, 'e44fea3bec53bcea3b7513ccef5857ac', 'NO', '2024-09-05 08:14:12', 1),
(146, 'Arif Shaik', 'ssrcreations2@gmail.com', 'Male', '+91', '6303478560', '2002-07-11', '', 79, 40, '', '16462be152fa7571c0e9e795bb8a08b1', 'ANDROID', 'f4zLua3eRxSvbpA7z0N3Dg:APA91bFjRZhfu5yojuIIPglZaE2D0j8kVvkRt4-a9laEUanSojdGqgnTzoH2jTYzIS8xztSQUrKQuiUYkrMaDGDWIAXTYYgki1X0AIYuHhpsAGEKLSHRYx09FSo0Qoukohdwa7p75PIG', 1, '301ad0e3bd5cb1627a2044908a42fdc2', 'NO', '2024-09-05 09:33:33', 1),
(147, 'Bommena Shushanth', 'shushanthbommena@gmail.com', 'Male', '+91', '6305599409', '2008-06-13', '', 22, 36, '', '644c2c4237e5730e1db4d7bc316e4e23', 'ANDROID', 'dE9M-aldS1mB3XcscRmNh-:APA91bGxVzeLsnnKq8z7pM4dygqqMH2myuSNQBo_Cw_JShn1Gy2Zwj9zv1AbE23a4CrxC4mrXHDqjkZUfL4HGYZG3LwFiOYHMvjA8aE258PHqhZe1ijv2Cf8CyqcyQiZmlIBjm-aWTv6', 1, '45645a27c4f1adc8a7a835976064a86d', 'NO', '2024-09-05 12:43:01', 1),
(148, 'Bommena Abhishek', 'bommenaabhishek6@gmail.com', 'Male', '+91', '9618256308', '2006-04-29', '', 22, 36, '', '74ae27793678f196445d37e7bfcf4ecd', 'ANDROID', 'fB9lYQ2KQkuVs5vC4E-XxO:APA91bGsAdVdgy686qvQotX5IHc3Bv8EAAP2_s1R4GUAKSBY6E5c6Y4sy76XGbFVHFRTmpFHfoGMgYd7PuInlmWjAsiOFsS9B7cjVd2P5JtLqcn8cjBsyOPHuRs8-Mj7q-uG4NmfVQ89', 1, '94f6d7e04a4d452035300f18b984988c', 'NO', '2024-09-05 13:28:04', 1),
(149, '', '', '', '+91', '7093342210', NULL, '', 0, 0, '', 'ef1b665b3589da05ec48771c7e0274d4', 'ANDROID', 'd8Iff01aRlCSFd5oxERT90:APA91bEOL09dr_OTBw62rNOclZz6K_AmWIGDiSrMb2FS2Y70Xqdr08Yseq4Kxh0pkoL0pNCGvlNIs07cwRK49A4tEg0VUOa1PxBOplPA8ujHcFz0g3vpP_NlawSns3QHTl7pBSTVKfsm', 1, NULL, 'NO', '2024-09-05 15:13:55', 1),
(150, 'Karthik doli', 'dolikarthik2000@gmail.com', 'Male', '+91', '9121013389', '2000-10-25', '', 21, 36, '', 'b2a86c39b4ec96df7ca12bf246aef5c8', 'ANDROID', 'ciROsN2USfeNnkoptSC03h:APA91bHWaERNXxIDEcZIo5OZzynROznPlECe8QQdZndCmGmp54vSPoB1KIFcQzZ13fXwH8rH49jmGGppCES2bmNEhhHugZK6k5KY5bBtnEVcxl9ivp6_eJCQfSg48O3vubTLlhaUwKEm', 1, '1543843a4723ed2ab08e18053ae6dc5b', 'NO', '2024-09-05 15:26:02', 1),
(151, 'Maheshwari', 'maheshwari@gmail.com', 'Female', '+91', '9121967949', '1998-09-05', '', 19, 36, '', 'f6f5859af9a969b65b99d3c1509a2a32', 'ANDROID', 'c9K44556SaCAvtKuWtCvTg:APA91bFB_hYD4SOrcL8SuUuZHvYiNKHA7NV-3ZD_e9CmCliqBVPR2NkdzxqZVDyDgxlBdU8U226kvoAHsow3q4W1gifgHt6ZiniwjdlklEzbkHYh1vhk-GEuGTMAq0_g02crjm2N3uxl', 1, '2a38a4a9316c49e5a833517c45d31070', 'NO', '2024-09-05 15:26:17', 1),
(152, 'Hanumant harayappa143', 'hanumanthihanu21@gmail.com', 'Male', '+91', '6309138642', '2003-09-06', '', 92, 40, '', 'f30edcd08566e56486ba716ce46efe6c', 'ANDROID', 'c6oOS18pSlStrNuJzKGHCz:APA91bFceFYcaeTQNvHxzPzmvS2fE8L4zOf46-FddPKrd7GMsjnpwQxrXhSba1zkELRumeU7FyZQhnkQvBT3C5arKjrA9oWCDS39BDFje532_WQPDgQMYvHSXUodAt3VLDGlz399lLOT', 1, '81e74d678581a3bb7a720b019f4f1a93', 'NO', '2024-09-06 09:35:59', 1),
(153, 'Ajay', 'ajaygoud1404@gmail.com', 'Male', '+91', '9014443350', '1998-12-18', '', 37, 36, '', '9588f44300d981082d638bed14ec7603', 'ANDROID', 'dUn8-wYGS2S8KtLxSVTj0w:APA91bGRkravdGz4y53r0qubuXmDPUJ07xwfTQKSRhQ0Q6CNZq0UB9k05lQ71p8clJxwcas_MQUya-8ARFxt_B7VjiOlO4yHkDiQaoKD-SfZiF7aoLExaeH8IFZmI6FWWuezjlCK5Qzl', 1, '15de21c670ae7c3f6f3f1f37029303c9', 'NO', '2024-09-06 13:05:51', 1),
(154, '', '', '', '+91', '6360562406', NULL, '', 0, 0, '', '558acbdf08b1c904ef0becbc674688c4', 'ANDROID', 'fQZcy9ujTVuWPUO1rqbHJ5:APA91bE5KyAMfK67YVsvEE0YbiFnAf7cBI204DWGZ1WaY_b4Os_3VZEwP_f3s1rUZn_5v2DgdULNZQ2A6-S63w7Gck8i5CuHV_wOVUsjhYSs3viPscBoeoIRM2Qz1DY4lzBMNeDaOonB', 1, NULL, 'NO', '2024-09-08 19:24:12', 1),
(155, 'Jaya', 'mudavathjayalalitha0824@gmail.com', 'Female', '+91', '8978047486', '2000-08-24', '', 64, 36, '', '0fb9807feb13cc51c5f6a739e32ac6df', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, 'eb160de1de89d9058fcb0b968dbbbd68', 'NO', '2024-09-09 10:46:34', 1),
(156, 'Shiva', 'shiv1987@gmail.com', 'Male', '+91', '8247382198', '2000-10-11', '', 21, 36, '', '5669e35868b19bc724df67cf63a7981c', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, '47d1e990583c9c67424d369f3414728e', 'NO', '2024-09-09 11:01:48', 1),
(157, 'Suru', 'suru2002@gmail.com', 'Female', '+91', '7330696624', '2002-06-21', '', 64, 36, '', 'ead480f65a712f0f2c72d966737e8c0a', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, '06409663226af2f3114485aa4e0a23b4', 'NO', '2024-09-09 11:24:05', 1),
(158, 'Ganesh', 'gana1995@gmail.com', 'Male', '+91', '9182352218', '1995-08-20', '', 252, 18, '', '3e102baea925e4424fb678abba85b93d', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, 'cfee398643cbc3dc5eefc89334cacdc1', 'NO', '2024-09-09 11:40:43', 1),
(159, 'Arun', 'arun2004@gmail.com', 'Male', '+91', '7013216911', '2004-06-23', '', 64, 36, '', '0cf6c5a60806dd2a0defe192134caaa5', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, '19f3cd308f1455b3fa09a282e0d496f4', 'NO', '2024-09-09 11:55:10', 1),
(160, 'Suresh', 'suresh2005@gmail.com', 'Male', '+91', '8919049523', '2004-09-23', '', 64, 36, '', 'da0fcc768e76ab666f7753fa2c72534c', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, 'b706835de79a2b4e80506f582af3676a', 'NO', '2024-09-09 12:08:48', 1),
(161, 'Renuka', 'renuka@gmail.com', 'Female', '+91', '7569522679', '2006-09-21', '', 21, 36, '', '40c2d193fc867cc195d6c9006a9f353d', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, '0bb4aec1710521c12ee76289d9440817', 'NO', '2024-09-09 12:20:28', 1),
(162, 'Vijju', 'vijju@gmail.com', 'Female', '+91', '7569109941', '2002-01-01', '', 95, 40, '', '708fb7404ab08b7ee32abbe0610ed700', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, 'cdc0d6e63aa8e41c89689f54970bb35f', 'NO', '2024-09-09 12:45:46', 1),
(163, 'Bhumi', 'bhumi@gmail.com', 'Female', '+91', '8096135714', '2005-04-24', '', 64, 36, '', '4b83e13e6a37241a5ef61c438d652363', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, '9bf31c7ff062936a96d3c8bd1f8f2ff3', 'NO', '2024-09-09 13:11:48', 1),
(164, 'Hanmya', 'hanmya@gmail.com', 'Male', '+91', '7386724157', '1998-12-24', '', 64, 36, '', 'f1581d2a597a5862d3e7c93e27167e60', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, '539fd53b59e3bb12d203f45a912eeaf2', 'NO', '2024-09-09 13:25:40', 1),
(165, 'Balram', 'balram@gmail.com', 'Male', '+91', '7795814269', '2006-04-28', '', 68, 36, '', 'f38c2886a6d498b52bf8db840cc66e4a', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, 'b137fdd1f79d56c7edf3365fea7520f2', 'NO', '2024-09-09 13:35:37', 1),
(166, 'Revathi', 'revathi@gmail.com', 'Female', '+91', '8019668952', '2003-04-30', '', 61, 36, '', '0adbfe0ff9a7212ca8fbd99dff8a3c75', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, 'c7e1249ffc03eb9ded908c236bd1996d', 'NO', '2024-09-09 13:48:48', 1),
(167, 'Shasinder', 'shashi@gmail.com', 'Male', '+91', '9390886843', '2001-06-28', '', 2, 36, '', 'ffa922f615b5c3a333c2b2797b29507d', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, '92977ae4d2ba21425a59afb269c2a14e', 'NO', '2024-09-09 14:13:51', 1),
(168, 'Haviz', 'haviz@gmail.com', 'Male', '+91', '9010450680', '2002-01-02', '', 76, 40, '', 'd64dae69a0b4c3fdf335c29e004f788e', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, 'fa83a11a198d5a7f0bf77a1987bcd006', 'NO', '2024-09-09 14:28:24', 1),
(169, 'Raghuram', 'raghu24@gmail.com', 'Male', '+91', '6309089170', '2002-08-24', '', 13, 36, '', 'b138cd45a65b67c64363e1de0f70d66f', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, '4b04a686b0ad13dce35fa99fa4161c65', 'NO', '2024-09-09 14:31:51', 1),
(170, 'Naveen', 'naveen@gmail.com', 'Male', '+91', '9381029155', '2003-01-24', '', 20, 36, '', '3d62d11aaa638e35b1e7a83e70a23955', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, '4c5bde74a8f110656874902f07378009', 'NO', '2024-09-09 15:43:57', 1),
(171, 'Bhagya', 'bhagi@gmail.com', 'Female', '+91', '8464062016', '2001-06-21', '', 21, 36, '', 'ac9b0f7b0f40abe49e2e40af82cf6b83', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, '024d7f84fff11dd7e8d9c510137a2381', 'NO', '2024-09-09 18:39:22', 1),
(172, 'Laxmi', 'laxmi29@gmail.com', 'Female', '+91', '9032854189', '2002-02-27', '', 21, 36, '', '993b13f39e01d69d378b8defa3c6a2cf', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, '8d34201a5b85900908db6cae92723617', 'NO', '2024-09-09 18:45:40', 1),
(173, 'Shivakumar', 'shivaraj@gmail.com', 'Male', '+91', '9390415835', '2002-01-27', '', 68, 36, '', '42b952b71ed0f54745b35bd99040c8e2', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, '3dc4876f3f08201c7c76cb71fa1da439', 'NO', '2024-09-09 18:53:34', 1),
(174, 'Siri', 'siriravi24@gmail.com', 'Female', '+91', '6281026095', '2002-02-28', '', 21, 36, '', '295ce10a6890daa7d917d0bcf55b6ebf', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, 'e2a2dcc36a08a345332c751b2f2e476c', 'NO', '2024-09-09 19:09:28', 1),
(175, 'Thirupathi', 'tirupathi24@gmail.com', 'Male', '+91', '9398386530', '2001-06-30', '', 65, 36, '', '7a916e31280393560504ede4ded4068d', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, '16c222aa19898e5058938167c8ab6c57', 'NO', '2024-09-09 20:15:37', 1),
(176, 'VADAGLEY ROBERTMUKESH', 'robertmukesh666@gmail.com', 'Male', '+91', '9666321621', '1992-03-27', '', 37, 36, '', '06c884c584c6463e0bb79431f8742cd0', 'ANDROID', 'eW5lwArARrGvGl0GUuIVQo:APA91bHf7prLXYH68NPrDfYLCMq1xiNEoHdy39OyI4FMAOgKipro9vXRqhRIKYk35DfatXUUsZ7ew1AthNFAkNbKd830C_flTG2P_N-7mEXB95Fu0AqK7eLL7a0nGfvr--lK7OBlevtP', 1, 'e836d813fd184325132fca8edcdfb40e', 'NO', '2024-09-09 21:35:49', 1),
(177, 'Anu', 'anu2002@gmail.com', 'Female', '+91', '7981792719', '2002-01-05', '', 65, 36, '', '380bd023bab1d215239829f3a83b2da0', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, 'addfa9b7e234254d26e9c7f2af1005cb', 'NO', '2024-09-09 22:13:37', 1),
(178, 'Bhanu', 'bhanumakena999@gmail.com', 'Male', '+91', '9618977729', '2007-08-06', '', 82, 40, '', '1ee78e92504df9609bf9700eb4793af9', 'ANDROID', 'cOflx4swTT2ErM2wCyPglO:APA91bFqkJ3IQZpJyBmQEWyrB-i0iK2URRaKplnVzuHloWhMsolEypWdV8kwYqpjUOPBYbsbOCEIOnLgCWjiivrZkXy3qHWtAhxaHUhTaJb5MQ-EH1v5xrLUpDe1UizeR4GDdRsy9sOM', 1, '26e359e83860db1d11b6acca57d8ea88', 'NO', '2024-09-10 11:51:27', 1),
(179, 'T N shreya', 'ammushreya73@gmail.com', 'Female', '+91', '9392675909', '2004-03-22', '', 92, 40, '', 'c6555eaeec1054ba44710dbf746dc0b9', 'ANDROID', 'cqPvao99RWuKzo3dEZ8Krl:APA91bGITel3oyZ16igsfgtAkSYurWZ8tyndqTapsw9rYrEa5PfHPjRF_IoEuDvBxVKwcbNsRlWjRXC6rKu8PsSqNKdJ7E16YKPXALA371XA2bJQcqQwW8d6KDbHvonBnZM4Ip3slJNz', 1, '35cf8659cfcb13224cbd47863a34fc58', 'NO', '2024-09-10 12:10:10', 1),
(180, 'Meenakshi', 'meenameenakshi1355@gmail.com', 'Female', '+91', '9704810291', '1996-06-21', '', 92, 40, '', '7be6e6840ab1aa3b3e8c67b5d5ade631', 'ANDROID', 'fKwkaUe4Q9ag4Y8EtZpU3q:APA91bET2XxN0Jr2285frs13wkcECkrD6ourW1_ZNl8Zhl_cq78GqFEwtiYJ15AuMNUkNa3oxZTjd4CJgVFwFZJG6l9dqCCGftu-dzdY08VWZS-DKjn4JMC3n55b4fBG839IFBb3Jgh0', 1, '35cf8659cfcb13224cbd47863a34fc58', 'NO', '2024-09-10 14:36:44', 1),
(181, 'Swamy', 'swamy@gmail.com', 'Male', '+91', '8523015474', '2002-01-31', '', 21, 36, '', '3d2c44f3a21ab4d58766a38a62b15d22', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, 'c7e1249ffc03eb9ded908c236bd1996d', 'NO', '2024-09-10 15:21:33', 1),
(182, 'M. Ananya', 'Pujariananya135@gmail.com', 'Female', '+91', '8688630983', '2007-04-01', '', 100, 40, '', '97d33f50e4efbc1517b4047b1a49c1d5', 'ANDROID', 'chB9emBvSwODWpOw9GvVzy:APA91bFjNrEWRlZbPqt5tLBUW7NnJ6IgLD4NW4Mqac676mx-68-smXClc2ZUALzqQq4gEJU9a5eTm-QLRzTfl_HiTu-FzSo6YtqYqeQAmiSBpfUfb6sgBmu3b7QP-cP0bk--pPhuEc0T', 1, '70c639df5e30bdee440e4cdf599fec2b', 'NO', '2024-09-10 17:19:50', 1),
(183, 'Githa', 'githaraj@gmail.com', 'Female', '+91', '9502308909', '2002-02-28', '', 20, 36, '', '8e27a2be8dd47c223987d28f94898d5d', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, '3871bd64012152bfb53fdf04b401193f', 'NO', '2024-09-10 17:52:04', 1),
(184, 'Sheku bai', 'seku@gmail.com', 'Female', '+91', '9550717469', '2002-08-24', '', 2, 36, '', '9b7ffcf5bf0e0e30db8f8a1dc63621f7', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, '8613985ec49eb8f757ae6439e879bb2a', 'NO', '2024-09-10 19:28:39', 1),
(185, 'Raju', 'raju32@gmail.com', 'Male', '+91', '9346433020', '2002-01-24', '', 4, 36, '', 'fe8c72a5d0681edd7ecd38c87f2b1220', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, '58ae749f25eded36f486bc85feb3f0ab', 'NO', '2024-09-10 21:11:01', 1),
(186, '', '', '', '+91', '9704806037', NULL, '', 0, 0, '', '16136f27b3141568275e77dd53d135c6', 'ANDROID', 'dJ5kLJhnTqyOtwW0ncypb1:APA91bHDQKQSfc81BQT7ZYa-wqxkEQdvCwbPksGsQDnsxHGHA1wkUKxGT-s-CsB1njvpIS7e99y0wSiz--Bdv1eaV7lOcqYWeeLjlZQCSxCQOOnuUA1DvRXqA18BOY7QdywO4dswBKru', 1, NULL, 'NO', '2024-09-10 21:23:59', 1),
(187, 'K Sudhakar Reddy', 'ksudhakar2011us@gmail.com', 'Male', '+91', '7396476552', '1979-01-19', '', 21, 36, '', '63e6e67e83550225551c4b0d8d63d67d', 'ANDROID', 'cuPSXVKrRt-5Hvi6sT_KFH:APA91bH4OOMDb36v0xqxik-BaOid9T4pnuhNvN1jP9c-xguHvxO3B_vSkqkHDAbAWD015aPyqfdqUeO8xabjmra7d3_-OVYMujHqMvMZ62bFnBSwOfHG7vZkml7u68i0mQry_XTz6SM7', 1, '07e1cd7dca89a1678042477183b7ac3f', 'NO', '2024-09-11 05:58:00', 1),
(188, 'Harika B', 'bandarlaharika21@gmail.com', 'Female', '+91', '9036862828', '1995-03-12', '', 240, 18, '', 'c905321b7af3874195fdfb6ed98b8a50', 'ANDROID', 'd5-gb_KdQQCNp2Z5ZCuOdP:APA91bHtjIRg6wnxzBxTdJddO2vGm_UM4AqsgjR_8uwl8lc1SQmw5ZSmV7GEOXx5QwxWdeCa4WNsYCiaX54DiOqE_XMPWdrk5H-a4kIyxxhYdT5A-ZhhpzVVwHQbOOD8XW8jXmeMmmoz', 1, '89fcd07f20b6785b92134bd6c1d0fa42', 'NO', '2024-09-11 09:50:57', 1),
(189, 'Vijaya Lakshmi', 'vijayalakshmi091209@gmail.com', 'Female', '+91', '8885170604', '2001-12-09', '', 21, 36, '', 'e3ef1135072f1075463fb9bfc62b1da8', 'ANDROID', 'd2Em7g7nTKypVrRqkNFfcT:APA91bGyRXk1sRw8YwHxZS2UItU5njN0EMRB8Uhy0dPSDkKOWwOhoJQ5qnmK1tj7CivPKWaeGTSSRCrHd-LhbG1xmdsns5KXAeus_KRcGhnWA_rmD0GLU2ho68Dq_qrwpVPVNvWlDytt', 1, 'b1a59b315fc9a3002ce38bbe070ec3f5', 'NO', '2024-09-11 11:31:26', 1),
(190, 'Mounika', 'mouni23@gmail.com', 'Female', '+91', '9492366179', '2002-08-24', '', 28, 36, '', '09a85690bb6ebfc3b68c25ba5dfe98af', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, 'f1c1592588411002af340cbaedd6fc33', 'NO', '2024-09-11 15:06:38', 1),
(191, 'Sahithi Ananthula', 'sahithiananthula8@gmail.com', 'Female', '+91', '9032284044', '2008-03-05', '', 36, 36, '', 'ddb1e44c267c231af7154d62531facb2', 'ANDROID', 'cav0WB4rRsSP81zJWxgoOl:APA91bEOL8zUUIQqzYxyRB0eI291w2emG3ib42pRWtg6iTNXqO1tFKVMDhimrBeo0KVphtnDsYqPhV7dhz6uVZ0dwAKWCjerEyvPlskn-SRz10Oy4jUaxFKiOdPPqGV5ypQcCcdSIEct', 1, 'd4c2e4a3297fe25a71d030b67eb83bfc', 'NO', '2024-09-11 20:00:03', 1),
(192, 'Shiva Kumar', 'shivakumar146462@gmail.com', 'Male', '+91', '6302041798', '2001-04-25', '', 29, 36, '', '4154b6e3d73d6c906bd472677c11da6c', 'ANDROID', 'eQITKgV-RKSl1cU6bzLOm5:APA91bG5HLrxWkYwFZ904y58YT5AowPZl6uYi2ODHEeZQy0YRd4c0tyLJkoaw-Sw_kdm1KtwlFEZ0Q2b-d1L8sQcwoAmQwhM7sfE9Ltyjiv3ZrHtKEcnilSe4fH1bJtni0t025-ZimGv', 1, '7143d7fbadfa4693b9eec507d9d37443', 'NO', '2024-09-11 20:24:28', 1),
(193, 'Balakishan', 'balakishanyadav61@gmail.com', 'Male', '+91', '9059216483', '2001-10-21', '', 60, 36, '', '1b80d4be49157357e0c36af7de362cfa', 'ANDROID', 'empty', 1, '92cc227532d17e56e07902b254dfad10', 'NO', '2024-09-11 20:38:58', 1),
(194, 'Poojitha', 'bhumahoneyreddy@gmail.com', 'Female', '+91', '8309808696', '2001-09-12', '', 240, 18, '', '450d6670d989f954ef3b0a40bfffba46', 'ANDROID', 'cjYjWfavRCW-a7KoHGaZN9:APA91bFhJFLMMR8DfKp2RRII5QsWJ8WYWwc3FdEg8gg1GAQ1C6tjKqRHWvy0DaSaInOFAARfTP3CJEI1G44VS19tCqNu5MgZkiMyoij0sWLe8TeHP89oUqJ14pQZLi696fmoySKWjIdu', 1, '024d7f84fff11dd7e8d9c510137a2381', 'NO', '2024-09-11 22:50:49', 1),
(196, 'Vasavee Vasu', 'vasusreerama.4@gmail.com', 'Female', '+91', '9642430364', '1999-09-12', '', 79, 40, '', 'f3ae5a35e04a1cf8c24c2b6a15da5f9e', 'ANDROID', 'cgD8RdlHQ0WHbhghQa7I2j:APA91bGKHb1uUfy7eTccKNQ4qKSBGAfN_84XWl1VzehsGT8ihPyWH2nDf8x1KMVfvhq0pRQDKnNRIqbhqBtOJimAz1RwCNkF8R4HXFJ_XlXg-2EL-qTWGc1sO-7O4ddGqFXRff8pQrUJ', 1, '6faa8040da20ef399b63a72d0e4ab575', 'NO', '2024-09-12 15:38:51', 1),
(197, 'Hari', 'haridevi@gmail.com', 'Male', '+91', '9553076188', '2002-03-31', '', 21, 36, '', '5dfefb5b7ff6c81437180b27786bb80d', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, '38b3eff8baf56627478ec76a704e9b52', 'NO', '2024-09-12 18:32:41', 1),
(198, 'Vikky', 'vikkyrenuka@gmail.com', 'Male', '+91', '6300606253', '2002-11-30', '', 68, 36, '', 'ab3384cb9ab4a4c0c315a65ef0a5b49e', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, '5e9f92a01c986bafcabbafd145520b13', 'NO', '2024-09-12 18:39:42', 1),
(199, 'Ananthula Abhinayani', 'abhinayaniananthula@gmail.com', 'Female', '+91', '9959211642', '1999-08-11', '', 66, 36, '', '1998873faf4d9de0a2fb5616b63a226c2b6', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '959a557f5f6beb411fd954f3f34b21c3', 'NO', '2024-09-12 23:59:22', 1),
(200, 'Deepu', 'deepu@gmail.com', 'Female', '+91', '6302314240', '2001-01-31', '', 68, 36, '', '7876067705a4cdbd87adba88b4625b7b', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, '20aee3a5f4643755a79ee5f6a73050ac', 'NO', '2024-09-13 11:45:36', 1),
(201, 'Deepika', 'deepika@gmail.com', 'Female', '+91', '9949386129', '2001-01-31', '', 20, 36, '', 'ecf4f74bbd89bfbd212fd7f5ef447e8f', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, 'aff1621254f7c1be92f64550478c56e6', 'NO', '2024-09-13 11:56:10', 1),
(202, 'Lokesh', 'lokeshrathod@gmail.com', 'Male', '+91', '7995232033', '2002-08-24', '', 12, 36, '', 'c090bace656e3c3f7bdbbb3d08332bf6', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, '8c7bbbba95c1025975e548cee86dfadc', 'NO', '2024-09-13 15:19:39', 1),
(203, 'Balram', 'balramganga@gmail.com', 'Male', '+91', '7036881791', '2003-01-31', '', 16, 36, '', 'd7653f2286c79e664d9e5a62b74ebbc9', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, '1ce927f875864094e3906a4a0b5ece68', 'NO', '2024-09-13 17:52:03', 1),
(204, 'Rakesh', 'rakesh@gmail.com', 'Male', '+91', '8260058121', '2002-12-31', '', 73, 40, '', '22552c5ece1c18163d3a6851233ce7eb', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, 'd395771085aab05244a4fb8fd91bf4ee', 'NO', '2024-09-14 10:38:51', 1),
(205, 'Janardhan', 'kanakala@gmail.com', 'Male', '+91', '6300212610', '2001-12-31', '', 74, 40, '', 'ec8745b8b6817adc4c90f2faf30e27c4', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, 'cf67355a3333e6e143439161adc2d82e', 'NO', '2024-09-14 10:46:49', 1),
(206, 'Ramprabu', 'ramu23@gmail.com', 'Male', '+91', '7382100409', '2002-12-30', '', 76, 40, '', '665b89cb3c0ce26aa400edc744ffee79', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, 'd64a340bcb633f536d56e51874281454', 'NO', '2024-09-14 10:52:27', 1),
(207, 'Srikanth', 'srikanth@gmail.com', 'Male', '+91', '9391818922', '2002-12-29', '', 78, 40, '', '54a761e3507243574a0d163b1f3c30da', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, 'a0a080f42e6f13b3a2df133f073095dd', 'NO', '2024-09-14 11:01:51', 1),
(208, 'Harshavardhan lomada', 'luckyharsha10@gmail.com', 'Male', '+91', '7674061759', '2000-08-27', '', 81, 40, '', '3ca2972c686696c6734c765668e2b8af', 'ANDROID', 'ewtzfjpnS6SAE8AnDX-fEA:APA91bHQef-w60qOQdf6TVASVgutKTVkZesXtH40ZIDbeVjCxp0ZdpDZ5i-Nom08cdECEKHHf-ahgVRE-ga7vKEe2UyqU1YjsYrXvAjU4-heGfKHpfcVhMd_ge-Tc1AiyszX6KAj531a', 1, '2d6cc4b2d139a53512fb8cbb3086ae2e', 'NO', '2024-09-15 09:45:18', 1),
(209, 'ANarayana swamy', 'swaminarayana876@gmail.com', 'Male', '+91', '9490737629', '1991-01-01', '', 92, 40, '', 'a94b752d4694733ebebdb29632fccf52', 'ANDROID', 'efKeSN_wRz6wdt4Mh_IPZ3:APA91bHazfhgGMalcnew_TkzH8lzkrPXdemQ2AWkn_PwIYoRnbnZVHTQD0Ro3x5IQPLMwYCDmaHy43CKhQftR_QqLRb7WjLgMWGj5gBj4Yw-YV2HPKqRMies9A4cKCebijJe8sIAtF6H', 1, 'b5dc4e5d9b495d0196f61d45b26ef33e', 'NO', '2024-09-15 10:52:20', 1),
(210, 'Somanarayana', 'ananthulasomanarayana@gmail.com', 'Male', '+91', '9381393516', '1970-08-17', '', 66, 36, '', '2bb48d2bb94b0fdef4e37db81ba66cfb', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '42e7aaa88b48137a16a1acd04ed91125', 'NO', '2024-09-15 14:47:23', 1),
(211, 'Sony', 'sahanasneha06@gmail.com', 'Female', '+91', '9036892828', '1993-09-15', '', 91, 40, '', '2110962e5630a6954e2aee6aa3bf041aa07', 'ANDROID', 'cOXsge9ySuSFA1Lmyr0U0L:APA91bFNX9IQMvN9qpJLVnMlKpHmevIPC1OjIqFYvfh9hr6vEBIsILloDkDA8pN0ASMIgLxzFeuhAl4Gveycp4UIGmXA5FmTi3tVwIvGkpSlMXCzRbGGQgz1lIiME7vKCxufzVeXlSib', 1, '3644a684f98ea8fe223c713b77189a77', 'NO', '2024-09-15 14:52:38', 1),
(212, 'Modhu', 'modhumodhu123@gmail.com', 'Male', '+91', '7396414649', '1992-09-15', '', 91, 40, '', '6b22b224946b8703d0ebd1df8147f0ee', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '934815ad542a4a7c5e8a2dfa04fea9f5', 'NO', '2024-09-15 14:59:46', 1),
(213, 'Rani', 'sudharani567@gmail.com', 'Female', '+91', '9346299061', '2000-06-13', '', 92, 40, '', '0db2660ebdf67b270a242015c6a6e030', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '9fc3d7152ba9336a670e36d0ed79bc43', 'NO', '2024-09-15 15:03:54', 1),
(214, 'Ravalika', 'ravalikareddy50@gmail.com', 'Female', '+91', '9390903923', '2000-12-04', '', 39, 36, '', '34dfcef34a9d48fdcf4bd3beddf685b0', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '76dc611d6ebaafc66cc0879c71b5db5c', 'NO', '2024-09-15 15:04:04', 1),
(215, 'Omkar', 'omkartelli50@gmail.comp', 'Male', '+91', '8095770907', '2001-08-15', '', 240, 18, '', '1ddf7e51e17c5937c67d53d6d3a9bc94', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '54a367d629152b720749e187b3eaa11b', 'NO', '2024-09-15 15:06:35', 1),
(216, 'Sudhakar', 'sudhakar.dhuvada1998@gmail.com', 'Male', '+91', '9535779681', '1988-07-08', '', 100, 40, '', '3f5136ffef42f6a8d6c8b90e829105b6', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '70c639df5e30bdee440e4cdf599fec2b', 'NO', '2024-09-15 15:07:58', 1),
(217, 'Suroj', 'chermukalisuroj@gmail.com', 'Male', '+91', '7207314628', '1999-06-19', '', 28, 36, '', '75d46c41f218736994482960b2c3e765', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, 'a1d0c6e83f027327d8461063f4ac58a6', 'NO', '2024-09-15 15:09:15', 1),
(218, 'Ramya vudumula', 'ramyavudumula89@gmail.com', 'Female', '+91', '7659807118', '2001-07-11', '', 84, 40, '', '8fed4e0aacb156eb38cba7d24791b770', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '1141938ba2c2b13f5505d7c424ebae5f', 'NO', '2024-09-15 15:11:39', 1),
(219, 'Srinu', 'srenivasCnu895@gmail.com', 'Male', '+91', '7044377523', '1941-04-17', '', 87, 40, '', 'ca61ce16e799373ad63cb0cd79e6905c', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '5a4b25aaed25c2ee1b74de72dc03c14e', 'NO', '2024-09-15 15:12:57', 1),
(220, 'Dharani bejugam', 'bejugamdharani09@gmail.com', 'Female', '+91', '8897013139', '2001-05-02', '', 22, 36, '', '73ff076d322c06052962aa011b5ee5b9', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, 'fe9fc289c3ff0af142b6d3bead98a923', 'NO', '2024-09-15 15:13:53', 1),
(221, 'Ramanji', 'RamanjiRAM1996@gmail.com', 'Male', '+91', '9177896247', '1996-09-15', '', 81, 40, '', 'a927c2a433a9e493cd7b235d9b13b213', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '4c27cea8526af8cfee3be5e183ac9605', 'NO', '2024-09-15 15:15:46', 1),
(222, 'Shalini nagaraju', 'shalininagaraju78@gmail.com', 'Female', '+91', '9380803869', '1999-08-12', '', 250, 18, '', '42596276191ebdc155873457586ca52f', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '2afe4567e1bf64d32a5527244d104cea', 'NO', '2024-09-15 15:16:28', 1),
(223, 'Suri suresh', 'sureshalipete667@gmail.com', 'Male', '+91', '9748534994', '1945-09-15', '', 90, 40, '', 'dac1dcc856cfbdda728c74caf3e7a8ef', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '8f468c873a32bb0619eaeb2050ba45d1', 'NO', '2024-09-15 15:17:49', 1),
(224, 'Satwik konganti', 'kongantisatwik09@gmail.com', 'Male', '+91', '9849463215', '2001-09-15', '', 39, 36, '', 'd5dec1ade4f82452ab3ab6d12236ff7b', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, 'fe131d7f5a6b38b23cc967316c13dae2', 'NO', '2024-09-15 15:19:13', 1),
(225, 'Manju', 'ManjuManju789@gmail.com', 'Male', '+91', '9903306754', '1987-09-15', '', 100, 40, '', 'bb17d00eeb296ac131e3570a67cd85f5', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '9a1158154dfa42caddbd0694a4e9bdc8', 'NO', '2024-09-15 15:19:40', 1),
(226, 'Aishwarya', 'aishwaryaroa@gmail.com', 'Female', '+91', '8074521492', '2002-05-08', '', 1, 36, '', '199e7bdee36f277d2af8b7a003e24443', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, 'ba3866600c3540f67c1e9575e213be0a', 'NO', '2024-09-15 15:21:26', 1),
(227, 'Rukhmi', 'rukhmannammarukhi@gmail.com', 'Female', '+91', '9515637634', '1977-04-15', '', 76, 40, '', 'd27737b4e774c97408ad6dd6d038effc', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '42e7aaa88b48137a16a1acd04ed91125', 'NO', '2024-09-15 15:22:01', 1),
(228, 'Richa venamaneni', 'richavenamaneni80@gmail.com', 'Female', '+91', '9618510681', '2000-08-02', '', 21, 36, '', '8043099e9e0a1cfc20f5bacef6dc4537', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, 'c24cd76e1ce41366a4bbe8a49b02a028', 'NO', '2024-09-15 15:23:28', 1),
(229, 'Mangli', 'Manglimangu405@gmail.com', 'Female', '+91', '9163707104', '1987-07-10', '', 79, 40, '', '794a1fa74d1cac86f964a7ff947af721', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '1aa48fc4880bb0c9b8a3bf979d3b917e', 'NO', '2024-09-15 15:23:42', 1),
(230, 'Kadam tejaswini', 'tejukadam90@gmail.com', 'Female', '+91', '9390684427', '2000-05-04', '', 22, 36, '', '2219a5afe62be9c867431bdb28baa2eb', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '58238e9ae2dd305d79c2ebc8c1883422', 'NO', '2024-09-15 15:26:18', 1),
(231, 'Deepak', 'DeepakDeepu411@gmail.com', 'Male', '+91', '8961163030', '1977-05-20', '', 77, 40, '', 'ddfdea33a8b64ba451d22f2014f4d119', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '48ab2f9b45957ab574cf005eb8a76760', 'NO', '2024-09-15 15:26:37', 1),
(232, 'Ramuram', 'RamuRam300444@gamil.com', 'Male', '+91', '7330921868', '1981-05-13', '', 77, 40, '', 'd3b04c12bb2e41d4d4e7747bbf483cba', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '7bcdf75ad237b8e02e301f4091fb6bc8', 'NO', '2024-09-15 15:28:50', 1),
(233, 'Madhavi nageneni', 'nagenenimadhavi67@gmail.com', 'Female', '+91', '9959893622', '2001-05-14', '', 85, 40, '', '1d9afeb17348a296d430431f81271a01', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, 'd5cfead94f5350c12c322b5b664544c1', 'NO', '2024-09-15 15:28:59', 1),
(234, 'Radhika', 'RadhikaRadhik543@gmail.com', 'Female', '+91', '9831709430', '1964-04-15', '', 80, 40, '', '5ad3fd28b9e1effba4d18f5d10f03440', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'bf8229696f7a3bb4700cfddef19fa23f', 'NO', '2024-09-15 15:31:25', 1),
(235, 'Mounika amaravadhi', 'amaravadhimounika@gmail.com', 'Female', '+91', '7396345643', '2001-04-04', '', 43, 36, '', '3218ec6e490798ac15960ec68f6dd953', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '98f13708210194c475687be6106a3b84', 'NO', '2024-09-15 15:31:30', 1),
(236, 'Harini sindey', 'sindeyharini@gmail.com', 'Female', '+91', '9390056352', '2002-08-11', '', 21, 36, '', '4033c29a5b4e434793cecc309074a871', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '182be0c5cdcd5072bb1864cdee4d3d6e', 'NO', '2024-09-15 15:33:52', 1),
(237, 'Nikhil mahankali', 'mahankalinikhil78@gmail.com', 'Male', '+91', '7729904024', '1998-05-03', '', 22, 36, '', '65ef05567965d4a02ac9c96cd8c50436', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '5ea1649a31336092c05438df996a3e59', 'NO', '2024-09-15 15:35:41', 1),
(238, 'Harini royal', 'Harinipython2003@gmail.com', 'Female', '+91', '7095080330', '2003-06-12', '', 74, 40, '', 'a8b21055a5a2683d814c569c6e9b9e29', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '04025959b191f8f9de3f924f0940515f', 'NO', '2024-09-15 15:36:22', 1),
(239, 'Ravalika', 'RavalikaRavvuu503@gmail.com', 'Female', '+91', '7032693466', '1992-09-15', '', 79, 40, '', '0b4bba5c0d4cc611e0b4799766387275', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'd1f491a404d6854880943e5c3cd9ca25', 'NO', '2024-09-15 15:38:20', 1),
(240, 'Sandeepthi', 'sandeepthigandhe78@gmail.com', 'Female', '+91', '7989158041', '2000-06-14', '', 26, 36, '', '24075aed7741ff4d8fbb86af78ae718fa71', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '250cf8b51c773f3f8dc8b4be867a9a02', 'NO', '2024-09-15 15:38:27', 1),
(241, 'RajuRaj', 'RajuRaju411@gmail.com', 'Male', '+91', '8143306664', '1978-09-15', '', 81, 40, '', '3ba578b506181d8f42e7f2d4d5a95238', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'a67f096809415ca1c9f112d96d27689b', 'NO', '2024-09-15 15:40:11', 1),
(242, 'Karishma mohammad', 'mohammadkarishma89@gmail.com', 'Female', '+91', '8522864974', '2000-08-27', '', 28, 36, '', '051d6db5f7731e1f47c167d9b1159ee6', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, 'f457c545a9ded88f18ecee47145a72c0', 'NO', '2024-09-15 15:40:44', 1),
(243, 'Abhinaya oggetti', 'AbhinayaAbhi5007@gmail.com', 'Female', '+91', '9182226491', '2008-06-05', '', 85, 40, '', 'f7acd74df804b8d94b58310a55e08fc3', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '85d8ce590ad8981ca2c8286f79f59954', 'NO', '2024-09-15 15:41:58', 1),
(244, 'Samanvitha yerram', 'yerramsamanvitha@gmail.com', 'Female', '+91', '7794886889', '2001-09-15', '', 36, 36, '', 'ea45915f32a02450275b26a742033a67', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, 'ac1dd209cbcc5e5d1c6e28598e8cbbe8', 'NO', '2024-09-15 15:43:22', 1),
(245, 'Aishwarya', 'AishwaryaAishu111@gmail.com', 'Female', '+91', '8123069829', '1979-09-15', '', 84, 40, '', 'c42d7230023fc5e1f6c48c8139a3108a', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '06eb61b839a0cefee4967c67ccb099dc', 'NO', '2024-09-15 15:43:53', 1),
(246, 'Akhila ganji', 'akhilaganji89@gmail.com', 'Female', '+91', '7386639038', '1998-07-02', '', 36, 36, '', 'b4162d11a8ba91f3e64cf5d08ebc73ab', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '6c524f9d5d7027454a783c841250ba71', 'NO', '2024-09-15 15:45:46', 1),
(247, 'Amala Ammu', 'Amalatechi@gmail.com', 'Female', '+91', '9640604647', '1965-05-13', '', 87, 40, '', 'c13f2ef250b795d30ee0715fabbb99f3', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '6c524f9d5d7027454a783c841250ba71', 'NO', '2024-09-15 15:46:10', 1),
(248, 'Saichandana gujirala', 'chandanagujirala78@gmail.com', 'Female', '+91', '9390882732', '2001-08-30', '', 10, 36, '', '26b460395c89e0d65e6b83cc753b1703', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '0d7de1aca9299fe63f3e0041f02638a3', 'NO', '2024-09-15 15:47:41', 1),
(249, 'AMRIN Taj', 'AmrinAmmu222@gmail.com', 'Female', '+91', '6303095539', '1984-09-15', '', 77, 40, '', '51598de61c112f8360d973b31d1ef612', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '5f93f983524def3dca464469d2cf9f3e', 'NO', '2024-09-15 15:47:42', 1),
(250, 'Anil', 'Anilallvulelu1998@gmail.com', 'Female', '+91', '9739496996', '1993-09-15', '', 81, 40, '', 'ee3088467d93d4144ed7f67364be294c', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '7e7757b1e12abcb736ab9a754ffb617a', 'NO', '2024-09-15 15:49:35', 1),
(251, 'Ruchitha kodipyaka', 'kodipyakaruchitha78@gmail.com', 'Female', '+91', '8919927804', '2003-09-19', '', 2, 36, '', 'f73a45b2b2e243b8de9be883ba1df03c', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, 'e4da3b7fbbce2345d7772b0674a318d5', 'NO', '2024-09-15 15:49:45', 1),
(252, 'Lavanya bach', 'bachulavanya89@gmail.com', 'Female', '+91', '8790231583', '1987-09-18', '', 23, 36, '', 'e1fdc9ed1fd35f47b33bab1282219dd7', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '37a749d808e46495a8da1e5352d03cae', 'NO', '2024-09-15 15:51:44', 1),
(253, 'Anni Anil', 'Anni.Anil2009@Gmail.com', 'Male', '+91', '9032156006', '1992-09-15', '', 79, 40, '', '47e42bd7758a5799175f56b5c3cd3eff', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '258be18e31c8188555c2ff05b4d542c3', 'NO', '2024-09-15 15:52:17', 1),
(254, 'Eshwar naidu', 'eshwarnaidu89@gmail.com', 'Male', '+91', '9848299721', '2001-09-15', '', 15, 36, '', '389ca9382a4f7b6fa28d6e74aa2f17e3', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '53e3a7161e428b65688f14b84d61c610', 'NO', '2024-09-15 15:54:05', 1),
(255, 'Anu usha sre', 'Chemala.Anu290@gmail.com', 'Female', '+91', '7780214922', '2000-09-15', '', 79, 40, '', '7721767e9a0242029e24b412c5dc9406', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'a67f096809415ca1c9f112d96d27689b', 'NO', '2024-09-15 15:55:13', 1),
(256, 'Kavya ellutla', 'ellutlakavya89@gmail.com', 'Female', '+91', '8688081481', '2000-04-05', '', 80, 40, '', '14fb50c7ccb8d5d44683562d529f1402', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, 'e205ee2a5de471a70c1fd1b46033a75f', 'NO', '2024-09-15 15:56:05', 1),
(257, 'Anjali', 'Anjali.Anju556@gmail.com', 'Female', '+91', '6366799276', '2004-07-16', '', 87, 40, '', 'ac55132c91088de39d8b55f9710dc18e', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '051e4e127b92f5d98d3c79b195f2b291', 'NO', '2024-09-15 15:57:08', 1),
(258, 'Anusha', 'AnushaAnu555@gmail.com', 'Female', '+91', '7780495361', '2004-06-19', '', 84, 40, '', 'f22a28163cf69dc42a3edde726b984b4', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '70c639df5e30bdee440e4cdf599fec2b', 'NO', '2024-09-15 15:59:20', 1),
(259, 'Prashant veluri', 'veluriprashanth56@gmail.com', 'Male', '+91', '8309583313', '2001-06-06', '', 74, 40, '', '123fcfbbd10b620600e8adbeef19d123', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '5f0f5e5f33945135b874349cfbed4fb9', 'NO', '2024-09-15 15:59:43', 1),
(260, 'Ankitha', 'AnkithaAnkhi666@gmail.com', 'Female', '+91', '7893677876', '2001-06-14', '', 77, 40, '', '01237c6ecbec40d0dabde61167468d3c', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'd7a728a67d909e714c0774e22cb806f2', 'NO', '2024-09-15 16:01:18', 1);
INSERT INTO `tb_user` (`user_id`, `full_name`, `email_id`, `gender`, `country_code`, `phone_number`, `dob`, `qualification_id`, `city_id`, `state_id`, `user_image`, `login_token`, `device_type`, `device_token`, `is_active`, `hash_code`, `is_verify`, `created_datetime`, `status`) VALUES
(261, 'Muthyamgari sravani', 'sravanimuthayamgari@gmail.com', 'Female', '+91', '9182820309', '1999-06-17', '', 39, 36, '', '261c72d2683d07e9bd4a11f562b8434c6e5', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '76dc611d6ebaafc66cc0879c71b5db5c', 'NO', '2024-09-15 16:02:02', 1),
(262, 'Anusha', 'AnushaAnu444@gmail.com', 'Female', '+91', '7483985330', '1973-06-15', '', 80, 40, '', '96f1608b78c085ab33a46e495ca83567', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '53c3bce66e43be4f209556518c2fcb54', 'NO', '2024-09-15 16:03:19', 1),
(263, 'Sravani reddipogu', 'reddipogusravani45@gmail.com', 'Female', '+91', '9452004916', '1998-07-02', '', 1, 36, '', 'bb042802e1778747457fd38b49f0d542', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '07e1cd7dca89a1678042477183b7ac3f', 'NO', '2024-09-15 16:03:40', 1),
(264, 'Apparnaa', 'ApparnaAppu@gmail.com', 'Female', '+91', '7680981752', '1994-05-12', '', 83, 40, '', '24304a870cd7203f8a59cc9e296d585c', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '89f0fd5c927d466d6ec9a21b9ac34ffa', 'NO', '2024-09-15 16:05:02', 1),
(265, 'Srinivas prusty', 'srinivasprusty23@gmail.com', 'Male', '+91', '8867069998', '1984-09-15', '', 93, 40, '', 'd83b36821776aea34464762a755c7b03', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, 'a9a1d5317a33ae8cef33961c34144f84', 'NO', '2024-09-15 16:05:31', 1),
(266, 'Arifa shaik', 'ArifaArifshaik@gmail.com', 'Female', '+91', '9652394181', '1996-02-15', '', 84, 40, '', '3013b9d126a47ce609fea81b52d3c914', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '47d1e990583c9c67424d369f3414728e', 'NO', '2024-09-15 16:06:43', 1),
(267, 'Shobha yerram', 'shobhayerram56@gmail.com', 'Female', '+91', '9949307760', '1974-07-02', '', 36, 36, '', '801ff790b257a03339d71cac04b84f34', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, 'ddb30680a691d157187ee1cf9e896d03', 'NO', '2024-09-15 16:07:38', 1),
(268, 'Arifa', 'ArifaArif111@gmail.com', 'Female', '+91', '9676713136', '1990-07-20', '', 87, 40, '', '2b8ef0013565225c69ab121ac5a96c6e', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '6395ebd0f4b478145ecfbaf939454fa4', 'NO', '2024-09-15 16:09:11', 1),
(269, 'Nikhil joshef', 'joshefnikhil76@gmail.com', 'Female', '+91', '9573390953', '2002-06-05', '', 39, 36, '', '4d8cb910b2c4565e7c11d9fdd345c4f1', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '0d3180d672e08b4c5312dcdafdf6ef36', 'NO', '2024-09-15 16:09:40', 1),
(270, 'Arun kumar', 'ArunkumarArun@gmail.com', 'Male', '+91', '9000080420', '1979-11-16', '', 89, 40, '', '863268d6ee70efe75fa48892f65a2785', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '496e05e1aea0a9c4655800e8a7b9ea28', 'NO', '2024-09-15 16:10:48', 1),
(271, 'Preethi', 'preethi890@gmail.com', 'Female', '+91', '9390602044', '2002-02-07', '', 86, 40, '', '860442c72cdb10b76e64b958fdbc508b', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, 'a8e864d04c95572d1aece099af852d0a', 'NO', '2024-09-15 16:12:05', 1),
(272, 'B.V Akila', 'Akila.Akki333@gmail.com', 'Female', '+91', '7672043946', '1981-12-26', '', 73, 40, '', 'e479c24e095232089cde8ecf91c97a0a', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'ef575e8837d065a1683c022d2077d342', 'NO', '2024-09-15 16:12:55', 1),
(273, 'Laxmi kumari gangawath', 'gangawathlaxmikumari@gmail.com', 'Female', '+91', '9390567970', '1996-09-15', '', 10, 36, '', '323e42de0ad7167be3f08f84c3b9f52c', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '758874998f5bd0c393da094e1967a72b', 'NO', '2024-09-15 16:14:10', 1),
(274, 'Manjunath', 'ManjuManjunath@gmail.com', 'Male', '+91', '9611665436', '1994-11-26', '', 77, 40, '', '2746ebaa6396e39d6986cd606e5b3157972', 'ANDROID', 'cOXsge9ySuSFA1Lmyr0U0L:APA91bFNX9IQMvN9qpJLVnMlKpHmevIPC1OjIqFYvfh9hr6vEBIsILloDkDA8pN0ASMIgLxzFeuhAl4Gveycp4UIGmXA5FmTi3tVwIvGkpSlMXCzRbGGQgz1lIiME7vKCxufzVeXlSib', 1, '3621f1454cacf995530ea53652ddf8fb', 'NO', '2024-09-15 16:14:49', 1),
(275, 'Balaji Balu', 'Balaji.Balu@gmail.com', 'Male', '+91', '9901483357', '1995-10-15', '', 73, 40, '', 'cd8fdf29fc8e48d72de8adc633208b6e', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'd490d7b4576290fa60eb31b5fc917ad1', 'NO', '2024-09-15 16:16:41', 1),
(276, 'Anirudh reddy', 'anirudhreddy76@gmail.com', 'Male', '+91', '8185852154', '2002-06-16', '', 16, 36, '', '06ae0dd1174c253333df914a550cd93a', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '6512bd43d9caa6e02c990b0a82652dca', 'NO', '2024-09-15 16:16:44', 1),
(277, 'Basavaraj', 'BasavarajBasava@gmail.com', 'Male', '+91', '9440472550', '1956-09-15', '', 91, 40, '', '9a9bba0c35ed6725b5f4556fec5c7cfe', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'd240e3d38a8882ecad8633c8f9c78c9b', 'NO', '2024-09-15 16:18:29', 1),
(278, 'Spoorthi', 'spoorthibhav@gmail.com', 'Female', '+91', '7382054759', '1999-07-07', '', 13, 36, '', 'f9ca7b3ff8af4418f1271b2f7d47333e', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, 'fa14d4fe2f19414de3ebd9f63d5c0169', 'NO', '2024-09-15 16:18:35', 1),
(279, 'Beauty', 'LakshmiLaxmi@gmail.com', 'Female', '+91', '7569549198', '1964-11-14', '', 87, 40, '', '66f29c9aedefe1c3ab790faca51ba3a0', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'faa9afea49ef2ff029a833cccc778fd0', 'NO', '2024-09-15 16:21:08', 1),
(280, 'BHARGAV bav', 'BhargavBargav@gmail.com', 'Male', '+91', '6305467092', '1987-10-25', '', 79, 40, '', '0a4b34f94f7678cb515ed5be9a1c725f', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'ea5d2f1c4608232e07d3aa3d998e5135', 'NO', '2024-09-15 16:22:52', 1),
(281, 'Chandrika', 'Chandrikachandu@gmail.com', 'Female', '+91', '9494179714', '1992-10-18', '', 73, 40, '', '015666bb9ba04ac9857cf9e609a13ec5', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'cdc0d6e63aa8e41c89689f54970bb35f', 'NO', '2024-09-15 16:24:52', 1),
(282, 'Bhavana', 'BhavanaBhuvva@gmail.com', 'Female', '+91', '9505614115', '1998-10-17', '', 92, 40, '', 'f3232fd54f205b5a5e3518c5ac4cf18a', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'da8ce53cf0240070ce6c69c48cd588ee', 'NO', '2024-09-15 16:26:46', 1),
(283, 'Bhavani', 'BhavaniBhavanj222@gmail.com', 'Female', '+91', '9492720525', '1972-10-07', '', 92, 40, '', '85e197ea77c1525ccf6ab3c399bc8e1a', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '38af86134b65d0f10fe33d30dd76442e', 'NO', '2024-09-15 16:29:10', 1),
(284, 'Raneela', 'RaneelaRanni@gmail.com', 'Female', '+91', '8147610895', '2005-10-09', '', 80, 40, '', 'a9b78099e48e7b7235081fddee323f92', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'cc1aa436277138f61cda703991069eaf', 'NO', '2024-09-15 16:32:41', 1),
(285, 'Suraj', 'surajsuri333@gmail.com', 'Male', '+91', '9963190094', '1989-09-15', '', 81, 40, '', '4700d4c407881666f884461daf749daa', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '8e98d81f8217304975ccb23337bb5761', 'NO', '2024-09-15 16:34:52', 1),
(286, 'Chaitra chaithu', 'chaithrachaithu@gmail.com', 'Female', '+91', '9353532835', '1997-10-11', '', 81, 40, '', 'a7302232dff6e74a7385126dd867c628', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '99bcfcd754a98ce89cb86f73acc04645', 'NO', '2024-09-15 16:37:39', 1),
(287, 'Charanuu Kr', 'Charanu.Charan2003@gmail.com', 'Male', '+91', '8296710980', '2003-10-12', '', 95, 40, '', 'a4e23ca95757fbb629544242573b711a', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'c75b6f114c23a4d7ea11331e7c00e73c', 'NO', '2024-09-15 16:40:15', 1),
(288, 'Triveni', 'Trivenitri333@gmail.com', 'Female', '+91', '8978770426', '1999-10-10', '', 87, 40, '', '5f08a7e89ba1f7f0d1f63b9f0ecb70d2', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'b1a59b315fc9a3002ce38bbe070ec3f5', 'NO', '2024-09-15 16:42:11', 1),
(289, 'Chethan Chaithu', 'chethanyachaithu555@gmail.com', 'Male', '+91', '9380785144', '1995-10-15', '', 80, 40, '', 'e510b5d4482856ae379a4f037a3e2df3', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'eda80a3d5b344bc40f3bc04f65b7a357', 'NO', '2024-09-15 16:44:03', 1),
(290, 'Chinna', 'sureshchinna@gmail.com', 'Male', '+91', '7780442370', '1989-10-29', '', 76, 40, '', '0aa13f7e5726bba50f46365b7acc1075', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'd67d8ab4f4c10bf22aa353e27879133c', 'NO', '2024-09-15 16:46:27', 1),
(291, 'Anushaa', 'AnushaAnu666@gmail.com', 'Female', '+91', '9390920349', '1993-10-28', '', 81, 40, '', 'cb3192de3dade8560b3c177b47eb96d3', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'e165421110ba03099a1c0393373c5b43', 'NO', '2024-09-15 16:48:45', 1),
(292, 'Chitti', 'DhanuChitti2005@gmail.com', 'Female', '+91', '8884224035', '1980-10-11', '', 76, 40, '', '24f94e510cdc70114f961426df4dbe62', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '854d6fae5ee42911677c739ee1734486', 'NO', '2024-09-15 16:51:51', 1),
(293, 'Chowdi', 'Chowdi.Chowdi888@gmail.com', 'Male', '+91', '9701856847', '1987-11-06', '', 80, 40, '', '2c83cc8a2fe61086b3cb5515c0e8ff96', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'c8ed21db4f678f3b13b9d5ee16489088', 'NO', '2024-09-15 16:54:22', 1),
(294, 'Chowdish kharim', 'Chowdish.Kharim444@gmail.com', 'Male', '+91', '9490952178', '2000-10-13', '', 79, 40, '', '6dd1ee6a40a143475fc0f3249ce980b6', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '4e0cb6fb5fb446d1c92ede2ed8780188', 'NO', '2024-09-15 16:56:15', 1),
(295, 'Chowdi poojari', 'Chowdishpoojari333@gmail.com', 'Male', '+91', '8978993424', '1963-11-09', '', 80, 40, '', '581e1f50ea29b3bcc5ee4af72b4f3c84', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '013d407166ec4fa56eb1e1f8cbe183b9', 'NO', '2024-09-15 16:59:51', 1),
(296, 'Sowjanyasowji', 'SowjanyaSowji222@gmail.com', 'Female', '+91', '6302220285', '2001-11-16', '', 74, 40, '', '6d3b5ddfd1454fa94c53a1f6c037f291', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '8c19f571e251e61cb8dd3612f26d5ecf', 'NO', '2024-09-15 17:03:15', 1),
(297, 'Surya Alipete', 'Suryasurii333@gmail.com', 'Male', '+91', '9748529486', '2000-10-22', '', 76, 40, '', '86d0027afe7bb44fbbdf63a1b1637fe8', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'edfbe1afcf9246bb0d40eb4d8027d90f', 'NO', '2024-09-15 17:05:15', 1),
(298, 'Hardhik hari', 'HardhikHari7777@gmail.com', 'Male', '+91', '9748441562', '1990-09-15', '', 73, 40, '', '639f8fb0eaf7d1e1594a313546c3b8b0', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '8bf1211fd4b7b94528899de0a43b9fb3', 'NO', '2024-09-15 17:06:53', 1),
(299, 'Balaji Balu', 'Balajibalu555@gmail.com', 'Male', '+91', '9500849882', '1987-09-15', '', 98, 40, '', 'e109d8a3f4b4dd6602740a3768fb88fa', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'c52f1bd66cc19d05628bd8bf27af3ad6', 'NO', '2024-09-15 17:10:45', 1),
(300, 'Damodhar', 'Damodhar134@gmail.com', 'Male', '+91', '7780639404', '2001-10-20', '', 77, 40, '', '1a87df4740b88e6101fc8157f5b6d37e', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '46ba9f2a6976570b0353203ec4474217', 'NO', '2024-09-15 17:12:48', 1),
(301, 'Daneil Daney', 'Daneil.Dhanni55@gamil.com', 'Male', '+91', '9052200420', '1992-10-11', '', 87, 40, '', 'bbfb747331b6ba5d2a20870111571319', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '04ecb1fa28506ccb6f72b12c0245ddbc', 'NO', '2024-09-15 17:15:06', 1),
(302, 'DEEPU SULTHAN', 'Deepusulthan67@gmail.com', 'Female', '+91', '8247772917', '1998-10-18', '', 80, 40, '', 'beba06634040013c8e3c51a5ddcc846f', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'd516b13671a4179d9b7b458a6ebdeb92', 'NO', '2024-09-15 17:17:22', 1),
(303, 'Sudeep', 'sudeepsudhii222@gmail.com', 'Male', '+91', '9966377356', '1999-10-31', '', 81, 40, '', '7850ad7bb9ecc6c59bfb8a0d53b231f1', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'ef0d3930a7b6c95bd2b32ed45989c61f', 'NO', '2024-09-15 17:19:09', 1),
(304, 'Dharani reddy', 'Dharani.reddy2222@gmail.com', 'Female', '+91', '6309736305', '2001-10-14', '', 77, 40, '', 'ceef61d0296cbdbdc861359ef270caeb', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'f0e52b27a7a5d6a1a87373dffa53dbe5', 'NO', '2024-09-15 17:21:01', 1),
(305, 'Rakesh ranji', 'RakeshRanji444@gmail.com', 'Male', '+91', '9866039269', '2004-11-19', '', 91, 40, '', 'db61cd78a3c1b15c2ada8547443aeeed', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '1c383cd30b7c298ab50293adfecb7b18', 'NO', '2024-09-15 17:22:47', 1),
(306, 'Divya', 'Divyalovely2005@gmail.com', 'Female', '+91', '7022861897', '1992-09-15', '', 249, 18, '', '306f1fbc69637e8e094bbbb9a5b5a18c915', 'ANDROID', 'cOXsge9ySuSFA1Lmyr0U0L:APA91bFNX9IQMvN9qpJLVnMlKpHmevIPC1OjIqFYvfh9hr6vEBIsILloDkDA8pN0ASMIgLxzFeuhAl4Gveycp4UIGmXA5FmTi3tVwIvGkpSlMXCzRbGGQgz1lIiME7vKCxufzVeXlSib', 1, '71ad16ad2c4d81f348082ff6c4b20768', 'NO', '2024-09-15 17:24:40', 1),
(307, 'Deeksha', 'deekshaa321@gmail.com', 'Female', '+91', '7780548519', '2000-10-15', '', 73, 40, '', '95cc1c78bacb0da4502d6a3aab4c3c97', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'cfecdb276f634854f3ef915e2e980c31', 'NO', '2024-09-15 17:26:38', 1),
(308, 'Diwakar', 'DiwakarDIWI@gmail.com', 'Male', '+91', '8142567283', '1993-11-14', '', 81, 40, '', '00c30b43130994099b3f100cbe97cf83', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '38af86134b65d0f10fe33d30dd76442e', 'NO', '2024-09-15 17:28:30', 1),
(309, 'Sulochana', 'sulochana153@gmail.com', 'Female', '+91', '6305528680', '1996-10-18', '', 73, 40, '', '3e6e1545e0597c9b7d844c597a2b2464', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '4b0250793549726d5c1ea3906726ebfe', 'NO', '2024-09-15 17:30:32', 1),
(310, 'Ellammaa', 'Ellamma156@gmail.com', 'Female', '+91', '9844858730', '2002-10-19', '', 91, 40, '', 'b74a3cba2b3332fa42bd5789a4a1fd6d', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '3644a684f98ea8fe223c713b77189a77', 'NO', '2024-09-15 17:33:02', 1),
(311, 'Wazid mohammad', 'wazidmohammad33@gmail.com', 'Male', '+91', '7875250220', '1990-10-03', '', 77, 40, '', '9487bad763a1b125f6b5ed44ab33e945', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '0d7de1aca9299fe63f3e0041f02638a3', 'NO', '2024-09-15 17:35:41', 1),
(312, 'Kowshik', 'kowshikkoushi888@gmail.com', 'Male', '+91', '7207203101', '1995-11-02', '', 73, 40, '', '2f167ab7b3805ab4f60cbad5efada401', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '996a7fa078cc36c46d02f9af3bef918b', 'NO', '2024-09-15 17:37:50', 1),
(313, 'Fayaz', 'FayazFunny@gmail.com', 'Male', '+91', '6300443055', '2007-10-20', '', 91, 40, '', '0f34af7a174a20bc8b57cd3ae0c2c658', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '3cf166c6b73f030b4f67eeaeba301103', 'NO', '2024-09-15 17:39:31', 1),
(314, 'Ali khan', 'Alisurja.Ali@gmail.com', 'Male', '+91', '8143913783', '1988-10-30', '', 77, 40, '', 'd976a1d16068254187933ced1e6db2ca', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '28dd2c7955ce926456240b2ff0100bde', 'NO', '2024-09-15 17:41:10', 1),
(315, 'Sai kiran', 'saikiranSai334@gmail.com', 'Male', '+91', '9848022338', '1984-10-04', '', 76, 40, '', '5b150c9bbdb3f0790b221bcb4a53ee47', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '13f9896df61279c928f19721878fac41', 'NO', '2024-09-16 12:34:38', 1),
(316, 'Rani', 'PathilawathRani66@gmail.com', 'Female', '+91', '9908069696', '1990-10-20', '', 79, 40, '', 'e5522a8ebb44843f6cff77141bd578eb', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '091d584fced301b442654dd8c23b3fc9', 'NO', '2024-09-16 12:58:45', 1),
(317, 'Diddi Surekha', 'Surekha.Sukki777@gmail.com', 'Female', '+91', '9959916411', '1986-07-01', '', 78, 40, '', '317b01c31e5ac1581154f41c49ecfb92e59', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '55a7cf9c71f1c9c495413f934dd1a158', 'NO', '2024-09-16 13:06:03', 1),
(318, 'Patruni Kamalhasan', 'KamalHassan444@gmail.com', 'Male', '+91', '9849144400', '2004-10-14', '', 98, 40, '', 'f49e11ea18dfdeb194d3e466371c0e6e', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'a49e9411d64ff53eccfdd09ad10a15b3', 'NO', '2024-09-16 13:07:40', 1),
(319, 'Mujahid Ali', 'Mohammaed.666@gmail.com', 'Male', '+91', '8686067867', '1990-10-12', '', 87, 40, '', 'f4157b101b63222f534e762f8a41e7f9', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '892c91e0a653ba19df81a90f89d99bcd', 'NO', '2024-09-16 13:20:26', 1),
(320, 'Agarwal', 'GhanshyamAgarwal66@gmail.com', 'Female', '+91', '9000245638', '1997-09-16', '', 91, 40, '', '0b15a0c72442fd0384c299a1dd84cb2a', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '2b8a61594b1f4c4db0902a8a395ced93', 'NO', '2024-09-16 13:39:24', 1),
(321, 'Villuri Naveen', 'naveeninavvi124@gmail.com', 'Male', '+91', '7036714754', '1990-08-07', '', 80, 40, '', '47768ea82f27d4f2e4eb442a22cb76bb', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'daca41214b39c5dc66674d09081940f0', 'NO', '2024-09-16 13:42:30', 1),
(322, 'Abdul Mallik', 'Abdhulmallik33@gmail.com', 'Male', '+91', '9398630081', '2008-10-02', '', 77, 40, '', 'c5fad75681c66a59dd6f114bb3384ae1', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '860320be12a1c050cd7731794e231bd3', 'NO', '2024-09-16 13:54:28', 1),
(323, 'KAMMA suryanarayana', 'Suryanarayana77@gmail.com', 'Male', '+91', '9848899588', '2006-11-16', '', 80, 40, '', '4d5c8952bfd5ef8a819481b4a28116c9', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '7fe1f8abaad094e0b5cb1b01d712f708', 'NO', '2024-09-16 13:56:08', 1),
(324, 'NAMANA rambabu', 'RamanaBabu555@gmail.com', 'Male', '+91', '9059032832', '2002-11-07', '', 80, 40, '', '04a178a0315af8d2ed3b331f3daad95d', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'c20ad4d76fe97759aa27a0c99bff6710', 'NO', '2024-09-16 14:00:45', 1),
(325, 'UmangBansal', 'BansalBhannu44@gmail.com', 'Male', '+91', '7702854621', '1971-10-09', '', 77, 40, '', '705392230bfbb181f9806f3fa5a9624e', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '19ca14e7ea6328a42e0eb13d585e4c22', 'NO', '2024-09-16 14:02:49', 1),
(326, 'Satya narayanaraju', 'sathyanarayanaraju66@gmail.com', 'Male', '+91', '9244409449', '1992-10-17', '', 81, 40, '', 'bbcb2c06e4d3d607a2309785339541a8', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'bd686fd640be98efaae0091fa301e613', 'NO', '2024-09-16 14:04:17', 1),
(327, 'AmarendraReddy', 'amrendrareddy666@gmail.com', 'Male', '+91', '9866600033', '2002-10-17', '', 81, 40, '', '327855f6e8b047fd47cbfd08f9e58f08bf5', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '3ef815416f775098fe977004015c6193', 'NO', '2024-09-16 14:05:40', 1),
(328, 'Arshiya Jabeena', 'Jabeena44@gmail.com', 'Male', '+91', '9959367462', '1987-09-02', '', 74, 40, '', '6f09b17b2b99e9fafbc289c7f0af69a2', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'd240e3d38a8882ecad8633c8f9c78c9b', 'NO', '2024-09-16 14:07:08', 1),
(329, 'Made Gopi', 'GopinathGopi44@gmail.com', 'Male', '+91', '9908678740', '1998-10-16', '', 80, 40, '', 'e031d05742b678e3e1b9bf1b0816890c', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '1905aedab9bf2477edc068a355bba31a', 'NO', '2024-09-16 14:33:19', 1),
(330, 'Raheem', 'raheemfantasy@gmail.com', 'Male', '+91', '9550655332', '1997-10-15', '', 87, 40, '', 'ae0206b5004a4a0271c395f983de93f9', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'a8abb4bb284b5b27aa7cb790dc20f80b', 'NO', '2024-09-16 14:34:53', 1),
(331, 'Ram', 'ram66@gmail.com', 'Male', '+91', '9030786560', '2000-10-02', '', 91, 40, '', '59446136048704d00352ef7f4b71ae5c', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'c20ad4d76fe97759aa27a0c99bff6710', 'NO', '2024-09-16 14:36:43', 1),
(332, 'Raheem', 'Mohammed.Raheem44@gmail.com', 'Male', '+91', '9550738255', '1980-10-09', '', 77, 40, '', '332ccb197a2793dc7a0787da62055dfd121', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'cb70ab375662576bd1ac5aaf16b3fca4', 'NO', '2024-09-16 14:39:30', 1),
(333, 'Akram mohammad Ali', 'AkramAli888@gmail.com', 'Male', '+91', '9966036400', '1995-10-12', '', 91, 40, '', '48e64bb5807ac0c553f0330314f9b6b8', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'c8ffe9a587b126f152ed3d89a146b445', 'NO', '2024-09-16 14:43:04', 1),
(334, 'Syed Farook Ali', 'Farook.Ali99@gmail.com', 'Male', '+91', '9391365285', '1996-10-01', '', 93, 40, '', 'd5c6fc6825edc22287f09ca053d885a7', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'e2a2dcc36a08a345332c751b2f2e476c', 'NO', '2024-09-16 14:45:37', 1),
(335, 'Nitin Sharma', 'nithinsharmanitin44@gmail.com', 'Male', '+91', '8686585880', '2001-11-01', '', 76, 40, '', '62024d3d154f6373dd78c21ea30faf3a', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'dd458505749b2941217ddd59394240e8', 'NO', '2024-09-16 14:48:47', 1),
(336, 'Chandra sekhar', 'chandrachandra55@gmail.com', 'Male', '+91', '9951868542', '1996-10-23', '', 79, 40, '', '595b8e1931e292818b73a5f5c33f9e12', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'a4f23670e1833f3fdb077ca70bbd5d66', 'NO', '2024-09-16 16:12:54', 1),
(337, 'Saritha', 'sarithasari6677@gmail.com', 'Female', '+91', '9701382931', '1990-10-31', '', 80, 40, '', '3606bbd2977b4bccb3771371a5370005', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'aa942ab2bfa6ebda4840e7360ce6e7ef', 'NO', '2024-09-16 16:14:06', 1),
(338, 'Chakrapani Donkada', 'Chakrapani.bunny66@gmail.com', 'Male', '+91', '9848022246', '2001-10-27', '', 91, 40, '', '44e8e9a7ec94c300b43f4af65334fdc3', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '97e8527feaf77a97fc38f34216141515', 'NO', '2024-09-16 16:44:55', 1),
(339, 'Aravind kumar', 'aravind.araind666@gmail.com', 'Male', '+91', '9246222961', '2006-07-13', '', 87, 40, '', '21affefadff3f53334b67e99d893ee0f', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '40008b9a5380fcacce3976bf7c08af5b', 'NO', '2024-09-16 16:46:41', 1),
(340, 'Sekhar molli', 'sekharasekhara44@gmail.com', 'Male', '+91', '6305323058', '1986-09-22', '', 80, 40, '', '654f44851e261a78f412090ccab43ab5', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '42998cf32d552343bc8e460416382dca', 'NO', '2024-09-16 16:48:40', 1),
(341, 'Riyaz', 'mohammad.Fiysz123@gmail.com', 'Male', '+91', '6301306651', '2003-10-07', '', 81, 40, '', '36a4cc687c1f8291bc5afcbe89a2c50e', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '01386bd6d8e091c2ab4c7c7de644d37b', 'NO', '2024-09-16 16:50:09', 1),
(342, 'Pardarshini', 'pardarshini.paaru@gmail.com', 'Male', '+91', '8374234272', '2006-07-10', '', 80, 40, '', 'aceda624d33377c1ddc82b97e44d6328', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '0deb1c54814305ca9ad266f53bc82511', 'NO', '2024-09-16 16:52:21', 1),
(343, 'Narayana Rao', 'narayananarayana2@gmail.com', 'Male', '+91', '7893952763', '1984-10-16', '', 80, 40, '', '1a596be19613042132abc40dd31b2717', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '72da7fd6d1302c0a159f6436d01e9eb0', 'NO', '2024-09-16 16:54:10', 1),
(344, 'Pradeep chilakur', 'pradeepbunny8@gmail.com', 'Male', '+91', '9160762861', '1977-10-20', '', 91, 40, '', 'c9a8c317da47e221d971909f18c5d566', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '14bfa6bb14875e45bba028a21ed38046', 'NO', '2024-09-16 16:55:44', 1),
(345, 'Kalyani', 'kalyanivarthur56@gmail.com', 'Female', '+91', '9551369780', '2004-07-06', '', 80, 40, '', '15888bdfdc40a5eefd9614475f8575e7', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '210f760a89db30aa72ca258a3483cc7f', 'NO', '2024-09-16 17:38:37', 1),
(346, 'Sumarani', 'sumarani.rani890@gmail.com', 'Female', '+91', '9848603642', '1997-09-16', '', 76, 40, '', '9e0cc038b77aff57521230d02e377eea', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '8d3bba7425e7c98c50f52ca1b52d3735', 'NO', '2024-09-16 17:40:12', 1),
(347, 'Manjula', 'manjula.manju333@gmail.com', 'Female', '+91', '6303661972', '2004-07-06', '', 87, 40, '', '9952948dac72627f39815ed0c644e2b3', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '7fa732b517cbed14a48843d74526c11a', 'NO', '2024-09-16 17:42:04', 1),
(348, 'Zahid', 'mohammad.Zahid66@gmail.com', 'Male', '+91', '9356470836', '1996-08-22', '', 73, 40, '', 'f2df16de689a5671c7cd5d2383e62aa5', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '9be40cee5b0eee1462c82c6964087ff9', 'NO', '2024-09-16 17:43:18', 1),
(349, 'Abhinaya', 'abhinayasweety67@gmail.com', 'Female', '+91', '8501844272', '2001-06-21', '', 58, 36, '', '64cf4a229986b283208a82b373d64506', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, 'e7b24b112a44fdd9ee93bdf998c6ca0e', 'NO', '2024-09-16 19:31:33', 1),
(350, 'Krishna chaithanya', 'krishnachaithanya@gmail.com', 'Male', '+91', '7075030307', '2002-06-14', '', 16, 36, '', '646928cab2414c1f3748fd135363ad85', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '496e05e1aea0a9c4655800e8a7b9ea28', 'NO', '2024-09-16 19:34:56', 1),
(351, 'Mandeep andey', 'andeymandeep67@gmail.com', 'Male', '+91', '7981860336', '1999-09-16', '', 13, 36, '', 'a537493df1a9e3ad0f6198b9e214d47c', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, 'fde9264cf376fffe2ee4ddf4a988880d', 'NO', '2024-09-16 19:36:42', 1),
(352, 'Raneela p', 'raneela.shabiri3355@gmail.com', 'Female', '+91', '9663304581', '2002-07-08', '', 249, 18, '', 'e7f354060395cae3fa6eca94be887105', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '3d8e28caf901313a554cebc7d32e67e5', 'NO', '2024-09-16 19:38:04', 1),
(353, 'Aarathi', 'aarathiqueen@gmail.com', 'Female', '+91', '9360880890', '2001-07-04', '', 21, 36, '', 'a822a4f6788fe346996dcc07bc7ed70e', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '7cbbc409ec990f19c78c75bd1e06f215', 'NO', '2024-09-16 19:38:40', 1),
(354, 'Teena tanigellu', 'Teena.Tanigellu@gmail.com', 'Female', '+91', '9943012558', '2000-08-01', '', 79, 40, '', '065a6257d299237d6db585ab1ea3b8c3', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '67d96d458abdef21792e6d8e590244e7', 'NO', '2024-09-16 19:39:38', 1),
(355, 'Anjana baddam', 'baddamanajana23@gmail.com', 'Female', '+91', '9390013225', '2000-09-16', '', 48, 36, '', 'ed4dd11f103466fecbc6f85d35dbabdf', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, 'cedebb6e872f539bef8c3f919874e9d7', 'NO', '2024-09-16 19:40:26', 1),
(356, 'Kanchana', 'kanchana.kanchi214@gmail.com', 'Female', '+91', '9466300874', '1999-07-13', '', 81, 40, '', 'fe204eebe19365f19036fc324fd5c3bb', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'd709f38ef758b5066ef31b18039b8ce5', 'NO', '2024-09-16 19:41:16', 1),
(357, 'Ishma shaik', 'shaikishma567@gmail.com', 'Female', '+91', '8919332523', '2001-07-08', '', 11, 36, '', '3ee4a109008ca10fe012c5576baa4fb2', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, 'a8c88a0055f636e4a163a5e3d16adab7', 'NO', '2024-09-16 19:41:57', 1),
(358, 'Priyanka', 'priyanka.priya6789@gmail.com', 'Female', '+91', '6305546321', '1994-07-12', '', 81, 40, '', 'd171c155b2fc33ec3b7e96909ed15278', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'eccbc87e4b5ce2fe28308fd9f2a7baf3', 'NO', '2024-09-16 19:42:31', 1),
(359, 'Jyosthna yadav', 'jyosthnayadav@gmail.com', 'Female', '+91', '7093829468', '2002-06-19', '', 66, 36, '', '913d6388e844d8a02e9703f958bbb839', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, 'ad972f10e0800b49d76fed33a21f6698', 'NO', '2024-09-16 19:43:40', 1),
(360, 'Triveni', 'triveni.triveni6677@gmail.com', 'Female', '+91', '9110058423', '2001-07-10', '', 81, 40, '', 'd82df315695baf4692a096ebb0d1d193', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'e7f8a7fb0b77bcb3b283af5be021448f', 'NO', '2024-09-16 19:44:06', 1),
(361, 'Mahalaxmi', 'mahalaxmi456@gmail.com', 'Female', '+91', '7032799997', '1999-07-22', '', 65, 36, '', '656d4e1adc18ca746fa97b1ff4942543', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '7fe1f8abaad094e0b5cb1b01d712f708', 'NO', '2024-09-16 19:45:25', 1),
(362, 'Sampurnesh', 'Sampurnesh.sammu@gmail.com', 'Male', '+91', '9631258964', '2008-07-09', '', 80, 40, '', '0c4b63e0c01d1e4cb9471d4770144b79', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '335f5352088d7d9bf74191e006d8e24c', 'NO', '2024-09-16 19:45:45', 1),
(363, 'Manaswini murdula', 'manaswinimurdula78@gmail.com', 'Female', '+91', '7660827642', '2001-06-14', '', 87, 40, '', '16941ebc227e079b7588f474a4d1c3db', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '6f2268bd1d3d3ebaabb04d6b5d099425', 'NO', '2024-09-16 19:46:58', 1),
(364, 'Harika hari', 'harika.hari4789@gmail.com', 'Female', '+91', '9337126972', '2001-07-11', '', 91, 40, '', 'fee496dbb789fb2c7a9703ce99e96fd6', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '539fd53b59e3bb12d203f45a912eeaf2', 'NO', '2024-09-16 19:47:18', 1),
(365, 'Marla manaswini', 'manaswinimarla@gmail.com', 'Female', '+91', '7396452524', '2000-05-12', '', 67, 36, '', 'b37983dd11b107914e282ee62e1d4b73', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, 'a8c88a0055f636e4a163a5e3d16adab7', 'NO', '2024-09-16 19:48:59', 1),
(366, 'Poornima', 'poornima.poori364@gmail.com', 'Female', '+91', '9882345678', '2001-07-03', '', 91, 40, '', 'ef1126cd0f123335f551481a9ca5e09c', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '8f121ce07d74717e0b1f21d122e04521', 'NO', '2024-09-16 19:49:19', 1),
(367, 'Mounika reddy', 'mounikareddy@gmail.com', 'Female', '+91', '9390592424', '2001-07-04', '', 44, 36, '', '17ce3cf4fc03634803d8a638fba37e4f', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, 'bca82e41ee7b0833588399b1fcd177c7', 'NO', '2024-09-16 19:50:38', 1),
(368, 'Nandini', 'nandinierahi@gmail.com', 'Female', '+91', '7670814920', '2001-09-16', '', 67, 36, '', '8f371c94df5ca8c7f46031c260bc618d', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, 'aba3b6fd5d186d28e06ff97135cade7f', 'NO', '2024-09-16 19:51:53', 1),
(369, 'Charan kumar', 'charankumar.charan456@gmail.com', 'Male', '+91', '9553990741', '1996-11-17', '', 91, 40, '', 'fdad4e844f0b37e9644434cd5e82d2b7', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '92c8c96e4c37100777c7190b76d28233', 'NO', '2024-09-16 19:52:13', 1),
(370, 'Narendra', 'narendranarendra@gmail.com', 'Male', '+91', '9676087105', '2000-06-15', '', 16, 36, '', '5c86d305cc6180d516c5c0525f83326b', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '4b04a686b0ad13dce35fa99fa4161c65', 'NO', '2024-09-16 19:53:21', 1),
(371, 'Karthik', 'karthik.karthi@gmail.com', 'Male', '+91', '9321475896', '1988-06-17', '', 91, 40, '', '29d4b1cf3132585613758bede1599b0a', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'fbd7939d674997cdb4692d34de8633c4', 'NO', '2024-09-16 19:53:31', 1),
(372, 'Nikhitha maram', 'nikhithamaram@gmail.com', 'Female', '+91', '6304808275', '2001-08-07', '', 16, 36, '', '781ab681122749d562cef735753005bd', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '7fe1f8abaad094e0b5cb1b01d712f708', 'NO', '2024-09-16 19:56:21', 1),
(373, 'Giridhar', 'Giridhar.giri45@gmail.com', 'Male', '+91', '9630025846', '1998-07-15', '', 81, 40, '', '281a6b8dcaa206bd45fa862db73a5838', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '42a0e188f5033bc65bf8d78622277c4e', 'NO', '2024-09-16 19:56:28', 1),
(374, 'Alle priyanka', 'priyankaalle67@gmail.com', 'Female', '+91', '9640543373', '1999-06-10', '', 13, 36, '', '101bbcb78a95390fada87cbc12c35997', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, 'f387624df552cea2f369918c5e1e12bc', 'NO', '2024-09-16 19:57:46', 1),
(375, 'Dharani', 'dharani.dharni789@gmail.com', 'Female', '+91', '9630004125', '2000-07-03', '', 77, 40, '', 'fb7e4ed6f53b1d186a208bb648be8037', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '0a09c8844ba8f0936c20bd791130d6b6', 'NO', '2024-09-16 19:57:50', 1),
(376, 'Shreya reddy ettedi', 'shreyareddyettedi@gmail.com', 'Female', '+91', '8688164532', '2000-07-06', '', 68, 36, '', 'e8bb1ff1099df79cdda75d193db77274', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '19f3cd308f1455b3fa09a282e0d496f4', 'NO', '2024-09-16 19:59:06', 1),
(377, 'Ranjitha', 'Ranjitha.ranji778@gmail.com', 'Female', '+91', '6300123698', '2003-10-19', '', 91, 40, '', 'eecaf370ba3f86e041de132ff134d018', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '7eabe3a1649ffa2b3ff8c02ebfd5659f', 'NO', '2024-09-16 19:59:23', 1),
(378, 'Shruthi', 'shruthi8990@gmail.com', 'Female', '+91', '7386883921', '2001-06-07', '', 13, 36, '', 'fa84daae96d2c45b21bc2ac42284ac7d', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '4e4b5fbbbb602b6d35bea8460aa8f8e5', 'NO', '2024-09-16 20:00:48', 1),
(379, 'Alekhya', 'Alekhya.alllu7890@gmail.com', 'Female', '+91', '9630852123', '2001-08-14', '', 87, 40, '', '89df2fcf9e5929ce40a81760a9b5be9c', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '6ea9ab1baa0efb9e19094440c317e21b', 'NO', '2024-09-16 20:01:08', 1),
(380, 'Sneha reddy', 'snehareddy@gmail.com', 'Female', '+91', '9390391346', '1999-06-17', '', 48, 36, '', '77bf5b37b6eb550d8bb784d8b396048d', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '18d8042386b79e2c279fd162df0205c8', 'NO', '2024-09-16 20:02:16', 1),
(381, 'Reena', 'reena.reena567@gmail.com', 'Female', '+91', '6300048239', '2005-10-16', '', 80, 40, '', 'd6b8abef36c9a796184a53aa9b3219d4', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '36660e59856b4de58a219bcf4e27eba3', 'NO', '2024-09-16 20:02:40', 1),
(382, 'Yagna sri', 'yagnasri344@gmail.com', 'Female', '+91', '7032214350', '2001-04-19', '', 13, 36, '', 'ddf86bf40cd94bc054f1f75a64b1a731', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '74071a673307ca7459bcf75fbd024e09', 'NO', '2024-09-16 20:03:36', 1),
(383, 'Eshwaraih', 'eshwar.eshwarai4577@gmail.com', 'Male', '+91', '9336325844', '2003-10-12', '', 82, 40, '', 'e29fcf7efbd5d1c64dd2b81f8096aa5d', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '28dd2c7955ce926456240b2ff0100bde', 'NO', '2024-09-16 20:04:15', 1),
(384, 'Praneetha', 'praneetha.prani679@gmail.com', 'Female', '+91', '6352280964', '1999-07-15', '', 79, 40, '', 'bd49f6d1e0fef040d27c1a94089459b0', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '291597a100aadd814d197af4f4bab3a7', 'NO', '2024-09-16 20:05:45', 1),
(385, 'Yashwanth', 'yashwanth56@gmail.com', 'Male', '+91', '9100330274', '2000-06-14', '', 41, 36, '', 'a057c70900e36c1bc92192719a990d17', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '8dd48d6a2e2cad213179a3992c0be53c', 'NO', '2024-09-16 20:05:49', 1),
(386, 'Preethi', 'preethi.priyamani579@gmail.com', 'Female', '+91', '9360742398', '1999-07-15', '', 87, 40, '', '298184634190e7e08c4c71aff625d057', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'e2ef524fbf3d9fe611d5a8e90fefdc9c', 'NO', '2024-09-16 20:07:18', 1);
INSERT INTO `tb_user` (`user_id`, `full_name`, `email_id`, `gender`, `country_code`, `phone_number`, `dob`, `qualification_id`, `city_id`, `state_id`, `user_image`, `login_token`, `device_type`, `device_token`, `is_active`, `hash_code`, `is_verify`, `created_datetime`, `status`) VALUES
(387, 'Harsha vardhan', 'harshavardhan23@gmail.com', 'Male', '+91', '6309381224', '2001-04-03', '', 66, 36, '', 'c7977c632023b09a3e17b0b024dafcd4', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '061412e4a03c02f9902576ec55ebbe77', 'NO', '2024-09-16 20:07:22', 1),
(388, 'Harshitha', 'harshithaharshi@gmail.com', 'Female', '+91', '9364055236', '2003-12-21', '', 77, 40, '', 'dcc230e5fb4d59ac80e32d1bf82af126', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '202cb962ac59075b964b07152d234b70', 'NO', '2024-09-16 20:09:12', 1),
(389, 'Aishwarya barje', 'barjeaishwarya@gmail.com', 'Female', '+91', '8790883501', '2001-07-11', '', 13, 36, '', 'abbdc564001939a430ff39309c6b2977', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '5751ec3e9a4feab575962e78e006250d', 'NO', '2024-09-16 20:09:37', 1),
(390, 'Ureena', 'ureena.urena689@gmail.com', 'Male', '+91', '9360214568', '1997-11-14', '', 91, 40, '', 'dda3be7b5edd27a0df8f20ae7138f25f', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '0f28b5d49b3020afeecd95b4009adf4c', 'NO', '2024-09-16 20:11:06', 1),
(391, 'Sheikanash', 'sheikanash@gmail.com', 'Male', '+91', '7067290004', '1999-08-16', '', 28, 36, '', '01fdf6a3df8d521b1600fbce97734e48', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, 'df6d2338b2b8fce1ec2f6dda0a630eb0', 'NO', '2024-09-16 20:11:43', 1),
(392, 'Gowthami', 'gowthamigowthu899@gmail.com', 'Female', '+91', '9321478965', '2003-10-17', '', 77, 40, '', 'a6f5dfcac21a79548de38d56f138e6fe', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '4e732ced3463d06de0ca9a15b6153677', 'NO', '2024-09-16 20:12:45', 1),
(393, 'Bandaru venkat', 'bandaruvenkat@gmail.com', 'Male', '+91', '9515175587', '2000-05-10', '', 67, 36, '', '28f2daa3da151b59ae05fc8e89214c37', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '4e0928de075538c593fbdabb0c5ef2c3', 'NO', '2024-09-16 20:13:21', 1),
(394, 'Srujana', 'srujana.sruja902@gmail.com', 'Female', '+91', '9365142085', '1987-09-16', '', 100, 40, '', '6f92a14a77794a2944b2dea9a02368fd', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'f2201f5191c4e92cc5af043eebfd0946', 'NO', '2024-09-16 20:14:14', 1),
(395, 'Deepak', 'deepakpraja@gmail.com', 'Male', '+91', '8978303795', '2001-05-18', '', 33, 36, '', '99669a5bb00fe6d6e71910d145535f8e', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '66f041e16a60928b05a7e228a89c3799', 'NO', '2024-09-16 20:15:23', 1),
(396, 'Mamatha munja', 'mamatha.mammu789@gmail.com', 'Female', '+91', '9632485280', '2002-11-07', '', 98, 40, '', '73c03a86ab8c37de91fd9b767a120357', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '07a96b1f61097ccb54be14d6a47439b0', 'NO', '2024-09-16 20:15:41', 1),
(397, 'Kalyani', 'kalyani.khallu678@gmail.com', 'Female', '+91', '6388524552', '2004-07-30', '', 77, 40, '', '0c9532e08a854591c044e4fe498296cd', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '43feaeeecd7b2fe2ae2e26d917b6477d', 'NO', '2024-09-16 20:17:07', 1),
(398, 'Gouziya', 'goiziya.gazala890@gmail.com', 'Female', '+91', '9632145687', '1999-11-18', '', 94, 40, '', 'f37e6aa8749919bffe3013d1da4dc440', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '872488f88d1b2db54d55bc8bba2fad1b', 'NO', '2024-09-16 20:19:45', 1),
(399, 'Harathi', 'harathi.haru799@gmail.com', 'Female', '+91', '9321486072', '1998-07-06', '', 77, 40, '', '22aa8158ab62d288dfd881283138397a', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '7ef605fc8dba5425d6965fbd4c8fbe1f', 'NO', '2024-09-16 20:23:30', 1),
(400, 'Yamini', 'yamini.yammu788@gmail.com', 'Female', '+91', '9312658049', '2000-07-14', '', 73, 40, '', 'f5f9db48aabb3862f371bfc802cc29b4', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '918317b57931b6b7a7d29490fe5ec9f9', 'NO', '2024-09-16 20:25:50', 1),
(401, 'Samanthasam', 'samanthasam743@gmail.com', 'Female', '+91', '6547832809', '2006-05-02', '', 9, 36, '', '981fcc7a9c6bb739e25c38111e3fc5b8', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'b4288d9c0ec0a1841b3b3728321e7088', 'NO', '2024-09-16 20:27:33', 1),
(402, 'Trisha', 'trisha.tri333@gmail.com', 'Female', '+91', '9368715008', '1998-06-08', '', 74, 40, '', '7c32953c965a36512d9d9be6b9a23db5', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'bac9162b47c56fc8a4d2a519803d51b3', 'NO', '2024-09-16 20:28:58', 1),
(403, 'Kumar kallu', 'kumarkumarthogata@gmail.com', 'Male', '+91', '9321478239', '1996-11-14', '', 209, 13, '', '2f1f4354b66a47a68a8bb9326eb587cb', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '9b04d152845ec0a378394003c96da594', 'NO', '2024-09-16 20:30:06', 1),
(404, 'Sameera', 'sameera.sammuchotu@gmail.comi', 'Female', '+91', '9856669841', '2003-06-10', '', 92, 40, '', 'd0827077bbeacdfe4c8b9941ddd1cbeb', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '9461cce28ebe3e76fb4b931c35a169b0', 'NO', '2024-09-16 21:21:42', 1),
(405, 'Rekha', 'rekha.renuooo@gmail.com', 'Female', '+91', '9512375522', '2004-07-05', '', 79, 40, '', 'c36e731acee7c705477d7de6bc9046ba', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'a67f096809415ca1c9f112d96d27689b', 'NO', '2024-09-16 21:22:47', 1),
(406, 'Jhimbhu', 'jhimbhu.haruu9@gmail.com', 'Male', '+91', '6324700965', '1999-06-25', '', 79, 40, '', '7b303725787123311a8d672e3d6133b7', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '288cc0ff022877bd3df94bc9360b9c5d', 'NO', '2024-09-16 21:23:51', 1),
(407, 'Madhusudhan', 'madhu.madhu8990@gmail.com', 'Male', '+91', '9635801455', '2002-08-05', '', 77, 40, '', '4cc1698e70c27f3adfb7f5d20eb0a106', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '2ab56412b1163ee131e1246da0955bd1', 'NO', '2024-09-16 22:02:15', 1),
(408, 'Imran', 'imran.imran789@gmail.com', 'Male', '+91', '9711112368', '2000-05-15', '', 91, 40, '', '590281e4fcdee0d8dc9213f3e20f0fb9', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'd96409bf894217686ba124d7356686c9', 'NO', '2024-09-16 22:03:40', 1),
(409, 'Seenu', 'seena.seenu9999@gmail.com', 'Male', '+91', '6365542478', '2001-08-20', '', 73, 40, '', '5e2bbf0aae4c3a911529512812341cad', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '192fc044e74dffea144f9ac5dc9f3395', 'NO', '2024-09-16 22:05:36', 1),
(410, 'Yamini', 'yamini.yammi8999@gmail.com', 'Female', '+91', '9115368439', '1998-06-17', '', 73, 40, '', '2f7b2dd91a4762eff99206f146406f1c', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '98f13708210194c475687be6106a3b84', 'NO', '2024-09-16 22:07:07', 1),
(411, 'Anjali', 'Anjali.anju6678@gmail.com', 'Female', '+91', '6355880426', '2007-06-05', '', 73, 40, '', '24058838946aafc1773bd8f8d7edadcf', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '0ff39bbbf981ac0151d340c9aa40e63e', 'NO', '2024-09-16 22:08:20', 1),
(412, 'Ganesh', 'ganeshroa@gmail.com', 'Male', '+91', '9391528042', '1999-06-14', '', 24, 36, '', 'ccc51f8b674a763555aa55fcc90f99ca', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, 'eb160de1de89d9058fcb0b968dbbbd68', 'NO', '2024-09-16 22:08:54', 1),
(413, 'Dheeraj', 'Dheeraj.dheerani68@gmail.com', 'Male', '+91', '9444222800', '2002-05-06', '', 265, 40, '', '892c7a2edbb0b4dbc40c22b840ddfb2d', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '8f85517967795eeef66c225f7883bdcb', 'NO', '2024-09-16 22:09:47', 1),
(414, 'Ganesh yadav', 'ganeshyadav@gmail.com', 'Male', '+91', '8688933406', '1998-06-05', '', 9, 36, '', '9c2c61572a129aefd01b7e7da88f44d1', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '3b8a614226a953a8cd9526fca6fe9ba5', 'NO', '2024-09-16 22:10:27', 1),
(415, 'Nimmu', 'nimmu.nimmu96@gmail.com', 'Female', '+91', '9312807779', '2005-06-05', '', 77, 40, '', 'a30522195a0d4e419150057734edc2c2', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'cb70ab375662576bd1ac5aaf16b3fca4', 'NO', '2024-09-16 22:11:51', 1),
(416, 'Hemachandrareddy', 'hemachendra@gmail.com', 'Male', '+91', '7416323140', '2000-06-01', '', 15, 36, '', '8da153a2d7bff7d0ee0db74bcd9c8b9e', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '18d8042386b79e2c279fd162df0205c8', 'NO', '2024-09-16 22:11:56', 1),
(417, 'Jagadish', 'jagadishram@gmail.com', 'Male', '+91', '9550830285', '2001-06-07', '', 18, 36, '', '1bb6cc443b26793251079d428650fa16', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '877a9ba7a98f75b90a9d49f53f15a858', 'NO', '2024-09-16 22:13:52', 1),
(418, 'Tripura alipete', 'tripura.555@gmail.com', 'Female', '+91', '6123400663', '1990-07-20', '', 87, 40, '', 'dae2cb07b041e9ab91f2631426691c03', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'f033ab37c30201f73f142449d037028d', 'NO', '2024-09-16 22:14:51', 1),
(419, 'Kalayan rao', 'kalayanrao@gmail.com', 'Male', '+91', '9515671798', '2001-09-16', '', 13, 36, '', '2cb59e8291c80bf2813d8e4d235e716f', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, 'd64a340bcb633f536d56e51874281454', 'NO', '2024-09-16 22:15:15', 1),
(420, 'Kiran goud', 'kirangoud@gmail.com', 'Male', '+91', '9550797019', '1995-03-22', '', 2, 36, '', 'ac3e0e9771bb0702c8590659d1df009f', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, 'c203d8a151612acf12457e4d67635a95', 'NO', '2024-09-16 22:16:51', 1),
(421, 'Emanuel', 'Emanuel.Emmu778@g.mail.com', 'Male', '+91', '9221133388', '1995-07-15', '', 92, 40, '', '7b12f4c8b8e6940dbe14e32ebf0f2bb0', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'd9d4f495e875a2e075a1a4a6e1b9770f', 'NO', '2024-09-16 22:16:54', 1),
(422, 'Sony soni', 'sonysony811@gmail.com', 'Male', '+91', '8774260225', '1982-09-16', '', 81, 40, '', '6c59958a52846b905ae1aff4347d6591', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'ec8956637a99787bd197eacd77acce5e', 'NO', '2024-09-16 22:18:11', 1),
(423, 'Kittu', 'kitturamu@gmail.com', 'Male', '+91', '9502568744', '2001-08-09', '', 16, 36, '', 'b1c9b32e5287d1f4c7715fcd4dd991ac', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, 'ab233b682ec355648e7891e66c54191b', 'NO', '2024-09-16 22:18:24', 1),
(424, 'Pallavi', 'pallavipallu6789.@gmail.com', 'Female', '+91', '9445666688', '1988-06-23', '', 78, 40, '', '1f53b8f1ae7c2d36a5ad779becc7484f', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '1ff1de774005f8da13f42943881c655f', 'NO', '2024-09-16 22:19:33', 1),
(425, 'Girish bharadwaj', 'Girish.Bharathwaj@gmail.com', 'Male', '+91', '6333000852', '2003-07-07', '', 77, 40, '', '945b95ce80c4d40d3580aca4bef5a165', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '288cc0ff022877bd3df94bc9360b9c5d', 'NO', '2024-09-16 22:22:02', 1),
(426, 'Manohar', 'manoharreddy@gmail.com', 'Male', '+91', '9133060070', '2000-07-14', '', 65, 36, '', '79c375261960bddc7f81960b21eaf059', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '0777d5c17d4066b82ab86dff8a46af6f', 'NO', '2024-09-16 22:22:07', 1),
(427, 'Vaibhav', 'vaibhav.vai999@gmail.com', 'Male', '+91', '9411133368', '1996-04-09', '', 73, 40, '', 'b99e93979099c89b17807162380239b7', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '0cb929eae7a499e50248a3a78f7acfc7', 'NO', '2024-09-16 22:23:17', 1),
(428, 'Mjpatel', 'mjpatel678@gmail.com', 'Male', '+91', '8463985003', '2001-06-13', '', 19, 36, '', 'a1f071e18c73ffde2429c059f8079dda', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, 'e56954b4f6347e897f954495eab16a88', 'NO', '2024-09-16 22:24:08', 1),
(429, 'Ramadevi', 'ramadevi.ram899@gmail.com', 'Female', '+91', '9114756380', '2007-07-04', '', 87, 40, '', '67cc92baca77a52a31a6219d0fb69295', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '20aee3a5f4643755a79ee5f6a73050ac', 'NO', '2024-09-16 22:24:53', 1),
(430, 'Venkatsai', 'venkatsai@gmail.com', 'Male', '+91', '6305840342', '2000-06-09', '', 66, 36, '', '577c2f2e616be988ae20e85cb4d3acc8', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '53c3bce66e43be4f209556518c2fcb54', 'NO', '2024-09-16 22:25:54', 1),
(431, 'Seetha raani', 'seetharaani.seetha778@gmail.com', 'Female', '+91', '9008863941', '2002-07-19', '', 91, 40, '', 'df283565b75b3b6c6c14e1a01aaacd84', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '9766527f2b5d3e95d4a733fcfb77bd7e', 'NO', '2024-09-16 22:26:03', 1),
(432, 'Dharahas', 'dharahasregula467@gmail.com', 'Male', '+91', '9618532343', '1996-06-06', '', 54, 36, '', '00e0ac5cc844c6736eab8f0139cca560', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '4e0928de075538c593fbdabb0c5ef2c3', 'NO', '2024-09-16 22:27:19', 1),
(433, 'Dheeraj demala', 'dheeraj.raj7889@gmail.com', 'Male', '+91', '9114809380', '1992-05-22', '', 80, 40, '', 'd368463c9490b3284f3dfd0ace3be283', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'd81f9c1be2e08964bf9f24b15f0e4900', 'NO', '2024-09-16 22:27:39', 1),
(434, 'Nageshreddy', 'nageshreddy78@gmail.com', 'Male', '+91', '8919354172', '1996-09-16', '', 65, 36, '', 'ecca56f416c12f7beca555a269d35c57', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '33e75ff09dd601bbe69f351039152189', 'NO', '2024-09-16 22:28:37', 1),
(435, 'Raj kumar', 'rajkumar.raj9900@gmail.com', 'Male', '+91', '9442380008', '1998-04-07', '', 80, 40, '', '4512d15b1ea6ba3894d88752e889be85', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '168908dd3227b8358eababa07fcaf091', 'NO', '2024-09-16 22:29:30', 1),
(436, 'Pranav', 'pranavkoushik@gmail.com', 'Male', '+91', '8688575720', '1994-09-16', '', 15, 36, '', '64114f952f3430e888368e61d2c73ee3', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '25ddc0f8c9d3e22e03d3076f98d83cb2', 'NO', '2024-09-16 22:30:00', 1),
(437, 'Himaja', 'himaja.hima90@gmail.com', 'Female', '+91', '9888000033', '2000-07-20', '', 77, 40, '', '47a6c0cfa7525fd990c30d8bc1411a23', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'fde9264cf376fffe2ee4ddf4a988880d', 'NO', '2024-09-16 22:31:22', 1),
(438, 'Kiran goud', 'kirangoud46@gmail.com', 'Male', '+91', '7013650842', '2002-09-16', '', 51, 36, '', '06407d5defbab54a0cf3fcb28a53421e', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, 'cd00692c3bfe59267d5ecfac5310286c', 'NO', '2024-09-16 22:31:28', 1),
(439, 'Hardhika yadav', 'hardikyadava.hari990@gmail.com', 'Female', '+91', '9388011226', '2004-06-08', '', 92, 40, '', '6db57288b8dbc5d11c97699973fa514d', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '3b5dca501ee1e6d8cd7b905f4e1bf723', 'NO', '2024-09-16 22:33:27', 1),
(440, 'Sanjay', 'sanjaykiran@gmail.com', 'Male', '+91', '7093853209', '1999-08-01', '', 46, 36, '', 'eea0c694a5dd55e27a1a15a896f9b506', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '68ce199ec2c5517597ce0a4d89620f55', 'NO', '2024-09-16 22:35:04', 1),
(441, 'Karishma', 'karishmakaushika90@gmail.com', 'Female', '+91', '9330041177', '2000-06-15', '', 87, 40, '', '12539a2dacd6bdcde279df8e5646fff4', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'c7e1249ffc03eb9ded908c236bd1996d', 'NO', '2024-09-16 22:35:17', 1),
(442, 'Satwikraja', 'satwikraja577@gmail.com', 'Male', '+91', '8688497958', '1997-06-13', '', 15, 36, '', '970e94c66d66c887edfee39740c852f8', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '04ecb1fa28506ccb6f72b12c0245ddbc', 'NO', '2024-09-16 22:36:32', 1),
(443, 'Revanthreddy', 'revanthreddy.revanth89@gmail.com', 'Male', '+91', '6333008569', '2000-07-28', '', 265, 40, '', 'c38f224bb5721d8c86489bee295983d6', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '437d7d1d97917cd627a34a6a0fb41136', 'NO', '2024-09-16 22:37:39', 1),
(444, 'Shashank melkothe', 'shashankmelkothe56@gmail.com', 'Male', '+91', '9666608717', '2000-09-16', '', 66, 36, '', 'ab916f2317ebbc871e89a10e997196bc', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, 'd6c651ddcd97183b2e40bc464231c962', 'NO', '2024-09-16 22:39:07', 1),
(445, 'Fakhrudhin', 'Fakhrudhin.Fakhru899@gmail.com', 'Male', '+91', '6778856994', '1996-05-15', '', 81, 40, '', '3db100cae51814d643b4e4a983f65426', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '20aee3a5f4643755a79ee5f6a73050ac', 'NO', '2024-09-16 22:40:11', 1),
(446, 'Shiridinath reddy', 'shiridinathreddy@gmail.com', 'Male', '+91', '9293401634', '2002-06-20', '', 66, 36, '', '9074b542a9af19ceaf444c0316fcab8d', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, 'c75b6f114c23a4d7ea11331e7c00e73c', 'NO', '2024-09-16 22:40:52', 1),
(447, 'Sravan kumar', 'sravankumar678@gmail.com', 'Male', '+91', '9390632223', '2000-06-02', '', 58, 36, '', 'c48e368b4345db81fe065590fe85d8b7', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '58d4d1e7b1e97b258c9ed0b37e02d087', 'NO', '2024-09-16 22:42:37', 1),
(448, 'Uday duvvala', 'duvvalauday67@gmail.com', 'Male', '+91', '9390999931', '2003-09-16', '', 22, 36, '', 'e499286d4134b338fb4a6d92c59c2cd8', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, 'c8ffe9a587b126f152ed3d89a146b445', 'NO', '2024-09-16 22:44:02', 1),
(449, 'Lavanya ellu', 'lavanya.lavvu389@gmail.com', 'Female', '+91', '9966481176', '1998-05-14', '', 92, 40, '', '2b78163a2441ac3fc1d44676511a1974', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '16c222aa19898e5058938167c8ab6c57', 'NO', '2024-09-16 22:44:54', 1),
(450, 'Vamshi', 'vamshinayak@gmail.com', 'Male', '+91', '9676209325', '2003-06-15', '', 13, 36, '', '720aa1d7820dc246bfaf4497fd1b07d8', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '37693cfc748049e45d87b8c7d8b9aacd', 'NO', '2024-09-16 22:45:27', 1),
(451, 'Malini', 'poojarimalini.789@gmail.com', 'Female', '+91', '6574790835', '1996-07-18', '', 91, 40, '', '3a8ae5ccf27a519aac1746504a190363', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'c5ab0bc60ac7929182aadd08703f1ec6', 'NO', '2024-09-16 22:46:34', 1),
(452, 'Vinay rao', 'vinayrao67@gmail.com', 'Male', '+91', '6309606585', '2000-06-01', '', 12, 36, '', 'd639ec4446ff6259caa7b2bc1c3076b9', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '8f7d807e1f53eff5f9efbe5cb81090fb', 'NO', '2024-09-16 22:47:15', 1),
(453, 'Gurram jayakrishna', 'jayakrishnagurram.btech@gmail.com', 'Male', '+91', '8884769056', '1992-07-25', '', 80, 40, '', '8fb1f5f76437e943d029a34f2dafd44c', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '32b30a250abd6331e03a2a1f16466346', 'NO', '2024-09-16 22:48:20', 1),
(454, 'Vivek prodhuturi', 'vivekprodhuturi77@gmail.com', 'Male', '+91', '9573487234', '1998-06-05', '', 21, 36, '', 'ba9eafbde295ed012f4ca2ac56809964', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '443cb001c138b2561a0d90720d6ce111', 'NO', '2024-09-16 22:48:46', 1),
(455, 'DHIANSHI', 'Dhayanshi.Dia678@gmail.com', 'Female', '+91', '8523690446', '2004-07-23', '', 79, 40, '', 'eaff5f5d1fc192d534e5866cb572f1a1', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'bd4c9ab730f5513206b999ec0d90d1fb', 'NO', '2024-09-16 22:50:21', 1),
(456, 'Rajeswari', 'guddarajeswari1994@gmail.com', 'Female', '+91', '9177866608', '2001-04-13', '', 73, 40, '', 'e395bbda1084158431f474ee5a70e9e4', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '81e74d678581a3bb7a720b019f4f1a93', 'NO', '2024-09-16 22:51:38', 1),
(457, 'Chandrashekar', 'chandrashekar@gmail.com', 'Male', '+91', '9346693536', '2000-07-05', '', 35, 36, '', '0fb9ee5097d36ee0d4b52673d0ed0bcc', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '7d04bbbe5494ae9d2f5a76aa1c00fa2f', 'NO', '2024-09-16 22:51:49', 1),
(458, 'Ramanjiram', 'ramanjiram888@gmail.com', 'Male', '+91', '9338842580', '1983-06-24', '', 87, 40, '', '08640a3c7cde6e34efabb2fce10b690c', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, '47d1e990583c9c67424d369f3414728e', 'NO', '2024-09-16 22:52:59', 1),
(459, 'Tarak', 'taraksai455@gmail.com', 'Male', '+91', '9652811000', '1997-08-03', '', 16, 36, '', '6143faff50961334f87d34c8777ee1d3', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, 'eed5af6add95a9a6f1252739b1ad8c24', 'NO', '2024-09-16 22:53:21', 1),
(460, 'Sreedhar reddy', 'sreedhar.sreedhar678@gmail.com', 'Male', '+91', '9885484979', '2004-08-19', '', 81, 40, '', '2477aa48b2569e5227b9bb43804355dc', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'f9a40a4780f5e1306c46f1c8daecee3b', 'NO', '2024-09-17 13:05:49', 1),
(461, 'Syed sahail', 'syedsahail.sahil77@gmail.com', 'Male', '+91', '7013773769', '2006-07-12', '', 77, 40, '', 'b5b723c9aa819b82230c2b21562ffa7c', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'cdc0d6e63aa8e41c89689f54970bb35f', 'NO', '2024-09-17 13:10:26', 1),
(462, 'Srinivasreddy Battula', 'sreenivas.seenu23@gmail.com', 'Male', '+91', '9394734777', '2002-09-14', '', 76, 40, '', '3662937edfbce92341c67c59d3151c76', 'ANDROID', 'fLdmbt5ARQyIlXCznNo3l7:APA91bEVn4iza9ts9I96uctvvGn84X9vTq7wOIS5FYxOZ8Ny6cjh-kMzT8UIySv6PS67Cmlcva7Ev5C7hEUvJl3gb1ZwotFDm2rZTHKU1ecv_-7TINwlvkzz7f09qEgGD2jqNb7CsOcv', 1, 'd09bf41544a3365a46c9077ebb5e35c3', 'NO', '2024-09-17 13:14:46', 1),
(463, 'Gaddam Aanjaiah', 'aanjaiahgaddam6007@gmail.com', 'Male', '+91', '8919054565', '1990-09-17', '', 48, 36, '', '532a25582d6eac9cd81376ca580eb053', 'ANDROID', 'c2rSdHXDTsKvhmkWD-D8yB:APA91bEP-a5SmDGuVRVIHhUS13sA7ZEfSax-cbNeHSRkdAw9oWaAm8ytANR8D09xxxek_DEOnWsHBxwc8oCmxjfGX-7TTYCHTeh1QG3cI8YgWGIxtDwle-3VyWsXqrzXJM8IRPgJQhuR', 1, '44f683a84163b3523afe57c2e008bc8c', 'NO', '2024-09-17 20:08:51', 1),
(464, 'Anji', 'aanjaiahgaddam600@gmail.com', 'Female', '+91', '9440924865', '1998-07-13', '', 48, 36, '', '3b6f14f4970524594a0975ca7d818278', 'ANDROID', 'c2rSdHXDTsKvhmkWD-D8yB:APA91bEP-a5SmDGuVRVIHhUS13sA7ZEfSax-cbNeHSRkdAw9oWaAm8ytANR8D09xxxek_DEOnWsHBxwc8oCmxjfGX-7TTYCHTeh1QG3cI8YgWGIxtDwle-3VyWsXqrzXJM8IRPgJQhuR', 1, '185c29dc24325934ee377cfda20e414c', 'NO', '2024-09-17 20:13:46', 1),
(465, 'CHITYALA MANOJ KUMAR', 'manojkumarchityala@gmail.com', 'Male', '+91', '9866509821', '1998-11-22', '', 21, 36, '', '4654d7374758728b9d8b2c74a10dee55b38', 'ANDROID', 'cCM15L0gS9qIk4zvTcZMS5:APA91bExrVlwxTD7MDDcbXVpiva8TulUYopKANycvYIRByManbTM7ulcGEwh2ibp3zWYRFT_-1laFKk1z9w-GnEvYSTx4YFsYkX4B6tW3BbpWM3EFgZaAwcjS2DRJgqJJxnBONAv-lH-', 1, 'e4a6222cdb5b34375400904f03d8e6a5', 'NO', '2024-09-17 20:59:19', 1),
(466, 'Venu V', 'abcd@gmail.com', 'Male', '+91', '9908576738', '1990-01-01', '', 27, 36, '', 'bb879469e30d86827a962eccb1d89dff', 'IOS', 'fCf5eXHL30UUnYghbjOlu6:APA91bFlyEycsN8X5k23XK0a3kCyIuc2vw02V24cCS3aDpj6FRsn_w7F7qxEN--C8B3JuWAokP2_cY6YRSEji_IYe73JbBXxs33ey0XhWXvwhZrtUDXsaJqTTra8t12eIo3qePTJKYlE', 1, '335f5352088d7d9bf74191e006d8e24c', 'NO', '2024-09-18 07:59:13', 1),
(467, 'Vamshi krishna Nampelly', 'vamshinampelly@gmail.com', 'Male', '+91', '6300915848', '2001-03-07', '', 22, 36, '', '358b3d7bb673c4fd27ad0f44dd0a5c60', 'ANDROID', 'empty', 1, '4c27cea8526af8cfee3be5e183ac9605', 'NO', '2024-09-18 10:57:24', 1),
(468, 'Samskruthi', 'samskruthi123@gmail.com', 'Female', '+91', '8309696849', '1999-04-27', '', 21, 36, '', 'c426d0cc2bb3456a8dce8c31f9436b55', 'ANDROID', 'cY5BWW-9TfmUUJ233Dft1r:APA91bFKKLyZ0mPUzui5mCNb1dtPqRW1Q1iHpf-y2PoQSu4ihQ8LDi-AhWzns7234c2a2UteVq6QwEtQlNew_jTG1LnPDPVG28h-N0KD-ZNz_lkOkI6WcGpsL4wSc6el8WbO-p2J51qu', 1, 'be83ab3ecd0db773eb2dc1b0a17836a1', 'NO', '2024-09-18 12:14:00', 1),
(469, 'Gaddam charan', 'reddycharan903@gmail.com', 'Male', '+91', '9390335943', '2003-09-11', '', 21, 36, '', 'c09cf6892b8cc4e26092dddf0d83fbb8', 'ANDROID', 'dVZjeE3kRlK1f4_1k5gg_o:APA91bFNdkaeNoGsXVYB2NXE4vdJPgN3uvrV5k4_8IhBf1wuzAdqIer1vXBK0GrZHqItri2OA_HNLRGozSTcil3ED_kKQpVJeBp1pWxFtY9G7cY3DiAwsSBt9MxN0Ap5ZphDQdRejW_V', 1, 'b56a18e0eacdf51aa2a5306b0f533204', 'NO', '2024-09-18 13:51:03', 1),
(470, 'Rajesh', 'rajesh@gmail.com', 'Male', '+91', '9398203663', '1997-10-25', '', 48, 36, '', 'd104cabe9429931e23bf0d660c5a0eac', 'ANDROID', 'fH4dWoAVRS2CHeohNYlmfH:APA91bFmO2utdxndi3yDqsSHSZ0g-v5BpxKDlhveCLHjkMywmelIT89Et86VWvYp1AKI474yf1rGtjhUguYVjiZHj002zFolPdJprl6IgkvuAUVG3BrGscN13HNipTJyNBr0zNp-lRm1', 1, '5f0f5e5f33945135b874349cfbed4fb9', 'NO', '2024-09-18 15:11:54', 1),
(471, 'Nikitha', 'nikitha.s@versatileitsol.com', 'Female', '+91', '9515042573', '2002-08-27', '', 66, 36, '', '4718da44f068f62e493ff4a870ff811c076', 'IOS', 'cG9J_6RhR08KjGnwBkqUx1:APA91bF8tK68tigqlG_F14rlaGpLWOxpjChJPnLAtBU3C5BHI13COffoUkjgNezYSd_Pa87E8Sl6pVKGDIm9ONVU5KLKM3DAGjJ_oXkwnIKOXaGrZawnN4MvWTS1YwdOnkzb7hIjdNAc', 1, '25b2822c2f5a3230abfadd476e8b04c9', 'NO', '2024-09-18 15:58:45', 1),
(472, 'Bhavani', 'bhavanisreerama@gmail.com', 'Female', '+91', '7995024863', '2000-07-06', '', 66, 36, '', 'bf4a7f223a8df085a0234fc322787814', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '96ea64f3a1aa2fd00c72faacf0cb8ac9', 'NO', '2024-09-18 18:54:04', 1),
(473, 'Lakshman', 'lakshmanram@gmail.com', 'Male', '+91', '8521473690', '2001-05-02', '', 13, 36, '', '446025a8dee76bc93305b4d234576b22', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, 'b73dfe25b4b8714c029b37a6ad3006fa', 'NO', '2024-09-18 18:56:51', 1),
(474, 'Sri bhargavi', 'sribhargavi2344@gmail.com', 'Female', '+91', '9632587410', '2001-09-18', '', 66, 36, '', '9d814a3e233fb490099e721321597180', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, '43fa7f58b7eac7ac872209342e62e8f1', 'NO', '2024-09-18 18:58:58', 1),
(475, 'Srividhya', 'srividya23@gmail.com', 'Female', '+91', '7528413901', '1998-07-16', '', 66, 36, '', '371d5bdd083fd5ca6faea7ae0ad085b3', 'ANDROID', 'ebE4fkxJRuOPwQ-psO39vL:APA91bF3f3kO0M61-1g23N7TWF-Z5g-oN9XBwqfgec0677p72GkyBGnBx416KItG5ZYIxqO9UPGI-sepI6KPoM3rhnc_qQxI7ZB6APK0CmhsmNz18pwVazmIFT3RcAZQDcCn39BiF3dy', 1, 'c24cd76e1ce41366a4bbe8a49b02a028', 'NO', '2024-09-18 19:00:04', 1),
(476, 'Vinay kumar', 'vinaykumar.vinay5556@gmail.com', 'Male', '+91', '9108412828', '1956-10-20', '', 76, 40, '', '0476aabad93f01ab94bb7e7ead219eca', 'ANDROID', 'cOXsge9ySuSFA1Lmyr0U0L:APA91bFNX9IQMvN9qpJLVnMlKpHmevIPC1OjIqFYvfh9hr6vEBIsILloDkDA8pN0ASMIgLxzFeuhAl4Gveycp4UIGmXA5FmTi3tVwIvGkpSlMXCzRbGGQgz1lIiME7vKCxufzVeXlSib', 1, 'd707329bece455a462b58ce00d1194c9', 'NO', '2024-09-19 11:51:28', 1),
(477, 'Gowthami', 'gowthami@gmail.com', 'Female', '+91', '9542997397', '1953-09-19', '', 92, 40, '', '477589f884cbfa13d0d3edaea7f05947935', 'ANDROID', 'c0RX9xLZRXi92E9xG9CFh5:APA91bFPUUxkzBFXvJu4-8hKIDyYO5qP9dQcuHpkreqhBpWJ2cu6UvfD_anIL3jEQJLDpjnFySoR9bjdOt0shF6W6R8Z95AI3XsSWsiN2BB28T-Ecof_rndlL34p2SlmMRJnOAAPNf03', 1, 'dc82d632c9fcecb0778afbc7924494a6', 'NO', '2024-09-19 12:33:29', 1),
(478, 'Krishnaveni B', 'bkrishneveni560@gmail.com', 'Female', '+91', '8790207443', '1992-09-19', '', 21, 36, '', '15032600bf4350e55982cca2ba33c462', 'ANDROID', 'eLW4Kq5WR5-lnV1KVUMBPR:APA91bFtsNF9IXuedavswKLUzm0-WSW3W3PUGSL2L2mBNiLEoysQE_bacVOagn09RikiqW3yFOYM7-VeGXOtlbMD0-mMXjCWHzOCZ4gSTZo2u6-aI7CFsmbY4_173KK_TnOJTNSdnUK7', 1, '0fcbc61acd0479dc77e3cccc0f5ffca7', 'NO', '2024-09-19 15:45:42', 1),
(479, 'srinivas phani kumar', 'srinivasphanikumar.r@gmail.comi', 'Male', '+91', '7093622466', '1983-11-07', '', 21, 36, '', 'b9abb9a92b4ce54b0f2acbcdfbd84125', 'ANDROID', 'cL_aZKbvQR-R2XrSaubz2E:APA91bF8MZmQQQzqU6OgQz-Usu8L7KF8IVypznO8CIpq15wA0n_ACD7CK046a_l1C3h71jxKbjdhSkxXW-47WqVE8smbWW1P30VfrRvXE2qprXP9-uw_teAKVqc2yVV0qqcthzzOSx8-', 1, '11b9842e0a271ff252c1903e7132cd68', 'NO', '2024-09-19 16:59:07', 1),
(480, 'Pavan', 'pavan@gmail.com', 'Male', '+91', '9704971763', '1954-08-27', '', 84, 40, '', '480cb75e8fd2d824adb2a3562ba4d0e641d', 'ANDROID', 'c0RX9xLZRXi92E9xG9CFh5:APA91bFPUUxkzBFXvJu4-8hKIDyYO5qP9dQcuHpkreqhBpWJ2cu6UvfD_anIL3jEQJLDpjnFySoR9bjdOt0shF6W6R8Z95AI3XsSWsiN2BB28T-Ecof_rndlL34p2SlmMRJnOAAPNf03', 1, '4e4b5fbbbb602b6d35bea8460aa8f8e5', 'NO', '2024-09-19 17:47:52', 1),
(481, 'Anji', 'anji@gmail.com', 'Male', '+91', '8688698815', '1989-08-11', '', 92, 40, '', '496d28a3d4a4bddcd584ded2e05c2269', 'ANDROID', 'c0RX9xLZRXi92E9xG9CFh5:APA91bFPUUxkzBFXvJu4-8hKIDyYO5qP9dQcuHpkreqhBpWJ2cu6UvfD_anIL3jEQJLDpjnFySoR9bjdOt0shF6W6R8Z95AI3XsSWsiN2BB28T-Ecof_rndlL34p2SlmMRJnOAAPNf03', 1, 'c9f0f895fb98ab9159f51fd0297e236d', 'NO', '2024-09-19 18:28:49', 1),
(482, 'Kitti', 'kutti@gmail.com', 'Male', '+91', '6281891160', '1996-10-10', '', 91, 40, '', '5f29f70b1ef1f7171a0f163d02f9c99b', 'ANDROID', 'c0RX9xLZRXi92E9xG9CFh5:APA91bFPUUxkzBFXvJu4-8hKIDyYO5qP9dQcuHpkreqhBpWJ2cu6UvfD_anIL3jEQJLDpjnFySoR9bjdOt0shF6W6R8Z95AI3XsSWsiN2BB28T-Ecof_rndlL34p2SlmMRJnOAAPNf03', 1, '96b9bff013acedfb1d140579e2fbeb63', 'NO', '2024-09-19 18:37:58', 1),
(483, 'Dasri gowthami', 'dasarigowthami@gmail.com', 'Female', '+91', '7569809865', '2000-09-13', '', 240, 18, '', '395d7db9a48e8f02f9a8a7a8328e3d14', 'ANDROID', 'c0RX9xLZRXi92E9xG9CFh5:APA91bFPUUxkzBFXvJu4-8hKIDyYO5qP9dQcuHpkreqhBpWJ2cu6UvfD_anIL3jEQJLDpjnFySoR9bjdOt0shF6W6R8Z95AI3XsSWsiN2BB28T-Ecof_rndlL34p2SlmMRJnOAAPNf03', 1, '07e1cd7dca89a1678042477183b7ac3f', 'NO', '2024-09-19 18:52:13', 1),
(484, 'Anitha', 'anithamma@gmail.com', 'Female', '+91', '9959395291', '1964-09-19', '', 81, 40, '', '632ff89343ed8b701980faa9f3a15bb7', 'ANDROID', 'c0RX9xLZRXi92E9xG9CFh5:APA91bFPUUxkzBFXvJu4-8hKIDyYO5qP9dQcuHpkreqhBpWJ2cu6UvfD_anIL3jEQJLDpjnFySoR9bjdOt0shF6W6R8Z95AI3XsSWsiN2BB28T-Ecof_rndlL34p2SlmMRJnOAAPNf03', 1, '248e844336797ec98478f85e7626de4a', 'NO', '2024-09-19 19:22:16', 1),
(485, 'Priya', 'priya@gmail.com', 'Female', '+91', '9502367419', '1961-08-16', '', 88, 40, '', '2ac318067a2afef1bc585a3201f91708', 'ANDROID', 'c0RX9xLZRXi92E9xG9CFh5:APA91bFPUUxkzBFXvJu4-8hKIDyYO5qP9dQcuHpkreqhBpWJ2cu6UvfD_anIL3jEQJLDpjnFySoR9bjdOt0shF6W6R8Z95AI3XsSWsiN2BB28T-Ecof_rndlL34p2SlmMRJnOAAPNf03', 1, '58ae749f25eded36f486bc85feb3f0ab', 'NO', '2024-09-19 19:43:28', 1),
(486, 'Sadguna Kalvala', 'Kalvalasadguna@gmail.com', 'Female', '+91', '8639697295', '2001-12-21', '', 66, 36, '', '486cc347552b1f23b0290748ec38ce8c5fd', 'ANDROID', 'eeoC2rMaTRuoKTEe_Tb2kV:APA91bG1eGgF6zcBkWu0MnOfdlR0CI3ZrnLzCyoBNSxddDWNMMqsCw-wuzH8O55MueOJuIE151S-4Rtiv823dywhHtKga8psh9a7TqGxkwQj6w-CwKVpU4jB20imDWRriK0H17JuRdUq', 1, 'b4a528955b84f584974e92d025a75d1f', 'NO', '2024-09-19 20:27:14', 1),
(487, 'Prizy', 'prizy@gmail.com', 'Female', '+91', '9391340146', '2006-06-06', '', 73, 40, '', 'e13889feaad6859b314724aa5a693c6c', 'ANDROID', 'c0RX9xLZRXi92E9xG9CFh5:APA91bFPUUxkzBFXvJu4-8hKIDyYO5qP9dQcuHpkreqhBpWJ2cu6UvfD_anIL3jEQJLDpjnFySoR9bjdOt0shF6W6R8Z95AI3XsSWsiN2BB28T-Ecof_rndlL34p2SlmMRJnOAAPNf03', 1, '5c572eca050594c7bc3c36e7e8ab9550', 'NO', '2024-09-19 21:06:44', 1),
(488, 'Murali', 'murali.j@gmail.com', 'Male', '+91', '9494031082', '1991-09-15', '', 76, 40, '', '7d3d4cf01b4987e85669fecf7f7dad31', 'ANDROID', 'c0RX9xLZRXi92E9xG9CFh5:APA91bFPUUxkzBFXvJu4-8hKIDyYO5qP9dQcuHpkreqhBpWJ2cu6UvfD_anIL3jEQJLDpjnFySoR9bjdOt0shF6W6R8Z95AI3XsSWsiN2BB28T-Ecof_rndlL34p2SlmMRJnOAAPNf03', 1, '01882513d5fa7c329e940dda99b12147', 'NO', '2024-09-20 10:05:01', 1),
(489, 'Harikrishna', 'hariraj@gmail.com', 'Male', '+91', '9949291240', '2002-08-31', '', 1, 36, '', '3e5bb6f9ecb909628683961cfb6d787e', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, 'e0cf1f47118daebc5b16269099ad7347', 'NO', '2024-09-20 14:08:26', 1),
(490, 'Chandrashekar', 'chansru6262@gmail.com', 'Male', '+91', '9701257272', '1998-04-06', '', 240, 18, '', '07b54e4c3ae37db9921e25698253090e', 'IOS', 'c_MFYeyOuEnvv-6x6l3Aro:APA91bFAUbt0vIpP3QxDN8waJwdy6pXfFGQk8gW2oOGek1OMB31RCaqbJVado8Zv004udpObkDAKhH1_50ksF1yV3oGc_vojhA-RLLaoVs4yTBwb-copeemoccCO13V_Bgox-DfYRz9C', 1, 'b6a1085a27ab7bff7550f8a3bd017df8', 'NO', '2024-09-23 11:51:35', 1),
(491, 'Chiranjeevi', 'chiruram.2233@gmail.com', 'Male', '+91', '8884766334', '1995-11-19', '', 240, 18, '', '4915f887edd5a3c6631ebf607e44fbaeaef', 'IOS', 'c_MFYeyOuEnvv-6x6l3Aro:APA91bFAUbt0vIpP3QxDN8waJwdy6pXfFGQk8gW2oOGek1OMB31RCaqbJVado8Zv004udpObkDAKhH1_50ksF1yV3oGc_vojhA-RLLaoVs4yTBwb-copeemoccCO13V_Bgox-DfYRz9C', 1, 'b337e84de8752b27eda3a12363109e80', 'NO', '2024-09-23 11:59:18', 1),
(492, 'Ramubabu', 'ramubabu.5544@gmail.com', 'Male', '+91', '9108042373', '1996-12-20', '', 81, 40, '', '20ed15ee1ba021e9d24b630a35c57200', 'IOS', 'c_MFYeyOuEnvv-6x6l3Aro:APA91bFAUbt0vIpP3QxDN8waJwdy6pXfFGQk8gW2oOGek1OMB31RCaqbJVado8Zv004udpObkDAKhH1_50ksF1yV3oGc_vojhA-RLLaoVs4yTBwb-copeemoccCO13V_Bgox-DfYRz9C', 1, '217eedd1ba8c592db97d0dbe54c7adfc', 'NO', '2024-09-23 12:05:50', 1),
(493, 'Lakshmi', 'lakshmibalu55@gmail.com', 'Female', '+91', '7815899587', '1977-08-23', '', 81, 40, '', '1aab54eff28780242fb9ef0028c646c6', 'IOS', 'c_MFYeyOuEnvv-6x6l3Aro:APA91bFAUbt0vIpP3QxDN8waJwdy6pXfFGQk8gW2oOGek1OMB31RCaqbJVado8Zv004udpObkDAKhH1_50ksF1yV3oGc_vojhA-RLLaoVs4yTBwb-copeemoccCO13V_Bgox-DfYRz9C', 1, 'a684eceee76fc522773286a895bc8436', 'NO', '2024-09-23 13:25:30', 1),
(494, 'Amaranth', 'Amarantony1977@gmail.com', 'Male', '+91', '9441469865', '1981-05-14', '', 81, 40, '', '4918e95af46de2f72915ebf4d44d72e1', 'IOS', 'c_MFYeyOuEnvv-6x6l3Aro:APA91bFAUbt0vIpP3QxDN8waJwdy6pXfFGQk8gW2oOGek1OMB31RCaqbJVado8Zv004udpObkDAKhH1_50ksF1yV3oGc_vojhA-RLLaoVs4yTBwb-copeemoccCO13V_Bgox-DfYRz9C', 1, '20f07591c6fcb220ffe637cda29bb3f6', 'NO', '2024-09-23 13:30:03', 1),
(495, 'Shamala', 'sham69789@gmail.com', 'Female', '+91', '9964456869', '1996-06-19', '', 81, 40, '', '1051f7312602462c18abbdc8a70bb4f6', 'IOS', 'c_MFYeyOuEnvv-6x6l3Aro:APA91bFAUbt0vIpP3QxDN8waJwdy6pXfFGQk8gW2oOGek1OMB31RCaqbJVado8Zv004udpObkDAKhH1_50ksF1yV3oGc_vojhA-RLLaoVs4yTBwb-copeemoccCO13V_Bgox-DfYRz9C', 1, '1543843a4723ed2ab08e18053ae6dc5b', 'NO', '2024-09-23 14:24:47', 1),
(496, 'Raviraj', 'raviraj@gmail.com', 'Male', '+91', '8500294020', '2002-08-24', '', 16, 36, '', '2faaf58b473eac6924d1aaa13232234f', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, 'c16a5320fa475530d9583c34fd356ef5', 'NO', '2024-09-25 14:54:44', 1),
(497, 'Mallikarjuna', 'malli80953.@gmail.com', 'Male', '+91', '8095889481', '1992-10-17', '', 250, 18, '', '4707aaab28f177d86d7411d9f2698382', 'IOS', 'c_MFYeyOuEnvv-6x6l3Aro:APA91bFAUbt0vIpP3QxDN8waJwdy6pXfFGQk8gW2oOGek1OMB31RCaqbJVado8Zv004udpObkDAKhH1_50ksF1yV3oGc_vojhA-RLLaoVs4yTBwb-copeemoccCO13V_Bgox-DfYRz9C', 1, '0d0fd7c6e093f7b804fa0150b875b868', 'NO', '2024-09-25 16:33:04', 1),
(498, 'Harshasolanki', 'Solankichinnu99@gmail.com', 'Male', '+91', '9347545639', '2000-11-17', '', 80, 40, '', 'e562914e3d7338226c8b6b8cf9434edc', 'IOS', 'c_MFYeyOuEnvv-6x6l3Aro:APA91bFAUbt0vIpP3QxDN8waJwdy6pXfFGQk8gW2oOGek1OMB31RCaqbJVado8Zv004udpObkDAKhH1_50ksF1yV3oGc_vojhA-RLLaoVs4yTBwb-copeemoccCO13V_Bgox-DfYRz9C', 1, '3493894fa4ea036cfc6433c3e2ee63b0', 'NO', '2024-09-25 16:36:18', 1),
(499, 'Maruthi', 'maruthishana67@gmail.com', 'Male', '+91', '7259563956', '1998-03-14', '', 250, 18, '', '24126069ea5f4d4e88d8f329bfbad5c0', 'IOS', 'c_MFYeyOuEnvv-6x6l3Aro:APA91bFAUbt0vIpP3QxDN8waJwdy6pXfFGQk8gW2oOGek1OMB31RCaqbJVado8Zv004udpObkDAKhH1_50ksF1yV3oGc_vojhA-RLLaoVs4yTBwb-copeemoccCO13V_Bgox-DfYRz9C', 1, 'ba3866600c3540f67c1e9575e213be0a', 'NO', '2024-09-25 16:43:34', 1),
(500, 'Chandanasuri', 'chandanasuri789@gmail.com', 'Male', '+91', '7892720929', '2000-06-01', '', 81, 40, '', '29eaaccab7d5e0e559806481fdff0b91', 'IOS', 'c_MFYeyOuEnvv-6x6l3Aro:APA91bFAUbt0vIpP3QxDN8waJwdy6pXfFGQk8gW2oOGek1OMB31RCaqbJVado8Zv004udpObkDAKhH1_50ksF1yV3oGc_vojhA-RLLaoVs4yTBwb-copeemoccCO13V_Bgox-DfYRz9C', 1, '13f9896df61279c928f19721878fac41', 'NO', '2024-09-25 16:47:35', 1),
(501, 'Manu', 'manaswini.manu66@gmail.com', 'Female', '+91', '7207567003', '2004-07-16', '', 92, 40, '', 'c5e0cb410dd19ae75b8feeea726ef079', 'ANDROID', 'cOXsge9ySuSFA1Lmyr0U0L:APA91bFNX9IQMvN9qpJLVnMlKpHmevIPC1OjIqFYvfh9hr6vEBIsILloDkDA8pN0ASMIgLxzFeuhAl4Gveycp4UIGmXA5FmTi3tVwIvGkpSlMXCzRbGGQgz1lIiME7vKCxufzVeXlSib', 1, 'd240e3d38a8882ecad8633c8f9c78c9b', 'NO', '2024-09-25 17:09:44', 1),
(502, 'Girish bharadwaj', 'girishbharadwaj3@gmail.com', 'Male', '+91', '9966991071', '2003-06-18', '', 92, 40, '', 'fb8a1e9d7df281d97bd7ecc6d65ea4fa', 'ANDROID', 'empty', 1, '8f14e45fceea167a5a36dedd4bea2543', 'NO', '2024-09-25 17:20:48', 1),
(503, 'Kameshwari', 'kamu@gmail.com', 'Female', '+91', '9912933234', '2000-12-31', '', 73, 40, '', 'df88e11ec6ed8fca6a5d816aa56093a9', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, '8613985ec49eb8f757ae6439e879bb2a', 'NO', '2024-09-25 18:08:14', 1),
(504, 'Babu', 'ibex98281@mailnuo.com', 'Male', '+91', '9949206641', '2004-09-21', '', 81, 40, '', '231d281376acf8712409750a38776b52', 'ANDROID', 'd-lvmNaWQROb39zHF4_WlG:APA91bEbgFnyj6mVl7VsX690kaALJi7voKrEYU-ilV__xPmhdjqGSINwGNkGcBOYW6V9QG87tO7rU2TZDjoNOsDWzh8x48_YNmgWfjbwgOE-Z2wrdCTvAkeyvf1yVw_uMYNpI1n0oiOY', 1, '61b4a64be663682e8cb037d9719ad8cd', 'NO', '2024-09-25 18:27:09', 1),
(505, 'Raju', 'rajuravi@gmail.com', 'Male', '+91', '9959417844', '2002-05-31', '', 76, 40, '', '30d3a8a75d08f38197019ea8478b8cba', 'ANDROID', 'f26YFwZVRjuTXKwogjgkbu:APA91bHYqBbMnjaiN0-7vsE98wyqvCprSzvZQsrRJLgNGDf3XVEmV2yyCAcK9xq_CjGAdNBVBcWEU19yyhEtwqaSWRFKv9ClK6SKJDyay-q81RKt53BNwgiuVlgWHAtNny22Tf4arD-n', 1, '6e7b33fdea3adc80ebd648fffb665bb8', 'NO', '2024-09-25 18:27:26', 1),
(506, 'Aness', 'xiiv4@rustyload.com', 'Male', '+91', '7386531500', '2000-09-13', '', 253, 18, '', 'd03381ad77158a372f2c7b8bf0b2a022', 'ANDROID', 'd-lvmNaWQROb39zHF4_WlG:APA91bEbgFnyj6mVl7VsX690kaALJi7voKrEYU-ilV__xPmhdjqGSINwGNkGcBOYW6V9QG87tO7rU2TZDjoNOsDWzh8x48_YNmgWfjbwgOE-Z2wrdCTvAkeyvf1yVw_uMYNpI1n0oiOY', 1, '19ca14e7ea6328a42e0eb13d585e4c22', 'NO', '2024-09-25 18:31:55', 1),
(507, 'Alli', 'Alli4@rustyload.com', 'Male', '+91', '8143156050', '2000-10-28', '', 100, 40, '', 'e4ecf4d6a55bc399f17ce21c55ec3e32', 'ANDROID', 'd-lvmNaWQROb39zHF4_WlG:APA91bEbgFnyj6mVl7VsX690kaALJi7voKrEYU-ilV__xPmhdjqGSINwGNkGcBOYW6V9QG87tO7rU2TZDjoNOsDWzh8x48_YNmgWfjbwgOE-Z2wrdCTvAkeyvf1yVw_uMYNpI1n0oiOY', 1, '35f4a8d465e6e1edc05f3d8ab658c551', 'NO', '2024-09-25 18:35:44', 1),
(508, 'Kittu', 'kittukrishna55@gmail.com', 'Male', '+91', '7207217013', '1999-09-25', '', 57, 36, '', 'dcf5c3d7289ec8426f21ef58dedc8c2c', 'ANDROID', 'd-lvmNaWQROb39zHF4_WlG:APA91bEbgFnyj6mVl7VsX690kaALJi7voKrEYU-ilV__xPmhdjqGSINwGNkGcBOYW6V9QG87tO7rU2TZDjoNOsDWzh8x48_YNmgWfjbwgOE-Z2wrdCTvAkeyvf1yVw_uMYNpI1n0oiOY', 1, 'ca46c1b9512a7a8315fa3c5a946e8265', 'NO', '2024-09-25 18:38:48', 1),
(509, 'Pavan', 'pavan1244@gmail.com', 'Male', '+91', '8688341275', '2001-09-25', '', 266, 31, '', '41919551679ff57dc2b2818e882b6ff8', 'ANDROID', 'd-lvmNaWQROb39zHF4_WlG:APA91bEbgFnyj6mVl7VsX690kaALJi7voKrEYU-ilV__xPmhdjqGSINwGNkGcBOYW6V9QG87tO7rU2TZDjoNOsDWzh8x48_YNmgWfjbwgOE-Z2wrdCTvAkeyvf1yVw_uMYNpI1n0oiOY', 1, 'f9028faec74be6ec9b852b0a542e2f39', 'NO', '2024-09-25 18:49:54', 1),
(510, 'Karthhek', 'kartheek22a@gmail.com', 'Male', '+91', '9381540619', '2001-06-04', '', 211, 13, '', 'a33cd41ca7e97d05a2ac90539f54aa47', 'ANDROID', 'd-lvmNaWQROb39zHF4_WlG:APA91bEbgFnyj6mVl7VsX690kaALJi7voKrEYU-ilV__xPmhdjqGSINwGNkGcBOYW6V9QG87tO7rU2TZDjoNOsDWzh8x48_YNmgWfjbwgOE-Z2wrdCTvAkeyvf1yVw_uMYNpI1n0oiOY', 1, '9c01802ddb981e6bcfbec0f0516b8e35', 'NO', '2024-09-25 18:57:15', 1),
(511, 'Kiran', 'kiran66@gmail.com', 'Male', '+91', '9908361463', '2003-08-06', '', 199, 14, '', '5d248397e6824f872807ee1efd9949f7', 'ANDROID', 'd-lvmNaWQROb39zHF4_WlG:APA91bEbgFnyj6mVl7VsX690kaALJi7voKrEYU-ilV__xPmhdjqGSINwGNkGcBOYW6V9QG87tO7rU2TZDjoNOsDWzh8x48_YNmgWfjbwgOE-Z2wrdCTvAkeyvf1yVw_uMYNpI1n0oiOY', 1, '54229abfcfa5649e7003b83dd4755294', 'NO', '2024-09-25 19:00:23', 1),
(512, 'Sreekanth', 'ksree8688@gmail.com', 'Male', '+91', '8309870780', '1995-10-03', '', 92, 40, '', 'a555111b1246c9f5fe4474614166cd28', 'ANDROID', 'dUgPvMOvSC-7AhYU3hMLq9:APA91bEK2Z2sXzKmyzta637lSi0j-ZY2tGCtzM3I6GSfpuGr2voE0yaSA-tPRiQeHo_5tm8-Ji_0IXpBo5z5YYIjeI2FpvX7dOC61WcRagUK5vowfZo2O5DDY5GKafpUhXfjnW4DIWZ4', 1, 'c0e190d8267e36708f955d7ab048990d', 'NO', '2024-09-25 19:43:27', 1),
(513, 'Dinesh Agisham', 'agisamdinesh@gmail.com', 'Male', '+91', '8328386376', '1999-11-10', '', 92, 40, '', '8ed6bb490d3429f7a0e0a14b49404d79', 'ANDROID', 'c2fAHtNQQi-2cMYc51W78O:APA91bFkjEkXliw9tBmB21lFLL5EDxRILcHLSDbDaMbI_I3IaqR4Q06y_Bfee39Gj01N2rB5VPtEJ47NTenQSiA-ny7D6M2Et1tBn00J3m-sIbKoLArExBIPLMVm_R8Cfq6tYyCDLgd1', 1, '6e2713a6efee97bacb63e52c54f0ada0', 'NO', '2024-09-25 19:58:56', 1),
(514, 'Ishan kishan', 'ishan01@gmail.com', 'Male', '+91', '8688913242', '2000-01-01', '', 230, 16, '', '4ddb71b52f7d6442d2365b39689f70b3', 'ANDROID', 'd-lvmNaWQROb39zHF4_WlG:APA91bEbgFnyj6mVl7VsX690kaALJi7voKrEYU-ilV__xPmhdjqGSINwGNkGcBOYW6V9QG87tO7rU2TZDjoNOsDWzh8x48_YNmgWfjbwgOE-Z2wrdCTvAkeyvf1yVw_uMYNpI1n0oiOY', 1, '6c3cf77d52820cd0fe646d38bc2145ca', 'NO', '2024-09-26 14:47:37', 1);
INSERT INTO `tb_user` (`user_id`, `full_name`, `email_id`, `gender`, `country_code`, `phone_number`, `dob`, `qualification_id`, `city_id`, `state_id`, `user_image`, `login_token`, `device_type`, `device_token`, `is_active`, `hash_code`, `is_verify`, `created_datetime`, `status`) VALUES
(515, 'Zakeer', 'zakeer1122@gmail.com', 'Male', '+91', '9866412432', '2001-02-02', '', 363, 45, '', '74c04ce392a5069af19301d32c0708e6', 'ANDROID', 'd-lvmNaWQROb39zHF4_WlG:APA91bEbgFnyj6mVl7VsX690kaALJi7voKrEYU-ilV__xPmhdjqGSINwGNkGcBOYW6V9QG87tO7rU2TZDjoNOsDWzh8x48_YNmgWfjbwgOE-Z2wrdCTvAkeyvf1yVw_uMYNpI1n0oiOY', 1, '9de6d14fff9806d4bcd1ef555be766cd', 'NO', '2024-09-26 14:49:36', 1),
(516, 'Reddy', 'reddy1111@gmail.com', 'Male', '+91', '6303607800', '2003-09-01', '', 325, 17, '', 'b234e473d79d63b9346bf8ef76ca1a75', 'ANDROID', 'd-lvmNaWQROb39zHF4_WlG:APA91bEbgFnyj6mVl7VsX690kaALJi7voKrEYU-ilV__xPmhdjqGSINwGNkGcBOYW6V9QG87tO7rU2TZDjoNOsDWzh8x48_YNmgWfjbwgOE-Z2wrdCTvAkeyvf1yVw_uMYNpI1n0oiOY', 1, '58238e9ae2dd305d79c2ebc8c1883422', 'NO', '2024-09-26 14:55:11', 1),
(517, 'Kishore', 'kisii00@gmail.com', 'Male', '+91', '8341027016', '1999-09-09', '', 89, 40, '', '6e600c6a4f8a49e0015dc1ddc3c73238', 'ANDROID', 'd-lvmNaWQROb39zHF4_WlG:APA91bEbgFnyj6mVl7VsX690kaALJi7voKrEYU-ilV__xPmhdjqGSINwGNkGcBOYW6V9QG87tO7rU2TZDjoNOsDWzh8x48_YNmgWfjbwgOE-Z2wrdCTvAkeyvf1yVw_uMYNpI1n0oiOY', 1, '13f3cf8c531952d72e5847c4183e6910', 'NO', '2024-09-26 14:57:03', 1),
(518, 'Mudreshh', 'muddesh01@gmail.com', 'Male', '+91', '6303951740', '1998-09-19', '', 245, 18, '', '38c444bec50f5df7e53106aa18581be7', 'ANDROID', 'd-lvmNaWQROb39zHF4_WlG:APA91bEbgFnyj6mVl7VsX690kaALJi7voKrEYU-ilV__xPmhdjqGSINwGNkGcBOYW6V9QG87tO7rU2TZDjoNOsDWzh8x48_YNmgWfjbwgOE-Z2wrdCTvAkeyvf1yVw_uMYNpI1n0oiOY', 1, '26657d5ff9020d2abefe558796b99584', 'NO', '2024-09-26 15:01:50', 1),
(519, '', '', '', '+91', '9014579898', NULL, '', 0, 0, '', 'b0580abcdd105a65cfae0fdb34feef56', 'ANDROID', 'd-lvmNaWQROb39zHF4_WlG:APA91bEbgFnyj6mVl7VsX690kaALJi7voKrEYU-ilV__xPmhdjqGSINwGNkGcBOYW6V9QG87tO7rU2TZDjoNOsDWzh8x48_YNmgWfjbwgOE-Z2wrdCTvAkeyvf1yVw_uMYNpI1n0oiOY', 1, NULL, 'NO', '2024-09-26 15:05:47', 1),
(520, 'Srujana', 'srujana.sruju6899@gmail.com', 'Female', '+91', '9108782828', '1991-08-09', '', 73, 40, '', 'e79087597f3c45dfcd3a30c4d6babd6d', 'ANDROID', 'cOXsge9ySuSFA1Lmyr0U0L:APA91bFNX9IQMvN9qpJLVnMlKpHmevIPC1OjIqFYvfh9hr6vEBIsILloDkDA8pN0ASMIgLxzFeuhAl4Gveycp4UIGmXA5FmTi3tVwIvGkpSlMXCzRbGGQgz1lIiME7vKCxufzVeXlSib', 1, 'ec8ce6abb3e952a85b8551ba726a1227', 'NO', '2024-09-26 16:12:05', 1),
(521, 'Sandhya', 'gsreeramblore@gmail.com', 'Female', '+91', '9449351323', '1999-06-06', '', 240, 18, '', 'b82a14d11695fd999ace94ee0932bc0d', 'ANDROID', 'ePb3zCkQSL2HJyK02td6sG:APA91bH3Bl7dn5S7BjsJM_9V-MfmluuMXbJJrUc3zv4-3tpVBgpvUeooxt0nZvS8W0BaK_gSVkZcokD17ZiEacHJ2sxTaTp3OKZ-34HcNGrg_NCDcwPvE8txd035Vfu75yAGVndk6o1h', 1, 'fae0b27c451c728867a567e8c1bb4e53', 'NO', '2024-09-27 04:09:09', 1),
(522, 'Muchu Aravind', 'aravindarvd1999@gmail.com', 'Male', '+91', '7993844238', '1999-07-19', '', 21, 36, '', '3ba64798f96f63def51b47a437d5f99e', 'ANDROID', 'eCfIRrBeRzeVVkzNEhXZpc:APA91bGzs_wtN26IAvJxYHrbioVlfZuaXPAQnFlX3hcD5GYCwyG_EY6KsMRqi_QIkC6vkwMS1rn43dJ_2YpuOOz0PQ8ZDxR_PLCOTHvVAs8M4dWUGWXIJSow9cWLyTYbI9cqF97MbqtV', 1, '500e75a036dc2d7d2fec5da1b71d36cc', 'NO', '2024-09-28 12:43:32', 1),
(523, 'Chandra shekar', 'chandrashekar.p@versatileitsol.com', 'Male', '+91', '8919497937', '1997-04-03', '', 21, 36, '', '523b852562cb3a0ab7094aa5ae551ea3003', 'ANDROID', 'cMgl8ngCp0WEo2v0VBYreP:APA91bGR_1WvwdKLCah9xD79pJ7opc3na1_JgrU9MdZUxAaCr8Fw9gg6bU1rQmc9mTBEaWbMOZNouIa_D5LOPeCepul0KAXtdcY2nnFlb5wF7ZLxOZoptC8eOGg-7y7Y-78xKetMuj_b', 1, '03afdbd66e7929b125f8597834fa83a4', 'NO', '2024-09-30 09:53:38', 1),
(524, 'Nikhil', 'dubalanikhil165@gmail.com', 'Male', '+91', '8074694632', '1998-12-01', '', 66, 36, '', '52433c1f7fe96527bacff3e8a51d4d82368', 'ANDROID', 'fdZQsIVe1EjhiQ-qyn0cZv:APA91bFQ8ylrQK57XKsi8dRWwbWvvTO4Le-d3rMLFLJYY3GV49X6USx7HD_UrbnHScZsw36pNkAk7HerQe-EPrS47V03e7yYtxOISUUIDx9wv8PADSSUZGA', 1, 'c7e1249ffc03eb9ded908c236bd1996d', 'NO', '2024-10-01 19:02:01', 1),
(526, 'Nagender', 'nagender.n@gmail.com', 'Male', '+91', '7729867647', '1994-10-07', '', 27, 36, '', '526b7dfa32373e49457625a50a93d892446', 'ANDROID', 'cL4ZZvoMQoSuGtcUOXSg-w:APA91bFPlZtjXWtcx9Lcv2S-TonIfmrXwSnMCcgm0bor5esekY-CBHB-2Q9XhhcY1x62Bpqy_gv8TbSj01JvrItHfDwFYgCFLD-GXdGRrrB6FDDyvpIa0is', 1, '5c572eca050594c7bc3c36e7e8ab9550', 'NO', '2024-10-07 10:05:34', 1),
(528, 'Prakash', 'prakash@gmail.com', 'Male', '+91', '9866061624', '1998-11-22', '', 241, 18, '', '528d39583b388e4365a5d12072bdfa73139', 'IOS', 'cDhsQEfppEOMvvIrbyGC5U:APA91bHHXFeNok2Ln-u85cgN65vOoMUzX6siV55Vha2yJSA_RW5apTs5D14mrnLDwla0X_ElUwmRr6qBXW1SRrRduwqc_DAqbRF9PyMmB3cBu_uov5p4rLRzW-3LazmJmJ0wlI6KXxys', 1, '96ea64f3a1aa2fd00c72faacf0cb8ac9', 'NO', '2024-10-09 15:33:11', 1),
(562, 'Sridhar', 'sr@gmail.com', 'Male', '+91', '9966788308', '1991-10-16', '', 73, 40, '20241016112915.jpeg', '29d1d1158c6ede880cb09fd4faaa898b', 'IOS', 'cDhsQEfppEOMvvIrbyGC5U:APA91bHHXFeNok2Ln-u85cgN65vOoMUzX6siV55Vha2yJSA_RW5apTs5D14mrnLDwla0X_ElUwmRr6qBXW1SRrRduwqc_DAqbRF9PyMmB3cBu_uov5p4rLRzW-3LazmJmJ0wlI6KXxys', 1, '6883966fd8f918a4aa29be29d2c386fb', 'NO', '2024-10-16 11:13:30', 1),
(563, 'Pradeep', 'pardeepkumar@gmail.com', 'Male', '+91', '7404626001', '1998-10-23', '', 363, 45, '', '563a3c9035284f62b671fb1ae8d09e744ac', 'IOS', 'f12wuXXdvE0-pKg_s6Yh94:APA91bFUvYtCWHsZCW7l6MfXCtIK5vdcLYjEE6ThCamUPirqAa7nkLzPfEOhF6qFY6OaI03YcrTia3HcT25NOnop8BysROgUzIpfO615GFNNjYNEiOCpGJt4Hv6HJ9T-nwrVNJl7tAbr', 1, 'fde9264cf376fffe2ee4ddf4a988880d', 'NO', '2024-10-23 15:16:22', 1),
(564, 'Tarun', 'pathaniatarun498@gmail.com', 'Male', '+91', '8920738286', '2006-05-03', '', 216, 13, '', 'edc74b001d8dba3f9034ac3526bd5669', 'IOS', 'ffWdDjeDLkr8hSFRZCSHyV:APA91bFmuPYPZYzZbDjlhb90-TmTimah_QIK3kbLD-ZcfgrHcYcSxWKRLFjHCmEjOeQt5hDBI5gY6hgJyFT37y5ZMojVycTQfS5vmJ5uWzs9wEOun3ckUFg', 1, '51d92be1c60d1db1d2e5e7a07da55b26', 'NO', '2024-10-30 19:25:01', 1),
(565, 'Rajan', 'rajansubbarao123@gmail.com', 'Male', '+91', '9840947370', '1978-06-22', '', 269, 31, '', '5c7273153673cebe6c82fe72f0c2e016', 'ANDROID', 'd6yWTdKFS2WUqwhyDYrJcc:APA91bFRvG6FKJz7eQKG2G4e7SV_cua51713-TxAN9yZOywONQ2WlXrkotTi0bTfP2BwyJ4cVJ_OxeXGv9VKk7tilEBUj144suolLGivPYhozxy_xuqNHbA', 1, 'f033ab37c30201f73f142449d037028d', 'NO', '2024-11-04 01:10:05', 1),
(566, 'Supreeth', 'nanisupreeth@gmail.com', 'Male', '+91', '8520083022', '1993-12-09', '', 21, 36, '', '0bf9d8b39a121989a3ca473f450f6aac', 'ANDROID', 'eC1OEbswRS6vc_1j-DMcOh:APA91bE6hMykuovZlfvNgod4zqn6-6reDb7oC-_qukS8Tbb_UX2qo8l3J4ZfE3V156zfUJNn9Kvgfq4rZ7qY6awUeGJNhg9uLO-gcXPrGOZu0SXVqid3trY', 1, '389bc7bb1e1c2a5e7e147703232a88f6', 'NO', '2024-12-09 22:55:07', 1),
(567, 'Bhargavi', 'bhargavi.v@versatileitsol.com', 'Female', '+91', '9182153224', '1997-10-28', '', 85, 40, '20250222152121.jpeg', '5670fdb35c3f56aa76f2b746708e486b772', 'ANDROID', 'f9K7ZDVkbUOnsRDA3pzVE7:APA91bE6IqRFoETB8x_nDxl9UUDjf_eHtxVN9qTCgKf-wGsR8rQumtu8hWJS3lEwgGHbsqSdxGApFXTwPNAGBy-1uMnR2JFatf8sUSVRHi5moOZD2QOWiTg', 1, 'dc82d632c9fcecb0778afbc7924494a6', 'NO', '2025-01-29 15:01:00', 1),
(568, 'Anurag Ojha', 'ojharag999@gmail.com', 'Male', '+91', '9129876417', '2001-09-09', '', 363, 45, '', '5683548cba9374e9067c715970b10ce2969', 'ANDROID', 'eL3P7CnbRWC3MU2yES-lJq:APA91bGfr6-NlKaWXzPq1-x9o0_aCc2MYBQNOqjhugIMfSoNCe3JBtdqnNJSv4pbqCVVHk2dNJIj-ozV7pdUq0XK4_8Wx7K61bUxsfoI1YKQt52Wos2KhL0', 1, '33e75ff09dd601bbe69f351039152189', 'NO', '2025-02-04 11:47:04', 1),
(569, '', '', '', '+91', '9347708237', NULL, '', 0, 0, '', 'f78b6f6b170822086b0d382036fe030c', 'ANDROID', 'djwWdPEkTe2WPh2nEjmMkB:APA91bF-P1OlY2nmYd1sPlcTTj00FbYTUdiJvRXLC6hW9ct6WzSxaO0yYE6rc6uzKoBEzs5ZJe_6TJew4IYj8ELQfsMYKTFnuNXvKHqCV4MQRdna3-c_xyQ', 1, NULL, 'NO', '2025-02-06 11:06:11', 1),
(570, 'Mahipal', 'mahipal.g@versatileitsol.com', 'Male', '+91', '9963307946', '1998-08-26', '', 27, 36, '', '5709419fef18d54b820fd8094d41e7a8403', 'IOS', 'dDZdSZy2oEmMiAWjxwncU7:APA91bG_-p-rFJrXw-OYHrpo_1uqly1D3p1MKm5fBQdGYd0-mlp3Hsh0SAyOOdiGdImUes0F-m4gehWcJU4k6EeQZPF5y6_sKgh0zguxUVJelscAsVE2yFM', 1, 'ea5d2f1c4608232e07d3aa3d998e5135', 'NO', '2025-02-06 12:21:54', 1),
(571, 'Mahipal', 'mahipalreddy576@gmail.com', 'Male', '+91', '8074073264', '1998-02-21', '', 27, 36, '', 'ef6fd1b53908e553436c6885123180f8', 'ANDROID', 'dnuZEz8RRfaNEky0QHVGST:APA91bGHmYi5fCk7aadiLqWq28n7pvRbjAgTeRyZ2fsjCCPwg1xL5BQebLiESsUX0F0Q9yhKWj7cgq5L8LSnENf6w5fdU-ts0DrNJtlOHTL6QgODWHrVwAE', 1, 'b7892fb3c2f009c65f686f6355c895b5', 'NO', '2025-02-21 11:00:59', 1),
(572, 'Parul', 'parulkappor15@gmail.com', 'Female', '+91', '9354185001', '2004-09-15', '', 363, 45, '', '8a62e394f4b58255c1dc5d0b8f38e879', 'IOS', 'c8umNcWfbkEBinxIIV7MEy:APA91bHl3MomXA2EaGRkJ_agizaNU9b4YmRmPqmtlqQ3uZALe2yPyu9jVMqir-4m0ZygsrTgUo7VxQi9iU-fiMzWdOJbLXjLsFnQ7kAYA-xGnvvS-5qdtl8', 1, 'e3796ae838835da0b6f6ea37bcf8bcb7', 'NO', '2025-02-22 10:43:06', 1),
(573, 'Shreepal Singh rathore', 'shreepalsingh12@gmail.com', 'Male', '+91', '7331101218', '2001-07-12', '', 40, 36, '', '82bbedcddee37882263707c8b2c77ba9', 'IOS', 'cnag-v4vNUDmlcyTtx_JMc:APA91bE-LKTqyMHgBE9n5_AZGteF3x4VS6ZPsajF0b5J5pvnKIOMRGNQOQ5z_cEbwevv_ogfNl1ZV3z7a6WETkVzbZdwyrvQwsDm2IKbRe8J54811gAsLQ4', 1, '3493894fa4ea036cfc6433c3e2ee63b0', 'NO', '2025-03-17 15:45:56', 1),
(574, '', '', '', '+91', '9797647653', NULL, '', 0, 0, '', '574c1bab83af4fd76d55bee3cb613c0745d', 'IOS', 'dEUxLkI18E20lRUaX2lDRa:APA91bHztS1S83SC8jK9eTw7iqNDYe7d4lDHkz7j2xekG_BXX6g6Ayzuye5ZW8ZYBvkQ7T7JISGYpUpGPIwaSeVadHZoCO7rZQC39oJ834k0Dnch_EVU9tc', 1, NULL, 'NO', '2025-03-21 12:21:59', 1),
(575, '', '', '', '+91', '7800233196', NULL, '', 0, 0, '', '864a024fedf1fefd46796de1742dac4d', 'ANDROID', 'e3XhJnKbR-2I0FNntAozxr:APA91bFdcDAhxQT9HEstLiAoxwA-rZ6C8aK7R2a8X9Q86UIRyrBH3lyHej7FxOXy3_dLhgSpLVifHoWes80-XLsxj7WNjcTsCBNkPi3-MRp8ECw0umd3YWc', 1, NULL, 'NO', '2025-03-22 22:04:16', 1),
(576, '', '', '', '+91', '9432833531', NULL, '', 0, 0, '', '83788743e717586cf00af982fd3887aa', 'IOS', 'dpoO-BLYfEdhuw-lQuQcfJ:APA91bFkNAfHylYysrqlu4QSrxEhYCM4qMqOWa9UfAfZbHhLY5z7-6gh4lCYYQ0cZ5lruq3k7pTNRI_eFnycLwe7aFYCqn-aiq-0aYTV_78ycpSBu6C683k', 1, NULL, 'NO', '2025-04-08 22:47:08', 1),
(577, '', '', '', '+91', '9668838230', NULL, '', 0, 0, '', '17c813161f992a3f606e0cf2948ef6ac', 'ANDROID', 'fYO2OLYnR7u8oYBHtnZFfh:APA91bEKgpXcyNXHIRcsUo9bf3XlGz764QIqqzHswKSZyHllFi1l3AprRHf1JGS1M53pVsRNdlt7pp-44jJUpXwbszkNoFitCgZu8IjzxcJr030g9V4K0xk', 1, NULL, 'NO', '2025-05-11 13:05:07', 1),
(578, 'ATISH LOLAGE', 'lolageatish91@gmail.com', 'Male', '+91', '9011539903', '1991-05-20', '', 371, 38, '', '60161f58100d950e33a3be6ec0ab04fe', 'ANDROID', 'en1YzxrVSzyxh3UJBYn4Zf:APA91bGUUrISGWonwWs-wPmTu5JEsGktZ8JAAFF90w2TGD3loyNEA1gSSVsXmU5o8JdkCxfvBPScp-HE3hnV_AhloXDTEzyKX2F8EkMroiwZP-c46sDefkE', 1, '443cb001c138b2561a0d90720d6ce111', 'NO', '2025-05-12 11:15:48', 1),
(579, 'Shah asif ramjanahmad', 'aasifshah528@gmail.com', 'Male', '+91', '9737884295', '1991-03-01', '', 166, 12, '', 'c5f48321a439d329f33da83d1809b250', 'ANDROID', 'cEjZhOc0TKiBsTZ8EIGv3W:APA91bGqXOWaUUbtfpFG9wvFLwo7HV7j-sbDbxDQ9sKDCEKhig34YHtuX-z2d-nfe9rQ8TbXa0q4H7Dwo1ZMzlcvP2y43ENOx6w8nsqI5H1LbWrSicpxiL4', 1, '31839b036f63806cba3f47b93af8ccb5', 'NO', '2025-06-22 14:48:09', 1),
(580, 'Shivam Kashyap', 'kashyapshivu7678@gmail.com', 'Male', '+91', '7678201205', '2000-07-06', '', 363, 45, '', 'f66633cc54f18dcc157e3eccfeabf03d', 'IOS', 'ceHIyidHyUWEnT358RoSyK:APA91bGuLk2sn-RMtUJsiZf2n-cHUOxu45b9d2Gr78Ka_aUz3m5p02XuRunR8hJQstwJZhgBVR58Ly-Fk0TRNKK5A__6W-dA1fbRJHfSF3lL2VzEFCCRaR0', 1, '07e1cd7dca89a1678042477183b7ac3f', 'NO', '2025-06-26 15:13:11', 1),
(581, 'Preesh Jain', 'preeshjain@gmail.com', 'Male', '+91', '9392148592', '2005-04-22', '', 83, 40, '', '76f8b05792df7fa0922d2f8927f6ac9e', 'IOS', 'c8gxP9CZ3knXhSGarRYKiX:APA91bE0STCyLhRtT2CKjI06ihTJmjKLTJawmLKifJ9yjGIxN4Bkt-J1qVw7giYzvc2VAvGfEx5LZ1_iWrInIfevweRBHE737apvehWpcZ227LKHsedeF7U', 1, 'a3c65c2974270fd093ee8a9bf8ae7d0b', 'NO', '2025-07-04 23:06:04', 1),
(582, 'KOTAGIRI VENKATA SIVA SAI MIDHUN', 'kotagirimidhun@gmail.com', 'Male', '+91', '9010408899', '2005-09-30', '', 73, 40, '', '66b9321e6e31726d794fade7d8568b7d', 'ANDROID', 'fqJlgRT3TDyywF1cVAMkNG:APA91bHgZM7rFDCwHzRo4P3f2n7_u5EZvnPbzBHdgC0qdZcg20ORi8XF3hgoB_arKubAcv5nvMINF04HjRZkJvkIhYiQaFgyita8KiJ-Mzn3A75bTDU-0T8', 1, 'e7f8a7fb0b77bcb3b283af5be021448f', 'NO', '2025-07-31 22:45:13', 1),
(583, 'Vinay', 'vinaykumargalla1@gmail.com', 'Male', '+91', '6300876018', '2002-08-08', '', 80, 40, '', '83affc75fdcecea914f232526a646639', 'ANDROID', 'e_nMGoo7QD2FJjP7nnOsZg:APA91bGe2UkauUZi2q01Ieynicp_a3vk0SjQHDv5twzjRFYrWDduwkI9r8Y3p6XzCuWer_ZJc8nlfz6SjjSvkhHnNXnaSZNenN5Wjv1ztsGTOeeFBxEfHQI', 1, 'eccbc87e4b5ce2fe28308fd9f2a7baf3', 'NO', '2025-08-08 07:16:44', 1),
(584, 'Elaya bharathi .J', 'bharathipuchi999@gmail.com', 'Male', '+91', '8825783812', '2003-07-11', '', 267, 31, '', '584ee7f11b635e599cd57ac5e24bf44962d', 'IOS', 'fRbcU1_GVEz_ojfeuUlISO:APA91bFTCM1S7IDAdWlm_nufJMCSngOtwbbqPaAdokhRVMSovCQLdTynccCEtN7gpXMZQhmno5We2ixR2G2neOJHbFr_Z0FTAKd19LBYTJZk-bGKeKlBLR0', 1, '3295c76acbf4caaed33c36b1b5fc2cb1', 'NO', '2025-08-20 15:32:16', 1),
(585, 'Santosh', 'santosh.y@versatileitsol.com', 'Male', '+91', '9912804595', '2001-04-01', '', 93, 40, '20251029105535.jpeg', '585d8cf9977e0deed047c2d1aa7911249c5', 'IOS', 'c-w7hr2wA07oiHkAvKSxOs:APA91bHZnYEZ38_aUxR1oYwFBSmoVIML5a8LoHUjTwT6QuHJ2b1AVjDmmgLpey63OYnyPjgoaHlJpTiiXq4XdCG4wRJfTXQvKjOn-kqYUeikNMEdK10qmZY', 1, '735b90b4568125ed6c3f678819b6e058', 'NO', '2025-10-29 10:53:26', 1),
(586, '', '', '', '+91', '9390198988', NULL, '', 0, 0, '', '3e17961b44a6d54a42cccdc1c760de52', 'ANDROID', 'cK7V2qD9SPW-_HtSgu3B17:APA91bHxKV7tyHHRRSa6GQGahnfh4Lu9HjGGNu8mLgBSWwdfK7Vh3qnwS5I3bfgAJLQA9K-X8k2sO84I5zw-JOB7v0mU1O7LZz8422nXYXbsoyjEIjYLM3I', 1, NULL, 'NO', '2025-11-03 18:04:01', 1),
(587, 'Sukhwinder singh', 'pppsukhwindersingh109g@mail.com', 'Male', '+91', '8264831842', '2004-11-04', '', 371, 38, '', '6abb8e50395840fe4de1d7cba185d942', 'IOS', 'ePRkQv7xeUeCua1Q1DN1Rw:APA91bHasgjYcGf5MKgItoMZnUScZeFTnB0YkaK-AvKIo5vhw6frR2nEio0L1eaqD7Oq_iE9BbSHssvtE1z967bstNohHkAbJgaR_TG9LHZcSikIPB1Tv9k', 1, '7ef605fc8dba5425d6965fbd4c8fbe1f', 'NO', '2025-12-11 20:30:50', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tb_user_feedback`
--

CREATE TABLE `tb_user_feedback` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `rating` varchar(255) DEFAULT NULL,
  `feedback_data` mediumtext,
  `question_id` int DEFAULT NULL,
  `is_like` tinyint DEFAULT NULL,
  `description` mediumtext,
  `created_datetime` datetime NOT NULL,
  `modified_datetime` datetime NOT NULL,
  `status` tinyint NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tb_user_notifications`
--

CREATE TABLE `tb_user_notifications` (
  `notify_id` int NOT NULL,
  `user_id` int NOT NULL,
  `post_id` int NOT NULL,
  `type` varchar(255) DEFAULT NULL COMMENT '1=like/2=comment/3=approve',
  `title` longtext NOT NULL,
  `body` longtext NOT NULL,
  `isSeen` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'isSeen=1/unSeen=0',
  `isDeleted` int NOT NULL DEFAULT '0',
  `category_id` int DEFAULT NULL,
  `sub_category_id` int DEFAULT NULL,
  `created_datetime` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tb_videos`
--

CREATE TABLE `tb_videos` (
  `video_id` int NOT NULL,
  `user_id` int NOT NULL,
  `tutorial_name` varchar(255) NOT NULL,
  `source` varchar(255) NOT NULL,
  `youtube_url` mediumtext NOT NULL,
  `description` mediumtext NOT NULL,
  `location` varchar(255) NOT NULL,
  `category_id` int NOT NULL,
  `sub_category_id` int NOT NULL,
  `created_datetime` datetime NOT NULL,
  `modified_time` datetime DEFAULT NULL,
  `status` tinyint NOT NULL DEFAULT '0' COMMENT '0-pending/1-approve/2-rejected'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tb_whishlist`
--

CREATE TABLE `tb_whishlist` (
  `wishlist_id` int NOT NULL,
  `user_id` int NOT NULL,
  `job_id` int NOT NULL,
  `category_id` int NOT NULL,
  `sub_category_id` int NOT NULL,
  `created_datetime` datetime NOT NULL,
  `status` tinyint NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contact_us`
--
ALTER TABLE `contact_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_admin`
--
ALTER TABLE `tb_admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `tb_admin_group`
--
ALTER TABLE `tb_admin_group`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_admin_old`
--
ALTER TABLE `tb_admin_old`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `mobile` (`mobile`);

--
-- Indexes for table `tb_answers`
--
ALTER TABLE `tb_answers`
  ADD PRIMARY KEY (`answer_id`);

--
-- Indexes for table `tb_banners`
--
ALTER TABLE `tb_banners`
  ADD PRIMARY KEY (`banner_id`);

--
-- Indexes for table `tb_books_post`
--
ALTER TABLE `tb_books_post`
  ADD PRIMARY KEY (`book_id`);

--
-- Indexes for table `tb_category`
--
ALTER TABLE `tb_category`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `tb_chat`
--
ALTER TABLE `tb_chat`
  ADD PRIMARY KEY (`chat_id`);

--
-- Indexes for table `tb_chat_responses`
--
ALTER TABLE `tb_chat_responses`
  ADD PRIMARY KEY (`response_id`);

--
-- Indexes for table `tb_city_list`
--
ALTER TABLE `tb_city_list`
  ADD PRIMARY KEY (`city_id`);

--
-- Indexes for table `tb_comments`
--
ALTER TABLE `tb_comments`
  ADD PRIMARY KEY (`comment_id`);

--
-- Indexes for table `tb_courses_offered`
--
ALTER TABLE `tb_courses_offered`
  ADD PRIMARY KEY (`course_id`);

--
-- Indexes for table `tb_current_affairs`
--
ALTER TABLE `tb_current_affairs`
  ADD PRIMARY KEY (`current_affairs_id`);

--
-- Indexes for table `tb_government_jobs`
--
ALTER TABLE `tb_government_jobs`
  ADD PRIMARY KEY (`govt_job_id`);

--
-- Indexes for table `tb_government_job_qualification`
--
ALTER TABLE `tb_government_job_qualification`
  ADD PRIMARY KEY (`gjq_id`);

--
-- Indexes for table `tb_instant_jobs`
--
ALTER TABLE `tb_instant_jobs`
  ADD PRIMARY KEY (`instant_job_id`);

--
-- Indexes for table `tb_institute`
--
ALTER TABLE `tb_institute`
  ADD PRIMARY KEY (`institute_id`);

--
-- Indexes for table `tb_institute_post_courses_offered`
--
ALTER TABLE `tb_institute_post_courses_offered`
  ADD PRIMARY KEY (`institute_course_id`);

--
-- Indexes for table `tb_job_images`
--
ALTER TABLE `tb_job_images`
  ADD PRIMARY KEY (`image_id`);

--
-- Indexes for table `tb_otp_verification`
--
ALTER TABLE `tb_otp_verification`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_post_comments`
--
ALTER TABLE `tb_post_comments`
  ADD PRIMARY KEY (`post_comment_id`);

--
-- Indexes for table `tb_post_likes`
--
ALTER TABLE `tb_post_likes`
  ADD PRIMARY KEY (`post_like_id`);

--
-- Indexes for table `tb_privacy_policy`
--
ALTER TABLE `tb_privacy_policy`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_private_jobs`
--
ALTER TABLE `tb_private_jobs`
  ADD PRIMARY KEY (`private_job_id`);

--
-- Indexes for table `tb_private_job_qualification`
--
ALTER TABLE `tb_private_job_qualification`
  ADD PRIMARY KEY (`pjq_id`);

--
-- Indexes for table `tb_qualifications`
--
ALTER TABLE `tb_qualifications`
  ADD PRIMARY KEY (`qualification_id`);

--
-- Indexes for table `tb_questionnaire`
--
ALTER TABLE `tb_questionnaire`
  ADD PRIMARY KEY (`questionnaire_id`);

--
-- Indexes for table `tb_reported_posts`
--
ALTER TABLE `tb_reported_posts`
  ADD PRIMARY KEY (`report_id`);

--
-- Indexes for table `tb_results`
--
ALTER TABLE `tb_results`
  ADD PRIMARY KEY (`results_id`);

--
-- Indexes for table `tb_state_list`
--
ALTER TABLE `tb_state_list`
  ADD PRIMARY KEY (`state_id`);

--
-- Indexes for table `tb_sub_category`
--
ALTER TABLE `tb_sub_category`
  ADD PRIMARY KEY (`sub_category_id`);

--
-- Indexes for table `tb_support`
--
ALTER TABLE `tb_support`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_terms_and_conditions`
--
ALTER TABLE `tb_terms_and_conditions`
  ADD PRIMARY KEY (`terms_id`);

--
-- Indexes for table `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `tb_user_feedback`
--
ALTER TABLE `tb_user_feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_user_notifications`
--
ALTER TABLE `tb_user_notifications`
  ADD PRIMARY KEY (`notify_id`);

--
-- Indexes for table `tb_videos`
--
ALTER TABLE `tb_videos`
  ADD PRIMARY KEY (`video_id`);

--
-- Indexes for table `tb_whishlist`
--
ALTER TABLE `tb_whishlist`
  ADD PRIMARY KEY (`wishlist_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contact_us`
--
ALTER TABLE `contact_us`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tb_admin`
--
ALTER TABLE `tb_admin`
  MODIFY `admin_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tb_admin_group`
--
ALTER TABLE `tb_admin_group`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tb_admin_old`
--
ALTER TABLE `tb_admin_old`
  MODIFY `admin_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tb_answers`
--
ALTER TABLE `tb_answers`
  MODIFY `answer_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tb_banners`
--
ALTER TABLE `tb_banners`
  MODIFY `banner_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tb_books_post`
--
ALTER TABLE `tb_books_post`
  MODIFY `book_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tb_category`
--
ALTER TABLE `tb_category`
  MODIFY `category_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tb_chat`
--
ALTER TABLE `tb_chat`
  MODIFY `chat_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `tb_chat_responses`
--
ALTER TABLE `tb_chat_responses`
  MODIFY `response_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=112;

--
-- AUTO_INCREMENT for table `tb_city_list`
--
ALTER TABLE `tb_city_list`
  MODIFY `city_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=397;

--
-- AUTO_INCREMENT for table `tb_comments`
--
ALTER TABLE `tb_comments`
  MODIFY `comment_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tb_courses_offered`
--
ALTER TABLE `tb_courses_offered`
  MODIFY `course_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `tb_current_affairs`
--
ALTER TABLE `tb_current_affairs`
  MODIFY `current_affairs_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tb_government_jobs`
--
ALTER TABLE `tb_government_jobs`
  MODIFY `govt_job_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `tb_government_job_qualification`
--
ALTER TABLE `tb_government_job_qualification`
  MODIFY `gjq_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `tb_instant_jobs`
--
ALTER TABLE `tb_instant_jobs`
  MODIFY `instant_job_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100;

--
-- AUTO_INCREMENT for table `tb_institute`
--
ALTER TABLE `tb_institute`
  MODIFY `institute_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tb_institute_post_courses_offered`
--
ALTER TABLE `tb_institute_post_courses_offered`
  MODIFY `institute_course_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `tb_job_images`
--
ALTER TABLE `tb_job_images`
  MODIFY `image_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=314;

--
-- AUTO_INCREMENT for table `tb_otp_verification`
--
ALTER TABLE `tb_otp_verification`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1473;

--
-- AUTO_INCREMENT for table `tb_post_comments`
--
ALTER TABLE `tb_post_comments`
  MODIFY `post_comment_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tb_post_likes`
--
ALTER TABLE `tb_post_likes`
  MODIFY `post_like_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tb_privacy_policy`
--
ALTER TABLE `tb_privacy_policy`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tb_private_jobs`
--
ALTER TABLE `tb_private_jobs`
  MODIFY `private_job_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `tb_private_job_qualification`
--
ALTER TABLE `tb_private_job_qualification`
  MODIFY `pjq_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `tb_qualifications`
--
ALTER TABLE `tb_qualifications`
  MODIFY `qualification_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tb_questionnaire`
--
ALTER TABLE `tb_questionnaire`
  MODIFY `questionnaire_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `tb_reported_posts`
--
ALTER TABLE `tb_reported_posts`
  MODIFY `report_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tb_results`
--
ALTER TABLE `tb_results`
  MODIFY `results_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tb_state_list`
--
ALTER TABLE `tb_state_list`
  MODIFY `state_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `tb_sub_category`
--
ALTER TABLE `tb_sub_category`
  MODIFY `sub_category_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100;

--
-- AUTO_INCREMENT for table `tb_support`
--
ALTER TABLE `tb_support`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tb_terms_and_conditions`
--
ALTER TABLE `tb_terms_and_conditions`
  MODIFY `terms_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `user_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=588;

--
-- AUTO_INCREMENT for table `tb_user_feedback`
--
ALTER TABLE `tb_user_feedback`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tb_user_notifications`
--
ALTER TABLE `tb_user_notifications`
  MODIFY `notify_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tb_videos`
--
ALTER TABLE `tb_videos`
  MODIFY `video_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `tb_whishlist`
--
ALTER TABLE `tb_whishlist`
  MODIFY `wishlist_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
