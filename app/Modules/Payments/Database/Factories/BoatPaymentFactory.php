<?php

namespace App\Modules\Payments\Database\Factories;

use App\Modules\Booking\Models\BoatBooking;
use App\Modules\Payments\Models\BoatPayment;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<BoatPayment>
 */
class BoatPaymentFactory extends Factory
{
    protected $model = BoatPayment::class;

    public function definition(): array
    {
        return [
            'booking_id' => BoatBooking::factory(),
            'payment_provider' => 'stripe',
            'payment_type' => 'deposit',
            'external_payment_id' => null,
            'external_charge_id' => null,
            'idempotency_key' => (string) Str::uuid(),
            'amount' => '20.00',
            'currency' => 'EUR',
            'status' => 'pending',
            'failure_reason' => null,
            'paid_at' => null,
        ];
    }
}
