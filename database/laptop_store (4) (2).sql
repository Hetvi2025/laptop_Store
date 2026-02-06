-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 28, 2025 at 04:24 PM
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
-- Database: `laptop_store`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `name` varchar(30) NOT NULL,
  `email` varchar(45) NOT NULL,
  `password` varchar(45) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `name`, `email`, `password`) VALUES
(1, 'admin', 'admin01@gmail.com', '123456');

-- --------------------------------------------------------

--
-- Table structure for table `brand`
--

CREATE TABLE `brand` (
  `brand_id` int(11) NOT NULL,
  `brand_name` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `brand`
--

INSERT INTO `brand` (`brand_id`, `brand_name`) VALUES
(6, 'Acer'),
(9, 'Alienvare'),
(7, 'Apple'),
(5, 'Asus'),
(2, 'Dell'),
(4, 'HP'),
(1, 'Lenovo'),
(10, 'MSI'),
(8, 'Samsung');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cart_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `laptop_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`category_id`, `category_name`) VALUES
(6, '2 in 1 laptop'),
(8, 'Business'),
(5, 'Chromebook'),
(1, 'Gaming Laptop'),
(9, 'Macbook'),
(3, 'Notebook'),
(4, 'ultrabook'),
(7, 'Workstation');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `created_at`) VALUES
(1, 'nensi vasoya', 'ABC@gmail.com', 'abcc', 'qwgh dgjhj fgv dftyug gfk thnb', '2025-12-21 09:29:42');

-- --------------------------------------------------------

--
-- Table structure for table `coupon`
--

CREATE TABLE `coupon` (
  `coupon_id` int(11) NOT NULL,
  `code` varchar(50) NOT NULL,
  `discount_percent` decimal(5,2) NOT NULL,
  `valid_till` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `coupon`
--

INSERT INTO `coupon` (`coupon_id`, `code`, `discount_percent`, `valid_till`) VALUES
(1, 'QWE23', 6.00, '2025-12-13');

-- --------------------------------------------------------

--
-- Table structure for table `laptop`
--

CREATE TABLE `laptop` (
  `laptop_id` int(11) NOT NULL,
  `brand_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `laptop_name` varchar(50) NOT NULL,
  `processor` varchar(35) NOT NULL,
  `ram` varchar(35) NOT NULL,
  `storage` varchar(35) NOT NULL,
  `graphics` varchar(35) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 0,
  `description` varchar(45) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `laptop`
--

INSERT INTO `laptop` (`laptop_id`, `brand_id`, `category_id`, `laptop_name`, `processor`, `ram`, `storage`, `graphics`, `price`, `stock`, `quantity`, `description`, `image_path`) VALUES
(25, 5, 5, 'Acre Aspire 15', 'AMD Ryzen R5 7430u', '8 GB', '256 GB', 'AMD Radeon Graphics', 50000.00, -1, 68, 'ggnnn', 'photo/692d927f5c949_hpflip.jpg'),
(27, 7, 9, 'Apple MacBook Air (M4)', 'Intel i9-13980HX', '32GB', '2TB SSD', 'NVIDIA GeForce RTX 4050 6GB of GDDR', 159999.00, 0, 20, 'Apple’s current “everyday / portable” MacBook', 'photo/692e59bc129ba_apple.jpg'),
(29, 8, 1, 'Samsung Galaxy Book5 360', 'Intel i9-13980HX', '32GB', '512GB SSD', '10-core GPU', 79999.00, 0, 20, 'A modern 2-in-1 convertible laptop with 360° ', 'photo/692e5abd94af2_samsung.jpg'),
(30, 5, 7, 'ASUS Zenbook 14 OLED', 'Intel i5-1240P', '8 GB', '512  GB', 'AMD Radeon Graphics', 69999.00, 0, 0, 'A sleek, ultra-portable 14″ OLED laptop. Thin', 'photo/692e5b38b8463_asus1.jpg'),
(31, 2, 1, 'Dell G15 Gaming Laptop', 'Intel i5-1240P', '8 GB', '256GB SSD', 'AMD Radeon', 39999.00, 0, 15, 'From Dell’s gaming-oriented lineup (G Series)', 'photo/692e5be8d620a_dell.jpg'),
(32, 6, 1, 'Acer NITRO V 15 Gaming Laptop', 'Intel i9-13980HX', '16GB', '1TB SSD', '10-core GPU', 57999.00, 0, 25, 'A gaming-oriented laptop with dedicated GPU ', 'photo/692e5cb86de63_acer2.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `laptop_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `coupon_id` int(11) DEFAULT NULL,
  `discount` decimal(10,2) DEFAULT 0.00,
  `payment_status` varchar(25) DEFAULT NULL,
  `order_date` date NOT NULL,
  `updated` tinyint(1) DEFAULT 0,
  `order_status` varchar(20) NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `laptop_id`, `quantity`, `price`, `total_amount`, `coupon_id`, `discount`, `payment_status`, `order_date`, `updated`, `order_status`) VALUES
(28, 5, 27, 1, 159999.00, 159999.00, NULL, 0.00, 'Success', '2025-12-08', 0, 'Pending'),
(29, 5, 25, 1, 50000.00, 50000.00, NULL, 0.00, 'Success', '2025-12-08', 0, 'Pending'),
(30, 5, 31, 1, 39999.00, 39999.00, NULL, 0.00, 'Success', '2025-12-08', 0, 'Pending'),
(31, 5, 27, 1, 159999.00, 150399.06, 1, 9599.94, 'Success', '2025-12-08', 0, 'Pending'),
(32, 5, 29, 1, 79999.00, 79999.00, NULL, 0.00, 'Success', '2025-12-08', 0, 'Pending'),
(33, 5, 29, 1, 79999.00, 79999.00, NULL, 0.00, 'Success', '2025-12-08', 0, 'Pending'),
(34, 5, 29, 1, 79999.00, 79999.00, NULL, 0.00, 'Success', '2025-12-08', 0, 'Pending'),
(35, 5, 25, 1, 50000.00, 50000.00, NULL, 0.00, 'Success', '2025-12-08', 0, 'Pending'),
(36, 5, 25, 1, 50000.00, 50000.00, NULL, 0.00, 'Success', '2025-12-09', 0, 'Pending'),
(37, 5, 30, 1, 69999.00, 69999.00, NULL, 0.00, 'Success', '2025-12-09', 0, 'Pending'),
(38, 5, 29, 1, 79999.00, 79999.00, NULL, 0.00, 'Success', '2025-12-09', 0, 'Pending'),
(39, 5, 29, 1, 79999.00, 79999.00, NULL, 0.00, 'Success', '2025-12-09', 0, 'Pending'),
(40, 5, 31, 1, 39999.00, 39999.00, NULL, 0.00, 'Success', '2025-12-22', 0, 'Pending'),
(41, 5, 32, 1, 57999.00, 57999.00, NULL, 0.00, 'Success', '2025-12-22', 0, 'Pending'),
(42, 5, 29, 1, 79999.00, 79999.00, NULL, 0.00, 'Success', '2025-12-22', 0, 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `payment_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `payment_method` varchar(25) NOT NULL,
  `payment_date` date NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment`
--

INSERT INTO `payment` (`payment_id`, `order_id`, `payment_method`, `payment_date`, `amount`, `status`) VALUES
(24, 28, 'COD', '2025-12-08', 0.00, 'Success'),
(25, 30, 'COD', '2025-12-08', 0.00, 'Success'),
(26, 31, 'COD', '2025-12-08', 150399.06, 'Success'),
(27, 32, 'COD', '2025-12-08', 0.00, 'Success'),
(28, 33, 'COD', '2025-12-08', 0.00, 'Success'),
(29, 34, 'COD', '2025-12-08', 0.00, 'Success'),
(30, 35, 'COD', '2025-12-08', 0.00, 'Success'),
(31, 38, 'COD', '2025-12-09', 199998.00, 'Success'),
(32, 39, 'COD', '2025-12-09', 79999.00, 'Success'),
(33, 42, 'UPI', '2025-12-22', 177997.00, 'Success');

-- --------------------------------------------------------

--
-- Table structure for table `review`
--

CREATE TABLE `review` (
  `review_id` int(11) NOT NULL,
  `laptop_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `review_text` varchar(255) DEFAULT NULL,
  `review_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `review`
--

INSERT INTO `review` (`review_id`, `laptop_id`, `user_id`, `rating`, `review_text`, `review_date`) VALUES
(2, 25, 3, 4, 'this is a good product but packaging is not good', '2025-12-01'),
(3, 31, 3, 4, 'good laptop', '2025-12-03');

-- --------------------------------------------------------

--
-- Table structure for table `subscribers`
--

CREATE TABLE `subscribers` (
  `id` int(11) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `subscribed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subscribers`
--

INSERT INTO `subscribers` (`id`, `email`, `subscribed_at`) VALUES
(1, 'admin@gmail.com', '2025-12-01 12:25:44'),
(2, 'mcaprojectrk@gmail.com', '2025-12-01 12:27:36');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `user_id` int(11) NOT NULL,
  `user_name` varchar(40) NOT NULL,
  `email` varchar(35) NOT NULL,
  `password` varchar(30) NOT NULL,
  `phone` varchar(10) NOT NULL,
  `address` varchar(50) NOT NULL,
  `profile_photo` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `user_name`, `email`, `password`, `phone`, `address`, `profile_photo`) VALUES
(3, 'mca', 'mcaprojectrk@gmail.com', '123456', '9876543456', 'kalavad', 'img/1764607231_default.png'),
(5, 'nensi', 'vasoyanensi39@gmail.com', '1234567', '9876541234', 'rajkot', ''),
(6, 'nensi', 'ABC@gmail.com', '123456', '9876543212', 'rajkot', '');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `wishlist_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `laptop_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`wishlist_id`, `user_id`, `laptop_id`) VALUES
(8, 5, 30);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `brand`
--
ALTER TABLE `brand`
  ADD PRIMARY KEY (`brand_id`),
  ADD UNIQUE KEY `brand_name` (`brand_name`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `laptop_id` (`laptop_id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `category_name` (`category_name`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `coupon`
--
ALTER TABLE `coupon`
  ADD PRIMARY KEY (`coupon_id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `laptop`
--
ALTER TABLE `laptop`
  ADD PRIMARY KEY (`laptop_id`),
  ADD KEY `brand_id` (`brand_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `laptop_id` (`laptop_id`),
  ADD KEY `fk_orders_coupon` (`coupon_id`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `review`
--
ALTER TABLE `review`
  ADD PRIMARY KEY (`review_id`),
  ADD KEY `laptop_id` (`laptop_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `subscribers`
--
ALTER TABLE `subscribers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`wishlist_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `laptop_id` (`laptop_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `brand`
--
ALTER TABLE `brand`
  MODIFY `brand_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `coupon`
--
ALTER TABLE `coupon`
  MODIFY `coupon_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `laptop`
--
ALTER TABLE `laptop`
  MODIFY `laptop_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `review`
--
ALTER TABLE `review`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `subscribers`
--
ALTER TABLE `subscribers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `wishlist_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`),
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`laptop_id`) REFERENCES `laptop` (`laptop_id`);

--
-- Constraints for table `laptop`
--
ALTER TABLE `laptop`
  ADD CONSTRAINT `laptop_ibfk_1` FOREIGN KEY (`brand_id`) REFERENCES `brand` (`brand_id`),
  ADD CONSTRAINT `laptop_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `category` (`category_id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_coupon` FOREIGN KEY (`coupon_id`) REFERENCES `coupon` (`coupon_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`laptop_id`) REFERENCES `laptop` (`laptop_id`);

--
-- Constraints for table `payment`
--
ALTER TABLE `payment`
  ADD CONSTRAINT `payment_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`);

--
-- Constraints for table `review`
--
ALTER TABLE `review`
  ADD CONSTRAINT `review_ibfk_1` FOREIGN KEY (`laptop_id`) REFERENCES `laptop` (`laptop_id`),
  ADD CONSTRAINT `review_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`);

--
-- Constraints for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD CONSTRAINT `wishlist_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`),
  ADD CONSTRAINT `wishlist_ibfk_2` FOREIGN KEY (`laptop_id`) REFERENCES `laptop` (`laptop_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
