<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('CREATE EXTENSION IF NOT EXISTS btree_gist');
        }

        Schema::create('boats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('provider_id')->constrained('providers')->restrictOnDelete();
            $table->jsonb('name');
            $table->foreignId('boat_type_id')->constrained('boat_types')->restrictOnDelete();
            $table->integer('max_capacity');
            $table->integer('online_seat_limit');
            $table->decimal('length_meters', 8, 2)->nullable();
            $table->decimal('width_meters', 8, 2)->nullable();
            $table->integer('cabin_count')->nullable();
            $table->jsonb('home_port');
            $table->jsonb('description');
            $table->jsonb('general_departure_area');
            $table->jsonb('meeting_instructions');
            $table->jsonb('exact_meeting_point');
            $table->decimal('meeting_latitude', 9, 6)->nullable();
            $table->decimal('meeting_longitude', 9, 6)->nullable();
            $table->string('skipper_name');
            $table->string('skipper_phone');
            $table->jsonb('onboard_languages');
            $table->boolean('skipper_included')->nullable();
            $table->boolean('pets_allowed')->nullable();
            $table->string('timezone')->default('Europe/Rome');
            $table->boolean('is_active')->default(true);

            $table->decimal('base_price', 12, 2)->default(0);
            $table->string('currency')->default('EUR')->comment('Currency of the base price');
            $table->decimal('deposit', 12, 2)->default(0)->comment('Deposit or commission percentage for the boat');

            $table->timestampsTz();
            $table->index('provider_id');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE boats ADD CONSTRAINT boats_max_capacity_check CHECK (max_capacity > 0)');
            DB::statement('ALTER TABLE boats ADD CONSTRAINT boats_online_seat_limit_check CHECK (online_seat_limit >= 0 AND online_seat_limit <= max_capacity)');
            DB::statement('ALTER TABLE boats ADD CONSTRAINT boats_dimensions_check CHECK ((length_meters IS NULL OR length_meters > 0) AND (width_meters IS NULL OR width_meters > 0))');
            DB::statement('ALTER TABLE boats ADD CONSTRAINT boats_cabin_count_check CHECK (cabin_count IS NULL OR cabin_count >= 0)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('boats');
    }
};
