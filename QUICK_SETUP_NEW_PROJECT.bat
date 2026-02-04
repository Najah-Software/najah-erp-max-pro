@echo off
echo ========================================
echo  Setting Up New Project
echo ========================================
echo.
echo This script will help you set up a NEW project.
echo Make sure you're in the NEW project folder!
echo.
pause

echo.
echo [Step 1] Checking .env file...
if not exist .env (
    echo Creating .env from .env.example...
    copy .env.example .env
    echo .env file created!
    echo.
    echo IMPORTANT: Please edit .env file and set:
    echo   - DB_DATABASE=your_new_database_name
    echo   - DB_USERNAME=root
    echo   - DB_PASSWORD=your_password
    echo.
    echo Press any key after editing .env...
    pause >nul
) else (
    echo .env file already exists.
    echo Please make sure database name is DIFFERENT from other projects!
    pause
)
echo.

echo [Step 2] Generating application key...
php artisan key:generate
echo.

echo [Step 3] Installing PHP dependencies...
echo This may take a few minutes...
composer install
echo.

echo [Step 4] Installing Node dependencies...
echo This may take a few minutes...
call npm install
echo.

echo [Step 5] IMPORTANT: Create database in MySQL!
echo.
echo Please:
echo 1. Open phpMyAdmin: http://localhost/phpmyadmin
echo 2. Create database with name from .env file
echo 3. Collation: utf8mb4_unicode_ci
echo.
echo Press any key after creating database...
pause >nul
echo.

echo [Step 6] Running database migrations...
php artisan migrate
echo.

echo [Step 7] Seeding demo data (optional)...
set /p seed="Do you want to seed demo data? (y/n): "
if /i "%seed%"=="y" (
    php artisan db:seed --class=DemoDataSeeder
)
echo.

echo [Step 8] Building frontend assets...
call npm run build
echo.

echo ========================================
echo  Setup Complete!
echo ========================================
echo.
echo To start the server, run:
echo   php artisan serve
echo.
echo Or use START_SERVER.bat
echo.
pause

