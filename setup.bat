@echo off
echo ========================================
echo  Smart Canteen - Local Setup Script
echo ========================================
echo.

echo Step 1: Checking if XAMPP is installed...
if not exist "C:\xampp\mysql\bin\mysql.exe" (
    echo ERROR: XAMPP not found at C:\xampp
    echo Please install XAMPP from https://www.apachefriends.org/
    echo Then run this script again.
    pause
    exit /b 1
)

echo Step 2: Starting MySQL service...
net start mysql

echo Step 3: Creating database...
"C:\xampp\mysql\bin\mysql.exe" -u root -e "CREATE DATABASE IF NOT EXISTS smart_canteen;"

echo Step 4: Importing schema...
"C:\xampp\mysql\bin\mysql.exe" -u root smart_canteen < database\schema.sql

echo Step 5: Importing sample data...
"C:\xampp\mysql\bin\mysql.exe" -u root smart_canteen < database\sample_data.sql

echo Step 6: Starting Apache...
net start apache2.4

echo.
echo ========================================
echo  Setup Complete!
echo ========================================
echo.
echo Your app is ready at:
echo Student: http://localhost/smart-canteen-app/frontend/student/
echo Admin:   http://localhost/smart-canteen-app/frontend/admin/
echo.
echo Test Credentials:
echo Admin: admin@canteen.com / Admin@123
echo Student: rajesh.kumar@college.com / Test@123
echo.
echo Press any key to open the student interface...
pause >nul
start http://localhost/smart-canteen-app/frontend/student/