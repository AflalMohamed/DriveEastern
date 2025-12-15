-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 15, 2025 at 05:06 AM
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
-- Database: `drive_eastern`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_log`
--

CREATE TABLE `activity_log` (
  `id` int(11) NOT NULL,
  `activity_desc` varchar(255) NOT NULL,
  `timestamp` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_log`
--

INSERT INTO `activity_log` (`id`, `activity_desc`, `timestamp`) VALUES
(1, 'Viewed user list', '2025-05-31 21:19:20');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `submitted_at` datetime NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `submitted_at`, `created_at`) VALUES
(13, 'aflal', 'mohamedaflal154@gmail.com', 'Iyoob Muhammathu Aflal', 'Your Driver is very slow', '2025-10-17 09:51:34', '2025-10-17 04:21:34');

-- --------------------------------------------------------

--
-- Table structure for table `driver_locations`
--

CREATE TABLE `driver_locations` (
  `driver_id` int(11) NOT NULL,
  `latitude` decimal(10,8) NOT NULL,
  `longitude` decimal(11,8) NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `driver_locations`
--

INSERT INTO `driver_locations` (`driver_id`, `latitude`, `longitude`, `updated_at`) VALUES
(11, 7.78560351, 81.60440862, '2025-10-17 10:44:54'),
(13, 6.92707860, 79.86124300, '2025-10-11 09:09:13');

-- --------------------------------------------------------

--
-- Table structure for table `driver_status`
--

CREATE TABLE `driver_status` (
  `driver_id` int(11) NOT NULL,
  `is_available` tinyint(1) NOT NULL DEFAULT 1,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `driver_status`
--

INSERT INTO `driver_status` (`driver_id`, `is_available`, `updated_at`) VALUES
(11, 1, '2025-10-17 05:14:57'),
(13, 1, '2025-10-11 03:39:18'),
(17, 1, '2025-10-18 13:54:04');

-- --------------------------------------------------------

--
-- Table structure for table `fare_price`
--

CREATE TABLE `fare_price` (
  `id` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `fare_price`
--

INSERT INTO `fare_price` (`id`, `price`) VALUES
(1, 100.00);

-- --------------------------------------------------------

--
-- Table structure for table `fare_settings`
--

CREATE TABLE `fare_settings` (
  `id` int(11) NOT NULL,
  `base_fare` decimal(10,2) NOT NULL DEFAULT 100.00,
  `per_km_rate` decimal(10,2) NOT NULL DEFAULT 10.00,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `fare_per_km` float NOT NULL DEFAULT 60,
  `minimum_fare` float NOT NULL DEFAULT 100
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `fare_settings`
--

INSERT INTO `fare_settings` (`id`, `base_fare`, `per_km_rate`, `updated_at`, `fare_per_km`, `minimum_fare`) VALUES
(1, 150.00, 1.00, '2025-05-31 07:45:30', 60, 100);

-- --------------------------------------------------------

--
-- Table structure for table `live_locations`
--

CREATE TABLE `live_locations` (
  `user_id` int(11) NOT NULL,
  `role` enum('driver','passenger') NOT NULL,
  `latitude` double NOT NULL,
  `longitude` double NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `logs`
--

CREATE TABLE `logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `ride_id` int(11) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `is_read` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `ride_id`, `message`, `created_at`, `is_read`) VALUES
(1, 5, NULL, 'New ride requested from batticaloa to kiran. Fare: Rs.960', '2025-06-08 09:05:19', 0),
(2, 8, NULL, 'New ride requested from batticaloa to kiran. Fare: Rs.960', '2025-06-08 09:05:19', 0),
(3, 9, NULL, 'New ride requested from batticaloa to kiran. Fare: Rs.960', '2025-06-08 09:05:19', 0),
(4, 5, NULL, 'New ride requested from aaryampathy to aarayampathy. Fare: Rs.120', '2025-06-08 09:08:23', 0),
(5, 8, NULL, 'New ride requested from aaryampathy to aarayampathy. Fare: Rs.120', '2025-06-08 09:08:23', 0),
(6, 9, NULL, 'New ride requested from aaryampathy to aarayampathy. Fare: Rs.120', '2025-06-08 09:08:23', 0),
(7, 5, NULL, 'New ride requested from eravur to batticaloa. Fare: Rs.600', '2025-06-08 09:16:24', 0),
(8, 8, NULL, 'New ride requested from eravur to batticaloa. Fare: Rs.600', '2025-06-08 09:16:24', 0),
(9, 9, NULL, 'New ride requested from eravur to batticaloa. Fare: Rs.600', '2025-06-08 09:16:24', 0),
(10, 1, NULL, 'New ride requested from batticaloa to eravur. Fare: Rs.720', '2025-06-08 09:31:31', 0),
(11, 5, NULL, 'New ride requested from batticaloa to eravur. Fare: Rs.720', '2025-06-08 09:31:31', 0),
(12, 8, NULL, 'New ride requested from batticaloa to eravur. Fare: Rs.720', '2025-06-08 09:31:31', 0),
(13, 9, NULL, 'New ride requested from batticaloa to eravur. Fare: Rs.720', '2025-06-08 09:31:31', 0),
(14, 1, NULL, 'New ride requested from batticaloa to batticaloa. Fare: Rs.120', '2025-06-08 09:34:16', 0),
(15, 5, NULL, 'New ride requested from batticaloa to batticaloa. Fare: Rs.120', '2025-06-08 09:34:16', 0),
(16, 8, NULL, 'New ride requested from batticaloa to batticaloa. Fare: Rs.120', '2025-06-08 09:34:16', 0),
(17, 9, NULL, 'New ride requested from batticaloa to batticaloa. Fare: Rs.120', '2025-06-08 09:34:16', 0),
(18, 1, NULL, 'New ride: aaryampathy to kiran – Rs.1080', '2025-06-27 08:17:13', 0),
(19, 5, NULL, 'New ride: aaryampathy to kiran – Rs.1080', '2025-06-27 08:17:13', 0),
(20, 8, NULL, 'New ride: aaryampathy to kiran – Rs.1080', '2025-06-27 08:17:13', 0),
(21, 9, NULL, 'New ride: aaryampathy to kiran – Rs.1080', '2025-06-27 08:17:13', 0),
(22, 1, NULL, 'New ride requested from aaryampathy to eravur. Fare: Rs.210', '2025-06-27 08:27:33', 0),
(23, 5, NULL, 'New ride requested from aaryampathy to eravur. Fare: Rs.210', '2025-06-27 08:27:33', 0),
(24, 8, NULL, 'New ride requested from aaryampathy to eravur. Fare: Rs.210', '2025-06-27 08:27:33', 0),
(25, 9, NULL, 'New ride requested from aaryampathy to eravur. Fare: Rs.210', '2025-06-27 08:27:33', 0),
(26, 1, NULL, 'New ride requested from kalmunai to pottuvil. Fare: Rs.1400', '2025-06-27 08:28:30', 0),
(27, 5, NULL, 'New ride requested from kalmunai to pottuvil. Fare: Rs.1400', '2025-06-27 08:28:30', 0),
(28, 8, NULL, 'New ride requested from kalmunai to pottuvil. Fare: Rs.1400', '2025-06-27 08:28:30', 0),
(29, 9, NULL, 'New ride requested from kalmunai to pottuvil. Fare: Rs.1400', '2025-06-27 08:28:30', 0),
(30, 11, NULL, 'New ride requested from eravur to batticaloa. Fare: Rs.1200', '2025-06-27 08:33:00', 0),
(31, 13, NULL, 'New ride requested from eravur to batticaloa. Fare: Rs.1200', '2025-06-27 08:33:00', 0),
(32, 11, NULL, 'New ride request from batticaloa to kiran. Fare: Rs.2000. Ride ID: 37', '2025-06-27 08:38:28', 0),
(33, 13, NULL, 'New ride request from batticaloa to kiran. Fare: Rs.2000. Ride ID: 37', '2025-06-27 08:38:28', 0),
(34, 11, NULL, 'New ride request from aaryampathy to kiran. Fare: Rs.3000. Ride ID: 38', '2025-06-27 09:16:12', 0),
(35, 13, NULL, 'New ride request from aaryampathy to kiran. Fare: Rs.3000. Ride ID: 38', '2025-06-27 09:16:12', 0),
(36, 11, NULL, 'New ride request from batticaloa to kiran. Fare: Rs.2000. Ride ID: 39', '2025-06-28 09:36:28', 0),
(37, 13, NULL, 'New ride request from batticaloa to kiran. Fare: Rs.2000. Ride ID: 39', '2025-06-28 09:36:28', 0),
(38, 11, NULL, 'New ride request from batticaloa to kattankudy. Fare: Rs.800. Ride ID: 40', '2025-07-05 10:20:45', 0),
(39, 13, NULL, 'New ride request from batticaloa to kattankudy. Fare: Rs.800. Ride ID: 40', '2025-07-05 10:20:45', 0),
(40, 11, NULL, 'New ride request from eravur to batticaloa. Fare: Rs.1200. Ride ID: 41', '2025-07-19 21:49:57', 0),
(41, 13, NULL, 'New ride request from eravur to batticaloa. Fare: Rs.1200. Ride ID: 41', '2025-07-19 21:49:57', 0),
(42, 11, NULL, 'New ride request from D. R. Wijewardene Mawatha, Suduwella, Slave Island, Colombo, Colombo District, Western Province, 00200, Sri Lanka to Batticaloa, Batticaloa District, Eastern Province, 30300, Sri Lanka. Fare: Rs.21569. Ride ID: 42', '2025-08-07 10:37:35', 0),
(43, 13, NULL, 'New ride request from D. R. Wijewardene Mawatha, Suduwella, Slave Island, Colombo, Colombo District, Western Province, 00200, Sri Lanka to Batticaloa, Batticaloa District, Eastern Province, 30300, Sri Lanka. Fare: Rs.21569. Ride ID: 42', '2025-08-07 10:37:35', 0),
(44, 11, NULL, 'New ride request from your location to Eravur, AA015, Chenkalady, Batticaloa District, Eastern Province, 30300, Sri Lanka. Fare: Rs.21389. Ride ID: 43', '2025-08-07 10:40:01', 0),
(45, 13, NULL, 'New ride request from your location to Eravur, AA015, Chenkalady, Batticaloa District, Eastern Province, 30300, Sri Lanka. Fare: Rs.21389. Ride ID: 43', '2025-08-07 10:40:01', 0),
(46, 11, NULL, 'New ride request from D. R. Wijewardene Mawatha, Suduwella, Slave Island, Colombo, Colombo District, Western Province, 00200, Sri Lanka to Eravur, Boundary Road, Chenkalady, Batticaloa District, Eastern Province, 30300, Sri Lanka. Fare: Rs.21464. Ride ID: 44', '2025-08-07 10:56:43', 0),
(47, 13, NULL, 'New ride request from D. R. Wijewardene Mawatha, Suduwella, Slave Island, Colombo, Colombo District, Western Province, 00200, Sri Lanka to Eravur, Boundary Road, Chenkalady, Batticaloa District, Eastern Province, 30300, Sri Lanka. Fare: Rs.21464. Ride ID: 44', '2025-08-07 10:56:43', 0),
(48, 11, NULL, 'New ride request from Maccamadi Road, Chenkalady, Batticaloa District, Eastern Province, 30300, Sri Lanka to Batticaloa District, Eastern Province, Sri Lanka. Fare: Rs.848. Ride ID: 45', '2025-08-07 11:10:07', 0),
(49, 13, NULL, 'New ride request from Maccamadi Road, Chenkalady, Batticaloa District, Eastern Province, 30300, Sri Lanka to Batticaloa District, Eastern Province, Sri Lanka. Fare: Rs.848. Ride ID: 45', '2025-08-07 11:10:07', 0),
(50, 11, NULL, 'New ride request from D. R. Wijewardene Mawatha, Suduwella, Slave Island, Colombo, Colombo District, Western Province, 00200, Sri Lanka to Eravur, AA015, Chenkalady, Batticaloa District, Eastern Province, 30300, Sri Lanka. Fare: Rs.21389. Ride ID: 46', '2025-08-07 11:12:16', 0),
(51, 13, NULL, 'New ride request from D. R. Wijewardene Mawatha, Suduwella, Slave Island, Colombo, Colombo District, Western Province, 00200, Sri Lanka to Eravur, AA015, Chenkalady, Batticaloa District, Eastern Province, 30300, Sri Lanka. Fare: Rs.21389. Ride ID: 46', '2025-08-07 11:12:16', 0),
(52, 11, NULL, 'New ride request from D. R. Wijewardene Mawatha, Suduwella, Slave Island, Colombo, Colombo District, Western Province, 00200, Sri Lanka to Eravur, AA015, Chenkalady, Batticaloa District, Eastern Province, 30300, Sri Lanka. Fare: Rs.21389. Ride ID: 47', '2025-08-07 11:14:15', 0),
(53, 13, NULL, 'New ride request from D. R. Wijewardene Mawatha, Suduwella, Slave Island, Colombo, Colombo District, Western Province, 00200, Sri Lanka to Eravur, AA015, Chenkalady, Batticaloa District, Eastern Province, 30300, Sri Lanka. Fare: Rs.21389. Ride ID: 47', '2025-08-07 11:14:15', 0),
(54, 11, NULL, 'New ride request from Eravur, Boundary Road, Chenkalady, Batticaloa District, Eastern Province, 30300, Sri Lanka to Batticaloa District, Eastern Province, Sri Lanka. Fare: Rs.785. Ride ID: 48', '2025-09-01 11:06:54', 0),
(55, 13, NULL, 'New ride request from Eravur, Boundary Road, Chenkalady, Batticaloa District, Eastern Province, 30300, Sri Lanka to Batticaloa District, Eastern Province, Sri Lanka. Fare: Rs.785. Ride ID: 48', '2025-09-01 11:06:54', 0),
(56, 11, NULL, 'New ride request: Eravur, Boundary Road, Chenkalady, Batticaloa District, Eastern Province, 30300, Sri Lanka → Valaichenai Harbour, Kalkudah Road, Oddamavadi, Valaichchenai, Batticaloa District, Eastern Province, 30400, Sri Lanka. Fare Rs.1766. Ride ID 49', '2025-09-01 11:48:33', 0),
(57, 13, NULL, 'New ride request: Eravur, Boundary Road, Chenkalady, Batticaloa District, Eastern Province, 30300, Sri Lanka → Valaichenai Harbour, Kalkudah Road, Oddamavadi, Valaichchenai, Batticaloa District, Eastern Province, 30400, Sri Lanka. Fare Rs.1766. Ride ID 49', '2025-09-01 11:48:33', 0),
(58, 11, NULL, 'New ride request: Royal Colombo Golf Club, Model Farm Road, Gothamipura, Narahenpita, Colombo, Colombo District, Western Province, 00800, Sri Lanka → Station Road, Batticaloa, Manmunai North DS Division, Batticaloa District, Eastern Province, 30100, Sri Lanka. Fare Rs.21928.', '2025-09-28 09:09:30', 0),
(59, 13, NULL, 'New ride request: Royal Colombo Golf Club, Model Farm Road, Gothamipura, Narahenpita, Colombo, Colombo District, Western Province, 00800, Sri Lanka → Station Road, Batticaloa, Manmunai North DS Division, Batticaloa District, Eastern Province, 30100, Sri Lanka. Fare Rs.21928.', '2025-09-28 09:09:30', 0),
(60, 11, NULL, 'New ride request: Lat 6.90749, Lng 79.88511 → Lat 7.76029, Lng 81.62785. Fare Rs.21432.', '2025-09-28 10:21:42', 0),
(61, 13, NULL, 'New ride request: Lat 6.90749, Lng 79.88511 → Lat 7.76029, Lng 81.62785. Fare Rs.21432.', '2025-09-28 10:21:42', 0),
(62, 11, NULL, 'New ride request from Lat:6.9358,Lon:79.8588 to Lat:6.9307,Lon:79.8941. Fare: Rs.390. Ride ID: 52', '2025-10-10 09:48:51', 0),
(63, 13, NULL, 'New ride request from Lat:6.9358,Lon:79.8588 to Lat:6.9307,Lon:79.8941. Fare: Rs.390. Ride ID: 52', '2025-10-10 09:48:51', 0),
(64, 11, 5, 'New ride request from passenger ID 12', '2025-10-10 10:38:51', 0),
(65, 13, 5, 'New ride request from passenger ID 12', '2025-10-10 10:38:51', 0),
(66, 11, 6, 'New ride request from passenger ID 12', '2025-10-10 19:45:10', 0),
(67, 13, 6, 'New ride request from passenger ID 12', '2025-10-10 19:45:10', 0),
(68, 11, 7, 'New ride request from passenger ID 12', '2025-10-11 09:09:03', 0),
(69, 13, 7, 'New ride request from passenger ID 12', '2025-10-11 09:09:03', 0),
(70, 11, 8, 'New ride request from passenger ID 12', '2025-10-11 09:12:15', 0),
(71, 13, 8, 'New ride request from passenger ID 12', '2025-10-11 09:12:15', 0),
(72, 11, 9, 'New ride request from passenger ID 12', '2025-10-11 11:17:48', 0),
(73, 13, 9, 'New ride request from passenger ID 12', '2025-10-11 11:17:48', 0),
(74, 11, 10, 'New ride request from passenger ID 12', '2025-10-11 11:21:50', 0),
(75, 13, 10, 'New ride request from passenger ID 12', '2025-10-11 11:21:50', 0),
(76, 11, 11, 'New ride request from passenger ID 12', '2025-10-11 13:44:26', 0),
(77, 13, 11, 'New ride request from passenger ID 12', '2025-10-11 13:44:26', 0),
(78, 11, 12, 'New ride request from passenger ID 12', '2025-10-11 13:44:56', 0),
(79, 13, 12, 'New ride request from passenger ID 12', '2025-10-11 13:44:56', 0),
(80, 11, 13, 'New ride request from passenger ID 12', '2025-10-17 10:11:51', 0),
(81, 13, 13, 'New ride request from passenger ID 12', '2025-10-17 10:11:51', 0),
(82, 11, 14, 'New ride request from passenger ID 12', '2025-10-17 10:37:35', 0),
(83, 13, 14, 'New ride request from passenger ID 12', '2025-10-17 10:37:35', 0),
(84, 11, 15, 'New ride request from passenger ID 12', '2025-10-18 19:44:31', 0),
(85, 13, 15, 'New ride request from passenger ID 12', '2025-10-18 19:44:31', 0),
(86, 17, 15, 'New ride request from passenger ID 12', '2025-10-18 19:44:31', 0);

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `passenger_id` int(11) NOT NULL,
  `driver_id` int(11) NOT NULL,
  `rating` tinyint(4) NOT NULL CHECK (`rating` between 1 and 5),
  `comment` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rides`
--

CREATE TABLE `rides` (
  `id` int(11) NOT NULL,
  `passenger_id` int(11) NOT NULL,
  `driver_id` int(11) DEFAULT NULL,
  `pickup_location` varchar(255) NOT NULL,
  `dropoff_location` varchar(255) NOT NULL,
  `pickup_lat` double DEFAULT NULL,
  `pickup_lon` double DEFAULT NULL,
  `dropoff_lat` double DEFAULT NULL,
  `dropoff_lon` double DEFAULT NULL,
  `status` enum('requested','accepted','completed','cancelled','rejected') DEFAULT 'requested',
  `fare` decimal(10,2) DEFAULT 0.00,
  `requested_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `accepted_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `cancellation_reason` varchar(255) DEFAULT NULL,
  `rejected_at` timestamp NULL DEFAULT NULL,
  `rating` tinyint(4) DEFAULT NULL,
  `review` text DEFAULT NULL,
  `driver_deleted` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rides`
--

INSERT INTO `rides` (`id`, `passenger_id`, `driver_id`, `pickup_location`, `dropoff_location`, `pickup_lat`, `pickup_lon`, `dropoff_lat`, `dropoff_lon`, `status`, `fare`, `requested_at`, `accepted_at`, `completed_at`, `cancelled_at`, `cancellation_reason`, `rejected_at`, `rating`, `review`, `driver_deleted`, `created_at`) VALUES
(6, 12, 11, 'D. R. Wijewardene Mawatha, Suduwella, Slave Island, Colombo, Colombo District, Western Province, 00200, Sri Lanka', 'Eravur, Boundary Road, Chenkalady, Batticaloa District, Eastern Province, 30300, Sri Lanka', 6.9270786, 79.861243, 7.7855975, 81.6044408, 'completed', 21460.00, '2025-10-10 14:15:10', '2025-10-10 14:16:14', '2025-10-10 14:19:00', NULL, NULL, NULL, 3, '', 0, '2025-10-10 14:15:10'),
(7, 12, 13, 'D. R. Wijewardene Mawatha, Suduwella, Slave Island, Colombo, Colombo District, Western Province, 00200, Sri Lanka', 'Eravur, Boundary Road, Chenkalady, Batticaloa District, Eastern Province, 30300, Sri Lanka', 6.9270786, 79.861243, 7.7855975, 81.6044408, 'completed', 100.00, '2025-10-11 03:39:03', '2025-10-11 03:39:13', '2025-10-11 03:39:18', NULL, NULL, NULL, NULL, NULL, 0, '2025-10-11 03:39:03'),
(8, 12, 11, 'D. R. Wijewardene Mawatha, Suduwella, Slave Island, Colombo, Colombo District, Western Province, 00200, Sri Lanka', 'Batticaloa District, Eastern Province, 30392, Sri Lanka', 6.9270786, 79.861243, 7.8381021, 81.5567533, 'completed', 100.00, '2025-10-11 03:42:15', '2025-10-11 03:47:18', '2025-10-11 03:47:23', NULL, NULL, NULL, 4, '', 0, '2025-10-11 03:42:15'),
(9, 12, NULL, 'D. R. Wijewardene Mawatha, Suduwella, Slave Island, Colombo, Colombo District, Western Province, 00200, Sri Lanka', 'Eravur, Boundary Road, Chenkalady, Batticaloa District, Eastern Province, 30300, Sri Lanka', 6.9270786, 79.861243, 7.7855975, 81.6044408, '', 21464.00, '2025-10-11 05:47:48', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2025-10-11 05:47:48'),
(10, 12, 11, 'D. R. Wijewardene Mawatha, Suduwella, Slave Island, Colombo, Colombo District, Western Province, 00200, Sri Lanka', 'Eravur, Boundary Road, Chenkalady, Batticaloa District, Eastern Province, 30300, Sri Lanka', 6.9270786, 79.861243, 7.7855975, 81.6044408, 'completed', 21464.00, '2025-10-11 05:51:50', '2025-10-11 05:52:05', '2025-10-11 05:52:17', NULL, NULL, NULL, 2, '', 0, '2025-10-11 05:51:50'),
(11, 12, 11, 'D. R. Wijewardene Mawatha, Suduwella, Slave Island, Colombo, Colombo District, Western Province, 00200, Sri Lanka', 'Eravur, Boundary Road, Chenkalady, Batticaloa District, Eastern Province, 30300, Sri Lanka', 6.9270786, 79.861243, 7.7855975, 81.6044408, '', 21464.00, '2025-10-11 08:14:26', '2025-10-11 08:15:25', NULL, NULL, NULL, NULL, NULL, NULL, 0, '2025-10-11 08:14:26'),
(12, 12, 11, 'D. R. Wijewardene Mawatha, Suduwella, Slave Island, Colombo, Colombo District, Western Province, 00200, Sri Lanka', 'Eravur, Boundary Road, Chenkalady, Batticaloa District, Eastern Province, 30300, Sri Lanka', 6.9270786, 79.861243, 7.7855975, 81.6044408, 'completed', 21464.00, '2025-10-11 08:14:56', '2025-10-11 08:15:31', '2025-10-11 08:16:48', NULL, NULL, NULL, 3, '', 0, '2025-10-11 08:14:56'),
(13, 12, 11, 'Eravur, Boundary Road, Chenkalady, Batticaloa District, Eastern Province, 30300, Sri Lanka', 'Mamangeswarar School, School Road, Batticaloa, Manmunai North DS Division, Batticaloa District, Eastern Province, 30100, Sri Lanka', 7.785603511157345, 81.6044086219449, 7.7356027, 81.6941956, '', 1135.00, '2025-10-17 04:41:51', '2025-10-17 04:46:40', NULL, NULL, NULL, NULL, NULL, NULL, 0, '2025-10-17 04:41:51'),
(14, 12, 11, 'D. R. Wijewardene Mawatha, Suduwella, Slave Island, Colombo, Colombo District, Western Province, 00200, Sri Lanka', 'Eravur, AA015, Chenkalady, Batticaloa District, Eastern Province, 30300, Sri Lanka', 6.9270786, 79.861243, 7.7782971, 81.6005575, 'completed', 21389.00, '2025-10-17 05:07:35', '2025-10-17 05:08:52', '2025-10-17 05:14:57', NULL, NULL, NULL, NULL, NULL, 0, '2025-10-17 05:07:35'),
(15, 12, NULL, 'Eravur, Boundary Road, Chenkalady, Batticaloa District, Eastern Province, 30300, Sri Lanka', 'Mamankam Pillaiyar Kovil Road, Batticaloa, Manmunai North DS Division, Batticaloa District, Eastern Province, 30100, Sri Lanka', 7.785603511157345, 81.6044086219449, 7.733955763569024, 81.69752883753974, 'requested', 1176.00, '2025-10-18 14:14:31', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2025-10-18 14:14:31');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('passenger','driver','admin') NOT NULL DEFAULT 'passenger',
  `phone` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `traccar_device_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `phone`, `created_at`, `traccar_device_id`) VALUES
(11, 'akeel', 'akl@gmail.com', '$2y$10$mdGzwTcupwybFRXdVXc99u8olN0wdvESYccDnO/nFavDY5/yKXmde', 'driver', '0778765786', '2025-06-27 03:00:04', NULL),
(12, 'Thamis', 'th@gmail.com', '$2y$10$.mrqTFZnIi91KeH5Hmy.V.AB4VE2TgzZfxHA7OuZ7bxr3hzSKGEXC', 'passenger', '0756543453', '2025-06-27 03:00:31', NULL),
(13, 'Issath', 'iss@gmail.com', '$2y$10$3Ujz7TP6Y7D1yocysAxYSexLvwHdhSFg4R1evgjwfDO5kM9LhujtS', 'driver', '0778965432', '2025-06-27 03:01:01', NULL),
(14, 'Natheer', 'natheer@gmail.com', '$2y$10$WLHjoVYnnzpaknjX/qYe1ecYwJjLr4xfYXJOLZKVVizq12f3KfpMW', 'passenger', '0778837847', '2025-07-19 16:19:37', NULL),
(15, 'Administrator', 'admin@gmail.com', '$2y$10$MMMQWl39KdADwi0SZWEIiuB6/0Ddw.7JOPLI30XMg1PYUJ4kls8sW', 'admin', '0770000000', '2025-10-10 03:26:11', NULL),
(16, 'Natheer1', 'Natheer1@gmail.com', '$2y$10$JRszUczo1FUTj1IOsO49ROSFH85ImsZcQwkxGnNoHxZKaT74cs.Qi', 'passenger', '0786347437', '2025-10-18 13:41:03', NULL),
(17, 'Sajith', 'Sajith@mail.com', '$2y$10$9O6flWzTSWJtAdlyvB3Rs.iNPdu9u8alGHkH1Pp5Qx0q7xOrItZdC', 'driver', '0775571573', '2025-10-18 13:54:04', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `driver_locations`
--
ALTER TABLE `driver_locations`
  ADD PRIMARY KEY (`driver_id`);

--
-- Indexes for table `driver_status`
--
ALTER TABLE `driver_status`
  ADD PRIMARY KEY (`driver_id`);

--
-- Indexes for table `fare_price`
--
ALTER TABLE `fare_price`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fare_settings`
--
ALTER TABLE `fare_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `live_locations`
--
ALTER TABLE `live_locations`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `logs`
--
ALTER TABLE `logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `passenger_id` (`passenger_id`),
  ADD KEY `driver_id` (`driver_id`);

--
-- Indexes for table `rides`
--
ALTER TABLE `rides`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_log`
--
ALTER TABLE `activity_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `fare_price`
--
ALTER TABLE `fare_price`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `fare_settings`
--
ALTER TABLE `fare_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `logs`
--
ALTER TABLE `logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=87;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rides`
--
ALTER TABLE `rides`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `driver_locations`
--
ALTER TABLE `driver_locations`
  ADD CONSTRAINT `driver_locations_ibfk_1` FOREIGN KEY (`driver_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `driver_status`
--
ALTER TABLE `driver_status`
  ADD CONSTRAINT `driver_status_ibfk_1` FOREIGN KEY (`driver_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `logs`
--
ALTER TABLE `logs`
  ADD CONSTRAINT `logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`passenger_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`driver_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
