<?php

namespace App\Safety\Verification\Models;

use Illuminate\Database\Eloquent\Model;

class LocationPing extends Model
{
    protected $table = 'safety_location_pings';

    public $timestamps = false;

    protected $fillable = ['user_id', 'latitude', 'longitude', 'recorded_at'];

    protected $casts = ['recorded_at' => 'datetime'];
}
