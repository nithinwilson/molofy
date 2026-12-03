<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Passenger prices for a trip.
     */
    public function up(): void
    {
        Schema::create('trip_passenger_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trip_id')->constrained('trips')->cascadeOnDelete();
            $table->foreignId('passenger_category_id')->constrained('passenger_categories')->comment('Adult, Child, Infant');
            $table->decimal('price', 10, 3)->comment('Price per passenger');
            $table->decimal('seasonal_price', 10, 3)->comment('Seasonal price amount');
            $table->decimal('total_price', 10, 3)->comment('Total trip price per passenger including seasonal price');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trip_passenger_prices');
    }
};
