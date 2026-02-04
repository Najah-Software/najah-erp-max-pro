@echo off
echo ========================================
echo  Najah ERP Max Pro - Quick Start
echo ========================================
echo.

echo [1/6] Checking .env file...
if not exist .env (
    echo Creating .env from .env.example...
    copy .env.example .env
    echo .env file created!
) else (
    echo .env file already exists.
)
echo.

echo [2/6] Generating application key...
php artisan key:generate
echo.

echo [3/6] Running database migrations...
echo Please make sure your database is configured in .env file!
echo Press any key to continue with migrations...
pause >nul
php artisan migrate
echo.

echo [4/6] Seeding demo data...
echo This will create sample data for testing.
echo Press any key to continue...
pause >nul
php artisan db:seed --class=DemoDataSeeder
echo.

echo [5/6] Building frontend assets...
call npm run build
echo.

echo [6/6] Starting development server...
echo.
echo ========================================
echo  Server will start on http://localhost:8000
echo  Demo Login: admin@najah.com / password
echo ========================================
echo.
php artisan serve

