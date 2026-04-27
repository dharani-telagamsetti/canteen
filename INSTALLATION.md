# Smart Canteen App - Setup & Deployment Guide

## ⚡ Quick Start (5 Minutes)

### 1. Database Setup

```sql
-- Login to MySQL
mysql -u root -p

-- Create database
CREATE DATABASE smart_canteen;
USE smart_canteen;

-- Execute the schema file
SOURCE /path/to/database/schema.sql;

-- Create test admin
INSERT INTO canteen_admins (name, email, phone, password) 
VALUES ('Admin User', 'admin@example.com', '9999999999', '$2y$10$abcdefg...');
-- Password: Admin@123 (use bcrypt hash)

-- Create test student
INSERT INTO students (name, email, phone, password, roll_number, department, semester) 
VALUES ('Test Student', 'student@example.com', '9999999998', '$2y$10$xyz...', 'CSE001', 'CSE', 2);
-- Password: Test@123
```

### 2. File Deployment

```bash
# Copy backend files
cp -r backend/* /var/www/html/smart-canteen-app/backend/

# Copy student frontend
cp -r frontend/student/* /var/www/html/smart-canteen-app/student/

# Copy admin frontend
cp -r frontend/admin/* /var/www/html/smart-canteen-app/admin/

# Set permissions
chmod 755 /var/www/html/smart-canteen-app/
chmod 644 /var/www/html/smart-canteen-app/backend/*.php
```

### 3. Configure

Edit `backend/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'your_password');
define('DB_NAME', 'smart_canteen');
define('JWT_SECRET', 'your-unique-secret-key-here');
define('APP_URL', 'http://localhost/smart-canteen-app');
```

### 4. Test

- Student: `http://localhost/smart-canteen-app/student/`
- Admin: `http://localhost/smart-canteen-app/admin/`

---

## 🔑 Default Test Credentials

### Student
- Email: `student@example.com`
- Password: `Test@123`

### Admin
- Email: `admin@example.com`
- Password: `Admin@123`

---

## 📋 API Documentation

### Base URL
```
http://localhost/smart-canteen-app/backend/api.php
```

### Authentication Header
```
Authorization: Bearer {JWT_TOKEN}
```

### Sample API Calls

#### Student Login
```bash
curl -X POST http://localhost/smart-canteen-app/backend/api.php/students/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "student@example.com",
    "password": "Test@123"
  }'
```

#### Get Menu Items
```bash
curl http://localhost/smart-canteen-app/backend/api.php/menu/items
```

#### Place Order
```bash
curl -X POST http://localhost/smart-canteen-app/backend/api.php/orders/place \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer {token}" \
  -d '{
    "items": [
      {"item_id": 1, "quantity": 2},
      {"item_id": 3, "quantity": 1}
    ]
  }'
```

---

## 🎯 Usage Scenarios

### Scenario 1: Student Placing an Order

1. **Register/Login**
   - Fill registration form with details
   - Set password and roll number
   - Login with credentials

2. **Browse Menu**
   - See all available food items
   - Filter by category
   - Search for specific items

3. **Add to Cart**
   - Select quantity
   - Click "Add to Cart"
   - Cart updates in sidebar

4. **Checkout**
   - Review cart items and prices
   - Click "Place Order"
   - Get order confirmation

5. **Track Order**
   - Go to "My Orders" section
   - See order status in real-time
   - Get notifications when ready

6. **Pickup**
   - Show order ID at counter
   - Staff marks as completed

### Scenario 2: Admin Processing Orders

1. **Login**
   - Enter admin credentials
   - Access dashboard

2. **View Orders**
   - See all pending orders
   - Filter by status

3. **Accept Order**
   - Click "Start Preparing"
   - Order moves to "Preparing"
   - Student gets notification

4. **Mark Ready**
   - When food is prepared
   - Click "Mark Ready"
   - Notification sent immediately

5. **Complete Order**
   - When student picks up
   - Click "Mark Completed"
   - Final order status update

6. **View Reports**
   - Check today's sales
   - Generate reports for any date
   - Export analytics

---

## 🔧 Configuration Options

