<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_name',
        'tax_id',
        'phone',
        'email',
        'address',
        'currency_symbol',
        'tax_percentage',
        'exchange_rate',
        'exchange_rate_updated_at',
        'receipt_footer',
    ];

    protected $casts = [
        'exchange_rate'            => 'float',
        'exchange_rate_updated_at' => 'datetime',
    ];
}