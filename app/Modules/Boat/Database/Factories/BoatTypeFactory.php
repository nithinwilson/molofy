<?php

namespace App\Modules\Boat\Database\Factories;

use App\Modules\Boat\Models\BoatType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BoatType>
 */
class BoatTypeFactory extends Factory
{
    protected $model = BoatType::class;

    public function definition(): array
    {
        $code = fake()->unique()->slug(2);

        return [
            'code' => $code,
            'name' => [
                'de' => 'Motorboot',
                'en' => 'Motorboat',
                'it' => 'Motoscafo',
            ],
            'is_active' => true,
        ];
    }
}
