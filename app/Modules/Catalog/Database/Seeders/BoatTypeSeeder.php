<?php

namespace App\Modules\Catalog\Database\Seeders;

use Database\Seeders\Concerns\SeedsTranslations;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BoatTypeSeeder extends Seeder
{
    use SeedsTranslations;

    public function run(): void
    {
        $boatTypes = [
            ['names' => ['de' => 'Passagierschiff', 'en' => 'Passenger Ship', 'it' => 'Nave passeggeri'], 'cancellation_time' => 48],
            ['names' => ['de' => 'Motoryacht', 'en' => 'Motor Yacht', 'it' => 'Yacht a motore'], 'cancellation_time' => 24],
            ['names' => ['de' => 'Segelboot', 'en' => 'Sailboat', 'it' => 'Barca a vela'], 'cancellation_time' => 24],
        ];

        foreach ($boatTypes as $boatType) {
            if (DB::table('boat_types')->where('name->en', $boatType['names']['en'])->exists()) {
                continue;
            }

            DB::table('boat_types')->insert([
                'name' => json_encode($this->tr($boatType['names'])),
                'cancellation_time' => $boatType['cancellation_time'],
                'active' => true,
            ]);
        }
    }
}
