<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TimeAttendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'employee_code',
        'log_date',
        'time_in_at',
        'break_out_at',
        'break_in_at',
        'time_out_at',
        'photo_in',        
        'photo_break_out', 
        'photo_break_in',  
        'photo_out',
        'is_late',
        'is_late_break_in',
        'is_undertime',
        'remarks',
    ];

    protected $casts = [
        'log_date' => 'date',
        'time_in_at' => 'datetime',
        'break_out_at' => 'datetime',
        'break_in_at' => 'datetime',
        'time_out_at' => 'datetime',
        'is_late' => 'boolean',
        'is_late_break_in' => 'boolean',
        'is_undertime' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Helper Methods (for reports formatting)
    |--------------------------------------------------------------------------
    */

    public function getTimeInAttribute()
    {
        return $this->time_in_at?->format('h:i A');
    }

    public function getBreakOutAttribute()
    {
        return $this->break_out_at?->format('h:i A');
    }

    public function getBreakInAttribute()
    {
        return $this->break_in_at?->format('h:i A');
    }

    public function getTimeOutAttribute()
    {
        return $this->time_out_at?->format('h:i A');
    }
}