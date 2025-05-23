<?php
class Payement {
    public static function create($method, $status, $order_id, $amount, $order_date) {
        global $conn;
        $stmt = $conn->prepare("INSERT INTO `payments`(`method`, `status`, `order_id`, `amount`, `order_date`) VALUES ( ? , ? , ? , ? , ? )");
        $stmt->bind_param("sssss", $method, $status, $order_id, $amount, $order_date);
        $success = $stmt->execute();
        $stmt->close();
    
        if ($success) {
            return $conn->insert_id;
        }
        else{
            return false;
        }
    }    
}