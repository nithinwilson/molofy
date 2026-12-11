<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boat_category_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('experience_category_id')->constrained('boat_experience_categories')->restrictOnDelete();
            $table->foreignId('season_id')->nullable()->constrained('boat_experience_seasons')->restrictOnDelete();
            $table->string('period_type')->comment('season: for the season, month: for the month, week: for the week, day: for the day');
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('price', 12, 2);
            $table->char('currency', 3)->default('EUR');
            $table->timestampsTz();
            $table->index('season_id');
            $table->index(['experience_category_id', 'start_date', 'end_date'], 'boat_category_prices_lookup_index');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE boat_category_prices ADD CONSTRAINT boat_category_prices_period_type_check CHECK (period_type IN ('season', 'month', 'week', 'day'))");
            DB::statement('ALTER TABLE boat_category_prices ADD CONSTRAINT boat_category_prices_dates_check CHECK (start_date <= end_date)');
            DB::statement('ALTER TABLE boat_category_prices ADD CONSTRAINT boat_category_prices_price_check CHECK (price >= 0)');
            DB::statement("ALTER TABLE boat_category_prices ADD CONSTRAINT boat_category_prices_no_overlap EXCLUDE USING gist (experience_category_id WITH =, period_type WITH =, daterange(start_date, end_date, '[]') WITH &&)");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('boat_category_prices');
    }
};
