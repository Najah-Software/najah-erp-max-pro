<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Opportunity extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company_id',
        'opportunity_code',
        'opportunity_name',
        'lead_id',
        'customer_id',
        'opportunity_type',
        'stage',
        'expected_value',
        'probability',
        'expected_closing_date',
        'actual_closing_date',
        'description',
        'status',
        'assigned_to',
        'created_by',
    ];

    protected $casts = [
        'expected_value' => 'decimal:2',
        'probability' => 'decimal:2',
        'expected_closing_date' => 'date',
        'actual_closing_date' => 'date',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

