@extends('layouts.app-sidebar')

@section('title', 'General Ledger')
@section('page-title', 'General Ledger')
@section('breadcrumb')
    <span class="text-slate-900 dark:text-white">General Ledger</span>
@endsection

@section('content')
<!-- Filters -->
<div class="card p-4 mb-6">
    <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
        <div>
            <label class="form-label">Account</label>
            <select name="account_id" class="form-input">
                <option value="">All Accounts</option>
                @foreach($accounts as $account)
                    <option value="{{ $account->id }}" {{ request('account_id') == $account->id ? 'selected' : '' }}>
                        {{ $account->account_name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label">Voucher Type</label>
            <select name="voucher_type" class="form-input">
                <option value="">All Types</option>
                @foreach($voucherTypes as $type)
                    <option value="{{ $type }}" {{ request('voucher_type') == $type ? 'selected' : '' }}>{{ $type }}</option>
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
                    <th>Account</th>
                    <th>Voucher</th>
                    <th class="text-right">Debit</th>
                    <th class="text-right">Credit</th>
                </tr>
            </thead>
            <tbody>
                @forelse($glEntries as $entry)
                    <tr>
                        <td>{{ $entry->posting_date->format('d M Y') }}</td>
                        <td>
                            <span class="font-medium">{{ $entry->account->account_name ?? '-' }}</span>
                        </td>
                        <td>
                            <span class="text-slate-500">{{ $entry->voucher_type }}:</span>
                            <span class="font-medium">{{ $entry->voucher_no }}</span>
                        </td>
                        <td class="text-right text-green-600 font-medium">
                            {{ $entry->debit > 0 ? number_format($entry->debit, 2) : '' }}
                        </td>
                        <td class="text-right text-red-600 font-medium">
                            {{ $entry->credit > 0 ? number_format($entry->credit, 2) : '' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-8 text-slate-500">No general ledger entries found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($glEntries->hasPages())
        <div class="px-6 py-4 border-t border-slate-200">
            {{ $glEntries->withQueryString()->links() }}
        </div>
    @endif
</div>
@endsection

