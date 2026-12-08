<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boat_experience_itineraries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('experience_id')->constrained('boat_experiences')->cascadeOnDelete();
            $table->jsonb('title');
            $table->unsignedInteger('sort_order');
            $table->timestampsTz();
            $table->unique(['experience_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('boat_experience_itineraries');
    }
};
