# Najah ERP Max Pro - Complete User Guide

## 📖 Table of Contents

1. [Introduction](#introduction)
2. [Getting Started](#getting-started)
3. [Dashboard Overview](#dashboard-overview)
4. [Module Guides](#module-guides)
5. [Common Workflows](#common-workflows)
6. [Tips & Best Practices](#tips--best-practices)

---

## 🎯 Introduction

**Najah ERP Max Pro** is a comprehensive Enterprise Resource Planning (ERP) system that helps you manage all aspects of your business from a single platform. This guide will walk you through how to use the system effectively.

### Key Features

- ✅ **Multi-Module System**: Stock, Selling, Buying, Accounts, HRM, CRM, Projects, POS, Assets, Support, Quality, Website
- ✅ **Real-time Dashboard**: Monitor your business at a glance
- ✅ **Complete Financial Management**: Chart of Accounts, Journal Entries, Financial Reports
- ✅ **Inventory Management**: Track stock levels, warehouses, and movements
- ✅ **Sales & Purchase Management**: Complete order-to-cash and procure-to-pay cycles
- ✅ **Human Resources**: Employee management, attendance, leaves, payroll
- ✅ **Customer Relationship Management**: Leads, opportunities, campaigns
- ✅ **Project Management**: Track projects, tasks, and time logs

---

## 🚀 Getting Started

### First Login

1. **Access the System**
   - Navigate to your ERP URL (e.g., `http://localhost:8000`)
   - Use the demo credentials:
     - **Email**: `admin@najah.com`
     - **Password**: `password`

2. **Dashboard Overview**
   - After login, you'll see the main dashboard
   - The dashboard shows key metrics, recent transactions, and quick actions

3. **Navigation**
   - Use the **sidebar** on the left to navigate between modules
   - Click on module headers to expand/collapse sections
   - Each module has an **"Overview"** link for its dashboard

---

## 📊 Dashboard Overview

The main dashboard provides:

### Number Cards
- **Customers**: Total number of active customers
- **Suppliers**: Total number of active suppliers
- **Items**: Total products in inventory
- **Total Sales**: Sum of all sales invoices
- **Total Purchases**: Sum of all purchase invoices
- **Accounts**: Number of chart of accounts

### Quick Actions
Shortcuts to commonly used functions:
- Create Sales Invoice
- Create Purchase Invoice
- Add New Customer
- Add New Item
- Create Stock Entry
- Create Payment Entry
- Create Journal Entry
- Create Quotation

### Recent Transactions
- **Recent Sales Invoices**: Latest 5 sales invoices
- **Recent Purchase Invoices**: Latest 5 purchase invoices
- **Low Stock Alerts**: Items below reorder level

### Charts
- **Sales Trend**: Last 7 days sales visualization

### Module Dashboards
Each module has its own dashboard accessible via:
- Sidebar → Module Name → **Overview**

---

## 📦 Module Guides

### 1. Stock / Inventory Module

**Purpose**: Manage products, warehouses, and stock movements

#### Key Features:
- **Items**: Product catalog management
- **Item Groups**: Categorize products
- **Warehouses**: Location management
- **Stock Entry**: Record stock receipts, transfers, adjustments
- **Stock Ledger**: View all stock movements

#### Common Tasks:

**Adding a New Item:**
1. Go to **Stock** → **Item** → Click **"New Item"**
2. Fill in:
   - Item Code (unique identifier)
   - Item Name
   - Item Group
   - Unit of Measure (PCS, KG, LTR, etc.)
   - Standard Rate (selling price)
   - Standard Cost (purchase cost)
   - Checkboxes: Stock Item, Sales Item, Purchase Item
   - Reorder Level (for low stock alerts)
3. Click **"Save"**

**Creating Stock Entry:**
1. Go to **Stock** → **Stock Entry** → Click **"New Stock Entry"**
2. Select:
   - Entry Type (Material Receipt, Material Transfer, etc.)
   - Warehouse
   - Posting Date
3. Add items with quantities
4. Click **"Save"**

**Viewing Stock Ledger:**
1. Go to **Stock** → **Stock Ledger**
2. Filter by Item, Warehouse, or Date Range
3. View all stock movements (in/out/transfer)

---

### 2. Selling Module

**Purpose**: Manage customers and sales process

#### Key Features:
- **Customer**: Customer master data
- **Quotation**: Send quotes to customers
- **Sales Order**: Confirm customer orders
- **Sales Invoice**: Bill customers
- **Payment Entry**: Record customer payments

#### Common Workflows:

**Complete Sales Cycle:**

1. **Add Customer** (if new):
   - Go to **Selling** → **Customer** → **"New Customer"**
   - Enter customer details, credit limit, payment terms
   - Save

2. **Create Quotation** (optional):
   - Go to **Selling** → **Quotation** → **"New Quotation"**
   - Select customer
   - Add items with quantities and rates
   - Click **"Submit"** to send to customer

3. **Create Sales Order** (if quotation accepted):
   - Go to **Selling** → **Sales Order** → **"New Sales Order"**
   - Select customer (or convert from quotation)
   - Add items
   - Submit

4. **Create Sales Invoice**:
   - Go to **Selling** → **Sales Invoice** → **"New Sales Invoice"**
   - Select customer
   - Add items
   - Set posting date and due date
   - Click **"Submit"** (status changes to "Submitted")
   - Click **"Paid"** when payment received

5. **Record Payment**:
   - Go to **Accounts** → **Payment Entry** → **"New Payment Entry"**
   - Select Party Type: "Customer"
   - Select customer
   - Select invoice to link payment
   - Enter payment amount and date
   - Save

---

### 3. Buying Module

**Purpose**: Manage suppliers and purchases

#### Key Features:
- **Supplier**: Supplier master data
- **Purchase Order**: Order from suppliers
- **Purchase Invoice**: Record supplier bills
- **Payment Entry**: Pay suppliers

#### Common Workflows:

**Complete Purchase Cycle:**

1. **Add Supplier** (if new):
   - Go to **Buying** → **Supplier** → **"New Supplier"**
   - Enter supplier details
   - Save

2. **Create Purchase Order**:
   - Go to **Buying** → **Purchase Order** → **"New Purchase Order"**
   - Select supplier
   - Add items needed
   - Submit

3. **Create Purchase Invoice** (when goods received):
   - Go to **Buying** → **Purchase Invoice** → **"New Purchase Invoice"**
   - Select supplier
   - Add items received
   - Set posting date and due date
   - Submit

4. **Record Payment to Supplier**:
   - Go to **Accounts** → **Payment Entry** → **"New Payment Entry"**
   - Select Party Type: "Supplier"
   - Select supplier and invoice
   - Enter payment details
   - Save

---

### 4. Accounts Module

**Purpose**: Manage finances and accounting

#### Key Features:
- **Chart of Accounts**: Account structure
- **Journal Entry**: Manual accounting entries
- **Payment Entry**: Record payments (customers/suppliers)
- **General Ledger**: View all accounting transactions

#### Common Tasks:

**Setting Up Chart of Accounts:**
1. Go to **Accounts** → **Chart of Accounts**
2. Accounts are organized by type:
   - **Asset**: Cash, Bank, Inventory, etc.
   - **Liability**: Accounts Payable, Loans, etc.
   - **Equity**: Capital, Retained Earnings
   - **Income**: Sales Revenue, Other Income
   - **Expense**: Cost of Goods Sold, Operating Expenses

**Creating Journal Entry:**
1. Go to **Accounts** → **Journal Entry** → **"New Journal Entry"**
2. Set posting date
3. Add entries:
   - **Debit** entries (increase assets/expenses)
   - **Credit** entries (increase liabilities/income)
   - **Total Debit = Total Credit** (must balance)
4. Submit

**Viewing General Ledger:**
1. Go to **Accounts** → **General Ledger**
2. Filter by account, date range
3. View all transactions for selected account

---

### 5. HRM Module

**Purpose**: Manage human resources

#### Key Features:
- **Employee**: Employee master data
- **Department**: Organizational structure
- **Attendance**: Track employee attendance
- **Leave**: Leave applications and management
- **Salary Slip**: Generate payroll

#### Common Tasks:

**Adding Employee:**
1. Go to **HRM** → **Employee** → **"New Employee"**
2. Fill in:
   - Personal details (name, email, phone, DOB)
   - Employment details (joining date, department, designation)
   - Salary information
   - Bank details
3. Save

**Recording Attendance:**
1. Go to **HRM** → **Attendance** → **"New Attendance"**
2. Select employee
3. Set date, check-in/check-out times
4. Save

**Managing Leaves:**
1. Go to **HRM** → **Leave** → **"New Leave Application"**
2. Select employee
3. Choose leave type and dates
4. Submit for approval

---

### 6. CRM Module

**Purpose**: Manage customer relationships and sales pipeline

#### Key Features:
- **Lead**: Potential customers
- **Opportunity**: Sales opportunities
- **Campaign**: Marketing campaigns

#### Common Tasks:

**Adding Lead:**
1. Go to **CRM** → **Lead** → **"New Lead"**
2. Enter lead information
3. Set status (Open, Contacted, Qualified, etc.)
4. Save

**Converting Lead to Opportunity:**
1. Open the lead
2. Create opportunity with expected revenue
3. Track through sales stages

---

### 7. Projects Module

**Purpose**: Manage projects and tasks

#### Key Features:
- **Project**: Project management
- **Task**: Task tracking
- **Time Log**: Time tracking

#### Common Tasks:

**Creating Project:**
1. Go to **Projects** → **Project** → **"New Project"**
2. Enter project name, code, dates
3. Set status (Active, Completed, On Hold)
4. Save

**Adding Tasks:**
1. Go to **Projects** → **Task** → **"New Task"**
2. Select project
3. Enter task details, priority, status
4. Save

---

### 8. POS Module

**Purpose**: Point of Sale for retail

#### Key Features:
- **POS Invoice**: Quick billing for walk-in customers

#### Common Tasks:

**Creating POS Invoice:**
1. Go to **POS** → **POS Invoice** → **"New POS Invoice"**
2. Select customer (or use "Walk-in Customer")
3. Scan/select items
4. Process payment
5. Print receipt

---

### 9. Assets Module

**Purpose**: Manage fixed assets

#### Key Features:
- **Asset**: Fixed asset register
- **Category**: Asset categories
- **Maintenance**: Asset maintenance tracking

#### Common Tasks:

**Adding Asset:**
1. Go to **Assets** → **Asset** → **"New Asset"**
2. Enter asset details, purchase value, depreciation
3. Save

---

### 10. Support Module

**Purpose**: Customer support ticketing

#### Key Features:
- **Support Ticket**: Track customer issues

#### Common Tasks:

**Creating Support Ticket:**
1. Go to **Support** → **Support Ticket** → **"New Ticket"**
2. Select customer
3. Enter issue description, priority
4. Assign to team member
5. Track resolution

---

### 11. Quality Module

**Purpose**: Quality control and inspections

#### Key Features:
- **Inspection**: Quality inspections
- **Parameters**: Quality parameters

#### Common Tasks:

**Creating Inspection:**
1. Go to **Quality** → **Inspection** → **"New Inspection"**
2. Select item to inspect
3. Record inspection results (Pass/Fail)
4. Save

---

### 12. Website / E-commerce Module

**Purpose**: Manage online store

#### Key Features:
- **Web Product**: Products for online store
- **Web Order**: Online orders

#### Common Tasks:

**Adding Web Product:**
1. Go to **Website** → **Web Product** → **"New Product"**
2. Link to inventory item
3. Set online price, description, images
4. Publish

---

## 🔄 Common Workflows

### Workflow 1: Complete Sales Process

```
Customer Inquiry
    ↓
Create Quotation
    ↓
Customer Approves
    ↓
Create Sales Order
    ↓
Deliver Goods
    ↓
Create Sales Invoice
    ↓
Receive Payment
    ↓
Record Payment Entry
```

### Workflow 2: Complete Purchase Process

```
Identify Need
    ↓
Create Purchase Order
    ↓
Supplier Delivers
    ↓
Create Purchase Invoice
    ↓
Make Payment
    ↓
Record Payment Entry
```

### Workflow 3: Stock Management

```
Purchase Goods
    ↓
Create Stock Entry (Material Receipt)
    ↓
Stock Ledger Updated
    ↓
Sell Goods
    ↓
Create Sales Invoice
    ↓
Stock Ledger Updated (Stock Out)
    ↓
Monitor Low Stock Alerts
```

---

## 💡 Tips & Best Practices

### 1. **Always Use Proper Codes**
- Use consistent naming conventions for items, customers, suppliers
- Example: `LAP-001`, `CUST-001`, `SUP-001`

### 2. **Keep Data Updated**
- Regularly update stock levels
- Maintain accurate customer/supplier information
- Reconcile accounts monthly

### 3. **Use Status Fields**
- Submit documents when ready (don't leave as Draft)
- Mark invoices as Paid when payment received
- Update project/task statuses regularly

### 4. **Leverage Dashboards**
- Check module dashboards regularly for insights
- Monitor low stock alerts
- Track pending invoices

### 5. **Financial Best Practices**
- Always balance Journal Entries (Debit = Credit)
- Link payments to invoices for better tracking
- Review General Ledger regularly

### 6. **Security**
- Use strong passwords
- Don't share login credentials
- Log out when done

### 7. **Backup**
- Regularly backup your database
- Export important reports

---

## 🆘 Troubleshooting

### Issue: "Page Expired" Error
**Solution**: Refresh the page and try again. Your session may have expired.

### Issue: Can't See a Module
**Solution**: Check if the module is enabled in your edition. Go to Settings or contact administrator.

### Issue: Stock Not Updating
**Solution**: Ensure you're creating Stock Entries for material receipts and Sales Invoices are submitted.

### Issue: Payment Not Reflecting
**Solution**: Make sure Payment Entry is linked to the correct invoice and submitted.

---

## 📞 Support

For additional help:
- Check module-specific dashboards for quick stats
- Review this guide for common workflows
- Contact your system administrator

---

## 🎉 You're All Set!

You now have a complete understanding of how to use Najah ERP Max Pro. Start exploring the modules and workflows that are most relevant to your business needs.

**Happy Managing!** 🚀

---

*Last Updated: 2024*
*Version: 1.0*

