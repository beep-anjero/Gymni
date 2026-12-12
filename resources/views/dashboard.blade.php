<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Dashboard</h1>
            <p class="text-sm text-gray-500">{{ now()->format('l, F j, Y') }}</p>
        </div>
    </x-slot>

    @php
        $dayTypeLabels = [
            'push' => 'Push',
            'pull' => 'Pull',
            'legs' => 'Legs',
            'upper' => 'Upper',
            'lower' => 'Lower',
            'upper_body' => 'Upper Body',
            'lower_body' => 'Lower Body',
            'recovery' => 'Recovery',
            'full_body' => 'Full Body',
            'cardio_core' => 'Cardio & Core',
            'optional' => 'Optional',
            'rest' => 'Rest',
        ];
        $todayType = $todayWorkout ? ($dayTypeLabels[$todayWorkout->day_type] ?? $todayWorkout->day_type) : 'Rest';
        $weeklyPercent = $weeklyTarget > 0 ? min(100, round(($completedThisWeek / $weeklyTarget) * 100)) : 0;
    @endphp

    <div class="grid gap-6 lg:grid-cols-3">

        {{-- Today's workout --}}
        <div class="lg:col-span-2">
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900">Today's Workout</h2>
                        @if ($todayWorkout)
                            <p class="text-sm text-gray-500">{{ $todayWorkout->description }}</p>
                        @endif
                    </div>

                    <div class="flex items-center gap-2">
                        @if ($todayWorkout)
                            <span class="inline-flex items-center rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700">{{ $todayType }}</span>
                        @endif

                        @if ($todayCompleted)
                            <span class="inline-flex items-center gap-1 rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                <x-icon name="check" class="h-3.5 w-3.5" /> Completed
                            </span>
                        @elseif ($todayWorkout && $todayWorkout->day_type !== 'rest')
                            <span class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">Not started</span>
                        @endif
                    </div>
                </div>

                @if ($todayWorkout && $todayWorkout->day_type !== 'rest' && $todayWorkout->workoutDayExercises->isNotEmpty())
                    <ul class="mt-5 divide-y divide-gray-100">
                        @foreach ($todayWorkout->workoutDayExercises as $plan)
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

                    <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-gray-100 pt-5">
                        <p class="text-sm text-gray-500">{{ $todayWorkout->workoutDayExercises->count() }} exercise{{ $todayWorkout->workoutDayExercises->count() === 1 ? '' : 's' }}</p>

                        @if ($inProgress)
                            <a href="{{ route('workout.index') }}"
                               class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                                <x-icon name="play" class="h-4 w-4" />
                                Resume Workout
                            </a>
                        @elseif ($todayCompleted)
                            <span class="inline-flex items-center gap-1.5 rounded-xl bg-green-100 px-4 py-2.5 text-sm font-semibold text-green-700">
                                <x-icon name="check" class="h-4 w-4" />
                                Completed today
                            </span>
                        @else
                            <a href="{{ route('workout.index') }}"
                               class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                                <x-icon name="play" class="h-4 w-4" />
                                Start Workout
                            </a>
                        @endif
                    </div>
                @else
                    <div class="mt-5 flex items-center gap-3 rounded-xl bg-gray-50 p-6">
                        <x-icon name="check" class="h-6 w-6 text-emerald-500" />
                        <p class="text-gray-600">Today is a rest day. Enjoy your recovery!</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Right column stats --}}
        <div class="space-y-6">
            {{-- Current weight --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Current Weight</p>
                <p class="mt-1 text-3xl font-bold text-gray-900">
                    {{ $currentWeight ? $currentWeight->weight_kg : '—' }}<span class="text-base font-medium text-gray-400"> kg</span>
                </p>
                @if ($currentWeight)
                    <p class="mt-1 text-xs text-gray-400">Recorded {{ $currentWeight->recorded_at->format('M j, Y') }}</p>
                @endif
            </div>

            {{-- Weekly progress --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">Weekly Progress</p>
                    <p class="text-sm font-semibold text-gray-900">{{ $completedThisWeek }}/{{ $weeklyTarget }}</p>
                </div>
                <div class="mt-3 h-2.5 w-full overflow-hidden rounded-full bg-gray-100">
                    <div class="h-full rounded-full bg-emerald-500 transition-all" style="width: {{ $weeklyPercent }}%"></div>
                </div>
                <p class="mt-2 text-xs text-gray-400">{{ $completedThisWeek }} of {{ $weeklyTarget }} core workouts completed this week</p>
            </div>

            {{-- Total workouts --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Total Workouts</p>
                <p class="mt-1 text-3xl font-bold text-gray-900">{{ $totalCompleted }}</p>
                <p class="mt-1 text-xs text-gray-400">Completed sessions all-time</p>
            </div>
        </div>
    </div>

    {{-- Recent activity --}}
    <div class="mt-6 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-gray-900">Recent Activity</h2>

        @if ($recentSessions->isEmpty())
            <p class="mt-4 text-sm text-gray-500">No completed workouts yet. Start your first workout to see activity here.</p>
        @else
            <ul class="mt-4 divide-y divide-gray-100">
                @foreach ($recentSessions as $session)
                    <li class="flex items-center justify-between gap-4 py-3">
                        <div class="flex items-center gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                                <x-icon name="check" class="h-4 w-4" />
                            </span>
                            <div>
                                <p class="font-medium text-gray-900">{{ $session->workoutDay->day_name }} · {{ $dayTypeLabels[$session->workoutDay->day_type] ?? $session->workoutDay->day_type }}</p>
                                <p class="text-xs text-gray-500">{{ $session->completed_at->format('M j, Y · g:i A') }}</p>
                            </div>
                        </div>
                        <a href="{{ route('history.index') }}" class="text-sm font-medium text-emerald-600 hover:text-emerald-700">View</a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</x-app-layout>
