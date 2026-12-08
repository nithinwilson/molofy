<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boat_experience_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('experience_id')->constrained('boat_experiences')->cascadeOnDelete();
            $table->string('locale', 5);
            $table->string('title');
            $table->text('short_description');
            $table->text('description');
            $table->text('itinerary')->nullable();
            $table->text('included_services')->nullable();
            $table->text('what_to_bring')->nullable();
            $table->text('participation_requirements')->nullable();
            $table->text('practical_arrival_information')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->timestampsTz();
            $table->unique(['experience_id', 'locale']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('boat_experience_translations');
    }
};
