<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Attendance;
use Carbon\Carbon;

// ✅ Excel
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AttendanceMonitoringExport;

class AttendanceController extends Controller
{
    /* ================== SCAN PAGE ================== */
    public function scan()
    {
        return view('attendance.scan');
    }

    /* ================== LOOKUP EMPLOYEE (AJAX) ================== */
    public function lookup(Request $request)
    {
        $request->validate([
            'employee_code' => 'required|string',
        ]);

        $emp = Employee::where('employee_code', $request->employee_code)->first();

        if (!$emp) {
            return response()->json([
                'ok' => false,
                'message' => 'Employee not found.',
            ], 404);
        }

        return response()->json([
            'ok' => true,
            'id' => $emp->id,
            'full_name' => $emp->full_name,
            'office_name' => $emp->office_name,
            'employee_code' => $emp->employee_code,
            'photo' => $emp->image_path ? asset('storage/' . $emp->image_path) : null,
        ]);
    }

    /* ================== SAVE ATTENDANCE (AJAX) ================== */
    public function log(Request $request)
    {
        $request->validate([
            'employee_code' => 'required|string',
            'ceremony_type' => 'required|in:FLAG_RAISING,FLAG_LOWERING',
        ]);

        $employee = Employee::where('employee_code', $request->employee_code)->first();

        if (!$employee) {
            return response()->json([
                'ok' => false,
                'message' => 'Employee not found.',
            ], 404);
        }

        $tz = config('app.timezone', 'Asia/Manila');
        $now = now()->timezone($tz);

        $scanDate = $now->toDateString();      // Y-m-d
        $scanTime = $now->format('H:i:s');     // H:i:s

        $existing = Attendance::where('employee_id', $employee->id)
            ->where('ceremony_type', $request->ceremony_type)
            ->where('scan_date', $scanDate)
            ->first();

        if ($existing) {
            return response()->json([
                'ok' => true,
                'duplicate' => true,
                'message' => 'Already logged for this ceremony today.',
            ]);
        }

        Attendance::create([
            'employee_id'   => $employee->id,
            'employee_code' => $employee->employee_code,
            'type'          => 'SCAN',
            'ceremony_type' => $request->ceremony_type,
            'status'        => 'PRESENT',
            'remarks'       => null,
            'scan_date'     => $scanDate,
            'scan_time'     => $scanTime,
            'scanned_at'    => $now, // ✅ Manila time
        ]);

        return response()->json([
            'ok' => true,
            'duplicate' => false,
            'message' => 'Attendance saved.',
        ]);
    }

    /* ================== MONITOR (EXCEL-LIKE) ================== */
    public function monitor(Request $request)
    {
        $tz = config('app.timezone', 'Asia/Manila');

        $date = $request->input('date', now()->timezone($tz)->toDateString());
        $ceremony = $request->input('ceremony_type', 'FLAG_RAISING');

        $office = $request->input('office');
        $q = $request->input('q');

        $employeesQuery = Employee::query()->orderBy('office_name')->orderBy('full_name');

        if ($office) {
            $employeesQuery->where('office_name', $office);
        }

        if ($q) {
            $employeesQuery->where('full_name', 'like', "%{$q}%");
        }

        $employees = $employeesQuery->get();
        $grouped = $employees->groupBy('office_name');

        $rows = Attendance::with('employee')
            ->where('scan_date', $date)
            ->where('ceremony_type', $ceremony)
            ->get();

        $attendanceMap = [];
        foreach ($rows as $row) {
            $attendanceMap[$row->employee_id] = [
                'status' => $row->status ?? 'PRESENT',
                'remarks' => $row->remarks ?? '',
                'scan_time' => $row->scan_time,
                // ✅ Timestamp column source
                'timestamp' => $row->scanned_at ? Carbon::parse($row->scanned_at)->timezone($tz)->format('Y-m-d H:i:s') : null,
            ];
        }

        $offices = Employee::query()->pluck('office_name')->unique()->sort()->values();

        return view('attendance.monitor', compact(
            'grouped',
            'attendanceMap',
            'offices',
            'date',
            'ceremony',
            'office',
            'q'
        ));
    }

    /* ================== HR UPDATE STATUS + REMARKS ================== */
    public function updateStatus(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date' => 'required|date',
            'ceremony_type' => 'required|in:FLAG_RAISING,FLAG_LOWERING',
            'status' => 'required|in:PRESENT,PENDING_CLEARANCE,DID_NOT_ATTEND,ON_LEAVE',
            'remarks' => 'nullable|string|max:255',
        ]);

        $employee = Employee::findOrFail($request->employee_id);

        $row = Attendance::firstOrNew([
            'employee_id' => $employee->id,
            'ceremony_type' => $request->ceremony_type,
            'scan_date' => $request->date,
        ]);

        $tz = config('app.timezone', 'Asia/Manila');

        if (!$row->exists) {
            $row->employee_code = $employee->employee_code;
            $row->type = 'MANUAL';
            $row->scan_time = null;
            $row->scanned_at = Carbon::parse($request->date, $tz)->startOfDay();
        }

        $row->status = $request->status;
        $row->remarks = $request->remarks;
        $row->save();

        return redirect()
            ->route('attendance.monitor', [
                'date' => $request->date,
                'ceremony_type' => $request->ceremony_type,
                'office' => $request->input('office'),
                'q' => $request->input('q'),
            ])
            ->with('success', 'Status updated.');
    }

    /* ================== EXPORT MONITORING TO EXCEL ================== */
    public function exportMonitoring(Request $request)
    {
        $tz = config('app.timezone', 'Asia/Manila');

        $date = $request->input('date', now()->timezone($tz)->toDateString());
        $ceremony = $request->input('ceremony_type', 'FLAG_RAISING');
        $office = $request->input('office');
        $q = $request->input('q');

        $fileName = 'attendance_monitoring_' . $date . '_' . strtolower($ceremony) . '.xlsx';

        return Excel::download(
            new AttendanceMonitoringExport($date, $ceremony, $office, $q),
            $fileName
        );
    }

    /* ================== REPORT ================== */
    public function report(Request $request)
    {
        return view('attendance.report');
    }

    /* ================== LOGS PAGE ================== */
    public function logs()
    {
        $logs = Attendance::with('employee')
            ->orderBy('scanned_at', 'desc')
            ->paginate(50);

        return view('attendance.logs', compact('logs'));
    }
}
