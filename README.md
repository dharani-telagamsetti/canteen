# Smart Canteen Pre-Order & Food Ready Notification App

## 📱 Complete Project Documentation

### Project Overview
A full-stack web application that allows college students to pre-order food from the canteen and receive real-time notifications when their food is ready. The system eliminates wait times and improves food management for canteen staff.

---

## 🏗️ Project Structure

```
smart-canteen-app/
├── backend/
│   ├── config.php                 # Database & app configuration
│   ├── api.php                    # Main API router
│   ├── StudentController.php      # Student authentication & profile
│   ├── OrderController.php        # Order management
│   ├── MenuController.php         # Menu management
│   ├── AdminController.php        # Admin orders & reports
│   ├── NotificationController.php # Notifications
│   └── FeedbackController.php     # Feedback system
├── frontend/
│   ├── student/
│   │   ├── index.html             # Student app interface
│   │   ├── student-styles.css     # Student app styles
│   │   └── student-app.js         # Student app logic
│   └── admin/
│       ├── index.html             # Admin dashboard
│       ├── admin-styles.css       # Admin dashboard styles
│       └── admin-app.js           # Admin dashboard logic
├── database/
│   └── schema.sql                 # Database schema & tables
└── README.md                       # This file
```

---

## 💾 Database Schema

### Tables Structure

1. **students** - Student accounts and profiles
2. **canteen_admins** - Admin accounts
3. **menu_items** - Food items in the menu
4. **orders** - Student food orders
5. **order_items** - Items in each order
6. **notifications** - Order status notifications
7. **feedback** - Student reviews and ratings
8. **pre_orders** - Scheduled future orders
9. **pre_order_items** - Items in pre-orders
10. **daily_sales** - Daily sales reports

---

## 🚀 Installation & Setup

### Prerequisites
- PHP 7.4+ (with MySQLi extension)
- MySQL/MariaDB Server
- Web Server (Apache/Nginx)
- Modern web browser
- Internet connection

### Step 1: Set Up Database

```bash
# Connect to MySQL
mysql -u root -p

# Create database
CREATE DATABASE smart_canteen;
USE smart_canteen;

# Import schema
SOURCE /path/to/database/schema.sql;
```

### Step 2: Configure Backend

1. Edit `backend/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'your_password');
define('DB_NAME', 'smart_canteen');
define('JWT_SECRET', 'your-secret-key-change-this');
```

2. Set appropriate permissions:
```bash
chmod 755 backend/
chmod 755 backend/uploads/  # if exists
```

### Step 3: Deploy Frontend

1. Place student frontend in web directory:
   - `frontend/student/` → `public/student/`

2. Place admin frontend:
   - `frontend/admin/` → `public/admin/`

3. Update API_URL in JavaScript files if needed

### Step 4: Start Services

```bash
# Start Apache/Nginx (depends on your setup)
sudo service apache2 start

# Or use PHP built-in server (development only)
cd backend
php -S localhost:8000
```

---

## 👤 Student Module

### Features
- User registration with roll number and email
- Secure login with JWT authentication
- Browse canteen menu with search functionality
- Add items to cart with quantity control
- Place orders with estimated preparation time
- Track order status in real-time
- Receive notifications when food is ready
- View order history
- Submit feedback and ratings
- Update profile information

### API Endpoints

#### Authentication
- `POST /api/students/register` - Register new student
- `POST /api/students/login` - Student login

#### Profile
- `GET /api/students/profile` - Get student profile
- `PUT /api/students/profile` - Update profile

#### Orders
- `POST /api/orders/place` - Place new order
- `GET /api/orders/my-orders` - Get student's orders
- `GET /api/orders/view/{order_id}` - Get order details
- `POST /api/orders/cancel/{order_id}` - Cancel order

#### Menu
- `GET /api/menu/items` - Get all menu items
- `GET /api/menu/categories` - Get menu categories
- `GET /api/menu/category/{category}` - Get items by category

#### Notifications
- `GET /api/notifications/get` - Get notifications
- `GET /api/notifications/unread-count` - Count unread
- `POST /api/notifications/read/{notification_id}` - Mark as read
- `POST /api/notifications/read-all` - Mark all as read

