<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Attendance;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $tz = config('app.timezone', 'Asia/Manila');

        // Date picker (default today)
        $date = $request->input('date', now()->timezone($tz)->toDateString()); // Y-m-d
        $day = Carbon::parse($date)->timezone($tz);

        $totalEmployees = Employee::count();

        // --- Selected Day stats ---
        $presentRaising = Attendance::where('scan_date', $date)
            ->where('ceremony_type', 'FLAG_RAISING')
            ->where('status', 'PRESENT')
            ->count();

        $presentLowering = Attendance::where('scan_date', $date)
            ->where('ceremony_type', 'FLAG_LOWERING')
            ->where('status', 'PRESENT')
            ->count();

        // Treat Pending Clearance as Did Not Attend (dashboard requirement)
        $pendingRaising = Attendance::where('scan_date', $date)
            ->where('ceremony_type', 'FLAG_RAISING')
            ->where('status', 'PENDING_CLEARANCE')
            ->count();

        // Missing (no attendance record at all for raising on that date)
        $withAnyRaising = Attendance::where('scan_date', $date)
            ->where('ceremony_type', 'FLAG_RAISING')
            ->distinct('employee_id')
            ->count('employee_id');

        $missingRaising = max(0, $totalEmployees - $withAnyRaising);

        $didNotAttendExplicit = Attendance::where('scan_date', $date)
            ->where('ceremony_type', 'FLAG_RAISING')
            ->where('status', 'DID_NOT_ATTEND')
            ->count();

        $didNotAttendToday = $missingRaising + $didNotAttendExplicit + $pendingRaising;

        // --- Weekly Totals: ONLY Monday and Friday ---
        $monday = (clone $day)->startOfWeek(Carbon::MONDAY);
        $friday = (clone $monday)->addDays(4);

        $weeklyDates = [
            $monday->toDateString(),
            $friday->toDateString(),
        ];

        $weeklyPresentRaising = Attendance::whereIn('scan_date', $weeklyDates)
            ->where('ceremony_type', 'FLAG_RAISING')
            ->where('status', 'PRESENT')
            ->count();

        $weeklyPresentLowering = Attendance::whereIn('scan_date', $weeklyDates)
            ->where('ceremony_type', 'FLAG_LOWERING')
            ->where('status', 'PRESENT')
            ->count();

        // --- Monthly Totals ---
        $monthStart = (clone $day)->startOfMonth()->toDateString();
        $monthEnd   = (clone $day)->endOfMonth()->toDateString();

        $monthlyPresentRaising = Attendance::whereBetween('scan_date', [$monthStart, $monthEnd])
            ->where('ceremony_type', 'FLAG_RAISING')
            ->where('status', 'PRESENT')
            ->count();

        $monthlyPresentLowering = Attendance::whereBetween('scan_date', [$monthStart, $monthEnd])
            ->where('ceremony_type', 'FLAG_LOWERING')
            ->where('status', 'PRESENT')
            ->count();

        // --- Alert rule ---
        $threshold = max(10, (int)ceil($totalEmployees * 0.30));
        $showAlert = $didNotAttendToday >= $threshold && $totalEmployees > 0;

        $stats = [
            'total_employees' => $totalEmployees,
            'today_present_raising' => $presentRaising,
            'today_present_lowering' => $presentLowering,
            'did_not_attend_today' => $didNotAttendToday,

            'weekly_present_raising' => $weeklyPresentRaising,
            'weekly_present_lowering' => $weeklyPresentLowering,
            'weekly_monday' => $weeklyDates[0],
            'weekly_friday' => $weeklyDates[1],

            'monthly_present_raising' => $monthlyPresentRaising,
            'monthly_present_lowering' => $monthlyPresentLowering,

            'alert_threshold' => $threshold,
            'show_alert' => $showAlert,
        ];

        // ✅ Recent logs (shows latest scans regardless of date filter)
        $recentLogs = Attendance::with('employee')
            ->orderBy('scanned_at', 'desc')
            ->limit(10)
            ->get();

        return view('dashboard', [
            'stats' => $stats,
            'date' => $date,
            'recentLogs' => $recentLogs,
        ]);
    }
}
