@extends('layouts.app-sidebar')

@section('title', 'HRM Dashboard')
@section('page-title', 'HRM Overview')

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
            <div class="number-card-value">{{ number_format($stats['total_employees'] ?? 0) }}</div>
            <div class="number-card-label">Total Employees</div>
            <div class="mt-3">
                <a href="{{ route('employees.index') }}" class="text-xs text-blue-600 hover:underline">View all →</a>
            </div>
        </div>
        <div class="number-card">
            <div class="number-card-value">{{ number_format($stats['total_departments'] ?? 0) }}</div>
            <div class="number-card-label">Departments</div>
        </div>
        <div class="number-card">
            <div class="number-card-value text-green-600">{{ number_format($stats['active_employees'] ?? 0) }}</div>
            <div class="number-card-label">Active Employees</div>
        </div>
        <div class="number-card">
            <div class="number-card-value text-orange-600">{{ number_format($stats['pending_leaves'] ?? 0) }}</div>
            <div class="number-card-label">Pending Leaves</div>
        </div>
    </div>

    <!-- Recent Data -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="quick-list">
            <div class="quick-list-header">
                <span>Recent Employees</span>
                <a href="{{ route('employees.index') }}" class="text-xs text-blue-600 hover:underline">View All</a>
            </div>
            @forelse($recent_employees ?? [] as $employee)
            <div class="quick-list-item">
                <div>
                    <p class="text-sm font-medium text-gray-800">{{ $employee->employee_name ?? 'N/A' }}</p>
                    <p class="text-xs text-gray-500">{{ $employee->department->department_name ?? 'N/A' }} • {{ $employee->created_at->diffForHumans() }}</p>
                </div>
                <span class="px-2 py-1 text-xs font-medium rounded-full {{ $employee->status === 'Active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                    {{ $employee->status ?? 'N/A' }}
                </span>
            </div>
            @empty
            <div class="p-6 text-center text-gray-500 text-sm">No employees yet</div>
            @endforelse
        </div>

        <div class="quick-list">
            <div class="quick-list-header">
                <span>Recent Leave Applications</span>
                <a href="{{ route('leaves.index') }}" class="text-xs text-blue-600 hover:underline">View All</a>
            </div>
            @forelse($recent_leaves ?? [] as $leave)
            <div class="quick-list-item">
                <div>
                    <p class="text-sm font-medium text-gray-800">{{ $leave->employee->employee_name ?? 'N/A' }}</p>
                    <p class="text-xs text-gray-500">{{ $leave->leave_type ?? 'N/A' }} • {{ $leave->created_at->diffForHumans() }}</p>
                </div>
                <span class="px-2 py-1 text-xs font-medium rounded-full {{ $leave->status === 'Approved' ? 'bg-green-100 text-green-700' : ($leave->status === 'Pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                    {{ $leave->status ?? 'N/A' }}
                </span>
            </div>
            @empty
            <div class="p-6 text-center text-gray-500 text-sm">No leave applications yet</div>
            @endforelse
        </div>
    </div>
</div>
@endsection

