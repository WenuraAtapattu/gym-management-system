<?php
require_once '../config/database.php';
require_once '../controllers/AuthController.php';
require_once '../controllers/UserController.php';
require_once '../controllers/ProductController.php';
require_once '../controllers/DashboardController.php';
require_once '../controllers/OrderController.php';
require_once '../controllers/AdminController.php';

$request = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

// Remove query string from request
if (strpos($request, '?') !== false) {
    $request = substr($request, 0, strpos($request, '?'));
}

// Admin routes
if (strpos($request, '/admin') === 0 && $request !== '/admin-login') {
    // Check admin authentication
    if (!isset($_SESSION['user']) || $_SESSION['user']['user_type'] != 1) {
        header('Location: /login');
        exit;
    }

    switch ($request) {
        case '/admin/dashboard':
            AdminController::showDashboard();
            break;

        case '/admin/products':
            AdminController::showProducts();
            break;

        case '/admin/products/create':
            if ($method === 'POST') {
                AdminController::createProduct();
            }
            break;

        case '/admin/products/update':
            if ($method === 'POST') {
                AdminController::updateProduct();
            }
            break;

        case '/admin/products/delete':
            if ($method === 'POST') {
                AdminController::deleteProduct();
            }
            break;

        case '/admin/orders':
            AdminController::showOrders();
            break;

        case '/admin/orders/update-status':
            if ($method === 'POST') {
                AdminController::updateOrderStatus();
            }
            break;

        case '/admin/users':
            AdminController::showUsers();
            break;

        default:
            header('Location: /admin/dashboard');
            break;
    }
    exit;
}

// Regular routes
switch ($request) {
    case '/':
        header('Location: /dashboard');
        break;

    case '/login':
        AuthController::showLogin();
        break;

    case '/admin-login':
        require_once '../views/admin-login.php';
        break;

    case '/auth/login':
        if ($method === 'POST') {
            AuthController::handleLogin();
        }
        break;

    case '/auth/logout':
        AuthController::logout();
        break;

    case '/auth/register':
        if ($method === 'POST') {
            AuthController::register();
        }
        break;

    case '/dashboard':
        DashboardController::view();
        break;

    case '/orders':
        OrderController::listItems();
        break;

    case '/orders/view':
        OrderController::viewOrder();
        break;

    case '/orders/update-status':
        if ($method === 'POST') {
            OrderController::updateStatus();
        }
        break;

    case '/users':
        UserController::listItems();
        break;

    case '/users/create':
        UserController::createItemForm();
        break;

    case '/users/save':
        if ($method === 'POST') {
            UserController::saveNewItem();
        }
        break;

    case '/users/edit':
        UserController::editItemForm();
        break;

    case '/users/update':
        if ($method === 'POST') {
            UserController::updateItem();
        }
        break;

    case '/users/delete':
        if ($method === 'POST') {
            UserController::deleteItem();
        }
        break;

    case '/about':
        require_once '../views/about-us.php';
        break;

    case '/contact':
        require_once '../views/contact.php';
        break;

    case '/register':
        require_once '../views/register.php';
        break;

    default:
        header('Location: /dashboard');
        break;
}