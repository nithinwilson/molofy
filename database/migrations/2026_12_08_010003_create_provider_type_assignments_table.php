<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('provider_type_assignments', function (Blueprint $table) {
            $table->foreignId('provider_id')->constrained('providers')->cascadeOnDelete();
            $table->foreignId('provider_type_id')->constrained('provider_types')->cascadeOnDelete();
            $table->primary(['provider_id', 'provider_type_id']);
            $table->index('provider_type_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('provider_type_assignments');
    }
};
