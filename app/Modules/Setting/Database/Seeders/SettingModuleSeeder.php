<?php

namespace App\Modules\Setting\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingModuleSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the Setting module.
     */
    public function run(): void
    {
        $this->call([
            LocationSeeder::class,
            BoatTypeSeeder::class,
            EquipmentSeeder::class,
            PassengerCategorySeeder::class,
            SettingSeeder::class,
        ]);
    }
}
