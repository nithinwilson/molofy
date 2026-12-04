<?php

namespace App\Modules\Provider\Database\Seeders;

use Database\Seeders\Concerns\SeedsTranslations;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProviderSeeder extends Seeder
{
    use SeedsTranslations;

    /**
     * Seed sample boat service providers with translated names.
     */
    public function run(): void
    {
        $providers = [
            [
                'de' => 'Adriatica Cruises S.r.l.',
                'en' => 'Adriatica Cruises S.r.l.',
                'it' => 'Adriatica Cruises S.r.l.',
            ],
            [
                'de' => 'Garda Boat Charter',
                'en' => 'Garda Boat Charter',
                'it' => 'Garda Boat Charter',
            ],
            [
                'de' => 'Costiera Sailing',
                'en' => 'Costiera Sailing',
                'it' => 'Costiera Sailing',
            ],
        ];

        foreach ($providers as $provider) {
            if (DB::table('providers')->where('name->en', $provider['en'])->exists()) {
                continue;
            }

            DB::table('providers')->insert([
                'name' => json_encode($this->tr($provider)),
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
