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
        Schema::create('status_plants', function (Blueprint $table) {
            $table->id();
            $table->integer('soil_moisture');
            $table->integer('light_intensity');
            $table->boolean('is_online')->default(0);
            $table->timestamp('last_update')->nullable();
            $table->integer('water_intensity')->nullable();
            $table->boolean('pump_on')->default(0);
            $table->integer('duration')->nullable();

        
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
        Schema::dropIfExists('status_plants');
    }
};
