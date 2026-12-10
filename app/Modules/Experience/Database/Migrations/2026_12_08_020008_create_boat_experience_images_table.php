<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boat_experience_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('experience_id')->constrained('boat_experiences')->cascadeOnDelete();
            $table->string('file_path');
            $table->jsonb('alt_text');
            $table->boolean('is_primary')->default(false);
            $table->boolean('is_public')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestampsTz();
            $table->index('experience_id');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE boat_experience_images ADD CONSTRAINT boat_experience_images_sort_order_check CHECK (sort_order >= 0)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('boat_experience_images');
    }
};
