@extends('layouts.app-sidebar')

@section('title', 'Employee Details')
@section('page-title', 'Employee: ' . $employee->first_name . ' ' . $employee->last_name)

@section('content')
<div class="max-w-4xl">
    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
        <div class="flex justify-between items-start mb-6">
            <div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $employee->first_name }} {{ $employee->last_name }}</h3>
                <p class="text-gray-500 dark:text-gray-400">{{ $employee->employee_code }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('employees.edit', $employee) }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">Edit</a>
                <a href="{{ route('employees.index') }}" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-700 dark:text-gray-300">Back</a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Email</h4>
                <p class="text-gray-900 dark:text-white">{{ $employee->email }}</p>
            </div>
            <div>
                <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Joining Date</h4>
                <p class="text-gray-900 dark:text-white">{{ $employee->joining_date ? $employee->joining_date->format('M d, Y') : 'N/A' }}</p>
            </div>
            <div>
                <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Department</h4>
                <p class="text-gray-900 dark:text-white">{{ $employee->department->name ?? 'N/A' }}</p>
            </div>
            <div>
                <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Designation</h4>
                <p class="text-gray-900 dark:text-white">{{ $employee->designation->name ?? 'N/A' }}</p>
            </div>
            <div>
                <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Status</h4>
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $employee->status === 'Active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ $employee->status ?? 'Active' }}
                </span>
            </div>
        </div>
    </div>
</div>
@endsection


