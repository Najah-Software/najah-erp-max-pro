# Module Management System Documentation

## Overview

The Najah ERP Max Pro includes a comprehensive module management system that allows you to enable/disable modules at the configuration level. This system is designed for production use and ThemeForest distribution, supporting multiple editions without code changes.

## Features

✅ **Configuration-Based Control** - Modules controlled via `.env` or config files  
✅ **No UI Toggles** - Module status is set at deployment, not per-user  
✅ **Boot-Time Loading** - Module states loaded at application boot for performance  
✅ **Route Protection** - Disabled modules return 403 errors automatically  
✅ **UI Adaptation** - Sidebar navigation automatically hides disabled modules  
✅ **Dependency Management** - Required modules auto-enabled when dependencies are met  
✅ **Multiple Editions** - Standard, Professional, Enterprise presets included  

## Quick Start

### 1. Choose Your Edition

Edit your `.env` file:

```env
# Standard Edition (Basic ERP)
ERP_EDITION=standard

# Professional Edition (Standard + HRM, CRM, Projects, POS)
ERP_EDITION=professional

# Enterprise Edition (All modules enabled)
ERP_EDITION=enterprise

# Custom Configuration (Use individual MODULE_* settings)
ERP_EDITION=custom
```

### 2. Custom Module Configuration

When `ERP_EDITION=custom`, you can toggle individual modules:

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

### 3. Check Module Status

```bash
# View all modules
php artisan modules:status

# Check specific module
php artisan modules:status hrm
```

## Available Modules

| Module | Key | Description |
|--------|-----|-------------|
| Stock / Inventory | `stock` | Item management, warehouses, stock entries |
| Selling | `selling` | Customers, quotations, sales orders, invoices |
| Buying | `buying` | Suppliers, purchase orders, invoices |
| Accounts | `accounts` | Chart of accounts, journal entries, payments |
| Reports | `reports` | Financial reports, P&L, balance sheet |
| Human Resources | `hrm` | Employees, attendance, leaves, payroll |
| CRM | `crm` | Leads, opportunities, campaigns |
| Projects | `projects` | Project management, tasks, time tracking |
| Point of Sale | `pos` | Retail POS system |
| Manufacturing | `manufacturing` | BOM, work orders, production |
| Assets | `assets` | Fixed asset management |
| Website / E-commerce | `website` | Online store, product catalog |

## Edition Presets

### Standard Edition
- ✅ Stock
- ✅ Selling
- ✅ Buying
- ✅ Accounts
- ✅ Reports
- ❌ HRM
- ❌ CRM
- ❌ Projects
- ❌ POS
- ❌ Manufacturing
- ❌ Assets
- ❌ Website

### Professional Edition
- ✅ Stock
- ✅ Selling
- ✅ Buying
- ✅ Accounts
- ✅ Reports
- ✅ HRM
- ✅ CRM
- ✅ Projects
- ✅ POS
- ❌ Manufacturing
- ❌ Assets
- ❌ Website

### Enterprise Edition
- ✅ All modules enabled

## Usage in Code

### Blade Templates

```blade
{{-- Show content only if module is enabled --}}
@module('hrm')
    <div>HRM Module Content</div>
@endmodule

{{-- Show if module is disabled --}}
@moduleDisabled('hrm')
    <div>HRM Module is not available</div>
@endmoduleDisabled

{{-- Check multiple modules (all must be enabled) --}}
@modules(['stock', 'selling'])
    <div>Both Stock and Selling are enabled</div>
@endmodules

{{-- Check multiple modules (any one enabled) --}}
@anyModule(['hrm', 'crm'])
    <div>Either HRM or CRM is enabled</div>
@endanyModule
```

### PHP Code

