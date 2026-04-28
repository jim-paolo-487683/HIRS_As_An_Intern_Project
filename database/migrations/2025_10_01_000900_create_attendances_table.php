<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use App\Models\Employee;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Schema::create('attendances', function (Blueprint $table) {
        //     $table->id();
        //     $table->uuid()->unique();
        //     $table->foreignUuid('employee_uuid')->constrained('employees', 'uuid')->cascadeOnDelete();
        //     $table->date('date');
        //     $table->time('time_in');
        //     $table->time('time_out');
        //     $table->decimal('total_hours');
        //     $table->string('status');
        //     $table->integer('late_minutes');
        //     $table->decimal('overtime_hours');
        //     $table->timestamps();
        //     $table->softDeletes();
        // });
        Schema::dropIfExists('attendances');
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
