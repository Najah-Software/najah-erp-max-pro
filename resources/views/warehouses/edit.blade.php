@extends('layouts.app-sidebar')

@section('title', 'Edit Warehouse')
@section('page-title', $warehouse->name)
@section('breadcrumb')
    <a href="{{ route('warehouses.index') }}" class="hover:text-blue-600">Warehouse</a>
    <span>/</span>
    <span class="text-slate-900 dark:text-white">Edit</span>
@endsection

@section('content')
<div class="max-w-2xl">
    <div class="card p-6">
        <form action="{{ route('warehouses.update', $warehouse) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="space-y-5">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="code" class="form-label">Code <span class="text-red-500">*</span></label>
                        <input type="text" name="code" id="code" value="{{ old('code', $warehouse->code) }}" required class="form-input">
                    </div>
                    <div>
                        <label for="name" class="form-label">Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name', $warehouse->name) }}" required class="form-input">
                    </div>
                </div>
                
                <div>
                    <label for="address" class="form-label">Address</label>
                    <textarea name="address" id="address" rows="2" class="form-input">{{ old('address', $warehouse->address) }}</textarea>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="city" class="form-label">City</label>
                        <input type="text" name="city" id="city" value="{{ old('city', $warehouse->city) }}" class="form-input">
                    </div>
                    <div>
                        <label for="country" class="form-label">Country</label>
                        <input type="text" name="country" id="country" value="{{ old('country', $warehouse->country) }}" class="form-input">
                    </div>
                </div>
                
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $warehouse->is_active) ? 'checked' : '' }} class="w-4 h-4 text-blue-600 rounded">
                    <label for="is_active" class="text-sm text-slate-700">Active</label>
                </div>
            </div>
            
            <div class="mt-8 flex items-center gap-3">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('warehouses.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

