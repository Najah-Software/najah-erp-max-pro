<?php

/*
|--------------------------------------------------------------------------
| Module Configuration
|--------------------------------------------------------------------------
|
| This file controls which modules are enabled in the ERP system.
| Modules can be enabled/disabled via environment variables or by
| selecting a predefined edition.
|
| Environment Variables:
| - MODULE_STOCK=true/false
| - MODULE_SELLING=true/false
| - MODULE_BUYING=true/false
| - etc.
|
| Or use editions:
| - ERP_EDITION=standard
| - ERP_EDITION=professional
| - ERP_EDITION=enterprise
|
*/

return [

    /*
    |--------------------------------------------------------------------------
    | ERP Edition
    |--------------------------------------------------------------------------
    |
    | Select which edition preset to use. This will override individual
    | module settings unless ERP_EDITION is set to 'custom'.
    |
    | Supported: "standard", "professional", "enterprise", "custom"
    |
    */

    'edition' => env('ERP_EDITION', 'enterprise'),

    /*
    |--------------------------------------------------------------------------
    | Edition Presets
    |--------------------------------------------------------------------------
    |
    | Define which modules are included in each edition.
    |
    */

    'editions' => [
        'standard' => [
            'stock' => true,
            'selling' => true,
            'buying' => true,
            'accounts' => true,
            'reports' => true,
            'hrm' => false,
            'crm' => false,
            'projects' => false,
            'pos' => false,
            'manufacturing' => false,
            'assets' => false,
            'website' => false,
            'support' => false,
            'quality' => false,
        ],

        'professional' => [
            'stock' => true,
            'selling' => true,
            'buying' => true,
            'accounts' => true,
            'reports' => true,
            'hrm' => true,
            'crm' => true,
            'projects' => true,
            'pos' => true,
            'manufacturing' => false,
            'assets' => false,
            'website' => false,
            'support' => false,
            'quality' => false,
        ],

        'enterprise' => [
            'stock' => true,
            'selling' => true,
            'buying' => true,
            'accounts' => true,
            'reports' => true,
            'hrm' => true,
            'crm' => true,
            'projects' => true,
            'pos' => true,
            'manufacturing' => true,
            'assets' => true,
            'website' => true,
            'support' => true,
            'quality' => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Module Configuration
    |--------------------------------------------------------------------------
    |
    | When ERP_EDITION is set to 'custom', these individual settings are used.
    | Each module can be toggled via environment variables.
    |
    */

    'custom' => [
        'stock' => env('MODULE_STOCK', true),
        'selling' => env('MODULE_SELLING', true),
        'buying' => env('MODULE_BUYING', true),
        'accounts' => env('MODULE_ACCOUNTS', true),
        'reports' => env('MODULE_REPORTS', true),
        'hrm' => env('MODULE_HRM', true),
        'crm' => env('MODULE_CRM', true),
        'projects' => env('MODULE_PROJECTS', true),
        'pos' => env('MODULE_POS', false),
        'manufacturing' => env('MODULE_MANUFACTURING', false),
        'assets' => env('MODULE_ASSETS', false),
        'website' => env('MODULE_WEBSITE', true),
        'support' => env('MODULE_SUPPORT', false),
        'quality' => env('MODULE_QUALITY', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | Module Definitions
    |--------------------------------------------------------------------------
    |
    | Define metadata for each module including name, description,
    | route prefixes, and dependencies.
    |
    */

    'definitions' => [
        'stock' => [
            'name' => 'Stock / Inventory',
            'description' => 'Item management, warehouses, stock entries, and inventory tracking',
            'icon' => 'cube',
            'route_prefixes' => ['items', 'item-groups', 'warehouses', 'stock-entry', 'stock-ledger'],
            'dependencies' => [],
            'color' => '#10b981',
        ],

        'selling' => [
            'name' => 'Selling',
            'description' => 'Customer management, quotations, sales orders, and invoices',
            'icon' => 'shopping-bag',
            'route_prefixes' => ['customers', 'quotations', 'sales-orders', 'sales-invoices'],
            'dependencies' => ['stock', 'accounts'],
            'color' => '#3b82f6',
        ],

        'buying' => [
            'name' => 'Buying',
            'description' => 'Supplier management, purchase orders, and purchase invoices',
            'icon' => 'shopping-cart',
            'route_prefixes' => ['suppliers', 'purchase-orders', 'purchase-invoices'],
            'dependencies' => ['stock', 'accounts'],
            'color' => '#8b5cf6',
        ],

        'accounts' => [
            'name' => 'Accounts',
            'description' => 'Chart of accounts, journal entries, payments, and general ledger',
            'icon' => 'calculator',
            'route_prefixes' => ['accounts', 'account-types', 'journal-entry', 'payment-entry', 'gl-entry'],
            'dependencies' => [],
            'color' => '#f59e0b',
        ],

        'reports' => [
            'name' => 'Reports',
            'description' => 'Financial reports, profit & loss, balance sheet, trial balance',
            'icon' => 'chart-bar',
            'route_prefixes' => ['reports'],
            'dependencies' => ['accounts'],
            'color' => '#06b6d4',
        ],

        'hrm' => [
            'name' => 'Human Resources',
            'description' => 'Employee management, attendance, leaves, and payroll',
            'icon' => 'users',
            'route_prefixes' => ['employees', 'departments', 'designations', 'attendance', 'leaves', 'leave-applications', 'salary-slips'],
            'dependencies' => [],
            'color' => '#ec4899',
        ],

        'crm' => [
            'name' => 'CRM',
            'description' => 'Lead management, opportunities, and marketing campaigns',
            'icon' => 'user-group',
            'route_prefixes' => ['leads', 'opportunities', 'campaigns'],
            'dependencies' => [],
            'color' => '#14b8a6',
        ],

        'projects' => [
            'name' => 'Projects',
            'description' => 'Project management, tasks, and time tracking',
            'icon' => 'clipboard-list',
            'route_prefixes' => ['projects', 'project-tasks', 'time-logs'],
            'dependencies' => [],
            'color' => '#6366f1',
        ],

        'pos' => [
            'name' => 'Point of Sale',
            'description' => 'Retail POS system with quick billing',
            'icon' => 'credit-card',
            'route_prefixes' => ['pos', 'pos-profile', 'pos-invoice'],
            'dependencies' => ['stock', 'selling', 'accounts'],
            'color' => '#ef4444',
        ],

        'manufacturing' => [
            'name' => 'Manufacturing',
            'description' => 'BOM, work orders, and production planning',
            'icon' => 'cog',
            'route_prefixes' => ['bom', 'work-orders', 'workstations'],
            'dependencies' => ['stock'],
            'color' => '#78716c',
        ],

        'assets' => [
            'name' => 'Assets',
            'description' => 'Fixed asset management and depreciation',
            'icon' => 'office-building',
            'route_prefixes' => ['assets', 'asset-categories', 'asset-maintenance'],
            'dependencies' => ['accounts'],
            'color' => '#a855f7',
        ],

        'website' => [
            'name' => 'Website / E-commerce',
            'description' => 'Online store, product catalog, and web orders',
            'icon' => 'globe',
            'route_prefixes' => ['web-products', 'web-orders', 'web-settings'],
            'dependencies' => ['stock'],
            'color' => '#22c55e',
        ],

        'support' => [
            'name' => 'Support / Helpdesk',
            'description' => 'Customer support tickets and helpdesk management',
            'icon' => 'lifebuoy',
            'route_prefixes' => ['support-tickets', 'tickets'],
            'dependencies' => ['selling'],
            'color' => '#f97316',
        ],

        'quality' => [
            'name' => 'Quality',
            'description' => 'Quality inspections and parameter management',
            'icon' => 'check-circle',
            'route_prefixes' => ['quality-inspections', 'quality-parameters'],
            'dependencies' => ['stock'],
            'color' => '#10b981',
        ],
    ],

];

