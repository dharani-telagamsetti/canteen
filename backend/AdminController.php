<?php
require_once 'config.php';

class AdminController {
    private $conn;
    
    public function __construct($connection) {
        $this->conn = $connection;
    }
    
    // Admin login
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            sendResponse(false, 'Invalid request method');
        }
        
        $data = json_decode(file_get_contents("php://input"), true);
        
        if (!isset($data['email']) || !isset($data['password'])) {
            sendResponse(false, 'Email and password required');
        }
        
        $query = "SELECT admin_id, password, name FROM canteen_admins WHERE email = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $data['email']);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            sendResponse(false, 'Invalid credentials');
        }
        
        $admin = $result->fetch_assoc();
        
        if (!password_verify($data['password'], $admin['password'])) {
            sendResponse(false, 'Invalid credentials');
        }
        
        $token = createToken($admin['admin_id'], 'admin');
        sendResponse(true, 'Login successful', [
            'admin_id' => $admin['admin_id'],
            'name' => $admin['name'],
            'token' => $token
        ]);
    }
    
    // Get all pending orders
    public function getPendingOrders() {
        $query = "SELECT o.order_id, o.student_id, s.name, s.roll_number, o.total_price, 
                         o.order_time, o.estimated_ready_time, o.status,
                         GROUP_CONCAT(CONCAT(oi.quantity, 'x ', mi.item_name) SEPARATOR ', ') as items
                 FROM orders o
                 JOIN students s ON o.student_id = s.student_id
                 LEFT JOIN order_items oi ON o.order_id = oi.order_id
                 LEFT JOIN menu_items mi ON oi.item_id = mi.item_id
                 WHERE o.status IN ('Pending', 'Preparing')
                 GROUP BY o.order_id
                 ORDER BY o.order_time ASC";
        
        $result = $this->conn->query($query);
        
        $orders = [];
        while ($row = $result->fetch_assoc()) {
            $orders[] = $row;
        }
        
        sendResponse(true, 'Pending orders retrieved', $orders);
    }
    
    // Accept order and start preparing
    public function acceptOrder($order_id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            sendResponse(false, 'Invalid request method');
        }
        
        // Check if order exists
        $check_query = "SELECT student_id, status FROM orders WHERE order_id = ?";
        $check_stmt = $this->conn->prepare($check_query);
        $check_stmt->bind_param("i", $order_id);
        $check_stmt->execute();
        $result = $check_stmt->get_result();
        
        if ($result->num_rows === 0) {
            sendResponse(false, 'Order not found');
        }
        
        $order = $result->fetch_assoc();
        
        if ($order['status'] !== 'Pending') {
            sendResponse(false, 'Order is already being processed');
        }
        
        // Update order status to Preparing
        $update_query = "UPDATE orders SET status = 'Preparing' WHERE order_id = ?";
        $update_stmt = $this->conn->prepare($update_query);
        $update_stmt->bind_param("i", $order_id);
        
        if (!$update_stmt->execute()) {
            sendResponse(false, 'Failed to accept order: ' . $this->conn->error);
        }
        
        // Create notification
        $message = "Your order #$order_id is now being prepared!";
        $notif_query = "INSERT INTO notifications (student_id, order_id, message, notification_type) VALUES (?, ?, ?, 'order_preparing')";
        $notif_stmt = $this->conn->prepare($notif_query);
        $notif_stmt->bind_param("iss", $order['student_id'], $order_id, $message);
        $notif_stmt->execute();
        
        sendResponse(true, 'Order accepted and preparation started');
    }
    
    // Mark order as ready
    public function markOrderReady($order_id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            sendResponse(false, 'Invalid request method');
        }
        
        // Check if order exists
        $check_query = "SELECT student_id, status FROM orders WHERE order_id = ?";
        $check_stmt = $this->conn->prepare($check_query);
        $check_stmt->bind_param("i", $order_id);
        $check_stmt->execute();
        $result = $check_stmt->get_result();
        
        if ($result->num_rows === 0) {
            sendResponse(false, 'Order not found');
        }
        
        $order = $result->fetch_assoc();
        
        if ($order['status'] === 'Ready' || $order['status'] === 'Completed') {
            sendResponse(false, 'Order is already ' . strtolower($order['status']));
        }
        
        // Update order status to Ready
        $now = date('Y-m-d H:i:s');
        $update_query = "UPDATE orders SET status = 'Ready', actual_ready_time = ? WHERE order_id = ?";
        $update_stmt = $this->conn->prepare($update_query);
        $update_stmt->bind_param("si", $now, $order_id);
        
        if (!$update_stmt->execute()) {
            sendResponse(false, 'Failed to mark order as ready: ' . $this->conn->error);
        }
        
        // Create notification
        $message = "Your order #$order_id is ready for pickup!";
        $notif_query = "INSERT INTO notifications (student_id, order_id, message, notification_type) VALUES (?, ?, ?, 'order_ready')";
        $notif_stmt = $this->conn->prepare($notif_query);
        $notif_stmt->bind_param("iss", $order['student_id'], $order_id, $message);
        $notif_stmt->execute();
        
        sendResponse(true, 'Order marked as ready');
    }
    
    // Mark order as completed (picked up)
    public function markOrderCompleted($order_id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            sendResponse(false, 'Invalid request method');
        }
        
        $check_query = "SELECT student_id FROM orders WHERE order_id = ?";
        $check_stmt = $this->conn->prepare($check_query);
        $check_stmt->bind_param("i", $order_id);
        $check_stmt->execute();
        $result = $check_stmt->get_result();
        
        if ($result->num_rows === 0) {
            sendResponse(false, 'Order not found');
        }
        
        $order = $result->fetch_assoc();
        
        $now = date('Y-m-d H:i:s');
        $update_query = "UPDATE orders SET status = 'Completed', pickup_time = ? WHERE order_id = ?";
        $update_stmt = $this->conn->prepare($update_query);
        $update_stmt->bind_param("si", $now, $order_id);
        
        if (!$update_stmt->execute()) {
            sendResponse(false, 'Failed to complete order: ' . $this->conn->error);
        }
        
        sendResponse(true, 'Order marked as completed');
    }
    
    // Get today's sales report
    public function getTodaysSalesReport() {
        $today = date('Y-m-d');
        
        $query = "SELECT 
                    COUNT(DISTINCT o.order_id) as total_orders,
                    SUM(CASE WHEN o.status = 'Completed' THEN 1 ELSE 0 END) as completed_orders,
                    SUM(o.total_price) as total_revenue,
                    AVG(o.total_price) as average_order_value,
                    GROUP_CONCAT(DISTINCT oi.item_id ORDER BY COUNT(*) DESC LIMIT 1) as most_ordered_item_id
                 FROM orders o
                 LEFT JOIN order_items oi ON o.order_id = oi.order_id
                 WHERE DATE(o.order_time) = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $today);
        $stmt->execute();
        $result = $stmt->get_result();
        $report = $result->fetch_assoc();
        
        // Get most ordered item name
        if (!empty($report['most_ordered_item_id'])) {
            $item_query = "SELECT item_name FROM menu_items WHERE item_id = ?";
            $item_stmt = $this->conn->prepare($item_query);
            $item_stmt->bind_param("i", $report['most_ordered_item_id']);
            $item_stmt->execute();
            $item_result = $item_stmt->get_result();
            $item = $item_result->fetch_assoc();
            $report['most_ordered_item'] = $item['item_name'] ?? 'N/A';
        }
        
        // Get order status breakdown
        $status_query = "SELECT status, COUNT(*) as count FROM orders WHERE DATE(order_time) = ? GROUP BY status";
        $status_stmt = $this->conn->prepare($status_query);
        $status_stmt->bind_param("s", $today);
        $status_stmt->execute();
        $status_result = $status_stmt->get_result();
        
        $status_breakdown = [];
        while ($row = $status_result->fetch_assoc()) {
            $status_breakdown[$row['status']] = $row['count'];
        }
        
        $report['status_breakdown'] = $status_breakdown;
        
        sendResponse(true, 'Sales report retrieved', $report);
    }
    
    // Get detailed daily sales report
    public function getDailySalesReport($date) {
        $query = "SELECT 
                    DATE(o.order_time) as order_date,
                    COUNT(DISTINCT o.order_id) as total_orders,
                    SUM(CASE WHEN o.status = 'Completed' THEN 1 ELSE 0 END) as completed_orders,
                    SUM(o.total_price) as total_revenue,
                    AVG(o.total_price) as average_order_value
                 FROM orders o
                 WHERE DATE(o.order_time) = ?
                 GROUP BY DATE(o.order_time)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $date);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            sendResponse(false, 'No data for this date');
        }
        
        $report = $result->fetch_assoc();
        sendResponse(true, 'Daily sales report retrieved', $report);
    }
    
    // Get monthly sales report
    public function getMonthlySalesReport($month) {
        $query = "SELECT 
                    DATE_FORMAT(o.order_time, '%Y-%m') as month,
                    COUNT(DISTINCT o.order_id) as total_orders,
                    SUM(CASE WHEN o.status = 'Completed' THEN 1 ELSE 0 END) as completed_orders,
                    SUM(o.total_price) as total_revenue,
                    AVG(o.total_price) as average_order_value
                 FROM orders o
                 WHERE DATE_FORMAT(o.order_time, '%Y-%m') = ?
                 GROUP BY DATE_FORMAT(o.order_time, '%Y-%m')";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $month);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            sendResponse(false, 'No data for this month');
        }
        
        $report = $result->fetch_assoc();
        sendResponse(true, 'Monthly sales report retrieved', $report);
    }
}

?>
