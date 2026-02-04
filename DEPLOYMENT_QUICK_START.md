# ⚡ Quick Deployment Reference

## 🎯 What Happens When You Deploy?

✅ **Module system automatically:**
- Reads your `ERP_EDITION` from `.env`
- Enables/disables modules based on edition
- Hides disabled modules from sidebar
- Blocks access to disabled routes (403 error)
- **No code changes needed!**

---

## 🌐 Where to Deploy? (Quick Answer)

### **Best Options:**

1. **VPS (Recommended)** - $5-10/month
   - DigitalOcean, Linode, Vultr
   - Full control, good performance
   - Best for production

2. **Shared Hosting** - $3-5/month
   - Hostinger, A2 Hosting, SiteGround
   - Easy setup, limited control
   - Good for small businesses

3. **Managed Laravel Hosting** - $10-15/month
   - Laravel Forge, Ploi, Cloudways
   - Easiest deployment
   - Best for non-technical users

---

## 📋 Deployment Checklist

### Before Uploading:
- [ ] Run `npm run build` (build assets)
- [ ] Set `APP_DEBUG=false` in `.env`
- [ ] Choose your edition: `ERP_EDITION=enterprise` (or standard/professional)
- [ ] Test locally first

### After Uploading:
- [ ] Create `.env` file on server
- [ ] Set `APP_KEY` (run `php artisan key:generate`)
- [ ] Configure database credentials
- [ ] Set `ERP_EDITION` in `.env`
- [ ] Run `php artisan migrate`
- [ ] Set permissions: `chmod -R 775 storage bootstrap/cache`
- [ ] Verify: `php artisan modules:status`

---

## 🔧 Module Edition Setup

**In your `.env` file on server:**

```env
# Choose ONE of these:

# Option 1: Use Preset
ERP_EDITION=enterprise    # All modules
# or: standard, professional

# Option 2: Custom
ERP_EDITION=custom
MODULE_STOCK=true
MODULE_SELLING=true
MODULE_HRM=false
# ... etc
```

---

## ✅ Verify After Deployment

```bash
# SSH into server, then:
php artisan modules:status
```

Should show your enabled modules. If not:
```bash
php artisan config:clear
php artisan config:cache
php artisan modules:status
```

---

## 🚨 Quick Fixes

**500 Error?**
```bash
chmod -R 775 storage bootstrap/cache
php artisan config:clear
```

**Module not showing?**
```bash
php artisan config:clear
php artisan config:cache
```

**Database error?**
- Check `.env` database credentials
- Ensure database exists
- Verify user permissions

---

## 📖 Full Guide

See `DEPLOYMENT_GUIDE.md` for complete step-by-step instructions.

---

**TL;DR:**
1. Choose hosting (VPS recommended)
2. Upload files
3. Set `.env` with `ERP_EDITION=enterprise`
4. Run migrations
5. Set permissions
6. Done! ✅

