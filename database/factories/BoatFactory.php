<?php

namespace Database\Factories;

use App\Modules\Boat\Models\Boat;
use App\Modules\Provider\Models\Provider;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Boat>
 */
class BoatFactory extends Factory
{
    protected $model = Boat::class;

    public function definition(): array
    {
        return [
            'provider_id' => Provider::factory(),
            'name' => fake()->words(2, true),
            'boat_type' => 'motorboat',
            'max_capacity' => 12,
            'online_seat_limit' => 10,
            'length_meters' => '10.50',
            'width_meters' => '3.20',
            'cabin_count' => 1,
            'home_port' => fake()->city(),
            'general_departure_area' => fake()->city(),
            'exact_meeting_point' => fake()->address(),
            'skipper_name' => fake()->name(),
            'skipper_phone' => fake()->e164PhoneNumber(),
            'onboard_languages' => ['de', 'en', 'it'],
            'skipper_included' => true,
            'pets_allowed' => false,
            'timezone' => 'Europe/Rome',
            'is_active' => true,
        ];
    }
}
