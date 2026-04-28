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
        Schema::create('request_rejections', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            // Polymorphic relation (approvable_type + approvable_id)
            $table->uuidMorphs('rejectable');
            /*
                creates:
                approvable_id CHAR(36)
                approvable_type VARCHAR(255)
                index on both
            */
            $table->foreignUuid('rejected_by')->constrained('users', 'uuid')->cascadeOnDelete();
            $table->text('reason');
            $table->date('rejection_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('request_rejections');
    }
};
