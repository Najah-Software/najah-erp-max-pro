@extends('layouts.app-sidebar')

@section('title', 'Accounts Dashboard')
@section('page-title', 'Accounts Overview')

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
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
        <div class="number-card">
            <div class="number-card-value">{{ number_format($stats['total_accounts'] ?? 0) }}</div>
            <div class="number-card-label">Total Accounts</div>
            <div class="mt-3">
                <a href="{{ route('accounts.index') }}" class="text-xs text-blue-600 hover:underline">View all →</a>
            </div>
        </div>
        <div class="number-card">
            <div class="number-card-value text-green-600">৳{{ number_format($stats['total_income'] ?? 0, 0) }}</div>
            <div class="number-card-label">Total Income</div>
        </div>
        <div class="number-card">
            <div class="number-card-value text-red-600">৳{{ number_format($stats['total_expense'] ?? 0, 0) }}</div>
            <div class="number-card-label">Total Expense</div>
        </div>
        <div class="number-card">
            <div class="number-card-value">৳{{ number_format($stats['total_assets'] ?? 0, 0) }}</div>
            <div class="number-card-label">Total Assets</div>
        </div>
        <div class="number-card">
            <div class="number-card-value">৳{{ number_format($stats['total_liabilities'] ?? 0, 0) }}</div>
            <div class="number-card-label">Total Liabilities</div>
        </div>
    </div>

    <!-- Recent Transactions -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="quick-list">
            <div class="quick-list-header">
                <span>Recent Journal Entries</span>
                <a href="{{ route('journal-entry.index') }}" class="text-xs text-blue-600 hover:underline">View All</a>
            </div>
            @forelse($recent_journal_entries ?? [] as $entry)
            <div class="quick-list-item">
                <div>
                    <p class="text-sm font-medium text-gray-800">{{ $entry->entry_no ?? 'N/A' }}</p>
                    <p class="text-xs text-gray-500">{{ $entry->created_at->diffForHumans() }}</p>
                </div>
                <span class="text-sm font-semibold text-gray-800">৳{{ number_format($entry->total_debit ?? 0, 0) }}</span>
            </div>
            @empty
            <div class="p-6 text-center text-gray-500 text-sm">No journal entries yet</div>
            @endforelse
        </div>

        <div class="quick-list">
            <div class="quick-list-header">
                <span>Recent Payment Entries</span>
                <a href="{{ route('payment-entry.index') }}" class="text-xs text-blue-600 hover:underline">View All</a>
            </div>
            @forelse($recent_payments ?? [] as $payment)
            <div class="quick-list-item">
                <div>
                    <p class="text-sm font-medium text-gray-800">{{ $payment->payment_entry_no ?? 'N/A' }}</p>
                    <p class="text-xs text-gray-500">{{ $payment->created_at->diffForHumans() }}</p>
                </div>
                <span class="text-sm font-semibold text-gray-800">৳{{ number_format($payment->paid_amount ?? 0, 0) }}</span>
            </div>
            @empty
            <div class="p-6 text-center text-gray-500 text-sm">No payment entries yet</div>
            @endforelse
        </div>
    </div>
</div>
@endsection

