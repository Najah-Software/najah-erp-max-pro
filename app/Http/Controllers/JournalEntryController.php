<?php

namespace App\Http\Controllers;

use App\Models\JournalEntry;
use App\Models\JournalEntryItem;
use App\Models\Account;
use App\Models\GLEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JournalEntryController extends Controller
{
    public function index()
    {
        $journalEntries = JournalEntry::orderBy('created_at', 'desc')->paginate(20);
        return view('journal-entry.index', compact('journalEntries'));
    }

    public function create()
    {
        $accounts = Account::where('is_active', true)->where('is_group', false)->orderBy('account_name')->get();
        return view('journal-entry.create', compact('accounts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'posting_date' => 'required|date',
            'entry_type' => 'required|string|max:100',
            'remarks' => 'nullable|string',
            'items' => 'required|array|min:2',
            'items.*.account_id' => 'required|exists:accounts,id',
            'items.*.debit' => 'nullable|numeric|min:0',
            'items.*.credit' => 'nullable|numeric|min:0',
        ]);

        // Validate debit = credit
        $totalDebit = collect($validated['items'])->sum('debit');
        $totalCredit = collect($validated['items'])->sum('credit');

        if (abs($totalDebit - $totalCredit) > 0.01) {
            return back()->with('error', 'Total debit must equal total credit.')->withInput();
        }

        DB::beginTransaction();
        try {
            $journalEntry = JournalEntry::create([
                'company_id' => auth()->user()->company_id,
                'entry_no' => JournalEntry::generateEntryNo(),
                'posting_date' => $validated['posting_date'],
                'entry_type' => $validated['entry_type'],
                'remarks' => $validated['remarks'] ?? null,
                'status' => 'Draft',
                'total_debit' => $totalDebit,
                'total_credit' => $totalCredit,
            ]);

            foreach ($validated['items'] as $itemData) {
                if (($itemData['debit'] ?? 0) > 0 || ($itemData['credit'] ?? 0) > 0) {
                    JournalEntryItem::create([
                        'journal_entry_id' => $journalEntry->id,
                        'account_id' => $itemData['account_id'],
                        'debit' => $itemData['debit'] ?? 0,
                        'credit' => $itemData['credit'] ?? 0,
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('journal-entry.show', $journalEntry)->with('success', 'Journal Entry created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error creating journal entry: ' . $e->getMessage())->withInput();
        }
    }

    public function show(JournalEntry $journalEntry)
    {
        $journalEntry->load('items.account');
        return view('journal-entry.show', compact('journalEntry'));
    }

    public function edit(JournalEntry $journalEntry)
    {
        if ($journalEntry->status !== 'Draft') {
            return redirect()->route('journal-entry.show', $journalEntry)->with('error', 'Cannot edit submitted journal entry.');
        }

        $journalEntry->load('items.account');
        $accounts = Account::where('is_active', true)->where('is_group', false)->orderBy('account_name')->get();
        return view('journal-entry.edit', compact('journalEntry', 'accounts'));
    }

    public function update(Request $request, JournalEntry $journalEntry)
    {
        if ($journalEntry->status !== 'Draft') {
            return redirect()->route('journal-entry.show', $journalEntry)->with('error', 'Cannot update submitted journal entry.');
        }

        $validated = $request->validate([
            'posting_date' => 'required|date',
            'entry_type' => 'required|string|max:100',
            'remarks' => 'nullable|string',
            'items' => 'required|array|min:2',
            'items.*.account_id' => 'required|exists:accounts,id',
            'items.*.debit' => 'nullable|numeric|min:0',
            'items.*.credit' => 'nullable|numeric|min:0',
        ]);

        $totalDebit = collect($validated['items'])->sum('debit');
        $totalCredit = collect($validated['items'])->sum('credit');

        if (abs($totalDebit - $totalCredit) > 0.01) {
            return back()->with('error', 'Total debit must equal total credit.')->withInput();
        }

        DB::beginTransaction();
        try {
            $journalEntry->items()->delete();

            foreach ($validated['items'] as $itemData) {
                if (($itemData['debit'] ?? 0) > 0 || ($itemData['credit'] ?? 0) > 0) {
                    JournalEntryItem::create([
                        'journal_entry_id' => $journalEntry->id,
                        'account_id' => $itemData['account_id'],
                        'debit' => $itemData['debit'] ?? 0,
                        'credit' => $itemData['credit'] ?? 0,
                    ]);
                }
            }

            $journalEntry->update([
                'posting_date' => $validated['posting_date'],
                'entry_type' => $validated['entry_type'],
                'remarks' => $validated['remarks'] ?? null,
                'total_debit' => $totalDebit,
                'total_credit' => $totalCredit,
            ]);

            DB::commit();
            return redirect()->route('journal-entry.show', $journalEntry)->with('success', 'Journal Entry updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error updating journal entry: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(JournalEntry $journalEntry)
    {
        if ($journalEntry->status !== 'Draft') {
            return redirect()->route('journal-entry.index')->with('error', 'Cannot delete submitted journal entry.');
        }

        $journalEntry->items()->delete();
        $journalEntry->delete();

        return redirect()->route('journal-entry.index')->with('success', 'Journal Entry deleted successfully.');
    }

    public function submit(JournalEntry $journalEntry)
    {
        if ($journalEntry->status !== 'Draft') {
            return redirect()->route('journal-entry.show', $journalEntry)->with('error', 'Journal Entry already submitted.');
        }

        DB::beginTransaction();
        try {
            foreach ($journalEntry->items as $item) {
                if ($item->debit > 0) {
                    GLEntry::create([
                        'company_id' => $journalEntry->company_id,
                        'posting_date' => $journalEntry->posting_date,
                        'account_id' => $item->account_id,
                        'voucher_type' => 'Journal Entry',
                        'voucher_no' => $journalEntry->entry_no,
                        'debit' => $item->debit,
                        'credit' => 0,
                    ]);
                }
                if ($item->credit > 0) {
                    GLEntry::create([
                        'company_id' => $journalEntry->company_id,
                        'posting_date' => $journalEntry->posting_date,
                        'account_id' => $item->account_id,
                        'voucher_type' => 'Journal Entry',
                        'voucher_no' => $journalEntry->entry_no,
                        'debit' => 0,
                        'credit' => $item->credit,
                    ]);
                }
            }

            $journalEntry->update(['status' => 'Submitted']);

            DB::commit();
            return redirect()->route('journal-entry.show', $journalEntry)->with('success', 'Journal Entry submitted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error submitting journal entry: ' . $e->getMessage());
        }
    }

    public function cancel(JournalEntry $journalEntry)
    {
        if ($journalEntry->status !== 'Submitted') {
            return redirect()->route('journal-entry.show', $journalEntry)->with('error', 'Only submitted entries can be cancelled.');
        }

        DB::beginTransaction();
        try {
            GLEntry::where('voucher_type', 'Journal Entry')
                ->where('voucher_no', $journalEntry->entry_no)
                ->delete();

            $journalEntry->update(['status' => 'Cancelled']);

            DB::commit();
            return redirect()->route('journal-entry.show', $journalEntry)->with('success', 'Journal Entry cancelled successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error cancelling journal entry: ' . $e->getMessage());
        }
    }
}

