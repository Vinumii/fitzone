-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 18, 2025 at 04:40 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fitzone_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`) VALUES
(1, 'Admin1', '$2y$10$vlszRJC9beMCsMTLxvmYBeuk.oUbN2qfduGl1VzlBKkIs.DN8YUD6');

-- --------------------------------------------------------

--
-- Table structure for table `blog_posts`
--

CREATE TABLE `blog_posts` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blog_posts`
--

INSERT INTO `blog_posts` (`id`, `title`, `image`, `created_at`) VALUES
(3, 'Meal Plans', 'uploads/Meal Plans.jpeg', '2025-07-18 12:21:39'),
(4, 'Workout Routines', 'uploads/Workout Routines.jpeg', '2025-07-18 13:29:21'),
(5, 'Healthy Recipes', 'uploads/Healthy Recipes.jpeg', '2025-07-18 01:06:17'),
(6, 'Success Stories', 'uploads/Success Stories.jpg', '2025-07-18 01:06:50'),
(9, 'Special Plans', 'uploads/aa.jpeg', '2025-07-18 14:24:32');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `message`, `submitted_at`) VALUES
(4, 'Vinumi Sehasna', 'vinumi@gmail.com', 'Can I know about what are the limitations of you fitness center?', '2025-07-18 13:21:02'),
(5, 'Isuru Sidath', 'isuru@gmail.com', 'I want to know when you started this gym?', '2025-07-18 13:21:35');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `username`, `password`) VALUES
(8, 'isuru', '$2y$10$dCTto30ygnsD3GJHmysmLOCAXtFPjb6qSdIFtRTM7Wge6V7e1.rSK'),
(9, 'dinithi', '$2y$10$r4wfBsuvd8yNLYROqGAmcegKjVVM4Kf4wFL6AtIoj1IbSrRtwSzmK'),
(10, 'vinumi', '$2y$10$Sx5epmmG6sKQu4AjxooYjOzxllej.hvKrRaDpWoniE2/F113tXh.C');

-- --------------------------------------------------------

--
-- Table structure for table `customer_memberships`
--

CREATE TABLE `customer_memberships` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `membership_type` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `purchased_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer_memberships`
--

INSERT INTO `customer_memberships` (`id`, `username`, `membership_type`, `price`, `purchased_at`) VALUES
(4, 'vinumi', 'Silver - 1 Month', 10000.00, '2025-07-18 13:14:24'),
(5, 'isuru', 'Platinum - Gents', 65000.00, '2025-07-18 13:24:04'),
(6, 'dinithi', 'Silver - 6 Months', 40000.00, '2025-07-18 13:25:00');

-- --------------------------------------------------------

--
-- Table structure for table `gym_appointments`
--

CREATE TABLE `gym_appointments` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `service` varchar(255) NOT NULL,
  `trainer` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `booked_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gym_appointments`
--

INSERT INTO `gym_appointments` (`id`, `username`, `service`, `trainer`, `date`, `time`, `booked_at`) VALUES
(4, 'vinumi', 'Personalized Training', 'Mr. Thilina Fernando', '2025-07-20', '09:00:00', '2025-07-18 13:15:13'),
(5, 'isuru', 'Strength Training', 'Mr. Ravindra Perera', '2025-07-18', '19:00:00', '2025-07-18 13:24:36'),
(6, 'dinithi', 'Nutrition Counseling', 'Mr. Akila Wijesinghe', '2025-08-01', '07:00:00', '2025-07-18 13:25:22');

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`id`, `username`, `password`) VALUES
(9, 'staffmember1', '$2y$10$PMDxe/hT5.2YM4.otD.3oOWZFEKot9/yZtw8/FL1uWrVCzT8LscXC'),
(10, 'staffmember2', '$2y$10$XyiR0SzpxyZHWlQ67qZRteCMFYt/QmfxwLN8oFdQzhYyyR/UJUy5e');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customer_memberships`
--
ALTER TABLE `customer_memberships`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gym_appointments`
--
ALTER TABLE `gym_appointments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `blog_posts`
--
ALTER TABLE `blog_posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `customer_memberships`
--
ALTER TABLE `customer_memberships`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `gym_appointments`
--
ALTER TABLE `gym_appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
