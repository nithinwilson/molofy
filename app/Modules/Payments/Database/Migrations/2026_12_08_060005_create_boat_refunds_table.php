<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boat_refunds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained('boat_payments')->restrictOnDelete();
            $table->foreignId('cancellation_id')->nullable()->constrained('boat_booking_cancellations')->restrictOnDelete();
            $table->string('external_refund_id')->nullable()->unique();
            $table->string('idempotency_key')->unique();
            $table->decimal('amount', 12, 2);
            $table->text('reason');
            $table->string('status');
            $table->foreignId('initiated_by')->constrained('users')->restrictOnDelete();
            $table->timestampTz('refunded_at')->nullable();
            $table->timestampsTz();
            $table->index(['payment_id', 'status']);
            $table->index('cancellation_id');
            $table->index('initiated_by');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE boat_refunds ADD CONSTRAINT boat_refunds_status_check CHECK (status IN ('pending', 'succeeded', 'failed', 'cancelled'))");
            DB::statement('ALTER TABLE boat_refunds ADD CONSTRAINT boat_refunds_amount_check CHECK (amount > 0)');
            DB::statement("ALTER TABLE boat_refunds ADD CONSTRAINT boat_refunds_reason_check CHECK (btrim(reason) <> '')");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('boat_refunds');
    }
};
