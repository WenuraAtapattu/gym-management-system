<?php
class User {
    public static function login($email, $password, bool $is_elevated = false) {
        global $conn;

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $user_type_clause = $is_elevated ? " user_type = 1 " : " user_type = 0 ";

        $stmt = $conn->prepare("SELECT * FROM users WHERE $user_type_clause AND (email = ? OR username = ?) LIMIT 1");
        if (!$stmt) {
            return false;
        }

        // print_r("SELECT * FROM users WHERE $user_type_clause (email = ? OR username = ?) LIMIT 1");die;
        
        $stmt->bind_param("ss", $email, $email);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        // print_r($result);die;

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
            return true;
        }

        return false;
    }

    public static function register($email) {
        global $conn;
    
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        if (!$stmt) {
            $_SESSION['message'] = "Failed to prepare check statement.";
            return false;
        }
    
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
    
        if ($stmt->num_rows > 0) {
            $_SESSION['message'] = "Email already exists.";
            $stmt->close();
            return false;
        }
        $stmt->close();
    
        // Proceed with registration
        $parts = explode('@', $email);
        $username = $parts[0];
        $password = bin2hex(random_bytes(4));
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }
    
        $stmt = $conn->prepare("INSERT INTO `users`(`email`, `username`, `password`) VALUES (?, ?, ?)");
        if (!$stmt) {
            die("Error preparing statement: " . $conn->error);
        }
    
        $stmt->bind_param('sss', $email, $username, $hashedPassword);
        $success = $stmt->execute();
        $stmt->close();
    
        if ($success) {
            $_SESSION['user'] = [
                'id' => $conn->insert_id,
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
        global $conn;
        $stmt = $conn->prepare("UPDATE `users` SET `phone`= ?,`street`= ?,`state`= ?,`city`= ? WHERE `id` = ?");
        $stmt->bind_param("ssssi", $mobile, $city, $state, $street, $_SESSION['user']['id']);
        return $stmt->execute();
    }

    // General CRUD functions

    public static function all() {
        global $conn;
        $result = $conn->query("SELECT * FROM users");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public static function limit($limit){
        global $conn;
        $result = $conn->query("SELECT * FROM users LIMIT $limit");
        return $result->fetch_all(MYSQLI_ASSOC);

    } 

    public static function find($id) {
        global $conn;
        $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public static function create($name, $brand, $price, $imagePath) {
        global $conn;
        $stmt = $conn->prepare("INSERT INTO users (name, brand, price, image) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssds", $name, $brand, $price, $imagePath);
        return $stmt->execute();
    }    

    public static function update($id, $Name, $Email, $Type, $Phone, $Street, $City, $State, $hashedPassword = null) {
        global $conn;

        if(isset($hashedPassword)){
            
            $stmt = $conn->prepare("UPDATE users SET username = ?, email = ?, user_type = ?, phone = ?, street = ?, city = ?, state = ?, password = ? WHERE id = ?");
            $stmt->bind_param("ssisssssi", $Name, $Email, $Type, $Phone, $Street, $City, $State, $hashedPassword, $id);
            
        } else {

            $stmt = $conn->prepare("UPDATE users SET username = ?, email = ?, user_type = ?, phone = ?, street = ?, city = ?, state = ? WHERE id = ?");
            $stmt->bind_param("ssissssi", $Name, $Email, $Type, $Phone, $Street, $City, $State, $id);
        }
        return $stmt->execute();
    }

    public static function delete($id) {
        global $conn;
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
