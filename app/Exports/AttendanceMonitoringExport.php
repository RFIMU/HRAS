<?php

namespace App\Exports;

use App\Models\Employee;
use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;

use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class AttendanceMonitoringExport implements FromView, ShouldAutoSize, WithEvents
{
    public function __construct(
        public string $date,
        public string $ceremony,
        public ?string $office,
        public ?string $q
    ) {}

    public function view(): View
    {
        $tz = config('app.timezone', 'Asia/Manila');

        $employeesQuery = Employee::query()->orderBy('office_name')->orderBy('full_name');

        if ($this->office) {
            $employeesQuery->where('office_name', $this->office);
        }
        if ($this->q) {
            $employeesQuery->where('full_name', 'like', "%{$this->q}%");
        }

        $employees = $employeesQuery->get();
        $grouped = $employees->groupBy('office_name');

        $rows = Attendance::with('employee')
            ->where('scan_date', $this->date)
            ->where('ceremony_type', $this->ceremony)
            ->get();

        $attendanceMap = [];
        foreach ($rows as $row) {
            $attendanceMap[$row->employee_id] = [
                'status' => $row->status ?? 'PRESENT',
                'remarks' => $row->remarks ?? '',
                'scan_time' => $row->scan_time,
                'timestamp' => $row->scanned_at
                    ? Carbon::parse($row->scanned_at)->timezone($tz)->format('Y-m-d H:i:s')
                    : null,
            ];
        }

        $ceremonyLabel = $this->ceremony === 'FLAG_LOWERING'
            ? 'FLAG LOWERING CEREMONY'
            : 'FLAG RAISING CEREMONY';

        return view('attendance.monitor_excel', [
            'date' => $this->date,
            'ceremony' => $this->ceremony,
            'ceremonyLabel' => $ceremonyLabel,
            'grouped' => $grouped,
            'attendanceMap' => $attendanceMap,
        ]);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                // Page setup
                $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
                $sheet->getPageSetup()->setFitToWidth(1);
                $sheet->getPageSetup()->setFitToHeight(0);

                // Highest range
                $highestRow = $sheet->getHighestRow();
                $highestCol = $sheet->getHighestColumn();
                $rangeAll = "A1:{$highestCol}{$highestRow}";

                // ✅ Apply wrap + vertical center to the USED RANGE (safe for all versions)
                $sheet->getStyle($rangeAll)->getAlignment()->setWrapText(true);
                $sheet->getStyle($rangeAll)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

                // Borders
                $sheet->getStyle($rangeAll)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

                // Title styles
                $sheet->getStyle("A1:F3")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("A1")->getFont()->setBold(true)->setSize(16);
                $sheet->getStyle("A2")->getFont()->setBold(true)->setSize(11);
                $sheet->getStyle("A3")->getFont()->setBold(true)->setSize(11);

                // Legend blocks (A5:A8)
                $legendMap = [
                    5 => 'FF92D050', // Present
                    6 => 'FFFFC000', // Pending
                    7 => 'FFFF0000', // Did Not Attend
                    8 => 'FFF4B084', // On Leave
                ];
                foreach ($legendMap as $row => $color) {
                    $sheet->getStyle("A{$row}")
                        ->getFill()
                        ->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()
                        ->setARGB($color);
                }

                // Header row (Row 10)
                $sheet->getStyle("A10:F10")->getFont()->setBold(true);
                $sheet->getStyle("A10:F10")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("A10:F10")->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()
                    ->setARGB('FFBDD7EE');

                // Color attendance column based on value (column C)
                for ($r = 11; $r <= $highestRow; $r++) {
                    $val = trim((string) $sheet->getCell("C{$r}")->getValue());
                    if ($val === '') continue;

                    $u = strtoupper($val);

                    $color = null;
                    if ($u === 'PRESENT') $color = 'FF92D050';
                    if ($u === 'PENDING DA CLEARANCE') $color = 'FFFFC000';
                    if ($u === 'DID NOT ATTEND') $color = 'FFFF0000';
                    if ($u === 'ON LEAVE') $color = 'FFF4B084';

                    if ($color) {
                        $sheet->getStyle("C{$r}")->getFill()
                            ->setFillType(Fill::FILL_SOLID)
                            ->getStartColor()
                            ->setARGB($color);

                        $sheet->getStyle("C{$r}")->getFont()->setBold(true);
                        $sheet->getStyle("C{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    }
                }

                // Column widths
                $sheet->getColumnDimension('A')->setWidth(35); // Office
                $sheet->getColumnDimension('B')->setWidth(35); // Name
                $sheet->getColumnDimension('C')->setWidth(18); // Attendance
                $sheet->getColumnDimension('D')->setWidth(12); // Scan Time
                $sheet->getColumnDimension('E')->setWidth(22); // Timestamp
                $sheet->getColumnDimension('F')->setWidth(30); // Remarks
            },
        ];
    }
}
