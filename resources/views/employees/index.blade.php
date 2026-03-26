{{-- resources/views/employees/index.blade.php --}}
<x-app-layout>
    <div class="max-w-7xl mx-auto py-10 px-4">
        {{-- Header --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">Employee Management</h2>
                <p class="text-gray-600 mt-2">Manage employees and BARCODEs for attendance scanning.</p>
            </div>

            {{-- ✅ ADD EMPLOYEE (Modal Trigger) --}}
            <button type="button" id="openAddModalBtn"
               class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-indigo-600 text-white font-medium hover:bg-indigo-700 shadow-md transition">
                + Add Employee
            </button>
        </div>

        {{-- Success Alert (still works if non-AJAX redirect happens) --}}
        @if (session('success'))
            <div class="mb-6 rounded-xl bg-green-50 border border-green-200 p-4 text-green-800 flex items-center">
                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        {{-- Filters --}}
        <div class="bg-white rounded-2xl border shadow-sm p-6 mb-8">
            <div class="flex flex-col md:flex-row gap-4 md:items-center md:justify-between">
                <div class="flex flex-col sm:flex-row gap-4 w-full md:w-auto">
                    <div class="relative flex-1 sm:w-80">
                        <svg class="absolute left-4 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        <input id="searchInput" type="text"
                               class="pl-12 pr-4 w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                               placeholder="Search by name or office...">
                    </div>

                    <select id="officeFilter"
                            class="rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 bg-white">
                        <option value="">All Offices</option>
                        @php
                            $offices = $employees->pluck('office_name')->unique()->sort();
                        @endphp
                        @foreach($offices as $office)
                            <option value="{{ $office }}">{{ $office }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="text-sm text-gray-600">
                    Showing <span class="font-semibold text-gray-900" id="totalCount">{{ $employees->count() }}</span> employees
                </div>
            </div>
        </div>

        {{-- Employee Cards Grid --}}
        <div id="cardsGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse($employees as $emp)
                @php
                    $photoUrl = $emp->image_path ? asset('storage/'.$emp->image_path) : '';
                    $barcodeUrl = $emp->qr_code_path ? asset('storage/'.$emp->qr_code_path) : '';
                    $status = $emp->employment_status ?? 'JO';
                @endphp

                <div class="employee-card group relative bg-white rounded-2xl border border-gray-200 shadow-sm hover:shadow-lg transition p-6"
                     data-id="{{ $emp->id }}"
                     data-name="{{ strtolower($emp->full_name) }}"
                     data-office="{{ strtolower($emp->office_name) }}">

                    {{-- Hover actions --}}
                    <div class="absolute top-3 right-3 opacity-0 group-hover:opacity-100 transition flex items-center gap-2">
                        <button type="button"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-amber-500 text-white text-xs font-semibold shadow hover:bg-amber-600 js-edit"
                                data-id="{{ $emp->id }}"
                                data-full-name="{{ $emp->full_name }}"
                                data-office-name="{{ $emp->office_name }}"
                                data-employment-status="{{ $status }}"
                                data-photo="{{ $photoUrl }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5h2m-1 0v14m7-10l-3-3m3 3l-3 3M6 9l3-3m-3 3l3 3"></path>
                            </svg>
                            Edit
                        </button>

                        <form action="{{ route('employees.destroy', $emp->id) }}" method="POST"
                              onsubmit="return confirm('Delete this employee? This cannot be undone.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-red-600 text-white text-xs font-semibold shadow hover:bg-red-700">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7h6m2 0H7m3-3h4a1 1 0 011 1v2H9V5a1 1 0 011-1z"></path>
                                </svg>
                                Delete
                            </button>
                        </form>
                    </div>

                    {{-- Header --}}
                    <div class="flex items-start gap-4 mb-5">
                        <div class="h-16 w-16 rounded-full border-2 border-white shadow-md overflow-hidden bg-gray-100">
                            @if($photoUrl)
                                <img src="{{ $photoUrl }}" class="h-16 w-16 object-cover emp-photo" alt="{{ $emp->full_name }}">
                            @else
                                <div class="h-16 w-16 flex items-center justify-center emp-photo-empty">
                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                            @endif
                        </div>

                        <div class="flex-1 min-w-0">
                            <h3 class="font-bold text-gray-900 text-lg truncate emp-name">{{ $emp->full_name }}</h3>
                            <div class="text-indigo-600 font-medium emp-office">{{ $emp->office_name }}</div>

                            {{-- ✅ Employment Status Badge --}}
                            <div class="mt-1 inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200 emp-status-badge">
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
                        <div class="font-mono text-sm text-gray-800 bg-gray-50 rounded-xl p-4 border border-gray-200 text-center emp-code">
                            {{ $emp->employee_code }}
                        </div>
                    </div>

                    {{-- Barcode Preview --}}
                    @if($barcodeUrl)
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
                                data-full-name="{{ $emp->full_name }}"
                                data-office-name="{{ $emp->office_name }}"
                                data-employment-status="{{ $status }}"
                                data-employee-code="{{ $emp->employee_code }}"
                                data-added="{{ $emp->created_at->format('M d, Y') }}"
                                data-photo="{{ $photoUrl }}"
                                data-qr="{{ $barcodeUrl }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            View Details
                        </button>

                        @if($barcodeUrl)
                            <div class="flex gap-2">
                                <a class="flex-1 px-4 py-2.5 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50 transition flex items-center justify-center gap-2"
                                   href="{{ $barcodeUrl }}" download>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 01.586-.707l5.414-5.414A1 1 0 0110.414 0H17a2 2 0 012 2v18a2 2 0 01-2 2z"></path>
                                    </svg>
                                    Download
                                </a>

                                <button type="button"
                                        class="flex-1 px-4 py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700 transition flex items-center justify-center gap-2 js-print"
                                        data-full-name="{{ $emp->full_name }}"
                                        data-office-name="{{ $emp->office_name }}"
                                        data-employment-status="{{ $status }}"
                                        data-employee-code="{{ $emp->employee_code }}"
                                        data-qr="{{ $barcodeUrl }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                                    </svg>
                                    Print
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-2xl border border-gray-200 p-16 text-center">
                    <div class="max-w-md mx-auto">
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">No employees yet</h3>
                        <p class="text-gray-600 mb-6">Get started by adding your first employee to the system.</p>
                        <button type="button" id="openAddModalBtn2"
                           class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-indigo-600 text-white font-medium hover:bg-indigo-700">
                            Add Your First Employee
                        </button>
                    </div>
                </div>
            @endforelse
        </div>

        {{-- No Results --}}
        <div id="noResults" class="hidden col-span-full bg-white rounded-2xl border border-gray-200 p-16 text-center">
            <div class="max-w-md mx-auto">
                <h3 class="text-xl font-semibold text-gray-900 mb-2">No matching employees</h3>
                <p class="text-gray-600">Try adjusting your search or filter to find what you're looking for.</p>
            </div>
        </div>
    </div>

    {{-- ✅ VIEW DETAILS MODAL --}}
    <div id="employeeModal" class="fixed inset-0 hidden bg-black/50 z-50">
        <div class="min-h-full flex items-center justify-center p-4">
            <div class="w-full max-w-md bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="p-6 border-b border-gray-200">
                    <div class="flex items-start gap-4">
                        <div class="h-16 w-16 rounded-full border-2 border-white shadow-md overflow-hidden bg-gray-100">
                            <img id="mPhoto" class="h-16 w-16 object-cover hidden" alt="Photo">
                            <div id="mNoPhoto" class="h-16 w-16 flex items-center justify-center">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-bold text-gray-900 text-xl" id="mName"></h3>
                            <div class="text-indigo-600 font-medium" id="mOffice"></div>
                            <div class="mt-1 inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200" id="mStatus"></div>
                            <div class="text-sm text-gray-500 mt-1">Added: <span id="mAdded"></span></div>
                        </div>
                        <button class="p-2 hover:bg-gray-100 rounded-lg transition" id="modalCloseBtn" type="button">
                            <svg class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="p-6">
                    <div class="mb-6">
                        <div class="text-sm font-medium text-gray-500 mb-2">Employee Code</div>
                        <div class="font-mono text-gray-800 bg-gray-50 rounded-xl p-4 border border-gray-200" id="mCode"></div>
                    </div>

                    <div class="text-center">
                        <div class="text-sm font-medium text-gray-500 mb-4">Barcode for Attendance</div>
                        <div class="bg-white border border-gray-300 rounded-xl p-4 shadow-inner inline-block">
                            <img id="mQR" class="h-24 w-72 object-contain hidden" alt="Barcode">
                            <div id="mNoQR" class="h-24 w-72 flex items-center justify-center">
                                <span class="text-sm text-gray-500">Barcode Not Available</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex gap-3">
                        <a id="mDownload" href="#" download
                           class="flex-1 px-4 py-3 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition flex items-center justify-center gap-2 hidden">
                            Download
                        </a>

                        <button id="mPrint" type="button"
                                class="flex-1 px-4 py-3 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 transition flex items-center justify-center gap-2 hidden">
                            Print
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ✅ ADD EMPLOYEE MODAL --}}
    <div id="addModal" class="fixed inset-0 hidden bg-black/50 z-50">
        <div class="min-h-full flex items-center justify-center p-4">
            <div class="w-full max-w-lg bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="p-6 border-b border-gray-200 flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Add Employee</h3>
                        <p class="text-sm text-gray-500 mt-1">Create employee & generate barcode (no redirect).</p>
                    </div>
                    <button class="p-2 hover:bg-gray-100 rounded-lg transition" id="addCloseBtn" type="button">
                        <svg class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form id="addForm" class="p-6 space-y-5" enctype="multipart/form-data">
                    @csrf
                    <div id="addErrorBox" class="hidden rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700"></div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                            <input type="text" id="addFullName" name="full_name"
                                   class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                   placeholder="e.g., Juan Dela Cruz" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Office / Unit</label>
                            <input type="text" id="addOfficeName" name="office_name"
                                   class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                   placeholder="e.g., ORD / RFIMU" required>
                        </div>

                        {{-- ✅ NEW: Employment Status --}}
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Employment Status</label>
                            <select id="addEmploymentStatus" name="employment_status"
                                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 bg-white"
                                    required>
                                <option value="" disabled selected>Select status</option>
                                <option value="PERMANENT">Permanent</option>
                                <option value="JO">Job Order (JO)</option>
                                <option value="COS">Contract of Service (COS)</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-start">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Employee Photo (optional)</label>
                            <input id="addImage" type="file" name="image" accept="image/*"
                                   class="block w-full text-sm text-gray-700
                                          file:mr-4 file:py-2 file:px-4
                                          file:rounded-lg file:border-0
                                          file:text-sm file:font-semibold
                                          file:bg-indigo-50 file:text-indigo-700
                                          hover:file:bg-indigo-100
                                          border rounded-lg p-2">
                            <p class="text-xs text-gray-500 mt-2">JPG/PNG, max 2MB.</p>
                        </div>

                        <div class="border rounded-xl p-4 bg-gray-50">
                            <div class="text-sm font-semibold text-gray-700 mb-2">Photo Preview</div>
                            <img id="addPreview"
                                 src="https://via.placeholder.com/160x160?text=No+Photo"
                                 class="h-40 w-40 object-cover rounded-xl border bg-white"
                                 alt="Preview">
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <button type="button" id="addCancelBtn"
                                class="px-4 py-2 rounded-lg border text-sm hover:bg-gray-50">
                            Cancel
                        </button>

                        <button type="submit" id="addSaveBtn"
                                class="px-5 py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">
                            Save & Generate Barcode
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ✅ EDIT MODAL --}}
    <div id="editModal" class="fixed inset-0 hidden bg-black/50 z-50">
        <div class="min-h-full flex items-center justify-center p-4">
            <div class="w-full max-w-lg bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="p-6 border-b border-gray-200 flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Edit Employee</h3>
                        <p class="text-sm text-gray-500 mt-1">Update employee info (no redirect).</p>
                    </div>
                    <button class="p-2 hover:bg-gray-100 rounded-lg transition" id="editCloseBtn" type="button">
                        <svg class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form id="editForm" class="p-6 space-y-5" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="editId">

                    <div id="editErrorBox" class="hidden rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700"></div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                            <input type="text" id="editFullName" name="full_name"
                                   class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                   required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Office / Unit</label>
                            <input type="text" id="editOfficeName" name="office_name"
                                   class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                   required>
                        </div>

                        {{-- ✅ NEW: Employment Status --}}
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Employment Status</label>
                            <select id="editEmploymentStatus" name="employment_status"
                                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 bg-white"
                                    required>
                                <option value="PERMANENT">Permanent</option>
                                <option value="JO">Job Order (JO)</option>
                                <option value="COS">Contract of Service (COS)</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-start">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Photo (optional)</label>
                            <input id="editImage" type="file" name="image" accept="image/*"
                                   class="block w-full text-sm text-gray-700
                                          file:mr-4 file:py-2 file:px-4
                                          file:rounded-lg file:border-0
                                          file:text-sm file:font-semibold
                                          file:bg-indigo-50 file:text-indigo-700
                                          hover:file:bg-indigo-100
                                          border rounded-lg p-2">
                        </div>

                        <div class="border rounded-xl p-4 bg-gray-50">
                            <div class="text-sm font-semibold text-gray-700 mb-2">Preview</div>
                            <img id="editPreview"
                                 src="https://via.placeholder.com/160x160?text=No+Photo"
                                 class="h-40 w-40 object-cover rounded-xl border bg-white"
                                 alt="Preview">
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <button type="button" id="editCancelBtn"
                                class="px-4 py-2 rounded-lg border text-sm hover:bg-gray-50">
                            Cancel
                        </button>

                        <button type="submit" id="editSaveBtn"
                                class="px-5 py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ✅ FULL WORKING SCRIPT --}}
    <script>
    (() => {
      const csrf =
        document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
        || "{{ csrf_token() }}";

      // Main containers
      const modal = document.getElementById('employeeModal');
      const addModal = document.getElementById('addModal');
      const editModal = document.getElementById('editModal');

      // Filters
      const searchInput = document.getElementById('searchInput');
      const officeFilter = document.getElementById('officeFilter');
      const totalCount = document.getElementById('totalCount');
      const noResults = document.getElementById('noResults');

      // Add/Edit status fields
      const addEmploymentStatus = document.getElementById('addEmploymentStatus');
      const editEmploymentStatus = document.getElementById('editEmploymentStatus');

      function escapeHtml(str) {
        return (str || '').replace(/[&<>"']/g, m => ({
          '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'
        }[m]));
      }

      function filterCards() {
        const q = (searchInput?.value || '').toLowerCase().trim();
        const office = (officeFilter?.value || '').toLowerCase().trim();

        const cards = document.querySelectorAll('.employee-card');
        let shown = 0;

        cards.forEach(card => {
          const name = card.dataset.name || '';
          const off = card.dataset.office || '';

          const matchText = !q || name.includes(q) || off.includes(q);
          const matchOffice = !office || off === office;

          if (matchText && matchOffice) {
            card.classList.remove('hidden');
            shown++;
          } else {
            card.classList.add('hidden');
          }
        });

        if (totalCount) totalCount.textContent = shown;

        if (noResults) {
          if (shown === 0 && cards.length > 0) noResults.classList.remove('hidden');
          else noResults.classList.add('hidden');
        }
      }

      searchInput?.addEventListener('input', filterCards);
      officeFilter?.addEventListener('change', filterCards);

      // View modal elements
      const modalCloseBtn = document.getElementById('modalCloseBtn');
      const mPhoto = document.getElementById('mPhoto');
      const mNoPhoto = document.getElementById('mNoPhoto');
      const mName = document.getElementById('mName');
      const mOffice = document.getElementById('mOffice');
      const mStatus = document.getElementById('mStatus');
      const mAdded = document.getElementById('mAdded');
      const mCode = document.getElementById('mCode');
      const mQR = document.getElementById('mQR');
      const mNoQR = document.getElementById('mNoQR');
      const mDownload = document.getElementById('mDownload');
      const mPrint = document.getElementById('mPrint');

      function openModal(data) {
        mName.textContent = data.fullName || 'Employee';
        mOffice.textContent = data.officeName || '';
        mStatus.textContent = data.employmentStatus || 'JO';
        mAdded.textContent = data.added || '';
        mCode.textContent = data.employeeCode || '';

        if (data.photo) {
          mPhoto.src = data.photo;
          mPhoto.classList.remove('hidden');
          mNoPhoto.classList.add('hidden');
        } else {
          mPhoto.classList.add('hidden');
          mNoPhoto.classList.remove('hidden');
        }

        if (data.qr) {
          mQR.src = data.qr;
          mQR.classList.remove('hidden');
          mNoQR.classList.add('hidden');

          mDownload.href = data.qr;
          mDownload.classList.remove('hidden');

          mPrint.classList.remove('hidden');
          mPrint.onclick = () => printCode({
            fullName: data.fullName,
            officeName: data.officeName,
            employmentStatus: data.employmentStatus,
            employeeCode: data.employeeCode,
            img: data.qr
          });
        } else {
          mQR.classList.add('hidden');
          mNoQR.classList.remove('hidden');
          mDownload.classList.add('hidden');
          mPrint.classList.add('hidden');
        }

        modal.classList.remove('hidden');
      }

      function closeModal() { modal.classList.add('hidden'); }
      modalCloseBtn?.addEventListener('click', closeModal);
      modal?.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });

      // Print barcode
      function printCode(data) {
        if (!data.img) return;

        const w = window.open('', '_blank', 'width=900,height=700');
        const title = escapeHtml(data.fullName || 'Employee');

        w.document.open();
        w.document.write(`<!doctype html>
<html>
<head>
  <meta charset="utf-8" />
  <title>Print Barcode - ${title}</title>
  <style>
    *{box-sizing:border-box;margin:0;padding:0}
    body{font-family:Arial, sans-serif;display:flex;align-items:center;justify-content:center;min-height:100vh;padding:30px}
    .card{border:1px solid #e5e7eb;border-radius:16px;padding:24px;max-width:640px;width:100%}
    .title{font-size:20px;font-weight:700;text-align:center;margin-bottom:6px}
    .sub{font-size:12px;color:#6b7280;text-align:center;margin-bottom:18px}
    .row{display:flex;gap:18px;align-items:center}
    .imgbox{border:1px solid #d1d5db;border-radius:12px;padding:12px;display:flex;align-items:center;justify-content:center}
    .imgbox img{width:320px;height:auto}
    .label{font-size:11px;font-weight:700;color:#6b7280;text-transform:uppercase;margin-top:10px;margin-bottom:4px}
    .value{font-size:14px;font-weight:600;color:#111827}
    .code{font-family:monospace;border:1px solid #e5e7eb;background:#f9fafb;border-radius:10px;padding:10px}
    @media print { body{padding:0} .card{border:none} }
  </style>
</head>
<body>
  <div class="card">
    <div class="title">Employee Barcode</div>
    <div class="sub">Scan this barcode for attendance tracking</div>
    <div class="row">
      <div class="imgbox">
        <img src="${data.img}" alt="Barcode" />
      </div>
      <div>
        <div class="label">Full Name</div>
        <div class="value">${escapeHtml(data.fullName || 'N/A')}</div>

        <div class="label">Office / Unit</div>
        <div class="value">${escapeHtml(data.officeName || 'N/A')}</div>

        <div class="label">Employment Status</div>
        <div class="value">${escapeHtml(data.employmentStatus || 'JO')}</div>

        <div class="label">Employee Code</div>
        <div class="code">${escapeHtml(data.employeeCode || 'N/A')}</div>
      </div>
    </div>
  </div>
  <script>
    window.onload = function(){
      setTimeout(function(){
        window.print();
        setTimeout(function(){ window.close(); }, 200);
      }, 300);
    };
  <\/script>
</body>
</html>`);
        w.document.close();
      }

      // Add modal controls
      const openAddModalBtn = document.getElementById('openAddModalBtn');
      const openAddModalBtn2 = document.getElementById('openAddModalBtn2');
      const addCloseBtn = document.getElementById('addCloseBtn');
      const addCancelBtn = document.getElementById('addCancelBtn');
      const addForm = document.getElementById('addForm');
      const addErrorBox = document.getElementById('addErrorBox');
      const addSaveBtn = document.getElementById('addSaveBtn');
      const addImage = document.getElementById('addImage');
      const addPreview = document.getElementById('addPreview');

      function openAddModal() {
        addErrorBox.classList.add('hidden');
        addErrorBox.innerHTML = '';
        addForm.reset();
        if (addEmploymentStatus) addEmploymentStatus.value = '';
        addPreview.src = 'https://via.placeholder.com/160x160?text=No+Photo';
        addModal.classList.remove('hidden');
      }
      function closeAddModal() { addModal.classList.add('hidden'); }

      openAddModalBtn?.addEventListener('click', openAddModal);
      openAddModalBtn2?.addEventListener('click', openAddModal);
      addCloseBtn?.addEventListener('click', closeAddModal);
      addCancelBtn?.addEventListener('click', closeAddModal);
      addModal?.addEventListener('click', (e) => { if (e.target === addModal) closeAddModal(); });

      addImage?.addEventListener('change', (e) => {
        const file = e.target.files && e.target.files[0];
        if (!file) return;
        addPreview.src = URL.createObjectURL(file);
      });

      function ensureOfficeOption(officeName) {
        if (!officeName || !officeFilter) return;
        const exists = Array.from(officeFilter.options).some(opt => (opt.value || '').toLowerCase() === officeName.toLowerCase());
        if (!exists) {
          const opt = document.createElement('option');
          opt.value = officeName;
          opt.textContent = officeName;
          officeFilter.appendChild(opt);
        }
      }

      function renderEmployeeCard(emp) {
        const photoUrl = emp.photo_url || '';
        const barcodeUrl = emp.qr_url || '';
        const createdLabel = emp.created_label || '';
        const status = emp.employment_status || 'JO';

        return `
        <div class="employee-card group relative bg-white rounded-2xl border border-gray-200 shadow-sm hover:shadow-lg transition p-6"
             data-id="${emp.id}"
             data-name="${(emp.full_name || '').toLowerCase()}"
             data-office="${(emp.office_name || '').toLowerCase()}">

            <div class="absolute top-3 right-3 opacity-0 group-hover:opacity-100 transition flex items-center gap-2">
                <button type="button"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-amber-500 text-white text-xs font-semibold shadow hover:bg-amber-600 js-edit"
                        data-id="${emp.id}"
                        data-full-name="${escapeHtml(emp.full_name)}"
                        data-office-name="${escapeHtml(emp.office_name)}"
                        data-employment-status="${escapeHtml(status)}"
                        data-photo="${photoUrl}">
                    Edit
                </button>

                <form action="/employees/${emp.id}" method="POST"
                      onsubmit="return confirm('Delete this employee? This cannot be undone.');">
                    <input type="hidden" name="_token" value="${csrf}">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-red-600 text-white text-xs font-semibold shadow hover:bg-red-700">
                        Delete
                    </button>
                </form>
            </div>

            <div class="flex items-start gap-4 mb-5">
                <div class="h-16 w-16 rounded-full border-2 border-white shadow-md overflow-hidden bg-gray-100">
                    ${photoUrl
                        ? `<img src="${photoUrl}" class="h-16 w-16 object-cover emp-photo" alt="${escapeHtml(emp.full_name)}">`
                        : `<div class="h-16 w-16 flex items-center justify-center emp-photo-empty">
                                <span style="color:#9ca3af;font-size:12px;">No Photo</span>
                           </div>`
                    }
                </div>

                <div class="flex-1 min-w-0">
                    <h3 class="font-bold text-gray-900 text-lg truncate emp-name">${escapeHtml(emp.full_name)}</h3>
                    <div class="text-indigo-600 font-medium emp-office">${escapeHtml(emp.office_name)}</div>
                    <div class="mt-1 inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200 emp-status-badge">
                      ${escapeHtml(status)}
                    </div>
                    <div class="text-sm text-gray-500 mt-1">${escapeHtml(createdLabel)}</div>
                </div>
            </div>

            <div class="mb-5">
                <div class="flex items-center gap-2 mb-3">
                    <div class="text-xs font-medium text-gray-500">Employee Code</div>
                    <div class="h-px flex-1 bg-gray-200"></div>
                </div>
                <div class="font-mono text-sm text-gray-800 bg-gray-50 rounded-xl p-4 border border-gray-200 text-center emp-code">
                    ${escapeHtml(emp.employee_code || '')}
                </div>
            </div>

            ${barcodeUrl ? `
            <div class="mb-5 flex justify-center">
                <div class="bg-white border border-gray-300 rounded-xl p-3 shadow-inner">
                    <img src="${barcodeUrl}" class="h-24 w-64 object-contain" alt="Barcode">
                </div>
            </div>` : ``}

            <div class="flex flex-col gap-2">
                <button type="button"
                        class="w-full px-4 py-2.5 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50 transition flex items-center justify-center gap-2 js-view"
                        data-full-name="${escapeHtml(emp.full_name)}"
                        data-office-name="${escapeHtml(emp.office_name)}"
                        data-employment-status="${escapeHtml(status)}"
                        data-employee-code="${escapeHtml(emp.employee_code || '')}"
                        data-added="${escapeHtml(createdLabel)}"
                        data-photo="${photoUrl}"
                        data-qr="${barcodeUrl}">
                    View Details
                </button>

                ${barcodeUrl ? `
                <div class="flex gap-2">
                    <a class="flex-1 px-4 py-2.5 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50 transition flex items-center justify-center gap-2"
                       href="${barcodeUrl}" download>
                        Download
                    </a>

                    <button type="button"
                            class="flex-1 px-4 py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700 transition flex items-center justify-center gap-2 js-print"
                            data-full-name="${escapeHtml(emp.full_name)}"
                            data-office-name="${escapeHtml(emp.office_name)}"
                            data-employment-status="${escapeHtml(status)}"
                            data-employee-code="${escapeHtml(emp.employee_code || '')}"
                            data-qr="${barcodeUrl}">
                        Print
                    </button>
                </div>` : ``}
            </div>
        </div>
        `;
      }

      addForm?.addEventListener('submit', async (e) => {
        e.preventDefault();

        addErrorBox.classList.add('hidden');
        addErrorBox.innerHTML = '';
        addSaveBtn.disabled = true;
        addSaveBtn.textContent = 'Saving...';

        const fd = new FormData(addForm);

        try {
          const res = await fetch("{{ route('employees.store') }}", {
            method: 'POST',
            headers: {
              'X-CSRF-TOKEN': csrf,
              'Accept': 'application/json'
            },
            body: fd
          });

          const data = await res.json().catch(() => ({}));

          if (!res.ok) {
            const msg = data.message || 'Failed to add employee.';
            if (data.errors) {
              const items = Object.values(data.errors).flat().map(x => `<li>${escapeHtml(x)}</li>`).join('');
              addErrorBox.innerHTML = `<div class="font-semibold mb-1">${escapeHtml(msg)}</div><ul class="list-disc list-inside">${items}</ul>`;
            } else {
              addErrorBox.textContent = msg;
            }
            addErrorBox.classList.remove('hidden');
            return;
          }

          const grid = document.getElementById('cardsGrid');
          const wrapper = document.createElement('div');
          wrapper.innerHTML = renderEmployeeCard(data);
          grid.prepend(wrapper.firstElementChild);

          ensureOfficeOption(data.office_name);
          closeAddModal();
          filterCards();
        } catch (err) {
          addErrorBox.textContent = 'Network error. Please try again.';
          addErrorBox.classList.remove('hidden');
        } finally {
          addSaveBtn.disabled = false;
          addSaveBtn.textContent = 'Save & Generate Barcode';
        }
      });

      // Edit modal
      const editCloseBtn = document.getElementById('editCloseBtn');
      const editCancelBtn = document.getElementById('editCancelBtn');
      const editForm = document.getElementById('editForm');
      const editErrorBox = document.getElementById('editErrorBox');
      const editSaveBtn = document.getElementById('editSaveBtn');

      const editId = document.getElementById('editId');
      const editFullName = document.getElementById('editFullName');
      const editOfficeName = document.getElementById('editOfficeName');
      const editImage = document.getElementById('editImage');
      const editPreview = document.getElementById('editPreview');

      function openEditModal(data) {
        editErrorBox.classList.add('hidden');
        editErrorBox.innerHTML = '';

        editId.value = data.id;
        editFullName.value = data.fullName || '';
        editOfficeName.value = data.officeName || '';
        if (editEmploymentStatus) editEmploymentStatus.value = data.employmentStatus || 'JO';

        editImage.value = '';
        editPreview.src = data.photo || 'https://via.placeholder.com/160x160?text=No+Photo';

        editModal.classList.remove('hidden');
      }

      function closeEditModal() { editModal.classList.add('hidden'); }
      editCloseBtn?.addEventListener('click', closeEditModal);
      editCancelBtn?.addEventListener('click', closeEditModal);
      editModal?.addEventListener('click', (e) => { if (e.target === editModal) closeEditModal(); });

      editImage?.addEventListener('change', (e) => {
        const file = e.target.files && e.target.files[0];
        if (!file) return;
        editPreview.src = URL.createObjectURL(file);
      });

      editForm?.addEventListener('submit', async (e) => {
        e.preventDefault();

        const id = editId.value;
        if (!id) return;

        editErrorBox.classList.add('hidden');
        editErrorBox.innerHTML = '';
        editSaveBtn.disabled = true;
        editSaveBtn.textContent = 'Saving...';

        const fd = new FormData(editForm);
        fd.append('_method', 'PUT');

        try {
          const res = await fetch(`/employees/${id}`, {
            method: 'POST',
            headers: {
              'X-CSRF-TOKEN': csrf,
              'Accept': 'application/json'
            },
            body: fd
          });

          const data = await res.json().catch(() => ({}));

          if (!res.ok) {
            const msg = data.message || 'Failed to update employee.';
            if (data.errors) {
              const items = Object.values(data.errors).flat().map(x => `<li>${escapeHtml(x)}</li>`).join('');
              editErrorBox.innerHTML = `<div class="font-semibold mb-1">${escapeHtml(msg)}</div><ul class="list-disc list-inside">${items}</ul>`;
            } else {
              editErrorBox.textContent = msg;
            }
            editErrorBox.classList.remove('hidden');
            return;
          }

          const card = document.querySelector(`.employee-card[data-id="${id}"]`);
          if (card) {
            card.querySelector('.emp-name').textContent = data.full_name;
            card.querySelector('.emp-office').textContent = data.office_name;

            const badge = card.querySelector('.emp-status-badge');
            if (badge) badge.textContent = data.employment_status || 'JO';

            card.dataset.name = (data.full_name || '').toLowerCase();
            card.dataset.office = (data.office_name || '').toLowerCase();

            const viewBtn = card.querySelector('.js-view');
            if (viewBtn) {
              viewBtn.dataset.fullName = data.full_name;
              viewBtn.dataset.officeName = data.office_name;
              viewBtn.dataset.employmentStatus = data.employment_status || 'JO';
              viewBtn.dataset.photo = data.photo_url || '';
            }

            const editBtn = card.querySelector('.js-edit');
            if (editBtn) {
              editBtn.dataset.fullName = data.full_name;
              editBtn.dataset.officeName = data.office_name;
              editBtn.dataset.employmentStatus = data.employment_status || 'JO';
              editBtn.dataset.photo = data.photo_url || '';
            }

            if (data.photo_url) {
              const img = card.querySelector('img.emp-photo');
              if (img) img.src = data.photo_url;
            }

            ensureOfficeOption(data.office_name);
            filterCards();
          }

          closeEditModal();
        } catch (err) {
          editErrorBox.textContent = 'Network error. Please try again.';
          editErrorBox.classList.remove('hidden');
        } finally {
          editSaveBtn.disabled = false;
          editSaveBtn.textContent = 'Save Changes';
        }
      });

      // Global click handler
      document.addEventListener('click', (e) => {
        const viewBtn = e.target.closest('.js-view');
        if (viewBtn) {
          openModal({
            fullName: viewBtn.dataset.fullName,
            officeName: viewBtn.dataset.officeName,
            employmentStatus: viewBtn.dataset.employmentStatus || 'JO',
            employeeCode: viewBtn.dataset.employeeCode,
            added: viewBtn.dataset.added,
            photo: viewBtn.dataset.photo || '',
            qr: viewBtn.dataset.qr || '',
          });
          return;
        }

        const printBtn = e.target.closest('.js-print');
        if (printBtn) {
          printCode({
            fullName: printBtn.dataset.fullName,
            officeName: printBtn.dataset.officeName,
            employmentStatus: printBtn.dataset.employmentStatus || 'JO',
            employeeCode: printBtn.dataset.employeeCode,
            img: printBtn.dataset.qr
          });
          return;
        }

        const editBtn = e.target.closest('.js-edit');
        if (editBtn) {
          openEditModal({
            id: editBtn.dataset.id,
            fullName: editBtn.dataset.fullName,
            officeName: editBtn.dataset.officeName,
            employmentStatus: editBtn.dataset.employmentStatus || 'JO',
            photo: editBtn.dataset.photo || ''
          });
          return;
        }
      });

      // Esc closes modals
      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
          if (!modal.classList.contains('hidden')) closeModal();
          if (!addModal.classList.contains('hidden')) closeAddModal();
          if (!editModal.classList.contains('hidden')) closeEditModal();
        }
      });

      document.addEventListener('DOMContentLoaded', filterCards);
    })();
    </script>
</x-app-layout>