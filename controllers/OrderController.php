<?php
require_once '../models/Order.php';
require_once '../models/Shipping.php';
require_once '../models/OrderItem.php';
require_once '../models/Payement.php';

class OrderController {
    public static function listItems() {
        $items = Order::all();
        require_once '../views/products.php';
    }
    
    public static function create() {
        try {
            $cartItems = json_decode($_POST['cartItems'], true);
    
            $status = 0;
            $user_id = $_SESSION['user']['id'];
            $order_date = date('Y-m-d H:i:s');
            $amount = 0;
        
            foreach ($cartItems as $item) {
                $amount += $item['amount'] * $item['price'];
            }
        
            $order_id = Order::create($status, $user_id, $order_date, $amount);
            if (!$order_id) return false;
        
            foreach ($cartItems as $item) {
                if (!OrderItem::create($order_id, $item['id'], $item['amount'], $item['amount'] * $item['price'])) {
                    return false;
                }
            }
        
            $order = [
                'id' => $order_id,
                'status' => $status,
                'user_id' => $user_id,
                'order_date' => $order_date,
                'amount' => $amount,
                'items' => $cartItems
            ];
    
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'order' => $order]);
        } catch (\Throwable $th) {
            http_response_code(500);
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'error' => $th->getMessage()]);
        }
    }

    public static function confirm(){
        $user_city = $_POST['user-city'];
        $user_street = $_POST['user-street'];
        $user_state = $_POST['user-state'];
        $mobile_number = $_POST['mobile-number'];
        $payment_method = $_POST['payment-method'];
        $payment_amount = $_POST['payment-amount'];
        $user_postal = $_POST['user-postal'];
        $id = $_POST['id'];

// print_r([$mobile_number, $user_city, $user_state, $user_street, $_SESSION['user']['id']]);die;
        $shipment = Shipping::create(bin2hex(random_bytes(4)), true, $user_street, $user_state, $user_city, $user_postal);
        User::edit($mobile_number, $user_city, $user_state, $user_street);
        Payement::create($payment_method, true, $id, $payment_amount, date("Y-m-d H:i:s"));
        Order::update($id, 1, $shipment);
        $_SESSION['purchase'] = 'Order Placed Successfully!!';
        header('Location: /dashboard');
    }
}