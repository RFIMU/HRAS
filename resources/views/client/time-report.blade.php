@extends('layouts.clients')

@section('content')
    <div class="max-w-7xl mx-auto py-10 px-4">

        {{-- Header --}}
        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4 mb-6">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">Attendance Report</h2>
                <p class="text-gray-600 mt-2">View employee time records and print CSC Form 48 (DTR) via modal.</p>
            </div>
        </div>

        {{-- Filters --}}
        <form method="GET" action="{{ route('client.report') }}"
            class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="text-sm font-semibold text-gray-700">Filter by Date</label>
                    <input type="date" name="date" value="{{ $date }}"
                        class="mt-1 w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-700">Search Employee</label>
                    <input type="text" name="q" value="{{ $q ?? '' }}" placeholder="Employee name"
                        class="mt-1 w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>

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
                            <th class="px-4 py-3 font-semibold text-gray-700">Status</th>
                            <th class="px-4 py-3 font-semibold text-gray-700 text-center">Time In</th>
                            <th class="px-4 py-3 font-semibold text-gray-700 text-center">Break Out</th>
                            <th class="px-4 py-3 font-semibold text-gray-700 text-center">Break In</th>
                            <th class="px-4 py-3 font-semibold text-gray-700 text-center">Time Out</th>
                            <th class="px-4 py-3 font-semibold text-gray-700">Print</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($records as $r)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($r->log_date)->format('m/d/Y') }}</td>
                                <td class="px-4 py-3 font-semibold text-gray-900">{{ $r->employee?->full_name ?? '—' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @php $st = $r->employee?->employment_status; @endphp
                                    @if ($st === 'PERMANENT')
                                        <span
                                            class="inline-flex items-center px-2 py-1 rounded-lg text-xs font-semibold bg-green-50 text-green-700 border border-green-200">Permanent</span>
                                    @elseif($st === 'JO')
                                        <span
                                            class="inline-flex items-center px-2 py-1 rounded-lg text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">JO</span>
                                    @elseif($st === 'COS')
                                        <span
                                            class="inline-flex items-center px-2 py-1 rounded-lg text-xs font-semibold bg-sky-50 text-sky-700 border border-sky-200">COS</span>
                                    @else
                                        <span class="text-gray-400 text-xs">—</span>
                                    @endif
                                </td>

                                {{-- Attendance Cells Logic --}}
                                @php
                                    $types = [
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

                                @foreach ($types as $key => $data)
                                    <td class="px-4 py-3">
                                        <div class="flex flex-col items-center justify-center gap-1">
                                            @if ($data['photo'])
                                                <div class="relative group">
                                                    <button
                                                        onclick="viewPhoto('{{ asset('storage/' . $data['photo']) }}', '{{ $data['label'] }} - {{ $r->employee->full_name }}')"
                                                        class="transition hover:scale-105 block">
                                                        <img src="{{ asset('storage/' . $data['photo']) }}"
                                                            alt="{{ $key }}"
                                                            class="w-24 h-24 object-cover rounded-lg border border-gray-200 shadow-sm">
                                                    </button>

                                                    {{-- DELETE BUTTON --}}
                                                    <button type="button"
                                                        onclick="confirmDelete('{{ $r->id }}', '{{ $key }}', '{{ $data['label'] }}')"
                                                        class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-1 shadow-md opacity-0 group-hover:opacity-100 transition-opacity hover:bg-red-600">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            @else
                                                <div
                                                    class="w-24 h-24 bg-gray-100 rounded-lg flex items-center justify-center border border-dashed border-gray-300">
                                                    <span class="text-gray-400 text-[10px]">No Photo</span>
                                                </div>
                                            @endif
                                            <span
                                                class="{{ in_array($key, ['in', 'out']) ? 'font-bold text-gray-800' : 'text-gray-700' }} text-xs mt-1">
                                                {{ $data['time'] ? \Carbon\Carbon::parse($data['time'])->format('h:i A') : '—' }}
                                            </span>
                                        </div>
                                    </td>
                                @endforeach

                                <td class="px-4 py-3 whitespace-nowrap text-center">
                                    @if ($r->employee)
                                        <button type="button"
                                            class="inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-slate-800 text-white font-semibold hover:bg-slate-900 transition"
                                            onclick="openDtrModal('{{ route('client.print_dtr', ['employee_id' => $r->employee->id, 'month' => $month]) }}', '{{ addslashes($r->employee->full_name) }}')">
                                            Print DTR
                                        </button>
                                    @else
                                        —
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="px-4 py-6 text-center text-gray-500">No records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-4">{{ $records->links() }}</div>
        </div>
    </div>

    {{-- MODALS --}}

    {{-- 1. Photo View Modal --}}
    <div id="photoModal" class="fixed inset-0 hidden z-[60] flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/30 backdrop-blur-sm" onclick="closePhotoModal()"></div>
        <div class="relative bg-white rounded-2xl shadow-2xl max-w-lg w-full overflow-hidden">
            <div class="p-4 border-b flex justify-between items-center">
                <h3 id="photoModalTitle" class="font-bold text-gray-800">Biometric Verification</h3>
                <button onclick="closePhotoModal()" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
            </div>
            <div class="p-6 flex justify-center bg-gray-50">
                <img id="photoModalImg" src="" class="rounded-lg shadow-md border-4 border-white max-w-full h-auto">
            </div>
        </div>
    </div>

    {{-- 2. DTR Modal --}}
    <div id="dtrModal" class="fixed inset-0 hidden z-50">
        <div class="absolute inset-0 bg-black/50" onclick="closeDtrModal()"></div>
        <div class="relative min-h-full flex items-center justify-center p-4">
            <div class="w-full max-w-6xl bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="p-4 border-b border-gray-200 flex items-center justify-between gap-3">
                    <div>
                        <div class="text-lg font-extrabold text-gray-900">Print DTR (CSC Form 48)</div>
                        <div id="dtrEmpName" class="text-sm text-gray-600">—</div>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="printDtrIframe()"
                            class="px-4 py-2 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700 transition">Print</button>
                        <button type="button" onclick="closeDtrModal()"
                            class="px-4 py-2 rounded-xl border border-gray-300 bg-white hover:bg-gray-50 transition font-semibold">Close</button>
                    </div>
                </div>
                <iframe id="dtrIframe" src="" class="w-full" style="height: 75vh;" frameborder="0"></iframe>
            </div>
        </div>
    </div>

    {{-- 3. DELETE CONFIRMATION MODAL --}}
    <div id="deleteConfirmModal" class="fixed inset-0 hidden z-[70] flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm"></div>
        <div class="relative bg-white rounded-2xl shadow-xl max-w-md w-full p-6">
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                    <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900">Clear Attendance Record?</h3>
                <p class="text-sm text-gray-500 mt-2">
                    You are about to delete the <span id="deleteTargetLabel" class="font-bold"></span> and its associated
                    photo. This action cannot be undone.
                </p>
            </div>
            <form id="deleteForm" method="POST" class="mt-6 flex gap-3">
                @csrf
                <input type="hidden" name="type" id="deleteTypeInput">
                <button type="button" onclick="closeDeleteModal()"
                    class="flex-1 px-4 py-2 bg-gray-100 text-gray-700 rounded-xl font-semibold hover:bg-gray-200">Cancel</button>
                <button type="submit"
                    class="flex-1 px-4 py-2 bg-red-600 text-white rounded-xl font-semibold hover:bg-red-700">Yes, Clear
                    Record</button>
            </form>
        </div>
    </div>

    <script>
        // Modal State Helpers
        function toggleModal(id, show) {
            const el = document.getElementById(id);
            if (show) {
                el.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            } else {
                el.classList.add('hidden');
                document.body.style.overflow = '';
            }
        }

        // Delete Logic
        function confirmDelete(id, type, label) {
            const form = document.getElementById('deleteForm');
            // Dynamically set the action URL
            form.action = `/client/time-report/delete/${id}`;
            document.getElementById('deleteTypeInput').value = type;
            document.getElementById('deleteTargetLabel').textContent = label;
            toggleModal('deleteConfirmModal', true);
        }

        function closeDeleteModal() {
            toggleModal('deleteConfirmModal', false);
        }

        // Photo Logic
        function viewPhoto(url, title) {
            document.getElementById('photoModalImg').src = url;
            document.getElementById('photoModalTitle').textContent = title;
            toggleModal('photoModal', true);
        }

        function closePhotoModal() {
            toggleModal('photoModal', false);
        }

        // DTR Logic
        function openDtrModal(url, empName) {
            document.getElementById('dtrEmpName').textContent = empName || 'Employee';
            document.getElementById('dtrIframe').src = url;
            toggleModal('dtrModal', true);
        }

        function closeDtrModal() {
            toggleModal('dtrModal', false);
            document.getElementById('dtrIframe').src = '';
        }

        function printDtrIframe() {
            const iframe = document.getElementById('dtrIframe');
            iframe.contentWindow.focus();
            iframe.contentWindow.print();
        }

        // Global Escape Key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeDtrModal();
                closePhotoModal();
                closeDeleteModal();
            }
        });
    </script>
@endsection
