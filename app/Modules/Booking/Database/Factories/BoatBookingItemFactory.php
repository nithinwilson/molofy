<?php

namespace App\Modules\Booking\Database\Factories;

use App\Modules\Booking\Models\BoatBooking;
use App\Modules\Booking\Models\BoatBookingItem;
use App\Modules\Experience\Models\BoatExperienceCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BoatBookingItem>
 */
class BoatBookingItemFactory extends Factory
{
    protected $model = BoatBookingItem::class;

    public function definition(): array
    {
        return [
            'booking_id' => BoatBooking::factory(),
            'experience_category_id' => BoatExperienceCategory::factory(),
            'category_name_snapshot' => [
                'de' => 'Erwachsene',
                'en' => 'Adult',
                'it' => 'Adulto',
            ],
            'consumes_seat_snapshot' => true,
            'quantity' => 1,
            'cancelled_quantity' => 0,
            'unit_price' => '100.00',
            'line_total' => '100.00',
            'deposit_allocated' => '20.00',
        ];
    }
}
