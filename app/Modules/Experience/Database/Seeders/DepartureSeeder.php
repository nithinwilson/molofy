<?php

namespace App\Modules\Experience\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartureSeeder extends Seeder
{
    /**
     * Seed upcoming morning and afternoon departures with their inventory for each experience.
     */
    public function run(): void
    {
        $slots = [
            ['departure_time' => '10:00:00', 'arrival_time' => '13:00:00'],
            ['departure_time' => '16:00:00', 'arrival_time' => '19:00:00'],
        ];

        $experiences = DB::table('experiences')
            ->join('boats', 'boats.id', '=', 'experiences.boat_id')
            ->get(['experiences.id', 'boats.capacity']);

        foreach ($experiences as $experience) {
            for ($day = 1; $day <= 14; $day++) {
                $date = now('Europe/Rome')->addDays($day)->toDateString();

                foreach ($slots as $slot) {
                    $departure = [
                        'experience_id' => $experience->id,
                        'departure_date' => $date,
                        'departure_time' => $slot['departure_time'],
                    ];

                    if (DB::table('departures')->where($departure)->exists()) {
                        continue;
                    }

                    $departureId = DB::table('departures')->insertGetId($departure + [
                        'arrival_date' => $date,
                        'arrival_time' => $slot['arrival_time'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    DB::table('departure_inventory')->insert([
                        'departure_id' => $departureId,
                        'online_capacity' => $experience->capacity,
                        'available_capacity' => $experience->capacity,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }
}
