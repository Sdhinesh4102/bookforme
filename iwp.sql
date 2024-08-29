-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 11, 2024 at 04:40 PM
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
-- Database: `iwp`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `email`, `password`) VALUES
(1, 'Test', 'test@gmail.com', '12345');

-- --------------------------------------------------------

--
-- Table structure for table `balance`
--

CREATE TABLE `balance` (
  `id` int(11) NOT NULL,
  `userid` int(11) NOT NULL,
  `balance` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `balance`
--

INSERT INTO `balance` (`id`, `userid`, `balance`) VALUES
(1, 0, 51250);

-- --------------------------------------------------------

--
-- Table structure for table `booked_hist`
--

CREATE TABLE `booked_hist` (
  `id` int(11) NOT NULL,
  `hotelid` int(10) NOT NULL,
  `userid` int(11) NOT NULL,
  `phone` int(11) NOT NULL,
  `name` varchar(20) NOT NULL,
  `idproof` varchar(20) NOT NULL,
  `room_type` varchar(20) NOT NULL,
  `checkin` date NOT NULL,
  `checkout` date NOT NULL,
  `days` int(11) NOT NULL,
  `ac` varchar(5) NOT NULL,
  `breakfast` varchar(5) NOT NULL,
  `lunch` varchar(5) NOT NULL,
  `snacks` varchar(5) NOT NULL,
  `dinner` varchar(5) NOT NULL,
  `swimming` varchar(5) NOT NULL,
  `price` int(11) NOT NULL,
  `book_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `booked_hist`
--

INSERT INTO `booked_hist` (`id`, `hotelid`, `userid`, `phone`, `name`, `idproof`, `room_type`, `checkin`, `checkout`, `days`, `ac`, `breakfast`, `lunch`, `snacks`, `dinner`, `swimming`, `price`, `book_id`) VALUES
(1, 3, 1, 123, 'abc', '123', 'Single bed', '2019-10-09', '2019-10-17', 8, 'false', 'false', 'false', 'false', 'false', 'false', 1000, 10013),
(2, 3, 1, 123, 'abc', '123', 'Single bed', '2019-10-09', '2019-10-12', 3, 'false', 'true', 'true', 'false', 'false', 'false', 2350, 10014),
(3, 3, 1, 123, 'abc', '123', 'Single bed', '2019-10-17', '2019-10-19', 2, 'false', 'false', 'false', 'false', 'false', 'false', 1000, 10016),
(4, 3, 1, 1234, 'Vaibhav', '1234', 'Single bed', '2019-11-08', '2019-11-10', 2, 'false', 'true', 'true', 'false', 'false', 'false', 2900, 10019),
(5, 3, 1, 123, 'abc', '123', 'Double bed', '2019-10-09', '2019-10-19', 10, 'false', 'false', 'true', 'false', 'false', 'false', 20400, 10017),
(6, 3, 1, 123, 'abc', '123', 'Single bed', '2019-10-02', '2019-10-04', 2, 'false', 'false', 'false', 'false', 'false', 'false', 2000, 10018);

-- --------------------------------------------------------

--
-- Table structure for table `book_id`
--

CREATE TABLE `book_id` (
  `book_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `book_id`
--

INSERT INTO `book_id` (`book_id`) VALUES
(10049);

-- --------------------------------------------------------

--
-- Table structure for table `city`
--

CREATE TABLE `city` (
  `id` int(11) NOT NULL,
  `cityname` varchar(255) NOT NULL,
  `statename` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `city`
--

INSERT INTO `city` (`id`, `cityname`, `statename`) VALUES
(1, 'Chennai', 'Tamil Nadu'),
(2, 'Thiruvanthanapuram', 'Kerala'),
(3, 'oblast', 'oblast'),
(4, 'Paris', 'Paris'),
(5, 'Berlin', 'Berlin'),
(6, 'Coimbatore', 'Tamil Nadu');

-- --------------------------------------------------------

--
-- Table structure for table `confirmed_booking`
--

CREATE TABLE `confirmed_booking` (
  `phone` int(11) NOT NULL,
  `name` varchar(20) NOT NULL,
  `idproof` varchar(20) NOT NULL,
  `room_type` varchar(20) NOT NULL,
  `checkin` date NOT NULL,
  `checkout` date NOT NULL,
  `days` int(11) NOT NULL,
  `ac` varchar(5) NOT NULL,
  `breakfast` varchar(5) NOT NULL,
  `lunch` varchar(5) NOT NULL,
  `snacks` varchar(5) NOT NULL,
  `dinner` varchar(5) NOT NULL,
  `swimming` varchar(5) NOT NULL,
  `price` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `hotelid` int(11) NOT NULL,
  `userid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `country`
--

CREATE TABLE `country` (
  `id` int(11) NOT NULL,
  `countryname` varchar(255) NOT NULL,
  `countrycode` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `country`
--

INSERT INTO `country` (`id`, `countryname`, `countrycode`) VALUES
(1, 'India', '+91'),
(2, 'Russia', '+7'),
(3, 'France', '+33'),
(4, 'Germany', '+49');

-- --------------------------------------------------------

--
-- Table structure for table `hotel`
--

CREATE TABLE `hotel` (
  `id` int(11) NOT NULL,
  `hotelname` varchar(255) NOT NULL,
  `ownername` varchar(255) NOT NULL,
  `phone` bigint(10) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(20) NOT NULL,
  `address` varchar(255) NOT NULL,
  `city` varchar(255) DEFAULT NULL,
  `state` varchar(255) NOT NULL,
  `country` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `hotel`
--

INSERT INTO `hotel` (`id`, `hotelname`, `ownername`, `phone`, `email`, `password`, `address`, `city`, `state`, `country`) VALUES
(3, 'Test', 'tester', 123, 'test@gmail.com', '1234', 'Coimbatore', 'Coimbatore', 'Tamil Nadu', 'India'),
(4, 'tesla', 'ferrari', 1234567890, '', 'test', 'Nava India', 'Coimbatore', 'Tamil Nadu', 'India'),
(5, 'tesla', 'ferrari', 1234567890, 'ferrari@gmail.com', 'test', 'Nava India', 'Coimbatore', 'Tamil Nadu', 'India'),
(6, 'tesla', 'tester', 1234567890, 'tesla@gmail.com', '12345', '2/4 south street, sowripalayam', 'Coimbatore', 'Tamil Nadu', 'India'),
(7, '', '', 0, '', '', '', '', '', 'India'),
(8, 'Hotel1', 'Tester1', 1234567890, 'hotel1@gmail.com', '1234', 'Coimbatore', 'Coimbatore', 'Tamil Nadu', 'India'),
(9, 'Hotel1', 'Tester1', 1234567890, 'hotel1@gmail.com', '1234', 'Coimbatore', 'Coimbatore', 'Tamil Nadu', 'India'),
(10, 'Hotel1', 'Tester1', 1234567890, 'hotel1@gmail.com', '123', 'Coimbatore', 'Coimbatore', 'Tamil Nadu', 'India'),
(11, 'Hotel1', 'Tester1', 1234567890, 'hotel1@gmail.com', '123', 'Coimbatore', 'Coimbatore', 'Tamil Nadu', 'India'),
(12, 'Hotel1', 'Tester1', 1234567890, 'hotel1@gmail.com', '123', 'Coimbatore', 'Coimbatore', 'Tamil Nadu', 'India'),
(13, 'Hotel12', 'Tester12', 1234567890, 'hotel2@gmail.com', '12345', 'Coimbatore', 'Coimbatore', 'Tamil Nadu', 'India');

-- --------------------------------------------------------

--
-- Table structure for table `rooms_count`
--

CREATE TABLE `rooms_count` (
  `room_type` varchar(20) NOT NULL,
  `available_rooms` int(11) NOT NULL,
  `occupied_rooms` int(11) NOT NULL,
  `price` int(11) NOT NULL,
  `hotelid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `rooms_count`
--

INSERT INTO `rooms_count` (`room_type`, `available_rooms`, `occupied_rooms`, `price`, `hotelid`) VALUES
('Single bed', 63, 4, 1000, 3),
('Double bed', 1, 0, 1800, 3),
('Four bed', 5, 0, 3000, 3);

-- --------------------------------------------------------

--
-- Table structure for table `states`
--

CREATE TABLE `states` (
  `id` int(11) NOT NULL,
  `statename` varchar(255) NOT NULL,
  `countrycode` varchar(255) NOT NULL,
  `countryname` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `states`
--

INSERT INTO `states` (`id`, `statename`, `countrycode`, `countryname`) VALUES
(1, 'Tamil Nadu', '+91', 'India'),
(2, 'Kerala', '+91', 'India'),
(3, 'oblast', '+7', 'Russia'),
(4, 'Paris', '+33', 'France'),
(5, 'Berlin', '+49', 'Germany');

-- --------------------------------------------------------

--
-- Table structure for table `temp`
--

CREATE TABLE `temp` (
  `pwd` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `temp`
--

INSERT INTO `temp` (`pwd`) VALUES
('Test');

-- --------------------------------------------------------

--
-- Table structure for table `temp_book_id_`
--

CREATE TABLE `temp_book_id_` (
  `book_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `temp_room`
--

CREATE TABLE `temp_room` (
  `phone` int(11) NOT NULL,
  `idproof` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `temp_session`
--

CREATE TABLE `temp_session` (
  `phone` int(11) NOT NULL,
  `password` varchar(20) NOT NULL,
  `name` varchar(20) NOT NULL,
  `email` varchar(30) NOT NULL,
  `idproof` varchar(20) NOT NULL,
  `dob` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `temp_session`
--

INSERT INTO `temp_session` (`phone`, `password`, `name`, `email`, `idproof`, `dob`) VALUES
(1, '123', '1234', 'abc', 'abc@gmail.com', '0000-00-00');

-- --------------------------------------------------------

--
-- Table structure for table `user_login`
--

CREATE TABLE `user_login` (
  `id` int(11) NOT NULL,
  `phone` int(11) NOT NULL,
  `password` varchar(20) NOT NULL,
  `name` varchar(20) NOT NULL,
  `email` varchar(30) NOT NULL,
  `idproof` varchar(20) NOT NULL,
  `dob` date NOT NULL,
  `address` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `country` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user_login`
--

INSERT INTO `user_login` (`id`, `phone`, `password`, `name`, `email`, `idproof`, `dob`, `address`, `city`, `state`, `country`) VALUES
(1, 1234567890, '1234', 'name', 'abc@gmail.com', '1234 5678 9012 3456', '2002-01-04', 'Coimbatore', 'Coimbatore', 'Tamil Nadu', 'India'),
(2, 0, '', '', '', '', '0000-00-00', '', '', '', ''),
(3, 1234, '12345', 'Vaibhav', 'vaibhav@gmail.com', '1234', '2000-01-01', '', '', '', ''),
(4, 12345, '12345', 'test', 'test@gmail.com', '1234 5678 9012', '2015-02-25', '', '', '', ''),
(5, 1234567890, '1234', 'dhinesh', '1234@gmail.com', '1111 2222 3333 4444', '2001-01-04', '', '', '', ''),
(6, 12345, '12345', 'Test1', '12345@gmail.com', '1234 5678 9012', '2001-12-12', 'Nava India', 'Coimbatore', 'Tamil Nadu', 'India');

-- --------------------------------------------------------

--
-- Table structure for table `user_room_book`
--

CREATE TABLE `user_room_book` (
  `id` int(11) NOT NULL,
  `userid` int(10) NOT NULL,
  `phone` int(11) NOT NULL,
  `name` varchar(20) NOT NULL,
  `idproof` varchar(20) NOT NULL,
  `room_type` varchar(20) NOT NULL,
  `checkin` date NOT NULL,
  `checkout` date NOT NULL,
  `days` int(11) NOT NULL,
  `ac` varchar(255) NOT NULL,
  `breakfast` varchar(5) NOT NULL,
  `lunch` varchar(5) NOT NULL,
  `snacks` varchar(5) NOT NULL,
  `dinner` varchar(5) NOT NULL,
  `swimming` varchar(5) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Waiting',
  `price` int(11) NOT NULL,
  `hotelid` int(11) NOT NULL,
  `city` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `country` varchar(255) NOT NULL,
  `book_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user_room_book`
--

INSERT INTO `user_room_book` (`id`, `userid`, `phone`, `name`, `idproof`, `room_type`, `checkin`, `checkout`, `days`, `ac`, `breakfast`, `lunch`, `snacks`, `dinner`, `swimming`, `status`, `price`, `hotelid`, `city`, `state`, `country`, `book_id`) VALUES
(1, 123, 0, '123', 'Single bed', '2020-07-07', '2020-07-08', '0000-00-00', 0, '', 'true', 'false', 'false', 'false', 'false', 'Waiting', 1450, 0, 'Coimbatore', 'Tamil Nadu', 'India', 10039),
(5, 1, 123, 'abc', '123', 'Single bed', '2024-01-05', '2024-01-04', 1, 'true', 'true', 'false', 'false', 'false', 'false', 'Waiting', 1450, 4, 'Coimbatore', 'Tamil Nadu', 'India', 10044),
(7, 3, 1234, '', '1234', 'Single bed', '2024-04-05', '2024-04-10', 5, 'true', 'true', 'false', 'false', 'false', 'false', 'Waiting', 7250, 4, 'Coimbatore', 'Tamil Nadu', 'India', 10046),
(8, 3, 1234, '', '1234', 'Single bed', '2024-10-10', '2024-10-12', 2, 'true', 'true', 'true', 'true', 'true', 'true', 'Confirmed', 3420, 3, 'Coimbatore', 'Tamil Nadu', 'India', 10047),
(9, 5, 1234567890, 'dhinesh', '1111 2222 3333 4444', 'Single bed', '2024-10-10', '2024-10-11', 1, 'true', 'true', 'true', 'true', 'true', 'true', 'Confirmed', 2420, 3, 'Coimbatore', 'Tamil Nadu', 'India', 10048);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `balance`
--
ALTER TABLE `balance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `booked_hist`
--
ALTER TABLE `booked_hist`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `city`
--
ALTER TABLE `city`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `country`
--
ALTER TABLE `country`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hotel`
--
ALTER TABLE `hotel`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `states`
--
ALTER TABLE `states`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_login`
--
ALTER TABLE `user_login`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_room_book`
--
ALTER TABLE `user_room_book`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `balance`
--
ALTER TABLE `balance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `booked_hist`
--
ALTER TABLE `booked_hist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `city`
--
ALTER TABLE `city`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `country`
--
ALTER TABLE `country`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `hotel`
--
ALTER TABLE `hotel`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `states`
--
ALTER TABLE `states`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `user_login`
--
ALTER TABLE `user_login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `user_room_book`
--
ALTER TABLE `user_room_book`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
