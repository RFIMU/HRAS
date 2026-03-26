<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TimeAdjustment extends Model
{
    use HasFactory;

    protected $fillable = [
        'emp_status',
        'time_in',
        'break_out',
        'break_in',
        'time_out',
        'time_rendered',
    ];
}
