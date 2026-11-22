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
            [
                'day_name' => 'Monday',
                'day_type' => 'upper_body',
                'description' => 'Pull day for a wider back and rounder shoulders — the foundation of the V-taper. Add a little weight whenever you can hit every rep easily.',
                'sort_order' => 1,
                'exercises' => [
                    ['name' => 'Lat Pulldown', 'target_sets' => 3, 'target_reps' => '10-12 reps', 'rest_seconds' => 90],
                    ['name' => 'Seated Cable Row', 'target_sets' => 3, 'target_reps' => '10-12 reps', 'rest_seconds' => 90],
                    ['name' => 'Dumbbell Rows', 'target_sets' => 2, 'target_reps' => '10 reps', 'rest_seconds' => 60],
                    ['name' => 'Shoulder Press Machine', 'target_sets' => 3, 'target_reps' => '10 reps', 'rest_seconds' => 90],
                ],
            ],
            [
                'day_name' => 'Tuesday',
                'day_type' => 'lower_body',
                'description' => 'Quads and calves for strong, balanced legs. Add weight or an extra rep each week when the last reps feel easy.',
                'sort_order' => 2,
                'exercises' => [
                    ['name' => 'Leg Press', 'target_sets' => 3, 'target_reps' => '12 reps', 'rest_seconds' => 90],
                    ['name' => 'Leg Extension', 'target_sets' => 3, 'target_reps' => '12 reps', 'rest_seconds' => 60],
                    ['name' => 'Standing Calf Raise', 'target_sets' => 3, 'target_reps' => '15 reps', 'rest_seconds' => 45],
                ],
            ],
            [
                'day_name' => 'Wednesday',
                'day_type' => 'recovery',
                'description' => 'Light cardio and stretching to help your body recover.',
                'sort_order' => 3,
                'exercises' => [
                    ['name' => 'Treadmill Walk', 'target_sets' => 1, 'target_reps' => '15-20 minutes', 'rest_seconds' => 0],
                    ['name' => 'Full-Body Stretching', 'target_sets' => 1, 'target_reps' => '5-10 minutes', 'rest_seconds' => 0],
                    ['name' => 'Light Mobility Exercises', 'target_sets' => 1, 'target_reps' => '5-10 minutes', 'rest_seconds' => 0],
                ],
            ],
            [
                'day_name' => 'Thursday',
                'day_type' => 'upper_body',
                'description' => 'Push day for a fuller, more lifted chest and defined shoulders, with a core finisher. Progress by adding weight or reps weekly.',
                'sort_order' => 4,
                'exercises' => [
                    ['name' => 'Chest Press Machine', 'target_sets' => 3, 'target_reps' => '10-12 reps', 'rest_seconds' => 90],
                    ['name' => 'Incline Push-ups', 'target_sets' => 3, 'target_reps' => '8-10 reps', 'rest_seconds' => 60],
                    ['name' => 'Shoulder Press Machine', 'target_sets' => 3, 'target_reps' => '10 reps', 'rest_seconds' => 90],
                    ['name' => 'Plank', 'target_sets' => 2, 'target_reps' => '20-30 seconds', 'rest_seconds' => 45],
                ],
            ],
            [
                'day_name' => 'Friday',
                'day_type' => 'lower_body',
                'description' => 'Hamstrings, glutes, and core to complete your legs, finished with steady cardio to stay lean.',
                'sort_order' => 5,
                'exercises' => [
                    ['name' => 'Seated Leg Curl', 'target_sets' => 3, 'target_reps' => '12 reps', 'rest_seconds' => 60],
                    ['name' => 'Glute Bridges', 'target_sets' => 3, 'target_reps' => '12 reps', 'rest_seconds' => 45],
                    ['name' => 'Dead Bug', 'target_sets' => 2, 'target_reps' => '10 reps per side', 'rest_seconds' => 45],
                    ['name' => 'Treadmill Walk', 'target_sets' => 1, 'target_reps' => '15-20 minutes', 'rest_seconds' => 0],
                ],
            ],
            [
                'day_name' => 'Saturday',
                'day_type' => 'optional',
                'description' => 'An optional light walk, or take a full rest if you feel tired.',
                'sort_order' => 6,
                'exercises' => [
                    ['name' => 'Recovery Walk', 'target_sets' => 1, 'target_reps' => '20-30 minutes', 'rest_seconds' => 0],
                ],
            ],
            [
                'day_name' => 'Sunday',
                'day_type' => 'rest',
                'description' => 'Complete rest day. Let your body recover fully.',
                'sort_order' => 7,
                'exercises' => [],
            ],
        ];

        foreach ($days as $dayData) {
            $day = WorkoutDay::updateOrCreate(
                ['day_name' => $dayData['day_name']],
                [
                    'day_type' => $dayData['day_type'],
                    'description' => $dayData['description'],
                    'sort_order' => $dayData['sort_order'],
                ]
            );

            $newExerciseIds = [];

            foreach ($dayData['exercises'] as $index => $ex) {
                $exercise = Exercise::where('name', $ex['name'])->firstOrFail();
                $newExerciseIds[] = $exercise->id;

                $day->workoutDayExercises()->updateOrCreate(
                    ['exercise_id' => $exercise->id],
                    [
                        'order' => $index + 1,
                        'target_sets' => $ex['target_sets'],
                        'target_reps' => $ex['target_reps'],
                        'rest_seconds' => $ex['rest_seconds'],
                    ]
                );
            }

            if (! empty($newExerciseIds)) {
                $day->workoutDayExercises()
                    ->whereNotIn('exercise_id', $newExerciseIds)
                    ->delete();
            }
        }
    }
}
