<?php

namespace App\Http\Controllers;

use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Models\Customer;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalesOrderController extends Controller
{
    public function index()
    {
        $salesOrders = SalesOrder::with('customer')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        return view('sales-orders.index', compact('salesOrders'));
    }

    public function create()
    {
        $customers = Customer::where('is_active', true)->orderBy('customer_name')->get();
        $items = Item::where('is_active', true)->where('is_sales_item', true)->orderBy('name')->get();
        return view('sales-orders.create', compact('customers', 'items'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'order_date' => 'required|date',
            'delivery_date' => 'nullable|date|after_or_equal:order_date',
            'remarks' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.qty' => 'required|numeric|min:0.001',
            'items.*.rate' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $salesOrder = SalesOrder::create([
                'company_id' => auth()->user()->company_id,
                'order_no' => SalesOrder::generateOrderNo(),
                'customer_id' => $validated['customer_id'],
                'order_date' => $validated['order_date'],
                'delivery_date' => $validated['delivery_date'] ?? null,
                'remarks' => $validated['remarks'] ?? null,
                'status' => 'Draft',
                'total_amount' => 0,
            ]);

            $totalAmount = 0;
            foreach ($validated['items'] as $itemData) {
                $amount = $itemData['qty'] * $itemData['rate'];
                $totalAmount += $amount;

                SalesOrderItem::create([
                    'sales_order_id' => $salesOrder->id,
                    'item_id' => $itemData['item_id'],
                    'qty' => $itemData['qty'],
                    'rate' => $itemData['rate'],
                    'amount' => $amount,
                ]);
            }

            $salesOrder->update(['total_amount' => $totalAmount]);

            DB::commit();
            return redirect()->route('sales-orders.show', $salesOrder)->with('success', 'Sales Order created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error creating sales order: ' . $e->getMessage())->withInput();
        }
    }

    public function show(SalesOrder $salesOrder)
    {
        $salesOrder->load(['customer', 'items.item']);
        return view('sales-orders.show', compact('salesOrder'));
    }

    public function edit(SalesOrder $salesOrder)
    {
        if ($salesOrder->status !== 'Draft') {
            return redirect()->route('sales-orders.show', $salesOrder)->with('error', 'Cannot edit submitted sales order.');
        }

        $salesOrder->load('items.item');
        $customers = Customer::where('is_active', true)->orderBy('customer_name')->get();
        $items = Item::where('is_active', true)->where('is_sales_item', true)->orderBy('name')->get();
        return view('sales-orders.edit', compact('salesOrder', 'customers', 'items'));
    }

    public function update(Request $request, SalesOrder $salesOrder)
    {
        if ($salesOrder->status !== 'Draft') {
            return redirect()->route('sales-orders.show', $salesOrder)->with('error', 'Cannot update submitted sales order.');
        }

        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'order_date' => 'required|date',
            'delivery_date' => 'nullable|date|after_or_equal:order_date',
            'remarks' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.qty' => 'required|numeric|min:0.001',
            'items.*.rate' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $salesOrder->items()->delete();

            $totalAmount = 0;
            foreach ($validated['items'] as $itemData) {
                $amount = $itemData['qty'] * $itemData['rate'];
                $totalAmount += $amount;

                SalesOrderItem::create([
                    'sales_order_id' => $salesOrder->id,
                    'item_id' => $itemData['item_id'],
                    'qty' => $itemData['qty'],
                    'rate' => $itemData['rate'],
                    'amount' => $amount,
                ]);
            }

            $salesOrder->update([
                'customer_id' => $validated['customer_id'],
                'order_date' => $validated['order_date'],
                'delivery_date' => $validated['delivery_date'] ?? null,
                'remarks' => $validated['remarks'] ?? null,
                'total_amount' => $totalAmount,
            ]);

            DB::commit();
            return redirect()->route('sales-orders.show', $salesOrder)->with('success', 'Sales Order updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error updating sales order: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(SalesOrder $salesOrder)
    {
        if ($salesOrder->status !== 'Draft') {
            return redirect()->route('sales-orders.index')->with('error', 'Cannot delete submitted sales order.');
        }

        $salesOrder->items()->delete();
        $salesOrder->delete();

        return redirect()->route('sales-orders.index')->with('success', 'Sales Order deleted successfully.');
    }

    public function submit(SalesOrder $salesOrder)
    {
        if ($salesOrder->status !== 'Draft') {
            return redirect()->route('sales-orders.show', $salesOrder)->with('error', 'Sales Order already submitted.');
        }

        $salesOrder->update(['status' => 'Submitted']);
        return redirect()->route('sales-orders.show', $salesOrder)->with('success', 'Sales Order submitted successfully.');
    }

    public function cancel(SalesOrder $salesOrder)
    {
        if ($salesOrder->status === 'Cancelled') {
            return redirect()->route('sales-orders.show', $salesOrder)->with('error', 'Sales Order already cancelled.');
        }

        $salesOrder->update(['status' => 'Cancelled']);
        return redirect()->route('sales-orders.show', $salesOrder)->with('success', 'Sales Order cancelled successfully.');
    }
}

