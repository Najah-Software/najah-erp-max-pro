<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectTask extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company_id',
        'project_id',
        'task_code',
        'task_name',
        'description',
        'priority',
        'status',
        'start_date',
        'due_date',
        'completed_date',
        'progress_percentage',
        'estimated_hours',
        'actual_hours',
        'assigned_to',
        'parent_task_id',
        'sort_order',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'due_date' => 'date',
        'completed_date' => 'date',
        'estimated_hours' => 'decimal:2',
        'actual_hours' => 'decimal:2',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function parentTask()
    {
        return $this->belongsTo(ProjectTask::class, 'parent_task_id');
    }

    public function subTasks()
    {
        return $this->hasMany(ProjectTask::class, 'parent_task_id');
    }

    public function timeLogs()
    {
        return $this->hasMany(TimeLog::class);
    }
}

