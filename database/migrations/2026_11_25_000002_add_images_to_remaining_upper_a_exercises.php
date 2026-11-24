<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach ([
            'Incline Machine Chest Press' => 'images/exercises/incline-machine-chest-press.png',
            'Straight-Arm Pulldown' => 'images/exercises/straight-arm-pulldown.png',
        ] as $name => $imagePath) {
            DB::table('exercises')->where('name', $name)->update(['image_path' => $imagePath]);
        }
    }

    public function down(): void
    {
        DB::table('exercises')
            ->whereIn('name', ['Incline Machine Chest Press', 'Straight-Arm Pulldown'])
            ->update(['image_path' => null]);
    }
};
