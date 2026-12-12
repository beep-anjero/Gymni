<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WorkoutDay;
use App\Models\WorkoutSession;
use Database\Seeders\ExerciseSeeder;
use Database\Seeders\WorkoutPlanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PplRoutineTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_day_matches_the_requested_routine_and_can_be_logged(): void
    {
        $this->seed([ExerciseSeeder::class, WorkoutPlanSeeder::class]);
        $user = User::factory()->create();
        $expected = [
            'Monday' => [
                ['Incline Machine Chest Press', 3, '8–12 reps', 150],
                ['Machine Shoulder Press', 3, '8–12 reps', 150],
                ['Machine Chest Fly', 3, '12–15 reps', 75],
                ['Cable Lateral Raise', 3, '12–15 reps', 75],
                ['Straight Bar Cable Tricep Pushdown', 3, '10–12 reps', 75],
                ['Dumbbell Overhead Tricep Extension (Unilateral)', 3, '10–12 reps', 75],
            ],
            'Tuesday' => [
                ['Wide-Grip Lat Pulldown (Overhand Grip)', 3, '8–12 reps', 150],
                ['Seated Machine Row', 3, '8–12 reps', 150],
                ['Straight-Arm Pulldown', 3, '12–15 reps', 75],
                ['Cable Face Pulls', 3, '12–15 reps', 75],
                ['EZ Bar Curl', 3, '10–12 reps', 75],
                ['Dumbbell Hammer Curl', 3, '10–12 reps', 75],
            ],
            'Wednesday' => [
                ['Hack Squat', 3, '8–12 reps', 150],
                ['Seated Leg Press', 3, '10–12 reps', 150],
                ['Seated Leg Curl', 3, '10–12 reps', 75],
                ['Abductor Machine', 3, '12–15 reps', 75],
                ['Seated Calf Raise', 3, '12–15 reps', 75],
                ['Planks', 3, '30–60 seconds', 75],
            ],
            'Thursday' => [
                ['Machine Chest Press', 3, '8–12 reps', 150],
                ['Wide-Grip Lat Pulldown (Overhand Grip)', 3, '8–12 reps', 150],
                ['Straight-Arm Pulldown', 3, '12–15 reps', 75],
                ['Seated Dumbbell Lateral Raise', 4, '12–15 reps', 75],
                ['Preacher Curl', 3, '10–12 reps', 75],
                ['Dumbbell Overhead Tricep Extension (Unilateral)', 3, '10–12 reps', 75],
            ],
            'Friday' => [
                ['45-Degree Leg Press', 3, '8–12 reps', 150],
                ['Dumbbell Romanian Deadlift (RDL)', 3, '10–12 reps', 150],
                ['Leg Extension', 3, '12–15 reps', 75],
                ['Lying Leg Curl', 3, '10–12 reps', 75],
                ['Smith Machine Calf Raise', 3, '12–15 reps', 75],
                ['Seated Bench Knee Tucks', 3, '12–15 reps', 75],
            ],
            'Saturday' => [
                ['Light Cardio', 1, '20–30 minutes', 0],
                ['Upper-Body Mobility', 1, '10 minutes', 0],
            ],
            'Sunday' => [
            ],
        ];

        foreach ($expected as $name => $entries) {
            $day = WorkoutDay::where('day_name', $name)->firstOrFail();
            $actual = $day->workoutDayExercises->map(fn ($entry) => [
                $entry->exercise->name, $entry->target_sets, $entry->target_reps, $entry->rest_seconds,
            ])->all();
            $this->assertSame($entries, $actual, $name);
            if ($entries === []) {
                continue;
            }
            $this->actingAs($user)->post('/workout/start', ['workout_day_id' => $day->id])->assertRedirect();
            $session = WorkoutSession::where('status', 'in_progress')->firstOrFail();
            $this->assertSame(array_sum(array_column($entries, 1)), $session->workoutSets()->count());
            $this->assertSame(0, $session->workoutSets()->where('is_warmup', true)->count());
            $this->assertTrue($session->workoutSets()->whereHas('exercise', fn ($q) => $q->where('is_timed', true))->exists() === in_array($name, ['Wednesday', 'Saturday']));
        }
    }

    public function test_applying_the_routine_keeps_logged_sessions_and_updates_the_goal(): void
    {
        $this->seed([ExerciseSeeder::class, WorkoutPlanSeeder::class]);
        $user = User::factory()->create(['height_cm' => 175]);
        $day = WorkoutDay::where('day_name', 'Monday')->firstOrFail();
        $this->actingAs($user)->post('/workout/start', ['workout_day_id' => $day->id]);
        $session = WorkoutSession::firstOrFail();
        $set = $session->workoutSets()->firstOrFail();
        $set->update(['weight_kg' => 25, 'reps_completed' => 10, 'is_completed' => true]);
        $session->update(['status' => 'completed', 'completed_at' => now()]);
        $migration = require database_path('migrations/2026_12_11_000001_replace_plan_with_ppl_upper_lower.php');
        $migration->up();
        $migration->up();
        $this->assertSame(1, WorkoutSession::count());
        $this->assertEquals(25, $set->fresh()->weight_kg);
        $this->assertSame(10, $set->fresh()->reps_completed);
        $this->assertEquals(177, $user->fresh()->height_cm);
        $this->assertSame('Lean V-shaped physique (65 kg, 177 cm)', $user->fresh()->goal);
        $this->assertSame(6, $day->workoutDayExercises()->count());
    }
}
