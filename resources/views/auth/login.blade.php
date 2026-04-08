{{-- resources/views/auth/login.blade.php --}}
<x-guest-layout>
    <div class="w-full max-w-5xl">
        <div class="grid grid-cols-1 lg:grid-cols-2 overflow-hidden rounded-3xl border border-gray-200 bg-white shadow-xl">
            {{-- LEFT PANEL --}}
            <div class="relative p-8 sm:p-10 bg-gradient-to-br from-sky-700 to-emerald-600 text-white">
                <div class="flex items-start gap-4">
                    {{-- BFAR LOGO --}}
                    {{-- Put logo here: public/images/bfar-logo.png --}}
                    <div class="shrink-0">
                        <img
                            src="{{ asset('images/bfar-logo.png') }}"
                            alt="BFAR Logo"
                            class="h-14 w-14 sm:h-16 sm:w-16 rounded-2xl bg-white/90 p-2 shadow"
                            onerror="this.style.display='none';"
                        >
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

                {{-- Decorative --}}
                <div class="absolute -bottom-16 -left-16 h-56 w-56 rounded-full bg-white/10 blur-2xl"></div>
                <div class="absolute -top-16 -right-16 h-56 w-56 rounded-full bg-white/10 blur-2xl"></div>

                
            </div>

            {{-- RIGHT PANEL: LOGIN FORM --}}
            <div class="p-8 sm:p-10">
                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-gray-900">Sign in as Admin</h2>
                    <p class="text-sm text-gray-600 mt-1">Use your HR Admin credentials to continue.</p>
                </div>

                {{-- SESSION STATUS (if any) --}}
                @if (session('status'))
                    <div class="mb-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                {{-- VALIDATION ERRORS (manual, no component needed) --}}
                @if ($errors->any())
                    <div class="mb-4 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        <div class="font-bold mb-1">Please fix the following:</div>
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    {{-- Email --}}
                    <div>
                        <x-input-label for="email" :value="__('Email')" class="text-gray-700 font-semibold" />
                        <x-text-input
                            id="email"
                            class="block mt-2 w-full rounded-2xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500 text-base sm:text-lg py-3"
                            type="email"
                            name="email"
                            :value="old('email')"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="hrmu@bfar.da.gov.ph"
                        />
                    </div>

                    {{-- Password --}}
                    <div>
                        <x-input-label for="password" :value="__('Password')" class="text-gray-700 font-semibold" />
                        <x-text-input
                            id="password"
                            class="block mt-2 w-full rounded-2xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500 text-base sm:text-lg py-3"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="••••••••"
                        />
                    </div>

                    <div class="flex items-center justify-between gap-3">
                        <label for="remember_me" class="inline-flex items-center">
                            <input
                                id="remember_me"
                                type="checkbox"
                                class="rounded border-gray-300 text-emerald-600 shadow-sm focus:ring-emerald-500"
                                name="remember"
                            >
                            <span class="ml-2 text-sm text-gray-700">{{ __('Remember me') }}</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a class="text-sm font-semibold text-sky-700 hover:text-sky-800" href="{{ route('password.request') }}">
                                {{ __('Forgot password?') }}
                            </a>
                        @endif
                    </div>

                    {{-- Big login button --}}
                    <button
                        type="submit"
                        class="w-full inline-flex items-center justify-center rounded-2xl bg-gradient-to-r from-emerald-600 to-sky-700 px-6 py-3.5 text-base sm:text-lg font-extrabold text-white shadow hover:opacity-95 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2"
                    >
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
