<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Start a Workout</h1>
            <p class="text-sm text-gray-500">Let's get moving.</p>
        </div>
    </x-slot>

    @if ($today && $today->workoutDayExercises->isNotEmpty())
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">{{ $today->day_name }} · {{ $today->type_label }}</h2>
                    <p class="text-sm text-gray-500">{{ $today->description }}</p>
                </div>
                <span class="inline-flex items-center rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700">Today</span>
            </div>

            @if ($warmup)
                <div class="mt-5 rounded-xl bg-amber-50 px-4 py-3">
                    <p class="text-sm font-semibold text-amber-800">Warm-up first · day-specific</p>
                    <ul class="mt-1 space-y-0.5 text-sm text-amber-700">
                        @foreach ($warmup as $entry)
                            <li>{{ $entry['exercise']->name }} · {{ $entry['target_sets'] }} × {{ $entry['target_reps'] }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($cooldown)
                <div class="mt-3 rounded-xl bg-sky-50 px-4 py-3">
                    <p class="text-sm font-semibold text-sky-800">Cool-down after your last set</p>
                    <ul class="mt-1 space-y-0.5 text-sm text-sky-700">
                        @foreach ($cooldown as $step)
                            <li>{{ $step }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <ul class="mt-5 divide-y divide-gray-100">
                @foreach ($today->workoutDayExercises as $plan)
                    <li class="flex items-center gap-4 py-3">
                        <x-exercise-thumb :exercise="$plan->exercise" class="h-12 w-12 rounded-xl" />
                        <div class="min-w-0 flex-1">
                            <p class="font-medium text-gray-900">
                                <span class="mr-1 text-xs font-semibold text-gray-400">{{ $plan->order }}.</span>{{ $plan->exercise->name }}
                            </p>
                            <p class="text-xs text-gray-500">{{ $plan->exercise->muscle_group }} · {{ $plan->exercise->equipment }}</p>
                        </div>
                        <span class="shrink-0 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">{{ $plan->target_sets }} × {{ $plan->target_reps }}</span>
                    </li>
                @endforeach
            </ul>

            <form method="POST" action="{{ route('workout.start') }}" class="mt-5 border-t border-gray-100 pt-5">
                @csrf
                <input type="hidden" name="workout_day_id" value="{{ $today->id }}">
                <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                    <x-icon name="play" class="h-4 w-4" />
                    Start {{ $today->day_name }} Workout
                </button>
            </form>
        </div>
    @else
        <div class="rounded-2xl border border-gray-200 bg-white p-8 text-center shadow-sm">
            <x-icon name="check" class="mx-auto h-10 w-10 text-emerald-500" />
            <h2 class="mt-3 text-lg font-semibold text-gray-900">It's a rest day</h2>
            <p class="mt-1 text-sm text-gray-500">No workout is scheduled for today. Enjoy your recovery.</p>
            <a href="{{ route('plan.index') }}" class="mt-5 inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                <x-icon name="calendar" class="h-4 w-4" />
                View my plan
            </a>
        </div>
    @endif
</x-app-layout>
