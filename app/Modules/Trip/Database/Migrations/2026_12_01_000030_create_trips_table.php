<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Available tour dates of a boat.
     */
    public function up(): void
    {
        Schema::create('trips', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boat_id')->constrained('boats')->cascadeOnDelete();

            $table->json('name');
            $table->json('description')->nullable();
            $table->date('from_date');
            $table->date('to_date');
            $table->time('from_time');
            $table->time('to_time');

            $table->integer('capacity')->comment('Maximum number of passengers allowed on the trip');
            $table->string('status')->default('scheduled')->comment('scheduled, completed, cancelled');

            $table->date('canceled_date')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trips');
    }
};
