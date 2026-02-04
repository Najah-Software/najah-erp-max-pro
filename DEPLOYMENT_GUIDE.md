# 🚀 Deployment Guide - Najah ERP Max Pro

## 📋 What Happens When You Deploy?

### Module System Behavior

When you deploy, the module system will:

1. **Read Configuration at Boot Time**
   - Module states are loaded from `config/modules.php` and `.env`
   - No database queries needed - instant and efficient
   - ModuleManager singleton is created once per request

2. **Apply Edition Settings**
   - If `ERP_EDITION=standard` → Only core modules enabled
   - If `ERP_EDITION=professional` → Standard + HRM, CRM, Projects, POS
   - If `ERP_EDITION=enterprise` → All modules enabled
   - If `ERP_EDITION=custom` → Uses individual `MODULE_*` settings

3. **Protect Routes Automatically**
   - Disabled module routes return 403 Forbidden
   - Middleware blocks access before controllers load
   - No errors, just clean 403 responses

4. **Hide UI Elements**
   - Sidebar navigation automatically hides disabled modules
   - No broken links or empty sections
   - Clean, professional interface

5. **No Code Changes Needed**
   - Switch editions by changing `.env` file
   - Perfect for ThemeForest distribution
   - One codebase, multiple editions

---

## 🌐 Where to Deploy?

### Recommended Hosting Options

#### 1. **Shared Hosting** (Budget-Friendly)
**Best For:** Small businesses, startups, low traffic

**Recommended Providers:**
- **Hostinger** - $2.99/month
- **A2 Hosting** - $2.99/month
- **SiteGround** - $3.99/month
- **Bluehost** - $2.95/month

**Requirements:**
- PHP 8.2+
- MySQL 5.7+ or MariaDB 10.3+
- Composer support (or upload `vendor` folder)
- Node.js for building assets (or build locally)

**Deployment Steps:**
1. Upload all files via FTP/cPanel File Manager
2. Set document root to `public` folder
3. Configure `.env` file
4. Run migrations via SSH or phpMyAdmin
5. Set proper file permissions (755 for folders, 644 for files)

---

#### 2. **VPS (Virtual Private Server)** (Recommended)
**Best For:** Medium businesses, more control, better performance

**Recommended Providers:**
- **DigitalOcean** - $6/month (1GB RAM)
- **Linode** - $5/month
- **Vultr** - $6/month
- **AWS Lightsail** - $3.50/month
- **Hetzner** - €4.51/month

**Requirements:**
- Ubuntu 22.04 LTS or Debian 12
- Root/SSH access
- 1GB+ RAM (2GB recommended)
- 20GB+ storage

**Deployment Steps:**
1. SSH into server
2. Install LAMP/LEMP stack
3. Clone/upload project
4. Configure Nginx/Apache
5. Set up SSL with Let's Encrypt
6. Configure `.env` and run migrations

---

#### 3. **Cloud Platforms** (Scalable)
**Best For:** Large businesses, high traffic, auto-scaling

**Recommended Providers:**
- **Laravel Forge** - $12/month (manages servers)
- **Laravel Vapor** - Pay-as-you-go (serverless)
- **AWS EC2** - Pay-as-you-go
- **Google Cloud Platform** - Pay-as-you-go
- **Azure** - Pay-as-you-go
- **Heroku** - $7/month (easy deployment)

**Requirements:**
- Varies by platform
- Usually requires Docker or platform-specific config

---

#### 4. **Managed Laravel Hosting** (Easiest)
**Best For:** No server management, focus on business

**Recommended Providers:**
- **Laravel Forge** - $12/month + server cost
- **Ploi** - $10/month + server cost
- **RunCloud** - $8/month + server cost
- **Cloudways** - $10/month (includes server)

**Benefits:**
- One-click deployments
- Automatic SSL
- Server management handled
- Easy scaling

---

## 📦 Step-by-Step Deployment

### Pre-Deployment Checklist

