<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JournalEntry extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company_id',
        'entry_no',
        'posting_date',
        'entry_type',
        'remarks',
        'status',
        'total_debit',
        'total_credit',
    ];

    protected $casts = [
        'posting_date' => 'date',
        'total_debit' => 'decimal:2',
        'total_credit' => 'decimal:2',
    ];

    public static function generateEntryNo()
    {
        $prefix = 'JE-' . date('Ym') . '-';
        $lastEntry = self::where('entry_no', 'like', $prefix . '%')
            ->orderBy('entry_no', 'desc')
            ->first();
        
        if ($lastEntry) {
            $lastNumber = intval(substr($lastEntry->entry_no, -4));
            return $prefix . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        }
        
        return $prefix . '0001';
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function items()
    {
        return $this->hasMany(JournalEntryItem::class);
    }
}
