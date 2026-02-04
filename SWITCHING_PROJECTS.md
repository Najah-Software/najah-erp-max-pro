# 🔄 Switching Between Projects

## ✅ Yes, You Can Switch Projects!

Each Laravel project is **completely independent**. You can:
- ✅ Close this project
- ✅ Open another project
- ✅ Run multiple projects (on different ports)
- ✅ Switch back and forth anytime

---

## 📁 Current Project

**Location:** `E:\najah-erp-max-pro`  
**Project Name:** Najah ERP Max Pro

---

## 🔍 Finding Other Projects

If you have a project called "najah-pro-max" or similar, it would be in a different folder, for example:
- `E:\najah-pro-max`
- `E:\najah-pro-max-erp`
- Or any other location

---

## 🚀 How to Switch to Another Project

### Step 1: Close Current Project
- Close VS Code/Editor
- Or just open a new folder

### Step 2: Open New Project
- Open VS Code
- File → Open Folder
- Navigate to the other project folder
- Select the folder

### Step 3: Set Up the New Project

Each project needs its own setup:

```bash
# 1. Navigate to new project
cd E:\najah-pro-max  # (or wherever it is)

# 2. Check if .env exists
# If not: copy .env.example .env

# 3. Install dependencies (if not done)
composer install
npm install

# 4. Configure database in .env
# Set different database name to avoid conflicts

# 5. Run migrations
php artisan migrate

# 6. Start server (on different port if needed)
php artisan serve --port=8001
```

---

## ⚠️ Important Notes

### 1. Different Database Names
If running multiple projects, use **different database names**:

**Project 1 (najah-erp-max-pro):**
```env
DB_DATABASE=najah_erp_max
```

**Project 2 (najah-pro-max):**
```env
DB_DATABASE=najah_pro_max
```

### 2. Different Ports
If running both projects at the same time:

```bash
# Project 1
php artisan serve --port=8000
# Access: http://localhost:8000

# Project 2
php artisan serve --port=8001
# Access: http://localhost:8001
```

### 3. Each Project is Independent
- ✅ Different databases
- ✅ Different .env files
- ✅ Different data
- ✅ Different configurations

---

## 🔍 Finding Your Other Project

To find if you have another "najah-pro-max" project:

1. **Check E:\ drive:**
   - Look for folders starting with "najah"
   - Check if there's a "najah-pro-max" folder

2. **Search your computer:**
   - Windows Search: Search for "najah-pro-max"
   - Or check common project locations

3. **Check if it exists:**
   ```bash
   # In PowerShell
   Get-ChildItem E:\ -Directory -Filter "*najah*"
   ```

---

## 📋 Quick Checklist for New Project

When opening a different project:

- [ ] Navigate to project folder
- [ ] Check if `.env` exists (create from `.env.example` if not)
- [ ] Configure database in `.env`
- [ ] Create database in MySQL
- [ ] Run `composer install` (if needed)
- [ ] Run `npm install` (if needed)
- [ ] Run `php artisan migrate`
- [ ] Run `php artisan serve`
- [ ] Access in browser

---

## 💡 Tips

1. **Use Different Ports:** If running multiple projects
2. **Use Different Database Names:** Avoid conflicts
3. **Bookmark URLs:** Keep track of which project is on which port
4. **Close Unused Projects:** Free up resources

---

## 🎯 Summary

**Yes, you can:**
- ✅ Close this project
- ✅ Open another project
- ✅ Run both (on different ports)
- ✅ Switch anytime

**Just remember:**
- Each project needs its own setup
- Use different database names
- Use different ports if running simultaneously

---

**Need help finding the other project?** Let me know and I can help you locate it!

