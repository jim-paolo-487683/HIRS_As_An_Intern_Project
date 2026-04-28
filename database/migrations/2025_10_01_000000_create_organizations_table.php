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
        Schema::create('organizations', function (Blueprint $table) {
            // Internal Primary Key (Fast for database indexing)
            $table->id();

            // External Identifier (Secure for URLs and API)
            $table->uuid('uuid')->unique();

            $table->string('name');

            // Added unique() to prevent duplicate business codes
            $table->string('code')->unique();

            // Simplified status: only two possible states
            $table->integer('is_active')->default(1);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organizations');
    }
};
