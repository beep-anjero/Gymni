<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkoutDay extends Model
{
    protected $fillable = [
        'day_name',
        'day_type',
        'description',
        'sort_order',
    ];

    public function workoutDayExercises(): HasMany
    {
        return $this->hasMany(WorkoutDayExercise::class)->orderBy('order');
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->day_type) {
            'upper_body' => 'Upper Body',
            'lower_body' => 'Lower Body',
            'recovery' => 'Recovery',
            'full_body' => 'Full Body',
            'cardio_core' => 'Cardio & Core',
            'optional' => 'Optional',
            'rest' => 'Rest',
            default => ucfirst(str_replace('_', ' ', $this->day_type)),
        };
    }

    public function workoutSessions(): HasMany
    {
        return $this->hasMany(WorkoutSession::class);
    }
}
