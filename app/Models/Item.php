<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Item extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company_id',
        'item_code',
        'name',
        'barcode',
        'item_group_id',
        'unit_of_measure',
        'standard_rate',
        'standard_cost',
        'description',
        'image',
        'is_stock_item',
        'is_sales_item',
        'is_purchase_item',
        'has_batch_no',
        'has_serial_no',
        'min_order_qty',
        'reorder_level',
        'reorder_qty',
        'is_active',
    ];

    protected $casts = [
        'standard_rate' => 'decimal:2',
        'standard_cost' => 'decimal:2',
        'is_stock_item' => 'boolean',
        'is_sales_item' => 'boolean',
        'is_purchase_item' => 'boolean',
        'has_batch_no' => 'boolean',
        'has_serial_no' => 'boolean',
        'min_order_qty' => 'decimal:2',
        'reorder_level' => 'decimal:2',
        'reorder_qty' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function itemGroup()
    {
        return $this->belongsTo(ItemGroup::class);
    }

    public function salesOrderItems()
    {
        return $this->hasMany(SalesOrderItem::class);
    }

    public function salesInvoiceItems()
    {
        return $this->hasMany(SalesInvoiceItem::class);
    }

    public function purchaseOrderItems()
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }

    public function purchaseInvoiceItems()
    {
        return $this->hasMany(PurchaseInvoiceItem::class);
    }

    public function stockLedger()
    {
        return $this->hasMany(StockLedger::class);
    }
}
