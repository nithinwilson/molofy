<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('provider_addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('provider_id')->constrained('providers')->cascadeOnDelete();
            $table->string('address_type');
            $table->string('address_line_1');
            $table->string('address_line_2')->nullable();
            $table->string('city');
            $table->string('postal_code');
            $table->string('state')->nullable();
            $table->char('country_code', 2);
            $table->boolean('is_primary')->default(false);
            $table->timestampsTz();
            $table->index('provider_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('provider_addresses');
    }
};
