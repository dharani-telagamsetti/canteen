# Smart Canteen - Complete Deployment Guide

## 🚀 Quick Local Setup (Windows)

1. **Install XAMPP**:
   - Download from: https://www.apachefriends.org/
   - Install with default settings

2. **Run Setup Script**:
   ```bash
   # Double-click setup.bat or run:
   setup.bat
   ```

3. **Access Your App**:
   - Student: http://localhost/smart-canteen-app/frontend/student/
   - Admin: http://localhost/smart-canteen-app/frontend/admin/

## 🐳 Docker Setup (Cross-Platform)

```bash
# Build and run
docker build -t smart-canteen .
docker run -p 8080:80 -e DB_HOST=host.docker.internal smart-canteen

# Access at: http://localhost:8080
```

## ☁️ Production Deployment

### Option 1: Render (Recommended)

1. **Go to Render**: https://render.com
2. **Connect GitHub**: `dharani-telagamsetti/canteen`
3. **Create Web Service**:
   - Environment: Docker
   - Branch: main
   - Plan: Free

4. **Environment Variables**:
   ```
   DB_HOST=your-mysql-host
   DB_USER=your-mysql-username
   DB_PASS=your-mysql-password
   DB_NAME=smart_canteen
   JWT_SECRET=your-secure-random-secret
   APP_URL=https://your-app.onrender.com
   ```

### Option 2: Railway + Render

1. **Database on Railway**:
   - Go to: https://railway.app
   - Create MySQL database
   - Copy connection details

2. **Deploy App on Render**:
   - Use Railway MySQL credentials
   - Follow steps above

### Option 3: VPS/Cloud Server

```bash
# Install Apache, PHP, MySQL
sudo apt update
sudo apt install apache2 php mysql-server php-mysql

# Clone and setup
git clone https://github.com/dharani-telagamsetti/canteen.git
cd canteen
mysql -u root -p < database/schema.sql
mysql -u root -p < database/sample_data.sql

# Configure Apache
sudo cp -r . /var/www/html/smart-canteen
sudo chown -R www-data:www-data /var/www/html/smart-canteen
```

## 🔐 Environment Variables

| Variable | Description | Example |
|----------|-------------|---------|
| DB_HOST | MySQL host | mysql.railway.app |
| DB_USER | MySQL username | root |
| DB_PASS | MySQL password | your-password |
| DB_NAME | Database name | smart_canteen |
| JWT_SECRET | JWT signing key | random-secure-string |
| APP_URL | App base URL | https://your-app.com |

## 🧪 Testing

### Test Credentials
- **Admin**: admin@canteen.com / Admin@123
- **Student**: rajesh.kumar@college.com / Test@123

### API Endpoints
- Student Login: `POST /backend/api.php/students/login`
- Menu Items: `GET /backend/api.php/menu/items`
- Place Order: `POST /backend/api.php/orders/place`
- Admin Dashboard: `GET /backend/api.php/admin/pending-orders`

## 📁 Project Structure

```
smart-canteen-app/
├── backend/           # PHP API
│   ├── api.php       # Main API router
│   ├── config.php    # Database & app config
│   └── *Controller.php # Business logic
├── frontend/         # HTML/CSS/JS
│   ├── student/      # Student interface
│   └── admin/        # Admin dashboard
├── database/         # SQL files
│   ├── schema.sql    # Database structure
│   ├── sample_data.sql # Test data
│   └── setup.sql     # Deployment setup
├── Dockerfile        # Docker config
├── render.yaml       # Render deployment
└── setup.bat         # Windows setup
```

## 🔧 Troubleshooting

### Database Connection Issues
```sql
-- Check MySQL connection
SHOW DATABASES;
USE smart_canteen;
SHOW TABLES;
SELECT * FROM students LIMIT 1;
```

### PHP Errors
```bash
# Enable error reporting
php -l backend/api.php
tail -f /var/log/apache2/error.log
```

### CORS Issues
- Check `backend/config.php` CORS headers
- Ensure API calls use correct URLs

## 📞 Support

If you encounter issues:
1. Check the browser console for JavaScript errors
2. Verify database connection
3. Check PHP error logs
4. Ensure all environment variables are set

Your Smart Canteen app is now ready for deployment! 🎉