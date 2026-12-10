<?php

namespace App\Modules\Experience\Database\Factories;

use App\Modules\Experience\Models\BoatExperience;
use App\Modules\Experience\Models\BoatExperienceCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BoatExperienceCategory>
 */
class BoatExperienceCategoryFactory extends Factory
{
    protected $model = BoatExperienceCategory::class;

    public function definition(): array
    {
        return [
            'experience_id' => BoatExperience::factory(),
            'code' => fake()->unique()->lexify('category-????'),
            'name' => [
                'de' => 'Erwachsene',
                'en' => 'Adult',
                'it' => 'Adulto',
            ],
            'min_age' => 18,
            'max_age' => null,
            'consumes_seat' => true,
            'base_price' => '100.00',
            'is_active' => true,
            'sort_order' => 0,
        ];
    }
}
