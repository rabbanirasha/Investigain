-- phpMyAdmin SQL Dump
-- version 4.8.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 19, 2018 at 08:37 PM
-- Server version: 10.1.32-MariaDB
-- PHP Version: 7.2.5

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sip`
--

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `CID` int(30) NOT NULL,
  `NAME` varchar(30) DEFAULT NULL,
  `CONTACT` text,
  `ADDRESS` varchar(100) DEFAULT NULL,
  `EMAIL` varchar(35) NOT NULL,
  `PASSWORD` varchar(35) NOT NULL,
  `PRO_PIC` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`CID`, `NAME`, `CONTACT`, `ADDRESS`, `EMAIL`, `PASSWORD`, `PRO_PIC`) VALUES
(1, 'Rabbani Rasha', '+8801789010059', 'Bashundhara, Dhaka', 'rabbanirasha@gmail.com', 'ahsar', '');

-- --------------------------------------------------------

--
-- Table structure for table `funds`
--

CREATE TABLE `funds` (
  `FID` int(30) NOT NULL,
  `MUTUAL_FUND` text NOT NULL,
  `UNIT_NAV` decimal(10,0) NOT NULL,
  `FACE` decimal(10,0) NOT NULL,
  `RETURN_RATE` decimal(10,0) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `funds`
--

INSERT INTO `funds` (`FID`, `MUTUAL_FUND`, `UNIT_NAV`, `FACE`, `RETURN_RATE`) VALUES
(1, 'ICB Unit Fund', '347', '10', '20'),
(2, 'Acme Mutual Fund', '260', '10', '30');

-- --------------------------------------------------------

--
-- Table structure for table `portfolio`
--

CREATE TABLE `portfolio` (
  `REG` int(30) NOT NULL,
  `MUTUAL_FUND` text,
  `CID` int(30) DEFAULT NULL,
  `UNITS` smallint(6) DEFAULT NULL,
  `TENURE` decimal(10,0) DEFAULT NULL,
  `INSTALMENT` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `portfolio`
--

INSERT INTO `portfolio` (`REG`, `MUTUAL_FUND`, `CID`, `UNITS`, `TENURE`, `INSTALMENT`) VALUES
(1, 'ICB Unit Fund', 2, 45, '5', 2000),
(2, 'ACME Mutual Fund', 1, 45, '5', 1000),
(3, 'HFAML Unit Fund', 2, 142, '5', 4000);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`CID`);

--
-- Indexes for table `funds`
--
ALTER TABLE `funds`
  ADD PRIMARY KEY (`FID`);

--
-- Indexes for table `portfolio`
--
ALTER TABLE `portfolio`
  ADD PRIMARY KEY (`REG`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `CID` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `funds`
--
ALTER TABLE `funds`
  MODIFY `FID` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `portfolio`
--
ALTER TABLE `portfolio`
  MODIFY `REG` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
