<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 shadow-sm">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- Left: BFAR LOGO + NAME -->
            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <img src="{{ asset('images/bfar-logo.png') }}"
                         class="h-10 w-10 object-contain"
                         alt="BFAR Logo">

                    <div class="leading-tight">
                        <div class="text-sm font-extrabold text-gray-900">
                            BUREAU OF FISHERIES
                        </div>
                        <div class="text-xs font-semibold text-indigo-700">
                            AND AQUATIC RESOURCES XI
                        </div>
                    </div>
                </a>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden sm:flex sm:items-center sm:space-x-2 sm:ml-6">

                <!-- Dashboard -->
                <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    Dashboard
                </x-nav-link>

                <!-- Employees -->
                <x-nav-link :href="route('employees.index')" :active="request()->routeIs('employees.*')">
                    Employees
                </x-nav-link>

                <!-- Ceremony Attendance -->
                <x-nav-link :href="route('attendance.scan')" :active="request()->routeIs('attendance.scan')">
                    Scan Attendance
                </x-nav-link>

                <x-nav-link :href="route('attendance.monitor')" :active="request()->routeIs('attendance.monitor')">
                    Monitoring
                </x-nav-link>

                <x-nav-link :href="route('attendance.report')" :active="request()->routeIs('attendance.report')">
                    Reports
                </x-nav-link>

                <x-nav-link :href="route('attendance.logs')" :active="request()->routeIs('attendance.logs')">
                    Logs
                </x-nav-link>

                <!-- ===========================
                     NEW: TIME IN / OUT MODULE
                ============================ -->

                <x-nav-link :href="route('time.scan')" :active="request()->routeIs('time.scan')">
                    Time Scan
                </x-nav-link>

                <x-nav-link :href="route('time.report')" :active="request()->routeIs('time.report')">
                    Time Report
                </x-nav-link>

                <x-nav-link :href="route('time.adjustment')" :active="request()->routeIs('time.adjustment')">
                    Time Adjustment
                </x-nav-link>

                <!-- User Dropdown -->
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="flex items-center text-sm font-medium text-gray-600 hover:text-gray-800 focus:outline-none transition ml-4">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ml-1">
                                <svg class="fill-current h-4 w-4" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                          d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                          clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Profile
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                             onclick="event.preventDefault(); this.closest('form').submit();">
                                Log Out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>

            </div>

            <!-- Mobile Menu Button -->
            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                        class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-600 hover:bg-gray-100 focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': ! open }"
                              class="inline-flex"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': ! open, 'inline-flex': open }"
                              class="hidden"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

        </div>
    </div>

    <!-- Mobile Menu -->
    <div :class="{ 'block': open, 'hidden': ! open }" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">

            <x-responsive-nav-link :href="route('dashboard')">
                Dashboard
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('employees.index')">
                Employees
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('attendance.scan')">
                Scan Attendance
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('attendance.monitor')">
                Monitoring
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('attendance.report')">
                Reports
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('attendance.logs')">
                Logs
            </x-responsive-nav-link>

            <!-- NEW -->
            <x-responsive-nav-link :href="route('time.scan')">
                Time Scan
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('time.report')">
                Time Report
            </x-responsive-nav-link>
        </div>

        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    Profile
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                                           onclick="event.preventDefault(); this.closest('form').submit();">
                        Log Out
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>