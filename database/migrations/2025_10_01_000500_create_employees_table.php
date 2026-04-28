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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('employee_id')->unique()->nullable(); //The "Business Key"

            // Relationships
            //  employee to remain if the shift is deleted:
            $table->foreignUuid('shift_id')
                ->nullable()
                ->constrained('shifts', 'uuid')
                ->nullOnDelete();

            // Personal Information
            $table->string('first_name');
            $table->string('nick_name')->nullable();
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->string('suffix')->nullable();
            $table->date('date_of_birth');
            $table->text('address');
            $table->string('email')->nullable();
            $table->string('contact_number')->nullable();
            $table->string('civil_status')->nullable();
            $table->string('blood_type')->nullable();
            $table->integer('height')->nullable();
            $table->integer('weight')->nullable();
            $table->string('gender')->nullable();
            $table->string('religion')->nullable();

            // Employment Information
            $table->date('hire_date');
            $table->enum('status', [
                'active',
                'resigned',
                'terminated',
                'on_leave',
                'awol',
                'suspended',
                'archived' 
            ])->default('active');            
            // Emergency Information
            $table->string('emergency_name')->nullable();
            $table->string('emergency_relation')->nullable();
            $table->string('emergency_contact')->nullable();
            $table->text('emergency_address')->nullable();

            // Background Information
            $table->string('spouse_name')->nullable();
            $table->string('spouse_contact')->nullable();
            $table->text('spouse_address')->nullable();
            $table->string('father_name')->nullable();
            $table->string('father_contact')->nullable();
            $table->text('father_address')->nullable();
            $table->string('mother_name')->nullable();
            $table->string('mother_contact')->nullable();
            $table->text('mother_address')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
