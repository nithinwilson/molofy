<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boat_experience_list_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('experience_id')->constrained('boat_experiences')->cascadeOnDelete();
            $table->string('list_type')->comment('included: shown as This is included. bring: shown as You should bring this with you.');
            $table->jsonb('title');
            $table->unsignedInteger('sort_order');
            $table->timestampsTz();
            $table->unique(['experience_id', 'list_type', 'sort_order'], 'boat_experience_list_items_order_unique');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE boat_experience_list_items ADD CONSTRAINT boat_experience_list_items_list_type_check CHECK (list_type IN ('included', 'bring'))");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('boat_experience_list_items');
    }
};
