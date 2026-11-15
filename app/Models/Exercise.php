<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Exercise extends Model
{
    protected $fillable = [
        'name',
        'muscle_group',
        'equipment',
        'difficulty',
        'is_timed',
        'setup_instructions',
        'instructions',
        'breathing_technique',
        'common_mistakes',
        'safety_notes',
        'image_path',
        'video_url',
    ];

    protected function casts(): array
    {
        return [
            'is_timed' => 'boolean',
        ];
    }

    public function workoutDayExercises(): HasMany
    {
        return $this->hasMany(WorkoutDayExercise::class);
    }

    public function workoutSets(): HasMany
    {
        return $this->hasMany(WorkoutSet::class);
    }
}
