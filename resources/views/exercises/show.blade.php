<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('exercises.index') }}"
               class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-500 transition hover:bg-gray-50">
                <x-icon name="arrow-left" class="h-5 w-5" />
            </a>
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-gray-900">{{ $exercise->name }}</h1>
                <p class="text-sm text-gray-500">{{ $exercise->muscle_group }} · {{ $exercise->equipment }}</p>
            </div>
        </div>
    </x-slot>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 space-y-6">
            {{-- Demonstration image --}}
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                @if ($exercise->image_path)
                    <img src="{{ asset($exercise->image_path) }}"
                         alt="{{ $exercise->name }} — how to perform the {{ $exercise->name }} exercise"
                         class="h-56 w-full object-cover sm:h-72 lg:h-80">
                    @php($credit = config('exercise_images', [])[$exercise->image_path] ?? null)
                    @if ($credit)
                        <p class="border-t border-gray-100 px-4 py-2 text-xs text-gray-400">
                            Image: {{ $credit['credit'] }} ({{ $credit['license'] }}), via Wikimedia Commons
                        </p>
                    @endif
                @else
                    <div class="flex h-56 w-full items-center justify-center bg-gray-50 sm:h-72 lg:h-80">
                        <div class="text-center text-gray-300">
                            <x-icon name="dumbbell" class="mx-auto h-12 w-12" />
                            <p class="mt-2 text-sm text-gray-400">No demonstration image available</p>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Setup --}}
            <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <h2 class="flex items-center gap-2 text-base font-semibold text-gray-900">
                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-50 text-xs font-bold text-emerald-600">1</span>
                    Setup & Starting Position
                </h2>
                <p class="mt-3 leading-relaxed text-gray-600">{{ $exercise->setup_instructions }}</p>
            </section>

            {{-- Instructions --}}
            <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <h2 class="flex items-center gap-2 text-base font-semibold text-gray-900">
                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-50 text-xs font-bold text-emerald-600">2</span>
                    Step-by-Step Execution
                </h2>
                <ol class="mt-3 space-y-2">
                    @foreach (preg_split('/\r\n|\r|\n/', trim($exercise->instructions)) as $step)
                        <li class="leading-relaxed text-gray-600">{{ $step }}</li>
                    @endforeach
                </ol>
            </section>

            {{-- Breathing --}}
            <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <h2 class="flex items-center gap-2 text-base font-semibold text-gray-900">
                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-50 text-xs font-bold text-emerald-600">3</span>
                    Breathing Technique
                </h2>
                <p class="mt-3 leading-relaxed text-gray-600">{{ $exercise->breathing_technique }}</p>
            </section>

            {{-- Common mistakes --}}
            @if ($exercise->common_mistakes)
                <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                    <h2 class="text-base font-semibold text-gray-900">Common Mistakes</h2>
                    <ul class="mt-3 space-y-2">
                        @foreach (preg_split('/\r\n|\r|\n/', trim($exercise->common_mistakes)) as $mistake)
                            <li class="flex gap-2 leading-relaxed text-gray-600">
                                <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-amber-400"></span>
                                <span>{{ $mistake }}</span>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            {{-- Safety --}}
            @if ($exercise->safety_notes)
                <section class="rounded-2xl border border-emerald-200 bg-emerald-50 p-6">
                    <h2 class="flex items-center gap-2 text-base font-semibold text-emerald-800">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z" /></svg>
                        Safety Reminders
                    </h2>
                    <p class="mt-3 leading-relaxed text-emerald-900">{{ $exercise->safety_notes }}</p>
                </section>
            @endif
        </div>

        {{-- Sidebar --}}
        <div class="space-y-6">
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <h2 class="text-sm font-medium text-gray-500">Details</h2>
                <dl class="mt-4 space-y-3">
                    <div>
                        <dt class="text-xs text-gray-400">Target muscle group</dt>
                        <dd class="font-medium text-gray-900">{{ $exercise->muscle_group }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-gray-400">Equipment</dt>
                        <dd class="font-medium text-gray-900">{{ $exercise->equipment }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-gray-400">Difficulty</dt>
                        <dd class="font-medium text-gray-900">{{ $exercise->difficulty }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-gray-400">Format</dt>
                        <dd class="font-medium text-gray-900">{{ $exercise->is_timed ? 'Timed' : 'Sets & Reps' }}</dd>
                    </div>
                </dl>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <h2 class="text-sm font-medium text-gray-500">Demonstration</h2>
                @if ($exercise->video_url)
                    <a href="{{ $exercise->video_url }}" target="_blank" rel="noopener" class="mt-3 inline-flex items-center gap-2 text-sm font-medium text-emerald-600 hover:text-emerald-700">
                        <x-icon name="play" class="h-4 w-4" /> Watch video
                    </a>
                @else
                    <p class="mt-3 text-sm text-gray-400">No demonstration video yet. Ask a gym staff member for a quick walkthrough the first time.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
