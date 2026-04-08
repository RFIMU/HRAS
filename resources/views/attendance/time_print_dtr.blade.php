{{-- resources/views/attendance/time_print_dtr.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DTR Print - {{ $employee->full_name }} - {{ $monthLabel }}</title>

    <style>
        @page { size: A4; margin: 10mm; }
        body { font-family: Arial, Helvetica, sans-serif; color: #000; }
        .page { width: 100%; }
        .two-copies { display: grid; grid-template-columns: 1fr 1fr; gap: 14mm; }

        .form {
            border: 1px solid #111;
            padding: 8mm;
            box-sizing: border-box;
            min-height: 250mm;
        }

        .center { text-align: center; }
        .title { font-weight: 700; font-size: 12px; letter-spacing: .3px; }
        .subtitle { font-weight: 700; font-size: 14px; margin-top: 2mm; }
        .row { display: flex; gap: 8mm; margin-top: 4mm; font-size: 12px; }
        .row .col { flex: 1; }
        .line { border-bottom: 1px solid #111; display: inline-block; min-width: 60mm; height: 14px; vertical-align: bottom; }
        .line.small { min-width: 35mm; }
        .line.medium { min-width: 45mm; }

        table { width: 100%; border-collapse: collapse; margin-top: 6mm; font-size: 11px; }
        th, td { border: 1px solid #111; padding: 4px 3px; text-align: center; }
        th { font-weight: 700; }
        .left { text-align: left; }

        .footer { margin-top: 8mm; font-size: 11px; }
        .sigline { border-bottom: 1px solid #111; display: inline-block; min-width: 70mm; height: 14px; vertical-align: bottom; }
        .note { font-size: 10px; margin-top: 3mm; }

        .print-actions { margin: 0 0 8mm 0; display: flex; justify-content: space-between; align-items: center; }
        .btn {
            padding: 8px 12px; border-radius: 8px; border: 1px solid #111;
            background: #fff; cursor: pointer; font-weight: 700;
        }

        @media print {
            .print-actions { display: none; }
        }
    </style>
</head>
<body>
    <div class="print-actions">
        <div style="font-weight:700;">DTR (CSC Form No. 48) - {{ $employee->full_name }} - {{ $monthLabel }}</div>
        <button class="btn" onclick="window.print()">Print</button>
    </div>

    <div class="page two-copies">
        @for($copy=1; $copy<=2; $copy++)
            <div class="form">
                <div class="center title">CIVIL SERVICE FORM NO. 48</div>
                <div class="center subtitle">DAILY TIME RECORD</div>

                <div class="row">
                    <div class="col left">
                        <b>Name:</b>
                        <span class="line">{{ $employee->full_name }}</span>
                    </div>
                </div>

                <div class="row">
                    <div class="col left">
                        <b>For the Month of:</b>
                        <span class="line medium">{{ $monthLabel }}</span>
                    </div>
                    <div class="col left">
                        <b>Official Hour for Arrival and Departure:</b>
                        <span class="line small"></span>
                    </div>
                </div>

                <div class="row" style="margin-top:2mm;">
                    <div class="col left"><b>A.M</b> <span class="line small"></span></div>
                    <div class="col left"><b>P.M</b> <span class="line small"></span></div>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th rowspan="2" style="width: 8%;">DAY</th>
                            <th colspan="2">A.M</th>
                            <th colspan="2">P.M</th>
                            <th colspan="2">Under Time</th>
                        </tr>
                        <tr>
                            <th style="width: 14%;">Arrival</th>
                            <th style="width: 14%;">Dep</th>
                            <th style="width: 14%;">Arrival</th>
                            <th style="width: 14%;">Dep</th>
                            <th style="width: 10%;">Hrs.</th>
                            <th style="width: 10%;">Mins.</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($days as $d)
                            <tr>
                                <td>{{ $d['day'] }}</td>
                                <td>{{ $d['valid'] ? $d['am_arrival'] : '' }}</td>
                                <td>{{ $d['valid'] ? $d['am_dep'] : '' }}</td>
                                <td>{{ $d['valid'] ? $d['pm_arrival'] : '' }}</td>
                                <td>{{ $d['valid'] ? $d['pm_dep'] : '' }}</td>
                                {{-- <td>{{ $d['valid'] ? $d['ut_h'] : '' }}</td>
                                <td>{{ $d['valid'] ? $d['ut_m'] : '' }}</td> --}}
                                <td></td>
                                <td></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="footer">
                    <div>
                        I certify on my honor that the above is a true and correct report of the hours of work performed,
                        record of which was made daily at the time of arrival and departure from office.
                    </div>

                    <div style="margin-top:7mm;">
                        <div><b>Signature:</b> <span class="sigline"></span></div>
                    </div>

                    <div style="margin-top:7mm;">
                        <div class="left"><b>Verified as to prescribed office hours</b></div>
                        <div style="margin-top:4mm;">
                            <div><b>Signature:</b> <span class="sigline"></span></div>
                            <div class="note">Officer-in-Charge</div>
                        </div>
                    </div>
                </div>
            </div>
        @endfor
    </div>
</body>
</html>