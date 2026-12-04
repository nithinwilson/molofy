<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_issues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boat_booking_id')->nullable()->constrained('boat_bookings')->nullOnDelete();
            $table->foreignId('payment_id')->nullable()->constrained('payments')->nullOnDelete();
            $table->string('stripe_payment_intent_id')->nullable();
            $table->enum('type', ['capacity_conflict', 'late_webhook', 'duplicate_payment', 'other'])->default('other');
            $table->enum('status', ['open', 'resolved'])->default('open');
            $table->enum('resolution', ['refunded', 'rebooked', 'other'])->nullable();
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('resolved_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_issues');
    }
};
