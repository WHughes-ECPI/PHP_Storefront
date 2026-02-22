-- phpMyAdmin SQL Dump
-- version 5.0.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 09, 2026 at 12:42 AM
-- Server version: 10.4.14-MariaDB
-- PHP Version: 7.4.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sdc310l_project_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `ProductID` int(11) NOT NULL,
  `Product Name` varchar(25) NOT NULL,
  `Product Description` varchar(250) NOT NULL,
  `Product Cost` decimal(10,0) NOT NULL,
  `Cart Quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`ProductID`, `Product Name`, `Product Description`, `Product Cost`, `Cart Quantity`) VALUES
(1, 'Wireless Mouse', 'Ergonomic wireless mouse with adjustable DPI and long battery life.', '20', 0),
(2, 'Mechanical Keyboard', 'Compact mechanical keyboard with tactile switches and RGB lighting', '60', 0),
(3, 'USB-C Hub', '6-in-1 USB-C hub with HDMI, USB 3.0 ports, and SD card reader', '30', 0),
(4, 'Noise Cancelling Headphones', 'Over-ear headphones with active noise cancellation and comfortable padding', '90', 0),
(5, 'Laptop Stand', 'Adjustable aluminum laptop stand for improved posture and cooling', '25', 0);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
