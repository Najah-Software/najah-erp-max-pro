@extends('layouts.app-sidebar')

@section('title', 'Accounts Payable')
@section('page-title', 'Accounts Payable')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Reports</a>
    <span>/</span>
    <span class="text-slate-900 dark:text-white">Accounts Payable</span>
@endsection

@section('content')
<!-- Filters -->
<div class="card p-4 mb-6">
    <form method="GET" class="flex gap-4 items-end">
        <div>
            <label class="form-label">As of Date</label>
            <input type="date" name="as_of_date" value="{{ $asOfDate }}" class="form-input">
        </div>
        <button type="submit" class="btn btn-primary">Generate</button>
    </form>
</div>

<div class="card p-4 mb-6 bg-orange-50 border-orange-200">
    <div class="flex justify-between items-center">
        <span class="text-lg font-semibold text-orange-800">Total Payable</span>
        <span class="text-2xl font-bold text-orange-800">{{ number_format($totalPayable, 2) }}</span>
    </div>
</div>

<div class="card">
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Supplier</th>
                    <th>Date</th>
                    <th class="text-right">Invoice Amount</th>
                    <th class="text-right">Outstanding</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payables as $invoice)
                    <tr>
                        <td>
                            <a href="{{ route('purchase-invoices.show', $invoice) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                                {{ $invoice->invoice_no }}
                            </a>
                        </td>
                        <td>{{ $invoice->supplier->supplier_name ?? '-' }}</td>
                        <td>{{ $invoice->posting_date->format('d M Y') }}</td>
                        <td class="text-right">{{ number_format($invoice->total_amount, 2) }}</td>
                        <td class="text-right font-bold text-red-600">{{ number_format($invoice->outstanding, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-8 text-slate-500">No outstanding payables.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

