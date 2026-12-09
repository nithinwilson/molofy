<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->foreignId('provider_id')->nullable()->constrained('providers')->restrictOnDelete();
            $table->string('actor_type');
            $table->string('entity_type');
            $table->bigInteger('entity_id');
            $table->string('action');
            $table->jsonb('old_values')->nullable();
            $table->jsonb('new_values')->nullable();
            $table->text('reason')->nullable();
            $table->timestampsTz();
            $table->index('user_id');
            $table->index('provider_id');
            $table->index(['entity_type', 'entity_id', 'created_at'], 'audit_logs_entity_created_index');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE audit_logs ADD CONSTRAINT audit_logs_actor_type_check CHECK (actor_type IN ('admin', 'provider', 'system', 'guest'))");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
