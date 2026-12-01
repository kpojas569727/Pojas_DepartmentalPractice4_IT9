<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MuralInspection extends Model
{
    public const SITE_TYPES = ['Park', 'School', 'Public Market', 'Community Center'];

    public const CONDITIONS = ['Good', 'Faded', 'Peeling', 'Damaged'];

    public const PRIORITIES = ['Routine', 'Scheduled', 'Urgent'];

    protected $fillable = [
        'mural_code',
        'mural_name',
        'site_type',
        'inspection_date',
        'condition',
        'affected_area_percent',
        'inspection_notes',
        'follow_up_priority',
    ];

    protected $casts = [
        'inspection_date' => 'date',
        'affected_area_percent' => 'integer',
    ];

    // Follow-up priority rules: checked in order, the first matching rule wins
    public static function calculatePriority(string $condition, int $percent): string
    {
        // Rule 1: Damaged condition or 50% or more affected area is Urgent
        if ($condition === 'Damaged' || $percent >= 50) {
            return 'Urgent';
        }

        // Rule 2: Peeling condition or 20% or more affected area is Scheduled
        if ($condition === 'Peeling' || $percent >= 20) {
            return 'Scheduled';
        }

        // Rule 3: everything else is Routine
        return 'Routine';
    }

    // An inspection belongs to the user (administrator) who recorded it
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}