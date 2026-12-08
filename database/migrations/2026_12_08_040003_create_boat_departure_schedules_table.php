<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boat_departure_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('experience_id')->constrained('boat_experiences')->restrictOnDelete();
            $table->foreignId('season_id')->nullable()->constrained('boat_experience_seasons')->restrictOnDelete();
            $table->jsonb('days_of_week');
            $table->time('departure_time');
            $table->time('return_time');
            $table->integer('default_seat_limit');
            $table->date('valid_from');
            $table->date('valid_to');
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();
            $table->index('experience_id');
            $table->index('season_id');
        });

        DB::statement('ALTER TABLE boat_departure_schedules ADD CONSTRAINT boat_departure_schedules_seat_limit_check CHECK (default_seat_limit >= 0)');
        DB::statement('ALTER TABLE boat_departure_schedules ADD CONSTRAINT boat_departure_schedules_dates_check CHECK (valid_from <= valid_to)');
    }

    public function down(): void
    {
        Schema::dropIfExists('boat_departure_schedules');
    }
};
