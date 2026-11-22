<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Nutrition Plan</h1>
            <p class="text-sm text-gray-500">Simple, budget-friendly eating for a lean physique and muscle definition.</p>
        </div>
    </x-slot>

    <div class="space-y-6">

        {{-- Daily targets --}}
        <div class="grid gap-4 sm:grid-cols-3">
            @foreach ($targets as $target)
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wide text-emerald-600">{{ $target['label'] }}</p>
                    <p class="mt-1 text-xl font-bold text-gray-900">{{ $target['value'] }}</p>
                    <p class="mt-2 text-sm text-gray-500">{{ $target['hint'] }}</p>
                </div>
            @endforeach
        </div>

        {{-- Sample affordable day --}}
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-100 px-6 py-4">
                <h2 class="text-base font-semibold text-gray-900">Sample affordable day</h2>
                <span class="inline-flex items-center rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">~₱165–220 total</span>
            </div>
            <ul class="divide-y divide-gray-100">
                @foreach ($meals as $meal)
                    <li class="flex flex-wrap items-start justify-between gap-3 px-6 py-4">
                        <div class="min-w-0 flex-1">
                            <p class="font-medium text-gray-900">{{ $meal['name'] }}</p>
                            <p class="mt-1 text-sm text-gray-500">{{ implode(' · ', $meal['items']) }}</p>
                        </div>
                        <span class="shrink-0 text-sm font-semibold text-gray-700">{{ $meal['cost'] }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Budget food list --}}
        <div class="grid gap-4 md:grid-cols-2">
            @foreach ($foods as $category => $items)
                <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-100 px-6 py-4">
                        <h2 class="text-base font-semibold text-gray-900">{{ $category }}</h2>
                    </div>
                    <ul class="divide-y divide-gray-100">
                        @foreach ($items as $food)
                            <li class="flex items-center justify-between gap-3 px-6 py-3">
                                <span class="text-sm text-gray-700">{{ $food['name'] }}</span>
                                <span class="shrink-0 text-sm font-medium text-gray-500">{{ $food['price'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>

        {{-- Simple rules --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="text-base font-semibold text-gray-900">Simple rules to follow</h2>
            <ul class="mt-4 space-y-3">
                @foreach ($tips as $tip)
                    <li class="flex gap-3 text-sm text-gray-600">
                        <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600" />
                        <span>{{ $tip }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        <p class="px-1 text-xs text-gray-400">General guidance only — not a replacement for professional or medical advice. Prices are approximate and vary by market and region.</p>

    </div>
</x-app-layout>
