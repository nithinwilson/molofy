<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boat_booking_check_ins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('boat_bookings')->restrictOnDelete();
            $table->foreignId('departure_id')->constrained('boat_departures')->restrictOnDelete();
            $table->foreignId('provider_id')->constrained('providers')->restrictOnDelete();
            $table->foreignId('checked_in_by_user_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('scan_method');
            $table->integer('guest_count');
            $table->integer('seat_count');
            $table->timestampTz('checked_in_at');
            $table->timestampTz('undone_at')->nullable();
            $table->foreignId('undone_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->text('undo_reason')->nullable();
            $table->timestampsTz();
            $table->index(['departure_id', 'undone_at']);
            $table->index('provider_id');
            $table->index('checked_in_by_user_id');
            $table->index('undone_by');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE boat_booking_check_ins ADD CONSTRAINT boat_booking_check_ins_scan_method_check CHECK (scan_method IN ('qr', 'manual'))");
            DB::statement('ALTER TABLE boat_booking_check_ins ADD CONSTRAINT boat_booking_check_ins_counts_check CHECK (guest_count >= 0 AND seat_count >= 0)');
            DB::statement("ALTER TABLE boat_booking_check_ins ADD CONSTRAINT boat_booking_check_ins_undo_check CHECK ((undone_at IS NULL AND undone_by IS NULL AND undo_reason IS NULL) OR (undone_at IS NOT NULL AND undone_by IS NOT NULL AND undo_reason IS NOT NULL AND btrim(undo_reason) <> ''))");
            DB::statement('CREATE UNIQUE INDEX boat_booking_check_ins_active_booking_unique ON boat_booking_check_ins (booking_id) WHERE undone_at IS NULL');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('boat_booking_check_ins');
    }
};
