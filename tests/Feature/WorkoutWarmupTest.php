<?php

namespace Tests\Feature;

use App\Models\Exercise;
use App\Models\User;
use App\Models\WorkoutDay;
use App\Models\WorkoutSession;
use Database\Seeders\ExerciseSeeder;
use Database\Seeders\WorkoutPlanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkoutWarmupTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            ExerciseSeeder::class,
            WorkoutPlanSeeder::class,
        ]);
        // Legacy workout types retain their existing warm-up behavior.
        WorkoutDay::where('day_name', 'Monday')->update(['day_type' => 'upper_body']);
    }

    public function test_starting_a_workout_adds_warmup_sets_before_working_sets(): void
    {
        $monday = WorkoutDay::where('day_name', 'Monday')->first();
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/workout/start', ['workout_day_id' => $monday->id]);

        $response->assertRedirect(route('workout.index'));

        $session = WorkoutSession::where('user_id', $user->id)->firstOrFail();

        $this->assertDatabaseHas('workout_sets', [
            'workout_session_id' => $session->id,
            'exercise_id' => Exercise::where('name', 'Treadmill Walk')->firstOrFail()->id,
            'is_warmup' => 1,
        ]);

        $this->assertDatabaseHas('workout_sets', [
            'workout_session_id' => $session->id,
            'exercise_id' => Exercise::where('name', 'Incline Machine Chest Press')->firstOrFail()->id,
            'is_warmup' => 0,
        ]);

        $firstSet = $session->workoutSets()->orderBy('id')->first();
        $this->assertTrue($firstSet->is_warmup);
    }

    public function test_workout_tracker_shows_warmup_section(): void
    {
        $monday = WorkoutDay::where('day_name', 'Monday')->first();
        $user = User::factory()->create();

        $this->actingAs($user)->post('/workout/start', ['workout_day_id' => $monday->id]);

        $response = $this->actingAs($user)->get('/workout');

        $response->assertOk();
        $response->assertSee('Warm-up');
        $response->assertSee('Incline Push-ups');
    }

    public function test_start_screen_previews_warmup(): void
    {
        $this->travelTo(\Carbon\Carbon::parse('2026-11-16'));

        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/workout');

        $response->assertOk();
        $response->assertSee('Warm-up first');
        $response->assertSee('Incline Push-ups');
    }
}
