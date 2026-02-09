@php
    $nav = [
        [
            'label' => 'Dashboard',
            'route' => 'dashboard',
            'icon'  => 'M3 12l2-2m0 0l7-7 7 7M13 5v6h6m-6 4v6m0 0H7m6 0h6',
        ],
        [
            'label' => 'Employees',
            'route' => 'employees.index',
            'icon'  => 'M17 20h5V4H2v16h5m10 0v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6m10 0H7',
        ],
        [
            'label' => 'Scan',
            'route' => 'attendance.scan',
            'icon'  => 'M7 7h3M14 7h3M7 17h3M14 17h3M5 5h4V3H3v6h2V5zm16 0v4h2V3h-6v2h4zm0 16h-4v2h6v-6h-2v4zM5 21v-4H3v6h6v-2H5z',
        ],
        [
            'label' => 'Monitor',
            'route' => 'attendance.monitor',
            'icon'  => 'M3 3v18h18M7 14l3-3 2 2 5-5',
        ],
        [
            'label' => 'Reports',
            'route' => 'attendance.report',
            'icon'  => 'M9 17v-2m3 2v-4m3 4v-6M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z',
        ],
        [
            'label' => 'Logs',
            'route' => 'attendance.logs',
            'icon'  => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
        ],
    ];

    $isActive = function ($routeName) {
        return request()->routeIs($routeName);
    };
@endphp

<aside class="hidden lg:block w-64 shrink-0">
    <div class="sticky top-6">
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-4">
            <div class="px-2 pb-3">
                <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Quick Access</div>
            </div>

            <nav class="space-y-1">
                @foreach($nav as $item)
                    @php $active = $isActive($item['route']); @endphp
                    <a href="{{ route($item['route']) }}"
                       class="group flex items-center gap-3 px-3 py-2.5 rounded-xl border transition
                              {{ $active ? 'bg-indigo-600 text-white border-indigo-600 shadow' : 'bg-white text-gray-700 border-transparent hover:bg-gray-50 hover:border-gray-200' }}">
                        <span class="h-9 w-9 rounded-xl flex items-center justify-center
                                     {{ $active ? 'bg-white/15' : 'bg-gray-100 group-hover:bg-gray-200' }}">
                            <svg class="w-5 h-5 {{ $active ? 'text-white' : 'text-gray-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"></path>
                            </svg>
                        </span>

                        <div class="flex-1">
                            <div class="font-semibold text-sm">{{ $item['label'] }}</div>
                            @if($active)
                                <div class="text-xs text-white/80 -mt-0.5">Current</div>
                            @endif
                        </div>

                        <svg class="w-4 h-4 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                @endforeach
            </nav>

            <div class="mt-4 pt-4 border-t border-gray-100">
                <a href="{{ route('dashboard') }}"
                   class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-gray-200 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    Back to Dashboard
                </a>
            </div>
        </div>
    </div>
</aside>
