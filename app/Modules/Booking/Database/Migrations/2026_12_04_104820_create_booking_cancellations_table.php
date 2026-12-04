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
        Schema::create('booking_cancellations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boat_booking_id')->unique()->constrained('boat_bookings');
            $table->foreignId('cancelled_by')->constrained('users')->comment('User who cancelled the booking');
            $table->text('reason');
            $table->string('cancellation_type', 30);
            $table->enum('refund_decision', ['full', 'partial', 'none'])->nullable();
            $table->decimal('refund_amount', 12, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_cancellations');
    }
};
