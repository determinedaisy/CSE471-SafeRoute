<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'user_id',
    'name',
    'phone',
    'email',
    'relationship',
    'priority_order',
    'is_selected_for_sos',
    'phone_verified_at'
])]
class TrustedContact extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
