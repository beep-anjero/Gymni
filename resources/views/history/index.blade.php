<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Workout History</h1>
            <p class="text-sm text-gray-500">Every workout you've completed, all in one place.</p>
        </div>
    </x-slot>

    @if (session('status'))
        <div class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            <x-icon name="check" class="h-5 w-5 shrink-0" />
            {{ session('status') }}
        </div>
    @endif

    {{-- Stats --}}
    <div class="grid gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Total Workouts</p>
            <p class="mt-1 text-3xl font-bold text-gray-900">{{ $totalWorkouts }}</p>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-gray-500">This Week</p>
            <p class="mt-1 text-3xl font-bold text-gray-900">{{ $completedThisWeek }}</p>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Total Sets Logged</p>
            <p class="mt-1 text-3xl font-bold text-gray-900">{{ $totalSets }}</p>
        </div>
    </div>

    {{-- Current weight --}}
    @if ($currentWeight)
        <div class="mt-6 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            <div>
                <p class="text-sm font-medium text-gray-500">Current Weight</p>
                <p class="mt-1 text-2xl font-bold text-gray-900">{{ (float) $currentWeight->weight_kg }} kg</p>
                <p class="mt-1 text-xs text-gray-400">Recorded {{ $currentWeight->recorded_at->format('M j, Y') }}</p>
            </div>
            <a href="{{ route('progress.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                <x-icon name="trending-up" class="h-4 w-4" />
                View progress
            </a>
        </div>
    @endif

    {{-- Past workouts --}}
    <div class="mt-6 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-gray-900">Past Workouts</h2>

        @if ($sessions->isEmpty())
            <p class="mt-4 text-sm text-gray-500">No completed workouts yet. Start your first workout from the dashboard.</p>
        @else
            <ul class="mt-4 divide-y divide-gray-100">
                @foreach ($sessions as $session)
                    <li class="flex flex-wrap items-center justify-between gap-3 py-4">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                                <x-icon name="check" class="h-5 w-5" />
                            </span>
                            <div>
                                <p class="font-medium text-gray-900">{{ $session->workoutDay->day_name }} · {{ $session->workoutDay->type_label }}</p>
                                <p class="text-xs text-gray-500">{{ $session->completed_at->format('M j, Y · g:i A') }} · {{ $session->completed_sets }} set{{ $session->completed_sets === 1 ? '' : 's' }}</p>
                            </div>
                        </div>
                        <a href="{{ route('history.show', $session) }}" class="text-sm font-medium text-emerald-600 hover:text-emerald-700">View details</a>
                    </li>
                @endforeach
            </ul>

            <div class="mt-4">
                {{ $sessions->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
