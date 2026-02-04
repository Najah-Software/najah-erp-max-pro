<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SalarySlip extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company_id',
        'employee_id',
        'salary_slip_no',
        'salary_period_start',
        'salary_period_end',
        'payment_date',
        'base_salary',
        'total_earnings',
        'total_deductions',
        'net_pay',
        'working_days',
        'present_days',
        'absent_days',
        'leave_days',
        'overtime_hours',
        'status',
        'created_by',
        'paid_by',
        'paid_at',
        'remarks',
    ];

    protected $casts = [
        'salary_period_start' => 'date',
        'salary_period_end' => 'date',
        'payment_date' => 'date',
        'base_salary' => 'decimal:2',
        'total_earnings' => 'decimal:2',
        'total_deductions' => 'decimal:2',
        'net_pay' => 'decimal:2',
        'overtime_hours' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function paidBy()
    {
        return $this->belongsTo(User::class, 'paid_by');
    }

    public function items()
    {
        return $this->hasMany(SalarySlipItem::class);
    }
}

