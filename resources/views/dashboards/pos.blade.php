@extends('layouts.app-sidebar')

@section('title', 'POS Dashboard')
@section('page-title', 'POS Overview')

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
    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
        <div class="number-card">
            <div class="number-card-value">{{ number_format($stats['total_invoices'] ?? 0) }}</div>
            <div class="number-card-label">Total Invoices</div>
            <div class="mt-3">
                <a href="{{ route('pos-invoices.index') }}" class="text-xs text-blue-600 hover:underline">View all →</a>
            </div>
        </div>
        <div class="number-card">
            <div class="number-card-value text-green-600">৳{{ number_format($stats['today_sales'] ?? 0, 0) }}</div>
            <div class="number-card-label">Today's Sales</div>
        </div>
        <div class="number-card">
            <div class="number-card-value">৳{{ number_format($stats['month_sales'] ?? 0, 0) }}</div>
            <div class="number-card-label">This Month Sales</div>
        </div>
    </div>

    <!-- Recent Invoices -->
    <div class="quick-list">
        <div class="quick-list-header">
            <span>Recent POS Invoices</span>
            <a href="{{ route('pos-invoices.index') }}" class="text-xs text-blue-600 hover:underline">View All</a>
        </div>
        @forelse($recent_invoices ?? [] as $invoice)
        <div class="quick-list-item">
            <div>
                <p class="text-sm font-medium text-gray-800">{{ $invoice->invoice_no ?? 'N/A' }}</p>
                <p class="text-xs text-gray-500">{{ $invoice->customer->customer_name ?? 'Walk-in Customer' }} • {{ $invoice->created_at->diffForHumans() }}</p>
            </div>
            <span class="text-sm font-semibold text-gray-800">৳{{ number_format($invoice->grand_total ?? 0, 0) }}</span>
        </div>
        @empty
        <div class="p-6 text-center text-gray-500 text-sm">No POS invoices yet</div>
        @endforelse
    </div>
</div>
@endsection

