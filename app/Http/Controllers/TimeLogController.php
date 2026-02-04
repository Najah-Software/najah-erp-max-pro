<?php

namespace App\Http\Controllers;

use App\Models\TimeLog;
use App\Models\Project;
use App\Models\Employee;
use Illuminate\Http\Request;

class TimeLogController extends Controller
{
    public function index()
    {
        $timeLogs = TimeLog::with('project', 'employee')->latest()->paginate(20);
        return view('projects.time-logs.index', compact('timeLogs'));
    }

    public function create()
    {
        $projects = Project::where('status', '!=', 'Cancelled')->get();
        $employees = Employee::where('status', 'Active')->get();
        return view('projects.time-logs.create', compact('projects', 'employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'employee_id' => 'required|exists:employees,id',
            'time_log_date' => 'required|date',
            'from_time' => 'required',
            'to_time' => 'required|after:from_time',
            'description' => 'nullable|string',
        ]);

        $from = \Carbon\Carbon::parse($validated['time_log_date'] . ' ' . $validated['from_time']);
        $to = \Carbon\Carbon::parse($validated['time_log_date'] . ' ' . $validated['to_time']);
        $validated['hours'] = $from->diffInHours($to);

        TimeLog::create($validated);
        return redirect()->route('time-logs.index')->with('success', 'Time log created successfully.');
    }
}

