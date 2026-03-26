<x-app-layout>
    <div class="max-w-7xl mx-auto py-10 px-4">

        {{-- Header --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">Time In / Out Scan</h2>
                <p class="text-gray-600 mt-2">
                    Select action, then scan employee <span class="font-semibold">BARCODE</span>.
                </p>
            </div>

            <a href="{{ route('dashboard') }}"
               class="px-4 py-2 rounded-xl border bg-white hover:bg-gray-50">
                ← Back to Dashboard
            </a>
        </div>

        {{-- Toast --}}
        <div id="toast" class="hidden mb-6 rounded-xl border p-4 text-sm"></div>

        <div class="bg-white rounded-2xl border shadow-sm p-6">

            {{-- ACTION TABS --}}
            <div class="flex flex-wrap gap-2 mb-6" id="actionTabs">
                <button data-action="TIME_IN" class="tab-btn px-4 py-2 rounded-xl bg-indigo-600 text-white font-semibold">Time In</button>
                <button data-action="BREAK_OUT" class="tab-btn px-4 py-2 rounded-xl border">Break Out</button>
                <button data-action="BREAK_IN" class="tab-btn px-4 py-2 rounded-xl border">Break In</button>
                <button data-action="TIME_OUT" class="tab-btn px-4 py-2 rounded-xl border">Time Out</button>
            </div>

            {{-- Barcode --}}
            <div class="mb-4">
                <label class="block text-sm font-semibold mb-2">Employee Barcode</label>
                <input id="employee_code"
                       class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                       placeholder="Scan barcode and press Enter"
                       autocomplete="off">
            </div>

            {{-- Employee Info --}}
            <div id="empCard" class="hidden mt-6 p-4 border rounded-xl bg-gray-50">
                <div class="flex items-center gap-4">
                    <img id="empPhoto" class="h-16 w-16 rounded-xl object-cover hidden">
                    <div>
                        <div id="empName" class="font-bold text-lg"></div>
                        <div id="empOffice" class="text-gray-600 text-sm"></div>
                        <div id="empMessage" class="text-sm mt-2 font-semibold"></div>
                    </div>
                </div>
            </div>

        </div>
    </div>

<script>
document.addEventListener('DOMContentLoaded', () => {

    const csrf = "{{ csrf_token() }}";
    const input = document.getElementById('employee_code');
    const toast = document.getElementById('toast');
    const empCard = document.getElementById('empCard');
    const empName = document.getElementById('empName');
    const empOffice = document.getElementById('empOffice');
    const empPhoto = document.getElementById('empPhoto');
    const empMessage = document.getElementById('empMessage');

    let selectedAction = 'TIME_IN';

    // TAB selection
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.tab-btn').forEach(b=>{
                b.classList.remove('bg-indigo-600','text-white');
                b.classList.add('border');
            });

            btn.classList.add('bg-indigo-600','text-white');
            btn.classList.remove('border');

            selectedAction = btn.dataset.action;
            input.focus();
        });
    });

    function showToast(type, msg) {
        toast.classList.remove('hidden','bg-green-50','bg-red-50','bg-amber-50');
        if(type==='success') toast.classList.add('bg-green-50');
        else if(type==='warning') toast.classList.add('bg-amber-50');
        else toast.classList.add('bg-red-50');
        toast.textContent = msg;
        setTimeout(()=>toast.classList.add('hidden'),3000);
    }

    async function lookup(code) {
        const res = await fetch(`/attendance/lookup?employee_code=${code}`);
        return res.json();
    }

    async function saveTime(code) {
        const res = await fetch(`/time/log`, {
            method:'POST',
            headers:{
                'Content-Type':'application/json',
                'X-CSRF-TOKEN': csrf
            },
            body: JSON.stringify({
                employee_code: code,
                action: selectedAction
            })
        });
        return res.json();
    }

    input.addEventListener('keydown', async e=>{
        if(e.key !== 'Enter') return;
        e.preventDefault();

        const code = input.value.trim();
        if(!code) return;

        try {
            const emp = await lookup(code);
            if(!emp.ok) throw new Error(emp.message);

            empCard.classList.remove('hidden');
            empName.textContent = emp.full_name;
            empOffice.textContent = emp.office_name;

            if(emp.photo){
                empPhoto.src = emp.photo;
                empPhoto.classList.remove('hidden');
            } else {
                empPhoto.classList.add('hidden');
            }

            const result = await saveTime(code);

            if(result.duplicate){
                showToast('warning', result.message);
            } else {
                showToast('success', result.message);
            }

            let flags = result.flags || {};
            let notes = [];
            if(flags.late) notes.push('Late');
            if(flags.late_break_in) notes.push('Late Break-In');
            if(flags.undertime) notes.push('Undertime');

            empMessage.textContent = notes.join(' | ') || 'Saved';

            input.value = '';
            input.focus();

        } catch(err){
            showToast('error', err.message);
        }
    });

    input.focus();
});
</script>
</x-app-layout>