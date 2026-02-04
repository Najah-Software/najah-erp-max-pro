<?php

namespace App\Http\Controllers;

use App\Models\LeaveApplication;
use App\Models\Employee;
use App\Models\LeaveType;
use Illuminate\Http\Request;

class LeaveApplicationController extends Controller
{
    public function index()
    {
        $leaves = LeaveApplication::with('employee', 'leaveType')->latest()->paginate(20);
        return view('hrm.leaves.index', compact('leaves'));
    }

    public function create()
    {
        $employees = Employee::where('status', 'Active')->get();
        $leaveTypes = LeaveType::where('is_active', true)->get();
        return view('hrm.leaves.create', compact('employees', 'leaveTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'leave_type_id' => 'required|exists:leave_types,id',
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
            'reason' => 'required|string',
        ]);

        $from = \Carbon\Carbon::parse($validated['from_date']);
        $to = \Carbon\Carbon::parse($validated['to_date']);
        $validated['total_days'] = $from->diffInDays($to) + 1;

        LeaveApplication::create($validated);
        return redirect()->route('leaves.index')->with('success', 'Leave application created successfully.');
    }

    public function approve(LeaveApplication $leave)
    {
        $leave->update([
            'status' => 'Approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);
        return redirect()->back()->with('success', 'Leave application approved.');
    }

    public function reject(Request $request, LeaveApplication $leave)
    {
        $leave->update([
            'status' => 'Rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'rejection_reason' => $request->rejection_reason,
        ]);
        return redirect()->back()->with('success', 'Leave application rejected.');
    }
}

