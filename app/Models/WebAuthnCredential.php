<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebAuthnCredential extends Model
{
    protected $table = 'webauthn_credentials';

    protected $fillable = [
        'user_id',
        'credential_id',
        'public_key_credential_source',
        'type',
        'transports',
    ];

    protected $casts = [
        'transports' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
