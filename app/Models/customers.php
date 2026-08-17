<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class customers extends Model
{
    protected $fillable = [
        'name',
        'email',
        'document_type',
        'document',
        'phone',
        'address',
        'photo',
        'quota',
    ];

    public function ventas(): HasMany
    {
        return $this->hasMany(Venta::class, 'customer_id');
    }
}
