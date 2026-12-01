<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_number')->unique();
            $table->foreignId('provider_id')->constrained('providers');
            $table->foreignId('boat_id')->constrained('boats');
            $table->foreignId('trip_id')->constrained('trips');
            $table->date('date');
            $table->time('time');
            $table->decimal('total_amount', 10, 2)->comment('Total amount');
            $table->decimal('online_deposit', 10, 2)->comment('Online deposit');
            $table->decimal('balance_to_pay', 10, 2)->comment('Payable on board');
            $table->timestamps();
        });

        Schema::create('booking_contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->foreignId('passenger_category_id')->constrained('passenger_categories'); // Adult, Child, Infant
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email');
            $table->string('telephone');
            $table->string('referral_source')->nullable(); // How did you hear about us
            $table->string('street_house_number');
            $table->string('postal_code_city');
            $table->string('country');
            $table->text('special_requests')->nullable();
            $table->boolean('newsletter_consent')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_contacts');
        Schema::dropIfExists('bookings');
    }
};
