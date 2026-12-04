<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Contact details for a booking.
     */
    public function up(): void
    {
        Schema::create('booking_contact_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boat_booking_id')->constrained('boat_bookings');
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email');
            $table->string('telephone');
            $table->string('referral_source')->nullable();
            $table->string('street_house_number');
            $table->string('postal_code_city');
            $table->string('country');
            $table->text('special_requests')->nullable();
            $table->boolean('newsletter_consent')->default(false);

            $table->timestamp('terms_accepted_at')->nullable();
            $table->timestamp('privacy_accepted_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Drop the booking contact details table.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_contact_details');
    }
};
