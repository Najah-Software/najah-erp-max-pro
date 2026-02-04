<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Account extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company_id',
        'account_code',
        'account_name',
        'account_type_id',
        'parent_account_id',
        'root_type',
        'is_group',
        'opening_balance',
        'current_balance',
        'currency',
        'is_frozen',
        'is_system',
        'description',
    ];

    protected $casts = [
        'is_group' => 'boolean',
        'opening_balance' => 'decimal:2',
        'current_balance' => 'decimal:2',
        'is_frozen' => 'boolean',
        'is_system' => 'boolean',
    ];

    // Relationships
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function accountType()
    {
        return $this->belongsTo(AccountType::class);
    }

    public function parentAccount()
    {
        return $this->belongsTo(Account::class, 'parent_account_id');
    }

    public function childAccounts()
    {
        return $this->hasMany(Account::class, 'parent_account_id');
    }

    public function glEntries()
    {
        return $this->hasMany(GLEntry::class);
    }
}
