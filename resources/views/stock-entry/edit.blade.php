@extends('layouts.app-sidebar')

@section('title', 'Edit Stock Entry')
@section('page-title', $stockEntry->entry_no)
@section('breadcrumb')
    <a href="{{ route('stock-entry.index') }}" class="hover:text-blue-600">Stock Entry</a>
    <span>/</span>
    <span class="text-slate-900 dark:text-white">Edit</span>
@endsection

@section('content')
<form action="{{ route('stock-entry.update', $stockEntry) }}" method="POST" x-data="stockEntryForm()">
    @csrf
    @method('PUT')
    
    <div class="card p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label for="stock_entry_type" class="form-label">Stock Entry Type <span class="text-red-500">*</span></label>
                <select name="stock_entry_type" id="stock_entry_type" x-model="entryType" required class="form-input">
                    @foreach($stockEntryTypes as $type)
                        <option value="{{ $type }}" {{ $stockEntry->stock_entry_type === $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="posting_date" class="form-label">Posting Date <span class="text-red-500">*</span></label>
                <input type="date" name="posting_date" id="posting_date" value="{{ $stockEntry->posting_date->format('Y-m-d') }}" required class="form-input">
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
            <div x-show="entryType === 'Material Issue' || entryType === 'Material Transfer'">
                <label for="source_warehouse_id" class="form-label">Source Warehouse</label>
                <select name="source_warehouse_id" id="source_warehouse_id" class="form-input">
                    <option value="">-- Select --</option>
                    @foreach($warehouses as $warehouse)
                        <option value="{{ $warehouse->id }}" {{ $stockEntry->source_warehouse_id == $warehouse->id ? 'selected' : '' }}>{{ $warehouse->name }}</option>
                    @endforeach
                </select>
            </div>
            <div x-show="entryType === 'Material Receipt' || entryType === 'Material Transfer'">
                <label for="target_warehouse_id" class="form-label">Target Warehouse</label>
                <select name="target_warehouse_id" id="target_warehouse_id" class="form-input">
                    <option value="">-- Select --</option>
                    @foreach($warehouses as $warehouse)
                        <option value="{{ $warehouse->id }}" {{ $stockEntry->target_warehouse_id == $warehouse->id ? 'selected' : '' }}>{{ $warehouse->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        
        <div class="mt-6">
            <label for="remarks" class="form-label">Remarks</label>
            <textarea name="remarks" id="remarks" rows="2" class="form-input">{{ $stockEntry->remarks }}</textarea>
        </div>
    </div>
    
    <!-- Items Table -->
    <div class="card p-6">
        <h3 class="text-lg font-semibold text-slate-900 mb-4">Items</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th class="w-1/3">Item</th>
                    <th>Qty</th>
                    <th>Rate</th>
                    <th>Amount</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <template x-for="(item, index) in items" :key="index">
                    <tr>
                        <td>
                            <select :name="'items['+index+'][item_id]'" x-model="item.item_id" required class="form-input">
                                <option value="">-- Select Item --</option>
                                @foreach($items as $itm)
                                    <option value="{{ $itm->id }}">{{ $itm->name }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <input type="number" :name="'items['+index+'][qty]'" x-model="item.qty" step="0.001" min="0.001" required class="form-input">
                        </td>
                        <td>
                            <input type="number" :name="'items['+index+'][rate]'" x-model="item.rate" step="0.01" min="0" class="form-input">
                        </td>
                        <td>
                            <span class="font-medium" x-text="(item.qty * item.rate).toFixed(2)"></span>
                        </td>
                        <td>
                            <button type="button" @click="removeItem(index)" class="text-red-600 hover:text-red-800">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </td>
                    </tr>
                </template>
            </tbody>
        </table>
        
        <button type="button" @click="addItem()" class="mt-4 btn btn-secondary">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Add Item
        </button>
        
        <div class="mt-6 flex justify-end">
            <div class="text-right">
                <span class="text-slate-500">Total Amount:</span>
                <span class="text-2xl font-bold text-slate-900 ml-3" x-text="totalAmount().toFixed(2)"></span>
            </div>
        </div>
    </div>
    
    <div class="mt-6 flex items-center gap-3">
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('stock-entry.show', $stockEntry) }}" class="btn btn-secondary">Cancel</a>
    </div>
</form>

@push('scripts')
<script>
function stockEntryForm() {
    return {
        entryType: '{{ $stockEntry->stock_entry_type }}',
        items: @json($stockEntry->items->map(fn($i) => ['item_id' => $i->item_id, 'qty' => $i->qty, 'rate' => $i->rate])),
        
        addItem() {
            this.items.push({ item_id: '', qty: 1, rate: 0 });
        },
        
        removeItem(index) {
            if (this.items.length > 1) {
                this.items.splice(index, 1);
            }
        },
        
        totalAmount() {
            return this.items.reduce((sum, item) => sum + (parseFloat(item.qty) || 0) * (parseFloat(item.rate) || 0), 0);
        }
    }
}
</script>
@endpush
@endsection

