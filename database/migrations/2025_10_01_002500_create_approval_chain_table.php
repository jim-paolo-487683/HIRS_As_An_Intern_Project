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
        Schema::create('approval_chains', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignUuid('feature_id')->constrained('features', 'uuid')->cascadeOnDelete();
            $table->foreignUuid('unit_id')->constrained('organizational_units', 'uuid')->cascadeOnDelete();
            $table->longText('description')->nullable();
            $table->integer('is_active')->default(1);
            $table->foreignUuid('created_by')->constrained('users', 'uuid')->cascadeOnDelete();
            $table->foreignUuid('updated_by')->constrained('users', 'uuid')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('approval_steps', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignUuid('approval_chain_id')->constrained('approval_chains', 'uuid')->cascadeOnDelete();
            $table->foreignUuid('role_id')->constrained('roles', 'uuid')->cascadeOnDelete();
            $table->integer('level');
            $table->timestamps();
        });
        // Schema::dropIfExists('approval_steps');
        // Schema::dropIfExists('approval_chains');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('approval_steps');
        Schema::dropIfExists('approval_chains');
    }
};
