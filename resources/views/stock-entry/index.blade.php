@extends('layouts.app-sidebar')

@section('title', 'Stock Entry')
@section('page-title', 'Stock Entry')
@section('breadcrumb')
    <span class="text-slate-900 dark:text-white">Stock Entry</span>
@endsection

@section('header-actions')
    <a href="{{ route('stock-entry.create') }}" class="btn btn-primary">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        New Stock Entry
    </a>
@endsection

@section('content')
<div class="card">
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Entry No</th>
                    <th>Type</th>
                    <th>Date</th>
                    <th>From Warehouse</th>
                    <th>To Warehouse</th>
                    <th class="text-right">Total</th>
                    <th>Status</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stockEntries as $entry)
                    <tr>
                        <td>
                            <a href="{{ route('stock-entry.show', $entry) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                                {{ $entry->entry_no }}
                            </a>
                        </td>
                        <td>{{ $entry->stock_entry_type }}</td>
                        <td>{{ $entry->posting_date->format('d M Y') }}</td>
                        <td>{{ $entry->sourceWarehouse->name ?? '-' }}</td>
                        <td>{{ $entry->targetWarehouse->name ?? '-' }}</td>
                        <td class="text-right font-medium">{{ number_format($entry->total_amount, 2) }}</td>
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
                                <a href="{{ route('stock-entry.edit', $entry) }}" class="text-slate-600 hover:text-blue-600">Edit</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-8 text-slate-500">No stock entries found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($stockEntries->hasPages())
        <div class="px-6 py-4 border-t border-slate-200">
            {{ $stockEntries->links() }}
        </div>
    @endif
</div>
@endsection

