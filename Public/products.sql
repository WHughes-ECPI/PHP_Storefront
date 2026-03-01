-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 01, 2026 at 06:43 AM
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
-- Database: `sdc310_project_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `ProductID` int(11) NOT NULL,
  `Product Name` varchar(100) NOT NULL,
  `Product Description` varchar(250) NOT NULL,
  `Product Cost` decimal(10,0) NOT NULL,
  `Cart Quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`ProductID`, `Product Name`, `Product Description`, `Product Cost`, `Cart Quantity`) VALUES
(1, 'Wireless Mouse', 'Ergonomic wireless mouse with adjustable DPI and long battery life.', 20, 0),
(2, 'Mechanical Keyboard', 'Compact mechanical keyboard with tactile switches and RGB lighting', 60, 0),
(3, 'USB-C Hub', '6-in-1 USB-C hub with HDMI, USB 3.0 ports, and SD card reader', 30, 0),
(4, 'Noise Cancelling Headphones', 'Over-ear headphones with active noise cancellation and comfortable padding', 90, 0),
(5, 'Laptop Stand', 'Adjustable aluminum laptop stand for improved posture and cooling', 25, 0),
(6, 'Webcam HD', '1080p HD webcam with built-in microphone', 45, 0),
(7, 'Wireless Charger', 'Fast wireless charging pad', 28, 0),
(8, 'Bluetooth Speaker', 'Portable speaker with 10-hour battery life', 55, 0),
(9, 'External SSD', '1TB USB-C external solid state drive', 110, 0),
(10, 'USB-C Cable', '2 meter braided USB-C charging cable', 12, 0),
(11, 'Laptop Sleeve', 'Protective 15-inch neoprene laptop sleeve', 22, 0),
(12, 'Gaming Mouse', 'High precision gaming mouse with RGB lighting', 48, 0),
(13, 'Keyboard Wrist Rest', 'Memory foam wrist rest for keyboards', 18, 0),
(14, 'Monitor Stand', 'Adjustable monitor riser for desk setups', 35, 0),
(15, 'USB Flash Drive', '128GB USB 3.0 flash storage drive', 20, 0),
(16, 'Desk Lamp', 'LED desk lamp with adjustable brightness', 32, 0),
(17, 'Ethernet Cable', 'Cat6 ethernet cable 10 feet', 9, 0),
(18, 'Power Strip', '6-outlet surge protector power strip', 26, 0),
(19, 'Wireless Earbuds', 'Bluetooth wireless earbuds with case', 65, 0),
(20, 'Mouse Pad XL', 'Extended mouse pad for keyboard and mouse', 17, 0);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
