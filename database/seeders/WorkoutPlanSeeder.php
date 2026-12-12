<?php

namespace Database\Seeders;

use App\Models\Exercise;
use App\Models\WorkoutDay;
use Illuminate\Database\Seeder;

class WorkoutPlanSeeder extends Seeder
{
    public function run(): void
    {
        $days = config('workout.days');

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
