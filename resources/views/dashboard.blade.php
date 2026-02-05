@extends('layouts.app-sidebar')

@section('title', 'Dashboard')
@section('page-title', 'Home')

@push('styles')
<style>
    /* ERPNext Dashboard Styles */
    .workspace-sidebar {
        background: #f4f5f6;
        border-right: 1px solid #d1d8dd;
    }
    
    .shortcut-widget {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
        gap: 12px;
    }
    
    .shortcut-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 16px 12px;
        background: white;
        border: 1px solid #e2e6e9;
        border-radius: 8px;
        text-decoration: none;
        transition: all 0.2s ease;
        cursor: pointer;
    }
    
    .shortcut-item:hover {
        border-color: #2490ef;
        box-shadow: 0 4px 12px rgba(36, 144, 239, 0.15);
        transform: translateY(-2px);
    }
    
    .shortcut-icon {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 8px;
    }
    
    .shortcut-label {
        font-size: 12px;
        font-weight: 500;
        color: #36414c;
        text-align: center;
        line-height: 1.3;
    }
    
    .number-card {
        background: white;
        border: 1px solid #e2e6e9;
        border-radius: 8px;
        padding: 20px;
        transition: all 0.2s ease;
    }
    
    .number-card:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    
    .number-card-value {
        font-size: 28px;
        font-weight: 700;
        color: #36414c;
        line-height: 1.2;
    }
    
    .number-card-label {
        font-size: 13px;
        color: #8d99a6;
        margin-top: 4px;
        font-weight: 500;
    }
    
    .number-card-footer {
        margin-top: 12px;
        padding-top: 12px;
        border-top: 1px solid #f0f4f7;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .trend-up { color: #28a745; }
    .trend-down { color: #dc3545; }
    
    .section-title {
        font-size: 13px;
        font-weight: 600;
        color: #8d99a6;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .quick-list {
        background: white;
        border: 1px solid #e2e6e9;
        border-radius: 8px;
        overflow: hidden;
    }
    
    .quick-list-header {
        padding: 14px 16px;
        background: #f8f9fa;
        border-bottom: 1px solid #e2e6e9;
        font-weight: 600;
        font-size: 14px;
        color: #36414c;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    
    .quick-list-item {
        padding: 12px 16px;
        border-bottom: 1px solid #f0f4f7;
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: background 0.15s ease;
    }
    
    .quick-list-item:last-child {
        border-bottom: none;
    }
    
    .quick-list-item:hover {
        background: #f8f9fa;
    }
    
    .status-indicator {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 8px;
    }
    
    .status-draft { background: #ffc107; }
    .status-submitted { background: #2490ef; }
    .status-paid { background: #28a745; }
    .status-unpaid { background: #dc3545; }
    .status-overdue { background: #dc3545; }
    
    .chart-container {
        background: white;
        border: 1px solid #e2e6e9;
        border-radius: 8px;
        padding: 20px;
    }
    
    .chart-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
    }
    
    .chart-title {
        font-size: 15px;
        font-weight: 600;
        color: #36414c;
    }
    
    .chart-period {
        font-size: 12px;
        color: #8d99a6;
        background: #f4f5f6;
        padding: 4px 10px;
        border-radius: 4px;
    }
    
    .activity-timeline {
        position: relative;
        padding-left: 24px;
    }
    
    .activity-timeline::before {
        content: '';
        position: absolute;
        left: 7px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #e2e6e9;
    }
    
    .activity-item {
        position: relative;
        padding-bottom: 20px;
    }
    
    .activity-item::before {
        content: '';
        position: absolute;
        left: -20px;
        top: 4px;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: #2490ef;
        border: 2px solid white;
        box-shadow: 0 0 0 2px #e2e6e9;
    }
    
    .activity-content {
        font-size: 13px;
        color: #36414c;
    }
    
    .activity-time {
        font-size: 11px;
        color: #8d99a6;
        margin-top: 4px;
    }
    
    .module-card {
        background: white;
        border: 1px solid #e2e6e9;
        border-radius: 8px;
        padding: 20px;
        display: flex;
        align-items: flex-start;
        gap: 16px;
        transition: all 0.2s ease;
        text-decoration: none;
    }
    
    .module-card:hover {
        border-color: #2490ef;
        box-shadow: 0 4px 12px rgba(36, 144, 239, 0.12);
    }
    
    .module-icon {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    
    .module-info h4 {
        font-size: 15px;
        font-weight: 600;
        color: #36414c;
        margin-bottom: 4px;
    }
    
    .module-info p {
        font-size: 12px;
        color: #8d99a6;
        line-height: 1.4;
    }
    
    .onboarding-progress {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 12px;
        padding: 24px;
        color: white;
        position: relative;
        overflow: hidden;
    }
    
    .onboarding-progress::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 200px;
        height: 200px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
    }
    
    .progress-bar-container {
        background: rgba(255,255,255,0.2);
        border-radius: 10px;
        height: 8px;
        margin-top: 16px;
        overflow: hidden;
    }
    
    .progress-bar-fill {
        height: 100%;
        background: white;
        border-radius: 10px;
        transition: width 0.5s ease;
    }
    
    .calendar-widget {
        background: white;
        border: 1px solid #e2e6e9;
        border-radius: 8px;
        overflow: hidden;
    }
    
    .calendar-header {
        background: #2490ef;
        color: white;
        padding: 16px;
        text-align: center;
    }
    
    .calendar-day {
        font-size: 36px;
        font-weight: 700;
        line-height: 1;
    }
    
    .calendar-month {
        font-size: 14px;
        margin-top: 4px;
        opacity: 0.9;
    }
    
    .upcoming-events {
        padding: 16px;
    }
    
    .event-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 0;
        border-bottom: 1px solid #f0f4f7;
    }
    
    .event-item:last-child {
        border-bottom: none;
    }
    
    .event-time {
        font-size: 11px;
        color: #8d99a6;
        min-width: 50px;
    }
    
    .event-title {
        font-size: 13px;
        color: #36414c;
    }
</style>
@endpush

@section('content')
<div class="space-y-6">
    <!-- Welcome Banner -->
    <div class="onboarding-progress">
        <div class="relative z-10">
            <div class="flex items-center justify-between">
<div>
                    <h2 class="text-2xl font-bold">Welcome back, {{ Auth::user()->name }}!</h2>
                    <p class="text-white/80 mt-1">Here's what's happening with your business today.</p>
                </div>
                <div class="text-right hidden md:block">
                    <p class="text-white/70 text-sm">Today</p>
                    <p class="text-lg font-semibold">{{ now()->format('l, F j, Y') }}</p>
                </div>
                            </div>
            <div class="mt-4 flex items-center gap-4">
                <a href="{{ route('sales-invoices.create') }}" class="inline-flex items-center gap-2 bg-white/20 hover:bg-white/30 px-4 py-2 rounded-lg text-sm font-medium transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    New Invoice
                </a>
                <a href="{{ route('items.create') }}" class="inline-flex items-center gap-2 bg-white/20 hover:bg-white/30 px-4 py-2 rounded-lg text-sm font-medium transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    New Item
                </a>
                            </div>
                        </div>
    </div>

    <!-- Number Cards Row -->
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
        <div class="number-card">
            <div class="flex items-center justify-between">
                <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
            </div>
            <div class="number-card-value mt-3">{{ number_format($stats['total_customers'] ?? 0) }}</div>
            <div class="number-card-label">Customers</div>
            <div class="number-card-footer">
                <a href="{{ route('customers.index') }}" class="text-xs text-blue-600 hover:underline">View all →</a>
            </div>
        </div>

        <div class="number-card">
            <div class="flex items-center justify-between">
                <div class="w-10 h-10 rounded-lg bg-green-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
            </div>
            <div class="number-card-value mt-3">{{ number_format($stats['total_suppliers'] ?? 0) }}</div>
            <div class="number-card-label">Suppliers</div>
            <div class="number-card-footer">
                <a href="{{ route('suppliers.index') }}" class="text-xs text-green-600 hover:underline">View all →</a>
            </div>
        </div>

        <div class="number-card">
            <div class="flex items-center justify-between">
                <div class="w-10 h-10 rounded-lg bg-purple-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
            </div>
            <div class="number-card-value mt-3">{{ number_format($stats['total_items'] ?? 0) }}</div>
            <div class="number-card-label">Items</div>
            <div class="number-card-footer">
                <a href="{{ route('items.index') }}" class="text-xs text-purple-600 hover:underline">View all →</a>
            </div>
        </div>

        <div class="number-card">
            <div class="flex items-center justify-between">
                <div class="w-10 h-10 rounded-lg bg-amber-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <div class="number-card-value mt-3">৳{{ number_format($stats['total_sales'] ?? 0, 0) }}</div>
            <div class="number-card-label">Total Sales</div>
            <div class="number-card-footer">
                <span class="text-xs trend-up flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                    12% vs last month
                </span>
            </div>
        </div>

        <div class="number-card">
            <div class="flex items-center justify-between">
                <div class="w-10 h-10 rounded-lg bg-rose-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
            </div>
            <div class="number-card-value mt-3">৳{{ number_format($stats['total_purchases'] ?? 0, 0) }}</div>
            <div class="number-card-label">Total Purchases</div>
            <div class="number-card-footer">
                <a href="{{ route('purchase-invoices.index') }}" class="text-xs text-rose-600 hover:underline">View all →</a>
                    </div>
                </div>

        <div class="number-card">
            <div class="flex items-center justify-between">
                <div class="w-10 h-10 rounded-lg bg-teal-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                </div>
                            </div>
            <div class="number-card-value mt-3">{{ number_format($stats['total_accounts'] ?? 0) }}</div>
            <div class="number-card-label">Accounts</div>
            <div class="number-card-footer">
                <a href="{{ route('accounts.index') }}" class="text-xs text-teal-600 hover:underline">Chart of Accounts →</a>
                            </div>
                        </div>
                    </div>

    <!-- Shortcuts Section -->
    <div>
        <h3 class="section-title">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            Your Shortcuts
        </h3>
        <div class="shortcut-widget">
            <a href="{{ route('sales-invoices.create') }}" class="shortcut-item">
                <div class="shortcut-icon bg-blue-100">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <span class="shortcut-label">Sales Invoice</span>
            </a>

            <a href="{{ route('purchase-invoices.create') }}" class="shortcut-item">
                <div class="shortcut-icon bg-green-100">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <span class="shortcut-label">Purchase Invoice</span>
            </a>

            <a href="{{ route('customers.create') }}" class="shortcut-item">
                <div class="shortcut-icon bg-purple-100">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                </div>
                <span class="shortcut-label">New Customer</span>
            </a>

            <a href="{{ route('items.create') }}" class="shortcut-item">
                <div class="shortcut-icon bg-amber-100">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                </div>
                <span class="shortcut-label">New Item</span>
            </a>

            <a href="{{ route('stock-entry.create') }}" class="shortcut-item">
                <div class="shortcut-icon bg-teal-100">
                    <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"/></svg>
                </div>
                <span class="shortcut-label">Stock Entry</span>
            </a>

            <a href="{{ route('payment-entry.create') }}" class="shortcut-item">
                <div class="shortcut-icon bg-rose-100">
                    <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <span class="shortcut-label">Payment Entry</span>
            </a>

            <a href="{{ route('journal-entry.create') }}" class="shortcut-item">
                <div class="shortcut-icon bg-indigo-100">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                </div>
                <span class="shortcut-label">Journal Entry</span>
            </a>

            <a href="{{ route('quotations.create') }}" class="shortcut-item">
                <div class="shortcut-icon bg-cyan-100">
                    <svg class="w-5 h-5 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            </div>
                <span class="shortcut-label">Quotation</span>
            </a>
                            </div>
    </div>

    <!-- Charts and Lists Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Sales Chart -->
        <div class="lg:col-span-2 chart-container">
            <div class="chart-header">
                <h3 class="chart-title">Sales Trend</h3>
                <span class="chart-period">Last 7 Days</span>
            </div>
            <canvas id="salesChart" height="120"></canvas>
        </div>

        <!-- Calendar Widget -->
        <div class="calendar-widget">
            <div class="calendar-header">
                <div class="calendar-day">{{ now()->format('d') }}</div>
                <div class="calendar-month">{{ now()->format('F Y') }}</div>
            </div>
            <div class="upcoming-events">
                <h4 class="text-sm font-semibold text-gray-700 mb-3">Upcoming</h4>
                @if(($recent_sales ?? collect())->count() > 0)
                    @foreach(($recent_sales ?? collect())->take(3) as $sale)
                    <div class="event-item">
                        <span class="event-time">{{ $sale->created_at->format('H:i') }}</span>
                        <span class="event-title">Invoice {{ $sale->invoice_no }}</span>
                    </div>
                    @endforeach
                @else
                    <p class="text-sm text-gray-500">No upcoming events</p>
                @endif
                        </div>
                    </div>
                </div>

    <!-- Recent Transactions Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Sales -->
        <div class="quick-list">
            <div class="quick-list-header">
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Recent Sales Invoices
                </span>
                <a href="{{ route('sales-invoices.index') }}" class="text-xs text-blue-600 hover:underline">View All</a>
                            </div>
            @forelse($recent_sales ?? [] as $invoice)
                <div class="quick-list-item">
                    <div class="flex items-center gap-3">
                        <span class="status-indicator {{ $invoice->status === 'Paid' ? 'status-paid' : ($invoice->status === 'Cancelled' ? 'status-draft' : 'status-unpaid') }}"></span>
                        <div>
                            <p class="text-sm font-medium text-gray-800">{{ $invoice->invoice_no }}</p>
                            <p class="text-xs text-gray-500">{{ $invoice->customer->customer_name ?? 'N/A' }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-semibold text-gray-800">৳{{ number_format($invoice->total_amount, 0) }}</p>
                        <p class="text-xs text-gray-500">{{ $invoice->created_at->diffForHumans() }}</p>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center">
                    <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <p class="text-gray-500 text-sm">No sales invoices yet</p>
                    <a href="{{ route('sales-invoices.create') }}" class="mt-3 inline-flex items-center gap-1 text-sm text-blue-600 hover:underline">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Create your first invoice
                    </a>
                </div>
            @endforelse
        </div>

        <!-- Recent Purchases -->
        <div class="quick-list">
            <div class="quick-list-header">
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    Recent Purchase Invoices
                </span>
                <a href="{{ route('purchase-invoices.index') }}" class="text-xs text-green-600 hover:underline">View All</a>
            </div>
            @forelse($recent_purchases ?? [] as $invoice)
                <div class="quick-list-item">
                    <div class="flex items-center gap-3">
                        <span class="status-indicator {{ $invoice->status === 'Paid' ? 'status-paid' : ($invoice->status === 'Cancelled' ? 'status-draft' : 'status-unpaid') }}"></span>
                                    <div>
                            <p class="text-sm font-medium text-gray-800">{{ $invoice->invoice_no }}</p>
                            <p class="text-xs text-gray-500">{{ $invoice->supplier->supplier_name ?? 'N/A' }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-semibold text-gray-800">৳{{ number_format($invoice->total_amount, 0) }}</p>
                        <p class="text-xs text-gray-500">{{ $invoice->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                            @empty
                <div class="p-8 text-center">
                    <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <p class="text-gray-500 text-sm">No purchase invoices yet</p>
                    <a href="{{ route('purchase-invoices.create') }}" class="mt-3 inline-flex items-center gap-1 text-sm text-green-600 hover:underline">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Create your first purchase
                    </a>
                </div>
                            @endforelse
                        </div>
    </div>

    <!-- Modules Overview -->
    <div>
        <h3 class="section-title">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
            Modules
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @module('stock')
            <a href="{{ route('items.index') }}" class="module-card">
                <div class="module-icon bg-blue-100">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
                <div class="module-info">
                    <h4>Stock</h4>
                    <p>Items, Warehouses, Stock Entry, Stock Ledger</p>
                </div>
            </a>
            @endmodule

            @module('selling')
            <a href="{{ route('customers.index') }}" class="module-card">
                <div class="module-icon bg-green-100">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </div>
                <div class="module-info">
                    <h4>Selling</h4>
                    <p>Customers, Quotations, Sales Orders, Sales Invoices</p>
                </div>
            </a>
            @endmodule

            @module('buying')
            <a href="{{ route('suppliers.index') }}" class="module-card">
                <div class="module-icon bg-purple-100">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <div class="module-info">
                    <h4>Buying</h4>
                    <p>Suppliers, Purchase Orders, Purchase Invoices</p>
                </div>
            </a>
            @endmodule

            @module('accounts')
            <a href="{{ route('accounts.index') }}" class="module-card">
                <div class="module-icon bg-amber-100">
                    <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                </div>
                <div class="module-info">
                    <h4>Accounts</h4>
                    <p>Chart of Accounts, Journal Entry, Payment Entry, GL</p>
                </div>
            </a>
            @endmodule

            @module('hrm')
            <a href="{{ route('employees.index') }}" class="module-card">
                <div class="module-icon bg-rose-100">
                    <svg class="w-6 h-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div class="module-info">
                    <h4>Human Resources</h4>
                    <p>Employees, Attendance, Leave, Payroll</p>
                </div>
            </a>
            @endmodule

            @module('crm')
            <a href="{{ route('leads.index') }}" class="module-card">
                <div class="module-icon bg-cyan-100">
                    <svg class="w-6 h-6 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
                <div class="module-info">
                    <h4>CRM</h4>
                    <p>Leads, Opportunities, Campaigns</p>
                </div>
            </a>
            @endmodule

            @module('projects')
            <a href="{{ route('projects.index') }}" class="module-card">
                <div class="module-icon bg-indigo-100">
                    <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                </div>
                <div class="module-info">
                    <h4>Projects</h4>
                    <p>Projects, Tasks, Time Logs</p>
                </div>
            </a>
            @endmodule

            @module('reports')
            <a href="{{ route('reports.profit-loss') }}" class="module-card">
                <div class="module-icon bg-teal-100">
                    <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div class="module-info">
                    <h4>Reports</h4>
                    <p>P&L, Balance Sheet, Trial Balance, Stock Reports</p>
                </div>
            </a>
            @endmodule

            <a href="{{ route('settings.index') }}" class="module-card">
                <div class="module-icon bg-gray-100">
                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div class="module-info">
                    <h4>Setup</h4>
                    <p>Company, Settings, Users</p>
                </div>
            </a>
                    </div>
                </div>

    <!-- Quick Reports Row -->
                                    <div>
        <h3 class="section-title">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Quick Reports
        </h3>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            <a href="{{ route('reports.profit-loss') }}" class="number-card text-center hover:border-blue-300">
                <div class="w-10 h-10 mx-auto rounded-lg bg-blue-500 flex items-center justify-center mb-3">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                </div>
                <p class="text-sm font-medium text-gray-800">Profit & Loss</p>
            </a>

            <a href="{{ route('reports.balance-sheet') }}" class="number-card text-center hover:border-green-300">
                <div class="w-10 h-10 mx-auto rounded-lg bg-green-500 flex items-center justify-center mb-3">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                </div>
                <p class="text-sm font-medium text-gray-800">Balance Sheet</p>
            </a>

            <a href="{{ route('reports.trial-balance') }}" class="number-card text-center hover:border-purple-300">
                <div class="w-10 h-10 mx-auto rounded-lg bg-purple-500 flex items-center justify-center mb-3">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/></svg>
                </div>
                <p class="text-sm font-medium text-gray-800">Trial Balance</p>
            </a>

            <a href="{{ route('reports.accounts-receivable') }}" class="number-card text-center hover:border-amber-300">
                <div class="w-10 h-10 mx-auto rounded-lg bg-amber-500 flex items-center justify-center mb-3">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <p class="text-sm font-medium text-gray-800">Receivables</p>
            </a>

            <a href="{{ route('reports.accounts-payable') }}" class="number-card text-center hover:border-rose-300">
                <div class="w-10 h-10 mx-auto rounded-lg bg-rose-500 flex items-center justify-center mb-3">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                </div>
                <p class="text-sm font-medium text-gray-800">Payables</p>
            </a>

            <a href="{{ route('reports.stock-balance') }}" class="number-card text-center hover:border-teal-300">
                <div class="w-10 h-10 mx-auto rounded-lg bg-teal-500 flex items-center justify-center mb-3">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
                <p class="text-sm font-medium text-gray-800">Stock Balance</p>
            </a>
        </div>
                                    </div>

    <!-- Low Stock Alerts -->
    <div class="quick-list">
        <div class="quick-list-header">
            <span class="flex items-center gap-2">
                <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                Low Stock Alerts
            </span>
            <a href="{{ route('reports.stock-balance') }}" class="text-xs text-blue-600 hover:underline">View Stock Report</a>
                                </div>
        @forelse($low_stock_items ?? [] as $item)
            <div class="quick-list-item">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded bg-red-100 flex items-center justify-center">
                        <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        </div>
                    <div>
                        <p class="text-sm font-medium text-gray-800">{{ $item->item_name }}</p>
                        <p class="text-xs text-gray-500">{{ $item->item_code }}</p>
                    </div>
                </div>
                <span class="px-2 py-1 text-xs font-medium bg-red-100 text-red-700 rounded-full">
                    {{ $item->current_stock ?? 0 }} left
                </span>
            </div>
        @empty
            <div class="p-6 text-center">
                <svg class="w-10 h-10 mx-auto text-green-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <p class="text-sm text-gray-500">All stock levels are healthy!</p>
        </div>
        @endforelse
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Sales Chart
    const salesCtx = document.getElementById('salesChart');
    if (salesCtx) {
        new Chart(salesCtx.getContext('2d'), {
            type: 'line',
            data: {
                labels: {!! json_encode($chart_data['labels'] ?? ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']) !!},
                datasets: [{
                    label: 'Sales',
                    data: {!! json_encode($chart_data['sales'] ?? [0, 0, 0, 0, 0, 0, 0]) !!},
                    borderColor: '#2490ef',
                    backgroundColor: 'rgba(36, 144, 239, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#2490ef',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)',
                            drawBorder: false
                        },
                        ticks: {
                            callback: function(value) {
                                return '৳' + value.toLocaleString();
                            },
                            font: {
                                size: 11
                            },
                            color: '#8d99a6'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: {
                                size: 11
                            },
                            color: '#8d99a6'
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                }
            }
        });
    }
});
</script>
@endpush
@endsection
