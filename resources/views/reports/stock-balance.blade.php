@extends('layouts.app-sidebar')

@section('title', 'Stock Balance')
@section('page-title', 'Stock Balance')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Reports</a>
    <span>/</span>
    <span class="text-slate-900 dark:text-white">Stock Balance</span>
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

<div class="card p-4 mb-6 bg-purple-50 border-purple-200">
    <div class="flex justify-between items-center">
        <span class="text-lg font-semibold text-purple-800">Total Stock Value</span>
        <span class="text-2xl font-bold text-purple-800">{{ number_format($totalValue, 2) }}</span>
    </div>
</div>

<div class="card">
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Item Code</th>
                    <th>Item Name</th>
                    <th>UOM</th>
                    <th class="text-right">Qty</th>
                    <th class="text-right">Value</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stockBalance as $item)
                    <tr>
                        <td class="font-medium">{{ $item->item_code }}</td>
                        <td>
                            <a href="{{ route('items.show', $item) }}" class="text-blue-600 hover:text-blue-800">
                                {{ $item->name }}
                            </a>
                        </td>
                        <td>{{ $item->unit_of_measure }}</td>
                        <td class="text-right font-medium {{ $item->qty_balance < 0 ? 'text-red-600' : '' }}">
                            {{ number_format($item->qty_balance, 3) }}
                        </td>
                        <td class="text-right font-medium">{{ number_format($item->value_balance, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-8 text-slate-500">No stock items found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

