<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boat_deposit_settings', function (Blueprint $table) {
            $table->id();
            $table->string('scope_type')->comment('Deposit scope type: global: for the global, boat: for the boat, experience: for the experience');
            $table->foreignId('boat_id')->nullable()->constrained('boats')->restrictOnDelete();
            $table->foreignId('experience_id')->nullable()->constrained('boat_experiences')->restrictOnDelete();
            $table->string('rule_type')->default('percentage');
            $table->decimal('percentage', 5, 2)->nullable();
            $table->decimal('fixed_amount', 12, 2)->nullable();
            $table->timestampTz('effective_from');
            $table->timestampTz('effective_to')->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestampsTz();
            $table->index('boat_id');
            $table->index('experience_id');
            $table->index('updated_by');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE boat_deposit_settings ADD CONSTRAINT boat_deposit_settings_target_check CHECK (NOT (boat_id IS NOT NULL AND experience_id IS NOT NULL))');
            DB::statement("ALTER TABLE boat_deposit_settings ADD CONSTRAINT boat_deposit_settings_rule_check CHECK ((rule_type = 'percentage' AND percentage IS NOT NULL AND percentage BETWEEN 0 AND 100 AND fixed_amount IS NULL) OR (rule_type = 'fixed_per_seat' AND fixed_amount IS NOT NULL AND fixed_amount >= 0 AND percentage IS NULL))");
            DB::statement('ALTER TABLE boat_deposit_settings ADD CONSTRAINT boat_deposit_settings_interval_check CHECK (effective_to IS NULL OR effective_from < effective_to)');
            DB::statement("ALTER TABLE boat_deposit_settings ADD CONSTRAINT boat_deposit_settings_no_overlap EXCLUDE USING gist ((COALESCE(boat_id, 0)) WITH =, (COALESCE(experience_id, 0)) WITH =, tstzrange(effective_from, effective_to, '[)') WITH &&)");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('boat_deposit_settings');
    }
};
