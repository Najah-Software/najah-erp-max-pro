@extends('layouts.app-sidebar')

@section('title', 'Stock Ledger')
@section('page-title', 'Stock Ledger')
@section('breadcrumb')
    <span class="text-slate-900 dark:text-white">Stock Ledger</span>
@endsection

@section('content')
<!-- Filters -->
<div class="card p-4 mb-6">
    <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
        <div>
            <label class="form-label">Item</label>
            <select name="item_id" class="form-input">
                <option value="">All Items</option>
                @foreach($items as $item)
                    <option value="{{ $item->id }}" {{ request('item_id') == $item->id ? 'selected' : '' }}>{{ $item->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label">Warehouse</label>
            <select name="warehouse_id" class="form-input">
                <option value="">All Warehouses</option>
                @foreach($warehouses as $warehouse)
                    <option value="{{ $warehouse->id }}" {{ request('warehouse_id') == $warehouse->id ? 'selected' : '' }}>{{ $warehouse->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label">From Date</label>
            <input type="date" name="from_date" value="{{ request('from_date') }}" class="form-input">
        </div>
        <div>
            <label class="form-label">To Date</label>
            <input type="date" name="to_date" value="{{ request('to_date') }}" class="form-input">
        </div>
        <div class="flex items-end">
            <button type="submit" class="btn btn-primary">Filter</button>
        </div>
    </form>
</div>

<div class="card">
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Item</th>
                    <th>Warehouse</th>
                    <th>Voucher</th>
                    <th class="text-right">Qty In</th>
                    <th class="text-right">Qty Out</th>
                    <th class="text-right">Balance</th>
                    <th class="text-right">Rate</th>
                </tr>
            </thead>
            <tbody>
                @php $runningBalance = 0; @endphp
                @forelse($stockLedger as $entry)
                    @php 
                        $runningBalance += $entry->qty;
                        $qtyIn = $entry->qty > 0 ? $entry->qty : 0;
                        $qtyOut = $entry->qty < 0 ? abs($entry->qty) : 0;
                    @endphp
                    <tr>
                        <td>{{ $entry->posting_date->format('d M Y') }}</td>
                        <td class="font-medium">{{ $entry->item->name ?? '-' }}</td>
                        <td>{{ $entry->warehouse->name ?? '-' }}</td>
                        <td>
                            <span class="text-slate-500">{{ $entry->voucher_type }}:</span>
                            <span class="font-medium">{{ $entry->voucher_no }}</span>
                        </td>
                        <td class="text-right text-green-600">{{ $qtyIn > 0 ? number_format($qtyIn, 3) : '' }}</td>
                        <td class="text-right text-red-600">{{ $qtyOut > 0 ? number_format($qtyOut, 3) : '' }}</td>
                        <td class="text-right font-medium">{{ number_format($runningBalance, 3) }}</td>
                        <td class="text-right">{{ number_format($entry->rate, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-8 text-slate-500">No stock ledger entries found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($stockLedger->hasPages())
        <div class="px-6 py-4 border-t border-slate-200">
            {{ $stockLedger->withQueryString()->links() }}
        </div>
    @endif
</div>
@endsection

