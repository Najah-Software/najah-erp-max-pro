@extends('layouts.app-sidebar')

@section('title', 'Department Details')
@section('page-title', 'Department: ' . $department->name)

@section('content')
<div class="max-w-4xl">
    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
        <div class="flex justify-between items-start mb-6">
            <div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $department->name }}</h3>
                <p class="text-gray-500 dark:text-gray-400">{{ $department->code }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('departments.edit', $department) }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">Edit</a>
                <a href="{{ route('departments.index') }}" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg">Back</a>
            </div>
        </div>
    </div>
</div>
@endsection


