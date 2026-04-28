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
        Schema::create('overtime_requests', function (Blueprint $table) {

            $table->id();
            $table->uuid('uuid')->unique();
            $table->uuid('employee_id');
            $table->foreign('employee_id')->references('uuid')->on('employees')->cascadeOnDelete();
            $table->date('ot_date');
            $table->time('time_from');
            $table->time('time_to');
            $table->decimal('hours', 5, 2)->nullable(); // optional precompute
            $table->text('reason')->nullable();
            $table->string('status')->default('pending');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

         //Schema::dropIfExists('overtime_requests');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('overtime_requests');
    }
};
