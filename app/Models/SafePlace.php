<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SafePlace extends Model
{
    use HasFactory;

    protected $fillable = [
        'approved_by',
        'suggested_by',
        'name',
        'category',
        'description',
        'reason',
        'address',
        'latitude',
        'longitude',
        'phone',
        'opening_hours',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    /**
     * Admin user who approved this safe place.
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
        /**
     * Commuter who suggested this safe place.
     */
    public function suggester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'suggested_by');
    }
}
