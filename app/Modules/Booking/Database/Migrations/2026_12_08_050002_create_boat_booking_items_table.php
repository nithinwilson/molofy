<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boat_booking_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('boat_bookings')->restrictOnDelete();
            $table->foreignId('experience_category_id')->constrained('boat_experience_categories')->restrictOnDelete();
            $table->string('category_name_snapshot');
            $table->boolean('consumes_seat_snapshot');
            $table->integer('quantity');
            $table->integer('cancelled_quantity')->default(0);
            $table->decimal('unit_price', 12, 2);
            $table->decimal('line_total', 12, 2);
            $table->decimal('deposit_allocated', 12, 2);
            $table->timestampsTz();
            $table->unique(['booking_id', 'experience_category_id']);
            $table->index('experience_category_id');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE boat_booking_items ADD CONSTRAINT boat_booking_items_quantity_check CHECK (quantity > 0 AND cancelled_quantity >= 0 AND cancelled_quantity <= quantity)');
            DB::statement('ALTER TABLE boat_booking_items ADD CONSTRAINT boat_booking_items_amounts_check CHECK (unit_price >= 0 AND line_total >= 0 AND deposit_allocated >= 0 AND line_total = quantity * unit_price)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('boat_booking_items');
    }
};
