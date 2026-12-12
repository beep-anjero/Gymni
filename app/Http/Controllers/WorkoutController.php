<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use App\Models\WorkoutDay;
use App\Models\WorkoutSession;
use App\Models\WorkoutSet;
use Illuminate\Http\Request;

class WorkoutController extends Controller
{
    public function index()
    {
        $session = WorkoutSession::with(['workoutDay', 'workoutSets.exercise'])
            ->where('user_id', auth()->id())
            ->where('status', 'in_progress')
            ->latest()
            ->first();

        if (! $session) {
            $today = WorkoutDay::with('workoutDayExercises.exercise')
                ->where('day_name', now()->format('l'))
                ->first();

            $warmup = $today ? $this->warmupFor($today) : [];
            $cooldown = $today ? $this->cooldownFor($today) : [];

            return view('workout.start', compact('today', 'warmup', 'cooldown'));
        }

        return view('workout.index', $this->trackerData($session) + [
            'cooldown' => $this->cooldownFor($session->workoutDay),
        ]);
    }

    public function start(Request $request)
    {
        $data = $request->validate([
            'workout_day_id' => ['required', 'integer', 'exists:workout_days,id'],
        ]);

        $existing = WorkoutSession::where('user_id', auth()->id())
            ->where('status', 'in_progress')
            ->latest()
            ->first();

        if ($existing && $existing->workout_day_id == $data['workout_day_id']) {
            return redirect()->route('workout.index');
        }

        if ($existing) {
            $existing->update(['status' => 'abandoned']);
        }

        $day = WorkoutDay::with('workoutDayExercises')->findOrFail($data['workout_day_id']);

        $session = WorkoutSession::create([
            'user_id' => auth()->id(),
            'workout_day_id' => $day->id,
            'started_at' => now(),
            'status' => 'in_progress',
        ]);

        foreach ($this->warmupFor($day) as $entry) {
            for ($set = 1; $set <= $entry['target_sets']; $set++) {
                WorkoutSet::create([
                    'workout_session_id' => $session->id,
                    'exercise_id' => $entry['exercise']->id,
                    'set_number' => $set,
                    'target_reps' => $entry['target_reps'],
                    'target_sets' => $entry['target_sets'],
                    'rest_seconds' => $entry['rest_seconds'],
                    'is_warmup' => true,
                ]);
            }
        }

        foreach ($day->workoutDayExercises as $plan) {
            for ($set = 1; $set <= $plan->target_sets; $set++) {
                WorkoutSet::create([
                    'workout_session_id' => $session->id,
                    'exercise_id' => $plan->exercise_id,
                    'set_number' => $set,
                    'target_reps' => $plan->target_reps,
                    'target_sets' => $plan->target_sets,
                    'rest_seconds' => $plan->rest_seconds,
                ]);
            }
        }

        return redirect()->route('workout.index');
    }

    public function completeSet(Request $request, WorkoutSet $set)
    {
        abort_unless($set->workoutSession->user_id === auth()->id(), 403);

        $data = $request->validate([
            'weight_kg' => ['nullable', 'numeric', 'min:0', 'max:999'],
            'reps_completed' => ['nullable', 'integer', 'min:0', 'max:999'],
            'duration_minutes' => ['nullable', 'numeric', 'min:0', 'max:1440'],
            'duration_seconds' => ['nullable', 'integer', 'min:0', 'max:86400'],
        ]);

        $durationSeconds = null;

        if (isset($data['duration_minutes'])) {
            $durationSeconds = (int) round($data['duration_minutes'] * 60);
        } elseif (isset($data['duration_seconds'])) {
            $durationSeconds = (int) $data['duration_seconds'];
        }

        $set->update([
            'weight_kg' => $data['weight_kg'] ?? null,
            'reps_completed' => $data['reps_completed'] ?? null,
            'duration_seconds' => $durationSeconds,
            'is_completed' => true,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'ok' => true,
                'setId' => $set->id,
                'html' => view('workout.partials.completed-set', ['set' => $set])->render(),
                'progress' => $this->progressFor($set->workoutSession),
            ]);
        }

