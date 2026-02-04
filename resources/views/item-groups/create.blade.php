@extends('layouts.app-sidebar')

@section('title', 'New Item Group')
@section('page-title', 'New Item Group')
@section('breadcrumb')
    <a href="{{ route('item-groups.index') }}" class="hover:text-blue-600">Item Group</a>
    <span>/</span>
    <span class="text-slate-900 dark:text-white">New</span>
@endsection

@section('content')
<div class="max-w-2xl">
    <div class="card p-6">
        <form action="{{ route('item-groups.store') }}" method="POST">
            @csrf
            
            <div class="space-y-5">
                <div>
                    <label for="code" class="form-label">Code <span class="text-red-500">*</span></label>
                    <input type="text" name="code" id="code" value="{{ old('code') }}" required class="form-input" placeholder="e.g., ELEC">
                </div>
                
                <div>
                    <label for="name" class="form-label">Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required class="form-input" placeholder="e.g., Electronics">
                </div>
                
                <div>
                    <label for="parent_id" class="form-label">Parent Group</label>
                    <select name="parent_id" id="parent_id" class="form-input">
                        <option value="">-- None --</option>
                        @foreach($parentGroups as $parent)
                            <option value="{{ $parent->id }}" {{ old('parent_id') == $parent->id ? 'selected' : '' }}>
                                {{ $parent->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" id="description" rows="3" class="form-input">{{ old('description') }}</textarea>
                </div>
                
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_group" id="is_group" value="1" {{ old('is_group') ? 'checked' : '' }} class="w-4 h-4 text-blue-600 rounded">
                    <label for="is_group" class="text-sm text-slate-700">Is Group (can have child item groups)</label>
                </div>
            </div>
            
            <div class="mt-8 flex items-center gap-3">
                <button type="submit" class="btn btn-primary">Save</button>
                <a href="{{ route('item-groups.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

