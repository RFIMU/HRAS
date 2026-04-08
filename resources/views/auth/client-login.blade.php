<x-guest-layout>
    <div class="w-full max-w-5xl">
        <div
            class="grid grid-cols-1 lg:grid-cols-2 overflow-hidden rounded-3xl border border-gray-200 bg-white shadow-xl">

            <div class="relative p-8 sm:p-10 bg-gradient-to-br from-sky-700 to-emerald-600 text-white">
                <div class="flex items-start gap-4">
                    <div class="shrink-0">
                        <img src="{{ asset('images/bfar-logo.png') }}" alt="BFAR Logo"
                            class="h-14 w-14 sm:h-16 sm:w-16 rounded-2xl bg-white/90 p-2 shadow"
                            onerror="this.style.display='none';">
                    </div>

                    <div>
                        <h1 class="text-3xl sm:text-4xl font-extrabold leading-tight">
                            HR Attendance System
                        </h1>
                        <p class="mt-1 text-white/90 font-semibold">
                            BFAR Region XI
                        </p>
                        <p class="mt-4 text-white/90 leading-relaxed">
                            Quick access to scanning, monitoring, reports, logs, and employee management.
                        </p>
                    </div>
                </div>
                <div class="absolute -bottom-16 -left-16 h-56 w-56 rounded-full bg-white/10 blur-2xl"></div>
                <div class="absolute -top-16 -right-16 h-56 w-56 rounded-full bg-white/10 blur-2xl"></div>
            </div>

            {{-- RIGHT PANEL: LOGIN FORM --}}
            <div class="p-8 sm:p-10">
                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-gray-900">Sign in as Client</h2>
                    <p class="text-sm text-gray-600 mt-1">Select your office and enter credentials.</p>
                </div>

                @if ($errors->any())
                    <div class="mb-4 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- UPDATED ACTION: Points to the Client Auth Controller --}}
                <form method="POST" action="{{ route('client.login.submit') }}" class="space-y-5">
                    @csrf

                    {{-- Office Selection Dropdown --}}
                    <div>
                        <x-input-label for="office" :value="__('Select Office')" class="text-gray-700 font-semibold" />
                        <select id="office" name="office" {{-- MATCHES THE CONTROLLER: $request->office --}}
                            class="block mt-2 w-full rounded-lg border-gray-300 focus:border-emerald-500 focus:ring-emerald-500 text-base py-3 px-4 shadow-sm"
                            required>
                            <option value="" disabled selected>-- Choose your office --</option>
                            @foreach ($offices as $office)
                                <option value="{{ $office }}" {{ old('office') == $office ? 'selected' : '' }}>
                                    {{ $office }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Password --}}
                    <div>
                        <x-input-label for="password" :value="__('Password')" class="text-gray-700 font-semibold" />
                        <x-text-input id="password"
                            class="block mt-2 w-full rounded-2xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500 text-base py-3"
                            type="password" name="password" required placeholder="••••••••" />
                    </div>

                    <button type="submit"
                        class="w-full inline-flex items-center justify-center rounded-2xl bg-gradient-to-r from-emerald-600 to-sky-700 px-6 py-3.5 text-base sm:text-lg font-extrabold text-white shadow hover:opacity-95 transition-opacity focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                        LOG IN
                    </button>

                    <div class="pt-2 text-center text-xs text-gray-500">
                        © {{ date('Y') }} HR Attendance System • BFAR Region XI
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
