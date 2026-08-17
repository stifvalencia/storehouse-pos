<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FingerprintTemplate extends Model
{
    protected $fillable = [
        'user_id',
        'template_data',
        'finger_type',
        'status',
    ];

    protected $casts = [
        'template_data' => 'encrypted',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
