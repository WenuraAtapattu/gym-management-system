<?php
require_once '../controllers/AuthController.php';
require_once '../controllers/UserController.php';
require_once '../controllers/ProductController.php';
require_once '../controllers/DashboarController.php';
require_once '../controllers/OrderController.php';

class Router
{
    private $url;
    private const PUBLIC_ROUTES = ['/login', '/logout', '/register'];

    public function __construct()
    {
        $this->url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    }

    public function handleRequests()
    {
        // Public router
        switch ($this->url) {

            case '/':
                header('Location: /dashboard');
                die;break;

            case '/about':
                require_once '../views/about-us.php';
                die;break;

            case '/contact':
                require_once '../views/contact.php';
                die;break;

            case '/admin-login':
                require_once '../views/admin-login.php';
                die;break;

            case '/login':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    AuthController::handleLogin();
                } else {
                    AuthController::showLogin();
                }
                die;break;

            case '/register':
                $_SESSION['message'] = "Sign-up was canceled due to an error... Please try again !";
                AuthController::register();
                die;break;

            case '/dashboard':
                DashboardController::view();
                die;break;
                
            case '/products':
                ProductController::listItems();
                die;break;

            default:
                if( isset($_SESSION['user']['id']) ){
                    break;
                }

                http_response_code(404);
                echo "404 Not Found";
                die;
        }

        // Protected router
        switch ($this->url) {
            case '/':
                if(!in_array($this->url, self::PUBLIC_ROUTES) && !isset($_SESSION['user']['id'])) {
                    header('Location: /login');
                    exit;
                } else {
                    header('Location: /dashboard');
                }
                break;
            case '/logout':
                AuthController::logout();
                break;

            case '/users':
                UserController::listItems();
                break;

            case '/user-create':
                UserController::createItemForm();
                break;

            case '/user/store':
                UserController::saveNewItem();
                break;

            case '/user/edit':
                UserController::editItemForm();
                break;

            case '/user/update':
                UserController::updateItem();
                break;

            case '/user/delete':
                UserController::deleteItem();
                break;

            case '/product-create':
                ProductController::createItemForm();
                break;

            case '/product/store':
                ProductController::saveNewItem();
                break;

            case '/product/edit':
                ProductController::editItemForm();
                break;

            case '/product/update':
                ProductController::updateItem();
                break;

            case '/product/delete':
                ProductController::deleteItem();
                break;

            case '/order/save':
                $order = OrderController::create($cartItems);
                break;

            case '/order-confirmation':
                $id = $_GET['id'];
                
                // reload user session data
                $user = User::find($_SESSION['user']['id']);
                $_SESSION['user'] = [
                    'id' => $user['id'], 
                    'name' => $user['username'], 
                    'email' => $user['email'], 
                    'user_type' => $user['user_type'],
                    'city' => $user['city'],
                    'street' => $user['street'],
                    'state' => $user['state'],
                    'phone' => $user['phone'],
                ];

                $order_products = OrderItem::where($id);
                require_once '../views/order_confirmation.php';
                break;

            case '/order/confirm':
                OrderController::confirm();
                
                break;
    
            default:
                http_response_code(404);
                echo "404 Not Found";
                break;
        }

        // Protect private routes
        // if (!in_array($this->url, self::PUBLIC_ROUTES) && !isset($_SESSION['user']['id'])) {
        //     header('Location: /login');
        //     exit;
        // }

        // switch ($this->url) {
        //     case '/':
        //         if(!in_array($this->url, self::PUBLIC_ROUTES) && !isset($_SESSION['user']['id'])) {
        //             header('Location: /login');
        //             exit;
        //         } else {
        //             require_once '../views/dashboard.php';
        //         }
        //         break;
        //     case '/login':
        //         if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        //             AuthController::handleLogin();
        //         } else {
        //             AuthController::showLogin();
        //         }
        //         break;
        //     case '/register':
        //             $_SESSION['message'] = "Sign-up was canceled due to an error... Please try again !";
        //             AuthController::register();
        //         break;
        //     case '/logout':
        //         AuthController::logout();
        //         break;

        //     case '/dashboard':
        //         DashboardController::view();
        //         break;

        //     case '/users':
        //         UserController::listItems();
        //         break;

        //     case '/user-create':
        //         UserController::createItemForm();
        //         break;

        //     case '/user/store':
        //         UserController::saveNewItem();
        //         break;

        //     case '/user/edit':
        //         UserController::editItemForm();
        //         break;

        //     case '/user/update':
        //         UserController::updateItem();
        //         break;

        //     case '/user/delete':
        //         UserController::deleteItem();
        //         break;
    
        //     case '/products':
        //         ProductController::listItems();
        //         break;

        //     case '/product-create':
        //         ProductController::createItemForm();
        //         break;

        //     case '/product/store':
        //         ProductController::saveNewItem();
        //         break;

        //     case '/product/edit':
        //         ProductController::editItemForm();
        //         break;

        //     case '/product/update':
        //         ProductController::updateItem();
        //         break;

        //     case '/product/delete':
        //         ProductController::deleteItem();
        //         break;

        //     case '/order/save':
        //             $order = OrderController::create($cartItems);
        //         break;

        //     case '/order-confirmation':
        //         $id = $_GET['id'];
                
        //         // reload user session data
        //         $user = User::find($_SESSION['user']['id']);
        //         $_SESSION['user'] = [
        //             'id' => $user['id'], 
        //             'name' => $user['username'], 
        //             'email' => $user['email'], 
        //             'user_type' => $user['user_type'],
        //             'city' => $user['city'],
        //             'street' => $user['street'],
        //             'state' => $user['state'],
        //             'phone' => $user['phone'],
        //         ];

        //         $order_products = OrderItem::where($id);
        //         require_once '../views/order_confirmation.php';
        //         break;

        //     case '/order/confirm':
        //         OrderController::confirm();
                
        //         break;
    
        //     default:
        //         http_response_code(404);
        //         echo "404 Not Found";
        //         break;
        // }
    }
}