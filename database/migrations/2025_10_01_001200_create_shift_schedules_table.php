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
        Schema::create('shift_schedules', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->uuid('shift_id'); // <- UUID column
            $table->foreign('shift_id')->references('uuid')->on('shifts')->cascadeOnDelete();
            $table->unsignedTinyInteger('day_of_week')->comment('1=Monday, 0=Sunday');
            $table->time('required_am_time_in')->nullable();
            $table->time('required_am_time_out')->nullable();
            $table->time('required_pm_time_in')->nullable();
            $table->time('required_pm_time_out')->nullable();
            $table->integer('break_minutes')->default(0);
            $table->integer('grace_period_minutes')->default(0);
            $table->decimal('required_hours_per_day', 8, 2);
            $table->boolean('is_rest_day');
            $table->boolean('is_flexi');
            $table->time('flexi_time_from')->nullable();
            $table->time('flexi_time_to')->nullable();
            $table->boolean('cross_midnight');
            $table->timestamps();
            $table->softDeletes();
        });

        // Schema::dropIfExists('shift_schedules');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shift_schedules');
    }
};
