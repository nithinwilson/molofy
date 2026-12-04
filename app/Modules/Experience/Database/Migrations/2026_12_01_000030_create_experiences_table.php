<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Available tour dates of a boat.
     */
    public function up(): void
    {
        Schema::create('experiences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boat_id')->constrained('boats');

            $table->jsonb('title');
            $table->jsonb('subtitle')->nullable();
            $table->jsonb('description')->nullable();
            $table->jsonb('itenary')->nullable();

            $table->string('experience_type');
            $table->string('duration_label');
            $table->jsonb('languages_onboard');

            $table->foreignId('departure_location_id')->constrained('locations');
            $table->string('general_departure_area')->nullable();
            $table->string('meeting_point');
            $table->jsonb('meeting_point_details')->nullable();

            $table->jsonb('included_services')->nullable();
            $table->jsonb('not_included_services')->nullable();
            $table->jsonb('requirements')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('experiences');
    }
};
