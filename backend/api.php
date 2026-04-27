<?php
// Smart Canteen API Router
require_once 'config.php';
require_once 'StudentController.php';
require_once 'OrderController.php';
require_once 'MenuController.php';
require_once 'AdminController.php';
require_once 'NotificationController.php';
require_once 'FeedbackController.php';

// Parse request
$request = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// Get request parts
$parts = explode('/', trim($request, '/'));
$parts = array_filter($parts);
$parts = array_values($parts);

// API base path: support both /api/ and /api.php/ routing
$api_index = array_search('api', $parts);
if ($api_index === false) {
    $api_index = array_search('api.php', $parts);
}
if ($api_index === false) {
    sendResponse(false, 'Invalid API request');
}

// Get action after the API base path
$resource = $parts[$api_index + 1] ?? null;
$action = $parts[$api_index + 2] ?? null;
$id = $parts[$api_index + 3] ?? null;

// Get authentication token
$token = getAuthToken();
$user_data = null;

if ($token) {
    $user_data = verifyToken($token);
    if (!$user_data) {
        sendResponse(false, 'Invalid or expired token');
    }
}

// Route requests
if (!$resource) {
    sendResponse(false, 'Resource not specified');
}

try {
    switch ($resource) {
        // STUDENT ROUTES
        case 'students':
            $studentController = new StudentController($conn);
            
            if ($action === 'register') {
                $studentController->register();
            } elseif ($action === 'login') {
                $studentController->login();
            } elseif ($action === 'profile') {
                if (!$user_data || $user_data['role'] !== 'student') {
                    sendResponse(false, 'Unauthorized');
                }
                if ($method === 'GET') {
                    $studentController->getProfile($user_data['user_id']);
                } elseif ($method === 'PUT') {
                    $studentController->updateProfile($user_data['user_id']);
                } else {
                    sendResponse(false, 'Invalid method');
                }
            } else {
                sendResponse(false, 'Unknown student action');
            }
            break;
        
        // ORDER ROUTES
        case 'orders':
            if (!$user_data || $user_data['role'] !== 'student') {
                sendResponse(false, 'Unauthorized');
            }
            
            $orderController = new OrderController($conn);
            
            if ($action === 'place') {
                $orderController->placeOrder($user_data['user_id']);
            } elseif ($action === 'my-orders') {
                $orderController->getStudentOrders($user_data['user_id']);
            } elseif ($action === 'view' && $id) {
                $orderController->getOrder($id, $user_data['user_id']);
            } elseif ($action === 'cancel' && $id) {
                $orderController->cancelOrder($id, $user_data['user_id']);
            } else {
                sendResponse(false, 'Unknown order action');
            }
            break;
        
        // MENU ROUTES
        case 'menu':
            $menuController = new MenuController($conn);
            
            if ($action === 'items') {
                $menuController->getMenuItems();
            } elseif ($action === 'categories') {
                $menuController->getCategories();
            } elseif ($action === 'category' && $id) {
                $menuController->getByCategory($id);
            } elseif ($action === 'add') {
                if (!$user_data || $user_data['role'] !== 'admin') {
                    sendResponse(false, 'Unauthorized');
                }
                $menuController->addMenuItem($user_data['user_id']);
            } elseif ($action === 'update' && $id) {
                if (!$user_data || $user_data['role'] !== 'admin') {
                    sendResponse(false, 'Unauthorized');
                }
                $menuController->updateMenuItem($id, $user_data['user_id']);
            } else {
                sendResponse(false, 'Unknown menu action');
            }
            break;
        
        // ADMIN ROUTES
        case 'admin':
            $adminController = new AdminController($conn);
            
            if ($action === 'login') {
                $adminController->login();
                break;
            }

            if (!$user_data || $user_data['role'] !== 'admin') {
                sendResponse(false, 'Unauthorized');
            }
            
            if ($action === 'pending-orders') {
                $adminController->getPendingOrders();
            } elseif ($action === 'accept-order' && $id) {
                $adminController->acceptOrder($id);
            } elseif ($action === 'ready-order' && $id) {
                $adminController->markOrderReady($id);
            } elseif ($action === 'complete-order' && $id) {
                $adminController->markOrderCompleted($id);
            } elseif ($action === 'sales-report-today') {
                $adminController->getTodaysSalesReport();
            } elseif ($action === 'sales-report-daily' && $id) {
                $adminController->getDailySalesReport($id);
            } elseif ($action === 'sales-report-monthly' && $id) {
                $adminController->getMonthlySalesReport($id);
            } else {
                sendResponse(false, 'Unknown admin action');
            }
            break;
        
        // NOTIFICATION ROUTES
        case 'notifications':
            if (!$user_data || $user_data['role'] !== 'student') {
                sendResponse(false, 'Unauthorized');
            }
            
            $notificationController = new NotificationController($conn);
            
            if ($action === 'get') {
                $notificationController->getNotifications($user_data['user_id']);
            } elseif ($action === 'unread-count') {
                $notificationController->getUnreadCount($user_data['user_id']);
            } elseif ($action === 'read' && $id) {
                $notificationController->markAsRead($id, $user_data['user_id']);
            } elseif ($action === 'read-all') {
                $notificationController->markAllAsRead($user_data['user_id']);
            } else {
                sendResponse(false, 'Unknown notification action');
            }
            break;
        
        // FEEDBACK ROUTES
        case 'feedback':
            if (!$user_data) {
                sendResponse(false, 'Unauthorized');
            }
            
            $feedbackController = new FeedbackController($conn);
            
            if ($action === 'submit' && $user_data['role'] === 'student') {
                $feedbackController->submitFeedback($user_data['user_id']);
            } elseif ($action === 'get' && $user_data['role'] === 'admin') {
                $feedbackController->getFeedback();
            } elseif ($action === 'ratings' && $user_data['role'] === 'admin') {
                $feedbackController->getAverageRating();
            } else {
                sendResponse(false, 'Unknown feedback action');
            }
            break;
        
        default:
            sendResponse(false, 'Unknown resource');
    }
} catch (Exception $e) {
    sendResponse(false, 'Server error: ' . $e->getMessage());
}

?>
