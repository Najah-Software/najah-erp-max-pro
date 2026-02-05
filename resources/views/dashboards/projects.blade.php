@extends('layouts.app-sidebar')

@section('title', 'Projects Dashboard')
@section('page-title', 'Projects Overview')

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
            <div class="number-card-value">{{ number_format($stats['total_projects'] ?? 0) }}</div>
            <div class="number-card-label">Total Projects</div>
            <div class="mt-3">
                <a href="{{ route('projects.index') }}" class="text-xs text-blue-600 hover:underline">View all →</a>
            </div>
        </div>
        <div class="number-card">
            <div class="number-card-value text-green-600">{{ number_format($stats['active_projects'] ?? 0) }}</div>
            <div class="number-card-label">Active Projects</div>
        </div>
        <div class="number-card">
            <div class="number-card-value">{{ number_format($stats['total_tasks'] ?? 0) }}</div>
            <div class="number-card-label">Total Tasks</div>
        </div>
        <div class="number-card">
            <div class="number-card-value text-blue-600">{{ number_format($stats['completed_tasks'] ?? 0) }}</div>
            <div class="number-card-label">Completed Tasks</div>
        </div>
    </div>

    <!-- Recent Data -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="quick-list">
            <div class="quick-list-header">
                <span>Recent Projects</span>
                <a href="{{ route('projects.index') }}" class="text-xs text-blue-600 hover:underline">View All</a>
            </div>
            @forelse($recent_projects ?? [] as $project)
            <div class="quick-list-item">
                <div>
                    <p class="text-sm font-medium text-gray-800">{{ $project->project_name ?? 'N/A' }}</p>
                    <p class="text-xs text-gray-500">{{ $project->created_at->diffForHumans() }}</p>
                </div>
                <span class="px-2 py-1 text-xs font-medium rounded-full {{ $project->status === 'Active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                    {{ $project->status ?? 'N/A' }}
                </span>
            </div>
            @empty
            <div class="p-6 text-center text-gray-500 text-sm">No projects yet</div>
            @endforelse
        </div>

        <div class="quick-list">
            <div class="quick-list-header">
                <span>Recent Tasks</span>
                <a href="{{ route('project-tasks.index') }}" class="text-xs text-blue-600 hover:underline">View All</a>
            </div>
            @forelse($recent_tasks ?? [] as $task)
            <div class="quick-list-item">
                <div>
                    <p class="text-sm font-medium text-gray-800">{{ $task->task_name ?? 'N/A' }}</p>
                    <p class="text-xs text-gray-500">{{ $task->project->project_name ?? 'N/A' }} • {{ $task->created_at->diffForHumans() }}</p>
                </div>
                <span class="px-2 py-1 text-xs font-medium rounded-full {{ $task->status === 'Completed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                    {{ $task->status ?? 'N/A' }}
                </span>
            </div>
            @empty
            <div class="p-6 text-center text-gray-500 text-sm">No tasks yet</div>
            @endforelse
        </div>
    </div>
</div>
@endsection

