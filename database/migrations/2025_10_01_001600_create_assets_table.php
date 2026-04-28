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
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            // 1. The Multi-Tenant/Distribution Link
            // Essential so you can load assets belonging to a specific position's unit
            $table->foreignUuid('unit_id')->constrained('organizational_units', 'uuid')->cascadeOnDelete();


            // 2. Identification
            $table->string('name'); // e.g., MacBook Pro M3
            $table->string('brand')->nullable(); // e.g., Apple
            $table->string('model_no')->nullable();
            $table->string('serial_no')->unique()->nullable(); // Critical for high-value items
            $table->string('asset_tag')->unique()->nullable(); // Internal tracking ID (barcode)

            // 3. Classification
            $table->string('category'); // e.g., Electronics, PPE, Heavy Machinery

            // 4. Status & Condition
            // 'available', 'assigned', 'damaged', 'under_maintenance', 'disposed'
            $table->enum('status', [
                'available',          // Ready to be issued
                'assigned',           // Currently with an employee
                'under_maintenance',  // Being repaired
                'disposed',           // Thrown away/Sold
                'lost',               // Missing
                'reserved'            // On hold for a new hire
            ])->default('available');
            $table->string('condition')->default('new'); // e.g., New, Good, Fair, Poor

            // 5. Quantity (For bulk items like PPE)
            // If it's a laptop, quantity is 1. If it's gloves, it might be 100.
            $table->integer('quantity')->default(1);

            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
