<?php
class Shipping{
    public static function all() {
        global $conn;
        $result = $conn->query("SELECT * FROM shipping");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public static function limit($limit){
        global $conn;
        $result = $conn->query("SELECT * FROM shipping LIMIT $limit");
        return $result->fetch_all(MYSQLI_ASSOC);
    } 

    public static function find($id) {
        global $conn;
        $stmt = $conn->prepare("SELECT * FROM shipping WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public static function findByOrder($order_id) {
        global $conn;
        $stmt = $conn->prepare("
            SELECT s.* 
            FROM shipping s 
            JOIN orders o ON o.shipping_id = s.id 
            WHERE o.id = ?
        ");
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public static function create($tracking_number, $status, $street, $state, $city, $postal_code) {
        global $conn;
        $stmt = $conn->prepare("INSERT INTO shipping (tracking_number, status, street, state, city, postal_code) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sissss", $tracking_number, $status, $street, $state, $city, $postal_code);
        $success = $stmt->execute();
        $stmt->close();
    
        if ($success) {
            return $conn->insert_id;
        }
        else{
            return false;
        }
    }    

    public static function update($id, $tracking_number, $status, $street, $state, $city, $postal_code) {
        global $conn;
        $stmt = $conn->prepare("UPDATE shipping SET tracking_number = ?, status = ?, street = ?, state = ?, city = ?, postal_code = ? WHERE id = ?");
        $stmt->bind_param("sissssi", $tracking_number, $status, $street, $state, $city, $postal_code, $id);
        return $stmt->execute();
    }

    public static function delete($id) {
        global $conn;
        $stmt = $conn->prepare("DELETE FROM shipping WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}