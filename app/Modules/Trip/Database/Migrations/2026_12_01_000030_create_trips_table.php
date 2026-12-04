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
        Schema::create('trips', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boat_id')->constrained('boats');

            $table->json('title');
            $table->json('subtitle')->nullable();
            $table->json('description')->nullable();
            $table->json('itenary')->nullable();

            $table->string('trip_type');
            $table->string('duration_label');
            $table->json('languages_onboard');

            $table->foreignId('departure_location_id')->constrained('locations');
            $table->string('meeting_point');
            $table->json('meeting_point_details')->nullable();

            $table->json('included_services')->nullable();
            $table->json('not_included_services')->nullable();
            $table->json('requirements')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trips');
    }
};
