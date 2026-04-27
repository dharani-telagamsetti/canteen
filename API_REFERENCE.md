# Smart Canteen API Reference

## 📋 Complete API Documentation

### Base Configuration
```
Base URL: http://localhost/smart-canteen-app/backend/api.php
Authentication: JWT Bearer Token
Content-Type: application/json
```

---

## 🔐 Authentication

### Student Registration
**Endpoint**: `POST /students/register`

**Request**:
```json
{
  "name": "John Doe",
  "email": "john@college.com",
  "phone": "9876543210",
  "password": "SecurePassword@123",
  "roll_number": "CSE001",
  "department": "Computer Science",
  "semester": 2
}
```

**Response** (200 OK):
```json
{
  "success": true,
  "message": "Registration successful",
  "data": {
    "student_id": 1,
    "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
  },
  "timestamp": "2024-01-15 10:30:45"
}
```

---

### Student Login
**Endpoint**: `POST /students/login`

**Request**:
```json
{
  "email": "student@college.com",
  "password": "Test@123"
}
```

**Response** (200 OK):
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "student_id": 1,
    "name": "John Doe",
    "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
  },
  "timestamp": "2024-01-15 10:30:45"
}
```

---

### Admin Login
**Endpoint**: `POST /admin/login`

**Request**:
```json
{
  "email": "admin@canteen.com",
  "password": "Admin@123"
}
```

**Response** (200 OK):
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "admin_id": 1,
    "name": "Admin User",
    "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
  },
  "timestamp": "2024-01-15 10:30:45"
}
```

**Required Headers**:
```
Authorization: Bearer {token}
```

---

## 👤 Student Profile

### Get Profile
**Endpoint**: `GET /students/profile`

**Headers**:
```
Authorization: Bearer {token}
```

**Response** (200 OK):
```json
{
  "success": true,
  "message": "Profile retrieved",
  "data": {
    "student_id": 1,
    "name": "John Doe",
    "email": "john@college.com",
    "phone": "9876543210",
    "roll_number": "CSE001",
    "department": "Computer Science",
    "semester": 2
  },
  "timestamp": "2024-01-15 10:30:45"
}
```

---

### Update Profile
**Endpoint**: `PUT /students/profile`

**Headers**:
```
Authorization: Bearer {token}
Content-Type: application/json
```

**Request**:
```json
{
  "name": "John Updated",
  "phone": "9876543210",
  "department": "Computer Science"
}
```

**Response** (200 OK):
```json
{
  "success": true,
  "message": "Profile updated successfully",
  "data": {},
  "timestamp": "2024-01-15 10:30:45"
}
```

---

## 🍽️ Menu Management

### Get All Menu Items
**Endpoint**: `GET /menu/items`

**Response** (200 OK):
```json
{
  "success": true,
  "message": "Menu items retrieved",
  "data": [
    {
      "item_id": 1,
      "item_name": "Samosa",
      "description": "Crispy potato and pea filling",
      "price": 20.00,
      "category": "Snacks",
      "available": true,
      "preparation_time": 5
    },
    {
      "item_id": 2,
      "item_name": "Vada Pav",
      "description": "Potato dumpling in spicy batter",
      "price": 15.00,
      "category": "Snacks",
      "available": true,
      "preparation_time": 7
    }
  ],
  "timestamp": "2024-01-15 10:30:45"
}
```

---

### Get Categories
**Endpoint**: `GET /menu/categories`

**Response** (200 OK):
```json
{
  "success": true,
  "message": "Categories retrieved",
  "data": ["Snacks", "Appetizers", "Main Course", "Beverages", "Desserts"],
  "timestamp": "2024-01-15 10:30:45"
}
```

---

### Get Items by Category
**Endpoint**: `GET /menu/category/{category}`

**Example**: `GET /menu/category/Snacks`

**Response** (200 OK):
```json
{
  "success": true,
  "message": "Menu items retrieved",
  "data": [
    {
      "item_id": 1,
      "item_name": "Samosa",
      "description": "Crispy potato and pea filling",
      "price": 20.00,
      "category": "Snacks",
      "available": true,
      "preparation_time": 5
    }
  ],
  "timestamp": "2024-01-15 10:30:45"
}
```