        return redirect()->route('workout.index');
    }

    public function undoSet(WorkoutSet $set)
    {
        abort_unless($set->workoutSession->user_id === auth()->id(), 403);

        $set->update(['is_completed' => false]);

        if (request()->wantsJson()) {
            $lastWeight = WorkoutSet::where('exercise_id', $set->exercise_id)
                ->whereNotNull('weight_kg')
                ->where('is_completed', true)
                ->where('is_warmup', false)
                ->whereHas('workoutSession', fn ($q) => $q->where('user_id', auth()->id()))
                ->orderBy('id', 'desc')
                ->value('weight_kg');

            return response()->json([
                'ok' => true,
                'setId' => $set->id,
                'html' => view('workout.partials.pending-set', [
                    'set' => $set,
                    'lastWeight' => $lastWeight !== null ? (float) $lastWeight : null,
                ])->render(),
                'progress' => $this->progressFor($set->workoutSession),
            ]);
        }

        return redirect()->route('workout.index');
    }

    public function finish(WorkoutSession $session)
    {
        abort_unless($session->user_id === auth()->id(), 403);

        $session->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        return redirect()->route('history.index')->with('status', 'Workout completed. Nice work!');
    }

    public function discard(WorkoutSession $session)
    {
        abort_unless($session->user_id === auth()->id(), 403);

        $session->delete();

        return redirect()->route('workout.index');
    }

    private function trackerData(WorkoutSession $session): array
    {
        $sets = $session->workoutSets()->with('exercise')->orderBy('id')->get();

        $warmupGroups = [];
        $groups = [];

        foreach ($sets as $set) {
            $target = $set->is_warmup ? 'warmupGroups' : 'groups';
            $key = $set->exercise_id;

            if (! isset($$target[$key])) {
                $$target[$key] = [
                    'exercise' => $set->exercise,
                    'rest_seconds' => $set->rest_seconds ?? 60,
                    'sets' => [],
                ];
            }

            $$target[$key]['sets'][] = $set;
        }

        $exerciseIds = $sets->pluck('exercise_id')->unique();

        $lastWeights = WorkoutSet::whereIn('exercise_id', $exerciseIds)
            ->whereNotNull('weight_kg')
            ->where('is_completed', true)
            ->where('is_warmup', false)
            ->whereHas('workoutSession', fn ($q) => $q->where('user_id', auth()->id()))
            ->orderBy('id', 'desc')
            ->get()
            ->groupBy('exercise_id')
            ->map(fn ($rows) => (float) $rows->first()->weight_kg);

        $totalSets = $sets->count();
        $completedSets = $sets->where('is_completed', true)->count();

        return [
            'session' => $session,
            'warmupGroups' => array_values($warmupGroups),
            'groups' => array_values($groups),
            'lastWeights' => $lastWeights,
            'totalSets' => $totalSets,
            'completedSets' => $completedSets,
        ];
    }

    private function progressFor(WorkoutSession $session): array
    {
        $total = $session->workoutSets()->count();
        $completed = $session->workoutSets()->where('is_completed', true)->count();

        return [
            'total' => $total,
            'completed' => $completed,
            'percent' => $total > 0 ? (int) round(($completed / $total) * 100) : 0,
        ];
    }

    private function warmupFor(WorkoutDay $day): array
    {
        if (in_array($day->day_type, ['push', 'pull', 'legs', 'upper', 'lower', 'recovery', 'rest'], true)) {
            return [];
        }

        $routines = [
            'Monday' => [
                ['Treadmill Walk', 1, '5 minutes: easy-to-brisk pace', 0],
                ['Light Mobility Exercises', 1, '6 reps each: arm circles, band pull-aparts, and thoracic rotations', 0],
                ['Incline Push-ups', 1, '8 controlled reps', 60],
            ],
            'Tuesday' => [
                ['Treadmill Walk', 1, '5 minutes: easy-to-brisk pace', 0],
                ['Light Mobility Exercises', 1, '6 reps each side: hip circles, leg swings, and ankle rocks', 0],
                ['Bodyweight Squats', 1, '10 slow reps', 60],
            ],
            'Wednesday' => [
                ['Treadmill Walk', 1, '5 minutes: conversational pace', 0],
                ['Light Mobility Exercises', 1, '8 reps each: cat-cow, open-book rotations, and wall slides', 0],
            ],
            'Thursday' => [
                ['Treadmill Walk', 1, '5 minutes: easy-to-brisk pace', 0],
                ['Light Mobility Exercises', 1, '6 reps each: scapular wall slides, band pull-aparts, and arm circles', 0],
                ['Incline Push-ups', 1, '8 controlled reps', 60],
            ],
            'Friday' => [
                ['Treadmill Walk', 1, '5 minutes: easy-to-brisk pace', 0],
                ['Light Mobility Exercises', 1, '6 reps each side: hip circles, hamstring sweeps, and ankle rocks', 0],
                ['Bodyweight Squats', 1, '10 slow reps', 60],
            ],
            'Saturday' => [
                ['Treadmill Walk', 1, '5 minutes: conversational pace', 0],
                ['Light Mobility Exercises', 1, '8 reps each: cat-cow, shoulder pass-throughs, and hip switches', 0],
            ],
        ];

        $entries = $routines[$day->day_name] ?? [
            ['Treadmill Walk', 1, '5 minutes', 0],
            ['Light Mobility Exercises', 1, '3 minutes', 0],
        ];

        $warmup = [];

        foreach ($entries as [$name, $targetSets, $targetReps, $restSeconds]) {
            $exercise = Exercise::where('name', $name)->first();

            if ($exercise) {
                $warmup[] = [
                    'exercise' => $exercise,
                    'target_sets' => $targetSets,
                    'target_reps' => $targetReps,
                    'rest_seconds' => $restSeconds,
                ];
            }
        }

        return $warmup;
    }

    private function cooldownFor(WorkoutDay $day): array
    {
        $routines = [
            'Monday' => ['3–5 minutes of easy walking, then 30 seconds each of doorway chest stretch, lat stretch, and cross-body shoulder stretch per side.'],
            'Tuesday' => ['3–5 minutes of easy walking, then gentle upper-back and lat stretches.'],
            'Wednesday' => ['3–5 minutes of easy walking, then 30 seconds each of standing quad stretch, hamstring stretch, calf stretch, and kneeling hip-flexor stretch per side.'],
            'Thursday' => ['3–5 minutes of easy walking, then 30 seconds each of doorway chest stretch, upper-back hug stretch, and overhead tricep/lat stretch per side.'],
            'Friday' => ['3–5 minutes of easy walking, then 30 seconds each of hamstring stretch, figure-four glute stretch, calf stretch, and kneeling hip-flexor stretch per side.'],
            'Saturday' => ['3 minutes of very easy walking or cycling, then 30 seconds each of child’s pose, figure-four glute stretch, and gentle neck stretch per side.'],
        ];

        return $routines[$day->day_name] ?? ['3–5 minutes of easy walking followed by gentle full-body stretches.'];
    }
}