- [ ] All code committed/packaged
- [ ] `.env.example` updated with all variables
- [ ] Database backup (if updating existing)
- [ ] Assets built (`npm run build`)
- [ ] Module edition chosen (`ERP_EDITION` in `.env`)

---

### Deployment Process

#### Step 1: Prepare Your Code

```bash
# Build production assets
npm run build

# Optimize for production
composer install --optimize-autoloader --no-dev

# Clear all caches
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
```

#### Step 2: Upload Files

**Via FTP/SFTP:**
- Upload entire project folder
- Exclude: `node_modules`, `.git`, `.env` (upload `.env.example` instead)

**Via Git:**
```bash
git clone <your-repo-url>
cd najah-erp-max-pro
composer install --optimize-autoloader --no-dev
```

#### Step 3: Configure Environment

Create `.env` file on server:

```env
APP_NAME="Najah ERP Max Pro"
APP_ENV=production
APP_KEY=base64:... # Generate with: php artisan key:generate
APP_DEBUG=false
APP_TIMEZONE=UTC
APP_URL=https://yourdomain.com

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password

# Module Edition (IMPORTANT!)
ERP_EDITION=enterprise
# Or: standard, professional, enterprise, custom

# If using custom:
# ERP_EDITION=custom
# MODULE_STOCK=true
# MODULE_SELLING=true
# ... etc

# Session
SESSION_DRIVER=file
SESSION_LIFETIME=480

# Cache
CACHE_DRIVER=file

# Queue (if using)
QUEUE_CONNECTION=database

# Mail (configure your SMTP)
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="noreply@yourdomain.com"
MAIL_FROM_NAME="${APP_NAME}"
```

#### Step 4: Set File Permissions

```bash
# Set ownership (replace 'www-data' with your web server user)
sudo chown -R www-data:www-data /path/to/najah-erp-max-pro

# Set directory permissions
sudo find /path/to/najah-erp-max-pro -type d -exec chmod 755 {} \;

# Set file permissions
sudo find /path/to/najah-erp-max-pro -type f -exec chmod 644 {} \;

# Make storage and cache writable
sudo chmod -R 775 /path/to/najah-erp-max-pro/storage
sudo chmod -R 775 /path/to/najah-erp-max-pro/bootstrap/cache
```

#### Step 5: Configure Web Server

**Nginx Configuration** (`/etc/nginx/sites-available/najah-erp`):

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name yourdomain.com www.yourdomain.com;
    root /path/to/najah-erp-max-pro/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

**Apache Configuration** (`.htaccess` already in `public` folder):

Ensure `mod_rewrite` is enabled:
```bash
sudo a2enmod rewrite
sudo systemctl restart apache2
```

#### Step 6: Run Migrations

```bash
# SSH into server
cd /path/to/najah-erp-max-pro

# Run migrations
php artisan migrate --force

# (Optional) Seed demo data
php artisan db:seed --class=DemoDataSeeder
```

#### Step 7: Optimize for Production

```bash
# Cache configuration
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Optimize autoloader
composer install --optimize-autoloader --no-dev
```

#### Step 8: Set Up SSL (HTTPS)

**Using Let's Encrypt (Free):**

```bash
# Install Certbot
sudo apt install certbot python3-certbot-nginx

# Get SSL certificate
sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com

# Auto-renewal (already set up by certbot)
```

#### Step 9: Set Up Queue Worker (If Using Queues)

```bash
# Create systemd service
sudo nano /etc/systemd/system/najah-erp-queue.service
```

Add:
```ini
[Unit]
Description=Najah ERP Queue Worker
After=network.target

[Service]
User=www-data
Group=www-data
Restart=always
ExecStart=/usr/bin/php /path/to/najah-erp-max-pro/artisan queue:work --sleep=3 --tries=3

[Install]
WantedBy=multi-user.target
```

Enable and start:
```bash
sudo systemctl enable najah-erp-queue
sudo systemctl start najah-erp-queue
```

#### Step 10: Set Up Cron Jobs

