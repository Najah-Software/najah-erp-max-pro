@extends('layouts.app-sidebar')

@section('title', 'Payment Entry')
@section('page-title', 'Payment Entry')
@section('breadcrumb')
    <span class="text-slate-900 dark:text-white">Payment Entry</span>
@endsection

@section('header-actions')
    <a href="{{ route('payment-entry.create') }}" class="btn btn-primary">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        New Payment Entry
    </a>
@endsection

@section('content')
<div class="card">
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Payment No</th>
                    <th>Type</th>
                    <th>Party</th>
                    <th>Date</th>
                    <th class="text-right">Amount</th>
                    <th>Status</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($paymentEntries as $entry)
                    <tr>
                        <td>
                            <a href="{{ route('payment-entry.show', $entry) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                                {{ $entry->payment_no }}
                            </a>
                        </td>
                        <td>
                            @if($entry->payment_type === 'Receive')
                                <span class="text-green-600">{{ $entry->payment_type }}</span>
                            @else
                                <span class="text-red-600">{{ $entry->payment_type }}</span>
                            @endif
                        </td>
                        <td>
                            {{ $entry->customer->customer_name ?? $entry->supplier->supplier_name ?? '-' }}
                            <span class="text-slate-500 text-sm">({{ $entry->party_type }})</span>
                        </td>
                        <td>{{ $entry->posting_date->format('d M Y') }}</td>
                        <td class="text-right font-medium">{{ number_format($entry->paid_amount, 2) }}</td>
                        <td>
                            @if($entry->status === 'Draft')
                                <span class="badge badge-draft">Draft</span>
                            @elseif($entry->status === 'Submitted')
                                <span class="badge badge-submitted">Submitted</span>
                            @else
                                <span class="badge badge-cancelled">Cancelled</span>
                            @endif
                        </td>
                        <td class="text-right">
                            @if($entry->status === 'Draft')
                                <a href="{{ route('payment-entry.edit', $entry) }}" class="text-slate-600 hover:text-blue-600">Edit</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-8 text-slate-500">No payment entries found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($paymentEntries->hasPages())
        <div class="px-6 py-4 border-t border-slate-200">
            {{ $paymentEntries->links() }}
        </div>
    @endif
</div>
@endsection

