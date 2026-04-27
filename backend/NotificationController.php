<?php
require_once 'config.php';

class NotificationController {
    private $conn;
    
    public function __construct($connection) {
        $this->conn = $connection;
    }
    
    // Get notifications for student
    public function getNotifications($student_id) {
        $query = "SELECT notification_id, order_id, message, notification_type, is_read, created_at 
                 FROM notifications WHERE student_id = ? ORDER BY created_at DESC LIMIT 50";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $student_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $notifications = [];
        while ($row = $result->fetch_assoc()) {
            $notifications[] = $row;
        }
        
        sendResponse(true, 'Notifications retrieved', $notifications);
    }
    
    // Get unread notifications count
    public function getUnreadCount($student_id) {
        $query = "SELECT COUNT(*) as unread_count FROM notifications WHERE student_id = ? AND is_read = FALSE";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $student_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        sendResponse(true, 'Unread count retrieved', $row);
    }
    
    // Mark notification as read
    public function markAsRead($notification_id, $student_id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            sendResponse(false, 'Invalid request method');
        }
        
        // Verify notification belongs to student
        $check_query = "SELECT notification_id FROM notifications WHERE notification_id = ? AND student_id = ?";
        $check_stmt = $this->conn->prepare($check_query);
        $check_stmt->bind_param("ii", $notification_id, $student_id);
        $check_stmt->execute();
        
        if ($check_stmt->get_result()->num_rows === 0) {
            sendResponse(false, 'Notification not found');
        }
        
        $update_query = "UPDATE notifications SET is_read = TRUE WHERE notification_id = ?";
        $update_stmt = $this->conn->prepare($update_query);
        $update_stmt->bind_param("i", $notification_id);
        
        if ($update_stmt->execute()) {
            sendResponse(true, 'Notification marked as read');
        } else {
            sendResponse(false, 'Update failed: ' . $this->conn->error);
        }
    }
    
    // Mark all notifications as read
    public function markAllAsRead($student_id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            sendResponse(false, 'Invalid request method');
        }
        
        $update_query = "UPDATE notifications SET is_read = TRUE WHERE student_id = ? AND is_read = FALSE";
        $update_stmt = $this->conn->prepare($update_query);
        $update_stmt->bind_param("i", $student_id);
        
        if ($update_stmt->execute()) {
            sendResponse(true, 'All notifications marked as read');
        } else {
            sendResponse(false, 'Update failed: ' . $this->conn->error);
        }
    }
    
    // Send push notification (simulated)
    public static function sendNotification($student_id, $title, $message, $order_id = null) {
        global $conn;
        
        if (!NOTIFICATION_ENABLED) {
            return false;
        }
        
        // Store notification in database
        $query = "INSERT INTO notifications (student_id, order_id, message, notification_type) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $notification_type = $order_id ? 'order_update' : 'general';
        $stmt->bind_param("isss", $student_id, $order_id, $message, $notification_type);
        
        return $stmt->execute();
    }
}

?>
