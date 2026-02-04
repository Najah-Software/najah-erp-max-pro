<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PaymentEntry extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company_id',
        'payment_no',
        'payment_type',
        'party_type',
        'customer_id',
        'supplier_id',
        'posting_date',
        'paid_amount',
        'paid_from_account_id',
        'paid_to_account_id',
        'reference_no',
        'remarks',
        'status',
    ];

    protected $casts = [
        'posting_date' => 'date',
        'paid_amount' => 'decimal:2',
    ];

    public static function generatePaymentNo()
    {
        $prefix = 'PE-' . date('Ym') . '-';
        $lastEntry = self::where('payment_no', 'like', $prefix . '%')
            ->orderBy('payment_no', 'desc')
            ->first();
        
        if ($lastEntry) {
            $lastNumber = intval(substr($lastEntry->payment_no, -4));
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

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function paidFromAccount()
    {
        return $this->belongsTo(Account::class, 'paid_from_account_id');
    }

    public function paidToAccount()
    {
        return $this->belongsTo(Account::class, 'paid_to_account_id');
    }
}
