-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 21, 2024 at 02:58 PM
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
-- Database: `tracktrack_account_info`
--

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `id` int(11) NOT NULL,
  `subject_name` varchar(255) NOT NULL,
  `task_name` varchar(255) NOT NULL,
  `task_feedback` text DEFAULT 'Not Graded',
  `subject_percent` int(3) DEFAULT 0,
  `subject_grade` char(1) DEFAULT 'N',
  `comments` text DEFAULT NULL,
  `due_date` datetime DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tasks`
--

INSERT INTO `tasks` (`id`, `subject_name`, `task_name`, `task_feedback`, `subject_percent`, `subject_grade`, `comments`, `due_date`, `user_id`) VALUES
(6, 'Software Developement', 'SAT', 'Not Graded', 0, 'N', 'Criterion 6/7, software development and testing should be complete.', '2024-07-21 23:59:00', 4),
(7, 'Maths', 'SAC', 'Not Graded', 0, 'N', 'Study for calculus', '2024-07-11 23:59:00', 4),
(8, 'English', 'Exam', 'Well Done Jay', 78, 'B', 'Study for Language Features', '2024-07-18 23:59:00', 4);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `pwd` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `pwd`, `email`, `created_at`) VALUES
(3, 'Jerrin Edwin Jarald', '$2y$10$QFZEr7Fm5/aW9yNaiTGUxOeOJ86NodX1tq8kJO63AEqrv.9VTvnkC', 'jedwinjarald1@vlc.vic.edu.au', '2024-07-21 12:28:50'),
(4, 'Jay Gerrick', '$2y$10$YzX7BCJgMl1m53YLZFWJv.IMXDlrVwGYadmzpeeV/EcY4.CMhB6vK', 'jay@outlook.com', '2024-07-21 12:29:34');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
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
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
