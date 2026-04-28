<?php



use Illuminate\Database\Migrations\Migration;

use Illuminate\Database\Schema\Blueprint;

use Illuminate\Support\Facades\Schema;



return new class extends Migration

{

    public function up(): void

    {

        Schema::create('positions', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignUuid('unit_id')->constrained('organizational_units', 'uuid') ->cascadeOnDelete();
            $table->string('name');
            $table->integer('slots')->default(1); // Standardizing name to plural 'slots'
            $table->boolean('is_fs')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        
    }



    public function down(): void

    {

        Schema::dropIfExists('positions');
    }
};
