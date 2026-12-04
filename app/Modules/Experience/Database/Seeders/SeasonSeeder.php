<?php

namespace App\Modules\Experience\Database\Seeders;

use Database\Seeders\Concerns\SeedsTranslations;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SeasonSeeder extends Seeder
{
    use SeedsTranslations;

    /**
     * Seed a standard season plus overlapping low and high seasons; the highest priority wins.
     */
    public function run(): void
    {
        $seasons = [
            [
                'name' => ['de' => 'Standardsaison', 'en' => 'Standard Season', 'it' => 'Stagione standard'],
                'start_date' => '2026-01-01',
                'end_date' => '2030-12-31',
                'priority' => 0,
            ],
            [
                'name' => ['de' => 'Nebensaison Winter', 'en' => 'Winter Low Season', 'it' => 'Bassa stagione invernale'],
                'start_date' => '2026-11-01',
                'end_date' => '2027-02-28',
                'priority' => 5,
            ],
            [
                'name' => ['de' => 'Hochsaison Sommer', 'en' => 'Summer High Season', 'it' => 'Alta stagione estiva'],
                'start_date' => '2027-06-01',
                'end_date' => '2027-09-15',
                'priority' => 10,
            ],
        ];

        foreach ($seasons as $season) {
            if (DB::table('seasons')->where('name->en', $season['name']['en'])->exists()) {
                continue;
            }

            DB::table('seasons')->insert([
                'name' => json_encode($this->tr($season['name'])),
                'start_date' => $season['start_date'],
                'end_date' => $season['end_date'],
                'priority' => $season['priority'],
                'active' => true,
            ]);
        }
    }
}
