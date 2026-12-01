<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Available tour dates of a boat
    public function up(): void
    {
        Schema::create('trips', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boat_id')->constrained('boats')->cascadeOnDelete();
            $table->date('tour_date');
            $table->time('time');
            $table->timestamps();

            $table->unique(['boat_id', 'tour_date', 'time'], 'boat_tour_date_time_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trips');
    }
};
