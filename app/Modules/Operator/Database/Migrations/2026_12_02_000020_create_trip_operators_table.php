<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trip_operators', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trip_id')->constrained('trips');
            $table->foreignId('operator_id')->constrained('users');
            $table->boolean('active')->default(true)->comment('If the operator is active for the trip');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trip_operators');
    }
};
