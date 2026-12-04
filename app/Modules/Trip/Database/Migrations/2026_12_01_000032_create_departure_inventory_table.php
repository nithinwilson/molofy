<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Inventory of a departure.
     */
    public function up(): void
    {
        Schema::create('departure_inventory', function (Blueprint $table) {
            $table->id();
            $table->foreignId('departure_id')->constrained('departures');

            $table->integer('online_capacity')->default(0);
            $table->integer('available_capacity')->default(0);
            $table->integer('sold_count')->default(0);
            $table->integer('held_count')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('departure_inventory');
    }
};
