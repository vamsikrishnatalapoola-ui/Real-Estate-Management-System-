-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 24, 2025 at 03:47 AM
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
-- Database: `real_estate`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `slot_start` datetime NOT NULL,
  `slot_end` datetime NOT NULL,
  `available_slots` int(11) NOT NULL DEFAULT 1,
  `booked_users` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `property_id` int(11) NOT NULL,
  `user_name` varchar(255) NOT NULL,
  `user_phone` varchar(20) NOT NULL,
  `booking_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `email` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `property_id`, `user_name`, `user_phone`, `booking_time`, `email`) VALUES
(18, 9, 'XYZ', '01520830512', '2025-02-18 07:41:57', 'xyz@gmail.com'),
(20, 12, 'asdf', '02378906543', '2025-02-22 05:34:19', 'asdf@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `telephone` varchar(15) NOT NULL,
  `email` varchar(255) NOT NULL,
  `demographic` text DEFAULT NULL,
  `budget` decimal(10,2) DEFAULT NULL,
  `plot_area` varchar(255) DEFAULT NULL,
  `requirements` text DEFAULT NULL,
  `date_met` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `properties`
--

CREATE TABLE `properties` (
  `id` int(11) NOT NULL,
  `property_name` varchar(255) NOT NULL,
  `property_price` decimal(10,2) NOT NULL,
  `address` varchar(255) NOT NULL,
  `type` varchar(50) NOT NULL,
  `furnished_status` enum('furnished','semi-furnished','unfurnished') NOT NULL,
  `bedrooms` int(11) NOT NULL,
  `balconies` int(11) DEFAULT 0,
  `property_age` int(11) NOT NULL,
  `deposit_amount` decimal(10,2) DEFAULT NULL,
  `offer_type` enum('sale','rent','resale') NOT NULL,
  `property_status` enum('available','sold','rented') NOT NULL,
  `bhk` int(11) NOT NULL,
  `bathrooms` int(11) DEFAULT 1,
  `carpet_area` decimal(10,2) DEFAULT NULL,
  `total_floors` int(11) DEFAULT 1,
  `builder` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `booked` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `properties`
--

INSERT INTO `properties` (`id`, `property_name`, `property_price`, `address`, `type`, `furnished_status`, `bedrooms`, `balconies`, `property_age`, `deposit_amount`, `offer_type`, `property_status`, `bhk`, `bathrooms`, `carpet_area`, `total_floors`, `builder`, `image`, `booked`) VALUES
(9, 'abc', 5000000.00, 'bangalore', 'HOUSE', 'furnished', 4, 4, 23, 22999.99, 'sale', 'sold', 5, 2, 5000.00, 2, 'SS MAPLE', 'https://cdn.houseplansservices.com/product/ockj9ahd2d2da1suld5q38goce/w560x373.jpg?v=11', 1),
(10, 'qwe', 6000000.00, 'rajaji', 'flat', 'furnished', 4, 3, 10, 400000.00, 'sale', 'available', 0, 2, 4500.00, 3, 'Sadsads', 'https://cdn.houseplansservices.com/product/ockj9ahd2d2da1suld5q38goce/w560x373.jpg?v=11', 1),
(11, 'xyz', 4000000.00, 'e city', 'HOUSE', 'furnished', 4, 3, 10, 400000.00, 'sale', 'available', 4, 3, 4000.00, 5, 'Sadsads', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTWwZGWnpdqGGBcZm1jkl1v4KboQYjjNhb9Ag&s', 0),
(12, 'ert', 5000000.00, 'bagalur', 'flat', 'semi-furnished', 4, 3, 10, 500000.00, 'sale', 'sold', 3, 3, 3000.00, 3, 'SS Maple', 'https://cdn.pixabay.com/photo/2016/11/18/17/46/house-1836070_640.jpg', 1);

-- --------------------------------------------------------

--
-- Table structure for table `property_queries`
--

CREATE TABLE `property_queries` (
  `id` int(11) NOT NULL,
  `property_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `query` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `response` text DEFAULT NULL,
  `responded_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `phone_number` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `property_queries`
--

INSERT INTO `property_queries` (`id`, `property_id`, `user_id`, `query`, `created_at`, `response`, `responded_at`, `phone_number`) VALUES
(9, 9, 9, 'What is the exact lot size and loan option available?', '2025-02-20 09:51:14', 'yes it is availabe loan options upto 50L', '2025-02-20 16:01:21', '88788655788');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','client') NOT NULL,
  `availability` varchar(50) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `availability`, `phone`) VALUES
(1, 'admin', 'e3274be5c857fb42ab72d786e281b4b8', 'admin', NULL, NULL),
(4, 'client', 'bd1be10f7057927217837a35b84f16a3', '', NULL, NULL),
(5, 'ajay', '202cb962ac59075b964b07152d234b70', 'client', NULL, NULL),
(6, 'vamsikrishna', '278590471aca9159a3ecaff9c3a5b3c3', 'client', NULL, NULL),
(7, 'vamsi', '6ad14ba9986e3615423dfca256d04e3f', 'client', NULL, NULL),
(8, 'xyz', 'e3274be5c857fb42ab72d786e281b4b8', 'client', NULL, NULL),
(9, 'asdf', '5bd2026f128662763c532f2f4b6f2476', 'client', NULL, NULL),
(10, 'zxc', '5bd2026f128662763c532f2f4b6f2476', 'client', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `property_id` (`property_id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `properties`
--
ALTER TABLE `properties`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `property_queries`
--
ALTER TABLE `property_queries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `property_id` (`property_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `properties`
--
ALTER TABLE `properties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `property_queries`
--
ALTER TABLE `property_queries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`);

--
-- Constraints for table `property_queries`
--
ALTER TABLE `property_queries`
  ADD CONSTRAINT `property_queries_ibfk_1` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `property_queries_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
