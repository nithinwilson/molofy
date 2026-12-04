<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Passenger prices for an experience.
     */
    public function up(): void
    {
        Schema::create('experience_passenger_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('experience_id')->constrained('experiences');
            $table->foreignId('passenger_category_id')->constrained('passenger_categories')->comment('Adult, Child, Infant');
            $table->foreignId('season_id')->constrained('seasons');
            $table->decimal('price', 10, 3)->comment('Price per passenger');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('experience_passenger_prices');
    }
};
