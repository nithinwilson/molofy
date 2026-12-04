<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('refunds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained('payments');
            $table->decimal('amount', 12, 2)->comment('Amount refunded');
            $table->char('currency', 3)->default('EUR')->comment('Currency of the amount');
            $table->string('reason')->comment('Reason for refund');
            $table->enum('status', ['pending', 'completed', 'failed'])->default('pending');
            $table->string('stripe_refund_id')->nullable()->comment('Stripe refund ID');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('refunds');
    }
};
