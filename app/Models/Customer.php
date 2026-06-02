<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    use HasFactory;

    protected $primaryKey = 'cust_id';

    protected $fillable = [
        'name',
        'phone',
        'address',
        'email',
        'national_id',
    ];

    public function accounts(): HasMany
    {
        return $this->hasMany(Account::class, 'cust_id');
    }
}
