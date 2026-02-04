@extends('layouts.app-sidebar')

@section('title', 'Trial Balance')
@section('page-title', 'Trial Balance')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Reports</a>
    <span>/</span>
    <span class="text-slate-900 dark:text-white">Trial Balance</span>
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

<div class="card">
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Account</th>
                    <th>Type</th>
                    <th class="text-right">Debit</th>
                    <th class="text-right">Credit</th>
                </tr>
            </thead>
            <tbody>
                @foreach($accounts as $account)
                    <tr>
                        <td class="font-medium">{{ $account->account_name }}</td>
                        <td>{{ $account->root_type }}</td>
                        <td class="text-right">{{ $account->balance > 0 ? number_format($account->balance, 2) : '' }}</td>
                        <td class="text-right">{{ $account->balance < 0 ? number_format(abs($account->balance), 2) : '' }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="bg-slate-100 font-bold">
                    <td colspan="2">Total</td>
                    <td class="text-right">{{ number_format($totalDebit, 2) }}</td>
                    <td class="text-right">{{ number_format($totalCredit, 2) }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection

