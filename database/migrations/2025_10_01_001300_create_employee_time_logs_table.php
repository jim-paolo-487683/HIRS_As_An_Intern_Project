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
        // Schema::create('employee_time_logs', function (Blueprint $table) {
        //     $table->id();
        //     $table->uuid()->unique();
        //     $table->foreignUuid('employee_uuid')->constrained('employees', 'uuid')->cascadeOnDelete();
        //     // Date and Schedule Metadata
        //     $table->date('date'); // Date of the time log
        //     $table->tinyInteger('day_of_week'); // 1=Monday to 0=Sunday

        //     // Leave Information
        //     $table->boolean('on_leave');
        //     $table->string('type_of_leave')->nullable();

        //     // Required/Scheduled Times
        //     $table->time('required_am_time_in')->nullable();
        //     $table->time('required_am_time_out')->nullable();
        //     $table->time('required_pm_time_in')->nullable();
        //     $table->time('required_pm_time_out')->nullable();

        //     // Schedule Parameters
        //     $table->unsignedSmallInteger('break_minutes');
        //     $table->unsignedSmallInteger('grace_period_minutes');
        //     $table->double('required_hours_per_day', 4, 2); // E.g., 8.00 or 4.50
        //     $table->boolean('is_rest_day');
        //     $table->boolean('is_flexi');
        //     $table->time('flexi_time_from')->nullable();
        //     $table->time('flexi_time_to')->nullable();
        //     $table->boolean('cross_midnight');

        //     // Actual Time Logs (Clock In/Out)
        //     $table->time('am_time_in')->nullable();
        //     $table->time('am_time_out')->nullable();
        //     $table->time('pm_time_in')->nullable();
        //     $table->time('pm_time_out')->nullable();

        //     $table->timestamps();
        //     $table->softDeletes();
        // });

        Schema::dropIfExists('employee_time_logs');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_time_logs');
    }
};
