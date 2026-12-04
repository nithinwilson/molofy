<?php

namespace App\Modules\Setting\Database\Seeders;

use Database\Seeders\Concerns\SeedsTranslations;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BoatTypeSeeder extends Seeder
{
    use SeedsTranslations;

    public function run(): void
    {
        $boatTypes = [
            ['names' => ['de' => 'Passagierschiff', 'en' => 'Passenger Ship', 'it' => 'Nave passeggeri']],
            ['names' => ['de' => 'Motoryacht', 'en' => 'Motor Yacht', 'it' => 'Yacht a motore']],
            ['names' => ['de' => 'Segelboot', 'en' => 'Sailboat', 'it' => 'Barca a vela']],
        ];

        foreach ($boatTypes as $boatType) {
            if (DB::table('boat_types')->where('name->en', $boatType['names']['en'])->exists()) {
                continue;
            }

            DB::table('boat_types')->insert([
                'name' => json_encode($this->tr($boatType['names'])),
                'active' => true,
            ]);
        }
    }
}