### Notification Settings
```php
// In config.php
define('NOTIFICATION_ENABLED', true);      // Enable notifications
define('SMS_ENABLED', false);                // SMS via Twilio
define('SOUND_ENABLED', true);               // Notification sound
define('VIBRATION_ENABLED', true);           // Phone vibration
```

### JWT Configuration
```php
define('JWT_EXPIRATION', 86400);  // 24 hours
define('JWT_ALGORITHM', 'HS256');
```

### Database Backup
```bash
# Backup database
mysqldump -u root -p smart_canteen > backup.sql

# Restore database
mysql -u root -p smart_canteen < backup.sql
```

---

## 🚀 Performance Tips

1. **Database Optimization**
   - Use indexes on frequently searched columns
   - Regular VACUUM and ANALYZE operations
   - Monitor slow queries

2. **Caching**
   - Implement Redis for session caching
   - Cache menu items (30-minute TTL)

3. **API Optimization**
   - Implement pagination for orders
   - Use pagination for feedback list
   - Compress API responses

4. **Frontend Optimization**
   - Minify CSS and JavaScript
   - Use lazy loading for images
   - Enable browser caching

---

## 📊 Database Maintenance

### Regular Tasks
```sql
-- Check database size
SELECT table_name, ROUND(((data_length + index_length) / 1024 / 1024), 2) AS size_mb
FROM information_schema.TABLES 
WHERE table_schema = 'smart_canteen';

-- Optimize tables
OPTIMIZE TABLE orders, order_items, students, notifications;

-- Check table integrity
CHECK TABLE orders, order_items, students;

-- View active connections
SHOW PROCESSLIST;
```

---

## 🔐 Security Checklist

- [ ] Change default JWT secret
- [ ] Update database credentials
- [ ] Use HTTPS in production
- [ ] Set up firewall rules
- [ ] Enable database backups
- [ ] Set up log monitoring
- [ ] Implement rate limiting
- [ ] Regular security audits
- [ ] Update dependencies
- [ ] Use environment variables

---

## 🐳 Docker Deployment (Optional)

```dockerfile
# Dockerfile
FROM php:8.0-apache
RUN docker-php-ext-install mysqli
COPY backend /var/www/html/api
COPY frontend/student /var/www/html/student
COPY frontend/admin /var/www/html/admin
EXPOSE 80
```

```bash
# Build and run
docker build -t smart-canteen .
docker run -p 80:80 -e DB_HOST=mysql smart-canteen
```

---

## 📱 Mobile Responsiveness

The application is fully responsive:
- **Mobile**: Optimized for 320px - 480px
- **Tablet**: 768px - 1024px
- **Desktop**: 1024px+

Test on different devices using Chrome DevTools.

---

## 🆘 Troubleshooting

### PHP Extensions Missing
```bash
sudo apt-get install php-mysql php-curl php-json
sudo systemctl restart apache2
```

### Port Already in Use
```bash
# Find process using port
lsof -i :80

# Kill process
kill -9 <PID>
```

### Database Connection Issues
```bash
# Test MySQL connection
mysql -h localhost -u root -p -e "SELECT 1"

# Check MySQL service
sudo systemctl status mysql
```

### API Not Responding
- Check Apache error logs: `/var/log/apache2/error.log`
- Verify API_URL in JavaScript
- Check CORS headers
- Test endpoint with curl

---

## 📦 Production Deployment

### Pre-deployment Checklist
- [ ] Database backed up
- [ ] Environment variables configured
- [ ] HTTPS certificate installed
- [ ] Error logging enabled
- [ ] Performance optimized
- [ ] Security headers configured

### nginx Configuration Example
```nginx
server {
    listen 443 ssl http2;
    server_name canteen.example.com;
    
    ssl_certificate /etc/ssl/cert.pem;
    ssl_certificate_key /etc/ssl/key.pem;
    
    root /var/www/smart-canteen-app;
    
    location ~ \.php$ {
        fastcgi_pass unix:/run/php-fpm.sock;
        fastcgi_index index.php;
        include fastcgi_params;
    }
    
    location ~ /api.php$ {
        try_files $uri =404;
        fastcgi_pass unix:/run/php-fpm.sock;
        include fastcgi_params;
    }
}
```

---

**Setup Complete! Enjoy your Smart Canteen Application! 🎉**
