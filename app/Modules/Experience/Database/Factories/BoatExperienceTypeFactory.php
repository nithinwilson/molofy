<?php

namespace App\Modules\Experience\Database\Factories;

use App\Modules\Experience\Models\BoatExperienceType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BoatExperienceType>
 */
class BoatExperienceTypeFactory extends Factory
{
    protected $model = BoatExperienceType::class;

    public function definition(): array
    {
        $code = fake()->unique()->slug(2);

        return [
            'code' => $code,
            'name' => [
                'de' => 'Ausflug',
                'en' => 'Trip',
                'it' => 'Gita',
            ],
            'is_active' => true,
        ];
    }
}
