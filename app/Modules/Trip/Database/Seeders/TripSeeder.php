<?php

namespace App\Modules\Trip\Database\Seeders;

use Database\Seeders\Concerns\SeedsTranslations;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TripSeeder extends Seeder
{
    use SeedsTranslations;

    /**
     * Seed one sample trip for each boat; dates are created by DepartureSeeder.
     */
    public function run(): void
    {
        $trips = [
            [
                'boat' => 'MS Adriatica',
                'location' => 'Venice',
                'title' => ['de' => 'Lagunenrundfahrt', 'en' => 'Lagoon Sightseeing Cruise', 'it' => 'Crociera panoramica in laguna'],
                'trip_type' => 'sightseeing',
                'duration_label' => '3 hours',
                'meeting_point' => 'San Marco Pier, Berth 3',
            ],
            [
                'boat' => 'Sea Breeze',
                'location' => 'Lake Garda',
                'title' => ['de' => 'Gardasee Badetour', 'en' => 'Lake Garda Swimming Tour', 'it' => 'Tour balneare sul Lago di Garda'],
                'trip_type' => 'private',
                'duration_label' => '3 hours',
                'meeting_point' => 'Bardolino Harbour, Pier B',
            ],
            [
                'boat' => 'Bella Vela',
                'location' => 'Amalfi Coast',
                'title' => ['de' => 'Amalfi Sonnenuntergangssegeln', 'en' => 'Amalfi Sunset Sailing', 'it' => 'Vela al tramonto in Costiera Amalfitana'],
                'trip_type' => 'sailing',
                'duration_label' => '3 hours',
                'meeting_point' => 'Marina di Amalfi, Dock 1',
            ],
        ];

        foreach ($trips as $trip) {
            $boat = DB::table('boats')->where('name->en', $trip['boat'])->first(['id', 'languages_onboard']);

            if (DB::table('trips')->where('boat_id', $boat->id)->where('title->en', $trip['title']['en'])->exists()) {
                continue;
            }

            DB::table('trips')->insert([
                'boat_id' => $boat->id,
                'title' => json_encode($this->tr($trip['title'])),
                'trip_type' => $trip['trip_type'],
                'duration_label' => $trip['duration_label'],
                'languages_onboard' => $boat->languages_onboard,
                'departure_location_id' => DB::table('locations')->where('name->en', $trip['location'])->value('id'),
                'meeting_point' => $trip['meeting_point'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
