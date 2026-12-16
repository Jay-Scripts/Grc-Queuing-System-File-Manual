-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 21, 2025 at 03:30 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `grc`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_department`
--

CREATE TABLE `tbl_department` (
  `Dept_id` int(11) NOT NULL,
  `Dept_name` varchar(255) NOT NULL,
  `Capacity` int(11) NOT NULL,
  `Dept_image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_department`
--

INSERT INTO `tbl_department` (`Dept_id`, `Dept_name`, `Capacity`, `Dept_image`) VALUES
(1, 'Registrar', 5, '../assets/department_image/67be802b80192_LOGO_ORIGINAL.png');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_queue`
--

CREATE TABLE `tbl_queue` (
  `id` int(11) NOT NULL,
  `window_name` varchar(50) NOT NULL,
  `queue_number` int(11) NOT NULL DEFAULT 1,
  `status` enum('Pending','Serving','Completed') DEFAULT 'Pending',
  `batch_id` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `department` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `user_id` int(11) NOT NULL,
  `emp_id` varchar(100) NOT NULL,
  `fname` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL,
  `department` varchar(100) DEFAULT NULL,
  `role` varchar(30) NOT NULL,
  `status` text NOT NULL,
  `reg_date` datetime DEFAULT current_timestamp(),
  `updation` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`user_id`, `emp_id`, `fname`, `password`, `department`, `role`, `status`, `reg_date`, `updation`) VALUES
(1, 'Grc-20210700312', 'Cornelio A. Gatbonton Jr.', '$2y$10$XlyZVxblwdyQhC6e5DMKWOdNIBu183UQ3oKj4crm2DuBtKq/8yKvy', '', 'super-admin', 'active', '2025-01-24 13:47:23', '2025-02-26 09:41:02');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_windows`
--

CREATE TABLE `tbl_windows` (
  `Wind_id` int(11) NOT NULL,
  `wind_name` varchar(100) DEFAULT NULL,
  `wind_dept` varchar(100) NOT NULL,
  `Window_clerk` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_department`
--
ALTER TABLE `tbl_department`
  ADD PRIMARY KEY (`Dept_id`);

--
-- Indexes for table `tbl_queue`
--
ALTER TABLE `tbl_queue`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `tbl_windows`
--
ALTER TABLE `tbl_windows`
  ADD PRIMARY KEY (`Wind_id`),
  ADD KEY `wind_dept` (`wind_name`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_department`
--
ALTER TABLE `tbl_department`
  MODIFY `Dept_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `tbl_queue`
--
ALTER TABLE `tbl_queue`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=127;

--
-- AUTO_INCREMENT for table `tbl_windows`
--
ALTER TABLE `tbl_windows`
  MODIFY `Wind_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
