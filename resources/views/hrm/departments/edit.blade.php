@extends('layouts.app-sidebar')

@section('title', 'Edit Department')
@section('page-title', 'Edit Department')

@section('content')
<div class="max-w-2xl">
    <form action="{{ route('departments.update', $department) }}" method="POST" class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Name *</label>
            <input type="text" name="name" value="{{ old('name', $department->name) }}" required
                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Code *</label>
            <input type="text" name="code" value="{{ old('code', $department->code) }}" required
                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
        </div>
        <div class="flex justify-end gap-3">
            <a href="{{ route('departments.index') }}" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">Update</button>
        </div>
    </form>
</div>
@endsection


