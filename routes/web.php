<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {

    /* ---------------- Dashboard ---------------- */
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    /* ---------------- Employees ---------------- */
    Route::resource('employees', EmployeeController::class);

    /* ---------------- Attendance Scan ---------------- */
    Route::get('/scan', [AttendanceController::class, 'scan'])->name('attendance.scan');

    Route::get('/attendance/lookup', [AttendanceController::class, 'lookup'])
        ->name('attendance.lookup');

    Route::post('/scan/log', [AttendanceController::class, 'log'])
        ->name('attendance.log');

    /* ---------------- Monitoring ---------------- */
    Route::get('/attendance/monitor', [AttendanceController::class, 'monitor'])
        ->name('attendance.monitor');

    Route::post('/attendance/monitor/update', [AttendanceController::class, 'updateStatus'])
        ->name('attendance.monitor.update');

    // ✅ NEW: Export Monitoring to Excel (keeps filters)
    Route::get('/attendance/monitor/export', [AttendanceController::class, 'exportMonitoring'])
        ->name('attendance.monitor.export');

    /* ---------------- Reports & Logs ---------------- */
    Route::get('/attendance/report', [AttendanceController::class, 'report'])
        ->name('attendance.report');

    Route::get('/attendance/logs', [AttendanceController::class, 'logs'])
        ->name('attendance.logs');

    /* ---------------- Profile ---------------- */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
