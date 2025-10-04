<?php
require_once '../config/database.php';
require_once '../models/User.php';

class AuthController {
    public static function showLogin() {
        require_once '../views/login.php';
    }
    
    public static function handleLogin() {
        $email = $_POST['email'];
        $password = $_POST['password'];
        $is_elevated = isset($_POST['elvted-login']) && $_POST['elvted-login'] == 1;

        if ($user = User::login($email, $password, $is_elevated)) {
            $_SESSION['message'] = "Login successful";
            
            // Redirect based on user type
            if ($user['user_type'] == 1) {
                header('Location: /admin/dashboard');
                exit;
            } else {
                header('Location: /dashboard');
                exit;
            }
        } else {
            $_SESSION['login-failed-message'] = "Invalid username or password";
            header('Location: ' . ($is_elevated ? '/admin-login' : '/login'));
            exit;
        }
    }
    
    public static function logout() {
        session_destroy();
        header('Location: /login');
        exit;
    }

    public static function register() {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        // Basic validation
        if (!$name || !$email || !$password || !$confirm) {
            $_SESSION['register_error'] = 'All fields are required.';
            header('Location: /register');
            exit;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['register_error'] = 'Invalid email address.';
            header('Location: /register');
            exit;
        }
        if ($password !== $confirm) {
            $_SESSION['register_error'] = 'Passwords do not match.';
            header('Location: /register');
            exit;
        }
        if (strlen($password) < 6) {
            $_SESSION['register_error'] = 'Password must be at least 6 characters.';
            header('Location: /register');
            exit;
        }
        // Check if email exists
        $db = new Database();
        $conn = $db->getConnection();
        $stmt = $conn->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $_SESSION['register_error'] = 'Email already registered.';
            header('Location: /register');
            exit;
        }
        // Hash password and insert
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare('INSERT INTO users (username, email, password, user_type) VALUES (?, ?, ?, 0)');
        $stmt->execute([$name, $email, $hash]);
        $_SESSION['register_success'] = 'Registration successful! Please login.';
        header('Location: /login');
        exit;
    }
    
}
