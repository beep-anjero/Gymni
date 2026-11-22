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
            ['email' => 'anjelo@gymni.local'],
            [
                'name' => 'Anjelo',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'height_cm' => 175,
                'goal' => 'Lean physique with a V-taper and visible muscle definition',
            ]
        );
    }
}
