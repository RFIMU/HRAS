<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            // If you don't have these columns yet, add them:
            if (!Schema::hasColumn('attendances', 'ceremony_type')) {
                $table->string('ceremony_type')->nullable()->after('employee_code'); // 'FLAG_RAISING' | 'FLAG_LOWERING'
            }
            if (!Schema::hasColumn('attendances', 'status')) {
                $table->string('status')->default('PRESENT')->after('type'); // PRESENT / ...
            }
            if (!Schema::hasColumn('attendances', 'scan_date')) {
                $table->date('scan_date')->nullable()->after('status'); // Y-m-d
            }
            if (!Schema::hasColumn('attendances', 'scan_time')) {
                $table->time('scan_time')->nullable()->after('scan_date'); // H:i:s
            }

            // Prevent duplicates:
            // one record per employee per ceremony per day
            $table->unique(['employee_id', 'ceremony_type', 'scan_date'], 'att_unique_employee_ceremony_day');
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropUnique('att_unique_employee_ceremony_day');
            // optionally drop added columns if you want
        });
    }
};
