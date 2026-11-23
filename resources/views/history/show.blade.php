<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-gray-900">{{ $session->workoutDay->day_name }} Workout</h1>
                <p class="text-sm text-gray-500">{{ $session->workoutDay->type_label }} · {{ $session->completed_at->format('M j, Y · g:i A') }}</p>
            </div>
            <a href="{{ route('history.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-600 transition hover:bg-gray-50">
                <x-icon name="arrow-left" class="h-4 w-4" />
                Back to history
            </a>
        </div>
    </x-slot>

    @php
        if ($durationSeconds !== null) {
            $hours = floor($durationSeconds / 3600);
            $minutes = floor(($durationSeconds % 3600) / 60);
            $durationLabel = $hours > 0 ? "{$hours}h {$minutes}m" : "{$minutes}m";
        } else {
            $durationLabel = '—';
        }
    @endphp

    {{-- Summary --}}
    <div class="grid gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Duration</p>
            <p class="mt-1 text-2xl font-bold text-gray-900">{{ $durationLabel }}</p>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Sets Completed</p>
            <p class="mt-1 text-2xl font-bold text-gray-900">{{ $completedSets }}/{{ $totalSets }}</p>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Started</p>
            <p class="mt-1 text-2xl font-bold text-gray-900">{{ $session->started_at?->format('g:i A') ?? '—' }}</p>
        </div>
    </div>

    {{-- Exercises --}}
    <div class="mt-6 space-y-6">
        @foreach ($groups as $group)
            @php
                $exercise = $group['exercise'];
                $firstTarget = $group['sets'][0]->target_reps ?? '';
                $usesMinutes = str_contains($firstTarget, 'minute');
                $usesSeconds = str_contains($firstTarget, 'second');
            @endphp

            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 px-6 py-4">
                    <div>
                        <h2 class="font-semibold text-gray-900">{{ $exercise->name }}</h2>
                        <p class="text-xs text-gray-500">{{ $exercise->muscle_group }} · {{ $exercise->equipment }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        @if ($group['is_warmup'])
                            <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">Warm-up</span>
                        @endif
                        <span class="text-sm text-gray-600">Target: {{ $firstTarget }}</span>
                    </div>
                </div>

                <ul class="divide-y divide-gray-100">
                    @foreach ($group['sets'] as $set)
                        <li class="flex items-center justify-between gap-4 px-6 py-3">
                            <div class="flex items-center gap-3">
                                <span class="flex h-7 w-7 items-center justify-center rounded-full {{ $set->is_completed ? 'bg-emerald-600 text-white' : 'bg-gray-100 text-gray-400' }}">
                                    @if ($set->is_completed)
                                        <x-icon name="check" class="h-4 w-4" />
                                    @else
                                        <span class="text-xs font-semibold">{{ $set->set_number }}</span>
                                    @endif
                                </span>
                                <p class="text-sm font-medium text-gray-900">Set {{ $set->set_number }}</p>
                            </div>

                            <p class="text-sm text-gray-600">
                                @if (! $set->is_completed)
                                    <span class="text-gray-400">Skipped</span>
                                @elseif ($usesMinutes)
                                    {{ round($set->duration_seconds / 60, 1) }} minutes
                                @elseif ($usesSeconds)
                                    {{ $set->duration_seconds }} seconds
                                @else
                                    @if ($set->weight_kg !== null){{ (float) $set->weight_kg }} kg · @endif{{ $set->reps_completed }} reps
                                @endif
                            </p>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>
</x-app-layout>
