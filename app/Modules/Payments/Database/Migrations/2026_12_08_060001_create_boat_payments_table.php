<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boat_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('boat_bookings')->restrictOnDelete();
            $table->string('payment_provider')->default('stripe');
            $table->string('payment_type')->default('deposit');
            $table->string('external_payment_id')->nullable();
            $table->string('external_charge_id')->nullable();
            $table->string('idempotency_key')->unique();
            $table->decimal('amount', 12, 2);
            $table->char('currency', 3);
            $table->string('status');
            $table->text('failure_reason')->nullable();
            $table->timestampTz('paid_at')->nullable();
            $table->timestampsTz();
            $table->unique(['payment_provider', 'external_payment_id'], 'boat_payments_provider_external_unique');
            $table->index(['booking_id', 'status']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE boat_payments ADD CONSTRAINT boat_payments_status_check CHECK (status IN ('pending', 'processing', 'succeeded', 'failed', 'cancelled'))");
            DB::statement('ALTER TABLE boat_payments ADD CONSTRAINT boat_payments_amount_check CHECK (amount >= 0)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('boat_payments');
    }
};
