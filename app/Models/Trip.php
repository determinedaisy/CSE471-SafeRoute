<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Support\PublicLink;

class Trip extends Model
{
    protected $fillable = [
        'user_id',
        'start_location',
        'destination',
        'start_latitude',
        'start_longitude',
        'destination_latitude',
        'destination_longitude',
        'travel_mode',
        'distance_km',
        'estimated_duration_minutes',
        'started_at',
        'expected_arrival',
        'ended_at',
        'status',
        'tracking_token',
        'last_latitude',
        'last_longitude',
        'last_location_at',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'expected_arrival' => 'datetime',
        'ended_at' => 'datetime',
        'last_location_at' => 'datetime',
    ];

    public function user()  #one user may have many trips
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Public live-tracking page for this trip (creates the token the first time).
     * The page itself reads its data from GET /api/track/{token}.
     */
    public function trackingUrl(): string
    {
        if (!$this->tracking_token) {
            $this->forceFill(['tracking_token' => Str::random(40)])->save();
        }

        return PublicLink::to('/track/' . $this->tracking_token);
    }

    public function trackingApiUrl(): ?string
    {
        return $this->tracking_token ? url('/api/track/' . $this->tracking_token) : null;
    }
}
