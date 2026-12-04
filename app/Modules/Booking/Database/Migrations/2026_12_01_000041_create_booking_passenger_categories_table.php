<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Passenger categories for a booking.
     */
    public function up(): void
    {
        Schema::create('booking_passenger_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boat_booking_id')->constrained('boat_bookings');
            $table->foreignId('passenger_category_id')->constrained('passenger_categories')->comment('Adult, Child, Infant');
            $table->integer('booked_count')->default(0);
            $table->integer('cancelled_count')->default(0);
            $table->decimal('booking_amount', 12, 2);
            $table->decimal('refund_amount', 12, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Drop the booking passenger categories table.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_passenger_categories');
    }
};
