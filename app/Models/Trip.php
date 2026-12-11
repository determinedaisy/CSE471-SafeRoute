<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'expected_arrival' => 'datetime',
        'ended_at' => 'datetime',
    ];

    public function user()  #one user may have many trips 
    {
        return $this->belongsTo(User::class);
    }
}