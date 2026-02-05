@extends('layouts.app-sidebar')

@section('title', 'Leave Applications')
@section('page-title', 'Leave Management')

@section('content')
<div>
    <div class="mb-4 flex justify-between items-center">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Leave Applications</h3>
        <a href="{{ route('leaves.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg shadow-sm">
            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Apply for Leave
        </a>
    </div>
    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
        <p class="text-gray-500 dark:text-gray-400">Leave applications will be displayed here.</p>
    </div>
</div>
@endsection


