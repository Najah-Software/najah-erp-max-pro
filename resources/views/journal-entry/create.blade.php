@extends('layouts.app-sidebar')

@section('title', 'New Journal Entry')
@section('page-title', 'New Journal Entry')
@section('breadcrumb')
    <a href="{{ route('journal-entry.index') }}" class="hover:text-blue-600">Journal Entry</a>
    <span>/</span>
    <span class="text-slate-900 dark:text-white">New</span>
@endsection

@section('content')
<form action="{{ route('journal-entry.store') }}" method="POST" x-data="journalEntryForm()">
    @csrf
    
    <div class="card p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label for="posting_date" class="form-label">Posting Date <span class="text-red-500">*</span></label>
                <input type="date" name="posting_date" id="posting_date" value="{{ old('posting_date', date('Y-m-d')) }}" required class="form-input">
            </div>
            <div>
                <label for="entry_type" class="form-label">Entry Type <span class="text-red-500">*</span></label>
                <select name="entry_type" id="entry_type" required class="form-input">
                    <option value="Journal Entry">Journal Entry</option>
                    <option value="Opening Entry">Opening Entry</option>
                    <option value="Adjustment Entry">Adjustment Entry</option>
                    <option value="Write Off">Write Off</option>
                </select>
            </div>
        </div>
        
        <div class="mt-6">
            <label for="remarks" class="form-label">Remarks</label>
            <textarea name="remarks" id="remarks" rows="2" class="form-input">{{ old('remarks') }}</textarea>
        </div>
    </div>
    
    <!-- Accounting Entries -->
    <div class="card p-6">
        <h3 class="text-lg font-semibold text-slate-900 mb-4">Accounting Entries</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th class="w-1/2">Account</th>
                    <th>Debit</th>
                    <th>Credit</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <template x-for="(item, index) in items" :key="index">
                    <tr>
                        <td>
                            <select :name="'items['+index+'][account_id]'" x-model="item.account_id" required class="form-input">
                                <option value="">-- Select Account --</option>
                                @foreach($accounts as $account)
                                    <option value="{{ $account->id }}">{{ $account->account_code }} - {{ $account->account_name }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <input type="number" :name="'items['+index+'][debit]'" x-model="item.debit" step="0.01" min="0" class="form-input" @input="item.credit = 0">
                        </td>
                        <td>
                            <input type="number" :name="'items['+index+'][credit]'" x-model="item.credit" step="0.01" min="0" class="form-input" @input="item.debit = 0">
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
            <tfoot>
                <tr class="bg-slate-50">
                    <td class="font-semibold text-right">Total</td>
                    <td class="font-bold" x-text="totalDebit().toFixed(2)"></td>
                    <td class="font-bold" x-text="totalCredit().toFixed(2)"></td>
                    <td></td>
                </tr>
                <tr>
                    <td colspan="4">
                        <span x-show="!isBalanced()" class="text-red-600 text-sm font-medium">
                            ⚠️ Debit and Credit must be equal
                        </span>
                        <span x-show="isBalanced()" class="text-green-600 text-sm font-medium">
                            ✓ Balanced
                        </span>
                    </td>
                </tr>
            </tfoot>
        </table>
        
        <button type="button" @click="addItem()" class="mt-4 btn btn-secondary">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Add Row
        </button>
    </div>
    
    <div class="mt-6 flex items-center gap-3">
        <button type="submit" class="btn btn-primary" :disabled="!isBalanced()">Save as Draft</button>
        <a href="{{ route('journal-entry.index') }}" class="btn btn-secondary">Cancel</a>
    </div>
</form>

@push('scripts')
<script>
function journalEntryForm() {
    return {
        items: [
            { account_id: '', debit: 0, credit: 0 },
            { account_id: '', debit: 0, credit: 0 }
        ],
        
        addItem() {
            this.items.push({ account_id: '', debit: 0, credit: 0 });
        },
        
        removeItem(index) {
            if (this.items.length > 2) {
                this.items.splice(index, 1);
            }
        },
        
        totalDebit() {
            return this.items.reduce((sum, item) => sum + (parseFloat(item.debit) || 0), 0);
        },
        
        totalCredit() {
            return this.items.reduce((sum, item) => sum + (parseFloat(item.credit) || 0), 0);
        },
        
        isBalanced() {
            return Math.abs(this.totalDebit() - this.totalCredit()) < 0.01 && this.totalDebit() > 0;
        }
    }
}
</script>
@endpush
@endsection

