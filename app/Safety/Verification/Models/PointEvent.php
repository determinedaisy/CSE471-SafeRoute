<?php

namespace App\Safety\Verification\Models;

use Illuminate\Database\Eloquent\Model;

class PointEvent extends Model
{
    protected $table = 'safety_point_events';

    protected $fillable = ['user_id', 'report_id', 'type', 'points'];
}
