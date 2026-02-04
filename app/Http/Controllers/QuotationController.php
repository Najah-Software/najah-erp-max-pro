<?php

namespace App\Http\Controllers;

use App\Models\Quotation;
use App\Models\QuotationItem;
use App\Models\Customer;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuotationController extends Controller
{
    public function index()
    {
        $quotations = Quotation::with('customer')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        return view('quotations.index', compact('quotations'));
    }

    public function create()
    {
        $customers = Customer::where('is_active', true)->orderBy('customer_name')->get();
        $items = Item::where('is_active', true)->where('is_sales_item', true)->orderBy('name')->get();
        return view('quotations.create', compact('customers', 'items'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'quotation_date' => 'required|date',
            'valid_till' => 'nullable|date|after:quotation_date',
            'remarks' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.qty' => 'required|numeric|min:0.001',
            'items.*.rate' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $quotation = Quotation::create([
                'company_id' => auth()->user()->company_id,
                'quotation_no' => Quotation::generateQuotationNo(),
                'customer_id' => $validated['customer_id'],
                'quotation_date' => $validated['quotation_date'],
                'valid_till' => $validated['valid_till'] ?? null,
                'remarks' => $validated['remarks'] ?? null,
                'status' => 'Draft',
                'total_amount' => 0,
            ]);

            $totalAmount = 0;
            foreach ($validated['items'] as $itemData) {
                $amount = $itemData['qty'] * $itemData['rate'];
                $totalAmount += $amount;

                QuotationItem::create([
                    'quotation_id' => $quotation->id,
                    'item_id' => $itemData['item_id'],
                    'qty' => $itemData['qty'],
                    'rate' => $itemData['rate'],
                    'amount' => $amount,
                ]);
            }

            $quotation->update(['total_amount' => $totalAmount]);

            DB::commit();
            return redirect()->route('quotations.show', $quotation)->with('success', 'Quotation created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error creating quotation: ' . $e->getMessage())->withInput();
        }
    }

    public function show(Quotation $quotation)
    {
        $quotation->load(['customer', 'items.item']);
        return view('quotations.show', compact('quotation'));
    }

    public function edit(Quotation $quotation)
    {
        if ($quotation->status !== 'Draft') {
            return redirect()->route('quotations.show', $quotation)->with('error', 'Cannot edit submitted quotation.');
        }

        $quotation->load('items.item');
        $customers = Customer::where('is_active', true)->orderBy('customer_name')->get();
        $items = Item::where('is_active', true)->where('is_sales_item', true)->orderBy('name')->get();
        return view('quotations.edit', compact('quotation', 'customers', 'items'));
    }

    public function update(Request $request, Quotation $quotation)
    {
        if ($quotation->status !== 'Draft') {
            return redirect()->route('quotations.show', $quotation)->with('error', 'Cannot update submitted quotation.');
        }

        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'quotation_date' => 'required|date',
            'valid_till' => 'nullable|date|after:quotation_date',
            'remarks' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.qty' => 'required|numeric|min:0.001',
            'items.*.rate' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $quotation->items()->delete();

            $totalAmount = 0;
            foreach ($validated['items'] as $itemData) {
                $amount = $itemData['qty'] * $itemData['rate'];
                $totalAmount += $amount;

                QuotationItem::create([
                    'quotation_id' => $quotation->id,
                    'item_id' => $itemData['item_id'],
                    'qty' => $itemData['qty'],
                    'rate' => $itemData['rate'],
                    'amount' => $amount,
                ]);
            }

            $quotation->update([
                'customer_id' => $validated['customer_id'],
                'quotation_date' => $validated['quotation_date'],
                'valid_till' => $validated['valid_till'] ?? null,
                'remarks' => $validated['remarks'] ?? null,
                'total_amount' => $totalAmount,
            ]);

            DB::commit();
            return redirect()->route('quotations.show', $quotation)->with('success', 'Quotation updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error updating quotation: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(Quotation $quotation)
    {
        if ($quotation->status !== 'Draft') {
            return redirect()->route('quotations.index')->with('error', 'Cannot delete submitted quotation.');
        }

        $quotation->items()->delete();
        $quotation->delete();

        return redirect()->route('quotations.index')->with('success', 'Quotation deleted successfully.');
    }

    public function submit(Quotation $quotation)
    {
        if ($quotation->status !== 'Draft') {
            return redirect()->route('quotations.show', $quotation)->with('error', 'Quotation already submitted.');
        }

        $quotation->update(['status' => 'Submitted']);
        return redirect()->route('quotations.show', $quotation)->with('success', 'Quotation submitted successfully.');
    }

    public function cancel(Quotation $quotation)
    {
        if ($quotation->status === 'Cancelled') {
            return redirect()->route('quotations.show', $quotation)->with('error', 'Quotation already cancelled.');
        }

        $quotation->update(['status' => 'Cancelled']);
        return redirect()->route('quotations.show', $quotation)->with('success', 'Quotation cancelled successfully.');
    }
}

