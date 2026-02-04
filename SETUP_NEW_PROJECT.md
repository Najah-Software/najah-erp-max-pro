# 📋 Setting Up a New Project - Step by Step

## 🎯 For "najah-pro-max" or Any New Project

---

## ✅ Step 1: Navigate to the New Project Folder

```bash
# Open terminal/command prompt
# Navigate to your new project folder
cd E:\najah-pro-max
# (or wherever your new project is located)
```

**OR** if the project doesn't exist yet:
- Create a new folder: `E:\najah-pro-max`
- Extract/copy project files there

---

## ✅ Step 2: Create/Check .env File

```bash
# Check if .env exists
dir .env

# If .env doesn't exist, create it from example
copy .env.example .env
```

**Important:** Each project needs its **own .env file**!

---

## ✅ Step 3: Configure Database in .env

Open `.env` file in a text editor and set:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=najah_pro_max
DB_USERNAME=root
DB_PASSWORD=your_password
```

**Important Points:**
- ✅ Use a **DIFFERENT database name** (e.g., `najah_pro_max` instead of `najah_erp_max`)
- ✅ Same MySQL username/password is fine
- ✅ This prevents conflicts with other projects

---

## ✅ Step 4: Create New Database in MySQL

**Option A - Using phpMyAdmin:**
1. Open: `http://localhost/phpmyadmin`
2. Click "New" (create database)
3. Database name: `najah_pro_max` (or your chosen name)
4. Collation: `utf8mb4_unicode_ci`
5. Click "Create"

**Option B - Using MySQL Command Line:**
```sql
CREATE DATABASE najah_pro_max CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

**Important:** 
- ✅ Use a **DIFFERENT database name** than your other project
- ✅ Example: If first project uses `najah_erp_max`, use `najah_pro_max` for second

---

## ✅ Step 5: Install PHP Dependencies

```bash
# Make sure you're in the new project folder
cd E:\najah-pro-max

# Install Laravel packages
composer install
```

This downloads all required PHP packages.

---

## ✅ Step 6: Install Node Dependencies

```bash
# Install frontend packages
npm install
```

This downloads all required JavaScript/CSS packages.

---

## ✅ Step 7: Generate Application Key

```bash
php artisan key:generate
```

This creates a unique encryption key for this project.

---

## ✅ Step 8: Run Database Migrations

```bash
php artisan migrate
```

This creates all database tables in your **new database**.

---

## ✅ Step 9: Seed Demo Data (Optional)

```bash
# If the project has a seeder
php artisan db:seed --class=DemoDataSeeder
```

This adds sample data for testing.

---

## ✅ Step 10: Build Frontend Assets

```bash
# Build CSS and JavaScript
npm run build
```

This compiles all frontend assets.

---

## ✅ Step 11: Start the Server

```bash
# Start on default port 8000
php artisan serve

# OR start on different port (if other project is running)
php artisan serve --port=8001
```

**Access:** `http://localhost:8000` (or `http://localhost:8001`)

---

## 📊 Summary Checklist

For **EACH new project**, you need:

- [ ] **Step 1:** Navigate to project folder
- [ ] **Step 2:** Create `.env` file (copy from `.env.example`)
- [ ] **Step 3:** Configure database in `.env` (use different database name)
- [ ] **Step 4:** Create new database in MySQL (different name)
- [ ] **Step 5:** Run `composer install`
- [ ] **Step 6:** Run `npm install`
- [ ] **Step 7:** Run `php artisan key:generate`
- [ ] **Step 8:** Run `php artisan migrate`
- [ ] **Step 9:** (Optional) Run `php artisan db:seed`
- [ ] **Step 10:** Run `npm run build`
- [ ] **Step 11:** Run `php artisan serve`

---

## 🔑 Key Points to Remember

### ✅ YES - You Need:

1. **New Database** ✅
   - Different name (e.g., `najah_pro_max`)
   - Prevents data conflicts

2. **New .env File** ✅
   - Each project has its own
   - Contains project-specific settings

3. **Separate Setup** ✅
   - Run `composer install` for each project
   - Run `npm install` for each project
   - Run migrations for each project

### ❌ NO - You DON'T Need:

1. **New MySQL Installation** ❌
   - Same MySQL server
   - Just different database name

2. **New PHP/Composer** ❌
   - Same PHP installation
   - Same Composer

3. **New Node.js** ❌
   - Same Node.js installation
   - Same npm

---

## 🎯 Quick Answer

**Question:** Do I need a new database?
**Answer:** ✅ **YES** - Use a different database name (e.g., `najah_pro_max`)

**Question:** Do I need a new .env?
**Answer:** ✅ **YES** - Each project needs its own .env file

**Question:** Do I need to install everything again?
**Answer:** ✅ **YES** - Run `composer install` and `npm install` in the new project folder

---

## 💡 Example: Running Two Projects

**Project 1 (najah-erp-max-pro):**
```bash
cd E:\najah-erp-max-pro
# Database: najah_erp_max
# Port: 8000
php artisan serve
# Access: http://localhost:8000
```

**Project 2 (najah-pro-max):**
```bash
cd E:\najah-pro-max
# Database: najah_pro_max (DIFFERENT!)
# Port: 8001 (DIFFERENT!)
php artisan serve --port=8001
# Access: http://localhost:8001
```

---

## ✅ That's It!

Follow these steps for **any new Laravel project**. Each project is completely independent!

---

**Need help with a specific step?** Let me know! 🚀

