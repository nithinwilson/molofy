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
            $table->foreignId('skipper_id')->constrained('users');
            $table->foreignId('boat_type_id')->constrained('boat_types');

            $table->jsonb('name');
            $table->jsonb('description')->nullable();
            $table->jsonb('languages_onboard');
            $table->boolean('pets_allowed')->default(false);

            $table->string('home_port')->nullable();

            $table->decimal('base_price', 10, 2)->default(0);
            $table->string('currency')->default('EUR')->comment('Currency of the base price');

            $table->integer('length')->nullable()->comment('Length of the boat in meters');
            $table->integer('width')->nullable()->comment('Width of the boat in meters');
            $table->integer('cabin')->nullable()->comment('Number of cabins on the boat');
            $table->integer('capacity')->default(0)->comment('Maximum number of passengers allowed on the boat');

            $table->boolean('skipper_included')->default(false);

            $table->boolean('status')->default(true)->comment('If the boat is active');
            $table->decimal('deposit', 10, 2)->default(0)->comment('Deposit or commission percentage for the boat');
            $table->timestamps();
        });

        Schema::create('boat_equipment', function (Blueprint $table) {
            $table->foreignId('boat_id')->constrained('boats');
            $table->foreignId('equipment_id')->constrained('equipment');
            $table->primary(['boat_id', 'equipment_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('boat_equipment');
        Schema::dropIfExists('boats');
    }
};
