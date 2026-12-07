-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 07, 2026 at 04:08 PM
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
-- Database: `skillswap`
--

-- --------------------------------------------------------

--
-- Table structure for table `user_skills`
--

CREATE TABLE `user_skills` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `skill_name` varchar(150) NOT NULL,
  `category` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `skill_level` varchar(30) NOT NULL DEFAULT 'Beginner',
  `skill_type` varchar(30) NOT NULL DEFAULT 'Teaching',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_skills`
--

INSERT INTO `user_skills` (`id`, `user_id`, `skill_name`, `category`, `description`, `skill_level`, `skill_type`, `created_at`) VALUES
(1, 2, 'Piano', 'Music', 'Playing the piano is a fun, creative way to express yourself through music. Whether you\'re a complete beginner or want to learn your favorite songs, I offer personalized piano lessons to help you play with confidence!\r\nIf you tell me where you\'re posting this (like an Instagram bio or a flyer) and whether you teach online or in person, I can make it even more specific to your needs.', 'Intermediate', 'Teaching', '2026-12-07 14:21:41'),
(3, 2, 'CSS', 'Web Development', 'I want to learn CSS because I love building websites and want to make them look clean, modern, and visually appealing. Right now, I’m focused on turning basic web structures into well-designed, responsive pages—and I’d love to learn from someone who can help me master layouts, colors, and styling!', 'Beginner', 'Learning', '2026-12-07 14:36:08');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `user_skills`
--
ALTER TABLE `user_skills`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `user_skills`
--
ALTER TABLE `user_skills`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
