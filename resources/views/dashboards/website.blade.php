@extends('layouts.app-sidebar')

@section('title', 'Website Dashboard')
@section('page-title', 'Website/E-commerce Overview')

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
            <div class="number-card-value">{{ number_format($stats['total_products'] ?? 0) }}</div>
            <div class="number-card-label">Total Products</div>
            <div class="mt-3">
                <a href="{{ route('web-products.index') }}" class="text-xs text-blue-600 hover:underline">View all →</a>
            </div>
        </div>
        <div class="number-card">
            <div class="number-card-value">{{ number_format($stats['total_orders'] ?? 0) }}</div>
            <div class="number-card-label">Total Orders</div>
        </div>
        <div class="number-card">
            <div class="number-card-value text-yellow-600">{{ number_format($stats['pending_orders'] ?? 0) }}</div>
            <div class="number-card-label">Pending Orders</div>
        </div>
        <div class="number-card">
            <div class="number-card-value text-green-600">৳{{ number_format($stats['total_revenue'] ?? 0, 0) }}</div>
            <div class="number-card-label">Total Revenue</div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="quick-list">
        <div class="quick-list-header">
            <span>Recent Orders</span>
            <a href="{{ route('web-orders.index') }}" class="text-xs text-blue-600 hover:underline">View All</a>
        </div>
        @forelse($recent_orders ?? [] as $order)
        <div class="quick-list-item">
            <div>
                <p class="text-sm font-medium text-gray-800">{{ $order->order_no ?? 'N/A' }}</p>
                <p class="text-xs text-gray-500">{{ $order->customer_name ?? 'N/A' }} • {{ $order->created_at->diffForHumans() }}</p>
            </div>
            <div class="text-right">
                <span class="text-sm font-semibold text-gray-800">৳{{ number_format($order->total_amount ?? 0, 0) }}</span>
                <p class="text-xs text-gray-500">{{ $order->status ?? 'N/A' }}</p>
            </div>
        </div>
        @empty
        <div class="p-6 text-center text-gray-500 text-sm">No orders yet</div>
        @endforelse
    </div>
</div>
@endsection

