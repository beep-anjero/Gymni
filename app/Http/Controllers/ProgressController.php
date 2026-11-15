<?php

namespace App\Http\Controllers;

use App\Models\BodyWeight;
use App\Models\WorkoutSet;
use Illuminate\Http\Request;

class ProgressController extends Controller
{
    public function index()
    {
        $bodyWeights = BodyWeight::where('user_id', auth()->id())
            ->orderBy('recorded_at', 'asc')
            ->get();

        $currentWeight = $bodyWeights->last();

        $sets = WorkoutSet::with(['exercise', 'workoutSession'])
            ->where('is_completed', true)
            ->whereNotNull('weight_kg')
            ->whereHas('workoutSession', fn ($q) => $q->where('user_id', auth()->id())->where('status', 'completed'))
            ->orderBy('id', 'asc')
            ->get();

        $performance = [];

        foreach ($sets as $set) {
            $key = $set->exercise_id;

            if (! isset($performance[$key])) {
                $performance[$key] = [
                    'exercise' => $set->exercise,
                    'best' => (float) $set->weight_kg,
                    'history' => [],
                ];
            }

            $performance[$key]['best'] = max($performance[$key]['best'], (float) $set->weight_kg);
            $performance[$key]['history'][] = [
                'date' => $set->workoutSession->completed_at,
                'weight' => (float) $set->weight_kg,
            ];
        }

        return view('progress.index', [
            'bodyWeights' => $bodyWeights,
            'currentWeight' => $currentWeight,
            'performance' => array_values($performance),
        ]);
    }

    public function storeWeight(Request $request)
    {
        $data = $request->validate([
            'weight_kg' => ['required', 'numeric', 'min:20', 'max:500'],
            'recorded_at' => ['nullable', 'date'],
        ]);

        BodyWeight::create([
            'user_id' => auth()->id(),
            'weight_kg' => $data['weight_kg'],
            'recorded_at' => $data['recorded_at'] ?? now()->toDateString(),
        ]);

        return back()->with('status', 'Weight logged.');
    }
}
