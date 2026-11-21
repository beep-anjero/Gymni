<div class="flex items-center gap-3 px-3 py-3">
    <div class="min-w-0 flex-1">
        <p class="truncate text-sm font-medium text-gray-900">{{ Auth::user()->name }}</p>
        <p class="truncate text-xs text-gray-500">{{ Auth::user()->email }}</p>
    </div>
</div>
