<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SavedRoute extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'start_location',
        'destination',
        'travel_mode',
        'distance_km',
        'estimated_duration_minutes',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
