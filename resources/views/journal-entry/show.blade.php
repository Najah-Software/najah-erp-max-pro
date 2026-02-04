@extends('layouts.app-sidebar')

@section('title', $journalEntry->entry_no)
@section('page-title', $journalEntry->entry_no)
@section('breadcrumb')
    <a href="{{ route('journal-entry.index') }}" class="hover:text-blue-600">Journal Entry</a>
    <span>/</span>
    <span class="text-slate-900 dark:text-white">{{ $journalEntry->entry_no }}</span>
@endsection

@section('header-actions')
    @if($journalEntry->status === 'Draft')
        <form action="{{ route('journal-entry.submit', $journalEntry) }}" method="POST" class="inline">
            @csrf
            <button type="submit" class="btn btn-success" onclick="return confirm('Submit this journal entry?')">Submit</button>
        </form>
        <a href="{{ route('journal-entry.edit', $journalEntry) }}" class="btn btn-secondary">Edit</a>
    @elseif($journalEntry->status === 'Submitted')
        <form action="{{ route('journal-entry.cancel', $journalEntry) }}" method="POST" class="inline">
            @csrf
            <button type="submit" class="btn btn-danger" onclick="return confirm('Cancel this journal entry?')">Cancel</button>
        </form>
    @endif
@endsection

@section('content')
<div class="card p-6 mb-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <span class="text-2xl font-bold text-slate-900">{{ $journalEntry->entry_no }}</span>
            <p class="text-slate-500 mt-1">{{ $journalEntry->entry_type }}</p>
        </div>
        <div>
            @if($journalEntry->status === 'Draft')
                <span class="badge badge-draft text-base px-4 py-2">Draft</span>
            @elseif($journalEntry->status === 'Submitted')
                <span class="badge badge-submitted text-base px-4 py-2">Submitted</span>
            @else
                <span class="badge badge-cancelled text-base px-4 py-2">Cancelled</span>
            @endif
        </div>
    </div>
    
    <dl class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <div>
            <dt class="text-sm text-slate-500">Posting Date</dt>
            <dd class="text-sm font-medium text-slate-900">{{ $journalEntry->posting_date->format('d M Y') }}</dd>
        </div>
        <div>
            <dt class="text-sm text-slate-500">Total Debit</dt>
            <dd class="text-lg font-bold text-green-600">{{ number_format($journalEntry->total_debit, 2) }}</dd>
        </div>
        <div>
            <dt class="text-sm text-slate-500">Total Credit</dt>
            <dd class="text-lg font-bold text-red-600">{{ number_format($journalEntry->total_credit, 2) }}</dd>
        </div>
    </dl>
    
    @if($journalEntry->remarks)
        <div class="mt-6">
            <dt class="text-sm text-slate-500">Remarks</dt>
            <dd class="text-sm text-slate-900 mt-1">{{ $journalEntry->remarks }}</dd>
        </div>
    @endif
</div>

<div class="card p-6">
    <h3 class="text-lg font-semibold text-slate-900 mb-4">Accounting Entries</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Account</th>
                <th class="text-right">Debit</th>
                <th class="text-right">Credit</th>
            </tr>
        </thead>
        <tbody>
            @foreach($journalEntry->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <span class="font-medium">{{ $item->account->account_name ?? '-' }}</span>
                        <span class="text-slate-500 text-sm">({{ $item->account->account_code ?? '' }})</span>
                    </td>
                    <td class="text-right text-green-600 font-medium">
                        {{ $item->debit > 0 ? number_format($item->debit, 2) : '' }}
                    </td>
                    <td class="text-right text-red-600 font-medium">
                        {{ $item->credit > 0 ? number_format($item->credit, 2) : '' }}
                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="bg-slate-50">
                <td colspan="2" class="text-right font-semibold">Total</td>
                <td class="text-right font-bold text-lg text-green-600">{{ number_format($journalEntry->total_debit, 2) }}</td>
                <td class="text-right font-bold text-lg text-red-600">{{ number_format($journalEntry->total_credit, 2) }}</td>
            </tr>
        </tfoot>
    </table>
</div>
@endsection

