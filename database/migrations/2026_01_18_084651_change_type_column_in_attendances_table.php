<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            // If your type is ENUM(IN,OUT) this will convert it to VARCHAR
            $table->string('type', 20)->change();
        });
    }

    public function down(): void
    {
        // Optional: you can revert back manually if needed
        // WARNING: enum change is DB-specific; keeping it simple
        Schema::table('attendances', function (Blueprint $table) {
            $table->string('type', 20)->change();
        });
    }
};
