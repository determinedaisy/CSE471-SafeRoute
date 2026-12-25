<?php

namespace App\Safety\Verification\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
    protected $table = 'safety_user_profiles';

    protected $fillable = [
        'user_id', 'points', 'verified_reports', 'confirmations_given', 'false_reports',
        'suspended_until', 'suspension_reason',
    ];

    protected $casts = ['suspended_until' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
