<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrustedContactVerification extends Model
{
    protected $fillable = [
        'trusted_contact_id',
        'otp_hash',
        'expires_at',
        'attempts',
        'verified_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'verified_at' => 'datetime',
    ];
}
