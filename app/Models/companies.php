<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class companies extends Model
{
    protected $fillable = [
        'name',
        'nit',
        'address',
        'phone',
        'email',
        'city',
        'logo',
    ];
}
