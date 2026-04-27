<?php
// Database Configuration
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: 'smart_canteen');

// Try to connect to database
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Check connection
    if ($conn->connect_error) {
        die(json_encode(['success' => false, 'message' => 'Database connection failed: ' . $conn->connect_error]));
    }
    
    // Set charset to UTF8
    $conn->set_charset("utf8");
} catch (Exception $e) {
    die(json_encode(['success' => false, 'message' => 'Connection exception: ' . $e->getMessage()]));
}

// JWT Configuration
define('JWT_SECRET', getenv('JWT_SECRET') ?: 'your-secret-key-change-this-in-production');
define('JWT_ALGORITHM', 'HS256');
define('JWT_EXPIRATION', (int)(getenv('JWT_EXPIRATION') ?: 86400)); // 24 hours

// App Configuration
define('APP_NAME', getenv('APP_NAME') ?: 'Smart Canteen');
define('APP_URL', getenv('APP_URL') ?: 'http://localhost/smart-canteen-app');
define('UPLOAD_DIR', __DIR__ . '/uploads/');

// Notification Configuration
define('NOTIFICATION_ENABLED', true);
define('SMS_ENABLED', false); // Can be enabled with Twilio or similar
define('SOUND_ENABLED', true);
define('VIBRATION_ENABLED', true);

// CORS Configuration
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Enable error reporting in development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Function to send JSON responses
function sendResponse($success, $message = '', $data = []) {
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data,
        'timestamp' => date('Y-m-d H:i:s')
    ]);
    exit();
}

// Function to create JWT token
function createToken($user_id, $role) {
    $header = json_encode(['alg' => JWT_ALGORITHM, 'typ' => 'JWT']);
    $payload = json_encode([
        'user_id' => $user_id,
        'role' => $role,
        'iat' => time(),
        'exp' => time() + JWT_EXPIRATION
    ]);
    
    $base64UrlHeader = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($header));
    $base64UrlPayload = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($payload));
    
    $signature = hash_hmac('sha256', $base64UrlHeader . "." . $base64UrlPayload, JWT_SECRET, true);
    $base64UrlSignature = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($signature));
    
    return $base64UrlHeader . "." . $base64UrlPayload . "." . $base64UrlSignature;
}

// Function to verify JWT token
function verifyToken($token) {
    $parts = explode('.', $token);
    if (count($parts) != 3) {
        return false;
    }
    
    $header = $parts[0];
    $payload = $parts[1];
    $signature = $parts[2];
    
    $valid_signature = hash_hmac('sha256', $header . "." . $payload, JWT_SECRET, true);
    $valid_signature = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($valid_signature));
    
    if ($signature !== $valid_signature) {
        return false;
    }
    
    $decoded = json_decode(base64_decode($payload), true);
    
    if ($decoded['exp'] < time()) {
        return false;
    }
    
    return $decoded;
}

// Function to get authorization header
function getAuthToken() {
    $headers = getallheaders();
    if (isset($headers['Authorization'])) {
        $matches = [];
        if (preg_match('/Bearer\s(\S+)/', $headers['Authorization'], $matches)) {
            return $matches[1];
        }
    }
    return null;
}

?>
