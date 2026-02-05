@extends('layouts.app-sidebar')

@section('title', 'Selling Dashboard')
@section('page-title', 'Selling Overview')

@push('styles')
<style>
    .number-card {
        background: white;
        border: 1px solid #e2e6e9;
        border-radius: 8px;
        padding: 20px;
        transition: all 0.2s ease;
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
</style>
@endpush

@section('content')
<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="number-card">
            <div class="number-card-value">{{ number_format($stats['total_customers'] ?? 0) }}</div>
            <div class="number-card-label">Total Customers</div>
            <div class="mt-3">
                <a href="{{ route('customers.index') }}" class="text-xs text-blue-600 hover:underline">View all →</a>
            </div>
        </div>
        <div class="number-card">
            <div class="number-card-value">৳{{ number_format($stats['total_sales'] ?? 0, 0) }}</div>
            <div class="number-card-label">Total Sales</div>
        </div>
        <div class="number-card">
            <div class="number-card-value">{{ number_format($stats['total_quotations'] ?? 0) }}</div>
            <div class="number-card-label">Quotations</div>
        </div>
        <div class="number-card">
            <div class="number-card-value">{{ number_format($stats['pending_invoices'] ?? 0) }}</div>
            <div class="number-card-label">Pending Invoices</div>
        </div>
    </div>

    <!-- Recent Invoices -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="quick-list">
            <div class="quick-list-header">
                <span>Recent Sales Invoices</span>
                <a href="{{ route('sales-invoices.index') }}" class="text-xs text-blue-600 hover:underline">View All</a>
            </div>
            @forelse($recent_invoices ?? [] as $invoice)
            <div class="quick-list-item">
                <div>
                    <p class="text-sm font-medium text-gray-800">{{ $invoice->invoice_no }}</p>
                    <p class="text-xs text-gray-500">{{ $invoice->customer->customer_name ?? 'N/A' }} • {{ $invoice->created_at->diffForHumans() }}</p>
                </div>
                <span class="text-sm font-semibold text-gray-800">৳{{ number_format($invoice->total_amount ?? 0, 0) }}</span>
            </div>
            @empty
            <div class="p-6 text-center text-gray-500 text-sm">No invoices yet</div>
            @endforelse
        </div>

        <div class="quick-list">
            <div class="quick-list-header">
                <span>Recent Quotations</span>
                <a href="{{ route('quotations.index') }}" class="text-xs text-blue-600 hover:underline">View All</a>
            </div>
            @forelse($recent_quotations ?? [] as $quotation)
            <div class="quick-list-item">
                <div>
                    <p class="text-sm font-medium text-gray-800">{{ $quotation->quotation_no ?? 'N/A' }}</p>
                    <p class="text-xs text-gray-500">{{ $quotation->customer->customer_name ?? 'N/A' }} • {{ $quotation->created_at->diffForHumans() }}</p>
                </div>
                <span class="text-sm font-semibold text-gray-800">৳{{ number_format($quotation->total_amount ?? 0, 0) }}</span>
            </div>
            @empty
            <div class="p-6 text-center text-gray-500 text-sm">No quotations yet</div>
            @endforelse
        </div>
    </div>
</div>
@endsection

