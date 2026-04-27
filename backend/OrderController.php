<?php
require_once 'config.php';

class OrderController {
    private $conn;
    
    public function __construct($connection) {
        $this->conn = $connection;
    }
    
    // Place new order
    public function placeOrder($student_id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            sendResponse(false, 'Invalid request method');
        }
        
        $data = json_decode(file_get_contents("php://input"), true);
        
        if (!isset($data['items']) || empty($data['items'])) {
            sendResponse(false, 'Order items required');
        }
        
        // Calculate total price and validate items
        $total_price = 0;
        $max_prep_time = 0;
        
        foreach ($data['items'] as $item) {
            if (!isset($item['item_id']) || !isset($item['quantity'])) {
                sendResponse(false, 'Invalid item data');
            }
            
            $item_query = "SELECT price, preparation_time FROM menu_items WHERE item_id = ?";
            $item_stmt = $this->conn->prepare($item_query);
            $item_stmt->bind_param("i", $item['item_id']);
            $item_stmt->execute();
            $item_result = $item_stmt->get_result();
            
            if ($item_result->num_rows === 0) {
                sendResponse(false, 'Item not found: ' . $item['item_id']);
            }
            
            $menu_item = $item_result->fetch_assoc();
            $total_price += $menu_item['price'] * $item['quantity'];
            $max_prep_time = max($max_prep_time, $menu_item['preparation_time']);
        }
        
        // Start transaction
        $this->conn->begin_transaction();
        
        try {
            // Create order
            $estimated_ready = date('Y-m-d H:i:s', strtotime("+$max_prep_time minutes"));
            
            $order_query = "INSERT INTO orders (student_id, total_price, status, estimated_ready_time, payment_status) 
                           VALUES (?, ?, 'Pending', ?, 'Pending')";
            $order_stmt = $this->conn->prepare($order_query);
            $order_stmt->bind_param("ids", $student_id, $total_price, $estimated_ready);
            
            if (!$order_stmt->execute()) {
                throw new Exception("Order insertion failed: " . $this->conn->error);
            }
            
            $order_id = $this->conn->insert_id;
            
            // Insert order items
            $item_query = "INSERT INTO order_items (order_id, item_id, quantity, price) VALUES (?, ?, ?, ?)";
            $item_stmt = $this->conn->prepare($item_query);
            
            foreach ($data['items'] as $item) {
                $item_price_query = "SELECT price FROM menu_items WHERE item_id = ?";
                $item_price_stmt = $this->conn->prepare($item_price_query);
                $item_price_stmt->bind_param("i", $item['item_id']);
                $item_price_stmt->execute();
                $price_result = $item_price_stmt->get_result();
                $price_row = $price_result->fetch_assoc();
                
                $item_stmt->bind_param("iiii", $order_id, $item['item_id'], $item['quantity'], $price_row['price']);
                
                if (!$item_stmt->execute()) {
                    throw new Exception("Order item insertion failed: " . $this->conn->error);
                }
            }
            
            // Create notification
            $notification = "Your order #$order_id has been placed. Estimated ready time: $estimated_ready";
            $notif_query = "INSERT INTO notifications (student_id, order_id, message, notification_type) VALUES (?, ?, ?, 'order_placed')";
            $notif_stmt = $this->conn->prepare($notif_query);
            $notif_stmt->bind_param("iss", $student_id, $order_id, $notification);
            
            if (!$notif_stmt->execute()) {
                throw new Exception("Notification creation failed: " . $this->conn->error);
            }
            
            // Commit transaction
            $this->conn->commit();
            
            sendResponse(true, 'Order placed successfully', [
                'order_id' => $order_id,
                'total_price' => $total_price,
                'estimated_ready_time' => $estimated_ready,
                'status' => 'Pending'
            ]);
        } catch (Exception $e) {
            $this->conn->rollback();
            sendResponse(false, 'Order placement failed: ' . $e->getMessage());
        }
    }
    
    // Get order by ID
    public function getOrder($order_id, $student_id) {
        $query = "SELECT o.*, GROUP_CONCAT(CONCAT(oi.quantity, 'x ', mi.item_name) SEPARATOR ', ') as items 
                 FROM orders o
                 LEFT JOIN order_items oi ON o.order_id = oi.order_id
                 LEFT JOIN menu_items mi ON oi.item_id = mi.item_id
                 WHERE o.order_id = ? AND o.student_id = ?
                 GROUP BY o.order_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ii", $order_id, $student_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            sendResponse(false, 'Order not found');
        }
        
        $order = $result->fetch_assoc();
        sendResponse(true, 'Order retrieved', $order);
    }
    
    // Get all orders for a student
    public function getStudentOrders($student_id) {
        $query = "SELECT order_id, total_price, status, order_time, estimated_ready_time, actual_ready_time 
                 FROM orders WHERE student_id = ? ORDER BY order_time DESC LIMIT 50";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $student_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $orders = [];
        while ($row = $result->fetch_assoc()) {
            $orders[] = $row;
        }
        
        sendResponse(true, 'Orders retrieved', $orders);
    }
    
    // Cancel order
    public function cancelOrder($order_id, $student_id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            sendResponse(false, 'Invalid request method');
        }
        
        // Check if order exists and belongs to student
        $check_query = "SELECT status FROM orders WHERE order_id = ? AND student_id = ?";
        $check_stmt = $this->conn->prepare($check_query);
        $check_stmt->bind_param("ii", $order_id, $student_id);
        $check_stmt->execute();
        $result = $check_stmt->get_result();
        
        if ($result->num_rows === 0) {
            sendResponse(false, 'Order not found');
        }
        
        $order = $result->fetch_assoc();
        
        if ($order['status'] !== 'Pending' && $order['status'] !== 'Preparing') {
            sendResponse(false, 'Cannot cancel order in ' . $order['status'] . ' status');
        }
        
        // Update order status
        $update_query = "UPDATE orders SET status = 'Cancelled' WHERE order_id = ?";
        $update_stmt = $this->conn->prepare($update_query);
        $update_stmt->bind_param("i", $order_id);
        
        if ($update_stmt->execute()) {
            sendResponse(true, 'Order cancelled successfully');
        } else {
            sendResponse(false, 'Cancellation failed: ' . $this->conn->error);
        }
    }
}

?>
