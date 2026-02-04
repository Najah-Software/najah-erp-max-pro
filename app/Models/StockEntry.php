<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StockEntry extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company_id',
        'entry_no',
        'stock_entry_type',
        'posting_date',
        'source_warehouse_id',
        'target_warehouse_id',
        'remarks',
        'status',
        'total_amount',
    ];

    protected $casts = [
        'posting_date' => 'date',
        'total_amount' => 'decimal:2',
    ];

    public static function generateEntryNo()
    {
        $prefix = 'SE-' . date('Ym') . '-';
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

    public function sourceWarehouse()
    {
        return $this->belongsTo(Warehouse::class, 'source_warehouse_id');
    }

    public function targetWarehouse()
    {
        return $this->belongsTo(Warehouse::class, 'target_warehouse_id');
    }

    public function items()
    {
        return $this->hasMany(StockEntryItem::class);
    }
}

