@echo off
echo ========================================
echo  Smart Canteen - Local PHP Server
echo ========================================
echo.

cd /d "%~dp0"

echo Starting PHP built-in server...
echo Access your app at: http://localhost:8000
echo.
echo Press Ctrl+C to stop the server
echo.

php -S localhost:8000 -t .

pause