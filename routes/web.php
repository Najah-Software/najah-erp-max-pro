<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ItemGroupController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\StockEntryController;
use App\Http\Controllers\StockLedgerController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\QuotationController;
use App\Http\Controllers\SalesOrderController;
use App\Http\Controllers\SalesInvoiceController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\PurchaseInvoiceController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\JournalEntryController;
use App\Http\Controllers\PaymentEntryController;
use App\Http\Controllers\GLEntryController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\LeaveApplicationController;
use App\Http\Controllers\SalarySlipController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\OpportunityController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectTaskController;
use App\Http\Controllers\TimeLogController;
use App\Http\Controllers\WebProductController;
use App\Http\Controllers\WebOrderController;
use App\Http\Controllers\PosInvoiceController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\SupportTicketController;
use App\Http\Controllers\QualityInspectionController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::middleware(['auth'])->group(function () {
    // =========================================================================
    // CORE ROUTES (Always Available)
    // =========================================================================
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Module Dashboards
    Route::middleware(['module:stock'])->group(function () {
        Route::get('/dashboard/stock', [DashboardController::class, 'stock'])->name('dashboard.stock');
    });
    
    Route::middleware(['module:selling'])->group(function () {
        Route::get('/dashboard/selling', [DashboardController::class, 'selling'])->name('dashboard.selling');
    });
    
    Route::middleware(['module:buying'])->group(function () {
        Route::get('/dashboard/buying', [DashboardController::class, 'buying'])->name('dashboard.buying');
    });
    
    Route::middleware(['module:accounts'])->group(function () {
        Route::get('/dashboard/accounts', [DashboardController::class, 'accounts'])->name('dashboard.accounts');
    });
    
    Route::middleware(['module:hrm'])->group(function () {
        Route::get('/dashboard/hrm', [DashboardController::class, 'hrm'])->name('dashboard.hrm');
    });
    
    Route::middleware(['module:crm'])->group(function () {
        Route::get('/dashboard/crm', [DashboardController::class, 'crm'])->name('dashboard.crm');
    });
    
    Route::middleware(['module:projects'])->group(function () {
        Route::get('/dashboard/projects', [DashboardController::class, 'projects'])->name('dashboard.projects');
    });
    
    Route::middleware(['module:pos'])->group(function () {
        Route::get('/dashboard/pos', [DashboardController::class, 'pos'])->name('dashboard.pos');
    });
    
    Route::middleware(['module:assets'])->group(function () {
        Route::get('/dashboard/assets', [DashboardController::class, 'assets'])->name('dashboard.assets');
    });
    
    Route::middleware(['module:support'])->group(function () {
        Route::get('/dashboard/support', [DashboardController::class, 'support'])->name('dashboard.support');
    });
    
    Route::middleware(['module:quality'])->group(function () {
        Route::get('/dashboard/quality', [DashboardController::class, 'quality'])->name('dashboard.quality');
    });
    
    Route::middleware(['module:website'])->group(function () {
        Route::get('/dashboard/website', [DashboardController::class, 'website'])->name('dashboard.website');
    });
    
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Setup Module (Always Available)
    Route::resource('companies', CompanyController::class);
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');
    
    // =========================================================================
    // STOCK MODULE
    // =========================================================================
    Route::middleware(['module:stock'])->group(function () {
        Route::resource('items', ItemController::class);
        Route::resource('item-groups', ItemGroupController::class);
        Route::resource('warehouses', WarehouseController::class);
        Route::resource('stock-entry', StockEntryController::class);
        Route::post('stock-entry/{stock_entry}/submit', [StockEntryController::class, 'submit'])->name('stock-entry.submit');
        Route::post('stock-entry/{stock_entry}/cancel', [StockEntryController::class, 'cancel'])->name('stock-entry.cancel');
        Route::get('/stock-ledger', [StockLedgerController::class, 'index'])->name('stock-ledger.index');
    });
    
    // =========================================================================
    // SELLING MODULE
    // =========================================================================
    Route::middleware(['module:selling'])->group(function () {
        Route::resource('customers', CustomerController::class);
        Route::resource('quotations', QuotationController::class);
        Route::post('quotations/{quotation}/submit', [QuotationController::class, 'submit'])->name('quotations.submit');
        Route::post('quotations/{quotation}/cancel', [QuotationController::class, 'cancel'])->name('quotations.cancel');
        Route::resource('sales-orders', SalesOrderController::class);
        Route::post('sales-orders/{sales_order}/submit', [SalesOrderController::class, 'submit'])->name('sales-orders.submit');
        Route::post('sales-orders/{sales_order}/cancel', [SalesOrderController::class, 'cancel'])->name('sales-orders.cancel');
        Route::resource('sales-invoices', SalesInvoiceController::class);
        Route::post('sales-invoices/{sales_invoice}/submit', [SalesInvoiceController::class, 'submit'])->name('sales-invoices.submit');
        Route::post('sales-invoices/{sales_invoice}/cancel', [SalesInvoiceController::class, 'cancel'])->name('sales-invoices.cancel');
    });
    
    // =========================================================================
    // BUYING MODULE
    // =========================================================================
    Route::middleware(['module:buying'])->group(function () {
        Route::resource('suppliers', SupplierController::class);
        Route::resource('purchase-orders', PurchaseOrderController::class);
        Route::post('purchase-orders/{purchase_order}/submit', [PurchaseOrderController::class, 'submit'])->name('purchase-orders.submit');
        Route::post('purchase-orders/{purchase_order}/cancel', [PurchaseOrderController::class, 'cancel'])->name('purchase-orders.cancel');
        Route::resource('purchase-invoices', PurchaseInvoiceController::class);
        Route::post('purchase-invoices/{purchase_invoice}/submit', [PurchaseInvoiceController::class, 'submit'])->name('purchase-invoices.submit');
        Route::post('purchase-invoices/{purchase_invoice}/cancel', [PurchaseInvoiceController::class, 'cancel'])->name('purchase-invoices.cancel');
    });
    
    // =========================================================================
    // ACCOUNTS MODULE
    // =========================================================================
    Route::middleware(['module:accounts'])->group(function () {
        Route::resource('accounts', AccountController::class);
        Route::resource('journal-entry', JournalEntryController::class);
        Route::post('journal-entry/{journal_entry}/submit', [JournalEntryController::class, 'submit'])->name('journal-entry.submit');
        Route::post('journal-entry/{journal_entry}/cancel', [JournalEntryController::class, 'cancel'])->name('journal-entry.cancel');
        Route::resource('payment-entry', PaymentEntryController::class);
        Route::post('payment-entry/{payment_entry}/submit', [PaymentEntryController::class, 'submit'])->name('payment-entry.submit');
        Route::post('payment-entry/{payment_entry}/cancel', [PaymentEntryController::class, 'cancel'])->name('payment-entry.cancel');
        Route::get('/gl-entry', [GLEntryController::class, 'index'])->name('gl-entry.index');
    });
    
    // =========================================================================
    // HRM MODULE
    // =========================================================================
    Route::middleware(['module:hrm'])->group(function () {
        Route::resource('departments', DepartmentController::class);
        Route::resource('employees', EmployeeController::class);
        Route::resource('attendance', AttendanceController::class)->except(['edit', 'update', 'destroy']);
        Route::resource('leaves', LeaveApplicationController::class)->except(['edit', 'update', 'destroy']);
        Route::post('leaves/{leave}/approve', [LeaveApplicationController::class, 'approve'])->name('leaves.approve');
        Route::post('leaves/{leave}/reject', [LeaveApplicationController::class, 'reject'])->name('leaves.reject');
        Route::resource('salary-slips', SalarySlipController::class)->except(['edit', 'update', 'destroy']);
    });
    
    // =========================================================================
    // CRM MODULE
    // =========================================================================
    Route::middleware(['module:crm'])->group(function () {
        Route::resource('leads', LeadController::class);
        Route::post('leads/{lead}/convert', [LeadController::class, 'convert'])->name('leads.convert');
        Route::resource('opportunities', OpportunityController::class);
        Route::resource('campaigns', CampaignController::class);
    });
    
    // =========================================================================
    // PROJECTS MODULE
    // =========================================================================
    Route::middleware(['module:projects'])->group(function () {
        Route::resource('projects', ProjectController::class);
        Route::resource('project-tasks', ProjectTaskController::class);
        Route::resource('time-logs', TimeLogController::class)->except(['edit', 'update', 'destroy']);
    });
    
    // =========================================================================
    // WEBSITE / E-COMMERCE MODULE
    // =========================================================================
    Route::middleware(['module:website'])->group(function () {
        Route::resource('web-products', WebProductController::class);
        Route::resource('web-orders', WebOrderController::class)->except(['create', 'store', 'edit', 'update', 'destroy']);
        Route::post('web-orders/{web_order}/update-status', [WebOrderController::class, 'updateStatus'])->name('web-orders.update-status');
    });
    
    // =========================================================================
    // REPORTS MODULE
    // =========================================================================
    Route::middleware(['module:reports'])->prefix('reports')->name('reports.')->group(function () {
        Route::get('/profit-loss', [ReportController::class, 'profitLoss'])->name('profit-loss');
        Route::get('/balance-sheet', [ReportController::class, 'balanceSheet'])->name('balance-sheet');
        Route::get('/trial-balance', [ReportController::class, 'trialBalance'])->name('trial-balance');
        Route::get('/accounts-receivable', [ReportController::class, 'accountsReceivable'])->name('accounts-receivable');
        Route::get('/accounts-payable', [ReportController::class, 'accountsPayable'])->name('accounts-payable');
        Route::get('/stock-balance', [ReportController::class, 'stockBalance'])->name('stock-balance');
    });
    
    // =========================================================================
    // POS MODULE
    // =========================================================================
    Route::middleware(['module:pos'])->group(function () {
        Route::get('/pos', [PosInvoiceController::class, 'index'])->name('pos.index');
        Route::get('/pos/create', [PosInvoiceController::class, 'create'])->name('pos.create');
        Route::post('/pos', [PosInvoiceController::class, 'store'])->name('pos.store');
        Route::get('/pos/{pos_invoice}', [PosInvoiceController::class, 'show'])->name('pos.show');
        Route::post('/pos/{pos_invoice}/submit', [PosInvoiceController::class, 'submit'])->name('pos.submit');
    });
    
    // =========================================================================
    // ASSETS MODULE
    // =========================================================================
    Route::middleware(['module:assets'])->group(function () {
        Route::resource('assets', AssetController::class);
        Route::get('/asset-categories', [AssetController::class, 'categories'])->name('asset-categories.index');
        Route::get('/asset-maintenance', [AssetController::class, 'maintenance'])->name('asset-maintenance.index');
    });
    
    // =========================================================================
    // SUPPORT MODULE
    // =========================================================================
    Route::middleware(['module:support'])->group(function () {
        Route::resource('support-tickets', SupportTicketController::class);
        Route::post('support-tickets/{support_ticket}/assign', [SupportTicketController::class, 'assign'])->name('support-tickets.assign');
        Route::post('support-tickets/{support_ticket}/resolve', [SupportTicketController::class, 'resolve'])->name('support-tickets.resolve');
        Route::post('support-tickets/{support_ticket}/close', [SupportTicketController::class, 'close'])->name('support-tickets.close');
    });
    
    // =========================================================================
    // QUALITY MODULE
    // =========================================================================
    Route::middleware(['module:quality'])->group(function () {
        Route::resource('quality-inspections', QualityInspectionController::class);
        Route::get('/quality-parameters', [QualityInspectionController::class, 'parameters'])->name('quality-parameters.index');
    });
    
    // =========================================================================
    // GLOBAL SEARCH & NOTIFICATIONS
    // =========================================================================
    Route::get('/api/search', [SearchController::class, 'search'])->name('api.search');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::get('/api/notifications', [NotificationController::class, 'api'])->name('api.notifications');
    
    // =========================================================================
    // API ENDPOINTS FOR AJAX
    // =========================================================================
    Route::prefix('api')->name('api.')->group(function () {
        // Stock API
        Route::middleware(['module:stock'])->group(function () {
            Route::get('/items/search', [ItemController::class, 'search'])->name('items.search');
        });
        
        // Selling API
        Route::middleware(['module:selling'])->group(function () {
            Route::get('/customers/search', [CustomerController::class, 'search'])->name('customers.search');
        });
        
        // Buying API
        Route::middleware(['module:buying'])->group(function () {
            Route::get('/suppliers/search', [SupplierController::class, 'search'])->name('suppliers.search');
        });
        
        // Accounts API
        Route::middleware(['module:accounts'])->group(function () {
            Route::get('/accounts/search', [AccountController::class, 'search'])->name('accounts.search');
        });
    });
});

require __DIR__.'/auth.php';
