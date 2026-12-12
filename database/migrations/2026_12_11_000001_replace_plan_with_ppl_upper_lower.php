<?php

use App\Models\User;
use Database\Seeders\ExerciseSeeder;
use Database\Seeders\WorkoutPlanSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function () {
            app(ExerciseSeeder::class)->run();
            app(WorkoutPlanSeeder::class)->run();
            User::query()->update([
                'height_cm' => 177,
                'goal' => 'Lean V-shaped physique (65 kg, 177 cm)',
            ]);
        });
    }

    public function down(): void
    {
        // Routine changes are retained when rolling back application code.
    }
};
