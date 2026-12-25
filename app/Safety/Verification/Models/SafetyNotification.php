<?php

namespace App\Safety\Verification\Models;

use Illuminate\Database\Eloquent\Model;

class SafetyNotification extends Model
{
    protected $table = 'safety_notifications';

    protected $fillable = ['user_id', 'report_id', 'type', 'title', 'body', 'read_at', 'emailed_at'];

    protected $casts = ['read_at' => 'datetime', 'emailed_at' => 'datetime'];
}
