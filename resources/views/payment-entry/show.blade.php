@extends('layouts.app-sidebar')

@section('title', $paymentEntry->payment_no)
@section('page-title', $paymentEntry->payment_no)
@section('breadcrumb')
    <a href="{{ route('payment-entry.index') }}" class="hover:text-blue-600">Payment Entry</a>
    <span>/</span>
    <span class="text-slate-900 dark:text-white">{{ $paymentEntry->payment_no }}</span>
@endsection

@section('header-actions')
    @if($paymentEntry->status === 'Draft')
        <form action="{{ route('payment-entry.submit', $paymentEntry) }}" method="POST" class="inline">
            @csrf
            <button type="submit" class="btn btn-success" onclick="return confirm('Submit this payment entry?')">Submit</button>
        </form>
        <a href="{{ route('payment-entry.edit', $paymentEntry) }}" class="btn btn-secondary">Edit</a>
    @elseif($paymentEntry->status === 'Submitted')
        <form action="{{ route('payment-entry.cancel', $paymentEntry) }}" method="POST" class="inline">
            @csrf
            <button type="submit" class="btn btn-danger" onclick="return confirm('Cancel this payment entry?')">Cancel</button>
        </form>
    @endif
@endsection

@section('content')
<div class="max-w-3xl">
    <div class="card p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <span class="text-2xl font-bold text-slate-900">{{ $paymentEntry->payment_no }}</span>
                <p class="text-slate-500 mt-1">
                    @if($paymentEntry->payment_type === 'Receive')
                        <span class="text-green-600">Payment Received</span>
                    @else
                        <span class="text-red-600">Payment Made</span>
                    @endif
                </p>
            </div>
            <div>
                @if($paymentEntry->status === 'Draft')
                    <span class="badge badge-draft text-base px-4 py-2">Draft</span>
                @elseif($paymentEntry->status === 'Submitted')
                    <span class="badge badge-submitted text-base px-4 py-2">Submitted</span>
                @else
                    <span class="badge badge-cancelled text-base px-4 py-2">Cancelled</span>
                @endif
            </div>
        </div>
        
        <dl class="grid grid-cols-2 gap-6">
            <div>
                <dt class="text-sm text-slate-500">Payment Type</dt>
                <dd class="text-sm font-medium text-slate-900">{{ $paymentEntry->payment_type }}</dd>
            </div>
            <div>
                <dt class="text-sm text-slate-500">Posting Date</dt>
                <dd class="text-sm font-medium text-slate-900">{{ $paymentEntry->posting_date->format('d M Y') }}</dd>
            </div>
            <div>
                <dt class="text-sm text-slate-500">Party Type</dt>
                <dd class="text-sm font-medium text-slate-900">{{ $paymentEntry->party_type }}</dd>
            </div>
            <div>
                <dt class="text-sm text-slate-500">{{ $paymentEntry->party_type }}</dt>
                <dd class="text-sm font-medium text-slate-900">
                    {{ $paymentEntry->customer->customer_name ?? $paymentEntry->supplier->supplier_name ?? '-' }}
                </dd>
            </div>
            <div>
                <dt class="text-sm text-slate-500">Paid Amount</dt>
                <dd class="text-2xl font-bold {{ $paymentEntry->payment_type === 'Receive' ? 'text-green-600' : 'text-red-600' }}">
                    {{ number_format($paymentEntry->paid_amount, 2) }}
                </dd>
            </div>
            @if($paymentEntry->reference_no)
            <div>
                <dt class="text-sm text-slate-500">Reference No</dt>
                <dd class="text-sm font-medium text-slate-900">{{ $paymentEntry->reference_no }}</dd>
            </div>
            @endif
            @if($paymentEntry->paidFromAccount)
            <div>
                <dt class="text-sm text-slate-500">Paid From</dt>
                <dd class="text-sm font-medium text-slate-900">{{ $paymentEntry->paidFromAccount->account_name }}</dd>
            </div>
            @endif
            @if($paymentEntry->paidToAccount)
            <div>
                <dt class="text-sm text-slate-500">Paid To</dt>
                <dd class="text-sm font-medium text-slate-900">{{ $paymentEntry->paidToAccount->account_name }}</dd>
            </div>
            @endif
        </dl>
        
        @if($paymentEntry->remarks)
            <div class="mt-6 pt-6 border-t border-slate-200">
                <dt class="text-sm text-slate-500">Remarks</dt>
                <dd class="text-sm text-slate-900 mt-1">{{ $paymentEntry->remarks }}</dd>
            </div>
        @endif
    </div>
</div>
@endsection

