<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReportCustomCategory extends Model
{
    protected $fillable = ['report_id', 'name'];

    public function report()
    {
        return $this->belongsTo(SafetyReport::class, 'report_id');
    }
}
