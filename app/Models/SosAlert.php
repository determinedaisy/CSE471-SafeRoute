<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SosAlert extends Model
{
    protected $fillable = [
        'trip_id',
        'user_id',
        'alert_type',
        'latitude',
        'longitude',
        'message',
        'status',
        'triggered_at',
        'resolved_at',
        'escalation_count',
        'last_escalated_at',
    ];

    protected $casts = [
        'triggered_at' => 'datetime',
        'resolved_at' => 'datetime',
        'last_escalated_at' => 'datetime',
        'escalation_count' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }
        public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }
}