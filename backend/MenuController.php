<?php
require_once 'config.php';

class MenuController {
    private $conn;
    
    public function __construct($connection) {
        $this->conn = $connection;
    }
    
    // Get all menu items
    public function getMenuItems() {
        $query = "SELECT item_id, item_name, description, price, category, available, preparation_time 
                 FROM menu_items WHERE available = TRUE ORDER BY category, item_name";
        
        $result = $this->conn->query($query);
        
        $items = [];
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
        
        sendResponse(true, 'Menu items retrieved', $items);
    }
    
    // Get menu items by category
    public function getByCategory($category) {
        $query = "SELECT item_id, item_name, description, price, category, available, preparation_time 
                 FROM menu_items WHERE category = ? AND available = TRUE ORDER BY item_name";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $category);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $items = [];
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
        
        sendResponse(true, 'Menu items retrieved', $items);
    }
    
    // Get categories
    public function getCategories() {
        $query = "SELECT DISTINCT category FROM menu_items WHERE available = TRUE ORDER BY category";
        $result = $this->conn->query($query);
        
        $categories = [];
        while ($row = $result->fetch_assoc()) {
            $categories[] = $row['category'];
        }
        
        sendResponse(true, 'Categories retrieved', $categories);
    }
    
    // Add menu item (admin only)
    public function addMenuItem($admin_id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            sendResponse(false, 'Invalid request method');
        }
        
        $data = json_decode(file_get_contents("php://input"), true);
        
        if (!isset($data['item_name']) || !isset($data['price']) || !isset($data['category'])) {
            sendResponse(false, 'Missing required fields');
        }
        
        $query = "INSERT INTO menu_items (item_name, description, price, category, preparation_time) 
                 VALUES (?, ?, ?, ?, ?)";
        
        $prep_time = $data['preparation_time'] ?? 15;
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ssdsi", 
            $data['item_name'], 
            $data['description'] ?? null,
            $data['price'],
            $data['category'],
            $prep_time
        );
        
        if ($stmt->execute()) {
            $item_id = $this->conn->insert_id;
            sendResponse(true, 'Menu item added successfully', ['item_id' => $item_id]);
        } else {
            sendResponse(false, 'Failed to add menu item: ' . $this->conn->error);
        }
    }
    
    // Update menu item (admin only)
    public function updateMenuItem($item_id, $admin_id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
            sendResponse(false, 'Invalid request method');
        }
        
        $data = json_decode(file_get_contents("php://input"), true);
        
        $update_fields = [];
        $types = "";
        $values = [];
        
        if (isset($data['item_name'])) { $update_fields[] = "item_name = ?"; $types .= "s"; $values[] = $data['item_name']; }
        if (isset($data['description'])) { $update_fields[] = "description = ?"; $types .= "s"; $values[] = $data['description']; }
        if (isset($data['price'])) { $update_fields[] = "price = ?"; $types .= "d"; $values[] = $data['price']; }
        if (isset($data['category'])) { $update_fields[] = "category = ?"; $types .= "s"; $values[] = $data['category']; }
        if (isset($data['available'])) { $update_fields[] = "available = ?"; $types .= "i"; $values[] = $data['available'] ? 1 : 0; }
        if (isset($data['preparation_time'])) { $update_fields[] = "preparation_time = ?"; $types .= "i"; $values[] = $data['preparation_time']; }
        
        if (empty($update_fields)) {
            sendResponse(false, 'No fields to update');
        }
        
        $types .= "i";
        $values[] = $item_id;
        
        $query = "UPDATE menu_items SET " . implode(", ", $update_fields) . " WHERE item_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param($types, ...$values);
        
        if ($stmt->execute()) {
            sendResponse(true, 'Menu item updated successfully');
        } else {
            sendResponse(false, 'Update failed: ' . $this->conn->error);
        }
    }
}

?>
