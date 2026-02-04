# 🚀 How to Run Najah ERP Max Pro

## 📍 Current Location

You are in: **`E:\najah-erp-max-pro`**

This is the **correct directory** to run the project from!

---

## ✅ Step-by-Step Instructions

### Step 1: Open Terminal/Command Prompt

**Option A - PowerShell (Recommended):**
- Press `Windows Key + X`
- Select "Windows PowerShell" or "Terminal"
- Navigate to project: `cd E:\najah-erp-max-pro`

**Option B - Command Prompt:**
- Press `Windows Key + R`
- Type `cmd` and press Enter
- Navigate to project: `cd E:\najah-erp-max-pro`

**Option C - VS Code:**
- Open VS Code in the project folder
- Press `` Ctrl + ` `` (backtick) to open terminal
- Terminal will already be in the project directory

---

### Step 2: Check if .env File Exists

```bash
# Check if .env exists
dir .env
```

**If .env doesn't exist:**
```bash
# Copy from example
copy .env.example .env
```

---

### Step 3: Configure Database in .env

Open `.env` file in a text editor and update:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=najah_erp_max
DB_USERNAME=root
DB_PASSWORD=your_mysql_password
```

**Important:** 
- Replace `your_mysql_password` with your actual MySQL password
- If using XAMPP/WAMP, password might be empty: `DB_PASSWORD=`

---

### Step 4: Create Database

**Option A - Using phpMyAdmin:**
1. Open: `http://localhost/phpmyadmin`
2. Click "New" (create database)
3. Database name: `najah_erp_max`
4. Collation: `utf8mb4_unicode_ci`
5. Click "Create"

**Option B - Using MySQL Command Line:**
```sql
CREATE DATABASE najah_erp_max CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

---

### Step 5: Install Dependencies (If Not Done)

```bash
# Install PHP packages
composer install

# Install Node packages
npm install
```

---

### Step 6: Generate Application Key

```bash
php artisan key:generate
```

---

### Step 7: Run Migrations

```bash
php artisan migrate
```

This will create all database tables.

---

### Step 8: Seed Demo Data (Optional but Recommended)

```bash
php artisan db:seed --class=DemoDataSeeder
```

This creates:
- Demo company
- Sample items
- Sample customers
- Sample suppliers
- Demo login credentials

---

### Step 9: Build Frontend Assets

```bash
# For production
npm run build

# OR for development (with hot reload)
npm run dev
```

---

### Step 10: Start the Server

```bash
php artisan serve
```

You should see:
```
INFO  Server running on [http://127.0.0.1:8000]
```

---

### Step 11: Access the Application

Open your browser and go to:
```
http://localhost:8000
```

or

```
http://127.0.0.1:8000
```

---

## 🔐 Login Credentials

### If You Seeded Demo Data:
- **Email:** `admin@najah.com`
- **Password:** `password`

### If You Didn't Seed:
- Click "Register" to create your first account
- Fill in the registration form
- Login with your credentials

---

## 📋 Complete Command Sequence

Here's the complete sequence to run (copy and paste):

```bash
# 1. Navigate to project (if not already there)
cd E:\najah-erp-max-pro

# 2. Check/Create .env
copy .env.example .env

# 3. Generate key
php artisan key:generate

# 4. Run migrations
php artisan migrate

# 5. Seed demo data (optional)
php artisan db:seed --class=DemoDataSeeder

# 6. Build assets
npm run build

# 7. Start server
php artisan serve
```

---

## 🛠️ Troubleshooting

### Issue: "Could not find driver"
**Solution:** Install/enable MySQL PDO extension in PHP

### Issue: "Access denied for user"
**Solution:** Check database credentials in `.env` file

### Issue: "Class not found"
**Solution:**
```bash
composer dump-autoload
```

### Issue: "npm command not found"
**Solution:** Install Node.js from https://nodejs.org/

### Issue: "composer command not found"
**Solution:** Install Composer from https://getcomposer.org/

---

## 🎯 Quick Start (If Everything is Already Installed)

If you've already run migrations and seeded data:

```bash
# Just start the server
php artisan serve
```

Then open: `http://localhost:8000`

---

## 📝 Notes

- **Project Location:** `E:\najah-erp-max-pro` ✅
- **Run From:** Same directory (E:\najah-erp-max-pro)
- **Server URL:** `http://localhost:8000`
- **Default Port:** 8000

---

## ✅ Success Indicators

When everything works, you should see:
1. ✅ Server running message
2. ✅ Login page loads
3. ✅ Can login with demo credentials
4. ✅ Dashboard shows statistics

---

**That's it! Your ERP system is now running!** 🎉

