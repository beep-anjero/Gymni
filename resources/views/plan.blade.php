<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">My Workout Plan</h1>
            <p class="text-sm text-gray-500">Your beginner weekly schedule — 4 training days with recovery built in.</p>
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

    <div class="space-y-6">
        @foreach ($days as $day)
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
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

                    @if ($day->workoutDayExercises->isNotEmpty())
                        <span class="text-xs text-gray-400">{{ $day->workoutDayExercises->count() }} exercise{{ $day->workoutDayExercises->count() === 1 ? '' : 's' }}</span>
                    @endif
                </div>

                <p class="px-6 pt-3 text-sm text-gray-500">{{ $day->description }}</p>

                @if ($day->workoutDayExercises->isNotEmpty())
                    <ul class="divide-y divide-gray-100">
                        @foreach ($day->workoutDayExercises as $plan)
                            <li class="flex items-center gap-4 px-6 py-3">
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
                            </li>
                        @endforeach
                    </ul>

                    <form method="POST" action="{{ route('workout.start') }}" class="border-t border-gray-100 px-6 py-4">
                        @csrf
                        <input type="hidden" name="workout_day_id" value="{{ $day->id }}">
                        <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                            <x-icon name="play" class="h-4 w-4" />
                            Start {{ $day->day_name }} Workout
                        </button>
                    </form>
                @else
                    <p class="px-6 pb-4 pt-1 text-sm text-gray-400">Rest day — no exercises scheduled.</p>
                @endif
            </div>
        @endforeach
    </div>
</x-app-layout>
