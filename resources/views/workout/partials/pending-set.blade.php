@php
    $target = $set->target_reps ?? '';
    $usesMinutes = str_contains($target, 'minute');
    $usesSeconds = str_contains($target, 'second');
@endphp

<div id="set-{{ $set->id }}">
    <form method="POST" action="{{ route('workout.sets.complete', $set) }}" data-set-form
          class="rounded-xl border border-gray-200 px-4 py-3">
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
</div>
