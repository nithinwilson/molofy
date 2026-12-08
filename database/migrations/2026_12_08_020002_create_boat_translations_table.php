<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boat_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boat_id')->constrained('boats')->cascadeOnDelete();
            $table->string('locale', 5);
            $table->text('description');
            $table->string('boat_type_label');
            $table->string('general_departure_area');
            $table->text('meeting_instructions');
            $table->timestampsTz();
            $table->unique(['boat_id', 'locale']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('boat_translations');
    }
};
