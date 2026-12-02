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
            $table->json('name');
            $table->json('description')->nullable();
            $table->date('tour_date');
            $table->time('from_time');
            $table->time('to_time');
            $table->timestamps();

            $table->unique(['boat_id', 'tour_date', 'from_time'], 'boat_tour_date_time_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trips');
    }
};
