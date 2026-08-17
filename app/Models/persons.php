<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class persons extends Model
{
    protected $fillable = [
        'last_name',
        'age',
        'email',
        'phone'
    ];
}