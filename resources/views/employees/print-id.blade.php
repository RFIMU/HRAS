<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Print Employee ID - {{ $employee->full_name }}</title>
    <style>
        @page { size: 58.8mm 86mm; margin: 0; }
        body { margin: 0; padding: 0; font-family: Arial, sans-serif; }

        .card {
            width: 58.8mm;
            height: 86mm;
            box-sizing: border-box;
            border: 1px solid #ddd;
            display: flex;
            flex-direction: column;
        }

        .top {
            padding: 4mm 4mm 2mm 4mm;
            text-align: center;
        }

        .photo {
            width: 22mm;
            height: 22mm;
            border-radius: 50%;
            object-fit: cover;
            border: 1px solid #ccc;
        }

        .name {
            font-weight: bold;
            font-size: 10pt;
            margin-top: 2mm;
            line-height: 1.1;
        }

        .office {
            font-size: 8.5pt;
            margin-top: 1mm;
            color: #333;
        }

        .middle {
            margin-top: 2mm;
            padding: 0 4mm;
            text-align: center;
        }

        .barcode-box {
            border: 1px solid #ccc;
            border-radius: 3mm;
            padding: 2mm;
            display: inline-block;
            background: #fff;
        }

        .barcode {
            width: 46mm;
            height: 18mm;
            object-fit: contain;
        }

        .code {
            font-family: monospace;
            font-size: 7pt;
            margin-top: 1.5mm;
            word-break: break-all;
        }

        .bottom {
            margin-top: auto;
            padding: 2mm 4mm 3mm 4mm;
            text-align: center;
            font-size: 7pt;
            color: #666;
        }

        @media print {
            .card { border: none; }
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="top">
            @if($photoUrl)
                <img class="photo" src="{{ $photoUrl }}" alt="Photo">
            @else
                <div class="photo" style="display:inline-block;background:#eee;"></div>
            @endif

            <div class="name">{{ $employee->full_name }}</div>
            <div class="office">{{ $employee->office_name }}</div>
        </div>

        <div class="middle">
            @if($barcodeUrl)
                <div class="barcode-box">
                    <img class="barcode" src="{{ $barcodeUrl }}" alt="Barcode">
                </div>
            @endif
            <div class="code">{{ $employee->employee_code }}</div>
        </div>

        <div class="bottom">
            Employee ID • Attendance Barcode
        </div>
    </div>

    <script>
        window.onload = function () {
            setTimeout(() => {
                window.print();
                setTimeout(() => window.close(), 150);
            }, 400);
        };
    </script>
</body>
</html>
