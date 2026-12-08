<?php

namespace Database\Factories;

use App\Modules\Booking\Models\BoatBooking;
use App\Modules\Experience\Models\BoatDeparture;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;

/**
 * @extends Factory<BoatBooking>
 */
class BoatBookingFactory extends Factory
{
    protected $model = BoatBooking::class;

    public function definition(): array
    {
        $secureToken = Str::random(40);

        return [
            'booking_reference' => 'BK-'.Str::upper(fake()->unique()->bothify('??######')),
            'departure_id' => BoatDeparture::factory(),
            'customer_user_id' => null,
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => fake()->safeEmail(),
            'mobile_number' => fake()->e164PhoneNumber(),
            'locale' => 'de',
            'booking_status' => 'pending_payment',
            'total_amount' => '100.00',
            'deposit_rule_type' => 'percentage',
            'deposit_percentage' => '20.00',
            'deposit_fixed_amount' => null,
            'deposit_amount' => '20.00',
            'balance_amount' => '80.00',
            'currency' => 'EUR',
            'free_cancel_hours' => 24,
            'free_cancel_until' => now()->addMonth()->subDay(),
            'secure_token_hash' => hash('sha256', $secureToken),
            'secure_token_encrypted' => Crypt::encryptString($secureToken),
            'confirmed_at' => null,
            'cancelled_at' => null,
        ];
    }
}
