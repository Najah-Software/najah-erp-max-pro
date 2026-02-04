@extends('layouts.app-sidebar')

@section('title', 'New Warehouse')
@section('page-title', 'New Warehouse')
@section('breadcrumb')
    <a href="{{ route('warehouses.index') }}" class="hover:text-blue-600">Warehouse</a>
    <span>/</span>
    <span class="text-slate-900 dark:text-white">New</span>
@endsection

@section('content')
<div class="max-w-2xl">
    <div class="card p-6">
        <form action="{{ route('warehouses.store') }}" method="POST">
            @csrf
            
            <div class="space-y-5">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="code" class="form-label">Code <span class="text-red-500">*</span></label>
                        <input type="text" name="code" id="code" value="{{ old('code') }}" required class="form-input" placeholder="e.g., WH-001">
                    </div>
                    <div>
                        <label for="name" class="form-label">Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required class="form-input" placeholder="e.g., Main Warehouse">
                    </div>
                </div>
                
                <div>
                    <label for="address" class="form-label">Address</label>
                    <textarea name="address" id="address" rows="2" class="form-input">{{ old('address') }}</textarea>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="city" class="form-label">City</label>
                        <input type="text" name="city" id="city" value="{{ old('city') }}" class="form-input">
                    </div>
                    <div>
                        <label for="country" class="form-label">Country</label>
                        <input type="text" name="country" id="country" value="{{ old('country', 'Bangladesh') }}" class="form-input">
                    </div>
                </div>
            </div>
            
            <div class="mt-8 flex items-center gap-3">
                <button type="submit" class="btn btn-primary">Save</button>
                <a href="{{ route('warehouses.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

