<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boat_email_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->nullable()->constrained('boat_bookings')->restrictOnDelete();
            $table->foreignId('provider_id')->nullable()->constrained('providers')->restrictOnDelete();
            $table->string('recipient_type');
            $table->string('recipient_email');
            $table->foreignId('template_id')->constrained('email_templates')->restrictOnDelete();
            $table->string('locale', 5);
            $table->string('deduplication_key')->unique();
            $table->timestampTz('scheduled_at');
            $table->timestampTz('sent_at')->nullable();
            $table->string('status');
            $table->integer('attempt_count')->default(0);
            $table->string('external_message_id')->nullable();
            $table->text('failure_reason')->nullable();
            $table->timestampsTz();
            $table->index('booking_id');
            $table->index('provider_id');
            $table->index('template_id');
            $table->index(['status', 'scheduled_at']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE boat_email_notifications ADD CONSTRAINT boat_email_notifications_status_check CHECK (status IN ('queued', 'sending', 'sent', 'failed', 'cancelled'))");
            DB::statement('ALTER TABLE boat_email_notifications ADD CONSTRAINT boat_email_notifications_attempt_count_check CHECK (attempt_count >= 0)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('boat_email_notifications');
    }
};
