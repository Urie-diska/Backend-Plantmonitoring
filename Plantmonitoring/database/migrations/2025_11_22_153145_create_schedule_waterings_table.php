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
        Schema::create('schedule_waterings', function (Blueprint $table) {
            $table->id();
            $table->time('time');
            $table->json('days')->nullable();
            $table->boolean('is_everyday')->default(false);
            $table->foreignId('plant_type_id')
              ->constrained('type_plants')        
              ->onDelete('cascade'); 
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedule_waterings');
    }
};
