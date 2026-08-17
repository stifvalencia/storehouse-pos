<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class suppliers extends Model
{
    protected $fillable = [
        'name',
        'email',
        'company_email',
        'phone',
        'company_phone',
        'product',
        'photo',
        'company',
    ];
}
