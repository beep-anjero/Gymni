<?php

namespace App\Http\Controllers;

use App\Models\WorkoutDay;

class WorkoutPlanController extends Controller
{
    public function index()
    {
        $days = WorkoutDay::with('workoutDayExercises.exercise')
            ->orderBy('sort_order')
            ->get();

        return view('plan', compact('days'));
    }
}
