-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 19, 2023 at 05:58 PM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 8.1.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `glamup_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(50) NOT NULL,
  `fullname` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `mobile_num` varchar(10) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `fullname`, `email`, `password`, `mobile_num`, `created_at`) VALUES
(6, 'Glamup', 'glamup22@gmail.com', '$2y$10$mHLWwO0hY35trqX06w0cb.k9pDVxTTPaApJPRKc1BudDZfAdxkADK', '9811252023', '2023-11-26 21:01:04'),
(8, 'Aabishkar Shrestha', 'bb@example.com', '$2y$10$WYFC6uo5Q0LlEEUwoftggOqbatqk0KkSZeGNoVS1nR43Mwfg.kTky', '1234567896', '2023-12-08 09:19:47'),
(9, 'Aabishkar Shrestha', 'a@example.com', '$2y$10$uAeCCstRMphYVIXYCQ.jret3oSReDnZ.UjNJpszOdCo2SYvLazUcG', '9845612345', '2023-12-19 19:07:13'),
(11, 'Aabishkar Shrestha', 'test@example.com', '$2y$10$.ybyrp2GdPKOyhuxdddbQeNdsbhJZq/jV7BwISQrRTBNCmRod.Bf.', '9860541478', '2023-12-19 22:35:36'),
(13, 'Aabishkar Shrestha', 'cc@example.com', '$2y$10$FYGByVRk2B.jIASV77qoXOCA/VqsJVfxjW6vdtQcvqvGSn7dxh9MK', '9860541478', '2023-12-19 22:40:24');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cart_id` int(50) NOT NULL,
  `product_id` int(50) NOT NULL,
  `quantity` int(11) NOT NULL,
  `customer_id` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`cart_id`, `product_id`, `quantity`, `customer_id`) VALUES
(111, 52, 1, 45);

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `customer_id` int(50) NOT NULL,
  `fullname` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `mobile_num` varchar(10) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `otp` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`customer_id`, `fullname`, `email`, `password`, `mobile_num`, `created_at`, `otp`) VALUES
(45, 'paribesh shrestha', 'paribesh76@gmail.com', '$2y$10$vRZ.JVyv6eV50/iOfiQhhug/PoZnECwB9W2ZOtju/5rZXAjDCplHG', '9876543210', '2023-11-26 21:05:01', NULL),
(46, 'Aabishkar Shrestha', 'aaviscar09@gmail.com', '$2y$10$U5iCU/PTH0Sgs78/siIgnO0awUXSinBTERZKRiuIebRseQrOgsTUa', '1245201235', '2023-12-07 18:49:51', '982719'),
(47, 'Aabishkar Shrestha', 'bb@example.com', '$2y$10$uYw53SDt.aYa0/Mvq5bHD.LOqwfaeIP3.58zZhcSh5OHq8IsTDnKq', '8475123654', '2023-12-19 18:59:24', '532221');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `message_id` int(11) NOT NULL,
  `fullname` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `message` varchar(255) NOT NULL,
  `message_date` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`message_id`, `fullname`, `email`, `message`, `message_date`) VALUES
(9, 'paribesh shrestha', 'paribesh76@gmail.com', 'nice products thank you for this kind of service......', '2023-11-26');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `total_price` int(11) NOT NULL,
  `product_name` varchar(50) NOT NULL,
  `customer_name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `address` varchar(50) NOT NULL,
  `payment` varchar(10) NOT NULL,
  `status` varchar(20) NOT NULL,
  `order_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `customer_id`, `product_id`, `total_price`, `product_name`, `customer_name`, `email`, `address`, `payment`, `status`, `order_date`) VALUES
(339, 47, 54, 23800, 'Men pants', 'Aabishkar Shrestha', 'test@example.com', 'pepsicola,Kathmandu', 'COD', 'Completed', '2023-12-19 20:40:17'),
(340, 47, 54, 25200, 'Men pants', 'Aabishkar Shrestha', 'test@example.com', 'pepsicola,Kathmandu', 'COD', 'Completed', '2023-12-19 20:43:45');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(50) NOT NULL,
  `name` varchar(50) NOT NULL,
  `category` varchar(10) NOT NULL,
  `price` int(10) NOT NULL,
  `quantity` int(10) NOT NULL,
  `img_main` varchar(50) NOT NULL,
  `img2` varchar(50) NOT NULL,
  `img3` varchar(50) NOT NULL,
  `img4` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `admin_id` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `name`, `category`, `price`, `quantity`, `img_main`, `img2`, `img3`, `img4`, `description`, `created_at`, `admin_id`) VALUES
