<div class="flex items-center gap-3 px-3 py-3">
    <div class="min-w-0 flex-1">
        <p class="truncate text-sm font-medium text-gray-900">{{ Auth::user()->name }}</p>
        <p class="truncate text-xs text-gray-500">{{ Auth::user()->email }}</p>
    </div>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit"
                class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-gray-500 transition hover:bg-red-50 hover:text-red-600"
                title="Log out">
            <x-icon name="logout" class="h-5 w-5" />
        </button>
    </form>
</div>
