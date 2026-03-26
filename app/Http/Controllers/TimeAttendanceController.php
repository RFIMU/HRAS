<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\TimeAttendance;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TimeAttendanceController extends Controller
{
    /**
     * Time In/Out Scan Page
     */
    public function scan()
    {
        return view('time_attendance.scan');
    }

    /**
     * Lookup employee by barcode / employee_code (same UX as your Attendance scan)
     * GET /time/lookup?employee_code=XXXX
     */
    public function lookup(Request $request)
    {
        $code = trim((string) $request->query('employee_code', ''));

        if ($code === '') {
            return response()->json([
                'ok' => false,
                'message' => 'Employee code is required.',
            ], 422);
        }

        $emp = Employee::query()
            ->where('employee_code', $code)
            ->first();

        if (!$emp) {
            return response()->json([
                'ok' => false,
                'message' => 'Employee not found.',
            ], 404);
        }

        $photoUrl = $emp->image_path ? asset('storage/' . $emp->image_path) : null;

        return response()->json([
            'ok' => true,
            'id' => $emp->id,
            'employee_code' => $emp->employee_code,
            'full_name' => $emp->full_name,
            'office_name' => $emp->office_name,
            'photo' => $photoUrl,
        ]);
    }

    /**
     * Log a Time Attendance scan (auto-detect: Time In / Break Out / Break In / Time Out)
     * POST /time/log  (JSON: { employee_code: "..."} )
     */
    public function log(Request $request)
    {
        $request->validate([
            'employee_code' => ['required', 'string'],
        ]);

        $tz = config('app.timezone', 'Asia/Manila');
        $now = Carbon::now($tz);

        $code = trim((string) $request->input('employee_code'));

        $emp = Employee::query()
            ->where('employee_code', $code)
            ->first();

        if (!$emp) {
            return response()->json([
                'ok' => false,
                'message' => 'Employee not found.',
            ], 404);
        }

        $logDate = $now->toDateString();

        // one row per employee per day
        $row = TimeAttendance::query()->firstOrCreate(
            ['employee_id' => $emp->id, 'log_date' => $logDate],
            ['employee_code' => $emp->employee_code]
        );

        $timeStr = $now->format('H:i:s');

        // Rules
        $lateCutoff = '08:00:00';          // 08:01+ = late
        $breakInCutoff = '12:59:00';       // 13:00+ = late break in
        $undertimeCutoff = '16:00:00';     // <16:00 = undertime

        // Windows (for auto-detect)
        // You can adjust these if needed, but these are safe defaults:
        $breakOutStart = '11:00:00';
        $breakOutEnd   = '12:30:00';

        $breakInStart  = '12:00:00';
        $breakInEnd    = '13:30:00';

        $timeOutStart  = '15:00:00'; // allow early-out detection, still marks undertime if <16:00
        $timeOutEnd    = '23:59:59';

        $filled = null;

        /**
         * Detection order:
         * 1) Time In (if empty)
         * 2) Break Out (if within break-out window and empty)
         * 3) Break In (if within break-in window and empty AND break_out exists)
         * 4) Time Out (if within time-out window and empty)
         *
         * If employee missed Break Out but scanned during Break In window:
         * - We fill Break Out first if it’s still empty and current time is near noon.
         * If Break Out exists already, we fill Break In.
         */

        // 1) TIME IN
        if (is_null($row->time_in_at)) {
            $row->time_in_at = $now;
            $row->is_late = ($timeStr > $lateCutoff);
            $filled = 'TIME_IN';
        }
        // 2) BREAK OUT
        elseif (is_null($row->break_out_at) && $this->betweenTime($timeStr, $breakOutStart, $breakOutEnd)) {
            $row->break_out_at = $now;
            $filled = 'BREAK_OUT';
        }
        // 3) BREAK IN
        elseif ($this->betweenTime($timeStr, $breakInStart, $breakInEnd)) {
            if (is_null($row->break_out_at)) {
                // Auto-fix: if break out was missed, set break out first (at current scan time)
                $row->break_out_at = $now;
                $filled = 'BREAK_OUT';
            } elseif (is_null($row->break_in_at)) {
                $row->break_in_at = $now;
                $row->is_late_break_in = ($timeStr > $breakInCutoff);
                $filled = 'BREAK_IN';
            }
        }
        // 4) TIME OUT
        elseif (is_null($row->time_out_at) && $this->betweenTime($timeStr, $timeOutStart, $timeOutEnd)) {
            $row->time_out_at = $now;
            $row->is_undertime = ($timeStr < $undertimeCutoff);
            $filled = 'TIME_OUT';
        }

        if ($filled === null) {
            // Nothing to fill = duplicate / already complete or scanned outside expected windows
            return response()->json([
                'ok' => true,
                'duplicate' => true,
                'message' => 'No log updated (maybe already complete for today, or scanned outside expected time windows).',
            ]);
        }

        $row->save();

        return response()->json([
            'ok' => true,
            'duplicate' => false,
            'filled' => $filled,
            'message' => $this->prettyFilledMessage($filled),
        ]);
    }

    /**
     * Time Attendance Report Page
     * GET /time/report?date=YYYY-MM-DD&office=&q=
     */
    public function report(Request $request)
    {
        $tz = config('app.timezone', 'Asia/Manila');

        $date = $request->query('date', Carbon::now($tz)->toDateString());
        $office = trim((string) $request->query('office', ''));
        $q = trim((string) $request->query('q', ''));

        $query = TimeAttendance::query()
            ->with(['employee:id,full_name,office_name,employee_code'])
            ->where('log_date', $date);

        if ($office !== '') {
            $query->whereHas('employee', function ($qq) use ($office) {
                $qq->where('office_name', $office);
            });
        }

        if ($q !== '') {
            $query->whereHas('employee', function ($qq) use ($q) {
                $qq->where('full_name', 'like', '%' . $q . '%');
            });
        }

        $rows = $query
            ->orderBy(Employee::select('office_name')->whereColumn('employees.id', 'time_attendances.employee_id'))
            ->orderBy(Employee::select('full_name')->whereColumn('employees.id', 'time_attendances.employee_id'))
            ->get();

        // Office list for filter dropdown
        $offices = Employee::query()
            ->select('office_name')
            ->whereNotNull('office_name')
            ->distinct()
            ->orderBy('office_name')
            ->pluck('office_name');

        return view('time_attendance.report', [
            'date' => $date,
            'office' => $office,
            'q' => $q,
            'offices' => $offices,
            'rows' => $rows,
        ]);
    }

    /* ---------------- Helpers ---------------- */

    private function betweenTime(string $t, string $start, string $end): bool
    {
        return ($t >= $start && $t <= $end);
    }

    private function prettyFilledMessage(string $filled): string
    {
        return match ($filled) {
            'TIME_IN' => 'Time In saved.',
            'BREAK_OUT' => 'Break Out saved.',
            'BREAK_IN' => 'Break In saved.',
            'TIME_OUT' => 'Time Out saved.',
            default => 'Saved.',
        };
    }
}