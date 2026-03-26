<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\TimeAdjustment;
use Carbon\Carbon;

// ✅ Excel
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AttendanceMonitoringExport;

// ✅ Time In/Out model
use App\Models\TimeAttendance;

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

        $scanDate = $now->toDateString();
        $scanTime = $now->format('H:i:s');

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
            'employee_id' => $employee->id,
            'employee_code' => $employee->employee_code,
            'type' => 'SCAN',
            'ceremony_type' => $request->ceremony_type,
            'status' => 'PRESENT',
            'remarks' => null,
            'scan_date' => $scanDate,
            'scan_time' => $scanTime,
            'scanned_at' => $now,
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

    /* =======================================================================
    | ✅ TIME IN / OUT MODULE (Barcode + Tabs: Time In / Break Out / Break In / Time Out)
    ======================================================================= */





    public function timeScan()
    {
        return view('attendance.time_scan');
    }






    // public function timeLog(Request $request)
    // {
    //     $request->validate([
    //         'employee_code' => 'required|string',
    //         'action' => 'nullable|in:TIME_IN,BREAK_OUT,BREAK_IN,TIME_OUT',
    //     ]);

    //     $employee = Employee::where('employee_code', $request->employee_code)->first();

    //     if (!$employee) {
    //         return response()->json([
    //             'ok' => false,
    //             'message' => 'Employee not found.',
    //         ], 404);
    //     }

    //     $tz = config('app.timezone', 'Asia/Manila');
    //     $now = now()->timezone($tz);
    //     $date = $now->toDateString();
    //     $hm = $now->format('H:i');

    //     $row = TimeAttendance::firstOrNew([
    //         'employee_id' => $employee->id,
    //         'log_date' => $date,
    //     ]);

    //     if (!$row->exists) {
    //         $row->employee_code = $employee->employee_code;
    //     }

    //     // Auto-detect fallback if no action (optional)
    //     $action = $request->input('action');
    //     if (!$action) {
    //         if ($hm >= '05:00' && $hm <= '11:59') $action = 'TIME_IN';
    //         else if ($hm >= '12:00' && $hm <= '12:59') $action = 'BREAK_OUT';
    //         else if ($hm >= '13:00' && $hm <= '23:59') $action = 'TIME_OUT';
    //         else {
    //             return response()->json([
    //                 'ok' => false,
    //                 'message' => 'Scanning is not allowed at this time.',
    //             ], 422);
    //         }
    //     }

    //     $appendRemark = function ($text) use ($row) {
    //         $text = trim($text);
    //         if ($text === '') return;

    //         if ($row->remarks) {
    //             if (stripos($row->remarks, $text) === false) {
    //                 $row->remarks = trim($row->remarks . ' | ' . $text);
    //             }
    //         } else {
    //             $row->remarks = $text;
    //         }
    //     };

    //     if ($action === 'TIME_IN') {
    //         if ($row->time_in_at) {
    //             return response()->json([
    //                 'ok' => true,
    //                 'duplicate' => true,
    //                 'slot' => 'TIME_IN',
    //                 'message' => 'Time In already recorded for today.',
    //             ]);
    //         }

    //         $row->time_in_at = $now;

    //         // Rule: beyond 08:01 is late
    //         $row->is_late = ($hm >= '08:01');
    //         if ($row->is_late) $appendRemark('LATE (Time In beyond 08:00)');

    //         $row->save();

    //         return response()->json([
    //             'ok' => true,
    //             'duplicate' => false,
    //             'slot' => 'TIME_IN',
    //             'message' => 'TIME_IN saved.',
    //             'flags' => [
    //                 'late' => (bool)$row->is_late,
    //                 'late_break_in' => (bool)$row->is_late_break_in,
    //                 'undertime' => (bool)$row->is_undertime,
    //             ],
    //         ]);
    //     }

    //     if ($action === 'BREAK_OUT') {
    //         if ($row->break_out_at) {
    //             return response()->json([
    //                 'ok' => true,
    //                 'duplicate' => true,
    //                 'slot' => 'BREAK_OUT',
    //                 'message' => 'Break Out already recorded for today.',
    //             ]);
    //         }

    //         if (!$row->time_in_at) $appendRemark('Break Out recorded before Time In');

    //         $row->break_out_at = $now;
    //         $row->save();

    //         return response()->json([
    //             'ok' => true,
    //             'duplicate' => false,
    //             'slot' => 'BREAK_OUT',
    //             'message' => 'BREAK_OUT saved.',
    //             'flags' => [
    //                 'late' => (bool)$row->is_late,
    //                 'late_break_in' => (bool)$row->is_late_break_in,
    //                 'undertime' => (bool)$row->is_undertime,
    //             ],
    //         ]);
    //     }

    //     if ($action === 'BREAK_IN') {
    //         if ($row->break_in_at) {
    //             return response()->json([
    //                 'ok' => true,
    //                 'duplicate' => true,
    //                 'slot' => 'BREAK_IN',
    //                 'message' => 'Break In already recorded for today.',
    //             ]);
    //         }

    //         if (!$row->break_out_at) $appendRemark('Break In recorded without Break Out');

    //         $row->break_in_at = $now;

    //         // Rule: break-in max 12:59; beyond = late break-in
    //         $row->is_late_break_in = ($hm >= '13:00');
    //         if ($row->is_late_break_in) $appendRemark('LATE BREAK-IN (beyond 12:59)');

    //         $row->save();

    //         return response()->json([
    //             'ok' => true,
    //             'duplicate' => false,
    //             'slot' => 'BREAK_IN',
    //             'message' => 'BREAK_IN saved.',
    //             'flags' => [
    //                 'late' => (bool)$row->is_late,
    //                 'late_break_in' => (bool)$row->is_late_break_in,
    //                 'undertime' => (bool)$row->is_undertime,
    //             ],
    //         ]);
    //     }

    //     if ($action === 'TIME_OUT') {
    //         if ($row->time_out_at) {
    //             return response()->json([
    //                 'ok' => true,
    //                 'duplicate' => true,
    //                 'slot' => 'TIME_OUT',
    //                 'message' => 'Time Out already recorded for today.',
    //             ]);
    //         }

    //         if (!$row->time_in_at) $appendRemark('Time Out recorded without Time In');

    //         $row->time_out_at = $now;

    //         // Rule: if less than 4pm undertime
    //         $row->is_undertime = ($hm < '16:00');
    //         if ($row->is_undertime) $appendRemark('UNDERTIME (Time Out before 16:00)');

    //         $row->save();

    //         return response()->json([
    //             'ok' => true,
    //             'duplicate' => false,
    //             'slot' => 'TIME_OUT',
    //             'message' => 'TIME_OUT saved.',
    //             'flags' => [
    //                 'late' => (bool)$row->is_late,
    //                 'late_break_in' => (bool)$row->is_late_break_in,
    //                 'undertime' => (bool)$row->is_undertime,
    //             ],
    //         ]);
    //     }

    //     return response()->json([
    //         'ok' => false,
    //         'message' => 'Invalid action.',
    //     ], 422);
    // }
    public function timeLog(Request $request)
    {
        $request->validate([
            'employee_code' => 'required|string',
            'action' => 'nullable|in:TIME_IN,BREAK_OUT,BREAK_IN,TIME_OUT',
        ]);

        $employee = Employee::where('employee_code', $request->employee_code)->first();

        if (!$employee) {
            return response()->json(['ok' => false, 'message' => 'Employee not found.'], 404);
        }

        $lookupStatus = ($employee->status === 'Permanent') ? 'Permanent' : 'JO/COS';
        $schedule = TimeAdjustment::where('emp_status', $lookupStatus)->first();

        if (!$schedule) {
            return response()->json(['ok' => false, 'message' => 'Schedule missing for ' . $lookupStatus], 422);
        }

        $tz = config('app.timezone', 'Asia/Manila');
        $now = now()->timezone($tz);
        $date = $now->toDateString();

        $hm = $now->format('H:i');
        $schedIn = date('H:i', strtotime($schedule->time_in));
        $schedBOut = date('H:i', strtotime($schedule->break_out));
        $schedBIn = date('H:i', strtotime($schedule->break_in));
        $schedOut = date('H:i', strtotime($schedule->time_out));

        $dispIn = date('g:i A', strtotime($schedule->time_in));
        $dispBOut = date('g:i A', strtotime($schedule->break_out));
        $dispBIn = date('g:i A', strtotime($schedule->break_in));
        $dispOut = date('g:i A', strtotime($schedule->time_out));

        $row = TimeAttendance::firstOrNew([
            'employee_id' => $employee->id,
            'log_date' => $date,
        ]);

        if (!$row->exists) {
            $row->employee_code = $employee->employee_code;
        }

        $action = $request->input('action');

        $appendRemark = function ($text) use ($row) {
            if (!$text)
                return;
            if ($row->remarks) {
                if (stripos($row->remarks, $text) === false) {
                    $row->remarks = trim($row->remarks . ' | ' . $text);
                }
            } else {
                $row->remarks = $text;
            }
        };

        if ($action === 'TIME_IN') {
            if ($row->time_in_at)
                return $this->dupResponse('TIME_IN');
            $row->time_in_at = $now;
            if ($hm > $schedIn) {
                $row->is_late = true;
                $appendRemark("LATE (In after $dispIn)");
            }
        } elseif ($action === 'BREAK_OUT') {
            if ($row->break_out_at)
                return $this->dupResponse('BREAK_OUT');
            $row->break_out_at = $now;
            if ($hm < $schedBOut) {
                $row->is_undertime = true;
                $appendRemark("UNDERTIME (Break before $dispBOut)");
            }
        } elseif ($action === 'BREAK_IN') {
            if ($row->break_in_at)
                return $this->dupResponse('BREAK_IN');
            $row->break_in_at = $now;
            if ($hm > $schedBIn) {
                $row->is_late_break_in = true;
                $appendRemark("LATE BREAK-IN (After $dispBIn)");
            }
        } elseif ($action === 'TIME_OUT') {
            if ($row->time_out_at)
                return $this->dupResponse('TIME_OUT');
            $row->time_out_at = $now;
            if ($hm < $schedOut) {
                $row->is_undertime = true;
                $appendRemark("UNDERTIME (Out before $dispOut)");
            }
        }

        $row->save();

        return response()->json([
            'ok' => true,
            'duplicate' => false,
            'slot' => $action,
            'message' => "$action saved.",
            'flags' => [
                'late' => (bool) $row->is_late,
                'late_break_in' => (bool) $row->is_late_break_in,
                'undertime' => (bool) $row->is_undertime,
            ],
        ]);
    }

    private function dupResponse($slot)
    {
        return response()->json([
            'ok' => true,
            'duplicate' => true,
            'message' => str_replace('_', ' ', $slot) . ' already recorded.',
        ]);
    }

    /* ================== TIME IN/OUT REPORT PAGE (FILTERS + SEARCH) ================== */
    // public function timeReport(Request $request)
    // {
    //     $tz = config('app.timezone', 'Asia/Manila');

    //     // month format: YYYY-MM
    //     $month = $request->input('month', now()->timezone($tz)->format('Y-m'));
    //     $office = $request->input('office');
    //     $q = $request->input('q');

    //     // ✅ NEW: employment status filter (PERMANENT / JO / COS)
    //     $employment_status = $request->input('employment_status');

    //     $start = Carbon::createFromFormat('Y-m', $month, $tz)->startOfMonth()->toDateString();
    //     $end = Carbon::createFromFormat('Y-m', $month, $tz)->endOfMonth()->toDateString();

    //     $query = TimeAttendance::with('employee')
    //         ->whereBetween('log_date', [$start, $end]);

    //     if ($office) {
    //         $query->whereHas('employee', function ($sub) use ($office) {
    //             $sub->where('office_name', 'like', "%{$office}%");
    //         });
    //     }

    //     if ($q) {
    //         $query->whereHas('employee', function ($sub) use ($q) {
    //             $sub->where('full_name', 'like', "%{$q}%");
    //         });
    //     }

    //     // ✅ Apply status filter only if chosen
    //     if ($employment_status) {
    //         $query->whereHas('employee', function ($sub) use ($employment_status) {
    //             $sub->where('employment_status', $employment_status);
    //         });
    //     }

    //     $records = $query->orderBy('log_date', 'desc')
    //         ->paginate(50)
    //         ->withQueryString();

    //     return view('attendance.time_report', compact('records', 'month', 'office', 'q', 'employment_status'));
    // }

    public function timeReport(Request $request)
    {
        try {
            $tz = config('app.timezone', 'Asia/Manila');

            $offices = Employee::whereNotNull('office_name')
                ->distinct()
                ->orderBy('office_name', 'asc')
                ->pluck('office_name');

            $date = $request->input('date', now()->timezone($tz)->format('Y-m-d'));

            $month = Carbon::parse($date)->format('Y-m');

            $office = $request->input('office');
            $q = $request->input('q');
            $employment_status = $request->input('employment_status');

            $query = TimeAttendance::with('employee');

            if ($date) {
                $query->whereDate('log_date', $date);
            }

            if ($office) {
                $query->whereHas('employee', function ($sub) use ($office) {
                    $sub->where('office_name', $office);
                });
            }

            if ($q) {
                $query->whereHas('employee', function ($sub) use ($q) {
                    $sub->where('full_name', 'like', "%{$q}%");
                });
            }

            if ($employment_status) {
                $query->whereHas('employee', function ($sub) use ($employment_status) {
                    $sub->where('employment_status', $employment_status);
                });
            }

            $records = $query->orderBy('log_date', 'desc')
                ->paginate(50)
                ->withQueryString();

            return view('attendance.time_report', compact(
                'records',
                'date',
                'month',
                'office',
                'q',
                'employment_status',
                'offices'
            ));

        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

























    /* ================== PRINT DTR (CSC FORM 48 STYLE) ================== */
    public function timePrintDtr(Request $request)
    {
        $tz = config('app.timezone', 'Asia/Manila');

        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'month' => 'required|date_format:Y-m',
        ]);

        $employee = Employee::findOrFail($request->employee_id);
        $month = $request->month;

        $start = Carbon::createFromFormat('Y-m', $month, $tz)->startOfMonth();
        $end = Carbon::createFromFormat('Y-m', $month, $tz)->endOfMonth();

        $rows = TimeAttendance::where('employee_id', $employee->id)
            ->whereBetween('log_date', [$start->toDateString(), $end->toDateString()])
            ->get()
            ->keyBy(function ($r) {
                return Carbon::parse($r->log_date)->format('j'); // day number
            });

        // Build 1..31 (form has 31 rows)
        $days = [];
        for ($d = 1; $d <= 31; $d++) {
            $dateObj = Carbon::createFromFormat(
                'Y-m-d',
                $start->format('Y-m-') . str_pad((string) $d, 2, '0', STR_PAD_LEFT),
                $tz
            );
            $inMonth = ($d <= (int) $start->daysInMonth);

            $rec = $rows->get((string) $d);

            // Undertimes: if time_out_at exists and is_undertime => diff to 16:00
            $utH = '';
            $utM = '';
            if ($rec && $rec->time_out_at && $rec->is_undertime) {
                $out = Carbon::parse($rec->time_out_at)->timezone($tz);
                $cut = Carbon::parse($rec->log_date)->timezone($tz)->setTime(16, 0, 0);
                if ($out->lessThan($cut)) {
                    $mins = $out->diffInMinutes($cut);
                    $utH = floor($mins / 60);
                    $utM = $mins % 60;
                }
            }

            $fmt = function ($dt) use ($tz) {
                if (!$dt)
                    return '';
                return Carbon::parse($dt)->timezone($tz)->format('h:i A');
            };

            $days[] = [
                'day' => $d,
                'valid' => $inMonth,
                'am_arrival' => $rec ? $fmt($rec->time_in_at) : '',
                'am_dep' => $rec ? $fmt($rec->break_out_at) : '',
                'pm_arrival' => $rec ? $fmt($rec->break_in_at) : '',
                'pm_dep' => $rec ? $fmt($rec->time_out_at) : '',
                'ut_h' => ($inMonth ? (string) $utH : ''),
                'ut_m' => ($inMonth ? (string) $utM : ''),
            ];
        }

        $monthLabel = $start->format('F Y');

        return view('attendance.time_print_dtr', compact('employee', 'month', 'monthLabel', 'days'));
    }
}