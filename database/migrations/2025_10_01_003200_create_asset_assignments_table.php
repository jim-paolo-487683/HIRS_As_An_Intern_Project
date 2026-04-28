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
        Schema::create('asset_assignments', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();

           
            $table->foreignUuid('asset_id')
                ->constrained('assets', 'uuid')
                ->cascadeOnDelete();

            $table->foreignUuid('employee_id')
                ->constrained('employees', 'uuid')
                ->cascadeOnDelete();

            $table->foreignUuid('position_id')
                ->nullable()
                ->constrained('positions', 'uuid')
                ->nullOnDelete();

            $table->date('assigned_at'); 
            $table->date('returned_at')->nullable(); // Remains null until the item is cleared

            // 3. Accountability & Condition
            // Tracking the state of the asset before and after usage
            $table->string('condition_out')->default('good'); 
            $table->string('condition_in')->nullable();


            $table->foreignUuid('issuer_id')
                ->nullable() // In case the user is deleted
                ->constrained('users', 'uuid')
                ->onDelete('set null'); // Keep the record, just clear the link
            $table->text('remarks')->nullable();    
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_assignments');
    }
};
