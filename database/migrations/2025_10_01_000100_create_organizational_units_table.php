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
        Schema::create('organizational_units', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignUuid('organization_id')->constrained('organizations', 'uuid')->cascadeOnDelete();

            // Parent UUID only (NO FK yet)
            $table->uuid('parent_id')->nullable();

            $table->string('type');
            $table->string('name');
            $table->string('code')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // ✅ ADD SELF FK AFTER TABLE CREATION
        Schema::table('organizational_units', function (Blueprint $table) {
            $table->foreign('parent_id')->references('uuid')->on('organizational_units')->cascadeOnDelete();
        });

        // Schema::dropIfExists('organizational_units');
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organizational_units');
    }
};
