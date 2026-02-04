@extends('layouts.app-sidebar')

@section('title', $itemGroup->name)
@section('page-title', $itemGroup->name)
@section('breadcrumb')
    <a href="{{ route('item-groups.index') }}" class="hover:text-blue-600">Item Group</a>
    <span>/</span>
    <span class="text-slate-900 dark:text-white">{{ $itemGroup->code }}</span>
@endsection

@section('header-actions')
    <a href="{{ route('item-groups.edit', $itemGroup) }}" class="btn btn-secondary">Edit</a>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
        <div class="card p-6">
            <h3 class="text-lg font-semibold text-slate-900 mb-4">Details</h3>
            <dl class="grid grid-cols-2 gap-4">
                <div>
                    <dt class="text-sm text-slate-500">Code</dt>
                    <dd class="text-sm font-medium text-slate-900">{{ $itemGroup->code }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-slate-500">Name</dt>
                    <dd class="text-sm font-medium text-slate-900">{{ $itemGroup->name }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-slate-500">Parent Group</dt>
                    <dd class="text-sm font-medium text-slate-900">{{ $itemGroup->parent->name ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-slate-500">Status</dt>
                    <dd>
                        @if($itemGroup->is_active)
                            <span class="badge badge-paid">Active</span>
                        @else
                            <span class="badge badge-cancelled">Inactive</span>
                        @endif
                    </dd>
                </div>
                @if($itemGroup->description)
                <div class="col-span-2">
                    <dt class="text-sm text-slate-500">Description</dt>
                    <dd class="text-sm text-slate-900">{{ $itemGroup->description }}</dd>
                </div>
                @endif
            </dl>
        </div>
    </div>
    
    <div>
        <div class="card p-6">
            <h3 class="text-lg font-semibold text-slate-900 mb-4">Items in Group</h3>
            @if($itemGroup->items->count() > 0)
                <ul class="space-y-2">
                    @foreach($itemGroup->items->take(10) as $item)
                        <li>
                            <a href="{{ route('items.show', $item) }}" class="text-blue-600 hover:text-blue-800 text-sm">
                                {{ $item->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
                @if($itemGroup->items->count() > 10)
                    <p class="text-sm text-slate-500 mt-3">... and {{ $itemGroup->items->count() - 10 }} more</p>
                @endif
            @else
                <p class="text-sm text-slate-500">No items in this group.</p>
            @endif
        </div>
    </div>
</div>
@endsection

