-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 31, 2026 at 06:51 PM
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
-- Database: `fitness_frontier`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(10) UNSIGNED NOT NULL,
  `email` varchar(120) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `email`, `password_hash`, `created_at`) VALUES
(1, 'admin@fitness.com', '$2y$12$IhAWOkSXdVVFXPc38gqCB.IacCw2A97FUaR7N5KdFz3Wwa.bKAO3C', '2026-03-31 16:44:31');

-- --------------------------------------------------------

--
-- Table structure for table `coaches`
--

CREATE TABLE `coaches` (
  `coach_id` int(10) UNSIGNED NOT NULL,
  `full_name` varchar(120) NOT NULL,
  `image_file` varchar(120) NOT NULL,
  `sort_order` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `coaches`
--

INSERT INTO `coaches` (`coach_id`, `full_name`, `image_file`, `sort_order`, `created_at`) VALUES
(1, 'Rendon Labador', 'coach_5fa750f9c287ca8e.jpg', 1, '2026-03-31 16:44:31'),
(2, 'Tina Taio', 'coach_d887ff3bc644e4ea.jpg', 2, '2026-03-31 16:44:31'),
(3, 'Rodel Likado', 'coach_5a6e63f08bb2e364.jpg', 3, '2026-03-31 16:44:31');

-- --------------------------------------------------------

--
-- Table structure for table `coach_packages`
--

CREATE TABLE `coach_packages` (
  `package_id` int(10) UNSIGNED NOT NULL,
  `coach_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(64) NOT NULL,
  `session_count` smallint(5) UNSIGNED NOT NULL,
  `price_php` decimal(10,2) NOT NULL,
  `sort_order` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `coach_packages`
--

INSERT INTO `coach_packages` (`package_id`, `coach_id`, `name`, `session_count`, `price_php`, `sort_order`, `created_at`) VALUES
(1, 1, 'Starter', 6, 5000.00, 1, '2026-03-31 16:44:31'),
(2, 1, 'Regular', 11, 9000.00, 2, '2026-03-31 16:44:31'),
(3, 1, 'Intensive', 18, 13000.00, 3, '2026-03-31 16:44:31'),
(4, 2, 'Starter', 6, 5000.00, 1, '2026-03-31 16:44:31'),
(5, 2, 'Regular', 11, 9000.00, 2, '2026-03-31 16:44:31'),
(6, 2, 'Intensive', 18, 13000.00, 3, '2026-03-31 16:44:31'),
(7, 3, 'Starter', 6, 5000.00, 1, '2026-03-31 16:44:31'),
(8, 3, 'Regular', 11, 9000.00, 2, '2026-03-31 16:44:31'),
(9, 3, 'Intensive', 18, 13000.00, 3, '2026-03-31 16:44:31');

-- --------------------------------------------------------

--
-- Table structure for table `membership_plans`
--

CREATE TABLE `membership_plans` (
  `plan_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(64) NOT NULL,
  `duration_months` tinyint(3) UNSIGNED NOT NULL,
  `price_php` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `membership_plans`
--

INSERT INTO `membership_plans` (`plan_id`, `name`, `duration_months`, `price_php`, `created_at`) VALUES
(1, '3 Months', 3, 6000.00, '2026-03-31 16:44:30'),
(2, '6 Months', 6, 9000.00, '2026-03-31 16:44:30'),
(3, '12 Months', 12, 14000.00, '2026-03-31 16:44:30');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(120) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `password_hash`, `full_name`, `created_at`) VALUES
(1, 'user1', 'user@gmail.com', '$2y$10$GugOXCKCqndNW/G1HRCVVuQVtdph/GqCjTHvOs3Ra6rRUshNvOlKW', 'user', '2026-03-31 16:45:58');

-- --------------------------------------------------------

--
-- Table structure for table `user_coaching_orders`
--

CREATE TABLE `user_coaching_orders` (
  `order_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `coach_id` int(10) UNSIGNED NOT NULL,
  `package_id` int(10) UNSIGNED NOT NULL,
  `amount_paid` decimal(10,2) NOT NULL,
  `status` enum('pending_payment','completed','cancelled') NOT NULL DEFAULT 'pending_payment',
  `sessions_remaining` smallint(5) UNSIGNED DEFAULT NULL,
  `payment_method` varchar(32) DEFAULT 'credit_card',
  `card_last_four` char(4) DEFAULT NULL,
  `paid_at` datetime DEFAULT NULL,
  `cancelled_at` datetime DEFAULT NULL,
  `sessions_used_at_cancel` smallint(5) UNSIGNED DEFAULT NULL,
  `days_used_at_cancel` smallint(5) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_coaching_orders`
--

INSERT INTO `user_coaching_orders` (`order_id`, `user_id`, `coach_id`, `package_id`, `amount_paid`, `status`, `sessions_remaining`, `payment_method`, `card_last_four`, `paid_at`, `cancelled_at`, `sessions_used_at_cancel`, `days_used_at_cancel`, `created_at`) VALUES
(1, 1, 2, 6, 13000.00, 'cancelled', 0, 'credit_card', '1231', '2026-04-01 00:50:11', '2026-04-01 00:50:33', 0, 2, '2026-03-31 16:49:59'),
(2, 1, 1, 3, 13000.00, 'completed', 18, 'credit_card', '1231', '2026-04-01 00:50:53', NULL, NULL, NULL, '2026-03-31 16:50:44');

-- --------------------------------------------------------

--
-- Table structure for table `user_memberships`
--

CREATE TABLE `user_memberships` (
  `membership_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `plan_id` int(10) UNSIGNED NOT NULL,
  `amount_paid` decimal(10,2) NOT NULL,
  `status` enum('pending_payment','active','expired','cancelled') NOT NULL DEFAULT 'pending_payment',
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `payment_method` varchar(32) DEFAULT 'credit_card',
  `card_last_four` char(4) DEFAULT NULL,
  `paid_at` datetime DEFAULT NULL,
  `cancelled_at` datetime DEFAULT NULL,
  `days_used_at_cancel` smallint(5) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_memberships`
--

INSERT INTO `user_memberships` (`membership_id`, `user_id`, `plan_id`, `amount_paid`, `status`, `start_date`, `end_date`, `payment_method`, `card_last_four`, `paid_at`, `cancelled_at`, `days_used_at_cancel`, `created_at`) VALUES
(3, 1, 1, 6000.00, 'cancelled', '2026-04-01', '2026-04-01', 'credit_card', '4567', '2026-04-01 00:46:16', '2026-04-01 00:48:04', 2, '2026-03-31 16:45:59'),
(4, 1, 3, 14000.00, 'active', '2026-04-01', '2027-04-01', 'credit_card', '1231', '2026-04-01 00:49:52', NULL, NULL, '2026-03-31 16:49:39');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `coaches`
--
ALTER TABLE `coaches`
  ADD PRIMARY KEY (`coach_id`);

--
-- Indexes for table `coach_packages`
--
ALTER TABLE `coach_packages`
  ADD PRIMARY KEY (`package_id`),
  ADD KEY `idx_cp_coach` (`coach_id`);

--
-- Indexes for table `membership_plans`
--
ALTER TABLE `membership_plans`
  ADD PRIMARY KEY (`plan_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_coaching_orders`
--
ALTER TABLE `user_coaching_orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `fk_uco_coach` (`coach_id`),
  ADD KEY `fk_uco_pkg` (`package_id`),
  ADD KEY `idx_uco_user_status` (`user_id`,`status`);

--
-- Indexes for table `user_memberships`
--
ALTER TABLE `user_memberships`
  ADD PRIMARY KEY (`membership_id`),
  ADD KEY `fk_um_plan` (`plan_id`),
  ADD KEY `idx_user_status` (`user_id`,`status`),
  ADD KEY `idx_user_dates` (`user_id`,`end_date`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `coaches`
--
ALTER TABLE `coaches`
  MODIFY `coach_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `coach_packages`
--
ALTER TABLE `coach_packages`
  MODIFY `package_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `membership_plans`
--
ALTER TABLE `membership_plans`
  MODIFY `plan_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `user_coaching_orders`
--
ALTER TABLE `user_coaching_orders`
  MODIFY `order_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user_memberships`
--
ALTER TABLE `user_memberships`
  MODIFY `membership_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `coach_packages`
--
ALTER TABLE `coach_packages`
  ADD CONSTRAINT `fk_cp_coach` FOREIGN KEY (`coach_id`) REFERENCES `coaches` (`coach_id`) ON DELETE CASCADE;

--
-- Constraints for table `user_coaching_orders`
--
ALTER TABLE `user_coaching_orders`
  ADD CONSTRAINT `fk_uco_coach` FOREIGN KEY (`coach_id`) REFERENCES `coaches` (`coach_id`),
  ADD CONSTRAINT `fk_uco_pkg` FOREIGN KEY (`package_id`) REFERENCES `coach_packages` (`package_id`),
  ADD CONSTRAINT `fk_uco_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `user_memberships`
--
ALTER TABLE `user_memberships`
  ADD CONSTRAINT `fk_um_plan` FOREIGN KEY (`plan_id`) REFERENCES `membership_plans` (`plan_id`),
  ADD CONSTRAINT `fk_um_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
