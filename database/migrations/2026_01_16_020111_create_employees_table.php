<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
   public function up(): void
{
    Schema::create('employees', function (Blueprint $table) {
        $table->id();

        $table->uuid('employee_code')->unique();   // for QR code
        $table->string('full_name');
        $table->string('office_name');
        $table->string('image_path')->nullable();  // employee photo
        $table->string('qr_code_path')->nullable(); // saved QR image

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('employees');
    }
};
