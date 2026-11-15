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
            <p class="text-sm font-semibold text-gray-900">{{ $completedSets }}/{{ $totalSets }} sets</p>
        </div>
        <div class="mt-3 h-2.5 w-full overflow-hidden rounded-full bg-gray-100">
            <div class="h-full rounded-full bg-emerald-500 transition-all duration-300" style="width: {{ $percent }}%"></div>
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
                $lastWeight = $lastWeights->get($exercise->id);
                $setCount = count($group['sets']);
            @endphp

            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 px-6 py-4">
                    <div class="flex items-center gap-3">
                        <x-exercise-thumb :exercise="$exercise" class="h-12 w-12 rounded-xl" />
                        <div>
                            <h2 class="font-semibold text-gray-900">{{ $exercise->name }}</h2>
                            <p class="text-xs text-gray-500">{{ $exercise->muscle_group }} · {{ $exercise->equipment }}</p>
                        </div>
                    </div>
                    <span class="text-sm text-gray-600">{{ $setCount }} set{{ $setCount > 1 ? 's' : '' }} × {{ $firstTarget }}</span>
                </div>

                <div class="px-6 py-4">
                    {{-- How to --}}
                    <details class="group">
                        <summary class="cursor-pointer select-none text-sm font-medium text-emerald-600 hover:text-emerald-700">How to do this</summary>
                        <div class="mt-3 space-y-3 rounded-xl bg-gray-50 p-4 text-sm text-gray-600">
                            @if ($exercise->setup_instructions)
                                <p><span class="font-medium text-gray-900">Setup:</span> {{ $exercise->setup_instructions }}</p>
                            @endif
                            @if ($exercise->instructions)
                                <div class="whitespace-pre-line">{{ $exercise->instructions }}</div>
                            @endif
                        </div>
                    </details>

                    {{-- Sets --}}
                    <div class="mt-4 space-y-3">
                        @foreach ($group['sets'] as $set)
                            @if ($set->is_completed)
                                <div class="flex items-center justify-between gap-3 rounded-xl border border-emerald-100 bg-emerald-50/60 px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-emerald-600 text-white">
                                            <x-icon name="check" class="h-4 w-4" />
                                        </span>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">Set {{ $set->set_number }}</p>
                                            <p class="text-xs text-gray-500">
                                                @if ($usesMinutes)
                                                    {{ round($set->duration_seconds / 60, 1) }} minutes
                                                @elseif ($usesSeconds)
                                                    {{ $set->duration_seconds }} seconds
                                                @else
                                                    @if ($set->weight_kg !== null){{ (float) $set->weight_kg }} kg · @endif{{ $set->reps_completed }} reps
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                    <form method="POST" action="{{ route('workout.sets.undo', $set) }}">
                                        @csrf
                                        <button type="submit" class="text-xs font-medium text-gray-400 hover:text-gray-600">Undo</button>
                                    </form>
                                </div>
                            @else
                                <form method="POST" action="{{ route('workout.sets.complete', $set) }}" class="rounded-xl border border-gray-200 px-4 py-3">
                                    @csrf
                                    <div class="flex flex-wrap items-center justify-between gap-3">
                                        <div class="flex items-center gap-3">
                                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-gray-100 text-xs font-semibold text-gray-500">{{ $set->set_number }}</span>
                                            <div>
                                                <p class="text-sm font-medium text-gray-900">Set {{ $set->set_number }}</p>
                                                <p class="text-xs text-gray-400">Target: {{ $set->target_reps }}</p>
                                            </div>
                                        </div>

                                        <div class="flex flex-wrap items-center gap-2">
                                            @if ($usesMinutes)
                                                <input type="number" name="duration_minutes" step="0.5" min="0" max="1440" placeholder="Minutes"
                                                       class="w-28 rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                                            @elseif ($usesSeconds)
                                                <input type="number" name="duration_seconds" step="1" min="0" max="86400" placeholder="Seconds"
                                                       class="w-28 rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                                            @else
                                                <input type="number" name="weight_kg" step="0.5" min="0" max="999"
                                                       value="{{ $lastWeight !== null ? (float) $lastWeight : '' }}" placeholder="kg"
                                                       class="w-24 rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                                                <input type="number" name="reps_completed" step="1" min="0" max="999" placeholder="reps"
                                                       class="w-24 rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                                            @endif

                                            <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-3 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                                                <x-icon name="check" class="h-4 w-4" />
                                                Done
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            @endif
                        @endforeach
                    </div>

                    {{-- Rest timer --}}
                    @if (($group['rest_seconds'] ?? 0) > 0)
                        <div
                            x-data="{
                                total: {{ $group['rest_seconds'] }},
                                remaining: 0,
                                running: false,
                                timer: null,
                                display() {
                                    const m = Math.floor(this.remaining / 60);
                                    const s = this.remaining % 60;
                                    return m + ':' + String(s).padStart(2, '0');
                                },
                                go(seconds) {
                                    this.pause();
                                    this.remaining = seconds;
                                    this.run();
                                },
                                run() {
                                    this.running = true;
                                    this.timer = setInterval(() => {
                                        if (this.remaining > 0) {
                                            this.remaining--;
                                        } else {
                                            this.pause();
                                        }
                                    }, 1000);
                                },
                                pause() {
                                    this.running = false;
                                    clearInterval(this.timer);
                                    this.timer = null;
                                },
                                reset() {
                                    this.pause();
                                    this.remaining = 0;
                                }
                            }"
                            class="mt-4 flex flex-wrap items-center gap-2 rounded-xl bg-gray-50 px-4 py-3">
                            <span class="text-xs font-medium text-gray-500">Rest timer</span>
                            <span class="min-w-[3rem] text-center text-lg font-semibold tabular-nums text-gray-900" x-text="display()">0:00</span>

                            <div class="flex items-center gap-1">
                                @foreach ([30, 45, 60, 90, 120] as $preset)
                                    <button type="button" @click="go({{ $preset }})"
                                            class="rounded-md border border-gray-200 bg-white px-2 py-1 text-xs font-medium text-gray-600 hover:bg-gray-100">{{ $preset }}s</button>
                                @endforeach
                            </div>

                            <template x-if="running">
                                <button type="button" @click="pause()" class="rounded-md bg-amber-500 px-2 py-1 text-xs font-semibold text-white">Pause</button>
                            </template>
                            <template x-if="!running && remaining > 0">
                                <button type="button" @click="run()" class="rounded-md bg-emerald-600 px-2 py-1 text-xs font-semibold text-white">Resume</button>
                            </template>
                            <button type="button" @click="reset()" class="rounded-md px-2 py-1 text-xs font-medium text-gray-400 hover:text-gray-600">Reset</button>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    {{-- Finish / discard --}}
    <div class="mt-8 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <div>
            <h2 class="font-semibold text-gray-900">Finished?</h2>
            <p class="text-sm text-gray-500">{{ $completedSets }}/{{ $totalSets }} sets logged. You can finish even if some sets are incomplete.</p>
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
