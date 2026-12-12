<?php

return [
    'revision' => 2,
    'profile' => [
        'goal' => 'Lean V-shaped physique',
        'weight_kg' => 65,
        'height_cm' => 177,
    ],
    'days' => [
        [
            'day_name' => 'Monday',
            'day_type' => 'push',
            'description' => 'Push — PPL x UL. Rest 2–3 minutes on the first 2 compound lifts and 60–90 seconds on the remaining movements.',
            'sort_order' => 1,
            'exercises' => [
                ['name' => 'Incline Machine Chest Press', 'target_sets' => 3, 'target_reps' => '8–12 reps', 'rest_seconds' => 150],
                ['name' => 'Machine Shoulder Press', 'target_sets' => 3, 'target_reps' => '8–12 reps', 'rest_seconds' => 150],
                ['name' => 'Machine Chest Fly', 'target_sets' => 3, 'target_reps' => '12–15 reps', 'rest_seconds' => 75],
                ['name' => 'Cable Lateral Raise', 'target_sets' => 3, 'target_reps' => '12–15 reps', 'rest_seconds' => 75],
                ['name' => 'Straight Bar Cable Tricep Pushdown', 'target_sets' => 3, 'target_reps' => '10–12 reps', 'rest_seconds' => 75],
                ['name' => 'Dumbbell Overhead Tricep Extension (Unilateral)', 'target_sets' => 3, 'target_reps' => '10–12 reps', 'rest_seconds' => 75],
            ],
        ],
        [
            'day_name' => 'Tuesday',
            'day_type' => 'pull',
            'description' => 'Pull — PPL x UL. Rest 2–3 minutes on the first 2 compound lifts and 60–90 seconds on the remaining movements.',
            'sort_order' => 2,
            'exercises' => [
                ['name' => 'Wide-Grip Lat Pulldown (Overhand Grip)', 'target_sets' => 3, 'target_reps' => '8–12 reps', 'rest_seconds' => 150],
                ['name' => 'Seated Machine Row', 'target_sets' => 3, 'target_reps' => '8–12 reps', 'rest_seconds' => 150],
                ['name' => 'Straight-Arm Pulldown', 'target_sets' => 3, 'target_reps' => '12–15 reps', 'rest_seconds' => 75],
                ['name' => 'Cable Face Pulls', 'target_sets' => 3, 'target_reps' => '12–15 reps', 'rest_seconds' => 75],
                ['name' => 'EZ Bar Curl', 'target_sets' => 3, 'target_reps' => '10–12 reps', 'rest_seconds' => 75],
                ['name' => 'Dumbbell Hammer Curl', 'target_sets' => 3, 'target_reps' => '10–12 reps', 'rest_seconds' => 75],
            ],
        ],
        [
            'day_name' => 'Wednesday',
            'day_type' => 'legs',
            'description' => 'Legs — PPL x UL. Rest 2–3 minutes on the first 2 compound lifts and 60–90 seconds on the remaining movements.',
            'sort_order' => 3,
            'exercises' => [
                ['name' => 'Hack Squat', 'target_sets' => 3, 'target_reps' => '8–12 reps', 'rest_seconds' => 150],
                ['name' => 'Seated Leg Press', 'target_sets' => 3, 'target_reps' => '10–12 reps', 'rest_seconds' => 150],
                ['name' => 'Seated Leg Curl', 'target_sets' => 3, 'target_reps' => '10–12 reps', 'rest_seconds' => 75],
                ['name' => 'Abductor Machine', 'target_sets' => 3, 'target_reps' => '12–15 reps', 'rest_seconds' => 75],
                ['name' => 'Seated Calf Raise', 'target_sets' => 3, 'target_reps' => '12–15 reps', 'rest_seconds' => 75],
                ['name' => 'Planks', 'target_sets' => 3, 'target_reps' => '30–60 seconds', 'rest_seconds' => 75],
            ],
        ],
        [
            'day_name' => 'Thursday',
            'day_type' => 'upper',
            'description' => 'Upper — PPL x UL. Rest 2–3 minutes on the first 2 compound lifts and 60–90 seconds on the remaining movements. Exercise 2 can be Wide-Grip Lat Pulldown (Overhand Grip) or Seated Machine Row.',
            'sort_order' => 4,
            'exercises' => [
                ['name' => 'Machine Chest Press', 'target_sets' => 3, 'target_reps' => '8–12 reps', 'rest_seconds' => 150],
                ['name' => 'Wide-Grip Lat Pulldown (Overhand Grip)', 'target_sets' => 3, 'target_reps' => '8–12 reps', 'rest_seconds' => 150],
                ['name' => 'Straight-Arm Pulldown', 'target_sets' => 3, 'target_reps' => '12–15 reps', 'rest_seconds' => 75],
                ['name' => 'Seated Dumbbell Lateral Raise', 'target_sets' => 4, 'target_reps' => '12–15 reps', 'rest_seconds' => 75],
                ['name' => 'Preacher Curl', 'target_sets' => 3, 'target_reps' => '10–12 reps', 'rest_seconds' => 75],
                ['name' => 'Dumbbell Overhead Tricep Extension (Unilateral)', 'target_sets' => 3, 'target_reps' => '10–12 reps', 'rest_seconds' => 75],
            ],
        ],
        [
            'day_name' => 'Friday',
            'day_type' => 'lower',
            'description' => 'Lower — PPL x UL. Rest 2–3 minutes on the first 2 compound lifts and 60–90 seconds on the remaining movements.',
            'sort_order' => 5,
            'exercises' => [
                ['name' => '45-Degree Leg Press', 'target_sets' => 3, 'target_reps' => '8–12 reps', 'rest_seconds' => 150],
                ['name' => 'Dumbbell Romanian Deadlift (RDL)', 'target_sets' => 3, 'target_reps' => '10–12 reps', 'rest_seconds' => 150],
                ['name' => 'Leg Extension', 'target_sets' => 3, 'target_reps' => '12–15 reps', 'rest_seconds' => 75],
                ['name' => 'Lying Leg Curl', 'target_sets' => 3, 'target_reps' => '10–12 reps', 'rest_seconds' => 75],
                ['name' => 'Smith Machine Calf Raise', 'target_sets' => 3, 'target_reps' => '12–15 reps', 'rest_seconds' => 75],
                ['name' => 'Seated Bench Knee Tucks', 'target_sets' => 3, 'target_reps' => '12–15 reps', 'rest_seconds' => 75],
            ],
        ],
        [
            'day_name' => 'Saturday',
            'day_type' => 'recovery',
            'description' => '20–30 minutes of light cardio plus 10 minutes of upper-body mobility.',
            'sort_order' => 6,
            'exercises' => [
                ['name' => 'Light Cardio', 'target_sets' => 1, 'target_reps' => '20–30 minutes', 'rest_seconds' => 0],
                ['name' => 'Upper-Body Mobility', 'target_sets' => 1, 'target_reps' => '10 minutes', 'rest_seconds' => 0],
            ],
        ],
        [
            'day_name' => 'Sunday',
            'day_type' => 'rest',
            'description' => 'Full rest.',
            'sort_order' => 7,
            'exercises' => [
            ],
        ],
    ],
];
