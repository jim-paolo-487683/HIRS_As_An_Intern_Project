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
        Schema::create('job_posting_applicant', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('job_posting_id')->constrained('job_postings','uuid')->cascadeOnDelete();
            $table->foreignUuid('applicant_id')->constrained('applicants', 'uuid')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_posting_applicant');
    }
};
