@extends('layouts.app-sidebar')

@section('title', 'Support Dashboard')
@section('page-title', 'Support Overview')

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
            <div class="number-card-value">{{ number_format($stats['total_tickets'] ?? 0) }}</div>
            <div class="number-card-label">Total Tickets</div>
            <div class="mt-3">
                <a href="{{ route('support-tickets.index') }}" class="text-xs text-blue-600 hover:underline">View all →</a>
            </div>
        </div>
        <div class="number-card">
            <div class="number-card-value text-blue-600">{{ number_format($stats['open_tickets'] ?? 0) }}</div>
            <div class="number-card-label">Open Tickets</div>
        </div>
        <div class="number-card">
            <div class="number-card-value text-yellow-600">{{ number_format($stats['in_progress_tickets'] ?? 0) }}</div>
            <div class="number-card-label">In Progress</div>
        </div>
        <div class="number-card">
            <div class="number-card-value text-green-600">{{ number_format($stats['resolved_tickets'] ?? 0) }}</div>
            <div class="number-card-label">Resolved</div>
        </div>
    </div>

    <!-- Recent Data -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="quick-list">
            <div class="quick-list-header">
                <span>Recent Tickets</span>
                <a href="{{ route('support-tickets.index') }}" class="text-xs text-blue-600 hover:underline">View All</a>
            </div>
            @forelse($recent_tickets ?? [] as $ticket)
            <div class="quick-list-item">
                <div>
                    <p class="text-sm font-medium text-gray-800">{{ $ticket->ticket_no ?? 'N/A' }}</p>
                    <p class="text-xs text-gray-500">{{ $ticket->customer->customer_name ?? 'N/A' }} • {{ $ticket->created_at->diffForHumans() }}</p>
                </div>
                <span class="px-2 py-1 text-xs font-medium rounded-full {{ $ticket->status === 'Resolved' ? 'bg-green-100 text-green-700' : ($ticket->status === 'In Progress' ? 'bg-yellow-100 text-yellow-700' : 'bg-blue-100 text-blue-700') }}">
                    {{ $ticket->status ?? 'N/A' }}
                </span>
            </div>
            @empty
            <div class="p-6 text-center text-gray-500 text-sm">No tickets yet</div>
            @endforelse
        </div>

        @if(isset($urgent_tickets) && $urgent_tickets->count() > 0)
        <div class="quick-list">
            <div class="quick-list-header">
                <span class="text-red-600">Urgent Tickets</span>
            </div>
            @foreach($urgent_tickets as $ticket)
            <div class="quick-list-item">
                <div>
                    <p class="text-sm font-medium text-gray-800">{{ $ticket->ticket_no ?? 'N/A' }}</p>
                    <p class="text-xs text-gray-500">{{ $ticket->subject ?? 'N/A' }} • {{ $ticket->created_at->diffForHumans() }}</p>
                </div>
                <span class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-700">
                    Urgent
                </span>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>
@endsection

