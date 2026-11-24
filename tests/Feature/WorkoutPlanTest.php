<?php

namespace Tests\Feature;

use App\Models\Exercise;
use App\Models\User;
use App\Models\WorkoutDay;
use Database\Seeders\ExerciseSeeder;
use Database\Seeders\WorkoutPlanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WorkoutPlanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            ExerciseSeeder::class,
            WorkoutPlanSeeder::class,
        ]);
    }

    private function user(): User
    {
        return User::factory()->create();
    }

    public function test_plan_page_is_displayed(): void
    {
        $response = $this->actingAs($this->user())->get('/plan');

        $response->assertOk();
        $response->assertSee('My Workout Plan');
        $response->assertSee('Edit day');
    }

    public function test_plan_page_does_not_require_login(): void
    {
        $this->get('/plan')->assertOk();
    }

    public function test_exercise_details_can_be_updated(): void
    {
        $monday = WorkoutDay::where('day_name', 'Monday')->first();
        $plan = $monday->workoutDayExercises()->first();

        $response = $this->actingAs($this->user())->patch(
            "/plan/days/{$monday->id}/exercises/{$plan->id}",
            [
                'exercise_id' => $plan->exercise_id,
                'target_sets' => 4,
                'target_reps' => '8 reps',
                'rest_seconds' => 120,
            ]
        );

        $response->assertSessionHasNoErrors();

        $plan->refresh();
        $this->assertSame(4, $plan->target_sets);
        $this->assertSame('8 reps', $plan->target_reps);
        $this->assertSame(120, $plan->rest_seconds);
    }

    public function test_exercise_can_be_swapped(): void
    {
        $monday = WorkoutDay::where('day_name', 'Monday')->first();
        $plan = $monday->workoutDayExercises()->first();
        $legPress = Exercise::where('name', 'Seated Leg Press')->first();

        $response = $this->actingAs($this->user())->patch(
            "/plan/days/{$monday->id}/exercises/{$plan->id}",
            [
                'exercise_id' => $legPress->id,
                'target_sets' => $plan->target_sets,
                'target_reps' => $plan->target_reps,
                'rest_seconds' => $plan->rest_seconds,
            ]
        );

        $response->assertSessionHasNoErrors();
        $this->assertSame($legPress->id, $plan->fresh()->exercise_id);
    }

    public function test_duplicate_exercise_is_rejected(): void
    {
        $monday = WorkoutDay::where('day_name', 'Monday')->first();
        $plan = $monday->workoutDayExercises()->orderBy('order')->skip(1)->first();
        $latPulldown = Exercise::where('name', 'Wide-Grip Lat Pulldown (Overhand Grip)')->first();

        $response = $this->actingAs($this->user())->patch(
            "/plan/days/{$monday->id}/exercises/{$plan->id}",
            [
                'exercise_id' => $latPulldown->id,
                'target_sets' => $plan->target_sets,
                'target_reps' => $plan->target_reps,
                'rest_seconds' => $plan->rest_seconds,
            ]
        );

        $response->assertSessionHasErrors('exercise_id');
        $this->assertNotSame($latPulldown->id, $plan->fresh()->exercise_id);
    }

    public function test_exercise_can_be_removed_and_orders_renumbered(): void
    {
        $monday = WorkoutDay::where('day_name', 'Monday')->first();
        $first = $monday->workoutDayExercises()->orderBy('order')->first();

        $response = $this->actingAs($this->user())->delete(
            "/plan/days/{$monday->id}/exercises/{$first->id}"
        );

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('workout_day_exercises', ['id' => $first->id]);

        $orders = $monday->workoutDayExercises()->orderBy('order')->pluck('order')->all();
        $this->assertSame(range(1, 6), $orders);
    }

    public function test_existing_exercise_can_be_added(): void
    {
        $tuesday = WorkoutDay::where('day_name', 'Tuesday')->first();
        $chestPress = Exercise::where('name', 'Machine Chest Press')->first();

        $response = $this->actingAs($this->user())->post(
            "/plan/days/{$tuesday->id}/exercises",
            [
                'action' => 'existing',
                'exercise_id' => $chestPress->id,
                'target_sets' => 2,
                'target_reps' => '30 seconds',
                'rest_seconds' => 45,
            ]
        );

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('workout_day_exercises', [
            'workout_day_id' => $tuesday->id,
            'exercise_id' => $chestPress->id,
        ]);
    }

    public function test_new_exercise_can_be_created_with_image(): void
    {
        Storage::fake('public');

        $monday = WorkoutDay::where('day_name', 'Monday')->first();

        $response = $this->actingAs($this->user())->post(
            "/plan/days/{$monday->id}/exercises",
            [
                'action' => 'new',
                'name' => 'Bicep Curl',
                'muscle_group' => 'Arms',
                'equipment' => 'Dumbbells',
                'target_sets' => 3,
                'target_reps' => '10 reps',
                'rest_seconds' => 60,
                'image' => UploadedFile::fake()->image('bicep-curl.png'),
            ]
        );

        $response->assertSessionHasNoErrors();

        $exercise = Exercise::where('name', 'Bicep Curl')->first();

        $this->assertNotNull($exercise);
        $this->assertNotNull($exercise->image_path);
        Storage::disk('public')->assertExists($exercise->image_path);

        $this->assertDatabaseHas('workout_day_exercises', [
            'workout_day_id' => $monday->id,
            'exercise_id' => $exercise->id,
        ]);
    }

    public function test_uploaded_exercise_image_is_served(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('exercise-images/curl.png', 'fake-image-bytes');

        $this->get('/exercise-images/curl.png')->assertOk();
        $this->get('/exercise-images/missing.png')->assertNotFound();
    }

    public function test_exercise_is_still_added_when_image_cannot_be_saved(): void
    {
        $monday = WorkoutDay::where('day_name', 'Monday')->first();

        // Point the public disk at a file so the upload cannot be written.
        config(['filesystems.disks.public.root' => public_path('index.php')]);

        $response = $this->actingAs($this->user())->from('/plan')->post(
            "/plan/days/{$monday->id}/exercises",
            [
                'action' => 'new',
                'workout_day_id' => $monday->id,
                'name' => 'Band Pull-apart',
                'muscle_group' => 'Back',
                'equipment' => 'Resistance bands',
                'target_sets' => 2,
                'target_reps' => '15 reps',
                'rest_seconds' => 45,
                'image' => UploadedFile::fake()->image('band.png'),
            ]
        );

        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('warning');

        $exercise = Exercise::where('name', 'Band Pull-apart')->first();

        $this->assertNotNull($exercise);
        $this->assertNull($exercise->image_path);
        $this->assertDatabaseHas('workout_day_exercises', [
            'workout_day_id' => $monday->id,
            'exercise_id' => $exercise->id,
        ]);
    }

    public function test_add_panel_reopens_for_the_day_after_a_validation_error(): void
    {
        $monday = WorkoutDay::where('day_name', 'Monday')->first();

        $response = $this->actingAs($this->user())->from('/plan')->post(
            "/plan/days/{$monday->id}/exercises",
            [
                'action' => 'new',
                'workout_day_id' => $monday->id,
                'name' => '',
                'muscle_group' => 'Arms',
                'equipment' => 'Resistance bands',
                'target_sets' => 2,
                'target_reps' => '12 reps',
                'rest_seconds' => 60,
            ]
        );

        $response->assertSessionHasErrors('name');
        $response->assertRedirect('/plan');

        $page = $this->actingAs($this->user())->get('/plan');

        $page->assertSee('adding: true', false);
        $page->assertSee('value="Arms"', false);
        $page->assertSee('value="Resistance bands"', false);
    }

    public function test_oversized_exercise_image_is_rejected(): void
    {
        $monday = WorkoutDay::where('day_name', 'Monday')->first();

        $response = $this->actingAs($this->user())->from('/plan')->post(
            "/plan/days/{$monday->id}/exercises",
            [
                'action' => 'new',
                'workout_day_id' => $monday->id,
                'name' => 'Big Image Move',
                'muscle_group' => 'Arms',
                'equipment' => 'Dumbbells',
                'target_sets' => 2,
                'target_reps' => '10 reps',
                'rest_seconds' => 60,
                'image' => UploadedFile::fake()->image('big.png')->size(5000),
            ]
        );

        $response->assertSessionHasErrors('image');
        $this->assertDatabaseMissing('exercises', ['name' => 'Big Image Move']);
    }

    public function test_exercise_can_be_reordered(): void
    {
        $monday = WorkoutDay::where('day_name', 'Monday')->first();
        $first = $monday->workoutDayExercises()->orderBy('order')->first();
        $second = $monday->workoutDayExercises()->orderBy('order')->skip(1)->first();

        $response = $this->actingAs($this->user())->post(
            "/plan/days/{$monday->id}/exercises/{$first->id}/move",
            ['direction' => 'down']
        );

        $response->assertSessionHasNoErrors();

        $this->assertSame(2, $first->fresh()->order);
        $this->assertSame(1, $second->fresh()->order);
    }
}
