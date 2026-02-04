@extends('layouts.app-sidebar')

@section('title', $warehouse->name)
@section('page-title', $warehouse->name)
@section('breadcrumb')
    <a href="{{ route('warehouses.index') }}" class="hover:text-blue-600">Warehouse</a>
    <span>/</span>
    <span class="text-slate-900 dark:text-white">{{ $warehouse->code }}</span>
@endsection

@section('header-actions')
    <a href="{{ route('warehouses.edit', $warehouse) }}" class="btn btn-secondary">Edit</a>
@endsection

@section('content')
<div class="max-w-2xl">
    <div class="card p-6">
        <h3 class="text-lg font-semibold text-slate-900 mb-4">Warehouse Details</h3>
        <dl class="grid grid-cols-2 gap-4">
            <div>
                <dt class="text-sm text-slate-500">Code</dt>
                <dd class="text-sm font-medium text-slate-900">{{ $warehouse->code }}</dd>
            </div>
            <div>
                <dt class="text-sm text-slate-500">Name</dt>
                <dd class="text-sm font-medium text-slate-900">{{ $warehouse->name }}</dd>
            </div>
            <div>
                <dt class="text-sm text-slate-500">City</dt>
                <dd class="text-sm font-medium text-slate-900">{{ $warehouse->city ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-slate-500">Country</dt>
                <dd class="text-sm font-medium text-slate-900">{{ $warehouse->country ?? '-' }}</dd>
            </div>
            <div class="col-span-2">
                <dt class="text-sm text-slate-500">Address</dt>
                <dd class="text-sm text-slate-900">{{ $warehouse->address ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-slate-500">Status</dt>
                <dd>
                    @if($warehouse->is_active)
                        <span class="badge badge-paid">Active</span>
                    @else
                        <span class="badge badge-cancelled">Inactive</span>
                    @endif
                </dd>
            </div>
        </dl>
    </div>
</div>
@endsection

