@extends('layouts.app-sidebar')

@section('title', $stockEntry->entry_no)
@section('page-title', $stockEntry->entry_no)
@section('breadcrumb')
    <a href="{{ route('stock-entry.index') }}" class="hover:text-blue-600">Stock Entry</a>
    <span>/</span>
    <span class="text-slate-900 dark:text-white">{{ $stockEntry->entry_no }}</span>
@endsection

@section('header-actions')
    @if($stockEntry->status === 'Draft')
        <form action="{{ route('stock-entry.submit', $stockEntry) }}" method="POST" class="inline">
            @csrf
            <button type="submit" class="btn btn-success" onclick="return confirm('Submit this stock entry?')">Submit</button>
        </form>
        <a href="{{ route('stock-entry.edit', $stockEntry) }}" class="btn btn-secondary">Edit</a>
    @elseif($stockEntry->status === 'Submitted')
        <form action="{{ route('stock-entry.cancel', $stockEntry) }}" method="POST" class="inline">
            @csrf
            <button type="submit" class="btn btn-danger" onclick="return confirm('Cancel this stock entry?')">Cancel</button>
        </form>
    @endif
@endsection

@section('content')
<div class="card p-6 mb-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <span class="text-2xl font-bold text-slate-900">{{ $stockEntry->entry_no }}</span>
            <p class="text-slate-500 mt-1">{{ $stockEntry->stock_entry_type }}</p>
        </div>
        <div>
            @if($stockEntry->status === 'Draft')
                <span class="badge badge-draft text-base px-4 py-2">Draft</span>
            @elseif($stockEntry->status === 'Submitted')
                <span class="badge badge-submitted text-base px-4 py-2">Submitted</span>
            @else
                <span class="badge badge-cancelled text-base px-4 py-2">Cancelled</span>
            @endif
        </div>
    </div>
    
    <dl class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <div>
            <dt class="text-sm text-slate-500">Posting Date</dt>
            <dd class="text-sm font-medium text-slate-900">{{ $stockEntry->posting_date->format('d M Y') }}</dd>
        </div>
        <div>
            <dt class="text-sm text-slate-500">Source Warehouse</dt>
            <dd class="text-sm font-medium text-slate-900">{{ $stockEntry->sourceWarehouse->name ?? '-' }}</dd>
        </div>
        <div>
            <dt class="text-sm text-slate-500">Target Warehouse</dt>
            <dd class="text-sm font-medium text-slate-900">{{ $stockEntry->targetWarehouse->name ?? '-' }}</dd>
        </div>
        <div>
            <dt class="text-sm text-slate-500">Total Amount</dt>
            <dd class="text-lg font-bold text-slate-900">{{ number_format($stockEntry->total_amount, 2) }}</dd>
        </div>
    </dl>
    
    @if($stockEntry->remarks)
        <div class="mt-6">
            <dt class="text-sm text-slate-500">Remarks</dt>
            <dd class="text-sm text-slate-900 mt-1">{{ $stockEntry->remarks }}</dd>
        </div>
    @endif
</div>

<div class="card p-6">
    <h3 class="text-lg font-semibold text-slate-900 mb-4">Items</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Item</th>
                <th class="text-right">Qty</th>
                <th class="text-right">Rate</th>
                <th class="text-right">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($stockEntry->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <a href="{{ route('items.show', $item->item) }}" class="text-blue-600 hover:text-blue-800">
                            {{ $item->item->name }}
                        </a>
                        <span class="text-slate-500 text-sm">({{ $item->item->item_code }})</span>
                    </td>
                    <td class="text-right">{{ number_format($item->qty, 3) }}</td>
                    <td class="text-right">{{ number_format($item->rate, 2) }}</td>
                    <td class="text-right font-medium">{{ number_format($item->amount, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="bg-slate-50">
                <td colspan="4" class="text-right font-semibold">Total</td>
                <td class="text-right font-bold text-lg">{{ number_format($stockEntry->total_amount, 2) }}</td>
            </tr>
        </tfoot>
    </table>
</div>
@endsection

