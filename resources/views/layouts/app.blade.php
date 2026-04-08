<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Election Results')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen">
    <nav class="bg-orange-600 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="text-xl font-bold">Election Results</a>
                </div>
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-4">
                        <a href="{{ route('polling-units') }}" class="{{ request()->routeIs('polling-units') || request()->routeIs('polling-unit-results') ? 'bg-orange-700' : '' }} hover:bg-orange-700 px-3 py-2 rounded-md text-sm font-medium">Polling Units</a>
                        <a href="{{ route('lga-results') }}" class="{{ request()->routeIs('lga-results') ? 'bg-orange-700' : '' }} hover:bg-orange-700 px-3 py-2 rounded-md text-sm font-medium">LGA Results</a>
                        <a href="{{ route('add-result') }}" class="{{ request()->routeIs('add-result') ? 'bg-orange-700' : '' }} hover:bg-orange-700 px-3 py-2 rounded-md text-sm font-medium">Add Result</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="flex">
        <aside class="w-64 bg-white shadow-md min-h-screen hidden lg:block">
            <div class="p-4">
                <h3 class="text-gray-500 text-xs font-semibold uppercase tracking-wider mb-3">Navigation</h3>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('polling-units') }}" class="flex items-center px-4 py-2 text-gray-700 rounded-lg hover:bg-orange-50 {{ request()->routeIs('polling-units') || request()->routeIs('polling-unit-results') ? 'bg-orange-100 text-orange-700 font-medium' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                            Polling Units
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('lga-results') }}" class="flex items-center px-4 py-2 text-gray-700 rounded-lg hover:bg-orange-50 {{ request()->routeIs('lga-results') ? 'bg-orange-100 text-orange-700 font-medium' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            LGA Results
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('add-result') }}" class="flex items-center px-4 py-2 text-gray-700 rounded-lg hover:bg-orange-50 {{ request()->routeIs('add-result') ? 'bg-orange-100 text-orange-700 font-medium' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Add Result
                        </a>
                    </li>
                </ul>
            </div>
        </aside>

        <main class="flex-1 p-6">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
