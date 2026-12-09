<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boat_experience_seasons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('experience_id')->constrained('boat_experiences')->restrictOnDelete();
            $table->string('name');
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();
            $table->index('experience_id');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE boat_experience_seasons ADD CONSTRAINT boat_experience_seasons_dates_check CHECK (start_date <= end_date)');
            DB::statement("ALTER TABLE boat_experience_seasons ADD CONSTRAINT boat_experience_seasons_no_overlap EXCLUDE USING gist (experience_id WITH =, daterange(start_date, end_date, '[]') WITH &&) WHERE (is_active)");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('boat_experience_seasons');
    }
};
