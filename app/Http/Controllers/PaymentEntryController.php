<?php

namespace App\Http\Controllers;

use App\Models\PaymentEntry;
use App\Models\Customer;
use App\Models\Supplier;
use App\Models\Account;
use App\Models\GLEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentEntryController extends Controller
{
    public function index(Request $request)
    {
        $query = PaymentEntry::with(['customer', 'supplier', 'paidFromAccount', 'paidToAccount'])
            ->orderBy('created_at', 'desc');

        if ($request->filled('party_type')) {
            $query->where('party_type', $request->party_type);
        }

        $paymentEntries = $query->paginate(20);
        return view('payment-entry.index', compact('paymentEntries'));
    }

    public function create(Request $request)
    {
        $customers = Customer::where('is_active', true)->orderBy('customer_name')->get();
        $suppliers = Supplier::where('is_active', true)->orderBy('supplier_name')->get();
        $accounts = Account::where('is_active', true)->where('is_group', false)->orderBy('account_name')->get();
        $partyType = $request->get('party_type', 'Customer');
        
        return view('payment-entry.create', compact('customers', 'suppliers', 'accounts', 'partyType'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'payment_type' => 'required|in:Receive,Pay',
            'party_type' => 'required|in:Customer,Supplier',
            'party_id' => 'required|integer',
            'posting_date' => 'required|date',
            'paid_amount' => 'required|numeric|min:0.01',
            'paid_from_account_id' => 'nullable|exists:accounts,id',
            'paid_to_account_id' => 'nullable|exists:accounts,id',
            'reference_no' => 'nullable|string|max:100',
            'remarks' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $paymentEntry = PaymentEntry::create([
                'company_id' => auth()->user()->company_id,
                'payment_no' => PaymentEntry::generatePaymentNo(),
                'payment_type' => $validated['payment_type'],
                'party_type' => $validated['party_type'],
                'customer_id' => $validated['party_type'] === 'Customer' ? $validated['party_id'] : null,
                'supplier_id' => $validated['party_type'] === 'Supplier' ? $validated['party_id'] : null,
                'posting_date' => $validated['posting_date'],
                'paid_amount' => $validated['paid_amount'],
                'paid_from_account_id' => $validated['paid_from_account_id'] ?? null,
                'paid_to_account_id' => $validated['paid_to_account_id'] ?? null,
                'reference_no' => $validated['reference_no'] ?? null,
                'remarks' => $validated['remarks'] ?? null,
                'status' => 'Draft',
            ]);

            DB::commit();
            return redirect()->route('payment-entry.show', $paymentEntry)->with('success', 'Payment Entry created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error creating payment entry: ' . $e->getMessage())->withInput();
        }
    }

    public function show(PaymentEntry $paymentEntry)
    {
        $paymentEntry->load(['customer', 'supplier', 'paidFromAccount', 'paidToAccount']);
        return view('payment-entry.show', compact('paymentEntry'));
    }

    public function edit(PaymentEntry $paymentEntry)
    {
        if ($paymentEntry->status !== 'Draft') {
            return redirect()->route('payment-entry.show', $paymentEntry)->with('error', 'Cannot edit submitted payment entry.');
        }

        $customers = Customer::where('is_active', true)->orderBy('customer_name')->get();
        $suppliers = Supplier::where('is_active', true)->orderBy('supplier_name')->get();
        $accounts = Account::where('is_active', true)->where('is_group', false)->orderBy('account_name')->get();
        
        return view('payment-entry.edit', compact('paymentEntry', 'customers', 'suppliers', 'accounts'));
    }

    public function update(Request $request, PaymentEntry $paymentEntry)
    {
        if ($paymentEntry->status !== 'Draft') {
            return redirect()->route('payment-entry.show', $paymentEntry)->with('error', 'Cannot update submitted payment entry.');
        }

        $validated = $request->validate([
            'payment_type' => 'required|in:Receive,Pay',
            'party_type' => 'required|in:Customer,Supplier',
            'party_id' => 'required|integer',
            'posting_date' => 'required|date',
            'paid_amount' => 'required|numeric|min:0.01',
            'paid_from_account_id' => 'nullable|exists:accounts,id',
            'paid_to_account_id' => 'nullable|exists:accounts,id',
            'reference_no' => 'nullable|string|max:100',
            'remarks' => 'nullable|string',
        ]);

        $paymentEntry->update([
            'payment_type' => $validated['payment_type'],
            'party_type' => $validated['party_type'],
            'customer_id' => $validated['party_type'] === 'Customer' ? $validated['party_id'] : null,
            'supplier_id' => $validated['party_type'] === 'Supplier' ? $validated['party_id'] : null,
            'posting_date' => $validated['posting_date'],
            'paid_amount' => $validated['paid_amount'],
            'paid_from_account_id' => $validated['paid_from_account_id'] ?? null,
            'paid_to_account_id' => $validated['paid_to_account_id'] ?? null,
            'reference_no' => $validated['reference_no'] ?? null,
            'remarks' => $validated['remarks'] ?? null,
        ]);

        return redirect()->route('payment-entry.show', $paymentEntry)->with('success', 'Payment Entry updated successfully.');
    }

    public function destroy(PaymentEntry $paymentEntry)
    {
        if ($paymentEntry->status !== 'Draft') {
            return redirect()->route('payment-entry.index')->with('error', 'Cannot delete submitted payment entry.');
        }

        $paymentEntry->delete();

        return redirect()->route('payment-entry.index')->with('success', 'Payment Entry deleted successfully.');
    }

    public function submit(PaymentEntry $paymentEntry)
    {
        if ($paymentEntry->status !== 'Draft') {
            return redirect()->route('payment-entry.show', $paymentEntry)->with('error', 'Payment Entry already submitted.');
        }

        DB::beginTransaction();
        try {
            // Create GL entries based on payment type
            if ($paymentEntry->payment_type === 'Receive') {
                // Debit the receiving account (cash/bank)
                if ($paymentEntry->paid_to_account_id) {
                    GLEntry::create([
                        'company_id' => $paymentEntry->company_id,
                        'posting_date' => $paymentEntry->posting_date,
                        'account_id' => $paymentEntry->paid_to_account_id,
                        'voucher_type' => 'Payment Entry',
                        'voucher_no' => $paymentEntry->payment_no,
                        'debit' => $paymentEntry->paid_amount,
                        'credit' => 0,
                    ]);
                }
            } else {
                // Credit the paying account (cash/bank)
                if ($paymentEntry->paid_from_account_id) {
                    GLEntry::create([
                        'company_id' => $paymentEntry->company_id,
                        'posting_date' => $paymentEntry->posting_date,
                        'account_id' => $paymentEntry->paid_from_account_id,
                        'voucher_type' => 'Payment Entry',
                        'voucher_no' => $paymentEntry->payment_no,
                        'debit' => 0,
                        'credit' => $paymentEntry->paid_amount,
                    ]);
                }
            }

            $paymentEntry->update(['status' => 'Submitted']);

            DB::commit();
            return redirect()->route('payment-entry.show', $paymentEntry)->with('success', 'Payment Entry submitted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error submitting payment entry: ' . $e->getMessage());
        }
    }

    public function cancel(PaymentEntry $paymentEntry)
    {
        if ($paymentEntry->status !== 'Submitted') {
            return redirect()->route('payment-entry.show', $paymentEntry)->with('error', 'Only submitted entries can be cancelled.');
        }

        DB::beginTransaction();
        try {
            GLEntry::where('voucher_type', 'Payment Entry')
                ->where('voucher_no', $paymentEntry->payment_no)
                ->delete();

            $paymentEntry->update(['status' => 'Cancelled']);

            DB::commit();
            return redirect()->route('payment-entry.show', $paymentEntry)->with('success', 'Payment Entry cancelled successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error cancelling payment entry: ' . $e->getMessage());
        }
    }
}

