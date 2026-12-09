<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boat_booking_cancellation_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cancellation_id')->constrained('boat_booking_cancellations')->restrictOnDelete();
            $table->foreignId('booking_item_id')->constrained('boat_booking_items')->restrictOnDelete();
            $table->integer('cancelled_quantity');
            $table->integer('released_seats');
            $table->decimal('cancelled_amount', 12, 2);
            $table->decimal('cancelled_deposit', 12, 2);
            $table->decimal('cancelled_balance', 12, 2);
            $table->timestampsTz();
            $table->unique(['cancellation_id', 'booking_item_id'], 'boat_booking_cancellation_items_unique');
            $table->index('booking_item_id');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE boat_booking_cancellation_items ADD CONSTRAINT boat_booking_cancellation_items_quantities_check CHECK (cancelled_quantity > 0 AND released_seats >= 0)');
            DB::statement('ALTER TABLE boat_booking_cancellation_items ADD CONSTRAINT boat_booking_cancellation_items_amounts_check CHECK (cancelled_amount >= 0 AND cancelled_deposit >= 0 AND cancelled_balance >= 0 AND cancelled_amount = cancelled_deposit + cancelled_balance)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('boat_booking_cancellation_items');
    }
};
