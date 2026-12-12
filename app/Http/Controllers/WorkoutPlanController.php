<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use App\Models\WorkoutDay;
use App\Models\WorkoutDayExercise;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class WorkoutPlanController extends Controller
{
    public function index()
    {
        $days = WorkoutDay::with('workoutDayExercises.exercise')
            ->orderBy('sort_order')
            ->get();

        $allowedNames = collect(config('workout.days'))->pluck('exercises')->flatten(1)->pluck('name')->unique();
        $exercises = Exercise::whereIn('name', $allowedNames)->orderBy('name')->get();

        return view('plan', compact('days', 'exercises'));
    }

    public function storeExercise(Request $request, WorkoutDay $day)
    {
        $creatingNew = $request->input('action') === 'new';

        $rules = [
            'target_sets' => ['required', 'integer', 'min:1', 'max:99'],
            'target_reps' => ['required', 'string', 'max:50'],
            'rest_seconds' => ['required', 'integer', 'min:0', 'max:3600'],
        ];

        if ($creatingNew) {
            $rules['name'] = ['required', 'string', 'max:100'];
            $rules['muscle_group'] = ['required', 'string', 'max:100'];
            $rules['equipment'] = ['required', 'string', 'max:100'];
            $rules['image'] = ['nullable', 'image', 'max:4096'];
        } else {
            $rules['exercise_id'] = ['required', 'integer', 'exists:exercises,id'];
        }

        $data = $request->validate($rules, [
            'image.max' => 'That image is too large. Please choose one under 4 MB.',
            'image.image' => 'That file is not a valid image.',
        ]);

        $imageFailed = false;

        if ($creatingNew) {
            $exercise = Exercise::where('name', $data['name'])->first();

            if ($exercise === null) {
                $exercise = Exercise::create([
                    'name' => $data['name'],
                    'muscle_group' => $data['muscle_group'],
                    'equipment' => $data['equipment'],
                    'difficulty' => 'Beginner',
                    'is_timed' => false,
                    'setup_instructions' => '',
                    'instructions' => '',
                    'image_path' => null,
                ]);
            }

            if ($request->hasFile('image')) {
                $imagePath = $this->storeImage($request->file('image'), $exercise->name);

                if ($imagePath) {
                    $exercise->update(['image_path' => $imagePath]);
                } else {
                    $imageFailed = true;
                }
            }
        } else {
            $exercise = Exercise::findOrFail($data['exercise_id']);
        }

        if ($day->workoutDayExercises()->where('exercise_id', $exercise->id)->exists()) {
            return back()->withErrors(['exercise_id' => $exercise->name.' is already on '.$day->day_name.'.'])->withInput();
        }

        $day->workoutDayExercises()->create([
            'exercise_id' => $exercise->id,
            'order' => $day->workoutDayExercises()->max('order') + 1,
            'target_sets' => $data['target_sets'],
            'target_reps' => $data['target_reps'],
            'rest_seconds' => $data['rest_seconds'],
        ]);

        $response = back()->with('status', $exercise->name.' added to '.$day->day_name.'.');

        if ($imageFailed) {
            $response->with('warning', $exercise->name.' was added, but its image could not be saved. You can try uploading the image again.');
        }

        return $response;
    }

    public function updateExercise(Request $request, WorkoutDay $day, WorkoutDayExercise $plan)
    {
        abort_unless($plan->workout_day_id === $day->id, 404);

        $data = $request->validate([
            'exercise_id' => ['required', 'integer', 'exists:exercises,id'],
            'target_sets' => ['required', 'integer', 'min:1', 'max:99'],
            'target_reps' => ['required', 'string', 'max:50'],
            'rest_seconds' => ['required', 'integer', 'min:0', 'max:3600'],
        ]);

        $duplicate = WorkoutDayExercise::where('workout_day_id', $day->id)
            ->where('exercise_id', $data['exercise_id'])
            ->where('id', '!=', $plan->id)
            ->exists();

        if ($duplicate) {
            return back()->withErrors(['exercise_id' => 'That exercise is already on this day.'])->withInput();
        }

        $plan->update($data);

        return back()->with('status', 'Exercise updated.');
    }

    public function destroyExercise(WorkoutDay $day, WorkoutDayExercise $plan)
    {
        abort_unless($plan->workout_day_id === $day->id, 404);

        $plan->delete();

        $this->renumber($day);

        return back()->with('status', 'Exercise removed.');
    }

    public function moveExercise(Request $request, WorkoutDay $day, WorkoutDayExercise $plan)
    {
        abort_unless($plan->workout_day_id === $day->id, 404);

        $direction = $request->input('direction');
        $items = $day->workoutDayExercises()->orderBy('order')->get();

        $index = $items->search(fn ($item) => $item->id === $plan->id);

        if ($index === false) {
            abort(404);
        }

        $targetIndex = $direction === 'up' ? $index - 1 : $index + 1;

        if ($targetIndex < 0 || $targetIndex >= $items->count()) {
            return back()->with('status', 'Exercise is already at that position.');
        }

        $other = $items[$targetIndex];

        [$plan->order, $other->order] = [$other->order, $plan->order];
        $plan->save();
        $other->save();

        return back()->with('status', 'Exercise reordered.');
    }

    /**
     * Store the upload on the public disk (storage/app/public) so it works even
     * when public/ itself is not writable by the web server. Returns the
     * stored path, or null when the file could not be written.
     */
    private function storeImage($file, string $name): ?string
    {
        $filename = Str::slug($name).'-'.now()->timestamp.'.'.$file->getClientOriginalExtension();

        try {
            $stored = Storage::disk('public')->putFileAs('exercise-images', $file, $filename);
        } catch (Throwable $e) {
            report($e);

            return null;
        }

        return $stored ? 'exercise-images/'.$filename : null;
    }

    private function renumber(WorkoutDay $day): void
    {
        $day->workoutDayExercises()->orderBy('order')->get()->each(function (WorkoutDayExercise $plan, int $index) {
            $plan->update(['order' => $index + 1]);
        });
    }
}