---

### Add Menu Item (Admin)
**Endpoint**: `POST /menu/add`

**Headers**:
```
Authorization: Bearer {admin_token}
Content-Type: application/json
```

**Request**:
```json
{
  "item_name": "Paneer Tikka",
  "description": "Grilled paneer cubes",
  "category": "Appetizers",
  "price": 80.00,
  "preparation_time": 15
}
```

**Response** (200 OK):
```json
{
  "success": true,
  "message": "Menu item added successfully",
  "data": {
    "item_id": 27
  },
  "timestamp": "2024-01-15 10:30:45"
}
```

---

## 📦 Order Management

### Place Order
**Endpoint**: `POST /orders/place`

**Headers**:
```
Authorization: Bearer {token}
Content-Type: application/json
```

**Request**:
```json
{
  "items": [
    {
      "item_id": 1,
      "quantity": 2
    },
    {
      "item_id": 19,
      "quantity": 1
    }
  ]
}
```

**Response** (200 OK):
```json
{
  "success": true,
  "message": "Order placed successfully",
  "data": {
    "order_id": 45,
    "total_price": 75.00,
    "estimated_ready_time": "2024-01-15 10:45:00",
    "status": "Pending"
  },
  "timestamp": "2024-01-15 10:30:45"
}
```

---

### Get Student's Orders
**Endpoint**: `GET /orders/my-orders`

**Headers**:
```
Authorization: Bearer {token}
```

**Response** (200 OK):
```json
{
  "success": true,
  "message": "Orders retrieved",
  "data": [
    {
      "order_id": 45,
      "total_price": 75.00,
      "status": "Ready",
      "order_time": "2024-01-15 10:30:00",
      "estimated_ready_time": "2024-01-15 10:45:00",
      "actual_ready_time": "2024-01-15 10:44:30"
    },
    {
      "order_id": 44,
      "total_price": 150.00,
      "status": "Completed",
      "order_time": "2024-01-15 09:00:00",
      "estimated_ready_time": "2024-01-15 09:20:00",
      "actual_ready_time": "2024-01-15 09:19:45"
    }
  ],
  "timestamp": "2024-01-15 10:30:45"
}
```

---

### Get Order Details
**Endpoint**: `GET /orders/view/{order_id}`

**Headers**:
```
Authorization: Bearer {token}
```

**Example**: `GET /orders/view/45`

**Response** (200 OK):
```json
{
  "success": true,
  "message": "Order retrieved",
  "data": {
    "order_id": 45,
    "student_id": 1,
    "total_price": 75.00,
    "status": "Ready",
    "order_time": "2024-01-15 10:30:00",
    "estimated_ready_time": "2024-01-15 10:45:00",
    "actual_ready_time": "2024-01-15 10:44:30",
    "payment_status": "Completed",
    "items": "2x Samosa, 1x Mango Shake"
  },
  "timestamp": "2024-01-15 10:30:45"
}
```

---

### Cancel Order
**Endpoint**: `POST /orders/cancel/{order_id}`

**Headers**:
```
Authorization: Bearer {token}
```

**Example**: `POST /orders/cancel/45`

**Response** (200 OK):
```json
{
  "success": true,
  "message": "Order cancelled successfully",
  "data": {},
  "timestamp": "2024-01-15 10:30:45"
}
```

---

## 👨‍💼 Admin Orders Management

### Get Pending Orders
**Endpoint**: `GET /admin/pending-orders`

**Headers**:
```
Authorization: Bearer {admin_token}
```

**Response** (200 OK):
```json
{
  "success": true,
  "message": "Pending orders retrieved",
  "data": [
    {
      "order_id": 46,
      "student_id": 2,
      "name": "Priya Singh",
      "roll_number": "CSE002",
      "total_price": 150.00,
      "order_time": "2024-01-15 10:50:00",
      "estimated_ready_time": "2024-01-15 11:05:00",
      "status": "Pending",
      "items": "1x Biryani (Chicken), 1x Mango Shake, 1x Gulab Jamun"
    }
  ],
  "timestamp": "2024-01-15 10:30:45"
}
```

