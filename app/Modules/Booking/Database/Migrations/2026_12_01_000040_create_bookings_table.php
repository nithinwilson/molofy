<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boat_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_number')->unique();
            $table->foreignId('boat_id')->constrained('boats');
            $table->foreignId('trip_id')->constrained('trips');
            $table->foreignId('season_id')->nullable()->constrained('seasons')->nullOnDelete()->comment('Season applied to the trip price');
            $table->enum('status', ['pending', 'confirmed', 'onboarded', 'cancelled', 'refunded'])->default('pending');

            $table->date('start_date');
            $table->date('end_date');
            $table->time('start_time');
            $table->time('end_time');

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

            $table->decimal('total_amount', 10, 3)->comment('Total amount to pay');
            $table->decimal('online_deposit', 10, 3)->comment('Online deposit');
            $table->decimal('balance_to_pay', 10, 3)->comment('Balance to pay on board');

            $table->date('canceled_date')->nullable();
            $table->text('notes')->nullable();

            $table->date('refunded_date')->nullable();
            $table->decimal('refunded_amount', 10, 3)->nullable();
            $table->timestamps();
        });

        Schema::create('booking_passenger_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('boat_bookings')->cascadeOnDelete();
            $table->foreignId('passenger_category_id')->constrained('passenger_categories')->comment('Adult, Child, Infant');
            $table->integer('booked_count')->default(0);
            $table->decimal('amount', 10, 3)->comment('Amount per passenger');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_passenger_categories');
        Schema::dropIfExists('boat_bookings');
    }
};
