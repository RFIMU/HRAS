@extends('layouts.clients')

@section('content')
    <div class="max-w-7xl mx-auto py-10 px-4">
        {{-- Header & Search --}}
        <div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">{{ $officeName ?? 'Office' }} Personnel</h2>
                <p class="text-gray-600 mt-2">Viewing all employees registered under this office.</p>
            </div>
        </div>

        {{-- Filters Card --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 mb-8">
            <div class="flex flex-col md:flex-row gap-4 md:items-center md:justify-between">
                <div class="flex flex-col sm:flex-row gap-4 w-full md:w-auto">
                    {{-- Live Search --}}
                    <div class="relative flex-1 w-200">
                        <svg class="absolute left-4 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        <input id="nameSearch" type="text"
                            class="pl-12 pr-4 py-3 w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm transition"
                            placeholder="Search by name...">
                    </div>
                </div>

                <div class="text-sm text-gray-600">
                    Showing <span class="font-bold text-indigo-600" id="totalCount">{{ $employees->count() }}</span>
                    personnel
                </div>
            </div>
        </div>

        {{-- Cards Grid --}}
        <div id="cardsGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse($employees as $emp)
                @php
                    $photoUrl = $emp->image_path ? asset('storage/' . $emp->image_path) : '';
                    $barcodeUrl = $emp->qr_code_path ? asset('storage/' . $emp->qr_code_path) : '';
                    $status = $emp->employment_status ?? 'JO';
                @endphp

                <div class="employee-card bg-white rounded-2xl border border-gray-200 shadow-sm hover:shadow-md transition p-6"
                    data-name="{{ strtolower($emp->full_name) }}">

                    {{-- Header --}}
                    <div class="flex items-start gap-4 mb-5">
                        <div
                            class="h-16 w-16 rounded-full border-2 border-white shadow-md overflow-hidden bg-gray-100 flex-shrink-0">
                            @if ($photoUrl)
                                <img src="{{ $photoUrl }}" class="h-16 w-16 object-cover" alt="{{ $emp->full_name }}">
                            @else
                                <div class="h-16 w-16 flex items-center justify-center text-gray-400">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                            @endif
                        </div>

                        <div class="flex-1 min-w-0">
                            <h3 class="font-bold text-gray-900 text-lg truncate">{{ $emp->full_name }}</h3>
                            <div class="text-indigo-600 font-medium text-sm">{{ $emp->office_name }}</div>
                            <div
                                class="mt-1 inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                {{ $status }}
                            </div>
                            <div class="text-sm text-gray-500 mt-1">{{ $emp->created_at->format('M d, Y') }}</div>
                        </div>
                    </div>

                    {{-- Employee Code --}}
                    <div class="mb-5">
                        <div class="flex items-center gap-2 mb-3">
                            <div class="text-xs font-medium text-gray-500">Employee Code</div>
                            <div class="h-px flex-1 bg-gray-200"></div>
                        </div>
                        <div
                            class="font-mono text-sm text-gray-800 bg-gray-50 rounded-xl p-4 border border-gray-200 text-center emp-code">
                            {{ $emp->employee_code }}
                        </div>
                    </div>

                    @if ($barcodeUrl)
                        <div class="mb-5 flex justify-center">
                            <div class="bg-white border border-gray-300 rounded-xl p-3 shadow-inner">
                                <img src="{{ $barcodeUrl }}" class="h-24 w-64 object-contain" alt="Barcode">
                            </div>
                        </div>
                    @endif


                    {{-- Actions --}}
                    <div class="flex flex-col gap-2">
                        <button type="button"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50 transition flex items-center justify-center gap-2 js-view"
                            data-full-name="{{ $emp->full_name }}" data-office-name="{{ $emp->office_name }}"
                            data-employment-status="{{ $status }}" data-employee-code="{{ $emp->employee_code }}"
                            data-photo="{{ $photoUrl }}" data-qr="{{ $barcodeUrl }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                </path>
                            </svg>
                            View Details
                        </button>

                        @if ($barcodeUrl)
                            <div class="flex gap-2">
                                <a class="flex-1 px-4 py-2.5 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50 transition flex items-center justify-center gap-2"
                                    href="{{ $barcodeUrl }}" download>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 01.586-.707l5.414-5.414A1 1 0 0110.414 0H17a2 2 0 012 2v18a2 2 0 01-2 2z">
                                        </path>
                                    </svg>
                                    Download
                                </a>
                                <button type="button"
                                    class="flex-1 px-4 py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700 transition flex items-center justify-center gap-2 js-print"
                                    data-full-name="{{ $emp->full_name }}" data-office-name="{{ $emp->office_name }}"
                                    data-employment-status="{{ $status }}"
                                    data-employee-code="{{ $emp->employee_code }}" data-qr="{{ $barcodeUrl }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                                        </path>
                                    </svg>
                                    Print
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-2xl border border-gray-200 p-16 text-center">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">No employees found</h3>
                    <p class="text-gray-600">There are currently no personnel registered for this office.</p>
                </div>
            @endforelse
        </div>

        {{-- No Results Search Placeholder --}}
        <div id="noResults"
            class="hidden col-span-full bg-white rounded-2xl border border-gray-200 p-16 text-center mt-6">
            <h3 class="text-xl font-semibold text-gray-900 mb-2">No matching employees</h3>
            <p class="text-gray-600">Try adjusting your search to find what you're looking for.</p>
        </div>
    </div>

    {{-- Profile View Modal --}}
    <div id="viewModal" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-60 transition-opacity"></div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div
                class="relative transform overflow-hidden rounded-3xl bg-white shadow-2xl transition-all w-full max-w-md p-8 text-center">
                <button type="button" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 js-close-modal">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>

                <div
                    class="mx-auto h-24 w-24 rounded-full border-4 border-indigo-50 shadow-sm overflow-hidden bg-gray-100 mb-4">
                    <img id="modalPhoto" src="" class="h-full w-full object-cover hidden">
                    <div id="modalPlaceholder" class="h-full w-full flex items-center justify-center text-gray-300">
                        <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                </div>

                <h3 id="modalName" class="text-2xl font-bold text-gray-900"></h3>
                <p id="modalOffice" class="text-indigo-600 font-semibold"></p>
                <span id="modalStatus"
                    class="inline-block mt-2 px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200"></span>

                <div class="mt-8 pt-6 border-t border-gray-100">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Identification Code</p>
                    <div id="modalCode"
                        class="font-mono text-2xl text-gray-800 bg-gray-50 rounded-2xl py-4 border border-dashed border-gray-300">
                    </div>
                </div>

                <div id="modalQrContainer" class="mt-6 hidden">
                    <img id="modalQr" src="" class="h-32 mx-auto object-contain" alt="Barcode">
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Live Search Logic
            const searchInput = document.getElementById('nameSearch');
            const cards = document.querySelectorAll('.employee-card');
            const noResults = document.getElementById('noResults');

            searchInput.addEventListener('input', function() {
                const query = this.value.toLowerCase().trim();
                let foundCount = 0;

                cards.forEach(card => {
                    const name = card.getAttribute('data-name');
                    if (name.includes(query)) {
                        card.style.display = 'block';
                        foundCount++;
                    } else {
                        card.style.display = 'none';
                    }
                });

                noResults.classList.toggle('hidden', foundCount > 0);
            });

            // 2. Modal Logic
            const modal = document.getElementById('viewModal');

            document.querySelectorAll('.js-view').forEach(btn => {
                btn.onclick = () => {
                    const d = btn.dataset;
                    document.getElementById('modalName').textContent = d.fullName;
                    document.getElementById('modalOffice').textContent = d.officeName;
                    document.getElementById('modalStatus').textContent = d.employmentStatus;
                    document.getElementById('modalCode').textContent = d.employeeCode;

                    const photoImg = document.getElementById('modalPhoto');
                    const placeholder = document.getElementById('modalPlaceholder');
                    if (d.photo) {
                        photoImg.src = d.photo;
                        photoImg.classList.remove('hidden');
                        placeholder.classList.add('hidden');
                    } else {
                        photoImg.classList.add('hidden');
                        placeholder.classList.remove('hidden');
                    }

                    const qrImg = document.getElementById('modalQr');
                    const qrCont = document.getElementById('modalQrContainer');
                    if (d.qr) {
                        qrImg.src = d.qr;
                        qrCont.classList.remove('hidden');
                    } else {
                        qrCont.classList.add('hidden');
                    }

                    modal.classList.remove('hidden');
                };
            });

            document.querySelectorAll('.js-close-modal').forEach(btn => {
                btn.onclick = () => modal.classList.add('hidden');
            });
        });
    </script>
@endsection
