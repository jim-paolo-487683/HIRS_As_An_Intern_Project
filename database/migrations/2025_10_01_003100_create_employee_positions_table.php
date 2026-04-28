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
        Schema::create('employee_positions', function (Blueprint $table) {
            // 1. Identification
            $table->uuid('uuid')->primary(); // Use UUID as the primary key
            // Links to your Employees table
            $table->foreignUuid('employee_id')
                ->constrained('employees', 'uuid')
                ->cascadeOnDelete();

            // Links to your Positions table
            $table->foreignUuid('position_id')
                ->constrained('positions', 'uuid')
                ->cascadeOnDelete();

           
            $table->foreignUuid('salary_grade_id')
                ->nullable() 
                ->constrained('salary_grades', 'uuid');

            $table->decimal('salary', 15, 2)->default(0);
            $table->enum('salary_mode', ['monthly', 'quincena', 'daily', 'hourly',])
                ->default('monthly');
         
         
            $table->decimal('hazard_pay', 15, 2)->default(0);
            $table->decimal('transpo_allowance', 15, 2)->default(0);
            $table->string('employment_status')->nullable(); // Full-time, Part-time
            $table->boolean('is_primary')->default(false);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_positions');
    }
};
