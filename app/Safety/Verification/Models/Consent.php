<?php

namespace App\Safety\Verification\Models;

use Illuminate\Database\Eloquent\Model;

class Consent extends Model
{
    protected $table = 'safety_consents';

    protected $fillable = ['user_id', 'share_location', 'email_requests'];

    protected $casts = ['share_location' => 'boolean', 'email_requests' => 'boolean'];
}
