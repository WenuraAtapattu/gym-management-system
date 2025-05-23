<?php
// Create Users Table if not exists
function seed ($conn){
    $sql = "CREATE TABLE IF NOT EXISTS `users` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `email` VARCHAR(255) NOT NULL UNIQUE,
        `username` VARCHAR(255) NOT NULL,
        `password` VARCHAR(255) NOT NULL,
        `user_type` INT DEFAULT 0,
        `phone` VARCHAR(15) NULL,
        `street` TEXT NULL,
        `state` TEXT NULL,
        `city` TEXT NULL
    )";
    if (!$conn->query($sql)) {
        die("Error creating users table: " . $conn->error);
    }

    // $email = 'admin@system';
    // $username = 'admin';
    // $password = password_hash('admin', PASSWORD_DEFAULT);
    // $user_type = '1';
    
    // $sql_insert = $conn->prepare("INSERT INTO `users` (email, username, password, user_type) 
    //                               VALUES (?, ?, ?, ?)");
    // $sql_insert->bind_param("ssss", $email, $username, $password, $user_type);
    // $sql_insert->execute();

    // Create Products Table if not exists
    
    $sql = "CREATE TABLE IF NOT EXISTS `products` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `brand` TEXT NOT NULL,
        `name` TEXT NOT NULL,
        `price` DECIMAL(10, 2) NOT NULL,
        `image` TEXT NULL
    )";
    if (!$conn->query($sql)) {
        die("Error creating products table: " . $conn->error);
    }

    // Create Shipping Table if not exists
    $sql = "CREATE TABLE IF NOT EXISTS `shipping` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `track_code` VARCHAR(100) NOT NULL,
        `status` VARCHAR(50) NOT NULL,
        `street` TEXT NOT NULL,
        `state` TEXT NOT NULL,
        `city` TEXT NOT NULL,
        `postal_code` TEXT NOT NULL
    )";
    if (!$conn->query($sql)) {
        die("Error creating shipping table: " . $conn->error);
    }

    // Create Orders Table if not exists
    $sql = "CREATE TABLE IF NOT EXISTS `orders` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `status` VARCHAR(50) NOT NULL,
        `shipping_id` INT NULL,
        `user_id` INT,
        `order_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        `amount` DECIMAL(10, 2) NOT NULL,
        FOREIGN KEY (`shipping_id`) REFERENCES `shipping`(`id`),
        FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
    )";
    if (!$conn->query($sql)) {
        die("Error creating orders table: " . $conn->error);
    }

    // Create Order Items Table if not exists
    $sql = "CREATE TABLE IF NOT EXISTS `order_items` (
        `order_id` INT,
        `quantity` INT NOT NULL,
        `product_id` INT,
        `total` DECIMAL(10, 2) NOT NULL,
        PRIMARY KEY (`order_id`, `product_id`),
        FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`),
        FOREIGN KEY (`product_id`) REFERENCES `products`(`id`)
    )";
    if (!$conn->query($sql)) {
        die("Error creating order_items table: " . $conn->error);
    }

    // Create Payments Table if not exists
    $sql = "CREATE TABLE IF NOT EXISTS `payments` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `method` VARCHAR(50) NOT NULL,
        `status` VARCHAR(50) NOT NULL,
        `order_id` INT,
        `amount` DECIMAL(10, 2) NOT NULL,
        `order_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`)
    )";
    if (!$conn->query($sql)) {
        die("Error creating payments table: " . $conn->error);
    }
}