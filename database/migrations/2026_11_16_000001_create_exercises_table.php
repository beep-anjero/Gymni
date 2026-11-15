<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exercises', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('muscle_group');
            $table->string('equipment');
            $table->string('difficulty');
            $table->boolean('is_timed')->default(false);
            $table->text('setup_instructions');
            $table->text('instructions');
            $table->text('breathing_technique')->nullable();
            $table->text('common_mistakes')->nullable();
            $table->text('safety_notes')->nullable();
            $table->string('image_path')->nullable();
            $table->string('video_url')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exercises');
    }
};
