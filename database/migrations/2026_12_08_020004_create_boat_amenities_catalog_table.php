<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boat_amenities_catalog', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->jsonb('name_translations');
            $table->string('icon')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('boat_amenities_catalog');
    }
};
