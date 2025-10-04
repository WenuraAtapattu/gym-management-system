<?php
class OrderItem {
    public static function all() {
        global $conn;
        $result = $conn->query("SELECT * FROM order_items");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public static function limit($limit){
        global $conn;
        $result = $conn->query("SELECT * FROM order_items LIMIT $limit");
        return $result->fetch_all(MYSQLI_ASSOC);

    } 

    public static function find($id) {
        global $conn;
        $stmt = $conn->prepare("SELECT * FROM order_items WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public static function findByOrder($order_id){
        global $conn;

        $stmt = $conn->prepare("
            SELECT 
                o.id AS order_id,
                o.order_date,
                o.amount AS total_amount,
                oi.quantity,
                oi.total as total,
                p.price AS item_price,
                p.name AS product_name
            FROM orders o
            JOIN order_items oi ON o.id = oi.order_id
            JOIN products p ON oi.product_id = p.id
            WHERE o.id = ?
        ");
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $items = [];
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }

        return $items;
    }

    public static function create($order_id, $product_id, $quantity, $total) {
        global $conn;
        $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, total) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiii", $order_id, $product_id, $quantity, $total);
        return $stmt->execute();
    }    

    public static function update($id, $name) {
        global $conn;
        $stmt = $conn->prepare("UPDATE order_items SET name = ? WHERE id = ?");
        $stmt->bind_param("si", $name, $id);
        return $stmt->execute();
    }

    public static function delete($id) {
        global $conn;
        $stmt = $conn->prepare("DELETE FROM order_items WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}