@extends('layouts.app-sidebar')

@section('title', 'Item Groups')
@section('page-title', 'Item Group')
@section('breadcrumb')
    <span class="text-slate-900 dark:text-white">Item Group</span>
@endsection

@section('header-actions')
    <a href="{{ route('item-groups.create') }}" class="btn btn-primary">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        New Item Group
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
                    <th>Items</th>
                    <th>Status</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($itemGroups as $group)
                    <tr>
                        <td class="font-medium">{{ $group->code }}</td>
                        <td>
                            <a href="{{ route('item-groups.show', $group) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                                {{ $group->name }}
                            </a>
                        </td>
                        <td>{{ $group->items_count }}</td>
                        <td>
                            @if($group->is_active)
                                <span class="badge badge-paid">Active</span>
                            @else
                                <span class="badge badge-cancelled">Inactive</span>
                            @endif
                        </td>
                        <td class="text-right">
                            <a href="{{ route('item-groups.edit', $group) }}" class="text-slate-600 hover:text-blue-600 mr-3">Edit</a>
                            <form action="{{ route('item-groups.destroy', $group) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-8 text-slate-500">No item groups found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($itemGroups->hasPages())
        <div class="px-6 py-4 border-t border-slate-200">
            {{ $itemGroups->links() }}
        </div>
    @endif
</div>
@endsection

