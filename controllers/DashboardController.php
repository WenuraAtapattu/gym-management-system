<?php
require_once '../models/Product.php';

class DashboardController {
    public static function view() {
        // Get all products for the shop section
        $items = Product::getAll();
        
        // Get featured products
        $featured = Product::getFeatured();
        
        // Include the view
        require_once '../views/dashboard.php';
    }
} 