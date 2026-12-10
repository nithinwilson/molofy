<?php

namespace App\Modules\Experience\Database\Factories;

use App\Modules\Experience\Models\BoatDeparture;
use App\Modules\Experience\Models\BoatExperience;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BoatDeparture>
 */
class BoatDepartureFactory extends Factory
{
    protected $model = BoatDeparture::class;

    public function definition(): array
    {
        return [
            'experience_id' => BoatExperience::factory(),
            'boat_id' => fn (array $attributes): int => BoatExperience::query()
                ->whereKey($attributes['experience_id'])
                ->firstOrFail()
                ->boat_id,
            'departure_at' => now()->addMonth()->setTime(9, 0),
            'return_at' => now()->addMonth()->setTime(12, 0),
            'physical_capacity' => 12,
            'seat_limit' => 10,
            'status' => 'open',
            'closure_reason' => null,
            'closed_at' => null,
        ];
    }
}
