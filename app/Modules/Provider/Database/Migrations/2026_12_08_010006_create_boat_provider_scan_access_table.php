<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boat_provider_scan_access', function (Blueprint $table) {
            $table->id();
            $table->foreignId('provider_id')->unique()->constrained('providers')->restrictOnDelete();
            $table->string('scan_token_hash', 64)->unique();
            $table->text('scan_token_encrypted');
            $table->string('pin_hash');
            $table->boolean('is_active')->default(true);
            $table->integer('credential_version')->default(1);
            $table->timestampTz('renewed_at')->nullable();
            $table->foreignId('renewed_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestampsTz();
            $table->index('renewed_by');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE boat_provider_scan_access ADD CONSTRAINT boat_provider_scan_access_credential_version_check CHECK (credential_version > 0)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('boat_provider_scan_access');
    }
};
