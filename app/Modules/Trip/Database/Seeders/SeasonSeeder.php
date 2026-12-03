<?php

namespace App\Modules\Trip\Database\Seeders;

use Database\Seeders\Concerns\SeedsTranslations;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SeasonSeeder extends Seeder
{
    use SeedsTranslations;

    /**
     * Seed sample good and bad seasons with translated names.
     */
    public function run(): void
    {
        $seasons = [
            [
                'name' => ['de' => 'Nebensaison Winter', 'en' => 'Winter Low Season', 'it' => 'Bassa stagione invernale'],
                'start_date' => '2026-11-01',
                'end_date' => '2027-02-28',
            ],
            [
                'name' => ['de' => 'Hochsaison Sommer', 'en' => 'Summer High Season', 'it' => 'Alta stagione estiva'],
                'start_date' => '2027-06-01',
                'end_date' => '2027-09-15',
            ],
        ];

        foreach ($seasons as $season) {
            if (DB::table('seasons')->where('name->en', $season['name']['en'])->exists()) {
                continue;
            }

            DB::table('seasons')->insert([
                'name' => json_encode($this->tr($season['name']), JSON_UNESCAPED_UNICODE),
                'start_date' => $season['start_date'],
                'end_date' => $season['end_date'],
                'priority' => 0,
                'active' => true,
            ]);
        }
    }
}
