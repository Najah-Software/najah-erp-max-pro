<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WebProduct extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company_id',
        'item_id',
        'slug',
        'meta_title',
        'meta_description',
        'short_description',
        'description',
        'images',
        'web_price',
        'compare_at_price',
        'is_published',
        'is_featured',
        'sort_order',
        'views_count',
        'sales_count',
        'rating',
        'reviews_count',
        'tags',
    ];

    protected $casts = [
        'images' => 'array',
        'tags' => 'array',
        'web_price' => 'decimal:2',
        'compare_at_price' => 'decimal:2',
        'is_published' => 'boolean',
        'is_featured' => 'boolean',
        'rating' => 'decimal:2',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}

