<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class SafetyReport extends Model
{
    // Default severity per category (used when a report has no stored severity).
    public const SEVERITY = [
        'Harassment' => 5, 'Theft' => 4, 'Suspicious Activity' => 3,
        'Unsafe Area' => 3, 'Road Safety' => 3, 'Poor Lighting' => 2, 'Other' => 1,
    ];

    protected $fillable = [
        'user_id', 'category_id', 'description', 'incident_date', 'incident_time',
        'severity', 'original_description', 'ai_edited', 'latitude', 'longitude', 'address', 'status',
    ];

    protected $casts = ['ai_edited' => 'boolean'];

    // The typed-in category (only for "Other") lives in its own table. It is loaded with every
    // report and shown in JSON as `custom_category`, so the pages work exactly as before.
    protected $with = ['customCategoryRecord'];
    protected $hidden = ['customCategoryRecord'];
    protected $appends = ['custom_category'];

    public function customCategoryRecord()
    {
        return $this->hasOne(ReportCustomCategory::class, 'report_id');
    }

    protected function customCategory(): Attribute
    {
        return Attribute::get(fn () => $this->customCategoryRecord?->name);
    }

    // Save or clear the typed-in category for this report.
    public function setCustomCategory(?string $name): void
    {
        if ($name === null) {
            $this->customCategoryRecord()->delete();
        } else {
            $this->customCategoryRecord()->updateOrCreate(['report_id' => $this->id], ['name' => $name]);
        }
        $this->load('customCategoryRecord');
    }

    public function category()
    {
        return $this->belongsTo(SafetyCategory::class, 'category_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function verifications()
    {
        return $this->hasMany(ReportVerification::class, 'report_id');
    }

    // Reports without incident_date/time (older rows) fall back to created_at.
    public function getIncidentDateAttribute($value): ?string
    {
        return $value ? substr($value, 0, 10) : $this->created_at?->copy()->timezone('Asia/Dhaka')->format('Y-m-d');
    }

    public function getIncidentTimeAttribute($value): ?string
    {
        return $value ? substr($value, 0, 5) : $this->created_at?->copy()->timezone('Asia/Dhaka')->format('H:i');
    }

    public function getSeverityAttribute($value): int
    {
        return $value ? (int) $value : (self::SEVERITY[$this->category->name ?? ''] ?? 1);
    }

    // Incident moment in Dhaka time (not serialized to JSON).
    public function getIncidentAtAttribute(): ?Carbon
    {
        if ($this->incident_date && $this->incident_time) {
            return Carbon::createFromFormat('Y-m-d H:i', $this->incident_date . ' ' . $this->incident_time, 'Asia/Dhaka');
        }

        return $this->created_at?->copy()->timezone('Asia/Dhaka');
    }
}
