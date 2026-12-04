<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Track every manual availability adjustment.
     */
    public function up(): void
    {
        Schema::create('departure_inventory_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('departure_inventory_id')->constrained('departure_inventory');

            $table->integer('previous_capacity');
            $table->integer('new_capacity');
            $table->text('reason');
            $table->foreignId('changed_by')->constrained('users');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('departure_inventory_logs');
    }
};
