<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkoutSet extends Model
{
    protected $fillable = [
        'workout_session_id',
        'exercise_id',
        'set_number',
        'target_reps',
        'target_sets',
        'rest_seconds',
        'weight_kg',
        'reps_completed',
        'duration_seconds',
        'is_completed',
        'is_warmup',
    ];

    protected function casts(): array
    {
        return [
            'weight_kg' => 'decimal:2',
            'is_completed' => 'boolean',
            'is_warmup' => 'boolean',
        ];
    }

    public function workoutSession(): BelongsTo
    {
        return $this->belongsTo(WorkoutSession::class);
    }

    public function exercise(): BelongsTo
    {
        return $this->belongsTo(Exercise::class);
    }
}
