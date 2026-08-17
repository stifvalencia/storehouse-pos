<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class products extends Model
{
    protected $fillable = [
        'name',
        'category',
        'price',
        'cost',
        'stock',
        'supplier',
        'barcode',
        'photo',
        'unit_of_measurement',
        'company_id',
    ];

    public function company(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(companies::class, 'company_id');
    }

    public function ventaDetalles(): HasMany
    {
        return $this->hasMany(VentaDetalle::class, 'product_id');
    }
}
