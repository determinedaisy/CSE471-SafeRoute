<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'user_id',
    'name',
    'phone',
    'email',
    'relationship',
    'priority_order',
    'is_selected_for_sos',
    'phone_verified_at',
])]
class TrustedContact extends Model
{
    protected function casts(): array
    {
        return [
            'priority_order' => 'integer',
            'is_selected_for_sos' => 'boolean',
            'phone_verified_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function verifications(): HasMany
    {
        return $this->hasMany(TrustedContactVerification::class);
    }
    public function latestVerification(): HasOne
{
    return $this->hasOne(TrustedContactVerification::class)->latestOfMany();
}
}
