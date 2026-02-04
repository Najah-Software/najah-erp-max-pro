<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ItemGroup extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company_id',
        'name',
        'code',
        'parent_id',
        'is_group',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_group' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function parent()
    {
        return $this->belongsTo(ItemGroup::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(ItemGroup::class, 'parent_id');
    }

    public function items()
    {
        return $this->hasMany(Item::class);
    }
}
