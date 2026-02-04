@extends('layouts.app-sidebar')

@section('title', 'Journal Entry')
@section('page-title', 'Journal Entry')
@section('breadcrumb')
    <span class="text-slate-900 dark:text-white">Journal Entry</span>
@endsection

@section('header-actions')
    <a href="{{ route('journal-entry.create') }}" class="btn btn-primary">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        New Journal Entry
    </a>
@endsection

@section('content')
<div class="card">
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Entry No</th>
                    <th>Date</th>
                    <th>Type</th>
                    <th class="text-right">Debit</th>
                    <th class="text-right">Credit</th>
                    <th>Status</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($journalEntries as $entry)
                    <tr>
                        <td>
                            <a href="{{ route('journal-entry.show', $entry) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                                {{ $entry->entry_no }}
                            </a>
                        </td>
                        <td>{{ $entry->posting_date->format('d M Y') }}</td>
                        <td>{{ $entry->entry_type }}</td>
                        <td class="text-right font-medium">{{ number_format($entry->total_debit, 2) }}</td>
                        <td class="text-right font-medium">{{ number_format($entry->total_credit, 2) }}</td>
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
                                <a href="{{ route('journal-entry.edit', $entry) }}" class="text-slate-600 hover:text-blue-600">Edit</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-8 text-slate-500">No journal entries found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($journalEntries->hasPages())
        <div class="px-6 py-4 border-t border-slate-200">
            {{ $journalEntries->links() }}
        </div>
    @endif
</div>
@endsection

