<?php

use Database\Seeders\ExerciseSeeder;
use Database\Seeders\WorkoutPlanSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /** Apply the new plan to existing installations without touching workout history. */
    public function up(): void
    {
        app(ExerciseSeeder::class)->run();
        app(WorkoutPlanSeeder::class)->run();
    }

    public function down(): void
    {
        // The old plan is intentionally not restored: workout-day customizations and
        // completed workout history should remain intact when rolling back code.
    }
};
