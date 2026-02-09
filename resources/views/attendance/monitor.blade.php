<x-app-layout>
    <div class="max-w-7xl mx-auto py-10 px-4">

        {{-- Header --}}
        <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">Attendance Monitoring</h2>
                <p class="text-gray-600 mt-2">
                    Excel-style status view • Default not scanned = <b>Did Not Attend</b> • HR can override status + remarks
                </p>
            </div>

            <a href="{{ route('attendance.scan') }}"
               class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700 shadow-sm">
                Go to Scan
            </a>

         

        </div>

        {{-- Flash --}}
        @if(session('success'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800 px-4 py-3 text-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- Legend --}}
        <div class="bg-white rounded-2xl border shadow-sm p-6 mb-6">
            <div class="font-semibold text-gray-800 mb-3">Legend</div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-sm">
                <div class="flex items-center gap-2">
                    <span class="h-4 w-8 rounded bg-emerald-400"></span>
                    <span>Present</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="h-4 w-8 rounded bg-amber-400"></span>
                    <span>Pending DA Clearance for Rehire to Report for Duty</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="h-4 w-8 rounded bg-red-500"></span>
                    <span>Did Not Attend Flag Ceremony</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="h-4 w-8 rounded bg-orange-400"></span>
                    <span>On Leave</span>
                </div>
            </div>
        </div>

        {{-- Filters --}}
        <form class="bg-white rounded-2xl border shadow-sm p-6 mb-8" method="GET" action="{{ route('attendance.monitor') }}">
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div>
                    <label class="text-sm font-medium text-gray-700">Date</label>
                    <input type="date" name="date" value="{{ $date }}"
                           class="mt-1 w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700">Ceremony</label>
                    <select name="ceremony_type"
                            class="mt-1 w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 bg-white">
                        <option value="FLAG_RAISING" @selected($ceremony==='FLAG_RAISING')>Flag Raising</option>
                        <option value="FLAG_LOWERING" @selected($ceremony==='FLAG_LOWERING')>Flag Lowering</option>
                    </select>
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700">Office</label>
                    <select name="office"
                            class="mt-1 w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 bg-white">
                        <option value="">All Offices</option>
                        @foreach($offices as $of)
                            <option value="{{ $of }}" @selected($office===$of)>{{ $of }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="text-sm font-medium text-gray-700">Search (Name)</label>
                    <input name="q" value="{{ $q }}"
                           placeholder="Search..."
                           class="mt-1 w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            </div>

            <div class="mt-4 flex items-center justify-end gap-3">
                <a href="{{ route('attendance.monitor') }}"
                   class="px-4 py-2 rounded-xl border font-semibold hover:bg-gray-50">
                    Reset
                </a>
                <button class="px-5 py-2.5 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700">
                    Apply Filters
                </button>
                   <a href="{{ route('attendance.monitor.export', request()->query()) }}"
   class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-emerald-600 text-white font-semibold hover:bg-emerald-700 shadow-sm">
    Download Excel
</a>
            </div>
        </form>

        {{-- Groups --}}
        <div class="space-y-8">
            @forelse($grouped as $officeName => $emps)
                <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
                    <div class="p-5 border-b bg-gray-50 flex items-center justify-between">
                        <div class="font-bold text-gray-900 uppercase">{{ $officeName }}</div>
                        <div class="text-sm text-gray-600">{{ $emps->count() }} employees</div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="bg-white">
                                <tr class="text-left text-gray-600">
                                    <th class="px-5 py-3 font-semibold">Name of Personnel</th>
                                    <th class="px-5 py-3 font-semibold">Attendance</th>
                                    <th class="px-5 py-3 font-semibold">Scan Time</th>
                                    <th class="px-5 py-3 font-semibold">Remarks</th>
                                    <th class="px-5 py-3 font-semibold text-right">Action</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y">
                                @foreach($emps as $emp)
                                    @php
                                        $att = $attendanceMap[$emp->id] ?? null;

                                        // DEFAULT IF NOT SCANNED: DID_NOT_ATTEND (RED)
                                        $status = $att['status'] ?? 'DID_NOT_ATTEND';
                                        $remarks = $att['remarks'] ?? '';

                                        $scanTime = $att['scan_time'] ?? null;

                                        $badge = match($status) {
                                            'PRESENT' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                            'PENDING_CLEARANCE' => 'bg-amber-100 text-amber-800 border-amber-200',
                                            'DID_NOT_ATTEND' => 'bg-red-100 text-red-800 border-red-200',
                                            'ON_LEAVE' => 'bg-orange-100 text-orange-800 border-orange-200',
                                            default => 'bg-gray-100 text-gray-800 border-gray-200',
                                        };

                                        $label = match($status) {
                                            'PRESENT' => 'PRESENT',
                                            'PENDING_CLEARANCE' => 'PENDING DA CLEARANCE',
                                            'DID_NOT_ATTEND' => 'DID NOT ATTEND',
                                            'ON_LEAVE' => 'ON LEAVE',
                                            default => $status,
                                        };
                                    @endphp

                                    <tr>
                                        <td class="px-5 py-4 font-medium text-gray-900">
                                            {{ $emp->full_name }}
                                        </td>

                                        <td class="px-5 py-4">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full border font-semibold {{ $badge }}">
                                                {{ $label }}
                                            </span>
                                        </td>

                                        <td class="px-5 py-4 text-gray-700">
                                            {{ $scanTime ? \Carbon\Carbon::parse($scanTime)->format('h:i A') : '—' }}
                                        </td>

                                        <td class="px-5 py-4">
                                            <form method="POST" action="{{ route('attendance.monitor.update') }}" class="flex items-center gap-2">
                                                @csrf
                                                <input type="hidden" name="employee_id" value="{{ $emp->id }}">
                                                <input type="hidden" name="date" value="{{ $date }}">
                                                <input type="hidden" name="ceremony_type" value="{{ $ceremony }}">
                                                <input type="hidden" name="office" value="{{ $office }}">
                                                <input type="hidden" name="q" value="{{ $q }}">

                                                <select name="status"
                                                        class="rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 bg-white text-sm">
                                                    <option value="PRESENT" @selected($status==='PRESENT')>Present</option>
                                                    <option value="PENDING_CLEARANCE" @selected($status==='PENDING_CLEARANCE')>Pending Clearance</option>
                                                    <option value="DID_NOT_ATTEND" @selected($status==='DID_NOT_ATTEND')>Did Not Attend</option>
                                                    <option value="ON_LEAVE" @selected($status==='ON_LEAVE')>On Leave</option>
                                                </select>

                                                <input name="remarks" value="{{ $remarks }}"
                                                       placeholder="Remarks..."
                                                       class="w-64 rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                        </td>

                                        <td class="px-5 py-4 text-right">
                                                <button class="px-4 py-2 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700 text-sm">
                                                    Save
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl border p-10 text-center text-gray-600">
                    No employees found with current filters.
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
