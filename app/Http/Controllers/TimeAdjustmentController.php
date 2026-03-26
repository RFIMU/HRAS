<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TimeAdjustment;
use Carbon\Carbon;

class TimeAdjustmentController extends Controller
{
    public function timeAdjustment(Request $request)
    {
        $adjustments = TimeAdjustment::all()->keyBy('emp_status');

        return view('attendance.time_adjustment', compact('adjustments'));
    }



    public function update(Request $request)
    {
        $request->validate([
            'emp_status' => 'required|string',
            'time_in'    => 'nullable',
            'time_out'   => 'nullable',
            'break_out'  => 'nullable',
            'break_in'   => 'nullable',
        ]);

        $totalMinutes = 0;

        if ($request->time_in && $request->break_out) {
            $totalMinutes += Carbon::parse($request->time_in)->diffInMinutes(Carbon::parse($request->break_out));
        }

        if ($request->break_in && $request->time_out) {
            $totalMinutes += Carbon::parse($request->break_in)->diffInMinutes(Carbon::parse($request->time_out));
        }

        $hours = floor($totalMinutes / 60);
        $minutes = $totalMinutes % 60;
        $renderedDisplay = sprintf('%02d:%02d', $hours, $minutes);

        TimeAdjustment::updateOrCreate(
            ['emp_status' => $request->emp_status],
            [
                'time_in'       => $request->time_in,
                'break_out'     => $request->break_out,
                'break_in'      => $request->break_in,
                'time_out'      => $request->time_out,
                'time_rendered' => $renderedDisplay,
            ]
        );

        return response()->json(['success' => true, 'total' => $renderedDisplay]);
    }
}
