<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-gray-900">{{ $session->workoutDay->day_name }} Workout</h1>
                <p class="text-sm text-gray-500">{{ $session->workoutDay->type_label }} · Started {{ $session->started_at->format('g:i A') }}</p>
            </div>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700">
                <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-500"></span>
                In progress
            </span>
        </div>
    </x-slot>

    @php
        $percent = $totalSets > 0 ? (int) round(($completedSets / $totalSets) * 100) : 0;
    @endphp

    {{-- Progress --}}
    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-gray-500">Workout progress</p>
            <p id="progress-count" class="text-sm font-semibold text-gray-900">{{ $completedSets }}/{{ $totalSets }} sets</p>
        </div>
        <div class="mt-3 h-2.5 w-full overflow-hidden rounded-full bg-gray-100">
            <div id="progress-bar" class="h-full rounded-full bg-emerald-500 transition-all duration-300" style="width: {{ $percent }}%"></div>
        </div>
    </div>

    {{-- Exercises --}}
    <div class="mt-6 space-y-6">
        @if ($warmupGroups)
            <div>
                <h2 class="mb-3 text-sm font-semibold uppercase tracking-wide text-amber-600">Warm-up</h2>
                <div class="space-y-6">
                    @foreach ($warmupGroups as $group)
                        @include('workout.partials.set-group', ['group' => $group, 'lastWeights' => $lastWeights, 'isWarmup' => true])
                    @endforeach
                </div>
            </div>
        @endif

        @foreach ($groups as $group)
            @include('workout.partials.set-group', ['group' => $group, 'lastWeights' => $lastWeights, 'isWarmup' => false])
        @endforeach
    </div>

    @if ($cooldown)
        <div class="mt-6 rounded-2xl border border-sky-100 bg-sky-50 p-5">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-sky-800">Cool-down after your last set</h2>
            <ul class="mt-2 space-y-1 text-sm text-sky-700">
                @foreach ($cooldown as $step)
                    <li>{{ $step }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Finish / discard --}}
    <div class="mt-8 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <div>
            <h2 class="font-semibold text-gray-900">Finished?</h2>
            <p id="finish-count" class="text-sm text-gray-500">{{ $completedSets }}/{{ $totalSets }} sets logged. You can finish even if some sets are incomplete.</p>
        </div>
        <div class="flex items-center gap-2">
            <form method="POST" action="{{ route('workout.discard', $session) }}" onsubmit="return confirm('Discard this workout? All logged sets will be deleted.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center gap-2 rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-500 transition hover:bg-gray-50">
                    Discard
                </button>
            </form>
            <form method="POST" action="{{ route('workout.finish', $session) }}">
                @csrf
                <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                    <x-icon name="check" class="h-4 w-4" />
                    Finish Workout
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
