@echo off
echo ========================================
echo  Smart Canteen - Complete Deployment
echo ========================================
echo.

echo Checking PHP installation...
php --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: PHP not found!
    echo Please install XAMPP from: https://www.apachefriends.org/
    echo Or use Docker: docker run -p 8000:8000 -v %cd%:/app php:8.0-cli php -S 0.0.0.0:8000 -t /app
    pause
    exit /b 1
)

echo PHP found! Version:
php --version | findstr "PHP"
echo.

echo ========================================
echo  Database Setup Instructions
echo ========================================
echo.
echo Since MySQL is not available locally, you have these options:
echo.
echo 1. PRODUCTION DEPLOYMENT (Recommended):
echo    - Use Railway.app for free MySQL database
echo    - Deploy app on Render.com
echo    - Follow DEPLOYMENT.md for detailed steps
echo.
echo 2. LOCAL WITH EXTERNAL DATABASE:
echo    - Create MySQL database on Railway/PlanetScale
echo    - Update backend/config.php with connection details
echo    - Run: php -S localhost:8000
echo.
echo 3. DOCKER DEPLOYMENT:
echo    - Install Docker Desktop
echo    - Run: docker-compose up (if available)
echo    - Or: docker run -p 8000:8000 -v %cd%:/app php:8.0-apache
echo.

echo ========================================
echo  Quick Test Mode (No Database)
echo ========================================
echo.
echo Starting PHP server for frontend testing...
echo Access at: http://localhost:8000
echo.
echo Note: API calls will fail without database
echo Use this to test UI only
echo.

cd /d "%~dp0"
start /b php -S localhost:8000 > server.log 2>&1

echo Server started! Check server.log for details
echo.
echo Opening browser...
timeout /t 2 >nul
start http://localhost:8000/frontend/student/

echo.
echo Press any key to stop server and exit...
pause >nul

echo Stopping server...
taskkill /f /im php.exe >nul 2>&1
echo Server stopped.
pause