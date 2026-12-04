<?php

namespace App\Modules\Experience\Database\Seeders;

use Database\Seeders\Concerns\SeedsTranslations;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExperienceSeeder extends Seeder
{
    use SeedsTranslations;

    /**
     * Seed one sample experience for each boat; dates are created by DepartureSeeder.
     */
    public function run(): void
    {
        $experiences = [
            [
                'boat' => 'MS Adriatica',
                'location' => 'Venice',
                'title' => ['de' => 'Lagunenrundfahrt', 'en' => 'Lagoon Sightseeing Cruise', 'it' => 'Crociera panoramica in laguna'],
                'experience_type' => 'sightseeing',
                'duration_label' => '3 hours',
                'meeting_point' => 'San Marco Pier, Berth 3',
            ],
            [
                'boat' => 'Sea Breeze',
                'location' => 'Lake Garda',
                'title' => ['de' => 'Gardasee Badetour', 'en' => 'Lake Garda Swimming Tour', 'it' => 'Tour balneare sul Lago di Garda'],
                'experience_type' => 'private',
                'duration_label' => '3 hours',
                'meeting_point' => 'Bardolino Harbour, Pier B',
            ],
            [
                'boat' => 'Bella Vela',
                'location' => 'Amalfi Coast',
                'title' => ['de' => 'Amalfi Sonnenuntergangssegeln', 'en' => 'Amalfi Sunset Sailing', 'it' => 'Vela al tramonto in Costiera Amalfitana'],
                'experience_type' => 'sailing',
                'duration_label' => '3 hours',
                'meeting_point' => 'Marina di Amalfi, Dock 1',
            ],
        ];

        foreach ($experiences as $experience) {
            $boat = DB::table('boats')->where('name->en', $experience['boat'])->first(['id', 'languages_onboard']);

            if (DB::table('experiences')->where('boat_id', $boat->id)->where('title->en', $experience['title']['en'])->exists()) {
                continue;
            }

            DB::table('experiences')->insert([
                'boat_id' => $boat->id,
                'title' => json_encode($this->tr($experience['title'])),
                'experience_type' => $experience['experience_type'],
                'duration_label' => $experience['duration_label'],
                'languages_onboard' => $boat->languages_onboard,
                'departure_location_id' => DB::table('locations')->where('name->en', $experience['location'])->value('id'),
                'meeting_point' => $experience['meeting_point'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
