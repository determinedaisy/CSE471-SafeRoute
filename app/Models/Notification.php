<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    protected $fillable = [
        'user_id',
        'trip_id',
        'sos_alert_id',
        'trusted_contact_id',
        'type',
        'recipient',
        'message',
        'status',
        'sent_at',
        'acknowledged_at',
        'acknowledgement_token_hash',
        'acknowledgement_response',
        'handed_off_at',
    ];

    protected $hidden = [
        'acknowledgement_token_hash',
    ];

    protected function casts(): array
    {
        return [
            'sent_at' => 'datetime',
            'acknowledged_at' => 'datetime',
            'handed_off_at' => 'datetime',
        ];
    }

    public function sosAlert(): BelongsTo
    {
        return $this->belongsTo(SosAlert::class);
    }

    public function trustedContact(): BelongsTo
    {
        return $this->belongsTo(TrustedContact::class);
    }
}
