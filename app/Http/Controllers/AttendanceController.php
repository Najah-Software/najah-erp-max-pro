<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        $attendances = Attendance::with('employee')->latest()->paginate(20);
        return view('hrm.attendance.index', compact('attendances'));
    }

    public function create()
    {
        $employees = Employee::where('status', 'Active')->get();
        return view('hrm.attendance.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'attendance_date' => 'required|date',
            'check_in' => 'nullable',
            'check_out' => 'nullable',
            'status' => 'required|in:Present,Absent,Half Day,Leave,Holiday',
        ]);

        Attendance::create($validated);
        return redirect()->route('attendance.index')->with('success', 'Attendance marked successfully.');
    }
}

