<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boat_amenities', function (Blueprint $table) {
            $table->foreignId('boat_id')->constrained('boats')->cascadeOnDelete();
            $table->foreignId('amenity_id')->constrained('boat_amenities_catalog')->cascadeOnDelete();
            $table->primary(['boat_id', 'amenity_id']);
            $table->index('amenity_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('boat_amenities');
    }
};
