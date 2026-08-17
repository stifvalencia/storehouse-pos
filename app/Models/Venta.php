<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Venta extends Model
{
    protected $fillable = [
        'customer_id',
        'numero_venta',
        'metodo_pago',
        'subtotal',
        'total',
        'dinero_recibido',
        'cambio',
        'estado',
        'fecha',
    ];

    protected $casts = [
        'fecha' => 'date',
        'subtotal' => 'decimal:2',
        'total' => 'decimal:2',
        'dinero_recibido' => 'decimal:2',
        'cambio' => 'decimal:2',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(customers::class, 'customer_id');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(VentaDetalle::class);
    }

    public function factura(): HasOne
    {
        return $this->hasOne(Factura::class);
    }
}

