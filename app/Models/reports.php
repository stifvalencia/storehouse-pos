<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class reports extends Model
{
    protected $fillable = [
        'type',
        'amount',
        'total',
        'date',
        'state',
        'invoice',
        'cashier',
    ];
}