(53, 'Mens Hoodie', 'Men', 1500, 1, 'viber_image_2023-11-26_20-30-37-847.png', 'images (3).jpeg', '345.png', '678.png', 'Premium quality products only.', '2023-11-26 15:31:12', 6),
(54, 'Men pants', 'Men', 1400, 1, 'p2.png', 'p3.png', 'p1.png', 'p4.png', 'High quality pants .', '2023-11-26 15:35:17', 6),
(55, 'Mens jacket', 'Men', 2000, 1, 'ja1.png', 'ja3.png', 'jac2.png', 'ja4.png', 'High quality jacket product', '2023-11-26 15:43:30', 6),
(56, 'Mens Shirts', 'Men', 1000, 1, 's2.png', 's1.png', 's3.png', 's4.jpg', 'Special offers.', '2023-11-26 15:50:06', 6),
(57, 'Long Jacket', 'Women', 1500, 1, 'fgh.jpg', 'abs.jpg', 'cde.jpg', 'tye.png', 'A long coat is a type of outerwear garment that extends below the waist and typically falls to the knees or even further down the legs. It is designed to provide warmth and protection against cold weather. ', '2023-11-26 15:58:08', 6),
(58, 'Jackets', 'Women', 1800, 1, 'w1.jpg', 'w2.jpg', 'w3.jpg', 'w4.jpg', 'Premium quality fiber with stylish design', '2023-11-26 16:02:57', 6),
(59, 'Pants', 'Women', 1000, 1, 'pa1.jpg', 'pa2.jpg', 'pa3.jpg', 'pa4.jpg', 'A pant is a type of outerwear garment that extends below the waist and typically falls to the knees or even further down the legs. ', '2023-11-26 16:12:09', 6),
(60, 'Woolen Tshirt', 'Women', 1200, 1, 'sh1.jpg', 'sh2.jpg', 'sh3.jpg', 'sh4.jpg', 'A Woolen Tshirt is a type of outerwear garment that extends below the waist and typically falls to the knees or even further down the legs. ', '2023-11-26 16:14:37', 6),
(61, 'Jackets', 'Child', 1500, 1, 'k1.jpg', 'k2.png', 'k3.jpg', 'k4.jpg', 'A jacket is a type of outerwear garment that extends below the waist and typically falls to the knees or even further down the legs. ', '2023-11-26 16:17:56', 6),
(62, 'Pants', 'Child', 1000, 1, 'kp1.jpg', 'kp2.jpg', 'kp3.jpg', 'kp4.jpg', 'A Kid Pants is a type of outerwear garment that extends below the waist and typically falls to the knees or even further down the legs. ', '2023-11-26 16:21:14', 6),
(63, 'Tshirt', 'Child', 1200, 1, 'ts1.jpg', 'ts2.jpg', 'ts3.jpg', 'ts4.jpg', 'A long coat is a type of outerwear garment to make you look like you are comfortable.', '2023-11-26 16:23:28', 6),
(64, 'Unique Jackets', 'Child', 1500, 1, 'viber_image_2023-11-26_21-59-36-488.jpg', 'viber_image_2023-11-26_21-59-37-681.jpg', 'viber_image_2023-11-26_21-59-39-740.jpg', 'viber_image_2023-11-26_21-59-40-632.jpg', 'A Unique Jackets is a type of outerwear garment that extends below the waist and typically falls to the knees or even further down the legs. ', '2023-11-26 16:25:14', 6);

-- --------------------------------------------------------

--
-- Table structure for table `recommended_products`
--

