# 🚀 Najah ERP Max Pro - Quick Start Guide

## ✅ Setup Complete!

Your ERPMax clone project is ready at: **E:\najah-erp-max-pro**

---

## 📝 Next Steps

### 1. Configure Database

Edit `.env` file and set MySQL credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=najah_erp_max
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 2. Create Database

```sql
CREATE DATABASE najah_erp_max CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 3. Run Migrations

```bash
php artisan migrate
```

### 4. Create First User

```bash
php artisan tinker
```

Then in tinker:
```php
$user = \App\Models\User::create([
    'name' => 'Admin',
    'email' => 'admin@najah.com',
    'password' => bcrypt('password'),
]);
```

Or register via: `http://localhost:8000/register`

### 5. Start Development Server

```bash
php artisan serve
```

Access: `http://localhost:8000`

---

## 🎯 What's Installed

✅ Laravel 12  
✅ Laravel Breeze (Authentication)  
✅ Blade Templates  
✅ Dark Mode Support  
✅ Basic Project Structure  

---

## 📋 Development Roadmap

See `PROJECT_SETUP.md` for complete development plan.

**Current Status:** Foundation setup complete ✅

---

## 🛠️ Development Commands

```bash
# Run migrations
php artisan migrate

# Create migration
php artisan make:migration create_table_name

# Create model
php artisan make:model ModelName

# Create controller
php artisan make:controller ControllerName

# Build assets
npm run build
npm run dev  # For development with hot reload
```

---

**Ready to build ERPMax! 🚀**

