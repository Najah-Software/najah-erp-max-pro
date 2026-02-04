<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebOrderItem extends Model
{
    protected $fillable = [
        'web_order_id',
        'item_id',
        'item_name',
        'item_code',
        'qty',
        'rate',
        'amount',
    ];

    protected $casts = [
        'qty' => 'decimal:3',
        'rate' => 'decimal:2',
        'amount' => 'decimal:2',
    ];

    public function webOrder()
    {
        return $this->belongsTo(WebOrder::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}

