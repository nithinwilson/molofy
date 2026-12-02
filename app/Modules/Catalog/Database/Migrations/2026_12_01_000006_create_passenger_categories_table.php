<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('passenger_categories', function (Blueprint $table) {
            $table->id();
            $table->json('name');
            $table->unsignedTinyInteger('from_age')->default(0);
            $table->unsignedTinyInteger('to_age')->nullable(); // null = no upper age limit
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('passenger_categories');
    }
};
