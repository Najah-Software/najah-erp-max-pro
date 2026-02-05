# Modular System - One Codebase, Modules On/Off

## ✅ **Fully Modular Architecture**

This ERP system uses a **single codebase** where all modules can be **turned on/off** via configuration. No code changes needed!

## 🎯 **How It Works**

### 1. **Module Configuration** (`config/modules.php`)

All modules are defined in one place with three configuration levels:

#### **A. Editions (Presets)**
```php
'editions' => [
    'standard' => [
        'stock' => true,
        'selling' => true,
        'buying' => true,
        'accounts' => true,
        'reports' => true,
        'hrm' => false,        // ❌ Disabled
        'crm' => false,        // ❌ Disabled
        'pos' => false,        // ❌ Disabled
        'assets' => false,     // ❌ Disabled
        'support' => false,    // ❌ Disabled
        'quality' => false,   // ❌ Disabled
        // ... etc
    ],
    'professional' => [
        // More modules enabled
    ],
    'enterprise' => [
        // All modules enabled ✅
    ],
]
```

#### **B. Custom Configuration**
When `ERP_EDITION=custom`, use individual environment variables:
```env
ERP_EDITION=custom
MODULE_STOCK=true
MODULE_SELLING=true
MODULE_HRM=false
MODULE_POS=false
MODULE_ASSETS=true
MODULE_SUPPORT=true
MODULE_QUALITY=false
```

#### **C. Module Definitions**
Each module has metadata:
```php
'definitions' => [
    'pos' => [
        'name' => 'Point of Sale',
        'description' => 'Retail POS system',
        'icon' => 'credit-card',
        'route_prefixes' => ['pos', 'pos-profile', 'pos-invoice'],
        'dependencies' => ['stock', 'selling', 'accounts'],
        'color' => '#ef4444',
    ],
    // ... all other modules
]
```

### 2. **Route Protection** (`routes/web.php`)

All module routes are wrapped with middleware:
```php
Route::middleware(['module:pos'])->group(function () {
    Route::get('/pos', [PosInvoiceController::class, 'index']);
    // ... POS routes
});

Route::middleware(['module:assets'])->group(function () {
    Route::resource('assets', AssetController::class);
    // ... Asset routes
});
```

**Result:** If module is disabled → **403 Forbidden** automatically!

### 3. **UI Conditional Rendering** (`resources/views/layouts/app-sidebar.blade.php`)

Sidebar uses Blade directives:
```blade
@module('pos')
    <!-- POS navigation only shows if module enabled -->
    <a href="{{ route('pos.index') }}">POS Invoice</a>
@endmodule

@module('assets')
    <!-- Assets navigation only shows if module enabled -->
    <a href="{{ route('assets.index') }}">Asset</a>
@endmodule
```

**Result:** Disabled modules **don't appear** in the UI!

### 4. **Module Manager Service** (`app/Services/ModuleManager.php`)

Central service that:
- ✅ Loads module states from config
- ✅ Validates dependencies (auto-enables required modules)
- ✅ Provides helper methods: `isEnabled()`, `isDisabled()`, etc.
- ✅ Checks route prefixes automatically

### 5. **Helper Functions** (`app/helpers.php`)

Global helper functions:
```php
module_enabled('pos')        // Returns true/false
module_disabled('assets')   // Returns true/false
get_enabled_modules()       // Returns array of enabled modules
```

## 📋 **Available Modules**

| Module | Key | Standard | Professional | Enterprise |
|--------|-----|----------|-------------|------------|
| Stock / Inventory | `stock` | ✅ | ✅ | ✅ |
| Selling | `selling` | ✅ | ✅ | ✅ |
| Buying | `buying` | ✅ | ✅ | ✅ |
| Accounts | `accounts` | ✅ | ✅ | ✅ |
| Reports | `reports` | ✅ | ✅ | ✅ |
| HRM | `hrm` | ❌ | ✅ | ✅ |
| CRM | `crm` | ❌ | ✅ | ✅ |
| Projects | `projects` | ❌ | ✅ | ✅ |
| POS | `pos` | ❌ | ✅ | ✅ |
| Assets | `assets` | ❌ | ❌ | ✅ |
| Website/E-commerce | `website` | ❌ | ❌ | ✅ |
| Support/Helpdesk | `support` | ❌ | ❌ | ✅ |
| Quality | `quality` | ❌ | ❌ | ✅ |
| Manufacturing | `manufacturing` | ❌ | ❌ | ✅ |

## 🚀 **How to Use**

### **Option 1: Use Edition Preset**
```env
ERP_EDITION=standard      # Basic modules only
ERP_EDITION=professional  # Standard + HRM, CRM, Projects, POS
ERP_EDITION=enterprise    # All modules enabled
```

### **Option 2: Custom Configuration**
```env
ERP_EDITION=custom

# Enable/disable individual modules
MODULE_STOCK=true
MODULE_SELLING=true
MODULE_HRM=false
MODULE_POS=true
MODULE_ASSETS=true
MODULE_SUPPORT=false
MODULE_QUALITY=true
```

### **Check Module Status**
```bash
php artisan modules:status
```

## 🔒 **Security Features**

1. **Route Protection**: Disabled modules return 403 automatically
2. **UI Hiding**: Disabled modules don't appear in navigation
3. **Dependency Validation**: Required modules auto-enabled
4. **No Code Changes**: Everything controlled via config

## ✨ **Benefits**

✅ **One Codebase** - All modules in single codebase  
✅ **Easy Toggle** - Enable/disable via `.env` or config  
✅ **No Code Changes** - Configuration-based control  
✅ **Production Ready** - Module states loaded at boot time  
✅ **ThemeForest Ready** - Perfect for multi-edition distribution  
✅ **Clean UI** - Disabled modules hidden automatically  
✅ **Secure** - Routes protected by middleware  

## 📝 **Example: Disable POS Module**

1. Edit `.env`:
```env
ERP_EDITION=custom
MODULE_POS=false
```

2. Clear cache:
```bash
php artisan config:clear
php artisan cache:clear
```

3. **Result:**
   - ❌ POS routes return 403
   - ❌ POS links hidden from sidebar
   - ❌ POS shortcuts removed from dashboard
   - ✅ All other modules work normally

---

**The system is 100% modular!** 🎉

