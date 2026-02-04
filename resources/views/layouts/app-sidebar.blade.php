<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Najah ERP') }} - @yield('title', 'Dashboard')</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        /* ERPNext Superclass Theme */
        :root {
            --primary: #2490ef;
            --primary-dark: #1e7cd6;
            --primary-light: #e8f4fd;
            --secondary: #6c757d;
            --success: #28a745;
            --danger: #dc3545;
            --warning: #ffc107;
            --info: #17a2b8;
            --light: #f8f9fa;
            --dark: #212529;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
            --border-radius: 6px;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        body { 
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-size: 14px;
            line-height: 1.5;
            color: var(--gray-800);
            background: var(--gray-50);
        }
        
        /* ERPNext-style Sidebar */
        .sidebar { 
            background: linear-gradient(180deg, #1f2937 0%, #111827 100%);
            scrollbar-width: thin;
            scrollbar-color: #4b5563 transparent;
        }
        .sidebar::-webkit-scrollbar { width: 6px; }
        .sidebar::-webkit-scrollbar-track { background: transparent; }
        .sidebar::-webkit-scrollbar-thumb { background: #4b5563; border-radius: 3px; }
        .sidebar::-webkit-scrollbar-thumb:hover { background: #6b7280; }
        
        .sidebar-section { border-bottom: 1px solid rgba(255,255,255,0.06); }
        .sidebar-section:last-child { border-bottom: none; }
        
        .sidebar-link {
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            border-left: 3px solid transparent;
            font-size: 13px;
        }
        .sidebar-link:hover {
            background: rgba(255,255,255,0.06);
            border-left-color: var(--primary);
            color: #fff;
        }
        .sidebar-link.active {
            background: rgba(36, 144, 239, 0.15);
            border-left-color: var(--primary);
            color: #60a5fa;
            font-weight: 500;
        }
        .sidebar-link.active svg { color: #60a5fa; }
        
        .module-header {
            cursor: pointer;
            user-select: none;
            font-size: 11px;
            letter-spacing: 0.5px;
        }
        .module-header:hover { background: rgba(255,255,255,0.04); }
        
        .module-content { max-height: 0; overflow: hidden; transition: max-height 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .module-content.open { max-height: 500px; }
        
        /* ERPNext Cards */
        .card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            border: 1px solid var(--gray-200);
            transition: all 0.2s ease;
        }
        .card:hover { box-shadow: var(--shadow-md); }
        .card-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--gray-200);
            background: var(--gray-50);
            font-weight: 600;
            font-size: 14px;
            color: var(--gray-800);
        }
        .card-body {
            padding: 20px;
        }
        .dark .card { 
            background: #1f2937; 
            border-color: #374151;
        }
        .dark .card-header {
            background: #111827;
            border-color: #374151;
            color: #f9fafb;
        }
        
        /* ERPNext Status Badges */
        .badge { 
            padding: 4px 12px; 
            border-radius: 12px; 
            font-size: 12px; 
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .badge-draft { background: #fef3c7; color: #92400e; }
        .badge-submitted { background: #dbeafe; color: #1e40af; }
        .badge-approved { background: #d1fae5; color: #065f46; }
        .badge-paid { background: #d1fae5; color: #065f46; }
        .badge-unpaid { background: #fee2e2; color: #991b1b; }
        .badge-cancelled { background: #f3f4f6; color: #6b7280; }
        .badge-overdue { background: #fee2e2; color: #991b1b; }
        .badge-active { background: #d1fae5; color: #065f46; }
        .badge-inactive { background: #f3f4f6; color: #6b7280; }
        
        /* ERPNext Buttons */
        .btn { 
            display: inline-flex; 
            align-items: center; 
            justify-content: center;
            padding: 8px 16px; 
            border-radius: var(--border-radius); 
            font-weight: 500;
            font-size: 13px;
            transition: all 0.2s ease; 
            cursor: pointer;
            border: 1px solid transparent;
            gap: 6px;
        }
        .btn-primary { 
            background: var(--primary); 
            color: white;
            border-color: var(--primary);
        }
        .btn-primary:hover { 
            background: var(--primary-dark); 
            border-color: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: var(--shadow-md);
        }
        .btn-secondary { 
            background: white; 
            color: var(--gray-700);
            border-color: var(--gray-300);
        }
        .btn-secondary:hover { 
            background: var(--gray-50); 
            border-color: var(--gray-400);
        }
        .btn-success { 
            background: var(--success); 
            color: white;
            border-color: var(--success);
        }
        .btn-success:hover { 
            background: #218838; 
            border-color: #218838;
        }
        .btn-danger { 
            background: var(--danger); 
            color: white;
            border-color: var(--danger);
        }
        .btn-danger:hover { 
            background: #c82333; 
            border-color: #c82333;
        }
        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
        }
        .btn-lg {
            padding: 12px 24px;
            font-size: 15px;
        }
        
        /* ERPNext Tables */
        .data-table { 
            width: 100%; 
            border-collapse: separate;
            border-spacing: 0;
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            border: 1px solid var(--gray-200);
        }
        .data-table th { 
            background: var(--gray-50); 
            text-align: left; 
            padding: 12px 16px;
            font-size: 12px; 
            font-weight: 600; 
            color: var(--gray-600); 
            text-transform: uppercase;
            letter-spacing: 0.5px; 
            border-bottom: 2px solid var(--gray-200);
            white-space: nowrap;
        }
        .data-table td { 
            padding: 14px 16px; 
            border-bottom: 1px solid var(--gray-100); 
            color: var(--gray-800);
            font-size: 13px;
        }
        .data-table tbody tr {
            transition: background 0.15s ease;
        }
        .data-table tbody tr:hover { 
            background: var(--gray-50); 
        }
        .data-table tbody tr:last-child td {
            border-bottom: none;
        }
        .dark .data-table { 
            background: #1f2937;
            border-color: #374151;
        }
        .dark .data-table th { 
            background: #111827; 
            color: #9ca3af; 
            border-color: #374151; 
        }
        .dark .data-table td { 
            border-color: #374151; 
            color: #e5e7eb; 
        }
        .dark .data-table tbody tr:hover td { 
            background: #374151; 
        }
        
        /* ERPNext Form Inputs */
        .form-input {
            width: 100%; 
            padding: 10px 14px; 
            border: 1px solid var(--gray-300);
            border-radius: var(--border-radius); 
            font-size: 14px; 
            transition: all 0.2s ease;
            background: white;
            color: var(--gray-800);
        }
        .form-input:focus { 
            outline: none; 
            border-color: var(--primary); 
            box-shadow: 0 0 0 3px rgba(36, 144, 239, 0.1);
        }
        .form-input:disabled {
            background: var(--gray-100);
            color: var(--gray-500);
            cursor: not-allowed;
        }
        .form-label { 
            display: block; 
            margin-bottom: 6px; 
            font-size: 13px;
            font-weight: 500; 
            color: var(--gray-700);
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-select {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--gray-300);
            border-radius: var(--border-radius);
            font-size: 14px;
            background: white;
            color: var(--gray-800);
            cursor: pointer;
        }
        .form-select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(36, 144, 239, 0.1);
        }
        .form-textarea {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--gray-300);
            border-radius: var(--border-radius);
            font-size: 14px;
            min-height: 100px;
            resize: vertical;
            font-family: inherit;
        }
        .form-textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(36, 144, 239, 0.1);
        }
        
        /* ERPNext Page Header */
        .page-header {
            background: white;
            border-bottom: 1px solid var(--gray-200);
            padding: 20px 24px;
            margin: -24px -24px 24px -24px;
        }
        .page-title {
            font-size: 20px;
            font-weight: 600;
            color: var(--gray-900);
            margin: 0;
        }
        .page-subtitle {
            font-size: 13px;
            color: var(--gray-500);
            margin-top: 4px;
        }
        
        /* ERPNext Stat Cards */
        .stat-card {
            background: white; 
            border-radius: var(--border-radius); 
            padding: 20px;
            box-shadow: var(--shadow);
            border: 1px solid var(--gray-200);
            transition: all 0.2s ease;
        }
        .stat-card:hover {
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
        }
        .stat-card .stat-value { 
            font-size: 28px; 
            font-weight: 700; 
            color: var(--gray-900);
            line-height: 1.2;
        }
        .stat-card .stat-label { 
            font-size: 13px; 
            color: var(--gray-500); 
            margin-top: 8px;
            font-weight: 500;
        }
        .stat-card .stat-change { 
            font-size: 12px; 
            margin-top: 8px;
            font-weight: 500;
        }
        .stat-card .stat-change.positive { color: var(--success); }
        .stat-card .stat-change.negative { color: var(--danger); }
        
        /* ERPNext Alert Messages */
        .alert {
            padding: 12px 16px;
            border-radius: var(--border-radius);
            border: 1px solid;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13px;
        }
        .alert-success {
            background: #d1fae5;
            border-color: #10b981;
            color: #065f46;
        }
        .alert-danger {
            background: #fee2e2;
            border-color: #ef4444;
            color: #991b1b;
        }
        .alert-info {
            background: #dbeafe;
            border-color: #3b82f6;
            color: #1e40af;
        }
        .alert-warning {
            background: #fef3c7;
            border-color: #f59e0b;
            color: #92400e;
        }
        
        /* ERPNext Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--gray-500);
        }
        .empty-state svg {
            width: 64px;
            height: 64px;
            margin: 0 auto 16px;
            opacity: 0.5;
        }
        .empty-state h3 {
            font-size: 16px;
            font-weight: 600;
            color: var(--gray-700);
            margin-bottom: 8px;
        }
        .empty-state p {
            font-size: 14px;
            color: var(--gray-500);
        }
        
        /* ERPNext Loading Spinner */
        .spinner {
            border: 3px solid var(--gray-200);
            border-top-color: var(--primary);
            border-radius: 50%;
            width: 24px;
            height: 24px;
            animation: spin 0.8s linear infinite;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        /* ERPNext Tooltip */
        .tooltip {
            position: relative;
        }
        .tooltip:hover::after {
            content: attr(data-tooltip);
            position: absolute;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%);
            padding: 6px 10px;
            background: var(--gray-900);
            color: white;
            font-size: 12px;
            border-radius: 4px;
            white-space: nowrap;
            margin-bottom: 8px;
            z-index: 1000;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            .sidebar.open {
                transform: translateX(0);
            }
        }
    </style>
    @stack('styles')
</head>
<body class="antialiased bg-slate-100 dark:bg-slate-900">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="sidebar w-64 fixed h-full overflow-y-auto z-50">
            <!-- Logo -->
            <div class="px-5 py-5 border-b border-white/10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-blue-600 flex items-center justify-center">
                        <span class="text-white font-bold text-lg">N</span>
                    </div>
                    <div>
                        <h1 class="text-white font-bold text-lg">Najah ERP</h1>
                        <p class="text-slate-400 text-xs">Max Pro Edition</p>
                    </div>
                </div>
            </div>
            
            <!-- Navigation -->
            <nav class="py-4">
                <!-- Dashboard -->
                <a href="{{ route('dashboard') }}" class="sidebar-link flex items-center gap-3 px-5 py-2.5 text-slate-300 {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z" />
                    </svg>
                    <span class="text-sm font-medium">Dashboard</span>
                </a>

                @module('stock')
                <!-- Stock Module -->
                <div class="sidebar-section mt-3" x-data="{ open: {{ request()->is('items*', 'item-groups*', 'warehouses*', 'stock-entry*') ? 'true' : 'false' }} }">
                    <div @click="open = !open" class="module-header flex items-center justify-between px-5 py-2.5 text-slate-400">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                            <span class="text-xs font-semibold uppercase tracking-wider">Stock</span>
                        </div>
                        <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                    <div class="module-content" :class="{ 'open': open }">
                        <a href="{{ route('items.index') }}" class="sidebar-link flex items-center gap-3 pl-12 pr-5 py-2 text-slate-300 text-sm {{ request()->routeIs('items.*') ? 'active' : '' }}">Item</a>
                        <a href="{{ route('item-groups.index') }}" class="sidebar-link flex items-center gap-3 pl-12 pr-5 py-2 text-slate-300 text-sm {{ request()->routeIs('item-groups.*') ? 'active' : '' }}">Item Group</a>
                        <a href="{{ route('warehouses.index') }}" class="sidebar-link flex items-center gap-3 pl-12 pr-5 py-2 text-slate-300 text-sm {{ request()->routeIs('warehouses.*') ? 'active' : '' }}">Warehouse</a>
                        <a href="{{ route('stock-entry.index') }}" class="sidebar-link flex items-center gap-3 pl-12 pr-5 py-2 text-slate-300 text-sm {{ request()->routeIs('stock-entry.*') ? 'active' : '' }}">Stock Entry</a>
                        <a href="{{ route('stock-ledger.index') }}" class="sidebar-link flex items-center gap-3 pl-12 pr-5 py-2 text-slate-300 text-sm {{ request()->routeIs('stock-ledger.*') ? 'active' : '' }}">Stock Ledger</a>
                    </div>
                </div>
                @endmodule
                
                @module('selling')
                <!-- Selling Module -->
                <div class="sidebar-section" x-data="{ open: {{ request()->is('customers*', 'sales-order*', 'sales-invoice*', 'quotation*') ? 'true' : 'false' }} }">
                    <div @click="open = !open" class="module-header flex items-center justify-between px-5 py-2.5 text-slate-400">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                            <span class="text-xs font-semibold uppercase tracking-wider">Selling</span>
                        </div>
                        <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                    <div class="module-content" :class="{ 'open': open }">
                        <a href="{{ route('customers.index') }}" class="sidebar-link flex items-center gap-3 pl-12 pr-5 py-2 text-slate-300 text-sm {{ request()->routeIs('customers.*') ? 'active' : '' }}">Customer</a>
                        <a href="{{ route('quotations.index') }}" class="sidebar-link flex items-center gap-3 pl-12 pr-5 py-2 text-slate-300 text-sm {{ request()->routeIs('quotations.*') ? 'active' : '' }}">Quotation</a>
                        <a href="{{ route('sales-orders.index') }}" class="sidebar-link flex items-center gap-3 pl-12 pr-5 py-2 text-slate-300 text-sm {{ request()->routeIs('sales-orders.*') ? 'active' : '' }}">Sales Order</a>
                        <a href="{{ route('sales-invoices.index') }}" class="sidebar-link flex items-center gap-3 pl-12 pr-5 py-2 text-slate-300 text-sm {{ request()->routeIs('sales-invoices.*') ? 'active' : '' }}">Sales Invoice</a>
                        <a href="{{ route('payment-entry.index') }}?party_type=Customer" class="sidebar-link flex items-center gap-3 pl-12 pr-5 py-2 text-slate-300 text-sm">Payment Entry</a>
                    </div>
                </div>
                @endmodule

                @module('buying')
                <!-- Buying Module -->
                <div class="sidebar-section" x-data="{ open: {{ request()->is('suppliers*', 'purchase-order*', 'purchase-invoice*') ? 'true' : 'false' }} }">
                    <div @click="open = !open" class="module-header flex items-center justify-between px-5 py-2.5 text-slate-400">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <span class="text-xs font-semibold uppercase tracking-wider">Buying</span>
                        </div>
                        <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                    <div class="module-content" :class="{ 'open': open }">
                        <a href="{{ route('suppliers.index') }}" class="sidebar-link flex items-center gap-3 pl-12 pr-5 py-2 text-slate-300 text-sm {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">Supplier</a>
                        <a href="{{ route('purchase-orders.index') }}" class="sidebar-link flex items-center gap-3 pl-12 pr-5 py-2 text-slate-300 text-sm {{ request()->routeIs('purchase-orders.*') ? 'active' : '' }}">Purchase Order</a>
                        <a href="{{ route('purchase-invoices.index') }}" class="sidebar-link flex items-center gap-3 pl-12 pr-5 py-2 text-slate-300 text-sm {{ request()->routeIs('purchase-invoices.*') ? 'active' : '' }}">Purchase Invoice</a>
                        <a href="{{ route('payment-entry.index') }}?party_type=Supplier" class="sidebar-link flex items-center gap-3 pl-12 pr-5 py-2 text-slate-300 text-sm">Payment Entry</a>
                    </div>
                </div>
                @endmodule
                
                @module('accounts')
                <!-- Accounts Module -->
                <div class="sidebar-section" x-data="{ open: {{ request()->is('accounts*', 'journal-entry*', 'payment-entry*', 'gl-entry*') ? 'true' : 'false' }} }">
                    <div @click="open = !open" class="module-header flex items-center justify-between px-5 py-2.5 text-slate-400">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                            <span class="text-xs font-semibold uppercase tracking-wider">Accounts</span>
                        </div>
                        <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                    <div class="module-content" :class="{ 'open': open }">
                        <a href="{{ route('accounts.index') }}" class="sidebar-link flex items-center gap-3 pl-12 pr-5 py-2 text-slate-300 text-sm {{ request()->routeIs('accounts.*') ? 'active' : '' }}">Chart of Accounts</a>
                        <a href="{{ route('journal-entry.index') }}" class="sidebar-link flex items-center gap-3 pl-12 pr-5 py-2 text-slate-300 text-sm {{ request()->routeIs('journal-entry.*') ? 'active' : '' }}">Journal Entry</a>
                        <a href="{{ route('payment-entry.index') }}" class="sidebar-link flex items-center gap-3 pl-12 pr-5 py-2 text-slate-300 text-sm {{ request()->routeIs('payment-entry.*') ? 'active' : '' }}">Payment Entry</a>
                        <a href="{{ route('gl-entry.index') }}" class="sidebar-link flex items-center gap-3 pl-12 pr-5 py-2 text-slate-300 text-sm {{ request()->routeIs('gl-entry.*') ? 'active' : '' }}">General Ledger</a>
                    </div>
                </div>
                @endmodule
                
                @module('reports')
                <!-- Reports Module -->
                <div class="sidebar-section" x-data="{ open: {{ request()->is('reports*') ? 'true' : 'false' }} }">
                    <div @click="open = !open" class="module-header flex items-center justify-between px-5 py-2.5 text-slate-400">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span class="text-xs font-semibold uppercase tracking-wider">Reports</span>
                        </div>
                        <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                    <div class="module-content" :class="{ 'open': open }">
                        <a href="{{ route('reports.profit-loss') }}" class="sidebar-link flex items-center gap-3 pl-12 pr-5 py-2 text-slate-300 text-sm {{ request()->routeIs('reports.profit-loss') ? 'active' : '' }}">Profit & Loss</a>
                        <a href="{{ route('reports.balance-sheet') }}" class="sidebar-link flex items-center gap-3 pl-12 pr-5 py-2 text-slate-300 text-sm {{ request()->routeIs('reports.balance-sheet') ? 'active' : '' }}">Balance Sheet</a>
                        <a href="{{ route('reports.trial-balance') }}" class="sidebar-link flex items-center gap-3 pl-12 pr-5 py-2 text-slate-300 text-sm {{ request()->routeIs('reports.trial-balance') ? 'active' : '' }}">Trial Balance</a>
                        <a href="{{ route('reports.accounts-receivable') }}" class="sidebar-link flex items-center gap-3 pl-12 pr-5 py-2 text-slate-300 text-sm {{ request()->routeIs('reports.accounts-receivable') ? 'active' : '' }}">Accounts Receivable</a>
                        <a href="{{ route('reports.accounts-payable') }}" class="sidebar-link flex items-center gap-3 pl-12 pr-5 py-2 text-slate-300 text-sm {{ request()->routeIs('reports.accounts-payable') ? 'active' : '' }}">Accounts Payable</a>
                        <a href="{{ route('reports.stock-balance') }}" class="sidebar-link flex items-center gap-3 pl-12 pr-5 py-2 text-slate-300 text-sm {{ request()->routeIs('reports.stock-balance') ? 'active' : '' }}">Stock Balance</a>
                    </div>
                </div>
                @endmodule
                
                @module('hrm')
                <!-- HRM Module -->
                <div class="sidebar-section" x-data="{ open: {{ request()->is('employees*', 'departments*', 'attendance*', 'leaves*', 'salary-slips*') ? 'true' : 'false' }} }">
                    <div @click="open = !open" class="module-header flex items-center justify-between px-5 py-2.5 text-slate-400">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                            <span class="text-xs font-semibold uppercase tracking-wider">HRM</span>
                        </div>
                        <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                    <div class="module-content" :class="{ 'open': open }">
                        <a href="{{ route('employees.index') }}" class="sidebar-link flex items-center gap-3 pl-12 pr-5 py-2 text-slate-300 text-sm {{ request()->routeIs('employees.*') ? 'active' : '' }}">Employee</a>
                        <a href="{{ route('departments.index') }}" class="sidebar-link flex items-center gap-3 pl-12 pr-5 py-2 text-slate-300 text-sm {{ request()->routeIs('departments.*') ? 'active' : '' }}">Department</a>
                        <a href="{{ route('attendance.index') }}" class="sidebar-link flex items-center gap-3 pl-12 pr-5 py-2 text-slate-300 text-sm {{ request()->routeIs('attendance.*') ? 'active' : '' }}">Attendance</a>
                        <a href="{{ route('leaves.index') }}" class="sidebar-link flex items-center gap-3 pl-12 pr-5 py-2 text-slate-300 text-sm {{ request()->routeIs('leaves.*') ? 'active' : '' }}">Leave</a>
                        <a href="{{ route('salary-slips.index') }}" class="sidebar-link flex items-center gap-3 pl-12 pr-5 py-2 text-slate-300 text-sm {{ request()->routeIs('salary-slips.*') ? 'active' : '' }}">Salary Slip</a>
                    </div>
                </div>
                @endmodule

                @module('crm')
                <!-- CRM Module -->
                <div class="sidebar-section" x-data="{ open: {{ request()->is('leads*', 'opportunities*', 'campaigns*') ? 'true' : 'false' }} }">
                    <div @click="open = !open" class="module-header flex items-center justify-between px-5 py-2.5 text-slate-400">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                            <span class="text-xs font-semibold uppercase tracking-wider">CRM</span>
                        </div>
                        <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                    <div class="module-content" :class="{ 'open': open }">
                        <a href="{{ route('leads.index') }}" class="sidebar-link flex items-center gap-3 pl-12 pr-5 py-2 text-slate-300 text-sm {{ request()->routeIs('leads.*') ? 'active' : '' }}">Lead</a>
                        <a href="{{ route('opportunities.index') }}" class="sidebar-link flex items-center gap-3 pl-12 pr-5 py-2 text-slate-300 text-sm {{ request()->routeIs('opportunities.*') ? 'active' : '' }}">Opportunity</a>
                        <a href="{{ route('campaigns.index') }}" class="sidebar-link flex items-center gap-3 pl-12 pr-5 py-2 text-slate-300 text-sm {{ request()->routeIs('campaigns.*') ? 'active' : '' }}">Campaign</a>
                    </div>
                </div>
                @endmodule

                @module('projects')
                <!-- Project Management Module -->
                <div class="sidebar-section" x-data="{ open: {{ request()->is('projects*', 'project-tasks*', 'time-logs*') ? 'true' : 'false' }} }">
                    <div @click="open = !open" class="module-header flex items-center justify-between px-5 py-2.5 text-slate-400">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                            </svg>
                            <span class="text-xs font-semibold uppercase tracking-wider">Project</span>
                        </div>
                        <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                    <div class="module-content" :class="{ 'open': open }">
                        <a href="{{ route('projects.index') }}" class="sidebar-link flex items-center gap-3 pl-12 pr-5 py-2 text-slate-300 text-sm {{ request()->routeIs('projects.*') ? 'active' : '' }}">Project</a>
                        <a href="{{ route('project-tasks.index') }}" class="sidebar-link flex items-center gap-3 pl-12 pr-5 py-2 text-slate-300 text-sm {{ request()->routeIs('project-tasks.*') ? 'active' : '' }}">Task</a>
                        <a href="{{ route('time-logs.index') }}" class="sidebar-link flex items-center gap-3 pl-12 pr-5 py-2 text-slate-300 text-sm {{ request()->routeIs('time-logs.*') ? 'active' : '' }}">Time Log</a>
                    </div>
                </div>
                @endmodule

                @module('website')
                <!-- Website/E-commerce Module -->
                <div class="sidebar-section" x-data="{ open: {{ request()->is('web-products*', 'web-orders*') ? 'true' : 'false' }} }">
                    <div @click="open = !open" class="module-header flex items-center justify-between px-5 py-2.5 text-slate-400">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                            </svg>
                            <span class="text-xs font-semibold uppercase tracking-wider">Website</span>
                        </div>
                        <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                    <div class="module-content" :class="{ 'open': open }">
                        <a href="{{ route('web-products.index') }}" class="sidebar-link flex items-center gap-3 pl-12 pr-5 py-2 text-slate-300 text-sm {{ request()->routeIs('web-products.*') ? 'active' : '' }}">Web Product</a>
                        <a href="{{ route('web-orders.index') }}" class="sidebar-link flex items-center gap-3 pl-12 pr-5 py-2 text-slate-300 text-sm {{ request()->routeIs('web-orders.*') ? 'active' : '' }}">Web Order</a>
                    </div>
                </div>
                @endmodule
                
                <!-- Setup Module -->
                <div class="sidebar-section" x-data="{ open: {{ request()->is('settings*', 'company*', 'users*') ? 'true' : 'false' }} }">
                    <div @click="open = !open" class="module-header flex items-center justify-between px-5 py-2.5 text-slate-400">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span class="text-xs font-semibold uppercase tracking-wider">Setup</span>
                        </div>
                        <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                    <div class="module-content" :class="{ 'open': open }">
                        <a href="{{ route('companies.index') }}" class="sidebar-link flex items-center gap-3 pl-12 pr-5 py-2 text-slate-300 text-sm {{ request()->routeIs('companies.*') ? 'active' : '' }}">Company</a>
                        <a href="{{ route('settings.index') }}" class="sidebar-link flex items-center gap-3 pl-12 pr-5 py-2 text-slate-300 text-sm {{ request()->routeIs('settings.*') ? 'active' : '' }}">Settings</a>
                    </div>
                </div>
            </nav>
            
            <!-- User Menu -->
            <div class="absolute bottom-0 w-full p-4 border-t border-white/10 bg-slate-900/50">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-blue-600 flex items-center justify-center text-white font-semibold text-sm">
                            {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                        </div>
                        <div class="overflow-hidden">
                            <p class="text-sm font-medium text-white truncate">{{ Auth::user()->name ?? 'User' }}</p>
                            <p class="text-xs text-slate-400 truncate">{{ Auth::user()->email ?? '' }}</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="p-2 text-slate-400 hover:text-white hover:bg-white/10 rounded-lg transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>
        
        <!-- Main Content -->
        <div class="flex-1 ml-64">
            <!-- Top Header -->
            <header class="bg-white dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700 sticky top-0 z-40">
                <div class="px-6 py-4 flex justify-between items-center">
                    <div>
                        <h1 class="text-xl font-semibold text-slate-900 dark:text-white">@yield('page-title', 'Dashboard')</h1>
                        @hasSection('breadcrumb')
                            <nav class="flex items-center gap-2 text-sm text-slate-500 mt-1">
                                <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Home</a>
                                <span>/</span>
                                @yield('breadcrumb')
                            </nav>
                        @endif
                    </div>
                    <div class="flex items-center gap-4">
                        @yield('header-actions')
                    </div>
                </div>
            </header>
            
            <!-- Page Content -->
            <main class="p-6">
                <!-- Flash Messages -->
                @if(session('success'))
                    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-lg flex items-center gap-3" role="alert">
                        <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg flex items-center gap-3" role="alert">
                        <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif
                
                @if($errors->any())
                    <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg" role="alert">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                @yield('content')
            </main>
        </div>
    </div>
    
    <!-- Alpine.js for interactivity -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- CSRF Token Handling Script -->
    <script>
        // Ensure CSRF token is always up to date in forms
        document.addEventListener('DOMContentLoaded', function() {
            const token = document.querySelector('meta[name="csrf-token"]');
            if (token && window.axios) {
                window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
            }
            
            // Update all forms with latest CSRF token
            const forms = document.querySelectorAll('form');
            forms.forEach(function(form) {
                const csrfInput = form.querySelector('input[name="_token"]');
                if (csrfInput && token) {
                    csrfInput.value = token.content;
                }
            });
        });

        // Update CSRF token on form submit
        document.addEventListener('submit', function(e) {
            const form = e.target;
            if (form.tagName === 'FORM') {
                const token = document.querySelector('meta[name="csrf-token"]');
                if (token) {
                    const csrfInput = form.querySelector('input[name="_token"]');
                    if (csrfInput) {
                        csrfInput.value = token.content;
                    }
                }
            }
        });
    </script>
    
    @stack('scripts')
</body>
</html>
