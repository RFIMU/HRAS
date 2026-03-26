<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('time_attendances', function (Blueprint $table) {
            $table->id();

            // Link to employees
            $table->foreignId('employee_id')
                ->constrained('employees')
                ->cascadeOnDelete();

            $table->string('employee_code')->index();

            // The work day
            $table->date('log_date')->index();

            // Store full timestamps (more accurate than time only)
            $table->dateTime('time_in_at')->nullable();
            $table->dateTime('break_out_at')->nullable();
            $table->dateTime('break_in_at')->nullable();
            $table->dateTime('time_out_at')->nullable();

            // Flags (computed at time of logging)
            $table->boolean('is_late')->default(false);            // Time In beyond 08:00
            $table->boolean('is_late_break_in')->default(false);   // Break In beyond 12:59
            $table->boolean('is_undertime')->default(false);       // Time Out before 16:00

            // Optional notes
            $table->string('remarks')->nullable();

            $table->timestamps();

            // One row per employee per day
            $table->unique(['employee_id', 'log_date'], 'uniq_timeatt_employee_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('time_attendances');
    }
};