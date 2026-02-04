@extends('layouts.app-sidebar')

@section('title', 'Accounts Receivable')
@section('page-title', 'Accounts Receivable')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Reports</a>
    <span>/</span>
    <span class="text-slate-900 dark:text-white">Accounts Receivable</span>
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

<div class="card p-4 mb-6 bg-blue-50 border-blue-200">
    <div class="flex justify-between items-center">
        <span class="text-lg font-semibold text-blue-800">Total Receivable</span>
        <span class="text-2xl font-bold text-blue-800">{{ number_format($totalReceivable, 2) }}</span>
    </div>
</div>

<div class="card">
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th class="text-right">Invoice Amount</th>
                    <th class="text-right">Outstanding</th>
                </tr>
            </thead>
            <tbody>
                @forelse($receivables as $invoice)
                    <tr>
                        <td>
                            <a href="{{ route('sales-invoices.show', $invoice) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                                {{ $invoice->invoice_no }}
                            </a>
                        </td>
                        <td>{{ $invoice->customer->customer_name ?? '-' }}</td>
                        <td>{{ $invoice->posting_date->format('d M Y') }}</td>
                        <td class="text-right">{{ number_format($invoice->total_amount, 2) }}</td>
                        <td class="text-right font-bold text-red-600">{{ number_format($invoice->outstanding, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-8 text-slate-500">No outstanding receivables.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

