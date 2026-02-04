<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function index()
    {
        $leads = Lead::with('assignedTo')->latest()->paginate(20);
        return view('crm.leads.index', compact('leads'));
    }

    public function create()
    {
        return view('crm.leads.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'lead_name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
        ]);

        $validated['lead_code'] = 'LEAD-' . date('Ymd') . '-' . str_pad(Lead::count() + 1, 4, '0', STR_PAD_LEFT);
        $validated['created_by'] = auth()->id();

        Lead::create($validated);
        return redirect()->route('leads.index')->with('success', 'Lead created successfully.');
    }

    public function show(Lead $lead)
    {
        $lead->load('opportunities');
        return view('crm.leads.show', compact('lead'));
    }

    public function convert(Lead $lead)
    {
        $lead->update([
            'status' => 'Converted',
            'converted_at' => now(),
        ]);
        return redirect()->back()->with('success', 'Lead converted successfully.');
    }
}

