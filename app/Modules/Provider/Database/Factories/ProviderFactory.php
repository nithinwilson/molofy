<?php

namespace App\Modules\Provider\Database\Factories;

use App\Modules\Provider\Models\Provider;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Provider>
 */
class ProviderFactory extends Factory
{
    protected $model = Provider::class;

    public function definition(): array
    {
        return [
            'provider_code' => 'PRV-'.Str::upper(fake()->unique()->bothify('??####')),
            'company_name' => fake()->company(),
            'contact_person' => fake()->name(),
            'email' => fake()->unique()->companyEmail(),
            'phone' => fake()->e164PhoneNumber(),
            'preferred_language' => 'de',
            'accepted_payment_methods' => ['card'],
            'status' => 'active',
        ];
    }
}
