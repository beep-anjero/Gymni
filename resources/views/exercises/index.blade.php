<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Exercise Library</h1>
            <p class="text-sm text-gray-500">Learn how to perform every exercise safely, with step-by-step instructions.</p>
        </div>
    </x-slot>

    <div x-data="{ q: '' }">
        <div class="mb-6 flex flex-wrap items-center gap-3">
            <div class="relative w-full max-w-md">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8" /><path d="m21 21-4.3-4.3" /></svg>
                </span>
                <input x-model="q" type="search" placeholder="Search exercises..."
                       class="w-full rounded-xl border-gray-300 pl-10 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
            </div>
            <span class="text-sm text-gray-500">{{ $exercises->count() }} exercises</span>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($exercises as $exercise)
                <a href="{{ route('exercises.show', $exercise) }}"
                   x-show="q === '' || '{{ strtolower($exercise->name) }}'.includes(q.toLowerCase())"
                   class="group rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition hover:border-emerald-300 hover:shadow">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                            <x-icon name="dumbbell" class="h-5 w-5" />
                        </div>
                        <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium
                            {{ $exercise->difficulty === 'Beginner' ? 'bg-green-50 text-green-700' : ($exercise->difficulty === 'Intermediate' ? 'bg-amber-50 text-amber-700' : 'bg-red-50 text-red-700') }}">
                            {{ $exercise->difficulty }}
                        </span>
                    </div>

                    <h2 class="mt-3 font-semibold text-gray-900 group-hover:text-emerald-700">{{ $exercise->name }}</h2>
                    <p class="mt-1 text-sm text-gray-500">{{ $exercise->muscle_group }} · {{ $exercise->equipment }}</p>
                </a>
            @endforeach
        </div>
    </div>
</x-app-layout>
