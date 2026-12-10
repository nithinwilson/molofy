<?php

namespace App\Modules\Provider\Database\Factories;

use App\Modules\Provider\Models\ProviderType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProviderType>
 */
class ProviderTypeFactory extends Factory
{
    protected $model = ProviderType::class;

    public function definition(): array
    {
        $code = fake()->unique()->slug(2);

        return [
            'code' => $code,
            'name' => [
                'de' => fake()->words(2, true),
                'en' => fake()->words(2, true),
                'it' => fake()->words(2, true),
            ],
            'is_active' => true,
        ];
    }
}
