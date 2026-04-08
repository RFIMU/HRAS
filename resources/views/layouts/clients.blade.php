<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="{{ asset('images/bfar-logo.png') }}" type="image/x-icon">
    <title>Client Portal - BFAR XI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 font-sans antialiased">
    <nav class="bg-white border-b border-gray-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                {{-- Logo Section --}}
                <div class="flex items-center gap-3">
                    <a href="{{ route('client.home') }}" class="flex items-center gap-3">
                        <img src="{{ asset('images/bfar-logo.png') }}" class="h-10 w-10 object-contain" alt="BFAR Logo">
                        <div class="leading-tight">
                            <div class="text-sm font-extrabold text-gray-900 uppercase tracking-tight">Bureau of
                                Fisheries</div>
                            <div class="text-xs font-semibold text-indigo-700">AND AQUATIC RESOURCES XI</div>
                        </div>
                    </a>
                </div>

                {{-- Navigation Links --}}
                <div class="hidden sm:flex sm:items-center sm:space-x-2 sm:ml-6">
                    <x-nav-link :href="route('client.home')" :active="request()->routeIs('client.home')">
                        Personnel
                    </x-nav-link>

                    <x-nav-link :href="route('client.report')" :active="request()->routeIs('client.report')">
                        Time Report
                    </x-nav-link>

                    <x-nav-link :href="route('client.settings')" :active="request()->routeIs('client.settings')">
                        Settings
                    </x-nav-link>


                    {{-- Logout Section --}}
                    <div class="ml-4 pl-4 ">
                        <form method="POST" action="{{ route('client.logout') }}">
                            @csrf
                            <button type="submit"
                                class="text-sm font-medium text-red-600 hover:text-red-800 transition py-2 px-3 rounded-lg hover:bg-red-50">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>
</body>

</html>