#### Feedback
- `POST /api/feedback/submit` - Submit feedback

---

## 👨‍💼 Admin Module

### Features
- Secure admin login
- View all pending and preparing orders
- Accept orders to start preparation
- Mark orders as ready for pickup
- Mark orders as completed
- Manage menu items (add/edit/delete)
- View real-time order status dashboard
- Generate daily, custom date, and monthly sales reports
- View customer feedback and ratings
- Order statistics and analytics

### Admin API Endpoints

#### Admin Auth
- `POST /api/admin/login` - Admin login

#### Order Management
- `GET /api/admin/pending-orders` - Get pending/preparing orders
- `POST /api/admin/accept-order/{order_id}` - Accept order
- `POST /api/admin/ready-order/{order_id}` - Mark as ready
- `POST /api/admin/complete-order/{order_id}` - Mark as completed

#### Menu Management
- `POST /api/menu/add` - Add menu item
- `PUT /api/menu/update/{item_id}` - Update menu item

#### Reports
- `GET /api/admin/sales-report-today` - Today's report
- `GET /api/admin/sales-report-daily/{date}` - Custom date report
- `GET /api/admin/sales-report-monthly/{month}` - Monthly report

#### Feedback
- `GET /api/feedback/get` - Get all feedback
- `GET /api/feedback/ratings` - Get rating statistics

---

## 🔔 Notification System

### Notification Types
1. **order_placed** - Order successfully placed
2. **order_preparing** - Order is being prepared
3. **order_ready** - Order ready for pickup
4. **order_cancelled** - Order was cancelled

### Implementation Details
- Notifications stored in database
- Polling system (auto-refresh every 30 seconds)
- Bell icon with unread count badge
- Sound and vibration support (can be enabled)
- In-app notification modal

### Real-time Notifications (Future Enhancement)
- WebSocket integration for instant updates
- Push notifications via Firebase Cloud Messaging
- SMS alerts (via Twilio API)

---

## 💳 Order System

### Order States
```
Pending → Accepting... → Preparing → Ready → Completed
                      ↘ Cancelled
```

### Order Process
1. Student adds items to cart
2. Student reviews order and total price
3. Order is placed with 'Pending' status
4. Admin receives notification
5. Admin accepts order → status changes to 'Preparing'
6. Student receives notification
7. Food is prepared
8. Admin marks as 'Ready'
9. Student receives final notification
10. Student picks up with Order ID
11. Admin marks as 'Completed'

### Order Cancellation
- Can only cancel 'Pending' or 'Preparing' orders
- Refund notification sent to student

---

## 📊 Reports & Analytics

### Daily Sales Report
- Total orders placed
- Completed orders count
- Total revenue
- Average order value
- Most ordered item
- Status breakdown

### Custom Date Report
- Generate report for any specific date
- Detailed order analytics

### Monthly Report
- Month-wise sales comparison
- Trend analysis
- Revenue tracking

---

## 🔐 Security Features

1. **Authentication**
   - JWT token-based authentication
   - Password hashing with bcrypt
   - Token expiration (24 hours)

2. **Authorization**
   - Role-based access control (Student/Admin)
   - Request validation
   - Token verification

3. **Data Protection**
   - Prepared statements (SQL injection prevention)
   - Input validation and sanitization
   - CORS configuration
   - Secure password storage

---

## 🛠️ Technology Stack

### Backend
- **Language**: PHP 7.4+
- **Database**: MySQL/MariaDB
- **Authentication**: JWT (JSON Web Tokens)
- **Server**: Apache/Nginx

### Frontend
- **HTML5**: Semantic markup
- **CSS3**: Responsive design, Flexbox, Grid
- **JavaScript (ES6+)**:
  - Fetch API for API calls
  - LocalStorage for persistence
  - DOM manipulation
  - Event handling

### Development
- Version Control: Git
- Documentation: Markdown
- API Testing: Postman/cURL

---

## 📱 Responsive Design

The application is fully responsive and works on:
- 📱 Mobile devices (320px+)
- 📱 Tablets (768px+)
- 💻 Desktops (1024px+)
- 🖥️ Large screens (1440px+)

---

## 🚀 Advanced Features Implemented

