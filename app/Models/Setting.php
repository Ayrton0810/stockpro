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
        'receipt_footer',
    ];
}