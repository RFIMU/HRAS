<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TimeAdjustmentController;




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

    // ✅ Export Monitoring to Excel (keeps filters)
    Route::get('/attendance/monitor/export', [AttendanceController::class, 'exportMonitoring'])
        ->name('attendance.monitor.export');

    /* ---------------- Reports & Logs ---------------- */
    Route::get('/attendance/report', [AttendanceController::class, 'report'])
        ->name('attendance.report');

    Route::get('/attendance/logs', [AttendanceController::class, 'logs'])
        ->name('attendance.logs');

    /* =========================================================
       ✅ TIME IN/OUT MODULE
       ========================================================= */

    // Time Scan (tabs + barcode)
    Route::get('/time/scan', [AttendanceController::class, 'timeScan'])
        ->name('time.scan');

    // Save time log
    Route::post('/time/log', [AttendanceController::class, 'timeLog'])
        ->name('time.log');

    // Time report
    Route::get('/time/report', [AttendanceController::class, 'timeReport'])
        ->name('time.report');


    Route::get('/time/adjustment', [TimeAdjustmentController::class, 'timeAdjustment'])
        ->name('time.adjustment');
        Route::post('/time-adjustment/update', [TimeAdjustmentController::class, 'update'])
    ->name('time.adjustment.update');






    // ✅ NEW: Print DTR (CSC Form 48 style)
    Route::get('/time/print-dtr', [AttendanceController::class, 'timePrintDtr'])
        ->name('time.print_dtr');

    /* ---------------- Profile ---------------- */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
