<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach ([
            '45-Degree Leg Press' => 'images/exercises/leg-press.png',
            'Abductor Machine' => 'images/exercises/hip-abduction.png',
            'Dumbbell Hammer Curl' => 'images/exercises/hammer-curl.png',
            'Dumbbell Overhead Tricep Extension (Unilateral)' => 'images/exercises/one-arm-dumbbell-triceps-extension.png',
            'Dumbbell Romanian Deadlift (RDL)' => 'images/exercises/dumbbell-romanian-deadlift.png',
            'Dumbbell Stiff Leg Deadlift' => 'images/exercises/dumbbell-romanian-deadlift.png',
            'Hack Squat' => 'images/exercises/hack-squat.png',
            'Light Cardio' => 'images/exercises/treadmill-incline-walk.png',
            'Lying Leg Curl' => 'images/exercises/lying-leg-curl.png',
            'Machine Chest Fly' => 'images/exercises/pec-deck.png',
            'Seated Bench Knee Tucks' => 'images/exercises/seated-knee-tuck.png',
            'Seated Dumbbell Lateral Raise' => 'images/exercises/lateral-raise.png',
            'Smith Machine Calf Raise' => 'images/exercises/standing-calf-raise.png',
            'Upper-Body Mobility' => 'images/exercises/arm-circles.png',
        ] as $name => $imagePath) {
            DB::table('exercises')->where('name', $name)->update(['image_path' => $imagePath]);
        }
    }

    public function down(): void
    {
        DB::table('exercises')->whereIn('name', [
            '45-Degree Leg Press', 'Abductor Machine', 'Dumbbell Hammer Curl',
            'Dumbbell Overhead Tricep Extension (Unilateral)', 'Dumbbell Romanian Deadlift (RDL)',
            'Dumbbell Stiff Leg Deadlift', 'Hack Squat', 'Light Cardio', 'Lying Leg Curl',
            'Machine Chest Fly', 'Seated Bench Knee Tucks', 'Seated Dumbbell Lateral Raise',
            'Smith Machine Calf Raise', 'Upper-Body Mobility',
        ])->update(['image_path' => null]);
    }
};
