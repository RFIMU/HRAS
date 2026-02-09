{{-- resources/views/attendance/monitor_excel.blade.php --}}
@php
    $ceremonyTitle = $ceremonyLabel ?? 'FLAG RAISING CEREMONY';
    $dateTitle = \Carbon\Carbon::parse($date)->format('F j, Y');
@endphp

<table>
    {{-- Titles --}}
    <tr>
        <td colspan="6"><b>ATTENDANCE MONITORING</b></td>
    </tr>
    <tr>
        <td colspan="6"><b>{{ $ceremonyTitle }}</b></td>
    </tr>
    <tr>
        <td colspan="6"><b>{{ $dateTitle }} (8:00 AM)</b></td>
    </tr>

    {{-- Spacer --}}
    <tr><td colspan="6"></td></tr>

    {{-- Legend --}}
    <tr>
        <td></td><td>Present</td><td></td><td></td><td></td><td></td>
    </tr>
    <tr>
        <td></td><td>Pending DA Clearance for Rehire to Report for Duty</td><td></td><td></td><td></td><td></td>
    </tr>
    <tr>
        <td></td><td>Did Not Attend Flag Ceremony</td><td></td><td></td><td></td><td></td>
    </tr>
    <tr>
        <td></td><td>On Leave</td><td></td><td></td><td></td><td></td>
    </tr>

    {{-- Spacer --}}
    <tr><td colspan="6"></td></tr>

    {{-- Table header (Row 10 styled in export class) --}}
    <tr>
        <td><b>OFFICE / DIVISION / SECTION / UNIT</b></td>
        <td><b>NAME OF PERSONNEL</b></td>
        <td><b>ATTENDANCE</b></td>
        <td><b>SCAN TIME</b></td>
        <td><b>TIMESTAMP</b></td>
        <td><b>REMARKS</b></td>
    </tr>

    {{-- Body --}}
    @php
        $tz = config('app.timezone', 'Asia/Manila');
    @endphp

    @foreach($grouped as $officeName => $emps)
        @php $rowspan = $emps->count(); @endphp

        @foreach($emps as $index => $emp)
            @php
                $att = $attendanceMap[$emp->id] ?? null;

                $status = $att['status'] ?? 'DID_NOT_ATTEND';
                $remarks = $att['remarks'] ?? '';

                $scanTimeRaw = $att['scan_time'] ?? null;
                $scanTime = $scanTimeRaw ? \Carbon\Carbon::createFromFormat('H:i:s', $scanTimeRaw)->format('h:i A') : '';

                $timestamp = $att['timestamp'] ?? '';

                $label = match($status) {
                    'PRESENT' => 'PRESENT',
                    'PENDING_CLEARANCE' => 'PENDING DA CLEARANCE',
                    'DID_NOT_ATTEND' => 'DID NOT ATTEND',
                    'ON_LEAVE' => 'ON LEAVE',
                    default => strtoupper($status),
                };
            @endphp

            <tr>
                @if($index === 0)
                    <td rowspan="{{ $rowspan }}"><b>{{ strtoupper($officeName) }}</b></td>
                @endif

                <td>{{ strtoupper($emp->full_name) }}</td>
                <td>{{ $label }}</td>
                <td>{{ $scanTime }}</td>
                <td>{{ $timestamp }}</td>
                <td>{{ $remarks }}</td>
            </tr>
        @endforeach
    @endforeach
</table>
