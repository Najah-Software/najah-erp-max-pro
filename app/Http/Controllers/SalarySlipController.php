<?php

namespace App\Http\Controllers;

use App\Models\SalarySlip;
use App\Models\Employee;
use Illuminate\Http\Request;

class SalarySlipController extends Controller
{
    public function index()
    {
        $salarySlips = SalarySlip::with('employee')->latest()->paginate(20);
        return view('hrm.salary-slips.index', compact('salarySlips'));
    }

    public function create()
    {
        $employees = Employee::where('status', 'Active')->get();
        return view('hrm.salary-slips.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'salary_period_start' => 'required|date',
            'salary_period_end' => 'required|date|after:salary_period_start',
            'payment_date' => 'required|date',
        ]);

        $validated['salary_slip_no'] = 'SLP-' . date('Ymd') . '-' . str_pad(SalarySlip::count() + 1, 4, '0', STR_PAD_LEFT);
        $validated['created_by'] = auth()->id();

        SalarySlip::create($validated);
        return redirect()->route('salary-slips.index')->with('success', 'Salary slip created successfully.');
    }

    public function show(SalarySlip $salarySlip)
    {
        $salarySlip->load('employee', 'items.salaryComponent');
        return view('hrm.salary-slips.show', compact('salarySlip'));
    }
}

