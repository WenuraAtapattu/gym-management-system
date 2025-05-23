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

    public static function create($track_code, $status, $street, $state, $city, $postal_code) {
        global $conn;
        $stmt = $conn->prepare("INSERT INTO shipping (track_code, status, street, state, city, postal_code) VALUES (?, ?, ?, ?, ? ,?)");
        $stmt->bind_param("ssssss", $track_code, $status, $street, $state, $city, $postal_code);
        $success = $stmt->execute();
        $stmt->close();
    
        if ($success) {
            return $conn->insert_id;
        }
        else{
            return false;
        }
    }    

    public static function update($id, $name) {
        global $conn;
        $stmt = $conn->prepare("UPDATE shipping SET name = ? WHERE id = ?");
        $stmt->bind_param("si", $name, $id);
        return $stmt->execute();
    }

    public static function delete($id) {
        global $conn;
        $stmt = $conn->prepare("DELETE FROM shipping WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}