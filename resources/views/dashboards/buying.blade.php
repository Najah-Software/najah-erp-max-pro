@extends('layouts.app-sidebar')

@section('title', 'Buying Dashboard')
@section('page-title', 'Buying Overview')

@push('styles')
<style>
    .number-card {
        background: white;
        border: 1px solid #e2e6e9;
        border-radius: 8px;
        padding: 20px;
    }
    .number-card-value {
        font-size: 28px;
        font-weight: 700;
        color: #36414c;
    }
    .number-card-label {
        font-size: 13px;
        color: #8d99a6;
        margin-top: 4px;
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
    }
    .quick-list-item {
        padding: 12px 16px;
        border-bottom: 1px solid #f0f4f7;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
</style>
@endpush

@section('content')
<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="number-card">
            <div class="number-card-value">{{ number_format($stats['total_suppliers'] ?? 0) }}</div>
            <div class="number-card-label">Total Suppliers</div>
            <div class="mt-3">
                <a href="{{ route('suppliers.index') }}" class="text-xs text-blue-600 hover:underline">View all →</a>
            </div>
        </div>
        <div class="number-card">
            <div class="number-card-value">৳{{ number_format($stats['total_purchases'] ?? 0, 0) }}</div>
            <div class="number-card-label">Total Purchases</div>
        </div>
        <div class="number-card">
            <div class="number-card-value">{{ number_format($stats['total_purchase_orders'] ?? 0) }}</div>
            <div class="number-card-label">Purchase Orders</div>
        </div>
        <div class="number-card">
            <div class="number-card-value">{{ number_format($stats['pending_invoices'] ?? 0) }}</div>
            <div class="number-card-label">Pending Invoices</div>
        </div>
    </div>

    <!-- Recent Transactions -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="quick-list">
            <div class="quick-list-header">
                <span>Recent Purchase Invoices</span>
                <a href="{{ route('purchase-invoices.index') }}" class="text-xs text-blue-600 hover:underline">View All</a>
            </div>
            @forelse($recent_invoices ?? [] as $invoice)
            <div class="quick-list-item">
                <div>
                    <p class="text-sm font-medium text-gray-800">{{ $invoice->invoice_no }}</p>
                    <p class="text-xs text-gray-500">{{ $invoice->supplier->supplier_name ?? 'N/A' }} • {{ $invoice->created_at->diffForHumans() }}</p>
                </div>
                <span class="text-sm font-semibold text-gray-800">৳{{ number_format($invoice->total_amount ?? 0, 0) }}</span>
            </div>
            @empty
            <div class="p-6 text-center text-gray-500 text-sm">No invoices yet</div>
            @endforelse
        </div>

        <div class="quick-list">
            <div class="quick-list-header">
                <span>Recent Purchase Orders</span>
                <a href="{{ route('purchase-orders.index') }}" class="text-xs text-blue-600 hover:underline">View All</a>
            </div>
            @forelse($recent_orders ?? [] as $order)
            <div class="quick-list-item">
                <div>
                    <p class="text-sm font-medium text-gray-800">{{ $order->order_no ?? 'N/A' }}</p>
                    <p class="text-xs text-gray-500">{{ $order->supplier->supplier_name ?? 'N/A' }} • {{ $order->created_at->diffForHumans() }}</p>
                </div>
                <span class="text-sm font-semibold text-gray-800">৳{{ number_format($order->total_amount ?? 0, 0) }}</span>
            </div>
            @empty
            <div class="p-6 text-center text-gray-500 text-sm">No orders yet</div>
            @endforelse
        </div>
    </div>
</div>
@endsection

