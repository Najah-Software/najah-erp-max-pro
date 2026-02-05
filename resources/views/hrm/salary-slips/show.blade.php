@extends('layouts.app-sidebar')

@section('title', 'Salary Slip')
@section('page-title', 'Salary Slip Details')

@section('content')
<div class="max-w-4xl">
    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Salary Slip</h3>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Employee</p>
                <p class="text-gray-900 dark:text-white font-medium">{{ $salarySlip->employee->first_name ?? 'N/A' }} {{ $salarySlip->employee->last_name ?? '' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Salary Month</p>
                <p class="text-gray-900 dark:text-white font-medium">{{ $salarySlip->salary_month ?? 'N/A' }}</p>
            </div>
        </div>
        <div class="mt-6">
            <a href="{{ route('salary-slips.index') }}" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg">Back</a>
        </div>
    </div>
</div>
@endsection