```bash
# Edit crontab
crontab -e

# Add Laravel scheduler
* * * * * cd /path/to/najah-erp-max-pro && php artisan schedule:run >> /dev/null 2>&1
```

---

## 🔧 Module System Configuration on Deployment

### Setting Module Edition

**Option 1: Use Preset Edition**

In `.env`:
```env
ERP_EDITION=standard
# or: professional, enterprise
```

**Option 2: Custom Module Configuration**

In `.env`:
```env
ERP_EDITION=custom

MODULE_STOCK=true
MODULE_SELLING=true
MODULE_BUYING=true
MODULE_ACCOUNTS=true
MODULE_REPORTS=true
MODULE_HRM=false
MODULE_CRM=false
MODULE_PROJECTS=false
MODULE_POS=false
MODULE_MANUFACTURING=false
MODULE_ASSETS=false
MODULE_WEBSITE=false
```

### Verify Module Status After Deployment

```bash
# SSH into server
cd /path/to/najah-erp-max-pro

# Check module status
php artisan modules:status

# Check specific module
php artisan modules:status hrm
```

---

## 🚨 Common Deployment Issues

### Issue 1: 500 Internal Server Error

**Solution:**
```bash
# Check Laravel logs
tail -f storage/logs/laravel.log

# Common fixes:
chmod -R 775 storage bootstrap/cache
php artisan config:clear
php artisan cache:clear
```

### Issue 2: Module Not Appearing

**Solution:**
```bash
# Check module status
php artisan modules:status

# Verify .env has correct ERP_EDITION
# Clear config cache
php artisan config:clear
php artisan config:cache
```

### Issue 3: Permission Denied

**Solution:**
```bash
# Fix permissions
sudo chown -R www-data:www-data /path/to/najah-erp-max-pro
sudo chmod -R 775 storage bootstrap/cache
```

### Issue 4: Database Connection Error

**Solution:**
- Verify database credentials in `.env`
- Ensure database exists
- Check database user has proper permissions
- Test connection: `php artisan tinker` then `DB::connection()->getPdo();`

---

## 📊 Post-Deployment Checklist

- [ ] Application loads without errors
- [ ] Login works
- [ ] Module status verified (`php artisan modules:status`)
- [ ] Only enabled modules appear in sidebar
- [ ] Disabled modules return 403 (test by accessing `/employees` if HRM disabled)
- [ ] SSL certificate active (HTTPS)
- [ ] Database migrations completed
- [ ] File permissions correct
- [ ] Queue worker running (if using queues)
- [ ] Cron jobs configured
- [ ] Backup system in place

---

## 🔄 Updating After Deployment

### Update Code

```bash
# Pull latest changes
git pull origin main

# Or upload new files via FTP

# Install new dependencies
composer install --optimize-autoloader --no-dev

# Run new migrations
php artisan migrate --force

# Clear and rebuild caches
php artisan config:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Change Module Edition

```bash
# Edit .env file
nano .env
# Change ERP_EDITION or MODULE_* settings

# Clear config cache
php artisan config:clear
php artisan config:cache

# Verify changes
php artisan modules:status
```

---

## 💡 Best Practices

1. **Always use HTTPS** - SSL is essential for production
2. **Set APP_DEBUG=false** - Never enable debug in production
3. **Use strong APP_KEY** - Generated with `php artisan key:generate`
4. **Regular Backups** - Database and files
5. **Monitor Logs** - Check `storage/logs/laravel.log` regularly
6. **Update Dependencies** - Keep Laravel and packages updated
7. **Use Environment Variables** - Never commit `.env` to Git
8. **Test Module Changes** - Verify module status after deployment

---

## 📞 Support

If you encounter issues during deployment:

1. Check Laravel logs: `storage/logs/laravel.log`
2. Verify module status: `php artisan modules:status`
3. Check file permissions
4. Verify database connection
5. Review web server error logs

---

**Last Updated:** 2026-01-11  
**Version:** 1.0.0

