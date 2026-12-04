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
            $table->foreignId('departure_id')->constrained('departures');
            $table->foreignId('season_id')->nullable()->constrained('seasons')->comment('Season applied to the experience price');
            $table->enum('status', ['pending', 'confirmed', 'onboarded', 'cancelled', 'refunded'])->default('pending');

            $table->decimal('total_amount', 10, 3)->comment('Total amount to pay');
            $table->decimal('online_deposit', 10, 3)->comment('Online deposit');
            $table->decimal('balance_to_pay', 10, 3)->comment('Balance to pay on board');

            $table->date('cancellation_deadline')->nullable();
            $table->date('canceled_date')->nullable();
            $table->text('notes')->nullable();

            $table->foreignId('operator_id')->nullable()->constrained('users');
            $table->timestamp('checked_in_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('boat_bookings');
    }
};
