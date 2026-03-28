-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 28, 2026 at 10:48 PM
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
-- Database: `shopease`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` text NOT NULL,
  `description` text NOT NULL,
  `category` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `image`, `description`, `category`, `created_at`) VALUES
(1, 'Nike Air Force 1', 180.00, 'https://images.unsplash.com/photo-1605348532760-6753d2c43329', 'Iconic basketball shoe with premium leather upper and Air cushioning.', 'Shoes', '2026-03-28 20:18:35'),
(2, 'Adidas Stan Smith', 150.00, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff', 'Classic tennis shoe with clean design and perforations.', 'Shoes', '2026-03-28 20:18:35'),
(3, 'Puma Suede Classic', 120.00, 'https://images.pexels.com/photos/2529148/pexels-photo-2529148.jpeg', 'Timeless suede sneaker loved by streetwear fans.', 'Shoes', '2026-03-28 20:18:35'),
(4, 'New Balance 574', 130.00, 'https://images.unsplash.com/photo-1549298916-b41d501d3772', 'Versatile lifestyle shoe with legendary comfort.', 'Shoes', '2026-03-28 20:18:35'),
(5, 'Nike Fleece Hoodie', 160.00, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab', 'Lightweight fleece hoodie perfect for layering.', 'Clothing', '2026-03-28 20:18:35'),
(6, 'Levis Trucker Jacket', 280.00, 'https://images.unsplash.com/photo-1551028719-00167b16eac5', 'Authentic denim trucker jacket with chest pockets.', 'Clothing', '2026-03-28 20:18:35'),
(7, 'Polo Ralph Lauren Shirt', 95.00, 'https://images.pexels.com/photos/532220/pexels-photo-532220.jpeg', 'Classic cotton oxford shirt for any occasion.', 'Clothing', '2026-03-28 20:18:35'),
(8, 'Under Armour Leggings', 75.00, 'https://images.pexels.com/photos/6311392/pexels-photo-6311392.jpeg', 'Compression leggings for training and casual wear.', 'Clothing', '2026-03-28 20:18:35'),
(9, 'iPhone 15 Pro', 999.00, 'https://images.pexels.com/photos/607812/pexels-photo-607812.jpeg', 'Latest iPhone with titanium design and A17 Pro chip.', 'Electronics', '2026-03-28 20:18:35'),
(10, 'MacBook Air M3', 1299.00, 'https://images.pexels.com/photos/18105/pexels-photo.jpg', 'Ultra-thin laptop with all-day battery life.', 'Electronics', '2026-03-28 20:18:35'),
(11, 'Sony WH-1000XM5', 399.00, 'https://images.pexels.com/photos/3394650/pexels-photo-3394650.jpeg', 'Best noise-cancelling headphones with 30hr battery.', 'Electronics', '2026-03-28 20:18:35'),
(12, 'Samsung Galaxy Watch', 299.00, 'https://images.pexels.com/photos/437037/pexels-photo-437037.jpeg', 'Smartwatch with health tracking and long battery.', 'Electronics', '2026-03-28 20:18:35'),
(13, 'Rich Dad Poor Dad', 25.00, 'https://images.unsplash.com/photo-1544947950-fa07a98d237f', 'Financial education classic by Robert Kiyosaki.', 'Books', '2026-03-28 20:18:35'),
(14, 'Atomic Habits', 22.00, 'https://images.unsplash.com/photo-1512820790803-83ca734da794', 'Build good habits and break bad ones.', 'Books', '2026-03-28 20:18:35'),
(15, 'The Psychology of Money', 20.00, 'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f', 'Timeless lessons on wealth and happiness.', 'Books', '2026-03-28 20:18:35'),
(16, 'Sapiens', 28.00, 'https://images.unsplash.com/photo-1519681393784-d120267933ba', 'Brief history of humankind by Yuval Harari.', 'Books', '2026-03-28 20:18:35'),
(17, 'Nike Air Max 270', 200.00, 'https://images.unsplash.com/photo-1584735175097-719d848f8449', 'Comfortable running shoes with air cushioning.', 'Shoes', '2026-03-28 20:27:36'),
(19, 'Zara Black Hoodie', 140.00, 'https://images.pexels.com/photos/2983464/pexels-photo-2983464.jpeg', 'Stylish black hoodie for everyday wear.', 'Clothing', '2026-03-28 20:27:36'),
(21, 'Samsung Galaxy S23', 850.00, 'https://images.pexels.com/photos/699122/pexels-photo-699122.jpeg', 'Latest Samsung phone with powerful performance.', 'Electronics', '2026-03-28 20:27:36'),
(22, 'Dell XPS 13 Laptop', 1100.00, 'https://images.pexels.com/photos/18105/pexels-photo.jpg', 'Compact laptop with high performance and sleek design.', 'Electronics', '2026-03-28 20:27:36'),
(23, 'Think and Grow Rich', 18.00, 'https://images.unsplash.com/photo-1541963463532-d68292c34b19', 'Classic book on success and mindset.', 'Books', '2026-03-28 20:27:36'),
(24, 'Deep Work', 24.00, 'https://images.unsplash.com/photo-1495446815901-a7297e633e8d', 'Guide to focused success in a distracted world.', 'Books', '2026-03-28 20:27:36');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
