<?php
require_once '../config/database.php';

class Order {
    private static function getConnection() {
        $db = new Database();
        return $db->getConnection();
    }

    public static function getTotalCount() {
        $conn = self::getConnection();
        $stmt = $conn->query("SELECT COUNT(*) as count FROM orders");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'];
    }

    public static function getRecent($limit) {
        $conn = self::getConnection();
        $stmt = $conn->prepare("SELECT o.*, u.username as user_name, u.email as user_email, u.phone as user_phone 
                FROM orders o 
                LEFT JOIN users u ON o.user_id = u.id 
                ORDER BY o.order_date DESC 
                LIMIT :limit");
        $stmt->execute([':limit' => $limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function all() {
        $conn = self::getConnection();
        $stmt = $conn->query("SELECT o.*, u.username as user_name, u.email as user_email, u.phone as user_phone 
                FROM orders o 
                LEFT JOIN users u ON o.user_id = u.id 
                ORDER BY o.order_date DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function limit($limit) {
        $conn = self::getConnection();
        $stmt = $conn->prepare("SELECT o.*, u.username as user_name, u.email as user_email, u.phone as user_phone 
                FROM orders o 
                LEFT JOIN users u ON o.user_id = u.id 
                ORDER BY o.order_date DESC 
                LIMIT :limit");
        $stmt->execute([':limit' => $limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find($id) {
        $conn = self::getConnection();
        $stmt = $conn->prepare("SELECT o.*, u.username as user_name, u.email as user_email, u.phone as user_phone 
                FROM orders o 
                LEFT JOIN users u ON o.user_id = u.id 
                WHERE o.id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function create($status, $user_id, $order_date, $amount) {
        $conn = self::getConnection();
        $stmt = $conn->prepare("INSERT INTO orders (status, user_id, order_date, amount) VALUES (:status, :user_id, :order_date, :amount)");
        
        $result = $stmt->execute([
            ':status' => $status,
            ':user_id' => $user_id,
            ':order_date' => $order_date,
            ':amount' => $amount
        ]);

        if ($result) {
            return $conn->lastInsertId();
        }
        return false;
    }

    public static function update($id, $status, $shipping_id) {
        $conn = self::getConnection();
        $stmt = $conn->prepare("UPDATE orders SET status = :status, shipping_id = :shipping_id WHERE id = :id");
        return $stmt->execute([
            ':status' => $status,
            ':shipping_id' => $shipping_id,
            ':id' => $id
        ]);
    }

    public static function updateStatus($id, $status) {
        $conn = self::getConnection();
        $stmt = $conn->prepare("UPDATE orders SET status = :status WHERE id = :id");
        return $stmt->execute([
            ':status' => $status,
            ':id' => $id
        ]);
    }

    public static function delete($id) {
        $conn = self::getConnection();
        $stmt = $conn->prepare("DELETE FROM orders WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}