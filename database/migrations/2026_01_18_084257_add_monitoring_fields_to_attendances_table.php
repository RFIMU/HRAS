<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            // Add only if not existing (safe for re-run attempts in dev)
            if (!Schema::hasColumn('attendances', 'employee_code')) {
                $table->string('employee_code')->nullable()->after('employee_id');
            }

            if (!Schema::hasColumn('attendances', 'ceremony_type')) {
                $table->string('ceremony_type')->nullable()->after('type');
            }

            if (!Schema::hasColumn('attendances', 'status')) {
                $table->string('status')->nullable()->after('ceremony_type');
            }

            if (!Schema::hasColumn('attendances', 'remarks')) {
                $table->string('remarks', 255)->nullable()->after('status');
            }

            if (!Schema::hasColumn('attendances', 'scan_date')) {
                $table->date('scan_date')->nullable()->after('remarks');
            }

            if (!Schema::hasColumn('attendances', 'scan_time')) {
                $table->time('scan_time')->nullable()->after('scan_date');
            }

            // Helpful indexes for fast monitor lookups
            $table->index(['scan_date', 'ceremony_type']);
            $table->index(['employee_id', 'scan_date', 'ceremony_type']);
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            // Drop indexes first
            $table->dropIndex(['scan_date', 'ceremony_type']);
            $table->dropIndex(['employee_id', 'scan_date', 'ceremony_type']);

            // Drop columns if exist
            if (Schema::hasColumn('attendances', 'scan_time')) $table->dropColumn('scan_time');
            if (Schema::hasColumn('attendances', 'scan_date')) $table->dropColumn('scan_date');
            if (Schema::hasColumn('attendances', 'remarks')) $table->dropColumn('remarks');
            if (Schema::hasColumn('attendances', 'status')) $table->dropColumn('status');
            if (Schema::hasColumn('attendances', 'ceremony_type')) $table->dropColumn('ceremony_type');
            if (Schema::hasColumn('attendances', 'employee_code')) $table->dropColumn('employee_code');
        });
    }
};
