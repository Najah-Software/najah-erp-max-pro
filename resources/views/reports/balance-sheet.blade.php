@extends('layouts.app-sidebar')

@section('title', 'Balance Sheet')
@section('page-title', 'Balance Sheet')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Reports</a>
    <span>/</span>
    <span class="text-slate-900 dark:text-white">Balance Sheet</span>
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

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Assets -->
    <div class="card p-6">
        <h3 class="text-lg font-semibold text-slate-900 mb-4">Assets</h3>
        <table class="data-table">
            <tbody>
                @foreach($assetAccounts->filter(fn($a) => $a->balance != 0) as $account)
                    <tr>
                        <td>{{ $account->account_name }}</td>
                        <td class="text-right font-medium">{{ number_format($account->balance, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="bg-blue-50">
                    <td class="font-semibold text-blue-700">Total Assets</td>
                    <td class="text-right font-bold text-blue-700">{{ number_format($totalAssets, 2) }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
    
    <!-- Liabilities & Equity -->
    <div class="space-y-6">
        <div class="card p-6">
            <h3 class="text-lg font-semibold text-slate-900 mb-4">Liabilities</h3>
            <table class="data-table">
                <tbody>
                    @foreach($liabilityAccounts->filter(fn($a) => $a->balance != 0) as $account)
                        <tr>
                            <td>{{ $account->account_name }}</td>
                            <td class="text-right font-medium">{{ number_format($account->balance, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-orange-50">
                        <td class="font-semibold text-orange-700">Total Liabilities</td>
                        <td class="text-right font-bold text-orange-700">{{ number_format($totalLiabilities, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <div class="card p-6">
            <h3 class="text-lg font-semibold text-slate-900 mb-4">Equity</h3>
            <table class="data-table">
                <tbody>
                    @foreach($equityAccounts->filter(fn($a) => $a->balance != 0) as $account)
                        <tr>
                            <td>{{ $account->account_name }}</td>
                            <td class="text-right font-medium">{{ number_format($account->balance, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-purple-50">
                        <td class="font-semibold text-purple-700">Total Equity</td>
                        <td class="text-right font-bold text-purple-700">{{ number_format($totalEquity, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection

