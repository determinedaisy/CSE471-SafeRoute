<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrustedContactVerification extends Model
{
    protected $fillable = [
        'trusted_contact_id',
        'otp_hash',
        'expires_at',
        'attempts',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'attempts' => 'integer',
            'verified_at' => 'datetime',
        ];
    }

    public function trustedContact(): BelongsTo
    {
        return $this->belongsTo(TrustedContact::class);
    }
}