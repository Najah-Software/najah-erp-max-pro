# Najah ERP Max Pro

**Complete Enterprise Resource Planning System** - ERPMax Clone

![Laravel](https://img.shields.io/badge/Laravel-12.x-red.svg)
![PHP](https://img.shields.io/badge/PHP-8.2+-blue.svg)
![License](https://img.shields.io/badge/License-MIT-green.svg)

---

## 🎯 Overview

**Najah ERP Max Pro** is a comprehensive ERP system built with Laravel 12, designed as a complete clone of ERPMax. It provides enterprise-level business management capabilities for companies of all sizes.

---

## ✨ Features

### 🏢 **Company & Multi-Company Management**
- Multi-company support
- Company profile management
- Branch/warehouse management
- Financial year settings

### 👥 **User & Role Management**
- User authentication with Laravel Breeze
- Role-based access control (RBAC)
- Permission management
- User activity tracking

### 📦 **Inventory Management**
- Item/Product management
- Item groups and categories
- Stock management
- Warehouse/Location tracking
- Stock valuation
- Batch/Serial number tracking

### 💰 **Sales Management**
- Sales Orders
- Sales Invoices
- Delivery Notes
- Sales Returns
- Quotations
- Price Lists

### 🛒 **Purchase Management**
- Purchase Orders
- Purchase Invoices
- Purchase Receipts
- Purchase Returns
- Supplier Quotations

### 👤 **Customer & Supplier Management**
- Customer master data
- Supplier master data
- Contact management
- Credit limits
- Payment terms

### 📊 **Accounting & Finance**
- Chart of Accounts
- Journal Entries
- Payment Entry
- Accounts Receivable
- Accounts Payable
- Financial Reports
  - Trial Balance
  - Profit & Loss Statement
  - Balance Sheet
  - Cash Flow Statement

### 📈 **Reports & Analytics**
- Sales Reports
- Purchase Reports
- Inventory Reports
- Financial Reports
- Custom Reports
- Dashboard Analytics

### ⚙️ **Settings & Configuration**
- Company settings
- Fiscal year
- Tax settings
- Currency management
- Print settings

---

## 🚀 Installation

### Prerequisites
- PHP 8.2 or higher
- Composer
- MySQL 5.7+ / MariaDB 10.3+
- Node.js & NPM

### Steps

1. **Clone or navigate to project:**
```bash
cd E:\najah-erp-max-pro
```

2. **Install dependencies:**
```bash
composer install
npm install
```

3. **Configure environment:**
```bash
copy .env.example .env
php artisan key:generate
```

4. **Update `.env` file:**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=najah_erp_max
DB_USERNAME=root
DB_PASSWORD=
```

5. **Run migrations:**
```bash
php artisan migrate
```

6. **Build assets:**
```bash
npm run build
```

7. **Start server:**
```bash
php artisan serve
```

Access: `http://localhost:8000`

---

## 📁 Project Structure

```
najah-erp-max-pro/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Company/
│   │   │   ├── Inventory/
│   │   │   ├── Sales/
│   │   │   ├── Purchase/
│   │   │   ├── Accounting/
│   │   │   └── Reports/
│   │   └── Middleware/
│   └── Models/
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── views/
│   └── js/
└── routes/
```

---

## 🛠️ Technology Stack

- **Framework:** Laravel 12
- **PHP:** 8.2+
- **Database:** MySQL/MariaDB
- **Frontend:** Blade Templates, Bootstrap 5
- **Authentication:** Laravel Breeze
- **Icons:** Font Awesome

---

## 📝 License

MIT License

---

## 🤝 Contributing

This is an ERPMax clone project built with Laravel.

---

**Built with ❤️ for Enterprise Management**
