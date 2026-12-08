<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReportVerification extends Model
{
    protected $fillable = ['report_id', 'verified_by', 'status', 'remarks'];
}
