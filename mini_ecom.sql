-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 26, 2026 at 07:48 AM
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
-- Database: `mini_ecom`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `email`, `password`) VALUES
(1, 'admin@example.com', 'admin123');

-- --------------------------------------------------------

--
-- Table structure for table `attributes`
--

CREATE TABLE `attributes` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attributes`
--

INSERT INTO `attributes` (`id`, `name`) VALUES
(1, 'Size'),
(2, 'Color'),
(3, 'Material'),
(4, 'RAM'),
(5, 'Storage');

-- --------------------------------------------------------

--
-- Table structure for table `attribute_values`
--

CREATE TABLE `attribute_values` (
  `id` int(11) NOT NULL,
  `attribute_id` int(11) NOT NULL,
  `value` varchar(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attribute_values`
--

INSERT INTO `attribute_values` (`id`, `attribute_id`, `value`) VALUES
(1, 1, 'XS'),
(2, 1, 'S'),
(3, 1, 'M'),
(4, 1, 'L'),
(5, 1, 'XL'),
(6, 1, 'XXL'),
(7, 2, 'Red'),
(8, 2, 'Blue'),
(9, 2, 'Black'),
(10, 2, 'White'),
(11, 2, 'Green'),
(12, 2, 'Yellow'),
(13, 3, 'Cotton'),
(14, 3, 'Polyester'),
(15, 3, 'Silk'),
(16, 3, 'Leather'),
(17, 3, 'Wool'),
(18, 4, '2GB'),
(19, 4, '4GB'),
(20, 4, '6GB'),
(21, 4, '8GB'),
(22, 4, '16GB'),
(23, 4, '32GB'),
(24, 5, '32GB'),
(25, 5, '64GB'),
(26, 5, '128GB'),
(27, 5, '256GB'),
(28, 5, '512GB'),
(29, 5, '1TB');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `slug` varchar(160) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`) VALUES
(1, 'Men', 'men'),
(2, 'Women', 'women'),
(3, 'Kids', 'kids'),
(4, 'Footwear', 'footwear'),
(5, 'Accessories', 'accessories'),
(6, 'Mobiles', 'mobiles'),
(7, 'Laptops', 'laptops'),
(8, 'Headphones', 'headphones'),
(9, 'Cameras', 'cameras'),
(10, 'Smart Watches', 'smart-watches');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(160) NOT NULL,
  `customer_email` varchar(160) NOT NULL,
  `customer_phone` varchar(40) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(120) DEFAULT NULL,
  `pincode` varchar(20) DEFAULT NULL,
  `payment_method` varchar(40) DEFAULT 'COD',
  `grand_total` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_name`, `customer_email`, `customer_phone`, `address`, `city`, `pincode`, `payment_method`, `grand_total`, `created_at`) VALUES
(1, 'Iman Kalyan Bhunia', 'imankalyan13919@gmail.gmail.com', '07477891448', 'Kharigerya, chakbajit, debra, paschim Medinipur', 'Debra', '721136', 'COD', 121000.00, '2025-11-11 10:23:47'),
(2, 'Iman Kalyan Bhunia', 'imankalyan13919@gmail.gmail.com', '07477891448', 'Kharigerya, chakbajit, debra, paschim Medinipur', 'Debra', '721136', 'COD', 44990.00, '2025-11-11 12:46:51'),
(3, 'Iman Kalyan Bhunia', 'imankalyan13919@gmail.gmail.com', '9832973706', 'Kharigerya, chakbajit, debra, paschim Medinipur', 'Debra', '721136', 'COD', 45986.00, '2025-11-11 13:13:28'),
(4, 'Iman Kalyan Bhunia', 'imankalyan13919@gmail.gmail.com', '9832973706', 'Kharigerya, chakbajit, debra, paschim Medinipur', 'Debra', '721136', 'COD', 121000.00, '2025-11-11 13:49:58'),
(5, 'Mrinal Das', 'mrinaldas84158@gmail.com', '7029090729', 'luxarymess,greenpark durgamandir,mohanpur,barrackpore,-700121', 'barrackpore', '700121', 'COD', 375000.00, '2025-11-21 05:17:22');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `variation_id` int(11) DEFAULT NULL,
  `qty` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `variation_id`, `qty`, `price`) VALUES
