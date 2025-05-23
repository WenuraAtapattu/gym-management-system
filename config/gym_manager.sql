-- Adminer 5.1.0 MariaDB 10.11.11-MariaDB-0+deb12u1 dump

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

SET NAMES utf8mb4;

DROP DATABASE IF EXISTS `gym_manager`;
CREATE DATABASE `gym_manager` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;
USE `gym_manager`;

-- Create users table first
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `user_type` int(11) DEFAULT 0,
  `phone` varchar(15) DEFAULT NULL,
  `street` text DEFAULT NULL,
  `state` text DEFAULT NULL,
  `city` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Create shipping table
CREATE TABLE `shipping` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `track_code` varchar(100) NOT NULL,
  `status` varchar(50) NOT NULL,
  `street` text NOT NULL,
  `state` text NOT NULL,
  `city` text NOT NULL,
  `postal_code` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Create products table
CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `brand` text NOT NULL,
  `name` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Create orders table
CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `status` varchar(50) NOT NULL,
  `shipping_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `order_date` timestamp NULL DEFAULT current_timestamp(),
  `amount` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `shipping_id` (`shipping_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`shipping_id`) REFERENCES `shipping` (`id`),
  CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Create order_items table
CREATE TABLE `order_items` (
  `order_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  PRIMARY KEY (`order_id`,`product_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Create payments table
CREATE TABLE `payments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `method` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `order_date` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Insert data
INSERT INTO `users` (`id`, `email`, `username`, `password`, `user_type`, `phone`, `street`, `state`, `city`) VALUES
(1, 'admin@system', 'admin', '$2y$10$T/JrEu/DaGtj8D91q9XfbuStwzIa2Hil9wCEReBIV5J39XMzKPez.', 1, NULL, NULL, NULL, NULL),
(4, 'user@mail', 'user', '$2y$10$z30XhToMb5StAuhVvF9hAeM4LwBRTzVpEUr3nE5CnnfN9/XixRxW2', 0, 'xcv', 'asd', '123', 'Elm Street');

INSERT INTO `shipping` (`id`, `track_code`, `status`, `street`, `state`, `city`, `postal_code`) VALUES
(1, 'd389fcfb', '1', 'asd', '123', 'asd', '345'),
(2, '631f29be', '1', 'asd', '123', 'asd', '123'),
(3, '16301326', '1', 'Elm Street', '123', 'asd', '123');

INSERT INTO `products` (`id`, `brand`, `name`, `price`, `image`) VALUES
(1, 'Dumbells', '40x2 Dumbells', 8500.00, '/uploads/1746337214.png'),
(2, 'Dumbells', '20x2 Dumbells', 5000.00, '/uploads/1746337260.png');

INSERT INTO `orders` (`id`, `status`, `shipping_id`, `user_id`, `order_date`, `amount`) VALUES
(1, '1', 1, 4, '2025-05-04 00:13:36', 13500.00),
(2, '1', 2, 4, '2025-05-04 00:56:41', 18500.00),
(3, '1', 3, 4, '2025-05-04 02:25:00', 10000.00);

INSERT INTO `order_items` (`order_id`, `quantity`, `product_id`, `total`) VALUES
(1, 1, 1, 8500.00),
(1, 1, 2, 5000.00),
(2, 1, 1, 8500.00),
(2, 2, 2, 10000.00),
(3, 2, 2, 10000.00);

INSERT INTO `payments` (`id`, `method`, `status`, `order_id`, `amount`, `order_date`) VALUES
(1, 'cash', '1', 1, 13500.00, '2025-05-04 00:13:46'),
(2, 'cash', '1', 2, 18500.00, '2025-05-04 00:56:47'),
(3, 'cash', '1', 3, 10000.00, '2025-05-04 02:25:03');

SET foreign_key_checks = 1;

-- 2025-05-04 08:11:34 UTC
