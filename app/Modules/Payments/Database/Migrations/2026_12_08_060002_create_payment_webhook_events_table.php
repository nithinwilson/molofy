<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_webhook_events', function (Blueprint $table) {
            $table->id();
            $table->string('payment_provider');
            $table->string('external_event_id');
            $table->string('event_type');
            $table->string('processing_status');
            $table->timestampTz('received_at');
            $table->timestampTz('processed_at')->nullable();
            $table->text('failure_reason')->nullable();
            $table->timestampsTz();
            $table->unique(['payment_provider', 'external_event_id'], 'payment_webhook_events_provider_external_unique');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE payment_webhook_events ADD CONSTRAINT payment_webhook_events_status_check CHECK (processing_status IN ('received', 'processing', 'processed', 'failed'))");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_webhook_events');
    }
};
