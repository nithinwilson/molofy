<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boat_departures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('experience_id')->constrained('boat_experiences')->restrictOnDelete();
            $table->foreignId('boat_id')->constrained('boats')->restrictOnDelete();
            $table->timestampTz('departure_at');
            $table->timestampTz('return_at');
            $table->integer('physical_capacity');
            $table->integer('seat_limit');
            $table->string('status')->default('open');
            $table->text('closure_reason')->nullable();
            $table->timestampTz('closed_at')->nullable();
            $table->timestampsTz();
            $table->unique(['experience_id', 'departure_at']);
            $table->index(['boat_id', 'departure_at', 'return_at'], 'boat_departures_boat_time_index');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE boat_departures ADD CONSTRAINT boat_departures_status_check CHECK (status IN ('open', 'closed', 'cancelled'))");
            DB::statement("ALTER TABLE boat_departures ADD CONSTRAINT boat_departures_closed_at_check CHECK ((status = 'closed' AND closed_at IS NOT NULL) OR (status = 'open' AND closed_at IS NULL) OR (status = 'cancelled'))");
            DB::statement('ALTER TABLE boat_departures ADD CONSTRAINT boat_departures_time_check CHECK (return_at > departure_at)');
            DB::statement('ALTER TABLE boat_departures ADD CONSTRAINT boat_departures_capacity_check CHECK (physical_capacity > 0 AND seat_limit >= 0 AND seat_limit <= physical_capacity)');
            DB::statement("ALTER TABLE boat_departures ADD CONSTRAINT boat_departures_no_overlap EXCLUDE USING gist (boat_id WITH =, tstzrange(departure_at, return_at, '[)') WITH &&) WHERE (status <> 'cancelled')");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('boat_departures');
    }
};