---

### Accept Order
**Endpoint**: `POST /admin/accept-order/{order_id}`

**Headers**:
```
Authorization: Bearer {admin_token}
```

**Example**: `POST /admin/accept-order/46`

**Response** (200 OK):
```json
{
  "success": true,
  "message": "Order accepted and preparation started",
  "data": {},
  "timestamp": "2024-01-15 10:30:45"
}
```

---

### Mark Order as Ready
**Endpoint**: `POST /admin/ready-order/{order_id}`

**Headers**:
```
Authorization: Bearer {admin_token}
```

**Example**: `POST /admin/ready-order/46`

**Response** (200 OK):
```json
{
  "success": true,
  "message": "Order marked as ready",
  "data": {},
  "timestamp": "2024-01-15 10:30:45"
}
```

---

### Mark Order as Completed
**Endpoint**: `POST /admin/complete-order/{order_id}`

**Headers**:
```
Authorization: Bearer {admin_token}
```

**Example**: `POST /admin/complete-order/46`

**Response** (200 OK):
```json
{
  "success": true,
  "message": "Order marked as completed",
  "data": {},
  "timestamp": "2024-01-15 10:30:45"
}
```

---

## 🔔 Notifications

### Get Notifications
**Endpoint**: `GET /notifications/get`

**Headers**:
```
Authorization: Bearer {token}
```

**Response** (200 OK):
```json
{
  "success": true,
  "message": "Notifications retrieved",
  "data": [
    {
      "notification_id": 1,
      "order_id": 45,
      "message": "Your order #45 is ready for pickup!",
      "notification_type": "order_ready",
      "is_read": true,
      "created_at": "2024-01-15 10:44:30"
    },
    {
      "notification_id": 2,
      "order_id": 45,
      "message": "Your order #45 is now being prepared!",
      "notification_type": "order_preparing",
      "is_read": true,
      "created_at": "2024-01-15 10:32:00"
    }
  ],
  "timestamp": "2024-01-15 10:30:45"
}
```

---

### Get Unread Count
**Endpoint**: `GET /notifications/unread-count`

**Headers**:
```
Authorization: Bearer {token}
```

**Response** (200 OK):
```json
{
  "success": true,
  "message": "Unread count retrieved",
  "data": {
    "unread_count": 3
  },
  "timestamp": "2024-01-15 10:30:45"
}
```

---

### Mark Notification as Read
**Endpoint**: `POST /notifications/read/{notification_id}`

**Headers**:
```
Authorization: Bearer {token}
```

**Example**: `POST /notifications/read/1`

**Response** (200 OK):
```json
{
  "success": true,
  "message": "Notification marked as read",
  "data": {},
  "timestamp": "2024-01-15 10:30:45"
}
```

---

## ⭐ Feedback System

### Submit Feedback
**Endpoint**: `POST /feedback/submit`

**Headers**:
```
Authorization: Bearer {token}
Content-Type: application/json
```

**Request**:
```json
{
  "order_id": 45,
  "rating": 5,
  "comments": "Excellent food quality and quick service!"
}
```

**Response** (200 OK):
```json
{
  "success": true,
  "message": "Feedback submitted successfully",
  "data": {},
  "timestamp": "2024-01-15 10:30:45"
}
```

---

### Get All Feedback (Admin)
**Endpoint**: `GET /feedback/get`

**Headers**:
```
Authorization: Bearer {admin_token}
```

**Response** (200 OK):
```json
{
  "success": true,
  "message": "Feedback retrieved",
  "data": [
    {
      "feedback_id": 1,
      "student_id": 1,
      "name": "John Doe",
      "order_id": 45,
      "rating": 5,
      "comments": "Excellent food quality",
      "created_at": "2024-01-15 11:00:00"
    }
  ],
  "timestamp": "2024-01-15 10:30:45"
}
```

