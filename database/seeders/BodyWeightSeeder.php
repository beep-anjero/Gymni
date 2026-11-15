<?php

namespace Database\Seeders;

use App\Models\BodyWeight;
use App\Models\User;
use Illuminate\Database\Seeder;

class BodyWeightSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'anjelo@fittrack.local')->firstOrFail();

        BodyWeight::firstOrCreate(
            [
                'user_id' => $user->id,
                'recorded_at' => now()->toDateString(),
            ],
            [
                'weight_kg' => 65.00,
            ]
        );
    }
}
