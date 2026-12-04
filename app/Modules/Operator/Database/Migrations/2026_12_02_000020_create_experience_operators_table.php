<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('experience_operators', function (Blueprint $table) {
            $table->id();
            $table->foreignId('experience_id')->constrained('experiences');
            $table->foreignId('operator_id')->constrained('users');
            $table->boolean('active')->default(true)->comment('If the operator is active for the experience');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('experience_operators');
    }
};
