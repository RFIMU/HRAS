<x-app-layout>
    <div class="max-w-7xl mx-auto py-10 px-4">

        {{-- Header --}}
        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900">Admin: Attendance Management</h1>
                <p class="text-gray-600 mt-2">Manage employee time records. Use the "x" on photos to clear specific logs.
                </p>
            </div>

            <a href="{{ route('dashboard') }}"
                class="inline-flex items-center justify-center px-4 py-2 rounded-xl border border-gray-300 bg-white hover:bg-gray-50 transition text-sm font-medium text-gray-700">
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
                        class="mt-1 w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-700">Office</label>
                    <select name="office"
                        class="mt-1 w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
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
                    <input type="text" name="q" value="{{ $q ?? '' }}" placeholder="Name..."
                        class="mt-1 w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-700">Employment Status</label>
                    <select name="employment_status"
                        class="mt-1 w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 bg-white text-sm">
                        <option value="">All</option>
                        <option value="PERMANENT" @selected(($employment_status ?? '') === 'PERMANENT')>Permanent</option>
                        <option value="JO" @selected(($employment_status ?? '') === 'JO')>JO</option>
                        <option value="COS" @selected(($employment_status ?? '') === 'COS')>COS</option>
                    </select>
                </div>

                <div class="flex items-end">
                    <button
                        class="w-full px-5 py-2.5 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700 transition text-sm">
                        Apply Filter
                    </button>
                </div>
            </div>
        </form>

        {{-- Table --}}
        <div class="w-full bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b">
                        <tr class="text-left">
                            <th class="px-4 py-3 font-semibold text-gray-700">Employee Name</th>
                            <th class="px-4 py-3 font-semibold text-gray-700">Office</th>
                            <th class="px-4 py-3 font-semibold text-gray-700 text-center">Time In</th>
                            <th class="px-4 py-3 font-semibold text-gray-700 text-center">Break Out</th>
                            <th class="px-4 py-3 font-semibold text-gray-700 text-center">Break In</th>
                            <th class="px-4 py-3 font-semibold text-gray-700 text-center">Time Out</th>
                            <th class="px-4 py-3 font-semibold text-gray-700">Remarks</th>
                            <th class="px-4 py-3 font-semibold text-gray-700">Print</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($records as $r)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-3 font-semibold text-gray-900">
                                    <div class="flex flex-col items-start">
                                        {{ $r->employee?->full_name ?? '—' }}
                                        @php $st = $r->employee?->employment_status; @endphp
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase mt-1
                                            {{ $st === 'PERMANENT' ? 'bg-green-100 text-green-700' : ($st === 'JO' ? 'bg-amber-100 text-amber-700' : 'bg-sky-100 text-sky-700') }}">
                                            {{ $st ?? 'N/A' }}
                                        </span>
                                    </div>
                                </td>

                                <td class="px-4 py-3 max-w-xs whitespace-normal break-words text-gray-600">
                                    {{ $r->employee?->office_name ?? '—' }}
                                </td>

                                {{-- ATTENDANCE CELLS WITH DELETE CAPABILITY --}}
                                @php
                                    $logTypes = [
                                        'in' => [
                                            'photo' => $r->photo_in,
                                            'time' => $r->time_in_at,
                                            'label' => 'Time In',
                                        ],
                                        'break_out' => [
                                            'photo' => $r->photo_break_out,
                                            'time' => $r->break_out_at,
                                            'label' => 'Break Out',
                                        ],
                                        'break_in' => [
                                            'photo' => $r->photo_break_in,
                                            'time' => $r->break_in_at,
                                            'label' => 'Break In',
                                        ],
                                        'out' => [
                                            'photo' => $r->photo_out,
                                            'time' => $r->time_out_at,
                                            'label' => 'Time Out',
                                        ],
                                    ];
                                @endphp

                                @foreach ($logTypes as $key => $data)
                                    <td class="px-4 py-3">
                                        <div class="flex flex-col items-center justify-center gap-1">
                                            @if ($data['photo'])
                                                <div class="relative group">
                                                    <button
                                                        onclick="viewPhoto('{{ asset('storage/' . $data['photo']) }}', '{{ $data['label'] }} - {{ $r->employee->full_name }}')"
                                                        class="transition hover:opacity-90">
                                                        <div
                                                            class="w-20 h-20 bg-gray-100 rounded-lg border border-gray-200 overflow-hidden flex items-center justify-center">
                                                            <img src="{{ asset('storage/' . $data['photo']) }}"
                                                                class="w-full h-full object-cover">
                                                        </div>
                                                    </button>

                                                    {{-- DELETE BUTTON (Admin Only Hover) --}}
                                                    <button type="button"
                                                        onclick="confirmDeleteRecord('{{ $r->id }}', '{{ $key }}', '{{ $data['label'] }}', '{{ addslashes($r->employee->full_name) }}')"
                                                        class="absolute -top-2 -right-2 bg-red-600 text-white rounded-full p-1 shadow-lg opacity-0 group-hover:opacity-100 transition-opacity hover:bg-red-700"
                                                        title="Delete this log">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3"
                                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="3" d="M6 18L18 6M6 6l12 12" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            @else
                                                <div
                                                    class="w-20 h-20 bg-gray-50 rounded-lg flex items-center justify-center border border-dashed border-gray-300">
                                                    <span class="text-gray-400 text-[10px]">No Log</span>
                                                </div>
                                            @endif
                                            <span class="font-bold text-gray-800 text-[11px] mt-1">
                                                {{ $data['time'] ? \Carbon\Carbon::parse($data['time'])->format('h:i A') : '—' }}
                                            </span>
                                        </div>
                                    </td>
                                @endforeach

                                <td class="px-4 py-3 text-xs text-gray-600 italic">
                                    {{ $r->remarks ?? 'No remarks' }}
                                </td>

                                <td class="px-4 py-3 whitespace-nowrap">
                                    <button type="button"
                                        class="inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-slate-800 text-white font-semibold hover:bg-slate-900 transition text-xs"
                                        onclick="openDtrModal('{{ route('time.print_dtr', ['employee_id' => $r->employee->id, 'month' => $month]) }}', '{{ addslashes($r->employee->full_name) }}')">
                                        DTR Form
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-12 text-center text-gray-400 italic">No attendance
                                    records found for the current selection.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-4 py-4 bg-gray-50 border-t border-gray-200">
                {{ $records->appends(request()->query())->links() }}
            </div>
        </div>
    </div>

    {{-- 1. DELETE CONFIRMATION MODAL --}}
    <div id="deleteModal" class="fixed inset-0 hidden z-[100] flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeDeleteModal()"></div>
        <div class="relative bg-white rounded-2xl shadow-2xl max-w-sm w-full p-6 text-center">
            <div class="w-16 h-16 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900">Confirm Deletion</h3>
            <p class="text-gray-500 text-sm mt-2">
                Are you sure you want to clear the <span id="delLogLabel" class="font-bold text-red-600"></span> for
                <br>
                <span id="delEmpName" class="font-semibold text-gray-800"></span>?
            </p>

            <form id="deleteForm" method="POST" >
                @csrf
                <input type="hidden" name="type" id="deleteType">
                <div class="mt-6 flex flex-col gap-2">
                    <button type="submit"
                        class="w-full py-3 rounded-xl bg-red-600 text-white font-bold hover:bg-red-700 transition">
                        Clear Record
                    </button>
                    <button type="button" onclick="closeDeleteModal()"
                        class="w-full py-3 rounded-xl bg-gray-100 text-gray-700 font-semibold hover:bg-gray-200 transition">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- 2. PHOTO PREVIEW MODAL --}}
    <div id="photoModal" class="fixed inset-0 hidden z-[80] flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" onclick="closePhotoModal()"></div>
        <div class="relative bg-white rounded-2xl shadow-2xl max-w-lg w-full overflow-hidden">
            <div class="p-4 border-b flex justify-between items-center bg-gray-50">
                <h3 id="photoModalTitle" class="font-bold text-gray-800 text-sm">Biometric Verification</h3>
                <button onclick="closePhotoModal()"
                    class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
            </div>
            <div class="p-6 flex justify-center bg-white">
                <img id="photoModalImg" src=""
                    class="rounded-lg shadow-md border border-gray-100 max-w-full h-auto">
            </div>
        </div>
    </div>

    {{-- 3. PRINT MODAL (CSC Form 48) --}}
    <div id="dtrModal" class="fixed inset-0 hidden z-50">
        <div class="absolute inset-0 bg-black/50" onclick="closeDtrModal()"></div>
        <div class="relative min-h-full flex items-center justify-center p-4">
            <div class="w-full max-w-6xl bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="p-4 border-b border-gray-200 flex items-center justify-between bg-gray-50">
                    <div>
                        <div class="text-lg font-extrabold text-gray-900">CSC Form 48 Preview</div>
                        <div id="dtrEmpNameText" class="text-xs text-indigo-600 font-bold uppercase tracking-wider">—
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="printDtrIframe()"
                            class="px-4 py-2 rounded-xl bg-indigo-600 text-white font-bold hover:bg-indigo-700 shadow-md transition text-sm">
                            Print
                        </button>
                        <button type="button" onclick="closeDtrModal()"
                            class="px-4 py-2 rounded-xl border border-gray-300 bg-white hover:bg-gray-50 font-bold text-gray-700 transition text-sm">
                            Close
                        </button>
                    </div>
                </div>
                <div class="p-0">
                    <iframe id="dtrIframe" src="" class="w-full" style="height: 75vh;"
                        frameborder="0"></iframe>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Delete Functionality
        function confirmDeleteRecord(id, type, label, empName) {
            const modal = document.getElementById('deleteModal');
            const form = document.getElementById('deleteForm');
            const labelSpan = document.getElementById('delLogLabel');
            const nameSpan = document.getElementById('delEmpName');
            const typeInput = document.getElementById('deleteType');

            
            form.action = `/time/report/delete/${id}`;
            typeInput.value = type;
            labelSpan.textContent = label;
            nameSpan.textContent = empName;

            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
            document.body.style.overflow = '';
        }

        // Photo Preview Functionality
        function viewPhoto(url, title) {
            const modal = document.getElementById('photoModal');
            document.getElementById('photoModalImg').src = url;
            document.getElementById('photoModalTitle').textContent = title;
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closePhotoModal() {
            document.getElementById('photoModal').classList.add('hidden');
            document.body.style.overflow = '';
        }

        // DTR Modal Functionality
        function openDtrModal(url, empName) {
            document.getElementById('dtrEmpNameText').textContent = empName;
            document.getElementById('dtrIframe').src = url;
            document.getElementById('dtrModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeDtrModal() {
            document.getElementById('dtrModal').classList.add('hidden');
            document.getElementById('dtrIframe').src = '';
            document.body.style.overflow = '';
        }

        function printDtrIframe() {
            const iframe = document.getElementById('dtrIframe');
            if (iframe?.contentWindow) {
                iframe.contentWindow.focus();
                iframe.contentWindow.print();
            }
        }

        // Global Escape Key Listener
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeDtrModal();
                closePhotoModal();
                closeDeleteModal();
            }
        });
    </script>
</x-app-layout>
