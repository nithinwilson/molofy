<?php

namespace App\Modules\Trip\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartureSeeder extends Seeder
{
    /**
     * Seed upcoming morning and afternoon departures with their inventory for each trip.
     */
    public function run(): void
    {
        $slots = [
            ['departure_time' => '10:00:00', 'arrival_time' => '13:00:00'],
            ['departure_time' => '16:00:00', 'arrival_time' => '19:00:00'],
        ];

        $trips = DB::table('trips')
            ->join('boats', 'boats.id', '=', 'trips.boat_id')
            ->get(['trips.id', 'boats.capacity']);

        foreach ($trips as $trip) {
            for ($day = 1; $day <= 14; $day++) {
                $date = now('Europe/Rome')->addDays($day)->toDateString();

                foreach ($slots as $slot) {
                    $departure = [
                        'trip_id' => $trip->id,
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
                        'online_capacity' => $trip->capacity,
                        'available_capacity' => $trip->capacity,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }
}
