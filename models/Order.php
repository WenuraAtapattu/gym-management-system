<?php
class Order {
    public static function all() {
        global $conn;
        $result = $conn->query("SELECT * FROM orders");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public static function limit($limit){
        global $conn;
        $result = $conn->query("SELECT * FROM orders LIMIT $limit");
        return $result->fetch_all(MYSQLI_ASSOC);

    } 

    public static function find($id) {
        global $conn;
        $stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public static function create($status, $user_id, $order_date, $amount) {
        global $conn;
        $stmt = $conn->prepare("INSERT INTO orders (status, user_id, order_date, amount) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iisd", $status, $user_id, $order_date, $amount);

        if ($stmt->execute()) {
            return $conn->insert_id; // Returns the new order's ID
        } else {
            return false; // or throw an exception / log error
        }
    }    

    public static function update($id, $status, $shipping_id) {
        global $conn;
        $stmt = $conn->prepare("UPDATE orders SET status = ?, `shipping_id` = ? WHERE id = ?");
        $stmt->bind_param("sii", $status, $shipping_id, $id);
        return $stmt->execute();
    }

    public static function delete($id) {
        global $conn;
        $stmt = $conn->prepare("DELETE FROM orders WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}