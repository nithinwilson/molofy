<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boat_experience_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('experience_id')->constrained('boat_experiences')->restrictOnDelete();
            $table->string('code');
            $table->jsonb('name');
            $table->integer('min_age')->nullable();
            $table->integer('max_age')->nullable();
            $table->boolean('consumes_seat')->default(true);
            $table->decimal('base_price', 12, 2);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestampsTz();
            $table->unique(['experience_id', 'code']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE boat_experience_categories ADD CONSTRAINT boat_experience_categories_age_check CHECK ((min_age IS NULL OR min_age >= 0) AND (max_age IS NULL OR max_age >= 0) AND (min_age IS NULL OR max_age IS NULL OR min_age <= max_age))');
            DB::statement('ALTER TABLE boat_experience_categories ADD CONSTRAINT boat_experience_categories_price_check CHECK (base_price >= 0)');
            DB::statement('ALTER TABLE boat_experience_categories ADD CONSTRAINT boat_experience_categories_sort_order_check CHECK (sort_order >= 0)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('boat_experience_categories');
    }
};
