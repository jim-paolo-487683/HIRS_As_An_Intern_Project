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
        Schema::create('documents', function (Blueprint $table) {
            $table->uuid('uuid')->primary(); // Consistent with your pattern
            // Explicitly linking to 'uuid' on the employees table
            $table->foreignUuid('employee_id')
                ->constrained('employees', 'uuid')
                ->cascadeOnDelete();

            $table->string('category'); 
            // Simplified File Data
            $table->string('name'); // The original filename
            $table->string('size'); // File size in bytes
            $table->string('type'); // Mime type (e.g. application/pdf)
            $table->string('path');
          

            
            $table->timestamps();
            $table->softDeletes(); // Crucial for permanent 201 records
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
