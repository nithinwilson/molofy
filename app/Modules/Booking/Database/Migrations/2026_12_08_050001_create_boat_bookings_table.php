<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boat_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_reference')->unique();
            $table->foreignId('departure_id')->constrained('boat_departures')->restrictOnDelete();
            $table->foreignId('customer_user_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email');
            $table->string('mobile_number');
            $table->string('address_line_1')->nullable();
            $table->string('address_line_2')->nullable();
            $table->string('city')->nullable();
            $table->string('postal_code')->nullable();
            $table->char('country_code', 2)->nullable();
            $table->string('referral_source')->nullable();
            $table->text('special_requests')->nullable();
            $table->text('allergies')->nullable();
            $table->string('locale', 5);
            $table->string('booking_status')->default('pending_payment');
            $table->decimal('total_amount', 12, 2);
            $table->string('deposit_rule_type');
            $table->decimal('deposit_percentage', 5, 2)->nullable();
            $table->decimal('deposit_fixed_amount', 12, 2)->nullable();
            $table->decimal('deposit_amount', 12, 2);
            $table->decimal('balance_amount', 12, 2);
            $table->char('currency', 3)->default('EUR');
            $table->integer('free_cancel_hours');
            $table->timestampTz('free_cancel_until');
            $table->string('secure_token_hash', 64)->unique();
            $table->text('secure_token_encrypted');
            $table->timestampTz('confirmed_at')->nullable();
            $table->timestampTz('cancelled_at')->nullable();
            $table->timestampsTz();
            $table->index(['departure_id', 'booking_status']);
            $table->index('customer_user_id');
            $table->index('created_at');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE boat_bookings ADD CONSTRAINT boat_bookings_status_check CHECK (booking_status IN ('pending_payment', 'confirmed', 'partially_cancelled', 'cancelled', 'expired', 'payment_unresolved'))");
            DB::statement("ALTER TABLE boat_bookings ADD CONSTRAINT boat_bookings_deposit_rule_check CHECK ((deposit_rule_type = 'percentage' AND deposit_percentage IS NOT NULL AND deposit_percentage BETWEEN 0 AND 100 AND deposit_fixed_amount IS NULL) OR (deposit_rule_type = 'fixed_per_seat' AND deposit_fixed_amount IS NOT NULL AND deposit_fixed_amount >= 0 AND deposit_percentage IS NULL))");
            DB::statement('ALTER TABLE boat_bookings ADD CONSTRAINT boat_bookings_amounts_check CHECK (total_amount >= 0 AND deposit_amount >= 0 AND balance_amount >= 0 AND deposit_amount + balance_amount = total_amount)');
            DB::statement('ALTER TABLE boat_bookings ADD CONSTRAINT boat_bookings_free_cancel_hours_check CHECK (free_cancel_hours >= 0)');
            DB::statement('CREATE INDEX boat_bookings_email_lower_index ON boat_bookings (LOWER(email))');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('boat_bookings');
    }
};
