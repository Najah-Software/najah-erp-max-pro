<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\GLEntry;
use App\Models\SalesInvoice;
use App\Models\PurchaseInvoice;
use App\Models\Item;
use App\Models\StockLedger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function profitLoss(Request $request)
    {
        $fromDate = $request->get('from_date', now()->startOfMonth()->format('Y-m-d'));
        $toDate = $request->get('to_date', now()->format('Y-m-d'));

        $incomeAccounts = Account::where('root_type', 'Income')
            ->where('is_group', false)
            ->get()
            ->map(function ($account) use ($fromDate, $toDate) {
                $balance = GLEntry::where('account_id', $account->id)
                    ->whereBetween('posting_date', [$fromDate, $toDate])
                    ->sum(DB::raw('credit - debit'));
                $account->balance = $balance;
                return $account;
            });

        $expenseAccounts = Account::where('root_type', 'Expense')
            ->where('is_group', false)
            ->get()
            ->map(function ($account) use ($fromDate, $toDate) {
                $balance = GLEntry::where('account_id', $account->id)
                    ->whereBetween('posting_date', [$fromDate, $toDate])
                    ->sum(DB::raw('debit - credit'));
                $account->balance = $balance;
                return $account;
            });

        $totalIncome = $incomeAccounts->sum('balance');
        $totalExpense = $expenseAccounts->sum('balance');
        $netProfitLoss = $totalIncome - $totalExpense;

        return view('reports.profit-loss', compact(
            'incomeAccounts', 'expenseAccounts', 'totalIncome', 'totalExpense', 'netProfitLoss', 'fromDate', 'toDate'
        ));
    }

    public function balanceSheet(Request $request)
    {
        $asOfDate = $request->get('as_of_date', now()->format('Y-m-d'));

        $assetAccounts = Account::where('root_type', 'Asset')
            ->where('is_group', false)
            ->get()
            ->map(function ($account) use ($asOfDate) {
                $balance = GLEntry::where('account_id', $account->id)
                    ->where('posting_date', '<=', $asOfDate)
                    ->sum(DB::raw('debit - credit'));
                $account->balance = $balance;
                return $account;
            });

        $liabilityAccounts = Account::where('root_type', 'Liability')
            ->where('is_group', false)
            ->get()
            ->map(function ($account) use ($asOfDate) {
                $balance = GLEntry::where('account_id', $account->id)
                    ->where('posting_date', '<=', $asOfDate)
                    ->sum(DB::raw('credit - debit'));
                $account->balance = $balance;
                return $account;
            });

        $equityAccounts = Account::where('root_type', 'Equity')
            ->where('is_group', false)
            ->get()
            ->map(function ($account) use ($asOfDate) {
                $balance = GLEntry::where('account_id', $account->id)
                    ->where('posting_date', '<=', $asOfDate)
                    ->sum(DB::raw('credit - debit'));
                $account->balance = $balance;
                return $account;
            });

        $totalAssets = $assetAccounts->sum('balance');
        $totalLiabilities = $liabilityAccounts->sum('balance');
        $totalEquity = $equityAccounts->sum('balance');

        return view('reports.balance-sheet', compact(
            'assetAccounts', 'liabilityAccounts', 'equityAccounts', 
            'totalAssets', 'totalLiabilities', 'totalEquity', 'asOfDate'
        ));
    }

    public function trialBalance(Request $request)
    {
        $asOfDate = $request->get('as_of_date', now()->format('Y-m-d'));

        $accounts = Account::where('is_group', false)
            ->get()
            ->map(function ($account) use ($asOfDate) {
                $totals = GLEntry::where('account_id', $account->id)
                    ->where('posting_date', '<=', $asOfDate)
                    ->selectRaw('SUM(debit) as total_debit, SUM(credit) as total_credit')
                    ->first();
                
                $account->total_debit = $totals->total_debit ?? 0;
                $account->total_credit = $totals->total_credit ?? 0;
                $account->balance = $account->total_debit - $account->total_credit;
                return $account;
            })
            ->filter(function ($account) {
                return $account->total_debit > 0 || $account->total_credit > 0;
            });

        $totalDebit = $accounts->sum('total_debit');
        $totalCredit = $accounts->sum('total_credit');

        return view('reports.trial-balance', compact('accounts', 'totalDebit', 'totalCredit', 'asOfDate'));
    }

    public function accountsReceivable(Request $request)
    {
        $asOfDate = $request->get('as_of_date', now()->format('Y-m-d'));

        $receivables = SalesInvoice::with('customer')
            ->where('status', 'Submitted')
            ->where('posting_date', '<=', $asOfDate)
            ->get()
            ->map(function ($invoice) {
                $invoice->outstanding = $invoice->total_amount - ($invoice->paid_amount ?? 0);
                return $invoice;
            })
            ->filter(function ($invoice) {
                return $invoice->outstanding > 0;
            });

        $totalReceivable = $receivables->sum('outstanding');

        return view('reports.accounts-receivable', compact('receivables', 'totalReceivable', 'asOfDate'));
    }

    public function accountsPayable(Request $request)
    {
        $asOfDate = $request->get('as_of_date', now()->format('Y-m-d'));

        $payables = PurchaseInvoice::with('supplier')
            ->where('status', 'Submitted')
            ->where('posting_date', '<=', $asOfDate)
            ->get()
            ->map(function ($invoice) {
                $invoice->outstanding = $invoice->total_amount - ($invoice->paid_amount ?? 0);
                return $invoice;
            })
            ->filter(function ($invoice) {
                return $invoice->outstanding > 0;
            });

        $totalPayable = $payables->sum('outstanding');

        return view('reports.accounts-payable', compact('payables', 'totalPayable', 'asOfDate'));
    }

    public function stockBalance(Request $request)
    {
        $asOfDate = $request->get('as_of_date', now()->format('Y-m-d'));

        $stockBalance = Item::where('is_stock_item', true)
            ->get()
            ->map(function ($item) use ($asOfDate) {
                $qty = StockLedger::where('item_id', $item->id)
                    ->where('posting_date', '<=', $asOfDate)
                    ->sum('qty');
                
                $value = StockLedger::where('item_id', $item->id)
                    ->where('posting_date', '<=', $asOfDate)
                    ->sum('amount');

                $item->qty_balance = $qty;
                $item->value_balance = $value;
                return $item;
            })
            ->filter(function ($item) {
                return $item->qty_balance != 0;
            });

        $totalValue = $stockBalance->sum('value_balance');

        return view('reports.stock-balance', compact('stockBalance', 'totalValue', 'asOfDate'));
    }
}

