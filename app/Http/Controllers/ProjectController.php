<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Customer;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with('customer', 'projectManager')->latest()->paginate(20);
        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        $customers = Customer::where('is_active', true)->get();
        return view('projects.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'budget' => 'nullable|numeric|min:0',
        ]);

        $validated['project_code'] = 'PRJ-' . date('Ymd') . '-' . str_pad(Project::count() + 1, 4, '0', STR_PAD_LEFT);
        $validated['created_by'] = auth()->id();

        Project::create($validated);
        return redirect()->route('projects.index')->with('success', 'Project created successfully.');
    }

    public function show(Project $project)
    {
        $project->load('customer', 'projectManager', 'tasks', 'timeLogs');
        return view('projects.show', compact('project'));
    }
}

