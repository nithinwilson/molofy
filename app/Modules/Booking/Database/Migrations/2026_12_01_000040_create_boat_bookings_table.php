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

            $table->decimal('total_amount', 12, 3)->comment('Total amount to pay');
            $table->decimal('online_deposit', 12, 3)->comment('Online deposit');
            $table->decimal('balance_to_pay', 12, 3)->comment('Balance to pay on board');

            $table->date('cancellation_deadline')->nullable();
            $table->date('canceled_date')->nullable();
            $table->text('notes')->nullable();

            $table->foreignId('operator_id')->nullable()->constrained('users');
            $table->timestamp('checked_in_at')->nullable();
            $table->foreignId('checked_in_undone_by')->nullable()->constrained('users')->comment('Administrator who undo a check-in made by mistake');
            $table->timestamp('checked_in_undone_at')->nullable();
            $table->text('checked_in_undone_reason')->nullable();

            $table->timestamp('first_confirmation_sent_at')->nullable();
            $table->timestamp('second_confirmation_sent_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('boat_bookings');
    }
};
