<?php

namespace App\Http\Controllers;

use App\Models\StockEntry;
use App\Models\StockEntryItem;
use App\Models\StockLedger;
use App\Models\Item;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockEntryController extends Controller
{
    public function index()
    {
        $stockEntries = StockEntry::with(['sourceWarehouse', 'targetWarehouse'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        return view('stock-entry.index', compact('stockEntries'));
    }

    public function create()
    {
        $warehouses = Warehouse::where('is_active', true)->orderBy('name')->get();
        $items = Item::where('is_active', true)->where('is_stock_item', true)->orderBy('name')->get();
        $stockEntryTypes = ['Material Receipt', 'Material Issue', 'Material Transfer'];
        return view('stock-entry.create', compact('warehouses', 'items', 'stockEntryTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'stock_entry_type' => 'required|in:Material Receipt,Material Issue,Material Transfer',
            'posting_date' => 'required|date',
            'source_warehouse_id' => 'nullable|exists:warehouses,id',
            'target_warehouse_id' => 'nullable|exists:warehouses,id',
            'remarks' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.qty' => 'required|numeric|min:0.001',
            'items.*.rate' => 'nullable|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $stockEntry = StockEntry::create([
                'company_id' => auth()->user()->company_id,
                'entry_no' => StockEntry::generateEntryNo(),
                'stock_entry_type' => $validated['stock_entry_type'],
                'posting_date' => $validated['posting_date'],
                'source_warehouse_id' => $validated['source_warehouse_id'] ?? null,
                'target_warehouse_id' => $validated['target_warehouse_id'] ?? null,
                'remarks' => $validated['remarks'] ?? null,
                'status' => 'Draft',
                'total_amount' => 0,
            ]);

            $totalAmount = 0;
            foreach ($validated['items'] as $itemData) {
                $item = Item::find($itemData['item_id']);
                $rate = $itemData['rate'] ?? $item->standard_rate ?? 0;
                $amount = $itemData['qty'] * $rate;
                $totalAmount += $amount;

                StockEntryItem::create([
                    'stock_entry_id' => $stockEntry->id,
                    'item_id' => $itemData['item_id'],
                    'qty' => $itemData['qty'],
                    'rate' => $rate,
                    'amount' => $amount,
                ]);
            }

            $stockEntry->update(['total_amount' => $totalAmount]);

            DB::commit();
            return redirect()->route('stock-entry.show', $stockEntry)->with('success', 'Stock Entry created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error creating stock entry: ' . $e->getMessage())->withInput();
        }
    }

    public function show(StockEntry $stockEntry)
    {
        $stockEntry->load(['items.item', 'sourceWarehouse', 'targetWarehouse']);
        return view('stock-entry.show', compact('stockEntry'));
    }

    public function edit(StockEntry $stockEntry)
    {
        if ($stockEntry->status !== 'Draft') {
            return redirect()->route('stock-entry.show', $stockEntry)->with('error', 'Cannot edit submitted stock entry.');
        }

        $stockEntry->load('items.item');
        $warehouses = Warehouse::where('is_active', true)->orderBy('name')->get();
        $items = Item::where('is_active', true)->where('is_stock_item', true)->orderBy('name')->get();
        $stockEntryTypes = ['Material Receipt', 'Material Issue', 'Material Transfer'];
        return view('stock-entry.edit', compact('stockEntry', 'warehouses', 'items', 'stockEntryTypes'));
    }

    public function update(Request $request, StockEntry $stockEntry)
    {
        if ($stockEntry->status !== 'Draft') {
            return redirect()->route('stock-entry.show', $stockEntry)->with('error', 'Cannot update submitted stock entry.');
        }

        $validated = $request->validate([
            'stock_entry_type' => 'required|in:Material Receipt,Material Issue,Material Transfer',
            'posting_date' => 'required|date',
            'source_warehouse_id' => 'nullable|exists:warehouses,id',
            'target_warehouse_id' => 'nullable|exists:warehouses,id',
            'remarks' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.qty' => 'required|numeric|min:0.001',
            'items.*.rate' => 'nullable|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $stockEntry->items()->delete();

            $totalAmount = 0;
            foreach ($validated['items'] as $itemData) {
                $item = Item::find($itemData['item_id']);
                $rate = $itemData['rate'] ?? $item->standard_rate ?? 0;
                $amount = $itemData['qty'] * $rate;
                $totalAmount += $amount;

                StockEntryItem::create([
                    'stock_entry_id' => $stockEntry->id,
                    'item_id' => $itemData['item_id'],
                    'qty' => $itemData['qty'],
                    'rate' => $rate,
                    'amount' => $amount,
                ]);
            }

            $stockEntry->update([
                'stock_entry_type' => $validated['stock_entry_type'],
                'posting_date' => $validated['posting_date'],
                'source_warehouse_id' => $validated['source_warehouse_id'] ?? null,
                'target_warehouse_id' => $validated['target_warehouse_id'] ?? null,
                'remarks' => $validated['remarks'] ?? null,
                'total_amount' => $totalAmount,
            ]);

            DB::commit();
            return redirect()->route('stock-entry.show', $stockEntry)->with('success', 'Stock Entry updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error updating stock entry: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(StockEntry $stockEntry)
    {
        if ($stockEntry->status !== 'Draft') {
            return redirect()->route('stock-entry.index')->with('error', 'Cannot delete submitted stock entry.');
        }

        $stockEntry->items()->delete();
        $stockEntry->delete();

        return redirect()->route('stock-entry.index')->with('success', 'Stock Entry deleted successfully.');
    }

    public function submit(StockEntry $stockEntry)
    {
        if ($stockEntry->status !== 'Draft') {
            return redirect()->route('stock-entry.show', $stockEntry)->with('error', 'Stock Entry already submitted.');
        }

        DB::beginTransaction();
        try {
            foreach ($stockEntry->items as $item) {
                // Issue from source warehouse
                if ($stockEntry->source_warehouse_id) {
                    StockLedger::create([
                        'company_id' => $stockEntry->company_id,
                        'item_id' => $item->item_id,
                        'warehouse_id' => $stockEntry->source_warehouse_id,
                        'posting_date' => $stockEntry->posting_date,
                        'voucher_type' => 'Stock Entry',
                        'voucher_no' => $stockEntry->entry_no,
                        'qty' => -$item->qty,
                        'rate' => $item->rate,
                        'amount' => -$item->amount,
                    ]);
                }

                // Receipt to target warehouse
                if ($stockEntry->target_warehouse_id) {
                    StockLedger::create([
                        'company_id' => $stockEntry->company_id,
                        'item_id' => $item->item_id,
                        'warehouse_id' => $stockEntry->target_warehouse_id,
                        'posting_date' => $stockEntry->posting_date,
                        'voucher_type' => 'Stock Entry',
                        'voucher_no' => $stockEntry->entry_no,
                        'qty' => $item->qty,
                        'rate' => $item->rate,
                        'amount' => $item->amount,
                    ]);
                }
            }

            $stockEntry->update(['status' => 'Submitted']);

            DB::commit();
            return redirect()->route('stock-entry.show', $stockEntry)->with('success', 'Stock Entry submitted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error submitting stock entry: ' . $e->getMessage());
        }
    }

    public function cancel(StockEntry $stockEntry)
    {
        if ($stockEntry->status !== 'Submitted') {
            return redirect()->route('stock-entry.show', $stockEntry)->with('error', 'Only submitted entries can be cancelled.');
        }

        DB::beginTransaction();
        try {
            // Reverse stock ledger entries
            StockLedger::where('voucher_type', 'Stock Entry')
                ->where('voucher_no', $stockEntry->entry_no)
                ->delete();

            $stockEntry->update(['status' => 'Cancelled']);

            DB::commit();
            return redirect()->route('stock-entry.show', $stockEntry)->with('success', 'Stock Entry cancelled successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error cancelling stock entry: ' . $e->getMessage());
        }
    }
}

