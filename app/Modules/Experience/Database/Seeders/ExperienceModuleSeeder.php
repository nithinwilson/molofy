<?php

namespace App\Modules\Experience\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ExperienceModuleSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the Experience module.
     */
    public function run(): void
    {
        $this->call([
            SeasonSeeder::class,
            ExperienceSeeder::class,
            DepartureSeeder::class,
            ExperiencePassengerPriceSeeder::class,
        ]);
    }
}
