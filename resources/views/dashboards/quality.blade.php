@extends('layouts.app-sidebar')

@section('title', 'Quality Dashboard')
@section('page-title', 'Quality Overview')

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
            <div class="number-card-value">{{ number_format($stats['total_inspections'] ?? 0) }}</div>
            <div class="number-card-label">Total Inspections</div>
            <div class="mt-3">
                <a href="{{ route('quality-inspections.index') }}" class="text-xs text-blue-600 hover:underline">View all →</a>
            </div>
        </div>
        <div class="number-card">
            <div class="number-card-value text-green-600">{{ number_format($stats['passed_inspections'] ?? 0) }}</div>
            <div class="number-card-label">Passed</div>
        </div>
        <div class="number-card">
            <div class="number-card-value text-red-600">{{ number_format($stats['failed_inspections'] ?? 0) }}</div>
            <div class="number-card-label">Failed</div>
        </div>
        <div class="number-card">
            <div class="number-card-value text-yellow-600">{{ number_format($stats['pending_inspections'] ?? 0) }}</div>
            <div class="number-card-label">Pending</div>
        </div>
    </div>

    <!-- Recent Inspections -->
    <div class="quick-list">
        <div class="quick-list-header">
            <span>Recent Inspections</span>
            <a href="{{ route('quality-inspections.index') }}" class="text-xs text-blue-600 hover:underline">View All</a>
        </div>
        @forelse($recent_inspections ?? [] as $inspection)
        <div class="quick-list-item">
            <div>
                <p class="text-sm font-medium text-gray-800">{{ $inspection->inspection_no ?? 'N/A' }}</p>
                <p class="text-xs text-gray-500">{{ $inspection->item->item_name ?? 'N/A' }} • {{ $inspection->created_at->diffForHumans() }}</p>
            </div>
            <span class="px-2 py-1 text-xs font-medium rounded-full {{ $inspection->result === 'Pass' ? 'bg-green-100 text-green-700' : ($inspection->result === 'Fail' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                {{ $inspection->result ?? 'N/A' }}
            </span>
        </div>
        @empty
        <div class="p-6 text-center text-gray-500 text-sm">No inspections yet</div>
        @endforelse
    </div>
</div>
@endsection

