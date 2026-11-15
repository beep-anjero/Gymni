@php
    $navItems = [
        ['name' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'home'],
        ['name' => 'plan.index', 'label' => 'My Workout Plan', 'icon' => 'calendar'],
        ['name' => 'exercises.index', 'label' => 'Exercise Library', 'icon' => 'book'],
        ['name' => 'workout.index', 'label' => 'Active Workout', 'icon' => 'play'],
        ['name' => 'history.index', 'label' => 'Workout History', 'icon' => 'clock'],
        ['name' => 'progress.index', 'label' => 'Progress', 'icon' => 'trending-up'],
        ['name' => 'profile.edit', 'label' => 'Settings', 'icon' => 'settings'],
    ];
@endphp

@foreach ($navItems as $item)
    @php($active = request()->routeIs($item['name']))
    <a href="{{ route($item['name']) }}"
       class="group flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition
              {{ $active ? 'bg-emerald-50 text-emerald-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
        <x-icon :name="$item['icon']" class="h-5 w-5 shrink-0 {{ $active ? 'text-emerald-600' : 'text-gray-400 group-hover:text-gray-500' }}" />
        <span>{{ $item['label'] }}</span>
    </a>
@endforeach
