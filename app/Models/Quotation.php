<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Quotation extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company_id',
        'quotation_no',
        'customer_id',
        'quotation_date',
        'valid_till',
        'remarks',
        'status',
        'total_amount',
    ];

    protected $casts = [
        'quotation_date' => 'date',
        'valid_till' => 'date',
        'total_amount' => 'decimal:2',
    ];

    public static function generateQuotationNo()
    {
        $prefix = 'QTN-' . date('Ym') . '-';
        $lastEntry = self::where('quotation_no', 'like', $prefix . '%')
            ->orderBy('quotation_no', 'desc')
            ->first();
        
        if ($lastEntry) {
            $lastNumber = intval(substr($lastEntry->quotation_no, -4));
            return $prefix . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        }
        
        return $prefix . '0001';
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(QuotationItem::class);
    }
}

