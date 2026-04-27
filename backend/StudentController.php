<?php
require_once 'config.php';

class StudentController {
    private $conn;
    
    public function __construct($connection) {
        $this->conn = $connection;
    }
    
    // Register new student
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            sendResponse(false, 'Invalid request method');
        }
        
        $data = json_decode(file_get_contents("php://input"), true);
        
        if (!isset($data['name']) || !isset($data['email']) || !isset($data['password']) || 
            !isset($data['roll_number']) || !isset($data['phone'])) {
            sendResponse(false, 'Missing required fields');
        }
        
        // Check if email already exists
        $check_query = "SELECT student_id FROM students WHERE email = ?";
        $check_stmt = $this->conn->prepare($check_query);
        $check_stmt->bind_param("s", $data['email']);
        $check_stmt->execute();
        if ($check_stmt->get_result()->num_rows > 0) {
            sendResponse(false, 'Email already registered');
        }
        
        // Hash password
        $hashed_password = password_hash($data['password'], PASSWORD_BCRYPT);
        
        // Insert student
        $insert_query = "INSERT INTO students (name, email, phone, password, roll_number, department, semester) 
                        VALUES (?, ?, ?, ?, ?, ?, ?)";
        $insert_stmt = $this->conn->prepare($insert_query);
        $insert_stmt->bind_param("ssssssi", 
            $data['name'], 
            $data['email'], 
            $data['phone'], 
            $hashed_password, 
            $data['roll_number'],
            $data['department'] ?? null,
            $data['semester'] ?? null
        );
        
        if ($insert_stmt->execute()) {
            $student_id = $this->conn->insert_id;
            $token = createToken($student_id, 'student');
            sendResponse(true, 'Registration successful', ['student_id' => $student_id, 'token' => $token]);
        } else {
            sendResponse(false, 'Registration failed: ' . $this->conn->error);
        }
    }
    
    // Student login
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            sendResponse(false, 'Invalid request method');
        }
        
        $data = json_decode(file_get_contents("php://input"), true);
        
        if (!isset($data['email']) || !isset($data['password'])) {
            sendResponse(false, 'Email and password required');
        }
        
        $query = "SELECT student_id, password, name FROM students WHERE email = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $data['email']);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            sendResponse(false, 'Invalid credentials');
        }
        
        $student = $result->fetch_assoc();
        
        if (!password_verify($data['password'], $student['password'])) {
            sendResponse(false, 'Invalid credentials');
        }
        
        $token = createToken($student['student_id'], 'student');
        sendResponse(true, 'Login successful', [
            'student_id' => $student['student_id'],
            'name' => $student['name'],
            'token' => $token
        ]);
    }
    
    // Get student profile
    public function getProfile($student_id) {
        $query = "SELECT student_id, name, email, phone, roll_number, department, semester FROM students WHERE student_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $student_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            sendResponse(false, 'Student not found');
        }
        
        $student = $result->fetch_assoc();
        sendResponse(true, 'Profile retrieved', $student);
    }
    
    // Update student profile
    public function updateProfile($student_id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
            sendResponse(false, 'Invalid request method');
        }
        
        $data = json_decode(file_get_contents("php://input"), true);
        
        $update_fields = [];
        $types = "";
        $values = [];
        
        if (isset($data['name'])) { $update_fields[] = "name = ?"; $types .= "s"; $values[] = $data['name']; }
        if (isset($data['phone'])) { $update_fields[] = "phone = ?"; $types .= "s"; $values[] = $data['phone']; }
        if (isset($data['department'])) { $update_fields[] = "department = ?"; $types .= "s"; $values[] = $data['department']; }
        
        if (empty($update_fields)) {
            sendResponse(false, 'No fields to update');
        }
        
        $types .= "i";
        $values[] = $student_id;
        
        $query = "UPDATE students SET " . implode(", ", $update_fields) . " WHERE student_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param($types, ...$values);
        
        if ($stmt->execute()) {
            sendResponse(true, 'Profile updated successfully');
        } else {
            sendResponse(false, 'Update failed: ' . $this->conn->error);
        }
    }
}

?>
