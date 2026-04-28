<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tester', function (Blueprint $table) {
            $table->id();
            $table->string('employee_no');
            $table->string('date');
            $table->string('am_in');
            $table->string('am_out');
            $table->string('pm_in');
            $table->string('pm_out');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tester');
    }
};
