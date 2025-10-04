<?php
require_once '../models/User.php';
require_once '../models/Product.php';
require_once '../models/Order.php';

class AdminController {
    private static function ensureAdminAccess() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['user_type'] != 1) {
            header('Location: /login');
            exit;
        }
    }

    public static function showDashboard() {
        self::ensureAdminAccess();
        
        // Get statistics for dashboard
        $totalProducts = Product::getTotalCount();
        $recentOrders = Order::getRecent(5); // Get 5 most recent orders
        
        require_once '../views/admin/dashboard.php';
    }

    public static function showProducts() {
        self::ensureAdminAccess();
        
        $products = Product::getAll();
        require_once '../views/admin/products.php';
    }

    public static function showOrders() {
        self::ensureAdminAccess();
        
        $orders = Order::getAll();
        require_once '../views/admin/orders.php';
    }

    public static function showUsers() {
        self::ensureAdminAccess();
        
        $users = User::getAll();
        require_once '../views/admin/users.php';
    }

    // Product Management
    public static function createProduct() {
        self::ensureAdminAccess();
        
        $name = $_POST['name'];
        $price = $_POST['price'];
        $description = $_POST['description'];
        $image = $_FILES['image'] ?? null;
        
        if (Product::create($name, $price, $description, $image)) {
            $_SESSION['message'] = "Product created successfully";
        } else {
            $_SESSION['error'] = "Failed to create product";
        }
        
        header('Location: /admin/products');
    }

    public static function updateProduct() {
        self::ensureAdminAccess();
        
        $id = $_POST['id'];
        $name = $_POST['name'];
        $price = $_POST['price'];
        $description = $_POST['description'];
        $image = $_FILES['image'] ?? null;
        
        if (Product::update($id, $name, $price, $description, $image)) {
            $_SESSION['message'] = "Product updated successfully";
        } else {
            $_SESSION['error'] = "Failed to update product";
        }
        
        header('Location: /admin/products');
    }

    public static function deleteProduct() {
        self::ensureAdminAccess();
        
        $id = $_POST['id'];
        
        if (Product::delete($id)) {
            $_SESSION['message'] = "Product deleted successfully";
        } else {
            $_SESSION['error'] = "Failed to delete product";
        }
        
        header('Location: /admin/products');
    }

    // Order Management
    public static function updateOrderStatus() {
        self::ensureAdminAccess();
        
        $orderId = $_POST['order_id'];
        $status = $_POST['status'];
        
        if (Order::updateStatus($orderId, $status)) {
            $_SESSION['message'] = "Order status updated successfully";
        } else {
            $_SESSION['error'] = "Failed to update order status";
        }
        
        header('Location: /admin/orders');
    }
} 