### ✅ Core Features
- [x] User registration & authentication
- [x] Menu browsing & searching
- [x] Cart management
- [x] Order placement
- [x] Real-time order tracking
- [x] Push notifications
- [x] Order history
- [x] Feedback system

### ✅ Advanced Features
- [x] Pre-order scheduling (database support)
- [x] Estimated food preparation time
- [x] Multiple order status tracking
- [x] Daily sales reports
- [x] Monthly sales analysis
- [x] Customer feedback & ratings
- [x] Order cancellation
- [x] Cart manipulation

### 🔄 Features for Future Enhancement
- [ ] Online payment integration (Razorpay/PayPal)
- [ ] Email notifications
- [ ] SMS alerts (Twilio)
- [ ] WhatsApp notifications
- [ ] Mobile app (React Native/Flutter)
- [ ] QR code generation for orders
- [ ] Admin mobile app
- [ ] Analytics dashboard
- [ ] Inventory management
- [ ] Recipe management
- [ ] Vendor management
- [ ] Weather-based recommendations

---

## 🧪 Testing Guide

### Testing Student Features

1. **Registration & Login**
```
Email: student@example.com
Password: Test@123
Roll: CSE001
```

2. **Placing an Order**
   - Login to student portal
   - Browse menu
   - Add items to cart
   - Place order
   - Check notifications

3. **Tracking Order**
   - Go to "My Orders"
   - View order status
   - Check notifications

### Testing Admin Features

1. **Admin Login**
```
Email: admin@example.com
Password: Admin@123
```

2. **Processing Orders**
   - View pending orders
   - Accept order
   - Mark as preparing
   - Mark as ready
   - Mark as completed

3. **Viewing Reports**
   - Check today's sales
   - Generate custom date report
   - View monthly analytics

---

## 🐛 Common Issues & Solutions

### Issue: Database Connection Failed
**Solution**: 
- Check MySQL server is running
- Verify credentials in config.php
- Ensure database exists

### Issue: CORS Errors
**Solution**:
- Check CORS headers in config.php
- Verify API_URL matches server URL
- Clear browser cache

### Issue: Notifications Not Appearing
**Solution**:
- Check browser notifications permission
- Verify polling is working (check console)
- Ensure authToken is valid

### Issue: Order Not Placed
**Solution**:
- Verify all fields are filled
- Check cart has items
- Check network connection
- Verify API endpoints are accessible

---

## 📞 Support & Troubleshooting

### Debug Mode
Enable detailed error logging in `config.php`:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

### API Testing
Use Postman or cURL to test endpoints:
```bash
# Get menu items
curl http://localhost/smart-canteen-app/backend/api.php/menu/items

# Login (with token in header)
curl -X POST http://localhost/smart-canteen-app/backend/api.php/students/login \
  -H "Content-Type: application/json" \
  -d '{"email":"student@example.com","password":"password"}'
```

### Browser Console
- Check JavaScript errors in browser console
- Verify API responses
- Monitor network activity

---

## 📝 API Response Format

All API responses follow this format:
```json
{
  "success": true/false,
  "message": "Response message",
  "data": {},
  "timestamp": "2024-01-15 14:30:45"
}
```

---

## 🔄 Workflow Diagrams

### Student Order Workflow
```
Login → Browse Menu → Add to Cart → Place Order → 
Get Notification → Track Status → Pickup Order → Feedback
```

### Admin Order Management
```
View Orders → Accept Order → Mark Preparing → 
Mark Ready → Send Notification → Mark Completed → 
Generate Report
```

---

## 📚 Additional Resources

- [JWT Documentation](https://tools.ietf.org/html/rfc7519)
- [MySQL Documentation](https://dev.mysql.com/doc/)
- [PHP Official Guide](https://www.php.net/docs)
- [REST API Best Practices](https://restfulapi.net/)

---

## 📄 License

This project is open source and available under the MIT License.

---

## 👥 Team & Credits

**Developer**: Smart Canteen Development Team
**Version**: 1.0.0
**Last Updated**: January 2024

---

## 📮 Contact & Support

For issues, feature requests, or support:
- Create an issue in the repository
- Contact: support@smartcanteen.com
- Documentation: https://smartcanteen.com/docs

---

**Happy Coding! 🎉**
