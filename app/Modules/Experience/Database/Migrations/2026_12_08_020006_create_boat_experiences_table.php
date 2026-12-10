<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boat_experiences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boat_id')->constrained('boats')->restrictOnDelete();
            $table->string('internal_code')->unique();
            $table->string('slug')->unique();
            $table->jsonb('title');
            $table->jsonb('short_description');
            $table->jsonb('description');
            $table->jsonb('participation_requirements')->nullable();
            $table->jsonb('practical_arrival_information')->nullable();
            $table->jsonb('meta_title')->nullable();
            $table->jsonb('meta_description')->nullable();
            $table->string('booking_type')->default('seat_based');
            $table->foreignId('experience_type_id')->constrained('boat_experience_types')->restrictOnDelete();
            $table->integer('duration_minutes');
            $table->time('default_departure_time')->nullable();
            $table->time('default_return_time')->nullable();
            $table->integer('min_tickets')->default(1);
            $table->integer('max_tickets')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestampsTz();
            $table->index('boat_id');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE boat_experiences ADD CONSTRAINT boat_experiences_booking_type_check CHECK (booking_type = 'seat_based')");
            DB::statement('ALTER TABLE boat_experiences ADD CONSTRAINT boat_experiences_duration_check CHECK (duration_minutes > 0)');
            DB::statement('ALTER TABLE boat_experiences ADD CONSTRAINT boat_experiences_ticket_limits_check CHECK (min_tickets > 0 AND (max_tickets IS NULL OR max_tickets >= min_tickets))');
            DB::statement('ALTER TABLE boat_experiences ADD CONSTRAINT boat_experiences_sort_order_check CHECK (sort_order >= 0)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('boat_experiences');
    }
};
