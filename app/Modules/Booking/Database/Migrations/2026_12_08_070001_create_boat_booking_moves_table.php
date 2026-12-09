<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boat_booking_moves', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('boat_bookings')->restrictOnDelete();
            $table->foreignId('old_departure_id')->constrained('boat_departures')->restrictOnDelete();
            $table->foreignId('new_departure_id')->constrained('boat_departures')->restrictOnDelete();
            $table->integer('seat_count');
            $table->text('reason');
            $table->foreignId('moved_by')->constrained('users')->restrictOnDelete();
            $table->timestampsTz();
            $table->index('booking_id');
            $table->index('old_departure_id');
            $table->index('new_departure_id');
            $table->index('moved_by');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE boat_booking_moves ADD CONSTRAINT boat_booking_moves_departures_check CHECK (old_departure_id <> new_departure_id)');
            DB::statement('ALTER TABLE boat_booking_moves ADD CONSTRAINT boat_booking_moves_seat_count_check CHECK (seat_count > 0)');
            DB::statement("ALTER TABLE boat_booking_moves ADD CONSTRAINT boat_booking_moves_reason_check CHECK (btrim(reason) <> '')");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('boat_booking_moves');
    }
};
