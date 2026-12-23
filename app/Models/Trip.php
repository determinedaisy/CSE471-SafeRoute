<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Support\PublicLink;
use App\Events\TripChanged;
use Illuminate\Support\Facades\Log;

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

    protected static function booted(): void
    {
        static::created(function (Trip $trip) {
            $trip->publishTripChange(true, []);
        });
        static::updated(function (Trip $trip) {
            $ownerChanged = $trip->wasChanged([
                'status', 'ended_at', 'expected_arrival', 'tracking_token',
                'checkin_reminded_at', 'checkin_alerted_at', 'checkin_delivery',
                'checkin_contact_ids', 'checkin_grace_seconds',
            ]);
            $trackingChanged = $trip->wasChanged([
                'status', 'ended_at', 'tracking_token', 'route_polyline',
                'last_latitude', 'last_longitude', 'last_location_at',
                'start_location', 'destination',
            ]);
            if ($ownerChanged || $trackingChanged) {
                $trip->publishTripChange($ownerChanged, $trackingChanged
                    ? [$trip->getOriginal('tracking_token'), $trip->tracking_token]
                    : []);
            }
        });
    }

    // The scheduler and existing location/SOS controllers keep their own
    // transactions. Publish only after committed state is visible to readers.
    public function publishTripChange(bool $owner, array $tokens): void
    {
        if (config('broadcasting.default') !== 'reverb') {
            return;
        }

        $channels = $owner ? ['trip-owner.' . $this->user_id] : [];
        foreach ($tokens as $token) {
            if (is_string($token) && $token !== '') {
                $channels[] = 'trip-tracking.' . hash('sha256', $token);
            }
        }
        $channels = array_values(array_unique($channels));
        if (!$channels) {
            return;
        }

        $notify = static function () use ($channels) {
            try {
                event(new TripChanged($channels));
            } catch (\Throwable $e) {
                // An unavailable WebSocket server must not undo a trip or
                // prevent Telegram/SOS delivery after the database commit.
                Log::warning('SafeRoute realtime broadcast failed', ['type' => get_class($e)]);
            }
        };

        $connection = $this->getConnection();
        if ($connection->transactionLevel() > 0) {
            $connection->afterCommit($notify);
        } else {
            $notify();
        }
    }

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
