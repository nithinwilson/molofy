<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boat_booking_id')->constrained('boat_bookings');
            $table->decimal('amount', 12, 2)->comment('Amount paid');
            $table->char('currency', 3)->default('EUR')->comment('Currency of the amount');
            $table->enum('status', ['pending', 'completed', 'failed'])->default('pending');
            $table->string('stripe_payment_id')->nullable()->comment('Stripe payment ID');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
