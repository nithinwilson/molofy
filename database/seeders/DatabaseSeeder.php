<?php

namespace Database\Seeders;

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
            ProviderTypeSeeder::class,
            RoleSeeder::class,
            PermissionSeeder::class,
            PlatformAdminSeeder::class,
            BoatCancellationSettingSeeder::class,
            EmailTemplateSeeder::class,
        ]);

        if (app()->isLocal()) {
            $this->call(DemoProviderBoatSeeder::class);
        }
    }
}
