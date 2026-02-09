<x-app-layout>
    <div class="max-w-6xl mx-auto py-10 px-4">
        <div class="mb-6">
            <h2 class="text-3xl font-bold text-gray-900">Attendance Reports</h2>
            <p class="text-gray-600 mt-2">Generate monthly/yearly summaries by ceremony and office.</p>
        </div>

        <form class="bg-white rounded-2xl border shadow-sm p-6 mb-8" method="GET" action="{{ route('attendance.report') }}">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="text-sm font-medium text-gray-700">Month</label>
                    <input name="month" value="{{ $month }}" placeholder="01-12"
                           class="mt-1 w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700">Year</label>
                    <input name="year" value="{{ $year }}" placeholder="YYYY"
                           class="mt-1 w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700">Ceremony Type</label>
                    <select name="ceremony_type"
                            class="mt-1 w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 bg-white">
                        <option value="FLAG_RAISING" @selected($ceremony==='FLAG_RAISING')>Flag Raising</option>
                        <option value="FLAG_LOWERING" @selected($ceremony==='FLAG_LOWERING')>Flag Lowering</option>
                    </select>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700">Office (optional)</label>
                    <select name="office"
                            class="mt-1 w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 bg-white">
                        <option value="">All Offices</option>
                        @foreach($offices as $of)
                            <option value="{{ $of }}" @selected($office===$of)>{{ $of }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mt-4 flex justify-end gap-3">
                <a href="{{ route('attendance.report') }}"
                   class="px-4 py-2 rounded-xl border font-semibold hover:bg-gray-50">
                    Reset
                </a>
                <button class="px-5 py-2.5 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700">
                    Generate Report
                </button>
            </div>
        </form>

        {{-- Summary --}}
        <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
            <div class="p-6 border-b bg-gray-50">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                    <div class="font-bold text-gray-900">Summary</div>
                    <div class="text-sm text-gray-600">
                        Present (unique): <b>{{ $presentUnique }}</b> / Total Employees: <b>{{ $totalEmployees }}</b>
                        <span class="ml-2">•</span>
                        Attendance %: <b>{{ $percentage }}%</b>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-white">
                        <tr class="text-left text-gray-600">
                            <th class="px-6 py-3 font-semibold">Office</th>
                            <th class="px-6 py-3 font-semibold">Present (Unique)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($summary as $row)
                            <tr>
                                <td class="px-6 py-4 font-medium text-gray-900">{{ $row['office'] }}</td>
                                <td class="px-6 py-4 text-gray-800">{{ $row['present'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="px-6 py-10 text-center text-gray-600">
                                    No data found for selected filters.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
