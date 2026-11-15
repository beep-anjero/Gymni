<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Progress</h1>
            <p class="text-sm text-gray-500">Track your body weight and how much stronger you're getting.</p>
        </div>
    </x-slot>

    @if (session('status'))
        <div class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            <x-icon name="check" class="h-5 w-5 shrink-0" />
            {{ session('status') }}
        </div>
    @endif

    @php
        $weightRows = [];
        $prevWeight = null;
        foreach ($bodyWeights as $bw) {
            $delta = $prevWeight !== null ? ((float) $bw->weight_kg - $prevWeight) : null;
            $weightRows[] = ['bw' => $bw, 'delta' => $delta];
            $prevWeight = (float) $bw->weight_kg;
        }
        $weightRows = array_reverse($weightRows);
    @endphp

    <div class="grid gap-6 lg:grid-cols-2">
        {{-- Body weight --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-900">Body Weight</h2>
                @if ($currentWeight)
                    <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700">{{ (float) $currentWeight->weight_kg }} kg</span>
                @endif
            </div>

            <form method="POST" action="{{ route('progress.weight.store') }}" class="mt-4 flex flex-wrap items-end gap-3 rounded-xl bg-gray-50 p-4">
                @csrf
                <div>
                    <label for="weight_kg" class="block text-xs font-medium text-gray-600">Weight (kg)</label>
                    <input type="number" id="weight_kg" name="weight_kg" step="0.1" min="20" max="500" required
                           value="{{ $currentWeight ? (float) $currentWeight->weight_kg : '' }}"
                           class="mt-1 w-28 rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
                <div>
                    <label for="recorded_at" class="block text-xs font-medium text-gray-600">Date</label>
                    <input type="date" id="recorded_at" name="recorded_at" value="{{ old('recorded_at', now()->toDateString()) }}"
                           class="mt-1 rounded-lg border-gray-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
                <button type="submit" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">Log weight</button>
            </form>

            @if ($weightRows)
                <ul class="mt-4 divide-y divide-gray-100">
                    @foreach ($weightRows as $row)
                        <li class="flex items-center justify-between gap-3 py-3">
                            <div class="flex items-center gap-3">
                                <span class="text-sm text-gray-500">{{ $row['bw']->recorded_at->format('M j, Y') }}</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-sm font-semibold text-gray-900">{{ (float) $row['bw']->weight_kg }} kg</span>
                                @if ($row['delta'] !== null)
                                    @php $d = round($row['delta'], 1); @endphp
                                    <span class="text-xs font-medium {{ $d > 0 ? 'text-rose-500' : ($d < 0 ? 'text-emerald-600' : 'text-gray-400') }}">
                                        {{ $d > 0 ? '+' : '' }}{{ $d }}
                                    </span>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="mt-4 text-sm text-gray-500">No weight entries yet. Log your first one above.</p>
            @endif
        </div>

        {{-- Exercise performance --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-gray-900">Strength Progress</h2>
            <p class="mt-1 text-sm text-gray-500">Your best and most recent weight for each weighted exercise.</p>

            @if (empty($performance))
                <p class="mt-4 text-sm text-gray-500">Log weights during workouts to see your strength progress here.</p>
            @else
                <ul class="mt-4 divide-y divide-gray-100">
                    @foreach ($performance as $perf)
                        @php
                            $history = $perf['history'];
                            $latest = $history[count($history) - 1]['weight'];
                            $recent = array_slice(array_reverse($history), 0, 5);
                        @endphp
                        <li class="py-4">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $perf['exercise']->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $perf['exercise']->muscle_group }}</p>
                                </div>
                                <div class="flex items-center gap-4 text-right">
                                    <div>
                                        <p class="text-xs text-gray-400">Best</p>
                                        <p class="text-sm font-bold text-gray-900">{{ $perf['best'] }} kg</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-400">Latest</p>
                                        <p class="text-sm font-semibold text-gray-700">{{ $latest }} kg</p>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-2 flex flex-wrap gap-1.5">
                                @foreach ($recent as $entry)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-gray-100 px-2.5 py-1 text-xs text-gray-600">
                                        {{ $entry['weight'] }} kg
                                        <span class="text-gray-400">· {{ $entry['date']->format('M j') }}</span>
                                    </span>
                                @endforeach
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</x-app-layout>
