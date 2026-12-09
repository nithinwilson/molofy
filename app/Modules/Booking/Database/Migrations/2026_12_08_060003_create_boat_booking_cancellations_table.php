<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boat_booking_cancellations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('boat_bookings')->restrictOnDelete();
            $table->string('cancellation_type');
            $table->foreignId('departure_id')->constrained('boat_departures')->restrictOnDelete();
            $table->foreignId('cancelled_by')->constrained('users')->restrictOnDelete();
            $table->string('cancellation_source');
            $table->text('reason');
            $table->boolean('within_free_period');
            $table->decimal('cancelled_amount', 12, 2);
            $table->decimal('cancelled_deposit', 12, 2);
            $table->decimal('cancelled_balance', 12, 2);
            $table->decimal('refundable_amount', 12, 2);
            $table->string('idempotency_key')->unique();
            $table->timestampTz('seats_released_at');
            $table->timestampsTz();
            $table->unique(['booking_id', 'cancellation_type'], 'boat_booking_cancellations_type_unique');
            $table->index('departure_id');
            $table->index('cancelled_by');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE boat_booking_cancellations ADD CONSTRAINT boat_booking_cancellations_type_check CHECK (cancellation_type IN ('partial', 'full'))");
            DB::statement("ALTER TABLE boat_booking_cancellations ADD CONSTRAINT boat_booking_cancellations_source_check CHECK (cancellation_source IN ('guest', 'provider', 'weather', 'no_show', 'other'))");
            DB::statement("ALTER TABLE boat_booking_cancellations ADD CONSTRAINT boat_booking_cancellations_reason_check CHECK (btrim(reason) <> '')");
            DB::statement('ALTER TABLE boat_booking_cancellations ADD CONSTRAINT boat_booking_cancellations_amounts_check CHECK (cancelled_amount >= 0 AND cancelled_deposit >= 0 AND cancelled_balance >= 0 AND refundable_amount >= 0 AND cancelled_amount = cancelled_deposit + cancelled_balance AND refundable_amount <= cancelled_deposit)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('boat_booking_cancellations');
    }
};
