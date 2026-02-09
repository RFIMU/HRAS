{{-- resources/views/layouts/guest.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'HR Attendance System') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased min-h-screen">
    {{-- Soft BFAR gradient background --}}
    <div class="min-h-screen bg-gradient-to-br from-emerald-50 via-white to-sky-50">
        {{-- Center the page content --}}
        <div class="min-h-screen flex items-center justify-center p-4">
            {{ $slot }}
        </div>
    </div>
</body>
</html>
