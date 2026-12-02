<?php

namespace App\Modules\Catalog\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CatalogModuleSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the Catalog module.
     */
    public function run(): void
    {
        $this->call([
            LocationSeeder::class,
            ExperienceSeeder::class,
            BoatTypeSeeder::class,
            EquipmentSeeder::class,
            PassengerCategorySeeder::class,
            BookingStatusSeeder::class,
        ]);
    }
}
