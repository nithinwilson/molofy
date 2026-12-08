<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * @deprecated Prefer PlatformAdminSeeder. Kept for backwards-compatible class references.
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(PlatformAdminSeeder::class);
    }
}
