{{-- resources/views/attendance/time_report.blade.php --}}
<x-app-layout>
    <div class="max-w-7xl mx-auto py-10 px-4">

        {{-- Header --}}
        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900">Time Attendance Report</h1>
                <p class="text-gray-600 mt-2">View employee time records and print CSC Form 48 (DTR) via modal.</p>
            </div>

            <a href="{{ route('dashboard') }}"
                class="inline-flex items-center justify-center px-4 py-2 rounded-xl border border-gray-300 bg-white hover:bg-gray-50 transition text-sm font-medium">
                ← Back to Dashboard
            </a>
        </div>

        {{-- Filters --}}
        <form method="GET" action="{{ route('time.report') }}"
            class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div>
                    <label class="text-sm font-semibold text-gray-700">Filter by Date</label>
                    <input type="date" name="date" value="{{ $date }}"
                        class="mt-1 w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-700">Office</label>
                    <select name="office"
                        class="mt-1 w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">All Offices</option>
                        @foreach ($offices as $officeName)
                            <option value="{{ $officeName }}"
                                {{ request('office') == $officeName ? 'selected' : '' }}>
                                {{ $officeName }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-700">Search Employee</label>
                    <input type="text" name="q" value="{{ $q ?? '' }}" placeholder="Employee name"
                        class="mt-1 w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                {{-- ✅ NEW: Employment Status Filter --}}
                <div>
                    <label class="text-sm font-semibold text-gray-700">Employment Status</label>
                    <select name="employment_status"
                        class="mt-1 w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 bg-white">
                        <option value="">All</option>
                        <option value="PERMANENT" @selected(($employment_status ?? '') === 'PERMANENT')>Permanent</option>
                        <option value="JO" @selected(($employment_status ?? '') === 'JO')>JO</option>
                        <option value="COS" @selected(($employment_status ?? '') === 'COS')>COS</option>
                    </select>
                </div>

                <div class="flex items-end">
                    <button
                        class="w-full px-5 py-2.5 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700">
                        Apply Filter
                    </button>
                </div>
            </div>
        </form>

        {{-- Table --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 border-b">
                        <tr class="text-left">
                            <th class="px-4 py-3 font-semibold text-gray-700">Date</th>
                            <th class="px-4 py-3 font-semibold text-gray-700">Employee Name</th>
                            <th class="px-4 py-3 font-semibold text-gray-700">Office</th>
                            <th class="px-4 py-3 font-semibold text-gray-700">Status</th>
                            <th class="px-4 py-3 font-semibold text-gray-700">Time In</th>
                            <th class="px-4 py-3 font-semibold text-gray-700">Break Out</th>
                            <th class="px-4 py-3 font-semibold text-gray-700">Break In</th>
                            <th class="px-4 py-3 font-semibold text-gray-700">Time Out</th>
                            <th class="px-4 py-3 font-semibold text-gray-700">Remarks</th>
                            <th class="px-4 py-3 font-semibold text-gray-700">Print</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($records as $r)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($r->log_date)->format('m/d/Y') }}
                                </td>

                                <td class="px-4 py-3 font-semibold text-gray-900 whitespace-nowrap">
                                    {{ $r->employee?->full_name ?? '—' }}
                                </td>

                                <td class="px-4 py-3 whitespace-nowrap">
                                    {{ $r->employee?->office_name ?? '—' }}
                                </td>

                                <td class="px-4 py-3 whitespace-nowrap">
                                    @php
                                        $st = $r->employee?->employment_status;
                                    @endphp
                                    @if ($st === 'PERMANENT')
                                        <span
                                            class="inline-flex items-center px-2 py-1 rounded-lg text-xs font-semibold bg-green-50 text-green-700 border border-green-200">
                                            Permanent
                                        </span>
                                    @elseif($st === 'JO')
                                        <span
                                            class="inline-flex items-center px-2 py-1 rounded-lg text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                            JO
                                        </span>
                                    @elseif($st === 'COS')
                                        <span
                                            class="inline-flex items-center px-2 py-1 rounded-lg text-xs font-semibold bg-sky-50 text-sky-700 border border-sky-200">
                                            COS
                                        </span>
                                    @else
                                        <span class="text-gray-400 text-xs">—</span>
                                    @endif
                                </td>

                                {{-- Time In --}}
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <span>{{ $r->time_in_at ? \Carbon\Carbon::parse($r->time_in_at)->format('h:i A') : '—' }}</span>
                                        @if ($r->photo_in)
                                            <button
                                                onclick="viewPhoto('{{ asset('storage/' . $r->photo_in) }}', 'Time In - {{ $r->employee->full_name }}')"
                                                class="text-indigo-600 hover:text-indigo-900">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                                </svg>
                                            </button>
                                        @endif
                                    </div>
                                </td>

                                {{-- Break Out --}}
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <span>{{ $r->break_out_at ? \Carbon\Carbon::parse($r->break_out_at)->format('h:i A') : '—' }}</span>
                                        @if ($r->photo_break_out)
                                            <button
                                                onclick="viewPhoto('{{ asset('storage/' . $r->photo_break_out) }}', 'Break Out - {{ $r->employee->full_name }}')"
                                                class="text-indigo-600 hover:text-indigo-900">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                                </svg>
                                            </button>
                                        @endif
                                    </div>
                                </td>

                                {{-- Break In --}}
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <span>{{ $r->break_in_at ? \Carbon\Carbon::parse($r->break_in_at)->format('h:i A') : '—' }}</span>
                                        @if ($r->photo_break_in)
                                            <button
                                                onclick="viewPhoto('{{ asset('storage/' . $r->photo_break_in) }}', 'Break In - {{ $r->employee->full_name }}')"
                                                class="text-indigo-600 hover:text-indigo-900">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                                </svg>
                                            </button>
                                        @endif
                                    </div>
                                </td>

                                {{-- Time Out --}}
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <span>{{ $r->time_out_at ? \Carbon\Carbon::parse($r->time_out_at)->format('h:i A') : '—' }}</span>
                                        @if ($r->photo_out)
                                            <button
                                                onclick="viewPhoto('{{ asset('storage/' . $r->photo_out) }}', 'Time Out - {{ $r->employee->full_name }}')"
                                                class="text-indigo-600 hover:text-indigo-900">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                                </svg>
                                            </button>
                                        @endif
                                    </div>
                                </td>

                                <td class="px-4 py-3 text-xs text-gray-600">
                                    {{ $r->remarks ?? '' }}
                                </td>

                                <td class="px-4 py-3 whitespace-nowrap">
                                    @if ($r->employee)
                                        <button type="button"
                                            class="inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-slate-800 text-white font-semibold hover:bg-slate-900 transition"
                                            onclick="openDtrModal('{{ route('time.print_dtr', ['employee_id' => $r->employee->id, 'month' => $month]) }}', '{{ addslashes($r->employee->full_name) }}')">
                                            Print DTR
                                        </button>
                                    @else
                                        —
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="px-4 py-6 text-center text-gray-500">
                                    No records found for the selected filters.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-4 py-4">
                {{ $records->appends(request()->query())->links() }}
            </div>
        </div>
    </div>

    {{-- PHOTO PREVIEW MODAL --}}
    <div id="photoModal" class="fixed inset-0 hidden z-[60] flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/30 backdrop-blur-sm" onclick="closePhotoModal()"></div>
        <div class="relative bg-white rounded-2xl shadow-2xl max-w-lg w-full overflow-hidden">
            <div class="p-4 border-b flex justify-between items-center">
                <h3 id="photoModalTitle" class="font-bold text-gray-800">Biometric Verification</h3>
                <button onclick="closePhotoModal()"
                    class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
            </div>
            <div class="p-6 flex justify-center bg-gray-50">
                <img id="photoModalImg" src=""
                    class="rounded-lg shadow-md border-4 border-white max-w-full h-auto" alt="Biometric Capture">
            </div>
        </div>
    </div>

    {{-- ✅ PRINT MODAL --}}
    <div id="dtrModal" class="fixed inset-0 hidden z-50">
        <div class="absolute inset-0 bg-black/50" onclick="closeDtrModal()"></div>

        <div class="relative min-h-full flex items-center justify-center p-4">
            <div class="w-full max-w-6xl bg-white rounded-2xl shadow-lg overflow-hidden">
                {{-- Header --}}
                <div class="p-4 border-b border-gray-200 flex items-center justify-between gap-3">
                    <div>
                        <div class="text-lg font-extrabold text-gray-900">Print DTR (CSC Form 48)</div>
                        <div id="dtrEmpName" class="text-sm text-gray-600">—</div>
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="button" onclick="printDtrIframe()"
                            class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700 transition">
                            Print
                        </button>

                        <button type="button" onclick="closeDtrModal()"
                            class="inline-flex items-center justify-center px-4 py-2 rounded-xl border border-gray-300 bg-white hover:bg-gray-50 transition font-semibold">
                            Close
                        </button>
                    </div>
                </div>

                {{-- Body --}}
                <div class="p-0">
                    <iframe id="dtrIframe" src="" class="w-full" style="height: 75vh;"
                        frameborder="0"></iframe>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openDtrModal(url, empName) {
            const modal = document.getElementById('dtrModal');
            const iframe = document.getElementById('dtrIframe');
            const nameEl = document.getElementById('dtrEmpName');

            nameEl.textContent = empName || 'Employee';
            iframe.src = url;
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeDtrModal() {
            const modal = document.getElementById('dtrModal');
            const iframe = document.getElementById('dtrIframe');

            modal.classList.add('hidden');
            iframe.src = '';
            document.body.style.overflow = '';
        }

        function printDtrIframe() {
            const iframe = document.getElementById('dtrIframe');
            if (!iframe || !iframe.contentWindow) return;

            iframe.contentWindow.focus();
            iframe.contentWindow.print();
        }

        // ESC to close
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                const modal = document.getElementById('dtrModal');
                if (modal && !modal.classList.contains('hidden')) closeDtrModal();
            }
        });

        function viewPhoto(url, title) {
            const modal = document.getElementById('photoModal');
            const img = document.getElementById('photoModalImg');
            const titleEl = document.getElementById('photoModalTitle');

            img.src = url;
            titleEl.textContent = title;
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden'; 
        }

        function closePhotoModal() {
            const modal = document.getElementById('photoModal');
            modal.classList.add('hidden');
            document.body.style.overflow = ''; 
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeDtrModal();
                closePhotoModal();
            }
        });
    </script>
</x-app-layout>
