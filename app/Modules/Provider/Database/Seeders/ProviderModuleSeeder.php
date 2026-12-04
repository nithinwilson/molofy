<?php

namespace App\Modules\Provider\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProviderModuleSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the Provider module.
     */
    public function run(): void
    {
        $this->call(ProviderSeeder::class);
    }
}
