@extends('layouts.app-sidebar')

@section('title', 'Warehouses')
@section('page-title', 'Warehouse')
@section('breadcrumb')
    <span class="text-slate-900 dark:text-white">Warehouse</span>
@endsection

@section('header-actions')
    <a href="{{ route('warehouses.create') }}" class="btn btn-primary">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        New Warehouse
    </a>
@endsection

@section('content')
<div class="card">
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Name</th>
                    <th>City</th>
                    <th>Status</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($warehouses as $warehouse)
                    <tr>
                        <td class="font-medium">{{ $warehouse->code }}</td>
                        <td>
                            <a href="{{ route('warehouses.show', $warehouse) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                                {{ $warehouse->name }}
                            </a>
                        </td>
                        <td>{{ $warehouse->city ?? '-' }}</td>
                        <td>
                            @if($warehouse->is_active)
                                <span class="badge badge-paid">Active</span>
                            @else
                                <span class="badge badge-cancelled">Inactive</span>
                            @endif
                        </td>
                        <td class="text-right">
                            <a href="{{ route('warehouses.edit', $warehouse) }}" class="text-slate-600 hover:text-blue-600 mr-3">Edit</a>
                            <form action="{{ route('warehouses.destroy', $warehouse) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-8 text-slate-500">No warehouses found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($warehouses->hasPages())
        <div class="px-6 py-4 border-t border-slate-200">
            {{ $warehouses->links() }}
        </div>
    @endif
</div>
@endsection

