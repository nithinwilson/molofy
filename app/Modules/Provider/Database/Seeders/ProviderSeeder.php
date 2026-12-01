<?php

namespace App\Modules\Provider\Database\Seeders;

use App\Modules\Provider\Models\Provider;
use Database\Seeders\Concerns\SeedsTranslations;
use Illuminate\Database\Seeder;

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
            Provider::updateOrCreate(
                ['name->en' => $provider['en']],
                ['name' => $this->tr($provider)]
            );
        }
    }
}
