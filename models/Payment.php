<?php
class Payment {
    public static function all() {
        global $conn;
        $result = $conn->query("SELECT * FROM payments");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public static function find($id) {
        global $conn;
        $stmt = $conn->prepare("SELECT * FROM payments WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public static function findByOrder($order_id) {
        global $conn;
        $stmt = $conn->prepare("SELECT * FROM payments WHERE order_id = ?");
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public static function create($method, $status, $order_id, $amount, $payment_date) {
        global $conn;
        $stmt = $conn->prepare("INSERT INTO payments (method, status, order_id, amount, payment_date) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("siids", $method, $status, $order_id, $amount, $payment_date);
        $success = $stmt->execute();
        $stmt->close();
    
        if ($success) {
            return $conn->insert_id;
        }
        else{
            return false;
        }
    }    

    public static function update($id, $method, $status, $amount) {
        global $conn;
        $stmt = $conn->prepare("UPDATE payments SET method = ?, status = ?, amount = ? WHERE id = ?");
        $stmt->bind_param("sidi", $method, $status, $amount, $id);
        return $stmt->execute();
    }

    public static function delete($id) {
        global $conn;
        $stmt = $conn->prepare("DELETE FROM payments WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
} 