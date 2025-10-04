<?php
require_once '../config/database.php';

class User {
    private static function getConnection() {
        $db = new Database();
        return $db->getConnection();
    }

    public static function login($email, $password, bool $is_elevated = false) {
        $conn = self::getConnection();

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $user_type_clause = $is_elevated ? " user_type = 1 " : " user_type = 0 ";
        $sql = "SELECT * FROM users WHERE $user_type_clause AND (email = :email OR username = :username) LIMIT 1";
        
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            return false;
        }

        $stmt->execute([
            ':email' => $email,
            ':username' => $email
        ]);
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($result && password_verify($password, $result['password'])) {
            $_SESSION['user'] = [
                'id' => $result['id'], 
                'name' => $result['username'], 
                'email' => $result['email'], 
                'user_type' => $result['user_type'],
                'city' => $result['city'],
                'street' => $result['street'],
                'state' => $result['state'],
                'phone' => $result['phone'],
            ];
            return $_SESSION['user'];
        }

        return false;
    }

    public static function register($email) {
        $conn = self::getConnection();
    
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
        if (!$stmt) {
            $_SESSION['message'] = "Failed to prepare check statement.";
            return false;
        }
    
        $stmt->execute([':email' => $email]);
        $exists = $stmt->fetch(PDO::FETCH_ASSOC);
    
        if ($exists) {
            $_SESSION['message'] = "Email already exists.";
            return false;
        }
    
        // Proceed with registration
        $parts = explode('@', $email);
        $username = $parts[0];
        $password = bin2hex(random_bytes(4));
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
        $stmt = $conn->prepare("INSERT INTO `users`(`email`, `username`, `password`) VALUES (:email, :username, :password)");
        if (!$stmt) {
            $_SESSION['message'] = "Failed to prepare insert statement.";
            return false;
        }
    
        $success = $stmt->execute([
            ':email' => $email,
            ':username' => $username,
            ':password' => $hashedPassword
        ]);
    
        if ($success) {
            $_SESSION['user'] = [
                'id' => $conn->lastInsertId(),
                'name' => $username,
                'email' => $email
            ];
            $_SESSION['password'] = [
                'created' => true,
                'password' => $password
            ];
            return true;
        }
    
        return false;
    }    

    public static function edit($mobile, $city, $state, $street) {
        $conn = self::getConnection();
        $stmt = $conn->prepare("UPDATE `users` SET `phone`= :phone, `street`= :street, `state`= :state, `city`= :city WHERE `id` = :id");
        return $stmt->execute([
            ':phone' => $mobile,
            ':street' => $street,
            ':state' => $state,
            ':city' => $city,
            ':id' => $_SESSION['user']['id']
        ]);
    }

    // General CRUD functions
    public static function all() {
        $conn = self::getConnection();
        $stmt = $conn->query("SELECT * FROM users");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function limit($limit) {
        $conn = self::getConnection();
        $stmt = $conn->prepare("SELECT * FROM users LIMIT :limit");
        $stmt->execute([':limit' => $limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find($id) {
        $conn = self::getConnection();
        $stmt = $conn->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function update($id, $Name, $Email, $Type, $Phone, $Street, $City, $State, $hashedPassword = null) {
        $conn = self::getConnection();
        
        if(isset($hashedPassword)) {
            $sql = "UPDATE users SET username = :username, email = :email, user_type = :type, 
                    phone = :phone, street = :street, city = :city, state = :state, 
                    password = :password WHERE id = :id";
            $params = [
                ':username' => $Name,
                ':email' => $Email,
                ':type' => $Type,
                ':phone' => $Phone,
                ':street' => $Street,
                ':city' => $City,
                ':state' => $State,
                ':password' => $hashedPassword,
                ':id' => $id
            ];
        } else {
            $sql = "UPDATE users SET username = :username, email = :email, user_type = :type, 
                    phone = :phone, street = :street, city = :city, state = :state 
                    WHERE id = :id";
            $params = [
                ':username' => $Name,
                ':email' => $Email,
                ':type' => $Type,
                ':phone' => $Phone,
                ':street' => $Street,
                ':city' => $City,
                ':state' => $State,
                ':id' => $id
            ];
        }
        
        $stmt = $conn->prepare($sql);
        return $stmt->execute($params);
    }

    public static function delete($id) {
        $conn = self::getConnection();
        $stmt = $conn->prepare("DELETE FROM users WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
