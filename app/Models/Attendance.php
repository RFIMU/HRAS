<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'employee_code',
        'type',
        'ceremony_type',
        'status',
        'scan_date',
        'scan_time',
        'scanned_at',
        'remarks',
    ];

    protected $casts = [
        'scanned_at' => 'datetime',
        'scan_date'  => 'date',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
