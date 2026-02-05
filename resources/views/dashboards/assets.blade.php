@extends('layouts.app-sidebar')

@section('title', 'Assets Dashboard')
@section('page-title', 'Assets Overview')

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
            <div class="number-card-value">{{ number_format($stats['total_assets'] ?? 0) }}</div>
            <div class="number-card-label">Total Assets</div>
            <div class="mt-3">
                <a href="{{ route('assets.index') }}" class="text-xs text-blue-600 hover:underline">View all →</a>
            </div>
        </div>
        <div class="number-card">
            <div class="number-card-value text-green-600">{{ number_format($stats['active_assets'] ?? 0) }}</div>
            <div class="number-card-label">Active Assets</div>
        </div>
        <div class="number-card">
            <div class="number-card-value">৳{{ number_format($stats['total_value'] ?? 0, 0) }}</div>
            <div class="number-card-label">Total Value</div>
        </div>
        <div class="number-card">
            <div class="number-card-value text-orange-600">{{ number_format($stats['pending_maintenance'] ?? 0) }}</div>
            <div class="number-card-label">Pending Maintenance</div>
        </div>
    </div>

    <!-- Recent Data -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="quick-list">
            <div class="quick-list-header">
                <span>Recent Assets</span>
                <a href="{{ route('assets.index') }}" class="text-xs text-blue-600 hover:underline">View All</a>
            </div>
            @forelse($recent_assets ?? [] as $asset)
            <div class="quick-list-item">
                <div>
                    <p class="text-sm font-medium text-gray-800">{{ $asset->asset_name ?? 'N/A' }}</p>
                    <p class="text-xs text-gray-500">{{ ($asset->category->category_name ?? $asset->category_name ?? 'N/A') }} • {{ $asset->created_at->diffForHumans() }}</p>
                </div>
                <div class="text-right">
                    <span class="text-sm font-semibold text-gray-800">৳{{ number_format($asset->current_value ?? 0, 0) }}</span>
                    <p class="text-xs text-gray-500">{{ $asset->status ?? 'N/A' }}</p>
                </div>
            </div>
            @empty
            <div class="p-6 text-center text-gray-500 text-sm">No assets yet</div>
            @endforelse
        </div>

        @if(isset($upcoming_maintenance) && $upcoming_maintenance->count() > 0)
        <div class="quick-list">
            <div class="quick-list-header">
                <span>Upcoming Maintenance</span>
            </div>
            @foreach($upcoming_maintenance ?? [] as $maintenance)
            <div class="quick-list-item">
                <div>
                    <p class="text-sm font-medium text-gray-800">{{ ($maintenance->asset->asset_name ?? $maintenance->asset_name ?? 'N/A') }}</p>
                    <p class="text-xs text-gray-500">{{ $maintenance->maintenance_type ?? 'N/A' }} • {{ $maintenance->scheduled_date ? \Carbon\Carbon::parse($maintenance->scheduled_date)->format('M d, Y') : 'N/A' }}</p>
                </div>
                <span class="px-2 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-700">
                    Scheduled
                </span>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>
@endsection

