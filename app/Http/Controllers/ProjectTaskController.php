<?php

namespace App\Http\Controllers;

use App\Models\ProjectTask;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectTaskController extends Controller
{
    public function index()
    {
        $tasks = ProjectTask::with('project', 'assignedTo')->latest()->paginate(20);
        return view('projects.tasks.index', compact('tasks'));
    }

    public function create()
    {
        $projects = Project::where('status', '!=', 'Cancelled')->get();
        return view('projects.tasks.create', compact('projects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'task_name' => 'required|string|max:255',
            'due_date' => 'nullable|date',
        ]);

        $validated['task_code'] = 'TASK-' . date('Ymd') . '-' . str_pad(ProjectTask::count() + 1, 4, '0', STR_PAD_LEFT);

        ProjectTask::create($validated);
        return redirect()->route('project-tasks.index')->with('success', 'Task created successfully.');
    }

    public function show(ProjectTask $projectTask)
    {
        $projectTask->load('project', 'assignedTo', 'timeLogs');
        return view('projects.tasks.show', compact('projectTask'));
    }
}

