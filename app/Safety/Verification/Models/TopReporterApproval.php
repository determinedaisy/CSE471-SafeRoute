<?php

namespace App\Safety\Verification\Models;

use Illuminate\Database\Eloquent\Model;

class TopReporterApproval extends Model
{
    protected $table = 'safety_top_reporter_approvals';

    protected $fillable = [
        'report_id',
        'user_id',
    ];
}
