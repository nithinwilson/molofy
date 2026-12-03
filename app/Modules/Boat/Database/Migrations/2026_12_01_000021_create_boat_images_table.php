<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boat_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boat_id')->constrained('boats')->cascadeOnDelete();
            $table->string('path')->comment('Image path relative to the public disk');
            $table->json('caption')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_primary')->default(false)->comment('If this is the main image of the boat');

            $table->index(['boat_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('boat_images');
    }
};
