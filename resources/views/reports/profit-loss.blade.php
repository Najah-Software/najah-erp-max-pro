@extends('layouts.app-sidebar')

@section('title', 'Profit & Loss')
@section('page-title', 'Profit & Loss Statement')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Reports</a>
    <span>/</span>
    <span class="text-slate-900 dark:text-white">Profit & Loss</span>
@endsection

@section('content')
<!-- Filters -->
<div class="card p-4 mb-6">
    <form method="GET" class="flex gap-4 items-end">
        <div>
            <label class="form-label">From Date</label>
            <input type="date" name="from_date" value="{{ $fromDate }}" class="form-input">
        </div>
        <div>
            <label class="form-label">To Date</label>
            <input type="date" name="to_date" value="{{ $toDate }}" class="form-input">
        </div>
        <button type="submit" class="btn btn-primary">Generate</button>
    </form>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Income -->
    <div class="card p-6">
        <h3 class="text-lg font-semibold text-slate-900 mb-4 text-green-600">Income</h3>
        <table class="data-table">
            <tbody>
                @foreach($incomeAccounts->filter(fn($a) => $a->balance != 0) as $account)
                    <tr>
                        <td>{{ $account->account_name }}</td>
                        <td class="text-right font-medium">{{ number_format($account->balance, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="bg-green-50">
                    <td class="font-semibold text-green-700">Total Income</td>
                    <td class="text-right font-bold text-green-700">{{ number_format($totalIncome, 2) }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
    
    <!-- Expenses -->
    <div class="card p-6">
        <h3 class="text-lg font-semibold text-slate-900 mb-4 text-red-600">Expenses</h3>
        <table class="data-table">
            <tbody>
                @foreach($expenseAccounts->filter(fn($a) => $a->balance != 0) as $account)
                    <tr>
                        <td>{{ $account->account_name }}</td>
                        <td class="text-right font-medium">{{ number_format($account->balance, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="bg-red-50">
                    <td class="font-semibold text-red-700">Total Expenses</td>
                    <td class="text-right font-bold text-red-700">{{ number_format($totalExpense, 2) }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<!-- Net Profit/Loss -->
<div class="card p-6 mt-6">
    <div class="flex justify-between items-center">
        <h3 class="text-xl font-bold text-slate-900">Net {{ $netProfitLoss >= 0 ? 'Profit' : 'Loss' }}</h3>
        <span class="text-3xl font-bold {{ $netProfitLoss >= 0 ? 'text-green-600' : 'text-red-600' }}">
            {{ number_format(abs($netProfitLoss), 2) }}
        </span>
    </div>
</div>
@endsection

