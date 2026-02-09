<x-app-layout>
    <div class="max-w-3xl mx-auto py-10 px-4">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Add Employee</h2>
                <p class="text-sm text-gray-500">Add employee details and upload photo. A unique BARCODE will be generated automatically.</p>
            </div>
            <a href="{{ route('employees.index') }}"
               class="inline-flex items-center px-4 py-2 rounded-lg border text-sm hover:bg-gray-50">
                Back to List
            </a>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <div class="font-semibold mb-1">Please fix the following:</div>
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm border">
            <form method="POST" action="{{ route('employees.store') }}" enctype="multipart/form-data" class="p-6 space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                        <input type="text" name="full_name" value="{{ old('full_name') }}"
                               class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                               placeholder="e.g., Juan Dela Cruz" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Office / Unit</label>
                        <input type="text" name="office_name" value="{{ old('office_name') }}"
                               class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                               placeholder="e.g., ORD / RFIMU" required>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Employee Photo (optional)</label>
                        <input id="image" type="file" name="image" accept="image/*"
                               class="block w-full text-sm text-gray-700
                                      file:mr-4 file:py-2 file:px-4
                                      file:rounded-lg file:border-0
                                      file:text-sm file:font-semibold
                                      file:bg-indigo-50 file:text-indigo-700
                                      hover:file:bg-indigo-100
                                      border rounded-lg p-2">
                        <p class="text-xs text-gray-500 mt-2">JPG/PNG, max 2MB. Photo will appear during scanning.</p>
                    </div>

                    <div class="border rounded-xl p-4 bg-gray-50">
                        <div class="text-sm font-semibold text-gray-700 mb-2">Photo Preview</div>
                        <img id="preview"
                             src="https://via.placeholder.com/160x160?text=No+Photo"
                             alt="Preview"
                             class="h-40 w-40 object-cover rounded-lg border bg-white">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="{{ route('employees.index') }}"
                       class="px-4 py-2 rounded-lg border text-sm hover:bg-gray-50">
                        Cancel
                    </a>
                    <button type="submit"
                            class="px-5 py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">
                        Save & Generate Barcode
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const input = document.getElementById('image');
        const preview = document.getElementById('preview');

        input?.addEventListener('change', (e) => {
            const file = e.target.files?.[0];
            if (!file) return;
            preview.src = URL.createObjectURL(file);
        });
    </script>
</x-app-layout>
