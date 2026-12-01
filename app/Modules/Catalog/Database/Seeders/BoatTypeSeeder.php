<?php

namespace App\Modules\Catalog\Database\Seeders;

use App\Modules\Catalog\Models\BoatType;
use Database\Seeders\Concerns\SeedsTranslations;
use Illuminate\Database\Seeder;

class BoatTypeSeeder extends Seeder
{
    use SeedsTranslations;

    public function run(): void
    {
        $boatTypes = [
            ['de' => 'Passagierschiff', 'en' => 'Passenger Ship', 'it' => 'Nave passeggeri'],
            ['de' => 'Motoryacht', 'en' => 'Motor Yacht', 'it' => 'Yacht a motore'],
            ['de' => 'Segelboot', 'en' => 'Sailboat', 'it' => 'Barca a vela'],
        ];

        foreach ($boatTypes as $boatType) {
            BoatType::updateOrCreate(
                ['name->en' => $boatType['en']],
                ['name' => $this->tr($boatType)]
            );
        }
    }
}
