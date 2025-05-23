<?php
require_once '../models/Product.php';

class DashboardController {
    public static function view (){
        $items = Product::limit(6);
        $featured = Product::limit(3);
        require_once '../views/dashboard.php';
    }
}