<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            // drop old type column (enum or small varchar)
            if (Schema::hasColumn('attendances', 'type')) {
                $table->dropColumn('type');
            }
        });

        Schema::table('attendances', function (Blueprint $table) {
            // re-add as string (adjust after employee_code if you want)
            $table->string('type', 20)->default('SCAN')->after('employee_code');
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            if (Schema::hasColumn('attendances', 'type')) {
                $table->dropColumn('type');
            }
        });

        Schema::table('attendances', function (Blueprint $table) {
            // rollback type as string too (safe fallback)
            $table->string('type', 20)->default('IN')->after('employee_code');
        });
    }
};
