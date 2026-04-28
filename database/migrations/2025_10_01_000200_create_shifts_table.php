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
        Schema::create('shifts', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            // Link to Organization (Shared across all units)
            $table->foreignUuid('organization_id')
                ->constrained('organizations', 'uuid')
                ->restrictOnDelete();

            $table->string('name'); // e.g., "Morning Shift", "Graveyard"
            $table->timestamps();
            $table->softDeletes();
        });
        // Schema::dropIfExists('shifts');
     
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shifts');
    }
};
