<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Client;
use App\Models\Attendance;
use App\Models\TimeAttendance;
use Carbon\Carbon;

class ClientController extends Controller
{
    public function index()
    {
        $clientId = session('client_id');
        $client = Client::find($clientId);
        if (!$client) {
            return redirect('/client')->with('error', 'Session invalid.');
        }
        $officeName = $client->office;
        $employees = Employee::where('office_name', $officeName)
            ->orderBy('full_name', 'asc')
            ->get();
        return view('client.home', compact('employees', 'officeName'));
    }

    public function timeReport(Request $request)
    {
        try {
            $clientId = session('client_id');
            $client = Client::find($clientId);

            if (!$client) {
                return redirect('/client')->with('error', 'Session invalid.');
            }

            $office = $client->office;
            $tz = config('app.timezone', 'Asia/Manila');

            $date = $request->input('date', now()->timezone($tz)->format('Y-m-d'));
            $month = Carbon::parse($date)->format('Y-m');

            $q = $request->input('q');
            $employment_status = $request->input('employment_status');

            $query = TimeAttendance::with('employee');

            if ($date) {
                $query->whereDate('log_date', $date);
            }

            $query->whereHas('employee', function ($sub) use ($office) {
                $sub->where('office_name', $office);
            });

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

            return view('client.time-report', compact(
                'records',
                'date',
                'month',
                'office',
                'q',
                'employment_status'
            ));

        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }


    public function timePrintDtr(Request $request)
    {
        $tz = config('app.timezone', 'Asia/Manila');

        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'month' => 'required|date_format:Y-m',
        ]);

        $clientId = session('client_id');
        $client = Client::findOrFail($clientId);

        $employee = Employee::where('id', $request->employee_id)
            ->where('office_name', $client->office)
            ->firstOrFail();

        $month = $request->month;
        $start = Carbon::createFromFormat('Y-m', $month, $tz)->startOfMonth();
        $end = Carbon::createFromFormat('Y-m', $month, $tz)->endOfMonth();

        $rows = TimeAttendance::where('employee_id', $employee->id)
            ->whereBetween('log_date', [$start->toDateString(), $end->toDateString()])
            ->get()
            ->keyBy(function ($r) {
                return Carbon::parse($r->log_date)->format('j');
            });

        $days = [];
        for ($d = 1; $d <= 31; $d++) {
            $inMonth = ($d <= (int) $start->daysInMonth);
            $rec = $rows->get((string) $d);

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

        return view('client.time-print-dtr', compact('employee', 'month', 'monthLabel', 'days'));
    }


    public function deleteTimeRecord(Request $request, $id)
    {
        $record = TimeAttendance::findOrFail($id);
        $type = $request->input('type');

        if ($type == 'in') {
            $record->update(['time_in_at' => null, 'photo_in' => null, 'is_late' => false]);
        } elseif ($type == 'break_out') {
            $record->update(['break_out_at' => null, 'photo_break_out' => null]);
        } elseif ($type == 'break_in') {
            $record->update(['break_in_at' => null, 'photo_break_in' => null, 'is_late_break_in' => false]);
        } elseif ($type == 'out') {
            $record->update(['time_out_at' => null, 'photo_out' => null, 'is_undertime' => false]);
        }

        return back()->with('success', 'Record cleared successfully.');
    }
}