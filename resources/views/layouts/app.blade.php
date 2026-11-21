<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Gymni') }}</title>

        <script>
            // Show the splash only on the first load of this tab.
            if (sessionStorage.getItem('splashShown')) {
                document.documentElement.classList.add('skip-splash');
            } else {
                sessionStorage.setItem('splashShown', '1');
            }
        </script>

        <meta name="theme-color" content="#059669">
        <meta name="mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="default">
        <meta name="apple-mobile-web-app-title" content="Gymni">
        <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
        <link rel="apple-touch-icon" href="{{ asset('icons/apple-touch-icon.png') }}">

        <link rel="icon" type="image/png" href="{{ asset('images/gymni-logo.png') }}?v={{ filemtime(public_path('images/gymni-logo.png')) }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-50 text-gray-800">
        <div id="splash" class="splash-screen" aria-hidden="true">
            <img src="{{ asset('images/gymni-logo.png') }}?v={{ filemtime(public_path('images/gymni-logo.png')) }}" alt="Gymni" />
        </div>

        <div x-data="{ sidebarOpen: false }" class="min-h-screen">

            <!-- Desktop sidebar -->
            <aside class="hidden lg:flex fixed inset-y-0 left-0 z-30 w-64 flex-col border-r border-gray-200 bg-white">
                <div class="flex items-center gap-2 border-b border-gray-100 px-6 py-3">
                    <x-gymni-logo width="130px" />
                </div>

                <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4">
                    @include('layouts.navigation')
                </nav>

                <div class="border-t border-gray-100">
                    @include('layouts.user-menu')
                </div>
            </aside>

            <!-- Mobile header -->
            <div class="lg:hidden sticky top-0 z-30 bg-white border-b border-gray-200">
                <div class="flex items-center justify-between px-4 py-3">
                    <x-gymni-logo width="130px" />

                    <button @click="sidebarOpen = ! sidebarOpen"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-lg text-gray-500 hover:bg-gray-100"
                            aria-label="Toggle menu">
                        <svg x-show="! sidebarOpen" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg x-show="sidebarOpen" x-cloak class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div x-show="sidebarOpen" x-cloak class="border-t border-gray-100">
                    <nav class="space-y-1 px-3 py-4">
                        @include('layouts.navigation')
                    </nav>
                    <div class="px-3 pb-4">
                        <x-install-app />
                    </div>
                    <div class="border-t border-gray-100">
                        @include('layouts.user-menu')
                    </div>
                </div>
            </div>

            <!-- Main content -->
            <div class="lg:pl-64">
                <main class="mx-auto max-w-7xl p-4 sm:p-6 lg:p-8">
                    @isset($header)
                        <header class="mb-6">
                            <h1 class="text-2xl font-bold tracking-tight text-gray-900">{{ $header }}</h1>
                        </header>
                    @endisset

                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
