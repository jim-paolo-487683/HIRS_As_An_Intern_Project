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
        Schema::create('salary_grades', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();


            $table->foreignUuid('organization_id')
                ->constrained('organizations', 'uuid')
                ->restrictOnDelete();

            // Salary Grade Details
            $table->string('name'); // e.g., "Grade 15", "Senior Level"
            // The Salary Range
            $table->decimal('min_salary', 12, 2)->default(0); // The Floor
            $table->decimal('mid_salary', 12, 2)->nullable(); // The Market Mid-point
            $table->decimal('max_salary', 12, 2)->default(0); // The Ceiling
            $table->char('currency', 3)->default('PHP');


            $table->timestamps();
            $table->softDeletes();

        });

       // Schema::dropIfExists('salary_grades');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salary_grades');
    }
};
