<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    public function index()
    {
        $campaigns = Campaign::with('assignedTo')->latest()->paginate(20);
        return view('crm.campaigns.index', compact('campaigns'));
    }

    public function create()
    {
        return view('crm.campaigns.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'campaign_name' => 'required|string|max:255',
            'campaign_type' => 'required',
            'start_date' => 'required|date',
        ]);

        $validated['campaign_code'] = 'CAMP-' . date('Ymd') . '-' . str_pad(Campaign::count() + 1, 4, '0', STR_PAD_LEFT);
        $validated['created_by'] = auth()->id();

        Campaign::create($validated);
        return redirect()->route('campaigns.index')->with('success', 'Campaign created successfully.');
    }

    public function show(Campaign $campaign)
    {
        return view('crm.campaigns.show', compact('campaign'));
    }
}

