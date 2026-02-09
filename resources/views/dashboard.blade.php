{{-- resources/views/dashboard.blade.php --}}
<x-app-layout>
    <div class="max-w-7xl mx-auto py-10 px-4">

        {{-- Header --}}
        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900">HR Attendance Dashboard</h1>
                <p class="text-gray-600 mt-2">
                    Quick access to scanning, monitoring, reports, logs, and employee management.
                </p>

                {{-- Date shown on upper part --}}
                <div class="mt-3 inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border shadow-sm">
                    <span class="text-sm text-gray-600">📅 Selected Date:</span>
                    <span class="text-sm font-bold text-gray-900">
                        {{ \Carbon\Carbon::parse($date)->format('F d, Y') }}
                    </span>
                </div>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('employees.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 text-white font-semibold shadow hover:bg-indigo-700 transition">
                    + Add / Manage Employees
                </a>

                <a href="{{ route('attendance.scan') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 text-white font-semibold shadow hover:bg-emerald-700 transition">
                    Start Scan
                </a>
            </div>
        </div>

        {{-- Date Picker --}}
        <form method="GET" action="{{ route('dashboard') }}"
              class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 mb-6">
            <div class="flex flex-col md:flex-row md:items-end gap-4">
                <div class="flex-1">
                    <label class="text-sm font-semibold text-gray-700">📆 View Dashboard Date</label>
                    <input type="date" name="date" value="{{ $date }}"
                           class="mt-1 w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                    <p class="text-xs text-gray-500 mt-2">
                        Choose a date to view dashboard counts.
                    </p>
                </div>

                <div class="flex gap-2">
                    <a href="{{ route('dashboard') }}"
                       class="px-4 py-2.5 rounded-xl border font-semibold hover:bg-gray-50">
                        Today
                    </a>
                    <button class="px-5 py-2.5 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700">
                        Apply
                    </button>
                </div>
            </div>
        </form>

        {{-- ALERT --}}
        @if(($stats['show_alert'] ?? false) === true)
            <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-5">
                <div class="font-extrabold text-red-800 text-lg">🔔 Attendance Alert</div>
                <div class="text-red-700 mt-1">
                    High number of employees did not attend for Flag Raising on
                    <b>{{ \Carbon\Carbon::parse($date)->format('F d, Y') }}</b>.
                    (Did Not Attend: <b>{{ $stats['did_not_attend_today'] ?? 0 }}</b>,
                    Threshold: <b>{{ $stats['alert_threshold'] ?? 0 }}</b>)
                </div>
            </div>
        @endif

        {{-- Quick Stats --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5">
                <div class="text-sm text-gray-500">Total Employees</div>
                <div class="text-3xl font-bold text-gray-900 mt-2">
                    {{ $stats['total_employees'] ?? 0 }}
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5">
                <div class="text-sm text-gray-500">Today Present (Raising)</div>
                <div class="text-3xl font-bold text-gray-900 mt-2">
                    {{ $stats['today_present_raising'] ?? 0 }}
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5">
                <div class="text-sm text-gray-500">Today Present (Lowering)</div>
                <div class="text-3xl font-bold text-gray-900 mt-2">
                    {{ $stats['today_present_lowering'] ?? 0 }}
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5">
                <div class="text-sm text-gray-500">Did Not Attend (Today)</div>
                <div class="text-3xl font-bold text-gray-900 mt-2">
                    {{ $stats['did_not_attend_today'] ?? 0 }}
                </div>
                <div class="text-xs text-gray-500 mt-2">(Flag Raising)</div>
            </div>
        </div>

        {{-- Weekly / Monthly Totals --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-8">
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
                <div class="font-bold text-gray-900 text-lg">📊 Weekly Totals (Monday & Friday only)</div>
                <p class="text-sm text-gray-600 mt-1">
                    Counts only for:
                    <b>{{ \Carbon\Carbon::parse($stats['weekly_monday'] ?? $date)->format('M d, Y') }}</b>
                    and
                    <b>{{ \Carbon\Carbon::parse($stats['weekly_friday'] ?? $date)->format('M d, Y') }}</b>.
                </p>

                <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="rounded-2xl border bg-gray-50 p-4">
                        <div class="text-sm text-gray-600">Present (Raising)</div>
                        <div class="text-2xl font-extrabold text-gray-900 mt-1">
                            {{ $stats['weekly_present_raising'] ?? 0 }}
                        </div>
                    </div>

                    <div class="rounded-2xl border bg-gray-50 p-4">
                        <div class="text-sm text-gray-600">Present (Lowering)</div>
                        <div class="text-2xl font-extrabold text-gray-900 mt-1">
                            {{ $stats['weekly_present_lowering'] ?? 0 }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
                <div class="font-bold text-gray-900 text-lg">📈 Monthly Totals</div>
                <p class="text-sm text-gray-600 mt-1">Total PRESENT scans within the selected month.</p>

                <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="rounded-2xl border bg-gray-50 p-4">
                        <div class="text-sm text-gray-600">Present (Raising)</div>
                        <div class="text-2xl font-extrabold text-gray-900 mt-1">
                            {{ $stats['monthly_present_raising'] ?? 0 }}
                        </div>
                    </div>

                    <div class="rounded-2xl border bg-gray-50 p-4">
                        <div class="text-sm text-gray-600">Present (Lowering)</div>
                        <div class="text-2xl font-extrabold text-gray-900 mt-1">
                            {{ $stats['monthly_present_lowering'] ?? 0 }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Module Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 mb-8">
            {{-- Employees --}}
            <a href="{{ route('employees.index') }}"
               class="group bg-white rounded-2xl border border-gray-200 shadow-sm hover:shadow-lg transition p-6 relative overflow-hidden">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100">
                            Module
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mt-3">Employee Management</h3>
                        <p class="text-gray-600 mt-2 text-sm">
                            Add employees, upload photos, generate codes, edit & delete.
                        </p>
                    </div>
                    <div class="h-12 w-12 rounded-xl bg-indigo-600 text-white flex items-center justify-center shadow">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m8-4a4 4 0 10-8 0 4 4 0 008 0z" />
                        </svg>
                    </div>
                </div>

                <div class="mt-5">
                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-indigo-600 text-white font-semibold text-sm group-hover:bg-indigo-700 transition">
                        Open Employees
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </span>
                </div>
            </a>

            {{-- Scan --}}
            <a href="{{ route('attendance.scan') }}"
               class="group bg-white rounded-2xl border border-gray-200 shadow-sm hover:shadow-lg transition p-6 relative overflow-hidden">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">
                            Live
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mt-3">Attendance Scan</h3>
                        <p class="text-gray-600 mt-2 text-sm">
                            Scan using barcode scanner, confirm, auto-save with timestamp.
                        </p>
                    </div>
                    <div class="h-12 w-12 rounded-xl bg-emerald-600 text-white flex items-center justify-center shadow">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M4 7V5a2 2 0 012-2h2M20 7V5a2 2 0 00-2-2h-2M4 17v2a2 2 0 002 2h2M20 17v2a2 2 0 01-2 2h-2M7 12h10" />
                        </svg>
                    </div>
                </div>

                <div class="mt-5">
                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 text-white font-semibold text-sm group-hover:bg-emerald-700 transition">
                        Start Scanning
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </span>
                </div>
            </a>

            {{-- Monitor --}}
            <a href="{{ route('attendance.monitor') }}"
               class="group bg-white rounded-2xl border border-gray-200 shadow-sm hover:shadow-lg transition p-6 relative overflow-hidden">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-100">
                            Monitor
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mt-3">Attendance Monitoring</h3>
                        <p class="text-gray-600 mt-2 text-sm">
                            Group by office, filter by date, status colors and remarks.
                        </p>
                    </div>
                    <div class="h-12 w-12 rounded-xl bg-amber-500 text-white flex items-center justify-center shadow">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 17v-6a2 2 0 012-2h2a2 2 0 012 2v6m-8 0h8m-8 0v2m8-2v2" />
                        </svg>
                    </div>
                </div>

                <div class="mt-5">
                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-amber-500 text-white font-semibold text-sm group-hover:bg-amber-600 transition">
                        Open Monitor
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </span>
                </div>
            </a>

            {{-- Reports --}}
            <a href="{{ route('attendance.report') }}"
               class="group bg-white rounded-2xl border border-gray-200 shadow-sm hover:shadow-lg transition p-6 relative overflow-hidden">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-violet-50 text-violet-700 border border-violet-100">
                            Reports
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mt-3">Monthly / Yearly Reports</h3>
                        <p class="text-gray-600 mt-2 text-sm">
                            Select month/year/ceremony/office and generate summary + percentage.
                        </p>
                    </div>
                    <div class="h-12 w-12 rounded-xl bg-violet-600 text-white flex items-center justify-center shadow">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 17v-2a2 2 0 012-2h2a2 2 0 012 2v2m-8 0h8m-8 0v2m8-2v2M7 7h10M7 11h10" />
                        </svg>
                    </div>
                </div>

                <div class="mt-5">
                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-violet-600 text-white font-semibold text-sm group-hover:bg-violet-700 transition">
                        Generate Report
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </span>
                </div>
            </a>

            {{-- Logs --}}
            <a href="{{ route('attendance.logs') }}"
               class="group bg-white rounded-2xl border border-gray-200 shadow-sm hover:shadow-lg transition p-6 relative overflow-hidden">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-slate-50 text-slate-700 border border-slate-200">
                            Logs
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mt-3">Attendance Logs</h3>
                        <p class="text-gray-600 mt-2 text-sm">
                            View scan history with timestamps. Great for auditing and tracking.
                        </p>
                    </div>
                    <div class="h-12 w-12 rounded-xl bg-slate-700 text-white flex items-center justify-center shadow">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 8v4l3 3M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>

                <div class="mt-5">
                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-700 text-white font-semibold text-sm group-hover:bg-slate-800 transition">
                        View Logs
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </span>
                </div>
            </a>
        </div>

   

    </div>
</x-app-layout>
