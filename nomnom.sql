-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 13, 2026 at 09:51 AM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `nomnom`
--

-- --------------------------------------------------------

--
-- Table structure for table `chart_cookies`
--

CREATE TABLE `chart_cookies` (
  `id_chart` int(11) NOT NULL,
  `label` varchar(100) DEFAULT NULL,
  `total` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `chart_cookies`
--

INSERT INTO `chart_cookies` (`id_chart`, `label`, `total`) VALUES
(1, 'Classic Chunk', 75),
(2, 'Matcha Pistachio', 70),
(3, 'Red Velvet', 30),
(4, 'Cream Oreo', 25),
(5, 'Choco Brownie', 60),
(6, 'Blueberry Cheesecake', 65),
(7, 'Chocolate Caramel', 40);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `chart_cookies`
--
ALTER TABLE `chart_cookies`
  ADD PRIMARY KEY (`id_chart`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `chart_cookies`
--
ALTER TABLE `chart_cookies`
  MODIFY `id_chart` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
