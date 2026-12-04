<?php

namespace Database\Seeders;

use App\Modules\Boat\Database\Seeders\BoatModuleSeeder;
use App\Modules\Catalog\Database\Seeders\CatalogModuleSeeder;
use App\Modules\Experience\Database\Seeders\ExperienceModuleSeeder;
use App\Modules\Provider\Database\Seeders\ProviderModuleSeeder;
use App\Modules\Setting\Database\Seeders\SettingSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            CatalogModuleSeeder::class,
            ProviderModuleSeeder::class,
            BoatModuleSeeder::class,
            ExperienceModuleSeeder::class,
            SettingSeeder::class,
            RoleSeeder::class,
            UserSeeder::class,
        ]);
    }
}