---

### Get Rating Statistics (Admin)
**Endpoint**: `GET /feedback/ratings`

**Headers**:
```
Authorization: Bearer {admin_token}
```

**Response** (200 OK):
```json
{
  "success": true,
  "message": "Rating statistics retrieved",
  "data": {
    "total_feedback": 15,
    "average_rating": 4.5,
    "five_star": 10,
    "four_star": 4,
    "three_star": 1,
    "two_star": 0,
    "one_star": 0
  },
  "timestamp": "2024-01-15 10:30:45"
}
```

---

## 📊 Admin Reports

### Today's Sales Report
**Endpoint**: `GET /admin/sales-report-today`

**Headers**:
```
Authorization: Bearer {admin_token}
```

**Response** (200 OK):
```json
{
  "success": true,
  "message": "Sales report retrieved",
  "data": {
    "total_orders": 25,
    "completed_orders": 20,
    "total_revenue": 3500.00,
    "average_order_value": 140.00,
    "most_ordered_item": "Biryani",
    "status_breakdown": {
      "Completed": 20,
      "Ready": 3,
      "Preparing": 2,
      "Pending": 0,
      "Cancelled": 1
    }
  },
  "timestamp": "2024-01-15 10:30:45"
}
```

---

### Custom Date Report
**Endpoint**: `GET /admin/sales-report-daily/{date}`

**Headers**:
```
Authorization: Bearer {admin_token}
```

**Example**: `GET /admin/sales-report-daily/2024-01-14`

**Response** (200 OK):
```json
{
  "success": true,
  "message": "Daily sales report retrieved",
  "data": {
    "order_date": "2024-01-14",
    "total_orders": 32,
    "completed_orders": 30,
    "total_revenue": 4200.50,
    "average_order_value": 131.27
  },
  "timestamp": "2024-01-15 10:30:45"
}
```

---

### Monthly Report
**Endpoint**: `GET /admin/sales-report-monthly/{month}`

**Headers**:
```
Authorization: Bearer {admin_token}
```

**Example**: `GET /admin/sales-report-monthly/2024-01`

**Response** (200 OK):
```json
{
  "success": true,
  "message": "Monthly sales report retrieved",
  "data": {
    "month": "2024-01",
    "total_orders": 450,
    "completed_orders": 420,
    "total_revenue": 58500.00,
    "average_order_value": 130.00
  },
  "timestamp": "2024-01-15 10:30:45"
}
```

---

## ⚠️ Error Responses

### Invalid Credentials
```json
{
  "success": false,
  "message": "Invalid credentials",
  "data": {},
  "timestamp": "2024-01-15 10:30:45"
}
```
**HTTP Status**: 401 Unauthorized

---

### Unauthorized Access
```json
{
  "success": false,
  "message": "Unauthorized",
  "data": {},
  "timestamp": "2024-01-15 10:30:45"
}
```
**HTTP Status**: 403 Forbidden

---

### Not Found
```json
{
  "success": false,
  "message": "Order not found",
  "data": {},
  "timestamp": "2024-01-15 10:30:45"
}
```
**HTTP Status**: 404 Not Found

---

### Server Error
```json
{
  "success": false,
  "message": "Server error: [error details]",
  "data": {},
  "timestamp": "2024-01-15 10:30:45"
}
```
**HTTP Status**: 500 Internal Server Error

---

## 🧪 cURL Examples

### Login and Get Token
```bash
curl -X POST http://localhost/smart-canteen-app/backend/api.php/students/login \
  -H "Content-Type: application/json" \
  -d '{"email":"student@college.com","password":"Test@123"}'
```

### Get Menu Items
```bash
curl http://localhost/smart-canteen-app/backend/api.php/menu/items
```

### Place Order (requires token)
```bash
curl -X POST http://localhost/smart-canteen-app/backend/api.php/orders/place \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{
    "items": [
      {"item_id": 1, "quantity": 2},
      {"item_id": 19, "quantity": 1}
    ]
  }'
```

---

**End of API Reference**
