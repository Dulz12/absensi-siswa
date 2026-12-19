-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 19, 2026 at 12:06 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `absen`
--

-- --------------------------------------------------------

--
-- Table structure for table `auth_activation_attempts`
--

CREATE TABLE `auth_activation_attempts` (
  `id` int(11) UNSIGNED NOT NULL,
  `ip_address` varchar(255) NOT NULL,
  `user_agent` varchar(255) NOT NULL,
  `token` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `auth_groups`
--

CREATE TABLE `auth_groups` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `auth_groups_permissions`
--

CREATE TABLE `auth_groups_permissions` (
  `group_id` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `permission_id` int(11) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `auth_groups_users`
--

CREATE TABLE `auth_groups_users` (
  `group_id` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `user_id` int(11) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `auth_logins`
--

CREATE TABLE `auth_logins` (
  `id` int(11) UNSIGNED NOT NULL,
  `ip_address` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `user_id` int(11) UNSIGNED DEFAULT NULL,
  `date` datetime NOT NULL,
  `success` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `auth_logins`
--

INSERT INTO `auth_logins` (`id`, `ip_address`, `email`, `user_id`, `date`, `success`) VALUES
(1, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2023-08-27 02:35:44', 0),
(2, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2023-08-27 02:36:31', 0),
(3, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2023-08-27 02:37:11', 0),
(4, '::1', 'adminsuper@gmail.com', 1, '2023-08-27 02:37:22', 1),
(5, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2023-08-27 02:38:18', 0),
(6, '::1', 'adminsuper@gmail.com', 1, '2023-08-27 02:38:32', 1),
(7, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2023-08-27 02:39:58', 1),
(8, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2023-08-27 02:41:53', 1),
(9, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2023-08-30 19:44:15', 1),
(10, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2023-09-03 09:02:15', 1),
(11, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2023-09-04 09:34:22', 1),
(12, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2023-09-30 16:47:53', 1),
(13, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-01-26 16:41:19', 1),
(14, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-01-26 17:17:56', 1),
(15, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-01-26 19:51:19', 1),
(16, '::1', 'abdulrohmanhoerudin@gmail.com', NULL, '2025-01-29 07:04:52', 0),
(17, '::1', 'abdulrohmanhoerudin@gmail.com', NULL, '2025-01-29 07:05:04', 0),
(18, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-01-29 07:05:22', 1),
(19, '::1', 'd.alexsi1933@gmail.com', 3, '2025-01-29 07:26:59', 1),
(20, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-01-29 09:07:14', 1),
(21, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-01-30 08:47:23', 1),
(22, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-01-30 09:30:16', 1),
(23, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-01-30 09:36:36', 1),
(24, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-01-30 16:09:44', 1),
(25, '::1', 'abdulrohmanhoerudin@gmail.com', NULL, '2025-02-12 08:25:18', 0),
(26, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-02-12 08:25:29', 1),
(27, '::1', 'abdu', NULL, '2025-02-12 08:41:29', 0),
(28, '::1', 'abdul@gmail.com', NULL, '2025-02-12 08:41:43', 0),
(29, '::1', 'abdu', NULL, '2025-02-12 08:42:23', 0),
(30, '::1', 'abdulrohmanhoerudin@gmail.com', NULL, '2025-02-12 08:43:00', 0),
(31, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-02-12 08:43:14', 1),
(32, '::1', 'abdulrohmanhoerudin@gmail.com', NULL, '2025-03-07 21:18:20', 0),
(33, '::1', 'abdulrohmanhoerudin@gmail.com', NULL, '2025-03-07 21:18:36', 0),
(34, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-03-07 21:18:47', 1),
(35, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-03-07 21:24:28', 1),
(36, '::1', 'd.alexsi1933@gmail.com', 3, '2025-03-07 22:42:50', 1),
(37, '::1', 'd.alexsi1933@gmail.com', 3, '2025-03-07 22:44:24', 1),
(38, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-03-12 22:21:25', 1),
(39, '::1', 'd.alexsi1933@gmail.com', 3, '2025-03-12 22:22:32', 1),
(40, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-03-12 22:35:17', 1),
(41, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-05-19 15:02:53', 1),
(42, '::1', 'abdulrohmanhoerudin@gmail.com', NULL, '2025-05-20 03:45:19', 0),
(43, '::1', 'abdulrohmanhoerudin@gmail.com', NULL, '2025-05-20 03:45:34', 0),
(44, '::1', 'abdulrohmanhoerudin@gmail.com', NULL, '2025-05-20 03:45:45', 0),
(45, '::1', 'abdulrohmanhoerudin@gmail.com', NULL, '2025-05-20 03:45:58', 0),
(46, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-05-20 03:46:14', 1),
(47, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-05-20 06:10:42', 1),
(48, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-05-21 04:54:41', 1),
(49, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-05-21 06:11:18', 1),
(50, '::1', 'abdulrohmanhoerudin@gmail.com', NULL, '2025-05-25 09:35:29', 0),
(51, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-05-25 09:35:44', 1),
(52, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-05-25 11:18:50', 1),
(53, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-05-25 11:37:01', 1),
(54, '::1', 'd.alexsi1933@gmail.com', 3, '2025-05-25 11:59:50', 1),
(55, '::1', 'd.alexsi1933@gmail.com', 3, '2025-05-25 12:12:41', 1),
(56, '::1', 'd.alexsi1933@gmail.com', 3, '2025-05-25 12:14:44', 1),
(57, '::1', 'abdulrohmanhoerudin@gmail.com', NULL, '2025-05-25 12:15:49', 0),
(58, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-05-25 12:16:01', 1),
(59, '::1', 'd.alexsi1933@gmail.com', 3, '2025-05-25 12:21:14', 1),
(60, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-05-25 12:22:55', 1),
(61, '::1', 'd.alexsi1933@gmail.com', 3, '2025-05-25 12:44:30', 1),
(62, '::1', 'abdulrohmanhoerudin@gmail.com', NULL, '2025-05-25 12:45:30', 0),
(63, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-05-25 12:45:40', 1),
(64, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-05-26 06:28:52', 1),
(65, '::1', 'abdulrohmanhoerudin@gmail.com', NULL, '2025-05-28 09:07:29', 0),
(66, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-05-28 09:07:46', 1),
(67, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-06-02 07:16:59', 1),
(68, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-06-02 11:55:57', 1),
(69, '::1', 'abdulrohmanhoerudin@gmail.com', NULL, '2025-06-02 20:35:22', 0),
(70, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-06-02 20:35:36', 1),
(71, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-06-05 07:15:18', 1),
(72, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-06-07 08:13:29', 1),
(73, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-06-08 08:40:05', 1),
(74, '::1', 'test@mail.com', 12, '2025-06-08 09:07:23', 1),
(75, '::1', 'test@mail.com', 12, '2025-06-08 09:13:48', 1),
(76, '::1', 'Abdulrohmanhoerudin@gmail.com', NULL, '2025-06-12 14:20:43', 0),
(77, '::1', 'Abdulrohmanhoerudin@gmail.com', NULL, '2025-06-12 14:20:57', 0),
(78, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-06-12 14:21:05', 1),
(79, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-06-12 14:24:26', 1),
(80, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-06-12 14:25:00', 1),
(81, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-06-12 21:38:06', 1),
(82, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-06-13 08:45:31', 1),
(83, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-06-13 15:31:23', 1),
(84, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-06-14 06:32:09', 1),
(85, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-06-22 07:35:19', 1),
(86, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-06-27 14:39:22', 1),
(87, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-06-29 17:12:14', 1),
(88, '::1', 'test123@mail.com', 13, '2025-06-29 18:19:22', 1),
(89, '::1', 'd.alexsi1933@gmail.com', NULL, '2025-06-29 18:20:04', 0),
(90, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-06-29 18:20:13', 1),
(91, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-06-30 19:01:31', 1),
(92, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-06-30 19:17:09', 1),
(93, '::1', 'test12345@gmail.com', NULL, '2025-06-30 19:39:22', 0),
(94, '::1', 'abdulrohmanhoerudin@gmail.com', NULL, '2025-06-30 19:40:02', 0),
(95, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-06-30 19:40:12', 1),
(96, '::1', 'test123@mail.com', 13, '2025-06-30 19:41:03', 1),
(97, '::1', 'test123@mail.com', 13, '2025-06-30 19:42:18', 1),
(98, '::1', 'test123@mail.com', 13, '2025-06-30 19:44:35', 1),
(99, '::1', 'test123@mail.com', 13, '2025-06-30 19:59:36', 1),
(100, '::1', 'test123@mail.com', 13, '2025-06-30 20:18:35', 1),
(101, '::1', 'test123@mail.com', 13, '2025-06-30 20:22:28', 1),
(102, '::1', 'test123@mail.com', 13, '2025-06-30 20:29:57', 1),
(103, '::1', 'test123@mail.com', 13, '2025-06-30 20:38:12', 1),
(104, '::1', 'test123@mail.com', 13, '2025-06-30 20:40:36', 1),
(105, '::1', 'test123@mail.com', 13, '2025-06-30 20:41:37', 1),
(106, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-02 08:16:28', 1),
(107, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-02 18:44:48', 1),
(108, '::1', 'abdulrohmanhoerudin@gmail.com', NULL, '2025-07-03 09:17:06', 0),
(109, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-03 09:17:16', 1),
(110, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-05 21:10:44', 1),
(111, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-06 07:33:00', 1),
(112, '::1', 'abdulrohmanhoerudin@gmail.com', NULL, '2025-07-06 12:31:05', 0),
(113, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-06 12:31:18', 1),
(114, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-06 17:27:32', 1),
(115, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-07 10:40:27', 1),
(116, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-09 19:35:03', 1),
(117, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-09 20:32:07', 1),
(118, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-14 08:58:54', 1),
(119, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-14 20:01:05', 1),
(120, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-14 20:18:41', 1),
(121, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-14 21:46:00', 1),
(122, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-15 08:28:04', 1),
(123, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-18 14:50:57', 1),
(124, '::1', 'abdulrohman@gmail.ccom', NULL, '2025-07-18 22:27:11', 0),
(125, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-18 22:27:19', 1),
(126, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-19 20:05:29', 1),
(127, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-20 09:05:38', 1),
(128, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-21 09:26:20', 1),
(129, '::1', 'abdulrohmanhoerudin@gmail.com', NULL, '2025-07-21 14:51:02', 0),
(130, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-21 14:51:11', 1),
(131, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-25 12:30:22', 1),
(132, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-26 09:28:49', 1),
(133, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-26 09:30:17', 1),
(134, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-26 09:31:10', 1),
(135, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-26 17:07:19', 1),
(136, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-26 17:16:20', 1),
(137, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-26 17:31:25', 1),
(138, '::1', 'udin234@gmail.com', 25, '2025-07-26 17:51:17', 0),
(139, '::1', 'udin234@gmail.com', 25, '2025-07-26 17:52:00', 0),
(140, '::1', 'moelarangga@gmail.com', NULL, '2025-07-26 17:52:35', 0),
(141, '::1', 'udin234@gmail.com', 25, '2025-07-26 17:53:31', 0),
(142, '::1', 'test@gmail.com', NULL, '2025-07-26 17:55:16', 0),
(143, '::1', 'test@gmail.com', NULL, '2025-07-26 17:55:40', 0),
(144, '::1', 'test@gmail.com', NULL, '2025-07-26 17:56:08', 0),
(145, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-26 17:56:20', 1),
(146, '::1', 'test12345', NULL, '2025-07-26 17:57:08', 0),
(147, '::1', 'test@mail.com', 18, '2025-07-26 17:57:30', 1),
(148, '::1', 'test@mail.com', 18, '2025-07-26 17:57:52', 1),
(149, '::1', 'rangga', NULL, '2025-07-26 17:58:17', 0),
(150, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-26 18:06:07', 1),
(151, '::1', 'puspaapriliyanti72@gmail.com', 31, '2025-07-26 18:23:42', 1),
(152, '::1', 'puspaapriliyanti72@gmail.com', 31, '2025-07-26 18:24:09', 1),
(153, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-26 18:27:30', 1),
(154, '::1', 'puspaap', NULL, '2025-07-26 18:55:16', 0),
(155, '::1', 'puspaapriliyanti72@gmail.com', NULL, '2025-07-26 18:55:36', 0),
(156, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-26 18:55:53', 1),
(157, '::1', 'puspaapriliyanti72@gmail.com', 31, '2025-07-26 18:56:39', 1),
(158, '::1', 'puspaapriliyanti72@gmail.com', 31, '2025-07-26 18:57:19', 1),
(159, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-28 10:28:44', 1),
(160, '::1', 'udin1234478', NULL, '2025-07-28 10:34:54', 0),
(161, '::1', 'test1234@mail.com', 35, '2025-07-28 10:36:08', 1),
(162, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-28 10:41:54', 1),
(163, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-28 11:05:54', 1),
(164, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-28 14:52:39', 1),
(165, '::1', 'abdulrohmanhoerudin@gmail.com', NULL, '2025-07-28 14:58:09', 0),
(166, '::1', 'abdulrohmanhoerudin@gmail.com', NULL, '2025-07-28 14:58:22', 0),
(167, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-28 14:58:41', 1),
(168, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-28 15:47:53', 1),
(169, '::1', 'test1234@mail.com', 35, '2025-07-28 15:49:03', 1),
(170, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-28 15:58:46', 1),
(171, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-29 07:27:15', 1),
(172, '::1', 'test121@mail.com', NULL, '2025-07-29 09:15:55', 0),
(173, '::1', 'test121', NULL, '2025-07-29 09:16:43', 0),
(174, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-29 09:16:52', 1),
(175, '::1', 'test190@gmail.com', NULL, '2025-07-29 09:19:21', 0),
(176, '::1', 'test190', NULL, '2025-07-29 09:20:06', 0),
(177, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-29 09:33:59', 1),
(178, '::1', 'test1900@gmail.com', NULL, '2025-07-29 09:34:51', 0),
(179, '::1', 'test1900@gmail.com', NULL, '2025-07-29 09:35:07', 0),
(180, '::1', 'test1900', NULL, '2025-07-29 09:35:46', 0),
(181, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-29 09:40:10', 1),
(182, '::1', 'test111', NULL, '2025-07-29 09:41:27', 0),
(183, '::1', 'test111', NULL, '2025-07-29 09:41:36', 0),
(184, '::1', 'test111', NULL, '2025-07-29 09:49:45', 0),
(185, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-29 09:50:02', 1),
(186, '::1', 'test1111@mail.com', 47, '2025-07-29 09:51:31', 1),
(187, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-29 09:59:36', 1),
(188, '::1', 'test1111@mail.com', 47, '2025-07-29 11:47:30', 1),
(189, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-29 12:23:58', 1),
(190, '::1', 'test122', NULL, '2025-07-29 13:16:58', 0),
(191, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-29 13:17:20', 1),
(192, '::1', 'test122@mail.com', 48, '2025-07-29 13:17:49', 1),
(193, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-29 13:19:55', 1),
(194, '::1', 'test1111@mail.com', 47, '2025-07-29 14:40:11', 1),
(195, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-29 14:40:43', 1),
(196, '::1', 'test1221@mail.com', 49, '2025-07-29 14:48:55', 1),
(197, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-29 14:49:27', 1),
(198, '::1', 'test11134@gmail.com', 54, '2025-07-29 16:19:22', 1),
(199, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-29 16:19:52', 1),
(200, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-30 07:07:59', 1),
(201, '::1', 'test11134@gmail.com', 54, '2025-07-30 08:49:05', 1),
(202, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-07-30 08:49:35', 1),
(203, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-08-01 06:16:23', 1),
(204, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-08-01 06:19:46', 1),
(205, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-08-01 06:43:10', 1),
(206, '::1', 'test1113412121@gmail.com', 56, '2025-08-01 07:00:45', 1),
(207, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-08-01 07:02:22', 1),
(208, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-08-01 09:07:07', 1),
(209, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-08-01 13:38:10', 1),
(210, '::1', 'test1@gmail.com', 58, '2025-08-01 13:48:41', 1),
(211, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-08-01 13:49:50', 1),
(212, '::1', 'test1@gmail.com', 58, '2025-08-01 13:52:36', 1),
(213, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-08-01 13:53:13', 1),
(214, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-08-01 14:02:51', 1),
(215, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-08-01 17:56:17', 1),
(216, '::1', 'test1@gmail.com', 58, '2025-08-01 17:56:45', 1),
(217, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-08-01 17:57:25', 1),
(218, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-08-01 18:00:01', 1),
(219, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-08-01 22:58:56', 1),
(220, '::1', 'test11211212221@gmail.com', 71, '2025-08-01 22:59:31', 1),
(221, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-08-01 23:03:36', 1),
(222, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-08-01 23:04:51', 1),
(223, '::1', 'test11211212221@gmail.com', 71, '2025-08-01 23:05:23', 1),
(224, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-08-01 23:05:49', 1),
(225, '::1', 'test11211212221@gmail.com', 71, '2025-08-02 00:40:45', 1),
(226, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-08-02 00:41:00', 1),
(227, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-08-02 05:54:10', 1),
(228, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-08-02 06:05:39', 1),
(229, '::1', 'Abdulrohmanhoerudin1231sds2@gmail.com', 74, '2025-08-02 08:29:48', 1),
(230, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-08-02 08:30:11', 1),
(231, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2025-08-02 12:55:55', 1),
(232, '::1', 'test11211212221@gmail.com', NULL, '2025-08-02 13:21:41', 0),
(233, '::1', 'test11211212221@gmail.com', 71, '2025-08-02 13:21:51', 1),
(234, '::1', 'ujang21214@gmail.com', 76, '2025-08-02 13:22:27', 1),
(235, '::1', 'ujang212145465@gmail.com', 77, '2025-08-02 13:23:19', 1),
(236, '::1', 'abdulrohmanhoerudin@gmail.com', NULL, '2026-12-19 16:07:24', 0),
(237, '::1', 'abdulrohmanhoerudin@gmail.com', NULL, '2026-12-19 17:40:49', 0),
(238, '::1', 'abdulrohmanhoerudin@gmail.com', NULL, '2026-12-19 17:41:06', 0),
(239, '::1', 'abdulrohmanhoerudin@gmail.com', NULL, '2026-12-19 17:41:28', 0),
(240, '::1', 'abdulrohmanhoerudin@gmail.com', NULL, '2026-12-19 17:41:28', 0),
(241, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2026-12-19 17:52:30', 1),
(242, '::1', 'abdulrohmanhoerudin@gmail.com', 2, '2026-12-19 17:53:01', 1),
(243, '::1', 'admin@gmail.com', 2, '2026-12-19 17:59:15', 1);

-- --------------------------------------------------------

--
-- Table structure for table `auth_permissions`
--

CREATE TABLE `auth_permissions` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `auth_reset_attempts`
--

CREATE TABLE `auth_reset_attempts` (
  `id` int(11) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `ip_address` varchar(255) NOT NULL,
  `user_agent` varchar(255) NOT NULL,
  `token` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `auth_tokens`
--

CREATE TABLE `auth_tokens` (
  `id` int(11) UNSIGNED NOT NULL,
  `selector` varchar(255) NOT NULL,
  `hashedValidator` varchar(255) NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `expires` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `auth_users_permissions`
--

CREATE TABLE `auth_users_permissions` (
  `user_id` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `permission_id` int(11) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2017-11-20-223112', 'Myth\\Auth\\Database\\Migrations\\CreateAuthTables', 'default', 'Myth\\Auth', 1693078149, 1),
(2, '2023-05-26-024617', 'App\\Database\\Migrations\\AddSuperadminField', 'default', 'App', 1693078149, 1);

-- --------------------------------------------------------

--
-- Table structure for table `tb_kehadiran`
--

CREATE TABLE `tb_kehadiran` (
  `id_kehadiran` int(11) NOT NULL,
  `kehadiran` enum('Hadir','Sakit','Izin','Tanpa keterangan') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_kehadiran`
--

INSERT INTO `tb_kehadiran` (`id_kehadiran`, `kehadiran`) VALUES
(1, 'Hadir'),
(2, 'Sakit'),
(3, 'Izin'),
(4, 'Tanpa keterangan');

-- --------------------------------------------------------

--
-- Table structure for table `tb_kelas`
--

CREATE TABLE `tb_kelas` (
  `id_kelas` int(11) NOT NULL,
  `kelas` varchar(255) NOT NULL,
  `jurusan` enum('TKR','TKJ','TPM','tpm') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_kelas`
--

INSERT INTO `tb_kelas` (`id_kelas`, `kelas`, `jurusan`) VALUES
(1, 'X', 'TKR'),
(2, 'X', 'TKJ'),
(3, 'X', 'TPM'),
(4, 'XI', 'TKR'),
(5, 'XI', 'TKJ'),
(6, 'XI', 'TPM'),
(17, 'XII', 'TKR'),
(18, 'XII', 'TKJ'),
(19, 'XII', 'TPM');

-- --------------------------------------------------------

--
-- Table structure for table `tb_orangtua`
--

CREATE TABLE `tb_orangtua` (
  `id` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `nama_orangtua` varchar(100) NOT NULL,
  `nik` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_orangtua`
--

INSERT INTO `tb_orangtua` (`id`, `id_user`, `nama_orangtua`, `nik`, `created_at`, `updated_at`) VALUES
(34, 72, 'ujang', '0987890987890987', '2025-08-02 00:32:10', '2025-08-02 00:32:10'),
(36, 74, 'ujang', '2367453724521345', '2025-08-02 08:29:00', '2025-08-02 08:29:00');

-- --------------------------------------------------------

--
-- Table structure for table `tb_presensi_siswa`
--

CREATE TABLE `tb_presensi_siswa` (
  `id_presensi` int(11) NOT NULL,
  `id_siswa` int(11) NOT NULL,
  `id_kelas` int(11) DEFAULT NULL,
  `tanggal` date NOT NULL,
  `jam_masuk` time DEFAULT NULL,
  `jam_keluar` time DEFAULT NULL,
  `id_kehadiran` int(11) NOT NULL,
  `keterangan` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tb_siswa`
--

CREATE TABLE `tb_siswa` (
  `id_siswa` int(11) NOT NULL,
  `nis` varchar(16) NOT NULL,
  `nama_siswa` varchar(255) NOT NULL,
  `id_kelas` int(11) NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `no_hp` varchar(32) NOT NULL,
  `unique_code` varchar(64) NOT NULL,
  `id_orangtua` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tb_surat`
--

CREATE TABLE `tb_surat` (
  `id` int(11) NOT NULL,
  `id_siswa` int(11) NOT NULL,
  `id_orangtua` int(11) DEFAULT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `alasan` text NOT NULL,
  `file_surat` varchar(255) DEFAULT NULL,
  `status` enum('pending','disetujui','ditolak') DEFAULT 'pending',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) UNSIGNED NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `username` varchar(30) NOT NULL,
  `is_superadmin` tinyint(1) NOT NULL DEFAULT 0,
  `password_hash` varchar(255) NOT NULL,
  `reset_hash` varchar(255) DEFAULT NULL,
  `reset_at` datetime DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL,
  `activate_hash` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `status_message` varchar(255) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 0,
  `force_pass_reset` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `username`, `is_superadmin`, `password_hash`, `reset_hash`, `reset_at`, `reset_expires`, `activate_hash`, `status`, `status_message`, `active`, `force_pass_reset`, `created_at`, `updated_at`, `deleted_at`) VALUES
(2, 'admin@gmail.com', 'abdul rohman hoerudin', 1, '$2y$10$8UXF/EkBUHFiEZtD2lbb9u/Zj7grKjck.qehu4X1ryouLFFXexrZe', NULL, NULL, NULL, NULL, 'active', NULL, 1, 0, NULL, '2026-12-19 17:53:51', NULL),
(76, 'walikelas@gmail.com', 'walikelas', 2, '$2y$10$A5wW4RkB.4OFiIyxAGdqbO.GUiZAtQNEn5pr1eMnz5nVZV5B2IkG.', NULL, NULL, NULL, NULL, 'active', NULL, 1, 0, '2025-08-02 13:00:26', '2026-12-19 17:56:40', NULL),
(77, 'kepalasekolah@gmail.com', 'kepala sekolah', 3, '$2y$10$sPXgzb0/h1TeGkoGd/My1eRant.RdsfdKy4As7vxIp3IzLayxuuZC', NULL, NULL, NULL, NULL, 'active', NULL, 1, 0, '2025-08-02 13:01:01', '2026-12-19 17:57:28', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `auth_activation_attempts`
--
ALTER TABLE `auth_activation_attempts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `auth_groups`
--
ALTER TABLE `auth_groups`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `auth_groups_permissions`
--
ALTER TABLE `auth_groups_permissions`
  ADD KEY `auth_groups_permissions_permission_id_foreign` (`permission_id`),
  ADD KEY `group_id_permission_id` (`group_id`,`permission_id`);

--
-- Indexes for table `auth_groups_users`
--
ALTER TABLE `auth_groups_users`
  ADD KEY `auth_groups_users_user_id_foreign` (`user_id`),
  ADD KEY `group_id_user_id` (`group_id`,`user_id`);

--
-- Indexes for table `auth_logins`
--
ALTER TABLE `auth_logins`
  ADD PRIMARY KEY (`id`),
  ADD KEY `email` (`email`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `auth_permissions`
--
ALTER TABLE `auth_permissions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `auth_reset_attempts`
--
ALTER TABLE `auth_reset_attempts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `auth_tokens`
--
ALTER TABLE `auth_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `auth_tokens_user_id_foreign` (`user_id`),
  ADD KEY `selector` (`selector`);

--
-- Indexes for table `auth_users_permissions`
--
ALTER TABLE `auth_users_permissions`
  ADD KEY `auth_users_permissions_permission_id_foreign` (`permission_id`),
  ADD KEY `user_id_permission_id` (`user_id`,`permission_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_kehadiran`
--
ALTER TABLE `tb_kehadiran`
  ADD PRIMARY KEY (`id_kehadiran`);

--
-- Indexes for table `tb_kelas`
--
ALTER TABLE `tb_kelas`
  ADD PRIMARY KEY (`id_kelas`);

--
-- Indexes for table `tb_orangtua`
--
ALTER TABLE `tb_orangtua`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id_user` (`id_user`),
  ADD UNIQUE KEY `nik_unique` (`nik`);

--
-- Indexes for table `tb_presensi_siswa`
--
ALTER TABLE `tb_presensi_siswa`
  ADD PRIMARY KEY (`id_presensi`),
  ADD KEY `id_siswa` (`id_siswa`),
  ADD KEY `id_kehadiran` (`id_kehadiran`),
  ADD KEY `id_kelas` (`id_kelas`),
  ADD KEY `idx_id_siswa` (`id_siswa`),
  ADD KEY `idx_tanggal` (`tanggal`);

--
-- Indexes for table `tb_siswa`
--
ALTER TABLE `tb_siswa`
  ADD PRIMARY KEY (`id_siswa`),
  ADD UNIQUE KEY `unique_code` (`unique_code`),
  ADD KEY `id_kelas` (`id_kelas`),
  ADD KEY `idx_unique_code` (`unique_code`),
  ADD KEY `fk_id_orangtua` (`id_orangtua`);

--
-- Indexes for table `tb_surat`
--
ALTER TABLE `tb_surat`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_surat_kelas` (`id_siswa`),
  ADD KEY `fk_surat_orangtua` (`id_orangtua`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `username_2` (`username`),
  ADD UNIQUE KEY `username_3` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `email_2` (`email`),
  ADD UNIQUE KEY `email_3` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `auth_activation_attempts`
--
ALTER TABLE `auth_activation_attempts`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `auth_groups`
--
ALTER TABLE `auth_groups`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `auth_logins`
--
ALTER TABLE `auth_logins`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=244;

--
-- AUTO_INCREMENT for table `auth_permissions`
--
ALTER TABLE `auth_permissions`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `auth_reset_attempts`
--
ALTER TABLE `auth_reset_attempts`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `auth_tokens`
--
ALTER TABLE `auth_tokens`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tb_kehadiran`
--
ALTER TABLE `tb_kehadiran`
  MODIFY `id_kehadiran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tb_kelas`
--
ALTER TABLE `tb_kelas`
  MODIFY `id_kelas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `tb_orangtua`
--
ALTER TABLE `tb_orangtua`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `tb_presensi_siswa`
--
ALTER TABLE `tb_presensi_siswa`
  MODIFY `id_presensi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `tb_siswa`
--
ALTER TABLE `tb_siswa`
  MODIFY `id_siswa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tb_surat`
--
ALTER TABLE `tb_surat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=78;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `auth_groups_permissions`
--
ALTER TABLE `auth_groups_permissions`
  ADD CONSTRAINT `auth_groups_permissions_group_id_foreign` FOREIGN KEY (`group_id`) REFERENCES `auth_groups` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `auth_groups_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `auth_permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `auth_groups_users`
--
ALTER TABLE `auth_groups_users`
  ADD CONSTRAINT `auth_groups_users_group_id_foreign` FOREIGN KEY (`group_id`) REFERENCES `auth_groups` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `auth_groups_users_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `auth_tokens`
--
ALTER TABLE `auth_tokens`
  ADD CONSTRAINT `auth_tokens_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `auth_users_permissions`
--
ALTER TABLE `auth_users_permissions`
  ADD CONSTRAINT `auth_users_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `auth_permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `auth_users_permissions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tb_presensi_siswa`
--
ALTER TABLE `tb_presensi_siswa`
  ADD CONSTRAINT `tb_presensi_siswa_ibfk_2` FOREIGN KEY (`id_kehadiran`) REFERENCES `tb_kehadiran` (`id_kehadiran`),
  ADD CONSTRAINT `tb_presensi_siswa_ibfk_3` FOREIGN KEY (`id_siswa`) REFERENCES `tb_siswa` (`id_siswa`) ON DELETE CASCADE,
  ADD CONSTRAINT `tb_presensi_siswa_ibfk_4` FOREIGN KEY (`id_kelas`) REFERENCES `tb_kelas` (`id_kelas`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `tb_siswa`
--
ALTER TABLE `tb_siswa`
  ADD CONSTRAINT `fk_id_orangtua` FOREIGN KEY (`id_orangtua`) REFERENCES `tb_orangtua` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `tb_siswa_ibfk_1` FOREIGN KEY (`id_kelas`) REFERENCES `tb_kelas` (`id_kelas`);

--
-- Constraints for table `tb_surat`
--
ALTER TABLE `tb_surat`
  ADD CONSTRAINT `fk_surat_kelas` FOREIGN KEY (`id_siswa`) REFERENCES `tb_siswa` (`id_siswa`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_surat_orangtua` FOREIGN KEY (`id_orangtua`) REFERENCES `tb_orangtua` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_surat_siswa` FOREIGN KEY (`id_siswa`) REFERENCES `tb_siswa` (`id_siswa`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
