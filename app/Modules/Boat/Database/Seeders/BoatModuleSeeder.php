<?php

namespace App\Modules\Boat\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BoatModuleSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the Boat module.
     */
    public function run(): void
    {
        $this->call(BoatSeeder::class);
    }
}
