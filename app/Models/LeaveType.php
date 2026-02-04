<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LeaveType extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company_id',
        'name',
        'code',
        'max_days_per_year',
        'is_carry_forward',
        'is_encashable',
        'is_half_day_allowed',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_carry_forward' => 'boolean',
        'is_encashable' => 'boolean',
        'is_half_day_allowed' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function leaveApplications()
    {
        return $this->hasMany(LeaveApplication::class);
    }
}

