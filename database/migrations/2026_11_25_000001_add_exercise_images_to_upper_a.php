<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach ([
            'Cable Lateral Raise' => 'images/exercises/cable-lateral-raise.jpg',
            'EZ Bar Curl' => 'images/exercises/ez-bar-curl.jpg',
            'Straight Bar Cable Tricep Pushdown' => 'images/exercises/straight-bar-cable-tricep-pushdown.jpg',
        ] as $name => $imagePath) {
            DB::table('exercises')->where('name', $name)->update(['image_path' => $imagePath]);
        }
    }

    public function down(): void
    {
        DB::table('exercises')
            ->whereIn('name', ['Cable Lateral Raise', 'EZ Bar Curl', 'Straight Bar Cable Tricep Pushdown'])
            ->update(['image_path' => null]);
    }
};
