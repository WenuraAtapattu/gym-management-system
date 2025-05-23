<?php
require_once '../models/User.php';

class AuthController {
    public static function showLogin() {
        require_once '../views/login.php';
    }
    
    public static function handleLogin() {
        $email = $_POST['email'];
        $password = $_POST['password'];
        $is_elevated = ($_POST['elvted-login'] ?? false) == 1;

        if (User::login($email, $password, $is_elevated)) {
            $_SESSION['message'] = "Login successful";
            header('Location: /dashboard');
            exit;
        } else {
            $_SESSION['login-failed-message'] = "Invalid username or password";

            if( $is_elevated ){
                header('Location: /admin-login');

            } else {
                header('Location: /login');

            }
        }
    }
    
    public static function logout() {
        session_destroy();
        header('Location: /login');
    }

    public static function register() {
        $email = $_POST['reg_email'];
        $result = User::register($email);
        if($result){
            header('Location: /dashboard');
        } else {
            header('Location: /login');
        }
    }
    
}
