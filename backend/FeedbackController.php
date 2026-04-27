<?php
require_once 'config.php';

class FeedbackController {
    private $conn;
    
    public function __construct($connection) {
        $this->conn = $connection;
    }
    
    // Submit feedback
    public function submitFeedback($student_id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            sendResponse(false, 'Invalid request method');
        }
        
        $data = json_decode(file_get_contents("php://input"), true);
        
        if (!isset($data['order_id']) || !isset($data['rating'])) {
            sendResponse(false, 'Order ID and rating required');
        }
        
        if ($data['rating'] < 1 || $data['rating'] > 5) {
            sendResponse(false, 'Rating must be between 1 and 5');
        }
        
        // Verify order belongs to student
        $check_query = "SELECT order_id FROM orders WHERE order_id = ? AND student_id = ?";
        $check_stmt = $this->conn->prepare($check_query);
        $check_stmt->bind_param("ii", $data['order_id'], $student_id);
        $check_stmt->execute();
        
        if ($check_stmt->get_result()->num_rows === 0) {
            sendResponse(false, 'Order not found');
        }
        
        // Check if feedback already exists
        $existing_query = "SELECT feedback_id FROM feedback WHERE order_id = ? AND student_id = ?";
        $existing_stmt = $this->conn->prepare($existing_query);
        $existing_stmt->bind_param("ii", $data['order_id'], $student_id);
        $existing_stmt->execute();
        
        if ($existing_stmt->get_result()->num_rows > 0) {
            sendResponse(false, 'Feedback already submitted for this order');
        }
        
        $comments = $data['comments'] ?? null;
        
        $insert_query = "INSERT INTO feedback (student_id, order_id, rating, comments) VALUES (?, ?, ?, ?)";
        $insert_stmt = $this->conn->prepare($insert_query);
        $insert_stmt->bind_param("iiss", $student_id, $data['order_id'], $data['rating'], $comments);
        
        if ($insert_stmt->execute()) {
            sendResponse(true, 'Feedback submitted successfully');
        } else {
            sendResponse(false, 'Failed to submit feedback: ' . $this->conn->error);
        }
    }
    
    // Get feedback (admin)
    public function getFeedback() {
        $query = "SELECT f.feedback_id, f.student_id, s.name, f.order_id, f.rating, f.comments, f.created_at
                 FROM feedback f
                 JOIN students s ON f.student_id = s.student_id
                 ORDER BY f.created_at DESC LIMIT 100";
        
        $result = $this->conn->query($query);
        
        $feedback_list = [];
        while ($row = $result->fetch_assoc()) {
            $feedback_list[] = $row;
        }
        
        sendResponse(true, 'Feedback retrieved', $feedback_list);
    }
    
    // Get average rating
    public function getAverageRating() {
        $query = "SELECT 
                    COUNT(*) as total_feedback,
                    AVG(rating) as average_rating,
                    SUM(CASE WHEN rating = 5 THEN 1 ELSE 0 END) as five_star,
                    SUM(CASE WHEN rating = 4 THEN 1 ELSE 0 END) as four_star,
                    SUM(CASE WHEN rating = 3 THEN 1 ELSE 0 END) as three_star,
                    SUM(CASE WHEN rating = 2 THEN 1 ELSE 0 END) as two_star,
                    SUM(CASE WHEN rating = 1 THEN 1 ELSE 0 END) as one_star
                 FROM feedback";
        
        $result = $this->conn->query($query);
        $rating_stats = $result->fetch_assoc();
        
        sendResponse(true, 'Rating statistics retrieved', $rating_stats);
    }
}

?>
