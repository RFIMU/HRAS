<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('time_attendances', function (Blueprint $table) {
            $table->string('photo_in')->after('time_in_at')->nullable();
            $table->string('photo_break_out')->after('break_out_at')->nullable();
            $table->string('photo_break_in')->after('break_in_at')->nullable();
            $table->string('photo_out')->after('time_out_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('time_attendances', function (Blueprint $table) {
            $table->dropColumn(['photo_in', 'photo_break_out', 'photo_break_in', 'photo_out']);
        });
    }
};