```php
use App\Services\ModuleManager;

// In controllers or services
$modules = app(ModuleManager::class);

if ($modules->isEnabled('hrm')) {
    // HRM module is enabled
}

if ($modules->isDisabled('crm')) {
    // CRM module is disabled
}

// Check multiple modules
if ($modules->allEnabled(['stock', 'selling'])) {
    // Both modules are enabled
}

if ($modules->anyEnabled(['hrm', 'crm'])) {
    // At least one is enabled
}

// Get enabled modules list
$enabled = $modules->getEnabledModules();
// Returns: ['stock', 'selling', 'buying', ...]
```

### Helper Functions

```php
// Check if module is enabled
if (module_enabled('hrm')) {
    // ...
}

// Check if module is disabled
if (module_disabled('crm')) {
    // ...
}

// Get current edition
$edition = get_edition(); // 'standard', 'professional', 'enterprise', 'custom'
$editionName = get_edition_name(); // 'Standard Edition', etc.

// Get enabled modules
$enabled = get_enabled_modules();
```

### Routes

Routes are automatically protected with middleware:

```php
// In routes/web.php
Route::middleware(['module:stock'])->group(function () {
    Route::resource('items', ItemController::class);
    // ...
});
```

If a user tries to access a disabled module route, they'll receive a 403 error.

### Scheduled Tasks

For scheduled tasks in `routes/console.php`:

```php
use App\Services\ModuleManager;
use Illuminate\Support\Facades\Schedule;

$modules = app(ModuleManager::class);

// Only schedule if module is enabled
if ($modules->isEnabled('hrm')) {
    Schedule::command('hrm:process-payroll')->daily();
}

// Or use the helper
ModulesServiceProvider::scheduleIfEnabled('hrm', function() {
    Schedule::command('hrm:process-payroll')->daily();
});
```

### Observers

Register observers conditionally in `AppServiceProvider`:

```php
use App\Services\ModuleManager;

public function boot(): void
{
    $modules = app(ModuleManager::class);
    
    if ($modules->isEnabled('hrm')) {
        Employee::observe(EmployeeObserver::class);
    }
}
```

## Module Dependencies

Some modules have dependencies that are automatically enabled:

- **Selling** requires: `stock`, `accounts`
- **Buying** requires: `stock`, `accounts`
- **Reports** requires: `accounts`
- **POS** requires: `stock`, `selling`, `accounts`
- **Manufacturing** requires: `stock`
- **Assets** requires: `accounts`
- **Website** requires: `stock`

When you enable a module, its dependencies are automatically enabled.

## Performance

- Module states are loaded once at application boot
- ModuleManager is registered as a singleton
- No database queries for module checks
- Minimal overhead on route/middleware checks

## Security

- Module status is read-only at runtime
- No user-facing toggles (prevents unauthorized access)
- Middleware blocks disabled routes
- 403 errors for disabled module access

## ThemeForest Distribution

This system is designed for ThemeForest distribution:

1. **Multiple Editions**: Ship one codebase with different `.env` configurations
2. **No Code Changes**: Switch editions by changing `ERP_EDITION` in `.env`
3. **Clean UI**: Disabled modules don't appear in navigation
4. **Production Ready**: Optimized for performance and security

## Troubleshooting

### Module not appearing in sidebar
- Check if module is enabled: `php artisan modules:status module-name`
- Verify `.env` has correct `ERP_EDITION` or `MODULE_*` settings
- Clear config cache: `php artisan config:clear`

### Getting 403 errors on module routes
- Module is disabled in your current edition
- Check module status: `php artisan modules:status`
- Verify route has `middleware(['module:moduleName'])`

### Dependencies not auto-enabling
- Dependencies are auto-enabled when you enable a module
- Check if dependency module exists in `config/modules.php`

## Configuration File

Module definitions are in `config/modules.php`. You can:
- Add new modules
- Modify module metadata (name, description, icon)
- Change route prefixes
- Update dependencies
- Adjust edition presets

## Support

For issues or questions about the module system, check:
1. Module status: `php artisan modules:status`
2. Configuration: `config/modules.php`
3. Environment: `.env` file

---

**Version**: 1.0.0  
**Last Updated**: 2026-01-11

