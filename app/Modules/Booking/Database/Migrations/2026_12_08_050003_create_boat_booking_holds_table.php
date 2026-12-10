<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boat_booking_holds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('boat_bookings')->restrictOnDelete();
            $table->foreignId('departure_id')->constrained('boat_departures')->restrictOnDelete();
            $table->integer('seat_count');
            $table->timestampTz('expires_at');
            $table->string('status');
            $table->timestampTz('released_at')->nullable();
            $table->timestampsTz();
            $table->index('booking_id');
            $table->index(['departure_id', 'status', 'expires_at'], 'boat_booking_holds_inventory_index');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE boat_booking_holds ADD CONSTRAINT boat_booking_holds_status_check CHECK (status IN ('active', 'converted', 'expired', 'released'))");
            DB::statement('ALTER TABLE boat_booking_holds ADD CONSTRAINT boat_booking_holds_seat_count_check CHECK (seat_count > 0)');
            DB::statement("CREATE UNIQUE INDEX boat_booking_holds_active_booking_unique ON boat_booking_holds (booking_id) WHERE status = 'active'");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('boat_booking_holds');
    }
};
