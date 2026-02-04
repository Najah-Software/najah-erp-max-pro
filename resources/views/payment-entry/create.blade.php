@extends('layouts.app-sidebar')

@section('title', 'New Payment Entry')
@section('page-title', 'New Payment Entry')
@section('breadcrumb')
    <a href="{{ route('payment-entry.index') }}" class="hover:text-blue-600">Payment Entry</a>
    <span>/</span>
    <span class="text-slate-900 dark:text-white">New</span>
@endsection

@section('content')
<form action="{{ route('payment-entry.store') }}" method="POST" x-data="paymentEntryForm()">
    @csrf
    
    <div class="max-w-3xl">
        <div class="card p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="payment_type" class="form-label">Payment Type <span class="text-red-500">*</span></label>
                    <select name="payment_type" id="payment_type" x-model="paymentType" required class="form-input">
                        <option value="Receive">Receive</option>
                        <option value="Pay">Pay</option>
                    </select>
                </div>
                <div>
                    <label for="party_type" class="form-label">Party Type <span class="text-red-500">*</span></label>
                    <select name="party_type" id="party_type" x-model="partyType" required class="form-input">
                        <option value="Customer">Customer</option>
                        <option value="Supplier">Supplier</option>
                    </select>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                <div x-show="partyType === 'Customer'">
                    <label for="customer_id" class="form-label">Customer <span class="text-red-500">*</span></label>
                    <select name="party_id" id="customer_id" class="form-input">
                        <option value="">-- Select Customer --</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}">{{ $customer->customer_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div x-show="partyType === 'Supplier'">
                    <label for="supplier_id" class="form-label">Supplier <span class="text-red-500">*</span></label>
                    <select name="party_id" id="supplier_id" class="form-input">
                        <option value="">-- Select Supplier --</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}">{{ $supplier->supplier_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="posting_date" class="form-label">Posting Date <span class="text-red-500">*</span></label>
                    <input type="date" name="posting_date" id="posting_date" value="{{ old('posting_date', date('Y-m-d')) }}" required class="form-input">
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                <div>
                    <label for="paid_amount" class="form-label">Paid Amount <span class="text-red-500">*</span></label>
                    <input type="number" name="paid_amount" id="paid_amount" value="{{ old('paid_amount') }}" step="0.01" min="0.01" required class="form-input">
                </div>
                <div>
                    <label for="reference_no" class="form-label">Reference No</label>
                    <input type="text" name="reference_no" id="reference_no" value="{{ old('reference_no') }}" class="form-input" placeholder="Check no, transaction ID, etc.">
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                <div x-show="paymentType === 'Pay'">
                    <label for="paid_from_account_id" class="form-label">Paid From</label>
                    <select name="paid_from_account_id" id="paid_from_account_id" class="form-input">
                        <option value="">-- Select Account --</option>
                        @foreach($accounts as $account)
                            <option value="{{ $account->id }}">{{ $account->account_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div x-show="paymentType === 'Receive'">
                    <label for="paid_to_account_id" class="form-label">Paid To</label>
                    <select name="paid_to_account_id" id="paid_to_account_id" class="form-input">
                        <option value="">-- Select Account --</option>
                        @foreach($accounts as $account)
                            <option value="{{ $account->id }}">{{ $account->account_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            
            <div class="mt-6">
                <label for="remarks" class="form-label">Remarks</label>
                <textarea name="remarks" id="remarks" rows="2" class="form-input">{{ old('remarks') }}</textarea>
            </div>
            
            <div class="mt-8 flex items-center gap-3">
                <button type="submit" class="btn btn-primary">Save as Draft</button>
                <a href="{{ route('payment-entry.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
function paymentEntryForm() {
    return {
        paymentType: 'Receive',
        partyType: '{{ $partyType }}'
    }
}
</script>
@endpush
@endsection

