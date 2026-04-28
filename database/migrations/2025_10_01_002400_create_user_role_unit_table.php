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
        Schema::create('user_role_unit', function (Blueprint $table) {
            // Links to Users table
            $table->foreignUuid('user_id')
                ->constrained('users', 'uuid')
                ->cascadeOnDelete();

            // Links to Roles table
            $table->foreignUuid('role_id')
                ->constrained('roles', 'uuid')
                ->cascadeOnDelete();
            // Links to Units table
            $table->foreignUuid('unit_id')
                ->constrained('organizational_units', 'uuid')
                ->cascadeOnDelete();


            $table->primary(['user_id', 'role_id', 'unit_id']);
       
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_role_unit');
    }
};
