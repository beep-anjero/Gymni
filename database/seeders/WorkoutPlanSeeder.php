<?php

namespace Database\Seeders;

use App\Models\Exercise;
use App\Models\WorkoutDay;
use Illuminate\Database\Seeder;

class WorkoutPlanSeeder extends Seeder
{
    public function run(): void
    {
        $days = [
            ['day_name' => 'Monday', 'day_type' => 'upper_body', 'description' => 'Upper A — lat and shoulder-width focus. Warm up with brisk walking, upper-body mobility, and incline push-ups; cool down with easy walking plus chest, lat, and shoulder stretches. Rest 2–3 minutes after the first three lifts and 60–90 seconds after isolation work.', 'sort_order' => 1, 'exercises' => [
                ['name' => 'Wide-Grip Lat Pulldown (Overhand Grip)', 'target_sets' => 3, 'target_reps' => '8-12 reps', 'rest_seconds' => 150],
                ['name' => 'Incline Machine Chest Press', 'target_sets' => 3, 'target_reps' => '8-12 reps', 'rest_seconds' => 150],
                ['name' => 'Machine Shoulder Press', 'target_sets' => 3, 'target_reps' => '8-12 reps', 'rest_seconds' => 150],
                ['name' => 'Straight-Arm Pulldown', 'target_sets' => 3, 'target_reps' => '12-15 reps', 'rest_seconds' => 75],
                ['name' => 'Cable Lateral Raise', 'target_sets' => 3, 'target_reps' => '12-15 reps', 'rest_seconds' => 75],
                ['name' => 'EZ Bar Curl', 'target_sets' => 3, 'target_reps' => '10-12 reps', 'rest_seconds' => 75],
                ['name' => 'Straight Bar Cable Tricep Pushdown', 'target_sets' => 3, 'target_reps' => '10-12 reps', 'rest_seconds' => 75],
            ]],
            ['day_name' => 'Tuesday', 'day_type' => 'lower_body', 'description' => 'Lower A — quads, hamstrings, and core. Warm up with brisk walking, hip/ankle mobility, and bodyweight squats; cool down with easy walking plus quad, hamstring, calf, and hip-flexor stretches. Rest 2–3 minutes after the first three lifts and 60–90 seconds after isolation work.', 'sort_order' => 2, 'exercises' => [
                ['name' => 'Seated Leg Press', 'target_sets' => 3, 'target_reps' => '8-12 reps', 'rest_seconds' => 150],
                ['name' => 'Leg Extension', 'target_sets' => 3, 'target_reps' => '12-15 reps', 'rest_seconds' => 150],
                ['name' => 'Seated Leg Curl', 'target_sets' => 3, 'target_reps' => '10-12 reps', 'rest_seconds' => 150],
                ['name' => 'Dumbbell Romanian Deadlift (RDL)', 'target_sets' => 3, 'target_reps' => '10-12 reps', 'rest_seconds' => 75],
                ['name' => 'Abductor Machine', 'target_sets' => 3, 'target_reps' => '12-15 reps', 'rest_seconds' => 75],
                ['name' => 'Seated Calf Raise', 'target_sets' => 3, 'target_reps' => '12-15 reps', 'rest_seconds' => 75],
                ['name' => 'Plank', 'target_sets' => 3, 'target_reps' => '30-60 seconds', 'rest_seconds' => 75],
            ]],
            ['day_name' => 'Wednesday', 'day_type' => 'recovery', 'description' => 'Active recovery: warm up with easy walking and cat-cow, open-book rotations, and wall slides; then complete 20–30 minutes of light cardio and 10 minutes of upper-body mobility. Cool down with easy walking plus child’s pose, doorway chest stretches, and open-book rotations.', 'sort_order' => 3, 'exercises' => [
                ['name' => 'Light Cardio', 'target_sets' => 1, 'target_reps' => '20-30 minutes', 'rest_seconds' => 0],
                ['name' => 'Upper-Body Mobility', 'target_sets' => 1, 'target_reps' => '10 minutes', 'rest_seconds' => 0],
            ]],
            ['day_name' => 'Thursday', 'day_type' => 'upper_body', 'description' => 'Upper B — upper back, chest, and side delts. Warm up with brisk walking, scapular mobility, and incline push-ups; cool down with easy walking plus chest, upper-back, and tricep/lat stretches. Rest 2–3 minutes after the first two lifts and 60–90 seconds after isolation work.', 'sort_order' => 4, 'exercises' => [
                ['name' => 'Machine Chest Press', 'target_sets' => 3, 'target_reps' => '8-12 reps', 'rest_seconds' => 150],
                ['name' => 'Seated Machine Row', 'target_sets' => 3, 'target_reps' => '8-12 reps', 'rest_seconds' => 150],
                ['name' => 'Seated Dumbbell Lateral Raise', 'target_sets' => 4, 'target_reps' => '12-15 reps', 'rest_seconds' => 75],
                ['name' => 'Machine Chest Fly', 'target_sets' => 3, 'target_reps' => '12-15 reps', 'rest_seconds' => 75],
                ['name' => 'Dumbbell Hammer Curl', 'target_sets' => 3, 'target_reps' => '10-12 reps', 'rest_seconds' => 75],
                ['name' => 'Dumbbell Overhead Tricep Extension (Unilateral)', 'target_sets' => 3, 'target_reps' => '10-12 reps', 'rest_seconds' => 75],
            ]],
            ['day_name' => 'Friday', 'day_type' => 'lower_body', 'description' => 'Lower B — posterior chain, quads, and core. Warm up with brisk walking, hip/hamstring/ankle mobility, and bodyweight squats; cool down with easy walking plus hamstring, glute, calf, and hip-flexor stretches. Rest 2–3 minutes after the first three lifts and 60–90 seconds after isolation work.', 'sort_order' => 5, 'exercises' => [
                ['name' => 'Hack Squat', 'target_sets' => 3, 'target_reps' => '8-12 reps', 'rest_seconds' => 150],
                ['name' => '45-Degree Leg Press', 'target_sets' => 3, 'target_reps' => '10-12 reps', 'rest_seconds' => 150],
                ['name' => 'Dumbbell Stiff Leg Deadlift', 'target_sets' => 3, 'target_reps' => '10-12 reps', 'rest_seconds' => 150],
                ['name' => 'Lying Leg Curl', 'target_sets' => 3, 'target_reps' => '10-12 reps', 'rest_seconds' => 75],
                ['name' => 'Smith Machine Calf Raise', 'target_sets' => 3, 'target_reps' => '12-15 reps', 'rest_seconds' => 75],
                ['name' => 'Seated Bench Knee Tucks', 'target_sets' => 3, 'target_reps' => '12-15 reps', 'rest_seconds' => 75],
            ]],
            ['day_name' => 'Saturday', 'day_type' => 'recovery', 'description' => 'Active recovery: warm up with easy walking, cat-cow, shoulder pass-throughs, and hip switches; then complete 20–30 minutes of light cardio and 10 minutes of mobility. Cool down with easy walking plus child’s pose, figure-four glute stretches, and gentle neck stretches.', 'sort_order' => 6, 'exercises' => [
                ['name' => 'Light Cardio', 'target_sets' => 1, 'target_reps' => '20-30 minutes', 'rest_seconds' => 0],
                ['name' => 'Upper-Body Mobility', 'target_sets' => 1, 'target_reps' => '10 minutes', 'rest_seconds' => 0],
            ]],
            ['day_name' => 'Sunday', 'day_type' => 'rest', 'description' => 'Complete rest from structured workouts.', 'sort_order' => 7, 'exercises' => []],
        ];

        foreach ($days as $dayData) {
            $day = WorkoutDay::updateOrCreate(['day_name' => $dayData['day_name']], collect($dayData)->except('exercises')->all());
            $exerciseIds = [];

            foreach ($dayData['exercises'] as $index => $exerciseData) {
                $exercise = Exercise::where('name', $exerciseData['name'])->firstOrFail();
                $exerciseIds[] = $exercise->id;
                $day->workoutDayExercises()->updateOrCreate(['exercise_id' => $exercise->id], ['order' => $index + 1] + collect($exerciseData)->except('name')->all());
            }

            $query = $day->workoutDayExercises();
            empty($exerciseIds) ? $query->delete() : $query->whereNotIn('exercise_id', $exerciseIds)->delete();
        }
    }
}
