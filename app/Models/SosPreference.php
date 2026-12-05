<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SosPreference extends Model
{
    protected $fillable = [
        'user_id',
        'preset_message',
    ];
}
