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
        Schema::create('leave_requests', function (Blueprint $table) {

            $table->id();
            $table->uuid('uuid')->unique();
            $table->uuid('employee_id');
            $table->foreign('employee_id')->references('uuid')->on('employees')->cascadeOnDelete();
            $table->foreignUuid('approval_chain_id')->constrained('approval_chains', 'uuid')->cascadeOnDelete();
            $table->foreignUuid('type_of_leave_id')->constrained('type_of_leaves', 'uuid')->cascadeOnDelete();
            $table->foreignUuid('position_id')->constrained('positions', 'uuid')->cascadeOnDelete();
            $table->text('purpose_of_leave')->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->timestamp('date_filed');
            $table->timestamps();
            $table->softDeletes();
        });

        // Schema::dropIfExists('leave_requests');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_requests');
    }
};
