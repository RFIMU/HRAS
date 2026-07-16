<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TimeAdjustmentController;
use App\Http\Controllers\ClientAuthController;
use App\Http\Controllers\ClientController;
use App\Models\Employee;

/*
|--------------------------------------------------------------------------
| 1. PUBLIC / GUEST ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('guest');
});

// Client Login View
Route::get('/client', function () {
    // Redirect if already logged in as client
    if (session()->has('client_id')) {
        return redirect()->route('client.home');
    }

    $offices = Employee::distinct()
        ->orderBy('office_name', 'asc')
        ->pluck('office_name');

    return view('auth.client-login', compact('offices'));
})->name('client.login');

// Client Login Action
Route::post('/client/login', [ClientAuthController::class, 'login'])->name('client.login.submit');

/* ---------------- Protected Client Routes ---------------- */
Route::middleware(['client.auth'])->group(function () {

    Route::get('/client/home', [ClientController::class, 'index'])->name('client.home');
    Route::get('/client/report', [ClientController::class, 'timeReport'])->name('client.report');
    Route::get('/client/print-dtr', [ClientController::class, 'timePrintDtr'])->name('client.print_dtr');

    Route::get('/client/settings', function () {
        return view('client.settings');
    })->name('client.settings');
    Route::put('/client/password-update', [ClientAuthController::class, 'updatePassword'])->name('client.password.update');
    Route::post('/client/time-report/delete/{id}', [ClientController::class, 'deleteTimeRecord'])->name('client.time.delete');


    Route::post('/client/logout', [ClientAuthController::class, 'logout'])->name('client.logout');

});

// Barcode Lookup & Log for Guests
Route::get('/attendance/lookup', [AttendanceController::class, 'lookup'])->name('attendance.lookup');
Route::post('/time/log', [AttendanceController::class, 'timeLog'])->name('time.log');


/*
|--------------------------------------------------------------------------
| 2. PROTECTED ADMIN ROUTES (Breeze/Jetstream Auth)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('employees', EmployeeController::class);

    // Attendance & Monitoring
    Route::get('/scan', [AttendanceController::class, 'scan'])->name('attendance.scan');
    Route::post('/scan/log', [AttendanceController::class, 'log'])->name('attendance.log');
    Route::get('/attendance/monitor', [AttendanceController::class, 'monitor'])->name('attendance.monitor');
    Route::post('/attendance/monitor/update', [AttendanceController::class, 'updateStatus'])->name('attendance.monitor.update');
    Route::get('/attendance/monitor/export', [AttendanceController::class, 'exportMonitoring'])->name('attendance.monitor.export');

    // Reports
    Route::get('/attendance/report', [AttendanceController::class, 'report'])->name('attendance.report');
    Route::get('/attendance/logs', [AttendanceController::class, 'logs'])->name('attendance.logs');

    // Time Module
    Route::get('/time/scan', [AttendanceController::class, 'timeScan'])->name('time.scan');
    Route::get('/time/report', [AttendanceController::class, 'timeReport'])->name('time.report');
    Route::get('/time/adjustment', [TimeAdjustmentController::class, 'timeAdjustment'])->name('time.adjustment');
    Route::post('/time-adjustment/update', [TimeAdjustmentController::class, 'update'])->name('time.adjustment.update');
    Route::get('/time/print-dtr', [AttendanceController::class, 'timePrintDtr'])->name('time.print_dtr');
    Route::post('/time/report/delete/{id}', [AttendanceController::class, 'deleteTimeRecord'])->name('time.report.delete');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';