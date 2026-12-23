<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

class TripChanged implements ShouldBroadcastNow
{
    public function __construct(private array $channels) {}

    public function broadcastOn(): array
    {
        return array_map(fn (string $name) => new PrivateChannel($name), $this->channels);
    }

    public function broadcastAs(): string
    {
        return 'trip.changed';
    }

    public function broadcastWith(): array
    {
        // Notify only. Clients re-read the authorized API, so revoked tracking
        // links cannot receive coordinates even if a socket remains subscribed.
        return ['changed' => true];
    }
}
