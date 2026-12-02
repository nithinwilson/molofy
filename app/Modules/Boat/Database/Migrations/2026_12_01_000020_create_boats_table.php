<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('provider_id')->constrained('providers');
            $table->foreignId('boat_type_id')->constrained('boat_types');

            $table->json('name');
            $table->json('description')->nullable();
            $table->integer('capacity')->default(0)->comment('Maximum number of passengers allowed on the boat');
            $table->json('languages_onboard');
            $table->boolean('pets_allowed')->default(false);

            $table->boolean('status')->default(true)->comment('If the boat is active');
            $table->timestamps();
        });

        Schema::create('boat_equipment', function (Blueprint $table) {
            $table->foreignId('boat_id')->constrained('boats')->cascadeOnDelete();
            $table->foreignId('equipment_id')->constrained('equipment')->cascadeOnDelete();
            $table->primary(['boat_id', 'equipment_id']);
        });

        Schema::create('boat_experience', function (Blueprint $table) {
            $table->foreignId('boat_id')->constrained('boats')->cascadeOnDelete();
            $table->foreignId('experience_id')->constrained('experiences')->cascadeOnDelete();
            $table->primary(['boat_id', 'experience_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('boat_experience');
        Schema::dropIfExists('boat_equipment');
        Schema::dropIfExists('boats');
    }
};
