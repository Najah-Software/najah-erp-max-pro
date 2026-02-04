<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalarySlipItem extends Model
{
    protected $fillable = [
        'salary_slip_id',
        'salary_component_id',
        'amount',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function salarySlip()
    {
        return $this->belongsTo(SalarySlip::class);
    }

    public function salaryComponent()
    {
        return $this->belongsTo(SalaryComponent::class);
    }
}

