-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 09, 2024 at 03:40 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `parking`
--

-- --------------------------------------------------------

--
-- Table structure for table `brand`
--

CREATE TABLE `brand` (
  `ID` int(10) NOT NULL,
  `Brand` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `brand`
--

INSERT INTO `brand` (`ID`, `Brand`) VALUES
(2, 'Audi'),
(6, 'Ferrari'),
(7, 'Dodge'),
(8, 'Mercedes Benz'),
(12, 'BMW'),
(15, 'Volvo'),
(16, 'Porsche'),
(17, 'Bugatti'),
(18, 'Mazda'),
(19, 'Range Rover'),
(20, 'Kia'),
(21, 'Ford'),
(22, 'Subaru'),
(23, 'Mitsubishi'),
(24, 'Honda'),
(25, 'Hyundai'),
(26, 'Nissan'),
(27, 'Mini Cooper'),
(28, 'Toyota');

-- --------------------------------------------------------

--
-- Table structure for table `report`
--

CREATE TABLE `report` (
  `ID` int(10) NOT NULL,
  `registration_plate` varchar(250) NOT NULL,
  `brand` varchar(250) NOT NULL,
  `model` varchar(250) NOT NULL,
  `colour` varchar(250) NOT NULL,
  `owner` varchar(250) NOT NULL,
  `contact` int(10) NOT NULL,
  `gender` varchar(250) NOT NULL,
  `roles` varchar(250) NOT NULL,
  `slot_number` varchar(250) NOT NULL,
  `date` date NOT NULL,
  `time_in` time(4) NOT NULL,
  `time_out` time(4) NOT NULL,
  `served_by` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `report`
--

INSERT INTO `report` (`ID`, `registration_plate`, `brand`, `model`, `colour`, `owner`, `contact`, `gender`, `roles`, `slot_number`, `date`, `time_in`, `time_out`, `served_by`) VALUES
(22, 'KBB 001B', 'Mercedes Benz', 'C200', 'Black', 'John Doe', 702724136, 'Male', 'Visitor', 'A1', '2024-07-23', '02:37:00.0000', '15:45:00.0000', 'Guard'),
(26, 'KBA 001A', 'Toyota', 'Vitz', 'Grey', 'Jane Doe', 790163001, 'Female', 'Student', 'B1', '2024-07-23', '03:05:00.0000', '15:44:00.0000', 'Kiluni'),
(27, 'KBA 001A', 'Toyota', 'Vitz', 'Grey', 'Jane Doe', 790163001, 'Female', 'Student', 'C1', '2024-07-23', '14:58:00.0000', '15:44:00.0000', 'Kiluni'),
(30, 'KBB 001B', 'Mercedes Benz', 'C200', 'Black', 'John Doe', 702724136, 'Male', 'Visitor', 'C1', '2024-07-23', '15:02:00.0000', '15:45:00.0000', 'Kiluni'),
(33, 'KBB 001B', 'Mercedes Benz', 'C200', 'Black', 'John Doe', 702724136, 'Male', 'Visitor', 'A1', '2024-07-23', '15:08:00.0000', '15:49:00.0000', 'Kiluni'),
(34, 'KBA 001A', 'Toyota', 'Vitz', 'Grey', 'Jane Doe', 790163001, 'Female', 'Student', 'B1', '2024-07-23', '15:45:00.0000', '15:52:00.0000', 'Kiluni'),
(35, 'KBA 001A', 'Toyota', 'Vitz', 'Grey', 'Jane Doe', 790163001, 'Female', 'Student', 'B1', '2024-07-23', '19:50:00.0000', '20:40:00.0000', 'Kiluni'),
(36, 'KDJ 200A', 'Volvo', 'XC60', 'Black', 'Nyairo', 710010010, 'Female', 'Staff', 'C2', '2024-07-31', '18:55:00.0000', '19:00:00.0000', 'Kiluni'),
(37, 'KCC 891M', 'Mazda', 'Demio', 'Blue', 'Mark', 790090090, 'Male', 'Student', 'C2', '2024-07-31', '19:03:00.0000', '19:03:00.0000', 'Guard'),
(38, 'KDA 581J', 'Audi', 'A3', 'White', 'David', 720020020, 'Male', 'Staff', 'B1', '2024-07-31', '19:12:00.0000', '19:13:00.0000', 'Kiluni'),
(39, 'KDJ 200A', 'Volvo', 'XC60', 'Black', 'Nyairo', 710010010, 'Female', 'Staff', 'C1', '2024-07-31', '19:12:00.0000', '19:48:00.0000', 'Kiluni'),
(40, 'KCC 891M', 'Mazda', 'Demio', 'Blue', 'Mark', 790090090, 'Male', 'Student', 'B2', '2024-07-31', '19:59:00.0000', '20:25:00.0000', 'Kiluni'),
(41, 'KCR 100V', 'Dodge', 'Challenger', 'Grey', 'Jackson', 780808080, 'Male', 'Staff', 'A1', '2024-07-31', '20:57:00.0000', '21:06:00.0000', 'Kiluni'),
(42, 'KCR 100V', 'Dodge', 'Challenger', 'Grey', 'Jackson', 780808080, 'Male', 'Staff', 'C1', '2024-07-31', '20:58:00.0000', '21:06:00.0000', 'Kiluni'),
(43, 'KBA 001A', 'Toyota', 'Vitz', 'Grey', 'Jane Doe', 790163001, 'Female', 'Student', 'A1', '2024-07-31', '21:16:00.0000', '21:17:00.0000', 'Kiluni'),
(44, 'KDJ 200A', 'Volvo', 'XC60', 'Black', 'Nyairo', 710010010, 'Female', 'Staff', 'A1', '2024-08-01', '00:06:00.0000', '00:08:00.0000', 'Kiluni'),
(45, 'KDA 581J', 'Audi', 'A3', 'White', 'David', 720020020, 'Male', 'Staff', 'B2', '2024-08-01', '00:22:00.0000', '00:23:00.0000', 'Kiluni'),
(46, 'KBB 001B', 'Mercedes Benz', 'C200', 'Black', 'John Doe', 702724136, 'Male', 'Visitor', 'B2', '2024-08-01', '00:35:00.0000', '00:37:00.0000', 'Paul'),
(47, 'KDJ 200A', 'Volvo', 'XC60', 'Black', 'Nyairo', 710010010, 'Female', 'Staff', 'C2', '2024-08-01', '00:36:00.0000', '01:33:00.0000', 'Lilian'),
(48, 'KDJ 200A', 'Volvo', 'XC60', 'Black', 'Nyairo', 710010010, 'Female', 'Staff', 'A2', '2024-08-01', '01:37:00.0000', '01:38:00.0000', 'Guard'),
(49, 'KCC 891M', 'Mazda', 'Demio', 'Blue', 'Mark', 790090090, 'Male', 'Student', 'A1', '2024-08-07', '19:12:00.0000', '19:14:00.0000', 'Lilian'),
(50, 'KBA 001A', 'Toyota', 'Vitz', 'Grey', 'Jane Doe', 790163001, 'Female', 'Student', 'A1', '2024-08-07', '19:23:00.0000', '19:25:00.0000', 'Kiluni'),
(51, 'KDA 581J', 'Audi', 'A3', 'White', 'David', 720020020, 'Male', 'Staff', 'C2', '2024-08-07', '19:23:00.0000', '19:25:00.0000', 'Kiluni'),
(52, 'KCC 891M', 'Mazda', 'Demio', 'Blue', 'Mark', 790090090, 'Male', 'Student', 'B3', '2024-08-07', '19:23:00.0000', '19:25:00.0000', 'Kiluni'),
(53, 'KDD 001D', 'Mazda', 'Axela', 'Blue', 'June', 778787878, 'Female', 'Student', 'B1', '2024-08-09', '16:16:00.0000', '16:18:00.0000', 'Kiluni');

-- --------------------------------------------------------

--
-- Table structure for table `slots`
--

CREATE TABLE `slots` (
  `ID` int(10) NOT NULL,
  `slot_number` varchar(250) NOT NULL,
  `location` varchar(250) NOT NULL,
  `is_occupied` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `slots`
--

INSERT INTO `slots` (`ID`, `slot_number`, `location`, `is_occupied`) VALUES
(1, 'A1', 'Phase 1', 0),
(2, 'B1', 'Phase 2', 0),
(3, 'C1', 'Phase 3', 0),
(9, 'C2', 'Phase 3', 0),
(10, 'B2', 'Phase 2', 0),
(11, 'A2', 'Phase 1', 0),
(12, 'B3', 'Phase 2', 0),
(13, 'A3', 'Phase 1', 0),
(14, 'C3', 'Phase 3', 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) NOT NULL,
  `fname` varchar(250) NOT NULL,
  `lname` varchar(250) NOT NULL,
  `username` varchar(250) NOT NULL,
  `email` varchar(250) NOT NULL,
  `contact` int(15) NOT NULL,
  `dob` date NOT NULL,
  `country` varchar(30) NOT NULL,
  `password` varchar(250) NOT NULL,
  `role` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fname`, `lname`, `username`, `email`, `contact`, `dob`, `country`, `password`, `role`) VALUES
(1, 'David', 'Mwaniki', 'Kiluni', 'damienvidz2@gmail.com', 790163001, '2022-05-05', 'Kenya', '81dc9bdb52d04dc20036dbd8313ed055', 'admin'),
(2, 'Jack', 'Oloo', 'Guard', 'guard12@gmail.com', 702724135, '2001-01-01', 'Barbados', '81dc9bdb52d04dc20036dbd8313ed055', 'guard'),
(10, 'Lilian', 'Kim', 'Lilian', 'Lkim@gmail.com', 712457896, '2004-04-09', 'Cote D\'ivoire', '81dc9bdb52d04dc20036dbd8313ed055', 'guard'),
(12, 'peter', 'mokaya', 'peter', 'pmokaya@gmail.com', 780085858, '2000-04-07', 'Norfolk Island', '81dc9bdb52d04dc20036dbd8313ed055', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `vehicles`
--

CREATE TABLE `vehicles` (
  `ID` int(10) NOT NULL,
  `registration_plate` varchar(250) NOT NULL,
  `brand` varchar(250) NOT NULL,
  `model` varchar(250) NOT NULL,
  `colour` varchar(250) NOT NULL,
  `owner` varchar(250) NOT NULL,
  `contact` int(10) NOT NULL,
  `gender` varchar(250) NOT NULL,
  `roles` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vehicles`
--

INSERT INTO `vehicles` (`ID`, `registration_plate`, `brand`, `model`, `colour`, `owner`, `contact`, `gender`, `roles`) VALUES
(1, 'KBA 001A', 'Toyota', 'Vitz', 'Grey', 'Jane Doe', 790163001, 'Female', 'Student'),
(4, 'KBB 001B', 'Mercedes Benz', 'C200', 'Black', 'John Doe', 702724136, 'Male', 'Visitor'),
(5, 'KDA 581J', 'Audi', 'A3', 'White', 'David', 720020020, 'Male', 'Staff'),
(6, 'KDJ 200A', 'Volvo', 'XC60', 'Black', 'Nyairo', 710010010, 'Female', 'Staff'),
(7, 'KCC 891M', 'Mazda', 'Demio', 'Blue', 'Mark', 790090090, 'Male', 'Student'),
(8, 'KCR 100V', 'Dodge', 'Challenger', 'Grey', 'Jackson', 780808080, 'Male', 'Staff'),
(9, 'KDD 001D', 'Mazda', 'Axela', 'Blue', 'June', 778787878, 'Female', 'Student');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `brand`
--
ALTER TABLE `brand`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `report`
--
ALTER TABLE `report`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `slots`
--
ALTER TABLE `slots`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vehicles`
--
ALTER TABLE `vehicles`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `Registration_Plate` (`registration_plate`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `brand`
--
ALTER TABLE `brand`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `report`
--
ALTER TABLE `report`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `slots`
--
ALTER TABLE `slots`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `vehicles`
--
ALTER TABLE `vehicles`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
