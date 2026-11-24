<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">My Workout Plan</h1>
            <p class="text-sm text-gray-500">Beginner upper/lower split — 4 training days, balanced upper and lower body. Add weight or a rep each week to progress.</p>
        </div>
    </x-slot>

    @php
        $typeBadges = [
            'upper_body' => 'bg-emerald-50 text-emerald-700',
            'lower_body' => 'bg-blue-50 text-blue-700',
            'recovery' => 'bg-amber-50 text-amber-700',
            'full_body' => 'bg-violet-50 text-violet-700',
            'cardio_core' => 'bg-rose-50 text-rose-700',
            'optional' => 'bg-gray-100 text-gray-600',
            'rest' => 'bg-slate-100 text-slate-500',
        ];
    @endphp

    @if (session('status'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    @if (session('warning'))
        <div class="mb-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
            {{ session('warning') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <ul class="list-disc pl-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="space-y-6">
        @foreach ($days as $day)
            <div x-data="{ edit: false, adding: {{ (string) old('workout_day_id') === (string) $day->id ? 'true' : 'false' }} }" class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 px-6 py-4">
                    <div class="flex items-center gap-3">
                        <h2 class="text-base font-semibold text-gray-900">{{ $day->day_name }}</h2>
                        <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium {{ $typeBadges[$day->day_type] ?? 'bg-gray-100 text-gray-600' }}">
                            {{ $day->type_label }}
                        </span>
                        @if ($day->day_name === now()->format('l'))
                            <span class="inline-flex items-center rounded-full bg-emerald-600 px-3 py-1 text-xs font-medium text-white">Today</span>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        @if ($day->workoutDayExercises->isNotEmpty())
                            <span class="text-xs text-gray-400">{{ $day->workoutDayExercises->count() }} exercise{{ $day->workoutDayExercises->count() === 1 ? '' : 's' }}</span>
                        @endif

                        <button type="button"
                                @click="edit = false; adding = ! adding; if (adding) $nextTick(() => requestAnimationFrame(() => $refs.addPanel.scrollIntoView({ block: 'start' })))"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-emerald-700">
                            <x-icon name="plus" class="h-3.5 w-3.5" />
                            <span x-text="adding ? 'Close' : 'Add exercise'"></span>
                        </button>

                        <button type="button"
                                @click="edit = ! edit; adding = false"
                                class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-50">
                            <x-icon name="pencil" class="h-3.5 w-3.5" />
                            <span x-text="edit ? 'Done' : 'Edit day'"></span>
                        </button>
                    </div>
                </div>

                <p class="px-6 pt-3 text-sm text-gray-500">{{ $day->description }}</p>

                @if ($day->workoutDayExercises->isNotEmpty())
                    <ul class="divide-y divide-gray-100">
                        @foreach ($day->workoutDayExercises as $plan)
                            <li class="px-6 py-3">

                                {{-- Read-only row --}}
                                <div x-show="! edit" class="flex items-center gap-4">
                                    <x-exercise-thumb :exercise="$plan->exercise" class="h-12 w-12 rounded-xl" />
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate font-medium text-gray-900">
                                            <span class="mr-1 text-xs font-semibold text-gray-400">{{ $plan->order }}.</span>{{ $plan->exercise->name }}
                                        </p>
                                        <p class="truncate text-xs text-gray-500">{{ $plan->exercise->muscle_group }} · {{ $plan->exercise->equipment }}</p>
                                    </div>
                                    <div class="shrink-0 text-right">
                                        <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">{{ $plan->target_sets }} × {{ $plan->target_reps }}</span>
                                        @if ($plan->rest_seconds > 0)
                                            <p class="mt-1 text-xs text-gray-400">{{ $plan->rest_seconds }}s rest</p>
                                        @endif
                                    </div>
                                </div>

                                {{-- Edit row --}}
                                <div x-show="edit" x-cloak class="flex flex-wrap items-center gap-3">
                                    <x-exercise-thumb :exercise="$plan->exercise" class="h-12 w-12 rounded-xl" />

                                    <form method="POST" action="{{ route('plan.exercises.update', [$day, $plan]) }}" class="flex min-w-0 flex-1 flex-wrap items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="exercise_id" class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500 sm:w-auto sm:max-w-[220px]">
                                            @foreach ($exercises as $ex)
                                                <option value="{{ $ex->id }}" @selected($ex->id === $plan->exercise_id)>{{ $ex->name }}</option>
                                            @endforeach
                                        </select>
                                        <label class="flex items-center gap-1 text-xs font-medium text-gray-500">
                                            Sets
                                            <input type="number" name="target_sets" min="1" max="99" value="{{ $plan->target_sets }}" class="w-16 rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                                        </label>
                                        <label class="flex items-center gap-1 text-xs font-medium text-gray-500">
                                            Reps
                                            <input type="text" name="target_reps" value="{{ $plan->target_reps }}" class="w-28 rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                                        </label>
                                        <label class="flex items-center gap-1 text-xs font-medium text-gray-500">
                                            Rest (s)
                                            <input type="number" name="rest_seconds" min="0" max="3600" value="{{ $plan->rest_seconds }}" class="w-20 rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                                        </label>
                                        <button type="submit" class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-emerald-700">Save</button>
                                    </form>

                                    <form method="POST" action="{{ route('plan.exercises.move', [$day, $plan]) }}" class="flex items-center overflow-hidden rounded-lg border border-gray-300">
                                        @csrf
                                        <button type="submit" name="direction" value="up" title="Move up" class="px-2 py-1.5 text-gray-500 transition hover:bg-gray-50 hover:text-gray-800">▲</button>
                                        <button type="submit" name="direction" value="down" title="Move down" class="border-l border-gray-300 px-2 py-1.5 text-gray-500 transition hover:bg-gray-50 hover:text-gray-800">▼</button>
                                    </form>

                                    <form method="POST" action="{{ route('plan.exercises.destroy', [$day, $plan]) }}" onsubmit="return confirm('Remove this exercise from {{ $day->day_name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg px-2 py-1.5 text-xs font-semibold text-red-600 transition hover:bg-red-50">Remove</button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>

                    <div x-show="! edit" class="border-t border-gray-100 px-6 py-4">
                        <form method="POST" action="{{ route('workout.start') }}">
                            @csrf
                            <input type="hidden" name="workout_day_id" value="{{ $day->id }}">
                            <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                                <x-icon name="play" class="h-4 w-4" />
                                Start {{ $day->day_name }} Workout
                            </button>
                        </form>
                    </div>
                @else
                    <p x-show="! edit" class="px-6 pb-4 pt-1 text-sm text-gray-400">Rest day — no exercises scheduled.</p>
                @endif

                {{-- Add exercise panel: always available, opened from the day header --}}
                <div x-show="adding" x-cloak x-ref="addPanel" x-init="if (adding) $nextTick(() => requestAnimationFrame(() => $el.scrollIntoView({ block: 'start' })))" class="scroll-mt-24 border-t border-gray-100 px-6 py-4">
                    @if ($errors->any() && old('action'))
                        <div class="mb-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                            <ul class="list-disc pl-4">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="grid gap-4 lg:grid-cols-2">

                        <form method="POST" action="{{ route('plan.exercises.store', $day) }}" enctype="multipart/form-data" class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                            @csrf
                            <input type="hidden" name="action" value="new">
                            <input type="hidden" name="workout_day_id" value="{{ $day->id }}">
                            <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-gray-500">New exercise</p>
                            <div class="grid gap-2">
                                <input type="text" name="name" required placeholder="Exercise name (e.g. Bicep Curl)" value="{{ old('name') }}" class="w-full rounded-lg border-gray-300 text-sm">
                                <div class="grid grid-cols-2 gap-2">
                                    <input type="text" name="muscle_group" required placeholder="Muscle group (e.g. Arms)" value="{{ old('muscle_group') }}" class="w-full rounded-lg border-gray-300 text-sm">
                                    <input type="text" name="equipment" required placeholder="Equipment (e.g. Dumbbells)" value="{{ old('equipment') }}" class="w-full rounded-lg border-gray-300 text-sm">
                                </div>
                                <div class="grid grid-cols-3 gap-2">
                                    <label class="text-xs font-medium text-gray-500">
                                        Sets
                                        <input type="number" name="target_sets" min="1" max="99" value="{{ old('target_sets', 2) }}" class="mt-1 w-full rounded-lg border-gray-300 text-sm">
                                    </label>
                                    <label class="text-xs font-medium text-gray-500">
                                        Reps
                                        <input type="text" name="target_reps" value="{{ old('target_reps', '10-12 reps') }}" class="mt-1 w-full rounded-lg border-gray-300 text-sm">
                                    </label>
                                    <label class="text-xs font-medium text-gray-500">
                                        Rest (s)
                                        <input type="number" name="rest_seconds" min="0" max="3600" value="{{ old('rest_seconds', 60) }}" class="mt-1 w-full rounded-lg border-gray-300 text-sm">
                                    </label>
                                </div>
                                <label class="text-xs font-medium text-gray-500">
                                    Image (optional, max 4 MB)
                                    <input type="file" name="image" accept="image/*" class="mt-1 block w-full text-xs text-gray-500 file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-emerald-700 hover:file:bg-emerald-100">
                                </label>
                            </div>
                            <button type="submit" class="mt-3 rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-emerald-700">Create & add to {{ $day->day_name }}</button>
                        </form>

                        <form method="POST" action="{{ route('plan.exercises.store', $day) }}" class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                            @csrf
                            <input type="hidden" name="action" value="existing">
                            <input type="hidden" name="workout_day_id" value="{{ $day->id }}">
                            <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-gray-500">Or choose an existing exercise</p>
                            <select name="exercise_id" class="w-full rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                                <option value="">Choose an exercise…</option>
                                @foreach ($exercises as $ex)
                                    @unless ($day->workoutDayExercises->contains('exercise_id', $ex->id))
                                        <option value="{{ $ex->id }}" @selected(old('action') === 'existing' && (string) old('exercise_id') === (string) $ex->id)>{{ $ex->name }}</option>
                                    @endunless
                                @endforeach
                            </select>
                            <div class="mt-2 grid grid-cols-3 gap-2">
                                <label class="text-xs font-medium text-gray-500">
                                    Sets
                                    <input type="number" name="target_sets" min="1" max="99" value="{{ old('action') === 'existing' ? old('target_sets', 2) : 2 }}" class="mt-1 w-full rounded-lg border-gray-300 text-sm">
                                </label>
                                <label class="text-xs font-medium text-gray-500">
                                    Reps
                                    <input type="text" name="target_reps" value="{{ old('action') === 'existing' ? old('target_reps', '10-12 reps') : '10-12 reps' }}" class="mt-1 w-full rounded-lg border-gray-300 text-sm">
                                </label>
                                <label class="text-xs font-medium text-gray-500">
                                    Rest (s)
                                    <input type="number" name="rest_seconds" min="0" max="3600" value="{{ old('action') === 'existing' ? old('rest_seconds', 60) : 60 }}" class="mt-1 w-full rounded-lg border-gray-300 text-sm">
                                </label>
                            </div>
                            <button type="submit" class="mt-3 rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-emerald-700">Add to {{ $day->day_name }}</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</x-app-layout>
