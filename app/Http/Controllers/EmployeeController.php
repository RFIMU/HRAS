<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Picqer\Barcode\BarcodeGeneratorPNG;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::latest()->get();
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name'          => 'required|string|max:255',
            'office_name'        => 'required|string|max:255',
            'employment_status'  => 'required|in:PERMANENT,JO,COS', // ✅ NEW
            'image'              => 'nullable|image|max:2048',
        ]);

        $employeeCode = $this->generateEmployeeCode();

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('employees', 'public');
        }

        $employee = Employee::create([
            'full_name'          => $validated['full_name'],
            'office_name'        => $validated['office_name'],
            'employment_status'  => $validated['employment_status'], // ✅ NEW
            'employee_code'      => $employeeCode,
            'image_path'         => $imagePath,
        ]);

        // ✅ Generate BARCODE image using employee_code
        $barcodePath = $this->generateBarcodeImage($employee->employee_code);

        // IMPORTANT: keep using qr_code_path column to avoid breaking DB now
        $employee->qr_code_path = $barcodePath;
        $employee->save();

        if ($request->expectsJson()) {
            return response()->json($this->employeeJson($employee));
        }

        return redirect()->route('employees.index')->with('success', 'Employee added successfully.');
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'full_name'          => 'required|string|max:255',
            'office_name'        => 'required|string|max:255',
            'employment_status'  => 'required|in:PERMANENT,JO,COS', // ✅ NEW
            'image'              => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($employee->image_path && Storage::disk('public')->exists($employee->image_path)) {
                Storage::disk('public')->delete($employee->image_path);
            }
            $employee->image_path = $request->file('image')->store('employees', 'public');
        }

        $employee->full_name = $validated['full_name'];
        $employee->office_name = $validated['office_name'];
        $employee->employment_status = $validated['employment_status']; // ✅ NEW
        $employee->save();

        if ($request->expectsJson()) {
            return response()->json($this->employeeJson($employee));
        }

        return redirect()->route('employees.index')->with('success', 'Employee updated successfully.');
    }

    public function destroy(Employee $employee)
    {
        if ($employee->image_path && Storage::disk('public')->exists($employee->image_path)) {
            Storage::disk('public')->delete($employee->image_path);
        }
        if ($employee->qr_code_path && Storage::disk('public')->exists($employee->qr_code_path)) {
            Storage::disk('public')->delete($employee->qr_code_path);
        }

        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'Employee deleted.');
    }

    private function generateEmployeeCode(): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $chunk = function () use ($alphabet) {
            $out = '';
            for ($i = 0; $i < 7; $i++) $out .= $alphabet[random_int(0, strlen($alphabet) - 1)];
            return $out;
        };

        do {
            $code = 'BFARXI-' . $chunk();
        } while (Employee::where('employee_code', $code)->exists());

        return $code;
    }

    private function generateBarcodeImage(string $text): string
    {
        $generator = new BarcodeGeneratorPNG();

        // CODE_128 works with most barcode scanners
        $pngBinary = $generator->getBarcode($text, $generator::TYPE_CODE_128, 3, 80);

        $dir = 'qrcodes'; // keep folder name to avoid breaking paths
        $filename = 'barcode_' . $text . '_' . time() . '.png';
        $path = $dir . '/' . $filename;

        Storage::disk('public')->put($path, $pngBinary);

        return $path;
    }

    private function employeeJson(Employee $employee): array
    {
        $photoUrl = $employee->image_path ? asset('storage/' . $employee->image_path) : '';
        $barcodeUrl = $employee->qr_code_path ? asset('storage/' . $employee->qr_code_path) : '';

        return [
            'id'                 => $employee->id,
            'full_name'          => $employee->full_name,
            'office_name'        => $employee->office_name,
            'employment_status'  => $employee->employment_status, // ✅ NEW
            'employee_code'      => $employee->employee_code,
            'photo_url'          => $photoUrl,
            'qr_url'             => $barcodeUrl, // keep key name so your JS doesn’t break
            'created_label'      => optional($employee->created_at)->format('M d, Y') ?? '',
        ];
    }
}