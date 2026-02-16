
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


--
-- Database: `sdc310l_project_db`

-- Table structure for table `products`
--

CREATE TABLE `products` (
  `ProductID` int(11) NOT NULL,
  `Product Name` varchar(25) NOT NULL,
  `Product Description` varchar(250) NOT NULL,
  `Product Cost` decimal(10,0) NOT NULL,
  `Cart Quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



INSERT INTO `products` (`ProductID`, `Product Name`, `Product Description`, `Product Cost`, `Cart Quantity`) VALUES
(1, 'Wireless Mouse', 'Ergonomic wireless mouse with adjustable DPI and long battery life.', '20', 0),
(2, 'Mechanical Keyboard', 'Compact mechanical keyboard with tactile switches and RGB lighting', '60', 0),
(3, 'USB-C Hub', '6-in-1 USB-C hub with HDMI, USB 3.0 ports, and SD card reader', '30', 0),
(4, 'Noise Cancelling Headphon', 'Over-ear headphones with active noise cancellation and comfortable padding', '90', 0),
(5, 'Laptop Stand', 'Adjustable aluminum laptop stand for improved posture and cooling', '25', 0);
COMMIT;
