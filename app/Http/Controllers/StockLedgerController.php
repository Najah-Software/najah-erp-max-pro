<?php

namespace App\Http\Controllers;

use App\Models\StockLedger;
use App\Models\Item;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class StockLedgerController extends Controller
{
    public function index(Request $request)
    {
        $query = StockLedger::with(['item', 'warehouse'])
            ->orderBy('posting_date', 'desc')
            ->orderBy('created_at', 'desc');

        if ($request->filled('item_id')) {
            $query->where('item_id', $request->item_id);
        }

        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        if ($request->filled('from_date')) {
            $query->where('posting_date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->where('posting_date', '<=', $request->to_date);
        }

        $stockLedger = $query->paginate(50);
        $items = Item::where('is_stock_item', true)->orderBy('name')->get();
        $warehouses = Warehouse::orderBy('name')->get();

        return view('stock-ledger.index', compact('stockLedger', 'items', 'warehouses'));
    }
}

