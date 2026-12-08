<?php

namespace Database\Factories;

use App\Modules\Boat\Models\Boat;
use App\Modules\Experience\Models\BoatExperience;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<BoatExperience>
 */
class BoatExperienceFactory extends Factory
{
    protected $model = BoatExperience::class;

    public function definition(): array
    {
        $code = Str::upper(fake()->unique()->bothify('EXP-??####'));

        return [
            'boat_id' => Boat::factory(),
            'internal_code' => $code,
            'slug' => Str::lower($code),
            'booking_type' => 'seat_based',
            'duration_minutes' => 180,
            'default_departure_time' => '09:00:00',
            'default_return_time' => '12:00:00',
            'min_tickets' => 1,
            'max_tickets' => 10,
            'is_active' => true,
            'sort_order' => 0,
        ];
    }
}
