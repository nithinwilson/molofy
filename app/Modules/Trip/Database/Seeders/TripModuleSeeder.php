<?php

namespace App\Modules\Trip\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TripModuleSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the Trip module.
     */
    public function run(): void
    {
        $this->call([
            SeasonSeeder::class,
            TripSeeder::class,
            DepartureSeeder::class,
            TripPassengerPriceSeeder::class,
        ]);
    }
}
