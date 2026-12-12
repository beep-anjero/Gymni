<?php

namespace App\Http\Controllers;

use App\Models\BodyWeight;
use App\Models\WorkoutDay;
use App\Models\WorkoutSession;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $todayName = now()->format('l');

        $todayWorkout = WorkoutDay::with(['workoutDayExercises.exercise'])
            ->where('day_name', $todayName)
            ->first();

        $todayCompleted = false;

        if ($todayWorkout) {
            $todayCompleted = WorkoutSession::where('user_id', auth()->id())
                ->where('workout_day_id', $todayWorkout->id)
                ->where('status', 'completed')
                ->whereDate('completed_at', today())
                ->exists();
        }

        $inProgress = WorkoutSession::where('user_id', auth()->id())
            ->where('status', 'in_progress')
            ->latest()
            ->first();

        $currentWeight = BodyWeight::where('user_id', auth()->id())
            ->latest('recorded_at')
            ->first();

        $totalCompleted = WorkoutSession::where('user_id', auth()->id())
            ->where('status', 'completed')
            ->count();

        $weekStart = now()->startOfWeek(Carbon::MONDAY);

        $completedThisWeek = WorkoutSession::where('user_id', auth()->id())
            ->where('status', 'completed')
            ->where('completed_at', '>=', $weekStart)
            ->count();

        $weeklyTarget = 5;

        $recentSessions = WorkoutSession::with('workoutDay')
            ->where('user_id', auth()->id())
            ->where('status', 'completed')
            ->latest('completed_at')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'todayWorkout',
            'todayCompleted',
            'inProgress',
            'currentWeight',
            'totalCompleted',
            'completedThisWeek',
            'weeklyTarget',
            'recentSessions',
        ));
    }
}
