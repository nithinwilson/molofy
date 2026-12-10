<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boat_cancellation_settings', function (Blueprint $table) {
            $table->id();
            $table->string('scope_type')->comment('Deposit scope type: global: for the global, boat: for the boat, experience: for the experience');
            $table->foreignId('boat_id')->nullable()->constrained('boats')->restrictOnDelete();
            $table->foreignId('experience_id')->nullable()->constrained('boat_experiences')->restrictOnDelete();
            $table->integer('free_cancellation_hours')->default(24);
            $table->timestampTz('effective_from');
            $table->timestampTz('effective_to')->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestampsTz();
            $table->index('updated_by');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE boat_cancellation_settings ADD CONSTRAINT boat_cancellation_settings_hours_check CHECK (free_cancellation_hours >= 0)');
            DB::statement('ALTER TABLE boat_cancellation_settings ADD CONSTRAINT boat_cancellation_settings_interval_check CHECK (effective_to IS NULL OR effective_from < effective_to)');
            DB::statement("ALTER TABLE boat_cancellation_settings ADD CONSTRAINT boat_cancellation_settings_no_overlap EXCLUDE USING gist (tstzrange(effective_from, effective_to, '[)') WITH &&)");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('boat_cancellation_settings');
    }
};
