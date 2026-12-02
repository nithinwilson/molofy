<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boat_types', function (Blueprint $table) {
            $table->id();
            $table->json('name');
            $table->boolean('active')->default(true)->comment('If the type is active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('boat_types');
    }
};
