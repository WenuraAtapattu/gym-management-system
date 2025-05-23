<?php
class Product {
    public static function all() {
        global $conn;
        $result = $conn->query("SELECT * FROM products");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public static function limit($limit){
        global $conn;
        $result = $conn->query("SELECT * FROM products LIMIT $limit");
        return $result->fetch_all(MYSQLI_ASSOC);

    } 

    public static function find($id) {
        global $conn;
        $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public static function create($name, $brand, $price, $imagePath) {
        global $conn;
        $stmt = $conn->prepare("INSERT INTO products (name, brand, price, image) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssds", $name, $brand, $price, $imagePath);
        return $stmt->execute();
    }    

    public static function update($id, $name, $brand, $price, $imagePath) {
        global $conn;
        $stmt = $conn->prepare("UPDATE products SET name = ?, brand = ?, price = ?, image = ? WHERE id = ?");
        $stmt->bind_param("ssdsi", $name, $brand, $price, $imagePath, $id);
        return $stmt->execute();
    }

    public static function delete($id) {
        global $conn;
        $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
