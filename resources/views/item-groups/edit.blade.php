@extends('layouts.app-sidebar')

@section('title', 'Edit Item Group')
@section('page-title', $itemGroup->name)
@section('breadcrumb')
    <a href="{{ route('item-groups.index') }}" class="hover:text-blue-600">Item Group</a>
    <span>/</span>
    <span class="text-slate-900 dark:text-white">Edit</span>
@endsection

@section('content')
<div class="max-w-2xl">
    <div class="card p-6">
        <form action="{{ route('item-groups.update', $itemGroup) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="space-y-5">
                <div>
                    <label for="code" class="form-label">Code <span class="text-red-500">*</span></label>
                    <input type="text" name="code" id="code" value="{{ old('code', $itemGroup->code) }}" required class="form-input">
                </div>
                
                <div>
                    <label for="name" class="form-label">Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $itemGroup->name) }}" required class="form-input">
                </div>
                
                <div>
                    <label for="parent_id" class="form-label">Parent Group</label>
                    <select name="parent_id" id="parent_id" class="form-input">
                        <option value="">-- None --</option>
                        @foreach($parentGroups as $parent)
                            <option value="{{ $parent->id }}" {{ old('parent_id', $itemGroup->parent_id) == $parent->id ? 'selected' : '' }}>
                                {{ $parent->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" id="description" rows="3" class="form-input">{{ old('description', $itemGroup->description) }}</textarea>
                </div>
                
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="is_group" id="is_group" value="1" {{ old('is_group', $itemGroup->is_group) ? 'checked' : '' }} class="w-4 h-4 text-blue-600 rounded">
                        <label for="is_group" class="text-sm text-slate-700">Is Group</label>
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $itemGroup->is_active) ? 'checked' : '' }} class="w-4 h-4 text-blue-600 rounded">
                        <label for="is_active" class="text-sm text-slate-700">Active</label>
                    </div>
                </div>
            </div>
            
            <div class="mt-8 flex items-center gap-3">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('item-groups.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

