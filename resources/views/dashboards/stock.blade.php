@extends('layouts.app-sidebar')

@section('title', 'Stock Dashboard')
@section('page-title', 'Stock Overview')

@push('styles')
<style>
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
        color: #36414c;
    }
    .quick-list-item {
        padding: 12px 16px;
        border-bottom: 1px solid #f0f4f7;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .quick-list-item:last-child {
        border-bottom: none;
    }
</style>
@endpush

@section('content')
<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="number-card">
            <div class="number-card-value">{{ number_format($stats['total_items'] ?? 0) }}</div>
            <div class="number-card-label">Total Items</div>
            <div class="mt-3">
                <a href="{{ route('items.index') }}" class="text-xs text-blue-600 hover:underline">View all →</a>
            </div>
        </div>
        <div class="number-card">
            <div class="number-card-value">{{ number_format($stats['total_warehouses'] ?? 0) }}</div>
            <div class="number-card-label">Warehouses</div>
        </div>
        <div class="number-card">
            <div class="number-card-value">{{ number_format($stats['total_item_groups'] ?? 0) }}</div>
            <div class="number-card-label">Item Groups</div>
        </div>
        <div class="number-card">
            <div class="number-card-value text-red-600">{{ number_format($stats['low_stock_items'] ?? 0) }}</div>
            <div class="number-card-label">Low Stock Items</div>
        </div>
    </div>

    <!-- Recent Stock Entries -->
    <div class="quick-list">
        <div class="quick-list-header">
            <span>Recent Stock Entries</span>
            <a href="{{ route('stock-entry.index') }}" class="text-xs text-blue-600 hover:underline">View All</a>
        </div>
        @forelse($recent_stock_entries ?? [] as $entry)
        <div class="quick-list-item">
            <div>
                <p class="text-sm font-medium text-gray-800">{{ $entry->stock_entry_no ?? 'N/A' }}</p>
                <p class="text-xs text-gray-500">{{ $entry->warehouse->warehouse_name ?? 'N/A' }} • {{ $entry->created_at->diffForHumans() }}</p>
            </div>
            <span class="text-sm font-semibold text-gray-800">{{ $entry->total_qty ?? 0 }} units</span>
        </div>
        @empty
        <div class="p-6 text-center text-gray-500 text-sm">No stock entries yet</div>
        @endforelse
    </div>

    <!-- Low Stock Alerts -->
    @if(($low_stock ?? collect())->count() > 0)
    <div class="quick-list">
        <div class="quick-list-header">
            <span class="text-red-600">Low Stock Alerts</span>
        </div>
        @foreach($low_stock as $item)
        <div class="quick-list-item">
            <div>
                <p class="text-sm font-medium text-gray-800">{{ $item->item_name }}</p>
                <p class="text-xs text-gray-500">{{ $item->item_code }}</p>
            </div>
            <span class="px-2 py-1 text-xs font-medium bg-red-100 text-red-700 rounded-full">
                Reorder Level: {{ $item->reorder_level }}
            </span>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection

