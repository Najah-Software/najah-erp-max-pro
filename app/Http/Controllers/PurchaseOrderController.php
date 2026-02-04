<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Supplier;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseOrderController extends Controller
{
    public function index()
    {
        $purchaseOrders = PurchaseOrder::with('supplier')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        return view('purchase-orders.index', compact('purchaseOrders'));
    }

    public function create()
    {
        $suppliers = Supplier::where('is_active', true)->orderBy('supplier_name')->get();
        $items = Item::where('is_active', true)->where('is_purchase_item', true)->orderBy('name')->get();
        return view('purchase-orders.create', compact('suppliers', 'items'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'order_date' => 'required|date',
            'expected_date' => 'nullable|date|after_or_equal:order_date',
            'remarks' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.qty' => 'required|numeric|min:0.001',
            'items.*.rate' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $purchaseOrder = PurchaseOrder::create([
                'company_id' => auth()->user()->company_id,
                'order_no' => PurchaseOrder::generateOrderNo(),
                'supplier_id' => $validated['supplier_id'],
                'order_date' => $validated['order_date'],
                'expected_date' => $validated['expected_date'] ?? null,
                'remarks' => $validated['remarks'] ?? null,
                'status' => 'Draft',
                'total_amount' => 0,
            ]);

            $totalAmount = 0;
            foreach ($validated['items'] as $itemData) {
                $amount = $itemData['qty'] * $itemData['rate'];
                $totalAmount += $amount;

                PurchaseOrderItem::create([
                    'purchase_order_id' => $purchaseOrder->id,
                    'item_id' => $itemData['item_id'],
                    'qty' => $itemData['qty'],
                    'rate' => $itemData['rate'],
                    'amount' => $amount,
                ]);
            }

            $purchaseOrder->update(['total_amount' => $totalAmount]);

            DB::commit();
            return redirect()->route('purchase-orders.show', $purchaseOrder)->with('success', 'Purchase Order created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error creating purchase order: ' . $e->getMessage())->withInput();
        }
    }

    public function show(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load(['supplier', 'items.item']);
        return view('purchase-orders.show', compact('purchaseOrder'));
    }

    public function edit(PurchaseOrder $purchaseOrder)
    {
        if ($purchaseOrder->status !== 'Draft') {
            return redirect()->route('purchase-orders.show', $purchaseOrder)->with('error', 'Cannot edit submitted purchase order.');
        }

        $purchaseOrder->load('items.item');
        $suppliers = Supplier::where('is_active', true)->orderBy('supplier_name')->get();
        $items = Item::where('is_active', true)->where('is_purchase_item', true)->orderBy('name')->get();
        return view('purchase-orders.edit', compact('purchaseOrder', 'suppliers', 'items'));
    }

    public function update(Request $request, PurchaseOrder $purchaseOrder)
    {
        if ($purchaseOrder->status !== 'Draft') {
            return redirect()->route('purchase-orders.show', $purchaseOrder)->with('error', 'Cannot update submitted purchase order.');
        }

        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'order_date' => 'required|date',
            'expected_date' => 'nullable|date|after_or_equal:order_date',
            'remarks' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.qty' => 'required|numeric|min:0.001',
            'items.*.rate' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $purchaseOrder->items()->delete();

            $totalAmount = 0;
            foreach ($validated['items'] as $itemData) {
                $amount = $itemData['qty'] * $itemData['rate'];
                $totalAmount += $amount;

                PurchaseOrderItem::create([
                    'purchase_order_id' => $purchaseOrder->id,
                    'item_id' => $itemData['item_id'],
                    'qty' => $itemData['qty'],
                    'rate' => $itemData['rate'],
                    'amount' => $amount,
                ]);
            }

            $purchaseOrder->update([
                'supplier_id' => $validated['supplier_id'],
                'order_date' => $validated['order_date'],
                'expected_date' => $validated['expected_date'] ?? null,
                'remarks' => $validated['remarks'] ?? null,
                'total_amount' => $totalAmount,
            ]);

            DB::commit();
            return redirect()->route('purchase-orders.show', $purchaseOrder)->with('success', 'Purchase Order updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error updating purchase order: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(PurchaseOrder $purchaseOrder)
    {
        if ($purchaseOrder->status !== 'Draft') {
            return redirect()->route('purchase-orders.index')->with('error', 'Cannot delete submitted purchase order.');
        }

        $purchaseOrder->items()->delete();
        $purchaseOrder->delete();

        return redirect()->route('purchase-orders.index')->with('success', 'Purchase Order deleted successfully.');
    }

    public function submit(PurchaseOrder $purchaseOrder)
    {
        if ($purchaseOrder->status !== 'Draft') {
            return redirect()->route('purchase-orders.show', $purchaseOrder)->with('error', 'Purchase Order already submitted.');
        }

        $purchaseOrder->update(['status' => 'Submitted']);
        return redirect()->route('purchase-orders.show', $purchaseOrder)->with('success', 'Purchase Order submitted successfully.');
    }

    public function cancel(PurchaseOrder $purchaseOrder)
    {
        if ($purchaseOrder->status === 'Cancelled') {
            return redirect()->route('purchase-orders.show', $purchaseOrder)->with('error', 'Purchase Order already cancelled.');
        }

        $purchaseOrder->update(['status' => 'Cancelled']);
        return redirect()->route('purchase-orders.show', $purchaseOrder)->with('success', 'Purchase Order cancelled successfully.');
    }
}

