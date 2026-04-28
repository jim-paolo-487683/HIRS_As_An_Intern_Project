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
        Schema::create('role_feature_permissions', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('role_id')->constrained('roles', 'uuid')->cascadeOnDelete();
            $table->foreignUuid('feature_id')->constrained('features', 'uuid')->cascadeOnDelete();
            $table->foreignUuid('permission_id')->constrained('permissions', 'uuid')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('role_feature_permissions');
    }
};
