{{-- resources/views/attendance/scan.blade.php --}}
<x-app-layout>
    <div class="max-w-5xl mx-auto py-10 px-4">
        {{-- Header --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">Attendance Scan</h2>
                <p class="text-gray-600 mt-2">
                    Select ceremony type, then scan employee <span class="font-semibold">BARCODE</span> and confirm.
                </p>
                <p class="text-xs text-gray-500 mt-2">
                    Tip: Most barcode scanners act like a keyboard. After scanning, it usually sends <b>Enter</b>.
                </p>
            </div>

            <a href="{{ route('dashboard') }}"
               class="inline-flex items-center justify-center px-4 py-2 rounded-xl border border-gray-300 bg-white hover:bg-gray-50 transition text-sm font-medium">
                ← Back to Dashboard
            </a>
        </div>

        {{-- Alerts --}}
        <div id="toast" class="hidden mb-6 rounded-xl border p-4 text-sm"></div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Left: Scan Form --}}
            <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
                <div class="mb-5">
                    <div class="text-sm font-semibold text-gray-700 mb-2">Ceremony Type</div>
                    <div class="flex items-center gap-3">
                        <label class="flex items-center gap-2 px-4 py-2 rounded-xl border border-gray-200 cursor-pointer hover:bg-gray-50 transition">
                            <input type="radio" name="ceremony_type" value="FLAG_RAISING" class="text-indigo-600" checked>
                            <span class="font-medium text-gray-800">Flag Raising</span>
                        </label>

                        <label class="flex items-center gap-2 px-4 py-2 rounded-xl border border-gray-200 cursor-pointer hover:bg-gray-50 transition">
                            <input type="radio" name="ceremony_type" value="FLAG_LOWERING" class="text-indigo-600">
                            <span class="font-medium text-gray-800">Flag Lowering</span>
                        </label>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Employee Barcode</label>
                    <input id="employee_code" type="text"
                           class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                           placeholder="Scan barcode here (or type employee code and press Enter)"
                           autocomplete="off">
                    <p class="text-xs text-gray-500 mt-2">
                        After scanning, the employee info will appear automatically.
                    </p>
                </div>

                <div class="flex items-center gap-3 mt-6">
                    <button id="btnManualConfirm" type="button"
                            class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700 transition">
                        Confirm & Save Attendance
                    </button>

                    <button id="btnClear" type="button"
                            class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-gray-300 bg-white hover:bg-gray-50 transition font-medium">
                        Clear
                    </button>
                </div>
            </div>

            {{-- Right: What will be saved --}}
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
                <div class="text-sm font-semibold text-gray-700 mb-3">What will be saved</div>
                <ul class="text-sm text-gray-600 space-y-2 list-disc list-inside">
                    <li>Date (Y-m-d)</li>
                    <li>Time (H:i:s)</li>
                    <li>Ceremony type (Flag Raising / Flag Lowering)</li>
                    <li>Status = PRESENT</li>
                    <li>No duplicate: 1 per employee per ceremony per day</li>
                    <li>Timestamp saved in scanned_at</li>
                </ul>

                <div class="mt-5 text-xs text-gray-500">
                    Note: Camera scanning is removed. Use barcode scanner (keyboard).
                </div>
            </div>
        </div>
    </div>

    {{-- Modal --}}
    <div id="empModal" class="fixed inset-0 hidden bg-black/50 z-50">
        <div class="min-h-full flex items-center justify-center p-4">
            <div class="w-full max-w-lg bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="p-6 border-b border-gray-200 flex items-start justify-between gap-4">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Confirm Attendance</h3>
                        <p class="text-sm text-gray-500 mt-1">
                            This will auto-save in <span class="font-semibold">2 seconds</span>.
                        </p>
                    </div>

                    <button id="empModalClose" type="button" class="p-2 hover:bg-gray-100 rounded-lg transition">
                        <svg class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <div class="p-6">
                    <div class="flex items-start gap-4">
                        <div class="h-20 w-20 rounded-2xl border border-gray-200 shadow-sm overflow-hidden bg-gray-50 flex items-center justify-center">
                            <img id="empPhoto" class="hidden h-20 w-20 object-cover" alt="Employee Photo">
                            <div id="empNoPhoto" class="text-xs text-gray-500 text-center px-2">No Photo</div>
                        </div>

                        <div class="flex-1">
                            <div class="text-xs font-semibold text-gray-500">Full Name</div>
                            <div id="empName" class="text-lg font-bold text-gray-900">—</div>

                            <div class="mt-3 text-xs font-semibold text-gray-500">Office</div>
                            <div id="empOffice" class="font-semibold text-gray-800">—</div>

                            <div class="mt-3 text-xs font-semibold text-gray-500">Employee Code</div>
                            <div id="empCode" class="font-mono text-sm bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 inline-block">
                                —
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 bg-slate-50 border border-slate-200 rounded-xl p-4">
                        <div class="flex items-center justify-between">
                            <div class="text-sm font-semibold text-slate-700">
                                Auto-saving in <span id="countdown" class="font-bold">2</span>…
                            </div>
                            <div class="text-xs text-slate-500">
                                Ceremony: <span id="modalCeremony" class="font-semibold">—</span>
                            </div>
                        </div>
                        <p class="text-xs text-slate-500 mt-2">
                            If you need to stop, click Cancel or close the modal.
                        </p>
                    </div>

                    <div class="mt-6 flex items-center justify-end gap-3">
                        <button id="btnCancelAuto" type="button"
                                class="px-4 py-2 rounded-xl border border-gray-300 bg-white hover:bg-gray-50 transition font-medium">
                            Cancel
                        </button>

                        <button id="btnConfirmNow" type="button"
                                class="px-5 py-2 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700 transition">
                            Save Now
                        </button>
                    </div>

                    {{-- Hidden form for saving --}}
                    <form id="saveForm" class="hidden" method="POST" action="{{ route('attendance.log') }}">
                        @csrf
                        <input type="hidden" name="employee_code" id="employee_code_hidden">
                        <input type="hidden" name="ceremony_type" id="ceremony_type_hidden">
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || "{{ csrf_token() }}";

            const input = document.getElementById('employee_code');
            const btnManualConfirm = document.getElementById('btnManualConfirm');
            const btnClear = document.getElementById('btnClear');

            const toast = document.getElementById('toast');

            const modal = document.getElementById('empModal');
            const modalClose = document.getElementById('empModalClose');
            const btnCancelAuto = document.getElementById('btnCancelAuto');
            const btnConfirmNow = document.getElementById('btnConfirmNow');

            const empName = document.getElementById('empName');
            const empOffice = document.getElementById('empOffice');
            const empCode = document.getElementById('empCode');
            const empPhoto = document.getElementById('empPhoto');
            const empNoPhoto = document.getElementById('empNoPhoto');

            const countdownEl = document.getElementById('countdown');
            const modalCeremony = document.getElementById('modalCeremony');

            const hiddenEmpCode = document.getElementById('employee_code_hidden');
            const hiddenCeremony = document.getElementById('ceremony_type_hidden');

            const saveForm = document.getElementById('saveForm');

            let countdownTimer = null;
            let pendingEmployee = null;

            function getCeremony() {
                return document.querySelector('input[name="ceremony_type"]:checked')?.value || 'FLAG_RAISING';
            }

            function ceremonyLabel(val) {
                return val === 'FLAG_LOWERING' ? 'Flag Lowering' : 'Flag Raising';
            }

            function showToast(type, message) {
                toast.classList.remove('hidden');
                toast.classList.remove('border-green-200','bg-green-50','text-green-800','border-red-200','bg-red-50','text-red-800','border-amber-200','bg-amber-50','text-amber-800');

                if (type === 'success') toast.classList.add('border-green-200','bg-green-50','text-green-800');
                else if (type === 'warning') toast.classList.add('border-amber-200','bg-amber-50','text-amber-800');
                else toast.classList.add('border-red-200','bg-red-50','text-red-800');

                toast.textContent = message;
                setTimeout(() => toast.classList.add('hidden'), 3500);
            }

            async function lookupEmployee(code) {
                const url = `{{ route('attendance.lookup') }}?employee_code=${encodeURIComponent(code)}`;
                const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                const data = await res.json().catch(() => ({}));

                if (!res.ok || !data.ok) throw new Error(data.message || 'Employee not found.');
                return data;
            }

            async function saveAttendance(employee_code, ceremony_type) {
                const res = await fetch(`{{ route('attendance.log') }}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ employee_code, ceremony_type })
                });

                const data = await res.json().catch(() => ({}));
                if (!res.ok || !data.ok) throw new Error(data.message || 'Failed to save attendance.');
                return data;
            }

            function openModal(emp) {
                pendingEmployee = emp;

                empName.textContent = emp.full_name || 'Employee';
                empOffice.textContent = emp.office_name || '';
                empCode.textContent = emp.employee_code || '';

                if (emp.photo) {
                    empPhoto.src = emp.photo;
                    empPhoto.classList.remove('hidden');
                    empNoPhoto.classList.add('hidden');
                } else {
                    empPhoto.classList.add('hidden');
                    empNoPhoto.classList.remove('hidden');
                }

                const cer = getCeremony();
                modalCeremony.textContent = ceremonyLabel(cer);

                hiddenEmpCode.value = emp.employee_code || '';
                hiddenCeremony.value = cer;

                modal.classList.remove('hidden');
                startCountdown(2);
            }

            function closeModal() {
                modal.classList.add('hidden');
                stopCountdown();
                pendingEmployee = null;
            }

            function stopCountdown() {
                if (countdownTimer) clearInterval(countdownTimer);
                countdownTimer = null;
            }

            function startCountdown(seconds = 2) {
                stopCountdown();
                let n = seconds;
                countdownEl.textContent = String(n);

                countdownTimer = setInterval(async () => {
                    n--;
                    countdownEl.textContent = String(n);

                    if (n <= 0) {
                        stopCountdown();
                        await confirmSave();
                    }
                }, 1000);
            }

            async function confirmSave() {
                if (!pendingEmployee?.employee_code) {
                    closeModal();
                    return;
                }

                const empCodeVal = pendingEmployee.employee_code;
                const cer = getCeremony();

                try {
                    const result = await saveAttendance(empCodeVal, cer);

                    if (result.duplicate) {
                        showToast('warning', 'Already logged for this ceremony today.');
                    } else {
                        showToast('success', 'Attendance saved.');
                    }

                    // reset
                    input.value = '';
                    input.focus();
                    closeModal();

                } catch (err) {
                    showToast('error', err.message || 'Save failed.');
                    closeModal();
                }
            }

            // barcode scan usually ends with Enter
            input?.addEventListener('keydown', async (e) => {
                if (e.key !== 'Enter') return;
                e.preventDefault();

                const code = (input.value || '').trim();
                if (!code) return;

                try {
                    const emp = await lookupEmployee(code);
                    openModal(emp);
                } catch (err) {
                    showToast('error', err.message || 'Employee not found.');
                }
            });

            // manual confirm button (if user typed the code)
            btnManualConfirm?.addEventListener('click', async () => {
                const code = (input.value || '').trim();
                if (!code) {
                    showToast('error', 'Please scan or enter employee barcode/code first.');
                    return;
                }

                try {
                    const emp = await lookupEmployee(code);
                    openModal(emp);
                } catch (err) {
                    showToast('error', err.message || 'Employee not found.');
                }
            });

            btnClear?.addEventListener('click', () => {
                input.value = '';
                input.focus();
            });

            modalClose?.addEventListener('click', closeModal);
            btnCancelAuto?.addEventListener('click', closeModal);

            btnConfirmNow?.addEventListener('click', async () => {
                stopCountdown();
                await confirmSave();
            });

            modal?.addEventListener('click', (e) => {
                if (e.target === modal) closeModal();
            });

            // focus input on load
            input?.focus();
        });
    </script>
</x-app-layout>