(1, 1, 1, NULL, 1, 121000.00),
(2, 2, 2, 4, 1, 44990.00),
(3, 3, 3, 5, 2, 498.00),
(4, 3, 2, 4, 1, 44990.00),
(5, 4, 1, 20, 1, 121000.00),
(6, 5, 5, 11, 10, 37500.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(180) NOT NULL,
  `description` text DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `base_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('Draft','Active','Out of Stock') NOT NULL DEFAULT 'Draft',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `category_id`, `base_price`, `status`, `created_at`) VALUES
(1, 'Samsung s25 ultra', 'Get personalized briefings throughout the day from the all-new Now Brief. Start your morning with a run-down of the day ahead. Then recap the day\'s events in the evening with daily activity insights.', 6, 129999.00, 'Active', '2025-11-11 10:22:01'),
(2, 'Canon R100 Mirrorless Camera RF-S 18-45mm f/4.5-6.3 IS STM', 'This Canon R100 Mirrorless Camera features a RF-S 18-45 mm lens, which provides a wide range of focal lengths for capturing everything from landscapes to portraits. With its mirrorless design, this camera offers fast and accurate autofocus, as well as the ability to shoot in low-light conditions. With Creative Assist Mode, Hybrid Auto Mode, and Silent Mode for Quiet Operation, this camera is sure to impress with its performance and image quality.', 9, 64995.00, 'Active', '2025-11-11 12:46:05'),
(3, 'Men Colorblock Casual Jacket', 'It is a good jacket but the fabric is not as described, it is polyester inside, everything else is good, the look is also good.', 1, 2599.00, 'Active', '2025-11-11 12:51:10'),
(4, 'Fastrack Revoltt XR1-1.38|BT Calling|Fast Charge|100+ Sports Mode|IP68|Calculator|Fashion Smartwatch  (Black Strap, Free Size)', '1.28\" UltraVU Display with Bright Pixel Resolution,SingleSync BT Calling with Advanced Chipset, Calculator, AI Voice Assistant, 100+ Sports Modes, One Click Health Measurement, Auto Stress Monitor, 24x7 Heart Rate Monitor, SpO2 and Sleep Monitor with REM Sleep, Breathe Exercise, Alarm, Stopwatch and Timer, Notifications, Weather Display, Camera and Music Control', 10, 3995.00, 'Active', '2025-11-11 13:17:58'),
(5, 'Samsung Galaxy Book4 Metal Intel Core i3 13th Gen 1315U - (8 GB/512 GB SSD/Windows 11 Home) NP750XGJ-LG9IN Thin and Light Laptop  (15.6 Inch, Gray, 1.55 Kg, With MS Office)', 'Galaxy Book4 is encased in a full metal body that weighs just 1.55 kg, so it\'s sleek, and compact. And with a large 39.62 cm (15.6) Full HD display, you can enjoy a crisp and vibrant picture onscreen.', 7, 57499.00, 'Active', '2025-11-11 13:27:25'),
(6, 'Women Printed Cotton Rayon A-line Kurta  (Red)', 'Women Printed Cotton Rayon A-line Kurta  (Red)', 2, 999.00, 'Active', '2025-11-11 13:39:44');

-- --------------------------------------------------------

--
-- Table structure for table `product_attribute_values`
--

CREATE TABLE `product_attribute_values` (
  `product_id` int(11) NOT NULL,
  `attribute_id` int(11) NOT NULL,
  `value_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_attribute_values`
--

INSERT INTO `product_attribute_values` (`product_id`, `attribute_id`, `value_id`) VALUES
(1, 2, 10),
(1, 4, 21),
(1, 4, 22),
(1, 5, 28),
(2, 2, 9),
(3, 2, 8),
(3, 2, 10),
(3, 2, 11),
(3, 3, 13),
(4, 2, 8),
(4, 2, 9),
(5, 2, 9),
(5, 2, 10),
(5, 4, 21),
(5, 4, 22),
(5, 5, 27),
(5, 5, 28),
(6, 2, 7),
(6, 2, 8),
(6, 3, 13);

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `path` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `path`) VALUES
(2, 2, 'uploads/images/p_2_6913300dcafbb.webp'),
(3, 3, 'uploads/images/p_3_6913313ec88c9.webp'),
(4, 4, 'uploads/images/p_4_69133786428d3.webp'),
(5, 5, 'uploads/images/p_5_691339bd85551.webp'),
(6, 6, 'uploads/images/p_6_69133ca0bf7ec.webp'),
(9, 1, 'uploads/images/p_1_69133d41ab5c8.webp');

-- --------------------------------------------------------

--
-- Table structure for table `product_variations`
--

CREATE TABLE `product_variations` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `sku` varchar(160) NOT NULL,
  `combination_json` longtext NOT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `stock` int(11) NOT NULL DEFAULT 0,
  `status` enum('Active','Hidden') NOT NULL DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_variations`
--

INSERT INTO `product_variations` (`id`, `product_id`, `sku`, `combination_json`, `price`, `stock`, `status`) VALUES
(4, 2, 'Canon R100 Mirrorless Camera RF-S 18-45mm f/4.5-6.3 IS STM', '{\"2\":9}', 44990.00, 18, 'Active'),
(5, 3, 'MOTREX', '{\"2\":8,\"3\":13}', 498.00, 53, 'Active'),
(6, 3, 'MOTREX', '{\"2\":11,\"3\":13}', 510.00, 30, 'Active'),
(7, 3, 'MOTREX', '{\"2\":10,\"3\":13}', 648.00, 100, 'Active'),
(8, 4, 'Fastrack Revoltt XR1-1.38|BT Calling|Fast Charge|100+ Sports Mode|IP68|Calculator|Fashion Smartwatch  (Black Strap, Free Size)', '{\"2\":9}', 1499.00, 43, 'Active'),
(9, 4, 'Fastrack Revoltt XR1-1.38|BT Calling|Fast Charge|100+ Sports Mode|IP68|Calculator|Fashion Smartwatch  (Blue Strap, Free Size)', '{\"2\":8}', 1499.00, 32, 'Active'),
(10, 5, 'Samsung Galaxy Book4 Metal Intel Core i3 13th Gen 1315U - (16 GB/256 GB SSD/Windows 11 Home) NP750XGJ-LG9IN Thin and Light Laptop  (15.6 Inch, Black, 1.55 Kg, W', '{\"2\":9,\"4\":22,\"5\":27}', 35000.00, 12, 'Active'),
(11, 5, 'Samsung Galaxy Book4 Metal Intel Core i3 13th Gen 1315U - (16 GB/512 GB SSD/Windows 11 Home) NP750XGJ-LG9IN Thin and Light Laptop  (15.6 Inch, Black, 1.55 Kg, W', '{\"2\":9,\"4\":22,\"5\":28}', 37500.00, 13, 'Active'),
(12, 5, 'Samsung Galaxy Book4 Metal Intel Core i3 13th Gen 1315U - (8 GB/256 GB SSD/Windows 11 Home) NP750XGJ-LG9IN Thin and Light Laptop  (15.6 Inch,Black, 1.55 Kg, Wit', '{\"2\":9,\"4\":21,\"5\":27}', 34000.00, 45, 'Active'),
(13, 5, 'Samsung Galaxy Book4 Metal Intel Core i3 13th Gen 1315U - (8 GB/512 GB SSD/Windows 11 Home) NP750XGJ-LG9IN Thin and Light Laptop  (15.6 Inch, Black, 1.55 Kg, Wi', '{\"2\":9,\"4\":21,\"5\":28}', 34500.00, 32, 'Active'),
(14, 5, 'Samsung Galaxy Book4 Metal Intel Core i3 13th Gen 1315U - (16 GB/256 GB SSD/Windows 11 Home) NP750XGJ-LG9IN Thin and Light Laptop  (15.6 Inch, white, 1.55 Kg, W', '{\"2\":10,\"4\":22,\"5\":27}', 35000.00, 24, 'Active'),
(15, 5, 'Samsung Galaxy Book4 Metal Intel Core i3 13th Gen 1315U - (16 GB/512 GB SSD/Windows 11 Home) NP750XGJ-LG9IN Thin and Light Laptop  (15.6 Inch, White, 1.55 Kg, W', '{\"2\":10,\"4\":22,\"5\":28}', 37500.00, 42, 'Active'),
(16, 5, 'Samsung Galaxy Book4 Metal Intel Core i3 13th Gen 1315U - (8 GB/256 GB SSD/Windows 11 Home) NP750XGJ-LG9IN Thin and Light Laptop  (15.6 Inch,White, 1.55 Kg, Wit', '{\"2\":10,\"4\":21,\"5\":27}', 34000.00, 23, 'Active'),
(17, 5, 'Samsung Galaxy Book4 Metal Intel Core i3 13th Gen 1315U - (8 GB/512 GB SSD/Windows 11 Home) NP750XGJ-LG9IN Thin and Light Laptop  (15.6 Inch, White, 1.55 Kg, Wi', '{\"2\":10,\"4\":21,\"5\":28}', 34000.00, 52, 'Active'),
(18, 6, 'Women Printed Cotton Rayon A-line Kurta  (Blue)', '{\"2\":8,\"3\":13}', 219.00, 100, 'Active'),
(19, 6, 'Women Printed Cotton Rayon A-line Kurta  (Red)', '{\"2\":7,\"3\":13}', 219.00, 100, 'Active'),
(20, 1, 'SM-S938UZBAXAA', '{\"2\":10,\"4\":22,\"5\":28}', 121000.00, 11, 'Active'),
(21, 1, 'SM-S938UZBAXAA', '{\"2\":10,\"4\":21,\"5\":28}', 117000.00, 15, 'Active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `attributes`
--
ALTER TABLE `attributes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `attribute_values`
--
ALTER TABLE `attribute_values`
  ADD PRIMARY KEY (`id`),
  ADD KEY `attribute_id` (`attribute_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `variation_id` (`variation_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `product_attribute_values`
--
ALTER TABLE `product_attribute_values`
  ADD PRIMARY KEY (`product_id`,`attribute_id`,`value_id`),
  ADD KEY `attribute_id` (`attribute_id`),
  ADD KEY `value_id` (`value_id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `product_variations`
--
ALTER TABLE `product_variations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `attributes`
--
ALTER TABLE `attributes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `attribute_values`
--
ALTER TABLE `attribute_values`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `product_variations`
--
ALTER TABLE `product_variations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attribute_values`
--
ALTER TABLE `attribute_values`
  ADD CONSTRAINT `attribute_values_ibfk_1` FOREIGN KEY (`attribute_id`) REFERENCES `attributes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `order_items_ibfk_3` FOREIGN KEY (`variation_id`) REFERENCES `product_variations` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `product_attribute_values`
--
ALTER TABLE `product_attribute_values`
  ADD CONSTRAINT `product_attribute_values_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_attribute_values_ibfk_2` FOREIGN KEY (`attribute_id`) REFERENCES `attributes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_attribute_values_ibfk_3` FOREIGN KEY (`value_id`) REFERENCES `attribute_values` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_variations`
--
ALTER TABLE `product_variations`
  ADD CONSTRAINT `product_variations_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
