-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 01, 2026 at 05:25 AM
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
-- Database: `login_sample_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `s_id` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `guardian_name` varchar(100) NOT NULL,
  `address` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `role` enum('admin','student') NOT NULL DEFAULT 'student'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `s_id`, `password`, `fullname`, `mobile`, `guardian_name`, `address`, `date`, `role`) VALUES
(5, 'SCC-26-0000001', '$2y$10$Qs3kQHkLd1m/AInsJm5WKOs4WgJiI4b/QckW4GZYg1nyOCa2Eu7ti', 'Delima, Rhexzel Pellerin', '09111111111', 'Nila P. Delima', 'TANKE', '2026-01-25 09:42:23', 'admin'),
(6, 'SCC-26-0000006', '$2y$10$8rEpn//AOl9URnLiwhwPxOmkHD3Rvfkr5.5yCJgD7skKSjPOdXgUK', 'Delima, Rhexzel Pellerin', '09111111111', 'Nila P. Delima', 'TANGKE', '2026-01-25 07:17:45', 'student'),
(7, 'SCC-26-0000007', '$2y$10$j/d9aIjXInkYxX1JNMU..O97q6h4PY/6GZ6l.UoyXXdxXrhhQJiiC', 'Delima, Rhexzel Pellerin', '09111111111', 'Nila P. Delima', 'TANGKE', '2026-01-25 09:29:16', 'student'),
(8, 'SCC-26-0000008', '$2y$10$eCp47.vDt.Krs166upTRpexyiUebfhm.Kf.r.qUTDYiRq7UTTuoPa', 'Delima, Rhexzel P.', '099999999999', 'Mother', 'TANGKE', '2026-02-01 00:56:46', 'student');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
