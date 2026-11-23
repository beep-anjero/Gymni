@php
    $target = $set->target_reps ?? '';
    $usesMinutes = str_contains($target, 'minute');
    $usesSeconds = str_contains($target, 'second');
@endphp

<div id="set-{{ $set->id }}">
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
        <form method="POST" action="{{ route('workout.sets.undo', $set) }}" data-set-form>
            @csrf
            <button type="submit" class="text-xs font-medium text-gray-400 hover:text-gray-600">Undo</button>
        </form>
    </div>
</div>
