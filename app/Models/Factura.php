<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Factura extends Model
{
    protected $fillable = [
        'venta_id',
        'customer_id',
        'company_id',
        'numero_factura',
        'subtotal',
        'total',
        'estado',
        'fecha_emision',
        'fecha_anulacion',
        'motivo_anulacion',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(companies::class, 'company_id');
    }

    protected $casts = [
        'fecha_emision' => 'date',
        'fecha_anulacion' => 'date',
        'subtotal' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function venta(): BelongsTo
    {
        return $this->belongsTo(Venta::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(customers::class, 'customer_id');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(FacturaDetalle::class);
    }

    public function notasCredito(): HasMany
    {
        return $this->hasMany(NotaCredito::class);
    }
}
