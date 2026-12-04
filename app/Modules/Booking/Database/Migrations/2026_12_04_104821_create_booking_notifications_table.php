<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Email notifications for a booking and their delivery status.
     */
    public function up(): void
    {
        Schema::create('booking_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boat_booking_id')->constrained('boat_bookings');
            $table->string('notification_type', 50);
            $table->string('recipient_email');
            $table->string('language', 5);
            $table->string('status', 30);
            $table->timestampTz('sent_at')->nullable();
            $table->integer('attempts')->default(0);
            $table->text('last_error')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_notifications');
    }
};
