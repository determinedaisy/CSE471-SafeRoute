<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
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
        'route_polyline',
        'last_latitude',
        'last_longitude',
        'last_location_at',
        'checkin_contact_ids',
        'checkin_grace_seconds',
        'checkin_reminded_at',
        'checkin_alerted_at',
        'checkin_delivery',
    ];

    protected $hidden = ['tracking_token'];

    protected $casts = [
        'started_at' => 'datetime',
        'expected_arrival' => 'datetime',
        'ended_at' => 'datetime',
        'last_location_at' => 'datetime',
        'checkin_contact_ids' => 'array',
        'checkin_grace_seconds' => 'integer',
        'checkin_reminded_at' => 'datetime',
        'checkin_alerted_at' => 'datetime',
        'checkin_delivery' => 'array',
    ];

    public function user()  #one user may have many trips
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Public live-tracking page for this trip (creates the token the first time).
     * The page itself reads its data from GET /api/track/{token}.
     */
    public function trackingUrl(): ?string
    {
        // Lock against completion and concurrent SOS requests.
        return DB::transaction(function () {
            $trip = self::whereKey($this->getKey())->lockForUpdate()->first();
            if (!$trip || $trip->ended_at || !in_array($trip->status, ['active', 'emergency'], true)) {
                return null;
            }
            if (!$trip->tracking_token) {
                $trip->forceFill(['tracking_token' => Str::random(40)])->save();
            }
            $this->tracking_token = $trip->tracking_token;
            return PublicLink::to('/track/' . $trip->tracking_token);
        });
    }

    public function trackingApiUrl(): ?string
    {
        return $this->tracking_token ? url('/api/track/' . $this->tracking_token) : null;
    }
}
