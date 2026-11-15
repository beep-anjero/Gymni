<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'anjelo@fittrack.local'],
            [
                'name' => 'Anjelo',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'height_cm' => 175,
                'goal' => 'Slim physique with visible muscle definition',
            ]
        );
    }
}
