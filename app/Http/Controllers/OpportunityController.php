<?php

namespace App\Http\Controllers;

use App\Models\Opportunity;
use App\Models\Lead;
use App\Models\Customer;
use Illuminate\Http\Request;

class OpportunityController extends Controller
{
    public function index()
    {
        $opportunities = Opportunity::with('customer', 'assignedTo')->latest()->paginate(20);
        return view('crm.opportunities.index', compact('opportunities'));
    }

    public function create()
    {
        $leads = Lead::where('status', '!=', 'Converted')->get();
        $customers = Customer::where('is_active', true)->get();
        return view('crm.opportunities.create', compact('leads', 'customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'opportunity_name' => 'required|string|max:255',
            'expected_value' => 'required|numeric|min:0',
            'stage' => 'required',
        ]);

        $validated['opportunity_code'] = 'OPP-' . date('Ymd') . '-' . str_pad(Opportunity::count() + 1, 4, '0', STR_PAD_LEFT);
        $validated['created_by'] = auth()->id();

        Opportunity::create($validated);
        return redirect()->route('opportunities.index')->with('success', 'Opportunity created successfully.');
    }

    public function show(Opportunity $opportunity)
    {
        $opportunity->load('customer', 'lead', 'assignedTo');
        return view('crm.opportunities.show', compact('opportunity'));
    }
}

