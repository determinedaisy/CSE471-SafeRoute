<?php

namespace App\Safety\Verification\Models;

use Illuminate\Database\Eloquent\Model;

class Confirmation extends Model
{
    protected $table = 'safety_report_confirmations';

    protected $fillable = ['report_id', 'user_id', 'decision'];
}
