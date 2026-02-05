@extends('layouts.app-sidebar')

@section('title', 'CRM Dashboard')
@section('page-title', 'CRM Overview')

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
            <div class="number-card-value">{{ number_format($stats['total_leads'] ?? 0) }}</div>
            <div class="number-card-label">Total Leads</div>
            <div class="mt-3">
                <a href="{{ route('leads.index') }}" class="text-xs text-blue-600 hover:underline">View all →</a>
            </div>
        </div>
        <div class="number-card">
            <div class="number-card-value">{{ number_format($stats['total_opportunities'] ?? 0) }}</div>
            <div class="number-card-label">Opportunities</div>
        </div>
        <div class="number-card">
            <div class="number-card-value">{{ number_format($stats['total_campaigns'] ?? 0) }}</div>
            <div class="number-card-label">Campaigns</div>
        </div>
        <div class="number-card">
            <div class="number-card-value text-blue-600">{{ number_format($stats['open_leads'] ?? 0) }}</div>
            <div class="number-card-label">Open Leads</div>
        </div>
    </div>

    <!-- Recent Data -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="quick-list">
            <div class="quick-list-header">
                <span>Recent Leads</span>
                <a href="{{ route('leads.index') }}" class="text-xs text-blue-600 hover:underline">View All</a>
            </div>
            @forelse($recent_leads ?? [] as $lead)
            <div class="quick-list-item">
                <div>
                    <p class="text-sm font-medium text-gray-800">{{ $lead->lead_name ?? 'N/A' }}</p>
                    <p class="text-xs text-gray-500">{{ $lead->company_name ?? 'N/A' }} • {{ $lead->created_at->diffForHumans() }}</p>
                </div>
                <span class="px-2 py-1 text-xs font-medium rounded-full {{ $lead->status === 'Open' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700' }}">
                    {{ $lead->status ?? 'N/A' }}
                </span>
            </div>
            @empty
            <div class="p-6 text-center text-gray-500 text-sm">No leads yet</div>
            @endforelse
        </div>

        <div class="quick-list">
            <div class="quick-list-header">
                <span>Recent Opportunities</span>
                <a href="{{ route('opportunities.index') }}" class="text-xs text-blue-600 hover:underline">View All</a>
            </div>
            @forelse($recent_opportunities ?? [] as $opp)
            <div class="quick-list-item">
                <div>
                    <p class="text-sm font-medium text-gray-800">{{ $opp->opportunity_name ?? 'N/A' }}</p>
                    <p class="text-xs text-gray-500">{{ $opp->customer_name ?? 'N/A' }} • {{ $opp->created_at->diffForHumans() }}</p>
                </div>
                <span class="text-sm font-semibold text-gray-800">৳{{ number_format($opp->expected_revenue ?? 0, 0) }}</span>
            </div>
            @empty
            <div class="p-6 text-center text-gray-500 text-sm">No opportunities yet</div>
            @endforelse
        </div>
    </div>
</div>
@endsection