CREATE TABLE `recommended_products` (
  `product_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `img` varchar(255) DEFAULT NULL,
  `rating` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `recommended_products`
--

INSERT INTO `recommended_products` (`product_id`, `name`, `category`, `price`, `description`, `img`, `rating`) VALUES
(1, 'Hoodie', 'Mens', '500.00', 'Description for Hoodie.', 'images (3).', 3),
(2, 'Mens pant', 'Mens	', '1400.00', 'Description for Mens pant.', 'p2.png', 4),
(3, 'Long jacket', 'Women', '2500.00', 'Description for long jacket.', 'fgh.jpg', 5),
(4, 'Jackets', 'Women', '700.00', 'Description for jackets.', 'w2.jpg', 5),
(5, 'Woolen Tshirt', 'Women', '1000.00', 'Description for Woolen Tshirt.', 'sh3.jpg', 5),
(6, 'Jackets', 'Child', '1000.00', 'Description forJackets.', 'k3.jpg', 5),
(7, 'Pants', 'Child', '1000.00', 'Description for Pants.', 'kp4.jpg', 5),
(8, 'Tshirt', 'Child', '1200.00', 'Description for Tshirt.', 'ts3.jpg', 5);

-- --------------------------------------------------------

--
-- Table structure for table `shipping_details`
--

CREATE TABLE `shipping_details` (
  `shipping_id` int(11) NOT NULL,
  `fullname` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `mobile_num` int(10) NOT NULL,
  `address` varchar(50) NOT NULL,
  `zip` varchar(10) NOT NULL,
  `customer_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `shipping_details`
--

INSERT INTO `shipping_details` (`shipping_id`, `fullname`, `email`, `mobile_num`, `address`, `zip`, `customer_id`) VALUES
(58, 'paribesh shrestha', 'paribesh76@gmail.com', 2147483647, '09,kathmandu', '66745', 45),
(59, 'paribesh shrestha', 'paribesh76@gmail.com', 2147483647, '09,kathmandu', '66745', 45),
(60, 'paribesh shrestha', 'paribesh76@gmail.com', 2147483647, '09,kathmandu', '66745', 45),
(61, 'aabiskar shrestha', 'aabiskar54@gmail.com', 2147483647, 'o6,kathmandu', '66745', 45),
(62, 'Aabishkar Shrestha', 'test@example.com', 2147483647, 'pepsicola,Kathmandu', '123456', 46),
(63, 'Aabishkar Shrestha', 'test@example.com', 2147483647, 'pepsicola,Kathmandu', '123456', 47),
(64, 'Aabishkar Shrestha', 'test@example.com', 2147483647, 'pepsicola,Kathmandu', '123456', 47),
(65, 'Aabishkar Shrestha', 'test@example.com', 2147483647, 'pepsicola,Kathmandu', '123456', 47),
(66, 'Aabishkar Shrestha', 'test@example.com', 2147483647, 'pepsicola,Kathmandu', '123456', 47),
(67, 'Aabishkar Shrestha', 'test@example.com', 2147483647, 'pepsicola,Kathmandu', '123456', 47),
(68, 'Aabishkar Shrestha', 'test@example.com', 2147483647, 'pepsicola,Kathmandu', '123456', 47),
(69, 'Aabishkar Shrestha', 'test@example.com', 2147483647, 'pepsicola,Kathmandu', '123456', 47),
(70, 'Aabishkar Shrestha', 'test@example.com', 2147483647, 'pepsicola,Kathmandu', '123456', 47),
(71, 'Aabishkar Shrestha', 'test@example.com', 2147483647, 'pepsicola,Kathmandu', '123456', 47),
(72, 'Aabishkar Shrestha', 'test@example.com', 2147483647, 'pepsicola,Kathmandu', '123456', 47),
(73, 'Aabishkar Shrestha', 'test@example.com', 2147483647, 'pepsicola,Kathmandu', '123456', 47),
(74, 'Aabishkar Shrestha', 'test@example.com', 2147483647, 'pepsicola,Kathmandu', '123456', 47),
(75, 'Aabishkar Shrestha', 'test@example.com', 2147483647, 'pepsicola,Kathmandu', '123456', 47),
(76, 'Aabishkar Shrestha', 'test@example.com', 2147483647, 'pepsicola,Kathmandu', '123456', 47),
(77, 'Aabishkar Shrestha', 'test@example.com', 2147483647, 'pepsicola,Kathmandu', '123456', 47),
(78, 'Aabishkar Shrestha', 'test@example.com', 2147483647, 'pepsicola,Kathmandu', '123456', 47),
(79, 'Aabishkar Shrestha', 'test@example.com', 2147483647, 'pepsicola,Kathmandu', '123456', 47),
(80, 'Aabishkar Shrestha', 'test@example.com', 2147483647, 'pepsicola,Kathmandu', '123456', 47);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `cart_ibfk_1` (`customer_id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`customer_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`message_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `orders_ibfk_1` (`customer_id`),
  ADD KEY `orders_ibfk_2` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `products_ibfk_1` (`admin_id`);

--
-- Indexes for table `recommended_products`
--
ALTER TABLE `recommended_products`
  ADD PRIMARY KEY (`product_id`),
  ADD UNIQUE KEY `uc_name_category` (`name`,`category`);

--
-- Indexes for table `shipping_details`
--
ALTER TABLE `shipping_details`
  ADD PRIMARY KEY (`shipping_id`),
  ADD KEY `shipping_details_ibfk_1` (`customer_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cart_id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=143;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `customer_id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `message_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=341;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `recommended_products`
--
ALTER TABLE `recommended_products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `shipping_details`
--
ALTER TABLE `shipping_details`
  MODIFY `shipping_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=81;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`admin_id`) ON DELETE CASCADE;

--
-- Constraints for table `shipping_details`
--
ALTER TABLE `shipping_details`
  ADD CONSTRAINT `shipping_details_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
