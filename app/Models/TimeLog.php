<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TimeLog extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company_id',
        'project_id',
        'project_task_id',
        'employee_id',
        'time_log_date',
        'from_time',
        'to_time',
        'hours',
        'description',
        'billing_status',
        'billing_rate',
        'billing_amount',
        'status',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'time_log_date' => 'date',
        'hours' => 'decimal:2',
        'billing_rate' => 'decimal:2',
        'billing_amount' => 'decimal:2',
        'approved_at' => 'datetime',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function projectTask()
    {
        return $this->belongsTo(ProjectTask::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}

