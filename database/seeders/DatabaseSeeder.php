<?php

namespace Database\Seeders;

use App\Models\Exercise;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        if (Exercise::exists()) {
            return;
        }

        $this->call([
            ExerciseSeeder::class,
            WorkoutPlanSeeder::class,
            UserSeeder::class,
            BodyWeightSeeder::class,
        ]);
    }
}
