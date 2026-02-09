<x-app-layout>
    <div class="max-w-7xl mx-auto py-10 px-4">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Attendance Logs</h2>
                <p class="text-sm text-gray-600 mt-1">Scan history with timestamps.</p>
            </div>
            <a href="{{ route('dashboard') }}"
               class="inline-flex items-center px-4 py-2 rounded-lg border text-sm hover:bg-gray-50">
                Back to Dashboard
            </a>
        </div>

        <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr class="text-left">
                            <th class="px-4 py-3">Employee</th>
                            <th class="px-4 py-3">Office</th>
                            <th class="px-4 py-3">Code</th>
                            <th class="px-4 py-3">Ceremony</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Scanned At</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($logs as $log)
                            <tr>
                                <td class="px-4 py-3 font-medium">{{ $log->employee->full_name ?? 'N/A' }}</td>
                                <td class="px-4 py-3">{{ $log->employee->office_name ?? 'N/A' }}</td>
                                <td class="px-4 py-3 font-mono">{{ $log->employee_code }}</td>
                                <td class="px-4 py-3">{{ $log->ceremony_type ?? '-' }}</td>
                                <td class="px-4 py-3">{{ $log->status ?? '-' }}</td>
                                <td class="px-4 py-3">{{ optional($log->scanned_at)->format('Y-m-d H:i:s') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-10 text-center text-gray-500">No logs yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4">
                {{ $logs->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
