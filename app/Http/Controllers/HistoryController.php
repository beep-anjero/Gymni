<?php

namespace App\Http\Controllers;

use App\Models\BodyWeight;
use App\Models\WorkoutSession;
use App\Models\WorkoutSet;
use Illuminate\Support\Carbon;

class HistoryController extends Controller
{
    public function index()
    {
        $sessions = WorkoutSession::with('workoutDay')
            ->withCount(['workoutSets as completed_sets' => fn ($q) => $q->where('is_completed', true)])
            ->where('user_id', auth()->id())
            ->where('status', 'completed')
            ->latest('completed_at')
            ->paginate(10);

        $totalWorkouts = WorkoutSession::where('user_id', auth()->id())
            ->where('status', 'completed')
            ->count();

        $weekStart = now()->startOfWeek(Carbon::MONDAY);

        $completedThisWeek = WorkoutSession::where('user_id', auth()->id())
            ->where('status', 'completed')
            ->where('completed_at', '>=', $weekStart)
            ->count();

        $totalSets = WorkoutSet::whereHas('workoutSession', fn ($q) => $q->where('user_id', auth()->id())->where('status', 'completed'))
            ->where('is_completed', true)
            ->count();

        $currentWeight = BodyWeight::where('user_id', auth()->id())
            ->latest('recorded_at')
            ->first();

        return view('history.index', compact(
            'sessions',
            'totalWorkouts',
            'completedThisWeek',
            'totalSets',
            'currentWeight',
        ));
    }

    public function show(WorkoutSession $session)
    {
        abort_unless($session->user_id === auth()->id() && $session->status === 'completed', 404);

        $session->load(['workoutDay', 'workoutSets.exercise']);

        $sets = $session->workoutSets;

        $groups = [];

        foreach ($sets as $set) {
            $key = ($set->is_warmup ? 'warm-' : 'work-').$set->exercise_id;

            if (! isset($groups[$key])) {
                $groups[$key] = [
                    'exercise' => $set->exercise,
                    'is_warmup' => (bool) $set->is_warmup,
                    'sets' => [],
                ];
            }

            $groups[$key]['sets'][] = $set;
        }

        $durationSeconds = ($session->started_at && $session->completed_at)
            ? $session->started_at->diffInSeconds($session->completed_at)
            : null;

        $completedSets = $sets->where('is_completed', true)->count();

        return view('history.show', [
            'session' => $session,
            'groups' => array_values($groups),
            'durationSeconds' => $durationSeconds,
            'completedSets' => $completedSets,
            'totalSets' => $sets->count(),
        ]);
    }
}
