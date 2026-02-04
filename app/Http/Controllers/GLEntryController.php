<?php

namespace App\Http\Controllers;

use App\Models\GLEntry;
use App\Models\Account;
use Illuminate\Http\Request;

class GLEntryController extends Controller
{
    public function index(Request $request)
    {
        $query = GLEntry::with('account')
            ->orderBy('posting_date', 'desc')
            ->orderBy('created_at', 'desc');

        if ($request->filled('account_id')) {
            $query->where('account_id', $request->account_id);
        }

        if ($request->filled('from_date')) {
            $query->where('posting_date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->where('posting_date', '<=', $request->to_date);
        }

        if ($request->filled('voucher_type')) {
            $query->where('voucher_type', $request->voucher_type);
        }

        $glEntries = $query->paginate(50);
        $accounts = Account::where('is_group', false)->orderBy('account_name')->get();
        $voucherTypes = GLEntry::distinct()->pluck('voucher_type');

        return view('gl-entry.index', compact('glEntries', 'accounts', 'voucherTypes'));
    }
}

