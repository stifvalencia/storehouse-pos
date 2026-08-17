<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class invoices extends Model
{
    protected $fillable = [
        'description',
        'amount',
        'price',
        'customer',
        'date',
        'state',
    ];
}
