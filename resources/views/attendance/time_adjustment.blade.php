<x-app-layout>
    <div x-data="{ 
        showModal: false, 
        currentStatus: '', 
        confirmSave() {
            this.showModal = false;
            submitAdjustment(this.currentStatus);
        }
    }" class="max-w-7xl mx-auto py-10 px-4">

        {{-- Header Section --}}
        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900">Time Adjustment</h1>
                <p class="text-gray-600 mt-2">View and adjust employee time records.</p>
            </div>
            <a href="{{ route('dashboard') }}"
                class="inline-flex items-center justify-center px-4 py-2 rounded-xl border border-gray-300 bg-white hover:bg-gray-50 transition text-sm font-medium">
                ← Back to Dashboard
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            @foreach(['JO/COS' => 'jocos', 'Permanent' => 'perm'] as $status => $prefix)
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b bg-gray-50">
                        <h2 class="text-lg font-extrabold text-gray-900">{{ $status }} Adjustment</h2>
                        <p class="text-xs text-gray-500 mt-1">Update working schedule</p>
                    </div>

                    <div class="p-6 space-y-6">
                        {{-- Morning --}}
                        <div>
                            <div class="flex items-center gap-2 mb-3">
                                <span class="text-xs font-bold uppercase tracking-wider text-gray-400">Morning</span>
                                <div class="flex-1 border-t border-dashed border-gray-200"></div>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-gray-500 mb-1 uppercase">Time In</label>
                                    <input type="time" id="{{ $prefix }}_time_in"
                                        value="{{ isset($adjustments[$status]) ? \Carbon\Carbon::parse($adjustments[$status]->time_in)->format('H:i') : '' }}"
                                        class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-500 mb-1 uppercase">Break
                                        Out</label>
                                    <input type="time" id="{{ $prefix }}_break_out"
                                        value="{{ isset($adjustments[$status]) ? \Carbon\Carbon::parse($adjustments[$status]->break_out)->format('H:i') : '' }}"
                                        class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                            </div>
                        </div>

                        {{-- Afternoon --}}
                        <div>
                            <div class="flex items-center gap-2 mb-3">
                                <span class="text-xs font-bold uppercase tracking-wider text-gray-400">Afternoon</span>
                                <div class="flex-1 border-t border-dashed border-gray-200"></div>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-gray-500 mb-1 uppercase">Break In</label>
                                    <input type="time" id="{{ $prefix }}_break_in"
                                        value="{{ isset($adjustments[$status]) ? \Carbon\Carbon::parse($adjustments[$status]->break_in)->format('H:i') : '' }}"
                                        class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-500 mb-1 uppercase">Time Out</label>
                                    <input type="time" id="{{ $prefix }}_time_out"
                                        value="{{ isset($adjustments[$status]) ? \Carbon\Carbon::parse($adjustments[$status]->time_out)->format('H:i') : '' }}"
                                        class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                            </div>
                        </div>

                        <div
                            class="flex items-center justify-between bg-indigo-50 border border-indigo-100 rounded-xl px-4 py-3">
                            <span class="text-sm font-medium text-indigo-700">Total Rendered Hours</span>
                            <span id="{{ $prefix }}_total" class="text-lg font-bold text-indigo-600">
                                {{ $adjustments[$status]->time_rendered ?? '00:00' }}
                            </span>
                        </div>

                        <button @click="currentStatus = '{{ $status }}'; showModal = true"
                            class="w-full py-3 rounded-xl bg-indigo-600 text-white font-bold hover:bg-indigo-700 transition shadow-md shadow-indigo-200">
                            Confirm Changes
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Confirmation Modal --}}
        <div x-show="showModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
            <div class="flex items-center justify-center min-h-screen px-4">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
                <div class="relative bg-white rounded-2xl max-w-sm w-full p-6 shadow-2xl">
                    <div class="text-center">
                        <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-indigo-100 mb-4">
                            <svg class="h-6 w-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900">Confirm Adjustment</h3>
                        <p class="text-sm text-gray-500 mt-2">Are you sure you want to update the time records for <span
                                x-text="currentStatus" class="font-bold"></span>?</p>
                    </div>
                    <div class="mt-6 flex gap-3">
                        <button @click="showModal = false"
                            class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 font-medium">Cancel</button>
                        <button @click="confirmSave()"
                            class="flex-1 px-4 py-2 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 font-bold">Yes,
                            Update</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        async function submitAdjustment(status) {
            const prefix = status === 'JO/COS' ? 'jocos_' : 'perm_';
            const payload = {
                _token: '{{ csrf_token() }}',
                emp_status: status,
                time_in: document.getElementById(prefix + 'time_in').value,
                time_out: document.getElementById(prefix + 'time_out').value,
                break_out: document.getElementById(prefix + 'break_out').value,
                break_in: document.getElementById(prefix + 'break_in').value,
            };

            try {
                const response = await fetch('{{ route("time.adjustment.update") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify(payload)
                });

                const result = await response.json();
                if (response.ok) {
                    document.getElementById(prefix + 'total').innerText = result.total;
                } else {
                    alert('Error updating records.');
                }
            } catch (error) {
                alert('An unexpected error occurred.');
            }
        }
    </script>
</x-app-layout>