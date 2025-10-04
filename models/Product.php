<?php
require_once '../config/database.php';

class Product {
    public static function getAll() {
        $db = new Database();
        $conn = $db->getConnection();
        
        $sql = "SELECT * FROM products ORDER BY id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public static function getFeatured() {
        $db = new Database();
        $conn = $db->getConnection();
        
        $sql = "SELECT * FROM products ORDER BY id DESC LIMIT 5";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public static function getTotalCount() {
        $db = new Database();
        $conn = $db->getConnection();
        
        $sql = "SELECT COUNT(*) as total FROM products";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }
    
    public static function create($name, $price, $description, $image = null) {
        $db = new Database();
        $conn = $db->getConnection();
        
        // Handle image upload
        $imagePath = null;
        if ($image && $image['tmp_name']) {
            $uploadDir = '../public/uploads/products/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $fileName = uniqid() . '_' . basename($image['name']);
            $targetPath = $uploadDir . $fileName;
            
            if (move_uploaded_file($image['tmp_name'], $targetPath)) {
                $imagePath = '/uploads/products/' . $fileName;
            }
        }
        
        $sql = "INSERT INTO products (name, price, description, image) VALUES (:name, :price, :description, :image)";
        $stmt = $conn->prepare($sql);
        
        return $stmt->execute([
            ':name' => $name,
            ':price' => $price,
            ':description' => $description,
            ':image' => $imagePath
        ]);
    }
    
    public static function update($id, $name, $price, $description, $image = null) {
        $db = new Database();
        $conn = $db->getConnection();
        
        // Handle image upload if new image is provided
        if ($image && $image['tmp_name']) {
            $uploadDir = '../public/uploads/products/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $fileName = uniqid() . '_' . basename($image['name']);
            $targetPath = $uploadDir . $fileName;
            
            if (move_uploaded_file($image['tmp_name'], $targetPath)) {
                // Update with new image
                $sql = "UPDATE products SET name = :name, price = :price, description = :description, image = :image WHERE id = :id";
                $stmt = $conn->prepare($sql);
                return $stmt->execute([
                    ':id' => $id,
                    ':name' => $name,
                    ':price' => $price,
                    ':description' => $description,
                    ':image' => '/uploads/products/' . $fileName
                ]);
            }
        }
        
        // Update without changing image
        $sql = "UPDATE products SET name = :name, price = :price, description = :description WHERE id = :id";
        $stmt = $conn->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':name' => $name,
            ':price' => $price,
            ':description' => $description
        ]);
    }

    public static function delete($id) {
        $db = new Database();
        $conn = $db->getConnection();
        
        try {
            // First get the image path to delete the file
            $sql = "SELECT image FROM products WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->execute([':id' => $id]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($product && $product['image']) {
                $imagePath = '../public' . $product['image'];
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }
            
            $sql = "DELETE FROM products WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->execute([':id' => $id]);
            return true;
        } catch (PDOException $e) {
            if ($e->getCode() == '23000') {
                $_SESSION['error'] = "This product cannot be deleted because it is part of an existing order.";
            } else {
                $_SESSION['error'] = "Failed to delete product.";
            }
            return false;
        }
    }
}
